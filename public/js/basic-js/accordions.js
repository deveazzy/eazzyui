class ToastStack {
  constructor(root) {
    this.root = root;
    this.region = null;
  }

  init() {
    if (!this.root) return;
    this.region = document.createElement("div");
    this.region.className = "ez-accordions-toast-region";
    this.region.setAttribute("aria-live", "polite");
    this.root.appendChild(this.region);
  }

  show(message, type = "info") {
    if (!this.region) return;

    const toast = document.createElement("p");
    toast.className = "ez-accordions-toast";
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

class AccordionController {
  constructor(root) {
    this.root = root;
    this.groups = new Map();
    this.openListeners = [];
    this.changeListeners = [];
    this.uid = 0;
  }

  init() {
    this.root.querySelectorAll("[data-accordion-group]").forEach((group) => this.registerGroup(group));
    this.root.addEventListener("click", (event) => this.handleClick(event));
    this.root.addEventListener("keydown", (event) => this.handleKeydown(event));
  }

  registerGroup(group) {
    if (this.groups.has(group)) return this.groups.get(group);

    const allowMultiple =
      group.dataset.accordionMultiple === "true" || group.dataset.accordionGroup === "multiple-accordion";
    const record = { allowMultiple };
    this.groups.set(group, record);

    this.getHeaders(group).forEach((header) => {
      this.setupHeader(header);
      const content = this.getContent(header);
      const expanded = header.hasAttribute("aria-expanded")
        ? header.getAttribute("aria-expanded") === "true"
        : Boolean(content && !content.hidden && !content.classList.contains("hidden"));
      this.setExpanded(header, expanded, false);
    });

    return record;
  }

  setupHeader(header) {
    const item = this.getItem(header);
    const content = this.getContent(header);
    if (!item || !content) return;

    if (header.tagName === "BUTTON" && !header.hasAttribute("type")) {
      header.setAttribute("type", "button");
    }
    if (!header.id) header.id = `accordion-header-${++this.uid}`;
    if (!content.id) content.id = `accordion-panel-${++this.uid}`;
    if (!header.hasAttribute("aria-controls")) header.setAttribute("aria-controls", content.id);

    content.setAttribute("role", "region");
    content.setAttribute("aria-labelledby", header.id);

    if (!header.hasAttribute("aria-expanded")) {
      const expanded = content.hidden || content.classList.contains("hidden") ? "false" : "true";
      header.setAttribute("aria-expanded", expanded);
    }
  }

  handleClick(event) {
    const header = event.target.closest(".accordion-header");
    if (!header || !this.root.contains(header)) return;

    const group = header.closest("[data-accordion-group]");
    if (!group || !this.groups.has(group)) return;

    event.preventDefault();
    this.toggle(header);
  }

  handleKeydown(event) {
    const header = event.target.closest(".accordion-header");
    if (!header || !this.root.contains(header)) return;

    const group = header.closest("[data-accordion-group]");
    if (!group || !this.groups.has(group)) return;

    const headers = this.getVisibleHeaders(group);
    const current = headers.indexOf(header);
    if (current === -1) return;

    const lastIndex = headers.length - 1;
    let nextIndex = null;

    if (event.key === "ArrowDown") nextIndex = current === lastIndex ? 0 : current + 1;
    if (event.key === "ArrowUp") nextIndex = current === 0 ? lastIndex : current - 1;
    if (event.key === "Home") nextIndex = 0;
    if (event.key === "End") nextIndex = lastIndex;
    if (nextIndex === null) return;

    event.preventDefault();
    headers[nextIndex]?.focus();
  }

  getHeaders(group) {
    return Array.from(group.querySelectorAll(".accordion-header")).filter(
      (header) => header.closest("[data-accordion-group]") === group
    );
  }

  getVisibleHeaders(group) {
    return this.getHeaders(group).filter((header) => !header.closest(".accordion-item")?.hidden);
  }

  getItems(group) {
    return Array.from(group.querySelectorAll(".accordion-item")).filter(
      (item) => item.closest("[data-accordion-group]") === group
    );
  }

  getItem(header) {
    return header?.closest(".accordion-item") || null;
  }

  getContent(header) {
    const controls = header?.getAttribute("aria-controls");
    if (controls) {
      const byId = document.getElementById(controls);
      if (byId) return byId;
    }

    const item = this.getItem(header);
    return item ? item.querySelector(":scope > .accordion-content") : null;
  }

  resolveHeader(target) {
    if (!target) return null;
    if (target.matches?.(".accordion-header")) return target;
    if (target.matches?.(".accordion-item")) {
      return target.querySelector(":scope > .accordion-header, :scope > .ez-accordions-dyn-head .accordion-header");
    }
    return target.querySelector?.(".accordion-header") || null;
  }

  setExpanded(header, expanded, notify = false) {
    const content = this.getContent(header);
    if (!content) return;

    const item = this.getItem(header);
    header.setAttribute("aria-expanded", String(expanded));
    content.classList.toggle("hidden", !expanded);
    content.hidden = !expanded;
    if (item) item.classList.toggle("is-open", expanded);

    if (expanded && notify) {
      const group = header.closest("[data-accordion-group]");
      this.openListeners.forEach((callback) => callback(header, item, group));
    }
  }

  toggle(target, force) {
    const header = this.resolveHeader(target);
    if (!header) return;

    const group = header.closest("[data-accordion-group]");
    if (!group || !this.groups.has(group)) return;

    const record = this.groups.get(group);
    const current = header.getAttribute("aria-expanded") === "true";
    const next = typeof force === "boolean" ? force : !current;
    if (next === current) return;

    if (next && !record.allowMultiple) {
      this.getHeaders(group).forEach((other) => {
        if (other !== header && other.getAttribute("aria-expanded") === "true") {
          this.setExpanded(other, false, false);
        }
      });
    }

    this.setExpanded(header, next, next);
    this.notifyChange(group);
  }

  expandAll(group) {
    if (!group) return;
    if (!this.groups.has(group)) this.registerGroup(group);

    this.getHeaders(group).forEach((header) => {
      if (header.getAttribute("aria-expanded") !== "true") {
        this.setExpanded(header, true, true);
      }
    });
    this.notifyChange(group);
  }

  collapseAll(group) {
    if (!group) return;
    if (!this.groups.has(group)) this.registerGroup(group);

    this.getHeaders(group).forEach((header) => {
      if (header.getAttribute("aria-expanded") === "true") {
        this.setExpanded(header, false, false);
      }
    });
    this.notifyChange(group);
  }

  refreshGroup(group) {
    if (!group) return null;
    if (!this.groups.has(group)) return this.registerGroup(group);

    this.getHeaders(group).forEach((header) => this.setupHeader(header));
    this.notifyChange(group);
    return this.groups.get(group);
  }

  getOpenCount(group) {
    if (!group) return 0;
    return this.getHeaders(group).filter((header) => header.getAttribute("aria-expanded") === "true").length;
  }

  getTotal(group) {
    return group ? this.getHeaders(group).length : 0;
  }

  notifyChange(group) {
    if (!this.groups.has(group)) return;
    const total = this.getTotal(group);
    const open = this.getOpenCount(group);
    this.changeListeners.forEach((callback) => callback(group, open, total));
  }

  onOpen(callback) {
    this.openListeners.push(callback);
  }

  onChange(callback) {
    this.changeListeners.push(callback);
  }

  refreshIcons(scope = this.root) {
    window.lucide?.createIcons();
    scope.querySelectorAll("svg[data-lucide]").forEach((icon) => {
      icon.removeAttribute("data-lucide");
    });
  }
}

class ControlledAccordion {
  constructor(controller) {
    this.controller = controller;
    this.group = document.getElementById("controlAccordionGroup");
    this.expandButton = document.getElementById("expandAllAccordions");
    this.collapseButton = document.getElementById("collapseAllAccordions");
    this.status = document.getElementById("controlAccordionStatus");
  }

  init() {
    if (!this.group || !this.expandButton || !this.collapseButton) return;

    this.expandButton.addEventListener("click", () => this.controller.expandAll(this.group));
    this.collapseButton.addEventListener("click", () => this.controller.collapseAll(this.group));

    this.controller.onChange((group, open, total) => {
      if (group === this.group) this.update(open, total);
    });

    this.update(this.controller.getOpenCount(this.group), this.controller.getTotal(this.group));
  }

  update(open, total) {
    if (this.status) this.status.textContent = `${open} dari ${total} terbuka`;
    if (this.expandButton) this.expandButton.disabled = open === total;
    if (this.collapseButton) this.collapseButton.disabled = open === 0;
  }
}

class SearchAccordion {
  constructor(controller) {
    this.controller = controller;
    this.group = document.querySelector('.ez-accordions [data-accordion-group="search-accordion"]');
    this.input = document.getElementById("accordionSearch");
    this.clearButton = document.getElementById("accordionSearchClear");
    this.count = document.getElementById("accordionSearchCount");
    this.empty = document.getElementById("accordionSearchEmpty");
  }

  init() {
    if (!this.group || !this.input) return;

    this.input.addEventListener("input", () => this.applyFilter());
    this.input.addEventListener("keydown", (event) => {
      if (event.key === "Escape" && this.input.value) {
        event.preventDefault();
        this.clear();
      }
    });
    this.clearButton?.addEventListener("click", () => this.clear());

    this.applyFilter();
  }

  applyFilter() {
    const query = this.input.value.trim().toLowerCase();
    const items = this.controller.getItems(this.group);
    let matches = 0;

    items.forEach((item) => {
      const text = (item.dataset.searchText || item.textContent || "").toLowerCase();
      const match = !query || text.includes(query);
      item.hidden = !match;
      item.classList.toggle("is-filtered-out", !match);
      if (match) matches += 1;
    });

    if (this.clearButton) this.clearButton.hidden = !query;
    if (this.empty) this.empty.hidden = !(query && matches === 0);
    if (this.count) {
      this.count.textContent = query
        ? `${matches} dari ${items.length} pertanyaan`
        : `${items.length} pertanyaan`;
    }
  }

  clear() {
    this.input.value = "";
    this.applyFilter();
    this.input.focus();
  }
}

class DynamicAccordion {
  constructor(controller, toast) {
    this.controller = controller;
    this.toast = toast;
    this.form = document.getElementById("dynamicAccordionForm");
    this.titleInput = document.getElementById("dynamicAccordionTitle");
    this.contentInput = document.getElementById("dynamicAccordionContent");
    this.group = document.getElementById("dynamicAccordionGroup");
    this.count = document.getElementById("dynamicAccordionCount");
    this.sequence = 2;
  }

  init() {
    if (!this.form || !this.titleInput || !this.group) return;

    this.form.addEventListener("submit", (event) => {
      event.preventDefault();
      this.add();
    });

    this.group.addEventListener("click", (event) => {
      const removeButton = event.target.closest("[data-dynamic-remove]");
      if (!removeButton || !this.group.contains(removeButton)) return;
      event.preventDefault();
      this.remove(removeButton.closest("[data-dynamic-item]"));
    });

    this.updateCount();
  }

  getItems() {
    return this.controller.getItems(this.group);
  }

  getTitle(item) {
    return item?.querySelector(".ez-accordions-dyn-title")?.textContent.trim() || item?.dataset.dynamicTitle || "";
  }

  add() {
    const title = this.titleInput.value.trim().replace(/\s+/g, " ");
    const content = this.contentInput?.value.trim() || "";

    if (!title) {
      this.toast.show("Judul bagian tidak boleh kosong.", "error");
      this.titleInput.focus();
      return;
    }

    if (title.length > 32) {
      this.toast.show("Judul bagian maksimal 32 karakter.", "error");
      this.titleInput.focus();
      return;
    }

    const items = this.getItems();
    if (items.length >= 6) {
      this.toast.show("Maksimal 6 bagian. Hapus salah satu bagian terlebih dahulu.", "error");
      return;
    }

    if (items.some((item) => this.getTitle(item).toLowerCase() === title.toLowerCase())) {
      this.toast.show(`Bagian dengan judul "${title}" sudah ada.`, "error");
      this.titleInput.focus();
      return;
    }

    let panelId;
    do {
      this.sequence += 1;
      panelId = `dynamic-panel-${this.sequence}`;
    } while (document.getElementById(panelId));
    const headerId = panelId.replace("panel", "header");

    const item = document.createElement("div");
    item.className = "accordion-item rounded-xl border border-slate-200 bg-white shadow-sm";
    item.setAttribute("data-dynamic-item", "");
    item.dataset.dynamicTitle = title;

    const head = document.createElement("div");
    head.className = "ez-accordions-dyn-head";

    const heading = document.createElement("h3");
    heading.className = "m-0";

    const button = document.createElement("button");
    button.type = "button";
    button.className =
      "accordion-header flex w-full items-center gap-3 px-5 py-4 text-left text-sm font-semibold text-slate-800 transition-colors hover:bg-slate-50";
    button.id = headerId;
    button.setAttribute("aria-expanded", "false");
    button.setAttribute("aria-controls", panelId);

    const leadIcon = document.createElement("i");
    leadIcon.setAttribute("data-lucide", "file-text");
    leadIcon.className = "h-4 w-4 shrink-0 text-emerald-600";
    leadIcon.setAttribute("aria-hidden", "true");

    const titleSpan = document.createElement("span");
    titleSpan.className = "ez-accordions-dyn-title min-w-0 flex-1";
    titleSpan.textContent = title;

    const chevron = document.createElement("i");
    chevron.setAttribute("data-lucide", "chevron-down");
    chevron.className = "accordion-chevron h-5 w-5 shrink-0 text-slate-400";
    chevron.setAttribute("aria-hidden", "true");

    button.append(leadIcon, titleSpan, chevron);
    heading.append(button);

    const removeButton = document.createElement("button");
    removeButton.type = "button";
    removeButton.className = "ez-accordions-dyn-remove";
    removeButton.setAttribute("data-dynamic-remove", "");
    removeButton.setAttribute("aria-label", `Hapus bagian ${title}`);

    const removeIcon = document.createElement("i");
    removeIcon.setAttribute("data-lucide", "x");
    removeIcon.className = "h-4 w-4";
    removeIcon.setAttribute("aria-hidden", "true");
    removeButton.append(removeIcon);

    head.append(heading, removeButton);

    const panel = document.createElement("div");
    panel.id = panelId;
    panel.className = "accordion-content hidden border-t border-slate-200 px-5 py-4";
    panel.hidden = true;

    const paragraph = document.createElement("p");
    paragraph.className = "text-sm leading-relaxed text-slate-600";
    paragraph.textContent =
      content || `Konten untuk bagian "${title}". Bagian ini dibuat secara dinamis melalui JavaScript.`;
    panel.append(paragraph);

    item.append(head, panel);
    this.group.appendChild(item);

    this.controller.refreshIcons(item);
    this.controller.refreshGroup(this.group);
    this.controller.toggle(button, true);
    this.titleInput.value = "";
    if (this.contentInput) this.contentInput.value = "";
    this.titleInput.focus();
    this.updateCount();
    this.toast.show(`Bagian "${title}" ditambahkan.`, "success");
  }

  remove(item) {
    if (!item) return;

    const items = this.getItems();
    if (items.length <= 1) {
      this.toast.show("Minimal satu bagian harus tersisa.", "error");
      return;
    }

    const title = this.getTitle(item);
    const header = item.querySelector(".accordion-header");
    const wasOpen = header?.getAttribute("aria-expanded") === "true";
    const nextItem = item.nextElementSibling || item.previousElementSibling;

    item.remove();

    if (wasOpen && nextItem && this.group.contains(nextItem)) {
      const nextHeader = nextItem.querySelector(".accordion-header");
      if (nextHeader) this.controller.toggle(nextHeader, true);
    }

    this.controller.refreshGroup(this.group);
    this.updateCount();
    this.toast.show(`Bagian "${title}" dihapus.`, "info");
  }

  updateCount() {
    if (this.count) this.count.textContent = `${this.getItems().length} item`;
  }
}

class AjaxAccordion {
  constructor(controller) {
    this.controller = controller;
    this.group = document.querySelector('.ez-accordions [data-accordion-group="ajax-accordion"]');
    this.config = {
      install: {
        wrapper: "ajaxInstallState",
        loading: "ajaxInstallLoading",
        error: "ajaxInstallError",
        errorText: "ajaxInstallErrorText",
        content: "ajaxInstallContent",
      },
      refund: {
        wrapper: "ajaxRefundState",
        loading: "ajaxRefundLoading",
        error: "ajaxRefundError",
        errorText: "ajaxRefundErrorText",
        content: "ajaxRefundContent",
      },
      changelog: {
        wrapper: "ajaxChangelogState",
        loading: "ajaxChangelogLoading",
        error: "ajaxChangelogError",
        errorText: "ajaxChangelogErrorText",
        content: "ajaxChangelogContent",
      },
    };
    this.endpoints = new Map();
    this.loaded = new Set();
    this.inFlight = new Set();
  }

  init() {
    if (!this.group) return;

    this.group.querySelectorAll("[data-accordion-ajax]").forEach((header) => {
      const key = header.dataset.accordionAjax;
      if (key && header.dataset.accordionEndpoint) {
        this.endpoints.set(key, header.dataset.accordionEndpoint);
      }
    });

    this.group.querySelectorAll("[data-ajax-retry]").forEach((button) => {
      button.addEventListener("click", (event) => {
        event.preventDefault();
        const key = button.dataset.ajaxRetry;
        this.loaded.delete(key);
        this.load(key);
      });
    });

    this.controller.onOpen((header, item, group) => {
      if (group !== this.group) return;
      const key = header.dataset.accordionAjax;
      if (key) this.load(key);
    });
  }

  elements(key) {
    const config = this.config[key];
    if (!config) return null;

    return {
      wrapper: document.getElementById(config.wrapper),
      loading: document.getElementById(config.loading),
      error: document.getElementById(config.error),
      errorText: document.getElementById(config.errorText),
      content: document.getElementById(config.content),
    };
  }

  setView(key, view) {
    const elements = this.elements(key);
    if (!elements) return;

    if (elements.loading) elements.loading.hidden = view !== "loading";
    if (elements.error) elements.error.hidden = view !== "error";
    if (elements.content) elements.content.hidden = view !== "content";
    if (elements.wrapper) elements.wrapper.setAttribute("aria-busy", view === "loading" ? "true" : "false");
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

      const data = payload.data || {};
      if (key === "install") this.renderInstall(elements.content, data);
      if (key === "refund") this.renderRefund(elements.content, data);
      if (key === "changelog") this.renderChangelog(elements.content, data);

      this.loaded.add(key);
      this.setView(key, "content");
    } catch (error) {
      if (elements.errorText) {
        elements.errorText.textContent = error.message || "Gagal memuat konten. Coba lagi.";
      }
      this.setView(key, "error");
    } finally {
      this.inFlight.delete(key);
    }
  }

  createElement(tag, className, text) {
    const element = document.createElement(tag);
    if (className) element.className = className;
    if (text !== undefined) element.textContent = text;
    return element;
  }

  renderInstall(container, data) {
    if (!container) return;
    container.replaceChildren();

    if (data.title) {
      container.append(this.createElement("h4", "ez-accordions-json-title", data.title));
    }
    if (data.summary) {
      container.append(this.createElement("p", "ez-accordions-json-text", data.summary));
    }

    const steps = Array.isArray(data.steps) ? data.steps : [];
    if (steps.length) {
      const list = this.createElement("ol", "ez-accordions-steps");
      steps.forEach((step, index) => {
        const row = this.createElement("li", "ez-accordions-step");
        const number = this.createElement("span", "ez-accordions-step-num", String(index + 1));
        const body = this.createElement("div", "min-w-0 flex-1");
        body.append(this.createElement("p", "ez-accordions-step-title", step.title || ""));
        if (step.description) {
          body.append(this.createElement("p", "ez-accordions-step-desc", step.description));
        }
        row.append(number, body);
        list.append(row);
      });
      container.append(list);
    }

    if (data.note) {
      container.append(this.createElement("p", "ez-accordions-json-note", data.note));
    }
  }

  renderRefund(container, data) {
    if (!container) return;
    container.replaceChildren();

    if (data.title) {
      container.append(this.createElement("h4", "ez-accordions-json-title", data.title));
    }

    const paragraphs = Array.isArray(data.paragraphs) ? data.paragraphs : [];
    paragraphs.forEach((text) => {
      container.append(this.createElement("p", "ez-accordions-json-text", text));
    });

    const highlights = Array.isArray(data.highlights) ? data.highlights : [];
    if (highlights.length) {
      const list = this.createElement("ul", "ez-accordions-highlights");
      highlights.forEach((text) => {
        list.append(this.createElement("li", "", text));
      });
      container.append(list);
    }
  }

  renderChangelog(container, data) {
    if (!container) return;
    container.replaceChildren();

    if (data.title) {
      container.append(this.createElement("h4", "ez-accordions-json-title", data.title));
    }

    const releases = Array.isArray(data.releases) ? data.releases : [];
    if (!releases.length) {
      container.append(this.createElement("p", "ez-accordions-json-text", "Belum ada data pembaruan."));
      return;
    }

    const wrap = this.createElement("div", "ez-accordions-releases");
    releases.forEach((release) => {
      const block = this.createElement("div", "ez-accordions-release");
      const head = this.createElement("div", "ez-accordions-release-head");
      head.append(
        this.createElement("span", "ez-accordions-release-version", release.version || ""),
        this.createElement("span", "ez-accordions-release-date", release.date || "")
      );
      block.append(head);

      const changes = Array.isArray(release.changes) ? release.changes : [];
      if (changes.length) {
        const list = this.createElement("ul", "ez-accordions-release-list");
        changes.forEach((change) => list.append(this.createElement("li", "", change)));
        block.append(list);
      }
      wrap.append(block);
    });
    container.append(wrap);
  }
}

class AccordionsPageController {
  constructor() {
    this.root = document.querySelector(".ez-accordions");
    this.copyButtons = document.querySelectorAll(".ez-accordions-copy-btn[data-copy-target]");
    this.tocLinks = Array.from(document.querySelectorAll(".ez-accordions-toc-link")).filter((link) => {
      const href = link.getAttribute("href");
      return href && href.startsWith("#");
    });
    this.sectionMap = new Map();
  }

  init() {
    if (!this.root) return;

    const toast = new ToastStack(this.root);
    toast.init();

    const controller = new AccordionController(this.root);
    controller.refreshIcons(this.root);
    controller.init();
    window.accordionsController = controller;

    new ControlledAccordion(controller).init();
    new SearchAccordion(controller).init();
    new DynamicAccordion(controller, toast).init();
    new AjaxAccordion(controller).init();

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

document.addEventListener("DOMContentLoaded", () => new AccordionsPageController().init());
