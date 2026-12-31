<?php
// Set header untuk memberitahu browser/crawler bahwa ini adalah XML
header('Content-Type: application/xml');

// Mulai output XML
echo '<?xml version="1.0" encoding="UTF-8"?>' . PHP_EOL;
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . PHP_EOL;

// Array halaman yang akan dimasukkan ke sitemap
// Dalam implementasi nyata, data ini bisa diambil dari database,
// atau daftar file yang discan otomatis.
$pages = [
    
    // ===========================================================================================================================================
    // Proyek Utama
    ['loc' => 'https://eaz-zy.site/', 'lastmod' => date('Y-m-d'), 'changefreq' => 'weekly', 'priority' => '1.0'],

    
    // ===========================================================================================================================================
    // UI/UX Project (ui.eaz-zy.site)
    ['loc' => 'https://ui.eaz-zy.site/', 'lastmod' => date('Y-m-d'), 'changefreq' => 'weekly', 'priority' => '1.0'],
    ['loc' => 'https://ui.eaz-zy.site/about', 'lastmod' => date('Y-m-d'), 'changefreq' => 'monthly', 'priority' => '0.8'],
    ['loc' => 'https://ui.eaz-zy.site/atoms', 'lastmod' => date('Y-m-d'), 'changefreq' => 'weekly', 'priority' => '0.9'],
    ['loc' => 'https://ui.eaz-zy.site/typography', 'lastmod' => date('Y-m-d'), 'changefreq' => 'monthly', 'priority' => '0.7'],
    ['loc' => 'https://ui.eaz-zy.site/buttons', 'lastmod' => date('Y-m-d'), 'changefreq' => 'monthly', 'priority' => '0.7'],
    ['loc' => 'https://ui.eaz-zy.site/grid', 'lastmod' => date('Y-m-d'), 'changefreq' => 'monthly', 'priority' => '0.7'],
    ['loc' => 'https://ui.eaz-zy.site/modal-form', 'lastmod' => date('Y-m-d'), 'changefreq' => 'monthly', 'priority' => '0.8'],
    ['loc' => 'https://ui.eaz-zy.site/tabs', 'lastmod' => date('Y-m-d'), 'changefreq' => 'monthly', 'priority' => '0.7'],
    ['loc' => 'https://ui.eaz-zy.site/icons', 'lastmod' => date('Y-m-d'), 'changefreq' => 'monthly', 'priority' => '0.8'],
    ['loc' => 'https://ui.eaz-zy.site/alerts-and-notifications', 'lastmod' => date('Y-m-d'), 'changefreq' => 'monthly', 'priority' => '0.8'],
    ['loc' => 'https://ui.eaz-zy.site/flatpickr', 'lastmod' => date('Y-m-d'), 'changefreq' => 'monthly', 'priority' => '0.7'],
    ['loc' => 'https://ui.eaz-zy.site/splide', 'lastmod' => date('Y-m-d'), 'changefreq' => 'monthly', 'priority' => '0.7'],
    ['loc' => 'https://ui.eaz-zy.site/tabulator', 'lastmod' => date('Y-m-d'), 'changefreq' => 'monthly', 'priority' => '0.8'],
    ['loc' => 'https://ui.eaz-zy.site/apexcharts', 'lastmod' => date('Y-m-d'), 'changefreq' => 'monthly', 'priority' => '0.8'],
    ['loc' => 'https://ui.eaz-zy.site/tailwind-css', 'lastmod' => date('Y-m-d'), 'changefreq' => 'monthly', 'priority' => '0.6'],
    ['loc' => 'https://ui.eaz-zy.site/animate-style', 'lastmod' => date('Y-m-d'), 'changefreq' => 'monthly', 'priority' => '0.6'],
    ['loc' => 'https://ui.eaz-zy.site/nprogress', 'lastmod' => date('Y-m-d'), 'changefreq' => 'monthly', 'priority' => '0.6'],
    ['loc' => 'https://ui.eaz-zy.site/xlsx', 'lastmod' => date('Y-m-d'), 'changefreq' => 'monthly', 'priority' => '0.7'],
    ['loc' => 'https://ui.eaz-zy.site/luxon', 'lastmod' => date('Y-m-d'), 'changefreq' => 'monthly', 'priority' => '0.7'],
    ['loc' => 'https://ui.eaz-zy.site/jspdf', 'lastmod' => date('Y-m-d'), 'changefreq' => 'monthly', 'priority' => '0.7'],
    ['loc' => 'https://ui.eaz-zy.site/tom-select', 'lastmod' => date('Y-m-d'), 'changefreq' => 'monthly', 'priority' => '0.8'],
    ['loc' => 'https://ui.eaz-zy.site/dashboard/sidebar-left', 'lastmod' => date('Y-m-d'), 'changefreq' => 'monthly', 'priority' => '0.9'],
    ['loc' => 'https://ui.eaz-zy.site/qr-code-styling', 'lastmod' => date('Y-m-d'), 'changefreq' => 'monthly', 'priority' => '0.7'],
    ['loc' => 'https://ui.eaz-zy.site/form-wizard', 'lastmod' => date('Y-m-d'), 'changefreq' => 'monthly', 'priority' => '0.8'],
    ['loc' => 'https://ui.eaz-zy.site/tinymce', 'lastmod' => date('Y-m-d'), 'changefreq' => 'monthly', 'priority' => '0.8'],
    ['loc' => 'https://ui.eaz-zy.site/accordions', 'lastmod' => date('Y-m-d'), 'changefreq' => 'monthly', 'priority' => '0.7'],
    ['loc' => 'https://ui.eaz-zy.site/pickr', 'lastmod' => date('Y-m-d'), 'changefreq' => 'monthly', 'priority' => '0.7'],
    ['loc' => 'https://ui.eaz-zy.site/masonry', 'lastmod' => date('Y-m-d'), 'changefreq' => 'monthly', 'priority' => '0.7'],
    ['loc' => 'https://ui.eaz-zy.site/imagesloaded', 'lastmod' => date('Y-m-d'), 'changefreq' => 'monthly', 'priority' => '0.7'],
    ['loc' => 'https://ui.eaz-zy.site/data-management', 'lastmod' => date('Y-m-d'), 'changefreq' => 'weekly', 'priority' => '0.8'],
    ['loc' => 'https://ui.eaz-zy.site/login', 'lastmod' => date('Y-m-d'), 'changefreq' => 'monthly', 'priority' => '0.7'],
    ['loc' => 'https://ui.eaz-zy.site/timeline', 'lastmod' => date('Y-m-d'), 'changefreq' => 'monthly', 'priority' => '0.7'],
    ['loc' => 'https://ui.eaz-zy.site/gallery', 'lastmod' => date('Y-m-d'), 'changefreq' => 'monthly', 'priority' => '0.7'],
    ['loc' => 'https://ui.eaz-zy.site/hero-sections', 'lastmod' => date('Y-m-d'), 'changefreq' => 'monthly', 'priority' => '0.7'],
    ['loc' => 'https://ui.eaz-zy.site/sponsors', 'lastmod' => date('Y-m-d'), 'changefreq' => 'daily', 'priority' => '0.7'],
    ['loc' => 'https://ui.eaz-zy.site/profile/sidebar-left', 'lastmod' => date('Y-m-d'), 'changefreq' => 'monthly', 'priority' => '0.7'],
    
    
    // ===========================================================================================================================================
    // error page posisi paling bawah
    ['loc' => 'https://ui.eaz-zy.site/401', 'lastmod' => date('Y-m-d'), 'changefreq' => 'yearly', 'priority' => '0.5'],
    ['loc' => 'https://ui.eaz-zy.site/403', 'lastmod' => date('Y-m-d'), 'changefreq' => 'yearly', 'priority' => '0.5'],
    ['loc' => 'https://ui.eaz-zy.site/404', 'lastmod' => date('Y-m-d'), 'changefreq' => 'yearly', 'priority' => '0.5'],
    ['loc' => 'https://ui.eaz-zy.site/500', 'lastmod' => date('Y-m-d'), 'changefreq' => 'yearly', 'priority' => '0.5'],
    ['loc' => 'https://ui.eaz-zy.site/503', 'lastmod' => date('Y-m-d'), 'changefreq' => 'yearly', 'priority' => '0.5'],
];

// Loop melalui setiap halaman dan tambahkan ke XML
foreach ($pages as $page) {
    echo '  <url>' . PHP_EOL;
    echo '    <loc>' . htmlspecialchars($page['loc']) . '</loc>' . PHP_EOL;
    echo '    <lastmod>' . htmlspecialchars($page['lastmod']) . '</lastmod>' . PHP_EOL;
    echo '    <changefreq>' . htmlspecialchars($page['changefreq']) . '</changefreq>' . PHP_EOL;
    echo '    <priority>' . htmlspecialchars($page['priority']) . '</priority>' . PHP_EOL;
    echo '  </url>' . PHP_EOL;
}

// Tutup tag urlset
echo '</urlset>' . PHP_EOL;
?>
