/*
 * @author    [EazZy Studio]
 * @copyright Copyright (c) [2025] [EazZy Studio]
 * @license   https://opensource.org/licenses/MIT MIT License
 */

const TINYMCE_TEXT = {
  id: {
    copyLabel: "Salin",
    copied: "Tersalin!",
    copyFailed: "Gagal",
    copyCodeAria: "Salin kode",
    codeCopied: "Kode disalin ke clipboard.",
    copyError: "Gagal menyalin kode.",
    vendorMissing: "Library TinyMCE belum dimuat. Muat ulang halaman.",
    tocAria: "Daftar isi TinyMCE",

    light: "Terang",
    dark: "Gelap",
    paletteEmerald: "Zamrud",
    paletteBlue: "Biru",
    paletteIndigo: "Indigo",
    paletteTeal: "Teal",
    paletteAmber: "Amar",
    paletteApplied: "Palet {name} diterapkan.",
    themePreviewLabel: "Pratinjau palet",
    themePreviewTitle: "Warna aksen TinyMCE: {name}",
    themeToggle: "Ganti Tema",
    themeSiteLabel: "Tema situs: {theme}",

    sampleArtikel: "Artikel",
    sampleTugas: "Daftar Tugas",
    sampleKutipan: "Kutipan",
    sampleArtikelHtml:
      "<h2>Mengenal TinyMCE</h2><p>TinyMCE adalah editor teks kaya berbasis web yang memudahkan penulisan konten terstruktur langsung di browser.</p><ul><li>Format teks lengkap</li><li>Dukungan daftar dan tautan</li><li>Tampilan WYSIWYG</li></ul><p>Silakan ubah teks ini untuk mencoba editor.</p>",
    sampleTugasHtml:
      "<h2>Daftar Tugas Harian</h2><ol><li>Meninjau dokumentasi TinyMCE</li><li>Menyesuaikan toolbar editor</li><li>Menguji penyimpanan konten</li></ol><p><strong>Catatan:</strong> gunakan tombol undo dan redo untuk mencoba riwayat perubahan.</p>",
    sampleKutipanHtml:
      "<blockquote><p>Konten yang baik lahir dari alur menulis yang nyaman dan konsisten.</p></blockquote><p>— Tim EazZy UI</p>",
    sampleDefaultHtml:
      "<h2>Contoh Konten</h2><p>Gunakan editor ini untuk mencoba berbagai konfigurasi TinyMCE. Konten akan dipertahankan saat editor dibangun ulang.</p><ul><li>Judul dan paragraf</li><li>Daftar berbutir</li><li>Format tebal dan miring</li></ul>",
    sampleEventHtml:
      "<h2>Uji Event Editor</h2><p>Klik di dalam editor atau ubah teks untuk melihat event tercatat pada log di bawah.</p>",

    dasarClear: "Kosongkan",
    dasarStatus: "Editor siap: {words} kata, {chars} karakter.",
    dasarCleared: "Editor dikosongkan.",

    presetRingkas: "Ringkas",
    presetStandar: "Standar",
    presetLengkap: "Lengkap",
    toolbarReset: "Atur Ulang",
    toolbarStatus: "Preset {preset} diterapkan.",
    toolbarResetDone: "Toolbar diatur ulang ke preset Standar.",

    pluginReset: "Atur Ulang",
    pluginStatus: "{count} plugin aktif.",
    pluginResetDone: "Plugin diatur ulang ke bawaan.",

    kontenGet: "Ambil HTML",
    kontenSetBtn: "Isi Contoh",
    kontenInsertBtn: "Sisipkan Konten",
    kontenClearBtn: "Kosongkan",
    kontenReadonlyEnable: "Aktifkan Mode Baca",
    kontenReadonlyDisable: "Kembali ke Mode Edit",
    kontenStatusInitial: "Editor konten siap.",
    kontenHtmlTaken: "HTML konten diambil.",
    kontenSetDone: "Contoh konten diterapkan.",
    kontenInsertDone: "Konten disisipkan ke editor.",
    kontenCleared: "Konten dikosongkan.",
    kontenReadonlyOn: "Mode baca aktif. Editor terkunci.",
    kontenReadonlyOff: "Mode edit aktif kembali.",
    kontenHtmlEmpty: "Belum ada output HTML.",
    kontenInsertedParagraph: "Paragraf tambahan dari operasi insertContent().",

    eventSetBtn: "Set Konten",
    eventInsertBtn: "Sisipkan",
    eventFocusBtn: "Fokus",
    eventUndoBtn: "Urungkan",
    eventRedoBtn: "Ulangi",
    eventClear: "Bersihkan Log",
    eventInitial: "Belum ada event tercatat.",
    eventCount: "{count} event tercatat.",
    eventLogCleared: "Log event dibersihkan.",
    eventLogEntry: "{event} — {detail}",
    eventSetDone: "Konten baru diterapkan.",
    eventInsertDone: "Konten disisipkan.",
    eventFocusDone: "Editor difokuskan.",
    eventUndoDone: "Undo dijalankan.",
    eventRedoDone: "Redo dijalankan.",
    eventDetailFocus: "fokus",
    eventDetailBlur: "kehilangan fokus",
    eventDetailChange: "konten berubah",
    eventDetailUndo: "riwayat dibatalkan",
    eventDetailRedo: "riwayat diulang",

    apiReset: "Atur Ulang",
    apiStatusInitial: "Pilih operasi API untuk memulai.",
    apiOutputEmpty: "Belum ada output.",
    apiSetContent: "setContent() dipanggil.",
    apiGetContent: "getContent() mengembalikan {length} karakter.",
    apiInsertContent: "insertContent() dipanggil.",
    apiExecBold: "execCommand('Bold') dipanggil.",
    apiUndo: "undoManager.undo() dipanggil.",
    apiRedo: "undoManager.redo() dipanggil.",
    apiFocus: "focus() dipanggil.",
    apiSave: "save() dipanggil; konten tersinkron ke textarea.",
    apiModeReadonly: "mode.set('readonly') dipanggil.",
    apiModeDesign: "mode.set('design') dipanggil.",
    apiResetDone: "Operasi API diatur ulang.",

    konfigurasiReset: "Atur Ulang",
    konfigurasiApplied: "Konfigurasi diterapkan.",
    konfigurasiUpdated: "Konfigurasi diperbarui: preset {preset}, tinggi {height} px.",
    konfigurasiResetDone: "Konfigurasi diatur ulang.",

    placeholderDasar: "Tulis konten Anda di sini...",
    placeholderToolbar: "Tulis konten untuk menguji preset toolbar...",
    placeholderPlugin: "Tulis konten untuk menguji plugin...",
    placeholderKonten: "Tulis atau ubah konten di sini...",
    placeholderEvent: "Ketik untuk memicu event editor...",
    placeholderApi: "Gunakan tombol API di atas...",
    placeholderKonfigurasi: "Tulis konten untuk konfigurasi kustom...",
    placeholderContoh: "Tulis konten Anda di sini...",
  },
  en: {
    copyLabel: "Copy",
    copied: "Copied!",
    copyFailed: "Failed",
    copyCodeAria: "Copy code",
    codeCopied: "Code copied to clipboard.",
    copyError: "Failed to copy code.",
    vendorMissing: "TinyMCE library is not loaded. Reload the page.",
    tocAria: "TinyMCE table of contents",

    light: "Light",
    dark: "Dark",
    paletteEmerald: "Emerald",
    paletteBlue: "Blue",
    paletteIndigo: "Indigo",
    paletteTeal: "Teal",
    paletteAmber: "Amber",
    paletteApplied: "{name} palette applied.",
    themePreviewLabel: "Palette preview",
    themePreviewTitle: "TinyMCE accent color: {name}",
    themeToggle: "Switch Theme",
    themeSiteLabel: "Site theme: {theme}",

    sampleArtikel: "Article",
    sampleTugas: "Task List",
    sampleKutipan: "Quote",
    sampleArtikelHtml:
      "<h2>Getting to Know TinyMCE</h2><p>TinyMCE is a web-based rich text editor that makes writing structured content directly in the browser easy.</p><ul><li>Complete text formatting</li><li>Lists and links support</li><li>WYSIWYG view</li></ul><p>Try editing this text to test the editor.</p>",
    sampleTugasHtml:
      "<h2>Daily Task List</h2><ol><li>Review TinyMCE documentation</li><li>Customize the editor toolbar</li><li>Test content persistence</li></ol><p><strong>Note:</strong> use the undo and redo buttons to try the change history.</p>",
    sampleKutipanHtml:
      "<blockquote><p>Great content comes from a comfortable and consistent writing flow.</p></blockquote><p>— EazZy UI Team</p>",
    sampleDefaultHtml:
      "<h2>Sample Content</h2><p>Use this editor to try different TinyMCE configurations. Content is preserved when the editor is rebuilt.</p><ul><li>Headings and paragraphs</li><li>Bullet lists</li><li>Bold and italic formatting</li></ul>",
    sampleEventHtml:
      "<h2>Test Editor Events</h2><p>Click inside the editor or edit the text to see events recorded in the log below.</p>",

    dasarClear: "Clear",
    dasarStatus: "Editor ready: {words} words, {chars} characters.",
    dasarCleared: "Editor cleared.",

    presetRingkas: "Compact",
    presetStandar: "Standard",
    presetLengkap: "Complete",
    toolbarReset: "Reset",
    toolbarStatus: "{preset} preset applied.",
    toolbarResetDone: "Toolbar reset to the Standard preset.",

    pluginReset: "Reset",
    pluginStatus: "{count} plugins active.",
    pluginResetDone: "Plugins reset to defaults.",

    kontenGet: "Get HTML",
    kontenSetBtn: "Fill Sample",
    kontenInsertBtn: "Insert Content",
    kontenClearBtn: "Clear",
    kontenReadonlyEnable: "Enable Read Mode",
    kontenReadonlyDisable: "Back to Edit Mode",
    kontenStatusInitial: "Content editor ready.",
    kontenHtmlTaken: "Content HTML retrieved.",
    kontenSetDone: "Sample content applied.",
    kontenInsertDone: "Content inserted into the editor.",
    kontenCleared: "Content cleared.",
    kontenReadonlyOn: "Read mode active. Editor locked.",
    kontenReadonlyOff: "Edit mode active again.",
    kontenHtmlEmpty: "No HTML output yet.",
    kontenInsertedParagraph: "Additional paragraph from the insertContent() operation.",

    eventSetBtn: "Set Content",
    eventInsertBtn: "Insert",
    eventFocusBtn: "Focus",
    eventUndoBtn: "Undo",
    eventRedoBtn: "Redo",
    eventClear: "Clear Log",
    eventInitial: "No events recorded yet.",
    eventCount: "{count} events recorded.",
    eventLogCleared: "Event log cleared.",
    eventLogEntry: "{event} — {detail}",
    eventSetDone: "New content applied.",
    eventInsertDone: "Content inserted.",
    eventFocusDone: "Editor focused.",
    eventUndoDone: "Undo executed.",
    eventRedoDone: "Redo executed.",
    eventDetailFocus: "focus",
    eventDetailBlur: "blur",
    eventDetailChange: "content changed",
    eventDetailUndo: "history undone",
    eventDetailRedo: "history redone",

    apiReset: "Reset",
    apiStatusInitial: "Choose an API operation to start.",
    apiOutputEmpty: "No output yet.",
    apiSetContent: "setContent() called.",
    apiGetContent: "getContent() returned {length} characters.",
    apiInsertContent: "insertContent() called.",
    apiExecBold: "execCommand('Bold') called.",
    apiUndo: "undoManager.undo() called.",
    apiRedo: "undoManager.redo() called.",
    apiFocus: "focus() called.",
    apiSave: "save() called; content synced to textarea.",
    apiModeReadonly: "mode.set('readonly') called.",
    apiModeDesign: "mode.set('design') called.",
    apiResetDone: "API operation reset.",

    konfigurasiReset: "Reset",
    konfigurasiApplied: "Configuration applied.",
    konfigurasiUpdated: "Configuration updated: preset {preset}, height {height} px.",
    konfigurasiResetDone: "Configuration reset.",

    placeholderDasar: "Write your content here...",
    placeholderToolbar: "Write content to test toolbar presets...",
    placeholderPlugin: "Write content to test plugins...",
    placeholderKonten: "Write or modify content here...",
    placeholderEvent: "Type to trigger editor events...",
    placeholderApi: "Use the API buttons above...",
    placeholderKonfigurasi: "Write content for the custom configuration...",
    placeholderContoh: "Write your content here...",
  },
};

