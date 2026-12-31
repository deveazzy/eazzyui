/*
 * @author    [EazZy Studio]
 * @copyright Copyright (c) [2025] [EazZy Studio]
 * @license   https://opensource.org/licenses/MIT MIT License
 */

const MASONRY_TEXT = {
  id: {
    copyLabel: "Salin",
    copied: "Tersalin!",
    copyFailed: "Gagal",
    copyCodeAria: "Salin kode",
    copyAssetsAria: "Salin contoh pemanggilan aset",
    codeCopied: "Kode disalin ke clipboard.",
    copyError: "Gagal menyalin kode.",
    tocAria: "Daftar isi Masonry",
    demoReady: "Grid siap: {count} item tersusun dalam {columns} kolom.",
    demoRelayout: "Grid disusun ulang dengan {columns} kolom dan gutter {gutter} px.",
    demoUpdated: "Pengaturan diperbarui: {columns} kolom, gutter {gutter} px.",
    demoReset: "Demo diatur ulang ke pengaturan awal.",
    libraryMissing: "Masonry belum termuat. Muat ulang halaman untuk mencoba demo.",
    configSummary: "Konfigurasi: {columns} kolom, gutter {gutter} px, transisi {transition}, tinggi {heights}.",
    heightsVaried: "bervariasi",
    heightsUniform: "seragam",
    codeComment: "// Kolom: {columns}, tinggi item: {heights}",
  },
  en: {
    copyLabel: "Copy",
    copied: "Copied!",
    copyFailed: "Failed",
    copyCodeAria: "Copy code",
    copyAssetsAria: "Copy asset loading example",
    codeCopied: "Code copied to clipboard.",
    copyError: "Failed to copy code.",
    tocAria: "Masonry table of contents",
    demoReady: "Grid ready: {count} items arranged in {columns} columns.",
    demoRelayout: "Grid relaid out with {columns} columns and {gutter} px gutter.",
    demoUpdated: "Settings updated: {columns} columns, {gutter} px gutter.",
    demoReset: "Demo reset to its initial settings.",
    libraryMissing: "Masonry has not loaded. Reload the page to try the demo.",
    configSummary: "Configuration: {columns} columns, {gutter} px gutter, {transition} transition, {heights} heights.",
    heightsVaried: "varied",
    heightsUniform: "uniform",
    codeComment: "// Columns: {columns}, item heights: {heights}",
  },
};

const MASONRY_DEFAULT_STATE = {
  columns: "3",
  gutter: "10",
  transition: "0.4s",
  heights: "varied",
  status: "ready",
};

const MASONRY_OPTIONS = {
  columns: ["2", "3", "4"],
  gutter: ["0", "10", "20"],
  transition: ["0.2s", "0.4s", "0s"],
  heights: ["varied", "uniform"],
};

class MasonryLocale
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
    const pack = MASONRY_TEXT[this.lang] || MASONRY_TEXT.id;
    if (Object.prototype.hasOwnProperty.call(pack, key)) return pack[key];
    return MASONRY_TEXT.id[key] || key;
  }

  format(key, params = {})
  {
    return String(this.text(key)).replace(/\{(\w+)\}/g, (match, name) => {
      return Object.prototype.hasOwnProperty.call(params, name) ? String(params[name]) : match;
    });
  }
}

class MasonryToast
{
  constructor(element, locale)
  {
    this.element = element;
    this.locale = locale;
    this.timer = null;
    this.currentKey = "codeCopied";
    this.currentParams = {};
  }

  init()
  {
    if (!this.element) return;
    this.refresh();
  }

  show(key, params = {}, duration = 2200)
  {
    if (!this.element) return;
    this.currentKey = key;
    this.currentParams = params;
    this.refresh();
    this.element.classList.add("is-visible");
    window.clearTimeout(this.timer);
    this.timer = window.setTimeout(() => {
      this.element.classList.remove("is-visible");
    }, duration);
  }

  refresh()
  {
    if (!this.element) return;
    this.element.textContent = this.locale.format(this.currentKey, this.currentParams);
  }
}

class MasonryClipboard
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

class MasonryTocSpy
{
  constructor()
  {
    this.links = [];
    this.sectionMap = new Map();
  }

