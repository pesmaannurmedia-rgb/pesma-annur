        <!-- Start About Area -->
        <div class="rbt-about-area rbt-section-gap3Top rbt-section-gapBottom">
            <div class="about-style-4 version-03">
                <div class="light-shadow">
                    <img src="{{ asset('frontend/assets/images/shape/a-light-shape.png') }}" alt="Shape">
                </div>
                <div class="dubble-shape">
                    <img src="{{ asset('frontend/assets/images/shape/a-dubble-shape.png') }}" alt="Shape">
                </div>
                <div class="container">
                    <div class="row">
                        <div class="col-xl-6 col-12">
                            <div class="about-thumb">
                                <div class="stars">
                                    <img src="{{ asset('frontend/assets/images/shape/a-all-star.png') }}" alt="">
                                </div>
                                <div class="thumb-1">
                                    <img data-parallax='{"x": 0, "y": -30}' src="{{ $section->image ? asset('storage/' . $section->image) : asset('frontend/assets/images/others/arabian.png') }}" alt="Feature">
                                </div>
                                <div class="thumb-2">
                                    <img data-parallax='{"x": 0, "y": 30}' src="{{ $section->image2 ? asset('storage/' . $section->image2) : asset('frontend/assets/images/others/read-quran.png') }}" alt="Feature">
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-6 col-12">
                            <div class="content">
                                <div class="section-title">
                                    <span class="subtitle bg-primary-opacity">{{ $section->subtitle ?? 'ABOUT ME' }}</span>
                                    <h2 class="title w-600">{!! $section->title ?? 'Learn <span class="theme-gradient">Online Quran Classes</span> For Kids & Adults' !!}
                                    </h2>
                                    <p class="mt--15">{!! $section->content ?? 'At Histudy University, we are moving boldly - and concertedly - to expand tomorrow\'s frontiers...' !!}</p>
                                    <ul class="mt--30 mb--50">
                                        @php
                                            $bgColors = ['bg-primary-opacity', 'bg-secondary-opacity'];
                                        @endphp
                                        @foreach($section->items as $index => $item)
                                        <li>
                                            <span class="icon {{ $bgColors[$index % 2] }}">
                                                <i class="{{ $item->icon ?? 'feather-check' }}"></i>
                                            </span>
                                            <span class="text">{{ $item->title }}</span>
                                        </li>
                                        @endforeach
                                    </ul>
                                    @if($section->button_text && $section->button_url)
                                    <a class="rbt-btn btn-gradient hover-icon-reverse" href="{{ $section->button_url }}">
                                        <span class="icon-reverse-wrapper">
                                            <span class="btn-text">{{ $section->button_text }}</span>
                                        <span class="btn-icon"><i class="feather-arrow-right"></i></span>
                                        <span class="btn-icon"><i class="feather-arrow-right"></i></span>
                                        </span>
                                    </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- End About Area -->