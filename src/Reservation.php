<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;
use PDOException;

/** R15 : recalcule et enregistre une réservation dans une transaction verrouillée. */
final class Reservation
{
    public function __construct(private PDO $db)
    {
    }

    public function reserver(array $demande, string $jour): array
    {
        $transactionOuverte = false;
        try {
            // Le verrou doit être pris avant le contrôle de disponibilité.
            $this->db->exec('BEGIN IMMEDIATE');
            $transactionOuverte = true;

            $resultat = (new Devis($this->db))->calculer($demande, $jour);
            $resultat['id_reservation'] = null;
            $resultat['reservable'] = false;
            if ($resultat['erreurs'] !== []) {
                return $resultat; // Le finally annule la transaction.
            }

            $calcul = $resultat['calcul'];
            $requete = $this->db->prepare(
                "INSERT INTO reservation
                 (id_bungalow, nom_client, email, arrivee, depart, adultes, enfants,
                  statut, net, taxe, verse, cree_le)
                 VALUES
                 (:bungalow, :nom, :email, :arrivee, :depart, :adultes, :enfants,
                  'CONFIRMEE', :net, :taxe, :verse, :jour)"
            );
            $requete->execute([
                'bungalow' => $demande['id_bungalow'],
                'nom' => trim($demande['nom_client']),
                'email' => strtolower(trim($demande['email'])),
                'arrivee' => $demande['arrivee'],
                'depart' => $demande['depart'],
                'adultes' => $demande['adultes'],
                'enfants' => $demande['enfants'],
                'net' => $calcul['net'],
                'taxe' => $calcul['taxe'],
                'verse' => $calcul['acompte'],
                'jour' => $jour,
            ]);
            $id = (int) $this->db->lastInsertId();
            $this->db->exec('COMMIT');
            $transactionOuverte = false;
            $resultat['id_reservation'] = $id;
            return $resultat;
        } catch (PDOException $e) {
            $code = (int) ($e->errorInfo[1] ?? 0) & 255;
            if ($code === 5 || $code === 6) {
                return [
                    'erreurs' => ['Réservation en cours de traitement : veuillez réessayer.'],
                    'lignes' => [], 'detail' => [], 'calcul' => null,
                    'reservable' => false, 'id_reservation' => null,
                ];
            }
            throw $e;
        } finally {
            if ($transactionOuverte) {
                $this->db->exec('ROLLBACK');
            }
        }
    }
}
