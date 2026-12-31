import { globalNavigationData } from "./data/navigation-data.js?v=20261231-1";
import { translations } from "./data/translations.js?v=20261231-1";
import { I18n } from "./modules/i18n.js?v=20261231-06";
import { ThemeManager } from "./modules/theme.js?v=20261230-1";

class HeaderNavigation {
  constructor({ header, desktopContainer, megaMenu, mobileMenu, menuButton, data, i18n }) {
    this.header = header;
    this.desktopContainer = desktopContainer;
    this.megaMenu = megaMenu;
    this.mobileMenu = mobileMenu;
    this.menuButton = menuButton;
    this.data = data;
    this.i18n = i18n;
    this.componentsTrigger = null;
    this.categoryControls = [];
    this.megaPanels = [];
    this.megaHideTimer = null;
    this.menuOpenedByHover = false;
  }

  init() {
    if (!this.header) return this;

    this.renderDesktop();
    this.renderMegaMenu();
    this.renderMobile();
    this.bindMegaMenu();
    this.bindMobileMenu();
    this.bindGlobalEvents();
    this.syncMenuButtonLabel();
    return this;
  }

  normalizePath(pathname) {
    const trimmed = pathname.replace(/\/+$/, "");
    return trimmed || "/";
  }

  buildHref(item) {
    if (item.disabled) return "#";
    if (item.page === "home") return "/";

    let href = "#";
    if (item.page) {
      href = item.layout ? `/${item.page}/${item.layout}` : `/${item.page}`;
    }
    if (item.page && item.hash) {
      href += item.hash;
    }
    return href;
  }

  isActiveHref(href) {
    if (!href || href === "#") return false;
    const target = new URL(href, window.location.origin);
    const samePath =
      this.normalizePath(target.pathname) === this.normalizePath(window.location.pathname);
    if (!samePath) return false;
    if (target.hash) return target.hash === window.location.hash;
    return true;
  }

  collectionHasPath(items, pathname) {
    return items.some((item) => {
      if (item.page) {
        const href = this.buildHref(item);
        if (href !== "#") {
          const targetPath = this.normalizePath(new URL(href, window.location.origin).pathname);
          if (targetPath === pathname) return true;
        }
      }
      return item.children ? this.collectionHasPath(item.children, pathname) : false;
    });
  }

  setActiveState(element, active) {
    element.classList.toggle("is-active", active);
    if (active) {
      element.setAttribute("aria-current", "page");
    } else {
      element.removeAttribute("aria-current");
    }
  }

  setDisabledState(element, disabled) {
    if (!disabled) return;
    element.classList.add("is-disabled");
    element.setAttribute("aria-disabled", "true");
    element.addEventListener("click", (event) => event.preventDefault());
  }

  createLabelSpan(label, attributes = {}) {
    const span = document.createElement("span");
    span.dataset.navLabel = label;
    span.textContent = this.i18n.label(label);
    Object.entries(attributes).forEach(([name, value]) => span.setAttribute(name, value));
    return span;
  }

  createIcon(name, className) {
    const icon = document.createElement("i");
    icon.dataset.lucide = name;
    icon.className = className;
    icon.setAttribute("aria-hidden", "true");
    return icon;
  }

  renderDesktop() {
    if (!this.desktopContainer) return;
    this.desktopContainer.innerHTML = "";

    this.data.forEach((item) => {
      if (item.id === "components" && item.children) {
        this.desktopContainer.appendChild(this.createComponentsTrigger(item));
        return;
      }
      this.desktopContainer.appendChild(this.createDesktopLink(item));
    });
  }

  createDesktopLink(item) {
    const link = document.createElement("a");
    link.href = this.buildHref(item);
    link.className = "ez-header__link";
    link.dataset.navLabel = item.label;
    link.textContent = this.i18n.label(item.label);
    this.setActiveState(link, this.isActiveHref(link.href));
    this.setDisabledState(link, Boolean(item.disabled));
    return link;
  }

  createComponentsTrigger(item) {
    const trigger = document.createElement("button");
    trigger.type = "button";
    trigger.className = "ez-header__link header-components-menu";
    trigger.setAttribute("aria-expanded", "false");
    trigger.setAttribute("aria-controls", "mega-menu");
    trigger.appendChild(this.createLabelSpan(item.label));
    trigger.appendChild(this.createIcon("chevron-down", "ez-header__icon ez-header__caret"));

    const path = this.normalizePath(window.location.pathname);
    this.setActiveState(trigger, this.collectionHasPath(item.children || [], path));
    this.componentsTrigger = trigger;
    return trigger;
  }

