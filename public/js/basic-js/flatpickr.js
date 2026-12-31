/*
 * @author    [EazZy Studio]
 * @copyright Copyright (c) [2025] [EazZy Studio]
 * @license   https://opensource.org/licenses/MIT MIT License
 */

const FLATPICKR_TEXT = {
  id: {
    copyLabel: "Salin",
    copied: "Tersalin!",
    copyFailed: "Gagal",
    copyCodeAria: "Salin kode",
    codeCopied: "Kode disalin ke clipboard.",
    copyError: "Gagal menyalin kode.",
    vendorMissing: "Library Flatpickr belum dimuat. Muat ulang halaman.",
    light: "Terang",
    dark: "Gelap",
    themeSiteLabel: "Tema situs: {theme}",
    themeSiteLight: "Tema situs: Terang",

    basicPlaceholder: "Pilih tanggal...",
    rangePlaceholder: "Pilih rentang tanggal...",
    timePlaceholder: "Pilih tanggal dan waktu...",
    multiplePlaceholder: "Pilih beberapa tanggal...",
    boundsPlaceholder: "Pilih tanggal dalam batas...",
    localePlaceholder: "Pilih tanggal...",
    configPlaceholder: "Pilih tanggal...",
    formNamePlaceholder: "Masukkan nama...",
    formDatePlaceholder: "Pilih tanggal...",
    apiPlaceholder: "Pilih tanggal...",
    themePlaceholder: "Pilih tanggal...",

    basicStatusInitial: "Belum ada tanggal dipilih.",
    basicSelected: "Tanggal dipilih: {value}",
    rangeStatusInitial: "Pilih tanggal mulai dan tanggal selesai.",
    rangeStart: "Tanggal mulai: {value}. Pilih tanggal selesai.",
    rangeSelected: "Rentang: {start} hingga {end}.",
    timeStatusInitial: "Pilih tanggal dan waktu.",
    timeSelected: "Tanggal & waktu dipilih: {value}",
    multipleStatusInitial: "Belum ada tanggal dipilih.",
    multipleSelected: "{n} tanggal dipilih: {items}",
    boundsStatusInitial: "Belum ada tanggal dipilih.",
    boundsSelected: "Tanggal valid dipilih: {value}",
    inlineStatusInitial: "Klik tanggal pada kalender inline.",
    inlineSelected: "Tanggal dipilih: {value}",
    localeStatusInitial: "Pilih tanggal untuk melihat format bahasa.",
    localeFormatId: "Format Indonesia: {value}",
    localeFormatEn: "Format Inggris: {value}",
    configStatusInitial: "Ubah opsi untuk memperbarui kode.",
    configUpdated: "Kode diperbarui.",
    configApplied: "Konfigurasi diterapkan.",
    configResetDone: "Konfigurasi diatur ulang.",
    configSelected: "Tanggal dipilih: {value}",
    formStatusReady: "Isi nama dan tanggal, lalu kirim formulir.",
    formNameRequired: "Nama wajib diisi.",
    formDateRequired: "Tanggal wajib dipilih.",
    formSubmitted: "Formulir berhasil dikirim.",
    formSuccess: "Terima kasih, {name}. Tanggal keberangkatan: {date}.",
    formResetDone: "Formulir diatur ulang.",
    apiStatusInitial: "Pilih operasi API untuk memulai.",
    apiSetDone: "setDate dipanggil dengan 2026-12-25.",
    apiClearDone: "clear() dipanggil.",
    apiOpenDone: "open() dipanggil.",
    apiCloseDone: "close() dipanggil.",
    apiFormatDone: "formatDate() menghasilkan: {value}",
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
    vendorMissing: "Flatpickr library is not loaded. Reload the page.",
    light: "Light",
    dark: "Dark",
    themeSiteLabel: "Site theme: {theme}",
    themeSiteLight: "Site theme: Light",

    basicPlaceholder: "Select a date...",
    rangePlaceholder: "Select a date range...",
    timePlaceholder: "Select a date and time...",
    multiplePlaceholder: "Select multiple dates...",
    boundsPlaceholder: "Select a date within bounds...",
    localePlaceholder: "Select a date...",
    configPlaceholder: "Select a date...",
    formNamePlaceholder: "Enter a name...",
    formDatePlaceholder: "Select a date...",
    apiPlaceholder: "Select a date...",
    themePlaceholder: "Select a date...",

    basicStatusInitial: "No date selected yet.",
    basicSelected: "Selected date: {value}",
    rangeStatusInitial: "Select a start date and an end date.",
    rangeStart: "Start date: {value}. Select an end date.",
    rangeSelected: "Range: {start} to {end}.",
    timeStatusInitial: "Select a date and time.",
    timeSelected: "Selected date & time: {value}",
    multipleStatusInitial: "No dates selected yet.",
    multipleSelected: "{n} dates selected: {items}",
    boundsStatusInitial: "No date selected yet.",
    boundsSelected: "Valid date selected: {value}",
    inlineStatusInitial: "Click a date on the inline calendar.",
    inlineSelected: "Selected date: {value}",
    localeStatusInitial: "Select a date to see the language format.",
    localeFormatId: "Indonesian format: {value}",
    localeFormatEn: "English format: {value}",
    configStatusInitial: "Change options to update the code.",
    configUpdated: "Code updated.",
    configApplied: "Configuration applied.",
    configResetDone: "Configuration reset.",
    configSelected: "Selected date: {value}",
    formStatusReady: "Fill in the name and date, then submit the form.",
    formNameRequired: "Name is required.",
    formDateRequired: "A date is required.",
    formSubmitted: "Form submitted successfully.",
    formSuccess: "Thank you, {name}. Departure date: {date}.",
    formResetDone: "Form reset.",
    apiStatusInitial: "Choose an API operation to start.",
    apiSetDone: "setDate called with 2026-12-25.",
    apiClearDone: "clear() called.",
    apiOpenDone: "open() called.",
    apiCloseDone: "close() called.",
    apiFormatDone: "formatDate() returned: {value}",
    themeStatusInitial: "Theme settings are ready.",
    themePaletteApplied: "{name} palette applied.",
    paletteBlue: "Blue",
    paletteEmerald: "Emerald",
    paletteRose: "Rose",
  },
};

