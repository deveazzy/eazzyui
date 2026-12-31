/*
 * @author    [EazZy Studio]
 * @copyright Copyright (c) [2025] [EazZy Studio]
 * @license   https://opensource.org/licenses/MIT MIT License
 */

import { galleryData } from "../data/gallery-data.js";

const GALLERY_TEXT = {
  id: {
    countFmt: "Menampilkan {shown} dari {total} proyek",
    viewAria: "Lihat proyek {title}",
    closeAria: "Tutup galeri",
    allLabel: "Semua",
    categories: {
      "web-dev": "Web Development",
      "ui-ux": "Desain UI/UX",
      apps: "Aplikasi",
    },
    items: {
      1: {
        title: "Pengembangan Situs E-commerce",
        description: "Desain dan pengembangan situs e-commerce modern.",
      },
      2: {
        title: "Desain Aplikasi Mobile",
        description: "Prototipe dan mockup untuk aplikasi mobile banking.",
      },
      3: {
        title: "Aplikasi Manajemen Proyek",
        description: "Aplikasi desktop untuk manajemen tugas dan tim.",
      },
      4: {
        title: "Dashboard Analitik",
        description: "Implementasi dashboard interaktif dengan ApexCharts.",
      },
      5: {
        title: "Redesain Halaman Beranda",
        description: "Studi kasus untuk perbaikan UX pada halaman beranda.",
      },
    },
  },
  en: {
    countFmt: "Showing {shown} of {total} projects",
    viewAria: "View project {title}",
    closeAria: "Close gallery",
    allLabel: "All",
    categories: {
      "web-dev": "Web Development",
      "ui-ux": "UI/UX Design",
      apps: "Application",
    },
    items: {
      1: {
        title: "E-commerce Site Development",
        description: "Design and development of modern e-commerce sites.",
      },
      2: {
        title: "Mobile Application Design",
        description: "Prototype and mockup for mobile banking application.",
      },
      3: {
        title: "Project Management Application",
        description: "Desktop application for task and team management.",
      },
      4: {
        title: "Analytics Dashboard",
        description: "Implement interactive dashboards with ApexCharts.",
      },
      5: {
        title: "Home Page Redesign",
        description: "Case study for UX improvement on home page.",
      },
    },
  },
};

class GalleryLocale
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

  pack()
  {
    return GALLERY_TEXT[this.lang] || GALLERY_TEXT.id;
  }

  text(key, vars = {})
  {
    const pack = this.pack();
    const template = Object.prototype.hasOwnProperty.call(pack, key)
      ? pack[key]
      : GALLERY_TEXT.id[key] || key;
    return String(template).replace(/\{(\w+)\}/g, (match, name) => {
      return Object.prototype.hasOwnProperty.call(vars, name) ? String(vars[name]) : match;
    });
  }

  category(category)
  {
    const pack = this.pack();
    if (pack.categories && Object.prototype.hasOwnProperty.call(pack.categories, category)) {
      return pack.categories[category];
    }
    return category;
  }

  item(item)
  {
    const pack = this.pack();
    const translated = pack.items && pack.items[item.id] ? pack.items[item.id] : null;
    return {
      title: translated && translated.title ? translated.title : item.title,
      description: translated && translated.description ? translated.description : item.description,
    };
  }
}

class GalleryCollection
{
  constructor(grid, slidesList, locale)
  {
    this.grid = grid;
    this.slidesList = slidesList;
    this.locale = locale;
    this.items = Array.isArray(galleryData) ? galleryData : [];
    this.views = [];
    this.filter = "*";
    this.shown = this.items.length;
  }

  init()
  {
    if (!this.grid) return;
    this.render();
  }

