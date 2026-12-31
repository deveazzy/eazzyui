/*
 * @author    [EazZy Studio]
 * @copyright Copyright (c) [2025] [EazZy Studio]
 * @license   https://opensource.org/licenses/MIT MIT License
 */

import PNotify from "/assets/vendor/pnotify/PNotify.js";

PNotify.defaults.delay = 2000;
PNotify.defaults.closerHover = false;
PNotify.defaults.stack = {
  dir1: "up",
  dir2: "left",
  firstpos1: 25,
  firstpos2: 25,
  push: "top",
};

const LOGIN_TEXT = {
  id: {
    validation: {
      emailRequired: "Email tidak boleh kosong.",
      emailInvalid: "Format email tidak valid.",
      passwordRequired: "Password tidak boleh kosong.",
      passwordMin: "Password minimal 6 karakter.",
    },
    notify: {
      successTitle: "Login Berhasil!",
      successText: "Anda berhasil masuk.",
      errorTitle: "Login Gagal",
      errorText: "Mohon periksa kembali Email dan Password Anda.",
    },
    toggle: {
      show: "Tampilkan sandi",
      hide: "Sembunyikan sandi",
    },
  },
  en: {
    validation: {
      emailRequired: "Email cannot be empty.",
      emailInvalid: "Invalid email format.",
      passwordRequired: "Password cannot be empty.",
      passwordMin: "Password must be at least 6 characters.",
    },
    notify: {
      successTitle: "Login Successful!",
      successText: "You have successfully logged in.",
      errorTitle: "Login Failed",
      errorText: "Please check your Email and Password again.",
    },
    toggle: {
      show: "Show password",
      hide: "Hide password",
    },
  },
};

const EMAIL_PATTERN = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
const MIN_PASSWORD_LENGTH = 6;

class LoginLocale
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

  pack()
  {
    return LOGIN_TEXT[this.lang] || LOGIN_TEXT.id;
  }

  validation(key)
  {
    const pack = this.pack().validation || {};
    return Object.prototype.hasOwnProperty.call(pack, key)
      ? pack[key]
      : LOGIN_TEXT.id.validation[key] || key;
  }

  notify(key)
  {
    const pack = this.pack().notify || {};
    return Object.prototype.hasOwnProperty.call(pack, key)
      ? pack[key]
      : LOGIN_TEXT.id.notify[key] || key;
  }

  toggle(key)
  {
    const pack = this.pack().toggle || {};
    return Object.prototype.hasOwnProperty.call(pack, key)
      ? pack[key]
      : LOGIN_TEXT.id.toggle[key] || key;
  }
}

class LoginValidation
{
  static ICON_CHECK = `<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-check text-green-500"><path d="M20 6 9 17l-5-5"/></svg>`;
  static ICON_X = `<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-x text-red-500"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>`;

  constructor(locale, elements)
  {
    this.locale = locale;
    this.emailInput = elements.emailInput;
    this.passwordInput = elements.passwordInput;
    this.emailFeedback = elements.emailFeedback;
    this.passwordFeedback = elements.passwordFeedback;
    this.emailIcon = elements.emailIcon;
    this.passwordIcon = elements.passwordIcon;
    this.states = {
      email: { messageKey: null, hasMessage: false },
      password: { messageKey: null, hasMessage: false },
    };
  }

  resetVisual(inputElement, feedbackElement, iconElement)
  {
    inputElement.classList.remove(
      "border-red-500",
      "border-green-500",
      "ez-lg-valid",
      "ez-lg-invalid"
    );
    inputElement.removeAttribute("aria-invalid");
    feedbackElement.textContent = "";
    feedbackElement.classList.remove(
      "text-red-600",
      "text-green-600",
      "ez-lg-feedback--valid",
      "ez-lg-feedback--invalid"
    );
    if (iconElement) {
      iconElement.innerHTML = "";
    }
  }

