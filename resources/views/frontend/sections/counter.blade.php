{{-- Stats / Counter Section - Using Template's rbt-counterup styles --}}
{{-- Each section item: title = label, description = angka (e.g. "250"), icon = feather icon class --}}
<div class="rbt-counterup-area rbt-section-gap bg-color-white">
    <div class="container">
        @if($section->title || $section->subtitle)
        <div class="row mb--40">
            <div class="col-lg-12 text-center">
                @if($section->subtitle)
                    <span class="subtitle bg-primary-opacity" style="display:inline-block; padding:6px 20px; border-radius:20px; font-size:13px; text-transform:uppercase; letter-spacing:2px; font-weight:600; color:var(--color-primary, #2f57ef); margin-bottom:10px;">{{ $section->subtitle }}</span>
                @endif
                @if($section->title)
                    <h2 class="title">{!! $section->title !!}</h2>
                @endif
            </div>
        </div>
        @endif

        <div class="row g-5 hanger-line justify-content-center">
            @foreach($section->items as $item)
            <div class="col-lg-3 col-md-6 col-sm-6 col-12 {{ $loop->index >= 2 ? 'mt_md--30' : '' }}">
                <div class="rbt-counterup border-bottom-gradient" data-sal="slide-up" data-sal-delay="{{ $loop->index * 100 }}" data-sal-duration="800">
                    @if($item->icon)
                    <div class="top-circle-shape {{ ['', 'border-color-secondary', 'border-color-pink', 'border-color-coral'][$loop->index % 4] }}"></div>
                    <div class="inner">
                        <div class="rbt-round-icon">
                            <i class="{{ $item->icon }}" style="font-size: 28px; color: var(--color-primary);"></i>
                        </div>
                    @else
                    <div class="inner">
                    @endif
                        <div class="content">
                            @php
                                $number = preg_replace('/[^0-9]/', '', $item->description ?? '0');
                                $hasSuffix = preg_match('/\+/', $item->description ?? '');
                            @endphp
                            <h2 class="counter {{ $hasSuffix ? '' : 'without-icon' }}">
                                <span class="odometer" data-count="{{ $number }}">0</span>
                            </h2>
                            <span class="subtitle">{{ $item->title }}</span>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    var observer = new IntersectionObserver(function(entries) {
        entries.forEach(function(entry) {
            if (entry.isIntersecting) {
                var el = entry.target;
                var count = el.getAttribute('data-count');
                if (count) {
                    el.innerHTML = count;
                }
                observer.unobserve(el);
            }
        });
    }, { threshold: 0.3 });
    document.querySelectorAll('.odometer').forEach(function(el) {
        observer.observe(el);
    });
});
</script>
@endpush
