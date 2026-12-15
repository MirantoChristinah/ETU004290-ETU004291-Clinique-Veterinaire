# Suivi d'avancement du binôme

> Fichier à remplir au fil du projet et à rendre au format Markdown.
> Garder la structure telle quelle : remplacer uniquement les champs `…` et cocher les cases `[x]`.

## Identité du binôme

| Champ | Valeur |
|---|---|
| Membre 1 (nom, prénom) | fandresenaloic4-web , andriamaherisonloic |
| ETU 1 (numéro étudiant du membre 1) | ETU004291 |
| Membre 2 (nom, prénom) | MirantoChristinah |
| ETU 2 (numéro étudiant du membre 2) | ETU004290 |
| Contexte choisi (gargote, papeterie, autre) | clinique veterinaire |
| Nom du projet |  vetCare  |
| Adresse du dépôt Git | https://github.com/MirantoChristinah/ETU004290-ETU004291-Clinique-Veterinaire |

**Légende des statuts :** `À faire` · `En cours` · `Terminé` · `Bloqué`

---

## Vue d'ensemble

| # | Étape | Statut | Date de fin |
|---|---|---|---|
| 1 | Organisation du binôme | `Terminé` | 08/12/2026 |
| 2 | Environnement installé | `Terminé` | 08/12/2026 |
| 3 | Premier « Hello » avec Flight | `Terminé` | 08/12/2026 |
| 4 | Cahier des charges lu et note de recherche commencée | `Terminé` | 08/12/2026 |
| 5 | Modèle de données et base SQLite | `Terminé` | 08/12/2026 |
| 6 | Première entité de bout en bout (clients) | `Terminé` | 08/12/2026 |
| 7 | Authentification et rôles | `Terminé` | 08/12/2026 |
| 8 | Maquettes et retours visuels | À faire |  |
| 9 | Jalon de fin de séance | `Terminé` | 08/12/2026 |

---

## Étape 1 : Organisation du binôme

- [x] Contexte et nom du projet choisis
- [x] Dépôt Git partagé créé, les deux membres y ont accès
- [x] `.gitignore` en place (au minimum `vendor/`)
- [x] Règles de travail écrites (branches, messages de commit)

**Répartition du travail pour cette étape :** ETU 2 creer repository et ETU 1 prepare le environnement

**Difficultés rencontrées :** aucun

---

## Étape 2 : Environnement

- [x] PHP installé (version : PHP 8.4.27)
- [X] Composer installé (version : Composer 2.2.6)
- [x] Extension `pdo_sqlite` présente (vérifiée avec `php -m`)
- [x] Environnement identique ou comparable chez les deux membres

**Difficultés rencontrées et solutions trouvées :** aucun

---

## Étape 3 : Premier « Hello » avec Flight

- [x] FlightPHP installé
- [x] Une première route répond dans le navigateur
- [x] Choix de départ : minimal / squelette (barrer la mention inutile)
- [x] Le rôle de chaque dossier ou fichier principal est compris

**Explication, en 3 lignes, du chemin parcouru par une requête (navigateur, route, réponse) :**

le requete est enoyer par une du cote client(navigateur) associer a une route , puis cette route  coorespondant va dans le dossier ou fichier qui le correspond et apres va lire et executer les codes qui sont a l interieur(apple des fonction , affichage,..) et va le renvoyer vers le navigateur ;

---

## Étape 4 : Cahier des charges et note de recherche

- [x] Cahier des charges lu par les deux membres
- [x] Rôles et droits de chaque rôle définis (tableau ci-dessous)
- [x] Réponses aux pistes de recherche commencées

**Droits par rôle :**

