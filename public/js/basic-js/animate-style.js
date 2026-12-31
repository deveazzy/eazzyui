/*
 * @author    [EazZy Studio]
 * @copyright Copyright (c) [2025] [EazZy Studio]
 * @license   https://opensource.org/licenses/MIT MIT License
 */

const ANIMATE_STYLE_TEXT = {
  id: {
    copyLabel: "Salin",
    copied: "Tersalin!",
    copyFailed: "Gagal",
    copyCodeAria: "Salin kode",
    codeCopied: "Kode disalin ke clipboard.",
    copyError: "Gagal menyalin kode.",
    tocAria: "Daftar isi Animate CSS",
    demoTarget: "Animate Me!",
    demoReady: "Demo siap: pilih tombol animasi untuk memutar efek pada elemen.",
    demoPlaying: "Memutar animasi {name} ({details}).",
    demoDone: "Animasi {name} selesai.",
    demoReset: "Demo diatur ulang ke pengaturan awal.",
    modifierSummary: "Modifier: {details}.",
    speedNormal: "normal",
    speedFast: "cepat",
    speedSlow: "lambat",
    repeatOnce: "1 kali",
    repeatTwice: "2 kali",
    repeatThrice: "3 kali",
    delayNone: "tanpa delay",
    delayOne: "delay 1 detik",
    delayTwo: "delay 2 detik",
  },
  en: {
    copyLabel: "Copy",
    copied: "Copied!",
    copyFailed: "Failed",
    copyCodeAria: "Copy code",
    codeCopied: "Code copied to clipboard.",
    copyError: "Failed to copy code.",
    tocAria: "Animate CSS table of contents",
    demoTarget: "Animate Me!",
    demoReady: "Demo ready: choose an animation button to play an effect on the element.",
    demoPlaying: "Playing {name} ({details}).",
    demoDone: "{name} animation finished.",
    demoReset: "Demo reset to its initial settings.",
    modifierSummary: "Modifiers: {details}.",
    speedNormal: "normal",
    speedFast: "fast",
    speedSlow: "slow",
    repeatOnce: "1 time",
    repeatTwice: "2 times",
    repeatThrice: "3 times",
    delayNone: "no delay",
    delayOne: "1-second delay",
    delayTwo: "2-second delay",
  },
};

const ANIMATE_DEFAULT_STATE = {
  animation: "bounce",
  speed: "normal",
  repeat: "1",
  delay: "0",
  status: "ready",
};

const ANIMATE_DURATIONS = {
  normal: 1000,
  fast: 500,
  slow: 3000,
};

class AnimateLocale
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
    const pack = ANIMATE_STYLE_TEXT[this.lang] || ANIMATE_STYLE_TEXT.id;
    if (Object.prototype.hasOwnProperty.call(pack, key)) return pack[key];
    return ANIMATE_STYLE_TEXT.id[key] || key;
  }

  format(key, params = {})
  {
    return String(this.text(key)).replace(/\{(\w+)\}/g, (match, name) => {
      return Object.prototype.hasOwnProperty.call(params, name) ? String(params[name]) : match;
    });
  }
}

class AnimateToast
{
  constructor(element, locale)
  {
    this.element = element;
    this.locale = locale;
    this.timer = null;
    this.currentKey = "codeCopied";
    this.currentParams = {};
  }

  init()
  {
    if (!this.element) return;
    this.refresh();
  }

  show(key, params = {}, duration = 2200)
  {
    if (!this.element) return;
    this.currentKey = key;
    this.currentParams = params;
    this.refresh();
    this.element.classList.add("is-visible");
    window.clearTimeout(this.timer);
    this.timer = window.setTimeout(() => {
      this.element.classList.remove("is-visible");
    }, duration);
  }

  refresh()
  {
    if (!this.element) return;
    this.element.textContent = this.locale.format(this.currentKey, this.currentParams);
  }
}

class AnimateClipboard
{
  static async write(text)
  {
    if (navigator.clipboard && window.isSecureContext) {
      try {
        await navigator.clipboard.writeText(text);
        return;
      } catch (error) {
        // fallback ke execCommand bila izin clipboard ditolak
      }
    }

    const helper = document.createElement("textarea");
    helper.value = text;
    helper.setAttribute("readonly", "");
    helper.style.position = "fixed";
    helper.style.opacity = "0";
    document.body.appendChild(helper);
    helper.select();
    try {
      const copied = document.execCommand("copy");
      if (!copied) throw new Error("Copy command failed");
    } finally {
      document.body.removeChild(helper);
    }
  }
}

class AnimateTocSpy
{
  constructor()
  {
    this.links = [];
    this.sectionMap = new Map();
  }

