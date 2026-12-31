import { sponsorData } from "/js/data/sponsor-data.js";

class ToastStack {
  constructor(root) {
    this.root = root;
    this.region = null;
  }

  init() {
    if (!this.root) return;
    this.region = document.createElement("div");
    this.region.className = "ez-sponsors-toast-region";
    this.region.setAttribute("aria-live", "polite");
    this.root.appendChild(this.region);
  }

  show(message, type = "info") {
    if (!this.region) return;

    const toast = document.createElement("p");
    toast.className = "ez-sponsors-toast";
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

class SponsorSlider {
  constructor(sponsors) {
    this.sponsors = sponsors;
    this.list = document.getElementById("sponsor-slider-list");
    this.container = document.getElementById("sponsorSplideContainer");
  }

  init() {
    if (!this.list || !this.container) return;

    if (typeof Splide === "undefined") {
      console.warn("Splide.js is not loaded or not needed on this page.");
      return;
    }

    this.list.replaceChildren(...this.sponsors.map((sponsor) => this.createSlide(sponsor)));

    window.setTimeout(() => {
      new Splide(this.container, {
        type: "loop",
        perPage: 5,
        perMove: 1,
        autoplay: true,
        interval: 3000,
        pauseOnHover: false,
        arrows: false,
        pagination: false,
        gap: "1rem",
        breakpoints: {
          1200: { perPage: 5 },
          1024: { perPage: 4 },
          768: { perPage: 3 },
          640: { perPage: 1 },
        },
      }).mount();
    }, 100);
  }

  createSlide(sponsor) {
    const slide = document.createElement("li");
    slide.className = "splide__slide flex justify-center items-center p-4";

    const link = this.createLink(sponsor);
    slide.appendChild(link ?? this.createLogo(sponsor, "w-32 h-32 object-contain rounded-lg bg-white shadow-md p-2", 128));
    return slide;
  }

  createLogo(sponsor, className, size) {
    const image = document.createElement("img");
    image.src = sponsor.logoUrl;
    image.alt = `${sponsor.name} Logo`;
    image.className = className;
    image.width = size;
    image.height = size;
    image.loading = "lazy";
    image.addEventListener("error", () => {
      image.src = `https://placehold.co/96x96/CCCCCC/666666?text=${encodeURIComponent(sponsor.name)}`;
    });
    return image;
  }

  createLink(sponsor) {
    if (!sponsor.websiteUrl) return null;
    const link = document.createElement("a");
    link.href = sponsor.websiteUrl;
    link.target = "_blank";
    link.rel = "noopener noreferrer";
    link.appendChild(this.createLogo(sponsor, "w-32 h-32 object-contain rounded-lg bg-white shadow-md p-2", 128));
    return link;
  }
}

class SponsorShowcase {
  constructor(root, sponsors) {
    this.root = root;
    this.sponsors = sponsors;
  }

  init() {
    if (!this.root || this.sponsors.length === 0) return;
    this.root.replaceChildren(...this.sponsors.map((sponsor) => this.createCard(sponsor)));
  }

  createCard(sponsor) {
    const card = document.createElement("article");
    card.className = "ez-sponsors-supporter flex h-full flex-col rounded-2xl border border-slate-200 bg-slate-50 p-5 transition-all duration-200 hover:-translate-y-0.5 hover:border-sky-200 hover:bg-white hover:shadow-md";

    const top = document.createElement("div");
    top.className = "flex items-start gap-4";

    const logo = document.createElement("img");
    logo.src = sponsor.logoUrl;
    logo.alt = `${sponsor.name} Logo`;
    logo.width = 56;
    logo.height = 56;
    logo.loading = "lazy";
    logo.className = "h-14 w-14 shrink-0 rounded-xl bg-white object-contain p-1.5 shadow-sm";
    logo.addEventListener("error", () => {
      logo.src = `https://placehold.co/96x96/CCCCCC/666666?text=${encodeURIComponent(sponsor.name)}`;
    });

    const identity = document.createElement("div");
    identity.className = "min-w-0 flex-1";

    const name = document.createElement("h3");
    name.className = "text-base font-semibold text-slate-900";
    name.textContent = sponsor.name;
    identity.appendChild(name);

    if (sponsor.description) {
      const description = document.createElement("p");
      description.className = "mt-1 text-xs leading-relaxed text-slate-500";
      description.textContent = sponsor.description;
      identity.appendChild(description);
    }

    top.append(logo, identity);
    card.appendChild(top);

    if (sponsor.websiteUrl) {
      const link = document.createElement("a");
      link.href = sponsor.websiteUrl;
      link.target = "_blank";
      link.rel = "noopener noreferrer";
      link.className = "mt-auto inline-flex items-center gap-1.5 pt-4 text-xs font-semibold text-sky-700 transition-colors hover:text-sky-900";
      link.textContent = "Kunjungi situs";
      const icon = document.createElement("i");
      icon.setAttribute("data-lucide", "arrow-up-right");
      icon.className = "h-3.5 w-3.5";
      icon.setAttribute("aria-hidden", "true");
      link.appendChild(icon);
      card.appendChild(link);
    }

    return card;
  }
}

class SponsorAccordion {
  constructor(group) {
    this.group = group;
    this.allowMultiple = group.dataset.accordionMultiple === "true";
    this.headers = [...group.querySelectorAll(".accordion-header")].filter(
      (header) => header.closest("[data-accordion-group]") === group
    );
  }

  init() {
    if (!this.headers.length) return;

    this.headers.forEach((header) => {
      header.addEventListener("click", () => this.toggle(header));
      this.setOpen(header, false);
    });
  }

  toggle(header) {
    const isExpanded = header.getAttribute("aria-expanded") === "true";

    if (!this.allowMultiple) {
      this.headers.forEach((other) => {
        if (other !== header) this.setOpen(other, false);
      });
    }

    this.setOpen(header, !isExpanded);
  }

  setOpen(header, open) {
    const item = header.closest(".accordion-item");
    const content = item?.querySelector(".accordion-content");
    const chevron = header.querySelector(".lucide-chevron-down");

    header.setAttribute("aria-expanded", open ? "true" : "false");
    if (content) {
      content.hidden = !open;
      content.classList.toggle("hidden", !open);
    }
    if (chevron) {
      chevron.classList.toggle("rotate-180", open);
      chevron.classList.toggle("rotate-0", !open);
    }
  }
}

class SponsorCopy {
  constructor(root) {
    this.root = root;
    this.buttons = [...root.querySelectorAll("[data-sponsor-copy-email]")];
    this.toast = new ToastStack(root);
    this.resetTimers = new Map();
  }

  init() {
    if (!this.buttons.length) return;
    this.toast.init();
    this.buttons.forEach((button) => {
      button.addEventListener("click", () => this.copy(button));
    });
  }

  async copy(button) {
    const value = button.dataset.copyValue ?? "";
    const label = button.querySelector("[data-copy-label]");

    try {
      await this.writeClipboard(value);
      button.classList.add("is-copied");
      if (label) label.textContent = "Tersalin!";
      this.toast.show("Email sponsor berhasil disalin.", "success");
    } catch {
      if (label) label.textContent = "Gagal";
      this.toast.show("Gagal menyalin email. Silakan salin secara manual.", "error");
    }

    window.clearTimeout(this.resetTimers.get(button));
    this.resetTimers.set(
      button,
      window.setTimeout(() => {
        button.classList.remove("is-copied");
        if (label) label.textContent = "Salin Email";
      }, 2000)
    );
  }

  async writeClipboard(text) {
    if (navigator.clipboard && window.isSecureContext) {
      await navigator.clipboard.writeText(text);
      return;
    }

    const helper = document.createElement("textarea");
    helper.value = text;
    helper.setAttribute("readonly", "");
    helper.style.position = "fixed";
    helper.style.opacity = "0";
    document.body.appendChild(helper);
    helper.select();
    try {
      if (!document.execCommand("copy")) {
        throw new Error("Perintah salin tidak didukung browser.");
      }
    } finally {
      document.body.removeChild(helper);
    }
  }
}

class AnchorNav {
  constructor(root) {
    this.root = root;
    this.header = document.querySelector("header");
  }

  init() {
    this.root.addEventListener("click", (event) => {
      const link = event.target.closest('a[href^="#"]');
      if (!link) return;
      const id = link.getAttribute("href").slice(1);
      if (!id) return;
      const target = document.getElementById(id);
      if (!target) return;
      event.preventDefault();
      this.scrollTo(target, id);
    });

    if (window.location.hash) {
      const id = window.location.hash.slice(1);
      const target = document.getElementById(id);
      if (target && this.root.contains(target)) {
        window.setTimeout(() => this.scrollTo(target, id, "instant"), 60);
      }
    }
  }

  scrollTo(target, id, behavior = "smooth") {
    const headerHeight = this.header?.getBoundingClientRect().height ?? 0;
    const headerPosition = this.header ? getComputedStyle(this.header).position : "fixed";
    const headerInFlow = headerPosition !== "fixed" && headerPosition !== "sticky" ? headerHeight : 0;
    const top = window.scrollY + target.getBoundingClientRect().top - headerHeight - 24 - headerInFlow;
    const reduced = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
    window.scrollTo({ top: Math.max(0, top), behavior: reduced ? "auto" : behavior });
    window.history.pushState(null, "", `#${id}`);
  }
}

class SponsorsPageController {
  constructor() {
    this.root = document.querySelector(".ez-sponsors");
  }

  init() {
    if (!this.root) return;

    new AnchorNav(this.root).init();
    new SponsorSlider(sponsorData).init();
    new SponsorShowcase(this.root.querySelector("[data-sponsor-showcase]"), sponsorData).init();
    new SponsorCopy(this.root).init();
    this.root.querySelectorAll("[data-accordion-group]").forEach((group) => {
      new SponsorAccordion(group).init();
    });

    window.lucide?.createIcons?.();
  }
}

const boot = () => {
  window.sponsorsPageController = new SponsorsPageController();
  window.sponsorsPageController.init();
};

if (document.readyState === "loading") {
  document.addEventListener("DOMContentLoaded", boot);
} else {
  boot();
}
