#!/usr/bin/env bash
# Menarik aset dasar EazZy UI dari ui.eaz-zy.site ke proyek baru.
# Pemakaian:
#   bash scripts/pull-assets.sh /path/ke/proyek/public [vendor ...]
# Contoh vendor: splide flatpickr xlsx jspdf luxon tabulator pnotify pickr qrcode animate tom-select imagesloaded masonry nprogress apexcharts tinymce
set -euo pipefail

BASE="${EAZZY_BASE_URL:-https://ui.eaz-zy.site}"
DEST="${1:-}"
if [ -z "$DEST" ]; then
  echo "Pemakaian: bash scripts/pull-assets.sh <dest-dir> [vendor ...]" >&2
  exit 1
fi
shift || true

UA="Mozilla/5.0 (X11; Linux x86_64; rv:128.0) Gecko/20100101 Firefox/128.0"

fetch() {
  local rel="$1"
  local out="$DEST/$rel"
  mkdir -p "$(dirname "$out")"
  local code
  code=$(curl -sS -A "$UA" -o "$out" -w '%{http_code}' "$BASE/$rel")
  if [ "$code" != "200" ]; then
    echo "FAIL $code $BASE/$rel" >&2
    rm -f "$out"
    return 1
  fi
  echo "OK   $rel"
}

BASE_FILES=(
  assets/fonts/inter-latin-wght-normal.woff2
  css/fonts.css
  css/style.css
  css/ui-header.css
  css/ui-theme.css
  css/ui-dashboard.css
  assets/images/logo.svg
  assets/images/logo.png
  assets/images/logo-512.png
  assets/images/favicon-16x16.png
  assets/images/favicon-32x32.png
  assets/images/apple-touch-icon-180x180.png
  assets/images/og-home.png
  assets/vendor/lucide/umd/lucide.min.js
  assets/vendor/nprogress/nprogress.js
  assets/vendor/nprogress/nprogress.min.js
  assets/vendor/nprogress/nprogress.css
  js/global.js
  js/header.js
  js/data/navigation-data.js
  js/data/translations.js
  js/data/content-translations.js
  js/modules/i18n.js
  js/modules/content-translator.js
  js/modules/theme.js
  js/modules/nprogress-utils.js
  layout/SiteHeader.php
  layout/header.php
  layout/footer.php
  layout/sidebar-left.php
)

for f in "${BASE_FILES[@]}"; do fetch "$f"; done

vendor_files() {
  case "$1" in
    animate)      echo "assets/vendor/animate/animate.min.css" ;;
    apexcharts)   echo "assets/vendor/apexcharts/apexcharts.min.js" ;;
    flatpickr)    echo "assets/vendor/flatpickr/flatpickr.min.css assets/vendor/flatpickr/flatpickr.min.js" ;;
    imagesloaded) echo "assets/vendor/imagesloaded/imagesloaded.pkgd.min.js" ;;
    jspdf)        echo "assets/vendor/jspdf/jspdf.umd.min.js assets/vendor/jspdf/jspdf.plugin.autotable.min.js" ;;
    luxon)        echo "assets/vendor/luxon/luxon.min.js" ;;
    masonry)      echo "assets/vendor/masonry/masonry.pkgd.min.js" ;;
    pickr)        echo "assets/vendor/pickr/pickr.min.js assets/vendor/pickr/css/classic.min.css" ;;
    pnotify)      echo "assets/vendor/pnotify/PNotify.js assets/vendor/pnotify/PNotifyButtons.js assets/vendor/pnotify/PNotifyBrightTheme.css" ;;
    qrcode)       echo "assets/vendor/qrcode/qr-code-styling.js" ;;
    splide)       echo "assets/vendor/splide/splide.min.css assets/vendor/splide/splide.min.js" ;;
    tabulator)    echo "assets/vendor/tabulator/tabulator.min.css assets/vendor/tabulator/tabulator.min.js" ;;
    tinymce)      echo "assets/vendor/tinymce/tinymce.min.js assets/vendor/tinymce/langs/id.js" ;;
    tom-select)   echo "assets/vendor/tom/js/tom-select.complete.min.js" ;;
    xlsx)         echo "assets/vendor/xlxs/xlsx.min.js" ;;
    nprogress)    echo "assets/vendor/nprogress/nprogress.js assets/vendor/nprogress/nprogress.min.js assets/vendor/nprogress/nprogress.css" ;;
    *)            echo "" ;;
  esac
}

for vendor in "$@"; do
  files="$(vendor_files "$vendor")"
  if [ -z "$files" ]; then
    echo "Vendor tidak dikenal: $vendor" >&2
    exit 1
  fi
  for f in $files; do fetch "$f"; done
done

if [ "$#" -gt 0 ] && [[ " $* " == *" tinymce "* ]]; then
  echo "CATATAN TinyMCE: salin juga folder /assets/vendor/tinymce/{plugins,themes,models,icons,skins} dari ui.eaz-zy.site (atau sumber resmi) agar editor berfungsi."
fi

echo "Selesai. Aset dasar tersimpan di: $DEST"
