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

const FORM_WIZARD_TEXT = {
  id: {
    validation: {
      required: "Bidang ini wajib diisi.",
      selectRequired: "Pilihan ini wajib diisi.",
      agreeRequired: "Anda harus menyetujui ini.",
      invalidEmail: "Format email tidak valid.",
    },
    notify: {
      stepTitle: "Langkah Belum Selesai",
      stepText: "Mohon selesaikan langkah sebelumnya terlebih dahulu.",
      validationTitle: "Validasi Gagal",
      validationText: "Mohon lengkapi semua bidang wajib di tab ini.",
      successTitle: "Formulir Selesai!",
      successText: "Semua data telah berhasil dikumpulkan dan divalidasi.",
    },
    summary: {
      yes: "Ya",
      no: "Tidak",
      langId: "Bahasa Indonesia",
      langEn: "English",
    },
  },
  en: {
    validation: {
      required: "This field is required.",
      selectRequired: "This option is required.",
      agreeRequired: "You must agree to this.",
      invalidEmail: "Invalid email format.",
    },
    notify: {
      stepTitle: "Step Not Completed",
      stepText: "Please complete the previous step first.",
      validationTitle: "Validation Failed",
      validationText: "Please complete all required fields in this tab.",
      successTitle: "Form Completed!",
      successText: "All data has been successfully collected and validated.",
    },
    summary: {
      yes: "Yes",
      no: "No",
      langId: "Indonesian",
      langEn: "English",
    },
  },
};

class FormWizardLocale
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
    return FORM_WIZARD_TEXT[this.lang] || FORM_WIZARD_TEXT.id;
  }

  validation(key)
  {
    const pack = this.pack().validation || {};
    return Object.prototype.hasOwnProperty.call(pack, key)
      ? pack[key]
      : FORM_WIZARD_TEXT.id.validation[key] || key;
  }

  notify(key)
  {
    const pack = this.pack().notify || {};
    return Object.prototype.hasOwnProperty.call(pack, key)
      ? pack[key]
      : FORM_WIZARD_TEXT.id.notify[key] || key;
  }

  summary(key)
  {
    const pack = this.pack().summary || {};
    return Object.prototype.hasOwnProperty.call(pack, key)
      ? pack[key]
      : FORM_WIZARD_TEXT.id.summary[key] || key;
  }
}

class FormWizardValidation
{
  constructor(formWizard, locale)
  {
    this.formWizard = formWizard;
    this.locale = locale;
    this.errors = new Map();
  }

  feedbackFor(inputElement)
  {
    if (inputElement.id) {
      const byRoot = this.formWizard.querySelector(
        `[data-validation-feedback="${inputElement.id}"]`
      );
      if (byRoot) return byRoot;
    }
    const next = inputElement.nextElementSibling;
    if (next && next.dataset && next.dataset.validationFeedback) return next;
    return null;
  }

  resetValidationState(inputElement)
  {
    inputElement.classList.remove("ez-fw-invalid", "border-red-500");
    this.errors.delete(inputElement);
    const feedbackElement = this.feedbackFor(inputElement);
    if (feedbackElement) {
      feedbackElement.textContent = "";
      feedbackElement.classList.add("hidden");
    }
  }

  setValidationState(inputElement, code)
  {
    inputElement.classList.add("ez-fw-invalid");
    this.errors.set(inputElement, code);
    const feedbackElement = this.feedbackFor(inputElement);
    if (feedbackElement) {
      feedbackElement.textContent = this.locale.validation(code);
      feedbackElement.classList.remove("hidden");
    }
  }

  refreshMessages()
  {
    this.errors.forEach((code, inputElement) => {
      const feedbackElement = this.feedbackFor(inputElement);
      if (feedbackElement) {
        feedbackElement.textContent = this.locale.validation(code);
      }
    });
  }