  init()
  {
    this.links = Array.from(document.querySelectorAll(".ez-ms-toc-link")).filter((link) => {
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

class MasonryController
{
  constructor()
  {
    this.root = document.querySelector(".ez-masonry");
    this.locale = new MasonryLocale();
    this.toast = null;
    this.tocSpy = null;
    this.copyButtons = [];
    this.state = { ...MASONRY_DEFAULT_STATE };
    this.instance = null;
    this.ready = false;
    this.libraryReady = false;
    this.retryCount = 0;
    this.maxRetries = 80;
  }

  init()
  {
    if (!this.root) return;

    this.toast = new MasonryToast(this.el("masonry-copy-notification"), this.locale);
    this.toast.init();
    this.tocSpy = new MasonryTocSpy();
    this.tocSpy.init();
    this.copyButtons = Array.from(document.querySelectorAll(".ez-ms-copy-btn"));

    this.readControlsState();
    this.bindGlobalEvents();
    this.bindCopyButtons();
    this.bindDemoControls();
    this.updateDynamicLabels();
    this.refreshCopyButtonLabels();
    this.applyVisualState();
    this.renderConfig();
    this.renderStatus();
    this.ready = true;
    this.waitForLibrary();
  }

  el(id)
  {
    return document.getElementById(id);
  }

  library()
  {
    return window.Masonry || null;
  }

  readControlsState()
  {
    Object.keys(MASONRY_OPTIONS).forEach((key) => {
      const control = this.el(`masonry-${key}`);
      if (control && MASONRY_OPTIONS[key].includes(control.value)) {
        this.state[key] = control.value;
      }
    });
  }

  syncControlsFromState()
  {
    Object.keys(MASONRY_OPTIONS).forEach((key) => {
      const control = this.el(`masonry-${key}`);
      if (control) control.value = this.state[key];
    });
  }

  itemCount()
  {
    return document.querySelectorAll("#my-masonry-grid .grid-item").length;
  }

  buildOptions()
  {
    return {
      itemSelector: ".grid-item",
      columnWidth: ".grid-sizer",
      percentPosition: true,
      gutter: Number(this.state.gutter),
      transitionDuration: this.state.transition,
    };
  }

  applyVisualState()
  {
    const grid = this.el("my-masonry-grid");
    if (!grid) return;
    grid.setAttribute("data-columns", this.state.columns);
    grid.style.setProperty("--ez-ms-gutter", `${this.state.gutter}px`);
    grid.classList.toggle("is-uniform", this.state.heights === "uniform");
  }

  waitForLibrary(attempt = 0)
  {
    this.retryCount = attempt;
    if (!this.library()) {
      if (attempt < this.maxRetries) {
        window.setTimeout(() => this.waitForLibrary(attempt + 1), 50);
        return;
      }
      this.state.status = "missing";
      this.renderStatus();
      return;
    }
    this.syncLibrary();
  }

  ensureInstance()
  {
    const lib = this.library();
    const grid = this.el("my-masonry-grid");
    if (!lib || !grid) return null;

    if (!this.instance) {
      this.instance = new lib(grid, this.buildOptions());
    } else {
      this.instance.option(this.buildOptions());
    }

    return this.instance;
  }

  syncLibrary()
  {
    const instance = this.ensureInstance();
    if (!instance) return false;
    this.libraryReady = true;
    if (this.state.status === "missing") {
      this.state.status = "ready";
      this.renderStatus();
    }
    instance.layout();
    return true;
  }

  heightsLabel()
  {
    return this.locale.text(this.state.heights === "uniform" ? "heightsUniform" : "heightsVaried");
  }

  transitionLabel()
  {
    const labels = this.locale.lang === "en"
      ? { "0.2s": "0.2 s", "0.4s": "0.4 s", "0s": "0 s" }
      : { "0.2s": "0,2 dtk", "0.4s": "0,4 dtk", "0s": "0 dtk" };
    return labels[this.state.transition] || this.state.transition;
  }

  buildSnippet()
  {
    const comment = this.locale.format("codeComment", {
      columns: this.state.columns,
      heights: this.heightsLabel(),
    });
    return [
      comment,
      "const grid = document.querySelector('#my-masonry-grid');",
      "const msnry = new Masonry(grid, {",
      "  itemSelector: '.grid-item',",
      "  columnWidth: '.grid-sizer',",
      "  percentPosition: true,",
      `  gutter: ${this.state.gutter},`,
      `  transitionDuration: '${this.state.transition}'`,
      "});",
      "msnry.layout();",
    ].join("\n");
  }

  summaryText()
  {
    return this.locale.format("configSummary", {
      columns: this.state.columns,
      gutter: this.state.gutter,
      transition: this.transitionLabel(),
      heights: this.heightsLabel(),
    });
  }

  renderConfig()
  {
    const code = this.el("masonry-live-code");
    if (code) code.textContent = this.buildSnippet();
    const summary = this.el("masonry-config-summary");
    if (summary) summary.textContent = this.summaryText();
  }

  renderStatus()
  {
    const status = this.el("masonry-status");
    if (!status) return;

    const keyByStatus = {
      ready: "demoReady",
      relayout: "demoRelayout",
      updated: "demoUpdated",
      reset: "demoReset",
      missing: "libraryMissing",
    };
    const key = keyByStatus[this.state.status] || "demoReady";
    status.textContent = this.locale.format(key, {
      columns: this.state.columns,
      gutter: this.state.gutter,
      count: this.itemCount(),
    });
    status.classList.toggle("is-ready", this.state.status === "ready");
    status.classList.toggle("is-updated", this.state.status === "updated");
    status.classList.toggle("is-missing", this.state.status === "missing");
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
      if (this.toast) this.toast.refresh();
      this.renderConfig();
      this.renderStatus();
    });

    window.addEventListener("load", () => {
      if (this.libraryReady) {
        this.applyVisualState();
        this.syncLibrary();
      }
    });
  }

  updateDynamicLabels()
  {
    const toc = document.querySelector(".ez-ms-toc");
    if (toc) toc.setAttribute("aria-label", this.locale.text("tocAria"));
  }

  refreshCopyButtonLabels()
  {
    this.copyButtons.forEach((button) => {
      button.classList.remove("is-copied");
      const label = button.querySelector("[data-copy-label]");
      if (label) label.textContent = this.locale.text("copyLabel");
      const ariaKey = button.getAttribute("data-copy-target") === "code-head-assets" ? "copyAssetsAria" : "copyCodeAria";
      button.setAttribute("aria-label", this.locale.text(ariaKey));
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
          await MasonryClipboard.write(text);
          button.classList.add("is-copied");
          if (label) label.textContent = this.locale.text("copied");
          this.toast.show("codeCopied");
        } catch (error) {
          if (label) label.textContent = this.locale.text("copyFailed");
          this.toast.show("copyError");
        }

        window.clearTimeout(button._resetTimer);
        button._resetTimer = window.setTimeout(() => {
          button.classList.remove("is-copied");
          if (label) label.textContent = this.locale.text("copyLabel");
        }, 1800);
      });
    });
  }

  bindDemoControls()
  {
    const layoutButton = this.el("masonry-layout-btn");
    if (layoutButton) layoutButton.addEventListener("click", () => this.relayoutDemo());

    const resetButton = this.el("masonry-reset-btn");
    if (resetButton) resetButton.addEventListener("click", () => this.resetDemo());

    Object.keys(MASONRY_OPTIONS).forEach((key) => {
      const control = this.el(`masonry-${key}`);
      if (!control) return;
      control.addEventListener("change", () => this.handleConfigChange());
    });
  }

  relayoutDemo()
  {
    this.readControlsState();
    this.applyVisualState();
    this.syncLibrary();
    this.state.status = "relayout";
    this.renderConfig();
    this.renderStatus();
  }

  resetDemo()
  {
    this.state = { ...MASONRY_DEFAULT_STATE, status: "reset" };
    this.syncControlsFromState();
    this.applyVisualState();
    this.syncLibrary();
    this.renderConfig();
    this.renderStatus();
  }

  handleConfigChange()
  {
    this.readControlsState();
    this.applyVisualState();
    this.syncLibrary();
    this.state.status = "updated";
    this.renderConfig();
    this.renderStatus();
  }
}

function initMasonryPage()
{
  if (window.masonryController) return;
  const controller = new MasonryController();
  window.masonryController = controller;
  controller.init();
}

if (document.readyState === "loading") {
  document.addEventListener("DOMContentLoaded", initMasonryPage);
} else {
  initMasonryPage();
}
