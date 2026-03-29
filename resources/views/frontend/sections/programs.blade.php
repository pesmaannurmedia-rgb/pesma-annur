        <!-- Start Course Area -->
        <div class="rbt-course-area rbt-sec-cir-shadow-1 bg-color-extra2 rbt-section-gap">
            <div class="gradient-shape-top"></div>
            <div class="gradient-shape-bottom"></div>
            <div class="container">
                <div class="row mb--50">
                    <div class="col-lg-12">
                        <div class="section-title text-center">
                            <span class="subtitle bg-primary-opacity">{{ $section->subtitle ?? 'PROGRAM KAMI' }}</span>
                            <h2 class="title w-600">{!! $section->title ?? 'Pilih Program Terbaik Untukmu' !!}</h2>
                        </div>
                    </div>
                </div>

                <div class="row g-5">
                    @php
                       $programsList = [];
                       if (class_exists('\App\Models\Program')) {
                           $query = \App\Models\Program::where('is_active', true);
                           if (request()->is('program') || request()->is('program/*')) {
                               $programsList = $query->get();
                           } else {
                               $programsList = $query->limit(3)->get();
                           }
                       }
                    @endphp

                    @forelse($programsList as $program)
                    <!-- Start Single Course  -->
                    <div class="col-lg-4 col-md-6 col-12 mb-4">
                        <div class="rbt-card variation-04 rbt-hover h-100 d-flex flex-column">
                            <div class="rbt-card-img">
                                <img src="{{ $program->image ? asset('storage/' . $program->image) : asset('frontend/assets/images/course/quran-course-01.jpg') }}" alt="{{ $program->title }}">
                            </div>
                            <div class="rbt-card-body d-flex flex-column flex-grow-1">
                                <h4 class="rbt-card-title">{{ $program->title }}</h4>
                                <!-- Full text without limitation -->
                                <p class="rbt-card-text">{{ strip_tags($program->description) }}</p>
                            </div>
                        </div>
                    </div>
                    <!-- End Single Course  -->
                    @empty
                    <div class="col-12 text-center">
                        <p class="text-muted">Belum ada program yang tersedia.</p>
                    </div>
                    @endforelse
                </div>

                @if(!request()->is('program') && !request()->is('program/*'))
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
                                <a class="rbt-btn btn-gradient btn-lg hover-icon-reverse" href="{{ url('/program') }}">
                                    <span class="icon-reverse-wrapper">
                                        <span class="btn-text">Lihat Semua Program</span>
                                    <span class="btn-icon"><i class="feather-arrow-right"></i></span>
                                    <span class="btn-icon"><i class="feather-arrow-right"></i></span>
                                    </span>
                                </a>
                            </div>
                        </div>
                    </div>
                    @endif
                @endif
            </div>
        </div>
        <!-- End Course Area -->