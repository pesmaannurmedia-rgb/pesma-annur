<!-- Start Header Area -->
<header class="rbt-header rbt-header-10">
    <div class="rbt-sticky-placeholder"></div>

    <div class="rbt-header-wrapper header-space-betwween header-sticky">
        <div class="container-fluid">
            <div class="mainbar-row rbt-navigation-center align-items-center">
                <div class="header-left rbt-header-content">
                    <div class="header-info">
                        <div class="logo logo-dark">
                            <a href="/">
                                @php
                                    $headerLogo = \App\Models\Setting::getByKey('header_logo');
                                    $headerLogoDark = \App\Models\Setting::getByKey('header_logo_dark');
                                @endphp
                                <img src="{{ $headerLogo ? asset('storage/' . $headerLogo) : asset('frontend/assets/images/logo/logo.png') }}" alt="Website Logo">
                            </a>
                        </div>

                        <div class="logo d-none logo-light">
                            <a href="/">
                                <img src="{{ $headerLogoDark ? asset('storage/' . $headerLogoDark) : asset('frontend/assets/images/dark/logo/logo-light.png') }}" alt="Website Logo">
                            </a>
                        </div>
                    </div>
                </div>

                <div class="rbt-main-navigation d-none d-xl-block">
                    <nav class="mainmenu-nav">
                        <ul class="mainmenu">
@php
                                $headerMenu = \App\Models\Menu::with(['items' => function($q) {
                                    $q->whereNull('parent_id')->orderBy('order');
                                }, 'items.children'])->where('location', 'header')->first();
                            @endphp

                            @if($headerMenu?->items && $headerMenu->items->count() > 0)
                                @foreach($headerMenu->items as $item)
                                    @if($item->children->count() > 0)
                                        <li class="has-dropdown has-menu-child-item">
                                            <a href="{{ url($item->url ?? '#') }}">{{ $item->title }}
                                                <i class="feather-chevron-down"></i>
                                            </a>
                                            <ul class="submenu">
                                                @foreach($item->children as $child)
                                                    <li><a href="{{ url($child->url ?? '#') }}" target="{{ $child->target ?? '_self' }}">{{ $child->title }}</a></li>
                                                @endforeach
                                            </ul>
                                        </li>
                                    @else
                                        <li>
                                            <a href="{{ url($item->url ?? '#') }}" target="{{ $item->target ?? '_self' }}">{{ $item->title }}</a>
                                        </li>
                                    @endif
                                @endforeach
                            @else
                                <li><a href="/">Beranda</a></li>
                                <li><a href="/tentang">Tentang</a></li>
                                <li><a href="/program">Program</a></li>
                                <li><a href="/kegiatan">Kegiatan</a></li>
                                <li><a href="/galeri">Galeri</a></li>
                                <li><a href="/artikel">Artikel</a></li>
                                <li><a href="/kirim-tulisan">Kirim Tulisan</a></li>
                                <li><a href="/faq">FAQ</a></li>
                                <li><a href="/kontak">Kontak</a></li>
                            @endif
                        </ul>
                    </nav>
                </div>

                <div class="header-right">
                    @php
                        $ctaUrl = \App\Models\Setting::getByKey('cta_header_url');
                        $ctaText = \App\Models\Setting::getByKey('cta_header_text', 'Daftar Sekarang');
                    @endphp

                    <!-- Search Icon -->
                    <div class="header-btn d-none d-md-block me-2">
                        <a href="#" class="rbt-round-btn search-trigger-active" id="search-trigger" title="Cari">
                            <i class="feather-search"></i>
                        </a>
                    </div>

                    <!-- Custom Theme Switcher Button -->
                    <div class="header-btn d-none d-md-block me-2">
                        <a href="javascript:void(0);" class="rbt-round-btn" id="custom-theme-toggle" title="Mode Layar" style="display: flex; align-items: center; justify-content: center; width: 45px; height: 45px; border-radius: 50%;">
                            <i class="feather-moon" id="header-theme-icon" style="font-size: 20px;"></i>
                        </a>
                    </div>

                    <!-- CTA Button -->
                    @if($ctaUrl)
                    <div class="header-btn d-none d-md-block">
                        <a class="rbt-btn rbt-switch-btn btn-gradient btn-sm radius-round" href="{{ $ctaUrl }}" target="_blank" rel="noopener noreferrer">
                            <span data-text="{{ $ctaText }}">{{ $ctaText }}</span>
                        </a>
                    </div>
                    @endif

                    <!-- Start Mobile-Menu-Bar -->
                    <div class="mobile-menu-bar d-block d-xl-none">
                        <div class="hamberger">
                            <button class="hamberger-button rbt-round-btn">
                                <i class="feather-menu"></i>
                            </button>
                        </div>
                    </div>
                    <!-- End Mobile-Menu-Bar -->
                </div>

                <!-- Search Overlay -->
                <div class="rbt-search-dropdown d-none" id="search-dropdown">
                    <div class="search-overlay-close" id="search-close">
                        <i class="feather-x"></i>
                    </div>
                    <form action="{{ url('/cari') }}" method="GET" class="search-form">
                        <div class="search-field">
                            <input type="text" name="q" placeholder="Cari artikel, program, produk..." autocomplete="off" class="search-input" id="global-search-input">
                            <button type="submit" class="search-submit"><i class="feather-search"></i></button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <a class="rbt-close_side_menu" href="javascript:void(0);"></a>

</header>
