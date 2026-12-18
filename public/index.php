<?php
declare(strict_types=1);

// Lancer : php -S localhost:8000 -t public   (depuis le dossier du projet)
require __DIR__ . '/../vendor/autoload.php';

use Bungalows\Base;
use Bungalows\Disponibilite;
use Bungalows\TarificationA;
use Bungalows\TarificationB;
use Bungalows\Validation;

Flight::set('flight.views.path', __DIR__ . '/../app/views');

/**
 * Affiche la page. Variables transmises à la vue (toutes facultatives) :
 *   saisie    : tableau des champs du formulaire, pour les réafficher
 *   resultat  : ['erreurs' => [textes], 'lignes' => [[libellé, valeur], ...],
 *                'detail' => [[nuit, prix], ...], 'reservable' => true|false]
 *   message   : ['type' => 'ok' | 'erreur', 'texte' => '...']
 */
function page(array $extra = []): void
{
    $db = Base::ouvrir();
    Flight::render('accueil', $extra + [
        'bungalows' => $db->query('SELECT * FROM bungalow ORDER BY id')->fetchAll(),
        'reservations' => $db->query('SELECT r.*, b.nom AS bungalow FROM reservation r JOIN bungalow b ON b.id = r.id_bungalow ORDER BY r.arrivee, r.id')->fetchAll(),
        'jour' => jourDuFormulaire(),
        'saisie' => [],
        'resultat' => null,
        'message' => null,
    ]);
}

/** Lit les champs du formulaire de demande de séjour. */
function demande(): array
{
    $d = Flight::request()->data;
    return [
        'id_bungalow' => (int) $d->id_bungalow,
        'nom_client' => trim((string) $d->nom_client),
        'email' => trim((string) $d->email),
        'arrivee' => (string) $d->arrivee,
        'depart' => (string) $d->depart,
        'adultes' => (int) $d->adultes,
        'enfants' => (int) $d->enfants,
    ];
}

/** Date du jour du formulaire (simulation). Par défaut : la vraie date du jour. */
function jourDuFormulaire(): string
{
    $jour = (string) (Flight::request()->data->jour ?: Flight::request()->query->jour);
    return $jour !== '' ? $jour : date('Y-m-d');
}

Flight::route('GET /', fn () => page());

Flight::route('POST /devis', function (): void {
    $db = Base::ouvrir();
    $saisie = demande();
    $jour = jourDuFormulaire();
    $erreurs = Validation::valider($db, $saisie, $jour);
    $tarifA = null;
    $tarifB = null;

    // Saison, prix et durée minimale ne sont calculés que si R1, R3 et R4 passent.
    if ($erreurs === []) {
        $requete = $db->prepare('SELECT prix_base FROM bungalow WHERE id = :id');
        $requete->execute(['id' => $saisie['id_bungalow']]);
        $prixBase = (int) $requete->fetchColumn();
        $tarifA = TarificationA::calculer($prixBase, $saisie['arrivee'], $saisie['depart']);

        if ($tarifA['nombre_nuits'] < $tarifA['nuits_minimum']) {
            $erreurs[] = 'Ce séjour doit durer au moins ' . $tarifA['nuits_minimum'] . ' nuit(s).';
        }

        // La disponibilité et le séjour minimal peuvent produire deux refus.
        $disponibilite = new Disponibilite($db);
        if (!$disponibilite->estDisponible(
            $saisie['id_bungalow'],
            $saisie['arrivee'],
            $saisie['depart']
        )) {
            $erreurs[] = 'Le bungalow n’est pas disponible pour ces dates.';
        }

        // Partie B : ne calculer le devis complet qu'après tous les contrôles.
        if ($erreurs === []) {
            $tarifB = (new TarificationB($db))->calculer(
                $tarifA['sous_total'],
                $tarifA['contient_haute_saison'],
                $saisie['email'],
                $saisie['adultes'],
                $saisie['arrivee'],
                $saisie['depart'],
                $jour
            );
        }
    }

    $lignes = [];
    $detail = [];
    if ($tarifB !== null) {
        $detail = $tarifA['detail'];
    }
    if ($tarifB !== null) {
        $lignes = [
            ['Nombre de nuits', (string) $tarifB['nombre_nuits']],
            ['Sous-total', $tarifB['sous_total']],
            ['Remise choisie', $tarifB['type_remise'] . ' (' . $tarifB['taux_remise'] . ' %)'],
            ['Montant de la remise', $tarifB['remise']],
            ['Net (hors taxe)', $tarifB['net']],
            ['Taxe de séjour (sur place)', $tarifB['taxe']],
            ['Total', $tarifB['total']],
            ['Acompte (en ligne)', $tarifB['acompte']],
        ];
    }

    page([
        'saisie' => $saisie,
        'jour' => $jour,
        'resultat' => [
            'erreurs' => $erreurs,
            'lignes' => $lignes,
            'detail' => $detail,
            'reservable' => false,
        ],
        'message' => $erreurs === []
            ? ['type' => 'ok', 'texte' => 'Devis calculé. La réservation sera disponible au niveau 3.']
            : null,
    ]);
});

// À ajouter pour les niveaux suivants :
//   POST /reserver       enregistre la réservation
//   POST /annuler/@id    annule une réservation

Flight::start();