const TINYMCE_PALETTES = {
  emerald: { color: "#059669", key: "paletteEmerald" },
  blue: { color: "#2563eb", key: "paletteBlue" },
  indigo: { color: "#4f46e5", key: "paletteIndigo" },
  teal: { color: "#0d9488", key: "paletteTeal" },
  amber: { color: "#d97706", key: "paletteAmber" },
};

const EDITOR_IDS = {
  dasar: "dasar-editor",
  toolbar: "toolbar-editor",
  plugin: "plugin-editor",
  konten: "konten-editor",
  event: "event-editor",
  api: "api-editor",
  konfigurasi: "konfigurasi-editor",
  contoh: "tinymce-editor",
};

const EDITOR_PLACEHOLDERS = {
  dasar: "placeholderDasar",
  toolbar: "placeholderToolbar",
  plugin: "placeholderPlugin",
  konten: "placeholderKonten",
  event: "placeholderEvent",
  api: "placeholderApi",
  konfigurasi: "placeholderKonfigurasi",
  contoh: "placeholderContoh",
};

const DEFAULT_PLUGINS = {
  lists: true,
  link: true,
  image: true,
  table: true,
  code: true,
  help: true,
  wordcount: true,
  autoresize: true,
  preview: false,
  searchreplace: false,
  fullscreen: false,
  charmap: false,
};

const DEFAULT_TOOLBAR = { preset: "standar", menubar: true, statusbar: false };

