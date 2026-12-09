# Todo : clinique vétérinaire


## 0. Préparation

- [ ] **Ensemble** : Choisir et justifier le langage, le framework et la bibliothèque de graphiques
- [ ] **Ensemble** : Créer le dépôt Git et le README
- [ ] **Ensemble** : Remplir le tableau des droits des quatre rôles
- [ ] **Ensemble** : Finaliser le script SQL (triggers ou gestion dans le code) et dessiner le schéma des données
- [ ] **Ensemble** : Fixer la structure des dossiers et le gabarit des pages

## 1. Maquettes

- [ ] **fandresenaloic4** : Persona, parcours utilisateur, menu, charte graphique, grille
- [ ] **MirantoChristinah** : Contraste, zones tactiles, composants, états, test utilisateur

## 2. Socle (niveau 1)

- [x] **fandresenaloic4** : Inscription, connexion, déconnexion, rôles
- [x] **fandresenaloic4** : Menu et page introuvable (404)
- [ ] **MirantoChristinah** : Clients : liste, détail, formulaire, 

## 3. Complet (niveau 2)

- [x] **fandresenaloic4** : Catégories, produits et services
- [x] **fandresenaloic4** : Profil et mot de passe
- [ ] **MirantoChristinah** : Animaux
- [ ] **MirantoChristinah** : Commandes et lignes de commande
- [ ] **MirantoChristinah** : Tableau de bord
- [ ] **fandresenaloic4** : Inscription, connexion, déconnexion, rôles
- [ ] **fandresenaloic4** : Menu et page introuvable (404)
- [x] **MirantoChristinah** : Clients : liste, détail, formulaire, 

## 3. Complet (niveau 2)

- [ ] **fandresenaloic4** : Catégories, produits et services
- [ ] **fandresenaloic4** : Profil et mot de passe
- [x] **MirantoChristinah** : Animaux
- [x] **MirantoChristinah** : Commandes et lignes de commande
- [x] **MirantoChristinah** : Tableau de bord
- [ ] **fandresenaloic4** : Recherche, tri, filtres, pagination des produits
- [x] **MirantoChristinah** : Recherche, tri, filtres, pagination des clients et des commandes

## 4. Avancé (niveau 3)

- [ ] **fandresenaloic4** : Mot de passe oublié par e-mail
- [ ] **fandresenaloic4** : Journal des actions
- [x] **MirantoChristinah** : Historique
- [x] **MirantoChristinah** : Corbeille

## Note de recherche

- [ ] **fandresenaloic4** : Pistes : authentification, autorisation, navigation, profil, retour utilisateur
- [ ] **fandresenaloic4** : Design : les 4 premières pistes
- [x] **MirantoChristinah** : Pistes : liste, détail, formulaire, suppression, tableau de bord
- [ ] **MirantoChristinah** : Design : les 4 dernières pistes

## 5. Finalisation

- [ ] **Ensemble** : Écrire le jeu de données de démonstration
- [ ] **Ensemble** : Tester les droits, les formulaires et les messages d'erreur
- [ ] **Ensemble** : Compléter le README et noter les points non résolus
- [ ] **Ensemble** : Répéter la démonstration (inscription, client et commande, filtre, action interdite, suppression, tableau de bord)
- [ ] **Ensemble** : Échanger les rôles : chacun explique la partie de l'autre




rm -f clinique.db clinique.db.
Puis utilise toujours :
php bin/init-db.php --reset
sqlite3 database/clinique.db
Build · Big Pickle · 30.8s · 71.8 tok/s


Rôle	E-mail	Mot de passe
Administrateur	admin@vetcare.test	Admin1234!
Gestionnaire	gestion@vetcare.test	Admin1234!
Utilisateur	utilisateur@vetcare.test	Admin1234!
Administrateur test	admin@test.clinic	Admin1234!
Client test	user@test.clinic	Admin1234!