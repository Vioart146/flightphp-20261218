<?php
declare(strict_types=1);

namespace Bungalows;

/** R8-R10 : calcule et choisit les remises sans nombres décimaux. */
final class Remises
{
    public static function tauxLongueDuree(int $nuits): int
    {
        if ($nuits >= 14) {
            return 15;
        }
        return $nuits >= 7 ? 10 : 0;
    }

    public static function tauxFidelite(int $sejoursTermines, bool $contientHauteSaison): int
    {
        if ($contientHauteSaison) {
            return 0;
        }
        if ($sejoursTermines >= 5) {
            return 8;
        }
        return $sejoursTermines >= 2 ? 5 : 0;
    }

    public static function choisir(int $tauxDuree, int $tauxFidelite): array
    {
        if ($tauxDuree === 0 && $tauxFidelite === 0) {
            return ['type' => 'aucune', 'taux' => 0];
        }
        // En cas d'égalité, la remise de durée est prioritaire.
        if ($tauxDuree >= $tauxFidelite) {
            return ['type' => 'longue durée', 'taux' => $tauxDuree];
        }
        return ['type' => 'fidélité', 'taux' => $tauxFidelite];
    }

    public static function montant(int $sousTotal, int $taux): int
    {
        return intdiv($sousTotal * $taux + 50, 100);
    }
}
