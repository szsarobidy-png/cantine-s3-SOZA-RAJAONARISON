# Journal de travail : ETU005016

> Copiez ce fichier dans `journal/` sous le nom `journal-ETU<numéro>.md` (avec votre numéro d'étudiant), puis remplissez-le au fil du travail.

- **Nom et prénom** : RAJAONARISON Timoty Alexy Hoerson
- **Numéro d'étudiant** : ETU005016
- **Rôle dans le binôme** : B
- **Dépôt** : https://github.com/szsarobidy-png/cantine.git
- **Binôme** : SOZA Sombiniaina Andry Sarobidy

## Journal des tâches

Une ligne par tâche (ou par correction importante).

| Date       | Tâche                                                                      | Hash du commit | Jeux d'essai vérifiés (numéros)                                                                                        | Relecture croisée (qui a relu, remarque) |
| ---------- | -------------------------------------------------------------------------- | -------------- | ---------------------------------------------------------------------------------------------------------------------- | ---------------------------------------- |
| 18/12/2026 | T3: R3(delai de preparation) et R4(disponibilite)                          | e70b6bd        | Test manuel : du `2026-03-04` au `2026-03-05` (date du jour : `2026-03-02`, 10 couverts/jour) → confirmée, `66 000 Ar` |                                          |
| 18/12/2026 | T5 : vérification et clarification du calcul R5–R7 dans `public/index.php` | d30f561        | Relecture du calcul entier (`intdiv`) et des bornes R5–R7, N2-01 a N2-09                                               |                                          |
|            |                                                                            |                |                                                                                                                        |                                          |

## Difficultés rencontrées  

(Un problème, la cause trouvée, la solution.)
**SSH bloqué et mauvais `remote`** : timeout SSH (port 22) et `origin` désynchronisé avec le binôme. Solution : aligner `origin` sur le bon dépôt et pousser via HTTPS (PAT) ou SSH sur le port 443.

## Apprentissages

(Deux ou trois phrases : une notion maintenant comprise, une erreur à ne plus faire.)
J'ai compris comment isoler une règle métier dans une classe dédiée (`src/Disponibilite.php`) tout en respectant l'ordre des controles et les requetes preparees PDO. Je ne commettrai plus de doublon de route dans `public/index.php` et je verifierai souvent `git remote -v` avec mon binome avant de push.