  init()
  {
    this.links = Array.from(document.querySelectorAll(".ez-an-toc-link")).filter((link) => {
      const href = link.getAttribute("href");
      return href && href.startsWith("#");
    });

    this.links.forEach((link) => {
      const section = document.querySelector(link.getAttribute("href"));
      if (section) this.sectionMap.set(section, link);
      link.addEventListener("click", () => this.setActiveLink(link));
    });

    if (!this.sectionMap.size) return this;

    if ("IntersectionObserver" in window) {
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
        { rootMargin: "-20% 0px -65% 0px", threshold: [0, 0.2, 0.5] }
      );
      this.sectionMap.forEach((link, section) => observer.observe(section));
    }

    return this;
  }

  setActiveLink(activeLink)
  {
    this.links.forEach((link) => link.classList.toggle("is-active", link === activeLink));
  }
}

class AnimateStyleController
{
  constructor()
  {
    this.root = document.querySelector(".ez-animate");
    this.locale = new AnimateLocale();
    this.toast = null;
    this.tocSpy = null;
    this.copyButtons = [];
    this.playButtons = [];
    this.activeClasses = [];
    this.activeEndHandler = null;
    this.activeTimer = null;
    this.ready = false;
    this.state = { ...ANIMATE_DEFAULT_STATE };
  }

  init()
  {
    if (!this.root) return;

    this.toast = new AnimateToast(this.el("animate-copy-notification"), this.locale);
    this.toast.init();
    this.tocSpy = new AnimateTocSpy();
    this.tocSpy.init();
    this.copyButtons = Array.from(document.querySelectorAll(".ez-an-copy-btn"));
    this.playButtons = Array.from(document.querySelectorAll(".ez-an-play-btn"));

    this.readInitialControls();
    this.bindGlobalEvents();
    this.bindCopyButtons();
    this.bindDemoControls();
    this.updateDynamicLabels();
    this.refreshCopyButtonLabels();
    this.renderDemo();
    this.ready = true;
  }

  el(id)
  {
    return document.getElementById(id);
  }

  readInitialControls()
  {
    this.readControlsState();
  }

  readControlsState()
  {
    const speed = this.el("animate-speed");
    if (speed && Object.prototype.hasOwnProperty.call(ANIMATE_DURATIONS, speed.value)) {
      this.state.speed = speed.value;
    }

    const repeat = this.el("animate-repeat");
    if (repeat && ["1", "2", "3"].includes(repeat.value)) {
      this.state.repeat = repeat.value;
    }

    const delay = this.el("animate-delay");
    if (delay && ["0", "1", "2"].includes(delay.value)) {
      this.state.delay = delay.value;
    }
  }

  syncControlsFromState()
  {
    const speed = this.el("animate-speed");
    if (speed) speed.value = this.state.speed;
    const repeat = this.el("animate-repeat");
    if (repeat) repeat.value = this.state.repeat;
    const delay = this.el("animate-delay");
    if (delay) delay.value = this.state.delay;
  }

  bindGlobalEvents()
  {
    document.addEventListener("eaz:languagechange", (event) => {
      const nextLang = event?.detail?.lang;
      this.locale.setLanguage(
        nextLang === "en" ? "en" : nextLang === "id" ? "id" : this.locale.detectLanguage()
      );
      this.updateDynamicLabels();
      this.refreshCopyButtonLabels();
      if (this.toast) this.toast.refresh();
      this.renderDemo();
    });
  }

  updateDynamicLabels()
  {
    const toc = document.querySelector(".ez-an-toc");
    if (toc) toc.setAttribute("aria-label", this.locale.text("tocAria"));
  }

  refreshCopyButtonLabels()
  {
    this.copyButtons.forEach((button) => {
      button.classList.remove("is-copied");
      const label = button.querySelector("[data-copy-label]");
      if (label) label.textContent = this.locale.text("copyLabel");
      button.setAttribute("aria-label", this.locale.text("copyCodeAria"));
    });
  }

  bindCopyButtons()
  {
    this.copyButtons.forEach((button) => {
      button.addEventListener("click", async () => {
        const targetId = button.getAttribute("data-copy-target");
        const target = targetId ? document.getElementById(targetId) : null;
        const label = button.querySelector("[data-copy-label]");
        const text = target ? target.textContent : "";
        if (!text) return;

        try {
          await AnimateClipboard.write(text);
          button.classList.add("is-copied");
          if (label) label.textContent = this.locale.text("copied");
          this.toast.show("codeCopied");
        } catch (error) {
          if (label) label.textContent = this.locale.text("copyFailed");
          this.toast.show("copyError");
        }

        window.clearTimeout(button._resetTimer);
        button._resetTimer = window.setTimeout(() => {
          button.classList.remove("is-copied");
          if (label) label.textContent = this.locale.text("copyLabel");
        }, 1800);
      });
    });
  }

  bindDemoControls()
  {
    this.playButtons.forEach((button) => {
      button.addEventListener("click", () => {
        const animation = button.getAttribute("data-animation") || "bounce";
        this.play(animation);
      });
    });

    ["animate-speed", "animate-repeat", "animate-delay"].forEach((id) => {
      const control = this.el(id);
      if (!control) return;
      control.addEventListener("change", () => {
        if (this.state.status === "playing") this.stopPlayback();
        if (this.state.status === "playing") this.state.status = "ready";
        this.readControlsState();
        this.renderDemo();
      });
    });

    const reset = this.el("animate-reset-btn");
    if (reset) {
      reset.addEventListener("click", () => this.resetDemo());
    }
  }

