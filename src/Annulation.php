<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;

/** R13-R14 : annulation logique et calcul de la pénalité. */
final class Annulation
{
    public function __construct(private PDO $db)
    {
    }

    /** Pourcentage de pénalité selon le délai et la saison de la nuit d'arrivée. */
    public static function tauxPenalite(int $joursAvantArrivee, bool $hauteSaison): int
    {
        $seuil = $hauteSaison ? 28 : 14;

        return match (true) {
            $joursAvantArrivee >= $seuil => 0,
            $joursAvantArrivee >= ($hauteSaison ? 14 : 7) => 30,
            $joursAvantArrivee >= ($hauteSaison ? 4 : 2) => 70,
            default => 100,
        };
    }

    /** Annule une réservation et conserve sa ligne dans la base. */
    public function annuler(int $id, string $jour): array
    {
        if (Dates::lire($jour) === null) {
            return ['ok' => false, 'message' => 'La date d’annulation est invalide.'];
        }

        $requete = $this->db->prepare('SELECT * FROM reservation WHERE id = :id');
        $requete->execute(['id' => $id]);
        $reservation = $requete->fetch();

        if ($reservation === false) {
            return ['ok' => false, 'message' => 'Cette réservation n’existe pas.'];
        }
        if ($reservation['statut'] !== 'CONFIRMEE') {
            return ['ok' => false, 'message' => 'Cette réservation est déjà annulée.'];
        }
        if ($jour >= $reservation['depart']) {
            return ['ok' => false, 'message' => 'Cette réservation ne peut plus être annulée à partir du jour du départ.'];
        }

        $joursAvant = Dates::ecartJours($jour, $reservation['arrivee']);
        $hauteSaison = TarificationA::coefficientSaison($reservation['arrivee']) === 150;
        $taux = self::tauxPenalite($joursAvant, $hauteSaison);
        $penalite = intdiv((int) $reservation['net'] * $taux + 50, 100);
        $remboursement = max(0, (int) $reservation['verse'] - $penalite);
        $resteDu = max(0, $penalite - (int) $reservation['verse']);

        $miseAJour = $this->db->prepare(
            "UPDATE reservation
             SET statut = 'ANNULEE', penalite = :penalite,
                 remboursement = :remboursement, annulee_le = :jour
             WHERE id = :id AND statut = 'CONFIRMEE'"
        );
        $miseAJour->execute([
            'penalite' => $penalite,
            'remboursement' => $remboursement,
            'jour' => $jour,
            'id' => $id,
        ]);

        if ($miseAJour->rowCount() !== 1) {
            return ['ok' => false, 'message' => 'Cette réservation a déjà été annulée.'];
        }

        return [
            'ok' => true,
            'message' => 'Réservation annulée. Pénalité : ' . $penalite . ' Ar ; remboursement : '
                . $remboursement . ' Ar ; reste dû : ' . $resteDu . ' Ar.',
            'taux' => $taux,
            'penalite' => $penalite,
            'remboursement' => $remboursement,
            'reste_du' => $resteDu,
        ];
    }
}
