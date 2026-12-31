<!-- Sidebar Kiri (Desktop Only) -->
<!-- Default: md:w-20 (collapsed) | Expanded: md:w-64 -->
<aside id="sidebar-left-desktop" class="fixed inset-y-0 left-0 z-40 bg-white shadow-lg transform -translate-x-full md:translate-x-0 transition-all duration-300 ease-in-out md:flex md:flex-col md:shadow-none md:border-r md:border-gray-200 md:w-20 hidden">
    <!-- Header Sidebar (Avatar, Nama, Info Online) -->
    <div class="p-4 border-b border-gray-200 flex items-center justify-between sidebar-header">
        <div class="flex items-center space-x-3 overflow-hidden">
            <div class="relative shrink-0">
                <img src="/assets/images/logo-40.png" srcset="/assets/images/logo-40.png 1x, /assets/images/logo-80.png 2x" width="40" height="40" alt="EazZy Studio Logo" class="w-10 h-10 rounded-full object-cover">
                <span class="absolute bottom-0 right-0 block h-2.5 w-2.5 rounded-full bg-green-500 ring-1 ring-white"></span>
            </div>
            <div class="sidebar-text whitespace-nowrap">
                <h3 class="font-semibold text-gray-800">EazZy Studio</h3>
                <p class="text-xs text-gray-500">Online</p>
            </div>
        </div>
        <!-- Tombol Tutup Sidebar (Hanya terlihat di mobile saat sidebar dibuka oleh tombol mobile utama) -->
        <button id="sidebar-close-btn" type="button" aria-label="Tutup sidebar" class="md:hidden p-1 rounded-full hover:bg-gray-100 text-gray-600 shrink-0">
            <i data-lucide="x" class="w-5 h-5"></i>
        </button>
    </div>

    <!-- Navigasi Sidebar Desktop. Akan diisi oleh JavaScript. -->
    <nav id="desktop-sidebar-nav" class="flex-1 p-2 space-y-1 overflow-y-auto">
        <!-- Menu sidebar desktop akan dirender di sini oleh js/sidebar-left-specific.js -->
    </nav>

    <!-- Tombol Toggle Sidebar Desktop -->
    <div class="mt-auto p-4 border-t border-gray-200">
        <button id="desktop-sidebar-toggle-btn" type="button" aria-label="Buka atau ciutkan sidebar" aria-pressed="false" class="w-full flex items-center justify-center p-2 rounded-lg bg-blue-900 text-white hover:bg-blue-800 transition-colors duration-300 shadow-md">
            <i data-lucide="chevron-left" class="w-5 h-5 transition-transform duration-300"></i>
        </button>
    </div>
</aside>

<!-- Floating Action Button (FAB) Menu Mobile Only -->
<div id="mobile-fab-menu" class="fixed bottom-6 z-50 hidden md:hidden">
    <!-- Ini akan berisi item-item menu level 1, atau level 2, atau level 3 -->
    <div id="mobile-menu-items-container" class="mobile-menu-items-container absolute bottom-0">
        <!-- Item menu akan di-generate di sini oleh JavaScript -->
    </div>

    <!-- Tombol Utama FAB (Windows Icon) -->
    <button id="mobile-fab-toggle-btn" type="button" aria-label="Buka menu navigasi" aria-expanded="false" class="relative w-20 h-20 rounded-full bg-blue-600 text-white flex items-center justify-center shadow-lg transition-all duration-300 ease-in-out shrink-0">
        <i data-lucide="app-window" class="w-10 h-10"></i> 
    </button>
</div>

<!-- Avatar Tetap di Pojok Kanan Bawah (Mobile Only) -->
<div id="mobile-avatar-fixed" class="fixed bottom-6 right-6 z-50 hidden md:hidden transition-all duration-300 opacity-100 translate-x-0">
    <div class="relative">
        <img src="/assets/images/logo-56.png" srcset="/assets/images/logo-56.png 1x, /assets/images/logo-112.png 2x" width="56" height="56" alt="EazZy Studio Logo" class="w-14 h-14 rounded-full object-cover shadow-md">
        <span class="absolute bottom-0 right-0 block h-3 w-3 rounded-full bg-green-500 ring-1 ring-white"></span>
    </div>
</div>

<!-- Overlay untuk Mobile FAB Menu -->
<div id="mobile-fab-overlay" class="fixed inset-0 bg-black bg-opacity-50 z-40 hidden md:hidden"></div>