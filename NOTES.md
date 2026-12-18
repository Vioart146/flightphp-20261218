# Notes du binôme

**Binôme :** Vioart Vidoc RAVOAHANGY ANDRIANTSIMIANGY (A) et Kenzo MAHARAVO (B)  
**Groupe / classe :** Groupe B / P18

## Répartition du travail

| Niveau | Personne A | Personne B |
|---|---|---|
| 1 | Validation R1, R3, R4 et intégration à `/devis` | Disponibilité R2 |
| 2 | Saisons, prix par nuit et séjour minimal (R5-R7) | Remises, taxe et acompte (R8-R12) |
| 3 | Annulation (R13-R14) | Réservation sûre (R9, R15) |

## Architecture choisie

- `src/Dates.php` : lecture stricte des dates et calcul des nuits (fourni).
- `src/Validation.php` : dates, capacité, adultes, durée et existence du bungalow (R1, R3, R4).
- `src/Disponibilite.php` : recherche des conflits de réservations et de fermetures (R2).
- `src/TarificationA.php` : saison, majoration du vendredi/samedi, prix des nuits et séjour minimum (R5-R7).
- `src/Fidelite.php`, `src/Remises.php`, `src/TarificationB.php` : historique client, choix de remise, taxe et acompte (R8-R12).
- `src/Devis.php` : orchestration commune des contrôles et du calcul R1-R12.
- `src/Reservation.php` : recalcul et insertion dans une transaction `BEGIN IMMEDIATE` (R15).
- `src/Annulation.php` : annulation logique, pénalité et remboursement (R13-R14).
- `concurrence.php` : démonstration de concurrence sur une base SQLite temporaire.
- `public/index.php` : reçoit le formulaire `POST /devis`, appelle les contrôles et transmet le résultat à la page.
- `app/views/accueil.php` : formulaire et affichage des erreurs ou du résultat.

## Niveau 1 : cas limites et décisions

Les décisions ci-dessous correspondent au code relu. Les essais pratiques restent à noter après vérification par le binôme.

| N° | Règle | Cas | Décision | Vérification à faire / résultat |
|---|---|---|---|---|
| 1 | R1 | Date impossible, comme le 30 février | Refuser ; ce refus est seul affiché. | Essai HTTP avec une date invalide : à faire. |
| 2 | R1 | Arrivée le jour simulé | Autoriser si les autres règles passent. | Essai formulaire : à faire. |
| 3 | R1 | Arrivée avant le jour simulé | Refuser comme arrivée passée. | Essai formulaire : à faire. |
| 4 | R1 | Départ égal ou antérieur à l'arrivée | Refuser. | Essai formulaire : à faire. |
| 5 | R3 | Vanille, 2 adultes et 5 enfants | Refuser : 5 places requises pour une capacité de 4. | Essai formulaire : à faire. |
| 6 | R3 | Vanille, 2 adultes et 4 enfants | Accepter au titre de la capacité : 4 places requises. | Essai formulaire : à faire. |
| 7 | R4 | 0 adulte et 1 enfant | Refuser : il faut au moins un adulte. | Essai formulaire : à faire. |
| 8 | R4 | Séjour de 31 nuits | Refuser ; 30 nuits restent permises. | Tester 30 puis 31 nuits. |
| 9 | R2 | Départ et nouvelle arrivée le même jour | Autoriser : les périodes sont semi-ouvertes et ne partagent pas de nuit. | Ylang, 16-18 janvier : à faire. |
| 10 | R2 | Une nuit commune avec une réservation confirmée | Refuser. | Ylang, 13-15 janvier : à faire. |
| 11 | R2 | Période de fermeture | Refuser si le séjour partage au moins une nuit avec la fermeture. | Vanille, 2-4 mars : à faire. |

## Niveau 2 : intégration et cas à vérifier

La partie A calcule le prix nuit par nuit et fournit à la partie B le sous-total et l'indicateur « contient au moins une nuit haute saison ». La partie B calcule ensuite la remise retenue, le net, la taxe, le total et l'acompte. Le devis complet ne s'affiche qu'après les contrôles de validation, de disponibilité et de séjour minimal.

| Règle | Cas à vérifier | Résultat attendu |
|---|---|---|
| R5-R6 | Vanille, jeudi 4 février 2027 | 180 000 Ar |
| R5-R6 | Vanille, vendredi 5 février 2027 | 216 000 Ar |
| R5-R6 | Vanille, vendredi 16 juillet 2027 | 324 000 Ar |
| R7 | 24-27 décembre 2027 | Refus : minimum 5 nuits |
| R7 | 14-16 juillet 2027 | Refus : minimum 3 nuits |
| R8-R10 | Exemple C du sujet | Remise longue durée de 10 %, pas de cumul avec fidélité |
| R9 | Exemple E du sujet | Pas de remise fidélité, car une nuit est haute saison |
| R11 | Exemple F du sujet | Taxe de 28 000 Ar pour les sept premières nuits |
| R12 | Exemple G du sujet | Acompte égal au net car arrivée dans moins de 7 jours |

