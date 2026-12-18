<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;

/** Niveau 1 : détecte les conflits de réservation et de fermeture (R2). */
final class Disponibilite
{
    public function __construct(private PDO $db)
    {
    }

    /**
     * Compte tous les conflits dans UNE requête SQL paramétrée.
     * Les dates sont supposées valides et le départ postérieur à l'arrivée.
     * $ignorerId permet de ne pas compter une réservation à modifier.
     */
    public function compterConflits(
        int $idBungalow,
        string $arrivee,
        string $depart,
        ?int $ignorerId = null
    ): int {
        $sql = <<<'SQL'
            SELECT COUNT(*) FROM (
                SELECT id
                FROM reservation
                WHERE id_bungalow = :bungalow_r
                  AND statut = 'CONFIRMEE'
                  AND arrivee < :depart_r
                  AND depart > :arrivee_r
                  AND (:ignorer_nul IS NULL OR id <> :ignorer_id)
                UNION ALL
                SELECT id
                FROM fermeture
                WHERE id_bungalow = :bungalow_f
                  AND debut < :depart_f
                  AND fin > :arrivee_f
            ) AS conflits
            SQL;

        $requete = $this->db->prepare($sql);
        $requete->bindValue(':bungalow_r', $idBungalow, PDO::PARAM_INT);
        $requete->bindValue(':depart_r', $depart, PDO::PARAM_STR);
        $requete->bindValue(':arrivee_r', $arrivee, PDO::PARAM_STR);
        $requete->bindValue(':bungalow_f', $idBungalow, PDO::PARAM_INT);
        $requete->bindValue(':depart_f', $depart, PDO::PARAM_STR);
        $requete->bindValue(':arrivee_f', $arrivee, PDO::PARAM_STR);
        $typeId = $ignorerId === null ? PDO::PARAM_NULL : PDO::PARAM_INT;
        $requete->bindValue(':ignorer_nul', $ignorerId, $typeId);
        $requete->bindValue(':ignorer_id', $ignorerId, $typeId);
        $requete->execute();

        return (int) $requete->fetchColumn();
    }

    public function estDisponible(
        int $idBungalow,
        string $arrivee,
        string $depart,
        ?int $ignorerId = null
    ): bool {
        return $this->compterConflits($idBungalow, $arrivee, $depart, $ignorerId) === 0;
    }
}
