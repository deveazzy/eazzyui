/*
 * @author    [EazZy Studio]
 * @copyright Copyright (c) [2025] [EazZy Studio]
 * @license   https://opensource.org/licenses/MIT MIT License
 */

const TAILWIND_TEXT = {
  id: {
    copyLabel: "Salin",
    copied: "Tersalin!",
    copyFailed: "Gagal",
    copyCodeAria: "Salin kode",
    codeCopied: "Kode disalin ke clipboard.",
    copyError: "Gagal menyalin kode.",
    tocAria: "Daftar isi Tailwind CSS",
    setupCdn: "Mode prototipe: Play CDN hanya untuk pengembangan, bukan produksi.",
    setupReady: "Setup siap: build statis, minify {minify}, cache-busting {versioning}.",
    stateOn: "aktif",
    stateOff: "nonaktif",
    hintBroad: "Glob terlalu luas memperlambat build dan memperbesar CSS.",
    hintNarrow: "Pemindaian sempit hanya menghasilkan utilitas yang benar-benar dipakai.",
  },
  en: {
    copyLabel: "Copy",
    copied: "Copied!",
    copyFailed: "Failed",
    copyCodeAria: "Copy code",
    codeCopied: "Code copied to clipboard.",
    copyError: "Failed to copy code.",
    tocAria: "Tailwind CSS table of contents",
    setupCdn: "Prototype mode: Play CDN is for development only, not production.",
    setupReady: "Setup ready: static build, minify {minify}, cache-busting {versioning}.",
    stateOn: "enabled",
    stateOff: "disabled",
    hintBroad: "A broad glob slows builds and bloats CSS.",
    hintNarrow: "Narrow scanning only emits utilities you actually use.",
  },
};

const TAILWIND_DEFAULT_SETUP = {
  scope: "page",
  mode: "static",
  minify: true,
  versioning: true,
};

const TAILWIND_SOURCES = {
  page: [
    '@source "../pages/content/basic-page/tailwind-css.php";',
    '@source "../js/basic-js/tailwind-css.js";',
  ],
  components: [
    '@source "../pages/content/basic-page/tailwind-css.php";',
    '@source "../js/basic-js/tailwind-css.js";',
    '@source "../pages/content/basic-page/partials/HeadAssetsGuide.php";',
  ],
  project: ['@source "../**/*.{html,js,php}";'],
};

class TailwindLocale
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
    const pack = TAILWIND_TEXT[this.lang] || TAILWIND_TEXT.id;
    if (Object.prototype.hasOwnProperty.call(pack, key)) return pack[key];
    return TAILWIND_TEXT.id[key] || key;
  }

  format(key, params = {})
  {
    return String(this.text(key)).replace(/\{(\w+)\}/g, (match, name) => {
      return Object.prototype.hasOwnProperty.call(params, name) ? String(params[name]) : match;
    });
  }
}