const DEFAULT_KONFIGURASI = {
  preset: "lengkap",
  height: 300,
  menubar: true,
  statusbar: false,
  branding: false,
};

const PRESET_KEYS = {
  ringkas: "presetRingkas",
  standar: "presetStandar",
  lengkap: "presetLengkap",
};

const STATIC_PLUGIN_EDITOR_TOOLBAR =
  "undo redo | blocks | bold italic underline | alignleft aligncenter alignright | bullist numlist outdent indent | link image table | code preview searchreplace fullscreen charmap | help";

class TinymceLocale
{
  constructor()
  {
    this.lang = this.detectLanguage();
  }

  detectLanguage()
  {
    return (document.documentElement.lang || "id").toLowerCase().startsWith("en") ? "en" : "id";
  }

  setLanguage(lang)
  {
    this.lang = lang === "en" ? "en" : "id";
  }

  text(key)
  {
    const pack = TINYMCE_TEXT[this.lang] || TINYMCE_TEXT.id;
    if (Object.prototype.hasOwnProperty.call(pack, key)) return pack[key];
    return TINYMCE_TEXT.id[key] || key;
  }

  format(key, params = {})
  {
    return String(this.text(key)).replace(/\{(\w+)\}/g, (match, name) => {
      return Object.prototype.hasOwnProperty.call(params, name) ? String(params[name]) : match;
    });
  }
}

class TinymceToast
{
  constructor(root)
  {
    this.root = root;
    this.region = null;
  }

  init()
  {
    if (!this.root) return;
    this.region = document.createElement("div");
    this.region.className = "ez-tm-page-toast-region";
    this.region.setAttribute("aria-live", "polite");
    this.root.appendChild(this.region);
  }

  show(message, type = "info")
  {
    if (!this.region) return;
    const toast = document.createElement("p");
    toast.className = "ez-tm-page-toast";
    if (type === "success") toast.classList.add("is-success");
    if (type === "error") toast.classList.add("is-error");
    toast.textContent = message;
    this.region.appendChild(toast);

    window.setTimeout(() => {
      toast.classList.add("is-leaving");
      window.setTimeout(() => toast.remove(), 220);
    }, 3000);
  }
}

class TinymceClipboard
{
  static async write(text)
  {
    if (navigator.clipboard && window.isSecureContext) {
      try {
        await navigator.clipboard.writeText(text);
        return;
      } catch (error) {
        // fallback ke execCommand bila izin clipboard ditolak
      }
    }

    const helper = document.createElement("textarea");
    helper.value = text;
    helper.setAttribute("readonly", "");
    helper.style.position = "fixed";
    helper.style.opacity = "0";
    document.body.appendChild(helper);
    helper.select();
    try {
      const copied = document.execCommand("copy");
      if (!copied) throw new Error("Copy command failed");
    } finally {
      document.body.removeChild(helper);
    }
  }
}

class TinymceTocSpy
{
  constructor()
  {
    this.links = [];
    this.sectionMap = new Map();
  }

  init()
  {
    this.links = Array.from(document.querySelectorAll(".ez-tinymce-toc-link")).filter((link) => {
      const href = link.getAttribute("href");
      return href && href.startsWith("#");
    });

    this.links.forEach((link) => {
      const section = document.querySelector(link.getAttribute("href"));
      if (section) this.sectionMap.set(section, link);
      link.addEventListener("click", () => this.setActiveLink(link));
    });

    if (!this.sectionMap.size) return this;

    if ("IntersectionObserver" in window) {
      const visibility = new Map();
      const observer = new IntersectionObserver(
        (entries) => {
          entries.forEach((entry) => visibility.set(entry.target, entry.isIntersecting));

          let current = null;
          for (const section of this.sectionMap.keys()) {
            if (visibility.get(section) && (!current || section.offsetTop < current.offsetTop)) {
              current = section;
            }
          }
          if (current) this.setActiveLink(this.sectionMap.get(current));
        },
        { rootMargin: "-20% 0px -65% 0px", threshold: [0, 0.2, 0.5] }
      );
      this.sectionMap.forEach((link, section) => observer.observe(section));
    }

    return this;
  }

  setActiveLink(activeLink)
  {
    this.links.forEach((link) => link.classList.toggle("is-active", link === activeLink));
  }
}

class TinymceController
{
  constructor()
  {
    this.root = document.querySelector(".ez-tinymce");
    this.locale = new TinymceLocale();
    this.toast = null;
    this.tocSpy = null;
    this.ready = false;
    this.copyButtons = [];
    this.editors = {};
    this.content = {};
    this.rebuildQueue = Promise.resolve();
    this.restoring = false;
    this.eventLog = [];
    this.modes = { konten: false, api: false };
    this.outputs = {
      konten: { touched: false, value: "" },
      api: { touched: false, value: "" },
    };

    this.themePalette = "emerald";

    this.state = {
      toolbar: { ...DEFAULT_TOOLBAR },
      plugin: { plugins: { ...DEFAULT_PLUGINS } },
      konfigurasi: { ...DEFAULT_KONFIGURASI },
    };

    this.statusState = {
      dasar: { key: "dasarStatus", params: { words: 0, chars: 0 }, error: false },
      toolbar: { key: "toolbarStatus", params: { preset: { key: "presetStandar" } }, error: false },
      plugin: { key: "pluginStatus", params: { count: 8 }, error: false },
      konten: { key: "kontenStatusInitial", params: {}, error: false },
      tema: { key: "themeSiteLabel", params: { theme: { key: "light" } }, error: false },
      event: { key: "eventInitial", params: {}, error: false },
      api: { key: "apiStatusInitial", params: {}, error: false },
      konfigurasi: { key: "konfigurasiApplied", params: {}, error: false },
    };
  }

  init()
  {
    if (!this.root) return;

    this.toast = new TinymceToast(this.root);
    this.toast.init();
    this.tocSpy = new TinymceTocSpy();
    this.tocSpy.init();
    this.copyButtons = Array.from(document.querySelectorAll(".ez-tm-copy-btn"));

    this.readInitialControls();
    this.initContent();
    this.bindGlobalEvents();
    this.bindCopyButtons();
    this.bindControls();

    this.updateDynamicLabels();
    this.refreshCopyButtonLabels();
    this.renderPalette(false);
    this.updateThemeSite();
    this.renderCodePreviews();
    this.syncKonfigurasiControls();
    this.syncReadonlyButton();
    this.renderOutputs();
    this.renderEventLog();
    this.renderStatuses();

    if (!this.hasVendor()) {
      this.toast.show(this.locale.text("vendorMissing"), "error");
      this.ready = true;
      return;
    }

    this.enqueue(async () => {
      await this.rebuildAllNow();
      this.updateWordCount();
      this.syncReadonlyButton();
      this.renderStatuses();
      this.ready = true;
    });
  }

  hasVendor()
  {
    return typeof window.tinymce === "object" && typeof window.tinymce.init === "function";
  }

  el(id)
  {
    return document.getElementById(id);
  }

