# VetCare — Clinique vétérinaire

Application web de gestion d'une clinique vétérinaire réalisée dans le cadre
d'un projet étudiant en binôme.

- **Membres** : fandresenaloic4-web (ETU004291) et MirantoChristinah (ETU004290)
- **Technologies** : PHP, FlightPHP v3, SQLite 3, PDO, HTML/CSS, JavaScript
- **Interface** : français

## Fonctionnalités disponibles

- Redirection de `/` vers la page de connexion.
- Inscription publique : le rôle `utilisateur` est imposé par le serveur.
- Connexion avec `password_verify`, régénération de session et refus des comptes
  désactivés.
- Déconnexion uniquement en POST, protégée par un jeton CSRF.
- Middleware d'authentification et middleware de rôle.
- Espace administrateur :
  - gestion des comptes (création, modification, activation/désactivation) ;
  - gestion des rôles (les rôles système ne peuvent être ni renommés ni supprimés) ;
  - consultation du journal des actions.
- Première administration créée uniquement en ligne de commande, sans route web.
- Pages 403 et 404 personnalisées.
- Helpers partagés : CSRF, validation, messages flash, échappement HTML,
  journalisation.

Les routes historiques du squelette FlightPHP sont conservées :

| Route | Accès | Remarque |
|---|---|---|
| `GET /hello-world/@name` | public | démonstration conservée |
| `GET /produit/@id` | public | utilise maintenant la table `produits` |
| `GET /api/produits` | public | JSON des produits actifs |
| `GET /api/users` | administrateur | JSON des comptes |
| `GET /api/users/@id` | administrateur | JSON d'un compte |
| `POST /api/users/@id` | administrateur + CSRF | endpoint de démonstration |

La page d'accueil est disponible sur `/accueil` et affiche le catalogue des
produits et services.

## Structure

```text
app/
  config/
    bootstrap.php
    config.php
    services.php
    routes.php          # routes historiques + chargement des modules
    routes/
      accueil.php
      auth.php
      admin.php
      journal.php
  controllers/
    AccueilController.php
    ApiExampleController.php
    AuthController.php
    BaseController.php
    admin/
  helpers/
    auth.php
    csrf.php
    flash.php
    html.php
    journal.php
    validation.php
  middlewares/
    AuthMiddleware.php
    RoleMiddleware.php
    SecurityHeadersMiddleware.php
  models/
    UtilisateurModel.php
    RoleModel.php
    JournalModel.php
    ProduitModel.php
  views/
    layouts/
    auth/
    admin/
    errors/
bin/
  init-db.php
  creer-admin.php
database/
  schema.sql
  seed.sql
  clinique.db        # généré localement, ignoré par Git
public/
  index.php
  router.php
  .htaccess
  assets/
```

## Prérequis

- PHP 8.1 ou plus récent recommandé (extension `pdo_sqlite` activée) ;
- Composer ;
- SQLite 3.

## Installation

```bash
composer install
php bin/init-db.php
php bin/creer-admin.php --email=admin@clinique.test --nom="Admin Principal"
composer start
```


### Initialiser ou réinitialiser la base

```bash
php bin/init-db.php
php bin/init-db.php --reset
```

`--reset` supprime la base locale puis la recrée à partir de
`database/schema.sql` et exécute `database/seed.sql` s'il contient des données.

### Créer le premier administrateur

Aucune route web ne permet de devenir administrateur. Le script CLI est le seul
moyen prévu :

```bash
php bin/creer-admin.php --email=admin@clinique.test --nom="Admin Principal"
```

Le mot de passe est demandé sans écho. Il peut aussi être fourni par la variable
d'environnement `VETCARE_ADMIN_PASSWORD` ou par `--password=...` (déconseillé en
production, car visible dans l'historique du shell).

Pour promouvoir un compte existant :

```bash
php bin/creer-admin.php --email=compte@example.test --nom="Compte" --promouvoir
```

## Droits

- **Visiteur** : inscription, connexion, réinitialisation du mot de passe.
- **Utilisateur** : consultation des clients, produits et commandes ; création
  et modification des clients, animaux et commandes ; profil et mot de passe.
- **Gestionnaire** : droits de l'utilisateur + tableau de bord, création /
  modification / suppression des produits et catégories, suppression des
  clients et commandes, historique et corbeille.
- **Administrateur** : tableau de bord, consultation en lecture seule des
  clients, produits et commandes, gestion des comptes (création, désactivation,
  suppression) et des rôles, journal d'audit. Il ne crée, ne modifie et ne
  supprime aucune donnée métier.

Les droits sont vérifiés côté serveur par `AuthMiddleware` et `RoleMiddleware`.
Les modules clients, animaux, produits, commandes, tableau de bord et corbeille
seront ajoutés dans les prochaines étapes ; les pages d'administration des
comptes, des rôles et du journal sont déjà opérationnelles.

## Règles de sécurité appliquées

- Requêtes SQL préparées, SQL applicatif uniquement dans les modèles
  (les scripts d'initialisation exécutent le schéma).
- `htmlspecialchars` dans les vues via le helper `e()`.
- Jeton CSRF sur chaque formulaire POST.
- Redirection après POST (patron PRG), y compris en cas d'erreur de validation.
- Messages d'erreur sans détail technique.
- Mots de passe hachés avec `password_hash`.
- Session régénérée à la connexion et à la déconnexion.
- Cookie de session `HttpOnly`, `SameSite=Lax`, `Secure` en HTTPS.
- Compte inactif refusé à la connexion et vérifié à chaque requête protégée.
- Impossible de désactiver son propre compte ou de retirer son propre rôle
  administrateur.
- Impossible de supprimer ou de renommer un rôle système.
- Impossible de supprimer le dernier administrateur actif.
- Journalisation des actions dans `journaux_actions`.

## Tests manuels conseillés

1. `GET /` → redirection vers `/connexion`.
2. Créer un compte via `/inscription`, vérifier en base que le rôle est
   `utilisateur`.
3. Se connecter, puis se déconnecter via le bouton POST.
4. Tenter d'accéder à `/admin/comptes` avec un compte utilisateur → 403.
5. Se connecter en administrateur, créer un compte, le modifier, le désactiver,
   puis vérifier qu'il ne peut plus se connecter.
6. Tenter de désactiver son propre compte administrateur → refus.
7. Tenter de renommer ou supprimer un rôle système → refus.
8. Tenter d'accéder à `/admin/comptes/999/modifier` → 404.
9. Envoyer un POST sans jeton CSRF → redirection avec message d'erreur.
10. Vérifier `/hello-world/Bob`, `/api/produits` et, après avoir inséré un
    produit, `/produit/<id>`. Vérifier aussi `/api/users` en administrateur.

## Déploiement Apache

Le `DocumentRoot` doit pointer vers le dossier `public/`. Le fichier
`public/.htaccess` réécrit les URL vers `public/index.php` ; le module
`mod_rewrite` doit être activé.

## Base de données

Le schéma ne contient pas de trigger. Les modèles mettent explicitement à jour
`date_modification` lors des modifications. Le calcul de `montant_total` des
commandes devra être effectué par le modèle des commandes lors de l'ajout ou de
la suppression d'une ligne de commande.
,,,