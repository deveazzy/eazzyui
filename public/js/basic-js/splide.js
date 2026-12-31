/*
 * @author    [EazZy Studio]
 * @copyright Copyright (c) [2025] [EazZy Studio]
 * @license   https://opensource.org/licenses/MIT MIT License
 */

const SPLIDE_TEXT = {
  id: {
    copyLabel: "Salin",
    copied: "Tersalin!",
    copyFailed: "Gagal",
    copyCodeAria: "Salin kode",
    codeCopied: "Kode disalin ke clipboard.",
    copyError: "Gagal menyalin kode.",
    vendorMissing: "Library Splide belum dimuat. Muat ulang halaman.",
    light: "Terang",
    dark: "Gelap",
    themeSiteLabel: "Tema situs: {theme}",
    themeSiteLight: "Tema situs: Terang",

    basicStatus: "Slide aktif: 1 dari 5. Mode loop aktif.",
    basicStatusFmt: "Slide aktif: {index} dari {count}. Mode loop aktif.",
    autoplayLabel: "Jeda Autoplay",
    autoplayResumeLabel: "Lanjutkan Autoplay",
    autoplayAriaPause: "Jeda autoplay",
    autoplayAriaResume: "Lanjutkan autoplay",
    autoplayStatus: "Autoplay aktif — slide berganti otomatis.",
    autoplayPaused: "Autoplay dijeda.",
    perPageStatus: "Menampilkan 3 slide per halaman. Slide aktif: 1 dari 5.",
    perPageStatusFmt: "Menampilkan {perPage} slide per halaman. Slide aktif: {index} dari {count}.",
    thumbnailStatus: "Slide aktif: 1 dari 5. Klik thumbnail untuk berpindah.",
    thumbnailStatusFmt: "Slide aktif: {index} dari {count}. Klik thumbnail untuk berpindah.",
    verticalStatus: "Slide aktif: 1 dari 4. Arah vertikal aktif.",
    verticalStatusFmt: "Slide aktif: {index} dari {count}. Arah vertikal aktif.",
    fadeStatus: "Slide aktif: 1 dari 3. Transisi fade aktif.",
    fadeStatusFmt: "Slide aktif: {index} dari {count}. Transisi fade aktif.",
    dragStatus: "Mode drag bebas & keyboard aktif. Slide aktif: 1 dari 5.",
    dragStatusFmt: "Mode drag bebas & keyboard aktif. Slide aktif: {index} dari {count}.",

    apiStatusInitial: "Pilih operasi API untuk memulai.",
    apiPrevDone: "go('<') dipanggil. Slide aktif: {index} dari {count}.",
    apiNextDone: "go('>') dipanggil. Slide aktif: {index} dari {count}.",
    apiFirstDone: "go(0) dipanggil. Slide aktif: {index} dari {count}.",
    apiLastDone: "go(length - 1) dipanggil. Slide aktif: {index} dari {count}.",

    configStatusInitial: "Ubah opsi untuk memperbarui kode.",
    configUpdated: "Kode diperbarui.",
    configApplied: "Konfigurasi diterapkan.",
    configResetDone: "Konfigurasi diatur ulang.",

    themeStatusInitial: "Pengaturan tema siap digunakan.",
    themePaletteApplied: "Palet {name} diterapkan.",
    paletteBlue: "Biru",
    paletteEmerald: "Zamrud",
    paletteRose: "Mawar",
  },
  en: {
    copyLabel: "Copy",
    copied: "Copied!",
    copyFailed: "Failed",
    copyCodeAria: "Copy code",
    codeCopied: "Code copied to clipboard.",
    copyError: "Failed to copy code.",
    vendorMissing: "Splide library is not loaded. Reload the page.",
    light: "Light",
    dark: "Dark",
    themeSiteLabel: "Site theme: {theme}",
    themeSiteLight: "Site theme: Light",

    basicStatus: "Active slide: 1 of 5. Loop mode active.",
    basicStatusFmt: "Active slide: {index} of {count}. Loop mode active.",
    autoplayLabel: "Pause Autoplay",
    autoplayResumeLabel: "Resume Autoplay",
    autoplayAriaPause: "Pause autoplay",
    autoplayAriaResume: "Resume autoplay",
    autoplayStatus: "Autoplay active — slides change automatically.",
    autoplayPaused: "Autoplay paused.",
    perPageStatus: "Showing 3 slides per page. Active slide: 1 of 5.",
    perPageStatusFmt: "Showing {perPage} slides per page. Active slide: {index} of {count}.",
    thumbnailStatus: "Active slide: 1 of 5. Click a thumbnail to navigate.",
    thumbnailStatusFmt: "Active slide: {index} of {count}. Click a thumbnail to navigate.",
    verticalStatus: "Active slide: 1 of 4. Vertical direction active.",
    verticalStatusFmt: "Active slide: {index} of {count}. Vertical direction active.",
    fadeStatus: "Active slide: 1 of 3. Fade transition active.",
    fadeStatusFmt: "Active slide: {index} of {count}. Fade transition active.",
    dragStatus: "Free drag & keyboard mode active. Active slide: 1 of 5.",
    dragStatusFmt: "Free drag & keyboard mode active. Active slide: {index} of {count}.",

    apiStatusInitial: "Choose an API operation to start.",
    apiPrevDone: "go('<') called. Active slide: {index} of {count}.",
    apiNextDone: "go('>') called. Active slide: {index} of {count}.",
    apiFirstDone: "go(0) called. Active slide: {index} of {count}.",
    apiLastDone: "go(length - 1) called. Active slide: {index} of {count}.",

    configStatusInitial: "Change options to update the code.",
    configUpdated: "Code updated.",
    configApplied: "Configuration applied.",
    configResetDone: "Configuration reset.",

    themeStatusInitial: "Theme settings are ready.",
    themePaletteApplied: "{name} palette applied.",
    paletteBlue: "Blue",
    paletteEmerald: "Emerald",
    paletteRose: "Rose",
  },
};

