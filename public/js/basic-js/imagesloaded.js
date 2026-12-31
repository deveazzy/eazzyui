/*
 * @author    [EazZy Studio]
 * @copyright Copyright (c) [2025] [EazZy Studio]
 * @license   https://opensource.org/licenses/MIT MIT License
 */

const IMAGESLOADED_TEXT = {
  id: {
    copyLabel: "Salin",
    copied: "Tersalin!",
    copyFailed: "Gagal",
    copyCodeAria: "Salin kode",
    copyAssetsAria: "Salin contoh pemanggilan aset",
    codeCopied: "Kode disalin ke clipboard.",
    copyError: "Gagal menyalin kode.",
    tocAria: "Daftar isi ImagesLoaded",
    loading: "Mendeteksi pemuatan gambar...",
    ready: "Selesai: {total} gambar diproses, {loaded} berhasil dimuat.",
    reloaded: "Deteksi ulang selesai: {total} gambar diproses, {loaded} berhasil dimuat.",
    reset: "Demo diatur ulang: {total} gambar diproses, {loaded} berhasil dimuat.",
    updated: "Pengaturan diperbarui: {background}, fade {fade}. {loaded}/{total} gambar dimuat.",
    libraryMissing: "ImagesLoaded belum termuat. Muat ulang halaman untuk mencoba demo.",
    progressLabel: "{loaded} dari {total} gambar diproses",
    backgroundActive: "aktif",
    backgroundInactive: "nonaktif",
    logProgress: "Progres: {loaded}/{total} gambar selesai diproses.",
    logDone: "Selesai: semua {total} gambar diproses ({loaded} berhasil dimuat).",
    logFailed: "Gagal memuat gambar ({failed} gagal).",
    configSummary: "Konfigurasi: background {background}, durasi fade {fade}.",
    codeComment: "// Gambar: {count}, background: {background}, fade: {fade}",
    consoleDone: "Semua gambar dalam galeri telah dimuat!",
  },
  en: {
    copyLabel: "Copy",
    copied: "Copied!",
    copyFailed: "Failed",
    copyCodeAria: "Copy code",
    copyAssetsAria: "Copy asset loading example",
    codeCopied: "Code copied to clipboard.",
    copyError: "Failed to copy code.",
    tocAria: "ImagesLoaded table of contents",
    loading: "Detecting image loading...",
    ready: "Done: {total} images processed, {loaded} loaded successfully.",
    reloaded: "Re-detection done: {total} images processed, {loaded} loaded successfully.",
    reset: "Demo reset: {total} images processed, {loaded} loaded successfully.",
    updated: "Settings updated: {background}, {fade} fade. {loaded}/{total} images loaded.",
    libraryMissing: "ImagesLoaded has not loaded. Reload the page to try the demo.",
    progressLabel: "{loaded} of {total} images processed",
    backgroundActive: "active",
    backgroundInactive: "inactive",
    logProgress: "Progress: {loaded}/{total} images processed.",
    logDone: "Done: all {total} images processed ({loaded} loaded successfully).",
    logFailed: "Failed to load images ({failed} failed).",
    configSummary: "Configuration: background {background}, {fade} fade duration.",
    codeComment: "// Images: {count}, background: {background}, fade: {fade}",
    consoleDone: "All images in the gallery have been loaded!",
  },
};

const IMAGESLOADED_DEFAULT_STATE = {
  background: "false",
  fade: "0.5s",
  status: "loading",
  total: 0,
  loaded: 0,
  failed: 0,
};

const IMAGESLOADED_OPTIONS = {
  background: ["false", "true"],
  fade: ["0.2s", "0.5s", "1s"],
};

class ImagesLoadedLocale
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
    const pack = IMAGESLOADED_TEXT[this.lang] || IMAGESLOADED_TEXT.id;
    if (Object.prototype.hasOwnProperty.call(pack, key)) return pack[key];
    return IMAGESLOADED_TEXT.id[key] || key;
  }

  format(key, params = {})
  {
    return String(this.text(key)).replace(/\{(\w+)\}/g, (match, name) => {
      return Object.prototype.hasOwnProperty.call(params, name) ? String(params[name]) : match;
    });
  }
}

class ImagesLoadedToast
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

class ImagesLoadedClipboard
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

class ImagesLoadedTocSpy
{
  constructor()
  {
    this.links = [];
    this.sectionMap = new Map();
  }

