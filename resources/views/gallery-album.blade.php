@extends('frontend.layouts.app')

@section('meta_title', $album->title . ' - Galeri')
@section('meta_description', $album->description ?? 'Galeri foto ' . $album->title)

@section('content')
{{-- Breadcrumb --}}
<div class="rbt-breadcrumb-default rbt-breadcrumb-style-3">
    <div class="breadcrumb-inner">
        <img src="{{ asset('frontend/assets/images/bg/bg-image-10.jpg') }}" alt="Gallery">
    </div>
    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                <div class="content text-start">
                    <ul class="page-list">
                        <li class="rbt-breadcrumb-item"><a href="/">Beranda</a></li>
                        <li><div class="icon-right"><i class="feather-chevron-right"></i></div></li>
                        <li class="rbt-breadcrumb-item"><a href="{{ url('/galeri') }}">Galeri</a></li>
                        <li><div class="icon-right"><i class="feather-chevron-right"></i></div></li>
                        <li class="rbt-breadcrumb-item active">{{ $album->title }}</li>
                    </ul>
                    <h2 class="title">{{ $album->title }}</h2>
                    @if($album->description)
                    <p class="description">{{ $album->description }}</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Lightbox CSS --}}
<style>
    .gallery-lightbox-overlay {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(0,0,0,0.92);
        z-index: 9999;
        align-items: center;
        justify-content: center;
    }
    .gallery-lightbox-overlay.active { display: flex; }
    .gallery-lightbox-overlay img {
        max-width: 90vw;
        max-height: 85vh;
        object-fit: contain;
        border-radius: 8px;
        box-shadow: 0 10px 40px rgba(0,0,0,0.5);
    }
    .lb-close {
        position: absolute; top: 20px; right: 30px;
        color: #fff; font-size: 32px; cursor: pointer;
        background: rgba(255,255,255,0.15); width: 44px; height: 44px;
        border-radius: 50%; display: flex; align-items: center; justify-content: center;
        transition: background 0.3s;
        border: none;
    }
    .lb-close:hover { background: rgba(255,255,255,0.3); }
    .lb-nav {
        position: absolute; top: 50%; transform: translateY(-50%);
        color: #fff; font-size: 28px; cursor: pointer;
        background: rgba(255,255,255,0.15); width: 50px; height: 50px;
        border-radius: 50%; display: flex; align-items: center; justify-content: center;
        transition: background 0.3s;
        border: none;
    }
    .lb-nav:hover { background: rgba(255,255,255,0.3); }
    .lb-prev { left: 20px; }
    .lb-next { right: 20px; }
    .lb-caption {
        position: absolute; bottom: 20px; left: 50%; transform: translateX(-50%);
        color: rgba(255,255,255,0.9); font-size: 15px; text-align: center;
        background: rgba(0,0,0,0.5); padding: 8px 24px; border-radius: 30px;
    }
    .lb-counter {
        position: absolute; top: 24px; left: 30px;
        color: rgba(255,255,255,0.7); font-size: 14px;
    }
    .gallery-photo-card {
        border-radius: 10px; overflow: hidden; cursor: pointer; position: relative;
        transition: transform 0.3s, box-shadow 0.3s;
    }
    .gallery-photo-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.15);
    }
    .gallery-photo-card img {
        width: 100%; height: 200px; object-fit: cover; display: block;
        transition: transform 0.4s;
    }
    .gallery-photo-card:hover img { transform: scale(1.05); }
</style>