  setVisual(inputElement, feedbackElement, iconElement, isValid, messageKey, showMessage)
  {
    this.resetVisual(inputElement, feedbackElement, iconElement);

    const message = messageKey && showMessage ? this.locale.validation(messageKey) : "";
    feedbackElement.textContent = message;

    if (isValid) {
      inputElement.classList.add("border-green-500", "ez-lg-valid");
      inputElement.setAttribute("aria-invalid", "false");
      if (message) {
        feedbackElement.classList.add("text-green-600", "ez-lg-feedback--valid");
      }
      if (iconElement) {
        iconElement.innerHTML = LoginValidation.ICON_CHECK;
      }
    } else {
      inputElement.classList.add("border-red-500", "ez-lg-invalid");
      inputElement.setAttribute("aria-invalid", "true");
      if (message) {
        feedbackElement.classList.add("text-red-600", "ez-lg-feedback--invalid");
      }
      if (iconElement) {
        iconElement.innerHTML = LoginValidation.ICON_X;
      }
    }
  }

  validateEmail(emailValue, showFeedback = true)
  {
    let messageKey = null;
    let isValid = true;

    if (emailValue === "") {
      messageKey = "emailRequired";
      isValid = false;
    } else if (!EMAIL_PATTERN.test(emailValue)) {
      messageKey = "emailInvalid";
      isValid = false;
    }

    if (showFeedback || emailValue === "") {
      const showMessage = showFeedback || emailValue === "";
      this.setVisual(
        this.emailInput,
        this.emailFeedback,
        this.emailIcon,
        isValid,
        messageKey,
        showMessage
      );
      this.states.email = { messageKey, hasMessage: Boolean(showMessage && messageKey) };
    } else {
      this.resetVisual(this.emailInput, this.emailFeedback, this.emailIcon);
      this.states.email = { messageKey: null, hasMessage: false };
    }

    return isValid;
  }

  validatePassword(passwordValue, showFeedback = true)
  {
    let messageKey = null;
    let isValid = true;

    if (passwordValue === "") {
      messageKey = "passwordRequired";
      isValid = false;
    } else if (passwordValue.length < MIN_PASSWORD_LENGTH) {
      messageKey = "passwordMin";
      isValid = false;
    }

    if (showFeedback || passwordValue === "") {
      const showMessage = showFeedback || passwordValue === "";
      this.setVisual(
        this.passwordInput,
        this.passwordFeedback,
        this.passwordIcon,
        isValid,
        messageKey,
        showMessage
      );
      this.states.password = { messageKey, hasMessage: Boolean(showMessage && messageKey) };
    } else {
      this.resetVisual(this.passwordInput, this.passwordFeedback, this.passwordIcon);
      this.states.password = { messageKey: null, hasMessage: false };
    }

    return isValid;
  }

  handleEmailInput(emailValue)
  {
    this.resetVisual(this.emailInput, this.emailFeedback, this.emailIcon);
    this.states.email = { messageKey: null, hasMessage: false };

    if (emailValue === "") return;

    const isValid = EMAIL_PATTERN.test(emailValue);
    this.emailInput.classList.add(isValid ? "border-green-500" : "border-red-500");
    this.emailInput.classList.add(isValid ? "ez-lg-valid" : "ez-lg-invalid");
    this.emailInput.setAttribute("aria-invalid", isValid ? "false" : "true");
    this.emailIcon.innerHTML = isValid
      ? LoginValidation.ICON_CHECK
      : LoginValidation.ICON_X;
  }

  handlePasswordInput(passwordValue)
  {
    this.resetVisual(this.passwordInput, this.passwordFeedback, this.passwordIcon);
    this.states.password = { messageKey: null, hasMessage: false };

    if (passwordValue.length >= MIN_PASSWORD_LENGTH) {
      this.passwordInput.setAttribute("aria-invalid", "false");
      this.passwordIcon.innerHTML = LoginValidation.ICON_CHECK;
    } else if (passwordValue.length > 0) {
      this.passwordInput.setAttribute("aria-invalid", "true");
      this.passwordIcon.innerHTML = LoginValidation.ICON_X;
    }
  }

  refreshMessages()
  {
    const fields = [
      {
        state: this.states.email,
        feedback: this.emailFeedback,
        feedbackClass: "ez-lg-feedback--invalid",
      },
      {
        state: this.states.password,
        feedback: this.passwordFeedback,
        feedbackClass: "ez-lg-feedback--invalid",
      },
    ];

    fields.forEach(({ state, feedback, feedbackClass }) => {
      if (!feedback) return;
      if (state.messageKey && state.hasMessage) {
        feedback.textContent = this.locale.validation(state.messageKey);
        feedback.classList.remove("ez-lg-feedback--valid", "text-green-600");
        feedback.classList.add(feedbackClass, "text-red-600");
      }
    });
  }
}