  setText(id, value)
  {
    const node = this.el(id);
    if (node) node.textContent = value;
  }

  isDark()
  {
    const rootEl = document.documentElement;
    return rootEl.getAttribute("data-theme") === "dark" || rootEl.classList.contains("dark");
  }

  readInitialControls()
  {
    const palette = this.el("tema-palette");
    if (palette && TINYMCE_PALETTES[palette.value]) this.themePalette = palette.value;

    const preset = this.el("toolbar-preset");
    if (preset && PRESET_KEYS[preset.value]) this.state.toolbar.preset = preset.value;
    const menubar = this.el("toolbar-menubar");
    if (menubar) this.state.toolbar.menubar = Boolean(menubar.checked);
    const statusbar = this.el("toolbar-statusbar");
    if (statusbar) this.state.toolbar.statusbar = Boolean(statusbar.checked);

    Object.keys(DEFAULT_PLUGINS).forEach((plugin) => {
      const input = this.el(`plugin-${plugin}`);
      if (input) this.state.plugin.plugins[plugin] = Boolean(input.checked);
    });

    const kPreset = this.el("konfigurasi-preset");
    if (kPreset && PRESET_KEYS[kPreset.value]) this.state.konfigurasi.preset = kPreset.value;
    const kHeight = this.el("konfigurasi-height");
    if (kHeight && kHeight.value) this.state.konfigurasi.height = Number(kHeight.value) || 300;
    const kMenubar = this.el("konfigurasi-menubar");
    if (kMenubar) this.state.konfigurasi.menubar = Boolean(kMenubar.checked);
    const kStatusbar = this.el("konfigurasi-statusbar");
    if (kStatusbar) this.state.konfigurasi.statusbar = Boolean(kStatusbar.checked);
    const kBranding = this.el("konfigurasi-branding");
    if (kBranding) this.state.konfigurasi.branding = Boolean(kBranding.checked);

    this.statusState.toolbar.params = {
      preset: { key: PRESET_KEYS[this.state.toolbar.preset] || "presetStandar" },
    };
    this.statusState.plugin.params = { count: this.activePlugins().length };
  }

  initContent()
  {
    this.content = {
      dasar: this.locale.text("sampleArtikelHtml"),
      toolbar: this.locale.text("sampleDefaultHtml"),
      plugin: this.locale.text("sampleDefaultHtml"),
      konten: this.locale.text("sampleDefaultHtml"),
      event: this.locale.text("sampleEventHtml"),
      api: this.locale.text("sampleDefaultHtml"),
      konfigurasi: this.locale.text("sampleDefaultHtml"),
      contoh: "",
    };
  }

  bindGlobalEvents()
  {
    document.addEventListener("eaz:languagechange", (event) => {
      const nextLang = event?.detail?.lang;
      this.locale.setLanguage(
        nextLang === "en" ? "en" : nextLang === "id" ? "id" : this.locale.detectLanguage()
      );
      this.updateDynamicLabels();
      this.renderPalette(false);
      this.refreshCopyButtonLabels();
      this.renderOutputs();
      this.renderEventLog();
      this.syncReadonlyButton();
      this.renderStatuses();

      if (this.hasVendor()) {
        this.enqueue(async () => {
          await this.rebuildAllNow();
          this.updateDynamicLabels();
          this.renderCodePreviews();
          this.renderOutputs();
          this.renderEventLog();
          this.syncReadonlyButton();
          this.renderStatuses();
        });
      }
    });

    document.addEventListener("eaz:themechange", () => {
      this.updateThemeSite();
      if (this.hasVendor()) {
        this.enqueue(async () => {
          await this.rebuildAllNow();
          this.updateThemeSite();
        });
      }
    });
  }

  // ---------------- Locale & dynamic labels ----------------
  updateDynamicLabels()
  {
    const toc = document.querySelector(".ez-tinymce-toc");
    if (toc) toc.setAttribute("aria-label", this.locale.text("tocAria"));

    document.querySelectorAll("[data-tm-dynamic]").forEach((element) => {
      const key = element.dataset.tmDynamic;
      if (key && Object.prototype.hasOwnProperty.call(TINYMCE_TEXT.id, key)) {
        element.textContent = this.locale.text(key);
      }
    });
  }

  refreshCopyButtonLabels()
  {
    this.copyButtons.forEach((button) => {
      button.classList.remove("is-copied");
      const label = button.querySelector("[data-copy-label]");
      if (label) label.textContent = this.locale.text("copyLabel");
      button.setAttribute("aria-label", this.locale.text("copyCodeAria"));
    });
  }

  bindCopyButtons()
  {
    this.copyButtons.forEach((button) => {
      button.addEventListener("click", async () => {
        const targetId = button.getAttribute("data-copy-target");
        const target = targetId ? document.getElementById(targetId) : null;
        const label = button.querySelector("[data-copy-label]");
        const text = target ? target.textContent : "";
        if (!text) return;

        try {
          await TinymceClipboard.write(text);
          button.classList.add("is-copied");
          if (label) label.textContent = this.locale.text("copied");
          this.toast.show(this.locale.text("codeCopied"), "success");
        } catch (error) {
          if (label) label.textContent = this.locale.text("copyFailed");
          this.toast.show(this.locale.text("copyError"), "error");
        }

        window.clearTimeout(button._resetTimer);
        button._resetTimer = window.setTimeout(() => {
          button.classList.remove("is-copied");
          if (label) label.textContent = this.locale.text("copyLabel");
        }, 1800);
      });
    });
  }

  // ---------------- Status helpers ----------------
  resolveParams(params = {})
  {
    const resolved = {};
    Object.entries(params).forEach(([key, value]) => {
      if (value && typeof value === "object" && value.key) {
        resolved[key] = this.locale.text(value.key);
      } else {
        resolved[key] = value;
      }
    });
    return resolved;
  }

  setStatus(section, key, params = {}, isError = false)
  {
    this.statusState[section] = { key, params, error: isError };
    this.renderStatus(section);
  }

  renderStatus(section)
  {
    const state = this.statusState[section];
    if (!state) return;
    const map = {
      dasar: "dasar-status",
      toolbar: "toolbar-status",
      plugin: "plugin-status",
      konten: "konten-status",
      tema: "tema-status",
      event: "event-status",
      api: "api-status",
      konfigurasi: "konfigurasi-status",
    };
    const node = this.el(map[section]);
    if (!node) return;
    const params = this.resolveParams(state.params);
    node.textContent = this.locale.format(state.key, params);
    node.classList.toggle("is-error", Boolean(state.error));
  }

  renderStatuses()
  {
    Object.keys(this.statusState).forEach((section) => this.renderStatus(section));
  }

  // ---------------- Outputs ----------------
  setOutput(name, value)
  {
    this.outputs[name] = { touched: true, value: String(value ?? "") };
    this.renderOutput(name);
  }

  resetOutput(name)
  {
    this.outputs[name] = { touched: false, value: "" };
    this.renderOutput(name);
  }

