<header class="viewer-header">

    <div class="viewer-brand">
        <span class="viewer-logo">🛰</span>
        <span>
            <a href="{{ route('dashboard') }}"
                class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                SATELLITES DATABASE
            </a>
        </span>
    </div>

    <nav class="viewer-navigation">

        <a href="{{ route('dashboard') }}"
           class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
            Dashboard
        </a>

        <a href="{{ route('satellites') }}"
           class="{{ request()->routeIs('satellites') ? 'active' : '' }}">
            Satellites
        </a>

        <a href="{{ route('countries') }}"
           class="{{ request()->routeIs('countries') ? 'active' : '' }}">
            Countries
        </a>

    </nav>

</header>
