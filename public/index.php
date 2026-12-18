<?php
declare(strict_types=1);

// Lancer : php -S localhost:8000 -t public   (depuis le dossier du projet)
require __DIR__ . '/../vendor/autoload.php';

use Bungalows\Base;
use Bungalows\Annulation;
use Bungalows\Devis;
use Bungalows\Reservation;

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
    $resultat = (new Devis($db))->calculer($saisie, $jour);

    page([
        'saisie' => $saisie,
        'jour' => $jour,
        'resultat' => $resultat,
        'message' => $resultat['erreurs'] === []
            ? ['type' => 'ok', 'texte' => 'Devis calculé. Vous pouvez confirmer la réservation.']
            : null,
    ]);
});

Flight::route('POST /reserver', function (): void {
    $saisie = demande();
    $jour = jourDuFormulaire();

    try {
        $db = Base::ouvrir();
        // Attendre brièvement un verrou actif, puis demander au client de réessayer.
        $db->exec('PRAGMA busy_timeout = 1000');
        $resultat = (new Reservation($db))->reserver($saisie, $jour);
    } catch (Throwable $e) {
        error_log('Erreur lors de la réservation : ' . $e->getMessage());
        $resultat = [
            'erreurs' => ['La réservation n’a pas pu être enregistrée.'],
            'lignes' => [], 'detail' => [], 'calcul' => null,
            'reservable' => false, 'id_reservation' => null,
        ];
    }

    page([
        'saisie' => $saisie,
        'jour' => $jour,
        'resultat' => $resultat,
        'message' => $resultat['id_reservation'] !== null
            ? ['type' => 'ok', 'texte' => 'Réservation n° ' . $resultat['id_reservation']
                . ' confirmée. Acompte versé : '
                . number_format($resultat['calcul']['acompte'], 0, ',', ' ') . ' Ar.']
            : null,
    ]);
});

Flight::route('POST /annuler/@id', function (string $id): void {
    $resultat = (new Annulation(Base::ouvrir()))->annuler((int) $id, jourDuFormulaire());
    page([
        'message' => [
            'type' => $resultat['ok'] ? 'ok' : 'erreur',
            'texte' => $resultat['message'],
        ],
    ]);
});

Flight::start();