  groupItems(items) {
    return items.reduce((groups, item) => {
      const groupName = item.group || "Lain-lain";
      if (!groups[groupName]) groups[groupName] = [];
      groups[groupName].push(item);
      return groups;
    }, {});
  }

  renderMegaMenu() {
    if (!this.megaMenu) return;
    const categoryList = document.getElementById("mega-menu-category-list");
    const contentPanel = document.getElementById("mega-menu-content-panel");
    if (!categoryList || !contentPanel) return;

    const components = this.data.find((item) => item.id === "components");
    const categories = components?.children || [];
    categoryList.innerHTML = "";
    contentPanel.innerHTML = "";
    this.categoryControls = [];
    this.megaPanels = [];

    categories.forEach((category) => {
      const listItem = document.createElement("li");
      const control = this.createCategoryControl(category);
      listItem.appendChild(control);
      categoryList.appendChild(listItem);
      this.categoryControls.push(control);

      const panel = document.createElement("div");
      panel.id = `${category.id}-content`;
      panel.className = "ez-header__mega-panel-content";
      panel.dataset.menuPanel = category.id;
      this.fillMegaPanel(panel, category);
      contentPanel.appendChild(panel);
      this.megaPanels.push(panel);
    });

    if (categories.length) {
      const activeCategory = this.findActiveCategory(categories);
      this.setActiveCategory(activeCategory);
    }
  }

  createCategoryControl(category) {
    const href = this.buildHref(category);
    const control = href === "#" ? document.createElement("button") : document.createElement("a");
    if (control.tagName === "BUTTON") {
      control.type = "button";
    } else {
      control.href = href;
    }
    control.className = "ez-header__mega-cat";
    control.dataset.menuTarget = category.id;
    control.setAttribute("aria-controls", `${category.id}-content`);
    control.appendChild(this.createLabelSpan(category.label));
    control.appendChild(this.createIcon("arrow-right", "ez-header__icon"));
    return control;
  }

  fillMegaPanel(panel, category) {
    if (!category.children) {
      const empty = document.createElement("p");
      empty.className = "ez-header__mega-empty";
      empty.appendChild(this.createLabelSpan(category.label));
      panel.appendChild(empty);
      return;
    }

    const grouped = this.groupItems(category.children);
    Object.entries(grouped).forEach(([groupName, items]) => {
      const column = document.createElement("div");
      column.className = "ez-header__mega-column";

      const heading = document.createElement("p");
      heading.className = "ez-header__mega-group";
      heading.dataset.navLabel = groupName;
      heading.textContent = this.i18n.label(groupName);
      column.appendChild(heading);

      const links = document.createElement("div");
      links.className = "ez-header__mega-links";
      items.forEach((item) => links.appendChild(this.createMegaLink(item)));
      column.appendChild(links);
      panel.appendChild(column);
    });
  }

  createMegaLink(item) {
    const link = document.createElement("a");
    link.href = this.buildHref(item);
    link.className = "ez-header__mega-link";
    link.appendChild(this.createLabelSpan(item.label));
    this.setActiveState(link, this.isActiveHref(link.href));
    this.setDisabledState(link, Boolean(item.disabled));
    return link;
  }

  findActiveCategory(categories) {
    const path = this.normalizePath(window.location.pathname);
    const active = categories.find(
      (category) => category.children && this.collectionHasPath(category.children, path)
    );
    return (active || categories[0])?.id;
  }

  setActiveCategory(categoryId) {
    this.categoryControls.forEach((control) => {
      const active = control.dataset.menuTarget === categoryId;
      control.classList.toggle("is-active", active);
      control.setAttribute("aria-current", active ? "true" : "false");
    });
    this.megaPanels.forEach((panel) => {
      panel.classList.toggle("is-active", panel.dataset.menuPanel === categoryId);
    });
  }

  openMegaMenu() {
    if (!this.megaMenu || !this.componentsTrigger) return;
    clearTimeout(this.megaHideTimer);
    this.closeMobileMenu();
    this.megaMenu.classList.add("is-open");
    this.megaMenu.setAttribute("aria-hidden", "false");
    this.componentsTrigger.setAttribute("aria-expanded", "true");
    this.componentsTrigger.classList.add("is-expanded");
    this.header.classList.add("is-mega-open");
  }

  closeMegaMenu({ immediate = false, restoreFocus = false } = {}) {
    if (!this.megaMenu || !this.componentsTrigger) return;
    clearTimeout(this.megaHideTimer);
    const close = () => {
      this.megaMenu.classList.remove("is-open");
      this.megaMenu.setAttribute("aria-hidden", "true");
      this.componentsTrigger.setAttribute("aria-expanded", "false");
      this.componentsTrigger.classList.remove("is-expanded");
      this.header.classList.remove("is-mega-open");
    };
    if (immediate) {
      close();
    } else {
      this.megaHideTimer = setTimeout(close, 140);
    }
    if (restoreFocus) this.componentsTrigger.focus();
  }