| Besoin | Action | Visiteur | Utilisateur | Gestionnaire | Administrateur |
|---|---|---|---|---|---|
| Authentification | S'inscrire | Oui | Non | Non | Non |
| Authentification | Se connecter | Oui | Non | Non | Non |
| Authentification | Se déconnecter | Non | Oui | Oui | Oui |
| Authentification | Réinitialiser le mot de passe (niveau 3) | Oui | Oui | Oui | Oui |
| Autorisation | Attribuer / modifier les rôles et droits | Non | Non | Non | Oui |
| Autorisation | Gérer les comptes (créer, désactiver) | Non | Non | Non | Oui |
| Autorisation | Accéder aux pages réservées à son rôle | Non | Oui | Oui | Oui |
| Navigation | Voir le menu (selon son rôle) | Oui | Oui | Oui | Oui |
| Navigation | Accéder à une adresse par écran autorisé | Non | Oui | Oui | Oui |
| Navigation | Voir la page introuvable (adresse inexistante) | Oui | Oui | Oui | Oui |
| Liste | Lister les clients | Non | Oui | Oui | Oui |
| Liste | Lister les produits | Non | Oui | Oui | Oui |
| Liste | Lister les commandes | Non | Oui | Oui | Oui |
| Liste | Pagination, tri, recherche, filtres | Non | Oui | Oui | Oui |
| Détail | Voir la fiche d'un client | Non | Oui | Oui | Oui |
| Détail | Voir la fiche d'un produit | Non | Oui | Oui | Oui |
| Détail | Voir la fiche d'une commande (avec lignes) | Non | Oui | Oui | Oui |
| Formulaire | Créer / modifier un client | Non | Oui | Oui | Non |
| Formulaire | Créer / modifier une commande | Non | Oui | Oui | Non |
| Formulaire | Créer / modifier un produit ou une catégorie | Non | Non | Oui | Non |
| Suppression | Supprimer un client (avec confirmation) | Non | Non | Oui | Non |
| Suppression | Supprimer une commande (avec confirmation) | Non | Non | Oui | Non |
| Suppression | Supprimer un produit (avec confirmation) | Non | Non | Oui | Non |
| Suppression | Supprimer un compte utilisateur (avec confirmation) | Non | Non | Non | Oui |
| Tableau de bord | Consulter les indicateurs et le graphique | Non | Non | Oui | Oui |
| Profil et paramètres | Modifier son profil | Non | Oui | Oui | Oui |
| Profil et paramètres | Modifier son mot de passe | Non | Oui | Oui | Oui |
| Retour utilisateur | Voir messages de succès / erreur, chargement, état vide | Oui | Oui | Oui | Oui |


**Pistes de recherche traitées :**

