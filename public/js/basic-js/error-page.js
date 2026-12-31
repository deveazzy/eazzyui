class ToastStack {
  constructor(root) {
    this.root = root;
    this.region = null;
  }

  init() {
    if (!this.root) return;
    this.region = document.createElement("div");
    this.region.className = "ez-error-toast-region";
    this.region.setAttribute("aria-live", "polite");
    this.root.appendChild(this.region);
  }

  show(message, type = "info") {
    if (!this.region) return;

    const toast = document.createElement("p");
    toast.className = "ez-error-toast";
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

class ErrorPageController {
  constructor() {
    this.root = document.querySelector(".ez-error-page");
    this.code = this.root?.dataset.errorCode ?? "";
    this.title = this.root?.querySelector("#error-title")?.textContent.trim() ?? "";
    this.copyButton = this.root?.querySelector("[data-error-copy]");
    this.backButton = this.root?.querySelector('[data-error-action="back"]');
    this.reloadButton = this.root?.querySelector('[data-error-action="reload"]');
    this.searchInput = this.root?.querySelector("[data-error-search]");
    this.searchList = this.root?.querySelector("[data-error-search-list]");
    this.searchItems = [...(this.searchList?.querySelectorAll("[data-error-search-item]") ?? [])];
    this.searchCount = this.root?.querySelector("[data-error-search-count]");
    this.searchEmpty = this.root?.querySelector("[data-error-search-empty]");
    this.toast = new ToastStack(this.root);
    this.copyResetTimer = null;
  }

  init() {
    if (!this.root) return;
    this.toast.init();
    this.backButton?.addEventListener("click", () => this.goBack());
    this.copyButton?.addEventListener("click", () => this.copyDetails());
    this.reloadButton?.addEventListener("click", () => this.reloadPage());
    this.initSearch();
  }

  initSearch() {
    if (!this.searchInput || this.searchItems.length === 0) return;

    this.searchInput.addEventListener("input", () => this.filterSearch());
    this.searchInput.addEventListener("keydown", (event) => {
      if (event.key === "Escape") {
        this.searchInput.value = "";
        this.filterSearch();
      }
    });
    this.root.addEventListener("keydown", (event) => {
      if (event.key !== "/" || event.target instanceof HTMLInputElement) return;
      event.preventDefault();
      this.searchInput.focus();
    });
  }

  filterSearch() {
    const query = this.searchInput.value.trim().toLowerCase();
    let visible = 0;

    this.searchItems.forEach((item) => {
      const match = query === "" || (item.dataset.searchText ?? "").includes(query);
      item.hidden = !match;
      item.classList.toggle("hidden", !match);
      if (match) visible += 1;
    });

    if (this.searchCount) {
      this.searchCount.hidden = query === "";
      this.searchCount.classList.toggle("hidden", query === "");
      this.searchCount.textContent = `Menampilkan ${visible} dari ${this.searchItems.length} halaman`;
    }
    if (this.searchEmpty) {
      const empty = visible === 0;
      this.searchEmpty.hidden = !empty;
      this.searchEmpty.classList.toggle("hidden", !empty);
    }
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
    const title = this.root?.querySelector("#error-title")?.textContent.trim() ?? this.title;
    const time = new Date().toLocaleString(isEnglish ? "en-US" : "id-ID");

    return isEnglish
      ? [
          `Code: ${this.code} ${title}`,
          `Page: ${window.location.href}`,
          `Time: ${time}`,
        ].join("\n")
      : [
          `Kode: ${this.code} ${title}`,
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

  reloadPage() {
    const label = this.reloadButton?.querySelector("[data-reload-label]");
    if (this.reloadButton?.dataset.reloading === "true") return;

    if (this.reloadButton) this.reloadButton.dataset.reloading = "true";
    this.reloadButton?.setAttribute("aria-busy", "true");
    if (label) label.textContent = "Memuat Ulang...";
    this.toast.show("Memuat ulang halaman...", "info");

    window.setTimeout(() => window.location.reload(), 350);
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

export const mountErrorPage = () => new ErrorPageController().init();
