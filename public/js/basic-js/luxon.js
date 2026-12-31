/*
 * @author    [EazZy Studio]
 * @copyright Copyright (c) [2025] [EazZy Studio]
 * @license   https://opensource.org/licenses/MIT MIT License
 */

const LUXON_TEXT = {
  id: {
    copyLabel: "Salin",
    copied: "Tersalin!",
    copyFailed: "Gagal",
    copyCodeAria: "Salin kode",
    codeCopied: "Kode disalin ke clipboard.",
    copyError: "Gagal menyalin kode.",
    vendorMissing: "Library Luxon belum dimuat. Muat ulang halaman.",
    light: "Terang",
    dark: "Gelap",
    themeSiteLabel: "Tema situs: {theme}",
    themeSiteLight: "Tema situs: Terang",

    clockPause: "Jeda",
    clockResume: "Lanjutkan",
    clockRefresh: "Perbarui",
    clockRunning: "Jam berjalan setiap detik.",
    clockPaused: "Jam dijeda. Klik Lanjutkan untuk memperbarui.",
    clockRefreshed: "Jam diperbarui ke waktu saat ini.",
    clockUpdated: "Tampilan jam diperbarui.",
    clockToggleAria: "Jeda atau lanjutkan jam",

    parsingSuccess: "Parsing berhasil.",
    parsingInvalid: "Nilai tidak dapat di-parse. Periksa format masukan.",

    zoneUpdated: "Konversi zona waktu diperbarui otomatis.",
    zoneInvalid: "Tanggal sumber tidak valid.",

    arithmeticUpdated: "Hasil aritmatika diperbarui otomatis.",
    arithmeticInvalid: "Masukkan jumlah hari dan jam yang valid.",

    relativeUpdated: "Hasil waktu relatif diperbarui.",
    relativeInvalid: "Selisih waktu tidak valid.",

    intervalValid: "Interval valid.",
    intervalInvalid: "Rentang tidak valid. Pastikan tanggal selesai setelah tanggal mulai.",
    yes: "Ya",
    no: "Tidak",
    unitDays: "hari",
    unitHours: "jam",

    localeUpdated: "Locale tampilan diperbarui.",

    playgroundUpdated: "Konfigurasi diperbarui.",
    playgroundResetDone: "Konfigurasi diatur ulang.",
    playgroundInvalid: "Token format tidak valid.",
    playgroundReset: "Atur Ulang",

    apiStatusInitial: "Pilih operasi API untuk memulai.",
    apiStartOf: "startOf('day') dipanggil.",
    apiPlus: "plus({ days: 7 }) dipanggil.",
    apiMinus: "minus({ hours: 2 }) dipanggil.",
    apiToUTC: "setZone('UTC') dipanggil.",
    apiToFormat: "toFormat() dengan locale halaman dipanggil.",
    apiToSQL: "toSQL() dipanggil.",
    apiResetDone: "Operasi API diatur ulang.",

    calendarPrevAria: "Bulan sebelumnya",
    calendarNextAria: "Bulan berikutnya",
    calendarSelected: "Tanggal terpilih: {date}.",
    calendarMonthChanged: "Menampilkan {month}.",

    paletteApplied: "Palet {name} diterapkan.",
    paletteIndigo: "Indigo",
    paletteBlue: "Biru",
    paletteEmerald: "Zamrud",
    paletteRose: "Mawar",
    paletteAmber: "Amar",
    themeReady: "Pengaturan tema siap digunakan.",
    themeToggle: "Ganti Tema",
    themePreviewLabel: "Pratinjau palet",
  },
  en: {
    copyLabel: "Copy",
    copied: "Copied!",
    copyFailed: "Failed",
    copyCodeAria: "Copy code",
    codeCopied: "Code copied to clipboard.",
    copyError: "Failed to copy code.",
    vendorMissing: "Luxon library is not loaded. Reload the page.",
    light: "Light",
    dark: "Dark",
    themeSiteLabel: "Site theme: {theme}",
    themeSiteLight: "Site theme: Light",

    clockPause: "Pause",
    clockResume: "Resume",
    clockRefresh: "Refresh",
    clockRunning: "The clock ticks every second.",
    clockPaused: "Clock paused. Click Resume to update.",
    clockRefreshed: "Clock refreshed to the current time.",
    clockUpdated: "Clock display updated.",
    clockToggleAria: "Pause or resume the clock",

    parsingSuccess: "Parsing succeeded.",
    parsingInvalid: "Value could not be parsed. Check the input format.",

    zoneUpdated: "Time zone conversion updated automatically.",
    zoneInvalid: "Source date is invalid.",

    arithmeticUpdated: "Arithmetic result updated automatically.",
    arithmeticInvalid: "Enter a valid number of days and hours.",

    relativeUpdated: "Relative time result updated.",
    relativeInvalid: "Invalid time offset.",

    intervalValid: "Interval is valid.",
    intervalInvalid: "Invalid range. Make sure the end date is after the start date.",
    yes: "Yes",
    no: "No",
    unitDays: "days",
    unitHours: "hours",

    localeUpdated: "Display locale updated.",

    playgroundUpdated: "Configuration updated.",
    playgroundResetDone: "Configuration reset.",
    playgroundInvalid: "Invalid format token.",
    playgroundReset: "Reset",

    apiStatusInitial: "Choose an API operation to start.",
    apiStartOf: "startOf('day') called.",
    apiPlus: "plus({ days: 7 }) called.",
    apiMinus: "minus({ hours: 2 }) called.",
    apiToUTC: "setZone('UTC') called.",
    apiToFormat: "toFormat() with the page locale called.",
    apiToSQL: "toSQL() called.",
    apiResetDone: "API operation reset.",

    calendarPrevAria: "Previous month",
    calendarNextAria: "Next month",
    calendarSelected: "Selected date: {date}.",
    calendarMonthChanged: "Showing {month}.",

    paletteApplied: "{name} palette applied.",
    paletteIndigo: "Indigo",
    paletteBlue: "Blue",
    paletteEmerald: "Emerald",
    paletteRose: "Rose",
    paletteAmber: "Amber",
    themeReady: "Theme settings are ready.",
    themeToggle: "Switch Theme",
    themePreviewLabel: "Palette preview",
  },
};

