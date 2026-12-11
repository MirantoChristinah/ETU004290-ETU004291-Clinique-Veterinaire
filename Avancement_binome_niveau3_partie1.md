# Suivi d'avancement du binôme : niveau 3, partie 1 (sécurité du compte et traçabilité)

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

## Prérequis : niveau 2 validé

- [x] Produits, commandes et lignes de commande fonctionnent, avec le total recalculé
- [x] Tri, recherche et filtres fonctionnent côté serveur
- [x] La suppression logique (`deleted_at`) fonctionne
- [x] Le tableau de bord, le profil et les retours à l'utilisateur sont en place
- [x] Le `README` et les scripts `schema.sql` et `seed.sql` sont à jour

**Points du niveau 2 encore fragiles à corriger avant de continuer :** aucun point bloquant identifié après les tests du 2026-12-11 (parcours des rôles, commandes, corbeille, formulaires).

---

## Vue d'ensemble

| # | Étape | Statut | Date de fin |
|---|---|---|---|
| 1 | Mot de passe oublié | `Terminé` | 2026-12-11 |
| 2 | Vérification de l'adresse e-mail | `Terminé` | 2026-12-11 |
| 3 | Journal des actions sensibles | `Terminé` | 2026-12-11 |
| 4 | Historique des changements de statut des commandes | `Terminé` | 2026-12-11 |
| 5 | Tests de sécurité de la partie 1 | `Terminé` | 2026-12-11 |
| 6 | Jalon de la partie 1 | `Terminé` | 2026-12-11 |

---

## Étape 1 : Mot de passe oublié

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Page de demande de réinitialisation | [x] | 2026-12-11 | … |
| Jeton aléatoire stocké avec une date d'expiration | [x] | 2026-12-11 | … |
| Lien de réinitialisation envoyé (envoi réel ou simulé) | [x] | 2026-12-11 | … |
| Page de saisie du nouveau mot de passe | [x] | 2026-12-11 | … |
| Jeton à usage unique, invalidé après emploi | [x] | 2026-12-11 | … |
| Message identique que le compte existe ou non | [x] | 2026-12-11 | … |
| Limite du nombre de demandes par adresse ou par période | [x] | 2026-12-11 | … |

**Choix à justifier :**

- Durée de validité du jeton et raison de ce choix : 1 heure pour la réinitialisation du mot de passe (fenêtre courte, usage immédiat) et 24 heures pour la vérification d'adresse (l'utilisateur peut consulter sa boîte plus tard).
- Jeton stocké en clair ou haché, avec la raison : haché en SHA-256 en base. Le jeton en clair n'existe que dans le lien envoyé ; une fuite de la base ne permet donc pas de réutiliser les liens.
- Envoi réel d'e-mail ou envoi simulé (fichier de log, outil de test) : simulé par défaut dans `app/log/mail.log` (transport `log`) ; envoi réel possible avec `mail()` en passant `mail.transport` à `mail`.

**Explication en 3 lignes : pourquoi le jeton doit expirer et ne servir qu'une fois :**

Un jeton sans expiration reste exploitable indéfiniment si le lien fuite. Un jeton à usage unique empêche de réutiliser le même lien après la première réinitialisation. La date d'expiration et la date d'utilisation sont donc contrôlées côté serveur avant toute modification.

---

## Étape 2 : Vérification de l'adresse e-mail

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Champ de suivi de la vérification (par exemple `email_verified_at`) | [x] | 2026-12-11 | … |
| Lien de vérification envoyé à l'inscription | [x] | 2026-12-11 | … |
| Renvoi possible du lien | [x] | 2026-12-11 | … |
| Accès limité tant que l'adresse n'est pas vérifiée | [x] | 2026-12-11 | … |
| Changement d'adresse : nouvelle adresse vérifiée avant remplacement | [x] | 2026-12-11 | … |
| Ancienne adresse conservée jusqu'à la confirmation | [x] | 2026-12-11 | … |

