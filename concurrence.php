<?php
declare(strict_types=1);

// Démonstration R15 avec deux connexions et une base temporaire.
// Ce script ne touche pas à data/bungalows.sqlite.
require __DIR__ . '/vendor/autoload.php';

use Bungalows\Devis;
use Bungalows\Reservation;

function demandeConcurrence(string $email = 'test@exemple.mg', string $arrivee = '2027-02-04', string $depart = '2027-02-07'): array
{
    return [
        'id_bungalow' => 2,
        'nom_client' => 'Client test',
        'email' => $email,
        'arrivee' => $arrivee,
        'depart' => $depart,
        'adultes' => 2,
        'enfants' => 0,
    ];
}

function verifierConcurrence(bool $condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException($message);
    }
}

$fichier = tempnam(sys_get_temp_dir(), 'bungalows-r15-');
if ($fichier === false) {
    throw new RuntimeException('Impossible de créer la base temporaire.');
}

$a = $b = null;
$codeRetour = 0;
try {
    $a = new PDO('sqlite:' . $fichier);
    $b = new PDO('sqlite:' . $fichier);
    foreach ([$a, $b] as $db) {
        $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        $db->exec('PRAGMA foreign_keys = ON');
        $db->exec('PRAGMA busy_timeout = 0');
    }
    unset($db);

    $a->exec(file_get_contents(__DIR__ . '/schema.sql'));
    $a->exec(file_get_contents(__DIR__ . '/seed.sql'));
    $jour = '2026-12-18';
    $d1 = demandeConcurrence();
    $d2 = demandeConcurrence('autre@exemple.mg');

    echo "A. Sans verrou\n";
    $devisA = (new Devis($a))->calculer($d1, $jour);
    $devisB = (new Devis($b))->calculer($d2, $jour);
    verifierConcurrence($devisA['erreurs'] === [] && $devisB['erreurs'] === [], 'Les deux devis devraient passer avant insertion.');

    $inserer = static function (PDO $db, array $demande, array $calcul, string $jour): void {
        $q = $db->prepare(
            "INSERT INTO reservation
             (id_bungalow, nom_client, email, arrivee, depart, adultes, enfants,
              statut, net, taxe, verse, cree_le)
             VALUES (?, ?, ?, ?, ?, ?, ?, 'CONFIRMEE', ?, ?, ?, ?)"
        );
        $q->execute([
            $demande['id_bungalow'], $demande['nom_client'], $demande['email'],
            $demande['arrivee'], $demande['depart'], $demande['adultes'], $demande['enfants'],
            $calcul['net'], $calcul['taxe'], $calcul['acompte'], $jour,
        ]);
    };

    $inserer($a, $d1, $devisA['calcul'], $jour);
    $inserer($b, $d2, $devisB['calcul'], $jour);
    verifierConcurrence((int) $a->query('SELECT COUNT(*) FROM reservation')->fetchColumn() === 12, 'La double réservation sans verrou n’a pas été reproduite.');
    echo "[OK] Deux vérifications libres ont mené à deux insertions du même séjour.\n";

    // Repartir des dix lignes de départ dans la base temporaire uniquement.
    $a->exec('DELETE FROM reservation WHERE id > 10');
    echo "\nB. Avec BEGIN IMMEDIATE\n";

    $reservationB = new Reservation($b);
    $reponseB = null;
    $a->sqliteCreateFunction('simuler_seconde_demande', static function () use ($reservationB, $d2, $jour, &$reponseB): int {
        $reponseB = $reservationB->reserver($d2, $jour);
        return 1;
    }, 0);
    $a->exec('CREATE TEMP TRIGGER interleaving_test BEFORE INSERT ON reservation
        BEGIN SELECT simuler_seconde_demande(); END');

    $premiere = (new Reservation($a))->reserver($d1, $jour);
    verifierConcurrence($premiere['erreurs'] === [] && $premiere['id_reservation'] !== null, 'La première réservation devrait réussir.');
    verifierConcurrence(is_array($reponseB) && str_contains(implode(' ', $reponseB['erreurs']), 'en cours de traitement'), 'La seconde réservation aurait dû être bloquée par le verrou.');
    verifierConcurrence((int) $a->query('SELECT COUNT(*) FROM reservation')->fetchColumn() === 11, 'Une seule réservation devait être ajoutée.');
    echo "[OK] Pendant la transaction A, B est refusée par le verrou SQLite.\n";

    $a->exec('DROP TRIGGER interleaving_test');
    $apresCommit = $reservationB->reserver($d2, $jour);
    verifierConcurrence(str_contains(implode(' ', $apresCommit['erreurs']), 'Bungalow occupé'), 'Après COMMIT, B doit voir le conflit.');
    echo "[OK] Après COMMIT, B refait les contrôles et voit le bungalow occupé.\n";

    $compatible = $reservationB->reserver(demandeConcurrence('autre@exemple.mg', '2027-02-07', '2027-02-08'), $jour);
    verifierConcurrence($compatible['erreurs'] === [] && $compatible['id_reservation'] !== null, 'Un séjour compatible devrait réussir après libération du verrou.');
    echo "[OK] Un autre séjour compatible est accepté.\n";
    echo "Démonstration R15 terminée.\n";
} catch (Throwable $e) {
    $codeRetour = 1;
    fwrite(STDERR, '[ÉCHEC] ' . $e->getMessage() . "\n");
} finally {
    unset($reservationB);
    $a = null;
    $b = null;
    gc_collect_cycles();
    foreach ([$fichier, $fichier . '-journal', $fichier . '-wal', $fichier . '-shm'] as $chemin) {
        if (is_file($chemin)) {
            unlink($chemin);
        }
    }
}

exit($codeRetour);
