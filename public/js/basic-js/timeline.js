class TimelineRevealAnimator {
  constructor() {
    this.items = document.querySelectorAll(".ez-timeline .timeline-item");
  }

  init() {
    if (!this.items.length) return;

    if (!("IntersectionObserver" in window)) {
      this.items.forEach((item) => item.classList.add("is-visible"));
      return;
    }

    const observer = new IntersectionObserver(
      (entries, obs) => {
        entries.forEach((entry) => {
          if (!entry.isIntersecting) return;
          entry.target.classList.add("is-visible");
          obs.unobserve(entry.target);
        });
      },
      { rootMargin: "0px", threshold: 0.1 }
    );

    this.items.forEach((item) => observer.observe(item));
  }
}

class TimelineFilter {
  constructor() {
    this.buttons = Array.from(document.querySelectorAll(".ez-tl-filter-btn[data-filter]"));
    this.items = Array.from(document.querySelectorAll(".ez-tl-filter-item[data-category]"));
    this.count = document.getElementById("timeline-filter-count");
  }

  init() {
    if (!this.buttons.length || !this.items.length) return;

    this.buttons.forEach((button) => {
      button.addEventListener("click", () => this.apply(button.dataset.filter, button));
    });

    this.apply("semua");
  }

  apply(filter, activeButton = null) {
    const active = activeButton || this.buttons.find((button) => button.dataset.filter === filter);
    let visible = 0;

    this.items.forEach((item) => {
      const matches = filter === "semua" || item.dataset.category === filter;
      item.hidden = !matches;
      if (matches) visible += 1;
    });

    this.buttons.forEach((button) => {
      const isActive = button === active;
      button.classList.toggle("is-active", isActive);
      button.setAttribute("aria-pressed", isActive ? "true" : "false");
    });

    if (this.count) {
      this.count.textContent = `${visible} item`;
    }
  }
}

class TimelineDocsController {
  constructor() {
    this.copyButtons = document.querySelectorAll(".ez-tl-copy-btn[data-copy-target]");
    this.tocLinks = Array.from(document.querySelectorAll(".ez-tl-toc-link")).filter((link) => {
      const href = link.getAttribute("href");
      return href && href.startsWith("#");
    });
    this.sectionMap = new Map();
  }

  init() {
    this.bindCopyButtons();
    this.bindScrollSpy();
    new TimelineFilter().init();
    new TimelineRevealAnimator().init();
    window.lucide?.createIcons();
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

document.addEventListener("DOMContentLoaded", () => new TimelineDocsController().init());