**Règle retenue pour l'accès avant vérification (fonctions bloquées ou non) et justification :**

La connexion est refusée tant que l'adresse n'est pas vérifiée ; l'utilisateur peut seulement consulter la page de renvoi du lien. Ce choix évite d'utiliser un compte avec une adresse non maîtrisée, sans empêcher la récupération du mot de passe. Pour un changement d'adresse, l'ancienne adresse reste active jusqu'à la confirmation de la nouvelle : une erreur de saisie ne bloque donc pas le compte.

---

## Étape 3 : Journal des actions sensibles

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Table `AuditLog` ajoutée au schéma | [x] | 2026-12-11 | … |
| Connexions échouées enregistrées | [x] | 2026-12-11 | … |
| Suppressions (logiques et définitives) enregistrées | [x] | 2026-12-11 | … |
| Changements de rôle enregistrés | [x] | 2026-12-11 | … |
| Écran `/admin/journal` réservé à l'administrateur | [x] | 2026-12-11 | … |
| Liste paginée avec filtre par action, utilisateur et date | [x] | 2026-12-11 | … |
| Aucune donnée sensible écrite dans le journal (mots de passe, jetons) | [x] | 2026-12-11 | … |

**Liste des actions journalisées et justification de chacune :**

| Action | Raison de la journaliser |
|---|---|
| `connexion`, `déconnexion` | Tracer l'accès au compte. |
| `connexion_echouee`, `connexion_refusee` | Détecter les tentatives abusives, les comptes inactifs ou non vérifiés. |
| `inscription`, `verification_email` | Suivre la création et l'activation des comptes. |
| `modification` (profil, mot de passe) | Garder une trace des actions sensibles sur le compte. |
| `creation`, `modification`, `mise_en_corbeille`, `suppression_definitive` | Retracer les changements sur les fiches métier. |
| `changement_statut` | Retracer l'évolution d'une commande. |
| `creation`, `modification`, `suppression` sur les rôles et comptes | Vérifier les changements de droits. |

---

## Étape 4 : Historique des changements de statut des commandes

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Table d'historique (commande, ancien statut, nouveau statut, utilisateur, date) | [x] | 2026-12-11 | … |
| Enregistrement automatique à chaque changement de statut | [x] | 2026-12-11 | … |
| Affichage chronologique dans le détail d'une commande | [x] | 2026-12-11 | … |
| Transitions de statut autorisées définies et contrôlées côté serveur | [x] | 2026-12-11 | … |

**Transitions autorisées (à compléter) :**

| Statut de départ | Statuts possibles ensuite | Rôle autorisé |
|---|---|---|
| `draft` | `validated`, `cancelled` | gestionnaire |
| `validated` | `delivered`, `cancelled` | gestionnaire |
| `delivered` | aucun (état final) | — |
| `cancelled` | aucun (état final) | — |

L'utilisateur peut modifier le contenu de ses propres commandes, mais le statut est ignoré côté serveur : seul le gestionnaire le pilote.

---

## Étape 5 : Tests de sécurité de la partie 1

| Test | Résultat attendu | Résultat constaté |
|---|---|---|
| Jeton de réinitialisation expiré | Refusé avec un message clair | 404 (jeton expiré) |
| Jeton de réinitialisation déjà utilisé | Refusé | 404 après utilisation |
| Demande de réinitialisation pour une adresse inconnue | Même message que pour une adresse connue | Message identique vérifié |
| Plusieurs demandes rapprochées | Limite appliquée | 3 jetons maximum par 15 minutes |
| Accès au journal avec un compte non administrateur | Refus (403) | 403 |
| Changement de statut non autorisé par un utilisateur | Refus | 403 sur la route de statut ; statut inchangé |

**Autres tests réalisés :** parcours des quatre rôles sans erreur PHP ; création/modification de commande et recalcul du total ; corbeille, restauration et suppression définitive ; changement d'adresse e-mail avec confirmation ; injection d'un rôle dans le profil ignorée.