  renderOutput(name)
  {
    const map = {
      konten: { id: "konten-output", emptyKey: "kontenHtmlEmpty" },
      api: { id: "api-output", emptyKey: "apiOutputEmpty" },
    };
    const config = map[name];
    if (!config) return;
    const node = this.el(config.id);
    if (!node) return;
    const output = this.outputs[name];
    node.textContent = output.touched ? output.value : this.locale.text(config.emptyKey);
  }

  renderOutputs()
  {
    this.renderOutput("konten");
    this.renderOutput("api");
  }

  // ---------------- Event log ----------------
  logEditorEvent(eventName, detailKey)
  {
    this.eventLog.push({ event: eventName, detailKey });
    if (this.eventLog.length > 30) this.eventLog.shift();
    this.renderEventLog();
    this.setStatus("event", "eventCount", { count: this.eventLog.length });
  }

  renderEventLog()
  {
    const log = this.el("event-log");
    if (!log) return;
    log.replaceChildren();
    this.eventLog.forEach((entry) => {
      const item = document.createElement("li");
      item.className = "ez-tm-event-item";
      item.setAttribute("translate", "no");
      item.textContent = this.locale.format("eventLogEntry", {
        event: entry.event,
        detail: this.locale.text(entry.detailKey),
      });
      log.appendChild(item);
    });
  }

  // ---------------- Editor lifecycle ----------------
  enqueue(task)
  {
    this.rebuildQueue = this.rebuildQueue
      .then(task)
      .catch((error) => console.error("[TinyMCE]", error));
    return this.rebuildQueue;
  }

  getEditor(name)
  {
    const id = EDITOR_IDS[name];
    if (!id) return null;
    if (this.hasVendor() && typeof window.tinymce.get === "function") {
      try {
        const editor = window.tinymce.get(id);
        if (editor) return editor;
      } catch (error) {
        // abaikan bila editor belum terdaftar
      }
    }
    return this.editors[name] || null;
  }

  syncContent(name, editor)
  {
    if (!editor) return;
    try {
      this.content[name] = editor.getContent();
    } catch (error) {
      // abaikan bila editor sedang dibuang
    }
  }

  activePlugins()
  {
    return Object.keys(this.state.plugin.plugins).filter((plugin) => this.state.plugin.plugins[plugin]);
  }

  toolbarPresets(includeHelp = true)
  {
    return {
      ringkas: "undo redo | blocks | bold italic underline | bullist numlist | link code",
      standar:
        "undo redo | blocks | bold italic underline | alignleft aligncenter alignright | bullist numlist outdent indent | link image | code",
      lengkap:
        "undo redo | blocks | bold italic underline strikethrough | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | link image table | code" +
        (includeHelp ? " | help" : ""),
    };
  }

  pluginToolbar(active)
  {
    const buttons = ["undo redo", "blocks", "bold italic underline", "alignleft aligncenter alignright"];
    if (active.includes("lists")) buttons.push("bullist numlist outdent indent");
    if (active.includes("link")) buttons.push("link");
    if (active.includes("image")) buttons.push("image");
    if (active.includes("table")) buttons.push("table");
    if (active.includes("code")) buttons.push("code");
    if (active.includes("preview")) buttons.push("preview");
    if (active.includes("searchreplace")) buttons.push("searchreplace");
    if (active.includes("fullscreen")) buttons.push("fullscreen");
    if (active.includes("charmap")) buttons.push("charmap");
    if (active.includes("help")) buttons.push("help");
    return buttons.join(" | ");
  }

  baseEditorOptions(name)
  {
    const isDark = this.isDark();
    const bodyStyle = isDark
      ? "background-color: #222f3e; color: #f8fafc;"
      : "background-color: #ffffff; color: #111827;";
    return {
      selector: `textarea#${EDITOR_IDS[name]}`,
      license_key: "gpl",
      promotion: false,
      branding: false,
      skin: isDark ? "oxide-dark" : "oxide",
      content_css: isDark ? "dark" : "default",
      content_style: `body { font-family: Helvetica, Arial, sans-serif; font-size: 16px; ${bodyStyle} }`,
      language: this.locale.lang,
      menubar: false,
      statusbar: false,
      toolbar_mode: "wrap",
      resize: true,
      placeholder: this.locale.text(EDITOR_PLACEHOLDERS[name] || "placeholderDasar"),
      setup: (editor) => this.setupEditor(name, editor),
    };
  }

  buildEditorConfig(name)
  {
    const base = this.baseEditorOptions(name);

    if (name === "dasar") {
      return {
        ...base,
        plugins: "lists link code",
        toolbar: "undo redo | blocks | bold italic underline | bullist numlist | link code",
        min_height: 280,
      };
    }

    if (name === "toolbar") {
      const preset = this.toolbarPresets(true)[this.state.toolbar.preset] || this.toolbarPresets(true).standar;
      return {
        ...base,
        plugins: "lists link image code table help wordcount autoresize",
        toolbar: preset,
        menubar: this.state.toolbar.menubar,
        statusbar: this.state.toolbar.statusbar,
        min_height: 280,
      };
    }

    if (name === "plugin") {
      const active = this.activePlugins();
      return {
        ...base,
        plugins: active.join(" "),
        toolbar: active.length ? this.pluginToolbar(active) : "undo redo | blocks | bold italic",
        menubar: false,
        statusbar: true,
        min_height: 300,
      };
    }

    if (name === "konten") {
      return {
        ...base,
        plugins: "lists link code",
        toolbar: "undo redo | blocks | bold italic underline | bullist numlist | link code",
        min_height: 280,
      };
    }

    if (name === "event") {
      return {
        ...base,
        plugins: "lists link code",
        toolbar: "undo redo | blocks | bold italic | bullist numlist | link",
        min_height: 240,
      };
    }

    if (name === "api") {
      return {
        ...base,
        plugins: "lists link code",
        toolbar: "undo redo | blocks | bold italic underline | bullist numlist | link code",
        min_height: 280,
      };
    }

    if (name === "konfigurasi") {
      const config = this.state.konfigurasi;
      const presets = this.toolbarPresets(false);
      return {
        ...base,
        plugins: "lists link image code table wordcount",
        toolbar: presets[config.preset] || presets.lengkap,
        menubar: config.menubar,
        statusbar: config.statusbar,
        branding: config.branding,
        promotion: config.branding,
        min_height: config.height,
      };
    }

    if (name === "contoh") {
      return {
        ...base,
        plugins: "lists link image code table help wordcount autoresize",
        toolbar:
          "undo redo | blocks | bold italic underline | alignleft aligncenter alignright | bullist numlist outdent indent | link image | code",
        menubar: true,
        statusbar: false,
        branding: false,
        min_height: 600,
      };
    }

    return base;
  }

