<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;

/** Orchestre les contrôles et le calcul complet d'un devis (R1-R12). */
final class Devis
{
    public function __construct(private PDO $db)
    {
    }

    public function calculer(array $demande, string $jour): array
    {
        $erreurs = Validation::valider($this->db, $demande, $jour);
        $calcul = null;
        $lignes = [];
        $detail = [];

        if ($erreurs === []) {
            $requete = $this->db->prepare('SELECT prix_base FROM bungalow WHERE id = :id');
            $requete->execute(['id' => $demande['id_bungalow']]);
            $prixBase = (int) $requete->fetchColumn();
            $tarifA = TarificationA::calculer($prixBase, $demande['arrivee'], $demande['depart']);

            if ($tarifA['nombre_nuits'] < $tarifA['nuits_minimum']) {
                $erreurs[] = 'Séjour minimal : au moins ' . $tarifA['nuits_minimum'] . ' nuits.';
            }

            if (!(new Disponibilite($this->db))->estDisponible(
                $demande['id_bungalow'],
                $demande['arrivee'],
                $demande['depart']
            )) {
                $erreurs[] = 'Bungalow occupé ou indisponible pour ces dates.';
            }

            if ($erreurs === []) {
                $calcul = (new TarificationB($this->db))->calculer(
                    $tarifA['sous_total'],
                    $tarifA['contient_haute_saison'],
                    $demande['email'],
                    $demande['adultes'],
                    $demande['arrivee'],
                    $demande['depart'],
                    $jour
                );
                $detail = $tarifA['detail'];
                $lignes = [
                    ['Nombre de nuits', (string) $calcul['nombre_nuits']],
                    ['Sous-total', $calcul['sous_total']],
                    ['Remise choisie', $calcul['type_remise'] . ' (' . $calcul['taux_remise'] . ' %)'],
                    ['Montant de la remise', $calcul['remise']],
                    ['Net (hors taxe)', $calcul['net']],
                    ['Taxe de séjour (sur place)', $calcul['taxe']],
                    ['Total', $calcul['total']],
                    ['Acompte (en ligne)', $calcul['acompte']],
                ];
            }
        }

        return [
            'erreurs' => $erreurs,
            'lignes' => $lignes,
            'detail' => $detail,
            'calcul' => $calcul,
            'reservable' => $erreurs === [],
        ];
    }
}
