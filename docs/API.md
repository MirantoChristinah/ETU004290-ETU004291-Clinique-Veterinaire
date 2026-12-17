# API Commandes — VetCare

Documentation des webservices REST de la ressource **commandes**.

- Base URL : `http://localhost:8000`
- Format : JSON (`Content-Type: application/json`)
- Les réponses d'erreur sous `/api/*` sont toujours en JSON (y compris 404 route inconnue).
- Les pages web (`/commandes`, etc.) et l'API partagent le même modèle (`app/models/CommandeModel.php`).

## Versions

| Version | Statut | Base | Remarques |
|---------|--------|------|-----------|
| v1 | **Dépréciée** | `/api/v1` | Maintenue jusqu'au retrait. En-têtes `Deprecation`/`Sunset`/`Link` présents. |
| v2 | **Stable** | `/api/v2` | Version recommandée. |

---

## 1. Routes — v1 (`/api/v1`)

| Verbe | Route | Description | Codes |
|-------|-------|-------------|-------|
| GET | `/api/v1/commandes` | Lister toutes les commandes | 200 |
| GET | `/api/v1/commandes/{id}` | Lire une commande | 200, 404 |
| POST | `/api/v1/commandes` | Créer une commande | 201, 400 |
| PUT | `/api/v1/commandes/{id}` | Modifier une commande | 200, 400, 404 |
| DELETE | `/api/v1/commandes/{id}` | Supprimer une commande | 204, 404 |

### GET `/api/v1/commandes` — liste

```bash
curl -i http://localhost:8000/api/v1/commandes
```

```
http  % Total    % Received % Xferd  Average Speed   Time    Time     Time  Current
                                 Dload  Upload   Total   Spent    Left  Speed
100  1076    0  1076    0     0  41807      0 --:--:-- --:--:-- --:--:-- 43040
HTTP/1.1 200 OK
Host: localhost:8000
Date: Thu, 17 Dec 2026 03:23:01 GMT
Connection: close
X-Powered-By: PHP/8.2.12
Set-Cookie: vetcare_session=8bqhf5cogaane7t1ndg9k592qg; path=/; HttpOnly; SameSite=Lax
Expires: Thu, 19 Nov 1981 08:52:00 GMT
Cache-Control: no-store, no-cache, must-revalidate
Pragma: no-cache
X-Frame-Options: SAMEORIGIN
Content-Security-Policy: default-src 'self'; script-src 'self' 'nonce-a5a1637de1730eb05da79753ee31d0e4' 'strict-dynamic'; style-src 'self' 'nonce-a5a1637de1730eb05da79753ee31d0e4'; img-src 'self' data:;
X-XSS-Protection: 1; mode=block
X-Content-Type-Options: nosniff
Referrer-Policy: no-referrer-when-downgrade
Strict-Transport-Security: max-age=31536000; includeSubDomains; preload
Permissions-Policy: geolocation=()
Deprecation: true
Sunset: Wed, 30 Jun 2027 23:59:59 GMT
Link: </api/v2>; rel="successor-version"
Content-Type: application/json

```

```json
[
  {
    "id": 1,
    "client_id": 1,
    "animal_id": 1,
    "utilisateur_id": 2,
    "date_commande": "2026-12-11 06:45:51",
    "statut": "validated",
    "montant_total": 65000,
    "notes": "Consultation + antiparasitaire.",
    "date_suppression": null,
    "date_creation": "2026-12-11 06:45:51",
    "date_modification": "2026-12-11 06:45:51"
  }
]
```

> La v1 renvoie les champs bruts de la table (tableau JSON à la racine, sans enveloppe).

### GET `/api/v1/commandes/{id}` — lecture

```bash
curl -i http://localhost:8000/api/v1/commandes/1
```

```http
HTTP/1.1 200 OK
Content-Type: application/json
```

```json
{
  "id": 1,
  "client_id": 1,
  "animal_id": 1,
  "utilisateur_id": 2,
  "date_commande": "2026-12-11 06:45:51",
  "statut": "validated",
  "montant_total": 65000,
  "notes": "Consultation + antiparasitaire.",
  "date_suppression": null,
  "date_creation": "2026-12-11 06:45:51",
  "date_modification": "2026-12-11 06:45:51"
}
```

Cas introuvable :

```bash
curl -i http://localhost:8000/api/v1/commandes/99999
```

```http
HTTP/1.1 404 Not Found
Content-Type: application/json
```

```json
{"erreur":"Commande introuvable"}
```

### POST `/api/v1/commandes` — création

```bash
curl -i -X POST http://localhost:8000/api/v1/commandes \
  -H "Content-Type: application/json" \
  -d '{"client_id":1,"animal_id":1,"utilisateur_id":1,"statut":"draft","notes":"Test API"}'
```

```http
HTTP/1.1 201 Created
Location: /api/v1/commandes/8
Content-Type: application/json
```

