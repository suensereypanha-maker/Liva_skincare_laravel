<!-- Topbar -->
<header class="topbar">
    <div class="topbar-left">
        <button class="menu-toggle" id="menuToggle" type="button" aria-label="Toggle sidebar">
            <i class="bi bi-list"></i>
        </button>
        <span class="topbar-title">Admin Panel</span>
    </div>

    <div class="topbar-right">
        <!-- Language Switcher -->
        <div class="lang-dropdown" id="langDropdown">
            <div class="lang-btn" id="langBtn" role="button" tabindex="0" aria-expanded="false" aria-label="Select language">
                <span class="lang-flag" id="langFlag">🇺🇸</span>
                <span class="lang-label" id="langLabel">English</span>
                <i class="bi bi-chevron-down lang-arrow"></i>
            </div>

            <div class="lang-menu" id="langMenu">
                <button class="lang-option active" type="button" data-lang="en" data-flag="🇺🇸" data-label="English">
                    <span class="lang-flag">🇺🇸</span>
                    <span>English</span>
                    <i class="bi bi-check2 lang-check"></i>
                </button>
                <button class="lang-option" type="button" data-lang="km" data-flag="🇰🇭" data-label="ខ្មែរ">
                    <span class="lang-flag">🇰🇭</span>
                    <span>ខ្មែរ</span>
                    <i class="bi bi-check2 lang-check"></i>
                </button>
            </div>
        </div>

        <a href="{{ route('home') }}" class="icon-btn text-decoration-none text-dark" title="View Storefront" aria-label="View Storefront">
            <i class="bi bi-shop"></i>
        </a>

        <div class="icon-btn" aria-label="Notifications">
            <i class="bi bi-bell"></i>
        </div>

        <div class="admin-profile">
            <i class="bi bi-person-circle"></i>
            <span>Admin</span>
        </div>
    </div>
</header>
