<?php
declare(strict_types=1);

namespace Bungalows;

/** Partie A du niveau 2 : saison, week-end et séjour minimal (R5-R7). */
final class TarificationA
{
    /** Coefficient saisonnier d'une nuit : 100, 120 ou 150 %. */
    public static function coefficientSaison(string $nuit): int
    {
        $moisJour = substr($nuit, 5);

        if (($moisJour >= '07-15' && $moisJour <= '09-15')
            || $moisJour >= '12-15'
            || $moisJour <= '01-05') {
            return 150;
        }

        if (($moisJour >= '05-01' && $moisJour <= '07-14')
            || ($moisJour >= '09-16' && $moisJour <= '11-30')) {
            return 120;
        }

        return 100;
    }

    /** Calcule les prix de chaque nuit, le sous-total et le minimum requis. */
    public static function calculer(int $prixBase, string $arrivee, string $depart): array
    {
        $detail = [];
        $sousTotal = 0;
        $contientHauteSaison = false;
        $contientNoel = false;

        foreach (Dates::nuits($arrivee, $depart) as $nuit) {
            $saison = self::coefficientSaison($nuit);
            $jourSemaine = (int) Dates::lire($nuit)->format('N');
            $weekEnd = ($jourSemaine === 5 || $jourSemaine === 6) ? 120 : 100;
            $prix = intdiv($prixBase * $saison * $weekEnd + 5000, 10000);

            $detail[] = [$nuit, $prix];
            $sousTotal += $prix;
            $contientHauteSaison = $contientHauteSaison || $saison === 150;

            $moisJour = substr($nuit, 5);
            $contientNoel = $contientNoel || $moisJour >= '12-24' || $moisJour <= '01-01';
        }

        $nuitsMinimum = $contientNoel ? 5 : ($contientHauteSaison ? 3 : 1);

        return [
            'detail' => $detail,
            'nombre_nuits' => count($detail),
            'sous_total' => $sousTotal,
            'contient_haute_saison' => $contientHauteSaison,
            'nuits_minimum' => $nuitsMinimum,
        ];
    }
}