  validateFields(container)
  {
    let isValid = true;
    const requiredInputs = container.querySelectorAll("[required]");

    requiredInputs.forEach((input) => {
      this.resetValidationState(input);

      if (input.type === "checkbox") {
        if (!input.checked) {
          this.setValidationState(input, "agreeRequired");
          isValid = false;
        }
      } else if (input.tagName === "SELECT") {
        if (input.value === "" || input.value === "Pilih Bahasa") {
          this.setValidationState(input, "selectRequired");
          isValid = false;
        }
      } else if (input.value.trim() === "") {
        this.setValidationState(input, "required");
        isValid = false;
      } else if (
        input.type === "email" &&
        !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(input.value.trim())
      ) {
        this.setValidationState(input, "invalidEmail");
        isValid = false;
      }
    });

    return isValid;
  }
}

class FormWizardSummary
{
  constructor(formWizard, locale)
  {
    this.formWizard = formWizard;
    this.locale = locale;
    this.items = Array.from(formWizard.querySelectorAll(".accordion-item"));
    this.hasPopulated = false;
  }

  collectFormData()
  {
    const formData = {};
    this.items.forEach((item) => {
      const inputs = item.querySelectorAll("input, select, textarea");
      inputs.forEach((input) => {
        if (input.type === "checkbox") {
          formData[input.name] = input.checked;
        } else if (input.name) {
          formData[input.name] = input.value.trim();
        }
      });
    });
    return formData;
  }

  setSummaryText(id, value)
  {
    const element = document.getElementById(id);
    if (element) element.textContent = value;
  }

  populateSummary()
  {
    const data = this.collectFormData();
    this.setSummaryText(
      "summary-nama-lengkap",
      `${data["nama-depan"] || ""} ${data["nama-belakang"] || ""}`
    );
    this.setSummaryText("summary-email", data["email"] || "");
    this.setSummaryText("summary-alamat", data["alamat-jalan"] || "");
    this.setSummaryText("summary-kota", data["kota"] || "");
    this.setSummaryText(
      "summary-bahasa",
      data["bahasa-preferensi"] === "id"
        ? this.locale.summary("langId")
        : data["bahasa-preferensi"] === "en"
        ? this.locale.summary("langEn")
        : ""
    );
    this.setSummaryText(
      "summary-email-notif",
      data["email_notifications"] ? this.locale.summary("yes") : this.locale.summary("no")
    );
    this.setSummaryText(
      "summary-sms-notif",
      data["sms_notifications"] ? this.locale.summary("yes") : this.locale.summary("no")
    );
    this.hasPopulated = true;
  }

  refresh()
  {
    if (this.hasPopulated) this.populateSummary();
  }
}

class FormWizardNavigation
{
  constructor(formWizard, validation, summary)
  {
    this.formWizard = formWizard;
    this.validation = validation;
    this.summary = summary;
    this.items = Array.from(formWizard.querySelectorAll(".accordion-item"));
    this.currentStep = 1;
  }

  getItem(step)
  {
    return this.formWizard.querySelector(`.accordion-item[data-step="${step}"]`);
  }

  getCurrentItem()
  {
    return this.getItem(this.currentStep);
  }

  getTabNav(item)
  {
    return item ? item.querySelector("nav[data-tab-group]") : null;
  }

  getTabButtons(item)
  {
    const nav = this.getTabNav(item);
    return nav ? Array.from(nav.querySelectorAll(".tab-button")) : [];
  }

  getActiveTabButton(item)
  {
    return item ? item.querySelector(".tab-button.active") : null;
  }

  getActiveTabPanel(item)
  {
    return item ? item.querySelector(".tab-panel.active") : null;
  }

  setStep(step)
  {
    this.currentStep = step;
    this.updateWizardUI();
  }

  activateTab(accordionItem, tabIndexToActivate)
  {
    const tabNav = this.getTabNav(accordionItem);
    if (!tabNav) return;

    const tabButtons = tabNav.querySelectorAll(".tab-button");
    const targetButton = tabButtons[tabIndexToActivate];
    if (!targetButton) return;

    tabButtons.forEach((btn) => btn.classList.remove("active"));
    accordionItem
      .querySelectorAll(".tab-panel")
      .forEach((panel) => panel.classList.remove("active"));

    targetButton.classList.add("active");
    const targetPanel = accordionItem.querySelector(targetButton.dataset.tabTarget);
    if (targetPanel) {
      targetPanel.classList.add("active");
    }
    if (targetButton.dataset.tabTarget === "#step3-tab1") {
      this.summary.populateSummary();
    }
    this.updateWizardUI();
  }

