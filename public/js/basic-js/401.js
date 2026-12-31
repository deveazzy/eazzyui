class ToastStack {
  constructor(root) {
    this.root = root;
    this.region = null;
  }

  init() {
    if (!this.root) return;
    this.region = document.createElement("div");
    this.region.className = "ez-401-toast-region";
    this.region.setAttribute("aria-live", "polite");
    this.root.appendChild(this.region);
  }

  show(message, type = "info") {
    if (!this.region) return;

    const toast = document.createElement("p");
    toast.className = "ez-401-toast";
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

class Error401Controller {
  constructor() {
    this.root = document.querySelector(".ez-401");
    this.copyButton = this.root?.querySelector("[data-error-copy]");
    this.backButton = this.root?.querySelector('[data-error-action="back"]');
    this.toast = new ToastStack(this.root);
    this.copyResetTimer = null;
  }

  init() {
    if (!this.root) return;
    this.toast.init();
    this.backButton?.addEventListener("click", () => this.goBack());
    this.copyButton?.addEventListener("click", () => this.copyDetails());
  }

  goBack() {
    if (window.history.length > 1) {
      window.history.back();
      return;
    }
    window.location.assign("/");
  }

  getLocale() {
    return (document.documentElement.lang || "id").toLowerCase().startsWith("en") ? "en" : "id";
  }

  buildDetail() {
    const isEnglish = this.getLocale() === "en";
    const title = this.root?.querySelector("#error-title")?.textContent.trim() || "Tidak Sah";
    const time = new Date().toLocaleString(isEnglish ? "en-US" : "id-ID");

    return isEnglish
      ? [
          "Code: 401 Unauthorized",
          `Title: ${title}`,
          `Page: ${window.location.href}`,
          `Time: ${time}`,
        ].join("\n")
      : [
          "Kode: 401 Unauthorized",
          `Judul: ${title}`,
          `Halaman: ${window.location.href}`,
          `Waktu: ${time}`,
        ].join("\n");
  }

  async copyDetails() {
    const label = this.copyButton?.querySelector("[data-copy-label]");

    try {
      await this.writeClipboard(this.buildDetail());
      this.copyButton?.classList.add("is-copied");
      if (label) label.textContent = "Tersalin!";
      this.toast.show("Detail error berhasil disalin.", "success");
    } catch {
      if (label) label.textContent = "Gagal";
      this.toast.show("Gagal menyalin detail error. Silakan salin secara manual.", "error");
    }

    window.clearTimeout(this.copyResetTimer);
    this.copyResetTimer = window.setTimeout(() => {
      this.copyButton?.classList.remove("is-copied");
      if (label) label.textContent = "Salin Detail Error";
    }, 2000);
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

document.addEventListener("DOMContentLoaded", () => new Error401Controller().init());
