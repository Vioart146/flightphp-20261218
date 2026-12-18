<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;

/** R9 : compte les séjours confirmés terminés pour un courriel. */
final class Fidelite
{
    public function __construct(private PDO $db)
    {
    }

    public function compterSejoursTermines(string $email, string $jour): int
    {
        $email = trim($email);
        if ($email === '') {
            return 0;
        }

        $requete = $this->db->prepare(
            "SELECT COUNT(*) FROM reservation
             WHERE statut = 'CONFIRMEE'
               AND depart <= :jour
               AND lower(trim(email)) = lower(trim(:email))"
        );
        $requete->execute(['jour' => $jour, 'email' => $email]);
        return (int) $requete->fetchColumn();
    }
}
