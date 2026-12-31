/*
 * @author    [EazZy Studio]
 * @copyright Copyright (c) [2025] [EazZy Studio]
 * @license   https://opensource.org/licenses/MIT MIT License
 */

import PNotify from "/assets/vendor/pnotify/PNotify.js";
import "/assets/vendor/pnotify/PNotifyButtons.js";

const ALERTS_TEXT = {
  id: {
    copyLabel: "Salin",
    copied: "Tersalin!",
    copyFailed: "Gagal",
    codeCopied: "Kode disalin ke clipboard.",
    copyError: "Gagal menyalin kode.",
    copyCodeAria: "Salin kode",
    vendorMissing: "Library PNotify belum dimuat. Muat ulang halaman.",
    light: "Terang",
    dark: "Gelap",
    themeSiteLabel: "Tema situs: {theme}",

    closeSuccess: "Tutup alert sukses",
    closeInfo: "Tutup alert informasi",
    closeWarning: "Tutup alert peringatan",
    closeError: "Tutup alert error",

    staticRestore: "Tampilkan Semua Alert",
    staticStatusAll: "Semua alert sedang ditampilkan.",
    staticStatusHidden: "{n} alert disembunyikan.",

    basicShowSuccess: "Tampilkan Sukses",
    basicShowInfo: "Tampilkan Info",
    basicShowError: "Tampilkan Error",
    basicShowNotice: "Tampilkan Notice",
    basicStatusInitial: "Klik salah satu tombol untuk menampilkan notifikasi.",
    basicStatusShown: "Notifikasi {type} ditampilkan.",
    basicTypeSuccess: "sukses",
    basicTypeInfo: "info",
    basicTypeError: "error",
    basicTypeNotice: "pemberitahuan",
    notifSuccessTitle: "Berhasil!",
    notifSuccessText: "Ini adalah notifikasi sukses.",
    notifInfoTitle: "Informasi",
    notifInfoText: "Pembaruan baru tersedia untuk diunduh.",
    notifErrorTitle: "Kesalahan!",
    notifErrorText: "Tidak dapat menyimpan perubahan. Silakan coba lagi.",
    notifNoticeTitle: "Pemberitahuan",
    notifNoticeText: "Langganan Anda akan segera berakhir.",

    posTopRight: "Kanan Atas",
    posTopLeft: "Kiri Atas",
    posBottomRight: "Kanan Bawah",
    posBottomLeft: "Kiri Bawah",
    posShow: "Tampilkan Notifikasi",
    posStatusInitial: "Pilih posisi lalu tampilkan notifikasi.",
    posStatusShown: "Notifikasi muncul di {position}.",
    posNotifTitle: "Posisi Notifikasi",
    posNotifText: "Notifikasi ini muncul di {position}.",

    animFade: "Fade",
    animNone: "Tanpa Animasi",
    animSlow: "Lambat",
    animNormal: "Normal",
    animFast: "Cepat",
    animDelay1000: "1 detik",
    animDelay2000: "2 detik",
    animDelay4000: "4 detik",
    animDelay8000: "8 detik",
    animShow: "Tampilkan Animasi",
    animStatusInitial: "Kombinasi animasi siap dicoba.",
    animStatusShown: "Animasi {effect}, kecepatan {speed}, durasi {delay}.",
    animNotifTitle: "Animasi & Durasi",
    animNotifText: "Efek: {effect}, kecepatan: {speed}, durasi: {delay}.",

    tombolCloser: "Tampilkan tombol tutup",
    tombolSticker: "Tampilkan tombol sticky",
    tombolShow: "Tampilkan dengan Tombol",
    tombolStatusInitial: "Aktifkan tombol lalu tampilkan notifikasi.",
    tombolStatusShown: "Tombol tutup: {closer}, tombol sticky: {sticker}.",
    tombolNotifTitle: "Tombol Tutup & Sticky",
    tombolNotifText: "Notifikasi ini menampilkan tombol sesuai pilihan Anda.",
    yes: "Ya",
    no: "Tidak",
    labelClose: "Tutup",
    labelStick: "Tahan",
    labelUnstick: "Lepas",

    temaIcon: "Tampilkan ikon",
    temaShadow: "Tampilkan bayangan",
    temaShow: "Tampilkan Notifikasi Bertema",
    temaToggle: "Ubah Tema Situs",
    temaStatusInitial: "Pengaturan tema siap digunakan.",
    temaStatusShown: "Notifikasi bertema ditampilkan (ikon: {icon}, bayangan: {shadow}).",
    temaNotifTitle: "Notifikasi Bertema",
    temaNotifText: "Warna mengikuti tipe notifikasi dan mode situs.",

    configIcon: "Tampilkan ikon",
    configShadow: "Tampilkan bayangan",
    configHide: "Tutup otomatis",
    configTypeSuccess: "Sukses",
    configTypeInfo: "Info",
    configTypeError: "Error",
    configTypeNotice: "Notice",
    configShow: "Tampilkan Notifikasi",
    configReset: "Atur Ulang",
    configStatusInitial: "Ubah opsi untuk memperbarui kode.",
    configStatusUpdated: "Kode diperbarui.",
    configStatusShown: "Notifikasi {type} ditampilkan.",
    configResetDone: "Konfigurasi diatur ulang.",
    configTitleDefault: "Pembaruan berhasil",
    configTextDefault: "Data Anda telah berhasil disimpan.",
    configTitlePlaceholder: "Masukkan judul...",
    configTextPlaceholder: "Masukkan isi notifikasi...",

    formNamePlaceholder: "Masukkan nama...",
    formEmailPlaceholder: "nama@email.com",
    formMessagePlaceholder: "Tulis pesan singkat...",
    formSubmit: "Kirim Formulir",
    formReset: "Atur Ulang",
    formReady: "Isi nama dan email, lalu kirim formulir.",
    formErrorName: "Nama wajib diisi.",
    formErrorEmailRequired: "Email wajib diisi.",
    formErrorEmailInvalid: "Format email tidak valid.",
    formErrorTitle: "Validasi Gagal",
    formSuccessTitle: "Formulir Terkirim",
    formSuccess: "Terima kasih, {name}! Formulir Anda telah dikirim.",
    formResetDone: "Formulir diatur ulang.",

    apiOpen: "Buat Notifikasi",
    apiUpdate: "Perbarui Teks",
    apiClose: "Tutup Notifikasi",
    apiCloseAll: "Tutup Semua",
    apiReady: "Buat notifikasi untuk memulai.",
    apiStatusOpen: "Notifikasi API dibuat.",
    apiStatusUpdated: "Notifikasi diperbarui melalui update().",
    apiStatusClosed: "Notifikasi ditutup melalui close().",
    apiStatusClosedAll: "Semua notifikasi ditutup.",
    apiNoNotice: "Belum ada notifikasi aktif.",
    apiNotifTitle: "Notifikasi API",
    apiNotifText: "Contoh notifikasi dari API.",
    apiUpdatedTitle: "Teks Diperbarui",
    apiUpdatedText: "Isi notifikasi berhasil diperbarui melalui update().",

    securitySafeShow: "Tampilkan Teks Aman",
    securityTrustedShow: "Tampilkan HTML Tepercaya",
    securityStatusInitial: "Pilih salah satu tombol untuk melihat perbedaannya.",
    securityStatusSafe: "Teks aman ditampilkan; tag HTML tidak dieksekusi.",
    securityStatusTrusted: "HTML tepercaya dirender sebagai HTML.",
    securitySafeTitle: "Teks Aman",
    securitySafeText: "<strong>Pesan aman</strong> ditampilkan sebagai teks biasa, bukan HTML.",
    securityTrustedTitle: "HTML Tepercaya",
    securityTrustedText: "<strong>Pesan tepercaya</strong> dirender sebagai HTML.",
  },
  en: {
    copyLabel: "Copy",
    copied: "Copied!",
    copyFailed: "Failed",
    codeCopied: "Code copied to clipboard.",
    copyError: "Failed to copy code.",
    copyCodeAria: "Copy code",
    vendorMissing: "PNotify library is not loaded yet. Reload the page.",
    light: "Light",
    dark: "Dark",
    themeSiteLabel: "Site theme: {theme}",

    closeSuccess: "Close success alert",
    closeInfo: "Close information alert",
    closeWarning: "Close warning alert",
    closeError: "Close error alert",

    staticRestore: "Show All Alerts",
    staticStatusAll: "All alerts are being displayed.",
    staticStatusHidden: "{n} alerts hidden.",

    basicShowSuccess: "Show Success",
    basicShowInfo: "Show Info",
    basicShowError: "Show Error",
    basicShowNotice: "Show Notice",
    basicStatusInitial: "Click one of the buttons to show a notification.",
    basicStatusShown: "{type} notification shown.",
    basicTypeSuccess: "success",
    basicTypeInfo: "info",
    basicTypeError: "error",
    basicTypeNotice: "notice",
    notifSuccessTitle: "Success!",
    notifSuccessText: "This is a success notification.",
    notifInfoTitle: "Information",
    notifInfoText: "A new update is available for download.",
    notifErrorTitle: "Error!",
    notifErrorText: "Could not save changes. Please try again.",
    notifNoticeTitle: "Notice",
    notifNoticeText: "Your subscription is about to expire.",

    posTopRight: "Top Right",
    posTopLeft: "Top Left",
    posBottomRight: "Bottom Right",
    posBottomLeft: "Bottom Left",
    posShow: "Show Notification",
    posStatusInitial: "Choose a position, then show a notification.",
    posStatusShown: "Notification appears at {position}.",
    posNotifTitle: "Notification Position",
    posNotifText: "This notification appears at {position}.",

    animFade: "Fade",
    animNone: "No Animation",
    animSlow: "Slow",
    animNormal: "Normal",
    animFast: "Fast",
    animDelay1000: "1 second",
    animDelay2000: "2 seconds",
    animDelay4000: "4 seconds",
    animDelay8000: "8 seconds",
    animShow: "Show Animation",
    animStatusInitial: "The animation combination is ready to try.",
    animStatusShown: "Animation {effect}, speed {speed}, duration {delay}.",
    animNotifTitle: "Animation & Duration",
    animNotifText: "Effect: {effect}, speed: {speed}, duration: {delay}.",

    tombolCloser: "Show close button",
    tombolSticker: "Show sticky button",
    tombolShow: "Show with Buttons",
    tombolStatusInitial: "Enable buttons, then show a notification.",
    tombolStatusShown: "Close button: {closer}, sticky button: {sticker}.",
    tombolNotifTitle: "Close & Sticky Buttons",
    tombolNotifText: "This notification shows buttons according to your selection.",
    yes: "Yes",
    no: "No",
    labelClose: "Close",
    labelStick: "Stick",
    labelUnstick: "Unstick",

    temaIcon: "Show icon",
    temaShadow: "Show shadow",
    temaShow: "Show Themed Notification",
    temaToggle: "Toggle Site Theme",
    temaStatusInitial: "Theme settings are ready to use.",
    temaStatusShown: "Themed notification shown (icon: {icon}, shadow: {shadow}).",
    temaNotifTitle: "Themed Notification",
    temaNotifText: "Colors follow the notification type and site mode.",

    configIcon: "Show icon",
    configShadow: "Show shadow",
    configHide: "Auto close",
    configTypeSuccess: "Success",
    configTypeInfo: "Info",
    configTypeError: "Error",
    configTypeNotice: "Notice",
    configShow: "Show Notification",
    configReset: "Reset",
    configStatusInitial: "Change options to update the code.",
    configStatusUpdated: "Code updated.",
    configStatusShown: "{type} notification shown.",
    configResetDone: "Configuration reset.",
    configTitleDefault: "Update successful",
    configTextDefault: "Your data has been saved successfully.",
    configTitlePlaceholder: "Enter a title...",
    configTextPlaceholder: "Enter notification text...",

    formNamePlaceholder: "Enter your name...",
    formEmailPlaceholder: "name@email.com",
    formMessagePlaceholder: "Write a short message...",
    formSubmit: "Submit Form",
    formReset: "Reset",
    formReady: "Fill in your name and email, then submit the form.",
    formErrorName: "Name is required.",
    formErrorEmailRequired: "Email is required.",
    formErrorEmailInvalid: "Invalid email format.",
    formErrorTitle: "Validation Failed",
    formSuccessTitle: "Form Submitted",
    formSuccess: "Thank you, {name}! Your form has been submitted.",
    formResetDone: "Form reset.",

    apiOpen: "Create Notification",
    apiUpdate: "Update Text",
    apiClose: "Close Notification",
    apiCloseAll: "Close All",
    apiReady: "Create a notification to get started.",
    apiStatusOpen: "API notification created.",
    apiStatusUpdated: "Notification updated via update().",
    apiStatusClosed: "Notification closed via close().",
    apiStatusClosedAll: "All notifications closed.",
    apiNoNotice: "There is no active notification.",
    apiNotifTitle: "API Notification",
    apiNotifText: "Sample notification from the API.",
    apiUpdatedTitle: "Text Updated",
    apiUpdatedText: "Notification content updated successfully via update().",

    securitySafeShow: "Show Safe Text",
    securityTrustedShow: "Show Trusted HTML",
    securityStatusInitial: "Choose one of the buttons to see the difference.",
    securityStatusSafe: "Safe text shown; HTML tags are not executed.",
    securityStatusTrusted: "Trusted HTML rendered as HTML.",
    securitySafeTitle: "Safe Text",
    securitySafeText: "<strong>Safe message</strong> is displayed as plain text, not HTML.",
    securityTrustedTitle: "Trusted HTML",
    securityTrustedText: "<strong>Trusted message</strong> is rendered as HTML.",
  },
};

