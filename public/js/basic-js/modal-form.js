class ModalManager {
  constructor() {
    this.modals = new Map();
    this.openListeners = new Map();
    this.activeModal = null;
    this.returnFocus = null;
    this.handleKeydown = this.handleKeydown.bind(this);
    this.handleDocumentClick = this.handleDocumentClick.bind(this);
  }

  init() {
    document.querySelectorAll(".ez-modal .modal-container").forEach((modal) => {
      if (modal.id) this.modals.set(modal.id, modal);
    });
    document.addEventListener("click", this.handleDocumentClick);
    document.addEventListener("keydown", this.handleKeydown);
  }

  onOpen(id, callback) {
    const listeners = this.openListeners.get(id) || [];
    listeners.push(callback);
    this.openListeners.set(id, listeners);
  }

  handleDocumentClick(event) {
    const target = event.target;
    if (!(target instanceof Element)) return;

    const closer = target.closest(".close-modal");
    if (closer) {
      const modal = closer.closest(".modal-container");
      if (modal) {
        event.preventDefault();
        this.close(modal);
      }
      return;
    }

    const opener = target.closest("[data-modal-open]");
    if (opener) {
      event.preventDefault();
      this.open(opener.dataset.modalOpen, opener);
      return;
    }

    if (target.classList.contains("modal-container")) {
      this.close(target);
    }
  }

  handleKeydown(event) {
    if (!this.activeModal) return;

    if (event.key === "Escape") {
      event.preventDefault();
      this.close(this.activeModal);
      return;
    }

    if (event.key !== "Tab") return;

    const focusable = this.getFocusable(this.activeModal);
    if (!focusable.length) {
      event.preventDefault();
      this.activeModal.querySelector(".modal-content")?.focus({ preventScroll: true });
      return;
    }

    const first = focusable[0];
    const last = focusable[focusable.length - 1];
    const active = document.activeElement;
    const activeIndex = focusable.indexOf(active);

    if (event.shiftKey && activeIndex <= 0) {
      event.preventDefault();
      last.focus();
    } else if (!event.shiftKey && (activeIndex === -1 || active === last)) {
      event.preventDefault();
      first.focus();
    }
  }

  getFocusable(modal) {
    const selector = [
      "a[href]",
      "button:not([disabled])",
      "input:not([disabled]):not([type='hidden'])",
      "select:not([disabled])",
      "textarea:not([disabled])",
      "[tabindex]:not([tabindex='-1'])",
    ].join(", ");

    return Array.from(modal.querySelectorAll(selector)).filter((element) => {
      if (element.closest("[hidden]")) return false;
      return element.getClientRects().length > 0;
    });
  }

  open(id, trigger = null) {
    const modal = this.modals.get(id);
    if (!modal || this.activeModal === modal) return;

    if (this.activeModal) {
      this.hide(this.activeModal);
    } else {
      this.returnFocus = trigger || document.activeElement;
    }

    modal.classList.remove("hidden");
    modal.setAttribute("aria-hidden", "false");
    void modal.offsetWidth;
    modal.classList.add("show");
    document.body.style.overflow = "hidden";
    this.activeModal = modal;

    const content = modal.querySelector(".modal-content");
    content?.focus({ preventScroll: true });

    (this.openListeners.get(id) || []).forEach((callback) => callback(modal));

    requestAnimationFrame(() => {
      if (!modal.contains(document.activeElement)) {
        content?.focus({ preventScroll: true });
      }
    });
  }

  hide(modal) {
    modal.classList.remove("show");
    modal.classList.add("hidden");
    modal.setAttribute("aria-hidden", "true");
  }

  close(modal = this.activeModal) {
    if (!modal) return;

    const wasActive = modal === this.activeModal;

    if (wasActive) {
      this.activeModal = null;
      document.body.style.overflow = "";

      const focusTarget = this.returnFocus;
      this.returnFocus = null;
      if (focusTarget && typeof focusTarget.focus === "function") {
        focusTarget.focus({ preventScroll: true });
      }
    }

    modal.classList.remove("show");
    modal.setAttribute("aria-hidden", "true");

    window.setTimeout(() => {
      if (!modal.classList.contains("show")) modal.classList.add("hidden");
    }, 220);
  }
}

class ToastStack {
  constructor(root) {
    this.root = root;
    this.region = null;
  }

  init() {
    if (!this.root) return;
    this.region = document.createElement("div");
    this.region.className = "ez-modal-toast-region";
    this.region.setAttribute("aria-live", "polite");
    this.root.appendChild(this.region);
  }

  show(message, type = "info") {
    if (!this.region) return;

    const toast = document.createElement("p");
    toast.className = "ez-modal-toast";
    if (type === "success") toast.classList.add("is-success");
    if (type === "error") toast.classList.add("is-error");
    toast.textContent = message;
    this.region.appendChild(toast);

    window.setTimeout(() => {
      toast.classList.add("is-leaving");
      window.setTimeout(() => toast.remove(), 220);
    }, 3200);
  }
}