  setupEditor(name, editor)
  {
    const guard = (handler) => {
      return (...args) => {
        if (this.restoring) return;
        handler(...args);
      };
    };

    const sync = guard(() => {
      this.syncContent(name, editor);
      if (name === "dasar") this.updateWordCount();
    });

    ["input", "change", "keyup", "undo", "redo"].forEach((eventName) => {
      editor.on(eventName, sync);
    });

    editor.on(
      "focus",
      guard(() => {
        if (name === "event") this.logEditorEvent("focus", "eventDetailFocus");
      })
    );
    editor.on(
      "blur",
      guard(() => {
        if (name === "event") this.logEditorEvent("blur", "eventDetailBlur");
      })
    );
    editor.on(
      "change",
      guard(() => {
        if (name === "event") this.logEditorEvent("change", "eventDetailChange");
      })
    );
    editor.on(
      "undo",
      guard(() => {
        if (name === "event") this.logEditorEvent("undo", "eventDetailUndo");
      })
    );
    editor.on(
      "redo",
      guard(() => {
        if (name === "event") this.logEditorEvent("redo", "eventDetailRedo");
      })
    );
  }

  mountEditor(name)
  {
    return new Promise((resolve) => {
      try {
        const result = window.tinymce.init(this.buildEditorConfig(name));
        Promise.resolve(result)
          .then((editors) => {
            const editor = Array.isArray(editors) ? editors[0] : editors;
            this.finishMount(name, editor);
            resolve();
          })
          .catch((error) => {
            console.error(`[TinyMCE] init ${name}`, error);
            resolve();
          });
      } catch (error) {
        console.error(`[TinyMCE] init ${name}`, error);
        resolve();
      }
    });
  }

  finishMount(name, editor)
  {
    if (!editor) return;
    this.editors[name] = editor;
    const content = typeof this.content[name] === "string" ? this.content[name] : "";
    try {
      editor.setContent(content);
    } catch (error) {
      // abaikan bila editor gagal memuat konten
    }
    if ((name === "konten" || name === "api") && this.modes[name] && editor.mode) {
      try {
        editor.mode.set("readonly");
      } catch (error) {
        // abaikan bila mode tidak dapat dipulihkan
      }
    }
  }

  async rebuildAllNow()
  {
    if (!this.hasVendor()) return;
    const names = Object.keys(EDITOR_IDS);

    names.forEach((name) => {
      const editor = this.getEditor(name);
      if (editor) this.syncContent(name, editor);
    });

    this.restoring = true;
    try {
      await Promise.all(
        names.map(async (name) => {
          const editor = this.getEditor(name);
          this.editors[name] = null;
          if (!editor) return;
          try {
            await Promise.resolve(editor.remove());
          } catch (error) {
            // abaikan bila instance sudah dilepas
          }
        })
      );

      this.editors = {};
      await Promise.all(names.map((name) => this.mountEditor(name)));
      this.updateWordCount();
      this.syncKonfigurasiBrandingClass();
    } finally {
      this.restoring = false;
    }
  }

  updateWordCount()
  {
    const editor = this.getEditor("dasar");
    if (!editor) return;
    let text = "";
    try {
      text = editor.getContent({ format: "text" }) || "";
    } catch (error) {
      text = "";
    }
    const trimmed = text.trim();
    const words = trimmed ? trimmed.split(/\s+/).filter(Boolean).length : 0;
    const chars = text.length;
    this.statusState.dasar = {
      key: "dasarStatus",
      params: { words, chars },
      error: false,
    };
    this.renderStatus("dasar");
  }

  syncReadonlyButton()
  {
    const editor = this.getEditor("konten");
    let readonly = false;
    if (editor && editor.mode && typeof editor.mode.isReadOnly === "function") {
      try {
        readonly = editor.mode.isReadOnly();
      } catch (error) {
        readonly = false;
      }
    }
    const button = this.el("konten-readonly");
    if (!button) return;
    const label = button.querySelector("[data-tm-dynamic]");
    const key = readonly ? "kontenReadonlyDisable" : "kontenReadonlyEnable";
    if (label) {
      label.dataset.tmDynamic = key;
      label.textContent = this.locale.text(key);
    }
  }

  syncKonfigurasiBrandingClass()
  {
    if (!this.root) return;
    this.root.classList.toggle("ez-tm-branding", Boolean(this.state.konfigurasi.branding));
  }

  // ---------------- Content / toolbar / plugin / config previews ----------------
  renderToolbarCode()
  {
    const state = this.state.toolbar;
    const preset = this.toolbarPresets(true)[state.preset] || this.toolbarPresets(true).standar;
    const code = `tinymce.init({
  selector: "textarea#toolbar-editor",
  license_key: "gpl",
  plugins: "lists link image code table help wordcount autoresize",
  toolbar: "${preset}",
  menubar: ${state.menubar},
  statusbar: ${state.statusbar},
  branding: false,
  min_height: 280
});`;
    this.setText("toolbar-code", code);
  }

  renderPluginCode()
  {
    const active = this.activePlugins();
    const toolbar = this.pluginToolbar(active);
    const code = `tinymce.init({
  selector: "textarea#plugin-editor",
  license_key: "gpl",
  plugins: "${active.join(" ")}",
  toolbar: "${toolbar}",
  menubar: false,
  statusbar: true,
  branding: false,
  min_height: 300
});`;
    this.setText("plugin-config-code", code);
  }

  renderKonfigurasiCode()
  {
    const config = this.state.konfigurasi;
    const presets = this.toolbarPresets(false);
    const toolbar = presets[config.preset] || presets.lengkap;
    const code = `tinymce.init({
  selector: "textarea#konfigurasi-editor",
  license_key: "gpl",
  plugins: "lists link image code table wordcount",
  toolbar: "${toolbar}",
  menubar: ${config.menubar},
  statusbar: ${config.statusbar},
  branding: ${config.branding},
  promotion: ${config.branding},
  min_height: ${config.height}
});`;
    this.setText("konfigurasi-code", code);
  }

  renderCodePreviews()
  {
    this.renderToolbarCode();
    this.renderPluginCode();
    this.renderKonfigurasiCode();
  }

  syncKonfigurasiControls()
  {
    const config = this.state.konfigurasi;
    const preset = this.el("konfigurasi-preset");
    if (preset && PRESET_KEYS[config.preset]) preset.value = config.preset;
    const height = this.el("konfigurasi-height");
    if (height) height.value = String(config.height);
    this.setText("konfigurasi-height-value", String(config.height));
    const menubar = this.el("konfigurasi-menubar");
    if (menubar) menubar.checked = Boolean(config.menubar);
    const statusbar = this.el("konfigurasi-statusbar");
    if (statusbar) statusbar.checked = Boolean(config.statusbar);
    const branding = this.el("konfigurasi-branding");
    if (branding) branding.checked = Boolean(config.branding);
  }

  // ---------------- Theme & palette ----------------
  renderPalette(announce = true)
  {
    const palette = TINYMCE_PALETTES[this.themePalette] || TINYMCE_PALETTES.emerald;
    this.root.setAttribute("data-palette", this.themePalette);
    const name = this.locale.text(palette.key);
    this.setText("tema-palette-active", name);
    this.setText("tema-preview-title", this.locale.format("themePreviewTitle", { name }));
    const select = this.el("tema-palette");
    if (select && select.value !== this.themePalette) select.value = this.themePalette;
    if (announce) {
      this.setStatus("tema", "paletteApplied", { name: { key: palette.key } });
    }
  }

