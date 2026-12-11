# VetCare — Clinique vétérinaire

Application web de gestion d'une clinique vétérinaire réalisée dans le cadre
d'un projet étudiant en binôme.

- **Membres** : fandresenaloic4-web (ETU004291) et MirantoChristinah (ETU004290)
- **Technologies** : PHP 8, FlightPHP v3, SQLite 3, PDO, HTML/CSS, JavaScript
- **Interface** : français
- **Dépôt** : https://github.com/MirantoChristinah/ETU004290-ETU004291-Clinique-Veterinaire

## Fonctionnalités

### Authentification et comptes

- Inscription publique avec rôle `utilisateur` imposé côté serveur.
- Connexion avec `password_verify`, session régénérée et refus des comptes
  désactivés.
- Déconnexion uniquement en POST, protégée par un jeton CSRF.
- Vérification de l'adresse e-mail : lien envoyé à l'inscription, renvoi
  possible, changement d'adresse confirmé avant remplacement (l'ancienne
  adresse reste active jusque-là).
- Profil : modification du nom, changement d'adresse e-mail avec vérification
  et modification du mot de passe.
- Protection des routes par authentification et par rôle.
- Pages 403 et 404 personnalisées.

### Gestion de la clinique

- **Clients** : liste avec recherche, tri et pagination ; fiche détaillée avec
  animaux et commandes ; création et modification ; mise à la corbeille.
- **Animaux** : liste avec recherche, tri et pagination ; fiche détaillée ;
  création et modification ; rattachement à un client, une espèce et une race.
- **Produits et services** : catalogue avec recherche, filtres par catégorie et
  type, tri, pagination ; fiche détaillée ; création et modification ; stock et
  état actif/inactif ; catégories.
- **Commandes** : création et modification avec plusieurs lignes ; prix
  unitaire recopié au moment de la commande ; total recalculé à chaque
  modification ; filtres par statut et par date ; tri côté serveur ; détail.
- **Statuts de commande** : `draft` (brouillon), `validated` (validée),
  `delivered` (livrée), `cancelled` (annulée). Les transitions sont contrôlées :
  - `draft` → `validated` ou `cancelled` ;
  - `validated` → `delivered` ou `cancelled` ;
  - `delivered` et `cancelled` sont des états finaux.
- **Annulation** : le gestionnaire peut annuler une commande. Un utilisateur ne
  peut modifier que ses propres commandes.
- **Corbeille** : suppression logique avec `date_suppression` (équivalent de
  `deleted_at`). Le gestionnaire restaure les fiches. L'administrateur effectue
  la suppression définitive.
- **Historique** : journal des actions consultable par le gestionnaire ;
  historique des changements de statut affiché dans le détail d'une commande.
- **Tableau de bord** : choix de la période, commandes de la période, chiffre
  d'affaires, commandes en attente, clients actifs, alertes de stock, graphique
  de la période choisie et commandes récentes.

### Administration

- Gestion des comptes : création, modification, activation/désactivation.
- Gestion des rôles : les rôles système ne peuvent être ni renommés ni supprimés.
- Consultation du journal d'audit.
- Première administration créée uniquement en ligne de commande, sans route web.

## Rôles et droits

| Rôle | Droits principaux |
|---|---|
| Visiteur | inscription, connexion, mot de passe oublié |
| `utilisateur` | consulter les clients, animaux, produits et commandes ; créer et modifier ses clients, animaux et commandes ; gérer son profil |
| `gestionnaire` | droits de l'utilisateur + tableau de bord, produits, catégories, suppression/restauration, historique et corbeille |
| `administrateur` | tableau de bord, lecture des données métier, gestion des comptes et des rôles, journal d'audit, suppression définitive dans la corbeille |

Un utilisateur ne peut modifier que les commandes dont il est l'auteur. Le
gestionnaire peut modifier toutes les commandes. Les contrôles sont effectués
côté serveur.

## Comptes de démonstration

La base de démonstration se recrée avec `php bin/init-db.php --reset`.

