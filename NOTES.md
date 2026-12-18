# NOTES du binôme

## Le binôme

| | Nom et prénom | Numéro d'étudiant | Identifiant GitHub ou GitLab |
|---|---|---|---|
| Étudiant A |RAVALISOA Dolly Tsiaro | ETU5023 |radolly60-afk |
| Étudiant B |RATIAJANAHARY Lauren Juni | ETU5024 |juni999 |

Adresse du dépôt public :  https://github.com/radolly60-afk/cantine-s3-Ratiajanahary-Ravalisoa.git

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

**Où est chaque règle ?**

| Règle | Fichier |
|---|---|
| R1, R2 | `src/Validation.php` |
| R3, R4 | `src/ReservationService.php` |
| R5, R6, R7 | `src/Prix.php` |
| R8 | `src/Annulation.php` |
| Routes | `public/index.php` |

**Pourquoi ?**
- Un fichier par tâche. Comme ça, on a moins de conflits Git.
- Les routes sont courtes. Elles appellent les règles.
- Chaque règle renvoie `null` si c'est bon. Sinon, elle renvoie le message d'erreur.

**Difficultés**
- Le code de l'INSERT était hors de la route. On l'a mis dans la route.
- R3 et R4 n'étaient pas appelés dans la route. On les a ajoutés après R1 et R2.
- Le prix était calculé, mais pas enregistré (montant = 0). On a appelé `Prix::calculer` avant l'INSERT.

---

## Réponses aux questions de réflexion

### Niveau 1

1. On peut changer le navigateur. On peut envoyer une demande sans le formulaire. Le contrôle en PHP est sûr.
2. C'est dans `couvertsReservesLeJour` (`src/ReservationService.php`). La requête compte seulement `statut = 'confirmee'`. Sans cette règle, un jour semble plein, mais il a des places. Mme Hanta refuse des clients pour rien.
3. Avec un ordre fixe, le résultat est toujours le même. On voit une seule erreur. Exemple : nom vide (R1) et date « 2026-02-30 » (R2). On voit seulement « R1 : ... ».

### Niveau 2

1. Les nombres à virgule ne sont pas exacts. En PHP, `0.1 + 0.2 == 0.3` donne `false`. L'ordinateur garde 0.30000000000000004. Avec des entiers, le calcul est toujours juste.
2. Avec une suppression, on perd des informations. Exemple 1 : le montant payé. Exemple 2 : la date d'annulation et le remboursement. Avec le statut « annulee », on garde tout.
3. Avec la date en paramètre, le test donne toujours le même résultat. On peut aussi tester une autre date, par exemple 2026-03-06 (cas N2-14).