  updateWizardUI()
  {
    this.items.forEach((item) => {
      const header = item.querySelector(".accordion-header");
      const content = item.querySelector(".accordion-content");
      const chevronIcon = header.querySelector(".ez-fw-chevron, .lucide-chevron-down");
      const stepNumber = parseInt(item.dataset.step, 10);
      const prevButton = item.querySelector(".btn-previous");
      const nextSummaryButton = item.querySelector(".btn-next-summary");
      const submitFinalButton = item.querySelector(".btn-submit-final");
      const generalNextButton = item.querySelector(".btn-next");

      if (stepNumber === this.currentStep) {
        header.setAttribute("aria-expanded", "true");
        content.classList.remove("hidden");
        chevronIcon?.classList.remove("rotate-0");
        chevronIcon?.classList.add("rotate-180");
        item.classList.add("active");

        const currentTabNav = this.getTabNav(item);
        if (currentTabNav) {
          const tabButtons = Array.from(currentTabNav.querySelectorAll(".tab-button"));
          const tabPanels = item.querySelectorAll(".tab-panel");

          let activeTabButton = currentTabNav.querySelector(".tab-button.active");
          if (!activeTabButton) {
            activeTabButton = tabButtons[0];
            activeTabButton.classList.add("active");
            const targetPanel = item.querySelector(activeTabButton.dataset.tabTarget);
            if (targetPanel) targetPanel.classList.add("active");
          }

          tabButtons.forEach((btn) => {
            btn.classList.remove(
              "text-blue-700",
              "bg-blue-50",
              "text-gray-600",
              "hover:bg-gray-100",
              "hover:text-gray-900"
            );
            btn.querySelector("i")?.classList.remove(
              "text-blue-700",
              "text-gray-400",
              "group-hover:text-gray-500"
            );

            if (btn === activeTabButton) {
              btn.classList.add("active");
            } else {
              btn.classList.remove("active");
            }
          });

          tabPanels.forEach((panel) => {
            const isTarget = `#${panel.id}` === activeTabButton.dataset.tabTarget;
            panel.classList.toggle("active", isTarget);
          });

          const activeTabIndex = tabButtons.indexOf(activeTabButton);

          if (prevButton) {
            prevButton.classList.add("inline-flex");
            if (this.currentStep === 1 && activeTabIndex === 0) {
              prevButton.setAttribute("disabled", "true");
              prevButton.disabled = true;
              prevButton.classList.add("opacity-50", "cursor-not-allowed");
            } else {
              prevButton.removeAttribute("disabled");
              prevButton.disabled = false;
              prevButton.classList.remove("opacity-50", "cursor-not-allowed");
            }
          }

          if (stepNumber === this.items.length) {
            const isActiveTabPersetujuan =
              activeTabButton.dataset.tabTarget === "#step3-tab2";
            const isActiveTabRingkasan =
              activeTabButton.dataset.tabTarget === "#step3-tab1";

            if (generalNextButton) {
              generalNextButton.classList.add("hidden");
              generalNextButton.classList.remove("inline-flex");
            }

            if (nextSummaryButton && submitFinalButton) {
              if (isActiveTabPersetujuan) {
                nextSummaryButton.classList.add("hidden");
                nextSummaryButton.classList.remove("inline-flex");

                submitFinalButton.classList.remove("hidden");
                submitFinalButton.classList.add("inline-flex");
                submitFinalButton.removeAttribute("disabled");

                const agreeTermsCheckbox = document.getElementById("agree-terms");
                if (agreeTermsCheckbox) {
                  submitFinalButton.disabled = !agreeTermsCheckbox.checked;
                  if (submitFinalButton.disabled) {
                    submitFinalButton.classList.add("opacity-50", "cursor-not-allowed");
                  } else {
                    submitFinalButton.classList.remove("opacity-50", "cursor-not-allowed");
                  }
                } else {
                  submitFinalButton.disabled = true;
                  submitFinalButton.classList.add("opacity-50", "cursor-not-allowed");
                }
              } else if (isActiveTabRingkasan) {
                nextSummaryButton.classList.remove("hidden");
                nextSummaryButton.classList.add("inline-flex");

                submitFinalButton.classList.add("hidden");
                submitFinalButton.classList.remove("inline-flex");

                nextSummaryButton.disabled = false;
                nextSummaryButton.classList.remove("opacity-50", "cursor-not-allowed");
              }
            }
          } else {
            if (generalNextButton) {
              generalNextButton.classList.remove("hidden");
              generalNextButton.classList.add("inline-flex");
              generalNextButton.disabled = false;
              generalNextButton.classList.remove("opacity-50", "cursor-not-allowed");
            }
            if (nextSummaryButton) {
              nextSummaryButton.classList.add("hidden");
              nextSummaryButton.classList.remove("inline-flex");
            }
            if (submitFinalButton) {
              submitFinalButton.classList.add("hidden");
              submitFinalButton.classList.remove("inline-flex");
            }
          }
        }
      } else {
        header.setAttribute("aria-expanded", "false");
        content.classList.add("hidden");
        chevronIcon?.classList.remove("rotate-180");
        chevronIcon?.classList.add("rotate-0");
        item.classList.remove("active");
      }
    });
  }
}

