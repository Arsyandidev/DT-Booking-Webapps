<header id="header">
    <div class="header-style1-wrap">
        <div class="header-content-left">
            <!-- LOGO START
                ============================================ -->
            <div class="logo">
                <h2 class="logo-title">
                    <a href="{{ route('landing.index') }}">DT.</a>
                </h2>
            </div>
            <!-- LOGO END -->
        </div>
        <div class="header-content-right">
            <!-- NAVIGATION START
                ============================================= -->
            <nav class="main-nav col-span-9  sm:col-span-12">
                <!-- Mobile menu toggle button -->
                <button class="jepret-menu-mobile">
                    <i class="icon icon-reorder"></i>
                </button>
                <!-- Sample menu definition -->
                <ul id="main-menu" class="sm sm-clean mobile-menu">
                    <li class="menu-item has-submenu">
                        <a href="{{ route('landing.index') }}">Beranda</a>
                    </li>
                    <li class="menu-item has-submenu">
                        <a href="{{ route('landing.service') }}">Layanan</a>
                    </li>
                </ul>
            </nav>
            <!-- NAVIGATION END -->
        </div>
    </div>
</header>
