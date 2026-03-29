        <!-- Start Shop Area -->
        <div class="rbt-course-area rbt-sec-cir-shadow-1 bg-color-extra2 rbt-section-gap">
            <div class="gradient-shape-top"></div>
            <div class="gradient-shape-bottom"></div>
            <div class="container">
                <div class="row mb--50">
                    <div class="col-lg-12">
                        <div class="section-title text-center">
                            <span class="subtitle bg-primary-opacity">{{ $section->subtitle ?? 'PRODUK KAMI' }}</span>
                            <h2 class="title w-600">{!! $section->title ?? 'Koleksi <span class="theme-gradient">Produk & Layanan</span>' !!}</h2>
                            <p class="description mt--20">Temukan layanan, merchandise, dan produk edukasi unggulan kami.</p>
                        </div>
                    </div>
                </div>

                <div class="row g-5">
                    @php
                       $productsList = [];
                       if (class_exists('\App\Models\Product')) {
                           $productsList = \App\Models\Product::where('is_active', true)->latest()->limit(4)->get();
                       }
                    @endphp

                    @forelse($productsList as $product)
                    <!-- Start Single Product  -->
                    <div class="col-lg-3 col-md-4 col-sm-6 col-12">
                        <div class="rbt-card variation-01 rbt-hover">
                            <div class="rbt-card-img">
                                <a href="{{ route('shop.show', $product->slug) }}">
                                    @if($product->image)
                                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" style="object-fit:contain; background-color: #f8f9fa; height: 200px; width: 100%;">
                                    @else
                                        <img src="{{ asset('frontend/assets/images/course/quran-course-01.jpg') }}" alt="{{ $product->name }}" style="object-fit:contain; background-color: #f8f9fa; height: 200px; width: 100%;">
                                    @endif
                                </a>
                            </div>
                            <div class="rbt-card-body">
                                <div class="rbt-card-top">
                                    <div class="rbt-bookmark-btn">
                                        <a class="rbt-round-btn" title="Bookmark" href="#"><i class="feather-bookmark"></i></a>
                                    </div>
                                </div>
                                <h4 class="rbt-card-title"><a href="{{ route('shop.show', $product->slug) }}">{{ $product->name }}</a>
                                </h4>
                                <div class="rbt-card-bottom">
                                    <div class="rbt-price">
                                        @if($product->discount_price > 0 && $product->discount_price < $product->price)
                                            <span class="current-price">Rp {{ number_format($product->discount_price, 0, ',', '.') }}</span>
                                            <span class="off-price">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                                        @else
                                            <span class="current-price">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                                        @endif
                                    </div>
                                    <a class="rbt-btn-link" href="{{ route('shop.show', $product->slug) }}">Lihat Detail<i class="feather-arrow-right"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- End Single Product  -->
                    @empty
                    <div class="col-12 text-center">
                        <p class="text-muted">Belum ada produk yang tersedia.</p>
                    </div>
                    @endforelse
                </div>

                @if($section->button_text && $section->button_url)
                <div class="row mt--55">
                    <div class="col-lg-12">
                        <div class="load-more-btn text-center">
                            <a class="rbt-btn btn-gradient btn-lg hover-icon-reverse" href="{{ $section->button_url }}">
                                <span class="icon-reverse-wrapper">
                                    <span class="btn-text">{{ $section->button_text }}</span>
                                <span class="btn-icon"><i class="feather-arrow-right"></i></span>
                                <span class="btn-icon"><i class="feather-arrow-right"></i></span>
                                </span>
                            </a>
                        </div>
                    </div>
                </div>
                @else
                <div class="row mt--55">
                    <div class="col-lg-12">
                        <div class="load-more-btn text-center">
                            <a class="rbt-btn btn-gradient btn-lg hover-icon-reverse" href="{{ url('/shop') }}">
                                <span class="icon-reverse-wrapper">
                                    <span class="btn-text">Lihat Semua Produk</span>
                                <span class="btn-icon"><i class="feather-arrow-right"></i></span>
                                <span class="btn-icon"><i class="feather-arrow-right"></i></span>
                                </span>
                            </a>
                        </div>
                    </div>
                </div>
                @endif
            </div>
        </div>
        <!-- End Shop Area -->