  updateThemeSite()
  {
    const dark = this.isDark();
    this.setText("tema-skin-active", dark ? "oxide-dark" : "oxide");
    this.setStatus("tema", "themeSiteLabel", {
      theme: { key: dark ? "dark" : "light" },
    });
  }

  // ---------------- Controls ----------------
  bindControls()
  {
    const on = (id, event, handler) => {
      const node = this.el(id);
      if (node) node.addEventListener(event, handler);
    };

    this.root.querySelectorAll("[data-tm-sample]").forEach((button) => {
      button.addEventListener("click", () => {
        const editor = this.getEditor("dasar");
        if (!editor) return;
        const sample = button.dataset.tmSample;
        const htmlKey =
          sample === "tugas"
            ? "sampleTugasHtml"
            : sample === "kutipan"
              ? "sampleKutipanHtml"
              : "sampleArtikelHtml";
        const html = this.locale.text(htmlKey);
        editor.setContent(html);
        this.content.dasar = editor.getContent();
        this.root.querySelectorAll("[data-tm-sample]").forEach((chip) => {
          chip.classList.toggle("is-active", chip === button);
        });
        this.updateWordCount();
      });
    });

    on("dasar-clear", "click", () => {
      const editor = this.getEditor("dasar");
      if (!editor) return;
      editor.setContent("");
      this.content.dasar = "";
      this.updateWordCount();
      this.setStatus("dasar", "dasarCleared");
    });

    // Toolbar demo
    on("toolbar-preset", "change", () => {
      const select = this.el("toolbar-preset");
      this.state.toolbar.preset = select && PRESET_KEYS[select.value] ? select.value : "standar";
      this.renderToolbarCode();
      this.setStatus("toolbar", "toolbarStatus", {
        preset: { key: PRESET_KEYS[this.state.toolbar.preset] },
      });
      this.enqueue(async () => {
        await this.rebuildEditors(["toolbar"]);
      });
    });
    on("toolbar-menubar", "change", () => {
      const input = this.el("toolbar-menubar");
      this.state.toolbar.menubar = Boolean(input && input.checked);
      this.renderToolbarCode();
      this.enqueue(async () => {
        await this.rebuildEditors(["toolbar"]);
      });
    });
    on("toolbar-statusbar", "change", () => {
      const input = this.el("toolbar-statusbar");
      this.state.toolbar.statusbar = Boolean(input && input.checked);
      this.renderToolbarCode();
      this.enqueue(async () => {
        await this.rebuildEditors(["toolbar"]);
      });
    });
    on("toolbar-reset", "click", () => {
      this.state.toolbar = { ...DEFAULT_TOOLBAR };
      const preset = this.el("toolbar-preset");
      if (preset) preset.value = this.state.toolbar.preset;
      const menubar = this.el("toolbar-menubar");
      if (menubar) menubar.checked = this.state.toolbar.menubar;
      const statusbar = this.el("toolbar-statusbar");
      if (statusbar) statusbar.checked = this.state.toolbar.statusbar;
      this.renderToolbarCode();
      this.setStatus("toolbar", "toolbarResetDone");
      this.enqueue(async () => {
        await this.rebuildEditors(["toolbar"]);
      });
    });

    // Plugin demo
    this.root.querySelectorAll("[data-tm-plugin]").forEach((input) => {
      input.addEventListener("change", () => {
        const plugin = input.dataset.tmPlugin;
        if (!plugin || !Object.prototype.hasOwnProperty.call(this.state.plugin.plugins, plugin)) return;
        this.state.plugin.plugins[plugin] = Boolean(input.checked);
        this.renderPluginCode();
        this.setStatus("plugin", "pluginStatus", { count: this.activePlugins().length });
        this.enqueue(async () => {
          await this.rebuildEditors(["plugin"]);
        });
      });
    });
    on("plugin-reset", "click", () => {
      this.state.plugin.plugins = { ...DEFAULT_PLUGINS };
      Object.keys(DEFAULT_PLUGINS).forEach((plugin) => {
        const input = this.el(`plugin-${plugin}`);
        if (input) input.checked = Boolean(DEFAULT_PLUGINS[plugin]);
      });
      this.renderPluginCode();
      this.setStatus("plugin", "pluginResetDone");
      this.enqueue(async () => {
        await this.rebuildEditors(["plugin"]);
      });
    });

    // Content demo
    on("konten-get", "click", () => {
      const editor = this.getEditor("konten");
      if (!editor) return;
      this.setOutput("konten", editor.getContent());
      this.setStatus("konten", "kontenHtmlTaken");
    });
    on("konten-set", "click", () => {
      const editor = this.getEditor("konten");
      if (!editor) return;
      editor.setContent(this.locale.text("sampleDefaultHtml"));
      this.content.konten = editor.getContent();
      this.setStatus("konten", "kontenSetDone");
    });
    on("konten-insert", "click", () => {
      const editor = this.getEditor("konten");
      if (!editor) return;
      editor.insertContent(`<p>${this.locale.text("kontenInsertedParagraph")}</p>`);
      this.content.konten = editor.getContent();
      this.setStatus("konten", "kontenInsertDone");
    });
    on("konten-clear", "click", () => {
      const editor = this.getEditor("konten");
      if (!editor) return;
      editor.setContent("");
      this.content.konten = "";
      this.setStatus("konten", "kontenCleared");
    });
    on("konten-readonly", "click", () => {
      const editor = this.getEditor("konten");
      if (!editor || !editor.mode) return;
      let readonly = false;
      try {
        readonly = editor.mode.isReadOnly();
      } catch (error) {
        readonly = false;
      }
      const nextReadonly = !readonly;
      this.modes.konten = nextReadonly;
      editor.mode.set(nextReadonly ? "readonly" : "design");
      this.syncReadonlyButton();
      this.setStatus("konten", nextReadonly ? "kontenReadonlyOn" : "kontenReadonlyOff");
    });

    // Theme demo
    on("tema-palette", "change", () => {
      const select = this.el("tema-palette");
      this.themePalette = select && TINYMCE_PALETTES[select.value] ? select.value : "emerald";
      this.renderPalette(true);
    });
    on("tema-theme-toggle", "click", () => {
      const themeToggle = this.el("theme-toggle");
      if (themeToggle) {
        themeToggle.click();
      } else {
        const rootEl = document.documentElement;
        const dark = this.isDark();
        rootEl.setAttribute("data-theme", dark ? "light" : "dark");
        rootEl.classList.toggle("dark", !dark);
        document.dispatchEvent(
          new CustomEvent("eaz:themechange", { detail: { theme: dark ? "light" : "dark" } })
        );
      }
    });

    // Event demo
    this.root.querySelectorAll("[data-tm-event]").forEach((button) => {
      button.addEventListener("click", () => {
        const editor = this.getEditor("event");
        if (!editor) return;
        const op = button.dataset.tmEvent;
        if (op === "set") {
          editor.setContent(this.locale.text("sampleEventHtml"));
          this.content.event = editor.getContent();
          this.setStatus("event", "eventSetDone");
        } else if (op === "insert") {
          editor.insertContent(`<p>${this.locale.text("kontenInsertedParagraph")}</p>`);
          this.content.event = editor.getContent();
          this.setStatus("event", "eventInsertDone");
        } else if (op === "focus") {
          editor.focus();
          this.setStatus("event", "eventFocusDone");
        } else if (op === "undo") {
          editor.undoManager.undo();
          this.content.event = editor.getContent();
          this.setStatus("event", "eventUndoDone");
        } else if (op === "redo") {
          editor.undoManager.redo();
          this.content.event = editor.getContent();
          this.setStatus("event", "eventRedoDone");
        }
      });
    });
    on("event-clear", "click", () => {
      this.eventLog = [];
      this.renderEventLog();
      this.setStatus("event", "eventLogCleared");
    });

    // API demo
    this.root.querySelectorAll("[data-tm-api]").forEach((button) => {
      button.addEventListener("click", () => {
        const editor = this.getEditor("api");
        if (!editor) return;
        const op = button.dataset.tmApi;
        if (op === "set-content") {
          editor.setContent(this.locale.text("sampleDefaultHtml"));
          this.content.api = editor.getContent();
          this.setStatus("api", "apiSetContent");
        } else if (op === "get-content") {
          const html = editor.getContent();
          this.setOutput("api", html);
          this.setStatus("api", "apiGetContent", { length: html.length });
        } else if (op === "insert-content") {
          editor.insertContent(`<p>${this.locale.text("kontenInsertedParagraph")}</p>`);
          this.content.api = editor.getContent();
          this.setStatus("api", "apiInsertContent");
        } else if (op === "exec-bold") {
          editor.focus();
          editor.execCommand("Bold");
          this.setStatus("api", "apiExecBold");
        } else if (op === "undo") {
          editor.undoManager.undo();
          this.content.api = editor.getContent();
          this.setStatus("api", "apiUndo");
        } else if (op === "redo") {
          editor.undoManager.redo();
          this.content.api = editor.getContent();
          this.setStatus("api", "apiRedo");
        } else if (op === "focus") {
          editor.focus();
          this.setStatus("api", "apiFocus");
        } else if (op === "save") {
          editor.save();
          this.content.api = editor.getContent();
          this.setStatus("api", "apiSave");
        } else if (op === "toggle-mode") {
          if (!editor.mode) return;
          let readonly = false;
          try {
            readonly = editor.mode.isReadOnly();
          } catch (error) {
            readonly = false;
          }
          const nextReadonly = !readonly;
          this.modes.api = nextReadonly;
          editor.mode.set(nextReadonly ? "readonly" : "design");
          this.setStatus("api", nextReadonly ? "apiModeReadonly" : "apiModeDesign");
        }
      });
    });
    on("api-reset", "click", () => {
      this.resetOutput("api");
      this.modes.api = false;
      const editor = this.getEditor("api");
      if (editor && editor.mode) {
        try {
          editor.mode.set("design");
        } catch (error) {
          // abaikan bila mode tidak dapat diubah
        }
      }
      this.content.api = this.locale.text("sampleDefaultHtml");
      const apiEditor = this.getEditor("api");
      if (apiEditor) {
        try {
          apiEditor.setContent(this.content.api);
        } catch (error) {
          // abaikan bila konten tidak dapat diterapkan
        }
      }
      this.setStatus("api", "apiResetDone");
      this.enqueue(async () => {
        await this.rebuildEditors(["api"]);
      });
    });

    // Configuration builder
    on("konfigurasi-preset", "change", () => {
      const select = this.el("konfigurasi-preset");
      this.state.konfigurasi.preset =
        select && PRESET_KEYS[select.value] ? select.value : "lengkap";
      this.afterKonfigurasiChange();
    });
    on("konfigurasi-height", "input", () => {
      const input = this.el("konfigurasi-height");
      if (!input) return;
      this.state.konfigurasi.height = Number(input.value) || 300;
      this.setText("konfigurasi-height-value", String(this.state.konfigurasi.height));
      this.renderKonfigurasiCode();
      this.setStatus("konfigurasi", "konfigurasiUpdated", {
        preset: { key: PRESET_KEYS[this.state.konfigurasi.preset] },
        height: this.state.konfigurasi.height,
      });
    });
    on("konfigurasi-height", "change", () => {
      this.afterKonfigurasiChange();
    });
    on("konfigurasi-menubar", "change", () => {
      const input = this.el("konfigurasi-menubar");
      this.state.konfigurasi.menubar = Boolean(input && input.checked);
      this.afterKonfigurasiChange();
    });
    on("konfigurasi-statusbar", "change", () => {
      const input = this.el("konfigurasi-statusbar");
      this.state.konfigurasi.statusbar = Boolean(input && input.checked);
      this.afterKonfigurasiChange();
    });
    on("konfigurasi-branding", "change", () => {
      const input = this.el("konfigurasi-branding");
      this.state.konfigurasi.branding = Boolean(input && input.checked);
      this.afterKonfigurasiChange();
    });
    on("konfigurasi-reset", "click", () => {
      this.state.konfigurasi = { ...DEFAULT_KONFIGURASI };
      this.syncKonfigurasiControls();
      this.syncKonfigurasiBrandingClass();
      this.renderKonfigurasiCode();
      this.setStatus("konfigurasi", "konfigurasiResetDone");
      this.enqueue(async () => {
        await this.rebuildEditors(["konfigurasi"]);
      });
    });
  }