const SPLIDE_I18N = {
  id: {
    prev: "Slide sebelumnya",
    next: "Slide berikutnya",
    first: "Ke slide pertama",
    last: "Ke slide terakhir",
    slideX: "Ke slide %s",
    pageX: "Ke halaman %s",
    play: "Mulai autoplay",
    pause: "Jeda autoplay",
    carousel: "karousel",
    slide: "slide",
    select: "Pilih slide untuk ditampilkan",
    slideLabel: "%s dari %s",
  },
  en: {
    prev: "Previous slide",
    next: "Next slide",
    first: "Go to first slide",
    last: "Go to last slide",
    slideX: "Go to slide %s",
    pageX: "Go to page %s",
    play: "Start autoplay",
    pause: "Pause autoplay",
    carousel: "carousel",
    slide: "slide",
    select: "Select a slide to show",
    slideLabel: "%s of %s",
  },
};

const SPLIDE_PALETTES = {
  blue: {
    accent: "#2563eb",
    strong: "#1d4ed8",
    soft: "#eff6ff",
    border: "#bfdbfe",
    ring: "rgba(37, 99, 235, 0.18)",
  },
  emerald: {
    accent: "#059669",
    strong: "#047857",
    soft: "#ecfdf5",
    border: "#a7f3d0",
    ring: "rgba(5, 150, 105, 0.18)",
  },
  rose: {
    accent: "#e11d48",
    strong: "#be123c",
    soft: "#fff1f2",
    border: "#fecdd3",
    ring: "rgba(225, 29, 72, 0.18)",
  },
};

class SplideLocale
{
  constructor()
  {
    this.lang = this.detectLanguage();
  }

  detectLanguage()
  {
    try {
      const queryLang = new URLSearchParams(window.location.search).get("lang");
      if (queryLang === "en" || queryLang === "id") return queryLang;

      const stored = window.localStorage.getItem("eaz-lang");
      if (stored === "en" || stored === "id") return stored;
    } catch (error) {
      // abaikan bila localStorage tidak tersedia
    }

    return (document.documentElement.lang || "id").toLowerCase().startsWith("en") ? "en" : "id";
  }

  setLanguage(lang)
  {
    this.lang = lang === "en" ? "en" : "id";
  }

  text(key)
  {
    const table = SPLIDE_TEXT[this.lang] || SPLIDE_TEXT.id;
    return table[key] ?? SPLIDE_TEXT.id[key] ?? key;
  }

  format(key, params = {})
  {
    return String(this.text(key)).replace(/\{(\w+)\}/g, (match, name) => {
      return Object.prototype.hasOwnProperty.call(params, name) ? String(params[name]) : match;
    });
  }

  i18n()
  {
    return SPLIDE_I18N[this.lang] || SPLIDE_I18N.id;
  }
}

