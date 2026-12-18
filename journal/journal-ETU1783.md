# Journal de bord individuel

**Nom et prénom :** Kenzo MAHARAVO  
**Numéro étudiant :** ETU2 (à remplacer par le numéro réel)  
**Binôme avec :** Vioart Vidoc RAVOAHANGY ANDRIANTSIMIANGY (ETU1 — numéro réel à compléter)

## Journal

Répartition prévue : disponibilité (R2), puis tests automatisés et documentation du niveau 1. Au niveau 2, ma partie B couvre R8 à R12 ; la partie A (R5 à R7) reste à la charge de mon binôme. Au niveau 3, je m’occupe de la réservation sûre (R9, R15) ; A s’occupe de l’annulation (R13, R14). Le code a été préparé avec ChatGPT pour le binôme. Les dates ci-dessous sont les horodatages de préparation et de confirmation collective ; chacun doit confirmer ses propres tâches, tests et commits avant de publier son journal.

| N° | Date et heure | Niveau | Tâche réalisée | Hash du commit | Jeu d'essai vérifié | Remarque |
|---|---|---|---|---|---|---|
| 1 | 18/12 11h31 (préparation) ; 18/12 14h30 (confirmation du commit local) | 1 | Détection des chevauchements, réservations confirmées et fermetures (R2) dans `src/Disponibilite.php` | `8acf9bb` (publié sur origin/dev, confirmé par git log) | 12 contrôles de la requête SQL réussis lors de la préparation : chevauchement, bornes, réservation annulée et réservation ignorée | Une seule requête paramétrée avec UNION ALL ; comparaisons strictes `arrivee < depart_demande` et `depart > arrivee_demande`. |
| 2 | 18/12 11h31 (préparation) ; 12h42 (confirmation collective) | 1 | Préparation et exécution collective des tests du niveau 1 (`tests/niveau1.php`), cas limites et documentation | À compléter après commit B2 | Tests automatisés déclarés réussis ; Vanille du 02 au 04 mars 2027 refusé (fermeture) ; Ylang du 16 au 18 janvier 2027 accepté (arrivée le jour du départ) | Base de test SQLite en mémoire ; le script fourni contient 30 cas. Nombre exact de tests exécutés localement à confirmer. |
| 3 | 18/12 (heure personnelle à compléter) | 1 | Vérification finale de la disponibilité et documentation du résultat dans `NOTES.md` | À compléter après commit B2 | Vérifier le tableau des quatre chevauchements et les jeux d'essai attribués ; compléter après relecture | Les réservations annulées ne bloquent pas ; une réservation à modifier peut être ignorée sans masquer une fermeture. |
| 4 | 18/12 15h48 (préparation) | 2 — B | R9 : préparation de `src/Fidelite.php`, comptage des séjours antérieurs terminés et confirmés pour le courriel du client | À compléter après commit | 9 contrôles SQLite réussis indépendamment ; courriel normalisé, statut, date de départ historique et seuils de fidélité | La haute saison neutralise la remise de fidélité dans le calcul des remises. |
| 5 | 18/12 15h48 (préparation) | 2 — B | R8, R9, R10 : préparation de `src/Remises.php` ; remises de durée et fidélité, choix de la plus favorable, calcul du net | À compléter après commit | Seuils 6/7/13/14 nuits, 1/2/4/5 séjours antérieurs, haute saison et égalité de remise : cas PHP préparés ; exemples de l'énoncé recalculés indépendamment | Remises non cumulables ; arrondi en ariary. |
| 6 | 18/12 15h48 (préparation) | 2 — B | R11, R12 : préparation de `src/TarificationB.php` ; taxe de séjour, total et acompte | À compléter après commit | Cas limites de taxe 6/7/8 nuits, arrivée à J-6/J-7, acompte plafonné au net ; exemples A, B, C, D, D2, E, F, G, H recalculés indépendamment avec les sous-totaux attendus | Taxe sur les adultes, acompte calculé sur le net hors taxe. |
| 7 | 18/12 15h48 (préparation) | 2 — B | Préparation de `tests/niveau2b.php` et `GUIDE_NIVEAU2B.md` ; contrat d'interface avec A et envoi de la partie B au binôme (envoi déclaré par Kenzo, heure non précisée) | À compléter après commit | 52 tests PHP préparés, à exécuter localement ; 9 vérifications SQLite et 9 exemples arithmétiques réalisés lors de la préparation | La base de test est en mémoire ; aucune modification du niveau 1 dans le ZIP B. |
| 8 | 18/12 16h19 (préparation de la référence) | 2 — intégration | Demande d'une version de référence complète avec ChatGPT pour anticiper les difficultés de raccordement A/B | Aucun commit confirmé | 50 tests intégrés PHP préparés ; 9 devis et 3 cas de séjour minimal vérifiés indépendamment ; tests HTTP et graphiques à exécuter | Référence séparée du dépôt réel ; ne pas attribuer les classes A générées au binôme. Comparer avec sa contribution avant fusion. |
| 9 | 18/12 16h48 (préparation) | 3 — B | Préparation de `src/Reservation.php` : recalcul du devis et insertion dans une transaction BEGIN IMMEDIATE (R9, R15) | À compléter après commit | Contrôles SQLite indépendants de l'insertion, du verrou et du rollback réussis ; exécution PHP à faire | Même connexion pour tous les contrôles ; COMMIT si acceptation, ROLLBACK en cas de refus ou exception. |
| 10 | 18/12 16h48 (préparation) | 3 — B | Patch `integration-niveau3b.patch` : route POST /reserver et activation du bouton de confirmation | À compléter après commit | Patch appliqué avec succès dans une copie de la référence du niveau 2 ; tests graphiques à faire | Ne pas écraser le code d’annulation du binôme ; recalculer les montants au serveur. |
| 11 | 18/12 16h48 (préparation) | 3 — B | Préparation de `concurrence.php`, `tests/niveau3b.php` et de la documentation B | À compléter après commit | 6 vérifications SQLite indépendantes réussies (dont double réservation sans verrou et refus avec verrou) ; 20 tests PHP préparés et script de concurrence à exécuter | Fichier SQLite temporaire pour la concurrence et mémoire pour les tests ; aucune modification de la base réelle. Réponse à la question 7 préparée. |