  afterKonfigurasiChange()
  {
    this.renderKonfigurasiCode();
    this.syncKonfigurasiBrandingClass();
    this.setStatus("konfigurasi", "konfigurasiUpdated", {
      preset: { key: PRESET_KEYS[this.state.konfigurasi.preset] },
      height: this.state.konfigurasi.height,
    });
    this.enqueue(async () => {
      await this.rebuildEditors(["konfigurasi"]);
    });
  }

  async rebuildEditors(names)
  {
    if (!this.hasVendor() || !names.length) return;
    names.forEach((name) => {
      const editor = this.getEditor(name);
      if (editor) this.syncContent(name, editor);
    });

    this.restoring = true;
    try {
      await Promise.all(
        names.map(async (name) => {
          const editor = this.getEditor(name);
          this.editors[name] = null;
          if (!editor) return;
          try {
            await Promise.resolve(editor.remove());
          } catch (error) {
            // abaikan bila instance sudah dilepas
          }
        })
      );
      await Promise.all(names.map((name) => this.mountEditor(name)));
      if (names.includes("dasar")) this.updateWordCount();
      if (names.includes("konten")) this.syncReadonlyButton();
      this.syncKonfigurasiBrandingClass();
    } finally {
      this.restoring = false;
    }
  }
}

if (document.readyState === "loading") {
  document.addEventListener("DOMContentLoaded", () => {
    const controller = new TinymceController();
    window.tinymceController = controller;
    controller.init();
  });
} else {
  const controller = new TinymceController();
  window.tinymceController = controller;
  controller.init();
}
