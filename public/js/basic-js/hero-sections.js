class BaseHeroSlider {
  constructor(elementId, options) {
    this.element = document.getElementById(elementId);
    this.options = options;
    this.splide = null;
  }

  init() {
    if (!this.element || typeof Splide === "undefined") return;

    this.splide = new Splide(this.element, this.options);
    this.splide.on("mounted", () => this.handleMounted());
    this.splide.on("move", (newIndex, oldIndex) => this.handleMove(newIndex, oldIndex));
    this.mount();
  }

  mount() {
    this.splide.mount();
  }

  slideAt(index) {
    return this.splide?.Components.Slides.getAt(index)?.slide || null;
  }

  handleMounted() {
    const initial = this.slideAt(0);
    if (initial) this.enterSlide(initial);
  }

  handleMove(newIndex, oldIndex) {
    const oldSlide = this.slideAt(oldIndex);
    const newSlide = this.slideAt(newIndex);
    if (oldSlide) this.leaveSlide(oldSlide);
    if (newSlide) this.enterSlide(newSlide);
  }

  enterSlide(slide) {
    this.animate(slide, true);
  }

  leaveSlide(slide) {
    this.animate(slide, false);
  }

  animate() {}
}

class HeroV1Slider extends BaseHeroSlider {
  constructor() {
    super("splide-hero-main", {
      type: "loop",
      autoplay: true,
      interval: 6000,
      lazyLoad: "sequential",
      arrows: true,
      pagination: true,
      speed: 1000,
      pauseOnHover: true,
      keyboard: true,
      easing: "cubic-bezier(0.25, 0.1, 0.25, 1.0)",
    });
    this.animationClasses = [
      "animate__animated",
      "animate__zoomIn",
      "animate__fadeInUp",
      "animate__bounceIn",
      "animate__fadeInDown",
      "animate__fadeInRight",
    ];
  }

  enterSlide(slide) {
    const image = slide.querySelector(".splide-img");
    if (!image) {
      this.animate(slide, true);
      return;
    }

    const run = () => this.animate(slide, true);
    if (typeof imagesLoaded === "function") {
      imagesLoaded(image, run);
    } else {
      run();
    }
  }

  animate(slide, isEntering) {
    const image = slide.querySelector(".splide-img");
    const caption = slide.querySelector(".splide-caption");
    if (!caption) return;

    const parts = [
      caption.querySelector(".hero-icon"),
      caption.querySelector(".hero-heading"),
      caption.querySelector(".hero-text"),
      caption.querySelector(".hero-cta"),
    ].filter(Boolean);

    const [icon, heading, text, cta] = parts;
    const textParts = [heading, text, cta].filter(Boolean);
    parts.forEach((el) => el.classList.remove(...this.animationClasses));
    textParts.forEach((el) => {
      el.style.opacity = "0";
    });
    image?.classList.remove("scale-105");
    caption.classList.add("opacity-0");

    if (!isEntering) return;

    setTimeout(() => {
      caption.classList.remove("opacity-0");
      image?.classList.add("scale-105");
      icon?.classList.add("animate__animated");
      textParts.forEach((el) => {
        el.style.opacity = "1";
        el.classList.add("animate__animated");
      });

      if (caption.classList.contains("items-start")) {
        icon?.classList.add("animate__zoomIn");
        heading?.classList.add("animate__fadeInUp");
        text?.classList.add("animate__fadeInUp");
        cta?.classList.add("animate__bounceIn");
      } else if (caption.classList.contains("items-center")) {
        icon?.classList.add("animate__fadeInDown");
        heading?.classList.add("animate__zoomIn");
        text?.classList.add("animate__fadeInUp");
        cta?.classList.add("animate__bounceIn");
      } else if (caption.classList.contains("items-end")) {
        icon?.classList.add("animate__fadeInRight");
        heading?.classList.add("animate__fadeInRight");
        text?.classList.add("animate__fadeInRight");
        cta?.classList.add("animate__bounceIn");
      }
    }, 750);
  }
}

class HeroEffectSlider extends BaseHeroSlider {
  constructor(elementId, options, iconEntrance) {
    super(elementId, options);
    this.iconEntrance = iconEntrance;
    this.animationClasses = [
      "animate__animated",
      "animate__infinite",
      "animate__slow",
      "animate__fadeInUp",
      iconEntrance,
    ];
  }

  populateBackground(container) {}

  decorateIcon(icon) {}

