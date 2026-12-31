class ToastStack {
  constructor(root) {
    this.root = root;
    this.region = null;
  }

  init() {
    if (!this.root) return;
    this.region = document.createElement("div");
    this.region.className = "ez-about-toast-region";
    this.region.setAttribute("aria-live", "polite");
    this.root.appendChild(this.region);
  }

  show(message, type = "info") {
    if (!this.region) return;

    const toast = document.createElement("p");
    toast.className = "ez-about-toast";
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

class CopyLink {
  constructor(root) {
    this.root = root;
    this.buttons = [...root.querySelectorAll("[data-about-copy-link]")];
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
    const value = window.location.href;
    const label = button.querySelector("[data-copy-label]");

    try {
      await this.writeClipboard(value);
      button.classList.add("is-copied");
      if (label) label.textContent = "Tersalin!";
      this.toast.show("Tautan halaman berhasil disalin.", "success");
    } catch {
      if (label) label.textContent = "Gagal";
      this.toast.show("Gagal menyalin tautan. Silakan salin secara manual.", "error");
    }

    window.clearTimeout(this.resetTimers.get(button));
    this.resetTimers.set(
      button,
      window.setTimeout(() => {
        button.classList.remove("is-copied");
        if (label) label.textContent = "Salin Tautan";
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

class AboutPageController {
  constructor() {
    this.root = document.querySelector(".ez-about");
  }

  init() {
    if (!this.root) return;

    new CopyLink(this.root).init();
    window.lucide?.createIcons?.();
  }
}

const boot = () => {
  window.aboutPageController = new AboutPageController();
  window.aboutPageController.init();
};

if (document.readyState === "loading") {
  document.addEventListener("DOMContentLoaded", boot);
} else {
  boot();
}
