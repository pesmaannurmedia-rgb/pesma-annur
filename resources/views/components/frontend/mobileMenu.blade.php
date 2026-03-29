<div class="popup-mobile-menu">
    <div class="inner-wrapper">
        <div class="inner-top">
            <div class="content">
                <div class="logo logo-dark">
                    <a href="/">
                        <img src="{{ \App\Models\Setting::getByKey('header_logo') ? asset('storage/' . \App\Models\Setting::getByKey('header_logo')) : asset('frontend/assets/images/logo/logo.png') }}" alt="Education Logo Images" style="max-height: 40px; width: auto;">
                    </a>
                </div>
                <div class="logo d-none logo-light">
                    <a href="/">
                        <img src="{{ \App\Models\Setting::getByKey('header_logo_dark') ? asset('storage/' . \App\Models\Setting::getByKey('header_logo_dark')) : asset('frontend/assets/images/dark/logo/logo-light.png') }}" alt="Education Logo Images" style="max-height: 40px; width: auto;">
                    </a>
                </div>
                <div class="rbt-btn-close">
                    <button class="close-button rbt-round-btn"><i class="feather-x"></i></button>
                </div>
            </div>
            <p class="description">{{ \App\Models\Setting::getByKey('footer_description') ?? 'Pesantren Mahasiswa An-Nur' }}</p>
        </div>

        <nav class="mainmenu-nav">
            <ul class="mainmenu">
                @php
                    $headerMenu = \App\Models\Menu::with(['items' => function($q) {
                        $q->whereNull('parent_id')->orderBy('order');
                    }, 'items.children'])->where('location', 'header')->first();
                @endphp

                @if($headerMenu && $headerMenu->items->count() > 0)
                    @foreach($headerMenu->items as $item)
                        @if($item->children->count() > 0)
                            <li class="has-dropdown has-menu-child-item">
                                <a href="{{ url($item->url ?? '#') }}">{{ $item->title }}
                                    <i class="feather-chevron-down"></i>
                                </a>
                                <ul class="submenu">
                                    @foreach($item->children as $child)
                                        @if($child->children->count() > 0)
                                            <li class="has-dropdown"><a href="{{ url($child->url ?? '#') }}">{{ $child->title }}</a>
                                                <ul class="submenu">
                                                    @foreach($child->children as $grandchild)
                                                        <li><a href="{{ url($grandchild->url ?? '#') }}">{{ $grandchild->title }}</a></li>
                                                    @endforeach
                                                </ul>
                                            </li>
                                        @else
                                            <li><a href="{{ url($child->url ?? '#') }}">{{ $child->title }}</a></li>
                                        @endif
                                    @endforeach
                                </ul>
                            </li>
                        @else
                            <li>
                                <a href="{{ url($item->url ?? '#') }}">{{ $item->title }}</a>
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
                    <li><a href="/faq">FAQ</a></li>
                    <li><a href="/kontak">Kontak</a></li>
                @endif
            </ul>
        </nav>

        <div class="mobile-menu-bottom mt--20 p-3">
            <!-- Mobile Search -->
            <form action="{{ url('/cari') }}" method="GET" class="mb-3">
                <div class="input-group">
                    <input type="text" name="q" class="form-control" placeholder="Cari...">
                    <button type="submit" class="btn btn-sm" style="background: var(--color-primary, #2f57ef); color: #fff;"><i class="feather-search"></i></button>
                </div>
            </form>
            <!-- Mobile CTA -->
            @php
                $ctaUrl = \App\Models\Setting::getByKey('cta_header_url');
                $ctaText = \App\Models\Setting::getByKey('cta_header_text', 'Daftar Sekarang');
            @endphp
            @if($ctaUrl)
            <a class="rbt-btn btn-gradient btn-sm radius-round w-100 text-center" href="{{ $ctaUrl }}" target="_blank" rel="noopener noreferrer">
                {{ $ctaText }}
            </a>
            @endif
        </div>
    </div>
</div>