class PhotoTextModal {
  constructor() {
    this.image = document.getElementById("photoTextImage");
    this.eyebrow = document.getElementById("photoTextEyebrow");
    this.title = document.getElementById("photoTextTitle");
    this.copy = document.getElementById("photoTextCopy");
    this.meta = document.getElementById("photoTextMeta");
    this.triggers = document.querySelectorAll(".ez-modal [data-photo-image]");
  }

  init() {
    if (!this.image || !this.triggers.length) return;
    this.triggers.forEach((trigger) => {
      trigger.addEventListener("click", () => this.populate(trigger));
    });
  }

  populate(trigger) {
    const data = trigger.dataset;
    this.image.src = data.photoImage || "";
    this.image.alt = data.photoAlt || "";
    this.eyebrow.textContent = data.photoEyebrow || "";
    this.title.textContent = data.photoTitle || "";
    this.copy.textContent = data.photoText || "";
    this.meta.textContent = data.photoMeta || "";
  }
}

class SlideModal {
  constructor(manager) {
    this.manager = manager;
    this.element = document.getElementById("modal-slider");
    this.counter = document.getElementById("modal-slider-counter");
    this.total = this.element ? this.element.querySelectorAll(".splide__slide").length : 0;
    this.splide = null;
  }

  init() {
    if (!this.element) return;

    this.manager.onOpen("slideModal", () => {
      if (typeof Splide === "undefined") {
        window.addEventListener("load", () => this.mount(), { once: true });
        return;
      }
      this.mount();
      requestAnimationFrame(() => this.splide?.refresh());
    });
  }

  mount() {
    if (this.splide || typeof Splide === "undefined" || !this.element) return;

    this.splide = new Splide(this.element, {
      type: "loop",
      arrows: true,
      pagination: true,
      speed: 600,
      pauseOnHover: true,
      drag: true,
    });

    const updateCounter = () => {
      const index = this.splide.Components.Controller.getIndex();
      if (this.counter) {
        this.counter.textContent = `${index + 1} / ${this.total}`;
      }
    };

    this.splide.on("mounted active moved", updateCounter);
    this.splide.mount();
    updateCounter();
  }
}

class AjaxDataModal {
  constructor(manager) {
    this.manager = manager;
    this.endpoint = "/api/modal-form-demo.php?action=profile";
    this.loading = document.getElementById("ajaxDataLoading");
    this.error = document.getElementById("ajaxDataError");
    this.errorMessage = document.getElementById("ajaxDataErrorMessage");
    this.content = document.getElementById("ajaxDataContent");
    this.reloadButton = document.getElementById("ajaxReloadButton");
    this.loaded = false;
    this.loadingNow = false;
  }

  init() {
    if (!this.loading || !this.content) return;

    this.manager.onOpen("ajaxDataModal", () => {
      if (!this.loaded) this.load();
    });

    this.reloadButton?.addEventListener("click", () => this.load());
  }

  setView(view) {
    this.loading.hidden = view !== "loading";
    this.error.hidden = view !== "error";
    this.content.hidden = view !== "content";
  }

  async load() {
    if (this.loadingNow) return;

    this.loadingNow = true;
    if (this.reloadButton) this.reloadButton.disabled = true;
    this.setView("loading");

    const minDelay = new Promise((resolve) => window.setTimeout(resolve, 450));

    try {
      const [response] = await Promise.all([
        fetch(this.endpoint, {
          headers: { Accept: "application/json" },
          cache: "no-store",
        }),
        minDelay,
      ]);
      const payload = await response.json().catch(() => null);

      if (!response.ok || !payload?.success) {
        throw new Error(payload?.message || `Server membalas HTTP ${response.status}`);
      }

      this.render(payload.data);
      this.loaded = true;
      this.setView("content");
    } catch (error) {
      this.errorMessage.textContent = error.message || "Terjadi kesalahan jaringan.";
      this.setView("error");
    } finally {
      this.loadingNow = false;
      if (this.reloadButton) this.reloadButton.disabled = false;
    }
  }

  render(data) {
    const setText = (id, value) => {
      const element = document.getElementById(id);
      if (element) element.textContent = value ?? "-";
    };

    const initials = (data.name || "?")
      .split(/\s+/)
      .map((part) => part.charAt(0))
      .slice(0, 2)
      .join("")
      .toUpperCase();

    setText("ajaxProfileAvatar", initials);
    setText("ajaxProfileName", data.name);
    setText("ajaxProfileRole", data.role);
    setText("ajaxProfileBio", data.bio);
    setText("ajaxProfileEmail", data.email);
    setText("ajaxProfileLocation", data.location);
    setText("ajaxProfileUpdated", data.updatedAt);

    const stats = document.getElementById("ajaxProfileStats");
    if (stats) {
      const items = (data.stats || []).map((stat) => {
        const item = document.createElement("li");
        item.className = "rounded-xl border border-slate-200 bg-slate-50 p-3 text-center";

        const value = document.createElement("p");
        value.className = "text-lg font-bold text-slate-900";
        value.textContent = stat.value;

        const label = document.createElement("p");
        label.className = "text-[11px] font-medium text-slate-500";
        label.textContent = stat.label;

        item.append(value, label);
        return item;
      });
      stats.replaceChildren(...items);
    }

    const skills = document.getElementById("ajaxProfileSkills");
    if (skills) {
      const items = (data.skills || []).map((skill) => {
        const item = document.createElement("li");
        item.className = "rounded-full border border-indigo-200 bg-indigo-50 px-3 py-1 text-xs font-medium text-indigo-700";
        item.textContent = skill;
        return item;
      });
      skills.replaceChildren(...items);
    }
  }
}

