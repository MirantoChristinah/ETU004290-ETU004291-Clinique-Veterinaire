# Suivi d'avancement du binôme : niveau 3, partie 2 (confort et robustesse)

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

## Prérequis : niveau 3, partie 1 validée

- [x] Mot de passe oublié fonctionnel (jeton expirant et à usage unique)
- [x] Vérification de l'adresse e-mail fonctionnelle
- [x] Journal des actions sensibles consultable par l'administrateur
- [x] Historique des changements de statut visible dans le détail d'une commande
- [x] Les tests de sécurité de la partie 1 sont réussis

**Points de la partie 1 encore fragiles à corriger avant de continuer :** aucun
---

## Vue d'ensemble

| # | Étape | Statut | Date de fin |
|---|---|---|---|
| 1 | Corbeille et restauration | `Terminé`  | 08/12/2026|
| 2 | Alertes du tableau de bord | `Terminé` | 2026-12-11 |
| 3 | Préférences de l'utilisateur | `Terminé` | 2026-12-11 |
| 4 | Gestion de la perte de connexion | `Terminé` | 2026-12-11 |
| 5 | Contrôle qualité final | `En cours` | … |
| 6 | Jalon final du niveau 3 et démonstration | À faire | … |

---

## Étape 1 : Corbeille et restauration

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Écran de la corbeille (éléments dont `deleted_at` est rempli) | [x] |08/12/2026| ETU 2  |
| Restauration d'un élément | [x] | 08/12/2026| ETU 2|
| Suppression définitive depuis la corbeille, réservée à l'administrateur | [x] | 08/12/2026 | ETU 2 |
| Restauration et suppression définitive écrites dans le journal | [x] |09/12/2026| ETU 1 |
| Règle appliquée aux données liées lors d'une restauration | [x] | 11/12/2026 | ETU 1 |

**Règle retenue pour les données liées (exemple : restaurer un client restaure-t-il ses commandes ?) et justification :**

La suppression est logique : les enregistrements ne sont pas supprimés définitivement, mais placés dans la corbeille grâce au champ `date_suppression`.
- Lorsqu'on supprime un client, la suppression est refusée s'il possède encore des animaux ou des commandes actifs. Ainsi, restaurer un client ne nécessite pas de restaurer automatiquement d'autres éléments.
- Pour restaurer un animal, son client doit d'abord être restauré.
- Pour restaurer une commande, son client et l'animal associé doivent déjà être restaurés.
**Justification :** Ces règles permettent d'éviter les incohérences dans la base de données, par exemple une commande visible alors que son client est encore dans la corbeille. Elles permettent aussi de garder une gestion simple et facile à comprendre.

**Question à trancher et réponse du binôme : faut-il vider la corbeille automatiquement après un certain délai ? Pourquoi ?**

Non ,car une suppression définitive automatique peut faire perdre des données utiles. de préfèrence une suppression définitive manuelle par l’administrateur, tracée dans le journal.

---

## Étape 2 : Alertes du tableau de bord

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Alerte de stock bas, avec un seuil défini | [x] |11/12/2026 |  ETU 2 |
| Alerte de commandes en retard | [x] | 11/12/2026 |  ETU 2 |
| Alertes affichées avec un texte et une icône et pas la couleur seule | [x] | 11/12/2026 | ETU 1 et ETU 2 |
| Lien de chaque alerte vers la liste filtrée correspondante | [x] | 11/12/2026 | ETU 2 |
| Calcul des alertes réalisé côté base de données | [x] | 11/12/2026 | ETU 1 et ETU 2 |

**Définitions retenues :**

- Seuil de stock bas : Un produit actif est considéré en stock bas lorsqu'il lui reste 5 unités ou moins.
- Commande en retard : Une commande non supprimée est considérée en retard si son statut est « brouillon » ou « validée » et qu'elle date de 7 jours ou plus.

**Requête SQL de l'alerte de stock bas (à coller) :**

```sql
-- Nombre de produits en stock bas (seuil fixe : 5)
SELECT COUNT(*) AS alertes_stock
FROM produits
WHERE est_actif = 1
  AND date_suppression IS NULL
  AND type = 'produit'
  AND quantite_stock <= 5;

-- Commandes en retard (brouillon/validée depuis 7 jours ou plus)
SELECT COUNT(*) AS commandes_en_retard
FROM commandes o
JOIN clients c ON c.id = o.client_id
WHERE o.date_suppression IS NULL
  AND c.date_suppression IS NULL
  AND o.statut IN ('draft', 'validated')
  AND date(o.date_commande) <= date('now', '-7 days');
```

---

## Étape 3 : Préférences de l'utilisateur

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Table des préférences (par exemple `UserPreference`) ajoutée au schéma | [x] | 2026-12-11 | les deux |
| Choix de la langue (au moins deux langues pour les libellés principaux) | [x] | 2026-12-11 | les deux |
| Activation et désactivation des notifications | [x] | 2026-12-11 | les deux |
| Préférences enregistrées côté serveur | [x] | 2026-12-11 | les deux |
| Préférences retrouvées après déconnexion puis connexion depuis un autre navigateur | [x] | 2026-12-11 | les deux |

**Organisation retenue pour les textes traduits (fichiers de langue, tableau, autre) et justification :**

