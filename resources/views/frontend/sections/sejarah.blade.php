{{-- Sejarah / History Timeline Section --}}
<style>
    .sejarah-area {
        position: relative;
        padding: 80px 0 100px;
        background: linear-gradient(180deg, #f8f9fa 0%, #ffffff 30%, #ffffff 70%, #f8f9fa 100%);
        overflow: hidden;
    }
    .sejarah-area::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, transparent, var(--color-primary, #2f57ef), var(--color-secondary, #e74c3c), transparent);
    }

    /* Section Header */
    .sejarah-header {
        text-align: center;
        margin-bottom: 60px;
        position: relative;
    }
    .sejarah-header .subtitle {
        display: inline-block;
        font-size: 14px;
        font-weight: 600;
        letter-spacing: 2px;
        text-transform: uppercase;
        color: var(--color-primary, #2f57ef);
        background: rgba(47, 87, 239, 0.08);
        padding: 8px 24px;
        border-radius: 50px;
        margin-bottom: 20px;
    }
    .sejarah-header .title {
        font-size: 42px;
        font-weight: 700;
        color: var(--color-heading, #192335);
        margin-bottom: 16px;
        line-height: 1.3;
    }
    .sejarah-header .description {
        max-width: 700px;
        margin: 0 auto;
        font-size: 17px;
        line-height: 1.8;
        color: var(--color-body, #6b7385);
        text-align: justify;
    }

    /* Image Gallery Row */
    .sejarah-images {
        margin-bottom: 70px;
    }
    .sejarah-img-wrapper {
        position: relative;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 10px 40px rgba(0,0,0,0.08);
        transition: all 0.4s cubic-bezier(.25,.8,.25,1);
        height: 280px;
    }
    .sejarah-img-wrapper:hover {
        transform: translateY(-6px);
        box-shadow: 0 20px 50px rgba(0,0,0,0.14);
    }
    .sejarah-img-wrapper img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.6s ease;
    }
    .sejarah-img-wrapper:hover img {
        transform: scale(1.05);
    }
    .sejarah-img-wrapper .img-overlay {
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        padding: 20px;
        background: linear-gradient(transparent, rgba(0,0,0,0.6));
        color: #fff;
        font-size: 14px;
        font-weight: 500;
    }

    /* Timeline */
    .sejarah-timeline {
        position: relative;
        padding: 0 0 0 0;
    }
    .sejarah-timeline::before {
        content: '';
        position: absolute;
        left: 50%;
        transform: translateX(-50%);
        top: 0;
        bottom: 0;
        width: 3px;
        background: linear-gradient(180deg, var(--color-primary, #2f57ef), var(--color-secondary, #e74c3c));
        border-radius: 3px;
    }

    .timeline-item {
        position: relative;
        margin-bottom: 60px;
        display: flex;
        align-items: flex-start;
    }
    .timeline-item:last-child {
        margin-bottom: 0;
    }

    .timeline-item .timeline-dot {
        position: absolute;
        left: 50%;
        transform: translateX(-50%);
        width: 20px;
        height: 20px;
        border-radius: 50%;
        background: var(--color-primary, #2f57ef);
        border: 4px solid #fff;
        box-shadow: 0 0 0 4px rgba(47, 87, 239, 0.2);
        z-index: 2;
        top: 30px;
        transition: all 0.3s ease;
    }
    .timeline-item:hover .timeline-dot {
        transform: translateX(-50%) scale(1.3);
        box-shadow: 0 0 0 8px rgba(47, 87, 239, 0.15);
    }

    .timeline-item .timeline-content {
        width: 45%;
        background: #ffffff;
        border-radius: 16px;
        padding: 35px 30px;
        box-shadow: 0 4px 25px rgba(0,0,0,0.06);
        border: 1px solid rgba(0,0,0,0.04);
        transition: all 0.4s cubic-bezier(.25,.8,.25,1);
        position: relative;
    }
    .timeline-item .timeline-content::after {
        content: '';
        position: absolute;
        top: 32px;
        width: 0;
        height: 0;
        border: 10px solid transparent;
    }
    .timeline-item:nth-child(odd) .timeline-content {
        margin-right: auto;
    }
    .timeline-item:nth-child(odd) .timeline-content::after {
        right: -20px;
        border-left-color: #ffffff;
    }
    .timeline-item:nth-child(even) .timeline-content {
        margin-left: auto;
    }
    .timeline-item:nth-child(even) .timeline-content::after {
        left: -20px;
        border-right-color: #ffffff;
    }

    .timeline-item .timeline-content:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 40px rgba(0,0,0,0.1);
    }

    .timeline-content .timeline-year {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        font-size: 13px;
        font-weight: 700;
        letter-spacing: 1px;
        text-transform: uppercase;
        color: #fff;
        background: linear-gradient(135deg, var(--color-primary, #2f57ef), var(--color-secondary, #e74c3c));
        padding: 6px 16px;
        border-radius: 50px;
        margin-bottom: 16px;
    }
    .timeline-content .timeline-year i {
        font-size: 14px;
    }

    .timeline-content h3 {
        font-size: 22px;
        font-weight: 700;
        color: var(--color-heading, #192335);
        margin-bottom: 14px;
        line-height: 1.4;
    }
    .timeline-content p {
        font-size: 15px;
        line-height: 1.85;
        color: var(--color-body, #6b7385);
        margin-bottom: 0;
        text-align: justify;
    }
    .timeline-content p + p {
        margin-top: 14px;
    }

    /* Decorative Icon */
    .timeline-content .section-icon {
        width: 50px;
        height: 50px;
        border-radius: 12px;
        background: rgba(47, 87, 239, 0.08);
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 18px;
        transition: all 0.3s ease;
    }
    .timeline-content .section-icon i {
        font-size: 22px;
        color: var(--color-primary, #2f57ef);
    }
    .timeline-item:hover .section-icon {
        background: var(--color-primary, #2f57ef);
    }
    .timeline-item:hover .section-icon i {
        color: #fff;
    }

    /* Mobile Responsive */
    @media (max-width: 991px) {
        .sejarah-timeline::before {
            left: 24px;
        }
        .timeline-item .timeline-dot {
            left: 24px;
        }
        .timeline-item .timeline-content {
            width: calc(100% - 70px);
            margin-left: auto !important;
            margin-right: 0 !important;
        }
        .timeline-item:nth-child(odd) .timeline-content::after,
        .timeline-item:nth-child(even) .timeline-content::after {
            left: -20px;
            right: auto;
            border-left-color: transparent;
            border-right-color: #ffffff;
        }
        .sejarah-header .title {
            font-size: 30px;
        }
        .sejarah-img-wrapper {
            height: 200px;
            margin-bottom: 20px;
        }
    }
    @media (max-width: 576px) {
        .sejarah-area {
            padding: 50px 0 60px;
        }
        .sejarah-header {
            margin-bottom: 40px;
        }
        .sejarah-header .title {
            font-size: 26px;
        }
        .sejarah-header .description {
            font-size: 15px;
        }
        .timeline-content h3 {
            font-size: 18px;
        }
        .timeline-content p {
            font-size: 14px;
        }
        .timeline-item .timeline-content {
            padding: 25px 20px;
        }
        .timeline-item {
            margin-bottom: 40px;
        }
    }

    /* Fade-in animation */
    .sejarah-fade-in {
        opacity: 0;
        transform: translateY(30px);
        transition: opacity 0.6s ease, transform 0.6s ease;
    }
    .sejarah-fade-in.is-visible {
        opacity: 1;
        transform: translateY(0);
    }
</style>

<!-- Start Sejarah / History Area -->
<div class="sejarah-area">
    <div class="container">

        {{-- Section Header --}}
        <div class="sejarah-header sejarah-fade-in">
            @if($section->subtitle)
                <span class="subtitle">{{ $section->subtitle }}</span>
            @endif
            @if($section->title)
                <h2 class="title">{!! $section->title !!}</h2>
            @endif
            @if($section->content && !$section->items->count())
                <p class="description">{!! Str::limit(strip_tags($section->content), 200) !!}</p>
            @endif
        </div>

        {{-- Optional Featured Images (from image, image2, image3) --}}
        @if($section->image || $section->image2 || $section->image3)
        <div class="sejarah-images sejarah-fade-in">
            <div class="row g-4">
                @if($section->image)
                <div class="{{ ($section->image2 || $section->image3) ? 'col-lg-6' : 'col-lg-12' }}">
                    <div class="sejarah-img-wrapper" style="{{ ($section->image2 || $section->image3) ? '' : 'height:360px;' }}">
                        <img src="{{ asset('storage/' . $section->image) }}" alt="Pesma An-Nur">
                    </div>
                </div>
                @endif
                @if($section->image2)
                <div class="col-lg-{{ $section->image3 ? '3' : '6' }}">
                    <div class="sejarah-img-wrapper">
                        <img src="{{ asset('storage/' . $section->image2) }}" alt="Pesma An-Nur">
                    </div>
                </div>
                @endif
                @if($section->image3)
                <div class="col-lg-3">
                    <div class="sejarah-img-wrapper">
                        <img src="{{ asset('storage/' . $section->image3) }}" alt="Pesma An-Nur">
                    </div>
                </div>
                @endif
            </div>
        </div>
        @endif

        {{-- Timeline from Section Items --}}
        @if($section->items->count())
        <div class="sejarah-timeline">
            @php
                $icons = ['feather-book-open', 'feather-file-text', 'feather-home', 'feather-trending-up', 'feather-users', 'feather-award'];
            @endphp
            @foreach($section->items as $index => $item)
            <div class="timeline-item sejarah-fade-in">
                <div class="timeline-dot"></div>
                <div class="timeline-content">
                    @if($item->subtitle)
                    <span class="timeline-year">
                        <i class="feather-calendar"></i> {{ $item->subtitle }}
                    </span>
                    @endif
                    <div class="section-icon">
                        <i class="{{ $item->icon ?? $icons[$index % count($icons)] }}"></i>
                    </div>
                    <h3>{{ $item->title }}</h3>
                    @if($item->content)
                        {!! $item->content !!}
                    @endif
                </div>
            </div>
            @endforeach
        </div>
        @else
            {{-- Fallback: render content directly (for custom_html style) --}}
            @if($section->content)
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="sejarah-timeline">
                        @php
                            // Parse the content into sections based on h3/h4 headings
                            $rawContent = $section->content;
                            $parts = preg_split('/(<h[34][^>]*>.*?<\/h[34]>)/i', $rawContent, -1, PREG_SPLIT_DELIM_CAPTURE | PREG_SPLIT_NO_EMPTY);
                            $sections = [];
                            $currentTitle = null;
                            $currentBody = '';
                            foreach ($parts as $part) {
                                if (preg_match('/<h[34][^>]*>(.*?)<\/h[34]>/i', $part, $m)) {
                                    if ($currentTitle) {
                                        $sections[] = ['title' => $currentTitle, 'body' => trim($currentBody)];
                                    }
                                    $currentTitle = strip_tags($m[1]);
                                    $currentBody = '';
                                } else {
                                    $currentBody .= $part;
                                }
                            }
                            if ($currentTitle) {
                                $sections[] = ['title' => $currentTitle, 'body' => trim($currentBody)];
                            }
                            $icons = ['feather-book-open', 'feather-file-text', 'feather-home', 'feather-trending-up'];
                        @endphp

                        @if(count($sections) > 0)
                            @foreach($sections as $i => $sec)
                            <div class="timeline-item sejarah-fade-in">
                                <div class="timeline-dot"></div>
                                <div class="timeline-content">
                                    <div class="section-icon">
                                        <i class="{{ $icons[$i % count($icons)] }}"></i>
                                    </div>
                                    <h3>{{ $sec['title'] }}</h3>
                                    <div>{!! $sec['body'] !!}</div>
                                </div>
                            </div>
                            @endforeach
                        @else
                            {{-- No headings found, render as single block --}}
                            <div class="post-content">
                                {!! $rawContent !!}
                            </div>
                        @endif
                    </div>
                </div>
            </div>
            @endif
        @endif

    </div>
</div>
<!-- End Sejarah / History Area -->

<script>
    // Intersection Observer for fade-in animation
    document.addEventListener('DOMContentLoaded', function() {
        const observer = new IntersectionObserver(function(entries) {
            entries.forEach(function(entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.15, rootMargin: '0px 0px -50px 0px' });

        document.querySelectorAll('.sejarah-fade-in').forEach(function(el) {
            observer.observe(el);
        });
    });
</script>