  init()
  {
    this.links = Array.from(document.querySelectorAll(".ez-il-toc-link")).filter((link) => {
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

class ImagesLoadedController
{
  constructor()
  {
    this.root = document.querySelector(".ez-imagesloaded");
    this.locale = new ImagesLoadedLocale();
    this.toast = null;
    this.tocSpy = null;
    this.copyButtons = [];
    this.state = { ...IMAGESLOADED_DEFAULT_STATE };
    this.instance = null;
    this.ready = false;
    this.libraryReady = false;
    this.retryCount = 0;
    this.maxRetries = 80;
    this.detectionId = 0;
    this.lastReason = "ready";
    this.logs = [];
  }

  init()
  {
    if (!this.root) return;

    this.toast = new ImagesLoadedToast(this.el("imagesloaded-copy-notification"), this.locale);
    this.toast.init();
    this.tocSpy = new ImagesLoadedTocSpy();
    this.tocSpy.init();
    this.copyButtons = Array.from(document.querySelectorAll(".ez-il-copy-btn"));

    this.readControlsState();
    this.bindGlobalEvents();
    this.bindCopyButtons();
    this.bindDemoControls();
    this.updateDynamicLabels();
    this.refreshCopyButtonLabels();
    this.applyVisualState();
    this.renderConfig();
    this.renderLog();
    this.renderProgress();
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
    return window.imagesLoaded || null;
  }

  gallery()
  {
    return this.el("my-gallery");
  }

  readControlsState()
  {
    Object.keys(IMAGESLOADED_OPTIONS).forEach((key) => {
      const control = this.el(`imagesloaded-${key}`);
      if (control && IMAGESLOADED_OPTIONS[key].includes(control.value)) {
        this.state[key] = control.value;
      }
    });
  }

  syncControlsFromState()
  {
    Object.keys(IMAGESLOADED_OPTIONS).forEach((key) => {
      const control = this.el(`imagesloaded-${key}`);
      if (control) control.value = this.state[key];
    });
  }

  galleryImageCount()
  {
    const gallery = this.gallery();
    return gallery ? gallery.querySelectorAll("img").length : 0;
  }

  applyVisualState()
  {
    const gallery = this.gallery();
    if (!gallery) return;
    gallery.style.setProperty("--ez-il-fade", this.state.fade);
    gallery.setAttribute("data-background", this.state.background);
  }

  clearGalleryLoaded()
  {
    const gallery = this.gallery();
    if (!gallery) return;
    gallery.querySelectorAll(".gallery-item").forEach((item) => item.classList.remove("loaded"));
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
    this.libraryReady = true;
    this.detect("ready");
  }

  detect(reason = "ready")
  {
    const lib = this.library();
    const gallery = this.gallery();
    if (!lib || !gallery) {
      this.state.status = "missing";
      this.renderStatus();
      return;
    }

    this.readControlsState();
    this.applyVisualState();
    this.lastReason = reason;

    const token = ++this.detectionId;
    this.state.total = 0;
    this.state.loaded = 0;
    this.state.failed = 0;
    this.state.status = "loading";
    this.logs = [];

    if (reason === "reload" || reason === "reset") this.clearGalleryLoaded();

    this.renderStatus();
    this.renderProgress();
    this.renderLog();

    const instance = lib(gallery, { background: this.state.background === "true" });
    this.instance = instance;
    this.state.total = instance.images.length;
    this.renderProgress();

    instance.on("progress", (inst, image) => {
      if (token !== this.detectionId) return;

      const item = image.img && image.img.parentNode;
      if (item) item.classList.add("loaded");

      if (image.isLoaded) {
        this.state.loaded += 1;
      } else {
        this.state.failed += 1;
      }

      const processed = this.state.loaded + this.state.failed;
      this.pushLog("logProgress", { loaded: processed, total: this.state.total });
      this.renderProgress();
      this.renderLog();
    });

    instance.on("always", () => {
      if (token !== this.detectionId) return;

      gallery.querySelectorAll(".gallery-item").forEach((item) => {
        if (item.querySelector("img")) item.classList.add("loaded");
      });

      this.state.status = this.statusKeyFor(reason);
      this.pushLog("logDone", { total: this.state.total, loaded: this.state.loaded });
      if (this.state.failed > 0) {
        this.pushLog("logFailed", { failed: this.state.failed });
      }
      this.renderProgress();
      this.renderLog();
      this.renderStatus();
      console.info("[ImagesLoaded] " + this.locale.text("consoleDone"));
    });

    return instance;
  }

  statusKeyFor(reason)
  {
    const map = {
      ready: "ready",
      reload: "reloaded",
      reset: "reset",
      updated: "updated",
    };
    return map[reason] || "ready";
  }

  pushLog(key, params = {})
  {
    this.logs.push({ key, params });
    if (this.logs.length > 6) this.logs.shift();
  }

  backgroundLabel()
  {
    return this.locale.text(this.state.background === "true" ? "backgroundActive" : "backgroundInactive");
  }

  fadeLabel()
  {
    const labels = this.locale.lang === "en"
      ? { "0.2s": "0.2 s", "0.5s": "0.5 s", "1s": "1 s" }
      : { "0.2s": "0,2 dtk", "0.5s": "0,5 dtk", "1s": "1 dtk" };
    return labels[this.state.fade] || this.state.fade;
  }

  buildSnippet()
  {
    const comment = this.locale.format("codeComment", {
      count: this.galleryImageCount(),
      background: this.backgroundLabel(),
      fade: this.fadeLabel(),
    });
    const background = this.state.background === "true" ? "true" : "false";
    return [
      comment,
      "const gallery = document.querySelector('#my-gallery');",
      `const imgLoad = imagesLoaded(gallery, { background: ${background} });`,
      "",
      "imgLoad.on('progress', (instance, image) => {",
      "  image.img.parentNode.classList.add('loaded');",
      "});",
      "",
      "imgLoad.on('always', () => {",
      `  console.log('${this.locale.text("consoleDone")}');`,
      "});",
    ].join("\n");
  }

  summaryText()
  {
    return this.locale.format("configSummary", {
      background: this.backgroundLabel(),
      fade: this.fadeLabel(),
    });
  }

  renderConfig()
  {
    const code = this.el("imagesloaded-live-code");
    if (code) code.textContent = this.buildSnippet();
    const summary = this.el("imagesloaded-config-summary");
    if (summary) summary.textContent = this.summaryText();
  }

  renderStatus()
  {
    const status = this.el("imagesloaded-status");
    if (!status) return;

    const keyByStatus = {
      loading: "loading",
      ready: "ready",
      reloaded: "reloaded",
      reset: "reset",
      updated: "updated",
      missing: "libraryMissing",
    };
    const key = keyByStatus[this.state.status] || "loading";
    status.textContent = this.locale.format(key, {
      total: this.state.total,
      loaded: this.state.loaded,
      background: this.backgroundLabel(),
      fade: this.fadeLabel(),
    });
    status.classList.toggle("is-ready", ["ready", "reloaded", "reset", "updated"].includes(this.state.status));
    status.classList.toggle("is-missing", this.state.status === "missing");
  }

  renderProgress()
  {
    const processed = this.state.loaded + this.state.failed;
    const total = this.state.total;
    const percent = total > 0 ? Math.round((processed / total) * 100) : 0;

    const label = this.el("imagesloaded-progress-label");
    if (label) {
      label.textContent = this.locale.format("progressLabel", { loaded: processed, total });
    }

    const bar = this.el("imagesloaded-progress-bar");
    if (bar) bar.style.width = `${percent}%`;

    const track = this.el("imagesloaded-progress");
    if (track) {
      track.setAttribute("aria-valuenow", String(percent));
      track.classList.toggle("is-done", total > 0 && processed >= total);
    }
  }

  renderLog()
  {
    const list = this.el("imagesloaded-log");
    if (!list) return;

    list.replaceChildren();
    this.logs.forEach((entry) => {
      const item = document.createElement("li");
      item.className = "ez-il-log-item";
      if (entry.key === "logDone") item.classList.add("is-done");
      if (entry.key === "logFailed") item.classList.add("is-failed");
      item.textContent = this.locale.format(entry.key, entry.params);
      list.appendChild(item);
    });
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
      this.renderProgress();
      this.renderLog();
      this.renderStatus();
    });
  }

  updateDynamicLabels()
  {
    const toc = document.querySelector(".ez-il-toc");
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
          await ImagesLoadedClipboard.write(text);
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
    const reloadButton = this.el("imagesloaded-reload-btn");
    if (reloadButton) reloadButton.addEventListener("click", () => this.detect("reload"));

    const resetButton = this.el("imagesloaded-reset-btn");
    if (resetButton) resetButton.addEventListener("click", () => this.resetDemo());

    Object.keys(IMAGESLOADED_OPTIONS).forEach((key) => {
      const control = this.el(`imagesloaded-${key}`);
      if (!control) return;
      control.addEventListener("change", () => this.handleConfigChange());
    });
  }

  resetDemo()
  {
    this.state = { ...IMAGESLOADED_DEFAULT_STATE, status: "loading" };
    this.syncControlsFromState();
    this.applyVisualState();
    this.renderConfig();
    this.detect("reset");
  }

  handleConfigChange()
  {
    this.readControlsState();
    this.applyVisualState();
    this.renderConfig();
    this.detect("updated");
  }
}

function initImagesLoadedPage()
{
  if (window.imagesLoadedController) return;
  const controller = new ImagesLoadedController();
  window.imagesLoadedController = controller;
  controller.init();
}

if (document.readyState === "loading") {
  document.addEventListener("DOMContentLoaded", initImagesLoadedPage);
} else {
  initImagesLoadedPage();
}
