# Journal de bord individuel

**Nom et prénom :** RAVOAHANGY ANDRIANTSIMIANGY Vioart Vidoc
**Numéro étudiant :** ETU2065
**Binôme avec :** MAHARAVO Kenzo (ETU1783)

## Mode d'emploi

1. Copiez ce modèle sous le nom `journal-ETU` suivi de **votre** numéro, par exemple `journal/journal-ETU1234.md`. Chaque personne du binôme tient **son propre** journal : deux fichiers, aucun conflit à la fusion.
2. Remplissez-le **au fil du travail**, une ligne par commit important (au moins un par tâche, et un par relecture croisée).
3. Le hash s'obtient avec `git log --oneline` : recopiez les 7 premiers caractères du commit qui contient le travail décrit. Il n'est connu qu'après le commit : ajoutez-le au journal, puis validez le journal dans le commit suivant.
4. Validez et poussez le fichier avec le reste (`git push`) : il fait partie du dépôt public.

Messages de commit : une phrase courte en français, à l'infinitif ou au nom. Exemple : `Ajout du contrôle de capacité`.

## Journal

| N° | Date et heure | Niveau | Tâche réalisée | Hash du commit | Jeu d'essai vérifié | Remarque |
|---|---|---|---|---|---|---|
| 1 | 18/12 15h55 | 1 | Relecture et integration du niveau 1 : validation R1/R3/R4 et branchement de la disponibilite R2 dans `POST /devis` | `969635b` | date du jour 12-18-26, depart 12-19-26, arrivee 12-17-26: refus | Relire le code et faire les essais du sujet avant de confirmer le niveau. |
| 2 | 18/12, 16h15 | 2 | Calcul des tarifs R5-R7 et intégration des classes R8-R12 fournies par Kenzo dans `POST /devis` | `a5f1e34` | Aucun essai d'intégration lancé | Relire le code et vérifier les exemples du sujet avant de confirmer le niveau. |
| 3 | 18/12, 16h17 | 3 | Annulation logique R13-R14 et intégration de la réservation transactionnelle R15 dans `POST /reserver` | `cfc09fc` | Aucun essai lancé | Faire relire les deux parties et vérifier les paliers, l'insertion et la concurrence. |

## Relectures croisées

À la fin de chaque niveau, relisez le code de votre binôme et notez ici une remarque.

| Niveau | Hash relu | Remarque faite à l'autre | Suite donnée (hash) |
|---|---|---|---|
| 1 | `8acf9bb` | Relire la disponibilité R2 de Kenzo, ses bornes et son filtre `CONFIRMEE`. La partie R1 n'a pas ete bien integree | `969635b` |
| 2 | | | |
| 3 | | | |

## Étiquettes de fin de niveau posées par moi

| Niveau | Étiquette Git | Hash |
|---|---|---|
| 1 | `niveau-1` | |
| 2 | `niveau-2` | |
| 3 | `niveau-3` | |