  bindMegaMenu() {
    if (!this.megaMenu || !this.componentsTrigger) return;
    const trigger = this.componentsTrigger;

    trigger.addEventListener("mouseenter", () => {
      this.menuOpenedByHover = true;
      this.openMegaMenu();
    });
    trigger.addEventListener("mouseleave", () => this.closeMegaMenu());
    trigger.addEventListener("click", () => {
      if (this.menuOpenedByHover) {
        this.menuOpenedByHover = false;
        this.openMegaMenu();
        return;
      }
      const isOpen = this.megaMenu.classList.contains("is-open");
      if (isOpen) {
        this.closeMegaMenu({ immediate: true });
      } else {
        this.openMegaMenu();
      }
    });

    this.megaMenu.addEventListener("mouseenter", () => clearTimeout(this.megaHideTimer));
    this.megaMenu.addEventListener("mouseleave", () => this.closeMegaMenu());

    this.categoryControls.forEach((control) => {
      const activate = () => this.setActiveCategory(control.dataset.menuTarget);
      control.addEventListener("mouseenter", activate);
      control.addEventListener("focus", activate);
      control.addEventListener("click", () => {
        activate();
        if (control.tagName === "BUTTON") {
          this.componentsTrigger.focus();
        } else {
          this.closeMegaMenu({ immediate: true });
        }
      });
    });

    this.megaMenu.querySelectorAll(".ez-header__mega-link").forEach((link) => {
      link.addEventListener("click", () => this.closeMegaMenu({ immediate: true }));
    });
  }

  createMobileLeaf(item, level) {
    const link = document.createElement("a");
    link.href = this.buildHref(item);
    link.className = `ez-header__mobile-link mobile-link ez-header__mobile-link--level-${level}`;
    link.dataset.navLabel = item.label;
    link.textContent = this.i18n.label(item.label);
    this.setActiveState(link, this.isActiveHref(link.href));
    this.setDisabledState(link, Boolean(item.disabled));
    return link;
  }

  createMobileChevronToggle(item, panelId, level, extraClass = "") {
    const toggle = document.createElement("button");
    toggle.type = "button";
    toggle.id = `mobile-${item.id}-trigger`;
    toggle.className = `ez-header__mobile-link ez-header__mobile-trigger ez-header__mobile-link--level-${level} ${extraClass}`.trim();
    toggle.setAttribute("aria-expanded", "false");
    toggle.setAttribute("aria-controls", panelId);
    toggle.appendChild(this.createLabelSpan(item.label));
    toggle.appendChild(this.createIcon("chevron-down", "ez-header__icon ez-header__mobile-chevron"));
    return toggle;
  }

  renderMobile(items = this.data, parent = document.getElementById("mobile-nav-container"), level = 0) {
    if (!parent) return;
    parent.innerHTML = "";

    items.forEach((item) => {
      if (!item.children) {
        parent.appendChild(this.createMobileLeaf(item, level));
        return;
      }

      const wrapper = document.createElement("div");
      wrapper.className = "ez-header__mobile-item";
      const panel = document.createElement("div");
      panel.id = `mobile-${item.id}-panel`;
      panel.className = "ez-header__mobile-panel";

      let toggle;
      if (item.page && !item.disabled) {
        const row = document.createElement("div");
        row.className = "ez-header__mobile-row";
        const link = this.createMobileLeaf(item, level);
        link.classList.add("ez-header__mobile-link--parent");
        row.appendChild(link);
        toggle = this.createMobileChevronToggle(item, panel.id, level, "ez-header__mobile-toggle");
        toggle.replaceChildren(this.createIcon("chevron-down", "ez-header__icon ez-header__mobile-chevron"));
        toggle.setAttribute("aria-label", this.i18n.label(item.label));
        row.appendChild(toggle);
        wrapper.appendChild(row);
      } else {
        toggle = this.createMobileChevronToggle(item, panel.id, level);
        wrapper.appendChild(toggle);
      }

      wrapper.appendChild(panel);
      parent.appendChild(wrapper);
      this.renderMobile(item.children, panel, level + 1);

      toggle.addEventListener("click", (event) => {
        if (event.target.closest("a")) return;
        event.stopPropagation();
        const isOpen = panel.classList.toggle("is-open");
        toggle.setAttribute("aria-expanded", isOpen ? "true" : "false");
        toggle.classList.toggle("is-expanded", isOpen);
      });
    });
  }

