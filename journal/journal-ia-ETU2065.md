# Journal d'usage de l'IA individuel

**Nom et prénom :** RAVOAHANGY ANDRIANTSIMIANGY Vioart Vidoc
**Numéro étudiant :** ETU2065
**Binôme avec :** MAHARAVO Kenzo (ETU1783)

## Règle

L'usage d'un assistant IA est **autorisé, à condition de le déclarer** dans ce journal. Vous restez responsable du code livré : vous devez pouvoir l'expliquer et le modifier en séance.

À déclarer : chaque échange qui a influencé le code, les jeux d'essai, la table de décision, les notes ou les réponses aux questions. Une ligne par échange important (pas par message). Si vous n'avez pas utilisé d'IA, écrivez-le en une phrase dans la section « Journal ».

## Mode d'emploi

Copiez ce modèle sous le nom `journal-ia-ETU` suivi de **votre** numéro, par exemple `journal/journal-ia-ETU1234.md`. Chaque personne du binôme tient son propre fichier. Validez-le et poussez-le avec le reste (`git push`) : il fait partie du dépôt public.

## Journal

| N° | Heure | Outil et modèle | Demande (résumé en une phrase) | Réponse : gardée, modifiée ou rejetée | Vos modifications | Vérification faite (jeu d'essai, relecture) | Hash du commit |
|---|---|---|---|---|---|---|---|
| 1 | 14h51 | Assistant Codex, modele Copilot | corriger et modifier le Validation.php si necessaire | gardee | Ajout de la validation R1/R3/R4 et branchement de `POST /devis` sur les controles existants de disponibilite R2 | Aucun test lance pour cette modification | `969635b` |
| 2 | 16h15 | Assistant Codex, modele Copilot | corriger l'integration pour ajouter le calcul R5-R7 et les classes R8-R12 fournies par Kenzo, puis relier le devis complet à `POST /devis`. | modifiee | Ajout de `TarificationA.php`, intégration de `Fidelite.php`, `Remises.php` et `TarificationB.php`, puis branchement des résultats à la route et à la vue existantes. | Aucun test d'intégration lancé | `a5f1e34` |
| 3 | 16h55 | Assistant Codex, modèle Copilot | Intégrer uniquement la livraison importée de Kenzo pour la réservation sûre R15, en l'adaptant au code existant et en conservant l'annulation de la partie A. | gardee | --- | Aucun test ni script de concurrence lancé | --- |

## Bilan personnel (trois à cinq lignes)

1. L'IA genere parfois des codes complique et repetitif : on demande lui demande de reecrire pour qu'on puisse le comprendre facilement
2. Une chose comprise grâce à elle : on peut faire generer un code a un IA mais on reste les seuls a decider a la fin
3. Une règle (R1 à R15) que vous savez maintenant expliquer sans elle : R1

## Déclaration

- [x] Ce journal est complet : tous les usages de l'IA qui ont influencé mon travail y figurent.
- [x] Je peux expliquer l'ensemble du code livré.