class LoginController
{
  static REDIRECT_DELAY = 1500;

  constructor()
  {
    this.root = document.querySelector(".ez-login");
    this.form = document.getElementById("login-form");
    this.emailInput = document.getElementById("email");
    this.passwordInput = document.getElementById("password");
    this.passwordToggleButton = document.getElementById("password-toggle-btn");
    this.emailFeedback = document.getElementById("emailFeedback");
    this.passwordFeedback = document.getElementById("passwordFeedback");
    this.emailIcon = document.getElementById("emailIcon");
    this.passwordIcon = document.getElementById("passwordIcon");
    this.locale = new LoginLocale();
    this.validation = null;
    this.passwordVisible = false;
    this.ready = false;
  }

  init()
  {
    if (!this.form || this.ready) return;

    if (window.lucide && typeof window.lucide.createIcons === "function") {
      window.lucide.createIcons();
    }

    this.validation = new LoginValidation(this.locale, {
      emailInput: this.emailInput,
      passwordInput: this.passwordInput,
      emailFeedback: this.emailFeedback,
      passwordFeedback: this.passwordFeedback,
      emailIcon: this.emailIcon,
      passwordIcon: this.passwordIcon,
    });

    this.bindValidationEvents();
    this.bindPasswordToggle();
    this.bindSubmitEvent();
    this.bindLanguageEvents();
    this.updateToggleAccessibility();

    this.ready = true;
  }

  bindValidationEvents()
  {
    this.emailInput.addEventListener("blur", () => {
      this.validation.validateEmail(this.emailInput.value.trim());
    });

    this.passwordInput.addEventListener("blur", () => {
      this.validation.validatePassword(this.passwordInput.value.trim());
    });

    this.emailInput.addEventListener("input", () => {
      this.validation.handleEmailInput(this.emailInput.value.trim());
    });

    this.passwordInput.addEventListener("input", () => {
      this.validation.handlePasswordInput(this.passwordInput.value.trim());
    });
  }

  updateToggleAccessibility()
  {
    if (!this.passwordToggleButton) return;
    this.passwordToggleButton.setAttribute(
      "aria-label",
      this.locale.toggle(this.passwordVisible ? "hide" : "show")
    );
    this.passwordToggleButton.setAttribute(
      "aria-pressed",
      this.passwordVisible ? "true" : "false"
    );
  }

  bindPasswordToggle()
  {
    if (!this.passwordToggleButton) return;

    this.passwordToggleButton.addEventListener("click", () => {
      this.passwordVisible = !this.passwordVisible;
      this.passwordInput.setAttribute(
        "type",
        this.passwordVisible ? "text" : "password"
      );
      this.passwordToggleButton.innerHTML = this.passwordVisible
        ? `<i data-lucide="eye-off" class="w-5 h-5"></i>`
        : `<i data-lucide="eye" class="w-5 h-5"></i>`;

      if (window.lucide && typeof window.lucide.createIcons === "function") {
        window.lucide.createIcons();
      }
      this.updateToggleAccessibility();
    });
  }

  bindSubmitEvent()
  {
    this.form.addEventListener("submit", (event) => {
      event.preventDefault();

      const isEmailValid = this.validation.validateEmail(
        this.emailInput.value.trim(),
        true
      );
      const isPasswordValid = this.validation.validatePassword(
        this.passwordInput.value.trim(),
        true
      );

      if (isEmailValid && isPasswordValid) {
        PNotify.success({
          title: this.locale.notify("successTitle"),
          text: this.locale.notify("successText"),
        });

        setTimeout(() => {
          window.location.href = "/dashboard";
        }, LoginController.REDIRECT_DELAY);
      } else {
        PNotify.error({
          title: this.locale.notify("errorTitle"),
          text: this.locale.notify("errorText"),
        });
      }
    });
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
      this.validation.refreshMessages();
      this.updateToggleAccessibility();
    });
  }
}

function initLoginPage()
{
  if (window.loginController) return;
  const controller = new LoginController();
  window.loginController = controller;
  controller.init();
}

if (document.readyState === "loading") {
  document.addEventListener("DOMContentLoaded", initLoginPage);
} else {
  initLoginPage();
}
