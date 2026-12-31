class ToastStack {
  constructor(root) {
    this.root = root;
    this.region = null;
  }

  init() {
    if (!this.root) return;
    this.region = document.createElement("div");
    this.region.className = "ez-tabs-toast-region";
    this.region.setAttribute("aria-live", "polite");
    this.root.appendChild(this.region);
  }

  show(message, type = "info") {
    if (!this.region) return;

    const toast = document.createElement("p");
    toast.className = "ez-tabs-toast";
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

class TabsController {
  constructor(root) {
    this.root = root;
    this.navs = [];
    this.activationListeners = [];
  }

  init() {
    this.root.querySelectorAll("nav[data-tab-group]").forEach((nav) => {
      if (nav.querySelector(".tab-button[data-tab-target]")) {
        this.registerNav(nav);
      }
    });

    window.addEventListener("resize", () => this.repositionIndicators());
    window.addEventListener("load", () => this.repositionIndicators());
    document.fonts?.ready.then(() => this.repositionIndicators());
    requestAnimationFrame(() => this.repositionIndicators());
  }

  registerNav(nav) {
    if (!this.navs.includes(nav)) this.navs.push(nav);

    if (!nav.hasAttribute("role")) nav.setAttribute("role", "tablist");

    if (nav.dataset.tabsOrientation === "vertical" || nav.getAttribute("aria-orientation") === "vertical") {
      nav.dataset.tabsOrientation = "vertical";
      nav.setAttribute("aria-orientation", "vertical");
    }

    nav.addEventListener("click", (event) => this.handleClick(nav, event));
    nav.addEventListener("keydown", (event) => this.handleKeydown(nav, event));

    const buttons = this.getButtons(nav);
    buttons.forEach((button) => this.setupTab(button));

    const active = buttons.find((button) => button.classList.contains("active")) || buttons[0];
    if (active) this.activate(nav, active, { notify: false });

    if (nav.querySelector(".sliding-indicator")) {
      requestAnimationFrame(() => {
        this.repositionIndicators();
        nav.classList.add("is-indicator-ready");
      });
    }

    if ("ResizeObserver" in window && nav.querySelector(".sliding-indicator")) {
      const observer = new ResizeObserver(() => this.repositionIndicators());
      observer.observe(nav);
    }
  }

  registerTab(nav, button) {
    this.setupTab(button);
    const panel = this.findPanel(button);
    if (panel) {
      panel.classList.remove("active");
      panel.setAttribute("hidden", "");
    }
    button.classList.remove("active");
    button.setAttribute("aria-selected", "false");
    button.tabIndex = -1;
  }

  setupTab(button) {
    if (!button.hasAttribute("role")) button.setAttribute("role", "tab");

    const panel = this.findPanel(button);
    if (!panel) return;

    if (!panel.id) panel.id = `panel-${Math.random().toString(36).slice(2, 8)}`;
    if (!button.id) button.id = `tab-${panel.id}`;

    button.setAttribute("aria-controls", panel.id);
    button.setAttribute("aria-selected", button.classList.contains("active") ? "true" : "false");

    if (!panel.hasAttribute("role")) panel.setAttribute("role", "tabpanel");
    panel.setAttribute("aria-labelledby", button.id);
  }

  getButtons(nav) {
    return Array.from(nav.querySelectorAll(".tab-button[data-tab-target]"));
  }

  findPanel(button) {
    const target = button?.dataset.tabTarget;
    if (!target) return null;

    try {
      return document.querySelector(target);
    } catch {
      return null;
    }
  }

  handleClick(nav, event) {
    const button = event.target.closest(".tab-button[data-tab-target]");
    if (!button || !nav.contains(button)) return;

    event.preventDefault();
    this.activate(nav, button);
  }

  handleKeydown(nav, event) {
    const button = event.target.closest(".tab-button[data-tab-target]");
    if (!button || !nav.contains(button)) return;

    const buttons = this.getButtons(nav);
    const current = buttons.indexOf(button);
    if (current === -1) return;

    const vertical = nav.dataset.tabsOrientation === "vertical";
    const lastIndex = buttons.length - 1;
    let nextIndex = null;

    if (vertical) {
      if (event.key === "ArrowDown") nextIndex = current === lastIndex ? 0 : current + 1;
      if (event.key === "ArrowUp") nextIndex = current === 0 ? lastIndex : current - 1;
    } else {
      if (event.key === "ArrowRight") nextIndex = current === lastIndex ? 0 : current + 1;
      if (event.key === "ArrowLeft") nextIndex = current === 0 ? lastIndex : current - 1;
    }

    if (event.key === "Home") nextIndex = 0;
    if (event.key === "End") nextIndex = lastIndex;
    if (nextIndex === null) return;

    event.preventDefault();
    const next = buttons[nextIndex];
    if (next) this.activate(nav, next, { focus: true });
  }

  activate(nav, button, options = {}) {
    const buttons = this.getButtons(nav);
    if (!buttons.includes(button)) return;

    buttons.forEach((item) => {
      const selected = item === button;
      item.classList.toggle("active", selected);
      item.setAttribute("aria-selected", String(selected));
      item.tabIndex = selected ? 0 : -1;

      const panel = this.findPanel(item);
      if (!panel) return;

      panel.classList.toggle("active", selected);
      if (selected) {
        panel.removeAttribute("hidden");
      } else {
        panel.setAttribute("hidden", "");
      }
    });

    this.moveIndicator(nav, button);
    if (options.focus) button.focus();

    if (options.notify !== false) {
      const panel = this.findPanel(button);
      this.activationListeners.forEach((callback) => callback(button, panel, nav));
    }
  }

  moveIndicator(nav, button) {
    const indicator = nav.querySelector(".sliding-indicator");
    if (!indicator || !button) return;

    indicator.style.width = `${button.offsetWidth}px`;
    indicator.style.left = `${button.offsetLeft}px`;
  }

  repositionIndicators() {
    this.navs.forEach((nav) => {
      if (!nav.querySelector(".sliding-indicator")) return;
      const active = this.getButtons(nav).find((button) => button.classList.contains("active"));
      if (active) this.moveIndicator(nav, active);
    });
  }

  onActivate(callback) {
    this.activationListeners.push(callback);
  }

  refreshIcons(scope = document) {
    window.lucide?.createIcons();
    scope.querySelectorAll("svg[data-lucide]").forEach((icon) => {
      icon.removeAttribute("data-lucide");
    });
  }
}

class DynamicTabs {
  constructor(controller, toast) {
    this.controller = controller;
    this.toast = toast;
    this.form = document.getElementById("dynamicTabForm");
    this.input = document.getElementById("dynamicTabTitle");
    this.nav = document.getElementById("dynamicTabsNav");
    this.panels = document.getElementById("dynamicTabsPanels");
    this.count = document.getElementById("dynamicTabCount");
    this.sequence = 2;
  }

  init() {
    if (!this.form || !this.input || !this.nav || !this.panels) return;

    this.form.addEventListener("submit", (event) => {
      event.preventDefault();
      this.addTab();
    });

    this.nav.addEventListener("click", (event) => {
      const closeButton = event.target.closest("[data-dyn-close]");
      if (!closeButton || !this.nav.contains(closeButton)) return;
      event.preventDefault();
      this.closeTab(closeButton.closest("[data-dyn-item]"));
    });

    this.updateCount();
  }

  getItems() {
    return Array.from(this.nav.querySelectorAll("[data-dyn-item]"));
  }

  getTitle(item) {
    return item?.querySelector(".ez-tabs-dyn-title")?.textContent.trim() || "";
  }

  addTab() {
    const title = this.input.value.trim().replace(/\s+/g, " ");

    if (!title) {
      this.toast.show("Judul tab tidak boleh kosong.", "error");
      this.input.focus();
      return;
    }

    if (title.length > 24) {
      this.toast.show("Judul tab maksimal 24 karakter.", "error");
      this.input.focus();
      return;
    }

    const items = this.getItems();
    if (items.length >= 8) {
      this.toast.show("Maksimal 8 tab. Tutup salah satu tab terlebih dahulu.", "error");
      return;
    }

    if (items.some((item) => this.getTitle(item).toLowerCase() === title.toLowerCase())) {
      this.toast.show(`Tab dengan judul "${title}" sudah ada.`, "error");
      this.input.focus();
      return;
    }

    let panelId;
    do {
      this.sequence += 1;
      panelId = `dyn-tab-${this.sequence}`;
    } while (document.getElementById(panelId));

    const item = document.createElement("div");
    item.className = "ez-tabs-dyn-item";
    item.setAttribute("data-dyn-item", "");

    const button = document.createElement("button");
    button.type = "button";
    button.className = "tab-button";
    button.id = `tab-${panelId}`;
    button.dataset.tabTarget = `#${panelId}`;

    const icon = document.createElement("i");
    icon.setAttribute("data-lucide", "file-text");
    icon.className = "h-4 w-4";
    icon.setAttribute("aria-hidden", "true");

    const titleSpan = document.createElement("span");
    titleSpan.className = "ez-tabs-dyn-title";
    titleSpan.setAttribute("translate", "no");
    titleSpan.textContent = title;
    button.append(icon, titleSpan);

    const closeButton = document.createElement("button");
    closeButton.type = "button";
    closeButton.className = "ez-tabs-dyn-close";
    closeButton.setAttribute("data-dyn-close", "");
    closeButton.setAttribute("aria-label", `Tutup tab ${title}`);

    const closeIcon = document.createElement("i");
    closeIcon.setAttribute("data-lucide", "x");
    closeIcon.className = "h-3.5 w-3.5";
    closeIcon.setAttribute("aria-hidden", "true");
    closeButton.append(closeIcon);

    item.append(button, closeButton);
    this.nav.appendChild(item);

    const panel = document.createElement("div");
    panel.id = panelId;
    panel.className = "tab-panel";

    const heading = document.createElement("h3");
    heading.className = "text-lg font-semibold text-slate-900";
    heading.setAttribute("translate", "no");
    heading.textContent = title;

    const paragraph = document.createElement("p");
    paragraph.className = "mt-2 text-sm leading-relaxed text-slate-600";
    paragraph.textContent = `Konten untuk tab "${title}". Tab ini dibuat secara dinamis melalui JavaScript.`;
    panel.append(heading, paragraph);
    this.panels.appendChild(panel);

    this.controller.refreshIcons(item);
    this.controller.registerTab(this.nav, button);
    this.controller.activate(this.nav, button);
    this.input.value = "";
    this.input.focus();
    this.updateCount();
    this.toast.show(`Tab "${title}" ditambahkan.`, "success");
  }

  closeTab(item) {
    if (!item) return;

    const items = this.getItems();
    if (items.length <= 1) {
      this.toast.show("Minimal satu tab harus tersisa.", "error");
      return;
    }

    const title = this.getTitle(item);
    const button = item.querySelector(".tab-button");
    const panel = button ? this.controller.findPanel(button) : null;
    const wasActive = button?.classList.contains("active");
    const nextItem = item.nextElementSibling || item.previousElementSibling;

    item.remove();
    panel?.remove();

    if (wasActive && nextItem) {
      const nextButton = nextItem.querySelector(".tab-button");
      if (nextButton) this.controller.activate(this.nav, nextButton, { focus: true });
    }

    this.updateCount();
    this.toast.show(`Tab "${title}" ditutup.`, "info");
  }

  updateCount() {
    if (!this.count) return;
    this.count.textContent = `${this.getItems().length} tab`;
  }
}

class ScrollableTabs {
  constructor(controller) {
    this.controller = controller;
    this.nav = document.getElementById("scrollTabsNav");
    this.prev = document.getElementById("scrollTabsPrev");
    this.next = document.getElementById("scrollTabsNext");
  }

  init() {
    if (!this.nav || !this.prev || !this.next) return;

    this.prev.addEventListener("click", () => this.scrollBy(-1));
    this.next.addEventListener("click", () => this.scrollBy(1));
    this.nav.addEventListener("scroll", () => this.syncButtons(), { passive: true });
    window.addEventListener("resize", () => this.syncButtons());

    this.controller.onActivate((button, panel, nav) => {
      if (nav === this.nav) this.reveal(button);
    });

    if ("ResizeObserver" in window) {
      new ResizeObserver(() => this.syncButtons()).observe(this.nav);
    }

    requestAnimationFrame(() => this.syncButtons());
  }

  scrollBy(direction) {
    const step = Math.max(220, this.nav.clientWidth * 0.6);
    this.nav.scrollBy({ left: direction * step, behavior: "smooth" });
  }

  reveal(button) {
    const navRect = this.nav.getBoundingClientRect();
    const buttonRect = button.getBoundingClientRect();
    const left = buttonRect.left - navRect.left + this.nav.scrollLeft;
    const right = left + buttonRect.width;
    const viewStart = this.nav.scrollLeft;
    const viewEnd = viewStart + this.nav.clientWidth;

    if (left < viewStart) {
      this.nav.scrollTo({ left: Math.max(0, left - 16), behavior: "smooth" });
    } else if (right > viewEnd) {
      this.nav.scrollTo({ left: right - this.nav.clientWidth + 16, behavior: "smooth" });
    }
  }

  syncButtons() {
    const max = Math.max(0, this.nav.scrollWidth - this.nav.clientWidth);
    this.prev.disabled = this.nav.scrollLeft <= 1;
    this.next.disabled = this.nav.scrollLeft >= max - 1;
  }
}

class AjaxTabs {
  constructor(controller) {
    this.controller = controller;
    this.nav = document.querySelector('.ez-tabs nav[data-tab-group="group-ajax"]');
    this.config = {
      activity: {
        loading: "ajaxActivityLoading",
        error: "ajaxActivityError",
        errorText: "ajaxActivityErrorText",
        content: "ajaxActivityContent",
        list: "ajaxActivityList",
      },
      team: {
        loading: "ajaxTeamLoading",
        error: "ajaxTeamError",
        errorText: "ajaxTeamErrorText",
        content: "ajaxTeamContent",
        list: "ajaxTeamList",
      },
    };
    this.endpoints = new Map();
    this.loaded = new Set();
    this.inFlight = new Set();
  }

  init() {
    if (!this.nav) return;

    this.nav.querySelectorAll("[data-ajax-key]").forEach((button) => {
      if (button.dataset.ajaxEndpoint) {
        this.endpoints.set(button.dataset.ajaxKey, button.dataset.ajaxEndpoint);
      }
    });

    this.controller.onActivate((button) => {
      const key = button.dataset.ajaxKey;
      if (key) this.load(key);
    });

    document.querySelectorAll("[data-ajax-retry]").forEach((button) => {
      button.addEventListener("click", () => {
        const key = button.dataset.ajaxRetry;
        this.loaded.delete(key);
        this.load(key);
      });
    });
  }

  elements(key) {
    const config = this.config[key];
    if (!config) return null;

    return {
      loading: document.getElementById(config.loading),
      error: document.getElementById(config.error),
      errorText: document.getElementById(config.errorText),
      content: document.getElementById(config.content),
      list: document.getElementById(config.list),
    };
  }

  setView(key, view) {
    const elements = this.elements(key);
    if (!elements) return;

    if (elements.loading) elements.loading.hidden = view !== "loading";
    if (elements.error) elements.error.hidden = view !== "error";
    if (elements.content) elements.content.hidden = view !== "content";
  }

  async load(key) {
    if (this.loaded.has(key) || this.inFlight.has(key)) return;

    const endpoint = this.endpoints.get(key);
    const elements = this.elements(key);
    if (!endpoint || !elements) return;

    this.inFlight.add(key);
    this.setView(key, "loading");

    const minDelay = new Promise((resolve) => window.setTimeout(resolve, 380));

    try {
      const [response] = await Promise.all([
        fetch(endpoint, {
          headers: { Accept: "application/json" },
          cache: "no-store",
        }),
        minDelay,
      ]);
      const payload = await response.json().catch(() => null);

      if (!response.ok || !payload?.success) {
        throw new Error(payload?.message || `Server membalas HTTP ${response.status}`);
      }

      if (key === "activity") this.renderActivity(elements.list, payload.data);
      if (key === "team") this.renderTeam(elements.list, payload.data);

      this.loaded.add(key);
      this.setView(key, "content");
    } catch (error) {
      if (elements.errorText) {
        elements.errorText.textContent = error.message || "Gagal memuat data. Coba lagi.";
      }
      this.setView(key, "error");
    } finally {
      this.inFlight.delete(key);
    }
  }

  renderActivity(list, data) {
    if (!list) return;

    const items = Array.isArray(data?.items) ? data.items : [];
    if (!items.length) {
      const empty = document.createElement("li");
      empty.className = "ez-tabs-ajax-empty";
      empty.textContent = "Belum ada aktivitas terbaru.";
      list.replaceChildren(empty);
      return;
    }

    const nodes = items.map((item) => {
      const row = document.createElement("li");
      row.className = "ez-tabs-ajax-item";

      const dot = document.createElement("span");
      dot.className = "ez-tabs-ajax-dot";
      dot.setAttribute("aria-hidden", "true");

      const body = document.createElement("div");
      body.className = "min-w-0 flex-1";

      const title = document.createElement("p");
      title.className = "ez-tabs-ajax-title";
      title.textContent = item.title || "";

      const description = document.createElement("p");
      description.className = "ez-tabs-ajax-desc";
      description.textContent = item.description || "";
      body.append(title, description);

      const time = document.createElement("span");
      time.className = "ez-tabs-ajax-time";
      time.textContent = item.time || "";

      row.append(dot, body, time);
      return row;
    });

    list.replaceChildren(...nodes);
  }

  renderTeam(list, data) {
    if (!list) return;

    const members = Array.isArray(data?.members) ? data.members : [];
    if (!members.length) {
      const empty = document.createElement("li");
      empty.className = "ez-tabs-ajax-empty";
      empty.textContent = "Belum ada anggota tim.";
      list.replaceChildren(empty);
      return;
    }

    const nodes = members.map((member) => {
      const row = document.createElement("li");
      row.className = "ez-tabs-team-item";

      const avatar = document.createElement("span");
      avatar.className = "ez-tabs-team-avatar";
      avatar.setAttribute("aria-hidden", "true");
      avatar.textContent =
        member.initials ||
        (member.name || "?")
          .split(/\s+/)
          .map((part) => part.charAt(0))
          .slice(0, 2)
          .join("")
          .toUpperCase();

      const body = document.createElement("div");
      body.className = "min-w-0 flex-1";

      const name = document.createElement("p");
      name.className = "ez-tabs-team-name";
      name.textContent = member.name || "";

      const role = document.createElement("p");
      role.className = "ez-tabs-team-role";
      role.textContent = member.role || "";

      const meta = document.createElement("div");
      meta.className = "ez-tabs-team-meta";

      if (member.status) {
        const status = document.createElement("span");
        status.className = "ez-tabs-team-status";
        status.textContent = member.status;
        meta.append(status);
      }

      if (member.email) {
        const email = document.createElement("span");
        email.className = "ez-tabs-team-email";
        email.textContent = member.email;
        meta.append(email);
      }

      body.append(name, role, meta);
      row.append(avatar, body);
      return row;
    });

    list.replaceChildren(...nodes);
  }
}

class IntegratedForms {
  constructor(toast) {
    this.toast = toast;
    this.forms = document.querySelectorAll("[data-tabs-form]");
  }

  init() {
    this.forms.forEach((form) => {
      form.addEventListener("submit", (event) => {
        event.preventDefault();
        this.toast.show("Perubahan berhasil disimpan! (Ini contoh)", "success");
      });
    });
  }
}

class TabsPageController {
  constructor() {
    this.root = document.querySelector(".ez-tabs");
    this.copyButtons = document.querySelectorAll(".ez-tabs-copy-btn[data-copy-target]");
    this.tocLinks = Array.from(document.querySelectorAll(".ez-tabs-toc-link")).filter((link) => {
      const href = link.getAttribute("href");
      return href && href.startsWith("#");
    });
    this.sectionMap = new Map();
  }

  init() {
    if (!this.root) return;

    const toast = new ToastStack(this.root);
    toast.init();

    const controller = new TabsController(this.root);
    controller.refreshIcons(this.root);
    controller.init();
    window.tabsController = controller;

    new DynamicTabs(controller, toast).init();
    new ScrollableTabs(controller).init();
    new AjaxTabs(controller).init();
    new IntegratedForms(toast).init();

    this.bindCopyButtons();
    this.bindScrollSpy();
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
        button._resetTimer = window.setTimeout(() => {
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

document.addEventListener("DOMContentLoaded", () => new TabsPageController().init());
