const THEME_DARK = "dark";
const SKIN_BY_THEME = { light: "oxide", dark: "oxide-dark" };
const CONTENT_CSS_BY_THEME = { light: "default", dark: "dark" };
const BODY_STYLE_BY_THEME = {
  light: "background-color: #ffffff; color: #111827;",
  dark: "background-color: #222f3e; color: #f8fafc;",
};

class TinyMceTheme {
  static currentTheme() {
    return document.documentElement.getAttribute("data-theme") === THEME_DARK
      ? THEME_DARK
      : "light";
  }

  static skin(theme) {
    return SKIN_BY_THEME[theme] || SKIN_BY_THEME.light;
  }

  static contentCss(theme) {
    return CONTENT_CSS_BY_THEME[theme] || CONTENT_CSS_BY_THEME.light;
  }

  static contentStyle(theme, baseContentStyle = "") {
    const bodyStyle = BODY_STYLE_BY_THEME[theme] || BODY_STYLE_BY_THEME.light;
    return `${baseContentStyle} body { ${bodyStyle} }`.trim();
  }

  static buildOptions(theme, options = {}) {
    return {
      ...options,
      skin: TinyMceTheme.skin(theme),
      content_css: TinyMceTheme.contentCss(theme),
      content_style: TinyMceTheme.contentStyle(theme, options.content_style),
    };
  }
}

class ThemeAwareTinyMce {
  constructor({ selector, options = {} }) {
    this.selector = selector;
    this.options = options;
    this.theme = TinyMceTheme.currentTheme();
    this.handleThemeChange = this.handleThemeChange.bind(this);
  }

  init() {
    if (typeof tinymce === "undefined") {
      console.error(
        "TinyMCE is not loaded. Make sure the script tag for tinymce.min.js is included in the PHP file."
      );
      return this;
    }

    this.theme = TinyMceTheme.currentTheme();
    tinymce.init(
      TinyMceTheme.buildOptions(this.theme, {
        ...this.options,
        selector: this.selector,
      })
    );
    document.addEventListener("eaz:themechange", this.handleThemeChange);
    return this;
  }

  async handleThemeChange() {
    const nextTheme = TinyMceTheme.currentTheme();
    if (nextTheme === this.theme || typeof tinymce === "undefined") return;

    this.theme = nextTheme;
    const editors = tinymce.get();
    const snapshots = editors.map((editor) => ({
      id: editor.id,
      content: editor.getContent(),
    }));

    await Promise.all(editors.map((editor) => editor.remove()));

    const originalSetup = this.options.setup;
    tinymce.init(
      TinyMceTheme.buildOptions(this.theme, {
        ...this.options,
        selector: this.selector,
        setup: (editor) => {
          if (typeof originalSetup === "function") originalSetup(editor);
          editor.on("init", () => {
            const snapshot = snapshots.find((item) => item.id === editor.id);
            if (snapshot) editor.setContent(snapshot.content);
          });
        },
      })
    );
  }
}

export { TinyMceTheme, ThemeAwareTinyMce };
