# Suivi — TP Webservices REST avec versions

**Binôme** : ETU004291 / ETU004290
**Classe / promotion** : L3 / P18
**Dépôt Git** : https://github.com/MirantoChristinah/ETU004290-ETU004291-Clinique-Veterinaire

> Remplissez ce fichier au fil du TP, après chaque partie. Il sera récupéré en fin de séance.
> Statuts possibles : `À faire` · `En cours` · `Fait` · `Bloqué`

---

## 1. Avancement

| Partie | Intitulé | Statut | Temps passé (min) | Commit (hash court) |
|--------|----------|--------|-------------------|---------------------|
| 0 | Préparation | `Fait` | 15min | 5c0f284 |
| 1 | Isoler le modèle | `Fait` | 15min | 5c0f284 |
| 2 | Première route API v1 | `Fait` | 17min | 687568e |
| 3 | Codes HTTP et erreurs JSON | `Fait` | 19min | e857881 |
| 4 | POST, PUT, DELETE | `Fait` | 16min | 920ef00 |
| 5 | Validation et format d'erreur v1 | `Fait` | 20min | 003226c / 51d29df |
| 6 | Pourquoi versionner (exercice) | `Fait` | 15min | — (réponses dans le suivi) |
| 7 | Version 2 | `Fait` | 45min | 4daacea |
| 8 | Dépréciation de la v1 | `Fait` | 10min | 23a6f53 |
| 9 | Documentation | `Fait` | 20min | 6866636 |
| 10 | Facultatif | `Fait` | 30min | — (travail local) |

---

## 2. Preuves de fonctionnement

Collez, pour chaque partie terminée, la commande `curl` utilisée et les premières lignes de la réponse (code de statut compris).

### Partie 2 — `GET /api/v1/commandes`

```
(commande + réponse)

commande : curl -i http://localhost:8000/api/v1/commandes
reponse : HTTP/1.1 200 OK

miranto@hp:~/L3/MrRojo/ETU004290-ETU004291-Clinique-Veterinaire$  curl -i http://localhost:8000/api/v1/commandes
HTTP/1.1 200 OK
Host: localhost:8000
Date: Tue, 15 Dec 2026 07:41:12 GMT
Connection: close
X-Powered-By: PHP/8.2.12
Set-Cookie: vetcare_session=cmn5dd151qdi3nr7f8kc9of8h4; path=/; HttpOnly; SameSite=Lax
Expires: Thu, 19 Nov 1981 08:52:00 GMT
Cache-Control: no-store, no-cache, must-revalidate
Pragma: no-cache
X-Frame-Options: SAMEORIGIN
Content-Security-Policy: default-src 'self'; script-src 'self' 'nonce-d7a1b87011aede77f0ce9aa58998c3e1' 'strict-dynamic'; style-src 'self' 'nonce-d7a1b87011aede77f0ce9aa58998c3e1'; img-src 'self' data:;
X-XSS-Protection: 1; mode=block
X-Content-Type-Options: nosniff
Referrer-Policy: no-referrer-when-downgrade
Strict-Transport-Security: max-age=31536000; includeSubDomains; preload
Permissions-Policy: geolocation=()
Content-Type: application/json

[{"id":1,"client_id":1,"animal_id":1,"utilisateur_id":2,"date_commande":"2026-12-11 06:45:51","statut5000,"notes":"Consultation + antiparasitaire.","date_suppression":null,"date_creation":"2026-12-11 0626-12-11 06:45:51"},{"id":2,"client_id":2,"animal_id":3,"utilisateur_id":2,"date_commande":"2026-12-1ontant_total":8000,"notes":"Vermifuge \u00e0 r\u00e9cup\u00e9rer.","date_suppression":null,"date_create_modification":"2026-12-10 06:45:51"},{"id":3,"client_id":3,"animal_id":4,"utilisateur_id":1,"date_,"statut":"delivered","montant_total":47000,"notes":"Toilettage et alimentation.","date_suppression":8 06:45:51","date_modification":"2026-12-08 06:45:51"},{"id":4,"client_id":1,"animal_id":2,"utilisate12-01 06:45:51","statut":"cancelled","montant_total":10000,"notes":"Commande annul\u00e9e par le clieate_creation":"2026-12-01 06:45:51","date_modification":"2026-12-01 06:45:51"},{"id":5,"client_id":2,d":1,"date_commande":"2026-12-06 06:45:51","statut":"validated","montant_total":35000,"notes":"Comman.","date_suppression":"2026-12-10 06:45:51","date_creation":"2026-12-06 06:45:51","date_modification","client_id":5,"animal_id":6,"utilisateur_id":2,"date_commande":"2026-12-14 08:54:36","statut":"valides":null,"date_suppression":null,"date_creation":"2026-12-14 08:54:36","date_modification":"2026-12-1

```