  syncMenuButtonLabel() {
    if (!this.menuButton) return;
    const isOpen = this.menuButton.getAttribute("aria-expanded") === "true";
    const key = isOpen ? "header.menuClose" : "header.menuOpen";
    const fallback = isOpen ? "Tutup menu navigasi" : "Buka menu navigasi";
    this.menuButton.setAttribute("aria-label", this.i18n.t(key, fallback));
  }

  toggleMobileMenu(forceOpen) {
    if (!this.mobileMenu || !this.menuButton) return;
    const isOpen =
      typeof forceOpen === "boolean"
        ? forceOpen
        : !this.mobileMenu.classList.contains("is-open");

    this.mobileMenu.classList.toggle("is-open", isOpen);
    this.mobileMenu.setAttribute("aria-hidden", isOpen ? "false" : "true");
    this.menuButton.classList.toggle("is-open", isOpen);
    this.menuButton.setAttribute("aria-expanded", isOpen ? "true" : "false");
    this.syncMenuButtonLabel();
    if (isOpen) this.closeMegaMenu({ immediate: true });
  }

  closeMobileMenu() {
    this.toggleMobileMenu(false);
  }

  bindMobileMenu() {
    if (!this.mobileMenu || !this.menuButton) return;

    this.menuButton.addEventListener("click", () => this.toggleMobileMenu());

    const nav = document.getElementById("mobile-nav-container");
    if (nav) {
      nav.addEventListener("click", (event) => {
        const link = event.target.closest("a");
        if (link && !link.classList.contains("is-disabled")) {
          this.closeMobileMenu();
        }
      });
    }
  }

  bindGlobalEvents() {
    document.addEventListener("pointerdown", (event) => {
      if (this.mobileMenu?.classList.contains("is-open") && !this.header.contains(event.target)) {
        this.closeMobileMenu();
      }
      if (this.megaMenu?.classList.contains("is-open") && !this.header.contains(event.target)) {
        this.closeMegaMenu({ immediate: true });
      }
    });

    document.addEventListener("keydown", (event) => {
      if (event.key !== "Escape") return;
      if (this.mobileMenu?.classList.contains("is-open")) {
        this.closeMobileMenu();
        this.menuButton?.focus();
      } else if (this.megaMenu?.classList.contains("is-open")) {
        this.closeMegaMenu({ immediate: true, restoreFocus: true });
      }
    });

    document.addEventListener("eaz:languagechange", () => {
      this.syncMenuButtonLabel();
    });

    if (window.matchMedia) {
      const desktopQuery = window.matchMedia("(min-width: 768px)");
      const handleChange = (event) => {
        if (event.matches) {
          this.closeMobileMenu();
        } else {
          this.closeMegaMenu({ immediate: true });
        }
      };
      if (desktopQuery.addEventListener) {
        desktopQuery.addEventListener("change", handleChange);
      } else if (desktopQuery.addListener) {
        desktopQuery.addListener(handleChange);
      }
    }
  }
}

class StickyHeader {
  constructor(header, sentinel) {
    this.header = header;
    this.sentinel = sentinel;
  }

  init() {
    if (!this.header || !this.sentinel || !("IntersectionObserver" in window)) return this;
    const observer = new IntersectionObserver(
      (entries) => {
        const entry = entries[0];
        this.header.classList.toggle("header-sticky", !entry.isIntersecting);
      },
      { root: null, threshold: 0 }
    );
    observer.observe(this.sentinel);
    return this;
  }
}

class HeaderController {
  init() {
    const header = document.querySelector(".ez-header");
    if (!header) return this;

    this.i18n = new I18n({ translations }).init();
    this.theme = new ThemeManager({
      i18n: this.i18n,
      toggleButton: document.getElementById("theme-toggle"),
    }).init();

    this.navigation = new HeaderNavigation({
      header,
      desktopContainer: document.getElementById("desktop-nav-container"),
      megaMenu: document.getElementById("mega-menu"),
      mobileMenu: document.getElementById("mobile-menu"),
      menuButton: document.getElementById("menu-btn"),
      data: globalNavigationData,
      i18n: this.i18n,
    }).init();

    new StickyHeader(header, document.getElementById("header-sentinel")).init();
    this.refreshIcons();
    return this;
  }

  refreshIcons() {
    const run = () => {
      if (window.lucide?.createIcons) window.lucide.createIcons();
    };
    if (window.lucide?.createIcons) {
      run();
    } else {
      window.addEventListener("load", run, { once: true });
    }
  }
}

document.addEventListener("DOMContentLoaded", () => new HeaderController().init());
