# Journal IA : ETU4680

- **Nom et prénom** : SOZA Sombiniaina Andry Sarobidy
- **Numéro d'étudiant** : ETU4680
## Usages de l'IA

|N°|Date|Outil|Demande (résumé)|Réponse : gardée, modifiée ou rejetée (pourquoi)|Vérification faite|Hash du commit|
|---|---|---|---|---|---|---|
|1|18/12/2026|ChatGPT|Accompagnement dans la compréhension et le développement du projet Cantine.|Conseils utilisés pour comprendre les validations, le calcul des tarifs et les conditions de remboursement.|Comparaison avec les règles de l'énoncé et vérification du fonctionnement dans l'application.|`5a40a80`|
|2|18/12/2026|ChatGPT|Aide à vérifier les tests N2-10 à N2-15.|Explications utilisées pour identifier les résultats attendus et comprendre l'erreur du test N2-14.|Vérification dans l'application avec les résultats affichés et comparaison avec les résultats attendus.|`5a40a80`|
|3|18/12/2026|ChatGPT|Aide à remplir les journaux de travail et d'utilisation de l'IA à partir des modèles fournis.|Proposition adaptée aux modèles réels des fichiers du projet.|Comparaison avec les fichiers `journal-ETU4680.md` et `journal-ia-ETU4680.md`.|À renseigner|
|4|18/12/2026|ChatGPT|Aide à analyser l'historique Git et à identifier les commits correspondant aux modifications réalisées.|Explications utilisées pour distinguer les commits personnels, ceux du binôme et le commit de fusion.|Vérification avec `git show --stat` et `git log --graph --oneline --decorate --all --parents`.|À renseigner|

## Bilan personnel

- **Une réponse de l'IA que j'ai trouvée fausse ou incomplète, et comment je l'ai vu :** Une première proposition de journal ne respectait pas le modèle fourni dans le projet. J'ai constaté cette erreur en comparant la proposition avec les véritables modèles présents dans le dossier `modeles/`. J'ai ensuite corrigé les journaux en respectant leur structure.
    
- **Une partie de mon code que je sais expliquer sans l'aide de l'IA :** La route POST `/annuler/@id`. Elle récupère une réservation à partir de son identifiant, vérifie qu'elle existe et qu'elle est encore confirmée, puis calcule le remboursement selon le nombre de jours restants avant le début de la réservation. Elle met ensuite à jour son statut, sa date d'annulation et le montant remboursé sans supprimer l'enregistrement de la base de données.