Ces cas sont les attentes du sujet, pas des résultats de tests. Les tests d'intégration restent à effectuer.

## Chevauchement des périodes

| Période 1 | Période 2 | Chevauchement ? |
|---|---|---|
| 10 → 14 janvier | 14 → 16 janvier | Non |
| 10 → 14 janvier | 13 → 15 janvier | Oui |
| 10 → 20 janvier | 12 → 13 janvier | Oui |
| 10 → 12 janvier | 10 → 12 janvier | Oui |

## Table de décision de l'annulation (préparation niveau 3)

| Jours avant l'arrivée | Hors haute saison | Haute saison |
|---|---|---|
| 14 jours ou plus | 0 % | 28 jours ou plus : 0 % |
| 7 à 13 jours | 30 % | 14 à 27 jours : 30 % |
| 2 à 6 jours | 70 % | 4 à 13 jours : 70 % |
| 0 à 1 jour ou arrivée dépassée | 100 % | 0 à 3 jours ou arrivée dépassée : 100 % |

La classe `Annulation` et la route `POST /annuler/@id` implémentent la partie A. La pénalité haute saison dépend seulement de la saison de la nuit d'arrivée. L'annulation conserve la ligne et renseigne le statut, la pénalité, le remboursement et la date.

La classe `Reservation` et la route `POST /reserver` implémentent la partie B. Elles prennent le verrou avant de recalculer le devis et d'insérer la réservation ; les montants du formulaire ne sont pas utilisés. En cas de refus, la transaction est annulée. `concurrence.php` illustre le cas sans verrou et le cas protégé avec deux connexions.

| Règle | Cas limite | Décision prévue | Vérification |
|---|---|---|---|
| R15 | Un devis devient occupé avant confirmation | Refaire les contrôles sous verrou et refuser sans insertion. | À vérifier : aucune réservation en double. |
| R15 | Erreur pendant l'insertion | Annuler la transaction pour permettre un nouvel essai. | À vérifier avec une panne simulée. |
| R9/R15 | L'historique du client change après le devis | Recalculer la fidélité au moment de réserver. | À vérifier avec un séjour annulé entre devis et confirmation. |
| R15 | Montants ajoutés ou falsifiés dans le POST | Les ignorer ; calculer les montants côté serveur. | À vérifier en envoyant des montants modifiés. |
| R15 | La première transaction valide sa réservation | La seconde voit le conflit si elle réessaie après le commit. | À vérifier avec `concurrence.php`. |

Les paliers d'annulation, la transaction et la démonstration de concurrence restent à vérifier en local.

## Réponses aux questions du sujet

1. Deux séjours se chevauchent si `arrivée1 < départ2` et `arrivée2 < départ1`.
2. Le nouveau client peut arriver le jour où le précédent part : le bungalow est libéré puis préparé ce jour-là, et aucune nuit n'est partagée.
3. « Non cumulable » signifie qu'on choisit une seule remise parmi celles qui s'appliquent. « Non applicable » signifie que la remise fidélité est exclue pendant un séjour contenant une nuit de haute saison.
4. La taxe ne porte que sur les sept premières nuits : 2 adultes × 2 000 Ar × 7 = 28 000 Ar.
5. En haute saison, les seuils de jours sont doublés. À 13 jours d'une arrivée haute saison, la pénalité est de 70 % ; à 13 jours d'une arrivée hors haute saison, elle est de 30 %.
6. Une suppression définitive ferait perdre l'historique de la réservation et les informations d'annulation, notamment la pénalité et le remboursement.
7. Sans transaction, deux demandes peuvent toutes deux constater que le bungalow est libre avant que l'une insère sa réservation. `BEGIN IMMEDIATE` verrouille l'écriture dès le début ; la seconde vérification voit ensuite la première réservation et doit être refusée.

## Bogue le plus instructif

À compléter après avoir observé un bogue réel : symptôme, cause, correction et vérification. Ne pas inscrire un incident qui n'a pas été constaté.

## État de vérification

Les niveaux 1 et 2 sont intégrés à `POST /devis`, et le niveau 3 est intégré à `POST /annuler/@id` et `POST /reserver`. Aucun essai du niveau 3 n'a été lancé après cette intégration. Vérifier les refus, les données enregistrées et `concurrence.php`, puis faire la relecture croisée.
