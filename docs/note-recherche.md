# Note de recherche — VetCare

Cette note rassemble les recherches qui ont guidé les choix du binôme. Les
sources sont citées à la fin.

## 1. Authentification et mots de passe

- Le mot de passe est haché avec `password_hash` et vérifié avec
  `password_verify`. Le mot de passe en clair n'est jamais stocké ni journalisé.
- La session est régénérée après connexion avec `session_regenerate_id(true)`.
- Le cookie de session utilise `HttpOnly`, `SameSite=Lax` et `Secure` lorsque le
  site est servi en HTTPS.
- Les comptes désactivés sont refusés à la connexion et vérifiés à chaque
  requête protégée.
- L'inscription ne permet pas de choisir son rôle : le serveur impose
  `utilisateur`.

## 2. Autorisation et rôles

- Trois rôles : `utilisateur`, `gestionnaire`, `administrateur`.
- Un middleware vérifie l'authentification, un autre vérifie le rôle.
- Les règles métier sont aussi contrôlées dans les contrôleurs : un utilisateur
  ne modifie que ses propres commandes, le gestionnaire peut modifier toutes les
  commandes, l'administrateur ne modifie pas les données métier.
- La suppression définitive depuis la corbeille est réservée à l'administrateur.
- Les refus renvoient une page 403 sans révéler d'information sensible.

## 3. Navigation et profil

- Une barre latérale regroupe les écrans de gestion.
- Le fil d'Ariane rappelle la position dans l'application.
- Les liens actifs utilisent `aria-current="page"`.
- Le profil permet de modifier le nom et le mot de passe. Le rôle n'est jamais
  modifiable depuis ce formulaire.
- Les filtres et la pagination restent dans l'URL, ce qui permet de revenir en
  arrière sans perdre le contexte.

## 4. Retour utilisateur

- Chaque action affiche un message de succès ou d'erreur.
- Les messages sont textuels et utilisent `role="alert"` ou `role="status"`.
- Les formulaires conservent les valeurs saisies après une erreur.
- Les formulaires longs ou AJAX désactivent le bouton pendant l'envoi et
  affichent « Enregistrement… ».
- Une protection empêche le double envoi.
- Les états vides expliquent quoi faire : effacer les filtres ou créer une fiche.

## 5. Listes, recherche et tri

- La recherche est faite avec des requêtes préparées et des paramètres `LIKE`.
- Le tri est effectué côté serveur avec une liste blanche de colonnes : aucune
  colonne fournie par l'utilisateur n'est insérée directement dans le SQL.
- La pagination utilise `LIMIT` et `OFFSET`.
- Une recherche textuelle est déclenchée après un délai de 500 ms pour éviter
  une requête à chaque frappe.
- Les filtres disponibles sont le statut, la date, la catégorie et le type selon
  l'écran.

## 6. Détail et formulaire

- Chaque fiche a une page de détail avec les informations utiles et les actions
  autorisées.
- Les formulaires sont découpés en sections et les champs obligatoires sont
  marqués.
- La validation est faite côté serveur, même si le navigateur propose une
  validation HTML.
- Les données liées (client, animal, produit) sont vérifiées avant
  l'enregistrement.

## 7. Suppression et corbeille

- Les données métier utilisent une suppression logique : `date_suppression`
  joue le rôle du champ `deleted_at`.
- Une fiche archivée n'apparaît plus dans les listes actives.
- La restauration est réservée au gestionnaire.
- La suppression définitive est réservée à l'administrateur.
- SQLite applique les clés étrangères avec `PRAGMA foreign_keys = ON`. Une
  suppression définitive peut donc être bloquée si des données liées existent.

## 8. Tableau de bord et graphique

- Les indicateurs sont calculés par SQL : commandes de la période, chiffre
  d'affaires, commandes en attente, clients actifs et alertes de stock.
- Le chiffre d'affaires additionne les commandes `validated` et `delivered`.
- Les totaux excluent les fiches archivées et les clients archivés, comme les
  listes.
- Le graphique montre les commandes des sept derniers jours.
- Une période est choisie dans l'URL (`?periode=jour`, `semaine`, `mois`,
  `annee`, `tout`), ce qui garde l'écran partageable.

## 9. Commandes et calcul du total

- Une commande possède plusieurs lignes.
- Le prix unitaire est recopié depuis le produit au moment de la commande.
- Le total de chaque ligne est calculé par SQLite, puis le total de la commande
  est recalculé après chaque ajout, modification ou suppression de ligne.
- Les transitions de statut sont contrôlées :
  `draft → validated → delivered`, avec annulation possible avant l'état final.

## 10. Accessibilité et responsive

- Contraste vérifié pour les boutons principaux et secondaires.
- Information jamais portée uniquement par la couleur.
- Étiquettes de formulaires explicites.
- Zones tactiles suffisantes.
- Mise en page adaptée aux petites largeurs.
- Respect des préférences de réduction de mouvement si nécessaire.

## Sources

- PHP — Mots de passe : https://www.php.net/manual/fr/book.password.php
- PHP — Sessions : https://www.php.net/manual/fr/book.session.php
- PHP — PDO et requêtes préparées : https://www.php.net/manual/fr/pdo.prepared-statements.php
- FlightPHP — Documentation : https://docs.flightphp.com/
- SQLite — Clés étrangères : https://www.sqlite.org/foreignkeys.html
- SQLite — Requêtes et agrégats : https://www.sqlite.org/lang_select.html
- MDN — Formulaires HTML : https://developer.mozilla.org/fr/docs/Learn/Forms
- MDN — Validation des formulaires : https://developer.mozilla.org/fr/docs/Learn/Forms/Form_validation
- MDN — Accessibilité : https://developer.mozilla.org/fr/docs/Web/Accessibility
- WCAG 2.2 — Contrastes : https://www.w3.org/WAI/WCAG22/Understanding/contrast-minimum.html
- OWASP — Contrôle d'accès : https://owasp.org/www-project-top-ten/2021/A01_2021-Broken_Access_Control
- OWASP — XSS : https://owasp.org/www-community/attacks/xss/