```json
{
  "id": 8,
  "client_id": 1,
  "animal_id": 1,
  "utilisateur_id": 1,
  "date_commande": "2026-12-15 08:40:46",
  "statut": "draft",
  "montant_total": 0,
  "notes": "Test API",
  "date_suppression": null,
  "date_creation": "2026-12-15 08:40:46",
  "date_modification": "2026-12-15 08:40:46"
}
```

Erreur de validation (format v1 : message simple) :

```bash
curl -i -X POST http://localhost:8000/api/v1/commandes \
  -H "Content-Type: application/json" \
  -d '{"client":"","montant":-5}'
```

```http
HTTP/1.1 400 Bad Request
Content-Type: application/json
```

```json
{"erreur":"client : obligatoire"}
```

### PUT `/api/v1/commandes/{id}` — modification

```bash
curl -i -X PUT http://localhost:8000/api/v1/commandes/3 \
  -H "Content-Type: application/json" \
  -d '{"client_id":1,"animal_id":1,"statut":"validated","notes":"Modifiee"}'
```

```http
HTTP/1.1 200 OK
Content-Type: application/json
```

```json
{
  "id": 3,
  "client_id": 1,
  "animal_id": 1,
  "utilisateur_id": 1,
  "date_commande": "2026-12-08 06:45:51",
  "statut": "validated",
  "montant_total": 47000,
  "notes": "Modifiee",
  "date_suppression": null,
  "date_creation": "2026-12-08 06:45:51",
  "date_modification": "2026-12-08 06:45:51"
}
```

Retourne `404` si l'id n'existe pas, `400` si le corps est invalide.

### DELETE `/api/v1/commandes/{id}` — suppression

```bash
curl -i -X DELETE http://localhost:8000/api/v1/commandes/2
```

```http
HTTP/1.1 204 No Content
```

(aucun corps). Retourne `404` si l'id n'existe pas.

### Erreurs communes (v1)

- Route inconnue sous `/api` :

```bash
curl -i http://localhost:8000/api/v1/inconnu
```

```json
{"erreur":"Route introuvable"}
```

- Corps JSON invalide : `400` avec `{"erreur":"Corps JSON invalide"}`.

---
## 2. Routes — v2 (`/api/v2`)

| Verbe | Route | Description | Codes |
|-------|-------|-------------|-------|
| GET | `/api/v2/commandes` | Lister (paginé, filtrable) | 200 |
| GET | `/api/v2/commandes/{id}` | Lire une commande | 200, 404 |
| POST | `/api/v2/commandes` | Créer une commande | 201, 400 |
| PUT | `/api/v2/commandes/{id}` | Modifier une commande | 200, 400, 404 |
| DELETE | `/api/v2/commandes/{id}` | Supprimer une commande | 204, 404 |

Paramètres de liste (query string) :

| Paramètre | Type | Défaut | Description |
|-----------|------|--------|-------------|
| `page` | entier | 1 | Numéro de page (>= 1) |
| `limite` | entier | 10 | Taille de page (1..100) |
| `statut` | chaîne | *(aucun)* | Filtre exact sur le statut (`draft`, `validated`, `delivered`, `cancelled`) |

### GET `/api/v2/commandes` — liste paginée/filtrée

```bash
curl -s "http://localhost:8000/api/v2/commandes?page=1&limite=5&statut=validated"
```

```json
{
  "data": [
    {
      "id": 1,
      "client": "Client #1",
      "montant": {"valeur": 65000, "devise": "MGA"},
      "statut": "validated",
      "date_commande": "2026-12-11"
    },
    {
      "id": 5,
      "client": "Client #2",
      "montant": {"valeur": 35000, "devise": "MGA"},
      "statut": "validated",
      "date_commande": "2026-12-06"
    }
  ],
  "meta": {"page": 1, "limite": 5, "total": 2}
}
```

Filtre sans résultat :

```bash
curl -s "http://localhost:8000/api/v2/commandes?statut=payee"
```

```json
{"data":[],"meta":{"page":1,"limite":10,"total":0}}
```

### GET `/api/v2/commandes/{id}` — lecture

```bash
curl -s http://localhost:8000/api/v2/commandes/1
```

```json
{
  "data": {
    "id": 1,
    "client": "Client #1",
    "montant": {"valeur": 65000, "devise": "MGA"},
    "statut": "validated",
    "date_commande": "2026-12-11"
  }
}
```

Ressource introuvable :

```bash
curl -i http://localhost:8000/api/v2/commandes/99999
```

```http
HTTP/1.1 404 Not Found
Content-Type: application/json
```

```json
{"erreur":{"code":"INTROUVABLE","message":"Commande introuvable","champs":{}}}
```

### POST `/api/v2/commandes` — création

```bash
curl -i -X POST http://localhost:8000/api/v2/commandes \
  -H "Content-Type: application/json" \
  -d '{"client_id":1,"animal_id":1,"utilisateur_id":1,"statut":"draft","notes":"Test API v2"}'
```

