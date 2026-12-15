# Suivi du TP — Webservices REST avec versions (FlightPHP)

> Binôme : fandresenaloic4-web (ETU004291) et MirantoChristinah (ETU004290)
> Dépôt : https://github.com/MirantoChristinah/ETU004290-ETU004291-Clinique-Veterinaire

Serveur utilisé pour les essais :

```bash
php -S 127.0.0.1:8123 -t public public/router.php
# BASE=http://127.0.0.1:8123
```

---

## Partie 7 — Liste v2 avec pagination et filtre

### Ce qui a été mis en place

| # | Changement v2 | Où |
|---|---|---|
| 1 | Enveloppe `{ "data": [...], "meta": {...} }` | `app/api/v2/CommandeControllerV2.php` |
| 2 | `date_cmd` → `date_commande` | `app/api/v2/CommandePresenterV2.php` |
| 3 | `montant` : `15000` → `{ "valeur": 15000, "devise": "MGA" }` | `app/api/v2/CommandePresenterV2.php` |
| 4 | Pagination `?page=1&limite=10` + `meta` | contrôleur v2 + `CommandeModel::lister()` / `compter()` |
| 5 | Filtre `?statut=...` | contrôleur v2 + `CommandeModel::lister()` / `compter()` |
| 6 | Erreur `{ "erreur": { "code", "message", "champs" } }` | `Reponse::erreurDetail()` |

Le modèle reste unique : `CommandeModel::lister(?string $statut = null, ?int $limite = null, int $decalage = 0)` et `compter(?string $statut = null)`. Sans paramètres, la v1 se comporte exactement comme avant.

### Commandes et réponses

Toutes les commandes ci-dessous ont été lancées sur la base de démonstration (`database/clinique.db`). Les statuts réels de notre application sont `draft`, `validated`, `delivered` et `cancelled` (le `payee` de l'énoncé n'existe pas dans notre schéma).

**1. Liste v2 paginée et filtrée**

```bash
curl -s "$BASE/api/v2/commandes?page=1&limite=5&statut=validated"
```

```json
{"data":[{"id":1,"client":"Client #1","montant":{"valeur":65000,"devise":"MGA"},"statut":"validated","date_commande":"2026-12-11"},{"id":5,"client":"Client #2","montant":{"valeur":35000,"devise":"MGA"},"statut":"validated","date_commande":"2026-12-06"}],"meta":{"page":1,"limite":5,"total":2}}
```

**2. Deuxième page, deux éléments**

```bash
curl -s "$BASE/api/v2/commandes?page=2&limite=2"
```

```json
{"data":[{"id":3,"client":"Client #3","montant":{"valeur":47000,"devise":"MGA"},"statut":"delivered","date_commande":"2026-12-08"},{"id":4,"client":"Client #1","montant":{"valeur":10000,"devise":"MGA"},"statut":"cancelled","date_commande":"2026-12-01"}],"meta":{"page":2,"limite":2,"total":6}}
```

**3. Filtre sans résultat (`payee` n'existe pas chez nous)**

```bash
curl -s "$BASE/api/v2/commandes?statut=payee"
```

```json
{"data":[],"meta":{"page":1,"limite":10,"total":0}}
```

**4. Ressource introuvable (format d'erreur v2)**

```bash
curl -s -i "$BASE/api/v2/commandes/99999"
```

```http
HTTP/1.1 404 Not Found
```

```json
{"erreur":{"code":"INTROUVABLE","message":"Commande introuvable","champs":{}}}
```

**5. Données invalides (validation avec détail par champ)**

```bash
curl -s -i -X POST "$BASE/api/v2/commandes" \
  -H "Content-Type: application/json" -d '{"client":"","montant":-5}'
```

```http
HTTP/1.1 400 Bad Request
```

```json
{"erreur":{"code":"VALIDATION","message":"Donn\u00e9es invalides","champs":{"client":"obligatoire","montant":"entier positif attendu"}}}
```

**6. La v1 n'a pas changé**

```bash
curl -s "$BASE/api/v1/commandes"
```

```json
[{"id":1,"client_id":1,"animal_id":1,"utilisateur_id":2,"date_commande":"2026-12-11 06:21:08","statut":"validated","montant_total":65000,...}]
```

La v1 renvoie toujours les champs bruts de la base (aucune enveloppe, aucun renommage).

### Test de non-régression

`tests/v1.sh` enregistre 7 réponses v1 (liste, lecture, 404, route inconnue, validation, JSON invalide, PUT 404) dans un dossier. La référence est conservée dans `tests/reference-v1/`.

```bash
BASE=http://127.0.0.1:8123/api/v1 ./tests/v1.sh /tmp/v1-apres
diff -r tests/reference-v1 /tmp/v1-apres
```

Résultat : `diff` vide → **la v1 est identique octet pour octet** après la partie 7.

### Réponses aux questions

**1. Pourquoi n'est-il pas nécessaire de dupliquer le SQL entre la v1 et la v2 ?**

Parce que les deux versions appellent les mêmes méthodes de `CommandeModel` (`lister`, `compter`, `trouver`, `creer`, `modifier`, `supprimer`). Le SQL vit à un seul endroit ; seuls les contrôleurs et les présentateurs changent la forme de la réponse (enveloppe, noms de champs, types).

**2. Où modifier le code si une nouvelle règle de validation apparaît ? Combien de fichiers sont concernés ?**

Dans `CommandeModel::valider()` : un seul fichier. Les contrôleurs v1 et v2 (et le formulaire web) l'appellent déjà, donc la nouvelle règle s'applique partout. Il faudrait un second fichier seulement si le format de la réponse d'erreur devait aussi changer.

**3. Quel changement du cahier aurait pu être ajouté à la v1 sans la casser ? Pourquoi ne l'a-t-on pas fait ?**

Le filtre facultatif `?statut=...` (et la pagination facultative) : sans paramètre, la réponse est identique, donc c'est compatible. On ne l'a pas ajouté à la v1 parce que l'énoncé impose que la v1 reste figée comme référence de non-régression, et que la pagination change la forme de la réponse (`meta`) : elle est donc réservée à la v2.

---

## Partie 6 — Compatible ou cassant ? (exercice)

| # | Changement | Verdict | Justification |
|---|---|---|---|
| 1 | Ajouter le champ `email` | Compatible | Un client ignore les champs qu'il ne connaît pas. |
| 2 | Renommer `date_cmd` en `date_commande` | Cassant | Un client qui lit `date_cmd` ne trouve plus le champ. |
| 3 | `montant` devient `{ "valeur": ..., "devise": ... }` | Cassant | Le type change (nombre → objet). |
| 4 | Paramètre facultatif `?statut=payee` | Compatible | Sans le paramètre, la liste se comporte comme avant. |
| 5 | Entourer la liste de `{ "data": [...] }` | Cassant | Le tableau n'est plus à la racine de la réponse. |
| 6 | `404` au lieu de `200` + liste vide | Cassant | Le code de statut change ; le client doit gérer l'erreur. |
