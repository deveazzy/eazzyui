/*
 * @author    [EazZy Studio]
 * @copyright Copyright (c) [2025] [EazZy Studio]
 * @license   https://opensource.org/licenses/MIT MIT License
 */

const DASHBOARD_TEXT = {
  id: {
    sendLabel: "Kirim Email",
    sendingLabel: "Mengirim...",
    sentLabel: "Terkirim!",
    statusSent: "Pesan berhasil dikirim.",
    playAria: "Putar musik",
    pauseAria: "Jeda musik",
    perfAria: "Skor performa situs web",
  },
  en: {
    sendLabel: "Send Email",
    sendingLabel: "Sending...",
    sentLabel: "Sent!",
    statusSent: "Message sent successfully.",
    playAria: "Play music",
    pauseAria: "Pause music",
    perfAria: "Website performance score",
  },
};

class DashboardLocale
{
  constructor()
  {
    this.lang = this.detectLanguage();
  }

  detectLanguage()
  {
    return (document.documentElement.lang || "id").toLowerCase().startsWith("en") ? "en" : "id";
  }

  setLanguage(lang)
  {
    this.lang = lang === "en" ? "en" : "id";
  }

  text(key)
  {
    const pack = DASHBOARD_TEXT[this.lang] || DASHBOARD_TEXT.id;
    if (Object.prototype.hasOwnProperty.call(pack, key)) return pack[key];
    return DASHBOARD_TEXT.id[key] || key;
  }
}

class DashboardPerformanceMeter
{
  constructor(root, locale)
  {
    this.root = root;
    this.locale = locale;
    this.widget = root ? root.closest(".performance-widget") : null;
    this.bar = this.widget ? this.widget.querySelector(".performance-progress-bar") : null;
    this.text = this.widget ? this.widget.querySelector(".performance-text") : null;
    this.score = this.widget ? parseInt(this.widget.dataset.score, 10) || 92 : 92;
    this.animated = false;
    this.timer = null;
  }

  init()
  {
    if (!this.root) return;
    this.updateAriaLabel();
    if (this.widget) this.widget.setAttribute("data-score", String(this.score));

    if (window.matchMedia && window.matchMedia("(prefers-reduced-motion: reduce)").matches) {
      this.animate(true);
      return;
    }

    if ("IntersectionObserver" in window && this.widget) {
      const observer = new IntersectionObserver(
        (entries, currentObserver) => {
          entries.forEach((entry) => {
            if (!entry.isIntersecting) return;
            this.animate();
            currentObserver.unobserve(entry.target);
          });
        },
        { threshold: 0.25 }
      );
      observer.observe(this.widget);
      return;
    }

    this.animate();
  }

  updateAriaLabel()
  {
    if (!this.root) return;
    this.root.setAttribute("aria-label", this.locale.text("perfAria"));
  }

  animate(immediate = false)
  {
    if (this.animated || !this.bar || !this.text) return;
    this.animated = true;

    const radius = this.bar.r.baseVal.value;
    const circumference = 2 * Math.PI * radius;
    this.bar.style.strokeDasharray = `${circumference} ${circumference}`;
    this.bar.style.strokeDashoffset = circumference;
    this.root.setAttribute("aria-valuenow", String(this.score));

    const offset = circumference - (this.score / 100) * circumference;
    if (immediate) {
      this.bar.style.strokeDashoffset = String(offset);
      this.text.textContent = `${this.score}%`;
      return;
    }

    window.requestAnimationFrame(() => {
      this.bar.style.strokeDashoffset = String(offset);
    });

    let current = 0;
    const stepTime = this.score > 0 ? Math.max(1, 1500 / this.score) : 0;
    if (stepTime === 0) {
      this.text.textContent = `${this.score}%`;
      return;
    }

    this.text.textContent = "0%";
    this.timer = window.setInterval(() => {
      current += 1;
      this.text.textContent = `${current}%`;
      if (current >= this.score) {
        window.clearInterval(this.timer);
        this.timer = null;
        this.text.textContent = `${this.score}%`;
      }
    }, stepTime);
  }
}

class DashboardMusicPlayer
{
  constructor(root, locale)
  {
    this.root = root;
    this.locale = locale;
    this.button = root ? root.querySelector(".play-pause-btn") : null;
    this.isPlaying = false;
  }

  init()
  {
    if (!this.root || !this.button) return;
    this.updateButton();
    this.button.addEventListener("click", () => this.toggle());
  }

  toggle()
  {
    if (!this.root) return;
    this.isPlaying = this.root.classList.toggle("playing");
    this.updateButton();
  }

  updateButton()
  {
    if (!this.button) return;
    const iconName = this.isPlaying ? "pause-circle" : "play-circle";
    this.button.setAttribute("aria-pressed", String(this.isPlaying));
    this.button.setAttribute("aria-label", this.locale.text(this.isPlaying ? "pauseAria" : "playAria"));
    this.button.innerHTML = `<i data-lucide="${iconName}" class="h-10 w-10" aria-hidden="true"></i>`;
    if (window.lucide && typeof window.lucide.createIcons === "function") {
      window.lucide.createIcons();
    }
  }
}

