#!/usr/bin/env bash
# Test de contrat v1 : échoue si un champ/format de la v1 change.
# Usage: BASE=http://localhost:8000 ./tests/v1_contract.sh
set -euo pipefail

BASE=${BASE:-http://localhost:8000}
PASS=0
FAIL=0

ok() { PASS=$((PASS+1)); echo "OK  - $1"; }
ko() { FAIL=$((FAIL+1)); echo "ERR - $1" >&2; }

assert_eq() {
  local name="$1" got="$2" expected="$3"
  if [ "$got" = "$expected" ]; then ok "$name"; else ko "$name (attendu=$expected obtenu=$got)"; fi
}

assert_json() {
  local name="$1" json="$2" php_expr="$3"
  local result
  result=$(printf '%s' "$json" | php -r '$d=json_decode(stream_get_contents(STDIN), true); if ($d===null && json_last_error()!==JSON_ERROR_NONE){echo "INVALID_JSON"; exit(0);} $r='"$php_expr"'; echo $r ? "1" : "0";')
  if [ "$result" = "1" ]; then ok "$name"; else ko "$name"; fi
}

echo "== Contrat API v1 ($BASE) =="

# 1) Liste: tableau JSON, objets avec les champs bruts attendus
LIST=$(curl -s "$BASE/api/v1/commandes")
assert_json "liste est un tableau JSON" "$LIST" 'is_array($d) && array_is_list($d)'
assert_json "liste non vide (données de démo)" "$LIST" 'is_array($d) && count($d) > 0'
assert_json "champs v1 présents sur le 1er élément" "$LIST" 'isset($d[0]["id"], $d[0]["client_id"], $d[0]["animal_id"], $d[0]["utilisateur_id"], $d[0]["date_commande"], $d[0]["statut"], $d[0]["montant_total"], $d[0]["notes"])'
assert_json "pas d'enveloppe data/meta (v1)" "$LIST" '!isset($d["data"]) && !isset($d["meta"])'
assert_json "date_cmd non renommé manquant / date_commande brut présent" "$LIST" 'isset($d[0]["date_commande"]) && !isset($d[0]["date_cmd_renamed"])'
assert_json "montant_total est numérique (pas objet)" "$LIST" 'is_numeric($d[0]["montant_total"])'

# 2) Lecture d'une ressource existante
ONE=$(curl -s "$BASE/api/v1/commandes/1")
assert_json "lecture: objet avec id=1" "$ONE" 'is_array($d) && (int)($d["id"] ?? 0) === 1'
assert_json "lecture: champs v1 présents" "$ONE" 'isset($d["client_id"], $d["statut"], $d["montant_total"], $d["date_commande"])'

# 3) 404 ressource
BODY=$(curl -s "$BASE/api/v1/commandes/99999")
CODE=$(curl -s -o /tmp/v1_contract_404.json -w '%{http_code}' "$BASE/api/v1/commandes/99999")
assert_eq "404 commande introuvable: code HTTP" "$CODE" "404"
assert_json "404 commande: format erreur v1 (string)" "$(cat /tmp/v1_contract_404.json)" 'isset($d["erreur"]) && is_string($d["erreur"])'

# 4) 404 route inconnue
CODE=$(curl -s -o /tmp/v1_contract_route.json -w '%{http_code}' "$BASE/api/v1/inconnu")
assert_eq "404 route inconnue: code HTTP" "$CODE" "404"
assert_json "404 route: format erreur v1 (string)" "$(cat /tmp/v1_contract_route.json)" 'isset($d["erreur"]) && is_string($d["erreur"])'

# 5) Validation 400
CODE=$(curl -s -o /tmp/v1_contract_400.json -w '%{http_code}' -X POST "$BASE/api/v1/commandes" \
  -H "Content-Type: application/json" -d '{"client":"","montant":-5}')
assert_eq "validation: code HTTP 400" "$CODE" "400"
assert_json "validation: format erreur v1 (string)" "$(cat /tmp/v1_contract_400.json)" 'isset($d["erreur"]) && is_string($d["erreur"])'

# 6) En-têtes de dépréciation présents
HEADERS=$(curl -s -D - -o /dev/null "$BASE/api/v1/commandes")
echo "$HEADERS" | grep -qi '^Deprecation: true' && ok "header Deprecation présent" || ko "header Deprecation manquant"
echo "$HEADERS" | grep -qi '^Sunset:' && ok "header Sunset présent" || ko "header Sunset manquant"
echo "$HEADERS" | grep -qi '^Link:.*successor-version' && ok "header Link successor-version présent" || ko "header Link manquant"

echo ""
echo "Résultat: $PASS ok, $FAIL échec(s)"
[ "$FAIL" -eq 0 ]
