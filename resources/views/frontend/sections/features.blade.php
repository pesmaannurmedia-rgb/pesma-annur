        <!-- Start Feature Area -->
        <div class="rbt-feature-area rbt-section-gap3Top">
            <div class="container">
                @if($section->title || $section->subtitle)
                <div class="row mb--40">
                    <div class="col-lg-12">
                        <div class="section-title text-center">
                            @if($section->subtitle)
                            <span class="subtitle bg-primary-opacity">{{ $section->subtitle }}</span>
                            @endif
                            @if($section->title)
                            <h2 class="title w-600">{!! $section->title !!}</h2>
                            @endif
                        </div>
                    </div>
                </div>
                @endif
                <div class="row g-5">
                    @php
                        // Colors array to loop through them like template if needed
                        $colors = ['bg-color-primary', 'bg-color-secondary', 'bg-color-pink', 'bg-color-primary-opacity'];
                    @endphp
                    @foreach($section->items as $index => $item)
                    <!-- card single item -->
                    <div class="col-lg-4 col-md-6 col-12">
                        <div class="rbt-feature-card-two">
                            <div class="feature-body">
                                <div class="icon {{ $colors[$index % count($colors)] }}">
                                    <i class="{{ $item->icon ?? 'feather-heart' }}"></i>
                                </div>
                                <h5 class="title w-500 mb--10 mt--15">{{ $item->title }}</h5>
                                <p class="description">{{ $item->description }}</p>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
        <!-- End Feature Area -->