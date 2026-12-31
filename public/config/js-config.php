<script type="module" src="/js/global.js"></script>
<?php $header_js_version = filemtime($_SERVER['DOCUMENT_ROOT'] . '/js/header.js'); ?>
<script type="module" src="/js/header.js?v=<?= $header_js_version ?>"></script>
<?php
    // Logika untuk memuat JavaScript spesifik untuk sidebar.
    if (isset($layout) && $layout === 'sidebar-left' && !in_array($page, $pages_without_sidebar)) {
        $sidebar_js_version = filemtime($_SERVER['DOCUMENT_ROOT'] . '/js/advanced-js/sidebar-left.js');
        echo "<script type='module' src='/js/advanced-js/sidebar-left.js?v={$sidebar_js_version}' defer></script>";
    }
    // Logika untuk memuat sponsors.js hanya pada halaman yang membutuhkan.
    if (in_array($page, $pages_requiring_sponsors_js)) {
        $sponsors_js_version = filemtime($_SERVER['DOCUMENT_ROOT'] . '/js/sponsors.js');
        echo "<script type='module' src='/js/sponsors.js?v={$sponsors_js_version}' defer></script>";
    }
    // Secara dinamis mencari file .js yang namanya sama dengan $page.
    if (isset($js_to_load_path) && file_exists($_SERVER['DOCUMENT_ROOT'] . $js_to_load_path)) {
        $js_version = filemtime($_SERVER['DOCUMENT_ROOT'] . $js_to_load_path);
        echo "<script type='module' src='{$js_to_load_path}?v={$js_version}' defer></script>";
    }
?>
