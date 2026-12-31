/*
 * @author    [EazZy Studio]
 * @copyright Copyright (c) [2025] [EazZy Studio]
 * @license   https://opensource.org/licenses/MIT MIT License
 */

const PICKR_TEXT = {
  id: {
    copyLabel: "Salin",
    copied: "Tersalin!",
    copyFailed: "Gagal",
    copyCodeAria: "Salin kode",
    codeCopied: "Kode disalin ke clipboard.",
    copyError: "Gagal menyalin kode.",
    vendorMissing: "Library Pickr belum dimuat. Muat ulang halaman.",
    tocAria: "Daftar isi Pickr",
    light: "Terang",
    dark: "Gelap",
    themeSiteLabel: "Tema situs: {theme}",

    paletteRose: "Mawar",
    paletteBlue: "Biru",
    paletteIndigo: "Indigo",
    paletteEmerald: "Zamrud",
    paletteAmber: "Amar",
    paletteApplied: "Palet {name} diterapkan.",
    themePreviewLabel: "Pratinjau palet",
    themePreviewTitle: "Warna aksen Pickr: {name}",
    themeToggle: "Ganti Tema",

    dasarSelected: "Warna dipilih: {value}.",
    dasarCleared: "Warna dibersihkan.",
    formatActive: "Representasi aktif: {representation}.",
    komponenInitial: "Semua komponen utama aktif.",
    komponenUpdated: "Komponen diperbarui: {count} opsi aktif.",

    swatchInitial: "Pilih swatch atau simpan warna untuk memulai.",
    swatchCount: "{count} swatch tersedia.",
    swatchAdded: "Swatch baru ditambahkan: {value}.",
    swatchSelected: "Swatch dipilih: {value}.",
    swatchSaved: "Warna disimpan: {value}.",
    swatchResetDone: "Daftar swatch diatur ulang.",
    swatchAdd: "Tambah Warna",
    swatchReset: "Atur Ulang",

    inlineSelected: "Warna inline dipilih: {value}.",

    posisiStatus: "Posisi panel: {label}.",
    posisiShown: "Panel dibuka dengan posisi: {label}.",
    posisiOpen: "Buka Picker",
    posBottomStart: "Bawah Awal",
    posBottomMiddle: "Bawah Tengah",
    posBottomEnd: "Bawah Akhir",
    posTopStart: "Atas Awal",
    posTopMiddle: "Atas Tengah",
    posTopEnd: "Atas Akhir",
    posLeftMiddle: "Kiri Tengah",
    posRightMiddle: "Kanan Tengah",

    apiStatusInitial: "Pilih operasi API untuk memulai.",
    apiShow: "show() dipanggil.",
    apiHide: "hide() dipanggil.",
    apiSetColor: "setColor('#e11d48') dipanggil.",
    apiClear: "setColor(null) dipanggil.",
    apiDisable: "disable() dipanggil.",
    apiEnable: "enable() dipanggil.",
    apiIsOpen: "isOpen() mengembalikan {value}.",
    apiGetColor: "getColor().toHEXA() mengembalikan {value}.",
    apiReset: "Atur Ulang",
    apiResetDone: "Operasi API diatur ulang.",

    eventInitial: "Belum ada event tercatat.",
    eventCount: "{count} event tercatat.",
    eventLogEntry: "{event}: {color}",
    eventClear: "Bersihkan Log",
    eventLogCleared: "Log event dibersihkan.",

    konfigurasiApplied: "Konfigurasi diterapkan.",
    konfigurasiUpdated: "Konfigurasi diperbarui: {color}, {representation}, presisi {precision}.",
    konfigurasiReset: "Atur Ulang",
    konfigurasiResetDone: "Konfigurasi diatur ulang.",

    contohSelected: "Warna dipilih: {value}.",
  },
  en: {
    copyLabel: "Copy",
    copied: "Copied!",
    copyFailed: "Failed",
    copyCodeAria: "Copy code",
    codeCopied: "Code copied to clipboard.",
    copyError: "Failed to copy code.",
    vendorMissing: "Pickr library is not loaded. Reload the page.",
    tocAria: "Pickr table of contents",
    light: "Light",
    dark: "Dark",
    themeSiteLabel: "Site theme: {theme}",

    paletteRose: "Rose",
    paletteBlue: "Blue",
    paletteIndigo: "Indigo",
    paletteEmerald: "Emerald",
    paletteAmber: "Amber",
    paletteApplied: "{name} palette applied.",
    themePreviewLabel: "Palette preview",
    themePreviewTitle: "Pickr accent color: {name}",
    themeToggle: "Switch Theme",

    dasarSelected: "Color selected: {value}.",
    dasarCleared: "Color cleared.",
    formatActive: "Active representation: {representation}.",
    komponenInitial: "All main components are active.",
    komponenUpdated: "Components updated: {count} active options.",

    swatchInitial: "Choose a swatch or save a color to start.",
    swatchCount: "{count} swatches available.",
    swatchAdded: "New swatch added: {value}.",
    swatchSelected: "Swatch selected: {value}.",
    swatchSaved: "Color saved: {value}.",
    swatchResetDone: "Swatch list reset.",
    swatchAdd: "Add Color",
    swatchReset: "Reset",

    inlineSelected: "Inline color selected: {value}.",

    posisiStatus: "Panel position: {label}.",
    posisiShown: "Panel opened with position: {label}.",
    posisiOpen: "Open Picker",
    posBottomStart: "Bottom Start",
    posBottomMiddle: "Bottom Middle",
    posBottomEnd: "Bottom End",
    posTopStart: "Top Start",
    posTopMiddle: "Top Middle",
    posTopEnd: "Top End",
    posLeftMiddle: "Left Middle",
    posRightMiddle: "Right Middle",

    apiStatusInitial: "Choose an API operation to start.",
    apiShow: "show() called.",
    apiHide: "hide() called.",
    apiSetColor: "setColor('#e11d48') called.",
    apiClear: "setColor(null) called.",
    apiDisable: "disable() called.",
    apiEnable: "enable() called.",
    apiIsOpen: "isOpen() returns {value}.",
    apiGetColor: "getColor().toHEXA() returns {value}.",
    apiReset: "Reset",
    apiResetDone: "API operation reset.",

    eventInitial: "No events recorded yet.",
    eventCount: "{count} events recorded.",
    eventLogEntry: "{event}: {color}",
    eventClear: "Clear Log",
    eventLogCleared: "Event log cleared.",

    konfigurasiApplied: "Configuration applied.",
    konfigurasiUpdated: "Configuration updated: {color}, {representation}, precision {precision}.",
    konfigurasiReset: "Reset",
    konfigurasiResetDone: "Configuration reset.",

    contohSelected: "Color selected: {value}.",
  },
};

