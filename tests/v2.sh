#!/bin/bash
# Test de l'API v2 : enregistre les réponses des appels en lecture/erreur.
#
# Usage :
#   ./tests/v2.sh [dossier_sortie]        # enregistre les réponses (défaut : /tmp/v2-courant)
#
# Comparer deux états du code :
#   ./tests/v2.sh /tmp/v2-avant
#   ... modifier le code ...
#   ./tests/v2.sh /tmp/v2-apres
#   diff -r /tmp/v2-avant /tmp/v2-apres
#
# Les appels choisis ne modifient pas la base (lectures, 404 et validations 400),
# pour que le diff reste stable d'une exécution à l'autre.

BASE=${BASE:-http://localhost:8000/api/v2}
OUT=${1:-/tmp/v2-courant}
mkdir -p "$OUT"

# 1. Liste paginée
curl -s "$BASE/commandes?page=1&limite=5" > "$OUT/01_liste.json"

# 2. Liste filtrée par statut
curl -s "$BASE/commandes?page=1&limite=5&statut=validated" > "$OUT/02_filtre_statut.json"

# 3. Filtre sans résultat (statut inexistant dans le schéma)
curl -s "$BASE/commandes?statut=payee" > "$OUT/03_filtre_vide.json"

# 4. Lecture d'une commande existante
curl -s "$BASE/commandes/1" > "$OUT/04_une.json"

# 5. Lecture d'une commande inexistante (404, erreur structurée)
curl -s "$BASE/commandes/99999" > "$OUT/05_404.json"

# 6. Route inconnue sous /api (404 JSON)
curl -s "$BASE/inconnu" > "$OUT/06_route_inconnue.json"

# 7. Validation invalide : client vide + montant négatif (400, aucune écriture)
curl -s -X POST "$BASE/commandes" \
	-H "Content-Type: application/json" \
	-d '{"client":"","montant":-5}' > "$OUT/07_validation.json"

# 8. Corps JSON invalide (400)
curl -s -X POST "$BASE/commandes" \
	-H "Content-Type: application/json" \
	-d 'pas du json' > "$OUT/08_json_invalide.json"

# 9. Modification d'une commande inexistante (404)
curl -s -X PUT "$BASE/commandes/99999" \
	-H "Content-Type: application/json" \
	-d '{"client":"Test","montant":1000}' > "$OUT/09_put_404.json"

# 10. Suppression d'une commande inexistante (404)
curl -s -X DELETE "$BASE/commandes/99999" > "$OUT/10_delete_404.json"

echo "Réponses v2 enregistrées dans $OUT"
