# Suivi d'avancement du binôme : niveau 2 

> Fichier à remplir au fil du projet et à rendre au format Markdown.
> Garder la structure telle quelle : remplacer uniquement les champs `…` et cocher les cases `[x]`.
> L'usage de l'IA est autorisé. Chaque usage se déclare dans la section « Usage de l'IA » et chaque code généré doit être compris, testé et expliqué par les deux membres.

## Identité du binôme

| Champ | Valeur |
|---|---|
| Membre 1 (user git) | fandresenaloic4-web , andriamaherisonloic|
| ETU 1 (numéro étudiant du membre 1) | ETU004291  |
| Membre 2 (user git) |MirantoChristinah|
| ETU 2 (numéro étudiant du membre 2) | ETU004290  |
| Contexte choisi (gargote, papeterie, autre) |clinique veterinaire|
| Nom du projet | vetCare |
| Adresse du dépôt Git | https://github.com/MirantoChristinah/ETU004290-ETU004291-Clinique-Veterinaire|

**Légende des statuts :** `À faire` · `En cours` · `Terminé` · `Bloqué`

---

## Prérequis : niveau 1 validé

- [x] Inscription, connexion et déconnexion fonctionnent (mot de passe haché)
- [x] Les rôles et la protection des routes fonctionnent
- [x] Les clients : liste, détail, création, modification et suppression avec confirmation
- [x] La base SQLite se recrée à partir de `schema.sql` et `seed.sql`
- [x] Le `README` permet de lancer le projet

**Points du niveau 1 encore fragiles à corriger avant de continuer :** 
la gestion des roles et la securisation des routes 

---

## Vue d'ensemble

| # | Étape | Statut | Date de fin |
|---|---|---|---|
| 1 | Produits et catégories |`Terminé`  | 08/12/2026|
| 2 | Commandes et lignes de commande | `Terminé`  | 08/12/2026|
| 3 | Tri, recherche et filtres | `Terminé`  | 08/12/2026|
| 4 | Formulaires complets | `Terminé`  | 08/12/2026|
| 5 | Suppression logique et suppression définitive |`Terminé`  | 08/12/2026|
| 6 | Tableau de bord | `Terminé` | 08/12/2026|
| 7 | Profil et paramètres | `Terminé`  | 08/12/2026|
| 8 | Navigation et retours à l'utilisateur | `Terminé`  | 08/12/2026|
| 9 | Design finalisé | 11/12/26  |  `Terminé`  |
| 10 | Jalon final et démonstration | `Terminé` | 10/12/2026 |

---

## Étape 1 : Produits et catégories

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Tables `Category` et `Product` ajoutées au schéma | [x] | 07/12/2026 |ETU 1|
| Liste des produits avec leur catégorie | [x] | 08/12/2026 |ETU 1|
| Détail d'un produit | [x] | 08/12/2026 |ETU 1|
| Création et modification d'un produit (prix, stock, catégorie) | [x] | 08/12/2026  |ETU 1|
| Droits : lecture pour l'utilisateur, écriture pour le gestionnaire | [x] | 09/12/2026 |ETU 1|

**Choix de modélisation justifiés (clés étrangères, contraintes sur le prix et le stock) :**
cles etrangere du categorie dans le produit 
…

---

## Étape 2 : Commandes et lignes de commande

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Tables `Order` et `OrderLine` ajoutées au schéma | [x] | 07/12/2026 | ETU 2 |
| Création d'une commande avec plusieurs lignes | [x] | 08/12/2026 |ETU 2 |
| Prix unitaire copié dans la ligne (`unit_price`) | [x] | 07/12/2026 | ETU 2|
| Total de la commande recalculé à chaque modification des lignes | [x] | 08/12/2026| ETU 2 |
| Statuts (draft, validated, delivered, cancelled) et changements de statut | [ ] | … | … |
| Liste et détail d'une commande avec le client et les lignes | [x] | 08/12/2026 | ETU 2|
| Un utilisateur ne modifie que ses propres commandes | [x] | 08/12/2026| ETU 2 |
| Annulation d'une commande par le gestionnaire | [x] |09/12/2026| ETU 2 |

**Explication en 3 lignes : comment le total d'une commande est calculé et pourquoi le prix unitaire est copié :**

Le total est recalculé à partir des lignes (`SUM(quantite * prix_unitaire)` dans `lignes_commande`) puis stocké dans `commandes.montant_total` à chaque création/modification. Le prix unitaire est copié dans la ligne au moment de la commande (et conservé lors d’une modification) pour que le montant reste exact même si le prix du catalogue change ensuite.

