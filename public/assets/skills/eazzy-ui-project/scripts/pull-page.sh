#!/usr/bin/env bash
# Mengambil HTML hasil render halaman referensi EazZy UI untuk melihat struktur DOM nyata.
# Pemakaian:
#   bash scripts/pull-page.sh [--out DIR] [route ...]
# Contoh:
#   bash scripts/pull-page.sh dashboard profile atoms
#   bash scripts/pull-page.sh --out ./reference-pages dashboard login advanced-table
# Tanpa argumen route: mengambil halaman acuan utama (dashboard, profile, atoms, login, advanced-table, form-wizard).
set -euo pipefail

BASE="${EAZZY_BASE_URL:-https://ui.eaz-zy.site}"
OUT="${EAZZY_PAGE_OUT:-./reference-pages}"
UA="Mozilla/5.0 (X11; Linux x86_64; rv:128.0) Gecko/20100101 Firefox/128.0"

usage() {
  cat <<'EOF'
Pemakaian: bash scripts/pull-page.sh [--out DIR] [route ...]

  --out DIR    Folder tujuan (default: ./reference-pages)
  route        Route tanpa garis miring awal, mis. dashboard, profile, atoms, login.
               Bisa juga URL penuh http(s)://...
               Tanpa route: dashboard profile atoms login advanced-table form-wizard

Variabel lingkungan:
  EAZZY_BASE_URL  URL dasar situs (default: https://ui.eaz-zy.site)
  EAZZY_PAGE_OUT  Folder tujuan default (default: ./reference-pages)
EOF
}

routes=()
while [ "$#" -gt 0 ]; do
  case "$1" in
    -h|--help) usage; exit 0 ;;
    --out)
      if [ "$#" -lt 2 ]; then echo "Butuh nilai setelah --out" >&2; exit 1; fi
      OUT="$2"; shift 2 ;;
    -*) echo "Opsi tidak dikenal: $1" >&2; usage >&2; exit 1 ;;
    *) routes+=("$1"); shift ;;
  esac
done

if [ "${#routes[@]}" -eq 0 ]; then
  routes=(dashboard profile atoms login advanced-table form-wizard)
fi

mkdir -p "$OUT"

fetch_page() {
  local route="$1"
  local url path name out code
  if [[ "$route" =~ ^https?:// ]]; then
    url="$route"
    path="${route#*://*/}"
  else
    path="${route#/}"
    url="$BASE/$path"
  fi
  name="${path:-home}"
  name="${name%%\?*}"
  name="$(printf '%s' "$name" | tr '/?' '__')"
  [ "$name" = "home" ] && name="home"
  out="$OUT/${name}.html"

  code=$(curl -sS -L -A "$UA" -o "$out" -w '%{http_code}' "$url") || {
    echo "FAIL  $route ($url)" >&2
    rm -f "$out"
    return 1
  }
  if [ "$code" != "200" ]; then
    echo "FAIL  HTTP $code $url" >&2
    rm -f "$out"
    return 1
  fi
  local bytes
  bytes=$(wc -c < "$out" | tr -d ' ')
  echo "OK    $route -> $out ($bytes byte)"
}

failed=0
for route in "${routes[@]}"; do
  fetch_page "$route" || failed=1
done

if [ "$failed" -ne 0 ]; then
  echo "Sebagian halaman gagal diambil. Periksa route atau koneksi." >&2
  exit 1
fi

echo "Selesai. HTML referensi tersimpan di: $OUT"
echo "Tips: buka file di browser atau telusuri urutan <main> → <header> → <section> → <footer>."
