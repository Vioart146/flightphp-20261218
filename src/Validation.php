<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;

/** Niveau 1 : valide les dates, la capacité et la durée (R1, R3, R4). */
final class Validation
{
    /** Retourne les messages de refus */
    public static function valider(PDO $db, array $demande, string $jour): array
    {
        $arrivee = $demande['arrivee'];
        $depart = $demande['depart'];

        if (Dates::lire($arrivee) === null || Dates::lire($depart) === null) {
            return ['L’arrivée et le départ doivent être de vraies dates au format AAAA-MM-JJ.'];
        }

        $adultes = $demande['adultes'];
        $enfants = $demande['enfants'];

        $regles = [
            [$arrivee < $jour, 'La date d’arrivée ne peut pas être dans le passé.'],
            [$depart <= $arrivee, 'La date de départ doit être après la date d’arrivée.'],
            [$depart > $arrivee && Dates::ecartJours($arrivee, $depart) > 30, 'Un séjour ne peut pas dépasser 30 nuits.'],
            [$adultes < 1, 'Le séjour doit comprendre au moins un adulte.'],
            [$enfants < 0, 'Le nombre d’enfants ne peut pas être négatif.'],
        ];

        $erreurs = [];
        foreach ($regles as [$condition, $message]) {
            if ($condition) {
                $erreurs[] = $message;
            }
        }

        $requete = $db->prepare('SELECT capacite FROM bungalow WHERE id = :id');
        $requete->execute(['id' => $demande['id_bungalow']]);
        $capacite = $requete->fetchColumn();

        if ($capacite === false) {
            $erreurs[] = 'Le bungalow sélectionné n’existe pas.';
        } elseif ($adultes >= 0 && $enfants >= 0) {
            $places = $adultes + intdiv($enfants + 1, 2);
            if ($places > (int) $capacite) {
                $erreurs[] = 'La capacité du bungalow est dépassée.';
            }
        }

        return $erreurs;
    }
}
