<?php
declare(strict_types=1);

namespace Bungalows;

/** ici c'est le controle de la validite demande de sejour. */
final class Validation
{
    /** verifie les dates selon R1. */
    public static function dates(string $arrivee, string $depart, string $jour): array
    {
        // affiche le message si date invalide
        if (Dates::lire($arrivee) === null || Dates::lire($depart) === null) {
            return ['Les dates d’arrivée et de départ doivent être de vraies dates au format AAAA-MM-JJ.'];
        }

        $erreurs = [];
        if ($arrivee < $jour) {
            $erreurs[] = 'La date d’arrivée ne peut pas être dans le passé.';
        }
        if ($depart <= $arrivee) {
            $erreurs[] = 'La date de départ doit être après la date d’arrivée.';
        }

        return $erreurs;
    }
}
