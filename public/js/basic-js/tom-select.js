/*
 * @author    [EazZy Studio]
 * @copyright Copyright (c) [2025] [EazZy Studio]
 * @license   https://opensource.org/licenses/MIT MIT License
 */

const TOM_TEXT = {
  id: {
    copyLabel: "Salin",
    copied: "Tersalin!",
    copyFailed: "Gagal",
    codeCopied: "Kode disalin ke clipboard.",
    copyError: "Gagal menyalin kode.",
    vendorMissing: "Library Tom Select belum dimuat. Muat ulang halaman.",
    light: "Terang",
    dark: "Gelap",
    themeSiteLabel: "Tema situs: {theme}",

    basicPlaceholder: "Pilih kategori...",
    basicNone: "Belum ada kategori dipilih.",
    basicSelected: "Kategori dipilih: {value}",
    catElectronics: "Elektronik",
    catFashion: "Fashion",
    catFood: "Makanan",
    catDrinks: "Minuman",
    catHome: "Rumah Tangga",
    catBeauty: "Kecantikan",

    tagPlaceholder: "Ketik atau pilih tag produk...",
    taggingNone: "Belum ada tag produk dipilih.",
    taggingSelected: "Tag terpilih ({n}): {items}",
    tagCoffee: "Kopi",
    tagMilk: "Susu",
    tagPalmSugar: "Gula Aren",
    tagColdDrinks: "Minuman Dingin",
    tagSnacks: "Makanan Ringan",
    tagBreakfast: "Sarapan",

    multiplePlaceholder: "Pilih maksimal 3 keahlian...",
    multipleEmpty: "Belum ada keahlian dipilih (maksimal {max}).",
    multipleSelected: "Terpilih {n}/{max} keahlian: {items}",
    skillGraphicDesign: "Desain Grafis",
    skillWebDev: "Pengembangan Web",
    skillCopywriting: "Penulisan Konten",
    skillDigitalMarketing: "Pemasaran Digital",
    skillDataAnalysis: "Analisis Data",
    skillProjectManagement: "Manajemen Proyek",
    skillPhotography: "Fotografi",
    skillVideography: "Videografi",

    searchPlaceholder: "Cari kota...",
    searchSelected: "Kota dipilih: {value}",
    searchClosed: "Pencarian ditutup.",

    groupPlaceholder: "Pilih teknologi atau alat...",
    groupSelected: "Dipilih: {value}",
    groupFrontend: "Frontend",
    groupBackend: "Backend",
    groupDesign: "Desain",

    pluginPlaceholder: "Pilih label prioritas...",
    pluginClearTitle: "Hapus semua",
    pluginHeaderTitle: "Filter label",
    pluginRemoveTitle: "Hapus",
    pluginNone: "Belum ada label dipilih.",
    pluginSelected: "Label terpilih ({n}): {items}",
    priorityHigh: "Prioritas Tinggi",
    priorityMedium: "Prioritas Sedang",
    priorityLow: "Prioritas Rendah",
    priorityReview: "Dalam Tinjauan",
    priorityDone: "Selesai",

    checkboxPlaceholder: "Pilih preferensi notifikasi...",
    checkboxStatus: "{n} preferensi dipilih.",
    prefNewsletter: "Berlangganan Buletin",
    prefProducts: "Notifikasi Produk",
    prefTips: "Tips Mingguan",
    prefOffers: "Penawaran Khusus",
    prefEvents: "Pembaruan Acara",

    dragPlaceholder: "Pilih dan seret untuk mengurutkan...",
    dragEmpty: "Belum ada tahapan dipilih.",
    dragOrder: "Urutan saat ini: {items}",
    stepResearch: "Riset Pengguna",
    stepWireframe: "Wireframe",
    stepVisual: "Desain Visual",
    stepDevelopment: "Pengembangan",
    stepTesting: "Pengujian",
    stepLaunch: "Peluncuran",

    formSkillsPlaceholder: "Pilih minimal 2 keahlian...",
    formReady: "Isi nama dan pilih minimal 2 keahlian.",
    formErrorName: "Nama peserta wajib diisi.",
    formErrorSkills: "Pilih minimal 2 keahlian.",
    formSuccess: "Pendaftaran terkirim untuk {name}: {items}.",
    formReset: "Formulir dikosongkan.",
    formSkillDesign: "Desain",
    formSkillProgramming: "Pemrograman",
    formSkillData: "Analisis Data",
    formSkillMarketing: "Pemasaran",
    formSkillLanguage: "Bahasa Asing",

    apiPlaceholder: "Pilih bahasa pemrograman...",
    apiReady: "Jalankan operasi API untuk melihat hasilnya.",
    apiStatus: "Operasi {operation} dijalankan.",
    apiEmptyValue: "Masukkan nilai terlebih dahulu.",
    apiOptionExists: "Opsi {value} sudah ada.",
    apiOpAddItem: "Tambah Item",
    apiOpRemoveItem: "Hapus Item",
    apiOpSetValue: "Atur Nilai",
    apiOpClear: "Kosongkan",
    apiOpAddOption: "Tambah Opsi",
    apiOpRefresh: "Muat Ulang Opsi",
    apiOpDisable: "Nonaktifkan",
    apiOpEnable: "Aktifkan",
    apiOpLock: "Kunci",
    apiOpUnlock: "Buka Kunci",
    apiOpFocus: "Buka Dropdown",
    apiOpGet: "Ambil Nilai",

    configPlaceholder: "Pilih topik...",
    configApplied: "Konfigurasi diterapkan: {summary}.",
    maxUnlimited: "Tanpa batas",
    maxTwo: "Maksimal 2",
    maxThree: "Maksimal 3",
    maxFour: "Maksimal 4",
    topicDesign: "Desain",
    topicProgramming: "Pemrograman",
    topicData: "Data",
    topicMarketing: "Pemasaran",
    topicBusiness: "Bisnis",
    topicLanguage: "Bahasa",

    themePlaceholder: "Pilih label materi...",
    themeBlue: "Biru",
    themeEmerald: "Zamrud",
    themeRose: "Mawar",
    themeAmber: "Amber",
    themeSlate: "Slate",
    themeSelected: "Palet {name} dipilih.",
    themeTagDesign: "Desain",
    themeTagCode: "Pemrograman",
    themeTagData: "Data",
    themeTagMarketing: "Pemasaran",
    themeTagBusiness: "Bisnis",
    themeTagLanguage: "Bahasa",
  },
  en: {
    copyLabel: "Copy",
    copied: "Copied!",
    copyFailed: "Failed",
    codeCopied: "Code copied to clipboard.",
    copyError: "Failed to copy code.",
    vendorMissing: "Tom Select library is not loaded yet. Reload the page.",
    light: "Light",
    dark: "Dark",
    themeSiteLabel: "Site theme: {theme}",

    basicPlaceholder: "Select a category...",
    basicNone: "No category selected yet.",
    basicSelected: "Selected category: {value}",
    catElectronics: "Electronics",
    catFashion: "Fashion",
    catFood: "Food",
    catDrinks: "Drinks",
    catHome: "Home & Living",
    catBeauty: "Beauty",

    tagPlaceholder: "Type or select a product tag...",
    taggingNone: "No product tags selected yet.",
    taggingSelected: "Selected tags ({n}): {items}",
    tagCoffee: "Coffee",
    tagMilk: "Milk",
    tagPalmSugar: "Palm Sugar",
    tagColdDrinks: "Cold Drinks",
    tagSnacks: "Snacks",
    tagBreakfast: "Breakfast",

    multiplePlaceholder: "Select up to 3 skills...",
    multipleEmpty: "No skills selected yet (max {max}).",
    multipleSelected: "Selected {n}/{max} skills: {items}",
    skillGraphicDesign: "Graphic Design",
    skillWebDev: "Web Development",
    skillCopywriting: "Copywriting",
    skillDigitalMarketing: "Digital Marketing",
    skillDataAnalysis: "Data Analysis",
    skillProjectManagement: "Project Management",
    skillPhotography: "Photography",
    skillVideography: "Videography",

    searchPlaceholder: "Search city...",
    searchSelected: "Selected city: {value}",
    searchClosed: "Search closed.",

    groupPlaceholder: "Choose a technology or tool...",
    groupSelected: "Selected: {value}",
    groupFrontend: "Frontend",
    groupBackend: "Backend",
    groupDesign: "Design",

    pluginPlaceholder: "Choose priority labels...",
    pluginClearTitle: "Clear all",
    pluginHeaderTitle: "Filter labels",
    pluginRemoveTitle: "Remove",
    pluginNone: "No labels selected yet.",
    pluginSelected: "Selected labels ({n}): {items}",
    priorityHigh: "High Priority",
    priorityMedium: "Medium Priority",
    priorityLow: "Low Priority",
    priorityReview: "In Review",
    priorityDone: "Done",

    checkboxPlaceholder: "Choose notification preferences...",
    checkboxStatus: "{n} preferences selected.",
    prefNewsletter: "Subscribe to Newsletter",
    prefProducts: "Product Notifications",
    prefTips: "Weekly Tips",
    prefOffers: "Special Offers",
    prefEvents: "Event Updates",

    dragPlaceholder: "Select and drag to reorder...",
    dragEmpty: "No stages selected yet.",
    dragOrder: "Current order: {items}",
    stepResearch: "User Research",
    stepWireframe: "Wireframe",
    stepVisual: "Visual Design",
    stepDevelopment: "Development",
    stepTesting: "Testing",
    stepLaunch: "Launch",

    formSkillsPlaceholder: "Select at least 2 skills...",
    formReady: "Fill in your name and select at least 2 skills.",
    formErrorName: "Participant name is required.",
    formErrorSkills: "Select at least 2 skills.",
    formSuccess: "Registration submitted for {name}: {items}.",
    formReset: "Form cleared.",
    formSkillDesign: "Design",
    formSkillProgramming: "Programming",
    formSkillData: "Data Analysis",
    formSkillMarketing: "Marketing",
    formSkillLanguage: "Foreign Language",

    apiPlaceholder: "Choose programming languages...",
    apiReady: "Run an API operation to see the result.",
    apiStatus: "Operation {operation} executed.",
    apiEmptyValue: "Enter a value first.",
    apiOptionExists: "Option {value} already exists.",
    apiOpAddItem: "Add Item",
    apiOpRemoveItem: "Remove Item",
    apiOpSetValue: "Set Value",
    apiOpClear: "Clear",
    apiOpAddOption: "Add Option",
    apiOpRefresh: "Refresh Options",
    apiOpDisable: "Disable",
    apiOpEnable: "Enable",
    apiOpLock: "Lock",
    apiOpUnlock: "Unlock",
    apiOpFocus: "Open Dropdown",
    apiOpGet: "Get Value",

    configPlaceholder: "Choose topics...",
    configApplied: "Configuration applied: {summary}.",
    maxUnlimited: "Unlimited",
    maxTwo: "Maximum 2",
    maxThree: "Maximum 3",
    maxFour: "Maximum 4",
    topicDesign: "Design",
    topicProgramming: "Programming",
    topicData: "Data",
    topicMarketing: "Marketing",
    topicBusiness: "Business",
    topicLanguage: "Language",

    themePlaceholder: "Choose material labels...",
    themeBlue: "Blue",
    themeEmerald: "Emerald",
    themeRose: "Rose",
    themeAmber: "Amber",
    themeSlate: "Slate",
    themeSelected: "{name} palette selected.",
    themeTagDesign: "Design",
    themeTagCode: "Programming",
    themeTagData: "Data",
    themeTagMarketing: "Marketing",
    themeTagBusiness: "Business",
    themeTagLanguage: "Language",
  },
};

