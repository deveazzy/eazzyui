<?php

declare(strict_types=1);

final class SiteHeader
{
    public function render(): string
    {
        return <<<HTML
<header class="ez-header" id="site-header">
    <div class="ez-header__inner">
        {$this->renderBrand()}
        <div class="ez-header__right">
            <nav id="desktop-nav-container" class="ez-header__nav" aria-label="Navigasi utama" data-i18n-aria-label="header.navLabel"></nav>
            <div class="ez-header__actions">
                {$this->renderThemeToggle()}
                {$this->renderLanguageSwitch()}
                {$this->renderMenuButton()}
            </div>
        </div>
    </div>
    {$this->renderMegaMenu()}
    {$this->renderMobileMenu()}
</header>
<div id="header-sentinel"></div>
HTML;
    }

    private function renderBrand(): string
    {
        return <<<'HTML'
<a class="ez-header__brand" href="/" aria-label="EazZy UI — Beranda" data-i18n-aria-label="header.brandAria">
    <img src="/assets/images/logo.svg" alt="" width="36" height="36" class="ez-header__logo">
    <span class="ez-header__brand-text">EazZy UI</span>
</a>
HTML;
    }

    private function renderThemeToggle(): string
    {
        return <<<'HTML'
<button id="theme-toggle" type="button" class="ez-header__icon-btn" aria-label="Aktifkan mode gelap" title="Aktifkan mode gelap">
    <i data-lucide="moon" class="ez-header__icon ez-theme-icon ez-theme-icon--moon" aria-hidden="true"></i>
    <i data-lucide="sun" class="ez-header__icon ez-theme-icon ez-theme-icon--sun" aria-hidden="true"></i>
</button>
HTML;
    }

    private function renderLanguageSwitch(): string
    {
        return <<<'HTML'
<div class="ez-header__lang" role="group" aria-label="Pilih bahasa" data-i18n-aria-label="header.languageLabel">
    <i data-lucide="languages" class="ez-header__lang-icon" aria-hidden="true"></i>
    <button type="button" class="ez-header__lang-btn" data-lang="id" lang="id" aria-pressed="true" aria-label="Bahasa Indonesia" title="Bahasa Indonesia" data-i18n-aria-label="header.languageId" data-i18n-title="header.languageId">ID</button>
    <button type="button" class="ez-header__lang-btn" data-lang="en" lang="en" aria-pressed="false" aria-label="English" title="English" data-i18n-aria-label="header.languageEn" data-i18n-title="header.languageEn">EN</button>
</div>
HTML;
    }

    private function renderMenuButton(): string
    {
        return <<<'HTML'
<button id="menu-btn" type="button" class="ez-header__icon-btn ez-header__menu-btn" aria-label="Buka menu navigasi" aria-expanded="false" aria-controls="mobile-menu">
    <span class="sr-only" data-i18n="header.menuLabel">Menu</span>
    <i data-lucide="menu" class="ez-header__icon ez-icon-menu" aria-hidden="true"></i>
    <i data-lucide="x" class="ez-header__icon ez-icon-x" aria-hidden="true"></i>
</button>
HTML;
    }

    private function renderMegaMenu(): string
    {
        return <<<'HTML'
<div id="mega-menu" class="ez-header__mega" aria-hidden="true">
    <div class="ez-header__mega-panel">
        <div id="mega-menu-categories" class="ez-header__mega-categories">
            <p class="ez-header__mega-title" data-i18n="header.categories">Kategori</p>
            <ul id="mega-menu-category-list" class="ez-header__mega-cat-list"></ul>
        </div>
        <div id="mega-menu-content-panel" class="ez-header__mega-content"></div>
    </div>
</div>
HTML;
    }

    private function renderMobileMenu(): string
    {
        return <<<'HTML'
<div id="mobile-menu" class="ez-header__mobile" aria-hidden="true">
    <nav id="mobile-nav-container" class="ez-header__mobile-nav" aria-label="Navigasi seluler" data-i18n-aria-label="header.mobileNavLabel"></nav>
</div>
HTML;
    }
}