```http
HTTP/1.1 201 Created
Location: /api/v2/commandes/9
Content-Type: application/json
```

```json
{
  "data": {
    "id": 9,
    "client": "Client #1",
    "montant": {"valeur": 0, "devise": "MGA"},
    "statut": "draft",
    "date_commande": "2026-12-15"
  }
}
```

Erreur de validation (format v2 : détail par champ) :

```bash
curl -i -X POST http://localhost:8000/api/v2/commandes \
  -H "Content-Type: application/json" \
  -d '{"client":"","montant":-5}'
```

```http
HTTP/1.1 400 Bad Request
Content-Type: application/json
```

```json
{
  "erreur": {
    "code": "VALIDATION",
    "message": "Données invalides",
    "champs": {
      "client": "obligatoire",
      "montant": "entier positif attendu"
    }
  }
}
```

### PUT `/api/v2/commandes/{id}` — modification

```bash
curl -i -X PUT http://localhost:8000/api/v2/commandes/3 \
  -H "Content-Type: application/json" \
  -d '{"client_id":1,"animal_id":1,"statut":"validated","notes":"Modifiee"}'
```

```http
HTTP/1.1 200 OK
Content-Type: application/json
```

```json
{
  "data": {
    "id": 3,
    "client": "Client #1",
    "montant": {"valeur": 47000, "devise": "MGA"},
    "statut": "validated",
    "date_commande": "2026-12-08"
  }
}
```

Retourne `404` (`INTROUVABLE`) si l'id n'existe pas, `400` (`VALIDATION` / `JSON_INVALIDE`) si les données sont invalides.

### DELETE `/api/v2/commandes/{id}` — suppression

```bash
curl -i -X DELETE http://localhost:8000/api/v2/commandes/2
```

```http
HTTP/1.1 204 No Content
```

(aucun corps). Retourne `404` (`INTROUVABLE`) si l'id n'existe pas.

### Erreurs communes (v2)

Format d'erreur structuré :

```json
{"erreur":{"code":"...","message":"...","champs":{...}}}
```

Codes d'erreur utilisés : `INTROUVABLE` (404), `VALIDATION` (400), `JSON_INVALIDE` (400), `DONNEES_INVALIDES` (400).

---
## 3. Différences v1 / v2

| # | Changement | v1 | v2 |
|---|------------|----|----|
| 1 | Enveloppe de la réponse | `[ {...}, {...} ]` (tableau brut) | `{ "data": [...], "meta": {...} }` (liste) / `{ "data": {...} }` (ressource) |
| 2 | Nom du champ date | `date_cmd` (champ brut base : `date_commande` complet) | `date_commande` (date normalisée `AAAA-MM-JJ`) |
| 3 | Forme du montant | `montant_total` : nombre entier (`65000`) | `montant` : objet `{ "valeur": 65000, "devise": "MGA" }` |
| 4 | Pagination | aucune | `?page=1&limite=10` + `meta.page`, `meta.limite`, `meta.total` |
| 5 | Filtre | aucun | `?statut=...` (ex. `validated`) |
| 6 | Format d'erreur | `{ "erreur": "message" }` | `{ "erreur": { "code": "...", "message": "...", "champs": {...} } }` |

> Le modèle (`CommandeModel`) est commun : v1 et v2 appellent le même SQL/validation, seuls les présentateurs (`CommandePresenterV1` / `CommandePresenterV2`) et les contrôleurs changent.

## 4. Calendrier (v1)

| Événement | Date | Détail |
|-----------|------|--------|
| Dépréciation de la v1 | 2026-12-15 (mise en place) | La v1 reste fonctionnelle mais renvoie les en-têtes `Deprecation: true` et `Link: </api/v2>; rel="successor-version"`. |
| Retrait (Sunset) de la v1 | **Wed, 30 Jun 2027 23:59:59 GMT** | Après cette date, `/api/v1/*` pourra être supprimé. Migrer vers v2 avant cette échéance. |

En-têtes présents sur les réponses v1 :

```http
Deprecation: true
Sunset: Wed, 30 Jun 2027 23:59:59 GMT
Link: </api/v2>; rel="successor-version"
```

## 5. Migration v1 → v2 (conseil)

1. Changer la base d'URL de `/api/v1` vers `/api/v2`.
2. Lire les listes via `response.data` (et la pagination via `response.meta`), au lieu d'un tableau racine.
3. Remplacer `date_cmd`/champ date brut par `date_commande`, et lire le montant via `montant.valeur` (devise `montant.devise`, MGA).
4. Adapter la gestion d'erreurs au format structuré (`erreur.code`, `erreur.message`, `erreur.champs`).
5. Tester les appels de liste avec `?page=&limite=&statut=` puis supprimer les dépendances au format v1 avant le 2027-06-30.
