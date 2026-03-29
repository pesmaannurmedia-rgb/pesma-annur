@php
    $galleries = \App\Models\Gallery::where('is_active', true)->latest()->take(6)->get();
    // Use section->items if they exist, otherwise fallback to global galleries
    $items = $section->items->count() > 0 ? $section->items : $galleries;
@endphp

<div class="rbt-gallery-area {{ $section->css_class ?? 'rbt-section-gap' }}">
    <div class="container mb--60">
        <div class="row">
            <div class="col-lg-12">
                <div class="section-title text-center">
                    <span class="subtitle bg-primary-opacity">{{ $section->subtitle ?? 'Our Gallery' }}</span>
                    <h2 class="title">{{ $section->title ?? 'Explore Our Memories' }}</h2>
                    <p class="description mt--20">{{ $section->description ?? 'A visual journey through our activities and events.' }}</p>
                </div>
            </div>
        </div>
    </div>
    
    <div class="row g-0 parent-gallery-container">
        @forelse($items as $item)
            @php
                $imageUrl = isset($item->image) && !empty($item->image) ? asset('storage/' . $item->image) : asset('frontend/assets/images/gallery/gallery-0' . ($loop->iteration % 9 + 1) . '.jpg');
            @endphp
            <a href="{{ $imageUrl }}" class="child-gallery-single col-lg-2 col-md-4 col-sm-6 col-6">
                <div class="rbt-gallery">
                    <img class="w-100" src="{{ $imageUrl }}" alt="{{ $item->title ?? 'Gallery Image' }}">
                </div>
            </a>
        @empty
            <div class="col-12 py-5 text-center">
                <i class="feather-image fs-1 text-muted d-block mb-3"></i>
                <h5 class="text-muted">Belum ada foto di galeri.</h5>
                <p class="text-muted">Silakan tambahkan foto melalui dasbor Admin > Manajemen Konten > Galeri.</p>
            </div>
        @endforelse
    </div>
</div>