**Test réalisé pour vérifier la règle des droits (exemple : un utilisateur ouvre la commande d'un autre) et résultat :**

Tentative d’accès/modification/suppression avec un rôle non autorisé (ou compte sans droit gestionnaire) : le middleware/contrôleur refuse l’action (403 ou redirection) ; un utilisateur standard ne peut pas modifier/supprimer les commandes réservées au gestionnaire. Résultat : accès refusé, aucune modification en base.

---

## Étape 3 : Tri, recherche et filtres

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Tri par colonne sur l'ensemble des données (côté serveur) | [x] | 08/12/2026 | ETU 1 |
| Recherche textuelle avec délai de déclenchement | [x] | 08/12/2026| ETU 1 et ETU 2|
| Filtres (statut, date, catégorie) | [x] | 08/12/2026 |ETU 1 et ETU 2|
| Paramètres de tri, de recherche et de filtre conservés dans l'adresse | [x] | 10/12/2026 | ETU 1 |
| Message clair quand aucun résultat ne correspond | [x] | 08/12/2026 | ETU 1 et ETU 2|

**Explication en 3 lignes : chemin d'un filtre jusqu'à la requête SQL :**
Le formulaire envoie les filtres (recherche, statut, dates, tri) au contrôleur avec GET.  
Le contrôleur récupère et vérifie les valeurs, puis les envoie au modèle.  
Le modèle prépare et exécute la requête SQL avec les filtres, le tri et la pagination.

**Test avec un grand nombre de lignes (nombre utilisé, temps constaté) :**
Test manuel effectué avec les données locales. Aucun test de charge avec un grand nombre de lignes n'a encore été réalisé.
---

## Étape 4 : Formulaires complets

- [x] Message d'erreur affiché près du champ concerné
- [x] Saisie conservée après une erreur
- [x] Protection contre le double envoi (bouton désactivé ou jeton)
- [x] Validation côté serveur au moins aussi stricte que côté client
- [x] Règles de validation de chaque formulaire listées dans le tableau ci-dessous

| Formulaire | Règles de validation | Message d'erreur affiché |
|---|---|---|
| Client | Prénom/nom requis (2-80), téléphone optionnel, e-mail valide si présent et unique, adresse max 200 | « Le prénom est requis. », « Cette adresse e-mail est déjà utilisée. », etc. (près du champ) |
| Animal | Client actif requis, nom requis (2-60), espèce requise, race cohérente avec espèce, date valide/non future, poids > 0 si renseigné | « Sélectionnez un client. », « La race ne correspond pas à l’espèce choisie. », etc. |
| Commande | Client actif requis, animal appartenant au client si choisi, statut autorisé/transition valide, au moins une ligne, produit/quantité valides | « Sélectionnez un client actif. », « Ajoutez au moins un article. », « Ce changement de statut n’est pas autorisé. » |
| Produit/service | Nom requis, type produit/service, prix >= 0, stock requis pour produit (NULL pour service), catégorie existante si choisie | Erreurs de champ affichées près du champ + résumé d’erreurs |
| Connexion/inscription/profil | E-mail valide, mot de passe requis (règles de longueur), confirmation identique, ancien mot de passe requis pour changement | Messages près des champs / message global clair |


---

## Étape 5 : Suppression logique et suppression définitive

- [x] Champ `deleted_at` présent sur les entités concernées
- [x] La suppression normale remplit `deleted_at` au lieu d'effacer la ligne
- [x] Les listes et les recherches ignorent les lignes supprimées
- [x] Suppression définitive réservée à l'administrateur
- [x] Règle appliquée aux données liées (blocage, cascade ou autre) documentée

**Règle choisie pour les données liées et justification :**


Suppression logique sans cascade : un client ne peut pas être mis en corbeille s’il a des animaux/commandes actifs (blocage). Les commandes/animaux supprimés restent liés à leurs données ; la restauration est refusée si le parent (client/animal) est encore en corbeille. La suppression définitive est réservée à l’administrateur et peut être bloquée par les contraintes

---

## Étape 6 : Tableau de bord

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Commandes du jour | [x] | 08/12/2026| ETU 1 et ETU 2|
| Chiffre d'affaires | [x] | 08/12/2026| ETU 1 et ETU 2 |
| Commandes en attente | [x] | 09/12/2026 | ETU 2|
| Choix de la période | [x] |09/12/2026 |ETU 2|
| Graphique d'évolution adapté à la donnée | [x] | 08/12/2026| ETU 1|
| Totaux identiques à ceux des listes | [x] | 09/12/2026  | ETU 2|

**Type de graphique choisi et justification :** …

**Requête SQL principale du tableau de bord (à coller) :**

```sql
…
```

---

## Étape 7 : Profil et paramètres

- [x] Modification du nom et de l'e-mail
- [x] Changement de mot de passe avec saisie de l'ancien
- [x] Aucun champ « rôle » accepté dans une requête de profil
- [x] Test réalisé pour vérifier que le rôle ne peut pas être modifié depuis le profil

**Résultat du test :** Le contrôleur profil (`ProfilController::mettreAJour`) ne lit que `nom_complet`, `email`, `mot_de_passe_actuel_profil` et ne met jamais à jour `role_id`. Un POST manuel ajoutant `role=administrateur` est ignoré ; le rôle en session/base reste inchangé.

---

## Étape 8 : Navigation et retours à l'utilisateur

- [x] Fil d'Ariane sur les écrans de détail et de formulaire
- [x] Retour arrière et rafraîchissement sans perte de contexte
- [x] Message de succès et d'erreur après chaque action
- [x] Indicateur de chargement ou retour visuel après une action
- [x] État « liste vide » avec consigne
- [x] Aucune trace technique affichée à l'utilisateur
- [x] Messages accompagnés d'un texte ou d'une icône, pas seulement de la couleur

**Écrans testés avec le bouton « retour » du navigateur et le rafraîchissement :** Listes clients/animaux/commandes/produits (filtres/tri en GET conservés dans l’URL), détails commande/
---

## Étape 9 : Design finalisé

- [ ] Charte d'une page (logo, couleur principale, couleur d'accent, ton des messages)
- [x] Composants cohérents (trois niveaux de boutons au maximum, champs et tableaux homogènes)
- [x] Contraste du texte vérifié avec un outil (valeur mesurée : …)
- [x] Affichage correct sur téléphone
- [x] Parcours « prendre une commande » testé auprès d'au moins une personne extérieure au binôme

