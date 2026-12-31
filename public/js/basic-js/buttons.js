class ButtonsPageController {
  constructor() {
    this.dropdowns = document.querySelectorAll(".dropdown-wrapper");
    this.copyButtons = document.querySelectorAll(".ez-btn-copy-btn[data-copy-target]");
    this.tocLinks = Array.from(document.querySelectorAll(".ez-btn-toc-link")).filter((link) => {
      const href = link.getAttribute("href");
      return href && href.startsWith("#");
    });
    this.sectionMap = new Map();
  }

  init() {
    this.bindDropdowns();
    this.bindClickAnimations();
    this.bindMobileSliderExpand();
    this.bindCopyButtons();
    this.bindScrollSpy();
    window.lucide?.createIcons();
  }

  bindDropdowns() {
    this.dropdowns.forEach((wrapper) => {
      const toggle = wrapper.querySelector(".dropdown-toggle");
      if (!toggle) return;

      toggle.addEventListener("click", (event) => {
        event.stopPropagation();
        const willOpen = !wrapper.classList.contains("is-open");
        this.closeAllDropdowns(wrapper);

        wrapper.classList.toggle("is-open", willOpen);
        toggle.setAttribute("aria-expanded", String(willOpen));

        if (willOpen) {
          const firstItem = wrapper.querySelector(".dropdown-menu a:not(.cursor-not-allowed)");
          if (firstItem) firstItem.focus();
        }
      });
    });

    window.addEventListener("click", (event) => {
      if (!event.target.closest(".dropdown-wrapper") && !event.target.closest(".mobile-slider-scroll")) {
        this.closeAllDropdowns();
      }
    });

    window.addEventListener("keydown", (event) => {
      if (event.key === "Escape") this.closeAllDropdowns();
    });
  }

  closeAllDropdowns(exceptWrapper = null) {
    document.querySelectorAll(".dropdown-wrapper.is-open").forEach((wrapper) => {
      if (wrapper === exceptWrapper) return;
      wrapper.classList.remove("is-open");
      const toggle = wrapper.querySelector(".dropdown-toggle");
      if (toggle) toggle.setAttribute("aria-expanded", "false");
    });
  }

  bindClickAnimations() {
    document.querySelectorAll(".clickable-animated-btn").forEach((button) => {
      button.addEventListener("click", (event) => {
        const target = event.currentTarget;
        const animationName = target.dataset.animation;
        if (!animationName || target.classList.contains("is-animating")) return;

        const classes = ["is-animating", "animate__animated", `animate__${animationName}`];
        target.classList.add(...classes);
        target.addEventListener(
          "animationend",
          () => target.classList.remove(...classes),
          { once: true }
        );
      });
    });
  }

  bindMobileSliderExpand() {
    if (!window.matchMedia("(max-width: 640px)").matches) return;

    document.querySelectorAll(".group.mobile-slider-scroll").forEach((group) => {
      const form = group.querySelector("form");
      if (!form) return;

      const input = form.querySelector("input");
      const button = form.querySelector("button");
      if (!input || !button) return;

      form.classList.add("mobile-expandable-form");

      const expand = () => form.classList.add("is-expanded-mobile");
      const collapse = () => form.classList.remove("is-expanded-mobile");

      button.addEventListener("click", (event) => {
        event.stopPropagation();
        if (form.classList.contains("is-expanded-mobile")) {
          collapse();
          input.blur();
        } else {
          expand();
          input.focus();
        }
      });

      input.addEventListener("focus", expand);
      input.addEventListener("blur", () => {
        setTimeout(() => {
          if (!form.contains(document.activeElement)) collapse();
        }, 100);
      });

      document.addEventListener("click", (event) => {
        if (!form.contains(event.target) && form.classList.contains("is-expanded-mobile")) {
          collapse();
          input.blur();
        }
      });
    });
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
  }
}

document.addEventListener("DOMContentLoaded", () => new ButtonsPageController().init());