| Piste | Réponse en 3 à 5 lignes | Source consultée |
|---|---|---|
| Comment stocker un mot de passe en sécurité ? | Hacher le mot de passe avec Argon2id, bcrypt ou PBKDF2. Ne jamais le stocker en clair. Choix : Argon2id. | [OWASP – Password Storage](https://cheatsheetseries.owasp.org/cheatsheets/Password_Storage_Cheat_Sheet) |
| Session ou jeton : quelle différence ? | La session stocke les informations côté serveur. Le JWT contient ses propres informations. Choix : session par cookie. | [OWASP – Session Management](https://cheatsheetseries.owasp.org/cheatsheets/Session_Management_Cheat_Sheet) ; [Encore – JWT vs Session](https://encore.dev/articles/jwt-vs-session-authentication) |
| Authentification et autorisation : quelle différence ? | L'authentification vérifie l'identité. L'autorisation vérifie les droits de l'utilisateur. | [OWASP – Authorization](https://cheatsheetseries.owasp.org/cheatsheets/Authorization_Cheat_Sheet) ; [OWASP – Authorization Patterns](https://cheatsheetseries.owasp.org/cheatsheets/Authorization_Patterns_Cheat_Sheet.html) |
| Où vérifier les droits ? | Côté serveur, à chaque requête. Cacher un bouton ne suffit pas. | [OWASP – Authorization](https://cheatsheetseries.owasp.org/cheatsheets/Authorization_Cheat_Sheet) ; [OWASP – Authorization Patterns](https://cheatsheetseries.owasp.org/cheatsheets/Authorization_Patterns_Cheat_Sheet.html) |
| Que désigne une route ? | Une route associe une URL à une page ou à un traitement. La définition dépend du framework utilisé. | Aucune source fiable trouvée (à compléter avec la doc du framework) |
| Comment traiter une adresse inexistante ? | Afficher une erreur 404 avec un lien vers l'accueil. | [MDN – 404 Not Found](https://developer.mozilla.org/fr/docs/Web/HTTP/Reference/Status/404) |
| Pagination côté client ou côté serveur ? | Côté serveur : charger uniquement les éléments de la page demandée. Utiliser LIMIT/OFFSET ou un curseur. | [Past Localhost – Queries at scale](https://www.pastlocalhost.com/data/queries/04-queries-at-scale/) ; [Gold Lapel – Keyset](https://goldlapel.com/grounds/query-optimization/keyset-pagination) |
| Comment trier et filtrer sans tout charger ? | Utiliser WHERE pour filtrer et ORDER BY pour trier. Ajouter LIMIT pour limiter les résultats. | [Past Localhost – Queries at scale](https://www.pastlocalhost.com/data/queries/04-queries-at-scale/) ; [Gold Lapel – Keyset](https://goldlapel.com/grounds/query-optimization/keyset-pagination) |
| En quoi consiste le problème N+1 ? | Une requête charge la liste, puis une requête par élément. Solution : utiliser une jointure ou un chargement groupé. | [CodeByDoing – Keyset & N+1](https://codebydoing.com/en/roadmap/sql/keyset-pagination-and-n-plus-one) |
| Comment réagir à un identifiant inexistant ? | Renvoyer une erreur 404 et afficher « élément introuvable ». | [MDN – 404 Not Found](https://developer.mozilla.org/fr/docs/Web/HTTP/Reference/Status/404) |
| Où valider les données ? | Côté serveur obligatoirement. Côté client pour faciliter la saisie. Vérifier le format et les valeurs. | [OWASP – Input Validation](https://cheatsheetseries.owasp.org/cheatsheets/Input_Validation_Cheat_Sheet) |
| Comment éviter le double envoi ? | Désactiver le bouton après le premier clic. Vérifier aussi côté serveur que l'envoi n'est pas répété. | Point non résolu |
| Suppression logique ou définitive ? | Logique : les données peuvent être récupérées. Définitive : les données sont supprimées. Choix : logique pour les clients et produits. | [AppMaster – Soft vs hard delete](https://appmaster.io/blog/soft-delete-vs-hard-delete) ; [Lycoris](https://lycoristechnologies.com/blog/soft-delete-vs-hard-delete) |
| Que devient une donnée liée ? | RESTRICT bloque la suppression. CASCADE supprime les enfants. SET NULL détache les données. Choix : RESTRICT pour garder les commandes. | [AppMaster – Soft vs hard delete](https://appmaster.io/blog/soft-delete-vs-hard-delete) ; [Lycoris](https://lycoristechnologies.com/blog/soft-delete-vs-hard-delete/) |
| Quels indicateurs pour ce métier ? | Consultations du jour et du mois, chiffre d'affaires, nouveaux propriétaires et produits en stock bas. | Point non résolu |
| Quel graphique pour quelle donnée ? | Utiliser une courbe ou des barres pour montrer l'évolution du chiffre d'affaires. | Point non résolu |
| Quelles modifications demandent une vérification supplémentaire ? | Pour changer le mot de passe ou l'e-mail, demander à nouveau le mot de passe actuel. | [OWASP – Authentication](https://cheatsheetseries.owasp.org/cheatsheets/Authentication_Cheat_Sheet.html) |
| Quels états prévoir pour chaque écran ? | Prévoir le chargement, l'écran vide, le succès, l'erreur et l'accès refusé. | [NN/g – Button states](https://www.nngroup.com/articles/button-states-communicate-interaction/) |
| Comment présenter une erreur sans détail technique ? | Afficher un message simple : « Une erreur est survenue, réessayez ». Garder les détails dans les journaux du serveur. | [OWASP – Error Handling](https://cheatsheetseries.owasp.org/cheatsheets/Error_Handling_Cheat_Sheet.html) |
| Que désigne un persona ? | Un personnage fictif qui représente un utilisateur cible du produit. | [Wolfox – Glossaire UX/UI](https://www.wolfox.studio/glossaire) |
| Que désigne un parcours utilisateur ? | Le chemin suivi par un utilisateur pour utiliser un produit ou un service. | [Wolfox – Glossaire UX/UI](https://www.wolfox.studio/glossaire) |
| Comment organiser un menu ? | Regrouper les éléments par thème : clients, produits, commandes et compte. Adapter le menu au rôle. | Point non résolu |
| Que montre un tri par cartes ? | Il montre comment les utilisateurs regroupent les informations. Il aide à organiser les menus. | [La Fabrique du Net – Glossaire UX](https://www.lafabriquedunet.fr/agences/tendances/glossaire-ux-design-64-termes-essentiels) |
| Que contient une charte graphique ? | Le logo, les couleurs, les polices et les règles d'utilisation. | Point non résolu |
| Grille, espacement, hiérarchie typographique : quelles pratiques ? | Utiliser des espacements réguliers de 8dp. Organiser les textes par niveaux : titres et paragraphes. | [Material Design – Spacing](https://m3.material.io/styles/spacing) ; [Material – Typography](https://m2.material.io/design/typography/understanding-typography.html) |
| Quel contraste minimal recommandé ? | 4,5:1 pour le texte normal et 3:1 pour le grand texte (WCAG 2.2 AA). | [W3C – WCAG 2.2](https://www.w3.org/TR/WCAG22/) |
| Quelle taille pour une zone tactile ? | Au minimum 24 × 24 pixels CSS selon WCAG 2.2 AA, avec quelques exceptions. | [W3C – WCAG 2.2](https://www.w3.org/TR/WCAG22/) |
| Que désigne un design system ? | Un ensemble de règles et de composants : couleurs, textes, boutons et cartes. | [Wolfox – Glossaire UX/UI](https://www.wolfox.studio/glossaire) |
| Quels états dessiner pour un composant ? | Bouton : actif, désactivé, survol, focus et pressé. Champ : vide, rempli, focus et erreur. | [NN/g – Button states](https://www.nngroup.com/articles/button-states-communicate-interaction/) |
| Quels outils de maquette existent ? | Figma, Penpot et Balsamiq permettent de créer des maquettes. | Point non résolu |
| Comment tester avec peu d'utilisateurs ? | Tester avec 5 utilisateurs pour détecter les principaux problèmes. Refaire plusieurs petits tests. | [NN/g – How many test users](https://www.nngroup.com/articles/how-many-test-users/) |


---

## Étape 5 : Modèle de données et base SQLite

- [x] Attributs, types, clés et contraintes définis pour chaque entité
- [x] Schéma du modèle dessiné (image ou fichier ajouté au dépôt)
- [x] Fichier `schema.sql` écrit
- [x] Fichier `seed.sql` avec des données de démonstration
- [x] Base SQLite créée à partir des scripts
- [x] Connexion PDO fonctionnelle
- [x] Schéma du modèle dessiné (image ou fichier ajouté au dépôt)
- [x] Fichier `schema.sql` écrit
- [x] Fichier `seed.sql` avec des données de démonstration
- [x] Base SQLite créée à partir des scripts
- [x] Connexion PDO fonctionnelle

**Entités retenues et choix importants (clés, contraintes, suppression logique ou non) :**
aucun

**Difficultés rencontrées :** aucun

---

## Étape 6 : Première entité de bout en bout (clients)

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Liste | [x] | 08/12/2026 | ETU 1 et ETU 2 |
| Pagination | [x] | 08/12/2026 | ETU 1 et ETU 2|
| Détail | [x] | 08/12/2026 | ETU 2 |
| Page 404 pour un identifiant inexistant | [x] | 08/12/2026 | ETU 1 |
| Formulaire de création avec validation côté serveur | [x] | 08/12/2026 | ETU 1 et ETU 2 |
| Modification | [x] | 08/12/2026|ETU 2|
| Suppression avec confirmation | [x] | 08/12/2026| ETU 2|

**Choix techniques justifiés (organisation du code, gestion des erreurs, validation) :**

…

---

## Étape 7 : Authentification et rôles

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Inscription | [x] | 08/12/2026 | ETU 1 |
| Connexion avec mot de passe haché | [x] | 08/12/2026 | ETU 1 |
| Déconnexion | [x] | 08/12/2026 | ETU 1 |
| Protection des pages selon le rôle | [X] | 08/12/2026 | ETU 1 |
| Contrôle des droits sur chaque route | [x] | 09/12/2026 | ETU 1|

**Test de sécurité réalisé (exemple : changer l'identifiant dans l'adresse) et résultat :**

…

---

## Étape 8 : Maquettes et retours visuels

- [x] Croquis ou maquettes des écrans principaux ajoutés au dépôt
- [x] Messages de succès et d'erreur présents
- [x] État « liste vide » présent
- [x] Indicateur de chargement ou retour après une action

**Décisions de design prises (couleurs, polices, composants) :** 
* `couleur` Une base lumineuse bleu glacé très pâle avec des cartes blanc pur pour réduire la fatigue visuelle. Le bleu clinique profond porte la navigation active et les actions principales, le vert clair menthe signale les validations, les statuts payés ou actifs et les actions secondaires positives, et l'ambre/rouge restent réservés aux alertes de stock, annulations et suppressions. Tous les couples texte/fond respectent un contraste minimum de 4,5:1.
* `police` Red Hat Display pour les titres et les chiffres clés
* `compossant` Quatre briques réutilisables unifient toute l'interface : boutons (principal bleu, secondaire vert clair, bouton icône et bouton avec icône), cartes (indicateurs KPI, actions et accès rapides), tableaux (standard et interactif avec recherche, tri, filtres et pagination) et badges (compteurs numériques et pilules de statut)

---

## Étape 9 : Jalon de fin de séance

- [x] Dépôt Git propre, avec un historique de commits lisible
- [x] `README` expliquant comment installer et lancer le projet
- [x] Base SQLite créée par script
- [x] Liste des clients affichée depuis la base

**Adresse du dernier commit :** d02aa67 (2026-12-11, « avancement »)

---

## Journal de séance

Une ligne par séance de travail.

| Date | Durée | Réalisé | Reste à faire | Blocages|
|-----|-----|-----|-----|----|
|07/12/2026 | 2h30  | Création du projet, installation de l'environnement, configuration de FlightPHP création de la base SQLite | repartition de taches | Quelques difficultés de configuration            |
| 08/12/2026 | 8h  | réalisation de la gestion des clients et de l'authentification. Développement de la gestion des animaux, des commandes et des lignes de commande et des produits l'historique et de la corbeille. | Terminer les fonctionnalités et les maquettes. | blocage sur les git , et resolution des conflits |
| 09/12/2026 | 4h | Réalisation du tableau de bord, de la recherche, du tri, des filtres, de la pagination .| Finaliser les maquettes, les tests et la documentation. | Aucun blocage important.|        
| 10/12/2026 | 2h    | Vérification de l'avancement général | Finaliser les maquettes| Aucun blocage important .  |


---

## Répartition globale du travail

| Membre | Principales contributions |
|---|---|
| Membre 1 : ETU004291 | Réalisation de l'inscription, de la connexion, de la déconnexion et de la gestion des rôles. Création du menu et de la page 404. Participation à la gestion des catégories, des produits et des services, ainsi qu'au profil et au mot de passe. Création du tableau de bord. Ajout de la recherche, du tri, des filtres et de la pagination pour les produits  . |
| Membre 2 : ETU004290 | Réalisation de la gestion des clients, des animaux, des commandes et des lignes de commande. Création du tableau de bord. Ajout de la recherche, du tri, des filtres et de la pagination pour les clients et les commandes. Réalisation de l'historique et de la corbeille.  |

---

## Bilan du binôme

**Points réussis :** CRUD des utilisateurs , commande , animaux , produit 
**Difficultés principales du projet :**  affichage du tableau de board pour les graph , gestions des roles
**Notions apprises sur les fondamentaux du web (routes, données envoyées, accès à la base) :** 
utilisations d' un framework , creation des groupes de routes , utilisation des model , controller pour les envoie des donnes , utilisations des seeders 
**Points à reprendre avec l'enseignant :** presque un peu tous 
