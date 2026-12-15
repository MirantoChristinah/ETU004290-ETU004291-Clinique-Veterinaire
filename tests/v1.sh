#!/bin/bash
# Test de non-régression de l'API v1.
#
# Usage :
#   ./tests/v1.sh [dossier_sortie]        # enregistre les réponses (défaut : /tmp/v1-courant)
#
# Comparer deux états du code :
#   ./tests/v1.sh /tmp/v1-avant
#   ... modifier le code ...
#   ./tests/v1.sh /tmp/v1-apres
#   diff -r /tmp/v1-avant /tmp/v1-apres    # doit être vide : la v1 ne change pas
#
# Les appels choisis ne modifient pas la base (lectures, 404 et validations 400),
# pour que le diff reste stable d'une exécution à l'autre.

BASE=${BASE:-http://localhost:8000/api/v1}
OUT=${1:-/tmp/v1-courant}
mkdir -p "$OUT"

# 1. Liste complète
curl -s "$BASE/commandes" > "$OUT/01_liste.json"

# 2. Lecture d'une commande existante
curl -s "$BASE/commandes/1" > "$OUT/02_une.json"

# 3. Lecture d'une commande inexistante (404)
curl -s "$BASE/commandes/99999" > "$OUT/03_404.json"

# 4. Route inconnue sous /api (404 JSON)
curl -s "$BASE/inconnu" > "$OUT/04_route_inconnue.json"

# 5. Création invalide : client vide + montant négatif (400, aucune écriture)
curl -s -X POST "$BASE/commandes" \
	-H "Content-Type: application/json" \
	-d '{"client":"","montant":-5}' > "$OUT/05_validation.json"

# 6. Corps JSON invalide (400)
curl -s -X POST "$BASE/commandes" \
	-H "Content-Type: application/json" \
	-d 'pas du json' > "$OUT/06_json_invalide.json"

# 7. Modification d'une commande inexistante (404)
curl -s -X PUT "$BASE/commandes/99999" \
	-H "Content-Type: application/json" \
	-d '{"client":"Test","montant":1000}' > "$OUT/07_put_404.json"

echo "Réponses v1 enregistrées dans $OUT"
