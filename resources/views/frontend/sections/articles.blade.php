        <!-- Start Blog Area -->
        <div class="rbt-blog-area rbt-sec-cir-shadow-1 rbt-section-gap bg-color-extra2 rbt-section-box">
            <div class="gradient-shape-top version-02"></div>
            <div class="gradient-shape-bottom version-02"></div>
            <div class="container">
                <div class="row mb--60 g-5 align-items-end">
                    <div class="col-lg-8 col-md-8 col-12">
                        <div class="section-title text-start">
                            <span class="subtitle bg-primary-opacity">{{ $section->subtitle ?? 'News & Blog' }}</span>
                            <h2 class="title w-600">{!! $section->title ?? 'Have a Look on <span class="theme-gradient">Our Update</span>' !!}</h2>
                        </div>
                    </div>
                    @if($section->button_text && $section->button_url)
                    <div class="col-lg-4 col-md-4 col-12">
                        <div class="load-more-btn text-start text-md-end">
                            <a class="rbt-btn btn-gradient hover-icon-reverse" href="{{ $section->button_url }}">
                                <span class="icon-reverse-wrapper">
                                    <span class="btn-text">{{ $section->button_text }}</span>
                                <span class="btn-icon"><i class="feather-arrow-right"></i></span>
                                <span class="btn-icon"><i class="feather-arrow-right"></i></span>
                                </span>
                            </a>
                        </div>
                    </div>
                    @elseif($section->items->count() > 0)
                    <div class="col-lg-4 col-md-4 col-12">
                        <div class="load-more-btn text-start text-md-end">
                            <a class="rbt-btn btn-gradient hover-icon-reverse" href="{{ $section->items->first()->url ?? '/artikel' }}">
                                <span class="icon-reverse-wrapper">
                                    <span class="btn-text">{{ $section->items->first()->title ?? 'Lihat Semua Artikel' }}</span>
                                <span class="btn-icon"><i class="feather-arrow-right"></i></span>
                                <span class="btn-icon"><i class="feather-arrow-right"></i></span>
                                </span>
                            </a>
                        </div>
                    </div>
                    @endif
                </div>
                <!-- Start Card Area -->
                <div class="row g-5">
                    @php
                       $posts = [];
                       
                       if (class_exists('\App\Models\Post')) {
                           $posts = \App\Models\Post::whereNotNull('published_at')
                                        ->where('published_at', '<=', now())
                                        ->orderBy('published_at', 'desc')
                                        ->limit(3)->get();
                       }
                    @endphp

                    @forelse($posts as $index => $post)
                    <!-- Start Single Card  -->
                    <div class="col-lg-4 col-md-6 col-sm-12 col-12">
                        <div class="rbt-card variation-02 rbt-hover">
                            <div class="rbt-card-img">
                                <a href="{{ url('/artikel/' . $post->slug) }}">
                                    <img src="{{ !empty($post->image_path) ? asset('storage/' . $post->image_path) : asset('frontend/assets/images/blog/islamic-blog-0' . (($index % 3) + 1) . '.png') }}" alt="Card image"> </a>
                            </div>
                            <div class="rbt-card-body">
                                <h5 class="rbt-card-title"><a href="{{ url('/artikel/' . $post->slug) }}">{{ $post->title }}</a></h5>
                                <p class="rbt-card-text">{{ Str::limit(strip_tags($post->excerpt ?? $post->body_content), 80) }}</p>
                                <div class="rbt-card-bottom">
                                    <a class="transparent-button" href="{{ url('/artikel/' . $post->slug) }}">Read
                                        More<i><svg width="17" height="12" xmlns="http://www.w3.org/2000/svg"><g stroke="#27374D" fill="none" fill-rule="evenodd"><path d="M10.614 0l5.629 5.629-5.63 5.629"/><path stroke-linecap="square" d="M.663 5.572h14.594"/></g></svg></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- End Single Card  -->
                    @empty
                    <div class="col-12 text-center">
                        <p class="text-muted">Belum ada artikel yang tersedia.</p>
                    </div>
                    @endforelse
                </div>
                <!-- End Card Area -->
            </div>
        </div>
        <!-- End Blog Area -->