### Partie 3 — 404 JSON

```
(commande + réponse)

commande : curl -i http://localhost:8000/api/v1/commandes/99999 
repinse :  HTTP/1.1 404 Not Found

miranto@hp:~/L3/MrRojo/ETU004290-ETU004291-Clinique-Veterinaire$ curl -i http://localhost:8000/api/v1/commandes/99999 
HTTP/1.1 404 Not Found
Host: localhost:8000
Date: Tue, 15 Dec 2026 08:07:41 GMT
Connection: close
X-Powered-By: PHP/8.2.12
Set-Cookie: vetcare_session=bj04533j2ljku4959n4gd296e7; path=/; HttpOnly; SameSite=Lax
Expires: Thu, 19 Nov 1981 08:52:00 GMT
Cache-Control: no-store, no-cache, must-revalidate
Pragma: no-cache
X-Frame-Options: SAMEORIGIN
Content-Security-Policy: default-src 'self'; script-src 'self' 'nonce-fc063b58eeda5569e6a615d399be0ab8' 'strict-dynamic'; style-src 'self' 'nonce-fc063b58eeda5569e6a615d399be0ab8'; img-src 'self' data:;
X-XSS-Protection: 1; mode=block
X-Content-Type-Options: nosniff
Referrer-Policy: no-referrer-when-downgrade
Strict-Transport-Security: max-age=31536000; includeSubDomains; preload
Permissions-Policy: geolocation=()
Content-Type: application/json

{"erreur":"Commande introuvable"}


commande : curl -i http://localhost:8000/api/v1/inconnu
reponse : HTTP/1.1 404 Not Found

miranto@hp:~/L3/MrRojo/ETU004290-ETU004291-Clinique-Veterinaire$ curl -i http://localhost:8000/api/v1/inconnu
HTTP/1.1 404 Not Found
Host: localhost:8000
Date: Tue, 15 Dec 2026 08:29:39 GMT
Connection: close
X-Powered-By: PHP/8.2.12
Set-Cookie: vetcare_session=od4utkrs2fj0a63edvo1tumjsl; path=/; HttpOnly; SameSite=Lax
Expires: Thu, 19 Nov 1981 08:52:00 GMT
Cache-Control: no-store, no-cache, must-revalidate
Pragma: no-cache
X-Frame-Options: SAMEORIGIN
Content-Security-Policy: default-src 'self'; script-src 'self' 'nonce-ebcbf380e8ed7d7dcecbf9a99b30790d' 'strict-dynamic'; style-src 'self' 'nonce-ebcbf380e8ed7d7dcecbf9a99b30790d'; img-src 'self' data:;
X-XSS-Protection: 1; mode=block
X-Content-Type-Options: nosniff
Referrer-Policy: no-referrer-when-downgrade
Strict-Transport-Security: max-age=31536000; includeSubDomains; preload
Permissions-Policy: geolocation=()
Content-Type: application/json

{"erreur":"Route introuvable"}
```

### Partie 4 — POST / PUT / DELETE

