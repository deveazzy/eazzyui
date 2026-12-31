/*
 * @author    [EazZy Studio]
 * @copyright Copyright (c) [2025] [EazZy Studio]
 * @license   https://opensource.org/licenses/MIT MIT License
 */

import { galleryData } from "../data/gallery-data.js";
import { productData } from "../data/product-data.js";
import { ThemeAwareTinyMce } from "../modules/tinymce-theme.js";

const PROFILE_TEXT = {
  id: {
    time: "beberapa saat yang lalu",
    user: "Pengguna",
    admin: "Admin",
    guest: "Guest",
    edit: "Edit",
    deletePost: "Hapus",
    deleteComment: "Hapus komentar",
    commentPlaceholder: "Tulis komentar...",
    editorPlaceholder: "Ketik sesuatu untuk mencobanya?",
    avatarAlt: "Avatar",
    pricePrefix: "Rp ",
    priceLocale: "id-ID",
    galleryTitles: {
      1: "Pengembangan Situs E-commerce",
      2: "Desain Aplikasi Mobile",
      3: "Aplikasi Manajemen Proyek",
      4: "Dashboard Analitik",
      5: "Redesain Halaman Beranda",
    },
    productTitles: {
      1: "Template Website Pro",
      2: "Kaos Desain Kustom",
    },
  },
  en: {
    time: "a moment ago",
    user: "User",
    admin: "Admin",
    guest: "Guest",
    edit: "Edit",
    deletePost: "Delete",
    deleteComment: "Delete comment",
    commentPlaceholder: "Write a comment...",
    editorPlaceholder: "Type something to try it?",
    avatarAlt: "Avatar",
    pricePrefix: "Rp ",
    priceLocale: "en-US",
    galleryTitles: {
      1: "E-commerce Site Development",
      2: "Mobile Application Design",
      3: "Project Management Application",
      4: "Analytics Dashboard",
      5: "Home Page Redesign",
    },
    productTitles: {
      1: "Pro Website Templates",
      2: "Custom Design T-Shirts",
    },
  },
};

