/**
 * Template JS halaman EazZy UI (ES module, OOP).
 * Simpan sebagai js/basic-js/<halaman>.js atau js/advanced-js/<halaman>.js.
 */
class FormStatusController {
  constructor(form) {
    this.form = form;
    this.status = form.querySelector('[role="status"]');
  }

  init() {
    if (!this.form) return this;
    this.form.addEventListener("submit", (event) => {
      event.preventDefault();
      if (this.status) this.status.textContent = "Formulir berhasil dikirim (demo).";
    });
    return this;
  }
}

class StarterPageController {
  constructor() {
    this.forms = document.querySelectorAll(".ez-starter form");
  }

  init() {
    this.forms.forEach((form) => new FormStatusController(form).init());
    this.syncIcons();
    document.addEventListener("eaz:languagechange", () => this.syncIcons());
    return this;
  }

  syncIcons() {
    if (window.lucide && typeof window.lucide.createIcons === "function") {
      window.lucide.createIcons();
    }
  }
}

const pageController = new StarterPageController();
if (document.readyState === "loading") {
  document.addEventListener("DOMContentLoaded", () => pageController.init());
} else {
  pageController.init();
}
