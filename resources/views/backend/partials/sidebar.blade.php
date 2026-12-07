<aside class="sidebar" id="sidebar">

    <div class="brand">
        <a href="{{ route('admin.dashboard') }}" class="brand-link">
            <span class="brand-text">LIVA Admin</span>
        </a>
    </div>

    <nav class="menu">

        <small class="menu-label">MENU</small>

        @foreach ($menus as $menu)
            @php
                $menuName = $menu->translations->first()?->name ?? $menu->name;

                $hasChildren = $menu->children->isNotEmpty();

                $isParentActive = $menu->children->contains(function ($child) {
                    return $child->route_name && request()->routeIs($child->route_name);
                });

                $isActive = $menu->route_name && request()->routeIs($menu->route_name);
            @endphp

            @if ($hasChildren)
                <div class="menu-group {{ $isParentActive ? 'open' : '' }}">

                    <a href="#" class="menu-toggle-sub">
                        <i class="{{ $menu->icon }}"></i>

                        <span>{{ $menuName }}</span>

                        <i class="bi bi-chevron-down arrow"></i>
                    </a>

                    <div class="submenu">

                        @foreach ($menu->children as $child)
                            @php
                                $childName = $child->translations->first()?->name ?? $child->name;

                                $childActive = $child->route_name && request()->routeIs($child->route_name);
                            @endphp

                            <a href="{{ $child->route_name && Route::has($child->route_name) ? route($child->route_name) : $child->url ?? '#' }}"
                                class="{{ $childActive ? 'active' : '' }}">
                                {{ $childName }}
                            </a>
                        @endforeach

                    </div>

                </div>
            @else
                <a href="{{ $menu->route_name && Route::has($menu->route_name) ? route($menu->route_name) : $menu->url ?? '#' }}"
                    class="menu-link {{ $isActive ? 'active' : '' }}">

                    <i class="{{ $menu->icon }}"></i>

                    <span>{{ $menuName }}</span>

                </a>
            @endif
        @endforeach

    </nav>

    <div class="sidebar-footer">

        <a href="{{ route('admin.login') }}" id="logoutBtn" class="menu-link logout-link">
            <i class="bi bi-box-arrow-right"></i>
            <span>Logout</span>
        </a>

    </div>

</aside>