**Remarques de la personne qui a testé et corrections apportées :**

…

---

## Étape 10 : Jalon final et démonstration

- [x] Dépôt Git propre, avec un historique de commits lisible
- [x] `README` à jour (installation, lancement, comptes de démonstration)
- [x] `schema.sql` et `seed.sql` à jour
- [x] Maquettes et charte ajoutées au dépôt
- [x] Note de recherche complète, sources incluses

**Scénario de démonstration réalisé sans erreur :**

- [x] S'inscrire, puis se connecter
- [x] Créer un client avec une erreur volontaire dans le formulaire, puis la corriger
- [x] Créer une commande de deux lignes pour ce client
- [x] Filtrer et trier la liste des commandes, puis ouvrir le détail de l'une d'elles
- [x] Tenter une action interdite avec un compte utilisateur et obtenir un refus clair
- [x] Supprimer un élément avec confirmation et vérifier le comportement des données liées
- [x] Consulter le tableau de bord et vérifier la cohérence des totaux avec les listes
- [x] Changer son mot de passe en saisissant l'ancien

**Adresse du dernier commit :** 287e6d5 (2026-12-11, « ajoustement avancement niveau2 »)

---


## Usage de l'IA

Une ligne par usage significatif (génération de code, correction d'erreur, explication, idée de conception).

| Étape | Outil utilisé | Demande faite (résumée) | Vérification effectuée | Modifications apportées au résultat |
|---|---|---|---|---|
| génération de code| chat gpt | creer moi ce fichier qui contient ces list de fonctionnalites | oui  | la page marche |
|correction d'erreur | chat gpt | corrige moi cette erreur | oui | l erreur marche |
|explication | chat gpt | a qoui ca sert | oui | rien |
|idée de conception | chat gpt | est ce que cette table fonctionne | oui | ca marche| 

**Un exemple où la réponse de l'IA était fausse ou inadaptée, et la façon de le repérer :**
les routes ne coincide pas 


**Une notion comprise grâce à l'IA et expliquée ici avec les mots du binôme :**

on connait des variables qu on ignorer completemnt l ' existance  
---


## Journal de séance

Une ligne par séance de travail.

| Date       | Durée | Réalisé | Reste à faire | Blocages |
|------------|-------|---------|---------------|----------|
| 08/12/2026 | 45min | Mise en place de la corbeille, de la restauration et de la suppression définitive des éléments. | Ajouter les règles de restauration des données liées. | Aucun blocage important. |
| 09/12/2026 | 40min | Ajout de la traçabilité des restaurations et des suppressions dans le journal des actions. | Terminer les alertes du tableau de bord et les préférences. | Aucun blocage important. |
| 11/12/2026 | 2h| Ajout des alertes de stock bas et des commandes en retard, gestion de la langue, des notifications et de la perte de connexion. | Terminer les tests, vérifier le projet et préparer la démonstration. | Quelques ajustements et vérifications à faire. |
---

## Répartition du travail pour la partie 2

| Membre | Principales contributions |
|--------|---------------------------|
| Membre 1 (ETU 1) | Ajout de la traçabilité des actions dans le journal, gestion des règles de restauration des données liées, participation aux alertes du tableau de bord, gestion des préférences et de la langue. Mise en place de la détection de la perte de connexion et du message d'erreur. |
| Membre 2 (ETU 2) | Réalisation de la corbeille, de la restauration et de la suppression définitive. Ajout des alertes de stock bas et des commandes en retard. Gestion des liens vers les listes filtrées, conservation des formulaires après une perte de connexion et ajout du bouton pour réessayer. |

---

## Bilan final du projet

**Points réussis :**… 

**Difficultés principales du projet :** Gestion de la perte de connexion  

**Notions apprises sur les fondamentaux du web (routes, données envoyées, accès à la base) :** …
utilisations d' un framework , creation des groupes de routes , utilisation des model , controller pour les envoie des donnes , utilisations des seeders 

**Évolution de la façon de travailler avec l'IA entre le niveau 1 et le niveau 3 :**
Entre le niveau 1 et le niveau 3, nous avons appris à mieux utiliser l'IA. Elle nous a permis de découvrir de nouvelles syntaxes et de nouvelles fonctionnalités, comme la traduction des langues.

**Points à reprendre avec l'enseignant :** …