class AlertsLocale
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
    const table = ALERTS_TEXT[this.lang] || ALERTS_TEXT.id;
    return table[key] ?? ALERTS_TEXT.id[key] ?? key;
  }

  format(key, params = {})
  {
    return String(this.text(key)).replace(/\{(\w+)\}/g, (match, name) => {
      return Object.prototype.hasOwnProperty.call(params, name) ? String(params[name]) : match;
    });
  }
}

class AlertsToast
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
    this.region.className = "ez-alerts-page-toast-region";
    this.region.setAttribute("aria-live", "polite");
    this.root.appendChild(this.region);
  }

  show(message, type = "info")
  {
    if (!this.region) return;
    const toast = document.createElement("p");
    toast.className = "ez-alerts-page-toast";
    toast.setAttribute("translate", "no");
    if (type === "success") toast.classList.add("is-success");
    if (type === "error") toast.classList.add("is-error");
    toast.textContent = message;
    this.region.appendChild(toast);

    window.setTimeout(() => {
      toast.classList.add("is-leaving");
      window.setTimeout(() => toast.remove(), 220);
    }, 3000);
  }

  clear()
  {
    if (this.region) this.region.innerHTML = "";
  }
}

class AlertsClipboard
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

class AlertsTocSpy
{
  constructor()
  {
    this.links = [];
    this.sectionMap = new Map();
  }