Tableau PHP centralisé dans `app/helpers/i18n.php` (fonction `traductions_app()`), avec une clé par libellé (`nav.dashboard`, `action.save`, etc.) et deux langues (`fr`, `en`). La fonction `t($cle)` renvoie le libellé de la langue active (stockée en session, chargée depuis la base). Justification : solution simple, sans dépendance externe, suffisante pour les libellés principaux du menu et des actions ; facile à compléter.

---

## Étape 4 : Gestion de la perte de connexion

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Message clair lorsqu'une requête échoue faute de réseau | [x] | 2026-12-11 | les deux |
| Saisie du formulaire conservée après l'échec | [x] | 2026-12-11 | les deux |
| Bouton pour réessayer | [x] | 2026-12-11 | les deux |
| Détection de l'état en ligne ou hors ligne | [x] | 2026-12-11 | les deux |
| Aucun doublon créé lorsque l'utilisateur réessaie | [x] | 2026-12-11 | les deux |

**Méthode du test (par exemple coupure du réseau dans les outils du navigateur) et résultat :**

Test via les outils navigateur (DevTools > Network > « Offline ») puis soumission d’un formulaire (AJAX et formulaire classique). Résultat : une bannière « Connexion perdue » s’affiche, l’envoi est bloqué côté client quand hors ligne, les champs restent remplis, un bouton « Réessayer » permet de relancer l’envoi après retour du réseau.

**Explication en 3 lignes : pourquoi un nouvel essai peut créer un doublon et comment l'éviter :**

Si le serveur a déjà traité la requête mais que la réponse est perdue (coupure réseau), le client croit l’envoi échoué et renvoie les mêmes données : le serveur crée alors un second enregistrement. On limite ce risque en désactivant le bouton pendant l’envoi (pas de double-clic), en n’ayant pas de renvoi automatique, et en gardant la saisie pour un réessai volontaire. Pour une protection complète, il faudrait un jeton d’idempotence côté serveur (à noter comme amélioration).

---

## Étape 5 : Contrôle qualité final

- [x] Aucun secret (mot de passe, clé, identifiant de messagerie) dans le dépôt Git
- [x] Droits vérifiés sur chaque route, y compris les nouvelles (corbeille, journal, préférences)
- [x] Base SQLite recréée de zéro à partir des scripts, sans erreur
- [ ] Parcours principaux relus par le binôme sur téléphone et sur ordinateur
- [x] Liste des fonctions non terminées, avec leur état, rédigée dans le `README`
- [ ] (Optionnel) Tests automatisés sur les parcours critiques

**Faiblesses connues du projet, expliquées honnêtement :** La traduction ne couvre que les libellés principaux (menu/actions) et pas tout le contenu des pages. La protection anti-doublon repose sur le blocage du double envoi côté client (pas de jeton d’idempotence serveur). La détection « hors ligne » dépend du navigateur (`navigator.onLine`) et ne couvre pas tous les cas de panne serveur. L’alerte stock utilise un seuil fixe (5) et non configurable par produit.

---

## Étape 6 : Jalon final du niveau 3 et démonstration

- [ ] Dépôt Git propre, avec un historique de commits lisible
- [ ] `README` à jour (installation, lancement, comptes de démonstration)
- [ ] `schema.sql` et `seed.sql` à jour
- [ ] Note de recherche complète, sources incluses

**Scénario de démonstration du niveau 3 réalisé sans erreur :**

- [ ] Demander la réinitialisation d'un mot de passe et suivre le lien reçu
- [ ] Vérifier une adresse e-mail à l'inscription
- [ ] Changer le statut d'une commande et consulter son historique
- [ ] Supprimer un élément, le retrouver dans la corbeille, puis le restaurer
- [ ] Montrer une alerte de stock bas et suivre son lien vers la liste filtrée
- [ ] Changer la langue et vérifier qu'elle est conservée après reconnexion
- [ ] Consulter le journal en tant qu'administrateur et y retrouver les actions précédentes
- [ ] Simuler une perte de connexion pendant un envoi de formulaire

**Adresse du dernier commit : …**

---

## Usage de l'IA

Une ligne par usage significatif (génération de code, correction d'erreur, explication, idée de conception).

| Étape | Outil utilisé | Demande faite (résumée) | Vérification effectuée | Modifications apportées au résultat |
|---|---|---|---|---|
| … | … | … | … | … |

**Un exemple où la réponse de l'IA était fausse ou inadaptée, et la façon de le repérer :**

…

**Une notion comprise grâce à l'IA et expliquée ici avec les mots du binôme :**

…

---

## Journal de séance

Une ligne par séance de travail.

| Date | Durée | Réalisé | Reste à faire | Blocages |
|---|---|---|---|---|
| … | … | … | … | … |

---

## Répartition du travail pour la partie 2

| Membre | Principales contributions |
|---|---|
| Membre 1 (ETU 1) | … |
| Membre 2 (ETU 2) | … |

---

## Bilan final du projet

**Points réussis :** …

**Difficultés principales du projet :** …

**Notions apprises sur les fondamentaux du web (routes, données envoyées, accès à la base) :** …

**Évolution de la façon de travailler avec l'IA entre le niveau 1 et le niveau 3 :** …

**Points à reprendre avec l'enseignant :** …