{{-- Photo Grid --}}
<div class="rbt-section-gap">
    <div class="container">
        <div class="row mb--30">
            <div class="col-12 d-flex justify-content-between align-items-center">
                <p class="text-muted mb-0">
                    <i class="feather-image"></i> {{ $galleries->total() }} foto dalam album ini
                </p>
                <a href="{{ url('/galeri') }}" class="rbt-btn btn-sm btn-border">
                    <i class="feather-arrow-left"></i> Semua Album
                </a>
            </div>
        </div>

        <div class="row g-3">
            @forelse($galleries as $index => $gallery)
            <div class="col-lg-3 col-md-4 col-sm-6 col-6">
                <div class="gallery-photo-card" 
                     onclick="openLightbox({{ $index }})" 
                     data-src="{{ asset('storage/' . $gallery->image) }}"
                     data-title="{{ $gallery->title ?? '' }}">
                    <img src="{{ asset('storage/' . $gallery->image) }}" alt="{{ $gallery->title ?? 'Foto Galeri' }}">
                    @if($gallery->title)
                    <div style="position: absolute; bottom: 0; left: 0; right: 0; padding: 8px 12px; background: linear-gradient(transparent, rgba(0,0,0,0.65)); color: #fff; font-size: 12px;">
                        {{ $gallery->title }}
                    </div>
                    @endif
                </div>
            </div>
            @empty
            <div class="col-12 py-5 text-center">
                <i class="feather-image" style="font-size: 48px; color: #ccc;"></i>
                <h5 class="text-muted mt-3">Album ini belum memiliki foto.</h5>
            </div>
            @endforelse
        </div>

        @if($galleries->hasPages())
        <div class="row mt--40">
            <div class="col-12 d-flex justify-content-center">
                {{ $galleries->links('pagination::bootstrap-5') }}
            </div>
        </div>
        @endif
    </div>
</div>

{{-- Lightbox Overlay --}}
<div class="gallery-lightbox-overlay" id="galleryLightbox">
    <span class="lb-counter" id="lbCounter"></span>
    <button class="lb-close" onclick="closeLightbox()"><i class="feather-x"></i></button>
    <button class="lb-nav lb-prev" onclick="navLightbox(-1)"><i class="feather-chevron-left"></i></button>
    <button class="lb-nav lb-next" onclick="navLightbox(1)"><i class="feather-chevron-right"></i></button>
    <img id="lbImage" src="" alt="">
    <div class="lb-caption" id="lbCaption"></div>
</div>

{{-- Lightbox JS --}}
<script>
    var lbImages = [];
    var lbCurrent = 0;

    document.addEventListener('DOMContentLoaded', function() {
        var cards = document.querySelectorAll('.gallery-photo-card');
        cards.forEach(function(card) {
            lbImages.push({
                src: card.getAttribute('data-src'),
                title: card.getAttribute('data-title') || ''
            });
        });
    });

    function openLightbox(idx) {
        lbCurrent = idx;
        showLightboxImage();
        document.getElementById('galleryLightbox').classList.add('active');
        document.body.style.overflow = 'hidden';
    }

    function closeLightbox() {
        document.getElementById('galleryLightbox').classList.remove('active');
        document.body.style.overflow = '';
    }

    function navLightbox(dir) {
        lbCurrent += dir;
        if (lbCurrent < 0) lbCurrent = lbImages.length - 1;
        if (lbCurrent >= lbImages.length) lbCurrent = 0;
        showLightboxImage();
    }

    function showLightboxImage() {
        var item = lbImages[lbCurrent];
        document.getElementById('lbImage').src = item.src;
        document.getElementById('lbCaption').textContent = item.title;
        document.getElementById('lbCaption').style.display = item.title ? 'block' : 'none';
        document.getElementById('lbCounter').textContent = (lbCurrent + 1) + ' / ' + lbImages.length;
    }

    // Keyboard navigation
    document.addEventListener('keydown', function(e) {
        var lb = document.getElementById('galleryLightbox');
        if (!lb.classList.contains('active')) return;
        if (e.key === 'Escape') closeLightbox();
        if (e.key === 'ArrowLeft') navLightbox(-1);
        if (e.key === 'ArrowRight') navLightbox(1);
    });

    // Click overlay to close
    document.getElementById('galleryLightbox').addEventListener('click', function(e) {
        if (e.target === this) closeLightbox();
    });

    // Touch swipe support
    (function() {
        var lb = document.getElementById('galleryLightbox');
        var startX = 0;
        lb.addEventListener('touchstart', function(e) { startX = e.touches[0].clientX; });
        lb.addEventListener('touchend', function(e) {
            var diff = startX - e.changedTouches[0].clientX;
            if (Math.abs(diff) > 50) {
                navLightbox(diff > 0 ? 1 : -1);
            }
        });
    })();
</script>
@endsection
