# NOTES du binôme

## Le binôme

| | Nom et prénom | Numéro d'étudiant | Identifiant GitHub ou GitLab |
|---|RAJAONARISON Timoty Alexy Hoerson|5016|timotyalexy-lgtm|
| Étudiant A |SOZA Sombiniaina Andry Sarobidy | ETU4680 | szsarobidy-png |
| Étudiant B |RAJAONARISON Timoty Alexy Hoerson | ETU5016 |timotyalexy-lgtm |

Adresse du dépôt public : https://github.com/szsarobidy-png/cantine-s3-SOZA-RAJAONARISON.git

---

## Aide-mémoire

### Flight : lire un formulaire et réafficher la page

```php
Flight::route('POST /reserver', function () {
    $donnees = Flight::request()->data->getData();   // tableau : nom du champ => valeur
    $client = $donnees['client'] ?? '';              // '' si le champ est absent

    // ... contrôles, enregistrement ...

    Flight::render('accueil', [
        // mêmes clés que dans la route GET / : reservations, menus, message, type, saisie, dateJour
    ]);
});

Flight::route('POST /annuler/@id', function (string $id) {
    // $id vient de l'adresse : /annuler/6 donne '6'
});
```

### PDO : requête préparée

```php
$pdo = Database::connexion();

$stmt = $pdo->prepare('SELECT prix FROM menus WHERE code = :code');
$stmt->execute([':code' => $menu]);
$prix = $stmt->fetchColumn();        // false si aucune ligne

$stmt = $pdo->prepare('SELECT * FROM reservations WHERE id = :id');
$stmt->execute([':id' => $id]);
$ligne = $stmt->fetch();             // tableau, ou false si aucune ligne
```

- `INSERT` et `UPDATE` : même principe, avec `execute([...])`. `$pdo->lastInsertId()` donne le numéro créé.
- `SUM(colonne)` additionne, `COALESCE(SUM(colonne), 0)` donne 0 quand il n'y a aucune ligne.
- Les dates `AAAA-MM-JJ` se comparent comme du texte : `'2026-03-10' <= '2026-03-12'` est vrai, en PHP comme en SQL.

### Dates en PHP

```php
// Écart en jours entre deux dates (négatif si la seconde est avant la première)
$a = new DateTime('2026-03-02');
$b = new DateTime('2026-03-10');
$ecart = (int) $a->diff($b)->format('%r%a');      // 8

// Vérifier qu'une date existe vraiment
$d = DateTime::createFromFormat('!Y-m-d', $texte);
$valide = $d !== false && $d->format('Y-m-d') === $texte;   // 2026-02-30 : faux

// Passer au jour suivant
$jour = new DateTime('2026-03-10');
$jour->modify('+1 day');                           // 2026-03-11
```

### Argent : entiers seulement

```php
$dixPourCent = intdiv($montant * 10, 100);   // division entière : pas de virgule
```

Pour l'arrondi à la centaine supérieure, les résultats à obtenir sont : 4 950 → 5 000, 5 000 → 5 000, 5 001 → 5 100.
Cherchez une méthode avec `intdiv` ou avec `%` (le reste de la division), puis vérifiez-la sur ces trois valeurs.

---

## Nos décisions

(Écrivez ici les choix du binôme : où se trouve chaque règle, pourquoi, les difficultés.)

---

## Réponses aux questions de réflexion

### Niveau 1

1. Les contrôles du navigateur facilitent la saisie, mais ils ne garantissent pas que les données reçues par le serveur sont correctes. Un utilisateur peut modifier le formulaire ou envoyer directement une requête HTTP. Il faut donc toujours vérifier les données côté serveur avant de les enregistrer.
2. Cette règle est appliquée lors du calcul du nombre de couverts déjà réservés : seules les réservations confirmées doivent être prises en compte. Si on oubliait cette condition, les réservations annulées continueraient à occuper des places fictivement. Mme Hanta pourrait alors voir une réservation refusée alors qu'il reste réellement de la disponibilité.
3. Un ordre fixe permet d'obtenir des résultats cohérents et prévisibles. Par exemple, une réservation avec un nom vide et un nombre de couverts égal à zéro viole plusieurs règles. Si R1 est vérifiée avant R2, le message affiché sera celui correspondant à R1.

### Niveau 2

1. On utilise des nombres entiers pour éviter les erreurs de précision des nombres à virgule flottante. En PHP, `0.1 + 0.2 == 0.3` renvoie `false`, car certains nombres décimaux ne peuvent pas être représentés exactement en mémoire. En travaillant avec des entiers en Ariary, les calculs financiers sont plus fiables.
2. On conserve la réservation en changeant son statut en "annulée" afin de garder un historique. Si on supprimait la ligne, on perdrait notamment les informations sur la réservation initiale et les informations concernant son annulation, comme la date d'annulation et le montant remboursé.
3. Passer la date du jour en paramètre permet de contrôler la date utilisée par le programme. Cela présente deux avantages : les tests donnent toujours les mêmes résultats, quelle que soit la date réelle, et on peut facilement tester différents scénarios en simulant différentes dates sans modifier l'horloge du serveur.