  render()
  {
    this.grid.innerHTML = "";
    if (this.slidesList) this.slidesList.innerHTML = "";
    this.views = [];

    this.items.forEach((item, index) => {
      const wrapper = document.createElement("div");
      wrapper.className = `gallery-item w-full sm:w-1/2 md:w-1/3 lg:w-1/4 p-2 ${item.category}`;
      wrapper.setAttribute("data-gallery-id", String(item.id));

      const card = document.createElement("article");
      card.className = "ez-gl-card group h-full";
      card.setAttribute("data-index", String(index));
      card.setAttribute("data-gallery-id", String(item.id));
      card.setAttribute("translate", "no");

      const openButton = document.createElement("button");
      openButton.type = "button";
      openButton.className = "ez-gl-open block w-full cursor-pointer text-left";
      openButton.setAttribute("data-index", String(index));

      const media = document.createElement("span");
      media.className = "ez-gl-media relative block overflow-hidden";

      const img = document.createElement("img");
      img.className = "ez-gl-img block h-auto w-full";
      img.src = item.imageUrl;
      img.alt = "";

      const overlay = document.createElement("span");
      overlay.className = "ez-gl-overlay pointer-events-none absolute inset-0 flex items-center justify-center";
      overlay.setAttribute("aria-hidden", "true");
      overlay.innerHTML = `
        <span class="ez-gl-zoom inline-flex h-11 w-11 items-center justify-center rounded-full">
          <i data-lucide="maximize-2" class="h-5 w-5"></i>
        </span>
      `;

      media.appendChild(img);
      media.appendChild(overlay);
      openButton.appendChild(media);

      const body = document.createElement("div");
      body.className = "ez-gl-body p-4";

      const badge = document.createElement("span");
      badge.className = `ez-gl-badge ez-gl-badge--${item.category}`;

      const title = document.createElement("h3");
      title.className = "ez-gl-title mt-2";

      const description = document.createElement("p");
      description.className = "ez-gl-desc mt-1";

      body.appendChild(badge);
      body.appendChild(title);
      body.appendChild(description);

      card.appendChild(openButton);
      card.appendChild(body);
      wrapper.appendChild(card);
      this.grid.appendChild(wrapper);

      let slide = null;
      let slideImg = null;
      if (this.slidesList) {
        slide = document.createElement("li");
        slide.className = "splide__slide flex items-center justify-center";
        slide.setAttribute("translate", "no");
        slide.setAttribute("data-gallery-id", String(item.id));

        slideImg = document.createElement("img");
        slideImg.setAttribute("data-splide-lazy", item.imageUrl);
        slideImg.alt = "";
        slideImg.className = "ez-gl-slide-img h-auto w-auto max-h-full max-w-full object-contain";

        slide.appendChild(slideImg);
        this.slidesList.appendChild(slide);
      }

      this.views.push({
        id: item.id,
        item,
        wrapper,
        card,
        openButton,
        img,
        badge,
        title,
        description,
        slide,
        slideImg,
      });
    });

    this.updateLocale();
    this.refreshIcons();
  }

  updateLocale()
  {
    this.views.forEach((view) => {
      const meta = this.locale.item(view.item);
      const categoryLabel = this.locale.category(view.item.category);
      view.badge.textContent = categoryLabel;
      view.title.textContent = meta.title;
      view.description.textContent = meta.description;
      view.img.alt = meta.title;
      view.openButton.setAttribute(
        "aria-label",
        this.locale.text("viewAria", { title: meta.title })
      );
      if (view.slideImg) view.slideImg.alt = meta.title;
    });

    if (this.slidesList) {
      this.slidesList.querySelectorAll(".splide__slide").forEach((slide) => {
        const id = parseInt(slide.getAttribute("data-gallery-id"), 10);
        const view = this.views.find((candidate) => candidate.id === id);
        if (!view) return;
        const img = slide.querySelector("img");
        if (img) img.alt = this.locale.item(view.item).title;
      });
    }
  }

  refreshIcons()
  {
    if (window.lucide && typeof window.lucide.createIcons === "function") {
      window.lucide.createIcons();
    }
  }

  applyFilter(filter)
  {
    this.filter = filter || "*";
    const targetClass = this.filter === "*" ? null : this.filter.replace(/^\./, "");
    let shown = 0;

    this.views.forEach((view) => {
      const matches = targetClass === null
        || view.item.category === targetClass
        || (targetClass !== "" && view.wrapper.classList.contains(targetClass));
      view.wrapper.style.display = matches ? "block" : "none";
      if (matches) shown += 1;
    });

    this.shown = shown;
    return shown;
  }

  total()
  {
    return this.views.length;
  }
}

class GalleryMasonryLayout
{
  constructor(grid)
  {
    this.grid = grid;
    this.masonry = null;
    this.images = null;
    this.boundWindowLoad = false;
  }

  init()
  {
    if (!this.grid) return;
    this.createMasonry();
    this.bindImagesLoaded();
  }

  createMasonry()
  {
    if (this.masonry || typeof window.Masonry !== "function") return;
    this.masonry = new window.Masonry(this.grid, {
      itemSelector: ".gallery-item",
      percentPosition: true,
      gutter: 0,
    });
  }

  bindImagesLoaded()
  {
    if (typeof window.imagesLoaded !== "function") {
      this.layout();
      return;
    }

    this.images = window.imagesLoaded(this.grid);
    this.images.on("progress", () => this.layout());
    this.images.on("always", () => this.layout());

    if (!this.boundWindowLoad) {
      this.boundWindowLoad = true;
      window.addEventListener("load", () => this.layout());
    }
  }

  layout()
  {
    if (!this.masonry) this.createMasonry();
    if (this.masonry) this.masonry.layout();
  }
}

class GalleryFilterBar
{
  constructor(root, countElement, locale, collection, onLayout)
  {
    this.root = root;
    this.countElement = countElement;
    this.locale = locale;
    this.collection = collection;
    this.onLayout = onLayout;
    this.currentFilter = "*";
    this.currentShown = collection.total();
  }

  init()
  {
    if (!this.root) return;

    if (this.countElement) {
      this.countElement.setAttribute("translate", "no");
    }

    const checked = this.root.querySelector("button[data-filter].is-checked");
    if (checked) {
      this.currentFilter = checked.getAttribute("data-filter") || "*";
    }

    this.syncButtons();
    this.currentShown = this.collection.applyFilter(this.currentFilter);
    this.updateCount();

    this.root.addEventListener("click", (event) => {
      const button = event.target.closest("button[data-filter]");
      if (!button || !this.root.contains(button)) return;
      this.select(button.getAttribute("data-filter") || "*");
    });
  }

