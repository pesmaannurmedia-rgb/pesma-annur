        <!-- Start Testimonial Area -->
        <div class="rbt-testimonial-area rbt-testimonial-shapes-2 bg-color-white rbt-section-gap">
            <div class="shapes">
                <div class="star">
                    <img src="{{ asset('frontend/assets/images/shape/t-star.png') }}" alt="Star">
                </div>
                <div class="dubble-shape">
                    <img src="{{ asset('frontend/assets/images/shape/a-dubble-shape.png') }}" alt="Shape">
                </div>
            </div>
            <div class="container">
                <div class="row g-5 mb--50 align-items-center">
                    <div class="col-lg-8 col-md-8 col-12">
                        <div class="section-title">
                            <span class="subtitle bg-primary-opacity">{{ $section->subtitle ?? 'EDUCATION FOR EVERYONE' }}</span>
                            <h2 class="title w-600">{!! $section->title ?? 'Student\'s <span class="theme-gradient">Feedback</span>' !!}</h2>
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
                    @endif
                </div>
                <style>
                    .testimonial-scroll-wrapper {
                        overflow-x: auto;
                        overflow-y: hidden;
                        padding-bottom: 30px;
                        -webkit-overflow-scrolling: touch;
                        scroll-snap-type: x mandatory;
                    }
                    .testimonial-scroll-wrapper::-webkit-scrollbar {
                        height: 8px;
                    }
                    .testimonial-scroll-wrapper::-webkit-scrollbar-track {
                        background: #f1f1f1; 
                        border-radius: 4px;
                    }
                    .testimonial-scroll-wrapper::-webkit-scrollbar-thumb {
                        background: var(--color-primary, #053b50); 
                        border-radius: 4px;
                    }
                    .testimonial-scroll-wrapper::-webkit-scrollbar-thumb:hover {
                        background: var(--color-secondary, #3b82f6); 
                    }
                    .testimonial-scroll-wrapper .row {
                        flex-wrap: nowrap;
                    }
                    .testimonial-scroll-wrapper .col-testimonial {
                        scroll-snap-align: start;
                        flex: 0 0 auto;
                    }
                </style>
                <div class="testimonial-scroll-wrapper">
                    <div class="row g-5">
                        @php
                           $testimonials = [];
                           if (class_exists('\App\Models\Testimonial')) {
                               $testimonials = \App\Models\Testimonial::where('is_active', true)->limit(10)->get();
                           }
                        @endphp

                        @forelse($testimonials as $index => $testimonial)
                        <!-- Start Single Testimonial  -->
                        <div class="col-lg-4 col-md-6 col-11 col-testimonial">
                            <div class="rbt-testimonial-box h-100">
                                <div class="inner d-flex flex-column h-100">
                                    <div class="clint-info-wrapper">
                                        <div class="thumb" style="width: 80px; height: 80px; overflow: hidden; border-radius: 50%;">
                                            <img style="width: 100%; height: 100%; object-fit: cover;" src="{{ $testimonial->image ? asset('storage/' . $testimonial->image) : asset('frontend/assets/images/testimonial/client-0' . (($index % 3) + 1) . '.png') }}" alt="Client Image">
                                        </div>
                                        <div class="client-info">
                                            <h5 class="title">{{ $testimonial->name }}</h5>
                                            <span>{{ $testimonial->position ?? 'Student' }}</span>
                                        </div>
                                    </div>
                                    <div class="description flex-grow-1">
                                        <p class="subtitle-3">{{ $testimonial->message }}</p>
                                        <div class="rating mt--20">
                                            @for($i=0; $i<5; $i++)
                                            <a href="#"><i class="fa fa-star"></i></a>
                                            @endfor
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- End Single Testimonial  -->
                        @empty
                        <div class="col-12 text-center">
                            <p class="text-muted">Belum ada testimoni yang tersedia.</p>
                        </div>
                        @endforelse
                    </div>
                </div>
                
                <script>
                    document.addEventListener("DOMContentLoaded", function() {
                        const slider = document.querySelector('.testimonial-scroll-wrapper');
                        if(!slider) return;
                        
                        let isDown = false;
                        let startX;
                        let scrollLeft;
                        let autoScroll;

                        // Start auto scroll
                        function startAutoScroll() {
                            autoScroll = setInterval(() => {
                                const cardWidth = slider.querySelector('.col-testimonial').offsetWidth;
                                if(slider.scrollLeft >= (slider.scrollWidth - slider.clientWidth - 50)){
                                    // Reset to start if near the end
                                    slider.scrollTo({ top: 0, left: 0, behavior: 'auto' });
                                } else {
                                    // Scroll to next card
                                    slider.scrollBy({ top: 0, left: cardWidth, behavior: 'smooth' });
                                }
                            }, 3500); // 3.5 seconds
                        }

                        // Stop on interaction
                        function stopAutoScroll() {
                            clearInterval(autoScroll);
                        }

                        slider.addEventListener('mouseenter', stopAutoScroll);
                        slider.addEventListener('mouseleave', startAutoScroll);
                        slider.addEventListener('touchstart', stopAutoScroll, {passive: true});
                        slider.addEventListener('touchend', startAutoScroll, {passive: true});

                        startAutoScroll();
                    });
                </script>
            </div>
        </div>
        <!-- End Testimonial Area -->