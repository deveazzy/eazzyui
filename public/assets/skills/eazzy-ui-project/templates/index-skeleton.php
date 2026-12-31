<?php
declare(strict_types=1);
// Kerangka <head>/<body> proyek baru berbasis EazZy UI.
// Salin aset dasar lewat scripts/pull-assets.sh sebelum memakai file ini.
$page = $page ?? 'starter';
$pageTitle = $pageTitle ?? 'Judul Halaman';
$pageDescription = $pageDescription ?? 'Deskripsi halaman.';
?>
<!DOCTYPE html>
<html lang="id" class="scroll-smooth" data-theme="light">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($pageTitle, ENT_QUOTES | ENT_HTML5, 'UTF-8') ?> — EazZy UI</title>
  <meta name="description" content="<?= htmlspecialchars($pageDescription, ENT_QUOTES | ENT_HTML5, 'UTF-8') ?>">
  <meta name="author" content="EazZy Studio">

  <link rel="icon" type="image/svg+xml" href="/assets/images/logo.svg">
  <link rel="icon" type="image/png" sizes="32x32" href="/assets/images/favicon-32x32.png">
  <link rel="icon" type="image/png" sizes="16x16" href="/assets/images/favicon-16x16.png">
  <link rel="apple-touch-icon" sizes="180x180" href="/assets/images/apple-touch-icon-180x180.png">
  <meta name="theme-color" content="#ffffff">

  <!-- Anti-FOUC: tema & bahasa sebelum paint -->
  <script>
  (function () {
    var root = document.documentElement, theme = "light", lang = "id";
    try {
      var q = new URLSearchParams(location.search).get("lang");
      var st = localStorage.getItem("eaz-theme"), sl = localStorage.getItem("eaz-lang");
      if (st === "dark" || st === "light") theme = st;
      else if (matchMedia && matchMedia("(prefers-color-scheme: dark)").matches) theme = "dark";
      if (q === "en" || q === "id") lang = q;
      else if (sl === "en" || sl === "id") lang = sl;
    } catch (e) {}
    root.setAttribute("data-theme", theme);
    root.classList.toggle("dark", theme === "dark");
    root.setAttribute("lang", lang);
    var m = document.querySelector('meta[name="theme-color"]');
    if (m) m.setAttribute("content", theme === "dark" ? "#020617" : "#ffffff");
  })();
  </script>

  <!-- Aset dasar EazZy UI (urutan wajib) -->
  <link rel="preload" href="/assets/fonts/inter-latin-wght-normal.woff2" as="font" type="font/woff2" crossorigin>
  <link rel="stylesheet" href="/css/fonts.css?v=20261230">
  <link rel="stylesheet" href="/css/style.css?v=20261226">
  <link rel="stylesheet" href="/css/ui-<?= htmlspecialchars($page, ENT_QUOTES, 'UTF-8') ?>.css?v=20261231-1">
  <link rel="stylesheet" href="/css/ui-header.css?v=20261230-2">
  <link rel="stylesheet" href="/css/ui-theme.css?v=20261230-13">

  <!-- NProgress inline CSS (dari situs induk) -->
  <style>
    #nprogress{pointer-events:none}#nprogress .bar{background:#29d;position:fixed;z-index:1031;top:0;left:0;width:100%;height:2px}#nprogress .peg{display:block;position:absolute;right:0;width:100px;height:100%;box-shadow:0 0 10px #29d,0 0 5px #29d;opacity:1;transform:rotate(3deg) translate(0,-4px)}#nprogress .spinner{display:block;position:fixed;z-index:1031;top:15px;right:15px}#nprogress .spinner-icon{width:18px;height:18px;box-sizing:border-box;border:solid 2px transparent;border-top-color:#29d;border-left-color:#29d;border-radius:50%;animation:nprogress-spinner 400ms linear infinite}
  </style>
  <script src="/assets/vendor/nprogress/nprogress.js" defer></script>
  <script src="/assets/vendor/lucide/umd/lucide.min.js" defer></script>
  <script>
    document.addEventListener("DOMContentLoaded", function () {
      if (window.lucide && window.lucide.createIcons) window.lucide.createIcons();
    });
  </script>
</head>
<body class="text-gray-800 flex flex-col min-h-dynamic-screen bg-slate-50">
  <?php include __DIR__ . '/layout/header.php'; ?>

  <?php include __DIR__ . '/pages/content/basic-page/' . $page . '.php'; ?>

  <?php include __DIR__ . '/layout/footer.php'; ?>

  <script type="module" src="/js/global.js"></script>
  <script type="module" src="/js/header.js"></script>
  <script type="module" src="/js/basic-js/<?= htmlspecialchars($page, ENT_QUOTES, 'UTF-8') ?>.js" defer></script>
</body>
</html>