class ProfileHtml
{
  static escape(value)
  {
    return String(value)
      .replace(/&/g, "&amp;")
      .replace(/</g, "&lt;")
      .replace(/>/g, "&gt;")
      .replace(/"/g, "&quot;")
      .replace(/'/g, "&#39;");
  }
}

class ProfileLocale
{
  constructor()
  {
    this.lang = this.detectLanguage();
  }

  detectLanguage()
  {
    const documentLang = (document.documentElement.lang || "").toLowerCase();
    if (documentLang.startsWith("en")) return "en";
    if (documentLang.startsWith("id")) return "id";
    try {
      const stored = window.localStorage.getItem("eaz-lang");
      if (stored === "en") return "en";
    } catch {
      /* noop */
    }
    return (document.documentElement.lang || "id")
      .toLowerCase()
      .startsWith("en")
      ? "en"
      : "id";
  }

  setLanguage(lang)
  {
    this.lang = lang === "en" ? "en" : "id";
  }

  pack()
  {
    return PROFILE_TEXT[this.lang] || PROFILE_TEXT.id;
  }

  text(key)
  {
    const pack = this.pack();
    if (Object.prototype.hasOwnProperty.call(pack, key)) {
      return pack[key];
    }
    return Object.prototype.hasOwnProperty.call(PROFILE_TEXT.id, key)
      ? PROFILE_TEXT.id[key]
      : key;
  }

  titleFor(type, item, index)
  {
    const map =
      type === "gallery"
        ? this.pack().galleryTitles || {}
        : this.pack().productTitles || {};
    if (Object.prototype.hasOwnProperty.call(map, item.id)) {
      return map[item.id];
    }
    return item.title || String(index);
  }

  formatPrice(price)
  {
    const pack = this.pack();
    return `${pack.pricePrefix}${Number(price).toLocaleString(pack.priceLocale)}`;
  }
}

class ProfileSplideViewer
{
  constructor(locale)
  {
    this.locale = locale;
    this.modal = document.getElementById("splide-modal");
    this.list = this.modal
      ? this.modal.querySelector(".splide__list")
      : null;
    this.closeBtn = document.getElementById("splide-modal-close");
    this.splide = null;
    this.type = null;
    this.items = [];
  }

  bind()
  {
    if (!this.modal) return;

    if (this.closeBtn) {
      this.closeBtn.addEventListener("click", () => this.close());
    }

    this.modal.addEventListener("click", (event) => {
      if (this.modal.classList.contains("invisible")) return;
      if (
        event.target === this.modal ||
        !event.target.closest(".splide-modal-container")
      ) {
        this.close();
      }
    });

    document.addEventListener("keydown", (event) => {
      if (
        event.key === "Escape" &&
        !this.modal.classList.contains("invisible")
      ) {
        this.close();
      }
    });
  }

  open(type, data, startIndex)
  {
    if (!this.modal || !this.list) return;

    this.type = type;
    this.items = data;
    this.list.innerHTML = data
      .map((item, index) => {
        const title = ProfileHtml.escape(
          this.locale.titleFor(type, item, index)
        );
        return `<li class="splide__slide flex items-center justify-center" data-profile-index="${index}"><img data-splide-lazy="${item.imageUrl}" alt="${title}" class="max-h-full max-w-full w-auto h-auto object-contain"></li>`;
      })
      .join("");

    this.modal.classList.remove(
      "opacity-0",
      "invisible",
      "pointer-events-none"
    );
    this.modal.setAttribute("aria-hidden", "false");

    if (typeof window.Splide === "function") {
      this.splide = new window.Splide("#splide-main", {
        type: "loop",
        start: startIndex,
        lazyLoad: "nearby",
        heightRatio: 0.7,
        pagination: true,
        arrows: true,
      }).mount();
    }
  }

  close()
  {
    if (!this.modal) return;

    this.modal.classList.add(
      "opacity-0",
      "invisible",
      "pointer-events-none"
    );
    this.modal.setAttribute("aria-hidden", "true");

    if (this.splide) {
      this.splide.destroy(true);
      this.splide = null;
    }
  }

  refreshLocale()
  {
    if (!this.modal || !this.splide || this.modal.classList.contains("invisible")) {
      return;
    }

    const data = this.items;
    if (!data.length) return;

    this.modal.querySelectorAll(".splide__slide").forEach((slide, index) => {
      const image = slide.querySelector("img");
      if (!image) return;

      const itemIndex = Number(slide.dataset.profileIndex);
      const resolvedIndex = Number.isInteger(itemIndex)
        ? itemIndex
        : index % data.length;
      const item = data[resolvedIndex];
      if (!item) return;

      image.setAttribute(
        "alt",
        this.locale.titleFor(this.type, item, resolvedIndex)
      );
    });
  }
}

class ProfileMasonryGrid
{
  constructor({ locale, type, gridSelector, filtersSelector, data, viewer })
  {
    this.locale = locale;
    this.type = type;
    this.grid = document.querySelector(gridSelector);
    this.filters = document.querySelector(filtersSelector);
    this.data = data;
    this.viewer = viewer;
    this.masonry = null;
    this.initializing = false;
    this.filtersBound = false;
  }

  mount()
  {
    if (!this.grid) return;

    this.render();
    this.grid.addEventListener("click", (event) => {
      const selector =
        this.type === "gallery"
          ? ".gallery-item-inner"
          : ".product-item-inner";
      const item = event.target.closest(selector);
      if (!item) return;

      const startIndex = parseInt(item.dataset.index, 10);
      this.viewer.open(this.type, this.data, startIndex);
    });
  }

  render()
  {
    this.grid.innerHTML = "";
    this.data.forEach((item, index) => {
      const gridItem = document.createElement("div");
      gridItem.className = `grid-item ${item.category}`;
      gridItem.setAttribute("data-no-translate", "");

      if (this.type === "gallery") {
        const title = ProfileHtml.escape(
          this.locale.titleFor("gallery", item, index)
        );
        gridItem.innerHTML = `
          <div class="cursor-pointer gallery-item-inner ez-pf-gallery-card" data-index="${index}">
            <img class="w-full h-auto object-cover ez-pf-gallery-img" src="${item.imageUrl}" alt="${title}">
          </div>
        `;
      } else {
        const title = ProfileHtml.escape(
          this.locale.titleFor("product", item, index)
        );
        gridItem.innerHTML = `
          <div class="cursor-pointer product-item-inner ez-pf-product-card bg-white rounded-lg shadow-md overflow-hidden" data-index="${index}">
            <img src="${item.imageUrl}" alt="${title}" class="w-full h-auto ez-pf-product-img">
            <div class="p-3 text-center ez-pf-product-body">
              <h4 class="font-semibold ez-pf-product-title">${title}</h4>
              <p class="text-sm text-gray-600 ez-pf-product-price" data-price="${item.price}">${this.locale.formatPrice(item.price)}</p>
            </div>
          </div>
        `;
      }

      this.grid.appendChild(gridItem);
    });
  }

  initialize()
  {
    if (!this.grid) return;

    if (this.masonry) {
      this.masonry.layout();
      return;
    }
    if (this.initializing) return;

    this.initializing = true;
    const start = () => {
      this.initializing = false;
      if (this.masonry) return;
      if (typeof window.Masonry !== "function") return;

      this.masonry = new window.Masonry(this.grid, {
        itemSelector: ".grid-item",
        percentPosition: true,
        transitionDuration: 0,
      });

      this.bindFilters();
      this.masonry.layout();
    };

    if (typeof window.imagesLoaded === "function") {
      window.imagesLoaded(this.grid, start);
    } else {
      start();
    }
  }

  bindFilters()
  {
    if (!this.filters || this.filtersBound) return;
    this.filtersBound = true;

    this.filters.addEventListener("click", (event) => {
      const button = event.target.closest("button");
      if (!button || !this.filters.contains(button)) return;

      const filterValue = button.getAttribute("data-filter");
      this.filters.querySelectorAll("button").forEach((item) => {
        const isChecked = item === button;
        item.classList.toggle("is-checked", isChecked);
        item.setAttribute("aria-pressed", isChecked ? "true" : "false");
      });

      this.grid.querySelectorAll(".grid-item").forEach((item) => {
        item.style.display =
          filterValue === "*" || item.classList.contains(filterValue.substring(1))
            ? "block"
            : "none";
      });

      if (this.masonry) {
        this.masonry.layout();
      }
    });
  }

  refreshLocale()
  {
    if (!this.grid) return;

    this.grid.querySelectorAll(".grid-item").forEach((gridItem, index) => {
      const item = this.data[index];
      if (!item) return;

      if (this.type === "gallery") {
        const image = gridItem.querySelector("img");
        if (image) {
          image.setAttribute(
            "alt",
            this.locale.titleFor("gallery", item, index)
          );
        }
        return;
      }

      const image = gridItem.querySelector(".ez-pf-product-img");
      if (image) {
        image.setAttribute(
          "alt",
          this.locale.titleFor("product", item, index)
        );
      }

      const title = gridItem.querySelector(".ez-pf-product-title");
      if (title) {
        title.textContent = this.locale.titleFor("product", item, index);
      }

      const price = gridItem.querySelector(".ez-pf-product-price");
      if (price) {
        price.textContent = this.locale.formatPrice(item.price);
      }
    });

    if (this.masonry) {
      this.masonry.layout();
    }
  }
}

class ProfileEditModal
{
  constructor()
  {
    this.modal = document.getElementById("edit-profile-modal");
    this.content = this.modal
      ? this.modal.querySelector(".modal-content")
      : null;
    this.openBtn = document.getElementById("edit-profile-btn");
    this.overlay = this.modal
      ? this.modal.querySelector(".modal-overlay")
      : null;
    this.closeBtns = this.modal
      ? this.modal.querySelectorAll(".modal-close-btn")
      : [];
    this.closeTimer = null;
  }

  bind()
  {
    if (!this.modal) return;

    if (this.openBtn) {
      this.openBtn.addEventListener("click", () => this.open());
    }

    this.closeBtns.forEach((button) => {
      button.addEventListener("click", () => this.close());
    });

    if (this.overlay) {
      this.overlay.addEventListener("click", () => this.close());
    }

    document.addEventListener("keydown", (event) => {
      if (
        event.key === "Escape" &&
        !this.modal.classList.contains("invisible")
      ) {
        this.close();
      }
    });
  }

  open()
  {
    if (!this.modal) return;

    if (this.closeTimer) {
      window.clearTimeout(this.closeTimer);
      this.closeTimer = null;
    }
    this.modal.classList.remove("invisible", "pointer-events-none");
    this.modal.classList.add("opacity-100");
    this.modal.classList.remove("opacity-0");
    this.modal.setAttribute("aria-hidden", "false");
    if (this.content) {
      this.content.classList.add("scale-100");
      this.content.classList.remove("scale-95");
    }
  }

  close()
  {
    if (!this.modal) return;

    this.modal.classList.add("opacity-0");
    this.modal.classList.remove("opacity-100");
    this.modal.setAttribute("aria-hidden", "true");
    if (this.content) {
      this.content.classList.add("scale-95");
      this.content.classList.remove("scale-100");
    }

    if (this.closeTimer) {
      window.clearTimeout(this.closeTimer);
    }
    this.closeTimer = window.setTimeout(() => {
      this.modal.classList.add("invisible", "pointer-events-none");
      this.closeTimer = null;
    }, 300);
  }
}

class ProfileTimeline
{
  constructor(locale, { onCountChange } = {})
  {
    this.locale = locale;
    this.onCountChange = onCountChange;
    this.container = document.getElementById("post-timeline-container");
    this.createBtn = document.getElementById("create-post-btn");
    this.editor = null;
  }

  init()
  {
    if (!this.container) return;

    this.bindEvents();
    this.initTinyMCE();
  }

  refreshIcons()
  {
    if (window.lucide && typeof window.lucide.createIcons === "function") {
      window.lucide.createIcons();
    }
  }

  initTinyMCE()
  {
    new ThemeAwareTinyMce({
      selector: "#tinymce-editor",
      options: {
        plugins: "autoresize link lists",
        license_key: "gpl",
        toolbar: "bold italic | bullist numlist | link",
        menubar: false,
        min_height: 120,
        statusbar: false,
        branding: false,
        placeholder: this.locale.text("editorPlaceholder"),
        content_style:
          "body { font-family: Inter, sans-serif; font-size:14px; }",
        setup: (editor) => {
          editor.on("init", () => {
            this.editor = editor;
            this.applyEditorPlaceholder();
          });
        },
      },
    }).init();
  }

  getEditor()
  {
    if (!window.tinymce || typeof window.tinymce.get !== "function") {
      return null;
    }
    return window.tinymce.get("tinymce-editor") || this.editor;
  }

  applyEditorPlaceholder()
  {
    const text = this.locale.text("editorPlaceholder");
    const textarea = document.getElementById("tinymce-editor");
    if (textarea) {
      textarea.setAttribute("placeholder", text);
    }

    const editor = this.getEditor();
    if (!editor) return;

    try {
      const options = editor.options;
      const canSetPlaceholder =
        options &&
        typeof options.set === "function" &&
        (typeof options.isRegistered !== "function" || options.isRegistered("placeholder"));
      if (canSetPlaceholder) {
        options.set("placeholder", text);
      }
    } catch {
      /* noop */
    }

    const body = typeof editor.getBody === "function" ? editor.getBody() : null;
    if (body) {
      body.setAttribute("data-mce-placeholder", text);
    }
  }

  bindEvents()
  {
    if (this.createBtn) {
      this.createBtn.addEventListener("click", () => this.handleCreatePost());
    }

    this.container.addEventListener("click", (event) => {
      const likeBtn = event.target.closest(".like-btn");
      if (likeBtn) {
        const isLiked = likeBtn.classList.toggle("liked");
        likeBtn.setAttribute("aria-pressed", isLiked ? "true" : "false");
      }

      const deletePostBtn = event.target.closest(".delete-post-btn");
      if (deletePostBtn) {
        const post = deletePostBtn.closest(".post-item");
        if (post) {
          post.remove();
          this.notifyCountChange();
        }
      }

      const deleteCommentBtn = event.target.closest(".delete-comment-btn");
      if (deleteCommentBtn) {
        const comment = deleteCommentBtn.closest(".comment-item");
        if (comment) comment.remove();
      }
    });

    this.container.addEventListener("keydown", (event) => {
      const target = event.target;
      if (
        !target.matches(".comment-input") ||
        event.key !== "Enter" ||
        !target.value.trim()
      ) {
        return;
      }

      event.preventDefault();
      const post = target.closest(".post-item");
      const commentsContainer = post
        ? post.querySelector(".comments-list")
        : null;
      if (!commentsContainer) return;

      this.renderNewComment(target.value, commentsContainer);
      target.value = "";
    });
  }

  handleCreatePost()
  {
    const editor = this.getEditor();
    if (!editor) return;

    const content = editor.getContent({ format: "html" });
    if (!content.trim()) return;

    this.container.insertAdjacentHTML("afterbegin", this.buildPostHtml(content));
    this.refreshIcons();
    editor.setContent("");
    this.notifyCountChange();
  }

  buildPostHtml(content)
  {
    const t = (key) => ProfileHtml.escape(this.locale.text(key));
    return `
      <div class="post-item ez-pf-post" data-no-translate>
        <div class="post-header mb-4">
          <img src="/assets/images/profile.png" alt="${t("avatarAlt")}" class="avatar ez-pf-avatar-sm">
          <div class="info">
            <div class="flex items-center gap-2">
              <p class="font-bold text-gray-800 ez-pf-post-author">EazZy Studio</p>
              <span class="user-badge admin">${t("admin")}</span>
            </div>
            <p class="text-xs text-gray-500 ez-pf-post-time">${t("time")}</p>
          </div>
          <div class="post-menu">
            <button type="button" class="ez-pf-icon-btn ez-pf-post-edit text-blue-300 hover:text-blue-600" title="${t("edit")}" aria-label="${t("edit")}"><i data-lucide="edit" class="w-4 h-4" aria-hidden="true"></i></button>
            <button type="button" class="delete-post-btn ez-pf-icon-btn text-red-300 hover:text-red-500" title="${t("deletePost")}" aria-label="${t("deletePost")}"><i data-lucide="trash-2" class="w-4 h-4" aria-hidden="true"></i></button>
          </div>
        </div>
        <div class="post-body">
          <div class="timeline-line"></div>
          <div class="post-content-wrapper">
            <div class="prose max-w-none ez-pf-post-content">${content}</div>
            <div class="post-actions">
              <button type="button" class="like-btn ez-pf-action-btn" aria-pressed="false">
                <i data-lucide="heart" class="w-4 h-4" aria-hidden="true"></i> <span>0</span>
              </button>
              <button type="button" class="ez-pf-action-btn">
                <i data-lucide="message-square" class="w-4 h-4" aria-hidden="true"></i> <span>0</span>
              </button>
            </div>
            <div class="comment-section">
              <div class="comments-list"></div>
              <div class="comment-input-wrapper">
                <img src="/assets/images/profile.png" alt="${t("avatarAlt")}" class="avatar">
                <input type="text" placeholder="${t("commentPlaceholder")}" aria-label="${t("commentPlaceholder")}" class="comment-input">
              </div>
            </div>
          </div>
        </div>
      </div>`;
  }

  renderNewComment(content, container)
  {
    const t = (key) => ProfileHtml.escape(this.locale.text(key));
    const commentHTML = `
      <div class="comment-item ez-pf-comment" data-no-translate>
        <img src="/assets/images/profile.png" alt="${t("avatarAlt")}" class="avatar">
        <div class="comment-body">
          <div class="comment-header">
            <p class="font-semibold text-sm text-gray-800 ez-pf-comment-user">${t("user")}</p>
            <span class="user-badge guest">${t("guest")}</span>
            <button type="button" class="delete-comment-btn ez-pf-comment-delete text-red-300" title="${t("deleteComment")}" aria-label="${t("deleteComment")}"><i data-lucide="x" class="w-3 h-3" aria-hidden="true"></i></button>
          </div>
          <p class="text-sm text-gray-600 mt-1 ez-pf-comment-text">${content}</p>
        </div>
      </div>`;
    container.insertAdjacentHTML("beforeend", commentHTML);
    this.refreshIcons();
  }

  refreshLocale()
  {
    this.applyEditorPlaceholder();
    if (!this.container) return;

    const t = (key) => this.locale.text(key);

    this.container.querySelectorAll(".post-item").forEach((post) => {
      const time = post.querySelector(".ez-pf-post-time");
      if (time) time.textContent = t("time");

      const editBtn = post.querySelector(".ez-pf-post-edit");
      if (editBtn) {
        editBtn.setAttribute("title", t("edit"));
        editBtn.setAttribute("aria-label", t("edit"));
      }

      const deleteBtn = post.querySelector(".delete-post-btn");
      if (deleteBtn) {
        deleteBtn.setAttribute("title", t("deletePost"));
        deleteBtn.setAttribute("aria-label", t("deletePost"));
      }

      post.querySelectorAll('img.avatar, img.ez-pf-avatar-sm').forEach((img) => {
        img.setAttribute("alt", t("avatarAlt"));
      });

      const adminBadge = post.querySelector(".user-badge.admin");
      if (adminBadge) adminBadge.textContent = t("admin");

      const commentInput = post.querySelector(".comment-input");
      if (commentInput) {
        commentInput.setAttribute("placeholder", t("commentPlaceholder"));
        commentInput.setAttribute("aria-label", t("commentPlaceholder"));
      }

      post.querySelectorAll(".comment-item").forEach((comment) => {
        const user = comment.querySelector(".ez-pf-comment-user");
        if (user) user.textContent = t("user");

        const guestBadge = comment.querySelector(".user-badge.guest");
        if (guestBadge) guestBadge.textContent = t("guest");

        const deleteComment = comment.querySelector(".delete-comment-btn");
        if (deleteComment) {
          deleteComment.setAttribute("title", t("deleteComment"));
          deleteComment.setAttribute("aria-label", t("deleteComment"));
        }

        const avatar = comment.querySelector("img.avatar");
        if (avatar) avatar.setAttribute("alt", t("avatarAlt"));
      });
    });
  }

  postsCount()
  {
    return this.container
      ? this.container.querySelectorAll(".post-item").length
      : 0;
  }

  notifyCountChange()
  {
    if (typeof this.onCountChange === "function") {
      this.onCountChange();
    }
  }
}

class ProfileController
{
  constructor()
  {
    this.root = document.querySelector(".ez-profile");
    this.locale = new ProfileLocale();
    this.viewer = null;
    this.splideViewer = null;
    this.galleryGrid = null;
    this.productGrid = null;
    this.timeline = null;
    this.editModal = null;
    this.ready = false;
  }

  init()
  {
    if (!this.root || this.ready) return;

    if (window.lucide && typeof window.lucide.createIcons === "function") {
      window.lucide.createIcons();
    }

    this.viewer = new ProfileSplideViewer(this.locale);
    this.viewer.bind();

    this.galleryGrid = new ProfileMasonryGrid({
      locale: this.locale,
      type: "gallery",
      gridSelector: "#gallery-grid",
      filtersSelector: "#gallery-filters",
      data: galleryData,
      viewer: this.viewer,
    });
    this.galleryGrid.mount();

    this.productGrid = new ProfileMasonryGrid({
      locale: this.locale,
      type: "product",
      gridSelector: "#product-grid",
      filtersSelector: "#product-filters",
      data: productData,
      viewer: this.viewer,
    });
    this.productGrid.mount();

    this.timeline = new ProfileTimeline(this.locale, {
      onCountChange: () => this.updatePostCount(),
    });
    this.timeline.init();

    this.editModal = new ProfileEditModal();
    this.editModal.bind();

    this.initTabs();
    this.bindLanguageEvents();
    this.updatePostCount();
    this.ready = true;
  }

  initTabs()
  {
    const tabsContainer = document.getElementById("profile-tabs");
    if (!tabsContainer) return;

    const buttons = tabsContainer.querySelectorAll(".tab-button");
    const panels = document.querySelectorAll(".tab-panel");

    tabsContainer.addEventListener("click", (event) => {
      const button = event.target.closest(".tab-button");
      if (!button || !tabsContainer.contains(button)) return;
      this.activateTab(button, buttons, panels);
    });
  }

  activateTab(button, buttons, panels)
  {
    panels.forEach((panel) => {
      panel.classList.remove("active");
      panel.classList.add("hidden");
    });

    buttons.forEach((btn) => {
      btn.classList.remove("active");
      btn.setAttribute("aria-selected", "false");
      btn.classList.remove("text-blue-700", "bg-blue-50");
      btn.classList.add(
        "text-gray-600",
        "hover:bg-gray-100",
        "hover:text-gray-900"
      );

      const icon = this.getTabIcon(btn);
      if (icon) {
        icon.classList.remove("text-blue-700");
        icon.classList.add("text-gray-400", "group-hover:text-gray-500");
      }
    });

    const targetPanel = document.querySelector(button.dataset.tabTarget);
    button.classList.add("active");
    button.setAttribute("aria-selected", "true");

    if (targetPanel) {
      targetPanel.classList.add("active");
      targetPanel.classList.remove("hidden");
    }

    button.classList.add("text-blue-700", "bg-blue-50");
    button.classList.remove(
      "text-gray-600",
      "hover:bg-gray-100",
      "hover:text-gray-900"
    );

    const activeIcon = this.getTabIcon(button);
    if (activeIcon) {
      activeIcon.classList.add("text-blue-700");
      activeIcon.classList.remove(
        "text-gray-400",
        "group-hover:text-gray-500"
      );
    }

    window.setTimeout(() => {
      if (targetPanel && targetPanel.id === "gallery-panel") {
        this.galleryGrid.initialize();
      } else if (targetPanel && targetPanel.id === "products-panel") {
        this.productGrid.initialize();
      }
    }, 50);
  }

  getTabIcon(button)
  {
    return button.querySelector("svg.lucide, i[data-lucide]");
  }

  bindLanguageEvents()
  {
    document.addEventListener("eaz:languagechange", (event) => {
      const nextLang = event?.detail?.lang;
      this.locale.setLanguage(
        nextLang === "en"
          ? "en"
          : nextLang === "id"
          ? "id"
          : this.locale.detectLanguage()
      );

      this.galleryGrid.refreshLocale();
      this.productGrid.refreshLocale();
      this.timeline.refreshLocale();
      this.viewer.refreshLocale();
    });
  }

  updatePostCount()
  {
    const counter = this.root.querySelector("#profile-stat-posts");
    if (!counter || !this.timeline) return;
    counter.textContent = String(this.timeline.postsCount());
  }
}

function initProfilePage()
{
  if (window.profileController) return;
  const controller = new ProfileController();
  window.profileController = controller;
  controller.init();
}

if (document.readyState === "loading") {
  document.addEventListener("DOMContentLoaded", initProfilePage);
} else {
  initProfilePage();
}
