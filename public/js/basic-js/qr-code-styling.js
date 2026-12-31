/*
 * @author    [EazZy Studio]
 * @copyright Copyright (c) [2025] [EazZy Studio]
 * @license   https://opensource.org/licenses/MIT MIT License
 */

const QRCODE_TEXT = {
  id: {
    copyLabel: "Salin",
    copied: "Tersalin!",
    copyFailed: "Gagal",
    copyCodeAria: "Salin kode",
    codeCopied: "Kode disalin ke clipboard.",
    copyError: "Gagal menyalin kode.",
    vendorMissing: "Library QR Code Styling belum dimuat. Muat ulang halaman.",
    tocAria: "Daftar isi QR Code Styling",
    light: "Terang",
    dark: "Gelap",
    themeSiteLabel: "Tema situs: {theme}",

    builderPlaceholder: "Masukkan URL atau teks...",
    builderUpdated: "QR Code diperbarui otomatis.",
    builderResetDone: "Konfigurasi Pembuat QR diatur ulang.",
    builderEmpty: "Masukkan data atau URL terlebih dahulu.",

    previewRendered: "QR Code gradien dengan logo berhasil dirender.",
    previewCopied: "Data QR Code disalin ke clipboard.",
    previewCopy: "Salin Data",

    dotSquare: "Kotak",
    dotRounded: "Bulat",
    dotDots: "Titik",
    dotExtraRounded: "Ekstra Bulat",
    dotClassy: "Klasik",
    dotClassyRounded: "Klasik Bulat",
    cornerSquare: "Kotak",
    cornerExtraRounded: "Ekstra Bulat",
    cornerDot: "Titik",
    shapeSquare: "Kotak",
    shapeCircle: "Lingkaran",
    shapeStatus: "Gaya titik: {dot}, sudut: {corner}.",

    paletteBlue: "Biru",
    paletteIndigo: "Indigo",
    paletteEmerald: "Zamrud",
    paletteRose: "Mawar",
    paletteAmber: "Amar",
    paletteApplied: "Palet {name} diterapkan.",
    colorCustom: "Warna kustom diterapkan.",

    logoShown: "Logo ditampilkan dengan ukuran {size} dan margin {margin} px.",
    logoHidden: "Logo disembunyikan.",

    optionsStatus: "Koreksi error {ecc}, bentuk {shape}, margin {margin} px.",
    eccL: "L — Rendah (7%)",
    eccM: "M — Sedang (15%)",
    eccQ: "Q — Kuartil (25%)",
    eccH: "H — Tinggi (30%)",

    exportIdle: "Pilih format untuk mengunduh QR Code.",
    exportStarted: "QR Code diunduh sebagai {format}.",
    exportFailed: "Gagal mengekspor QR Code.",
    exportRawInfo: "Ukuran Blob {format}: {size} KB.",
    exportRawFailed: "Gagal mengambil data mentah QR Code.",
    exportRawRunning: "Mengambil data mentah QR Code...",
    downloadPng: "Unduh PNG",
    downloadSvg: "Unduh SVG",
    downloadJpeg: "Unduh JPEG",
    downloadWebp: "Unduh WEBP",
    raw: "Cek Ukuran Blob",

    apiStatusInitial: "Pilih operasi API untuk memulai.",
    apiUpdateData: "update({ data: 'https://ui.eaz-zy.site/qr-code-styling' }) dipanggil.",
    apiUpdateColor: "update({ dotsOptions: { color: '#e11d48' } }) dipanggil.",
    apiUpdateShape: "update({ shape: 'circle' }) dipanggil.",
    apiResetDone: "Operasi API diatur ulang.",
    apiReset: "Atur Ulang",

    themeReady: "Pengaturan tema siap digunakan.",
    themeToggle: "Ganti Tema",
    themePreviewLabel: "Pratinjau palet",
    themePreviewTitle: "Warna aksen QR Code: {name}",
    reset: "Atur Ulang",
  },
  en: {
    copyLabel: "Copy",
    copied: "Copied!",
    copyFailed: "Failed",
    copyCodeAria: "Copy code",
    codeCopied: "Code copied to clipboard.",
    copyError: "Failed to copy code.",
    vendorMissing: "QR Code Styling library is not loaded. Reload the page.",
    tocAria: "QR Code Styling table of contents",
    light: "Light",
    dark: "Dark",
    themeSiteLabel: "Site theme: {theme}",

    builderPlaceholder: "Enter a URL or text...",
    builderUpdated: "QR Code updated automatically.",
    builderResetDone: "QR Builder configuration reset.",
    builderEmpty: "Enter data or a URL first.",

    previewRendered: "Gradient QR Code with logo rendered successfully.",
    previewCopied: "QR Code data copied to clipboard.",
    previewCopy: "Copy Data",

    dotSquare: "Square",
    dotRounded: "Rounded",
    dotDots: "Dots",
    dotExtraRounded: "Extra Rounded",
    dotClassy: "Classy",
    dotClassyRounded: "Classy Rounded",
    cornerSquare: "Square",
    cornerExtraRounded: "Extra Rounded",
    cornerDot: "Dot",
    shapeSquare: "Square",
    shapeCircle: "Circle",
    shapeStatus: "Dot style: {dot}, corner: {corner}.",

    paletteBlue: "Blue",
    paletteIndigo: "Indigo",
    paletteEmerald: "Emerald",
    paletteRose: "Rose",
    paletteAmber: "Amber",
    paletteApplied: "{name} palette applied.",
    colorCustom: "Custom color applied.",

    logoShown: "Logo shown with size {size} and margin {margin} px.",
    logoHidden: "Logo hidden.",

    optionsStatus: "Error correction {ecc}, shape {shape}, margin {margin} px.",
    eccL: "L — Low (7%)",
    eccM: "M — Medium (15%)",
    eccQ: "Q — Quartile (25%)",
    eccH: "H — High (30%)",

    exportIdle: "Choose a format to download the QR Code.",
    exportStarted: "QR Code downloaded as {format}.",
    exportFailed: "Failed to export QR Code.",
    exportRawInfo: "Blob size {format}: {size} KB.",
    exportRawFailed: "Failed to get raw QR Code data.",
    exportRawRunning: "Reading raw QR Code data...",
    downloadPng: "Download PNG",
    downloadSvg: "Download SVG",
    downloadJpeg: "Download JPEG",
    downloadWebp: "Download WEBP",
    raw: "Check Blob Size",

    apiStatusInitial: "Choose an API operation to start.",
    apiUpdateData: "update({ data: 'https://ui.eaz-zy.site/qr-code-styling' }) called.",
    apiUpdateColor: "update({ dotsOptions: { color: '#e11d48' } }) called.",
    apiUpdateShape: "update({ shape: 'circle' }) called.",
    apiResetDone: "API operation reset.",
    apiReset: "Reset",

    themeReady: "Theme settings are ready.",
    themeToggle: "Switch Theme",
    themePreviewLabel: "Palette preview",
    themePreviewTitle: "QR Code accent color: {name}",
    reset: "Reset",
  },
};