class SplideToast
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
    this.region.className = "ez-splide-page-toast-region";
    this.region.setAttribute("aria-live", "polite");
    this.root.appendChild(this.region);
  }

  show(message, type = "info")
  {
    if (!this.region) return;
    const toast = document.createElement("p");
    toast.className = "ez-splide-page-toast";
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

class SplideClipboard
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

class SplideTocSpy
{
  constructor()
  {
    this.links = [];
    this.sectionMap = new Map();
  }

  init()
  {
    this.links = Array.from(document.querySelectorAll(".ez-splide-toc-link")).filter((link) => {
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
        { rootMargin: "-120px 0px -65% 0px", threshold: 0 }
      );

      this.sectionMap.forEach((_, section) => observer.observe(section));
    }

    const firstLink = this.links[0];
    const syncTopState = () => {
      if (window.scrollY < 140) this.setActiveLink(firstLink);
    };
    syncTopState();
    window.addEventListener("scroll", syncTopState, { passive: true });
    return this;
  }

  setActiveLink(activeLink)
  {
    this.links.forEach((link) => {
      const isActive = link === activeLink;
      link.classList.toggle("is-active", isActive);
      if (isActive) {
        link.setAttribute("aria-current", "true");
      } else {
        link.removeAttribute("aria-current");
      }
    });
  }
}

class SplideController
{
  constructor()
  {
    this.locale = new SplideLocale();
    this.root = document.querySelector("main.ez-splide");
    this.toast = new SplideToast(this.root);
    this.tocSpy = new SplideTocSpy();
    this.copyButtons = Array.from(document.querySelectorAll(".ez-splide-copy-btn"));
    this.instances = {};

    this.palette = "blue";
    this.apiOperation = null;
    this.autoplayStopped = false;
    this.configStatusKey = "configStatusInitial";
    this.themeStatusKey = "themeStatusInitial";
    this.ready = false;
  }

  async init()
  {
    window.splideController = this;
    this.toast.init();
    this.tocSpy.init();
    this.bindCopyButtons();
    this.bindGlobalEvents();
    this.bindControlEvents();
    this.syncConfigControls();
    this.syncPaletteSelect();

    const vendorReady = await this.waitForVendor();
    if (!vendorReady) {
      this.toast.show(this.locale.text("vendorMissing"), "error");
    }

    this.localizePlaceholders();
    this.applyStaticText();
    this.applyLocaleView({});
    this.syncAutoplayUi();

    window.setTimeout(() => {
      if (window.lucide && typeof window.lucide.createIcons === "function") {
        window.lucide.createIcons();
      }
    }, 0);

    this.ready = true;

    // Perbarui tampilan autoplay saat pengguna menggerakkan kursor/fokus.
    window.setTimeout(() => this.syncAutoplayUi(), 300);
  }

  waitForVendor(timeoutMs = 6000)
  {
    if (typeof window.Splide === "function") return Promise.resolve(true);

    return new Promise((resolve) => {
      const startedAt = Date.now();
      const timer = window.setInterval(() => {
        if (typeof window.Splide === "function") {
          window.clearInterval(timer);
          resolve(true);
        } else if (Date.now() - startedAt >= timeoutMs) {
          window.clearInterval(timer);
          resolve(false);
        }
      }, 50);
    });
  }

  hasVendor()
  {
    return typeof window.Splide === "function";
  }

  el(id)
  {
    return document.getElementById(id);
  }

  // ---------------- Clipboard & Toast ----------------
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
          await SplideClipboard.write(text);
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

  refreshCopyButtonLabels()
  {
    this.copyButtons.forEach((button) => {
      button.classList.remove("is-copied");
      const label = button.querySelector("[data-copy-label]");
      if (label) label.textContent = this.locale.text("copyLabel");
      button.setAttribute("aria-label", this.locale.text("copyCodeAria"));
    });
  }

  // ---------------- Global Events ----------------
  bindGlobalEvents()
  {
    document.addEventListener("eaz:languagechange", (event) => {
      const nextLang = event?.detail?.lang;
      this.locale.setLanguage(
        nextLang === "en" ? "en" : nextLang === "id" ? "id" : this.locale.detectLanguage()
      );
      const state = this.captureState();
      this.applyLocaleView(state);
      this.syncAutoplayUi();
    });

    document.addEventListener("eaz:themechange", () => {
      this.updateThemeSiteStatus();
    });
  }

  // ---------------- Locale ----------------
  applyStaticText()
  {
    document.querySelectorAll("[data-splide-text]").forEach((element) => {
      const key = element.dataset.splideText;
      if (key === "themeSiteLight") return;
      element.textContent = this.locale.text(key);
    });

    document.querySelectorAll("[data-splide-dynamic]").forEach((element) => {
      const key = element.dataset.splideDynamic;
      if (key === "autoplayLabel") return;
      if (key === "paletteName") {
        element.textContent = this.paletteLabel();
      }
    });
  }

  localizePlaceholders()
  {
    document.querySelectorAll("[data-splide-placeholder]").forEach((input) => {
      const key = input.dataset.splidePlaceholder;
      input.setAttribute("placeholder", this.locale.text(key));
      input.setAttribute("translate", "no");
    });
  }

  syncPaletteSelect()
  {
    const select = this.el("tema-palette");
    if (select) select.value = this.palette;
  }

  syncConfigControls()
  {
    const defaults = this.defaultConfig();
    const type = this.el("config-type");
    const perPage = this.el("config-perpage");
    const gap = this.el("config-gap");
    const arrows = this.el("config-arrows");
    const pagination = this.el("config-pagination");
    if (type) type.value = defaults.type;
    if (perPage) perPage.value = String(defaults.perPage);
    if (gap) gap.value = defaults.gap;
    if (arrows) arrows.checked = defaults.arrows;
    if (pagination) pagination.checked = defaults.pagination;
  }

  defaultConfig()
  {
    return {
      type: "slide",
      perPage: 3,
      gap: "1rem",
      arrows: true,
      pagination: true,
    };
  }

  paletteLabel()
  {
    const key = this.palette === "emerald"
      ? "paletteEmerald"
      : this.palette === "rose" ? "paletteRose" : "paletteBlue";
    return this.locale.text(key);
  }

  captureState()
  {
    const indices = {};
    Object.entries(this.instances).forEach(([key, instance]) => {
      if (instance && typeof instance.index === "number") {
        indices[key] = instance.index;
      }
    });

    return {
      indices,
      apiOperation: this.apiOperation,
      autoplayStopped: this.autoplayStopped,
      configStatusKey: this.configStatusKey,
      themeStatusKey: this.themeStatusKey,
    };
  }

  applyLocaleView(state = {})
  {
    this.localizePlaceholders();
    this.applyStaticText();
    this.buildAllInstances(state);
    this.refreshCopyButtonLabels();
    this.applyPalette({ announce: false });
    this.updateThemeSiteStatus();
    this.updateConfigCode();
    this.restoreConfigStatus(state);
    this.restoreThemeStatus(state);
    this.applyStaticText();
    this.restoreApiView(state);
    this.syncAutoplayUi();
  }

  // ---------------- Splide helpers ----------------
  destroyAllInstances()
  {
    const order = ["thumbs", "main"];
    const keys = Object.keys(this.instances).sort((a, b) => {
      const ia = order.indexOf(a);
      const ib = order.indexOf(b);
      const ra = ia === -1 ? 99 : ia;
      const rb = ib === -1 ? 99 : ib;
      return ra - rb;
    });

    keys.forEach((key) => {
      const instance = this.instances[key];
      if (instance && typeof instance.destroy === "function") {
        try {
          instance.destroy(false);
        } catch (error) {
          // abaikan instance lama yang sudah tidak valid
        }
      }
    });

    this.instances = {};
  }

  buildAllInstances(state = {})
  {
    const indices = state.indices || {};
    this.destroyAllInstances();

    if (!this.hasVendor()) {
      this.resetStatuses();
      return;
    }

    this.buildBasic(indices.basic || 0);
    this.buildAutoplay(indices.autoplay || 0, Boolean(state.autoplayStopped));
    this.buildPerPage(indices.perpage || 0);
    this.buildThumbnail(indices.main || 0);
    this.buildVertical(indices.vertical || 0);
    this.buildFade(indices.fade || 0);
    this.buildDrag(indices.drag || 0);
    this.buildApi(indices.api || 0);
    this.buildConfig(indices.config || 0);
    this.buildTheme(indices.theme || 0);
  }

  createSplide(id, options = {})
  {
    if (!this.hasVendor()) return null;
    const element = this.el(id);
    if (!element) return null;

    const config = Object.assign(
      {
        i18n: this.locale.i18n(),
      },
      options
    );

    try {
      return new window.Splide(element, config);
    } catch (error) {
      return null;
    }
  }

  registerInstance(key, instance, onUpdate)
  {
    if (!instance) return null;
    this.instances[key] = instance;
    const handler = () => {
      if (typeof onUpdate === "function") onUpdate(instance);
    };
    instance.on("mounted", handler);
    instance.on("moved", handler);
    instance.on("refresh", handler);
    return instance;
  }

  // ---------------- Instance builders ----------------
  buildBasic(start = 0)
  {
    const instance = this.registerInstance("basic", this.createSplide("contoh-slider", {
      type: "loop",
      perPage: 3,
      perMove: 1,
      gap: "1rem",
      pagination: true,
      arrows: false,
      start,
      breakpoints: {
        768: { perPage: 2 },
        640: { perPage: 1 },
      },
    }), (inst) => this.updateBasicStatus(inst));
    if (instance) instance.mount();
    if (instance) this.updateBasicStatus(instance);
  }

  buildAutoplay(start = 0, stopped = false)
  {
    this.autoplayStopped = stopped;
    const instance = this.registerInstance("autoplay", this.createSplide("splide-autoplay", {
      type: "loop",
      perPage: 1,
      arrows: true,
      pagination: true,
      autoplay: true,
      interval: 1800,
      pauseOnHover: true,
      pauseOnFocus: true,
      start,
    }), (inst) => this.updateAutoplayStatus(inst));
    if (!instance) return;
    instance.on("autoplay:play", () => {
      this.autoplayStopped = false;
      this.syncAutoplayUi();
    });
    instance.on("autoplay:pause", () => {
      this.syncAutoplayUi();
    });
    instance.mount();
    this.updateAutoplayStatus(instance);
    if (stopped) {
      const auto = instance.Components?.Autoplay;
      if (auto && typeof auto.pause === "function") auto.pause(true);
    }
  }

  buildPerPage(start = 0)
  {
    const perPage = this.readPerPage();
    const instance = this.registerInstance("perpage", this.createSplide("splide-perpage", {
      type: "slide",
      perPage,
      perMove: 1,
      gap: "1rem",
      pagination: true,
      arrows: false,
      start,
    }), (inst) => this.updatePerPageStatus(inst));
    if (instance) instance.mount();
    if (instance) this.updatePerPageStatus(instance);
  }

  buildThumbnail(start = 0)
  {
    const main = this.registerInstance("main", this.createSplide("splide-main", {
      type: "loop",
      pagination: false,
      arrows: false,
      start,
    }), (inst) => this.updateThumbnailStatus(inst));

    const thumbs = this.registerInstance("thumbs", this.createSplide("splide-thumbs", {
      fixedWidth: 96,
      fixedHeight: 64,
      gap: 8,
      isNavigation: true,
      pagination: false,
      arrows: false,
      cover: true,
      focus: "center",
      start,
      breakpoints: {
        640: { fixedWidth: 72, fixedHeight: 48 },
      },
    }), () => {});

    if (main && thumbs && typeof main.sync === "function") {
      main.sync(thumbs);
    }
    if (main) main.mount();
    if (thumbs) thumbs.mount();
    if (main) this.updateThumbnailStatus(main);
  }

  buildVertical(start = 0)
  {
    const instance = this.registerInstance("vertical", this.createSplide("splide-vertical", {
      direction: "ttb",
      height: "18rem",
      type: "slide",
      perPage: 1,
      gap: "0.75rem",
      arrows: false,
      pagination: true,
      start,
    }), (inst) => this.updateVerticalStatus(inst));
    if (instance) instance.mount();
    if (instance) this.updateVerticalStatus(instance);
  }

  buildFade(start = 0)
  {
    const instance = this.registerInstance("fade", this.createSplide("splide-fade", {
      type: "fade",
      rewind: true,
      perPage: 1,
      arrows: false,
      pagination: true,
      start,
    }), (inst) => this.updateFadeStatus(inst));
    if (instance) instance.mount();
    if (instance) this.updateFadeStatus(instance);
  }

  buildDrag(start = 0)
  {
    const instance = this.registerInstance("drag", this.createSplide("splide-drag", {
      type: "slide",
      perPage: 2,
      perMove: 1,
      gap: "1rem",
      drag: "free",
      snap: true,
      keyboard: "global",
      arrows: false,
      pagination: true,
      start,
      breakpoints: { 640: { perPage: 1 } },
    }), (inst) => this.updateDragStatus(inst));
    if (instance) instance.mount();
    if (instance) this.updateDragStatus(instance);
  }

  buildApi(start = 0)
  {
    const instance = this.registerInstance("api", this.createSplide("splide-api", {
      type: "loop",
      perPage: 3,
      perMove: 1,
      gap: "1rem",
      arrows: false,
      start,
    }), (inst) => {
      if (this.apiOperation) this.renderApiState(this.apiOperation);
    });
    if (instance) instance.mount();
  }

  buildConfig(start = 0)
  {
    const config = this.readConfigControls();
    const options = {
      type: config.type,
      perPage: config.perPage,
      perMove: 1,
      gap: config.gap,
      arrows: config.arrows,
      pagination: config.pagination,
      start,
    };
    const instance = this.registerInstance("config", this.createSplide("splide-config", options), () => {});
    if (instance) instance.mount();
    this.updateConfigCode();
  }

  buildTheme(start = 0)
  {
    const instance = this.registerInstance("theme", this.createSplide("splide-theme", {
      type: "loop",
      perPage: 3,
      perMove: 1,
      gap: "1rem",
      pagination: true,
      arrows: true,
      start,
    }), () => {});
    if (instance) instance.mount();
  }

  // ---------------- Status updates ----------------
  setStatus(id, message, isError = false)
  {
    const element = this.el(id);
    if (!element) return;
    element.textContent = message;
    element.classList.toggle("is-error", Boolean(isError));
  }

  updateBasicStatus(instance = this.instances.basic)
  {
    if (!instance) return;
    this.setStatus(
      "dasar-status",
      this.locale.format("basicStatusFmt", {
        index: instance.index + 1,
        count: instance.length,
      })
    );
  }

  updateAutoplayStatus(instance = this.instances.autoplay)
  {
    if (!instance) return;
    const paused = Boolean(instance.Components?.Autoplay?.isPaused?.());
    this.setStatus("autoplay-status", this.locale.text(paused ? "autoplayPaused" : "autoplayStatus"));
  }

  syncAutoplayUi()
  {
    const instance = this.instances.autoplay;
    const paused = instance
      ? Boolean(instance.Components?.Autoplay?.isPaused?.())
      : Boolean(this.autoplayStopped);
    const button = this.el("autoplay-toggle");
    const label = button ? button.querySelector('[data-splide-dynamic="autoplayLabel"]') : null;
    if (label) {
      label.textContent = this.locale.text(paused ? "autoplayResumeLabel" : "autoplayLabel");
    }
    if (button) {
      button.setAttribute("aria-label", this.locale.text(paused ? "autoplayAriaResume" : "autoplayAriaPause"));
    }
    if (instance) this.updateAutoplayStatus(instance);
  }

  updatePerPageStatus(instance = this.instances.perpage)
  {
    if (!instance) return;
    const perPage = Number(this.el("perpage-count")?.value || 3);
    this.setStatus(
      "perpage-status",
      this.locale.format("perPageStatusFmt", {
        perPage,
        index: instance.index + 1,
        count: instance.length,
      })
    );
  }

  updateThumbnailStatus(instance = this.instances.main)
  {
    if (!instance) return;
    this.setStatus(
      "thumbnail-status",
      this.locale.format("thumbnailStatusFmt", {
        index: instance.index + 1,
        count: instance.length,
      })
    );
  }

  updateVerticalStatus(instance = this.instances.vertical)
  {
    if (!instance) return;
    this.setStatus(
      "vertical-status",
      this.locale.format("verticalStatusFmt", {
        index: instance.index + 1,
        count: instance.length,
      })
    );
  }

  updateFadeStatus(instance = this.instances.fade)
  {
    if (!instance) return;
    this.setStatus(
      "fade-status",
      this.locale.format("fadeStatusFmt", {
        index: instance.index + 1,
        count: instance.length,
      })
    );
  }

  updateDragStatus(instance = this.instances.drag)
  {
    if (!instance) return;
    this.setStatus(
      "drag-status",
      this.locale.format("dragStatusFmt", {
        index: instance.index + 1,
        count: instance.length,
      })
    );
  }

  resetStatuses()
  {
    this.setStatus("dasar-status", this.locale.text("basicStatus"));
    this.setStatus("autoplay-status", this.locale.text("autoplayStatus"));
    this.setStatus("perpage-status", this.locale.text("perPageStatus"));
    this.setStatus("thumbnail-status", this.locale.text("thumbnailStatus"));
    this.setStatus("vertical-status", this.locale.text("verticalStatus"));
    this.setStatus("fade-status", this.locale.text("fadeStatus"));
    this.setStatus("drag-status", this.locale.text("dragStatus"));
    this.resetApiView();
    this.configStatusKey = "configStatusInitial";
    this.themeStatusKey = "themeStatusInitial";
    this.setStatus("config-status", this.locale.text("configStatusInitial"));
    this.setStatus("tema-status", this.locale.text("themeStatusInitial"));
    this.updateThemeSiteStatus();
  }

  // ---------------- API ----------------
  updateApiOutput(data)
  {
    const output = this.el("api-output");
    if (!output) return;
    output.textContent = JSON.stringify(data, null, 2);
  }

  resetApiView()
  {
    this.apiOperation = null;
    this.updateApiOutput({ operation: null, index: null, slideCount: null });
    this.setStatus("api-status", this.locale.text("apiStatusInitial"));
  }

  restoreApiView(state = {})
  {
    if (!this.hasVendor()) {
      this.resetApiView();
      return;
    }
    if (state.apiOperation) {
      this.apiOperation = state.apiOperation;
      this.renderApiState(state.apiOperation, false);
      return;
    }
    this.resetApiView();
  }

  renderApiState(operation, updateOutput = true)
  {
    const instance = this.instances.api;
    if (!instance) return;
    const opMap = {
      prev: { method: "go('<')", statusKey: "apiPrevDone" },
      next: { method: "go('>')", statusKey: "apiNextDone" },
      first: { method: "go(0)", statusKey: "apiFirstDone" },
      last: { method: "go(length - 1)", statusKey: "apiLastDone" },
    };
    const info = opMap[operation];
    if (!info) return;

    if (updateOutput) {
      this.updateApiOutput({
        operation: info.method,
        index: instance.index,
        slideCount: instance.length,
      });
    }
    this.setStatus(
      "api-status",
      this.locale.format(info.statusKey, {
        index: instance.index + 1,
        count: instance.length,
      })
    );
  }

  runApi(operation)
  {
    const instance = this.instances.api;
    if (!instance) return;

    if (operation === "prev") instance.go("<");
    else if (operation === "next") instance.go(">");
    else if (operation === "first") instance.go(0);
    else if (operation === "last") instance.go(instance.length - 1);
    else return;

    this.apiOperation = operation;
    this.renderApiState(operation);
  }

  // ---------------- Config ----------------
  readConfigControls()
  {
    const defaults = this.defaultConfig();
    const type = this.el("config-type")?.value || defaults.type;
    const perPageRaw = Number(this.el("config-perpage")?.value || defaults.perPage);
    const gap = this.el("config-gap")?.value || defaults.gap;
    return {
      type: ["slide", "loop", "fade"].includes(type) ? type : defaults.type,
      perPage: [1, 2, 3].includes(perPageRaw) ? perPageRaw : defaults.perPage,
      gap: ["0.5rem", "1rem", "1.5rem"].includes(gap) ? gap : defaults.gap,
      arrows: Boolean(this.el("config-arrows")?.checked),
      pagination: Boolean(this.el("config-pagination")?.checked),
    };
  }

  updateConfigCode()
  {
    const code = this.el("code-konfigurasi");
    if (!code) return;
    const { type, perPage, gap, arrows, pagination } = this.readConfigControls();
    const lines = [
      "new Splide('#splide-config', {",
      `  type: '${type}',`,
      `  perPage: ${perPage},`,
      "  perMove: 1,",
      `  gap: '${gap}',`,
      `  arrows: ${arrows},`,
      `  pagination: ${pagination},`,
      "}).mount();",
    ];
    code.textContent = lines.join("\n");
  }

  restoreConfigStatus(state = {})
  {
    const key = state.configStatusKey || this.configStatusKey || "configStatusInitial";
    this.configStatusKey = key;
    this.setStatus("config-status", this.locale.text(key));
  }

  restoreThemeStatus(state = {})
  {
    const key = state.themeStatusKey || this.themeStatusKey || "themeStatusInitial";
    this.themeStatusKey = key;
    if (key === "themePaletteApplied") {
      this.setStatus(
        "tema-status",
        this.locale.format("themePaletteApplied", { name: this.paletteLabel() })
      );
      return;
    }
    this.setStatus("tema-status", this.locale.text(key));
  }

  readPerPage()
  {
    const value = Number(this.el("perpage-count")?.value || 3);
    return [1, 2, 3].includes(value) ? value : 3;
  }

  // ---------------- Theme ----------------
  applyPalette({ announce = false } = {})
  {
    if (!this.root) return;
    const palette = SPLIDE_PALETTES[this.palette] || SPLIDE_PALETTES.blue;
    this.root.style.setProperty("--ez-sp-accent", palette.accent);
    this.root.style.setProperty("--ez-sp-accent-strong", palette.strong);
    this.root.style.setProperty("--ez-sp-accent-soft", palette.soft);
    this.root.style.setProperty("--ez-sp-accent-border", palette.border);
    this.root.style.setProperty("--ez-sp-accent-ring", palette.ring);
    this.root.dataset.spPalette = this.palette;

    const active = this.el("tema-palette-active");
    if (active) active.textContent = this.paletteLabel();

    if (announce) {
      this.themeStatusKey = "themePaletteApplied";
      this.setStatus(
        "tema-status",
        this.locale.format("themePaletteApplied", { name: this.paletteLabel() })
      );
    }
  }

  updateThemeStatusInitial()
  {
    this.setStatus("tema-status", this.locale.text("themeStatusInitial"));
  }

  isDarkSite()
  {
    const root = document.documentElement;
    return root.getAttribute("data-theme") === "dark" || root.classList.contains("dark");
  }

  updateThemeSiteStatus()
  {
    const themeLabel = this.locale.text(this.isDarkSite() ? "dark" : "light");
    this.setStatus("tema-site", this.locale.format("themeSiteLabel", { theme: themeLabel }));
  }

  // ---------------- Control events ----------------
  bindControlEvents()
  {
    const on = (id, event, handler) => {
      const element = this.el(id);
      if (element) element.addEventListener(event, handler);
    };

    on("dasar-prev", "click", () => this.instances.basic?.go("<"));
    on("dasar-next", "click", () => this.instances.basic?.go(">"));

    on("autoplay-toggle", "click", () => {
      const instance = this.instances.autoplay;
      const auto = instance?.Components?.Autoplay;
      if (!auto) return;
      if (auto.isPaused && auto.isPaused()) {
        auto.play();
      } else if (typeof auto.pause === "function") {
        this.autoplayStopped = true;
        auto.pause(true);
      }
    });

    on("perpage-count", "change", () => {
      const instance = this.instances.perpage;
      const start = instance ? instance.index : 0;
      this.buildPerPage(start);
    });
    on("perpage-prev", "click", () => this.instances.perpage?.go("<"));
    on("perpage-next", "click", () => this.instances.perpage?.go(">"));

    on("thumbnail-prev", "click", () => this.instances.main?.go("<"));
    on("thumbnail-next", "click", () => this.instances.main?.go(">"));

    on("vertical-prev", "click", () => this.instances.vertical?.go("<"));
    on("vertical-next", "click", () => this.instances.vertical?.go(">"));

    on("fade-prev", "click", () => this.instances.fade?.go("<"));
    on("fade-next", "click", () => this.instances.fade?.go(">"));

    on("drag-prev", "click", () => this.instances.drag?.go("<"));
    on("drag-next", "click", () => this.instances.drag?.go(">"));

    on("api-prev", "click", () => this.runApi("prev"));
    on("api-next", "click", () => this.runApi("next"));
    on("api-first", "click", () => this.runApi("first"));
    on("api-last", "click", () => this.runApi("last"));

    ["config-type", "config-perpage", "config-gap", "config-arrows", "config-pagination"].forEach((id) => {
      on(id, "change", () => {
        this.updateConfigCode();
        this.configStatusKey = "configUpdated";
        this.setStatus("config-status", this.locale.text("configUpdated"));
      });
    });
    on("config-apply", "click", () => {
      const instance = this.instances.config;
      const start = instance ? instance.index : 0;
      this.buildConfig(start);
      this.configStatusKey = "configApplied";
      this.setStatus("config-status", this.locale.text("configApplied"));
    });
    on("config-reset", "click", () => {
      this.syncConfigControls();
      this.buildConfig(0);
      this.configStatusKey = "configResetDone";
      this.setStatus("config-status", this.locale.text("configResetDone"));
    });

    on("tema-palette", "change", () => {
      const select = this.el("tema-palette");
      this.palette = select && SPLIDE_PALETTES[select.value] ? select.value : "blue";
      this.applyPalette({ announce: true });
    });
    on("tema-theme-toggle", "click", () => {
      const themeToggle = this.el("theme-toggle");
      if (themeToggle) {
        themeToggle.click();
      } else {
        const root = document.documentElement;
        const dark = root.getAttribute("data-theme") === "dark";
        root.setAttribute("data-theme", dark ? "light" : "dark");
        root.classList.toggle("dark", !dark);
        document.dispatchEvent(new CustomEvent("eaz:themechange", { detail: { theme: dark ? "light" : "dark" } }));
        this.updateThemeSiteStatus();
      }
    });
  }
}

if (document.readyState === "loading") {
  document.addEventListener("DOMContentLoaded", () => new SplideController().init());
} else {
  new SplideController().init();
}
