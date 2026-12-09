# Maquettes textuelles — VetCare

Les maquettes sont décrites en texte pour rester lisibles dans le dépôt. Elles
correspondent aux écrans réalisés dans `app/views/`.

## 1. Connexion

```text
┌──────────────────────────────────────────────────────────────┐
│ 🐾 VetCare                                                   │
│                                                              │
│   Connexion à votre espace                                   │
│   ┌──────────────────────────────────────────────────────┐   │
│   │ Adresse e-mail                                       │   │
│   │ [                                                  ] │   │
│   │ Mot de passe                    [ ] Afficher         │   │
│   │ [                                                  ] │   │
│   │ [           Se connecter                          ]   │   │
│   │ Mot de passe oublié ?  ·  Créer un compte            │   │
│   └──────────────────────────────────────────────────────┘   │
└──────────────────────────────────────────────────────────────┘
```

## 2. Tableau de bord

```text
┌───────────────┬───────────────────────────────────────────────────────────┐
│ 🐾 VetCare    │ Tableau de bord                    Période [Aujourd'hui ▾] │
│               │ [Ajouter un client] [Nouvelle commande]                   │
│ Tableau       ├────────────┬────────────┬────────────┬────────────┬───────┤
│ Clients       │ Commandes  │ CA période │ En attente │ Clients    │ Stock │
│ Animaux       │     1      │  65 000 Ar │     2      │     4      │   3   │
│ Commandes     ├──────────────────────────────┬───────────────────────────┤
│ Produits      │ Activité des 7 derniers jours│ Commandes récentes        │
│ Catégories    │ ▁ ▂ ▄ ▃ ▅ ▂ ▁                │ CMD-0001 · Client · 65k   │
│ Historique    │                              │ CMD-0002 · Client · 8k    │
│ Corbeille     │                              │                           │
└───────────────┴──────────────────────────────┴───────────────────────────┘
```

## 3. Liste des commandes

```text
Commandes
[ Rechercher client ou numéro ] [Statut ▾] [Du ____] [Au ____] [Filtrer]
┌────────────┬───────────────┬──────────┬──────────┬────────────┬──────────┐
│ Date ↕     │ Client ↕      │ Animal ↕ │ Statut ↕ │ Total ↕    │ Détail   │
├────────────┼───────────────┼──────────┼──────────┼────────────┼──────────┤
│ 2026-12-09 │ Rasoa Rakoto  │ Fido     │ Validée  │ 65 000     │ #1       │
│ 2026-12-08 │ Hery Andrian. │ Rex      │ Brouillon│ 8 000      │ #2       │
└────────────┴───────────────┴──────────┴──────────┴────────────┴──────────┘
1 résultat · page 1 sur 1
```

## 4. Détail d'une commande

```text
Commandes / Détail #1
[Modifier] [Annuler la commande] [Supprimer]

Client      Rasoa Rakoto
Animal      Fido
Date        2026-12-09
Statut      Validée
Notes       Consultation + antiparasitaire

Articles
┌──────────────────────────┬─────────┬────────────┬────────────┐
│ Produit                  │ Quantité│ Prix unit. │ Total      │
├──────────────────────────┼─────────┼────────────┼────────────┤
│ Consultation générale    │    1    │ 35 000 Ar  │ 35 000 Ar  │
│ Antiparasitaire chien    │    2    │ 15 000 Ar  │ 30 000 Ar  │
└──────────────────────────┴─────────┴────────────┴────────────┘
Total : 65 000 Ar
```

## 5. Formulaire de commande

```text
Commandes / Nouvelle commande

1. Client et animal
   Client * [Choisir un client ▾]   Animal [Aucun animal ▾]
   Statut  [Brouillon ▾]

2. Articles de la commande
   [Produit ou service ▾]  [Quantité]  [＋ Ajouter une ligne]
   Notes [                                                       ]

[Annuler]                         [Enregistrer la commande]
```

## 6. Corbeille

```text
Corbeille
Le gestionnaire restaure les fiches. L'administrateur supprime définitivement.

┌──────────┬──────────────────────┬─────────────────────┬──────────────────┐
│ Type     │ Élément              │ Supprimé le         │ Actions          │
├──────────┼──────────────────────┼─────────────────────┼──────────────────┤
│ Commande │ Commande #2          │ 2026-12-09 02:34    │ Restaurer        │
│ Client   │ Mialy Rabe           │ 2026-12-08 10:12    │ Restaurer        │
└──────────┴──────────────────────┴─────────────────────┴──────────────────┘
```

## 7. Mobile

```text
┌─────────────────────────────┐
│ ☰  🐾 VetCare       Profil  │
├─────────────────────────────┤
│ Commandes                   │
│ [Rechercher…            ]   │
│ [Statut ▾] [Du] [Au]        │
│ ┌─────────────────────────┐ │
│ │ 2026-12-09 · Validée    │ │
│ │ Rasoa Rakoto · 65 000   │ │
│ │ [Voir le détail]        │ │
│ └─────────────────────────┘ │
│                             │
│ [Précédent] [Suivant]       │
└─────────────────────────────┘
```