const QR_DOT_KEYS = {
  square: "dotSquare",
  rounded: "dotRounded",
  dots: "dotDots",
  "extra-rounded": "dotExtraRounded",
  classy: "dotClassy",
  "classy-rounded": "dotClassyRounded",
};

const QR_CORNER_KEYS = {
  square: "cornerSquare",
  "extra-rounded": "cornerExtraRounded",
  dot: "cornerDot",
};

const QR_PALETTE_KEYS = {
  indigo: "paletteIndigo",
  blue: "paletteBlue",
  emerald: "paletteEmerald",
  rose: "paletteRose",
  amber: "paletteAmber",
};

const QR_PALETTE_COLORS = {
  indigo: "#4f46e5",
  blue: "#2563eb",
  emerald: "#059669",
  rose: "#e11d48",
  amber: "#d97706",
};

const QR_COLOR_PRESETS = {
  blue: { a: "#2563eb", b: "#06b6d4", key: "paletteBlue" },
  indigo: { a: "#4f46e5", b: "#a855f7", key: "paletteIndigo" },
  emerald: { a: "#059669", b: "#84cc16", key: "paletteEmerald" },
  rose: { a: "#e11d48", b: "#f97316", key: "paletteRose" },
  amber: { a: "#d97706", b: "#facc15", key: "paletteAmber" },
};

const QR_DEFAULT_BUILDER = {
  data: "https://ui.eaz-zy.site/",
  size: 300,
  dotType: "rounded",
  cornerType: "extra-rounded",
  cornerDotType: "square",
  dotColor: "#4268ff",
  cornerColor: "#000000",
  bgColor: "#ffffff",
  logo: true,
};

class QrLocale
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
    const pack = QRCODE_TEXT[this.lang] || QRCODE_TEXT.id;
    if (Object.prototype.hasOwnProperty.call(pack, key)) return pack[key];
    return QRCODE_TEXT.id[key] || key;
  }

  format(key, params = {})
  {
    return String(this.text(key)).replace(/\{(\w+)\}/g, (match, name) => {
      return Object.prototype.hasOwnProperty.call(params, name) ? String(params[name]) : match;
    });
  }
}

