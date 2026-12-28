#!/usr/bin/env bash
# Tester tilbagetrækning mod en lokal PHP server. Rører ikke hjemmesiden.
set -euo pipefail
cd "$(dirname "$0")/.."
data=$(mktemp -d)
port=${PORT:-8791}
token=test-token-test-token-test-token-1234
mkdir "$data/crowns-blog"
php -r 'echo "<?php return " . var_export(["blog_token_hash" => hash("sha256", $argv[1]), "blog_auto_publish" => true], true) . ";";' "$token" > "$data/config.php"
cat > "$data/crowns-blog/articles.json" <<'J'
{"proeve": {
  "da": {"draft": {"title": "A", "description": "B", "body": "C"}, "revision": "1", "published": {"title": "A", "description": "B", "body": "C", "updated": "2026-01-01"}},
  "en": {"draft": {"title": "D", "description": "E", "body": "F"}, "revision": "1", "published": {"title": "D", "description": "E", "body": "F", "updated": "2026-01-01"}}},
 "anden": {"da": {"draft": {"title": "G", "description": "H", "body": "I"}, "revision": "1", "published": {"title": "G", "description": "H", "body": "I", "updated": "2026-01-01"}}}}
J
TRUCKSPOTTING_DATA="$data" php -S "127.0.0.1:$port" blog/index.php > /dev/null 2>&1 &
server=$!
trap 'kill "$server"; rm -r "$data"' EXIT
base="http://127.0.0.1:$port"
for _ in $(seq 50); do curl -s -o /dev/null "$base/blog/" && break; sleep 0.1; done

status() { curl -s -o /dev/null -w '%{http_code}' "$base/blog/crowns/$1/"; }
expect() { [ "$2" = "$3" ] || { echo "FEJL: $1, fik $2, ventede $3"; exit 1; }; echo "ok: $1"; }
withdraw() { BLOG_ORIGIN="$base" BLOG_TOKEN="$1" BLOG_PRODUCT=crowns BLOG_SLUG="$2" python3 scripts/blog_unpublish.py 2>&1 || true; }

expect "artiklen vises før" "$(status da/proeve)" 200
expect "forkert nøgle afvises" "$(withdraw forkert-forkert-forkert-forkert-12 proeve)" "127.0.0.1:$port returned HTTP 401"
expect "artiklen vises stadig" "$(status da/proeve)" 200
expect "alle sprog trækkes tilbage" "$(withdraw "$token" proeve)" "Trukket tilbage: proeve (da, en)"
expect "dansk er væk" "$(status da/proeve)" 404
expect "engelsk er væk" "$(status en/proeve)" 404
expect "andre artikler er urørt" "$(status da/anden)" 200
expect "kladden er bevaret" "$(php -r 'echo json_decode(file_get_contents($argv[1]), true)["proeve"]["da"]["draft"]["title"];' "$data/crowns-blog/articles.json")" A
expect "ukendt artikel giver fejl" "$(withdraw "$token" findes-ikke)" "127.0.0.1:$port returned HTTP 404"
