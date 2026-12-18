# Notes du binôme

**Binôme :** Vioart Vidoc RAVOAHANGY ANDRIANTSIMIANGY (A) et Kenzo MAHARAVO (B)
**Groupe / classe :** Groupe B/ P18

## Répartition du travail

| Niveau | Personne A | Personne B |
|---|---|---|
| 1 | Validation de la demande (R1, R3, R4) | Disponibilité (R2) |
| 2 | Saisons, prix des nuits, week-end et séjour minimal (R5 à R7) | Remises, taxe et acompte (R8 à R12) |
| 3 | Annulation (R13, R14) | Réservation sûre (R9, R15) |

## Architecture choisie

Classes créées dans `src/` et rôle de chacune (une ligne par classe).

## Cas limites repérés (au moins 5)

| N° | Exigence | Cas limite | Décision prise | Comment vérifié |
|---|---|---|---|---|
| 1 | R1 | Arrivée le jour même | Acceptée si les autres règles sont respectées. | Date du jour simulée égale à la date d'arrivée. |
| 2 | R1 | Date inexistante, par exemple 30 février | Refusée ; afficher seulement l'erreur de date. | Envoyer une date invalide dans une requête. |
| 3 | R2 | Départ et nouvelle arrivée le même jour | Acceptée : les séjours ne partagent aucune nuit. | Ylang du 10 au 14 puis du 14 au 16 janvier. |
| 4 | R2 | Une nuit commune entre deux séjours | Refusée si l'autre réservation est confirmée. | Ylang du 13 au 15 janvier. |
| 5 | R3 | Deux adultes et cinq enfants dans Vanille | Refusée : cela demande cinq places. | Comparer `adultes + plafond(enfants / 2)` à la capacité. |
| 6 | R4 | Aucun adulte | Refusé, même si des enfants sont présents. | Demande avec 0 adulte et 1 enfant. |
| 7 | R4 | Séjour de plus de 30 nuits | Refusé. | Demande du 10 février au 13 mars. |
| 8 | R5-R7 | Haute saison et séjour autour de Noël | Appliquer le prix de chaque nuit et le minimum de 5 nuits si une nuit tombe du 24 décembre au 1er janvier. | Vérifier les nuits du 28 décembre au 3 janvier. |
| 9 | R9 | Fidélité pendant un séjour contenant une nuit haute saison | Pas de remise de fidélité. | Exemple E du sujet. |
| 10 | R13-R14 | Annulation proche d'une arrivée en haute saison | Doubler les seuils de jours avant de choisir le taux. | Arrivée le 15 juillet, annulation 13 jours avant : pénalité de 70 %. |

## Table de décision de l'annulation

| Jours avant l'arrivée | Hors haute saison | Haute saison |
|---|---|---|
| 14 jours ou plus | 0 % | 0 % à partir de 28 jours |
| 7 à 13 jours | 30 % | 30 % de 14 à 27 jours |
| 2 à 6 jours | 70 % | 70 % de 4 à 13 jours |
| 0 à 1 jour ou arrivée dépassée | 100 % | 100 % de 0 à 3 jours ou arrivée dépassée |

## Réponses aux questions

1. 
2. 

## Bogue le plus instructif

Cinq lignes : le symptôme, la cause, la correction.
