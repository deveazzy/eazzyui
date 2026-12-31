/*
 * @author    [EazZy Studio]
 * @copyright Copyright (c) [2025] [EazZy Studio]
 * @license   https://opensource.org/licenses/MIT MIT License
 */

const NPROGRESS_TEXT = {
  id: {
    copyLabel: "Salin",
    copied: "Tersalin!",
    copyFailed: "Gagal",
    copyCodeAria: "Salin kode",
    copyAssetsAria: "Salin contoh pemanggilan aset",
    codeCopied: "Kode disalin ke clipboard.",
    copyError: "Gagal menyalin kode.",
    tocAria: "Daftar isi NProgress",
    demoReady: "Demo siap: klik Mulai (Start) untuk menjalankan progress bar.",
    demoRunning: "Progress bar berjalan...",
    demoDone: "Progress bar selesai (100%).",
    demoReset: "Demo diatur ulang ke pengaturan awal.",
    configUpdated: "Pengaturan diperbarui.",
    configSummary: "Konfigurasi: minimum {minimum}%, speed {speed} {unit}, trickle {trickle} {unit}, spinner {spinner}.",
    spinnerShown: "tampil",
    spinnerHidden: "tersembunyi",
    unitMs: "md",
  },
  en: {
    copyLabel: "Copy",
    copied: "Copied!",
    copyFailed: "Failed",
    copyCodeAria: "Copy code",
    copyAssetsAria: "Copy asset loading example",
    codeCopied: "Code copied to clipboard.",
    copyError: "Failed to copy code.",
    tocAria: "NProgress table of contents",
    demoReady: "Demo ready: click Start to run the progress bar.",
    demoRunning: "Progress bar is running...",
    demoDone: "Progress bar finished (100%).",
    demoReset: "Demo reset to its initial settings.",
    configUpdated: "Settings updated.",
    configSummary: "Configuration: minimum {minimum}%, speed {speed} {unit}, trickle {trickle} {unit}, spinner {spinner}.",
    spinnerShown: "shown",
    spinnerHidden: "hidden",
    unitMs: "ms",
  },
};

const NPROGRESS_DEFAULT_STATE = {
  speed: "200",
  trickle: "800",
  spinner: "show",
  minimum: "0.08",
  status: "ready",
};

const NPROGRESS_OPTIONS = {
  speed: ["200", "400", "800"],
  trickle: ["400", "800", "1600"],
  spinner: ["show", "hide"],
  minimum: ["0.08", "0.15", "0.3"],
};

class NProgressLocale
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
    const pack = NPROGRESS_TEXT[this.lang] || NPROGRESS_TEXT.id;
    if (Object.prototype.hasOwnProperty.call(pack, key)) return pack[key];
    return NPROGRESS_TEXT.id[key] || key;
  }

  format(key, params = {})
  {
    return String(this.text(key)).replace(/\{(\w+)\}/g, (match, name) => {
      return Object.prototype.hasOwnProperty.call(params, name) ? String(params[name]) : match;
    });
  }
}

class NProgressToast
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

class NProgressClipboard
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

class NProgressTocSpy
{
  constructor()
  {
    this.links = [];
    this.sectionMap = new Map();
  }