---

## Étape 6 : Jalon de la partie 1

- [x] Dépôt Git propre, avec un historique de commits lisible
- [x] `README` à jour (installation, lancement, comptes de démonstration, méthode d'envoi des e-mails)
- [x] `schema.sql` et `seed.sql` à jour
- [x] Les trois fonctions (mot de passe oublié, vérification de l'e-mail, journal) présentables en démonstration

**Adresse du dernier commit :** voir `git log -1 --oneline`.

---

## Usage de l'IA

Une ligne par usage significatif (génération de code, correction d'erreur, explication, idée de conception).

| Étape | Outil utilisé | Demande faite (résumée) | Vérification effectuée | Modifications apportées au résultat |
|---|---|---|---|---|
| 1 | OpenCode (IA) | Vérifier le flux « mot de passe oublié » et ajouter une limite de demandes | Jeton expiré et jeton déjà utilisé (404), adresse inconnue (même message), 4 demandes → 3 jetons maximum | Limite de 3 demandes / 15 min, invalidation des anciens jetons, envoi du lien dans `app/log/mail.log` |
| 2 | OpenCode (IA) | Concevoir la vérification d’adresse à l’inscription et au changement d’e-mail | Inscription → lien → connexion refusée → vérification → connexion ; changement d’adresse avec ancienne adresse conservée | Ajout de `date_verification_email` et d’une table de jetons ; l’ancienne adresse n’est remplacée qu’après confirmation |
| 3 | OpenCode (IA) | Compléter le journal : connexions échouées, filtre par utilisateur, vue d’administration | `/admin/journal?utilisateur_id=1` et filtre action + utilisateur : 200 sans warning ; 403 pour un non-admin | `JournalModel` factorisé, formulaire et pagination du journal corrigés |
| 4 | OpenCode (IA) | Ajouter l’historique des changements de statut d’une commande | `draft → validated → delivered` ; transition `delivered → cancelled` refusée ; lignes d’historique en base et dans le détail | Table `historique_statuts_commandes` ; enregistrement dans `create`, `update` et `changerStatut` |
| 5 | OpenCode (IA) | Écrire des tests pour les droits et les parcours | Parcours visiteur / utilisateur / gestionnaire / administrateur, commandes, corbeille, suppression définitive, AJAX | Un test erroné a été corrigé (voir ci-dessous) ; les contrôles de rôle ont été revus |
| 6 | OpenCode (IA) | Mettre à jour le README et ce suivi d’avancement | `php -l` sur tout le projet, parcours des pages, relecture du diff | Cases cochées, limites connues corrigées, méthode d’envoi des mails documentée |

**Un exemple où la réponse de l'IA était fausse ou inadaptée, et la façon de le repérer :**

L’IA a proposé un test qui vérifiait `$user['date_verification_email'] ?? 'x'` en l’attendant à `null`. Or `??` remplace aussi une valeur `NULL` : le test échouait alors que le code était correct. Je l’ai repéré en lisant la sortie « FAIL … -> 'x' (attendu NULL) » et en vérifiant la valeur réellement en base ; j’ai corrigé le test pour comparer directement `$user['date_verification_email']` à `null`.

---

## Journal de séance

Une ligne par séance de travail.

| Date | Durée | Réalisé | Reste à faire | Blocages |
|---|---|---|---|---|
| … | … | … | … | … |

---

## Répartition du travail pour la partie 1

| Membre | Principales contributions |
|---|---|
| Membre 1 (ETU 1) | … |
| Membre 2 (ETU 2) | … |

---

## Bilan de la partie 1

**Points réussis :** …

**Difficultés principales :** …

**Notion de sécurité mieux comprise après cette partie, expliquée avec les mots du binôme :** …

**Points à reprendre avec l'enseignant :** …