class FormWizardController
{
  constructor()
  {
    this.root = document.querySelector(".ez-form-wizard");
    this.formWizard = document.getElementById("formWizard");
    this.locale = new FormWizardLocale();
    this.validation = null;
    this.summary = null;
    this.navigation = null;
    this.ready = false;
  }

  init()
  {
    if (!this.formWizard || this.ready) return;

    if (window.lucide && typeof window.lucide.createIcons === "function") {
      window.lucide.createIcons();
    }

    this.validation = new FormWizardValidation(this.formWizard, this.locale);
    this.summary = new FormWizardSummary(this.formWizard, this.locale);
    this.navigation = new FormWizardNavigation(
      this.formWizard,
      this.validation,
      this.summary
    );

    this.bindHeaderEvents();
    this.bindTabEvents();
    this.bindActionEvents();
    this.bindAgreeTermsEvent();
    this.bindLanguageEvents();

    this.navigation.updateWizardUI();
    this.ready = true;
  }

  notifyError(titleKey, textKey)
  {
    PNotify.error({
      title: this.locale.notify(titleKey),
      text: this.locale.notify(textKey),
    });
  }

  bindHeaderEvents()
  {
    this.navigation.items.forEach((item) => {
      const header = item.querySelector(".accordion-header");
      if (!header) return;
      header.addEventListener("click", () => {
        const clickedStep = parseInt(item.dataset.step, 10);
        if (clickedStep <= this.navigation.currentStep) {
          this.navigation.setStep(clickedStep);
        } else {
          this.notifyError("stepTitle", "stepText");
        }
      });
    });
  }

  bindTabEvents()
  {
    this.navigation.items.forEach((accordionItem) => {
      const tabNav = this.navigation.getTabNav(accordionItem);
      if (!tabNav) return;

      const tabButtons = tabNav.querySelectorAll(".tab-button");
      tabButtons.forEach((button, index) => {
        button.addEventListener("click", () => {
          const currentActiveTabPanel =
            this.navigation.getActiveTabPanel(accordionItem);
          const activeTabIndex = Array.from(tabButtons).indexOf(
            this.navigation.getActiveTabButton(accordionItem)
          );

          const isForwardMove = index > activeTabIndex;
          const isTargetSummaryTab = button.dataset.tabTarget === "#step3-tab1";
          const isCurrentSummaryTab =
            currentActiveTabPanel && currentActiveTabPanel.id === "step3-tab1";

          if (
            isForwardMove &&
            !isTargetSummaryTab &&
            !isCurrentSummaryTab &&
            currentActiveTabPanel &&
            !this.validation.validateFields(currentActiveTabPanel)
          ) {
            this.notifyError("validationTitle", "validationText");
            return;
          }
          this.navigation.activateTab(accordionItem, index);
        });
      });
    });
  }