  init()
  {
    this.links = Array.from(document.querySelectorAll(".ez-np-toc-link")).filter((link) => {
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

class NProgressController
{
  constructor()
  {
    this.root = document.querySelector(".ez-nprogress");
    this.locale = new NProgressLocale();
    this.toast = null;
    this.tocSpy = null;
    this.copyButtons = [];
    this.state = { ...NPROGRESS_DEFAULT_STATE };
    this.running = false;
    this.pollTimer = null;
    this.ready = false;
  }

  init()
  {
    if (!this.root) return;

    this.toast = new NProgressToast(this.el("nprogress-copy-notification"), this.locale);
    this.toast.init();
    this.tocSpy = new NProgressTocSpy();
    this.tocSpy.init();
    this.copyButtons = Array.from(document.querySelectorAll(".ez-np-copy-btn"));

    this.readControlsState();
    this.bindGlobalEvents();
    this.bindCopyButtons();
    this.bindDemoControls();
    this.updateDynamicLabels();
    this.refreshCopyButtonLabels();
    this.renderConfig();
    this.renderStage(0);
    this.renderStatus();
    this.ready = true;
  }

  el(id)
  {
    return document.getElementById(id);
  }

  library()
  {
    return window.NProgress || null;
  }

  readControlsState()
  {
    Object.keys(NPROGRESS_OPTIONS).forEach((key) => {
      const control = this.el(`nprogress-${key}`);
      if (control && NPROGRESS_OPTIONS[key].includes(control.value)) {
        this.state[key] = control.value;
      }
    });
  }

  syncControlsFromState()
  {
    Object.keys(NPROGRESS_OPTIONS).forEach((key) => {
      const control = this.el(`nprogress-${key}`);
      if (control) control.value = this.state[key];
    });
  }

  applyConfig()
  {
    const np = this.library();
    if (!np) return;
    np.configure({
      minimum: Number(this.state.minimum),
      speed: Number(this.state.speed),
      trickleSpeed: Number(this.state.trickle),
      showSpinner: this.state.spinner === "show",
      // NProgress versi minified hanya menerima selector CSS untuk parent.
      parent: "#nprogress-demo-stage",
    });
  }

  buildSnippet()
  {
    const spinner = this.state.spinner === "show";
    return [
      "NProgress.configure({",
      `  minimum: ${this.state.minimum},`,
      `  speed: ${this.state.speed},`,
      `  trickleSpeed: ${this.state.trickle},`,
      `  showSpinner: ${spinner}`,
      "});",
      "NProgress.start();",
      "NProgress.done();",
    ].join("\n");
  }

  summaryText()
  {
    const spinnerKey = this.state.spinner === "show" ? "spinnerShown" : "spinnerHidden";
    return this.locale.format("configSummary", {
      minimum: Math.round(Number(this.state.minimum) * 100),
      speed: this.state.speed,
      trickle: this.state.trickle,
      unit: this.locale.text("unitMs"),
      spinner: this.locale.text(spinnerKey),
    });
  }

  renderConfig()
  {
    const code = this.el("nprogress-live-code");
    if (code) code.textContent = this.buildSnippet();
    const summary = this.el("nprogress-config-summary");
    if (summary) summary.textContent = this.summaryText();
  }

  renderStage(percent)
  {
    const value = this.el("nprogress-value");
    if (!value) return;
    const clamped = Math.max(0, Math.min(100, Math.round(percent)));
    value.textContent = `${clamped}%`;
  }

  renderStatus()
  {
    const status = this.el("nprogress-status");
    if (!status) return;

    const keyByStatus = {
      ready: "demoReady",
      running: "demoRunning",
      done: "demoDone",
      reset: "demoReset",
      updated: "configUpdated",
    };
    const key = keyByStatus[this.state.status] || "demoReady";
    status.textContent = this.locale.text(key);
    status.classList.toggle("is-playing", this.state.status === "running");
    status.classList.toggle("is-done", this.state.status === "done");
    status.classList.toggle("is-updated", this.state.status === "updated");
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
      if (this.running) this.renderStage(this.currentPercent() ?? 0);
    });
  }

  updateDynamicLabels()
  {
    const toc = document.querySelector(".ez-np-toc");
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
          await NProgressClipboard.write(text);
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
    const start = this.el("startButton");
    if (start) start.addEventListener("click", () => this.startDemo());

    const done = this.el("doneButton");
    if (done) done.addEventListener("click", () => this.doneDemo());

    const inc = this.el("nprogress-inc-btn");
    if (inc) inc.addEventListener("click", () => this.incrementDemo());

    const reset = this.el("nprogress-reset-btn");
    if (reset) reset.addEventListener("click", () => this.resetDemo());

    Object.keys(NPROGRESS_OPTIONS).forEach((key) => {
      const control = this.el(`nprogress-${key}`);
      if (!control) return;
      control.addEventListener("change", () => this.handleConfigChange());
    });
  }

  currentPercent()
  {
    const np = this.library();
    if (!np || typeof np.status !== "number") return null;
    return np.status * 100;
  }

  startPolling()
  {
    this.stopPolling();
    const tick = () => {
      const np = this.library();
      if (!np || !this.running) return;
      if (np.isStarted()) {
        this.renderStage(this.currentPercent() ?? 0);
        this.pollTimer = window.setTimeout(tick, 80);
      } else {
        this.running = false;
      }
    };
    tick();
  }

  stopPolling()
  {
    window.clearTimeout(this.pollTimer);
    this.pollTimer = null;
  }

  startDemo()
  {
    const np = this.library();
    if (!np) return;

    this.applyConfig();
    if (!np.isStarted()) np.start();

    this.running = true;
    this.state.status = "running";
    this.renderStatus();
    this.renderStage(this.currentPercent() ?? Number(this.state.minimum) * 100);
    this.startPolling();
  }

  incrementDemo()
  {
    const np = this.library();
    if (!np) return;

    this.applyConfig();
    np.inc();

    this.running = true;
    this.state.status = "running";
    this.renderStatus();
    this.renderStage(this.currentPercent() ?? Number(this.state.minimum) * 100);
    this.startPolling();
  }

  doneDemo()
  {
    const np = this.library();
    if (np && np.isStarted()) np.done();

    this.running = false;
    this.stopPolling();
    this.state.status = "done";
    this.renderStage(100);
    this.renderStatus();
  }

  resetDemo()
  {
    const np = this.library();
    if (np && np.isStarted()) np.done();

    this.running = false;
    this.stopPolling();
    this.state = { ...NPROGRESS_DEFAULT_STATE, status: "reset" };
    this.syncControlsFromState();
    this.applyConfig();
    this.renderConfig();
    this.renderStage(0);
    this.renderStatus();
  }

  handleConfigChange()
  {
    const np = this.library();
    if (np && np.isStarted()) np.done();

    this.running = false;
    this.stopPolling();
    this.readControlsState();
    this.applyConfig();
    this.state.status = "updated";
    this.renderConfig();
    this.renderStage(0);
    this.renderStatus();
  }
}

function initNProgressPage()
{
  if (window.nprogressController) return;
  const controller = new NProgressController();
  window.nprogressController = controller;
  controller.init();
}

if (document.readyState === "loading") {
  document.addEventListener("DOMContentLoaded", initNProgressPage);
} else {
  initNProgressPage();
}