  animate(slide, isEntering) {
    const caption = slide.querySelector(".splide-caption");
    const background = slide.querySelector(
      this.options.shapeTone ? ".shape-container" : ".circuit-container"
    );
    if (!caption || !background) return;

    const icon = caption.querySelector(".hero-icon");
    const textParts = [
      caption.querySelector(".hero-heading"),
      caption.querySelector(".hero-text"),
      caption.querySelector(".hero-cta"),
    ].filter(Boolean);

    icon?.classList.remove(...this.animationClasses);
    textParts.forEach((el) => {
      el.classList.remove(...this.animationClasses);
      el.style.animationDelay = "";
      el.style.opacity = "0";
    });
    background.innerHTML = "";

    if (!isEntering) return;

    this.populateBackground(background);
    setTimeout(() => {
      if (icon) {
        icon.classList.add("animate__animated", this.iconEntrance, "animate__infinite", "animate__slow");
        this.decorateIcon(icon);
      }
      textParts.forEach((el, index) => {
        el.style.opacity = "1";
        el.classList.add("animate__animated", "animate__fadeInUp");
        el.style.animationDelay = `${0.5 + index * 0.3}s`;
      });
    }, 500);
  }
}

class HeroV2Slider extends HeroEffectSlider {
  constructor() {
    super(
      "splide-hero-main-v2",
      {
        type: "loop",
        autoplay: true,
        interval: 8000,
        arrows: true,
        pagination: true,
        speed: 1000,
        pauseOnHover: true,
        keyboard: true,
        easing: "cubic-bezier(0.25, 0.1, 0.25, 1.0)",
        shapeTone: true,
      },
      "animate__flip"
    );
  }

  populateBackground(container) {
    const isDesktop = window.innerWidth >= 768;
    for (let i = 0; i < 30; i += 1) {
      const shape = document.createElement("div");
      shape.classList.add("shape-item");
      const size = isDesktop ? Math.random() * 60 + 40 : Math.random() * 12 + 4;
      const dimension = isDesktop ? `${size}px` : `${size}vw`;
      shape.style.width = dimension;
      shape.style.height = dimension;
      shape.style.top = `${Math.random() * 100}%`;
      shape.style.left = `${Math.random() * 100}%`;
      container.appendChild(shape);
      setTimeout(() => shape.classList.add("is-visible"), Math.random() * 1000);
    }
  }
}

class HeroV3Slider extends HeroEffectSlider {
  constructor() {
    super(
      "splide-hero-main-v3",
      {
        type: "loop",
        autoplay: true,
        interval: 8000,
        arrows: true,
        pagination: true,
        speed: 1000,
        pauseOnHover: true,
        keyboard: true,
        easing: "cubic-bezier(0.25, 0.1, 0.25, 1.0)",
      },
      "animate__rubberBand"
    );
  }

  populateBackground(container) {
    for (let i = 0; i < 40; i += 1) {
      const line = document.createElement("div");
      line.className = "line-item";
      const horizontal = Math.random() > 0.5;
      const length = Math.random() * 200 + 50;
      line.style.width = horizontal ? "0px" : "2px";
      line.style.height = horizontal ? "2px" : "0px";
      line.style.top = `${Math.random() * 100}%`;
      line.style.left = `${Math.random() * 100}%`;
      container.appendChild(line);
      setTimeout(() => {
        line.classList.add("is-visible");
        if (horizontal) {
          line.style.width = `${length}px`;
        } else {
          line.style.height = `${length}px`;
        }
      }, Math.random() * 1500);
    }
  }
}

class HeroV4Slider extends HeroV3Slider {
  constructor() {
    super();
    this.options = {
      type: "loop",
      autoplay: true,
      interval: 4000,
      arrows: true,
      pagination: false,
      speed: 700,
      pauseOnHover: true,
      keyboard: true,
      easing: "cubic-bezier(0.25, 0.1, 0.25, 1.0)",
    };
    this.element = document.getElementById("splide-hero-main-v4");
    this.thumbnails = [];
    this.track = null;
    this.viewport = null;
  }

  handleMounted() {
    super.handleMounted();
    this.setupThumbnails();
  }