  buildModifierClasses()
  {
    const classes = [];

    if (this.state.speed === "fast") classes.push("animate__faster");
    if (this.state.speed === "slow") classes.push("animate__slower");
    if (this.state.repeat === "2") classes.push("animate__repeat-2");
    if (this.state.repeat === "3") classes.push("animate__repeat-3");
    if (this.state.delay === "1") classes.push("animate__delay-1s");
    if (this.state.delay === "2") classes.push("animate__delay-2s");

    return classes;
  }

  buildPlaybackClasses()
  {
    return [
      "animate__animated",
      `animate__${this.state.animation}`,
      ...this.buildModifierClasses(),
    ];
  }

  buildSnippet()
  {
    const classes = this.buildPlaybackClasses().join(" ");
    return `<div class="${classes}">${this.locale.text("demoTarget")}</div>`;
  }

  modifierSummary()
  {
    const speedKey = this.state.speed === "fast"
      ? "speedFast"
      : this.state.speed === "slow" ? "speedSlow" : "speedNormal";
    const repeatKey = this.state.repeat === "3"
      ? "repeatThrice"
      : this.state.repeat === "2" ? "repeatTwice" : "repeatOnce";
    const delayKey = this.state.delay === "2"
      ? "delayTwo"
      : this.state.delay === "1" ? "delayOne" : "delayNone";

    return [
      this.locale.text(speedKey),
      this.locale.text(repeatKey),
      this.locale.text(delayKey),
    ].join(", ");
  }

  renderStatus()
  {
    const status = this.el("animate-status");
    if (!status) return;

    let message = "";
    if (this.state.status === "playing") {
      message = this.locale.format("demoPlaying", {
        name: this.state.animation,
        details: this.modifierSummary(),
      });
    } else if (this.state.status === "done") {
      message = this.locale.format("demoDone", { name: this.state.animation });
    } else if (this.state.status === "reset") {
      message = this.locale.text("demoReset");
    } else {
      message = this.locale.text("demoReady");
    }

    status.textContent = message;
    status.classList.toggle("is-playing", this.state.status === "playing");
    status.classList.toggle("is-done", this.state.status === "done");
  }

  updateActiveButton()
  {
    this.playButtons.forEach((button) => {
      const active = button.getAttribute("data-animation") === this.state.animation;
      button.classList.toggle("is-active", active);
      button.setAttribute("aria-pressed", active ? "true" : "false");
    });
  }

  renderDemo()
  {
    const code = this.el("animate-live-code");
    if (code) code.textContent = this.buildSnippet();

    const summary = this.el("animate-modifier-summary");
    if (summary) {
      summary.textContent = this.locale.format("modifierSummary", {
        details: this.modifierSummary(),
      });
    }

    this.updateActiveButton();
    this.renderStatus();
  }

  stopPlayback()
  {
    const element = this.el("animatedElement");
    if (element) {
      if (this.activeEndHandler) {
        element.removeEventListener("animationend", this.activeEndHandler);
      }
      if (this.activeClasses.length) {
        element.classList.remove(...this.activeClasses);
      }
    }

    window.clearTimeout(this.activeTimer);
    this.activeEndHandler = null;
    this.activeTimer = null;
    this.activeClasses = [];
    this.state.playing = false;
  }

  play(animation)
  {
    const element = this.el("animatedElement");
    if (!element) return;

    this.stopPlayback();
    this.state.animation = animation;
    this.state.status = "playing";

    const classes = this.buildPlaybackClasses();
    this.activeClasses = classes;
    void element.offsetWidth;
    element.classList.add(...classes);
    this.renderDemo();

    const finish = () => {
      if (this.state.status !== "playing") return;
      this.stopPlayback();
      this.state.status = "done";
      this.renderDemo();
    };

    this.activeEndHandler = (event) => {
      if (event.target !== element) return;
      finish();
    };
    element.addEventListener("animationend", this.activeEndHandler);

    const duration = (ANIMATE_DURATIONS[this.state.speed] || 1000) * Number(this.state.repeat || 1);
    const delay = Number(this.state.delay || 0) * 1000;
    this.activeTimer = window.setTimeout(finish, duration + delay + 400);
  }

  resetDemo()
  {
    this.stopPlayback();
    this.state = { ...ANIMATE_DEFAULT_STATE, status: "reset" };
    this.syncControlsFromState();
    this.renderDemo();
  }
}

if (document.readyState === "loading") {
  document.addEventListener("DOMContentLoaded", () => {
    const controller = new AnimateStyleController();
    window.animateStyleController = controller;
    controller.init();
  });
} else {
  const controller = new AnimateStyleController();
  window.animateStyleController = controller;
  controller.init();
}