const PICKR_I18N = {
  id: {
    "ui:dialog": "Dialog pemilih warna",
    "btn:toggle": "Buka atau tutup pemilih warna",
    "btn:swatch": "Contoh warna",
    "btn:last-color": "Gunakan warna sebelumnya",
    "btn:save": "Simpan",
    "btn:cancel": "Batal",
    "btn:clear": "Bersihkan",
    "aria:btn:save": "Simpan dan tutup",
    "aria:btn:cancel": "Batalkan dan tutup",
    "aria:btn:clear": "Bersihkan dan tutup",
    "aria:input": "Kolom warna",
    "aria:palette": "Area pemilihan warna",
    "aria:hue": "Penggeser hue",
    "aria:opacity": "Penggeser opacity",
  },
  en: {
    "ui:dialog": "Color picker dialog",
    "btn:toggle": "Toggle color picker dialog",
    "btn:swatch": "Color swatch",
    "btn:last-color": "Use previous color",
    "btn:save": "Save",
    "btn:cancel": "Cancel",
    "btn:clear": "Clear",
    "aria:btn:save": "Save and close",
    "aria:btn:cancel": "Cancel and close",
    "aria:btn:clear": "Clear and close",
    "aria:input": "Color input field",
    "aria:palette": "Color selection area",
    "aria:hue": "Hue selection slider",
    "aria:opacity": "Opacity selection slider",
  },
};

const PICKR_PALETTES = {
  rose: { color: "#e11d48", key: "paletteRose" },
  blue: { color: "#2563eb", key: "paletteBlue" },
  indigo: { color: "#4f46e5", key: "paletteIndigo" },
  emerald: { color: "#059669", key: "paletteEmerald" },
  amber: { color: "#d97706", key: "paletteAmber" },
};

const PICKR_POSITIONS = {
  "bottom-start": "posBottomStart",
  "bottom-middle": "posBottomMiddle",
  "bottom-end": "posBottomEnd",
  "top-start": "posTopStart",
  "top-middle": "posTopMiddle",
  "top-end": "posTopEnd",
  "left-middle": "posLeftMiddle",
  "right-middle": "posRightMiddle",
};

const PICKR_DEFAULT_SWATCHES = [
  "#F43F5E",
  "#FB923C",
  "#FACC15",
  "#4ADE80",
  "#22D3EE",
  "#60A5FA",
  "#A78BFA",
  "#F472B6",
];

const PICKR_DEFAULT_COMPONENTS = {
  preview: true,
  opacity: true,
  hue: true,
  hex: true,
  rgba: true,
  hsla: true,
  hsva: true,
  cmyk: false,
  input: true,
  clear: true,
  save: true,
};

const PICKR_DEFAULT_CONFIG = {
  default: "#4F46E5",
  defaultRepresentation: "HEXA",
  outputPrecision: 0,
  lockOpacity: false,
  showAlways: false,
};

class PickrLocale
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
    const pack = PICKR_TEXT[this.lang] || PICKR_TEXT.id;
    if (Object.prototype.hasOwnProperty.call(pack, key)) return pack[key];
    return PICKR_TEXT.id[key] || key;
  }

  format(key, params = {})
  {
    return String(this.text(key)).replace(/\{(\w+)\}/g, (match, name) => {
      return Object.prototype.hasOwnProperty.call(params, name) ? String(params[name]) : match;
    });
  }

  pickrI18n()
  {
    return PICKR_I18N[this.lang] || PICKR_I18N.id;
  }
}