const FLATPICKR_LOCALES = {
  id: {
    weekdays: {
      shorthand: ["Min", "Sen", "Sel", "Rab", "Kam", "Jum", "Sab"],
      longhand: ["Minggu", "Senin", "Selasa", "Rabu", "Kamis", "Jumat", "Sabtu"],
    },
    months: {
      shorthand: ["Jan", "Feb", "Mar", "Apr", "Mei", "Jun", "Jul", "Agu", "Sep", "Okt", "Nov", "Des"],
      longhand: [
        "Januari", "Februari", "Maret", "April", "Mei", "Juni",
        "Juli", "Agustus", "September", "Oktober", "November", "Desember",
      ],
    },
    daysInMonth: [31, 28, 31, 30, 31, 30, 31, 31, 30, 31, 30, 31],
    firstDayOfWeek: 1,
    ordinal(nth) {
      return String(nth);
    },
    rangeSeparator: " hingga ",
    weekAbbreviation: "Mg",
    scrollTitle: "Gulir untuk menambah",
    toggleTitle: "Klik untuk beralih",
    amPM: ["AM", "PM"],
    yearAriaLabel: "Tahun",
    monthAriaLabel: "Bulan",
    hourAriaLabel: "Jam",
    minuteAriaLabel: "Menit",
  },
  en: {
    weekdays: {
      shorthand: ["Sun", "Mon", "Tue", "Wed", "Thu", "Fri", "Sat"],
      longhand: ["Sunday", "Monday", "Tuesday", "Wednesday", "Thursday", "Friday", "Saturday"],
    },
    months: {
      shorthand: ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"],
      longhand: [
        "January", "February", "March", "April", "May", "June",
        "July", "August", "September", "October", "November", "December",
      ],
    },
    daysInMonth: [31, 28, 31, 30, 31, 30, 31, 31, 30, 31, 30, 31],
    firstDayOfWeek: 0,
    ordinal(nth) {
      const s = nth % 100;
      if (s > 3 && s < 21) return "th";
      switch (nth % 10) {
        case 1: return "st";
        case 2: return "nd";
        case 3: return "rd";
        default: return "th";
      }
    },
    rangeSeparator: " to ",
    weekAbbreviation: "Wk",
    scrollTitle: "Scroll to increment",
    toggleTitle: "Click to toggle",
    amPM: ["AM", "PM"],
    yearAriaLabel: "Year",
    monthAriaLabel: "Month",
    hourAriaLabel: "Hour",
    minuteAriaLabel: "Minute",
  },
};

const FLATPICKR_PALETTES = {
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

class FlatpickrLocale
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
    const table = FLATPICKR_TEXT[this.lang] || FLATPICKR_TEXT.id;
    return table[key] ?? FLATPICKR_TEXT.id[key] ?? key;
  }

  format(key, params = {})
  {
    return String(this.text(key)).replace(/\{(\w+)\}/g, (match, name) => {
      return Object.prototype.hasOwnProperty.call(params, name) ? String(params[name]) : match;
    });
  }
}

