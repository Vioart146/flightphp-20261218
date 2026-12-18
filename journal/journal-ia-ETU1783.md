# Journal d'usage de l'IA individuel

**Nom et prénom :** Kenzo MAHARAVO  
**Numéro étudiant :** ETU2 (à remplacer par le numéro réel)  
**Binôme avec :** Vioart Vidoc RAVOAHANGY ANDRIANTSIMIANGY (ETU1 — numéro réel à compléter)

## Journal

Les propositions ci-dessous proviennent des échanges réels du binôme avec ChatGPT. Leur attribution au membre B et son usage personnel de ces réponses doivent être confirmés par lui-même : ne conserver que les échanges effectués ou effectivement consultés et utilisés. Ajouter ses propres modifications et tests réels.

| N° | Heure | Outil et modèle | Demande (résumé en une phrase) | Réponse : gardée, modifiée ou rejetée | Vos modifications | Vérification faite (jeu d'essai, relecture) | Hash du commit |
|---|---|---|---|---|---|---|---|
| 1 | Avant 11h31, 18/12 | ChatGPT (modèle exact à compléter si connu) | Développer le niveau 1 en respectant le schéma fourni et rechercher les conflits de disponibilité dans une seule requête SQL. | Proposition préparée pour le binôme ; usage personnel à confirmer | `Disponibilite.php` : UNION ALL, paramètres liés, dates à bornes strictes, filtre CONFIRMEE, identifiant à ignorer. Modifications personnelles à préciser. | 12 contrôles SQL réussis lors de la préparation ; tests automatisés annoncés réussis à 12h42. | `8acf9bb` (commit local confirmé le 18/12 14h30 ; publication sur origin/dev confirmée ensuite) |
| 2 | 11h31, 18/12 (préparation) ; 12h42 (confirmation) | ChatGPT | Préparer le script de tests du niveau 1 en mémoire et expliquer les résultats attendus. | Proposition intégrée au ZIP ; usage personnel à confirmer | Script PHP de 30 cas fourni, tests de l'énoncé et cas limites ; adaptations locales à préciser. | Tests automatisés réussis selon le retour du binôme ; deux tests graphiques de disponibilité confirmés (fermeture et arrivée le jour du départ). | À compléter après commit B2 |
| 3 | 13h12, 18/12 (préparation du brouillon) | ChatGPT | Séparer les responsabilités et préparer les journaux individuels. | Brouillon à relire, uniquement si le membre B l'utilise | Compléter mon identité, déclaration personnelle, tests et vrais hashes. | Relecture personnelle à faire. | À renseigner après commit du journal |
| 4 | Avant 15h48, 18/12 | ChatGPT (modèle exact à compléter si connu) | Réaliser uniquement la partie B du niveau 2, sans modifier la partie A confiée à mon binôme. | Proposition livrée en ZIP et envoyée au binôme selon mon retour ; usage final à confirmer | Trois classes proposées : `Fidelite.php`, `Remises.php`, `TarificationB.php`. Modifications personnelles à préciser après relecture. | 9 contrôles SQLite et 9 exemples de calcul vérifiés indépendamment ; 52 cas PHP préparés, exécution à confirmer. | À compléter après commit |
| 5 | Avant 15h48, 18/12 | ChatGPT | Préparer les tests autonomes et le contrat d'intégration de R8 à R12 avec la partie A. | Guide et tests livrés ; validation locale à confirmer | Contrat : sous-total avant remise, indicateur d'au moins une nuit de haute saison, courriel et dates ; adaptations au code du binôme à préciser. | Contrôles de seuils, sélection de remise, taxe et acompte prévus dans `tests/niveau2b.php` ; exécution PHP à faire. | À compléter après commit |
| 6 | Avant 16h19, 18/12 | ChatGPT | Préparer exceptionnellement une référence de niveau 2 complet pour éviter des difficultés d'intégration. | Référence de test distincte ; adoption du code non confirmée | Classes A de référence, service Devis, route, vue et tests intégrés proposés par l'IA ; conserver la contribution réelle du binôme et adapter le contrat si nécessaire. | 9 devis complets et 3 contrôles de minimum vérifiés indépendamment ; 30 + 52 + 50 cas PHP préparés, exécution réelle à faire. | Aucun commit confirmé |
| 7 | 18/12 16h24 (mise à jour) | ChatGPT | Mettre à jour mon journal B, mon journal IA et le timestamp. | Brouillons mis à jour pour relecture | Confirmer les tâches personnelles, les tests réellement exécutés, les hashes et la déclaration. | Vérifier les dates et l'état réel des travaux avant remise. | À compléter après commit |
| 8 | Avant 16h48, 18/12 | ChatGPT | Préparer la partie B du niveau 3 : réservation sûre R9/R15 sans coder R13/R14. | Proposition livrée en ZIP ; adoption locale à confirmer | Classe Reservation, patch de la route et calcul serveur ; modifications personnelles à préciser après intégration. | Patch contrôlé sur la référence du niveau 2 ; contrôles SQLite indépendants réussis ; PHP et navigateur à tester. | À compléter |
| 9 | Avant 16h48, 18/12 | ChatGPT | Préparer la preuve de concurrence, les tests et les notes de la partie B. | Scripts et guide proposés ; à exécuter | Démonstration à deux connexions, rollback après exception, R9 et tests de non-régression ; adaptations personnelles à préciser. | 6 vérifications SQLite indépendantes réussies ; 20 cas PHP préparés et concurrence.php non exécuté dans l'environnement de préparation. | À compléter |
| 10 | 18/12 16h58 (mise à jour) | ChatGPT | Actualiser les journaux et répondre aux questions du bilan personnel. | Réponses proposées à relire et confirmer par moi | Vérifier les acquis et compléter mes modifications, les résultats et les vrais hashes après tests. | Réponses comparées à l'énoncé et aux travaux préparés. | À compléter |

## Bilan personnel (trois à cinq lignes)

1. **Un cas où l'IA s'est trompée, et comment je l'ai repéré :** L'IA avait laissé le bouton Annuler actif sans route fonctionnelle. Je l'ai remarqué lors d'un test graphique avec une erreur 404.
2. **Une chose comprise grâce à elle :** J'ai compris comment utiliser `UNION ALL` pour rechercher les conflits dans les réservations et les fermetures en une seule requête.
3. **Une règle que je sais maintenant expliquer sans elle :** R2 : deux séjours se chevauchent s'ils ont une nuit en commun. Une arrivée le jour du départ d'un autre client ne crée pas de chevauchement.

### Questions complémentaires — niveau 1

1. **Pourquoi deux séjours dont les bornes se touchent ne se chevauchent pas ?** Le jour du départ n'est pas une nuit ; une autre réservation peut commencer ce jour-là.
2. **Pourquoi seules les réservations CONFIRMEE et les fermetures bloquent-elles un bungalow ?** Une réservation confirmée occupe le bungalow, une fermeture le rend indisponible ; une réservation annulée ne l'occupe plus.
3. **Usage réel de l'IA, décision personnelle et vérification :** J'ai utilisé ChatGPT pour préparer la disponibilité, choisi de travailler sur la branche dev et vérifié les résultats dans le terminal et le navigateur. J'ai aussi demandé une référence complète du niveau 2 pour anticiper les problèmes d'intégration.

### Questions complémentaires — niveau 2

- **Fidélité (R9) :** compter les réservations confirmées dont le départ est au plus tard le jour simulé, par courriel normalisé. Remise de 5 % à partir de 2 séjours et 8 % à partir de 5, sauf si une nuit est en haute saison.
- **Remises (R10) :** retenir la remise la plus forte sans les cumuler ; en cas d'égalité, choisir la longue durée.
- **Net, taxe, total et acompte :** net = sous-total − remise ; taxe = 2 000 Ar par adulte et par nuit (7 nuits maximum) ; total = net + taxe ; acompte = 30 % du net arrondi au millier supérieur, plafonné au net, ou net entier si l'arrivée est à moins de 7 jours.
- **Intégration A/B :** A transmet le sous-total des nuits et un indicateur signalant au moins une nuit de haute saison à B, qui calcule la remise, la taxe et l'acompte.
- **Changements et vérifications :** j'ai demandé une livraison B séparée et une référence complète pour éviter les conflits d'intégration. Les changements de code personnels restent à préciser. Les 9 contrôles SQL et les 9 exemples ont été vérifiés indépendamment durant la préparation ; l'exécution locale des 52 tests PHP reste à confirmer.

### Niveau 3 — question complémentaire

- **Réservation sûre (R15) :** BEGIN IMMEDIATE verrouille la base avant de vérifier la disponibilité. COMMIT valide l'insertion et ROLLBACK libère la transaction en cas de refus ou d'exception.
- **Vérifications :** 6 contrôles SQLite indépendants ont réussi ; les 20 tests PHP, le script concurrence.php et les tests graphiques restent à confirmer sur mon poste.

## Déclaration

- [ ] Ce journal est complet : tous les usages de l'IA qui ont influencé mon travail y figurent.
- [ ] Je peux expliquer l'ensemble du code livré.
