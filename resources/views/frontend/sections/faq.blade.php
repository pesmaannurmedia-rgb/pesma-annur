        <!-- Start Accordion Area -->
        <div class="rbt-accordion-area bg-color-white rbt-section-gap">
            <div class="container">
                <div class="row row--30 mt_dec--30">
                    <div class="col-lg-6 mt--30">
                        <div class="section-title mb--50">
                            <span class="subtitle bg-primary-opacity">{{ $section->subtitle ?? 'Question & Answer' }}</span>
                            <h2 class="title w-600">{!! $section->title ?? 'I Have Been Teaching The Quran For <span class="theme-gradient">20 Years</span>' !!}</h2>
                        </div>
                        <div class="rbt-accordion-style rbt-accordion-01 accordion">
                            <div class="accordion" id="accordionExample{{ $section->id }}">

                                @php
                                   $faqs = [];
                                   if (class_exists('\App\Models\Faq')) {
                                       $faqs = \App\Models\Faq::where('is_active', true)->limit(5)->get();
                                   }
                                @endphp

                                @forelse($faqs as $index => $faq)
                                <div class="accordion-item card">
                                    <h2 class="accordion-header card-header" id="heading{{ $faq->id }}">
                                        <button class="accordion-button {{ $index == 0 ? '' : 'collapsed' }}" type="button" data-bs-toggle="collapse" data-bs-target="#collapse{{ $faq->id }}" aria-expanded="{{ $index == 0 ? 'true' : 'false' }}" aria-controls="collapse{{ $faq->id }}">
                                            {{ $faq->question }}
                                        </button>
                                    </h2>
                                    <div id="collapse{{ $faq->id }}" class="accordion-collapse collapse {{ $index == 0 ? 'show' : '' }}" aria-labelledby="heading{{ $faq->id }}" data-bs-parent="#accordionExample{{ $section->id }}">
                                        <div class="accordion-body card-body">
                                            {!! $faq->answer !!}
                                        </div>
                                    </div>
                                </div>
                                @empty
                                <div class="accordion-item card">
                                    <h2 class="accordion-header card-header" id="headingOne">
                                        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                            What is Histudy ? How does it work?
                                        </button>
                                    </h2>
                                    <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#accordionExample{{ $section->id }}">
                                        <div class="accordion-body card-body">
                                            <p class="mb--15">You can run Histudy easily. Any School, University, College
                                                can be use this
                                                histudy education template for their educational purpose. A university can
                                                be success you.</p>
                                        </div>
                                    </div>
                                </div>
                                @endforelse
                                
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 mt--30">
                        <div class="accordion-thumbnail">
                            <div class="moon">
                                <img src="{{ asset('frontend/assets/images/shape/faq-moon.png') }}" alt="Moon">
                            </div>
                            <div class="shape">
                                <img src="{{ asset('frontend/assets/images/shape/a-dubble-shape.png') }}" alt="Shape">
                            </div>
                            <div class="thumb-1">
                                <img data-parallax='{"x": 0, "y": -30}' src="{{ $section->image ? asset('storage/' . $section->image) : asset('frontend/assets/images/others/faq-01.png') }}" alt="Thumbnail">
                            </div>
                            <div class="thumb-2">
                                <img data-parallax='{"x": 0, "y": 30}' src="{{ $section->image2 ? asset('storage/' . $section->image2) : asset('frontend/assets/images/others/faq-02.png') }}" alt="Thumbnail">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- End Accordion Area -->