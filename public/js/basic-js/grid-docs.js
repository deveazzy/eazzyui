class GridPlayground {
  constructor() {
    this.collapse = document.getElementById("playground-cols");
    this.gap = document.getElementById("playground-gap");
    this.items = document.getElementById("playground-items");
    this.preview = document.getElementById("playground-preview");
    this.code = document.getElementById("code-playground");
    this.colsValue = document.getElementById("playground-cols-value");
    this.gapValue = document.getElementById("playground-gap-value");
    this.itemsValue = document.getElementById("playground-items-value");
  }

  init() {
    if (!this.collapse || !this.gap || !this.items || !this.preview) return;

    [this.collapse, this.gap, this.items].forEach((input) => {
      input.addEventListener("input", () => this.update());
    });

    this.update();
  }

  readState() {
    return {
      cols: Number(this.collapse.value),
      gap: Number(this.gap.value),
      items: Number(this.items.value),
    };
  }

  update() {
    const { cols, gap, items } = this.readState();
    const gapPx = gap * 4;

    this.preview.style.gridTemplateColumns = `repeat(${cols}, minmax(0, 1fr))`;
    this.preview.style.gap = `${gapPx}px`;
    this.preview.innerHTML = "";

    for (let index = 1; index <= items; index += 1) {
      const item = document.createElement("div");
      item.className = "ez-grid-playground-item";
      item.textContent = `Item ${index}`;
      this.preview.appendChild(item);
    }

    if (this.colsValue) this.colsValue.textContent = String(cols);
    if (this.gapValue) this.gapValue.textContent = `${gapPx}px`;
    if (this.itemsValue) this.itemsValue.textContent = String(items);

    if (this.code) {
      const itemLines = Array.from({ length: items }, (_, index) => `  <div>Item ${index + 1}</div>`).join("\n");
      this.code.textContent = `<div class="grid grid-cols-${cols} gap-${gap}">\n${itemLines}\n</div>`;
    }
  }
}

class GridDocsController {
  constructor() {
    this.copyButtons = document.querySelectorAll(".ez-grid-copy-btn[data-copy-target]");
    this.tocLinks = Array.from(document.querySelectorAll(".ez-grid-toc-link")).filter((link) => {
      const href = link.getAttribute("href");
      return href && href.startsWith("#");
    });
    this.sectionMap = new Map();
  }

  init() {
    this.bindCopyButtons();
    this.bindScrollSpy();
    new GridPlayground().init();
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

document.addEventListener("DOMContentLoaded", () => new GridDocsController().init());
