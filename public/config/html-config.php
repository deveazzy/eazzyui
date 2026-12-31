<!-- <script id="Cookiebot" src="https://consent.cookiebot.com/uc.js" data-cbid="4d1053f1-388b-41c7-9368-aa83c50895d4" data-blockingmode="auto" type="text/javascript"></script>

<script async src="https://www.googletagmanager.com/gtag/js?id=G-TMR8YJRKW8"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('consent', 'default', {
    'ad_storage': 'denied',
    'analytics_storage': 'denied',
    'ad_user_data': 'denied',
    'ad_personalization': 'denied',
    'functionality_storage': 'denied',
    'personalization_storage': 'denied',
    'security_storage': 'granted',
    'wait_for_update': 500
  });

  gtag('config', 'G-TMR8YJRKW8', {
    'linker': {
      'domains': ['eaz-zy.site', 'ui.eaz-zy.site', 'apps.eaz-zy.site']
    }
  });
</script> -->

<!-- <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-6543484813821741" crossorigin="anonymous"></script> -->
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>EazZy UI</title>

<link rel="icon" type="image/svg+xml" href="/assets/images/logo.svg">
<link rel="icon" type="image/png" sizes="32x32" href="/assets/images/favicon-32x32.png">
<link rel="icon" type="image/png" sizes="16x16" href="/assets/images/favicon-16x16.png">
<link rel="apple-touch-icon" sizes="180x180" href="/assets/images/apple-touch-icon-180x180.png">
<meta name="theme-color" content="#ffffff">
<script>
  (function () {
    var root = document.documentElement;
    var theme = "light";
    var lang = "id";
    try {
      var queryLang = new URLSearchParams(window.location.search).get("lang");
      var storedTheme = window.localStorage.getItem("eaz-theme");
      var storedLang = window.localStorage.getItem("eaz-lang");
      if (storedTheme === "dark" || storedTheme === "light") {
        theme = storedTheme;
      } else if (window.matchMedia && window.matchMedia("(prefers-color-scheme: dark)").matches) {
        theme = "dark";
      }
      if (queryLang === "en" || queryLang === "id") {
        lang = queryLang;
      } else if (storedLang === "en" || storedLang === "id") {
        lang = storedLang;
      }
    } catch (error) {}
    root.setAttribute("data-theme", theme);
    root.classList.toggle("dark", theme === "dark");
    root.setAttribute("lang", lang);
    var themeMeta = document.querySelector('meta[name="theme-color"]');
    if (themeMeta) themeMeta.setAttribute("content", theme === "dark" ? "#020617" : "#ffffff");
  })();
</script>