  select(filter)
  {
    this.currentFilter = filter;
    this.syncButtons();
    this.currentShown = this.collection.applyFilter(this.currentFilter);
    this.updateCount();
    if (typeof this.onLayout === "function") this.onLayout();
  }

  syncButtons()
  {
    this.root.querySelectorAll("button[data-filter]").forEach((button) => {
      const isActive = (button.getAttribute("data-filter") || "*") === this.currentFilter;
      button.classList.toggle("is-checked", isActive);
      button.setAttribute("aria-pressed", isActive ? "true" : "false");
    });
  }

  updateCount()
  {
    if (!this.countElement) return;
    this.countElement.textContent = this.locale.text("countFmt", {
      shown: this.currentShown,
      total: this.collection.total(),
    });
  }

  refreshLocale()
  {
    this.updateCount();
  }
}

class GalleryModal
{
  constructor(root, locale)
  {
    this.root = root;
    this.locale = locale;
    this.closeButton = root ? root.querySelector("#splide-modal-close") : null;
    this.instance = null;
    this.activeIndex = null;
  }

  init()
  {
    if (!this.root) return;
    this.updateLabels();

    if (this.closeButton) {
      this.closeButton.addEventListener("click", () => this.close());
    }

    this.root.addEventListener("click", (event) => {
      if (event.target === this.root) this.close();
    });

    document.addEventListener("keydown", (event) => {
      if (event.key === "Escape" && this.isOpen()) {
        event.preventDefault();
        this.close();
      }
    });
  }

  isOpen()
  {
    return this.root ? this.root.classList.contains("is-open") : false;
  }

  updateLabels()
  {
    if (this.closeButton) {
      this.closeButton.setAttribute("aria-label", this.locale.text("closeAria"));
    }
  }

  open(index)
  {
    if (!this.root) return;
    this.root.classList.remove("opacity-0", "invisible", "pointer-events-none");
    this.root.classList.add("is-open");
    this.root.setAttribute("aria-hidden", "false");
    this.activeIndex = index;

    if (this.instance) {
      this.instance.destroy(true);
      this.instance = null;
    }

    const SplideConstructor = window.Splide;
    if (typeof SplideConstructor !== "function") return;
    this.instance = new SplideConstructor("#splide-main", {
      type: "loop",
      start: index,
      lazyLoad: "nearby",
      heightRatio: 0.7,
      pagination: true,
      arrows: true,
    });
    this.instance.mount();
  }

  close()
  {
    if (!this.root) return;
    this.root.classList.add("opacity-0", "invisible", "pointer-events-none");
    this.root.classList.remove("is-open");
    this.root.setAttribute("aria-hidden", "true");
    this.activeIndex = null;

    if (this.instance) {
      this.instance.destroy(true);
      this.instance = null;
    }
  }
}

class GalleryController
{
  constructor()
  {
    this.root = document.querySelector(".ez-gallery");
    this.locale = new GalleryLocale();
    this.collection = null;
    this.layout = null;
    this.filterBar = null;
    this.modal = null;
    this.ready = false;
  }

  init()
  {
    if (!this.root || this.ready) return;

    const grid = this.root.querySelector("#gallery-grid");
    const slidesList = this.root.querySelector("#splide-main .splide__list");

    this.collection = new GalleryCollection(grid, slidesList, this.locale);
    this.collection.init();

    this.layout = new GalleryMasonryLayout(grid);
    this.layout.init();

    this.filterBar = new GalleryFilterBar(
      this.root.querySelector("#gallery-filters"),
      this.root.querySelector("#gallery-count"),
      this.locale,
      this.collection,
      () => this.layout.layout()
    );
    this.filterBar.init();

    this.modal = new GalleryModal(this.root.querySelector("#splide-modal"), this.locale);
    this.modal.init();

    if (grid) {
      grid.addEventListener("click", (event) => {
        const trigger = event.target.closest("[data-index]");
        if (!trigger) return;
        const index = parseInt(trigger.getAttribute("data-index"), 10);
        if (Number.isNaN(index)) return;
        this.modal.open(index);
      });
    }

    this.bindLanguageEvents();
    this.ready = true;
  }

  bindLanguageEvents()
  {
    document.addEventListener("eaz:languagechange", (event) => {
      const nextLang = event?.detail?.lang;
      this.locale.setLanguage(
        nextLang === "en" ? "en" : nextLang === "id" ? "id" : this.locale.detectLanguage()
      );
      this.collection.updateLocale();
      this.filterBar.refreshLocale();
      this.modal.updateLabels();
      if (this.layout) this.layout.layout();
    });
  }
}

function initGalleryPage()
{
  if (window.galleryController) return;
  const controller = new GalleryController();
  window.galleryController = controller;
  controller.init();
}

if (document.readyState === "loading") {
  document.addEventListener("DOMContentLoaded", initGalleryPage);
} else {
  initGalleryPage();
}