  setupThumbnails() {
    this.viewport = document.getElementById("hero-thumbnails-container-v4");
    if (!this.viewport) return;

    this.viewport.innerHTML = "";
    this.track = document.createElement("div");
    this.track.className = "thumbnail-track";
    this.viewport.appendChild(this.track);
    this.thumbnails = [];

    this.splide.Components.Slides.get(true).forEach((slideComponent, index) => {
      const button = document.createElement("button");
      button.type = "button";
      button.className = "thumbnail-item";
      button.setAttribute("aria-label", `Tampilkan slide ${index + 1}`);
      const icon = slideComponent.slide.querySelector(".hero-icon");
      if (icon) {
        const clone = icon.cloneNode(true);
        clone.removeAttribute("data-lucide");
        clone.removeAttribute("style");
        clone.setAttribute("aria-hidden", "true");
        button.appendChild(clone);
      }
      button.addEventListener("click", () => this.splide.go(index));
      this.track.appendChild(button);
      this.thumbnails.push(button);
    });

    if (!this.thumbnails.length) return;

    this.splide.on("active", (activeSlide) => {
      this.updateThumbnailState(activeSlide.slideIndex ?? 0);
    });
    this.updateThumbnailState(this.splide.Components.Controller.getIndex());
    window.addEventListener("resize", () => {
      setTimeout(
        () => this.updateThumbnailState(this.splide.Components.Controller.getIndex()),
        100
      );
    });
  }

  updateThumbnailState(activeIndex) {
    const activeThumb = this.thumbnails[activeIndex];
    if (!activeThumb) return;

    const style = window.getComputedStyle(activeThumb);
    const margin = parseFloat(style.marginLeft) + parseFloat(style.marginRight);
    const step = activeThumb.offsetWidth + margin;
    const target = this.viewport.offsetWidth / 2 - activeThumb.offsetWidth / 2;
    const offset = target - activeIndex * step - parseFloat(style.marginLeft);
    this.track.style.transform = `translateX(${offset}px)`;

    this.thumbnails.forEach((item, index) => {
      item.classList.toggle("is-active", index === activeIndex);
    });
  }
}

class HeroDocsController {
  constructor() {
    this.copyButtons = document.querySelectorAll(".ez-hero-copy-btn[data-copy-target]");
    this.tocLinks = Array.from(document.querySelectorAll(".ez-hero-toc-link")).filter((link) => {
      const href = link.getAttribute("href");
      return href && href.startsWith("#");
    });
    this.sectionMap = new Map();
  }

  init() {
    window.lucide?.createIcons();
    document.querySelectorAll(".ez-hero svg[data-lucide]").forEach((icon) => {
      icon.removeAttribute("data-lucide");
    });
    this.bindCopyButtons();
    this.bindScrollSpy();
    new HeroV1Slider().init();
    new HeroV2Slider().init();
    new HeroV3Slider().init();
    new HeroV4Slider().init();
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
      document.execCommand("copy");
    } finally {
      document.body.removeChild(helper);
    }
  }

  bindCopyButtons() {
    this.copyButtons.forEach((button) => {
      button.addEventListener("click", async () => {
        const target = document.getElementById(button.dataset.copyTarget);
        if (!target) return;

        const label = button.querySelector("[data-copy-label]");
        try {
          await this.writeClipboard(target.innerText);
          button.classList.add("is-copied");
          if (label) label.textContent = "Tersalin!";
        } catch {
          if (label) label.textContent = "Gagal";
        }

        clearTimeout(button._resetTimer);
        button._resetTimer = setTimeout(() => {
          button.classList.remove("is-copied");
          if (label) label.textContent = "Salin";
        }, 1800);
      });
    });
  }

  setActiveLink(activeLink) {
    this.tocLinks.forEach((link) => {
      const isActive = link === activeLink;
      link.classList.toggle("is-active", isActive);
      if (isActive) {
        link.setAttribute("aria-current", "true");
      } else {
        link.removeAttribute("aria-current");
      }
    });
  }

  bindScrollSpy() {
    this.tocLinks.forEach((link) => {
      const section = document.querySelector(link.getAttribute("href"));
      if (section) this.sectionMap.set(section, link);
      link.addEventListener("click", () => this.setActiveLink(link));
    });

    if (!this.sectionMap.size || !("IntersectionObserver" in window)) return;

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

    const firstLink = this.tocLinks[0];
    const syncTopState = () => {
      if (window.scrollY < 140) this.setActiveLink(firstLink);
    };
    syncTopState();
    window.addEventListener("scroll", syncTopState, { passive: true });
  }
}

document.addEventListener("DOMContentLoaded", () => new HeroDocsController().init());