| Rôle | E-mail | Mot de passe |
|---|---|---|
| Administrateur | `admin@vetcare.test` | `Admin1234!` |
| Gestionnaire | `gestion@vetcare.test` | `Admin1234!` |
| Utilisateur | `utilisateur@vetcare.test` | `Admin1234!` |
| Administrateur test | `admin@test.clinic` | `Admin1234!` |
| Client test | `user@test.clinic` | `Admin1234!` |

Ces comptes sont réservés à la démonstration locale.

## Installation

### Prérequis

- PHP 8.1 ou plus récent (testé avec PHP 8.4) ;
- extensions PHP : `pdo_sqlite`, `sqlite3`, `mbstring`, `json` ;
- Composer ;
- SQLite 3 (fourni avec PHP via `pdo_sqlite`).

### Mise en route rapide

```bash
# 1. Dépendances PHP
composer install

# 2. Configuration locale (si app/config/config.php n'existe pas)
cp app/config/config_sample.php app/config/config.php

# 3. Base SQLite + données de démonstration
php bin/init-db.php --reset

# 4. Serveur de développement
composer start
```

Ouvrir ensuite <http://localhost:8000>.

`composer start` exécute :

```bash
php -S localhost:8000 -t public public/router.php
```

Le routeur `public/router.php` est indispensable pour les URL sans extension
(`/clients`, `/commandes/1`, `/admin/journal`, …). Pour utiliser un autre port :

```bash
php -S localhost:8080 -t public public/router.php
```

### Initialiser ou réinitialiser la base

```bash
php bin/init-db.php
php bin/init-db.php --reset
```

- `php bin/init-db.php` crée `database/clinique.db` si elle n'existe pas.
- `--reset` supprime la base locale puis la recrée à partir de
  `database/schema.sql` et exécute `database/seed.sql`.

La base générée est ignorée par Git. Les comptes de démonstration sont décrits
plus haut.

### Créer un administrateur

Aucune route web ne permet de devenir administrateur.

```bash
php bin/creer-admin.php --email=admin@clinique.test --nom="Admin Principal"
```

Le mot de passe est demandé sans écho. Il peut aussi être fourni par
`VETCARE_ADMIN_PASSWORD` ou `--password=...`. Pour promouvoir un compte existant :

```bash
php bin/creer-admin.php --email=compte@example.test --nom="Compte" --promouvoir
```

### Dépannage

| Problème | Cause probable / solution |
|---|---|
| « Fichier de configuration introuvable » | Copier `app/config/config_sample.php` vers `app/config/config.php`. |
| « Base de données introuvable » | Lancer `php bin/init-db.php --reset`. |
| Les routes renvoient 404 | Démarrer avec `public/router.php` (ou activer `mod_rewrite` sous Apache). |
| Erreur d'écriture | Donner les droits d'écriture sur `database/` et `app/log/`. |
| Port 8000 déjà utilisé | Changer de port : `php -S localhost:8080 -t public public/router.php`. |
| Les e-mails ne partent pas | En développement, ils sont écrits dans `app/log/mail.log` (`mail.transport = log`). |

## Débogage

Par défaut, l'application n'affiche pas de trace technique au visiteur. Les
erreurs sont journalisées dans `app/log/`.

Pour activer la barre Tracy en développement :

```bash
VETCARE_DEBUG=1 php -S localhost:8000 -t public public/router.php
```

## Sécurité

- Requêtes SQL préparées.
- Échappement HTML via le helper `e()`.
- Jeton CSRF sur chaque formulaire POST.
- Redirection après POST (patron PRG), y compris après une erreur de validation.
- Messages d'erreur sans détail technique.
- Mots de passe hachés avec `password_hash`.
- Cookie de session `HttpOnly`, `SameSite=Lax`, `Secure` en HTTPS.
- Contrôle du rôle et de la propriété des commandes côté serveur.
- Protection générale contre le double envoi des formulaires côté navigateur.
- Suppression logique des données métier.

## Tests manuels

