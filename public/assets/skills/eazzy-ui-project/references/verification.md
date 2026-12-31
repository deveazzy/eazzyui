# Verifikasi

## 1. Raw HTML (curl)

Gunakan User-Agent Firefox agar tidak kena 403 Cloudflare (jangan pakai `urllib` polos):

```bash
curl -sS -A 'Mozilla/5.0 (X11; Linux x86_64; rv:128.0) Gecko/20100101 Firefox/128.0' \
  -o /tmp/opencode/page.html -w '%{http_code}' https://ui.eaz-zy.site/<route>
```

Cek cepat:
- HTTP 200, tidak ada `PHP Warning`, `Fatal error`, `Parse error`.
- Keberadaan class/atribut yang diubah (contoh `ez-<prefix>-hero`, `aria-hidden="true"`).
- Untuk `i[data-lucide]` hitung hanya tag nyata; hati-hati kode contoh/nowdoc di source PHP.

## 2. Selenium Headless

Pola dasar (lihat script fix sebelumnya di `helper/ui-audit-fix-src/tools/`):

```python
import os, re, sys, time
sys.path.insert(0, '/tmp/opencode/pylibs')
from selenium import webdriver
from selenium.webdriver.firefox.options import Options
from selenium.webdriver.firefox.service import Service
from selenium.webdriver.support.ui import WebDriverWait

BASE = 'https://ui.eaz-zy.site'
LOG = '/tmp/opencode/audit/verify_gecko.log'
if os.path.exists(LOG): os.remove(LOG)
opts = Options()
opts.add_argument('-headless')
opts.add_argument('--window-size=1440,900')
opts.set_preference('devtools.console.stdout.content', True)
opts.set_preference('devtools.console.stdout.chrome', True)
d = webdriver.Firefox(options=opts, service=Service('/tmp/opencode/geckodriver', log_output=LOG))
```

- `d.set_page_load_timeout(55)`.
- Tunggu `document.readyState === "complete"`; beri jeda ~0.6–0.9 detik untuk i18n/Lucide.
- Set bahasa awal: `localStorage.setItem('eaz-lang','id')`, tema: `localStorage.setItem('eaz-theme','light')`.
- Mobile: `d.set_window_size(390, 844)` (innerWidth efektif 450); cek `document.documentElement.scrollWidth <= window.innerWidth + 1`.
- Selalu `d.quit()` di akhir (termasuk saat gagal) agar tidak ada headless Firefox/geckodriver tertinggal.

### Console Noise yang Diabaikan

Filter hanya log relevan dari origin situs. Noise yang biasa muncul dan bukan error proyek:

`services.settings`, `ads.mozilla`, `RSLoader`, `TopSitesFeed`, `WEBGL_debug`, `webcompat`, `unrecognized command line`, `new-tab`, `MARS server`, `Firefox Suggest`, `RemoteSettings`, `SearchSERP`, `Skipping.*un-needed`, `Enabled UA override`, `Registered still-not-activate`, `Failed to fetch https://ads`, `content script`, `LoginRecipes`.

### Cakupan Minimal Verifikasi

- Semua route yang diubah: HTTP 200, elemen/atribut baru ada, Lucide ter-render (`i[data-lucide]` sisa 0 di DOM).
- Interaksi utama halaman terdampak (accordion/tab/modal/form/dll) tidak rusak.
- i18n: minimal satu halaman/teks terdampak diuji ID → EN → restore ID; state demo tetap.
- Dark mode bila relevan.
- Mobile 390/450 untuk halaman sampel/terdampak.
- Console bersih.
- `php -l` via `eaz-zy run` untuk semua PHP yang diubah; `node --check` untuk JS.
- MD5 lokal vs remote identik untuk semua file yang diubah.
- Pastikan tidak ada proses headless/geckodriver tersisa; **jangan sentuh Firefox user PID 1575**.

## 3. Pengecekan Lingkungan

```bash
ps -eo pid,ppid,comm,args | grep -Ei 'firefox|geckodriver' | grep -v grep
```

Jika ada headless/geckodriver buatan sendiri, matikan hanya proses itu. Jangan hapus `/tmp/opencode/geckodriver` atau `geckodriver.tar.gz`.