  bindActionEvents()
  {
    this.formWizard.addEventListener("click", (event) => {
      const target = event.target.closest("button");
      if (!target) return;

      const currentAccordionItem = this.navigation.getCurrentItem();
      if (!currentAccordionItem) return;

      const tabButtons = this.navigation.getTabButtons(currentAccordionItem);
      const activeTabButton = this.navigation.getActiveTabButton(currentAccordionItem);
      const activeTabIndex = tabButtons.indexOf(activeTabButton);
      const currentActiveTabPanel =
        this.navigation.getActiveTabPanel(currentAccordionItem);

      const isNextButton = target.classList.contains("btn-next");
      const isNextSummaryButton = target.classList.contains("btn-next-summary");
      const isPreviousButton = target.classList.contains("btn-previous");
      const isSubmitButton = target.classList.contains("btn-submit-final");

      if (isNextButton || isNextSummaryButton) {
        if (
          currentActiveTabPanel.id !== "step3-tab1" &&
          !this.validation.validateFields(currentActiveTabPanel)
        ) {
          this.notifyError("validationTitle", "validationText");
          return;
        }

        if (activeTabIndex < tabButtons.length - 1) {
          this.navigation.activateTab(currentAccordionItem, activeTabIndex + 1);
        } else if (this.navigation.currentStep < this.navigation.items.length) {
          this.navigation.setStep(this.navigation.currentStep + 1);
          const newAccordionItem = this.navigation.getCurrentItem();
          this.navigation.activateTab(newAccordionItem, 0);
        }
      } else if (isPreviousButton) {
        if (activeTabIndex > 0) {
          this.navigation.activateTab(currentAccordionItem, activeTabIndex - 1);
        } else if (this.navigation.currentStep > 1) {
          this.navigation.setStep(this.navigation.currentStep - 1);
          const prevAccordionItem = this.navigation.getCurrentItem();
          const prevTabButtons = this.navigation.getTabButtons(prevAccordionItem);
          this.navigation.activateTab(prevAccordionItem, prevTabButtons.length - 1);
        }
      } else if (isSubmitButton) {
        if (!this.validation.validateFields(currentActiveTabPanel)) {
          this.notifyError("validationTitle", "validationText");
          return;
        }

        this.summary.populateSummary();
        PNotify.success({
          title: this.locale.notify("successTitle"),
          text: this.locale.notify("successText"),
        });
        const finalData = this.summary.collectFormData();
        console.log("Data Formulir Lengkap:", finalData);

        setTimeout(() => {
          this.resetWizard();
        }, 1000);
      }
    });
  }

  resetWizard()
  {
    this.navigation.setStep(1);
    this.navigation.items.forEach((item) => {
      const inputs = item.querySelectorAll("input, select, textarea");
      inputs.forEach((input) => {
        if (input.type === "checkbox" || input.type === "radio") {
          input.checked = false;
        } else if (input.tagName === "SELECT") {
          input.value = "";
        } else {
          input.value = "";
        }
        this.validation.resetValidationState(input);
      });
    });

    const firstAccordionItem = this.navigation.getItem(1);
    if (firstAccordionItem) {
      this.navigation.activateTab(firstAccordionItem, 0);
    }
  }

  bindAgreeTermsEvent()
  {
    const agreeTermsCheckbox = document.getElementById("agree-terms");
    if (!agreeTermsCheckbox) return;
    agreeTermsCheckbox.addEventListener("change", () => {
      const currentAccordionItem = this.navigation.getCurrentItem();
      if (!currentAccordionItem) return;
      const submitButton = currentAccordionItem.querySelector(".btn-submit-final");
      if (submitButton) {
        submitButton.disabled = !agreeTermsCheckbox.checked;
        if (submitButton.disabled) {
          submitButton.classList.add("opacity-50", "cursor-not-allowed");
        } else {
          submitButton.classList.remove("opacity-50", "cursor-not-allowed");
        }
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
      this.summary.refresh();
    });
  }
}

function initFormWizardPage()
{
  if (window.formWizardController) return;
  const controller = new FormWizardController();
  window.formWizardController = controller;
  controller.init();
}

if (document.readyState === "loading") {
  document.addEventListener("DOMContentLoaded", initFormWizardPage);
} else {
  initFormWizardPage();
}