class PickrToast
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
    this.region.className = "ez-pk-page-toast-region";
    this.region.setAttribute("aria-live", "polite");
    this.root.appendChild(this.region);
  }

  show(message, type = "info")
  {
    if (!this.region) return;
    const toast = document.createElement("p");
    toast.className = "ez-pk-page-toast";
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

class PickrClipboard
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

class PickrTocSpy
{
  constructor()
  {
    this.links = [];
    this.sectionMap = new Map();
  }

  init()
  {
    this.links = Array.from(document.querySelectorAll(".ez-pickr-toc-link")).filter((link) => {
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

class PickrController
{
  constructor()
  {
    this.root = document.querySelector(".ez-pickr");
    this.locale = new PickrLocale();
    this.toast = null;
    this.tocSpy = null;
    this.ready = false;
    this.copyButtons = [];
    this.pickers = {};

    this.themePalette = "rose";
    this.apiDisabled = false;
    this.eventLog = [];

    this.state = {
      dasar: { color: "#2563EB" },
      format: { color: "#3B82F6", representation: "HEXA" },
      komponen: { color: "#7C3AED", components: { ...PICKR_DEFAULT_COMPONENTS } },
      swatch: { color: "#F43F5E", swatches: [...PICKR_DEFAULT_SWATCHES] },
      inline: { color: "#3B82F6" },
      posisi: { color: "#0EA5E9", position: "bottom-middle" },
      api: { color: "#10B981" },
      event: { color: "#F97316" },
      konfigurasi: { ...PICKR_DEFAULT_CONFIG },
      contoh: { color: "#42445A" },
    };

    this.statusState = {
      dasar: { key: "dasarSelected", params: { value: "#2563EB" }, error: false },
      tema: { key: "themeSiteLabel", params: { theme: { key: "light" } }, error: false },
      format: { key: "formatActive", params: { representation: "HEXA" }, error: false },
      komponen: { key: "komponenInitial", params: {}, error: false },
      swatch: { key: "swatchInitial", params: {}, error: false },
      inline: { key: "inlineSelected", params: { value: "#3B82F6" }, error: false },
      posisi: {
        key: "posisiStatus",
        params: { label: { key: "posBottomMiddle" } },
        error: false,
      },
      api: { key: "apiStatusInitial", params: {}, error: false },
      event: { key: "eventInitial", params: {}, error: false },
      konfigurasi: { key: "konfigurasiApplied", params: {}, error: false },
      contoh: { key: "contohSelected", params: { value: "#42445A" }, error: false },
    };
  }

  init()
  {
    if (!this.root) return;

    this.toast = new PickrToast(this.root);
    this.toast.init();
    this.tocSpy = new PickrTocSpy();
    this.tocSpy.init();
    this.copyButtons = Array.from(document.querySelectorAll(".ez-pk-copy-btn"));

    this.readInitialControls();
    this.bindGlobalEvents();
    this.bindCopyButtons();
    this.bindControls();

    if (!this.hasVendor()) {
      this.refreshCopyButtonLabels();
      this.updateDynamicLabels();
      this.toast.show(this.locale.text("vendorMissing"), "error");
      this.ready = true;
      return;
    }

    this.renderAll();
    this.ready = true;
  }

  hasVendor()
  {
    return typeof window.Pickr === "function";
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

  colorHex(color)
  {
    return color && typeof color.toHEXA === "function" ? color.toHEXA().toString() : null;
  }

  readInitialControls()
  {
    const palette = this.el("tema-palette");
    if (palette && PICKR_PALETTES[palette.value]) this.themePalette = palette.value;
    const position = this.el("posisi-select");
    if (position && PICKR_POSITIONS[position.value]) {
      this.state.posisi.position = position.value;
      this.statusState.posisi.params = {
        label: { key: PICKR_POSITIONS[position.value] },
      };
    }

    ["preview", "opacity", "hue", "hex", "rgba", "hsla", "hsva", "cmyk", "input", "clear", "save"].forEach((key) => {
      const input = this.el(`komponen-${key}`);
      if (input) this.state.komponen.components[key] = Boolean(input.checked);
    });

    const configDefault = this.el("konfigurasi-default");
    if (configDefault && configDefault.value) {
      this.state.konfigurasi.default = configDefault.value.toUpperCase();
      this.state.konfigurasi.color = configDefault.value.toUpperCase();
    }
    const configRepresentation = this.el("konfigurasi-representation");
    if (configRepresentation) {
      this.state.konfigurasi.defaultRepresentation = configRepresentation.value;
    }
    const configPrecision = this.el("konfigurasi-precision");
    if (configPrecision) {
      this.state.konfigurasi.outputPrecision = Number(configPrecision.value) || 0;
    }
    const configLock = this.el("konfigurasi-lock");
    if (configLock) this.state.konfigurasi.lockOpacity = Boolean(configLock.checked);
    const configShow = this.el("konfigurasi-show");
    if (configShow) this.state.konfigurasi.showAlways = Boolean(configShow.checked);

    const positionLabelKey = PICKR_POSITIONS[this.state.posisi.position] || "posBottomMiddle";
    this.statusState.posisi.params = { label: { key: positionLabelKey } };
  }

  bindGlobalEvents()
  {
    document.addEventListener("eaz:languagechange", (event) => {
      const nextLang = event?.detail?.lang;
      this.locale.setLanguage(
        nextLang === "en" ? "en" : nextLang === "id" ? "id" : this.locale.detectLanguage()
      );
      this.updateDynamicLabels();
      this.refreshCopyButtonLabels();
      if (this.hasVendor()) {
        this.rebuildAllPickers();
        this.renderPalette();
        this.renderEventLog();
        this.renderSwatchCount();
      }
      this.renderStatuses();
    });

    document.addEventListener("eaz:themechange", () => {
      this.updateThemeSiteStatus();
    });
  }

  // ---------------- Locale & dynamic labels ----------------
  updateDynamicLabels()
  {
    const toc = document.querySelector(".ez-pickr-toc");
    if (toc) toc.setAttribute("aria-label", this.locale.text("tocAria"));
    this.setText("tema-preview-label", this.locale.text("themePreviewLabel"));

    document.querySelectorAll("[data-pickr-dynamic]").forEach((element) => {
      const key = element.dataset.pickrDynamic;
      if (key && Object.prototype.hasOwnProperty.call(PICKR_TEXT.id, key)) {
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
          await PickrClipboard.write(text);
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
      tema: "tema-status",
      format: "format-status",
      komponen: "komponen-status",
      swatch: "swatch-status",
      inline: "inline-status",
      posisi: "posisi-status",
      api: "api-status",
      event: "event-status",
      konfigurasi: "konfigurasi-status",
      contoh: "contoh-status",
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

  // ---------------- Pickr mounting ----------------
  destroyPicker(name)
  {
    const picker = this.pickers[name];
    if (!picker) return;
    try {
      picker.destroyAndRemove();
    } catch (error) {
      // abaikan bila instance sudah dilepas
    }
    this.pickers[name] = null;
  }

  createPicker(name, anchorId, hostId, options)
  {
    const anchor = this.el(anchorId);
    if (!anchor) return null;
    const host = hostId ? this.el(hostId) : null;

    anchor.innerHTML = "";
    if (host) host.innerHTML = "";

    const mount = document.createElement("div");
    mount.className = "ez-pk-picker-mount";
    anchor.appendChild(mount);

    try {
      const picker = window.Pickr.create({
        appClass: "ez-pk-app",
        theme: "classic",
        container: host || anchor,
        i18n: this.locale.pickrI18n(),
        ...options,
        el: mount,
      });
      this.pickers[name] = picker;
      return picker;
    } catch (error) {
      console.error("[Pickr]", error);
      return null;
    }
  }

  baseComponents()
  {
    return {
      preview: true,
      opacity: true,
      hue: true,
      interaction: {
        hex: true,
        rgba: true,
        hsla: true,
        hsva: true,
        cmyk: false,
        input: true,
        clear: true,
        save: true,
      },
    };
  }

  // ---------------- Dasar ----------------
  buildDasar()
  {
    this.destroyPicker("dasar");
    const picker = this.createPicker("dasar", "dasar-picker-anchor", "dasar-app-host", {
      default: this.state.dasar.color || null,
      components: this.baseComponents(),
    });
    if (!picker) return;

    picker.on("init", () => {
      this.updateDasarOutputs(picker.getColor());
      this.syncDasarChips();
    });
    picker.on("change", (color) => {
      const hex = this.colorHex(color);
      if (hex) this.state.dasar.color = hex;
      this.updateDasarOutputs(color);
      this.syncDasarChips();
    });
    picker.on("save", (color) => {
      const hex = this.colorHex(color);
      if (!hex) {
        this.state.dasar.color = null;
        this.setPreview("dasar-swatch", null);
        this.setStatus("dasar", "dasarCleared");
        this.syncDasarChips();
        return;
      }
      this.state.dasar.color = hex;
      this.updateDasarOutputs(color);
      this.syncDasarChips();
      this.setStatus("dasar", "dasarSelected", { value: hex });
    });
    picker.on("clear", () => {
      this.state.dasar.color = null;
      this.updateDasarOutputs(null);
      this.setStatus("dasar", "dasarCleared");
      this.syncDasarChips();
    });
  }

  setPreview(id, hex)
  {
    const node = this.el(id);
    if (!node) return;
    if (hex) {
      node.style.background = hex;
      node.classList.remove("is-empty");
    } else {
      node.style.background = "";
      node.classList.add("is-empty");
    }
  }

  updateDasarOutputs(color)
  {
    const hex = this.colorHex(color);
    this.setPreview("dasar-swatch", hex);
    if (!hex) {
      this.setText("dasar-hex", "—");
      this.setText("dasar-rgb", "—");
      this.setText("dasar-hsl", "—");
      return;
    }
    this.setText("dasar-hex", hex);
    this.setText("dasar-rgb", color.toRGBA().toString(0));
    this.setText("dasar-hsl", color.toHSLA().toString(0));
  }

  syncDasarChips()
  {
    const activeColor = (this.state.dasar.color || "").toUpperCase();
    this.root.querySelectorAll("[data-pickr-dasar-color]").forEach((button) => {
      const matches = button.dataset.pickrDasarColor.toUpperCase() === activeColor;
      button.classList.toggle("is-active", matches);
    });
  }

  // ---------------- Format ----------------
  buildFormat()
  {
    this.destroyPicker("format");
    const representation = this.state.format.representation || "HEXA";
    const picker = this.createPicker("format", "format-picker-anchor", "format-app-host", {
      default: this.state.format.color || null,
      defaultRepresentation: representation,
      components: {
        preview: true,
        opacity: true,
        hue: true,
        interaction: {
          hex: true,
          rgba: true,
          hsla: true,
          hsva: true,
          cmyk: true,
          input: true,
          clear: true,
          save: true,
        },
      },
    });
    if (!picker) return;

    picker.on("init", () => {
      if (this.state.format.representation) {
        picker.setColorRepresentation(this.state.format.representation);
      }
      this.updateFormatOutputs(picker.getColor());
      this.syncFormatChips();
    });
    picker.on("change", (color) => {
      const hex = this.colorHex(color);
      if (hex) this.state.format.color = hex;
      this.updateFormatOutputs(color);
      const rep = picker.getColorRepresentation();
      if (rep) this.state.format.representation = rep;
      this.syncFormatChips();
    });
    picker.on("save", (color) => {
      const hex = this.colorHex(color);
      if (hex) {
        this.state.format.color = hex;
        this.updateFormatOutputs(color);
      }
    });
  }

  updateFormatOutputs(color)
  {
    const hex = this.colorHex(color);
    if (!hex) return;
    this.setPreview("format-swatch", hex);
    this.setText("format-hex", hex);
    this.setText("format-rgba", color.toRGBA().toString(0));
    this.setText("format-hsla", color.toHSLA().toString(0));
    this.setText("format-hsva", color.toHSVA().toString(0));
    this.setText("format-cmyk", color.toCMYK().toString(0));
  }

  syncFormatChips()
  {
    const active = (this.state.format.representation || "HEXA").toUpperCase();
    this.root.querySelectorAll("[data-pickr-format]").forEach((button) => {
      button.classList.toggle("is-active", button.dataset.pickrFormat.toUpperCase() === active);
    });
    this.setStatus("format", "formatActive", { representation: active });
  }

  // ---------------- Komponen ----------------
  buildKomponen()
  {
    this.destroyPicker("komponen");
    const c = this.state.komponen.components;
    const picker = this.createPicker("komponen", "komponen-picker-anchor", "komponen-app-host", {
      default: this.state.komponen.color || null,
      components: {
        preview: c.preview,
        opacity: c.opacity,
        hue: c.hue,
        interaction: {
          hex: c.hex,
          rgba: c.rgba,
          hsla: c.hsla,
          hsva: c.hsva,
          cmyk: c.cmyk,
          input: c.input,
          clear: c.clear,
          save: c.save,
        },
      },
    });
    if (!picker) return;

    picker.on("save", (color) => {
      const hex = this.colorHex(color);
      if (hex) this.state.komponen.color = hex;
    });
    picker.on("change", (color) => {
      const hex = this.colorHex(color);
      if (hex) this.state.komponen.color = hex;
    });

    this.renderKomponenCode();
  }

  countActiveComponents()
  {
    return Object.values(this.state.komponen.components).filter(Boolean).length;
  }

  renderKomponenCode()
  {
    const c = this.state.komponen.components;
    const lines = [
      "const pickr = Pickr.create({",
      '  el: ".color-picker",',
      '  theme: "classic",',
      '  default: "' + (this.state.komponen.color || "#7C3AED").toUpperCase() + '",',
      "  components: {",
      "    preview: " + c.preview + ",",
      "    opacity: " + c.opacity + ",",
      "    hue: " + c.hue + ",",
      "    interaction: {",
      "      hex: " + c.hex + ",",
      "      rgba: " + c.rgba + ",",
      "      hsla: " + c.hsla + ",",
      "      hsva: " + c.hsva + ",",
      "      cmyk: " + c.cmyk + ",",
      "      input: " + c.input + ",",
      "      clear: " + c.clear + ",",
      "      save: " + c.save,
      "    }",
      "  }",
      "});",
    ];
    this.setText("komponen-code", lines.join("\n"));
  }

  // ---------------- Swatch ----------------
  buildSwatch()
  {
    this.destroyPicker("swatch");
    const picker = this.createPicker("swatch", "swatch-picker-anchor", "swatch-app-host", {
      default: this.state.swatch.color || null,
      swatches: [...this.state.swatch.swatches],
      components: this.baseComponents(),
    });
    if (!picker) return;

    picker.on("change", (color, source) => {
      const hex = this.colorHex(color);
      if (hex) this.state.swatch.color = hex;
      if (source === "swatch" && hex) {
        this.setStatus("swatch", "swatchSelected", { value: hex });
      }
    });
    picker.on("save", (color) => {
      const hex = this.colorHex(color);
      if (!hex) return;
      this.state.swatch.color = hex;
      this.setStatus("swatch", "swatchSaved", { value: hex });
    });
    picker.on("swatchselect", (color) => {
      const hex = this.colorHex(color);
      if (hex) {
        this.state.swatch.color = hex;
        this.setStatus("swatch", "swatchSelected", { value: hex });
      }
    });

    this.renderSwatchCount();
  }

  renderSwatchCount()
  {
    this.setText(
      "swatch-count",
      this.locale.format("swatchCount", { count: this.state.swatch.swatches.length })
    );
  }

  // ---------------- Inline ----------------
  buildInline()
  {
    this.destroyPicker("inline");
    const picker = this.createPicker("inline", "inline-picker-anchor", "inline-app-host", {
      default: this.state.inline.color || null,
      inline: true,
      showAlways: true,
      components: this.baseComponents(),
    });
    if (!picker) return;

    picker.on("init", () => {
      this.updateInlineUI(picker.getColor());
    });
    picker.on("change", (color) => {
      const hex = this.colorHex(color);
      if (hex) this.state.inline.color = hex;
      this.updateInlineUI(color);
      if (hex) this.setStatus("inline", "inlineSelected", { value: hex });
    });
    picker.on("save", (color) => {
      const hex = this.colorHex(color);
      if (hex) {
        this.state.inline.color = hex;
        this.updateInlineUI(color);
        this.setStatus("inline", "inlineSelected", { value: hex });
      }
    });
  }

  updateInlineUI(color)
  {
    const hex = this.colorHex(color);
    if (!hex) return;
    this.setPreview("inline-swatch", hex);
    this.setText("inline-hex", hex);
  }

  // ---------------- Posisi ----------------
  buildPosisi()
  {
    this.destroyPicker("posisi");
    const picker = this.createPicker("posisi", "posisi-picker-anchor", "posisi-app-host", {
      default: this.state.posisi.color || null,
      position: this.state.posisi.position,
      components: this.baseComponents(),
    });
    if (!picker) return;

    picker.on("save", (color) => {
      const hex = this.colorHex(color);
      if (hex) this.state.posisi.color = hex;
    });
    picker.on("change", (color) => {
      const hex = this.colorHex(color);
      if (hex) this.state.posisi.color = hex;
    });
  }

  currentPositionKey()
  {
    return PICKR_POSITIONS[this.state.posisi.position] || "posBottomMiddle";
  }

  // ---------------- API ----------------
  buildApi()
  {
    this.destroyPicker("api");
    const picker = this.createPicker("api", "api-picker-anchor", "api-app-host", {
      default: this.state.api.color || null,
      disabled: this.apiDisabled,
      components: this.baseComponents(),
    });
    if (!picker) return;

    picker.on("save", (color) => {
      const hex = this.colorHex(color);
      this.state.api.color = hex;
    });
    picker.on("change", (color) => {
      const hex = this.colorHex(color);
      if (hex) this.state.api.color = hex;
    });
    picker.on("clear", () => {
      this.state.api.color = null;
    });
  }

  // ---------------- Event ----------------
  buildEvent()
  {
    this.destroyPicker("event");
    const picker = this.createPicker("event", "event-picker-anchor", "event-app-host", {
      default: this.state.event.color || null,
      components: this.baseComponents(),
    });
    if (!picker) return;

    const events = ["save", "change", "show", "hide", "clear", "cancel"];
    events.forEach((eventName) => {
      picker.on(eventName, (color) => {
        const hex = this.colorHex(color);
        if (hex) this.state.event.color = hex;
        this.logEvent(eventName, hex);
      });
    });
  }

  logEvent(eventName, color)
  {
    this.eventLog.unshift({ event: eventName, color: color || "null" });
    this.eventLog = this.eventLog.slice(0, 8);
    this.renderEventLog();
    this.setStatus("event", "eventCount", { count: this.eventLog.length });
  }

  renderEventLog()
  {
    const list = this.el("event-log");
    if (!list) return;
    list.innerHTML = "";
    this.eventLog.forEach((entry) => {
      const item = document.createElement("li");
      item.className = "ez-pk-event-item";
      item.textContent = this.locale.format("eventLogEntry", {
        event: entry.event,
        color: entry.color,
      });
      list.appendChild(item);
    });
  }

  // ---------------- Konfigurasi ----------------
  buildKonfigurasi()
  {
    this.destroyPicker("konfigurasi");
    const config = this.state.konfigurasi;
    const picker = this.createPicker("konfigurasi", "konfigurasi-picker-anchor", "konfigurasi-app-host", {
      default: config.default || config.color || null,
      defaultRepresentation: config.defaultRepresentation,
      outputPrecision: config.outputPrecision,
      lockOpacity: config.lockOpacity,
      showAlways: config.showAlways,
      components: this.baseComponents(),
    });
    if (!picker) return;

    picker.on("save", (color) => {
      const hex = this.colorHex(color);
      if (hex) {
        this.state.konfigurasi.default = hex;
        this.state.konfigurasi.color = hex;
      }
    });
    picker.on("change", (color) => {
      const hex = this.colorHex(color);
      if (hex) {
        this.state.konfigurasi.default = hex;
        this.state.konfigurasi.color = hex;
      }
    });

    this.renderKonfigurasiCode();
  }

  renderKonfigurasiCode()
  {
    const config = this.state.konfigurasi;
    const color = (config.default || config.color || "#4F46E5").toUpperCase();
    const lines = [
      "const pickr = Pickr.create({",
      '  el: ".color-picker",',
      '  theme: "classic",',
      '  appClass: "ez-pk-app",',
      '  default: "' + color + '",',
      '  defaultRepresentation: "' + config.defaultRepresentation + '",',
      "  outputPrecision: " + config.outputPrecision + ",",
      "  lockOpacity: " + config.lockOpacity + ",",
      "  showAlways: " + config.showAlways,
      "});",
    ];
    this.setText("konfigurasi-code", lines.join("\n"));
  }

  renderKonfigurasiStatus()
  {
    const config = this.state.konfigurasi;
    this.setStatus("konfigurasi", "konfigurasiUpdated", {
      color: (config.default || config.color || "#4F46E5").toUpperCase(),
      representation: config.defaultRepresentation,
      precision: config.outputPrecision,
    });
  }

  syncKonfigurasiControls()
  {
    const config = this.state.konfigurasi;
    const color = this.el("konfigurasi-default");
    if (color) color.value = (config.default || config.color || "#4F46E5").toLowerCase();
    const representation = this.el("konfigurasi-representation");
    if (representation) representation.value = config.defaultRepresentation;
    const precision = this.el("konfigurasi-precision");
    if (precision) precision.value = String(config.outputPrecision);
    this.setText("konfigurasi-precision-value", String(config.outputPrecision));
    const lock = this.el("konfigurasi-lock");
    if (lock) lock.checked = Boolean(config.lockOpacity);
    const show = this.el("konfigurasi-show");
    if (show) show.checked = Boolean(config.showAlways);
  }

  // ---------------- Contoh (legacy) ----------------
  buildContoh()
  {
    this.destroyPicker("contoh");
    const anchor = this.el("contoh-picker-anchor");
    const host = this.el("contoh-app-host");
    if (!anchor) return;

    anchor.innerHTML = '<div class="color-picker-instance"></div>';
    if (host) host.innerHTML = "";
    const el = anchor.querySelector(".color-picker-instance");
    if (!el) return;

    try {
      const picker = window.Pickr.create({
        el,
        container: host || anchor,
        appClass: "ez-pk-app",
        theme: "classic",
        default: this.state.contoh.color || null,
        i18n: this.locale.pickrI18n(),
        components: {
          preview: true,
          opacity: true,
          hue: true,
          interaction: {
            hex: true,
            rgba: true,
            hsla: true,
            hsva: true,
            cmyk: false,
            input: true,
            clear: true,
            save: true,
          },
        },
      });
      this.pickers.contoh = picker;

      picker.on("save", (color, instance) => {
        const hex = this.colorHex(color);
        if (!hex) return;
        this.state.contoh.color = hex;
        console.log("Warna dipilih:", hex);
        this.setStatus("contoh", "contohSelected", { value: hex });
      });

      picker.on("change", (color, source, instance) => {
        const hex = this.colorHex(color);
        if (hex) this.state.contoh.color = hex;
      });

      picker.on("show", (col, instance) => {});
      picker.on("hide", (col, instance) => {});

      picker.on("clear", (instance) => {
        this.state.contoh.color = null;
        console.log("Pickr dibersihkan");
        this.setStatus("contoh", "dasarCleared");
      });
    } catch (error) {
      console.error("[Pickr]", error);
    }
  }

  // ---------------- Theme ----------------
  renderPalette()
  {
    const palette = PICKR_PALETTES[this.themePalette] || PICKR_PALETTES.rose;
    this.root.setAttribute("data-palette", this.themePalette);
    const name = this.locale.text(palette.key);
    this.setText("tema-palette-active", name);
    this.setText("tema-preview-title", this.locale.format("themePreviewTitle", { name }));
    const preview = this.el("tema-preview-color");
    if (preview) preview.style.background = palette.color;
    const select = this.el("tema-palette");
    if (select && select.value !== this.themePalette) select.value = this.themePalette;
  }

  applyPalette(announce = true)
  {
    this.renderPalette();
    if (announce) {
      const palette = PICKR_PALETTES[this.themePalette] || PICKR_PALETTES.rose;
      this.setStatus("tema", "paletteApplied", { name: { key: palette.key } });
    }
  }

  updateThemeSiteStatus()
  {
    const isDark = document.documentElement.getAttribute("data-theme") === "dark"
      || document.documentElement.classList.contains("dark");
    this.setStatus("tema", "themeSiteLabel", {
      theme: { key: isDark ? "dark" : "light" },
    });
  }

  // ---------------- All ----------------
  renderAll()
  {
    this.renderPalette();
    this.buildDasar();
    this.buildFormat();
    this.buildKomponen();
    this.buildSwatch();
    this.buildInline();
    this.buildPosisi();
    this.buildApi();
    this.buildEvent();
    this.buildKonfigurasi();
    this.buildContoh();
    this.updateDynamicLabels();
    this.refreshCopyButtonLabels();
    this.renderSwatchCount();
    this.renderEventLog();
    this.syncDasarChips();
    this.syncFormatChips();
    this.syncKonfigurasiControls();
    this.renderKonfigurasiCode();
    this.updateThemeSiteStatus();
    this.renderStatuses();
  }

  rebuildAllPickers()
  {
    this.buildDasar();
    this.buildFormat();
    this.buildKomponen();
    this.buildSwatch();
    this.buildInline();
    this.buildPosisi();
    this.buildApi();
    this.buildEvent();
    this.buildKonfigurasi();
    this.buildContoh();
  }

  // ---------------- Controls ----------------
  bindControls()
  {
    const on = (id, event, handler) => {
      const node = this.el(id);
      if (node) node.addEventListener(event, handler);
    };

    this.root.querySelectorAll("[data-pickr-dasar-color]").forEach((button) => {
      button.addEventListener("click", () => {
        const picker = this.pickers.dasar;
        if (!picker) return;
        const hex = button.dataset.pickrDasarColor;
        picker.setColor(hex);
        picker.applyColor();
        this.state.dasar.color = hex.toUpperCase();
        this.updateDasarOutputs(picker.getColor());
        this.syncDasarChips();
        this.setStatus("dasar", "dasarSelected", { value: hex.toUpperCase() });
      });
    });

    on("tema-palette", "change", () => {
      const select = this.el("tema-palette");
      this.themePalette = select && PICKR_PALETTES[select.value] ? select.value : "rose";
      this.applyPalette(true);
    });
    on("tema-theme-toggle", "click", () => {
      const themeToggle = this.el("theme-toggle");
      if (themeToggle) {
        themeToggle.click();
      } else {
        const rootEl = document.documentElement;
        const dark = rootEl.getAttribute("data-theme") === "dark";
        rootEl.setAttribute("data-theme", dark ? "light" : "dark");
        rootEl.classList.toggle("dark", !dark);
        document.dispatchEvent(
          new CustomEvent("eaz:themechange", { detail: { theme: dark ? "light" : "dark" } })
        );
      }
    });

    this.root.querySelectorAll("[data-pickr-format]").forEach((button) => {
      button.addEventListener("click", () => {
        const picker = this.pickers.format;
        if (!picker) return;
        const representation = button.dataset.pickrFormat.toUpperCase();
        picker.setColorRepresentation(representation);
        this.state.format.representation = representation;
        this.updateFormatOutputs(picker.getColor());
        this.syncFormatChips();
      });
    });

    ["preview", "opacity", "hue", "hex", "rgba", "hsla", "hsva", "cmyk", "input", "clear", "save"].forEach((key) => {
      on(`komponen-${key}`, "change", () => {
        const input = this.el(`komponen-${key}`);
        this.state.komponen.components[key] = Boolean(input && input.checked);
        this.buildKomponen();
        this.setStatus("komponen", "komponenUpdated", {
          count: this.countActiveComponents(),
        });
      });
    });

    on("swatch-add", "click", () => {
      const picker = this.pickers.swatch;
      if (!picker) return;
      const selected = picker.getSelectedColor() || picker.getColor();
      let hex = this.colorHex(selected) || this.state.swatch.color || "#F43F5E";
      if (!this.state.swatch.color) this.state.swatch.color = hex;
      const added = picker.addSwatch(hex);
      if (added) {
        this.state.swatch.swatches.push(hex);
        this.renderSwatchCount();
        this.setStatus("swatch", "swatchAdded", { value: hex });
      }
    });

    on("swatch-reset", "click", () => {
      this.state.swatch.swatches = [...PICKR_DEFAULT_SWATCHES];
      this.state.swatch.color = "#F43F5E";
      this.buildSwatch();
      this.setStatus("swatch", "swatchResetDone");
    });

    on("posisi-select", "change", () => {
      const select = this.el("posisi-select");
      this.state.posisi.position = select && PICKR_POSITIONS[select.value]
        ? select.value
        : "bottom-middle";
      this.buildPosisi();
      this.setStatus("posisi", "posisiStatus", {
        label: { key: this.currentPositionKey() },
      });
    });

    on("posisi-open", "click", () => {
      const picker = this.pickers.posisi;
      if (!picker) return;
      picker.show();
      this.setStatus("posisi", "posisiShown", {
        label: { key: this.currentPositionKey() },
      });
    });

    this.root.querySelectorAll("[data-pickr-api]").forEach((button) => {
      button.addEventListener("click", () => {
        const picker = this.pickers.api;
        if (!picker) return;
        const op = button.dataset.pickrApi;
        if (op === "show") {
          picker.show();
          this.setStatus("api", "apiShow");
        } else if (op === "hide") {
          picker.hide();
          this.setStatus("api", "apiHide");
        } else if (op === "set-color") {
          picker.setColor("#e11d48");
          this.state.api.color = "#E11D48";
          picker.applyColor();
          this.setStatus("api", "apiSetColor");
        } else if (op === "clear") {
          picker.setColor(null);
          this.state.api.color = null;
          this.setStatus("api", "apiClear");
        } else if (op === "disable") {
          picker.disable();
          this.apiDisabled = true;
          this.setStatus("api", "apiDisable");
        } else if (op === "enable") {
          picker.enable();
          this.apiDisabled = false;
          this.setStatus("api", "apiEnable");
        } else if (op === "is-open") {
          this.setStatus("api", "apiIsOpen", { value: String(picker.isOpen()) });
        } else if (op === "get-color") {
          const value = this.colorHex(picker.getColor()) || "null";
          this.setStatus("api", "apiGetColor", { value });
        }
      });
    });

    on("api-reset", "click", () => {
      this.state.api.color = "#10B981";
      this.apiDisabled = false;
      this.buildApi();
      const picker = this.pickers.api;
      if (picker) {
        picker.enable();
        picker.hide();
      }
      this.setStatus("api", "apiResetDone");
    });

    this.root.querySelectorAll("[data-pickr-event]").forEach((button) => {
      button.addEventListener("click", () => {
        const picker = this.pickers.event;
        if (!picker) return;
        const op = button.dataset.pickrEvent;
        if (op === "show") picker.show();
        else if (op === "hide") picker.hide();
        else if (op === "set-color") {
          picker.setColor("#22c55e");
          picker.applyColor();
        } else if (op === "clear") picker.setColor(null);
      });
    });

    on("event-clear", "click", () => {
      this.eventLog = [];
      this.renderEventLog();
      this.setStatus("event", "eventLogCleared");
    });

    on("konfigurasi-default", "input", () => {
      const input = this.el("konfigurasi-default");
      if (!input) return;
      this.state.konfigurasi.default = input.value.toUpperCase();
      this.state.konfigurasi.color = input.value.toUpperCase();
      this.buildKonfigurasi();
      this.renderKonfigurasiStatus();
    });
    on("konfigurasi-representation", "change", () => {
      const input = this.el("konfigurasi-representation");
      if (!input) return;
      this.state.konfigurasi.defaultRepresentation = input.value;
      this.buildKonfigurasi();
      this.renderKonfigurasiStatus();
    });
    on("konfigurasi-precision", "input", () => {
      const input = this.el("konfigurasi-precision");
      if (!input) return;
      this.state.konfigurasi.outputPrecision = Number(input.value) || 0;
      this.setText("konfigurasi-precision-value", String(this.state.konfigurasi.outputPrecision));
      this.buildKonfigurasi();
      this.renderKonfigurasiStatus();
    });
    on("konfigurasi-lock", "change", () => {
      const input = this.el("konfigurasi-lock");
      this.state.konfigurasi.lockOpacity = Boolean(input && input.checked);
      this.buildKonfigurasi();
      this.renderKonfigurasiStatus();
    });
    on("konfigurasi-show", "change", () => {
      const input = this.el("konfigurasi-show");
      this.state.konfigurasi.showAlways = Boolean(input && input.checked);
      this.buildKonfigurasi();
      this.renderKonfigurasiStatus();
    });
    on("konfigurasi-reset", "click", () => {
      this.state.konfigurasi = { ...PICKR_DEFAULT_CONFIG };
      this.syncKonfigurasiControls();
      this.buildKonfigurasi();
      this.setStatus("konfigurasi", "konfigurasiResetDone");
    });
  }
}

if (document.readyState === "loading") {
  document.addEventListener("DOMContentLoaded", () => {
    const controller = new PickrController();
    window.pickrController = controller;
    controller.init();
  });
} else {
  const controller = new PickrController();
  window.pickrController = controller;
  controller.init();
}
