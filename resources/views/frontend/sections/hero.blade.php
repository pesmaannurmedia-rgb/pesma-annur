        @php
            $banners = \App\Models\Banner::where('is_active', true)->orderBy('order')->get();
        @endphp

        @if($banners->count() > 0)
        <!-- Start Banner Slider -->
        <style>
            .banner-slide {
                height: 550px;
                background-size: cover;
                background-position: center;
                position: relative;
                display: flex;
                align-items: center;
                justify-content: center;
            }
            .banner-slide::before {
                content: '';
                position: absolute;
                inset: 0;
                background: linear-gradient(135deg, rgba(0,0,0,0.65) 0%, rgba(0,0,0,0.35) 100%);
                z-index: 1;
            }
            .banner-slide-content {
                position: relative;
                z-index: 2;
                text-align: center;
                max-width: 800px;
                padding: 0 30px;
            }
            .banner-slide-content h2 {
                color: #fff;
                font-size: 3.2rem;
                font-weight: 800;
                margin-bottom: 16px;
                text-shadow: 0 2px 12px rgba(0,0,0,0.4);
                line-height: 1.2;
                letter-spacing: -0.5px;
            }
            .banner-slide-content p {
                color: rgba(255,255,255,0.92);
                font-size: 1.25rem;
                margin-bottom: 28px;
                text-shadow: 0 1px 6px rgba(0,0,0,0.3);
                line-height: 1.6;
            }
            .banner-slide-content .banner-btn {
                display: inline-block;
                padding: 14px 36px;
                background: var(--color-primary, #2f57ef);
                color: #fff;
                border-radius: 30px;
                font-weight: 600;
                font-size: 1.05rem;
                text-decoration: none;
                transition: all 0.3s;
                box-shadow: 0 4px 20px rgba(47,87,239,0.4);
            }
            .banner-slide-content .banner-btn:hover {
                transform: translateY(-3px);
                box-shadow: 0 8px 25px rgba(47,87,239,0.55);
                color: #fff;
            }
            #bannerSlider .carousel-control-prev,
            #bannerSlider .carousel-control-next {
                width: 50px;
                height: 50px;
                top: 50%;
                transform: translateY(-50%);
                background: rgba(255,255,255,0.2);
                border-radius: 50%;
                backdrop-filter: blur(4px);
                opacity: 0.8;
                margin: 0 15px;
                bottom: auto;
            }
            #bannerSlider .carousel-control-prev:hover,
            #bannerSlider .carousel-control-next:hover { opacity: 1; background: rgba(255,255,255,0.35); }
            #bannerSlider .carousel-indicators { bottom: 20px; }
            #bannerSlider .carousel-indicators button {
                width: 12px; height: 12px; border-radius: 50%;
                border: 2px solid rgba(255,255,255,0.7);
                background: transparent; opacity: 1;
            }
            #bannerSlider .carousel-indicators button.active {
                background: #fff; border-color: #fff;
            }
            @media (max-width: 768px) {
                .banner-slide { height: 380px; }
                .banner-slide-content h2 { font-size: 1.8rem; }
                .banner-slide-content p { font-size: 1rem; }
            }
        </style>
        <div id="bannerSlider" class="carousel slide" data-bs-ride="carousel" data-bs-interval="5000">
            @if($banners->count() > 1)
            <div class="carousel-indicators">
                @foreach($banners as $i => $banner)
                <button type="button" data-bs-target="#bannerSlider" data-bs-slide-to="{{ $i }}" class="{{ $i === 0 ? 'active' : '' }}"></button>
                @endforeach
            </div>
            @endif
            <div class="carousel-inner">
                @foreach($banners as $i => $banner)
                <div class="carousel-item {{ $i === 0 ? 'active' : '' }}">
                    <div class="banner-slide" style="background-image: url('{{ asset('storage/' . $banner->image) }}');">
                        <div class="banner-slide-content">
                            @if($banner->title)
                            <h2>{{ $banner->title }}</h2>
                            @endif
                            @if($banner->subtitle)
                            <p>{{ $banner->subtitle }}</p>
                            @endif
                            @if($banner->link)
                            <a href="{{ $banner->link }}" class="banner-btn">Selengkapnya →</a>
                            @endif
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            @if($banners->count() > 1)
            <button class="carousel-control-prev" type="button" data-bs-target="#bannerSlider" data-bs-slide="prev">
                <span class="carousel-control-prev-icon"></span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#bannerSlider" data-bs-slide="next">
                <span class="carousel-control-next-icon"></span>
            </button>
            @endif
        </div>
        <!-- End Banner Slider -->
        @endif

        @if($banners->count() == 0)
        <!-- Start Banner Area (fallback when no slider banners) -->
        <div class="rbt-banner-area rbt-banner-26">
            <div class="wrapper">
                <div class="shape-wrapper">
                    <div class="shape-1">
                        <img data-parallax='{"x": 0, "y": -80}' src="{{ asset('frontend/assets/images/shape/i-shape-1.png') }}" alt="Banner Shape">
                    </div>
                    <div class="shape-2">
                        <img data-parallax='{"x": 0, "y": -80}' src="{{ asset('frontend/assets/images/shape/i-shape-2.png') }}" alt="Banner Shape">
                    </div>
                    <div class="star-1 scene">
                        <span data-depth="2">
                            <img src="{{ asset('frontend/assets/images/shape/i-star.png') }}" alt="Banner Shape">
                        </span>
                    </div>
                    <div class="moon scene">
                        <span data-depth="1">
                            <img src="{{ asset('frontend/assets/images/shape/i-moon.png') }}" alt="Banner Shape">
                        </span>
                    </div>
                    <div class="quran scene">
                        <span data-depth="1">
                            <img src="{{ asset('frontend/assets/images/shape/i-book.png') }}" alt="Banner Shape">
                        </span>
                    </div>
                    <div class="banner">
                        <img data-parallax='{"x": 0, "y": 60}' src="{{ asset('frontend/assets/images/shape/i-mosque.png') }}" alt="Banner Shape">
                    </div>
                </div>
                <div class="container">
                    <div class="row">
                        <div class="col-xl-7">
                            <div class="inner">
                                <h6 class="subtitle"><img src="{{ asset('frontend/assets/images/shape/i-graduation.png') }}" alt="Banner Icon"> {{ $section->subtitle ?? 'Learn Quran For Peace' }}</h6>
                                <h1 class="title">{!! $section->title ?? 'Guided By The Quran <img src="'.asset('frontend/assets/images/shape/i-text-book.png').'" alt="Banner Text"> And Sunnah' !!}</h1>
                                <p class="description">{!! $section->content ?? 'Amet minim mollit non deserunt ullamco est sit aliqua dolor do amet sint.Â <span class="bold">Velit officia consequat.</span>' !!}</p>
                                @if($section->button_text && $section->button_url)
                                    <a class="rbt-btn btn-gradient hover-icon-reverse" href="{{ $section->button_url }}">
                                        <span class="icon-reverse-wrapper">
                                            <span class="btn-text">{{ $section->button_text }}</span>
                                        <span class="btn-icon"><i class="feather-arrow-right"></i></span>
                                        <span class="btn-icon"><i class="feather-arrow-right"></i></span>
                                        </span>
                                    </a>
                                @elseif($section->items->count() > 0)
                                    @php $firstItem = $section->items->first(); @endphp
                                    <a class="rbt-btn btn-gradient hover-icon-reverse" href="{{ $firstItem->url ?? '#' }}">
                                        <span class="icon-reverse-wrapper">
                                            <span class="btn-text">{{ $firstItem->title ?? 'Start Learning' }}</span>
                                        <span class="btn-icon"><i class="feather-arrow-right"></i></span>
                                        <span class="btn-icon"><i class="feather-arrow-right"></i></span>
                                        </span>
                                    </a>
                                @endif
                            </div>
                        </div>
                        <div class="col-xl-5">
                            <div class="rbt-banner-26-thumbnails">
                                <div class="shape-dot scene">
                                    <span data-depth="1">
                                        <img src="{{ asset('frontend/assets/images/shape/i-dots.png') }}" alt="Banner Shape">
                                    </span>
                                </div>
                                <div class="main-img">
                                    <img src="{{ $section->image ? asset('storage/' . $section->image) : asset('frontend/assets/images/banner/i-arabian.png') }}" alt="Banner Men">
                                </div>
                                <div class="rbt-banner-26-satisfied">
                                    <span class="icon">
                                        <img src="{{ asset('frontend/assets/images/shape/l-icon.png') }}" alt="Banner Icon">
                                    </span>
                                    <div class="cont">
                                        <h6 class="satis-title">99%</h6>
                                        <span class="satis-subtitle">Satisfied</span>
                                    </div>
                                </div>
                                <div class="rbt-banner-26-album">
                                    <span class="icon">
                                        <img src="{{ asset('frontend/assets/images/shape/i-album.png') }}" alt="Banner Icon">
                                    </span>
                                    <div class="cont">
                                        <h6 class="satis-title">200+</h6>
                                        <span class="satis-subtitle">Video Course</span>
                                    </div>
                                </div>
                                <div class="rbt-banner-26-team">
                                    <div class="team-cont">
                                        <span class="icon">
                                            <img src="{{ asset('frontend/assets/images/shape/i-read-quran.png') }}" alt="Banner Icon">
                                        </span>
                                        <div class="cont">
                                            <h6 class="satis-title">36k+</h6>
                                            <span class="satis-subtitle">Active Students</span>
                                        </div>
                                    </div>
                                    <div class="profile-share">
                                        <a href="#" class="avatar" data-tooltip="Ava Miller" tabindex="0">
                                            <img src="{{ asset('frontend/assets/images/shape/art-stu-2.png') }}" alt="education">
                                        </a>
                                        <a href="#" class="avatar" data-tooltip="Mark Jordan" tabindex="0">
                                            <img src="{{ asset('frontend/assets/images/shape/art-stu-1.png') }}" alt="education">
                                        </a>
                                        <a href="#" class="avatar" data-tooltip="Jordan" tabindex="0">
                                            <img src="{{ asset('frontend/assets/images/shape/art-stu-3.png') }}" alt="education">
                                        </a>
                                        <a href="#" class="avatar" data-tooltip="Ava Miller" tabindex="0">
                                            <img src="{{ asset('frontend/assets/images/shape/i-team.png') }}" alt="education">
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- End Banner Area -->
        @endif