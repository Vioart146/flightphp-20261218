<?php
declare(strict_types=1);

namespace Bungalows;

use InvalidArgumentException;
use PDO;

/** Partie B du niveau 2 : remises, taxe et acompte (R8-R12). */
final class TarificationB
{
    private Fidelite $fidelite;

    public function __construct(PDO $db)
    {
        $this->fidelite = new Fidelite($db);
    }

    public static function calculerTaxe(int $adultes, int $nuits): int
    {
        return 2000 * $adultes * min($nuits, 7);
    }

    public static function calculerAcompte(int $net, int $joursAvantArrivee): int
    {
        if ($joursAvantArrivee < 7) {
            return $net;
        }
        $arrondi = intdiv($net * 30 + 99999, 100000) * 1000;
        return min($net, $arrondi);
    }

    /** Calcule les remises et montants après le calcul des nuits par A. */
    public function calculer(
        int $sousTotal,
        bool $contientHauteSaison,
        string $email,
        int $adultes,
        string $arrivee,
        string $depart,
        string $jour
    ): array {
        foreach ([$arrivee, $depart, $jour] as $date) {
            if (Dates::lire($date) === null) {
                throw new InvalidArgumentException('Date invalide dans le calcul du devis.');
            }
        }

        $nuits = Dates::ecartJours($arrivee, $depart);
        $joursAvantArrivee = Dates::ecartJours($jour, $arrivee);
        if ($nuits < 1 || $nuits > 30 || $joursAvantArrivee < 0 || $adultes < 1 || $sousTotal < 0) {
            throw new InvalidArgumentException('Demande non valide pour le calcul du devis.');
        }

        $sejoursTermines = $this->fidelite->compterSejoursTermines($email, $jour);
        $tauxDuree = Remises::tauxLongueDuree($nuits);
        $tauxFidelite = Remises::tauxFidelite($sejoursTermines, $contientHauteSaison);
        $remiseChoisie = Remises::choisir($tauxDuree, $tauxFidelite);
        $remise = Remises::montant($sousTotal, $remiseChoisie['taux']);
        $net = $sousTotal - $remise;
        $taxe = self::calculerTaxe($adultes, $nuits);

        return [
            'nombre_nuits' => $nuits,
            'sous_total' => $sousTotal,
            'sejours_termines' => $sejoursTermines,
            'taux_longue_duree' => $tauxDuree,
            'taux_fidelite' => $tauxFidelite,
            'type_remise' => $remiseChoisie['type'],
            'taux_remise' => $remiseChoisie['taux'],
            'remise' => $remise,
            'net' => $net,
            'taxe' => $taxe,
            'total' => $net + $taxe,
            'acompte' => self::calculerAcompte($net, $joursAvantArrivee),
        ];
    }
}