class TailwindToast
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
    this.region.className = "ez-tw-page-toast-region";
    this.region.setAttribute("aria-live", "polite");
    this.root.appendChild(this.region);
  }

  show(message, type = "info")
  {
    if (!this.region) return;
    const toast = document.createElement("p");
    toast.className = "ez-tw-page-toast";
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

class TailwindClipboard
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

class TailwindTocSpy
{
  constructor()
  {
    this.links = [];
    this.sectionMap = new Map();
  }

  init()
  {
    this.links = Array.from(document.querySelectorAll(".ez-tw-toc-link")).filter((link) => {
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

class TailwindController
{
  constructor()
  {
    this.root = document.querySelector(".ez-tailwind");
    this.locale = new TailwindLocale();
    this.toast = null;
    this.tocSpy = null;
    this.ready = false;
    this.copyButtons = [];
    this.state = {
      setup: { ...TAILWIND_DEFAULT_SETUP },
    };
  }

  init()
  {
    if (!this.root) return;

    this.toast = new TailwindToast(this.root);
    this.toast.init();
    this.tocSpy = new TailwindTocSpy();
    this.tocSpy.init();
    this.copyButtons = Array.from(document.querySelectorAll(".ez-tw-copy-btn"));

    this.readInitialControls();
    this.bindGlobalEvents();
    this.bindCopyButtons();
    this.bindSetupControls();
    this.updateDynamicLabels();
    this.renderSetup();
    this.ready = true;
  }

  el(id)
  {
    return document.getElementById(id);
  }

  readInitialControls()
  {
    const scope = this.el("setup-cakupan");
    if (scope && Object.prototype.hasOwnProperty.call(TAILWIND_SOURCES, scope.value)) {
      this.state.setup.scope = scope.value;
    }
    const mode = this.el("setup-mode");
    if (mode && (mode.value === "static" || mode.value === "cdn")) {
      this.state.setup.mode = mode.value;
    }
    const minify = this.el("setup-minify");
    if (minify) this.state.setup.minify = Boolean(minify.checked);
    const versioning = this.el("setup-versioning");
    if (versioning) this.state.setup.versioning = Boolean(versioning.checked);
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
      this.renderSetup();
    });
  }

  bindSetupControls()
  {
    const scope = this.el("setup-cakupan");
    if (scope) {
      scope.addEventListener("change", () => {
        this.state.setup.scope = Object.prototype.hasOwnProperty.call(TAILWIND_SOURCES, scope.value)
          ? scope.value
          : "page";
        this.renderSetup();
      });
    }

    const mode = this.el("setup-mode");
    if (mode) {
      mode.addEventListener("change", () => {
        this.state.setup.mode = mode.value === "cdn" ? "cdn" : "static";
        this.renderSetup();
      });
    }

    const minify = this.el("setup-minify");
    if (minify) {
      minify.addEventListener("change", () => {
        this.state.setup.minify = Boolean(minify.checked);
        this.renderSetup();
      });
    }

    const versioning = this.el("setup-versioning");
    if (versioning) {
      versioning.addEventListener("change", () => {
        this.state.setup.versioning = Boolean(versioning.checked);
        this.renderSetup();
      });
    }
  }

  updateDynamicLabels()
  {
    const toc = document.querySelector(".ez-tw-toc");
    if (toc) toc.setAttribute("aria-label", this.locale.text("tocAria"));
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
          await TailwindClipboard.write(text);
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

  buildSetupSnippet()
  {
    const { scope, mode, minify, versioning } = this.state.setup;
    if (mode === "cdn") {
      return '<script src="https://cdn.tailwindcss.com"></script>';
    }

    const sources = TAILWIND_SOURCES[scope] || TAILWIND_SOURCES.page;
    const buildFlag = minify ? " --minify" : "";
    const version = versioning ? "?v=<mtime>" : "";
    const lines = [
      '@import "tailwindcss";',
      "",
      ...sources,
      "",
      "npx @tailwindcss/cli -i css-tailwind-css/input.css -o css/ui-tailwind.css" + buildFlag,
      "",
      '<link rel="stylesheet" href="/css/ui-tailwind.css' + version + '">',
    ];
    return lines.join("\n");
  }

  renderSetup()
  {
    const { scope, mode, minify, versioning } = this.state.setup;
    const code = this.el("setup-code");
    if (code) code.textContent = this.buildSetupSnippet();

    const status = this.el("setup-status");
    if (status) {
      if (mode === "cdn") {
        status.textContent = this.locale.text("setupCdn");
        status.classList.add("is-error");
      } else {
        status.textContent = this.locale.format("setupReady", {
          minify: this.locale.text(minify ? "stateOn" : "stateOff"),
          versioning: this.locale.text(versioning ? "stateOn" : "stateOff"),
        });
        status.classList.remove("is-error");
      }
    }

    const hint = this.el("setup-hint");
    if (hint) {
      hint.textContent = this.locale.text(scope === "project" ? "hintBroad" : "hintNarrow");
      hint.classList.toggle("is-error", scope === "project");
    }
  }
}

if (document.readyState === "loading") {
  document.addEventListener("DOMContentLoaded", () => {
    const controller = new TailwindController();
    window.tailwindController = controller;
    controller.init();
  });
} else {
  const controller = new TailwindController();
  window.tailwindController = controller;
  controller.init();
}