  init()
  {
    this.links = Array.from(document.querySelectorAll(".ez-alerts-toc-link")).filter((link) => {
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

class AlertsNotificationsController
{
  constructor()
  {
    this.locale = new AlertsLocale();
    this.root = document.querySelector("main.ez-alerts-and-notifications");
    this.toast = new AlertsToast(this.root);
    this.tocSpy = new AlertsTocSpy();
    this.copyButtons = Array.from(document.querySelectorAll(".ez-alerts-copy-btn"));
    this.apiNotice = null;
    this.configEdited = { title: false, text: false };
    this.ready = false;

    this.stacks = {
      "top-right": { dir1: "down", dir2: "left", firstpos1: 25, firstpos2: 25, spacing1: 12, spacing2: 12, push: "top" },
      "top-left": { dir1: "down", dir2: "right", firstpos1: 25, firstpos2: 25, spacing1: 12, spacing2: 12, push: "top" },
      "bottom-right": { dir1: "up", dir2: "left", firstpos1: 25, firstpos2: 25, spacing1: 12, spacing2: 12, push: "top" },
      "bottom-left": { dir1: "up", dir2: "right", firstpos1: 25, firstpos2: 25, spacing1: 12, spacing2: 12, push: "top" },
    };
  }

  init()
  {
    window.alertsNotificationsController = this;
    this.toast.init();
    this.tocSpy.init();
    this.syncPNotifyLabels();
    this.bindCopyButtons();
    this.bindGlobalEvents();
    this.bindControlEvents();
    this.applyLocaleView();
    this.ready = true;
  }

  hasVendor()
  {
    return typeof PNotify === "function" && typeof PNotify.success === "function";
  }

  el(id)
  {
    return document.getElementById(id);
  }

  setStatus(id, message, isError = false)
  {
    const status = this.el(id);
    if (!status) return;
    status.textContent = message;
    status.classList.toggle("is-error", isError);
  }

  notifyLabels()
  {
    return {
      close: this.locale.text("labelClose"),
      stick: this.locale.text("labelStick"),
      unstick: this.locale.text("labelUnstick"),
    };
  }

  syncPNotifyLabels()
  {
    if (!this.hasVendor()) return;
    const buttons = PNotify.modules?.Buttons;
    if (buttons?.defaults) {
      buttons.defaults.labels = this.notifyLabels();
      buttons.defaults.closerHover = false;
      buttons.defaults.stickerHover = false;
    }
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
          await AlertsClipboard.write(text);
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
    document.addEventListener("keydown", (event) => {
      if (event.key !== "Enter" && event.key !== " " && event.key !== "Spacebar") return;
      const target = event.target;
      if (!(target instanceof Element)) return;
      if (!target.closest(".ui-pnotify.ez-alerts-toast")) return;
      if (!target.matches('.ui-pnotify-closer[role="button"], .ui-pnotify-sticker[role="button"]')) return;
      event.preventDefault();
      target.click();
    });

    document.addEventListener("eaz:languagechange", (event) => {
      const nextLang = event?.detail?.lang;
      this.locale.setLanguage(
        nextLang === "en" ? "en" : nextLang === "id" ? "id" : this.locale.detectLanguage()
      );
      this.closeAllNotices();
      this.toast.clear();
      this.syncPNotifyLabels();
      this.applyLocaleView();
    });

    document.addEventListener("eaz:themechange", () => {
      this.updateThemeSiteStatus();
    });
  }

  closeAllNotices()
  {
    if (this.hasVendor()) PNotify.closeAll();
    this.apiNotice = null;
  }

  // ---------------- Locale ----------------
  applyLocaleView()
  {
    this.localizeSourceOptions();
    this.localizePlaceholders();
    this.applyStaticText();
    this.localizeDismissLabels();
    this.refreshCopyButtonLabels();
    this.populateConfigDefaults();
    this.updateAllCodes();
    this.resetSectionStates();
    this.updateThemeSiteStatus();
  }

  applyStaticText()
  {
    document.querySelectorAll("[data-alert-text]").forEach((element) => {
      element.textContent = this.locale.text(element.dataset.alertText);
    });
  }

  localizeSourceOptions()
  {
    document.querySelectorAll("[data-alert-option]").forEach((option) => {
      option.textContent = this.locale.text(option.dataset.alertOption);
    });
  }

  localizePlaceholders()
  {
    const map = {
      "config-title": "configTitlePlaceholder",
      "config-text": "configTextPlaceholder",
      "alert-form-name": "formNamePlaceholder",
      "alert-form-email": "formEmailPlaceholder",
      "alert-form-message": "formMessagePlaceholder",
    };
    Object.entries(map).forEach(([id, key]) => {
      const input = this.el(id);
      if (input) input.setAttribute("placeholder", this.locale.text(key));
    });
  }

  localizeDismissLabels()
  {
    const map = {
      success: "closeSuccess",
      info: "closeInfo",
      warning: "closeWarning",
      error: "closeError",
    };
    document.querySelectorAll("[data-alert-dismiss]").forEach((button) => {
      const key = map[button.dataset.alertDismiss];
      if (key) button.setAttribute("aria-label", this.locale.text(key));
    });
  }

  resetSectionStates()
  {
    this.updateStaticStatus();
    this.setStatus("dasar-status", this.locale.text("basicStatusInitial"));
    this.setStatus("posisi-status", this.locale.text("posStatusInitial"));
    this.setStatus("animasi-status", this.locale.text("animStatusInitial"));
    this.setStatus("tombol-status", this.locale.text("tombolStatusInitial"));
    this.setStatus("tema-status", this.locale.text("temaStatusInitial"));
    this.updateConfigStatusInitial();
    this.resetFormView();
    this.setStatus("security-status", this.locale.text("securityStatusInitial"));
    this.resetApiView();
  }

  // ---------------- Notifications ----------------
  showNotice(type, title, text, options = {}, buttons = {})
  {
    if (!this.hasVendor()) {
      this.toast.show(this.locale.text("vendorMissing"), "error");
      return null;
    }

    const opts = {
      title,
      text,
      addClass: "ez-alerts-toast",
      width: "min(360px, calc(100vw - 2rem))",
      stack: this.stacks["bottom-right"],
      delay: 2500,
      modules: {
        Buttons: {
          closer: true,
          closerHover: false,
          sticker: false,
          stickerHover: false,
          labels: this.notifyLabels(),
          ...buttons,
        },
      },
      ...options,
    };

    const create = {
      success: PNotify.success,
      info: PNotify.info,
      error: PNotify.error,
      notice: PNotify.notice,
    }[type] || PNotify.notice;

    const notice = create.call(PNotify, opts);
    if (notice?.refs?.elem) {
      notice.refs.elem.setAttribute("translate", "no");
    }
    return notice;
  }

  activeNoticeCount()
  {
    if (!this.hasVendor() || !Array.isArray(PNotify.notices)) return 0;
    return PNotify.notices.filter((notice) => {
      const state = notice.get ? notice.get()._state : "";
      return state !== "closed" && state !== "closing";
    }).length;
  }

  // ---------------- Static alerts ----------------
  updateStaticStatus()
  {
    const hidden = Array.from(this.root.querySelectorAll("[data-alert-card]")).filter(
      (card) => card.hidden
    ).length;
    const message = hidden === 0
      ? this.locale.text("staticStatusAll")
      : this.locale.format("staticStatusHidden", { n: hidden });
    this.setStatus("static-alerts-status", message);
  }

  dismissAlert(key)
  {
    const card = this.root.querySelector(`[data-alert-card="${key}"]`);
    if (!card) return;
    card.hidden = true;
    this.updateStaticStatus();
  }

  restoreAlerts()
  {
    this.root.querySelectorAll("[data-alert-card]").forEach((card) => {
      card.hidden = false;
    });
    this.updateStaticStatus();
  }

  // ---------------- Basic notifications ----------------
  showBasic(type)
  {
    const map = {
      success: { key: "Success" },
      info: { key: "Info" },
      error: { key: "Error" },
      notice: { key: "Notice" },
    };
    const suffix = map[type]?.key || "Info";
    this.showNotice(
      type,
      this.locale.text(`notif${suffix}Title`),
      this.locale.text(`notif${suffix}Text`),
      {
        delay: 2000,
        stack: this.stacks["bottom-right"],
      },
      { closer: false, sticker: false }
    );
    const typeLabel = this.locale.text(`basicType${suffix}`);
    this.setStatus(
      "dasar-status",
      this.locale.format("basicStatusShown", { type: typeLabel })
    );
  }

  // ---------------- Position ----------------
  updatePositionCode()
  {
    const code = this.el("posisi-code");
    const select = this.el("posisi-select");
    if (!code || !select) return;
    const pos = select.value || "top-right";
    const stack = this.stacks[pos] || this.stacks["top-right"];
    const lines = [
      "PNotify.info({",
      `  title: ${JSON.stringify(this.locale.text("posNotifTitle"))},`,
      `  text: ${JSON.stringify(this.locale.format("posNotifText", { position: this.locale.text(`pos${this.capitalize(pos)}`) }))},`,
      "  stack: {",
      `    dir1: ${JSON.stringify(stack.dir1)},`,
      `    dir2: ${JSON.stringify(stack.dir2)},`,
      `    firstpos1: ${stack.firstpos1},`,
      `    firstpos2: ${stack.firstpos2},`,
      `    spacing1: ${stack.spacing1},`,
      `    spacing2: ${stack.spacing2},`,
      `    push: ${JSON.stringify(stack.push)},`,
      "  },",
      "});",
    ];
    code.textContent = lines.join("\n");
  }

  positionLabelKeys(pos)
  {
    const map = {
      "top-right": "posTopRight",
      "top-left": "posTopLeft",
      "bottom-right": "posBottomRight",
      "bottom-left": "posBottomLeft",
    };
    return map[pos] || "posTopRight";
  }

  capitalize(value)
  {
    const map = {
      "top-right": "TopRight",
      "top-left": "TopLeft",
      "bottom-right": "BottomRight",
      "bottom-left": "BottomLeft",
    };
    return map[value] || "TopRight";
  }

  showPosition()
  {
    const select = this.el("posisi-select");
    const pos = select?.value || "top-right";
    const positionLabel = this.locale.text(this.positionLabelKeys(pos));
    const stack = this.stacks[pos] || this.stacks["top-right"];
    this.showNotice(
      "info",
      this.locale.text("posNotifTitle"),
      this.locale.format("posNotifText", { position: positionLabel }),
      { stack, delay: 3000 }
    );
    this.setStatus(
      "posisi-status",
      this.locale.format("posStatusShown", { position: positionLabel })
    );
  }

  // ---------------- Animation ----------------
  animationLabels()
  {
    const effect = this.el("animasi-effect")?.value || "fade";
    const speed = this.el("animasi-speed")?.value || "normal";
    const delay = this.el("animasi-delay")?.value || "2000";
    return {
      effect,
      speed,
      delay,
      effectLabel: this.locale.text(effect === "fade" ? "animFade" : "animNone"),
      speedLabel: this.locale.text({ slow: "animSlow", normal: "animNormal", fast: "animFast" }[speed] || "animNormal"),
      delayLabel: this.locale.text(`animDelay${delay}`),
    };
  }

  updateAnimationCode()
  {
    const code = this.el("animasi-code");
    if (!code) return;
    const { effect, speed, delay, effectLabel, speedLabel, delayLabel } = this.animationLabels();
    const text = this.locale.format("animNotifText", {
      effect: effectLabel,
      speed: speedLabel,
      delay: delayLabel,
    });
    const lines = [
      "PNotify.success({",
      `  title: ${JSON.stringify(this.locale.text("animNotifTitle"))},`,
      `  text: ${JSON.stringify(text)},`,
      `  animation: ${JSON.stringify(effect)},`,
      `  animateSpeed: ${JSON.stringify(speed)},`,
      `  delay: ${Number(delay)},`,
      "});",
    ];
    code.textContent = lines.join("\n");
  }

  showAnimation()
  {
    const { effect, speed, delay, effectLabel, speedLabel, delayLabel } = this.animationLabels();
    const text = this.locale.format("animNotifText", {
      effect: effectLabel,
      speed: speedLabel,
      delay: delayLabel,
    });
    this.showNotice(
      "success",
      this.locale.text("animNotifTitle"),
      text,
      {
        animation: effect,
        animateSpeed: speed,
        delay: Number(delay),
        stack: this.stacks["bottom-right"],
      }
    );
    this.setStatus(
      "animasi-status",
      this.locale.format("animStatusShown", {
        effect: effectLabel,
        speed: speedLabel,
        delay: delayLabel,
      })
    );
  }

  // ---------------- Buttons ----------------
  buttonsState()
  {
    return {
      closer: Boolean(this.el("tombol-closer")?.checked),
      sticker: Boolean(this.el("tombol-sticker")?.checked),
    };
  }

  updateButtonsCode()
  {
    const code = this.el("tombol-code");
    if (!code) return;
    const { closer, sticker } = this.buttonsState();
    const lines = [
      "PNotify.info({",
      `  title: ${JSON.stringify(this.locale.text("tombolNotifTitle"))},`,
      `  text: ${JSON.stringify(this.locale.text("tombolNotifText"))},`,
      "  modules: {",
      "    Buttons: {",
      `      closer: ${closer},`,
      `      sticker: ${sticker},`,
      "      closerHover: false,",
      "      stickerHover: false,",
      "    },",
      "  },",
      "});",
    ];
    code.textContent = lines.join("\n");
  }

  showButtons()
  {
    const { closer, sticker } = this.buttonsState();
    this.showNotice(
      "info",
      this.locale.text("tombolNotifTitle"),
      this.locale.text("tombolNotifText"),
      {
        delay: 6000,
        hide: true,
        stack: this.stacks["bottom-right"],
      },
      { closer, sticker }
    );
    this.setStatus(
      "tombol-status",
      this.locale.format("tombolStatusShown", {
        closer: this.locale.text(closer ? "yes" : "no"),
        sticker: this.locale.text(sticker ? "yes" : "no"),
      })
    );
  }

  // ---------------- Theme ----------------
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

  themeState()
  {
    return {
      icon: Boolean(this.el("tema-icon")?.checked),
      shadow: Boolean(this.el("tema-shadow")?.checked),
    };
  }

  updateThemeCode()
  {
    const code = this.el("tema-code");
    if (!code) return;
    const { icon, shadow } = this.themeState();
    const lines = [
      "PNotify.success({",
      `  title: ${JSON.stringify(this.locale.text("temaNotifTitle"))},`,
      `  text: ${JSON.stringify(this.locale.text("temaNotifText"))},`,
      `  icon: ${icon},`,
      `  shadow: ${shadow},`,
      "  delay: 3000,",
      "});",
    ];
    code.textContent = lines.join("\n");
  }

  showThemed()
  {
    const { icon, shadow } = this.themeState();
    this.showNotice(
      "success",
      this.locale.text("temaNotifTitle"),
      this.locale.text("temaNotifText"),
      {
        icon,
        shadow,
        delay: 3000,
        stack: this.stacks["bottom-right"],
      }
    );
    this.setStatus(
      "tema-status",
      this.locale.format("temaStatusShown", {
        icon: this.locale.text(icon ? "yes" : "no"),
        shadow: this.locale.text(shadow ? "yes" : "no"),
      })
    );
  }

  // ---------------- Configuration ----------------
  populateConfigDefaults()
  {
    const title = this.el("config-title");
    const text = this.el("config-text");
    if (title && !this.configEdited.title) {
      title.value = this.locale.text("configTitleDefault");
    }
    if (text && !this.configEdited.text) {
      text.value = this.locale.text("configTextDefault");
    }
  }

  readConfig()
  {
    return {
      title: (this.el("config-title")?.value || "").trim() || this.locale.text("configTitleDefault"),
      text: (this.el("config-text")?.value || "").trim() || this.locale.text("configTextDefault"),
      type: this.el("config-type")?.value || "success",
      delay: Number(this.el("config-delay")?.value || 2000),
      width: this.el("config-width")?.value || "360px",
      icon: Boolean(this.el("config-icon")?.checked),
      shadow: Boolean(this.el("config-shadow")?.checked),
      hide: Boolean(this.el("config-hide")?.checked),
    };
  }

  configTypeKey(type)
  {
    return {
      success: "configTypeSuccess",
      info: "configTypeInfo",
      error: "configTypeError",
      notice: "configTypeNotice",
    }[type] || "configTypeSuccess";
  }

  updateConfigCode()
  {
    const code = this.el("config-code");
    if (!code) return;
    const config = this.readConfig();
    const lines = [
      `PNotify.${config.type}({`,
      `  title: ${JSON.stringify(config.title)},`,
      `  text: ${JSON.stringify(config.text)},`,
      `  delay: ${config.delay},`,
      `  width: ${JSON.stringify(config.width)},`,
      `  icon: ${config.icon},`,
      `  shadow: ${config.shadow},`,
      `  hide: ${config.hide},`,
      "});",
    ];
    code.textContent = lines.join("\n");
  }

  updateConfigStatusInitial()
  {
    this.setStatus("config-status", this.locale.text("configStatusInitial"));
  }

  showConfigNotice()
  {
    const config = this.readConfig();
    this.showNotice(
      config.type,
      config.title,
      config.text,
      {
        delay: config.delay,
        width: config.width,
        icon: config.icon,
        shadow: config.shadow,
        hide: config.hide,
        stack: this.stacks["bottom-right"],
      }
    );
    this.setStatus(
      "config-status",
      this.locale.format("configStatusShown", {
        type: this.locale.text(this.configTypeKey(config.type)),
      })
    );
  }

  resetConfig()
  {
    const title = this.el("config-title");
    const text = this.el("config-text");
    this.configEdited = { title: false, text: false };
    if (title) title.value = this.locale.text("configTitleDefault");
    if (text) text.value = this.locale.text("configTextDefault");
    const type = this.el("config-type");
    const delay = this.el("config-delay");
    const width = this.el("config-width");
    const icon = this.el("config-icon");
    const shadow = this.el("config-shadow");
    const hide = this.el("config-hide");
    if (type) type.value = "success";
    if (delay) delay.value = "2000";
    if (width) width.value = "360px";
    if (icon) icon.checked = true;
    if (shadow) shadow.checked = true;
    if (hide) hide.checked = true;
    this.updateConfigCode();
    this.setStatus("config-status", this.locale.text("configResetDone"));
    this.toast.show(this.locale.text("configResetDone"), "success");
  }

  // ---------------- Form ----------------
  resetFormView()
  {
    const box = this.el("alert-form-result-box");
    const result = this.el("alert-form-result");
    if (box) box.hidden = true;
    if (result) result.textContent = "";
    this.setStatus("alert-form-status", this.locale.text("formReady"));
  }

  submitForm(event)
  {
    event.preventDefault();
    const name = (this.el("alert-form-name")?.value || "").trim();
    const email = (this.el("alert-form-email")?.value || "").trim();
    const box = this.el("alert-form-result-box");
    const result = this.el("alert-form-result");

    let error = "";
    if (!name) error = this.locale.text("formErrorName");
    else if (!email) error = this.locale.text("formErrorEmailRequired");
    else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) error = this.locale.text("formErrorEmailInvalid");

    if (error) {
      if (box) box.hidden = true;
      if (result) result.textContent = "";
      this.setStatus("alert-form-status", error, true);
      this.showNotice("error", this.locale.text("formErrorTitle"), error, { delay: 3000 });
      return;
    }

    const message = this.locale.format("formSuccess", { name });
    if (box) box.hidden = false;
    if (result) result.textContent = message;
    this.setStatus("alert-form-status", message);
    this.showNotice("success", this.locale.text("formSuccessTitle"), message, { delay: 3000 });
  }

  resetForm()
  {
    const form = this.el("alert-form");
    if (form) form.reset();
    this.resetFormView();
    this.toast.show(this.locale.text("formResetDone"), "success");
  }

  // ---------------- API ----------------
  renderApiOutput(operation)
  {
    const output = this.el("api-output");
    if (!output) return;
    const notice = this.apiNotice;
    const payload = {
      operation,
      activeNotices: this.activeNoticeCount(),
    };
    if (notice && notice.get) {
      const state = notice.get();
      payload.notice = {
        title: state.title,
        text: state.text,
        type: state.type,
        hide: state.hide,
        state: state._state,
      };
    }
    output.textContent = JSON.stringify(payload, null, 2);
  }

  resetApiView()
  {
    this.renderApiOutput("init");
    this.setStatus("api-status", this.locale.text("apiReady"));
  }

  openApiNotice()
  {
    this.apiNotice = this.showNotice(
      "info",
      this.locale.text("apiNotifTitle"),
      this.locale.text("apiNotifText"),
      {
        hide: false,
        delay: 0,
        stack: this.stacks["bottom-right"],
      },
      { closer: true, sticker: false }
    );
    this.renderApiOutput("open");
    this.setStatus("api-status", this.locale.text("apiStatusOpen"));
  }

  updateApiNotice()
  {
    const notice = this.apiNotice;
    const state = notice?.get ? notice.get()._state : "closed";
    if (!notice || state === "closed" || state === "closing") {
      this.apiNotice = null;
      this.renderApiOutput("update");
      this.setStatus("api-status", this.locale.text("apiNoNotice"), true);
      this.toast.show(this.locale.text("apiNoNotice"), "error");
      return;
    }
    notice.update({
      title: this.locale.text("apiUpdatedTitle"),
      text: this.locale.text("apiUpdatedText"),
    });
    this.renderApiOutput("update");
    this.setStatus("api-status", this.locale.text("apiStatusUpdated"));
  }

  closeApiNotice()
  {
    const notice = this.apiNotice;
    const state = notice?.get ? notice.get()._state : "closed";
    if (!notice || state === "closed" || state === "closing") {
      this.apiNotice = null;
      this.renderApiOutput("close");
      this.setStatus("api-status", this.locale.text("apiNoNotice"), true);
      this.toast.show(this.locale.text("apiNoNotice"), "error");
      return;
    }
    notice.close(false);
    this.apiNotice = null;
    this.renderApiOutput("close");
    this.setStatus("api-status", this.locale.text("apiStatusClosed"));
  }

  closeAllApiNotices()
  {
    this.closeAllNotices();
    this.renderApiOutput("closeAll");
    this.setStatus("api-status", this.locale.text("apiStatusClosedAll"));
  }

  // ---------------- Security ----------------
  showSafeText()
  {
    this.showNotice(
      "info",
      this.locale.text("securitySafeTitle"),
      this.locale.text("securitySafeText"),
      { delay: 4000 },
      { closer: true, sticker: false }
    );
    this.setStatus("security-status", this.locale.text("securityStatusSafe"));
  }

  showTrustedText()
  {
    this.showNotice(
      "notice",
      this.locale.text("securityTrustedTitle"),
      this.locale.text("securityTrustedText"),
      { delay: 4000, textTrusted: true },
      { closer: true, sticker: false }
    );
    this.setStatus("security-status", this.locale.text("securityStatusTrusted"));
  }

  // ---------------- Codes ----------------
  updateAllCodes()
  {
    this.updatePositionCode();
    this.updateAnimationCode();
    this.updateButtonsCode();
    this.updateThemeCode();
    this.updateConfigCode();
  }

  // ---------------- Control events ----------------
  bindControlEvents()
  {
    const on = (id, eventName, handler) => {
      const element = this.el(id);
      if (element) element.addEventListener(eventName, handler);
    };

    // Static alerts
    document.querySelectorAll("[data-alert-dismiss]").forEach((button) => {
      button.addEventListener("click", () => this.dismissAlert(button.dataset.alertDismiss));
    });
    on("static-alerts-restore", "click", () => this.restoreAlerts());

    // Basic notifications
    on("notify-success", "click", () => this.showBasic("success"));
    on("notify-info", "click", () => this.showBasic("info"));
    on("notify-error", "click", () => this.showBasic("error"));
    on("notify-notice", "click", () => this.showBasic("notice"));

    // Position
    on("posisi-select", "change", () => this.updatePositionCode());
    on("posisi-show", "click", () => this.showPosition());

    // Animation
    ["animasi-effect", "animasi-speed", "animasi-delay"].forEach((id) => {
      on(id, "change", () => this.updateAnimationCode());
    });
    on("animasi-show", "click", () => this.showAnimation());

    // Buttons
    ["tombol-closer", "tombol-sticker"].forEach((id) => {
      on(id, "change", () => this.updateButtonsCode());
    });
    on("tombol-show", "click", () => this.showButtons());

    // Theme
    ["tema-icon", "tema-shadow"].forEach((id) => {
      on(id, "change", () => this.updateThemeCode());
    });
    on("tema-show", "click", () => this.showThemed());
    on("tema-theme-toggle", "click", () => {
      const themeToggle = this.el("theme-toggle");
      if (themeToggle) {
        themeToggle.click();
      } else {
        const root = document.documentElement;
        const dark = root.getAttribute("data-theme") === "dark";
        root.setAttribute("data-theme", dark ? "light" : "dark");
        root.classList.toggle("dark", !dark);
      }
      this.updateThemeSiteStatus();
      window.setTimeout(() => this.updateThemeSiteStatus(), 80);
    });

    // Config
    const title = this.el("config-title");
    const text = this.el("config-text");
    if (title) {
      title.addEventListener("input", () => {
        this.configEdited.title = true;
        this.updateConfigCode();
        this.setStatus("config-status", this.locale.text("configStatusUpdated"));
      });
    }
    if (text) {
      text.addEventListener("input", () => {
        this.configEdited.text = true;
        this.updateConfigCode();
        this.setStatus("config-status", this.locale.text("configStatusUpdated"));
      });
    }
    ["config-type", "config-delay", "config-width", "config-icon", "config-shadow", "config-hide"].forEach((id) => {
      on(id, "input", () => {
        this.updateConfigCode();
        this.setStatus("config-status", this.locale.text("configStatusUpdated"));
      });
      on(id, "change", () => {
        this.updateConfigCode();
        this.setStatus("config-status", this.locale.text("configStatusUpdated"));
      });
    });
    on("config-show", "click", () => this.showConfigNotice());
    on("config-reset", "click", () => this.resetConfig());

    // Form
    const form = this.el("alert-form");
    if (form) form.addEventListener("submit", (event) => this.submitForm(event));
    on("alert-form-reset", "click", () => this.resetForm());

    // API
    on("api-open", "click", () => this.openApiNotice());
    on("api-update", "click", () => this.updateApiNotice());
    on("api-close", "click", () => this.closeApiNotice());
    on("api-close-all", "click", () => this.closeAllApiNotices());

    // Security
    on("security-text-show", "click", () => this.showSafeText());
    on("security-trusted-show", "click", () => this.showTrustedText());
  }
}

if (document.readyState === "loading") {
  document.addEventListener("DOMContentLoaded", () => new AlertsNotificationsController().init());
} else {
  new AlertsNotificationsController().init();
}
