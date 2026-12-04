<header class="site-header">
    <div class="header-inner container">
        <button class="icon-button mobile-menu-toggle" aria-label="Open menu" aria-expanded="false" aria-controls="mobile-navigation" data-icon="menu"></button>
        
        <a href="{{ route('home') }}" class="brand" aria-label="LIVA home">
            <img src="{{ asset('img/logo.webp') }}" alt="LIVA" class="brand-logo" width="820" height="540">
        </a>

        <nav class="desktop-nav" aria-label="Main navigation">
            <a href="{{ route('home') }}" data-nav="home" data-i18n="home" class="{{ request()->routeIs('home') ? 'active' : '' }}" {{ request()->routeIs('home') ? 'aria-current=page' : '' }}>Home</a>
            <a href="{{ route('shop') }}" data-nav="shop" data-i18n="shopAll" class="{{ request()->routeIs('shop*') && !request('category') && !request('promo') ? 'active' : '' }}" {{ request()->routeIs('shop*') && !request('category') && !request('promo') ? 'aria-current=page' : '' }}>Shop all</a>
            <a href="{{ route('shop', ['promo' => 'new-arrival']) }}" data-nav="new-arrival" data-i18n="newArrivals" class="{{ request('promo') === 'new-arrival' ? 'active' : '' }}" {{ request('promo') === 'new-arrival' ? 'aria-current=page' : '' }}>New Arrivals</a>
            <a href="{{ route('shop', ['promo' => 'best-seller']) }}" data-nav="best-seller" data-i18n="bestSellers" class="{{ request('promo') === 'best-seller' ? 'active' : '' }}" {{ request('promo') === 'best-seller' ? 'aria-current=page' : '' }}>Best Sellers</a>
            <a href="{{ route('shop', ['promo' => 'on-sale']) }}" data-nav="promotion" data-i18n="promotions" class="{{ in_array(request('promo'), ['on-sale', 'promotion', 'promotions']) ? 'active' : '' }}" {{ in_array(request('promo'), ['on-sale', 'promotion', 'promotions']) ? 'aria-current=page' : '' }}>Promotions</a>
            <a href="{{ route('routine') }}" data-nav="routine" class="{{ request()->routeIs('routine') ? 'active' : '' }}" {{ request()->routeIs('routine') ? 'aria-current=page' : '' }}>
                <span data-i18n="buildYourShelf">Build your shelf</span>
                <span aria-hidden="true">↗</span>
            </a>
            <a href="{{ route('about') }}" data-nav="about" data-i18n="aboutLiva" class="{{ request()->routeIs('about') ? 'active' : '' }}" {{ request()->routeIs('about') ? 'aria-current=page' : '' }}>About LIVA</a>
        </nav>

        <div class="header-actions">
            <div class="header-lang-switch" data-lang-dropdown>
                <button type="button" class="lang-current-btn" aria-haspopup="menu" aria-expanded="false" aria-label="Change language">
                    <span class="lang-current-flag" data-lang-flag>
                        @if(app()->getLocale() === 'km')
                            <img src="{{ asset('img/flag-km.png') }}" alt="" class="lang-flag lang-flag-img" width="22" height="22" aria-hidden="true">
                        @else
                            <svg class="lang-flag" viewBox="0 0 24 16" preserveAspectRatio="xMidYMid slice" width="22" height="22" aria-hidden="true">
                                <rect width="24" height="16" rx="2" fill="#012169"/>
                                <path d="M0 0L24 16M24 0L0 16" stroke="#fff" stroke-width="2.6"/>
                                <path d="M0 0L24 16M24 0L0 16" stroke="#C8102E" stroke-width="1.3"/>
                                <path d="M12 0V16M0 8H24" stroke="#fff" stroke-width="4.4"/>
                                <path d="M12 0V16M0 8H24" stroke="#C8102E" stroke-width="2.4"/>
                            </svg>
                        @endif
                    </span>
                    <span class="lang-label" data-lang-current-label>{{ app()->getLocale() === 'km' ? 'ខ្មែរ' : 'EN' }}</span>
                </button>
                <div class="lang-dropdown" role="menu" hidden>
                    <button type="button" class="lang-toggle-btn {{ app()->getLocale() === 'km' ? '' : 'active' }}" data-lang="en" role="menuitem" aria-label="English">
                        <svg class="lang-flag" viewBox="0 0 24 16" preserveAspectRatio="xMidYMid slice" width="22" height="22" aria-hidden="true">
                            <rect width="24" height="16" rx="2" fill="#012169"/>
                            <path d="M0 0L24 16M24 0L0 16" stroke="#fff" stroke-width="2.6"/>
                            <path d="M0 0L24 16M24 0L0 16" stroke="#C8102E" stroke-width="1.3"/>
                            <path d="M12 0V16M0 8H24" stroke="#fff" stroke-width="4.4"/>
                            <path d="M12 0V16M0 8H24" stroke="#C8102E" stroke-width="2.4"/>
                        </svg>
                        <span class="lang-option-text">English</span>
                    </button>
                    <button type="button" class="lang-toggle-btn {{ app()->getLocale() === 'km' ? 'active' : '' }}" data-lang="km" role="menuitem" aria-label="ភាសាខ្មែរ">
                        <img src="{{ asset('img/flag-km.png') }}" alt="" class="lang-flag lang-flag-img" width="24" height="24" aria-hidden="true">
                        <span class="lang-option-text">ភាសាខ្មែរ</span>
                    </button>
                </div>
            </div>

            <button class="icon-button search-toggle" aria-label="Search products" aria-expanded="false" aria-controls="site-search" data-icon="search"></button>
            
            <div class="liva-account-menu" id="liva-header-account-menu">
                <a class="icon-button account-link {{ request()->routeIs('login', 'register', 'account*') ? 'active' : '' }}" href="{{ route('login') }}" id="liva-header-login-link" aria-label="Sign in" title="Sign in" data-icon="user"></a>

                <button type="button" class="liva-header-profile-btn {{ request()->routeIs('profile*') ? 'active' : '' }}" id="liva-header-profile-btn" aria-expanded="false" aria-haspopup="menu" aria-controls="liva-header-profile-dropdown" hidden>
                    <span class="liva-header-avatar" id="liva-header-avatar">L</span>
                    <span class="liva-header-first-name" id="liva-header-first-name">Profile</span>
                </button>

                <div class="liva-profile-dropdown" id="liva-header-profile-dropdown" role="menu" hidden>
                    <div class="liva-profile-dropdown-head">
                        <strong id="liva-dropdown-name">LIVA Member</strong>
                        <span id="liva-dropdown-contact"></span>
                    </div>
                    <a href="{{ route('profile') }}" role="menuitem" class="liva-dropdown-item">
                        <span data-icon="user"></span>
                        <span data-i18n="myProfile">{{ __('storefront.myProfile') ?? 'My profile' }}</span>
                    </a>
                    <a href="{{ route('profile.orders') }}" role="menuitem" class="liva-dropdown-item">
                        <span data-icon="bag"></span>
                        <span data-i18n="orderHistory">{{ __('storefront.orderHistory') ?? 'Order history' }}</span>
                    </a>
                    <a href="{{ route('wishlist') }}" role="menuitem" class="liva-dropdown-item">
                        <span data-icon="heart"></span>
                        <span data-i18n="savedProducts">{{ __('storefront.savedProducts') ?? 'Saved products' }}</span>
                    </a>
                    <button type="button" role="menuitem" class="liva-dropdown-item liva-dropdown-logout" id="liva-header-logout">
                        <span data-i18n="signOut">{{ __('storefront.signOut') ?? 'Sign out' }}</span>
                    </button>
                </div>
            </div>
            
            <a class="icon-button wishlist-link {{ request()->routeIs('wishlist') ? 'active' : '' }}" href="{{ route('wishlist') }}" aria-label="Saved products">
                <span data-icon="heart"></span>
                <span class="wishlist-count count-badge" hidden>0</span>
            </a>

            <button class="bag-toggle" aria-label="Shopping bag">
                <span data-icon="bag"></span>
                <span class="bag-label" data-i18n="bag">Bag</span>
                <span class="bag-count">0</span>
            </button>
        </div>
    </div>

    @include('frontend::partials.mobile-nav')
    @include('frontend::partials.search-modal')
</header>