```
(commandes + codes de statut obtenus)

commande : curl -i -X POST http://localhost:8000/api/v1/commandes \
reponse :  HTTP/1.1 201 Created

miranto@hp:~/L3/MrRojo/ETU004290-ETU004291-Clinique-Veterinaire$ curl -i -X POST http://localhost:8000/api/v1/commandes \
  -H "Content-Type: application/json" \
  -d '{"client_id":1,"animal_id":1,"utilisateur_id":1,"statut":"draft","notes":"Test API"}'
HTTP/1.1 201 Created
Host: localhost:8000
Date: Tue, 15 Dec 2026 08:40:46 GMT
Connection: close
X-Powered-By: PHP/8.2.12
Set-Cookie: vetcare_session=725jo6o1o8fgdgdkgh7fmmtv02; path=/; HttpOnly; SameSite=Lax
Expires: Thu, 19 Nov 1981 08:52:00 GMT
Cache-Control: no-store, no-cache, must-revalidate
Pragma: no-cache
X-Frame-Options: SAMEORIGIN
Content-Security-Policy: default-src 'self'; script-src 'self' 'nonce-fceadd3e51cd7bfc08659b976116957e' 'strict-dynamic'; style-src 'self' 'nonce-fceadd3e51cd7bfc08659b976116957e'; img-src 'self' data:;
X-XSS-Protection: 1; mode=block
X-Content-Type-Options: nosniff
Referrer-Policy: no-referrer-when-downgrade
Strict-Transport-Security: max-age=31536000; includeSubDomains; preload
Permissions-Policy: geolocation=()
Location: /api/v1/commandes/8
Content-Type: application/json

{"id":8,"client_id":1,"animal_id":1,"utilisateur_id":1,"date_commande":"2026-12-15 08:40:46","statut":"draft","montant_total":0,"notes":"Test API","date_suppression":null,"date_creation":"2026-12-15 08:40:46","date_modification":"2026-12-15 08:40:46"}


commande :
curl -i -X PUT http://localhost:8000/api/v1/commandes/3 \
  -H "Content-Type: application/json" \
  -d '{"client_id":1,"animal_id":1,"statut":"validated","notes":"Modifiee"}'
reponse : HTTP/1.1 200 OK

miranto@hp:~/L3/MrRojo/ETU004290curl -i -X PUT http://localhost:8000/api/v1/commandes/3 \alhost:8000/api/v1/commandes/2 \
  -H "Content-Type: application/json" \
  -d '{"client_id":1,"animal_id":1,"statut":"validated","notes":"Modifiee"}'
HTTP/1.1 200 OK
Host: localhost:8000
Date: Tue, 15 Dec 2026 08:44:03 GMT
Connection: close
X-Powered-By: PHP/8.2.12
Set-Cookie: vetcare_session=suumdvv0sf7e69ndbq3f2vlb6u; path=/; HttpOnly; SameSite=Lax
Expires: Thu, 19 Nov 1981 08:52:00 GMT
Cache-Control: no-store, no-cache, must-revalidate
Pragma: no-cache
X-Frame-Options: SAMEORIGIN
Content-Security-Policy: default-src 'self'; script-src 'self' 'nonce-a95b0b1f3366a2b645f86c14453dbcca' 'strict-dynamic'; style-src 'self' 'nonce-a95b0b1f3366a2b645f86c14453dbcca'; img-src 'self' data:;
X-XSS-Protection: 1; mode=block
X-Content-Type-Options: nosniff
Referrer-Policy: no-referrer-when-downgrade
Strict-Transport-Security: max-age=31536000; includeSubDomains; preload
Permissions-Policy: geolocation=()
Content-Type: application/json

{"id":3,"client_id":1,"animal_id":1,"utilisateur_id":1,"date_commande":"2026-12-08 06:45:51","statut":"validated","montant_total":47000,"notes":"Modifiee","date_suppression":null,"date_creation":"2026-12-08 06:45:51","date_modification":"2026-12-08 06:45:51"}miranto@hp:~/L3/MrRojo/ETU004290-ETU004291-Clinique-Veterinaire$ 


commande :  curl -i -X DELETE http://localhost:8000/api/v1/commandes/2
reponse : HTTP/1.1 204 No Content

miranto@hp:~/L3/MrRojo/ETU004290-ETU004291-Clinique-Veterinaire$ curl -i -X DELETE http://localhost:8000/api/v1/commandes/2
HTTP/1.1 204 No Content
Host: localhost:8000
Date: Tue, 15 Dec 2026 08:33:15 GMT
Connection: close
X-Powered-By: PHP/8.2.12
Set-Cookie: vetcare_session=8lvogsl3k6q0tie5tlfltkk1st; path=/; HttpOnly; SameSite=Lax
Expires: Thu, 19 Nov 1981 08:52:00 GMT
Cache-Control: no-store, no-cache, must-revalidate
Pragma: no-cache
X-Frame-Options: SAMEORIGIN
Content-Security-Policy: default-src 'self'; script-src 'self' 'nonce-5d267874385ed181e4c36fa6f075cbd2' 'strict-dynamic'; style-src 'self' 'nonce-5d267874385ed181e4c36fa6f075cbd2'; img-src 'self' data:;
X-XSS-Protection: 1; mode=block
X-Content-Type-Options: nosniff
Referrer-Policy: no-referrer-when-downgrade
Strict-Transport-Security: max-age=31536000; includeSubDomains; preload
Permissions-Policy: geolocation=()
Content-type: text/html; charset=UTF-8

 
```

