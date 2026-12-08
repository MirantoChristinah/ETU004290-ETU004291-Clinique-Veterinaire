# Les dix besoins fondamentaux d'une application

**Support de cours :** Rojo RABENANAHARY --- ITUniversity

Chaque besoin se déroule en trois temps : 1. Présenter et questionner :
une question pour échanger. 2. Lister les éléments typiques : les écrans
et fonctions attendus. 3. Repérer les pièges : les erreurs fréquentes en
projet.

------------------------------------------------------------------------

## 1. Authentification

**Idée principale :** Toute application commence par savoir qui est
devant l'écran.

**Question pour échanger :** Pourquoi ne jamais stocker un mot de passe
en clair ?

### Éléments typiques

-   Inscription
-   Connexion et déconnexion
-   Mot de passe oublié
-   Session ou jeton (JWT)
-   Vérification de l'adresse e-mail

### Pièges à éviter

-   Mot de passe en clair en base
-   Jeton sans date d'expiration
-   Erreur trop précise (« e-mail inconnu »)
-   Aucune limite de tentatives
-   Secret JWT écrit dans le code

------------------------------------------------------------------------

## 2. Autorisation

**Idée principale :** Être connecté ne donne pas tous les droits.

**Question pour échanger :** Masquer un bouton suffit-il à protéger une
action ?

### Éléments typiques

-   Rôles (admin, utilisateur)
-   Pages protégées
-   Routes d'API protégées
-   Droits par action
-   Propriété des données

### Pièges à éviter

-   Contrôle uniquement côté interface
-   Rôle envoyé par le client
-   Route d'API oubliée
-   Accès aux données d'autrui par l'id
-   Trop de rôles à maintenir

------------------------------------------------------------------------

## 3. Navigation

**Idée principale :** L'utilisateur doit toujours savoir où il est et
comment repartir.

**Question pour échanger :** Que voit un visiteur qui tape une adresse
inexistante ?

### Éléments typiques

-   Menu principal
-   Routes (une adresse par écran)
-   Fil d'Ariane
-   Page d'accueil
-   Page 404

### Pièges à éviter

-   Même menu pour tous les rôles
-   Aucun retour arrière possible
-   Liens morts
-   État perdu au rafraîchissement
-   Trop de niveaux à traverser

------------------------------------------------------------------------

## 4. Liste

**Idée principale :** Une liste inutilisable rend l'application
inutilisable.

**Question pour échanger :** Que se passe-t-il avec 100 000 lignes à
afficher ?

### Éléments typiques

-   Tableau ou cartes
-   Tri par colonne
-   Recherche
-   Filtres
-   Pagination

### Pièges à éviter

-   Tout charger d'un seul coup
-   Recherche à chaque frappe sans délai
-   Tri limité à la page courante
-   Liste vide sans message
-   Filtres perdus au retour

------------------------------------------------------------------------

## 5. Détail

**Idée principale :** Le détail relie un élément à tout son contexte.

**Question pour échanger :** Quelles données liées afficher sans
ralentir la page ?

### Éléments typiques

-   Informations principales
-   Données liées
-   Historique
-   Actions possibles
-   Retour vers la liste

### Pièges à éviter

-   Identifiant inexistant non géré
-   Requêtes multiples pour une page (N+1)
-   Données sensibles exposées
-   Actions visibles sans droit
-   Lien impossible à partager

------------------------------------------------------------------------

## 6. Formulaire

**Idée principale :** Un formulaire transforme une intention en données
fiables.

**Question pour échanger :** Qui valide en dernier : le client ou le
serveur ?

### Éléments typiques

-   Champs typés
-   Validation
-   Messages d'erreur
-   Valeurs par défaut
-   Annuler et enregistrer

### Pièges à éviter

-   Validation côté client seulement
-   Message d'erreur vague
-   Double envoi du formulaire
-   Saisie perdue après une erreur
-   Trop de champs d'un coup

------------------------------------------------------------------------

## 7. Suppression

**Idée principale :** Supprimer est l'action la plus difficile à
rattraper.

**Question pour échanger :** Faut-il vraiment effacer la ligne en base ?

### Éléments typiques

-   Confirmation
-   Suppression logique
-   Suppression définitive
-   Corbeille
-   Journal de l'action

### Pièges à éviter

-   Aucune confirmation
-   Données liées orphelines
-   Cascade mal maîtrisée
-   Suppression sans contrôle de droit
-   Restauration impossible

------------------------------------------------------------------------

## 8. Tableau de bord

**Idée principale :** Un tableau de bord répond en un coup d'œil aux
questions du métier.

**Question pour échanger :** Quels trois chiffres le directeur veut-il
voir en premier ?

### Éléments typiques

-   Indicateurs clés
-   Graphiques
-   Période choisie
-   Alertes
-   Raccourcis vers les actions

### Pièges à éviter

-   Trop d'indicateurs
-   Chiffres sans date ni source
-   Calculs lourds à chaque ouverture
-   Graphique inadapté aux données
-   Totaux différents de ceux des listes

------------------------------------------------------------------------

## 9. Profil et paramètres

**Idée principale :** L'utilisateur garde la main sur son compte.

**Question pour échanger :** Quelles modifications exigent de retaper le
mot de passe ?

### Éléments typiques

-   Informations personnelles
-   Changement de mot de passe
-   Préférences
-   Langue
-   Notifications

### Pièges à éviter

-   Mot de passe changé sans vérifier l'ancien
-   Rôle modifiable depuis le profil
-   Préférences perdues à la déconnexion
-   E-mail modifié sans vérification
-   Paramètres éparpillés

------------------------------------------------------------------------

## 10. Retour utilisateur

**Idée principale :** Sans retour, l'utilisateur doute de chaque clic.

**Question pour échanger :** Comment l'utilisateur sait-il qu'une action
a réussi ?

### Éléments typiques

-   Message de succès
-   Message d'erreur
-   Indicateur de chargement
-   État « liste vide »
-   Notifications

### Pièges à éviter

-   Erreur technique affichée telle quelle
-   Chargement sans fin
-   Message qui disparaît trop vite
-   Couleur seule pour signaler
-   Aucun retour après une action

------------------------------------------------------------------------

## Questions finales

-   Quel besoin est le plus souvent oublié ?
-   Quel piège avez-vous déjà rencontré dans vos projets ?

**Source :** *Les besoins fondamentaux d'une application --- Dix besoins
: présenter, détailler, repérer les pièges*, Rojo RABENANAHARY,
ITUniversity.