class AjaxForm {
  constructor(manager) {
    this.manager = manager;
    this.form = document.getElementById("ajaxContactForm");
    this.status = document.getElementById("ajaxFormStatus");
    this.button = document.getElementById("ajaxFormSubmit");
    this.label = document.getElementById("ajaxFormSubmitLabel");
    this.submitting = false;
  }

  init() {
    if (!this.form) return;

    this.form.addEventListener("submit", (event) => {
      event.preventDefault();
      this.submit();
    });

    this.form.addEventListener("input", () => {
      if (!this.submitting) this.clearStatus();
    });

    this.manager.onOpen("ajaxFormModal", () => this.clearStatus());
  }

  clearStatus() {
    if (!this.status) return;
    this.status.hidden = true;
    this.status.textContent = "";
    this.status.classList.remove("is-success", "is-error");
  }

  setStatus(message, state) {
    if (!this.status) return;
    this.status.textContent = message;
    this.status.classList.remove("is-success", "is-error");
    if (state) this.status.classList.add(state);
    this.status.hidden = false;
  }

  async submit() {
    if (this.submitting) return;
    if (!this.form.reportValidity()) return;

    this.submitting = true;
    if (this.button) this.button.disabled = true;
    if (this.label) this.label.textContent = "Mengirim...";
    if (this.status) this.status.hidden = true;

    const payload = Object.fromEntries(new FormData(this.form).entries());

    try {
      const response = await fetch("/api/modal-form-demo.php", {
        method: "POST",
        headers: {
          "Content-Type": "application/json",
          Accept: "application/json",
        },
        body: JSON.stringify(payload),
      });
      const result = await response.json().catch(() => null);

      if (!response.ok || !result?.success) {
        throw new Error(result?.message || `Server membalas HTTP ${response.status}`);
      }

      this.form.reset();
      this.setStatus(result.message, "is-success");
    } catch (error) {
      this.setStatus(error.message || "Gagal mengirim pesan. Coba lagi.", "is-error");
    } finally {
      this.submitting = false;
      if (this.button) this.button.disabled = false;
      if (this.label) this.label.textContent = "Kirim Pesan";
    }
  }
}

class RegistrationForm {
  constructor(manager, toast) {
    this.manager = manager;
    this.toast = toast;
    this.form = document.getElementById("registrationForm");
    this.modal = document.getElementById("formModal");
  }

  init() {
    if (!this.form) return;
    this.form.addEventListener("submit", (event) => {
      event.preventDefault();
      this.submit();
    });
  }

  submit() {
    const password = document.getElementById("password");
    const confirmPassword = document.getElementById("confirmPassword");
    const agreeTerms = document.getElementById("agreeTerms");

    if (password.value !== confirmPassword.value) {
      this.toast.show("Kata sandi dan konfirmasi kata sandi tidak cocok!", "error");
      confirmPassword.focus();
      return;
    }

    if (!agreeTerms.checked) {
      this.toast.show("Anda harus menyetujui Syarat & Ketentuan!", "error");
      agreeTerms.focus();
      return;
    }

    this.toast.show("Formulir berhasil disubmit! (Ini contoh)", "success");
    this.manager.close(this.modal);
    this.form.reset();
  }
}

class ModalDocsController {
  constructor() {
    this.root = document.querySelector(".ez-modal");
    this.copyButtons = document.querySelectorAll(".ez-modal-copy-btn[data-copy-target]");
    this.tocLinks = Array.from(document.querySelectorAll(".ez-modal-toc-link")).filter((link) => {
      const href = link.getAttribute("href");
      return href && href.startsWith("#");
    });
    this.sectionMap = new Map();
  }

  init() {
    window.lucide?.createIcons();
    document.querySelectorAll(".ez-modal svg[data-lucide]").forEach((icon) => {
      icon.removeAttribute("data-lucide");
    });

    const toast = new ToastStack(this.root);
    toast.init();

    const manager = new ModalManager();
    manager.init();

    new PhotoTextModal().init();
    new SlideModal(manager).init();
    new AjaxDataModal(manager).init();
    new AjaxForm(manager).init();
    new RegistrationForm(manager, toast).init();

    this.bindConfirmAction(manager, toast);
    this.bindCopyButtons();
    this.bindScrollSpy();
  }

  bindConfirmAction(manager, toast) {
    const button = document.getElementById("confirmActionButton");
    if (!button) return;

    button.addEventListener("click", () => {
      toast.show("Tindakan dikonfirmasi! (Ini contoh)", "success");
      manager.close(document.getElementById("confirmModal"));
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

document.addEventListener("DOMContentLoaded", () => new ModalDocsController().init());