1. `GET /` redirige vers `/connexion`.
2. Créer un compte via `/inscription`, vérifier en base que le rôle est
   `utilisateur` et que `date_verification_email` est vide. Récupérer le lien
   de vérification dans `app/log/mail.log`, le visiter, puis se connecter.
3. Se connecter, puis se déconnecter via le bouton POST.
4. Tenter d'accéder à `/admin/comptes` avec un compte utilisateur → 403.
5. Avec un utilisateur, tenter de modifier la commande d'un autre compte → 403.
6. Créer une commande, modifier ses lignes, vérifier le recalcul du total.
7. Changer le statut d'une commande et vérifier les transitions autorisées
   ainsi que l'historique affiché dans le détail.
8. En gestionnaire, annuler une commande, puis la restaurer depuis la corbeille.
9. En administrateur, supprimer définitivement une fiche de la corbeille.
10. Vérifier les filtres de statut et de date sur `/commandes`.
11. Changer la période du tableau de bord et vérifier les indicateurs.
12. Tester `/hello-world/Bob`, `/api/produits` et `/produit/<id>`.

## Structure

```text
app/
  config/
    bootstrap.php
    config.php
    services.php
    routes.php
    routes/
  controllers/
  helpers/
  middlewares/
  models/
  views/
bin/
  init-db.php
  creer-admin.php
database/
  schema.sql
  seed.sql
  clinique.db        # généré localement, ignoré par Git
docs/
  charte.md          # charte graphique
  maquettes.md       # maquettes textuelles
  note-recherche.md  # recherche et sources
public/
  index.php
  router.php
  .htaccess
  assets/
```

## Documentation

- [Cahier des charges](cahier_des_charges_application.md)
- [Dix besoins fondamentaux](dix_besoins_fondamentaux.md)
- [Charte graphique](docs/charte.md)
- [Maquettes](docs/maquettes.md)
- [Note de recherche](docs/note-recherche.md)

## Routes historiques du squelette FlightPHP

| Route | Accès | Remarque |
|---|---|---|
| `GET /hello-world/@name` | public | démonstration conservée |
| `GET /produit/@id` | public | utilise la table `produits` |
| `GET /api/produits` | public | JSON des produits actifs |
| `GET /api/users` | administrateur | JSON des comptes |
| `GET /api/users/@id` | administrateur | JSON d'un compte |
| `POST /api/users/@id` | administrateur + CSRF | endpoint de démonstration |

## Déploiement Apache

Le `DocumentRoot` doit pointer vers le dossier `public/`. Le fichier
`public/.htaccess` réécrit les URL vers `public/index.php` ; le module
`mod_rewrite` doit être activé.

## E-mails en développement

Par défaut (`mail.transport = log`), les liens de réinitialisation et de
vérification sont écrits dans `app/log/mail.log` : aucun serveur SMTP n'est
nécessaire pour tester. Pour un envoi réel, passer `mail.transport` à `mail`
dans `app/config/config.php` et configurer le serveur SMTP de PHP.

## Limites connues

- Le projet est prévu pour un usage local ou une démonstration.
- L'envoi d'e-mails utilise `mail()` de PHP : un service SMTP doit être
  configuré pour une remise réelle. En développement, les messages sont
  journalisés dans `app/log/mail.log`.

## Fonctions non terminées / état (niveau 3, partie 2)

- **Traduction (lang)** : implémentée pour les libellés principaux (menu, actions, préférences) en français/anglais ; le reste des pages reste majoritairement en français.
- **Notifications** : activation/désactivation enregistrée côté serveur et appliquée aux alertes du tableau de bord ; pas de système de notification push/e-mail.
- **Anti-doublon réseau** : protection côté client (désactivation du bouton pendant l’envoi, pas de renvoi automatique, bouton « Réessayer » manuel) ; pas de jeton d’idempotence côté serveur.
- **Alertes stock** : seuil fixe (5 unités) défini dans la requête SQL ; non configurable par produit.
- **Hors ligne** : détection basée sur `navigator.onLine` (navigateur) ; ne couvre pas toutes les pannes côté serveur.
- **Corbeille** : vidage automatique non implémenté (suppression définitive manuelle par l’administrateur).