class TomLocale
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
    const table = TOM_TEXT[this.lang] || TOM_TEXT.id;
    return table[key] ?? TOM_TEXT.id[key] ?? key;
  }

  format(key, params = {})
  {
    return String(this.text(key)).replace(/\{(\w+)\}/g, (match, name) => {
      return Object.prototype.hasOwnProperty.call(params, name) ? String(params[name]) : match;
    });
  }
}

class TomToast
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
    this.region.className = "ez-tom-select-toast-region";
    this.region.setAttribute("aria-live", "polite");
    this.root.appendChild(this.region);
  }

  show(message, type = "info")
  {
    if (!this.region) return;
    const toast = document.createElement("p");
    toast.className = "ez-tom-select-toast";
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

class TomClipboard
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

class TomTocSpy
{
  constructor()
  {
    this.links = [];
    this.sectionMap = new Map();
  }

  init()
  {
    this.links = Array.from(document.querySelectorAll(".ez-tom-select-toc-link")).filter((link) => {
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

class TomSelectController
{
  constructor()
  {
    this.locale = new TomLocale();
    this.root = document.querySelector("main.ez-tom-select");
    this.toast = new TomToast(this.root);
    this.tocSpy = new TomTocSpy();
    this.copyButtons = Array.from(document.querySelectorAll(".ez-tom-select-copy-btn"));
    this.instances = {};

    this.palette = "blue";
    this.config = {
      create: true,
      remove: true,
      clear: true,
      hideSelected: false,
      closeAfterSelect: false,
      max: "none",
    };
    this.apiOperation = null;
    this.ready = false;
  }

  async init()
  {
    window.tomSelectController = this;
    this.toast.init();
    this.tocSpy.init();
    this.bindCopyButtons();
    this.bindGlobalEvents();
    this.bindControlEvents();
    this.readConfigControls();

    const vendorReady = await this.waitForVendor();
    if (!vendorReady) {
      this.toast.show(this.locale.text("vendorMissing"), "error");
    }

    this.applyLocaleView();
    this.ready = true;
  }

  waitForVendor(timeoutMs = 6000)
  {
    if (typeof window.TomSelect === "function") return Promise.resolve(true);

    return new Promise((resolve) => {
      const startedAt = Date.now();
      const timer = window.setInterval(() => {
        if (typeof window.TomSelect === "function") {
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
    return typeof window.TomSelect === "function";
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
          await TomClipboard.write(text);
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
      this.applyLocaleView();
    });

    document.addEventListener("eaz:themechange", () => {
      this.updateThemeSiteStatus();
    });
  }

  // ---------------- Locale ----------------
  applyStaticText()
  {
    document.querySelectorAll("[data-tom-text]").forEach((element) => {
      element.textContent = this.locale.text(element.dataset.tomText);
    });
  }

  localizeSourceOptions()
  {
    document.querySelectorAll("[data-tom-option]").forEach((option) => {
      option.textContent = this.locale.text(option.dataset.tomOption);
    });
    document.querySelectorAll("[data-tom-group]").forEach((group) => {
      group.setAttribute("label", this.locale.text(group.dataset.tomGroup));
    });
  }

  localizeSelectAttributes()
  {
    const map = {
      "ts-basic": "basicPlaceholder",
      "product-tags": "tagPlaceholder",
      "ts-multiple": "multiplePlaceholder",
      "ts-search": "searchPlaceholder",
      "ts-group": "groupPlaceholder",
      "ts-plugin": "pluginPlaceholder",
      "ts-checkbox": "checkboxPlaceholder",
      "ts-dragdrop": "dragPlaceholder",
      "ts-form-skills": "formSkillsPlaceholder",
      "ts-api": "apiPlaceholder",
      "ts-config-preview": "configPlaceholder",
      "ts-theme": "themePlaceholder",
    };

    Object.entries(map).forEach(([id, key]) => {
      const select = this.el(id);
      if (!select) return;
      select.setAttribute("placeholder", this.locale.text(key));
      select.setAttribute("translate", "no");
    });
  }

  applyLocaleView()
  {
    const preserved = this.captureValues();
    this.destroyAllInstances();
    this.localizeSourceOptions();
    this.localizeSelectAttributes();
    this.applyStaticText();
    this.buildAllInstances();
    this.restoreValues(preserved);
    this.refreshCopyButtonLabels();
    this.updateApiButtonLabels();
    this.updateConfigCode();
    this.renderPalette();
    this.updateThemeSiteStatus();
    this.updateAllStatuses();
  }

  // ---------------- Tom Select helpers ----------------
  mount(key, selectId, config, onChange)
  {
    if (!this.hasVendor()) return null;
    const input = this.el(selectId);
    if (!input) return null;

    if (input.tomselect) {
      try {
        input.tomselect.destroy();
      } catch (error) {
        // abaikan instance lama yang sudah tidak valid
      }
    }

    input.setAttribute("translate", "no");
    const instance = new window.TomSelect(input, config);
    if (instance.wrapper) instance.wrapper.setAttribute("translate", "no");
    if (instance.dropdown) instance.dropdown.setAttribute("translate", "no");
    this.instances[key] = instance;

    if (typeof onChange === "function") {
      instance.on("change", onChange);
    }
    return instance;
  }

  destroyAllInstances()
  {
    Object.values(this.instances).forEach((instance) => {
      if (instance && typeof instance.destroy === "function") {
        try {
          instance.destroy();
        } catch (error) {
          // abaikan
        }
      }
    });
    this.instances = {};
  }

  captureValues()
  {
    const values = {};
    Object.entries(this.instances).forEach(([key, instance]) => {
      if (!instance || typeof instance.getValue !== "function") return;
      try {
        values[key] = instance.getValue();
      } catch (error) {
        // abaikan instance yang belum siap
      }
    });
    return values;
  }

  restoreValues(values)
  {
    Object.entries(values || {}).forEach(([key, value]) => {
      const instance = this.instances[key];
      if (!instance || typeof instance.setValue !== "function") return;
      try {
        instance.setValue(value);
      } catch (error) {
        // abaikan bila nilai lama tidak lagi tersedia
      }
    });
  }

  destroyAllInstances()
  {
    Object.values(this.instances).forEach((instance) => {
      if (instance && typeof instance.destroy === "function") {
        try {
          instance.destroy();
        } catch (error) {
          // abaikan
        }
      }
    });
    this.instances = {};
  }

  buildAllInstances()
  {
    if (!this.hasVendor()) return;

    this.buildBasic();
    this.buildTagging();
    this.buildMultiple();
    this.buildSearch();
    this.buildGroup();
    this.buildPlugin();
    this.buildCheckbox();
    this.buildDragDrop();
    this.buildForm();
    this.buildApi();
    this.buildConfigPreview();
    this.buildTheme();
  }

  rebuildAllInstances()
  {
    this.destroyAllInstances();
    this.buildAllInstances();
  }

  optionText(key, value)
  {
    const instance = this.instances[key];
    if (!instance || value === null || value === undefined || value === "") return "";
    const field = instance.settings?.labelField || "text";
    const stored = instance.options ? instance.options[value] : null;
    if (stored) {
      const label = stored[field] ?? stored.text ?? stored.textContent;
      if (label !== undefined && label !== null) return String(label);
    }
    const option = instance.getOption ? instance.getOption(value) : null;
    if (option) {
      const label = option[field] ?? option.text ?? option.textContent;
      if (label !== undefined && label !== null) return String(label);
    }
    return String(value);
  }

  optionTexts(key, values)
  {
    if (!Array.isArray(values)) values = values === null || values === undefined || values === "" ? [] : [values];
    return values.map((value) => this.optionText(key, value)).filter(Boolean);
  }

  setStatus(id, message, isError = false)
  {
    const element = this.el(id);
    if (!element) return;
    element.textContent = message;
    element.classList.toggle("is-error", Boolean(isError));
  }

  // ---------------- Instance builders ----------------
  buildBasic()
  {
    const locale = this.locale;
    this.mount(
      "basic",
      "ts-basic",
      {
        create: false,
        allowEmptyOption: true,
        maxItems: 1,
        placeholder: locale.text("basicPlaceholder"),
        plugins: ["caret_position"],
      },
      () => this.updateBasicStatus()
    );
  }

  buildTagging()
  {
    const locale = this.locale;
    this.mount(
      "tagging",
      "product-tags",
      {
        plugins: [
          "caret_position",
          "input_autogrow",
          { name: "remove_button", options: { title: locale.text("pluginRemoveTitle") } },
        ],
        persist: false,
        create: true,
        placeholder: locale.text("tagPlaceholder"),
      },
      () => this.updateTaggingStatus()
    );
  }

  buildMultiple()
  {
    const locale = this.locale;
    this.mount(
      "multiple",
      "ts-multiple",
      {
        plugins: [
          { name: "remove_button", options: { title: locale.text("pluginRemoveTitle") } },
          "caret_position",
        ],
        maxItems: 3,
        placeholder: locale.text("multiplePlaceholder"),
        persist: false,
      },
      () => this.updateMultipleStatus()
    );
  }

  buildSearch()
  {
    const locale = this.locale;
    this.mount(
      "search",
      "ts-search",
      {
        plugins: ["dropdown_input"],
        searchField: ["text"],
        placeholder: locale.text("searchPlaceholder"),
        maxOptions: 50,
      },
      () => this.updateSearchStatus()
    );
  }

  buildGroup()
  {
    const locale = this.locale;
    this.mount(
      "group",
      "ts-group",
      {
        plugins: ["optgroup_columns"],
        placeholder: locale.text("groupPlaceholder"),
        allowEmptyOption: false,
      },
      () => this.updateGroupStatus()
    );
  }

  buildPlugin()
  {
    const locale = this.locale;
    this.mount(
      "plugin",
      "ts-plugin",
      {
        plugins: [
          { name: "clear_button", options: { title: locale.text("pluginClearTitle") } },
          { name: "dropdown_header", options: { title: locale.text("pluginHeaderTitle") } },
          "no_active_items",
          { name: "remove_button", options: { title: locale.text("pluginRemoveTitle") } },
        ],
        placeholder: locale.text("pluginPlaceholder"),
      },
      () => this.updatePluginStatus()
    );
  }

  buildCheckbox()
  {
    const locale = this.locale;
    this.mount(
      "checkbox",
      "ts-checkbox",
      {
        plugins: ["checkbox_options"],
        placeholder: locale.text("checkboxPlaceholder"),
        hideSelected: false,
      },
      () => this.updateCheckboxStatus()
    );
  }

  buildDragDrop()
  {
    const locale = this.locale;
    this.mount(
      "dragdrop",
      "ts-dragdrop",
      {
        plugins: [
          "drag_drop",
          { name: "remove_button", options: { title: locale.text("pluginRemoveTitle") } },
        ],
        placeholder: locale.text("dragPlaceholder"),
        persist: false,
      },
      () => this.updateDragDropStatus()
    );
  }

  buildForm()
  {
    const locale = this.locale;
    this.mount(
      "form",
      "ts-form-skills",
      {
        plugins: [
          { name: "remove_button", options: { title: locale.text("pluginRemoveTitle") } },
          "caret_position",
        ],
        placeholder: locale.text("formSkillsPlaceholder"),
      },
      () => {
        // status formulir diperbarui saat submit/reset
      }
    );
  }

  buildApi()
  {
    const locale = this.locale;
    this.mount(
      "api",
      "ts-api",
      {
        plugins: [
          { name: "remove_button", options: { title: locale.text("pluginRemoveTitle") } },
          "caret_position",
        ],
        placeholder: locale.text("apiPlaceholder"),
        create: false,
        persist: false,
      },
      () => {
        if (this.apiOperation) this.updateApiOutput(this.apiOperation);
      }
    );
  }

  buildConfigPreview(preserve = false)
  {
    const locale = this.locale;
    const prev = preserve ? this.instances.config?.getValue?.() : null;
    const plugins = ["caret_position", "input_autogrow"];
    const mountPlugins = ["caret_position", "input_autogrow"];
    if (this.config.remove) {
      plugins.push("remove_button");
      mountPlugins.push({ name: "remove_button", options: { title: locale.text("pluginRemoveTitle") } });
    }
    if (this.config.clear) {
      plugins.push("clear_button");
      mountPlugins.push({ name: "clear_button", options: { title: locale.text("pluginClearTitle") } });
    }

    const options = {
      plugins: mountPlugins,
      create: Boolean(this.config.create),
      placeholder: locale.text("configPlaceholder"),
      persist: false,
      hideSelected: Boolean(this.config.hideSelected),
      closeAfterSelect: Boolean(this.config.closeAfterSelect),
    };
    if (this.config.max !== "none") options.maxItems = Number(this.config.max);
    if (Array.isArray(prev) && prev.length) options.items = prev.filter((value) => Boolean(value));

    this.mount("config", "ts-config-preview", options, () => {
      this.updateConfigStatus();
    });
  }

  buildTheme()
  {
    const locale = this.locale;
    this.mount(
      "theme",
      "ts-theme",
      {
        plugins: [
          { name: "remove_button", options: { title: locale.text("pluginRemoveTitle") } },
          "caret_position",
        ],
        placeholder: locale.text("themePlaceholder"),
      },
      () => {}
    );
  }

  // ---------------- Status updates ----------------
  updateBasicStatus()
  {
    const value = this.instances.basic?.getValue?.() || "";
    if (!value) {
      this.setStatus("ts-basic-status", this.locale.text("basicNone"));
      return;
    }
    this.setStatus(
      "ts-basic-status",
      this.locale.format("basicSelected", { value: this.optionText("basic", value) })
    );
  }

  updateTaggingStatus()
  {
    const values = this.instances.tagging?.getValue?.() || [];
    if (!values.length) {
      this.setStatus("ts-tagging-status", this.locale.text("taggingNone"));
      return;
    }
    this.setStatus(
      "ts-tagging-status",
      this.locale.format("taggingSelected", {
        n: values.length,
        items: this.optionTexts("tagging", values).join(", "),
      })
    );
  }

  updateMultipleStatus()
  {
    const values = this.instances.multiple?.getValue?.() || [];
    const max = 3;
    if (!values.length) {
      this.setStatus("ts-multiple-status", this.locale.format("multipleEmpty", { max }));
      return;
    }
    this.setStatus(
      "ts-multiple-status",
      this.locale.format("multipleSelected", {
        n: values.length,
        max,
        items: this.optionTexts("multiple", values).join(", "),
      })
    );
  }

  updateSearchStatus()
  {
    const value = this.instances.search?.getValue?.() || "";
    if (!value) {
      this.setStatus("ts-search-status", this.locale.text("searchPlaceholder"));
      return;
    }
    this.setStatus(
      "ts-search-status",
      this.locale.format("searchSelected", { value: this.optionText("search", value) })
    );
  }

  updateGroupStatus()
  {
    const value = this.instances.group?.getValue?.() || "";
    if (!value) {
      this.setStatus("ts-group-status", this.locale.text("groupPlaceholder"));
      return;
    }
    this.setStatus(
      "ts-group-status",
      this.locale.format("groupSelected", { value: this.optionText("group", value) })
    );
  }

  updatePluginStatus()
  {
    const values = this.instances.plugin?.getValue?.() || [];
    if (!values.length) {
      this.setStatus("ts-plugin-status", this.locale.text("pluginNone"));
      return;
    }
    this.setStatus(
      "ts-plugin-status",
      this.locale.format("pluginSelected", {
        n: values.length,
        items: this.optionTexts("plugin", values).join(", "),
      })
    );
  }

  updateCheckboxStatus()
  {
    const values = this.instances.checkbox?.getValue?.() || [];
    this.setStatus(
      "ts-checkbox-status",
      this.locale.format("checkboxStatus", { n: values.length })
    );
  }

  updateDragDropStatus()
  {
    const values = this.instances.dragdrop?.getValue?.() || [];
    if (!values.length) {
      this.setStatus("ts-dragdrop-status", this.locale.text("dragEmpty"));
      return;
    }
    const items = this.optionTexts("dragdrop", values).join(" \u2192 ");
    this.setStatus("ts-dragdrop-status", this.locale.format("dragOrder", { items }));
  }

  updateApiButtonLabels()
  {
    const disableLabel = this.el("ts-api-disable-label");
    const lockLabel = this.el("ts-api-lock-label");
    const instance = this.instances.api;
    if (disableLabel) {
      disableLabel.textContent = this.locale.text(
        instance?.isDisabled ? "apiOpEnable" : "apiOpDisable"
      );
    }
    if (lockLabel) {
      lockLabel.textContent = this.locale.text(instance?.isLocked ? "apiOpUnlock" : "apiOpLock");
    }
  }

  resetApiView()
  {
    const output = this.el("ts-api-output");
    const instance = this.instances.api;
    if (output && instance) {
      output.textContent = JSON.stringify(
        {
          operation: "init",
          value: instance.getValue(),
          options: Object.keys(instance.options || {}).length,
          disabled: Boolean(instance.isDisabled),
          locked: Boolean(instance.isLocked),
        },
        null,
        2
      );
    }
    this.setStatus("ts-api-status", this.locale.text("apiReady"));
  }

  updateFormResetView()
  {
    const box = this.el("ts-form-result-box");
    const result = this.el("ts-form-result");
    if (box) box.hidden = true;
    if (result) result.textContent = "";
    this.setStatus("ts-form-status", this.locale.text("formReady"));
  }

  updateAllStatuses()
  {
    this.updateBasicStatus();
    this.updateTaggingStatus();
    this.updateMultipleStatus();
    this.updateSearchStatus();
    this.updateGroupStatus();
    this.updatePluginStatus();
    this.updateCheckboxStatus();
    this.updateDragDropStatus();
    this.updateApiButtonLabels();
    if (this.apiOperation) {
      this.updateApiOutput(this.apiOperation);
    } else {
      this.resetApiView();
    }
    this.updateConfigStatus();
    this.updateConfigCode();
    this.refreshFormView();
    this.renderPalette();
    this.updateThemeSiteStatus();
  }

  refreshFormView()
  {
    const box = this.el("ts-form-result-box");
    const result = this.el("ts-form-result");
    const name = (this.el("ts-form-name")?.value || "").trim();
    const skills = this.instances.form?.getValue?.() || [];
    if (box && !box.hidden && name && skills.length >= 2) {
      const message = this.locale.format("formSuccess", {
        name,
        items: this.optionTexts("form", skills).join(", "),
      });
      if (result) result.textContent = message;
      this.setStatus("ts-form-status", message);
      return;
    }
    this.updateFormResetView();
  }

  // ---------------- Configuration section ----------------
  readConfigControls()
  {
    const maxSelect = this.el("ts-config-max");
    this.config = {
      create: Boolean(this.el("ts-config-create")?.checked),
      remove: Boolean(this.el("ts-config-remove")?.checked),
      clear: Boolean(this.el("ts-config-clear")?.checked),
      hideSelected: Boolean(this.el("ts-config-hide-selected")?.checked),
      closeAfterSelect: Boolean(this.el("ts-config-close-selected")?.checked),
      max: maxSelect?.value || "none",
    };
  }

  configSummary()
  {
    const plugins = ["caret_position", "input_autogrow"];
    if (this.config.remove) plugins.push("remove_button");
    if (this.config.clear) plugins.push("clear_button");
    const maxValue = this.config.max === "none" ? "null" : this.config.max;
    return [
      `create: ${this.config.create}`,
      `maxItems: ${maxValue}`,
      `hideSelected: ${this.config.hideSelected}`,
      `closeAfterSelect: ${this.config.closeAfterSelect}`,
      `plugins: ${plugins.join(", ")}`,
    ].join(" | ");
  }

  updateConfigStatus()
  {
    this.setStatus(
      "ts-config-status",
      this.locale.format("configApplied", { summary: this.configSummary() })
    );
  }

  updateConfigCode()
  {
    const code = this.el("ts-config-code");
    if (!code) return;
    const plugins = ["caret_position", "input_autogrow"];
    if (this.config.remove) plugins.push("remove_button");
    if (this.config.clear) plugins.push("clear_button");
    const lines = [
      'new TomSelect("#ts-config-preview", {',
      `  plugins: ${JSON.stringify(plugins)},`,
      `  create: ${this.config.create},`,
      `  maxItems: ${this.config.max === "none" ? "null" : this.config.max},`,
      `  hideSelected: ${this.config.hideSelected},`,
      `  closeAfterSelect: ${this.config.closeAfterSelect},`,
      "  persist: false,",
      `  placeholder: ${JSON.stringify(this.locale.text("configPlaceholder"))},`,
      "});",
    ];
    code.textContent = lines.join("\n");
  }

  applyConfigChange()
  {
    this.readConfigControls();
    this.buildConfigPreview(true);
    this.updateConfigCode();
    this.updateConfigStatus();
  }

  // ---------------- Theme section ----------------
  isDarkSite()
  {
    const root = document.documentElement;
    return root.getAttribute("data-theme") === "dark" || root.classList.contains("dark");
  }

  updateThemeSiteStatus()
  {
    const themeLabel = this.locale.text(this.isDarkSite() ? "dark" : "light");
    this.setStatus("ts-theme-site", this.locale.format("themeSiteLabel", { theme: themeLabel }));
  }

  paletteKey(palette)
  {
    if (palette === "emerald") return "themeEmerald";
    if (palette === "rose") return "themeRose";
    if (palette === "amber") return "themeAmber";
    if (palette === "slate") return "themeSlate";
    return "themeBlue";
  }

  renderPalette()
  {
    document.querySelectorAll("[data-tom-palette]").forEach((button) => {
      const isActive = button.dataset.tomPalette === this.palette;
      button.classList.toggle("is-active", isActive);
      button.setAttribute("aria-pressed", isActive ? "true" : "false");
    });
    const preview = this.el("ts-theme-preview");
    if (preview) preview.setAttribute("data-palette", this.palette);
    this.setStatus(
      "ts-theme-status",
      this.locale.format("themeSelected", { name: this.locale.text(this.paletteKey(this.palette)) })
    );
  }

  // ---------------- API section ----------------
  apiValue()
  {
    return (this.el("ts-api-value")?.value || "").trim();
  }

  writeApiOutput(operation, extra = {})
  {
    const instance = this.instances.api;
    const output = this.el("ts-api-output");
    if (!instance || !output) return;
    const payload = {
      operation,
      value: instance.getValue(),
      options: Object.keys(instance.options || {}).length,
      disabled: Boolean(instance.isDisabled),
      locked: Boolean(instance.isLocked),
      ...extra,
    };
    output.textContent = JSON.stringify(payload, null, 2);
  }

  updateApiOutput(operation)
  {
    this.apiOperation = operation;
    this.writeApiOutput(operation);
    this.updateApiButtonLabels();
    this.setStatus(
      "ts-api-status",
      this.locale.format("apiStatus", {
        operation: this.locale.text(this.apiOperationKey(operation)),
      })
    );
  }

  apiOperationKey(operation)
  {
    const map = {
      addItem: "apiOpAddItem",
      removeItem: "apiOpRemoveItem",
      setValue: "apiOpSetValue",
      clear: "apiOpClear",
      addOption: "apiOpAddOption",
      refreshOptions: "apiOpRefresh",
      disable: "apiOpDisable",
      enable: "apiOpEnable",
      lock: "apiOpLock",
      unlock: "apiOpUnlock",
      focus: "apiOpFocus",
      getValue: "apiOpGet",
    };
    return map[operation] || "apiOpGet";
  }

  runApi(operation)
  {
    const instance = this.instances.api;
    if (!instance) return;
    const value = this.apiValue();

    if (operation === "addItem") {
      if (!value) {
        this.setStatus("ts-api-status", this.locale.text("apiEmptyValue"), true);
        this.toast.show(this.locale.text("apiEmptyValue"), "error");
        return;
      }
      instance.addItem(value);
    } else if (operation === "removeItem") {
      if (!value) {
        this.setStatus("ts-api-status", this.locale.text("apiEmptyValue"), true);
        this.toast.show(this.locale.text("apiEmptyValue"), "error");
        return;
      }
      instance.removeItem(value);
    } else if (operation === "setValue") {
      const values = value
        .split(",")
        .map((part) => part.trim())
        .filter(Boolean);
      instance.setValue(values);
    } else if (operation === "clear") {
      instance.clear();
    } else if (operation === "addOption") {
      if (!value) {
        this.setStatus("ts-api-status", this.locale.text("apiEmptyValue"), true);
        this.toast.show(this.locale.text("apiEmptyValue"), "error");
        return;
      }
      if (instance.options[value]) {
        this.setStatus(
          "ts-api-status",
          this.locale.format("apiOptionExists", { value }),
          true
        );
        this.updateApiOutput(operation);
        return;
      }
      const label = value.charAt(0).toUpperCase() + value.slice(1);
      instance.addOption({ value, text: label });
      instance.refreshOptions(false);
    } else if (operation === "refreshOptions") {
      instance.refreshOptions(false);
    } else if (operation === "disable") {
      instance.disable();
    } else if (operation === "enable") {
      instance.enable();
    } else if (operation === "lock") {
      instance.lock();
    } else if (operation === "unlock") {
      instance.unlock();
    } else if (operation === "focus") {
      instance.focus();
      instance.open();
    } else if (operation === "getValue") {
      // hanya membaca nilai
    }

    this.updateApiOutput(operation);
    this.toast.show(
      this.locale.format("apiStatus", {
        operation: this.locale.text(this.apiOperationKey(operation)),
      }),
      "success"
    );
  }

  // ---------------- Form section ----------------
  submitForm(event)
  {
    event.preventDefault();
    const name = (this.el("ts-form-name")?.value || "").trim();
    const skills = this.instances.form?.getValue?.() || [];

    if (!name) {
      const message = this.locale.text("formErrorName");
      this.setStatus("ts-form-status", message, true);
      this.toast.show(message, "error");
      return;
    }
    if (skills.length < 2) {
      const message = this.locale.text("formErrorSkills");
      this.setStatus("ts-form-status", message, true);
      this.toast.show(message, "error");
      return;
    }

    const message = this.locale.format("formSuccess", {
      name,
      items: this.optionTexts("form", skills).join(", "),
    });
    const box = this.el("ts-form-result-box");
    const result = this.el("ts-form-result");
    if (box) box.hidden = false;
    if (result) result.textContent = message;
    this.setStatus("ts-form-status", message);
    this.toast.show(message, "success");
  }

  resetForm()
  {
    const form = this.el("ts-form");
    if (form) form.reset();
    this.instances.form?.clear?.();
    this.updateFormResetView();
    this.toast.show(this.locale.text("formReset"), "success");
  }

  // ---------------- Control events ----------------
  bindControlEvents()
  {
    const on = (id, eventName, handler) => {
      const element = this.el(id);
      if (element) element.addEventListener(eventName, handler);
    };

    // Basic
    on("ts-basic-clear", "click", () => {
      this.instances.basic?.clear?.();
      this.updateBasicStatus();
    });

    // Tagging
    on("ts-tagging-clear", "click", () => {
      this.instances.tagging?.clear?.();
      this.updateTaggingStatus();
    });

    // Multiple
    on("ts-multiple-clear", "click", () => {
      this.instances.multiple?.clear?.();
      this.updateMultipleStatus();
    });

    // Search
    on("ts-search-clear", "click", () => {
      this.instances.search?.close?.();
      this.setStatus("ts-search-status", this.locale.text("searchClosed"));
    });

    // Plugin
    on("ts-plugin-clear", "click", () => {
      this.instances.plugin?.clear?.();
      this.updatePluginStatus();
    });

    // Checkbox
    on("ts-checkbox-clear", "click", () => {
      this.instances.checkbox?.clear?.();
      this.updateCheckboxStatus();
    });

    // Drag & drop
    on("ts-dragdrop-reset", "click", () => {
      this.instances.dragdrop?.setValue?.(["riset", "wireframe", "visual"]);
      this.updateDragDropStatus();
    });

    // Form
    const form = this.el("ts-form");
    if (form) form.addEventListener("submit", (event) => this.submitForm(event));
    on("ts-form-reset", "click", () => this.resetForm());

    // API
    on("ts-api-add-item", "click", () => this.runApi("addItem"));
    on("ts-api-remove-item", "click", () => this.runApi("removeItem"));
    on("ts-api-set-value", "click", () => this.runApi("setValue"));
    on("ts-api-clear", "click", () => this.runApi("clear"));
    on("ts-api-add-option", "click", () => this.runApi("addOption"));
    on("ts-api-refresh", "click", () => this.runApi("refreshOptions"));
    on("ts-api-toggle-disable", "click", () => {
      const instance = this.instances.api;
      if (!instance) return;
      this.runApi(instance.isDisabled ? "enable" : "disable");
    });
    on("ts-api-toggle-lock", "click", () => {
      const instance = this.instances.api;
      if (!instance) return;
      this.runApi(instance.isLocked ? "unlock" : "lock");
    });
    on("ts-api-focus", "click", () => this.runApi("focus"));
    on("ts-api-get", "click", () => this.runApi("getValue"));

    // Config
    [
      "ts-config-create",
      "ts-config-remove",
      "ts-config-clear",
      "ts-config-hide-selected",
      "ts-config-close-selected",
      "ts-config-max",
    ].forEach((id) => {
      on(id, "change", () => this.applyConfigChange());
    });

    // Theme
    document.querySelectorAll("[data-tom-palette]").forEach((button) => {
      button.addEventListener("click", () => {
        this.palette = button.dataset.tomPalette || "blue";
        this.renderPalette();
      });
    });
    on("ts-theme-toggle", "click", () => {
      const themeToggle = this.el("theme-toggle");
      if (themeToggle) {
        themeToggle.click();
      } else {
        const root = document.documentElement;
        const dark = root.getAttribute("data-theme") === "dark";
        root.setAttribute("data-theme", dark ? "light" : "dark");
        root.classList.toggle("dark", !dark);
        this.updateThemeSiteStatus();
      }
    });
  }
}

if (document.readyState === "loading") {
  document.addEventListener("DOMContentLoaded", () => new TomSelectController().init());
} else {
  new TomSelectController().init();
}