class FlatpickrToast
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
    this.region.className = "ez-flatpickr-page-toast-region";
    this.region.setAttribute("aria-live", "polite");
    this.root.appendChild(this.region);
  }

  show(message, type = "info")
  {
    if (!this.region) return;
    const toast = document.createElement("p");
    toast.className = "ez-flatpickr-page-toast";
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

class FlatpickrClipboard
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

class FlatpickrTocSpy
{
  constructor()
  {
    this.links = [];
    this.sectionMap = new Map();
  }

  init()
  {
    this.links = Array.from(document.querySelectorAll(".ez-flatpickr-toc-link")).filter((link) => {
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

class FlatpickrController
{
  constructor()
  {
    this.locale = new FlatpickrLocale();
    this.root = document.querySelector("main.ez-flatpickr");
    this.toast = new FlatpickrToast(this.root);
    this.tocSpy = new FlatpickrTocSpy();
    this.copyButtons = Array.from(document.querySelectorAll(".ez-flatpickr-copy-btn"));
    this.instances = {};

    this.palette = "blue";
    this.timeFormat = "24";
    this.localeDemoLang = this.locale.lang;
    this.config = {
      mode: "single",
      enableTime: false,
      weekNumbers: false,
      altInput: true,
    };
    this.apiOperation = null;
    this.ready = false;
  }

  async init()
  {
    window.flatpickrController = this;
    this.toast.init();
    this.tocSpy.init();
    this.bindCopyButtons();
    this.bindGlobalEvents();
    this.bindControlEvents();
    this.readConfigControls();
    this.syncLocaleSelect();

    const vendorReady = await this.waitForVendor();
    if (!vendorReady) {
      this.toast.show(this.locale.text("vendorMissing"), "error");
    }

    this.localizePlaceholders();
    this.applyStaticText();
    this.applyLocaleView({});

    window.setTimeout(() => {
      if (window.lucide && typeof window.lucide.createIcons === "function") {
        window.lucide.createIcons();
      }
    }, 0);

    this.ready = true;
  }

  waitForVendor(timeoutMs = 6000)
  {
    if (typeof window.flatpickr === "function") return Promise.resolve(true);

    return new Promise((resolve) => {
      const startedAt = Date.now();
      const timer = window.setInterval(() => {
        if (typeof window.flatpickr === "function") {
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
    return typeof window.flatpickr === "function";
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
          await FlatpickrClipboard.write(text);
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
      this.localeDemoLang = this.locale.lang;
      this.syncLocaleSelect();
      const preserved = this.captureAllDates();
      this.applyLocaleView(preserved);
    });

    document.addEventListener("eaz:themechange", () => {
      this.updateThemeSiteStatus();
    });
  }

  // ---------------- Locale ----------------
  applyStaticText()
  {
    document.querySelectorAll("[data-flatpickr-text]").forEach((element) => {
      element.textContent = this.locale.text(element.dataset.flatpickrText);
    });
  }

  localizePlaceholders()
  {
    document.querySelectorAll("[data-flatpickr-placeholder]").forEach((input) => {
      const key = input.dataset.flatpickrPlaceholder;
      input.setAttribute("placeholder", this.locale.text(key));
      input.setAttribute("translate", "no");
    });
  }

  syncLocaleSelect()
  {
    const select = this.el("lokal-select");
    if (select) select.value = this.localeDemoLang;
  }

  localeData(lang = this.locale.lang)
  {
    return FLATPICKR_LOCALES[lang] || FLATPICKR_LOCALES.id;
  }

  applyLocaleView(preserved = {})
  {
    this.localizePlaceholders();
    this.applyStaticText();
    this.buildAllInstances(preserved);
    this.refreshCopyButtonLabels();
    this.applyPalette({ announce: false });
    this.updateThemeSiteStatus();
    this.updateConfigCode();
    this.updateLocaleCode();
    this.updateTimeCode();
    this.updateAllStatuses();
  }

  // ---------------- Flatpickr helpers ----------------
  createInstance(key, inputId, options, savedDates = [])
  {
    if (!this.hasVendor()) return null;
    const input = this.el(inputId);
    if (!input) return null;

    if (input._flatpickr && typeof input._flatpickr.destroy === "function") {
      try {
        input._flatpickr.destroy();
      } catch (error) {
        // abaikan instance lama yang sudah tidak valid
      }
    }

    if (inputId === "fp-inline") {
      input.innerHTML = "";
    } else {
      input.removeAttribute("value");
      input.value = "";
      input.removeAttribute("readonly");
    }
    input.setAttribute("translate", "no");

    const config = Object.assign(
      {
        locale: this.localeData(),
        disableMobile: true,
        appendTo: this.root,
        altInputClass: "ez-flatpickr-input",
        onReady: (selectedDates, dateStr, instance) => {
          if (instance.calendarContainer) {
            instance.calendarContainer.classList.add("ez-flatpickr-calendar");
            instance.calendarContainer.setAttribute("translate", "no");
            instance.calendarContainer.setAttribute("data-fp-palette", this.palette);
          }
          if (instance.altInput) {
            instance.altInput.setAttribute("translate", "no");
            instance.altInput.setAttribute("data-flatpickr-alt", key);
          }
        },
      },
      options
    );

    const instance = window.flatpickr(input, config);
    if (!instance) return null;
    if (instance.calendarContainer) {
      instance.calendarContainer.classList.add("ez-flatpickr-calendar");
      instance.calendarContainer.setAttribute("translate", "no");
      instance.calendarContainer.setAttribute("data-fp-palette", this.palette);
    }
    this.instances[key] = instance;

    if (Array.isArray(savedDates) && savedDates.length) {
      try {
        const mode = instance.config?.mode;
        const value = mode === "multiple" || mode === "range" ? savedDates : savedDates[0];
        instance.setDate(value, false);
      } catch (error) {
        // abaikan bila tanggal lama tidak valid
      }
    }

    return instance;
  }

  destroyAllInstances()
  {
    Object.entries(this.instances).forEach(([key, instance]) => {
      if (instance && typeof instance.destroy === "function") {
        try {
          instance.destroy();
        } catch (error) {
          // abaikan
        }
      }
      if (key === "inline") {
        const host = this.el("fp-inline");
        if (host) host.innerHTML = "";
      }
    });
    this.instances = {};
  }

  captureAllDates()
  {
    const saved = {};
    Object.entries(this.instances).forEach(([key, instance]) => {
      if (!instance) return;
      const dates = Array.isArray(instance.selectedDates)
        ? instance.selectedDates.map((date) => new Date(date.getTime()))
        : [];
      if (dates.length) saved[key] = dates;
    });
    return saved;
  }

  buildAllInstances(saved = {})
  {
    this.apiOperation = null;
    this.destroyAllInstances();
    if (!this.hasVendor()) {
      this.resetApiView();
      this.updateConfigCode();
      this.updateLocaleCode();
      this.updateTimeCode();
      this.updateThemeSiteStatus();
      return;
    }

    this.buildBasic(saved.basic);
    this.buildRange(saved.range);
    this.buildDateTime(saved.datetime);
    this.buildMultiple(saved.multiple);
    this.buildBounds(saved.bounds);
    this.buildInline(saved.inline);
    this.buildLocaleDemo(saved.localeDemo);
    this.buildConfig(saved.config);
    this.buildForm(saved.form);
    this.buildApi(saved.api);
    this.buildTheme(saved.theme);
  }

  isSameDay(a, b)
  {
    return a && b && a.getFullYear() === b.getFullYear()
      && a.getMonth() === b.getMonth()
      && a.getDate() === b.getDate();
  }

  formatDisplay(instance, date, withTime = false)
  {
    if (!instance || !date) return "";
    const format = withTime
      ? (this.timeFormat === "24" ? "j F Y H:i" : "j F Y h:i K")
      : "j F Y";
    try {
      return instance.formatDate(date, format);
    } catch (error) {
      return "";
    }
  }

  displayForLocale(instance, date, lang)
  {
    if (!instance || !date) return "";
    const format = lang === "en" ? "l, F j, Y" : "l, j F Y";
    try {
      return instance.formatDate(date, format);
    } catch (error) {
      return "";
    }
  }

  setStatus(id, message, isError = false)
  {
    const element = this.el(id);
    if (!element) return;
    element.textContent = message;
    element.classList.toggle("is-error", Boolean(isError));
  }

  // ---------------- Instance builders ----------------
  buildBasic(saved)
  {
    const instance = this.createInstance("basic", "fp-basic", {
      dateFormat: "Y-m-d",
      altInput: true,
      altFormat: "j F Y",
      onChange: (dates, dateStr, inst) => this.updateBasicStatus(dates, inst),
    }, saved);
    if (instance) instance.calendarContainer?.setAttribute("data-fp-key", "basic");
  }

  buildRange(saved)
  {
    const instance = this.createInstance("range", "fp-range", {
      mode: "range",
      dateFormat: "Y-m-d",
      altInput: true,
      altFormat: "j F Y",
      conjunction: " ",
      onChange: (dates, dateStr, inst) => this.updateRangeStatus(dates, inst),
    }, saved);
    if (instance) instance.calendarContainer?.setAttribute("data-fp-key", "range");
  }

  buildDateTime(saved)
  {
    const is24 = this.timeFormat === "24";
    const instance = this.createInstance("datetime", "fp-datetime", {
      enableTime: true,
      time_24hr: is24,
      minuteIncrement: 5,
      dateFormat: "Y-m-d H:i",
      altInput: true,
      altFormat: is24 ? "j F Y H:i" : "j F Y h:i K",
      onChange: (dates, dateStr, inst) => this.updateTimeStatus(dates, inst),
    }, saved);
    if (instance) instance.calendarContainer?.setAttribute("data-fp-key", "datetime");
  }

  buildMultiple(saved)
  {
    const instance = this.createInstance("multiple", "fp-multiple", {
      mode: "multiple",
      dateFormat: "Y-m-d",
      altInput: true,
      altFormat: "j F Y",
      conjunction: ", ",
      onChange: (dates, dateStr, inst) => this.updateMultipleStatus(dates, inst),
    }, saved);
    if (instance) instance.calendarContainer?.setAttribute("data-fp-key", "multiple");
  }

  buildBounds(saved)
  {
    const instance = this.createInstance("bounds", "fp-bounds", {
      minDate: "2026-01-01",
      maxDate: "2026-12-31",
      disable: [{ from: "2026-12-20", to: "2026-12-26" }],
      dateFormat: "Y-m-d",
      altInput: true,
      altFormat: "j F Y",
      onChange: (dates, dateStr, inst) => this.updateBoundsStatus(dates, inst),
    }, saved);
    if (instance) instance.calendarContainer?.setAttribute("data-fp-key", "bounds");
  }

  buildInline(saved)
  {
    const host = this.el("fp-inline");
    if (!host) return;
    const instance = this.createInstance("inline", "fp-inline", {
      inline: true,
      appendTo: host,
      dateFormat: "Y-m-d",
      onChange: (dates, dateStr, inst) => this.updateInlineStatus(dates, inst),
    }, saved);
    if (instance) instance.calendarContainer?.setAttribute("data-fp-key", "inline");
  }

  buildLocaleDemo(saved)
  {
    const instance = this.createInstance("localeDemo", "fp-locale", {
      locale: this.localeData(this.localeDemoLang),
      dateFormat: "Y-m-d",
      altInput: true,
      altFormat: this.localeDemoLang === "en" ? "l, F j, Y" : "l, j F Y",
      onChange: (dates, dateStr, inst) => this.updateLocaleStatus(dates, inst),
    }, saved);
    if (instance) instance.calendarContainer?.setAttribute("data-fp-key", "locale");
  }

  buildConfig(saved)
  {
    const { mode, enableTime, weekNumbers, altInput } = this.config;
    const withTime = Boolean(enableTime);
    const options = {
      mode,
      enableTime: withTime,
      weekNumbers: Boolean(weekNumbers),
      dateFormat: withTime ? "Y-m-d H:i" : "Y-m-d",
      altInput: Boolean(altInput),
      onChange: (dates, dateStr, inst) => this.updateConfigStatus(dates, inst),
    };
    if (altInput) options.altFormat = withTime ? "j F Y H:i" : "j F Y";
    const instance = this.createInstance("config", "fp-config", options, saved);
    if (instance) instance.calendarContainer?.setAttribute("data-fp-key", "config");
  }

  buildForm(saved)
  {
    const instance = this.createInstance("form", "fp-form-date", {
      dateFormat: "Y-m-d",
      altInput: true,
      altFormat: "j F Y",
    }, saved);
    if (instance) instance.calendarContainer?.setAttribute("data-fp-key", "form");
  }

  buildApi(saved)
  {
    const instance = this.createInstance("api", "fp-api", {
      dateFormat: "Y-m-d",
      altInput: true,
      altFormat: "j F Y",
    }, saved);
    if (instance) instance.calendarContainer?.setAttribute("data-fp-key", "api");
  }

  buildTheme(saved)
  {
    const instance = this.createInstance("theme", "fp-theme", {
      dateFormat: "Y-m-d",
      altInput: true,
      altFormat: "j F Y",
    }, saved);
    if (instance) instance.calendarContainer?.setAttribute("data-fp-key", "theme");
  }

  // ---------------- Status updates ----------------
  updateBasicStatus(dates, instance = this.instances.basic)
  {
    const output = this.el("dasar-value");
    const selected = dates && dates.length ? dates[0] : null;
    if (output) {
      output.textContent = selected && instance
        ? instance.formatDate(selected, "Y-m-d")
        : "-";
    }
    if (!selected || !instance) {
      this.setStatus("dasar-status", this.locale.text("basicStatusInitial"));
      return;
    }
    this.setStatus(
      "dasar-status",
      this.locale.format("basicSelected", { value: this.formatDisplay(instance, selected) })
    );
  }

  updateRangeStatus(dates, instance = this.instances.range)
  {
    if (!dates || !dates.length || !instance) {
      this.setStatus("rentang-status", this.locale.text("rangeStatusInitial"));
      return;
    }
    if (dates.length === 1) {
      this.setStatus(
        "rentang-status",
        this.locale.format("rangeStart", { value: this.formatDisplay(instance, dates[0]) })
      );
      return;
    }
    this.setStatus(
      "rentang-status",
      this.locale.format("rangeSelected", {
        start: this.formatDisplay(instance, dates[0]),
        end: this.formatDisplay(instance, dates[dates.length - 1]),
      })
    );
  }

  updateTimeStatus(dates, instance = this.instances.datetime)
  {
    if (!dates || !dates.length || !instance) {
      this.setStatus("waktu-status", this.locale.text("timeStatusInitial"));
      return;
    }
    this.setStatus(
      "waktu-status",
      this.locale.format("timeSelected", { value: this.formatDisplay(instance, dates[0], true) })
    );
  }

  updateMultipleStatus(dates, instance = this.instances.multiple)
  {
    if (!dates || !dates.length || !instance) {
      this.setStatus("multiple-status", this.locale.text("multipleStatusInitial"));
      return;
    }
    const items = dates.map((date) => this.formatDisplay(instance, date)).join(", ");
    this.setStatus(
      "multiple-status",
      this.locale.format("multipleSelected", { n: dates.length, items })
    );
  }

  updateBoundsStatus(dates, instance = this.instances.bounds)
  {
    if (!dates || !dates.length || !instance) {
      this.setStatus("batas-status", this.locale.text("boundsStatusInitial"));
      return;
    }
    this.setStatus(
      "batas-status",
      this.locale.format("boundsSelected", { value: this.formatDisplay(instance, dates[0]) })
    );
  }

  updateInlineStatus(dates, instance = this.instances.inline)
  {
    const output = this.el("inline-value");
    const selected = dates && dates.length ? dates[0] : null;
    if (output) {
      output.textContent = selected && instance ? instance.formatDate(selected, "Y-m-d") : "-";
    }
    if (!selected || !instance) {
      this.setStatus("inline-status", this.locale.text("inlineStatusInitial"));
      return;
    }
    this.setStatus(
      "inline-status",
      this.locale.format("inlineSelected", { value: this.formatDisplay(instance, selected) })
    );
  }

  updateLocaleStatus(dates, instance = this.instances.localeDemo)
  {
    if (!dates || !dates.length || !instance) {
      this.setStatus("lokal-status", this.locale.text("localeStatusInitial"));
      return;
    }
    const value = this.displayForLocale(instance, dates[0], this.localeDemoLang);
    const key = this.localeDemoLang === "en" ? "localeFormatEn" : "localeFormatId";
    this.setStatus("lokal-status", this.locale.format(key, { value }));
  }

  updateConfigStatus(dates, instance = this.instances.config)
  {
    const selected = dates && dates.length ? dates : [];
    if (!selected.length || !instance) {
      this.setStatus("config-status", this.locale.text("configStatusInitial"));
      return;
    }
    const withTime = Boolean(instance.config?.enableTime);
    const items = selected.map((date) => {
      const format = withTime
        ? (instance.config?.time_24hr ? "j F Y H:i" : "j F Y h:i K")
        : "j F Y";
      try {
        return instance.formatDate(date, format);
      } catch (error) {
        return "";
      }
    }).filter(Boolean);
    if (items.length) {
      this.setStatus("config-status", this.locale.format("configSelected", { value: items.join(", ") }));
    }
  }

  updateAllStatuses()
  {
    this.updateBasicStatus(this.instances.basic?.selectedDates, this.instances.basic);
    this.updateRangeStatus(this.instances.range?.selectedDates, this.instances.range);
    this.updateTimeStatus(this.instances.datetime?.selectedDates, this.instances.datetime);
    this.updateMultipleStatus(this.instances.multiple?.selectedDates, this.instances.multiple);
    this.updateBoundsStatus(this.instances.bounds?.selectedDates, this.instances.bounds);
    this.updateInlineStatus(this.instances.inline?.selectedDates, this.instances.inline);
    this.updateLocaleStatus(this.instances.localeDemo?.selectedDates, this.instances.localeDemo);
    this.updateConfigStatus(this.instances.config?.selectedDates, this.instances.config);
    this.resetFormView();
    this.resetApiView();
    this.updateThemeStatusInitial();
    this.updateThemeSiteStatus();
  }

  // ---------------- Code previews ----------------
  updateTimeCode()
  {
    const code = this.el("code-waktu");
    if (!code) return;
    const is24 = this.timeFormat === "24";
    const lines = [
      'flatpickr("#fp-datetime", {',
      "  enableTime: true,",
      `  time_24hr: ${is24},`,
      "  minuteIncrement: 5,",
      '  dateFormat: "Y-m-d H:i",',
      "  altInput: true,",
      `  altFormat: "${is24 ? "j F Y H:i" : "j F Y h:i K"}",`,
      `  locale: "${this.locale.lang}",`,
      "  disableMobile: true,",
      "});",
    ];
    code.textContent = lines.join("\n");
  }

  updateLocaleCode()
  {
    const code = this.el("code-lokal");
    if (!code) return;
    const lang = this.localeDemoLang;
    const locale = this.localeData(lang);
    const name = lang === "en" ? "English" : "Indonesian";
    const lines = [
      `const ${name} = {`,
      "  weekdays: {",
      `    shorthand: ${JSON.stringify(locale.weekdays.shorthand)},`,
      `    longhand: ${JSON.stringify(locale.weekdays.longhand)},`,
      "  },",
      "  months: {",
      `    shorthand: ${JSON.stringify(locale.months.shorthand)},`,
      `    longhand: ${JSON.stringify(locale.months.longhand)},`,
      "  },",
      `  firstDayOfWeek: ${locale.firstDayOfWeek},`,
      `  rangeSeparator: ${JSON.stringify(locale.rangeSeparator)},`,
      `  weekAbbreviation: ${JSON.stringify(locale.weekAbbreviation)},`,
      `  scrollTitle: ${JSON.stringify(locale.scrollTitle)},`,
      `  toggleTitle: ${JSON.stringify(locale.toggleTitle)},`,
      "};",
      "",
      'flatpickr("#fp-locale", {',
      `  locale: ${name},`,
      "  altInput: true,",
      `  altFormat: "${lang === "en" ? "l, F j, Y" : "l, j F Y"}",`,
      '  dateFormat: "Y-m-d",',
      "  disableMobile: true,",
      "});",
    ];
    code.textContent = lines.join("\n");
  }

  updateConfigCode()
  {
    const code = this.el("config-code");
    if (!code) return;
    const { mode, enableTime, weekNumbers, altInput } = this.config;
    const withTime = Boolean(enableTime);
    const lines = [
      'flatpickr("#fp-config", {',
      `  mode: "${mode}",`,
      `  enableTime: ${withTime},`,
      `  weekNumbers: ${Boolean(weekNumbers)},`,
      `  dateFormat: "${withTime ? "Y-m-d H:i" : "Y-m-d"}",`,
      `  altInput: ${Boolean(altInput)},`,
    ];
    if (altInput) {
      lines.push(`  altFormat: "${withTime ? "j F Y H:i" : "j F Y"}",`);
    }
    lines.push(`  locale: "${this.locale.lang}",`);
    lines.push("  disableMobile: true,");
    lines.push("});");
    code.textContent = lines.join("\n");
  }

  // ---------------- Control events ----------------
  bindControlEvents()
  {
    const on = (id, event, handler) => {
      const element = this.el(id);
      if (element) element.addEventListener(event, handler);
    };

    on("dasar-today", "click", () => {
      const instance = this.instances.basic;
      if (!instance) return;
      instance.setDate(new Date(), true);
      this.updateBasicStatus(instance.selectedDates, instance);
    });
    on("dasar-clear", "click", () => {
      const instance = this.instances.basic;
      if (!instance) return;
      instance.clear();
      this.updateBasicStatus(instance.selectedDates, instance);
    });

    on("rentang-clear", "click", () => {
      const instance = this.instances.range;
      if (!instance) return;
      instance.clear();
      this.updateRangeStatus(instance.selectedDates, instance);
    });

    on("waktu-format", "change", () => {
      const select = this.el("waktu-format");
      this.timeFormat = select && select.value === "12" ? "12" : "24";
      const instance = this.instances.datetime;
      const saved = instance?.selectedDates
        ? instance.selectedDates.map((date) => new Date(date.getTime()))
        : [];
      this.buildDateTime(saved);
      this.updateTimeStatus(this.instances.datetime?.selectedDates, this.instances.datetime);
      this.updateTimeCode();
    });
    on("waktu-clear", "click", () => {
      const instance = this.instances.datetime;
      if (!instance) return;
      instance.clear();
      this.updateTimeStatus(instance.selectedDates, instance);
    });

    on("multiple-clear", "click", () => {
      const instance = this.instances.multiple;
      if (!instance) return;
      instance.clear();
      this.updateMultipleStatus(instance.selectedDates, instance);
    });

    on("batas-valid", "click", () => {
      const instance = this.instances.bounds;
      if (!instance) return;
      instance.setDate("2026-12-10", true);
      this.updateBoundsStatus(instance.selectedDates, instance);
    });
    on("batas-clear", "click", () => {
      const instance = this.instances.bounds;
      if (!instance) return;
      instance.clear();
      this.updateBoundsStatus(instance.selectedDates, instance);
    });

    on("inline-select", "click", () => {
      const instance = this.instances.inline;
      if (!instance) return;
      instance.setDate("2026-12-25", true);
      this.updateInlineStatus(instance.selectedDates, instance);
    });
    on("inline-clear", "click", () => {
      const instance = this.instances.inline;
      if (!instance) return;
      instance.clear();
      this.updateInlineStatus(instance.selectedDates, instance);
    });

    on("lokal-select", "change", () => {
      const select = this.el("lokal-select");
      this.localeDemoLang = select && select.value === "en" ? "en" : "id";
      const instance = this.instances.localeDemo;
      const saved = instance?.selectedDates
        ? instance.selectedDates.map((date) => new Date(date.getTime()))
        : [];
      this.buildLocaleDemo(saved);
      this.updateLocaleStatus(this.instances.localeDemo?.selectedDates, this.instances.localeDemo);
      this.updateLocaleCode();
    });
    on("lokal-clear", "click", () => {
      const instance = this.instances.localeDemo;
      if (!instance) return;
      instance.clear();
      this.updateLocaleStatus(instance.selectedDates, instance);
    });

    ["config-mode", "config-time", "config-week", "config-alt"].forEach((id) => {
      on(id, "change", () => {
        this.readConfigControls();
        this.updateConfigCode();
        this.setStatus("config-status", this.locale.text("configUpdated"));
      });
    });
    on("config-apply", "click", () => {
      const instance = this.instances.config;
      const saved = instance?.selectedDates
        ? instance.selectedDates.map((date) => new Date(date.getTime()))
        : [];
      this.readConfigControls();
      this.buildConfig(saved);
      this.updateConfigCode();
      this.setStatus("config-status", this.locale.text("configApplied"));
    });
    on("config-reset", "click", () => {
      const mode = this.el("config-mode");
      const time = this.el("config-time");
      const week = this.el("config-week");
      const alt = this.el("config-alt");
      if (mode) mode.value = "single";
      if (time) time.checked = false;
      if (week) week.checked = false;
      if (alt) alt.checked = true;
      this.readConfigControls();
      this.buildConfig([]);
      this.updateConfigCode();
      this.setStatus("config-status", this.locale.text("configResetDone"));
    });

    const form = this.el("fp-form");
    if (form) form.addEventListener("submit", (event) => this.submitForm(event));
    on("fp-form-reset", "click", () => this.resetForm());

    on("api-set", "click", () => this.runApi("set"));
    on("api-clear", "click", () => this.runApi("clear"));
    on("api-open", "click", () => this.runApi("open"));
    on("api-close", "click", () => this.runApi("close"));
    on("api-format", "click", () => this.runApi("format"));

    on("tema-palette", "change", () => {
      const select = this.el("tema-palette");
      this.palette = select && FLATPICKR_PALETTES[select.value] ? select.value : "blue";
      this.applyPalette({ announce: true });
    });
    on("tema-open", "click", () => {
      const instance = this.instances.theme;
      if (!instance) return;
      instance.open();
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

  // ---------------- Form ----------------
  resetFormView()
  {
    const box = this.el("fp-form-result-box");
    const result = this.el("fp-form-result");
    if (box) box.hidden = true;
    if (result) result.textContent = "";
    this.setStatus("fp-form-status", this.locale.text("formStatusReady"));
  }

  resetForm()
  {
    const form = this.el("fp-form");
    if (form) form.reset();
    const name = this.el("fp-form-name");
    if (name) name.value = "";
    const instance = this.instances.form;
    if (instance) instance.clear();
    const box = this.el("fp-form-result-box");
    const result = this.el("fp-form-result");
    if (box) box.hidden = true;
    if (result) result.textContent = "";
    this.setStatus("fp-form-status", this.locale.text("formResetDone"));
  }

  submitForm(event)
  {
    event.preventDefault();
    const form = this.el("fp-form");
    const nameInput = this.el("fp-form-name");
    const dateInput = this.instances.form ? this.el("fp-form-date") : null;
    if (!form || !nameInput) return;

    const name = nameInput.value.trim();
    const box = this.el("fp-form-result-box");
    const result = this.el("fp-form-result");
    if (box) box.hidden = true;
    if (result) result.textContent = "";

    if (!name) {
      this.setStatus("fp-form-status", this.locale.text("formNameRequired"), true);
      nameInput.focus();
      return;
    }

    const instance = this.instances.form;
    if (!instance || !dateInput || !dateInput.value) {
      this.setStatus("fp-form-status", this.locale.text("formDateRequired"), true);
      const target = instance?.altInput || dateInput;
      if (target && typeof target.focus === "function") target.focus();
      return;
    }

    const date = instance.selectedDates[0];
    const dateLabel = date ? this.formatDisplay(instance, date) : dateInput.value;
    if (result) {
      result.textContent = this.locale.format("formSuccess", { name, date: dateLabel });
    }
    if (box) box.hidden = false;
    this.setStatus("fp-form-status", this.locale.text("formSubmitted"));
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
    this.updateApiOutput({ operation: null, value: null });
    this.setStatus("api-status", this.locale.text("apiStatusInitial"));
  }

  runApi(operation)
  {
    const instance = this.instances.api;
    if (!instance) return;
    const input = this.el("fp-api");
    let payload = null;
    let statusKey = "apiStatusInitial";

    const apiFormat = this.locale.lang === "en" ? "l, F j, Y" : "l, j F Y";

    if (operation === "set") {
      instance.setDate("2026-12-25", true);
      const selected = instance.selectedDates[0];
      payload = {
        operation: "setDate",
        value: input ? input.value : "",
        display: selected ? instance.formatDate(selected, apiFormat) : "",
      };
      statusKey = "apiSetDone";
    } else if (operation === "clear") {
      instance.clear();
      payload = { operation: "clear", value: input ? input.value : "" };
      statusKey = "apiClearDone";
    } else if (operation === "open") {
      instance.open();
      payload = {
        operation: "open",
        value: input ? input.value : "",
        isOpen: Boolean(instance.isOpen),
      };
      statusKey = "apiOpenDone";
    } else if (operation === "close") {
      instance.close();
      payload = {
        operation: "close",
        value: input ? input.value : "",
        isOpen: Boolean(instance.isOpen),
      };
      statusKey = "apiCloseDone";
    } else if (operation === "format") {
      const base = instance.selectedDates[0] || new Date(2026, 11, 25);
      const formatted = instance.formatDate(base, apiFormat);
      payload = {
        operation: "formatDate",
        format: apiFormat,
        value: formatted,
      };
      statusKey = "apiFormatDone";
    }

    this.apiOperation = operation;
    if (payload) this.updateApiOutput(payload);
    this.setStatus("api-status", this.locale.format(statusKey, { value: payload?.value ?? "" }));
  }

  // ---------------- Config ----------------
  readConfigControls()
  {
    const modeSelect = this.el("config-mode");
    const mode = modeSelect ? modeSelect.value : "single";
    this.config = {
      mode: ["single", "range", "multiple"].includes(mode) ? mode : "single",
      enableTime: Boolean(this.el("config-time")?.checked),
      weekNumbers: Boolean(this.el("config-week")?.checked),
      altInput: Boolean(this.el("config-alt")?.checked),
    };
  }

  // ---------------- Theme ----------------
  applyPalette({ announce = false } = {})
  {
    if (!this.root) return;
    const palette = FLATPICKR_PALETTES[this.palette] || FLATPICKR_PALETTES.blue;
    this.root.style.setProperty("--ez-fp-accent", palette.accent);
    this.root.style.setProperty("--ez-fp-accent-strong", palette.strong);
    this.root.style.setProperty("--ez-fp-accent-soft", palette.soft);
    this.root.style.setProperty("--ez-fp-accent-border", palette.border);
    this.root.style.setProperty("--ez-fp-accent-ring", palette.ring);
    this.root.dataset.fpPalette = this.palette;
    document.querySelectorAll(".ez-flatpickr-calendar").forEach((calendar) => {
      calendar.setAttribute("data-fp-palette", this.palette);
    });
    if (announce) {
      const key = this.palette === "emerald"
        ? "paletteEmerald"
        : this.palette === "rose" ? "paletteRose" : "paletteBlue";
      this.setStatus(
        "tema-status",
        this.locale.format("themePaletteApplied", { name: this.locale.text(key) })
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
}

if (document.readyState === "loading") {
  document.addEventListener("DOMContentLoaded", () => new FlatpickrController().init());
} else {
  new FlatpickrController().init();
}