class QrToast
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
    this.region.className = "ez-qr-page-toast-region";
    this.region.setAttribute("aria-live", "polite");
    this.root.appendChild(this.region);
  }

  show(message, type = "info")
  {
    if (!this.region) return;
    const toast = document.createElement("p");
    toast.className = "ez-qr-page-toast";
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

class QrClipboard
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

class QrTocSpy
{
  constructor()
  {
    this.links = [];
    this.sectionMap = new Map();
  }

  init()
  {
    this.links = Array.from(document.querySelectorAll(".ez-qr-toc-link")).filter((link) => {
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

class QrCodeStylingController
{
  constructor()
  {
    this.root = document.querySelector(".ez-qr-code-styling");
    this.locale = new QrLocale();
    this.toast = null;
    this.tocSpy = null;
    this.ready = false;
    this.copyButtons = [];
    this.instances = {};
    this.staticRendered = false;

    this.builderState = { ...QR_DEFAULT_BUILDER };
    this.shapeState = { dot: "rounded", corner: "extra-rounded" };
    this.colorState = {
      preset: "blue",
      a: QR_COLOR_PRESETS.blue.a,
      b: QR_COLOR_PRESETS.blue.b,
      gradient: true,
      type: "linear",
      custom: false,
    };
    this.logoState = { enabled: true, size: 0.4, margin: 10, hideDots: true };
    this.optionsState = { ecc: "Q", shape: "square", margin: 0, type: "canvas" };
    this.apiState = { mode: "initial" };
    this.exportState = { rawInfo: null };
    this.themePalette = "indigo";

    this.statusState = {
      builder: { key: "builderUpdated", params: {}, error: false },
      preview: { key: "previewRendered", params: {}, error: false },
      export: { key: "exportIdle", params: {}, error: false },
      api: { key: "apiStatusInitial", params: {}, error: false },
      theme: { key: "themeReady", params: {}, error: false },
    };
  }

  init()
  {
    if (!this.root) return;

    this.toast = new QrToast(this.root);
    this.toast.init();
    this.tocSpy = new QrTocSpy();
    this.tocSpy.init();
    this.copyButtons = Array.from(document.querySelectorAll(".ez-qr-copy-btn"));

    this.readInitialControls();
    this.bindGlobalEvents();
    this.bindCopyButtons();
    this.bindControls();

    this.renderAll();
    this.renderStatuses();
    this.refreshCopyButtonLabels();
    this.localizePlaceholders();
    this.updateDynamicLabels();
    this.updateThemeSiteStatus();

    window.setTimeout(() => {
      if (window.lucide && typeof window.lucide.createIcons === "function") {
        window.lucide.createIcons();
      }
    }, 0);

    this.ready = true;
  }

  hasVendor()
  {
    return typeof window.QRCodeStyling === "function";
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

  readInitialControls()
  {
    const data = this.el("builder-data");
    if (data && data.value.trim()) this.builderState.data = data.value;
    const size = this.el("builder-size");
    if (size) this.builderState.size = Number(size.value) || 300;
    const dotType = this.el("builder-dot-type");
    if (dotType) this.builderState.dotType = dotType.value;
    const cornerType = this.el("builder-corner-type");
    if (cornerType) this.builderState.cornerType = cornerType.value;
    const cornerDotType = this.el("builder-corner-dot-type");
    if (cornerDotType) this.builderState.cornerDotType = cornerDotType.value;
    const dotColor = this.el("builder-dot-color");
    if (dotColor) this.builderState.dotColor = dotColor.value;
    const cornerColor = this.el("builder-corner-color");
    if (cornerColor) this.builderState.cornerColor = cornerColor.value;
    const bgColor = this.el("builder-bg-color");
    if (bgColor) this.builderState.bgColor = bgColor.value;
    const logo = this.el("builder-logo");
    if (logo) this.builderState.logo = logo.checked;

    const activeDot = this.root.querySelector("[data-qr-dot].is-active");
    if (activeDot) this.shapeState.dot = activeDot.dataset.qrDot;
    const activeCorner = this.root.querySelector("[data-qr-corner].is-active");
    if (activeCorner) this.shapeState.corner = activeCorner.dataset.qrCorner;

    const activePreset = this.root.querySelector("[data-qr-preset].is-active");
    if (activePreset && QR_COLOR_PRESETS[activePreset.dataset.qrPreset]) {
      this.colorState.preset = activePreset.dataset.qrPreset;
    }
    const colorA = this.el("warna-color-a");
    if (colorA) this.colorState.a = colorA.value;
    const colorB = this.el("warna-color-b");
    if (colorB) this.colorState.b = colorB.value;
    const gradient = this.el("warna-gradient");
    if (gradient) this.colorState.gradient = gradient.checked;
    const gradientType = this.el("warna-type");
    if (gradientType) this.colorState.type = gradientType.value;

    const logoEnabled = this.el("logo-enabled");
    if (logoEnabled) this.logoState.enabled = logoEnabled.checked;
    const logoSize = this.el("logo-size");
    if (logoSize) this.logoState.size = Number(logoSize.value) || 0.4;
    const logoMargin = this.el("logo-margin");
    if (logoMargin) this.logoState.margin = Number(logoMargin.value) || 0;
    const hideDots = this.el("logo-hide-dots");
    if (hideDots) this.logoState.hideDots = hideDots.checked;

    const ecc = this.el("opsi-ecc");
    if (ecc) this.optionsState.ecc = ecc.value;
    const shape = this.el("opsi-shape");
    if (shape) this.optionsState.shape = shape.value;
    const margin = this.el("opsi-margin");
    if (margin) this.optionsState.margin = Number(margin.value) || 0;
    const qrType = this.el("opsi-type");
    if (qrType) this.optionsState.type = qrType.value;

    const palette = this.el("tema-palette");
    this.themePalette = palette && palette.value ? palette.value : "indigo";
    this.root.setAttribute("data-palette", this.themePalette);
  }

  bindGlobalEvents()
  {
    document.addEventListener("eaz:languagechange", (event) => {
      const nextLang = event?.detail?.lang;
      this.locale.setLanguage(
        nextLang === "en" ? "en" : nextLang === "id" ? "id" : this.locale.detectLanguage()
      );
      this.localizePlaceholders();
      this.updateDynamicLabels();
      this.refreshCopyButtonLabels();
      this.renderAll();
      this.renderStatuses();
    });

    document.addEventListener("eaz:themechange", () => {
      this.updateThemeSiteStatus();
    });
  }

  // ---------------- Locale ----------------
  localizePlaceholders()
  {
    document.querySelectorAll("[data-qr-placeholder]").forEach((input) => {
      const key = input.dataset.qrPlaceholder;
      input.setAttribute("placeholder", this.locale.text(key));
      input.setAttribute("translate", "no");
    });
  }

  updateDynamicLabels()
  {
    const toc = document.querySelector(".ez-qr-toc");
    if (toc) toc.setAttribute("aria-label", this.locale.text("tocAria"));

    this.setText("tema-preview-label", this.locale.text("themePreviewLabel"));

    document.querySelectorAll("[data-qr-dynamic]").forEach((element) => {
      const key = element.dataset.qrDynamic;
      if (key === "themeToggle") {
        element.textContent = this.locale.text("themeToggle");
      } else if (key === "reset") {
        element.textContent = this.locale.text("reset");
      } else if (key === "apiReset") {
        element.textContent = this.locale.text("apiReset");
      } else if (key === "previewCopy") {
        element.textContent = this.locale.text("previewCopy");
      } else if (key === "downloadPng") {
        element.textContent = this.locale.text("downloadPng");
      } else if (key === "downloadSvg") {
        element.textContent = this.locale.text("downloadSvg");
      } else if (key === "downloadJpeg") {
        element.textContent = this.locale.text("downloadJpeg");
      } else if (key === "downloadWebp") {
        element.textContent = this.locale.text("downloadWebp");
      } else if (key === "raw") {
        element.textContent = this.locale.text("raw");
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
          await QrClipboard.write(text);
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

  // ---------------- Rendering helpers ----------------
  renderQR(containerId, options)
  {
    if (!this.hasVendor()) return null;
    const container = this.el(containerId);
    if (!container) return null;

    try {
      container.innerHTML = "";
      const qr = new window.QRCodeStyling(options);
      qr.append(container);
      this.instances[containerId] = qr;
      return qr;
    } catch (error) {
      console.error("[QR Code Styling]", error);
      return null;
    }
  }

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
      builder: "builder-status",
      preview: "pratinjau-status",
      export: "ekspor-status",
      api: "api-status",
      theme: "tema-status",
    };
    const node = this.el(map[section]);
    if (!node) return;
    const params = this.resolveParams(state.params);
    node.textContent = this.locale.format(state.key, params);
    node.classList.toggle("is-error", Boolean(state.error));
  }

  renderStatuses()
  {
    ["builder", "preview", "export", "api", "theme"].forEach((section) => this.renderStatus(section));
    this.renderShapeStatus();
    this.renderColorStatus();
    this.renderLogoStatus();
    this.renderOptionsStatus();
  }

  // ---------------- Original containers ----------------
  renderStaticContainers()
  {
    if (this.staticRendered || !this.hasVendor()) return;

    this.renderQR("qr-code-container", {
      width: 300,
      height: 300,
      data: "https://ui.eaz-zy.site/",
      image: "/assets/images/logo-512.png",
      dotsOptions: {
        color: "#4268FF",
        type: "rounded",
      },
      backgroundOptions: {
        color: "#ffffff",
      },
      imageOptions: {
        crossOrigin: "anonymous",
        margin: 10,
      },
      cornersSquareOptions: {
        color: "#000000",
        type: "extra-rounded",
      },
      cornersDotOptions: {
        color: "#000000",
        type: "square",
      },
    });

    this.renderQR("qr-code-container-live", {
      width: 300,
      height: 300,
      data: "https://eaz-zy.site/",
      image: "/assets/images/logo-512.png",
      dotsOptions: {
        gradient: {
          type: "linear",
          rotation: 0,
          colorStops: [
            { offset: 0, color: "#1A73E8" },
            { offset: 1, color: "#8A2BE2" },
          ],
        },
        type: "dots",
      },
      backgroundOptions: {
        color: "#FFFFFF",
      },
      imageOptions: {
        crossOrigin: "anonymous",
        margin: 15,
      },
      cornersSquareOptions: {
        gradient: {
          type: "linear",
          rotation: 0,
          colorStops: [
            { offset: 0, color: "#1A73E8" },
            { offset: 1, color: "#8A2BE2" },
          ],
        },
        type: "extra-rounded",
      },
      cornersDotOptions: {
        gradient: {
          type: "linear",
          rotation: 0,
          colorStops: [
            { offset: 0, color: "#1A73E8" },
            { offset: 1, color: "#8A2BE2" },
          ],
        },
        type: "dot",
      },
    });

    this.staticRendered = true;
  }

  // ---------------- Builder ----------------
  getBuilderOptions()
  {
    const s = this.builderState;
    const options = {
      width: s.size,
      height: s.size,
      data: s.data.trim() || QR_DEFAULT_BUILDER.data,
      dotsOptions: {
        color: s.dotColor,
        type: s.dotType,
      },
      backgroundOptions: {
        color: s.bgColor,
      },
      cornersSquareOptions: {
        color: s.cornerColor,
        type: s.cornerType,
      },
      cornersDotOptions: {
        color: s.cornerColor,
        type: s.cornerDotType,
      },
    };

    if (s.logo) {
      options.image = "/assets/images/logo-512.png";
      options.imageOptions = {
        crossOrigin: "anonymous",
        imageSize: 0.4,
        margin: 10,
        hideBackgroundDots: true,
      };
    }

    return options;
  }

  renderBuilder()
  {
    const s = this.builderState;
    const sizeValue = this.el("builder-size-value");
    if (sizeValue) sizeValue.textContent = String(s.size);

    const options = this.getBuilderOptions();
    this.renderQR("builder-preview", options);
    this.renderQR("ekspor-preview", options);
    this.renderQR("tema-preview-qr", this.getThemeQrOptions());

    const code = this.el("builder-code");
    if (code) {
      code.textContent =
        "const qrCode = new QRCodeStyling(" +
        JSON.stringify(options, null, 2) +
        ');\nqrCode.append(document.getElementById("qr-code-container"));';
    }

    if (!s.data.trim()) {
      this.setStatus("builder", "builderEmpty", {}, true);
    } else if (this.statusState.builder.key === "builderEmpty") {
      this.setStatus("builder", "builderUpdated");
    }
  }

  resetBuilder()
  {
    const d = QR_DEFAULT_BUILDER;
    this.builderState = { ...d };
    const setVal = (id, value) => {
      const node = this.el(id);
      if (node) {
        if (node.type === "checkbox") node.checked = Boolean(value);
        else node.value = String(value);
      }
    };
    setVal("builder-data", d.data);
    setVal("builder-size", d.size);
    setVal("builder-dot-type", d.dotType);
    setVal("builder-corner-type", d.cornerType);
    setVal("builder-corner-dot-type", d.cornerDotType);
    setVal("builder-dot-color", d.dotColor);
    setVal("builder-corner-color", d.cornerColor);
    setVal("builder-bg-color", d.bgColor);
    setVal("builder-logo", d.logo);
    this.renderBuilder();
    this.setStatus("builder", "builderResetDone");
  }

  // ---------------- Preview ----------------
  copyPreviewData()
  {
    QrClipboard.write("https://eaz-zy.site/")
      .then(() => {
        this.setStatus("preview", "previewCopied");
        this.toast.show(this.locale.text("previewCopied"), "success");
      })
      .catch(() => {
        this.toast.show(this.locale.text("copyError"), "error");
      });
  }

  // ---------------- Shape ----------------
  renderShape()
  {
    const s = this.shapeState;
    const options = {
      width: 260,
      height: 260,
      data: "https://ui.eaz-zy.site/qr-code-styling",
      image: "/assets/images/logo-512.png",
      dotsOptions: { type: s.dot, color: "#4268ff" },
      backgroundOptions: { color: "#ffffff" },
      cornersSquareOptions: {
        type: s.corner,
        color: "#0f172a",
      },
      cornersDotOptions: {
        type: s.corner === "dot" ? "dot" : "square",
        color: "#0f172a",
      },
      imageOptions: {
        crossOrigin: "anonymous",
        imageSize: 0.35,
        margin: 8,
        hideBackgroundDots: true,
      },
    };
    this.renderQR("bentuk-preview", options);
    this.renderShapeStatus();
  }

  renderShapeStatus()
  {
    const node = this.el("bentuk-status");
    if (!node) return;
    node.textContent = this.locale.format("shapeStatus", {
      dot: this.locale.text(QR_DOT_KEYS[this.shapeState.dot] || "dotRounded"),
      corner: this.locale.text(QR_CORNER_KEYS[this.shapeState.corner] || "cornerExtraRounded"),
    });
  }

  // ---------------- Color ----------------
  getColorOptions()
  {
    const c = this.colorState;
    const dots = { type: "rounded" };
    if (c.gradient) {
      dots.gradient = {
        type: c.type,
        rotation: 0,
        colorStops: [
          { offset: 0, color: c.a },
          { offset: 1, color: c.b },
        ],
      };
    } else {
      dots.color = c.a;
    }

    const cornerColor = c.gradient ? c.b : c.a;
    return {
      width: 260,
      height: 260,
      data: "https://ui.eaz-zy.site/qr-code-styling",
      dotsOptions: dots,
      backgroundOptions: { color: "#ffffff" },
      cornersSquareOptions: { type: "extra-rounded", color: cornerColor },
      cornersDotOptions: { type: "square", color: cornerColor },
    };
  }

  renderColor()
  {
    this.renderQR("warna-preview", this.getColorOptions());
    this.renderColorStatus();
  }

  renderColorStatus()
  {
    const node = this.el("warna-status");
    if (!node) return;
    if (this.colorState.custom) {
      node.textContent = this.locale.text("colorCustom");
    } else {
      const preset = QR_COLOR_PRESETS[this.colorState.preset] || QR_COLOR_PRESETS.blue;
      node.textContent = this.locale.format("paletteApplied", {
        name: this.locale.text(preset.key),
      });
    }
  }

  applyColorPreset(name)
  {
    const preset = QR_COLOR_PRESETS[name];
    if (!preset) return;
    this.colorState.preset = name;
    this.colorState.custom = false;
    this.colorState.a = preset.a;
    this.colorState.b = preset.b;
    const colorA = this.el("warna-color-a");
    if (colorA) colorA.value = preset.a;
    const colorB = this.el("warna-color-b");
    if (colorB) colorB.value = preset.b;
    this.root.querySelectorAll("[data-qr-preset]").forEach((button) => {
      button.classList.toggle("is-active", button.dataset.qrPreset === name);
    });
    this.renderColor();
  }

  // ---------------- Logo ----------------
  renderLogo()
  {
    const s = this.logoState;
    const sizeValue = this.el("logo-size-value");
    if (sizeValue) sizeValue.textContent = String(parseFloat(s.size));
    const marginValue = this.el("logo-margin-value");
    if (marginValue) marginValue.textContent = String(s.margin);

    const options = {
      width: 260,
      height: 260,
      data: "https://ui.eaz-zy.site/qr-code-styling",
      dotsOptions: { type: "rounded", color: "#4268ff" },
      backgroundOptions: { color: "#ffffff" },
      cornersSquareOptions: { type: "extra-rounded", color: "#0f172a" },
      cornersDotOptions: { type: "square", color: "#0f172a" },
      qrOptions: { errorCorrectionLevel: "H" },
    };
    if (s.enabled) {
      options.image = "/assets/images/logo-512.png";
      options.imageOptions = {
        crossOrigin: "anonymous",
        imageSize: s.size,
        margin: s.margin,
        hideBackgroundDots: s.hideDots,
      };
    }

    this.renderQR("logo-preview", options);
    this.renderLogoStatus();
  }

  renderLogoStatus()
  {
    const node = this.el("logo-status");
    if (!node) return;
    const s = this.logoState;
    if (!s.enabled) {
      node.textContent = this.locale.text("logoHidden");
    } else {
      node.textContent = this.locale.format("logoShown", {
        size: String(parseFloat(s.size)),
        margin: s.margin,
      });
    }
  }

  // ---------------- Options ----------------
  renderOptions()
  {
    const s = this.optionsState;
    const marginValue = this.el("opsi-margin-value");
    if (marginValue) marginValue.textContent = String(s.margin);

    this.renderQR("opsi-preview", {
      width: 260,
      height: 260,
      data: "https://ui.eaz-zy.site/qr-code-styling",
      type: s.type,
      shape: s.shape,
      margin: s.margin,
      qrOptions: { errorCorrectionLevel: s.ecc },
      dotsOptions: { type: "rounded", color: "#4268ff" },
      backgroundOptions: { color: "#ffffff" },
      cornersSquareOptions: { type: "extra-rounded", color: "#0f172a" },
      cornersDotOptions: { type: "square", color: "#0f172a" },
    });
    this.renderOptionsStatus();
  }

  renderOptionsStatus()
  {
    const node = this.el("opsi-status");
    if (!node) return;
    const s = this.optionsState;
    node.textContent = this.locale.format("optionsStatus", {
      ecc: s.ecc,
      shape: this.locale.text(s.shape === "circle" ? "shapeCircle" : "shapeSquare"),
      margin: s.margin,
    });
  }

  // ---------------- Export ----------------
  renderExport()
  {
    this.renderQR("ekspor-preview", this.getBuilderOptions());
    if (this.exportState.rawInfo) {
      const info = this.exportState.rawInfo;
      this.setStatus("export", "exportRawInfo", {
        format: info.format,
        size: info.size,
      });
    }
  }

  async downloadQr(format)
  {
    const qr = this.instances["ekspor-preview"];
    if (!qr) {
      this.toast.show(this.locale.text("vendorMissing"), "error");
      return;
    }
    try {
      await qr.download({ name: "qr-code-eazzy", extension: format });
      this.setStatus("export", "exportStarted", { format: format.toUpperCase() });
      this.toast.show(
        this.locale.format("exportStarted", { format: format.toUpperCase() }),
        "success"
      );
    } catch (error) {
      this.setStatus("export", "exportFailed", {}, true);
      this.toast.show(this.locale.text("exportFailed"), "error");
    }
  }

  async checkRawData()
  {
    const qr = this.instances["ekspor-preview"];
    if (!qr) {
      this.toast.show(this.locale.text("vendorMissing"), "error");
      return;
    }
    this.exportState.rawInfo = null;
    this.setStatus("export", "exportRawRunning");
    try {
      const blob = await qr.getRawData("png");
      const size = (blob.size / 1024).toFixed(1);
      this.exportState.rawInfo = { format: "PNG", size };
      this.setStatus("export", "exportRawInfo", { format: "PNG", size });
    } catch (error) {
      this.setStatus("export", "exportRawFailed", {}, true);
    }
  }

  // ---------------- API ----------------
  renderApi()
  {
    const mode = this.apiState.mode;
    const options = {
      width: 260,
      height: 260,
      data: "https://ui.eaz-zy.site/",
      dotsOptions: { color: "#4268ff", type: "rounded" },
      backgroundOptions: { color: "#ffffff" },
      cornersSquareOptions: { type: "extra-rounded", color: "#0f172a" },
      cornersDotOptions: { type: "square", color: "#0f172a" },
      shape: "square",
    };

    if (mode === "data") {
      options.data = "https://ui.eaz-zy.site/qr-code-styling";
    } else if (mode === "color") {
      options.dotsOptions = { color: "#e11d48", type: "extra-rounded" };
    } else if (mode === "shape") {
      options.shape = "circle";
    }

    this.renderQR("api-preview", options);
  }

  // ---------------- Theme ----------------
  getThemeQrOptions()
  {
    const color = QR_PALETTE_COLORS[this.themePalette] || QR_PALETTE_COLORS.indigo;
    return {
      width: 140,
      height: 140,
      data: "https://eaz-zy.site/",
      dotsOptions: { color, type: "rounded" },
      backgroundOptions: { color: "#ffffff" },
      cornersSquareOptions: { color, type: "extra-rounded" },
      cornersDotOptions: { color, type: "square" },
      margin: 2,
    };
  }

  renderTheme()
  {
    this.root.setAttribute("data-palette", this.themePalette);
    const name = this.locale.text(QR_PALETTE_KEYS[this.themePalette] || "paletteIndigo");
    this.setText("tema-palette-active", name);
    this.setText("tema-preview-title", this.locale.format("themePreviewTitle", { name }));
    this.renderQR("tema-preview-qr", this.getThemeQrOptions());
  }

  applyPalette(announce = true)
  {
    this.renderTheme();
    if (announce) {
      this.setStatus("theme", "paletteApplied", {
        name: { key: QR_PALETTE_KEYS[this.themePalette] || "paletteIndigo" },
      });
    }
  }

  updateThemeSiteStatus()
  {
    const isDark = document.documentElement.getAttribute("data-theme") === "dark"
      || document.documentElement.classList.contains("dark");
    this.setStatus("theme", "themeSiteLabel", {
      theme: { key: isDark ? "dark" : "light" },
    });
  }

  // ---------------- Render all ----------------
  renderAll()
  {
    this.renderStaticContainers();
    this.renderBuilder();
    this.renderShape();
    this.renderColor();
    this.renderLogo();
    this.renderOptions();
    this.renderExport();
    this.renderApi();
    this.renderTheme();
    this.updateThemeSiteStatus();
  }

  // ---------------- Controls ----------------
  bindControls()
  {
    const on = (id, event, handler) => {
      const node = this.el(id);
      if (node) node.addEventListener(event, handler);
    };

    on("builder-data", "input", () => {
      this.builderState.data = this.el("builder-data").value;
      this.renderBuilder();
    });
    on("builder-size", "input", () => {
      this.builderState.size = Number(this.el("builder-size").value) || 300;
      this.renderBuilder();
      this.setStatus("builder", "builderUpdated");
    });
    on("builder-dot-type", "change", () => {
      this.builderState.dotType = this.el("builder-dot-type").value;
      this.renderBuilder();
      this.setStatus("builder", "builderUpdated");
    });
    on("builder-corner-type", "change", () => {
      this.builderState.cornerType = this.el("builder-corner-type").value;
      this.renderBuilder();
      this.setStatus("builder", "builderUpdated");
    });
    on("builder-corner-dot-type", "change", () => {
      this.builderState.cornerDotType = this.el("builder-corner-dot-type").value;
      this.renderBuilder();
      this.setStatus("builder", "builderUpdated");
    });
    on("builder-dot-color", "input", () => {
      this.builderState.dotColor = this.el("builder-dot-color").value;
      this.renderBuilder();
      this.setStatus("builder", "builderUpdated");
    });
    on("builder-corner-color", "input", () => {
      this.builderState.cornerColor = this.el("builder-corner-color").value;
      this.renderBuilder();
      this.setStatus("builder", "builderUpdated");
    });
    on("builder-bg-color", "input", () => {
      this.builderState.bgColor = this.el("builder-bg-color").value;
      this.renderBuilder();
      this.setStatus("builder", "builderUpdated");
    });
    on("builder-logo", "change", () => {
      this.builderState.logo = this.el("builder-logo").checked;
      this.renderBuilder();
      this.setStatus("builder", "builderUpdated");
    });
    on("builder-reset", "click", () => this.resetBuilder());

    on("pratinjau-copy", "click", () => this.copyPreviewData());

    this.root.querySelectorAll("[data-qr-dot]").forEach((button) => {
      button.addEventListener("click", () => {
        this.shapeState.dot = button.dataset.qrDot;
        this.root.querySelectorAll("[data-qr-dot]").forEach((item) => {
          item.classList.toggle("is-active", item === button);
        });
        this.renderShape();
      });
    });
    this.root.querySelectorAll("[data-qr-corner]").forEach((button) => {
      button.addEventListener("click", () => {
        this.shapeState.corner = button.dataset.qrCorner;
        this.root.querySelectorAll("[data-qr-corner]").forEach((item) => {
          item.classList.toggle("is-active", item === button);
        });
        this.renderShape();
      });
    });

    this.root.querySelectorAll("[data-qr-preset]").forEach((button) => {
      button.addEventListener("click", () => this.applyColorPreset(button.dataset.qrPreset));
    });
    on("warna-color-a", "input", () => {
      this.colorState.a = this.el("warna-color-a").value;
      this.colorState.custom = true;
      this.root.querySelectorAll("[data-qr-preset]").forEach((item) => item.classList.remove("is-active"));
      this.renderColor();
    });
    on("warna-color-b", "input", () => {
      this.colorState.b = this.el("warna-color-b").value;
      this.colorState.custom = true;
      this.root.querySelectorAll("[data-qr-preset]").forEach((item) => item.classList.remove("is-active"));
      this.renderColor();
    });
    on("warna-type", "change", () => {
      this.colorState.type = this.el("warna-type").value;
      this.colorState.custom = true;
      this.root.querySelectorAll("[data-qr-preset]").forEach((item) => item.classList.remove("is-active"));
      this.renderColor();
    });
    on("warna-gradient", "change", () => {
      this.colorState.gradient = this.el("warna-gradient").checked;
      this.colorState.custom = true;
      this.root.querySelectorAll("[data-qr-preset]").forEach((item) => item.classList.remove("is-active"));
      this.renderColor();
    });

    on("logo-enabled", "change", () => {
      this.logoState.enabled = this.el("logo-enabled").checked;
      this.renderLogo();
    });
    on("logo-size", "input", () => {
      this.logoState.size = Number(this.el("logo-size").value) || 0.4;
      this.renderLogo();
    });
    on("logo-margin", "input", () => {
      this.logoState.margin = Number(this.el("logo-margin").value) || 0;
      this.renderLogo();
    });
    on("logo-hide-dots", "change", () => {
      this.logoState.hideDots = this.el("logo-hide-dots").checked;
      this.renderLogo();
    });

    on("opsi-ecc", "change", () => {
      this.optionsState.ecc = this.el("opsi-ecc").value;
      this.renderOptions();
    });
    on("opsi-shape", "change", () => {
      this.optionsState.shape = this.el("opsi-shape").value;
      this.renderOptions();
    });
    on("opsi-margin", "input", () => {
      this.optionsState.margin = Number(this.el("opsi-margin").value) || 0;
      this.renderOptions();
    });
    on("opsi-type", "change", () => {
      this.optionsState.type = this.el("opsi-type").value;
      this.renderOptions();
    });

    this.root.querySelectorAll("[data-qr-download]").forEach((button) => {
      button.addEventListener("click", () => this.downloadQr(button.dataset.qrDownload));
    });
    on("ekspor-raw", "click", () => this.checkRawData());

    this.root.querySelectorAll("[data-qr-api]").forEach((button) => {
      button.addEventListener("click", () => {
        const op = button.dataset.qrApi;
        if (op === "update-data") {
          this.apiState.mode = "data";
          this.setStatus("api", "apiUpdateData");
        } else if (op === "update-color") {
          this.apiState.mode = "color";
          this.setStatus("api", "apiUpdateColor");
        } else if (op === "update-shape") {
          this.apiState.mode = "shape";
          this.setStatus("api", "apiUpdateShape");
        }
        this.renderApi();
      });
    });
    on("api-reset", "click", () => {
      this.apiState.mode = "initial";
      this.renderApi();
      this.setStatus("api", "apiResetDone");
    });

    on("tema-palette", "change", () => {
      const select = this.el("tema-palette");
      this.themePalette = select ? select.value : "indigo";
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
  }
}

if (document.readyState === "loading") {
  document.addEventListener("DOMContentLoaded", () => {
    const controller = new QrCodeStylingController();
    window.qrCodeStylingController = controller;
    controller.init();
  });
} else {
  const controller = new QrCodeStylingController();
  window.qrCodeStylingController = controller;
  controller.init();
}
