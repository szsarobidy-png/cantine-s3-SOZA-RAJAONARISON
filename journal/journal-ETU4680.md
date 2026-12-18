# Journal de travail : ETU4680

- **Nom et prénom** : SOZA Sombiniaina Andry Sarobidy
- **Numéro d'étudiant** : ETU4680
- **Rôle dans le binôme** : A
- **Dépôt** : [https://github.com/szsarobidy-png/cantine-s3-SOZA-RAJAONARISON](https://github.com/szsarobidy-png/cantine-s3-SOZA-RAJAONARISON)
- **Binôme** : RAJAONARISON Timoty Alexy Hoerson (ETU5016)

## Journal des tâches

|Date|Tâche|Hash du commit|Jeux d'essai vérifiés (numéros)|Relecture croisée (qui a relu, remarque)|
|---|---|---|---|---|
|18/12/2026|Développement des routes `/reserver` et `/annuler/@id`, validations R1 à R4, tarification R5 à R7 et annulation R8|`5a40a80`|N2-10, N2-11, N2-12, N2-13, N2-15|Relecture par Timoty pour T6|
|18/12/2026|Réponses aux questions de réflexion dans NOTES.md|`ae9f6b4`|Questions de réflexion des niveaux 1 et 2|—|

## Difficultés rencontrées

Lors du test N2-14, le remboursement obtenu était de 405 000 Ar au lieu des 202 500 Ar attendus. L'erreur venait de la date du jour qui n'avait pas été correctement modifiée dans le formulaire. Il fallait utiliser la date `2026-03-06` pour ce test.

## Apprentissages

L'annulation d'une réservation ne doit pas supprimer son enregistrement dans la base de données. Elle doit modifier son statut et conserver les informations relatives à l'annulation et au remboursement.

J'ai également appris à utiliser les dates fournies par le formulaire pour calculer le délai avant une réservation et déterminer le taux de remboursement. Enfin, j'ai compris l'importance de vérifier les résultats obtenus en les comparant aux résultats attendus des tests.