class LuxonLocale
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
    const pack = LUXON_TEXT[this.lang] || LUXON_TEXT.id;
    if (Object.prototype.hasOwnProperty.call(pack, key)) return pack[key];
    return LUXON_TEXT.id[key] || key;
  }

  format(key, params = {})
  {
    return String(this.text(key)).replace(/\{(\w+)\}/g, (match, name) => {
      return Object.prototype.hasOwnProperty.call(params, name) ? String(params[name]) : match;
    });
  }
}

class LuxonToast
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
    this.region.className = "ez-luxon-page-toast-region";
    this.region.setAttribute("aria-live", "polite");
    this.root.appendChild(this.region);
  }

  show(message, type = "info")
  {
    if (!this.region) return;
    const toast = document.createElement("p");
    toast.className = "ez-luxon-page-toast";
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

class LuxonClipboard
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

class LuxonTocSpy
{
  constructor()
  {
    this.links = [];
    this.sectionMap = new Map();
  }

  init()
  {
    this.links = Array.from(document.querySelectorAll(".ez-luxon-toc-link")).filter((link) => {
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

class LuxonController
{
  constructor()
  {
    this.locale = new LuxonLocale();
    this.root = document.querySelector("main.ez-luxon");
    this.toast = new LuxonToast(this.root);
    this.tocSpy = new LuxonTocSpy();
    this.copyButtons = Array.from(document.querySelectorAll(".ez-luxon-copy-btn"));

    this.clockRunning = true;
    this.clockTimer = null;

    this.relatifTouched = false;
    this.lokalisasiTouched = false;
    this.playgroundTouched = false;

    this.apiOperation = null;
    this.palette = "indigo";
    this.calendarYear = 2026;
    this.calendarMonth = 12;
    this.calendarSelected = { year: 2026, month: 12, day: 25 };

    this.ready = false;
  }

  async init()
  {
    window.luxonController = this;
    this.toast.init();
    this.tocSpy.init();
    this.bindCopyButtons();
    this.bindGlobalEvents();
    this.bindControls();
    this.syncAutoLocaleSelects();
    this.readInitialControls();

    const vendorReady = await this.waitForVendor();
    if (!vendorReady) {
      this.toast.show(this.locale.text("vendorMissing"), "error");
    }

    this.localizePlaceholders();
    this.applyStaticText();
    this.updateDynamicLabels();
    this.renderAll();

    this.startClock();

    window.setTimeout(() => {
      if (window.lucide && typeof window.lucide.createIcons === "function") {
        window.lucide.createIcons();
      }
    }, 0);

    this.ready = true;
  }

  waitForVendor(timeoutMs = 6000)
  {
    if (window.luxon && window.luxon.DateTime) return Promise.resolve(true);

    return new Promise((resolve) => {
      const startedAt = Date.now();
      const timer = window.setInterval(() => {
        if (window.luxon && window.luxon.DateTime) {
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
    return Boolean(window.luxon && window.luxon.DateTime);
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

  setStatus(id, message, isError = false)
  {
    const node = this.el(id);
    if (!node) return;
    node.textContent = message;
    node.classList.toggle("is-error", Boolean(isError));
  }

  siteLocale()
  {
    return this.locale.lang === "en" ? "en-US" : "id-ID";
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
          await LuxonClipboard.write(text);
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
      this.syncAutoLocaleSelects();
      this.localizePlaceholders();
      this.applyStaticText();
      this.updateDynamicLabels();
      this.renderAll();
    });

    document.addEventListener("eaz:themechange", () => {
      this.updateThemeSiteStatus();
    });
  }

  // ---------------- Locale ----------------
  applyStaticText()
  {
    document.querySelectorAll("[data-luxon-text]").forEach((element) => {
      element.textContent = this.locale.text(element.dataset.luxonText);
    });
  }

  localizePlaceholders()
  {
    document.querySelectorAll("[data-luxon-placeholder]").forEach((input) => {
      const key = input.dataset.luxonPlaceholder;
      input.setAttribute("placeholder", this.locale.text(key));
      input.setAttribute("translate", "no");
    });
  }

  updateDynamicLabels()
  {
    this.setText("tema-preview-label", this.locale.text("themePreviewLabel"));

    document.querySelectorAll("[data-luxon-dynamic]").forEach((element) => {
      const key = element.dataset.luxonDynamic;
      if (key === "clockToggle") {
        element.textContent = this.locale.text(this.clockRunning ? "clockPause" : "clockResume");
      } else if (key === "clockRefresh") {
        element.textContent = this.locale.text("clockRefresh");
      } else if (key === "playgroundReset") {
        element.textContent = this.locale.text("playgroundReset");
      } else if (key === "themeToggle") {
        element.textContent = this.locale.text("themeToggle");
      }
    });

    const toggle = this.el("dasar-toggle");
    if (toggle) toggle.setAttribute("aria-label", this.locale.text("clockToggleAria"));
    const prev = this.el("kalender-prev");
    if (prev) prev.setAttribute("aria-label", this.locale.text("calendarPrevAria"));
    const next = this.el("kalender-next");
    if (next) next.setAttribute("aria-label", this.locale.text("calendarNextAria"));
  }

  syncAutoLocaleSelects()
  {
    const site = this.siteLocale();
    const pairs = [
      ["relatif-locale", this.relatifTouched],
      ["lokalisasi-locale", this.lokalisasiTouched],
      ["playground-locale", this.playgroundTouched],
    ];
    pairs.forEach(([id, touched]) => {
      if (touched) return;
      const select = this.el(id);
      if (select) select.value = site;
    });
  }

  readInitialControls()
  {
    const palette = this.el("tema-palette");
    this.palette = palette && palette.value ? palette.value : "indigo";
    this.root?.setAttribute("data-palette", this.palette);
    this.refreshCopyButtonLabels();
  }

  // ---------------- Rendering ----------------
  renderAll()
  {
    this.renderClock();
    this.renderParsing();
    this.renderZones();
    this.renderArithmetic();
    this.renderRelative();
    this.renderInterval();
    this.renderLocaleView();
    this.renderPlayground();
    this.renderApi();
    this.renderCalendar();
    this.applyPalette({ announce: false });
    this.updateThemeSiteStatus();
  }

  // ---------------- Clock ----------------
  startClock()
  {
    window.clearInterval(this.clockTimer);
    if (!this.clockRunning) return;
    this.clockTimer = window.setInterval(() => {
      if (this.clockRunning) this.renderClock(false);
    }, 1000);
  }

  renderClock(updateStatus = true)
  {
    if (!this.hasVendor()) return;
    const { DateTime } = window.luxon;
    const zone = this.el("dasar-zone")?.value || "Asia/Jakarta";
    const format = this.el("dasar-format")?.value || "full";
    const now = DateTime.now().setZone(zone).setLocale(this.siteLocale());

    this.setText("dasar-clock-time", now.toFormat("HH:mm:ss"));
    this.setText("dasar-clock-zone", `${zone} · ${now.toFormat("ZZ")}`);

    if (format === "iso") {
      this.setText("dasar-clock-date", now.toISO());
    } else if (format === "short") {
      this.setText("dasar-clock-date", now.toLocaleString(DateTime.DATETIME_SHORT));
    } else {
      this.setText("dasar-clock-date", now.toLocaleString(DateTime.DATETIME_FULL));
    }

    if (updateStatus) {
      this.setStatus(
        "dasar-status",
        this.locale.text(this.clockRunning ? "clockRunning" : "clockPaused")
      );
    }
  }

  // ---------------- Parsing ----------------
  parseInput()
  {
    if (!this.hasVendor()) return null;
    const { DateTime } = window.luxon;
    const raw = (this.el("parsing-input")?.value || "").trim();
    const type = this.el("parsing-type")?.value || "iso";
    const zone = "Asia/Jakarta";

    if (!raw) return null;
    try {
      if (type === "sql") return DateTime.fromSQL(raw, { zone });
      if (type === "millis") return DateTime.fromMillis(Number(raw), { zone });
      if (type === "rfc2822") return DateTime.fromRFC2822(raw, { zone });
      return DateTime.fromISO(raw, { zone });
    } catch (error) {
      return null;
    }
  }

  renderParsing()
  {
    if (!this.hasVendor()) return;
    const { DateTime } = window.luxon;
    const dt = this.parseInput();
    if (!dt || !dt.isValid) {
      ["parsing-iso", "parsing-sql", "parsing-custom", "parsing-locale"].forEach((id) => this.setText(id, "-"));
      this.setStatus("parsing-status", this.locale.text("parsingInvalid"), true);
      return;
    }

    const locale = this.siteLocale();
    this.setText("parsing-iso", dt.toISO());
    this.setText("parsing-sql", dt.toSQL());
    this.setText("parsing-custom", dt.setLocale(locale).toFormat("cccc, dd MMMM yyyy HH:mm"));
    this.setText("parsing-locale", dt.setLocale(locale).toLocaleString(DateTime.DATETIME_FULL));
    this.setStatus("parsing-status", this.locale.text("parsingSuccess"));
  }

  // ---------------- Time Zones ----------------
  renderZones()
  {
    if (!this.hasVendor()) return;
    const { DateTime } = window.luxon;
    const raw = this.el("zona-base")?.value || "";
    const sourceZone = this.el("zona-source")?.value || "Asia/Jakarta";
    const source = DateTime.fromISO(raw, { zone: sourceZone });

    if (!raw || !source.isValid) {
      ["utc", "newyork", "london", "tokyo"].forEach((id) => {
        this.setText(`zona-out-${id}`, "-");
        this.setText(`zona-offset-${id}`, "-");
      });
      this.setStatus("zona-status", this.locale.text("zoneInvalid"), true);
      return;
    }

    const targets = [
      ["utc", "UTC"],
      ["newyork", "America/New_York"],
      ["london", "Europe/London"],
      ["tokyo", "Asia/Tokyo"],
    ];
    targets.forEach(([id, zone]) => {
      const converted = source.setZone(zone);
      this.setText(`zona-out-${id}`, converted.toFormat("yyyy-MM-dd HH:mm"));
      this.setText(`zona-offset-${id}`, converted.toFormat("ZZ"));
    });
    this.setStatus("zona-status", this.locale.text("zoneUpdated"));
  }

  // ---------------- Arithmetic ----------------
  renderArithmetic()
  {
    if (!this.hasVendor()) return;
    const { DateTime } = window.luxon;
    const locale = this.siteLocale();
    const daysRaw = this.el("aritmatika-days")?.value;
    const hoursRaw = this.el("aritmatika-hours")?.value;
    const days = Number(daysRaw);
    const hours = Number(hoursRaw);

    if (!Number.isFinite(days) || !Number.isFinite(hours) || daysRaw === "" || hoursRaw === "") {
      this.setStatus("aritmatika-status", this.locale.text("arithmeticInvalid"), true);
      return;
    }

    const base = DateTime.fromISO("2026-12-25T09:30:00", { zone: "Asia/Jakarta", locale });
    const target = DateTime.fromISO("2027-01-05T09:30:00", { zone: "Asia/Jakarta", locale });
    const result = base.plus({ days, hours });
    const diff = target.diff(base, ["days", "hours"]).toObject();

    this.setText("aritmatika-base", base.toFormat("yyyy-MM-dd HH:mm:ss"));
    this.setText("aritmatika-result", result.toFormat("yyyy-MM-dd HH:mm:ss"));
    this.setText(
      "aritmatika-diff",
      `${Math.round(diff.days)} ${this.locale.text("unitDays")} ${Math.round(diff.hours)} ${this.locale.text("unitHours")}`
    );
    this.setStatus("aritmatika-status", this.locale.text("arithmeticUpdated"));
  }

  // ---------------- Relative ----------------
  renderRelative()
  {
    if (!this.hasVendor()) return;
    const { DateTime } = window.luxon;
    const reference = DateTime.fromISO("2026-12-25T12:00:00", { zone: "UTC" });
    const offset = this.el("relatif-offset")?.value || "-2d";
    const locale = this.el("relatif-locale")?.value || this.siteLocale();
    const match = /^(-?\d+)([dhm])$/.exec(offset);

    if (!match) {
      this.setText("relatif-out", "-");
      this.setStatus("relatif-status", this.locale.text("relativeInvalid"), true);
      return;
    }

    const amount = Number(match[1]);
    const unitMap = { d: "days", h: "hours", m: "minutes" };
    const unit = unitMap[match[2]];
    const target = reference.plus({ [unit]: amount });

    this.setText("relatif-out", target.toRelative({ base: reference, locale }));
    this.setStatus("relatif-status", this.locale.text("relativeUpdated"));
  }

  // ---------------- Interval ----------------
  renderInterval()
  {
    if (!this.hasVendor()) return;
    const { DateTime, Interval } = window.luxon;
    const startRaw = this.el("interval-start")?.value || "";
    const endRaw = this.el("interval-end")?.value || "";
    const zone = "Asia/Jakarta";
    const start = DateTime.fromISO(startRaw, { zone });
    const end = DateTime.fromISO(endRaw, { zone });

    if (!startRaw || !endRaw || !start.isValid || !end.isValid || end <= start) {
      ["interval-days", "interval-hours", "interval-duration", "interval-contains"].forEach((id) => this.setText(id, "-"));
      this.setStatus("interval-status", this.locale.text("intervalInvalid"), true);
      return;
    }

    const interval = Interval.fromDateTimes(start, end);
    const days = interval.toDuration("days").days;
    const hours = interval.toDuration("hours").hours;
    const breakdown = interval.toDuration(["days", "hours"]).toObject();
    const midpoint = DateTime.fromISO("2026-12-30", { zone });
    const contains = interval.contains(midpoint);

    this.setText("interval-days", String(Math.round(days * 100) / 100));
    this.setText("interval-hours", String(Math.round(hours * 100) / 100));
    this.setText(
      "interval-duration",
      `${Math.round(breakdown.days || 0)} ${this.locale.text("unitDays")} ${Math.round(breakdown.hours || 0)} ${this.locale.text("unitHours")}`
    );
    this.setText("interval-contains", this.locale.text(contains ? "yes" : "no"));
    this.setStatus("interval-status", this.locale.text("intervalValid"));
  }

  // ---------------- Localization ----------------
  renderLocaleView()
  {
    if (!this.hasVendor()) return;
    const { DateTime, Info } = window.luxon;
    const locale = this.el("lokalisasi-locale")?.value || this.siteLocale();
    const dt = DateTime.fromISO("2026-12-25T14:30:00", { zone: "Asia/Jakarta", locale });

    this.setText("lokalisasi-full", dt.toLocaleString(DateTime.DATE_FULL));
    this.setText("lokalisasi-custom", dt.toFormat("cccc, dd MMMM yyyy HH:mm"));
    this.setText("lokalisasi-months", Info.months("long", { locale }).slice(0, 3).join(", "));
    this.setText("lokalisasi-weekdays", Info.weekdays("short", { locale }).join(", "));
    this.setStatus("lokalisasi-status", this.locale.text("localeUpdated"));
  }

  // ---------------- Playground ----------------
  renderPlayground()
  {
    if (!this.hasVendor()) return;
    const { DateTime } = window.luxon;
    const format = this.el("playground-format")?.value || "";
    const zone = this.el("playground-zone")?.value || "Asia/Jakarta";
    const locale = this.el("playground-locale")?.value || this.siteLocale();
    const codeEl = this.el("code-playground");

    try {
      const dt = DateTime.fromISO("2026-12-25T14:30:00+07:00", { zone, locale });
      const preview = dt.toFormat(format);
      this.setText("playground-preview", preview || "-");
      if (codeEl) {
        codeEl.textContent = [
          "const dt = luxon.DateTime.fromISO('2026-12-25T14:30:00+07:00', {",
          `  zone: '${zone}',`,
          `  locale: '${locale}',`,
          "});",
          "",
          `console.log(dt.toFormat('${format.replace(/'/g, "\\'")}'));`,
        ].join("\n");
      }
      this.setStatus("playground-status", this.locale.text("playgroundUpdated"));
    } catch (error) {
      this.setText("playground-preview", "-");
      this.setStatus("playground-status", this.locale.text("playgroundInvalid"), true);
    }
  }

  // ---------------- API ----------------
  runApi(operation, announce = true)
  {
    if (!this.hasVendor()) return;
    const { DateTime } = window.luxon;
    const locale = this.siteLocale();
    const base = DateTime.fromISO("2026-12-25T14:30:00", { zone: "Asia/Jakarta", locale });
    let result = null;
    let statusKey = "apiStatusInitial";

    if (operation === "startOf") {
      result = base.startOf("day").toISO();
      statusKey = "apiStartOf";
    } else if (operation === "plus") {
      result = base.plus({ days: 7 }).toISODate();
      statusKey = "apiPlus";
    } else if (operation === "minus") {
      result = base.minus({ hours: 2 }).toFormat("yyyy-MM-dd HH:mm ZZ");
      statusKey = "apiMinus";
    } else if (operation === "toUTC") {
      result = base.setZone("UTC").toFormat("yyyy-MM-dd HH:mm ZZ");
      statusKey = "apiToUTC";
    } else if (operation === "toFormat") {
      result = base.toFormat("cccc, dd MMMM yyyy HH:mm");
      statusKey = "apiToFormat";
    } else if (operation === "toSQL") {
      result = base.toSQL();
      statusKey = "apiToSQL";
    } else if (operation === "reset") {
      this.apiOperation = null;
      statusKey = "apiResetDone";
    } else {
      operation = null;
    }

    if (operation && operation !== "reset") this.apiOperation = operation;

    const output = this.el("api-output");
    if (output) {
      output.textContent = JSON.stringify({ operation: this.apiOperation, result }, null, 2);
    }
    this.setStatus("api-status", this.locale.text(statusKey), false);
    if (!announce && !operation) this.setStatus("api-status", this.locale.text("apiStatusInitial"));
  }

  renderApi()
  {
    if (!this.hasVendor()) return;
    if (this.apiOperation) {
      this.runApi(this.apiOperation, false);
    } else {
      const output = this.el("api-output");
      if (output) output.textContent = JSON.stringify({ operation: null, result: null }, null, 2);
      this.setStatus("api-status", this.locale.text("apiStatusInitial"));
    }
  }

  // ---------------- Calendar ----------------
  renderCalendar(announceSelection = false)
  {
    if (!this.hasVendor()) return;
    const { DateTime, Info } = window.luxon;
    const locale = this.siteLocale();
    const zone = "Asia/Jakarta";
    const first = DateTime.fromObject(
      { year: this.calendarYear, month: this.calendarMonth, day: 1 },
      { zone, locale }
    );
    if (!first.isValid) return;

    this.setText(
      "kalender-title",
      first.toLocaleString({ month: "long", year: "numeric" })
    );

    const grid = this.el("kalender-grid");
    if (!grid) return;
    grid.innerHTML = "";

    Info.weekdays("short", { locale }).forEach((label) => {
      const head = document.createElement("span");
      head.className = "ez-luxon-calendar-weekday";
      head.textContent = label;
      grid.appendChild(head);
    });

    const leading = first.weekday - 1;
    const daysInMonth = first.daysInMonth;
    const totalCells = Math.ceil((leading + daysInMonth) / 7) * 7;
    const today = DateTime.now().setZone(zone);
    const selectedDt = DateTime.fromObject(
      { year: this.calendarSelected.year, month: this.calendarSelected.month, day: this.calendarSelected.day },
      { zone, locale }
    );

    for (let index = 0; index < totalCells; index++) {
      const date = first.plus({ days: index - leading });
      const isOutside = date.month !== this.calendarMonth;
      const isSelected =
        this.calendarSelected.year === date.year &&
        this.calendarSelected.month === date.month &&
        this.calendarSelected.day === date.day;
      const isToday = date.hasSame(today, "day");

      const button = document.createElement("button");
      button.type = "button";
      button.className = "ez-luxon-calendar-day";
      if (isOutside) button.classList.add("is-outside");
      if (isSelected) button.classList.add("is-selected");
      if (isToday) button.classList.add("is-today");
      button.textContent = String(date.day);
      button.dataset.date = date.toISODate();
      button.setAttribute("aria-pressed", isSelected ? "true" : "false");
      button.setAttribute("aria-label", date.toLocaleString(DateTime.DATE_FULL));
      grid.appendChild(button);
    }

    const dateLabel = selectedDt.isValid
      ? selectedDt.toLocaleString(DateTime.DATE_FULL)
      : "-";
    const status = this.locale.format("calendarSelected", { date: dateLabel });
    if (announceSelection) {
      const monthLabel = first.toLocaleString({ month: "long", year: "numeric" });
      this.setStatus("kalender-status", this.locale.format("calendarMonthChanged", { month: monthLabel }));
    } else {
      this.setStatus("kalender-status", status);
    }
  }

  // ---------------- Theme ----------------
  isDarkSite()
  {
    const root = document.documentElement;
    return root.getAttribute("data-theme") === "dark" || root.classList.contains("dark");
  }

  applyPalette(options = {})
  {
    const { announce = true } = options;
    if (this.root) this.root.setAttribute("data-palette", this.palette);
    const paletteKey = {
      indigo: "paletteIndigo",
      blue: "paletteBlue",
      emerald: "paletteEmerald",
      rose: "paletteRose",
      amber: "paletteAmber",
    }[this.palette] || "paletteIndigo";
    const paletteName = this.locale.text(paletteKey);
    this.setText("tema-palette-active", paletteName);

    if (this.hasVendor()) {
      const { DateTime } = window.luxon;
      const now = DateTime.now().setZone("Asia/Jakarta").setLocale(this.siteLocale());
      this.setText("tema-preview-time", now.toFormat("cccc, dd MMMM yyyy HH:mm"));
    }

    if (announce) {
      this.setStatus(
        "tema-status",
        this.locale.format("paletteApplied", { name: paletteName })
      );
    }
  }

  updateThemeSiteStatus()
  {
    const isDark = this.isDarkSite();
    const themeName = this.locale.text(isDark ? "dark" : "light");
    this.setStatus("tema-status", this.locale.format("themeSiteLabel", { theme: themeName }), false);
  }

  // ---------------- Controls ----------------
  bindControls()
  {
    const on = (id, event, handler) => {
      const node = this.el(id);
      if (node) node.addEventListener(event, handler);
    };

    on("dasar-zone", "change", () => {
      this.renderClock(false);
      this.setStatus("dasar-status", this.locale.text("clockUpdated"));
    });
    on("dasar-format", "change", () => {
      this.renderClock(false);
      this.setStatus("dasar-status", this.locale.text("clockUpdated"));
    });
    on("dasar-toggle", "click", () => {
      this.clockRunning = !this.clockRunning;
      this.updateDynamicLabels();
      if (this.clockRunning) {
        this.startClock();
        this.renderClock(false);
        this.setStatus("dasar-status", this.locale.text("clockRunning"));
      } else {
        window.clearInterval(this.clockTimer);
        this.setStatus("dasar-status", this.locale.text("clockPaused"));
      }
    });
    on("dasar-now", "click", () => {
      this.renderClock(false);
      this.setStatus("dasar-status", this.locale.text("clockRefreshed"));
    });

    on("parsing-input", "input", () => this.renderParsing());
    on("parsing-type", "change", () => this.renderParsing());

    on("zona-base", "input", () => this.renderZones());
    on("zona-base", "change", () => this.renderZones());
    on("zona-source", "change", () => this.renderZones());

    on("aritmatika-days", "input", () => this.renderArithmetic());
    on("aritmatika-hours", "input", () => this.renderArithmetic());
    on("aritmatika-days", "change", () => this.renderArithmetic());
    on("aritmatika-hours", "change", () => this.renderArithmetic());

    on("relatif-offset", "change", () => this.renderRelative());
    on("relatif-locale", "change", () => {
      this.relatifTouched = true;
      this.renderRelative();
    });

    on("interval-start", "input", () => this.renderInterval());
    on("interval-end", "input", () => this.renderInterval());
    on("interval-start", "change", () => this.renderInterval());
    on("interval-end", "change", () => this.renderInterval());

    on("lokalisasi-locale", "change", () => {
      this.lokalisasiTouched = true;
      this.renderLocaleView();
    });

    on("playground-format", "input", () => this.renderPlayground());
    on("playground-zone", "change", () => this.renderPlayground());
    on("playground-locale", "change", () => {
      this.playgroundTouched = true;
      this.renderPlayground();
    });
    on("playground-reset", "click", () => {
      const format = this.el("playground-format");
      const zone = this.el("playground-zone");
      const localeSelect = this.el("playground-locale");
      if (format) format.value = "cccc, dd MMMM yyyy HH:mm";
      if (zone) zone.value = "Asia/Jakarta";
      this.playgroundTouched = false;
      if (localeSelect) localeSelect.value = this.siteLocale();
      this.renderPlayground();
      this.setStatus("playground-status", this.locale.text("playgroundResetDone"));
    });

    document.querySelectorAll("[data-api-op]").forEach((button) => {
      button.addEventListener("click", () => {
        this.runApi(button.getAttribute("data-api-op"));
      });
    });

    document.querySelectorAll(".ez-luxon-calendar-day").forEach((button) => {
      // sel kalender dirender ulang secara dinamis; listener dipasang lewat delegasi di bawah
    });
    const grid = this.el("kalender-grid");
    if (grid) {
      grid.addEventListener("click", (event) => {
        const button = event.target.closest(".ez-luxon-calendar-day");
        if (!button || !button.dataset.date) return;
        const parts = button.dataset.date.split("-").map(Number);
        if (parts.length !== 3 || parts.some((part) => !Number.isFinite(part))) return;
        this.calendarSelected = { year: parts[0], month: parts[1], day: parts[2] };
        this.renderCalendar(false);
      });
    }
    on("kalender-prev", "click", () => {
      this.calendarMonth -= 1;
      if (this.calendarMonth < 1) {
        this.calendarMonth = 12;
        this.calendarYear -= 1;
      }
      this.renderCalendar(true);
    });
    on("kalender-next", "click", () => {
      this.calendarMonth += 1;
      if (this.calendarMonth > 12) {
        this.calendarMonth = 1;
        this.calendarYear += 1;
      }
      this.renderCalendar(true);
    });

    on("tema-palette", "change", () => {
      const select = this.el("tema-palette");
      this.palette = select ? select.value : "indigo";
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
        document.dispatchEvent(
          new CustomEvent("eaz:themechange", { detail: { theme: dark ? "light" : "dark" } })
        );
        this.updateThemeSiteStatus();
      }
    });
  }
}

if (document.readyState === "loading") {
  document.addEventListener("DOMContentLoaded", () => new LuxonController().init());
} else {
  new LuxonController().init();
}