class DashboardQuickMessageForm
{
  constructor(root, locale)
  {
    this.root = root;
    this.locale = locale;
    this.form = root ? root.querySelector("form") : null;
    this.button = this.form ? this.form.querySelector('button[type="submit"]') : null;
    this.label = this.button ? this.button.querySelector(".btn-text") : null;
    this.status = this.form ? this.form.querySelector("#dashboard-form-status") : null;
    this.state = "idle";
    this.sendingTimer = null;
    this.sentTimer = null;
  }

  init()
  {
    if (!this.form || !this.button || !this.label) return;
    this.refreshLabels();
    this.form.addEventListener("submit", (event) => {
      event.preventDefault();
      this.handleSubmit();
    });
  }

  handleSubmit()
  {
    if (this.state === "sending") return;
    window.clearTimeout(this.sendingTimer);
    window.clearTimeout(this.sentTimer);
    this.state = "sending";
    this.button.classList.add("is-sending");
    this.button.setAttribute("aria-busy", "true");
    this.refreshLabels();

    this.sendingTimer = window.setTimeout(() => {
      this.state = "sent";
      this.button.classList.remove("is-sending");
      this.button.classList.add("is-sent");
      this.button.removeAttribute("aria-busy");
      this.refreshLabels();

      this.sentTimer = window.setTimeout(() => {
        this.state = "idle";
        this.button.classList.remove("is-sent");
        this.refreshLabels();
        this.form.reset();
      }, 2000);
    }, 1500);
  }

  refreshLabels()
  {
    if (!this.label) return;
    const labelKey = this.state === "sending" ? "sendingLabel" : this.state === "sent" ? "sentLabel" : "sendLabel";
    this.label.textContent = this.locale.text(labelKey);
    if (!this.status) return;
    if (this.state === "sent") {
      this.status.textContent = this.locale.text("statusSent");
      this.status.classList.add("is-visible");
      this.status.classList.add("is-success");
    } else {
      this.status.textContent = "";
      this.status.classList.remove("is-visible");
      this.status.classList.remove("is-success");
    }
  }
}

class DashboardRevealAnimator
{
  constructor(root)
  {
    this.root = root;
    this.elements = root ? Array.from(root.querySelectorAll(".animated-on-scroll")) : [];
  }

  init()
  {
    if (!this.elements.length) return;

    if (!("IntersectionObserver" in window) || (window.matchMedia && window.matchMedia("(prefers-reduced-motion: reduce)").matches)) {
      this.elements.forEach((element) => element.classList.add("is-visible"));
      return;
    }

    const observer = new IntersectionObserver(
      (entries, currentObserver) => {
        entries.forEach((entry) => {
          if (!entry.isIntersecting) return;
          entry.target.classList.add("is-visible");
          currentObserver.unobserve(entry.target);
        });
      },
      { threshold: 0.08 }
    );
    this.elements.forEach((element) => observer.observe(element));
  }
}

class DashboardController
{
  constructor()
  {
    this.root = document.querySelector(".ez-dashboard");
    this.locale = new DashboardLocale();
    this.performanceMeter = null;
    this.musicPlayer = null;
    this.messageForm = null;
    this.revealAnimator = null;
    this.ready = false;
  }

  init()
  {
    if (!this.root || this.ready) return;
    this.performanceMeter = new DashboardPerformanceMeter(
      this.root.querySelector("#dashboard-performance-meter"),
      this.locale
    );
    this.musicPlayer = new DashboardMusicPlayer(
      this.root.querySelector(".music-player"),
      this.locale
    );
    this.messageForm = new DashboardQuickMessageForm(
      this.root.querySelector(".form-widget"),
      this.locale
    );
    this.revealAnimator = new DashboardRevealAnimator(this.root);

    this.performanceMeter.init();
    this.musicPlayer.init();
    this.messageForm.init();
    this.revealAnimator.init();
    this.bindLanguageEvents();
    this.ready = true;
  }

  bindLanguageEvents()
  {
    document.addEventListener("eaz:languagechange", (event) => {
      const nextLang = event?.detail?.lang;
      this.locale.setLanguage(
        nextLang === "en" ? "en" : nextLang === "id" ? "id" : this.locale.detectLanguage()
      );
      this.performanceMeter.updateAriaLabel();
      this.musicPlayer.updateButton();
      this.messageForm.refreshLabels();
    });
  }
}

function initDashboardPage()
{
  if (window.dashboardController) return;
  const controller = new DashboardController();
  window.dashboardController = controller;
  controller.init();
}

if (document.readyState === "loading") {
  document.addEventListener("DOMContentLoaded", initDashboardPage);
} else {
  initDashboardPage();
}
