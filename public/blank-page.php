<?php
require_once __DIR__ . '/../app/Core/core.php';
?>
<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <?php
        include __DIR__ . '/config/html-config.php';
        include __DIR__ . '/config/meta-config.php';
        include __DIR__ . '/config/asset-config.php';
    ?>
</head>
<body class="bg-gray-50 text-gray-800">

    <!-- Header / Navbar dengan Mega Menu -->
    <?php
        include __DIR__ . '/layout/header.php';
    ?>

    <!-- Main Container Kosong -->
    <main class="container mx-auto p-6 md:p-10">
        <!--
            Konten utama halaman Anda akan ditempatkan di sini.
            Area ini sengaja dikosongkan untuk menjadi template.
        -->
    </main>

    <!-- Footer -->
<?php
include __DIR__ . '/layout/footer.php';
include __DIR__ . '/config/js-config.php';
?>
</body>
</html>