## Relectures croisées

| Niveau | Hash relu | Remarque faite à l'autre | Suite donnée (hash) |
|---|---|---|---|
| 1 | À compléter après le commit A1 | À effectuer : vérifier la priorité du refus de date, les refus cumulés et l'arrondi des enfants. Remarque réelle à inscrire après relecture. | À compléter après une éventuelle correction |
| 2 | À compléter après le commit A | À effectuer : vérifier le sous-total R5/R6, le minimum R7, l’indicateur haute saison, le passage des arguments à TarificationB et les neuf devis. Inscrire la remarque réelle après relecture. | À compléter |
| 3 | À compléter après commit A | À effectuer : vérifier que l’annulation conserve la ligne, libère le bungalow et ne compte plus dans la fidélité ; vérifier l’intégration de la réservation sûre avec A. | À compléter |

## Étiquettes de fin de niveau posées par moi

| Niveau | Étiquette Git | Hash |
|---|---|---|
| 1 | `niveau-1` (à poser seulement si le membre A ne l'a pas déjà posée et si je suis responsable du tag) | À compléter |
| 2 | `niveau-2` (à poser après validation de la version réellement intégrée, si je suis responsable du tag) | À compléter |
| 3 | `niveau-3` (à poser après validation de la version intégrée A+B, si je suis responsable du tag) | À compléter |

Les derniers tests du niveau 1 ont été déclarés réussis le 18/12 à 15h36. La publication de R2 est confirmée ; les autres commits, les relectures croisées et les tags restent à confirmer. Aux niveaux 2 et 3, aucun résultat d’exécution PHP locale ni commit n’est confirmé à ce stade. Aucun hash de démonstration n’est utilisé.
