@php
    $activities = \App\Models\Activity::where('is_active', true)->latest()->take(3)->get();
    $items = $section->items->count() > 0 ? $section->items : $activities;
@endphp

<div class="rbt-counterup-area {{ $section->css_class ?? 'rbt-section-gap' }}">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="section-title text-center mb--60">
                    <span class="subtitle bg-primary-opacity">{{ $section->subtitle ?? 'Our Activities' }}</span>
                    <h2 class="title">{{ $section->title ?? 'Upcoming & Recent Events' }}</h2>
                    <p class="description mt--20">{{ $section->description ?? 'Join us in our upcoming events or see what we have been up to.' }}</p>
                </div>
            </div>
        </div>

        <div class="row g-5">
            @foreach($items as $item)
                @php
                    $imageUrl = isset($item->image) && !empty($item->image) ? asset('storage/' . $item->image) : asset('assets/images/event/grid-type-0' . ($loop->iteration % 6 + 1) . '.jpg');
                    $date = isset($item->date) && !empty($item->date) ? \Carbon\Carbon::parse($item->date) : now();
                @endphp
                <div class="col-lg-4 col-md-6 col-12">
                    <div class="rbt-card event-grid-card variation-01 rbt-hover">
                        <div class="rbt-card-img">
                            <a href="{{ isset($item->slug) ? route('page.dynamic', $item->slug) : '#' }}">
                                <img src="{{ $imageUrl }}" alt="{{ $item->title ?? 'Activity Image' }}">
                                <div class="rbt-badge-3 bg-white">
                                    <span>{{ $date->format('d M') }}</span>
                                    <span>{{ $date->format('Y') }}</span>
                                </div>
                            </a>
                        </div>
                        <div class="rbt-card-body">
                            <ul class="rbt-meta">
                                <li><i class="feather-map-pin"></i>{{ $item->location ?? 'Main Campus' }}</li>
                                <li><i class="feather-clock"></i>{{ $date->format('h:i a') }}</li>
                            </ul>
                            <h4 class="rbt-card-title">
                                <a href="{{ isset($item->slug) ? route('page.dynamic', $item->slug) : '#' }}">{{ $item->title ?? 'Activity Name' }}</a>
                            </h4>

                            <div class="read-more-btn">
                                <a class="rbt-btn btn-border hover-icon-reverse btn-sm radius-round" href="{{ isset($item->slug) ? route('page.dynamic', $item->slug) : '#' }}">
                                    <span class="icon-reverse-wrapper">
                                        <span class="btn-text">Read More</span>
                                        <span class="btn-icon"><i class="feather-arrow-right"></i></span>
                                        <span class="btn-icon"><i class="feather-arrow-right"></i></span>
                                    </span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
