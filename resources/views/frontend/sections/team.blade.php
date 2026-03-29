        <!-- Start Team Area -->
        <div class="rbt-team-area bg-color-extra2 rbt-section-gap rbt-sec-cir-shadow-1">
            <div class="gradient-shape-top version-03"></div>
            <div class="gradient-shape-bottom version-03"></div>
            <div class="container">
                <div class="row mb--60">
                    <div class="col-lg-12">
                        <div class="section-title text-center">
                            <span class="subtitle bg-primary-opacity">{{ $section->subtitle ?? 'Tim Kami' }}</span>
                            <h2 class="title w-600">{!! $section->title ?? 'Pengajar & Spesialis Kami' !!}</h2>
                        </div>
                    </div>
                </div>
                <div class="row row--15 mt_dec--30">
                    @foreach($section->items as $index => $item)
                    <!-- Start Single Team  -->
                    <div class="col-lg-3 col-md-6 col-sm-6 col-12 mt--30">
                        <div class="team">
                            <div class="thumbnail">
                                <img src="{{ $item->image ? asset('storage/' . $item->image) : asset('frontend/assets/images/team/team-1' . (($index % 4) + 1) . '.png') }}" alt="{{ $item->title }}">
                            </div>
                            <div class="content">
                                <h4 class="title">{{ $item->title }}</h4>
                                <p class="designation">{{ $item->description }}</p>
                            </div>
                            @if($item->url)
                            <ul class="social-icon">
                                <li><a href="{{ $item->url }}" target="_blank"><i class="feather-external-link"></i></a></li>
                            </ul>
                            @endif
                        </div>
                    </div>
                    <!-- End Single Team  -->
                    @endforeach
                </div>
            </div>
        </div>
        <!-- End Team Area -->