### Partie 5 — Validation (400)

```
(commande + réponse)
commande:
curl -i -X POST http://localhost:8000/api/v1/commandes \
  -H "Content-Type: application/json" -d '{"client":"","montant":-5}'

reponse:
HTTP/1.1 400 Bad Request
Content-Type: application/json

{"erreur":"client : obligatoire"}
```

> La validation est commune (`CommandeModel::valider()`), utilisée par POST/PUT v1 et v2 (format d'erreur différent selon la version).

## Partie 7 — Liste v2 avec pagination et filtre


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

### Réponses aux questions

1. **Pourquoi pas dupliquer le SQL entre v1 et v2 ?** Les deux versions appellent le même `CommandeModel` (SQL/validation centralisés) ; seuls le contrôleur et le présentateur de chaque version formatent la réponse.
2. **Où modifier une nouvelle règle de validation ? Combien de fichiers ?** Dans `CommandeModel::valider()` (1 fichier). v1, v2 (et le web) l’utilisent déjà ; seul le format de réponse d’erreur diffère par contrôleur.
3. **Quel changement du cahier aurait pu être ajouté à la v1 sans la casser ? Pourquoi pas fait ?** Le filtre `?statut=` (paramètre facultatif) est compatible sans casser le comportement par défaut ; on l’a réservé à la v2 pour garder la v1 figée comme référence de non-régression et parce que la pagination/enveloppe `meta` change la forme de réponse.

### Partie 8 — En-têtes de dépréciation sur la v1

```bash
curl -i http://localhost:8000/api/v1/commandes | head -n 20
```

```http
HTTP/1.1 200 OK
Content-Type: application/json
X-API-Version: 2
Deprecation: true
Sunset: Wed, 30 Jun 2027 23:59:59 GMT
Link: </api/v2>; rel="successor-version"

[ ... corps JSON v1 inchangé ... ]
```

Vérification complémentaire : `GET /api/v9/commandes` → `404` JSON `{"erreur":"Route introuvable"}`.

### Partie 10 — Facultatif

```bash
# 1) Versions disponibles
curl -s http://localhost:8000/api

# 2) En-tête X-API-Version
curl -s -I http://localhost:8000/api/v2/commandes | grep X-API-Version

# 3) Négociation par Accept (en plus de l'URL)
curl -s -H "Accept: application/vnd.vetcare.v1+json" http://localhost:8000/api/commandes
curl -s -H "Accept: application/vnd.vetcare.v2+json" http://localhost:8000/api/commandes
```

Résultats (vérifiés) :
- `GET /api` → liste `v1` (dépréciée, sunset) et `v2` (stable).
- `X-API-Version: 2` présent sur les réponses.
- Négociation `Accept` : `vnd.vetcare.v1+json` renvoie le format v1 (+ en-têtes de dépréciation), `vnd.vetcare.v2+json` renvoie le format v2.
- Test contrat v1 : `tests/v1_contract.sh` (échoue si un champ/format v1 change).
- OpenAPI + Swagger UI : `docs/openapi.yaml`, `public/openapi.yaml`, `public/api-docs.html` (ouvrir `/api-docs.html`).

---

## 3. Exercice de la partie 6 : classement des changements

| # | Changement | Compatible ou cassant | Justification (1 phrase) |
|---|------------|-----------------------|--------------------------|
| 1 | Ajouter le champ `email` | Compatible | Les anciens clients peuvent continuer à fonctionner sans utiliser ce nouveau champ. |
| 2 | Renommer `date_cmd` en `date_commande` | Cassant | Les anciens clients ne trouvent plus le champ `date_cmd`. |
| 3 | Transformer `montant` en objet `{valeur, devise}` | Cassant | Le montant n'est plus un nombre, donc les anciens clients ne peuvent plus le traiter de la même façon. |
| 4 | Ajouter le paramètre facultatif `?statut=` | Compatible | Les anciens clients peuvent continuer à utiliser l'API sans ce nouveau paramètre. |
| 5 | Mettre la liste dans un objet `{ "data": [...] }` | Cassant | Les anciens clients attendent une liste, mais reçoivent maintenant un objet. |
| 6 | Renvoyer 404 au lieu d'une liste vide | Cassant | Les anciens clients attendent une réponse 200, mais reçoivent maintenant une erreur 404. |

---

## 4. Questions de réflexion

**Partie 2 — Que renvoie l'API quand la table est vide ? Est-ce du JSON valide ?**

 CommandeModel::lister() fait SELECT * FROM commandes ORDER BY id puis fetchAll(PDO::FETCH_ASSOC), qui renvoie [] s'il n'y a aucune ligne. Flight::json($liste) renvoie donc un corps [] avec 200 et Content-Type: application/json. Oui, c'est du JSON valide (un tableau vide).

…

**Partie 7 — Pourquoi n'est-il pas nécessaire de dupliquer le SQL entre la v1 et la v2 ?**

Parce que les deux versions appellent les mêmes méthodes de `CommandeModel` (`lister`, `compter`, `trouver`, `creer`, `modifier`, `supprimer`). Le SQL vit à un seul endroit ; seuls les contrôleurs et les présentateurs changent la forme de la réponse (enveloppe, noms de champs, types).

…

**Partie 7 — Où modifier le code si une nouvelle règle de validation apparaît ? Combien de fichiers sont concernés ?**

Dans `CommandeModel::valider()` : un seul fichier. Les contrôleurs v1 et v2 (et le formulaire web) l'appellent déjà, donc la nouvelle règle s'applique partout. Il faudrait un second fichier seulement si le format de la réponse d'erreur devait aussi changer.

…
**Partie 7 — Quel changement du cahier aurait pu être ajouté à la v1 sans la casser ? Pourquoi ne l'a-t-on pas fait ?**

Le filtre facultatif `?statut=...` (et la pagination facultative) : sans paramètre, la réponse est identique, donc c'est compatible. On ne l'a pas ajouté à la v1 parce que l'énoncé impose que la v1 reste figée comme référence de non-régression, et que la pagination change la forme de la réponse (`meta`) : elle est donc réservée à la v2.

…

---

## 5. Test de non-régression de la v1

| Appel testé | Réponse identique avant/après la v2 ? (oui/non) | Si non, correction apportée |
|-------------|-----------------------------------------------|-----------------------------|
| Liste | oui | — |
| Un élément | oui | — |
| Élément inexistant (404) | oui | — |
| Création | oui (testé hors script de ref car écriture) | — |
| Validation (400) | oui | — |
| Suppression | oui (testé hors script de ref car écriture) | — |
| Route inconnue / JSON invalide / PUT 404 | oui | — |



### Test de non-régression

`tests/v1.sh` enregistre 7 réponses v1 (liste, lecture, 404, route inconnue, validation, JSON invalide, PUT 404) dans un dossier. La référence est conservée dans `tests/reference-v1/`.

```bash
BASE=http://127.0.0.1:8123/api/v1 ./tests/v1.sh /tmp/v1-apres
diff -r tests/reference-v1 /tmp/v1-apres
```

Résultat : `diff` vide → **la v1 est identique octet pour octet** après la partie 7.

---

## 6. Difficultés rencontrées
| Partie | Difficulté | Solution trouvée (ou question restée ouverte) |
|--------|------------|-----------------------------------------------|
| 4 | La réponse 204 envoyait parfois un corps ou un mauvais type de contenu selon le serveur. | Utiliser `status(204)` puis `send()` sans envoyer de contenu JSON. |
| 7 | Ajouter la pagination et les filtres sans modifier le fonctionnement de la v1. | Utiliser des paramètres facultatifs (`$statut`, `$limite`, `$decalage`) avec des valeurs par défaut pour garder le fonctionnement de la v1. |
| 8 | Erreur 500 sur `/api/v1` à cause du middleware non chargé et du groupe v1 déclaré deux fois. | Corriger `app/api/routes.php` en chargeant le middleware avec `require` et en déclarant un seul groupe `/api/v1`. |

---

## 7. Usage de l'IA

L'IA est autorisée. Notez chaque usage significatif.

| Partie | Outil utilisé | Demande formulée (résumé) | Réponse utilisée telle quelle, adaptée ou rejetée ? | Vérification faite (test, lecture, curl) |
|--------|---------------|---------------------------|------------------------------------------------------|-------------------------------------------|
| 7 | claude code | Structurer le contrôleur v2 (enveloppe data/meta, pagination, filtre) | Adaptée au schéma réel `commandes` du projet | `curl` sur `/api/v2/commandes?...` + comparaison v1 |
| 8 | claude code | Diagnostiquer le 500 sur `/api/v1` et appliquer le middleware de dépréciation | Adaptée (correction du group imbriqué / require manquant) | `php -l`, `curl -i` (headers Deprecation/Sunset/Link), 404 JSON sur `/api/v9` |
| 10 | claude code | Ajouter GET /api, X-API-Version, négociation Accept, test contrat v1, OpenAPI+Swagger | Adaptée/vérifiée | `curl /api`, `curl -H Accept:... /api/commandes`, script contrat |

Question : citez une proposition de l'IA que vous avez dû corriger, et expliquez l'erreur.

> Lors de la partie 8, le middleware était instancié dans un groupe `/api/v1` imbriqué en double et sans `require` de la classe `DeprecationMiddleware` dans `routes.php`, ce qui provoquait une erreur fatale (500) sur toutes les requêtes. Correction : un seul groupe v1 avec le middleware en 3e argument et `require_once` explicite.

---

## 8. Répartition du travail dans le binôme

| Membre | Parties principalement réalisées | Parties relues ou testées pour l'autre |
|--------|----------------------------------|----------------------------------------|
| ETU004291 | **Partie 0 – Préparation :** création de la branche Git, du tag `v0` et vérification du fonctionnement de l'application.<br>**Partie 1 – Isoler le modèle :** extraction des requêtes SQL dans `CommandeModel.php` et adaptation des routes web.<br>**Partie 2 – Première route API v1 :** création des routes `/api/v1`, du contrôleur V1 et récupération des commandes au format JSON.**Partie 5 – Validation et format d'erreur v1 :** mise en place de la validation commune des données et gestion des erreurs.<br>**Partie 6 – Pourquoi versionner ? :** étude des changements compatibles et cassants, ainsi que des stratégies de versionnement.<br>**Partie 7 – Version 2 :** participation à la création de la v2, notamment la pagination, les filtres et les tests de non-régression.<br>**Tests :** vérification du fonctionnement des routes et des deux versions de l'API. | Relecture et vérification des parties 3,4,8,9 ,10. |
| ETU004290 |<br>**Partie 3 – Codes HTTP :** gestion des réponses HTTP, des erreurs 404 et des réponses JSON.<br>**Partie 4 – Écriture :** implémentation des opérations POST, PUT et DELETE. <br>**Partie 8 – Retrait de la v1 :** création du middleware de dépréciation et ajout des en-têtes HTTP.<br>**Partie 9 – Documentation :** rédaction du fichier `docs/API.md` et présentation des routes, des réponses et des différences entre les versions.<br>**Partie 10 – Améliorations facultatives :** étude et réalisation éventuelle des fonctionnalités supplémentaires. | Relecture et vérification des parties 1,5,6,7|

---

## 9. Bilan

**Trois notions retenues :**

1. Séparer modèle / contrôleur / présentation permet de réutiliser la même logique métier (SQL + validation) pour le web et plusieurs versions d'API.
2. Versionner une API (ici par URL) et distinguer changements compatibles/cassants évite de casser les clients existants.
3. La dépréciation doit être annoncée (en-têtes `Deprecation`, `Sunset`, `Link`) et vérifiée par des tests de non-régression avant retrait.

**Une chose à améliorer dans votre API si vous aviez deux heures de plus :**

Ajouter une authentification API (JWT) cohérente sur les routes `/api/*` 

