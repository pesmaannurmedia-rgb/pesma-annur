@php
    $settings = \App\Models\Setting::all()->pluck('value', 'key');
    $footerLogoUrl = isset($settings['footer_logo']) && $settings['footer_logo'] ? asset('storage/' . $settings['footer_logo']) : asset('frontend/assets/images/logo/logo.png');
    $footerLogoDarkUrl = isset($settings['footer_logo_dark']) && $settings['footer_logo_dark'] ? asset('storage/' . $settings['footer_logo_dark']) : asset('frontend/assets/images/dark/logo/logo-light.png');
    $footerMenu1 = \App\Models\Menu::with(['items' => function($q) {
        $q->whereNull('parent_id')->orderBy('order');
    }])->where('location', 'footer')->where('is_active', true)->first();
    $footerMenu2 = \App\Models\Menu::with(['items' => function($q) {
        $q->whereNull('parent_id')->orderBy('order');
    }])->where('location', 'footer-2')->where('is_active', true)->first();
@endphp
<footer class="rbt-footer footer-style-1 bg-color-white overflow-hidden">
    <div class="footer-top">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-4 col-md-6 col-sm-6 col-12">
                    <div class="footer-widget">
                        <div class="logo logo-dark">
                            <a href="/">
                                <img src="{{ $footerLogoUrl }}" alt="{{ $settings['site_name'] ?? 'Edu-cause' }}">
                            </a>
                        </div>
                        <div class="logo d-none logo-light">
                            <a href="/">
                                <img src="{{ $footerLogoDarkUrl }}" alt="{{ $settings['site_name'] ?? 'Edu-cause' }}">
                            </a>
                        </div>

                        <p class="description mt--20">{{ $settings['footer_description'] ?? ($settings['site_description'] ?? 'Pusat Pendidikan Islami dan Karakter.') }}</p>

                        <ul class="social-icon social-default justify-content-start">
                            @if(isset($settings['social_facebook']) && $settings['social_facebook'])
                            <li><a href="{{ $settings['social_facebook'] }}"><i class="feather-facebook"></i></a></li>
                            @endif
                            @if(isset($settings['social_twitter']) && $settings['social_twitter'])
                            <li><a href="{{ $settings['social_twitter'] }}"><i class="feather-twitter"></i></a></li>
                            @endif
                            @if(isset($settings['social_instagram']) && $settings['social_instagram'])
                            <li><a href="{{ $settings['social_instagram'] }}"><i class="feather-instagram"></i></a></li>
                            @endif
                            @if(isset($settings['social_linkedin']) && $settings['social_linkedin'])
                            <li><a href="{{ $settings['social_linkedin'] }}"><i class="feather-linkedin"></i></a></li>
                            @endif
                            @if(isset($settings['social_youtube']) && $settings['social_youtube'])
                            <li><a href="{{ $settings['social_youtube'] }}"><i class="feather-youtube"></i></a></li>
                            @endif
                        </ul>

                        <div class="contact-btn mt--30">
                            <a class="rbt-btn hover-icon-reverse btn-border-gradient radius-round" href="{{ url('/kontak') }}">
                                <div class="icon-reverse-wrapper">
                                    <span class="btn-text">Hubungi Kami</span>
                                    <span class="btn-icon"><i class="feather-arrow-right"></i></span>
                                    <span class="btn-icon"><i class="feather-arrow-right"></i></span>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>

                {{-- Column 2 - Tautan Cepat (from Menu Builder: location=footer) --}}
                <div class="col-lg-2 col-md-6 col-sm-6 col-12">
                    <div class="footer-widget">
                        <h5 class="ft-title">{{ $settings['footer_col2_title'] ?? 'Tautan Cepat' }}</h5>
                        <ul class="ft-link">
                            @if($footerMenu1 && $footerMenu1->items->isNotEmpty())
                                @foreach($footerMenu1->items->take(6) as $item)
                                    <li><a href="{{ url($item->url) }}" target="{{ $item->target ?? '_self' }}">{{ $item->title }}</a></li>
                                @endforeach
                            @else
                                <li><a href="{{ url('/') }}">Beranda</a></li>
                                <li><a href="{{ url('/tentang') }}">Tentang Kami</a></li>
                                <li><a href="{{ url('/program') }}">Program</a></li>
                                <li><a href="{{ url('/galeri') }}">Galeri</a></li>
                                <li><a href="{{ url('/artikel') }}">Artikel</a></li>
                            @endif
                        </ul>
                    </div>
                </div>

                {{-- Column 3 - Halaman (from Menu Builder: location=footer-2) --}}
                <div class="col-lg-2 col-md-6 col-sm-6 col-12">
                    <div class="footer-widget">
                        <h5 class="ft-title">{{ $settings['footer_col3_title'] ?? 'Halaman' }}</h5>
                        <ul class="ft-link">
                            @if($footerMenu2 && $footerMenu2->items->isNotEmpty())
                                @foreach($footerMenu2->items->take(6) as $item)
                                    <li><a href="{{ url($item->url) }}" target="{{ $item->target ?? '_self' }}">{{ $item->title }}</a></li>
                                @endforeach
                            @else
                                <li><a href="{{ url('/kontak') }}">Kontak Kami</a></li>
                                <li><a href="{{ url('/shop') }}">Toko Online</a></li>
                                <li><a href="{{ url('/faq') }}">FAQ</a></li>
                            @endif
                        </ul>
                    </div>
                </div>

                {{-- Column 4 - Hubungi Kami & Newsletter --}}
                <div class="col-lg-4 col-md-6 col-sm-6 col-12">
                    <div class="footer-widget">
                        <h5 class="ft-title">{{ $settings['footer_col4_title'] ?? 'Hubungi Kami' }}</h5>
                        <ul class="ft-link">
                            <li><span>Telepon:</span> <a href="tel:{{ $settings['contact_phone'] ?? '' }}">{{ $settings['contact_phone'] ?? '-' }}</a></li>
                            <li><span>Email:</span> <a href="mailto:{{ $settings['contact_email'] ?? '' }}">{{ $settings['contact_email'] ?? '-' }}</a></li>
                            @if(isset($settings['contact_address']) && $settings['contact_address'])
                            <li><span>Alamat:</span> <span>{{ $settings['contact_address'] }}</span></li>
                            @endif
                        </ul>

                        <form class="newsletter-form mt--20" action="{{ url('/newsletter/subscribe') }}" method="POST">
                            @csrf
                            <h6 class="w-600">Newsletter</h6>
                            <p class="description">{{ $settings['newsletter_description'] ?? 'Dapatkan info terbaru langsung ke email Anda.' }}</p>

                            <div class="form-group right-icon icon-email mb--20">
                                <label for="newsletter-email">Masukkan Email Anda</label>
                                <input id="newsletter-email" name="email" type="email" required>
                            </div>

                            <div class="form-group mb--0">
                                <button class="rbt-btn rbt-switch-btn btn-gradient radius-round btn-sm" type="submit">
                                    <span data-text="Kirim">Kirim</span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="rbt-separator-mid">
        <div class="container">
            <hr class="rbt-separator m-0">
        </div>
    </div>
    <!-- Start Copyright Area  -->
    <div class="copyright-area copyright-style-1 ptb--20">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-xxl-6 col-xl-6 col-lg-6 col-md-12 col-12">
                    <p class="rbt-link-hover text-center text-lg-start">{{ $settings['footer_copyright'] ?? 'Pesantren Mahasiswa An-Nur. All Rights Reserved.' }}
                    </p>
                </div>
            </div>
        </div>
    </div>
    <!-- End Copyright Area  -->
</footer>
{!! $settings['custom_script'] ?? '' !!}
