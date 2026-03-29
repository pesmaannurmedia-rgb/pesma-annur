@extends('frontend.layouts.app')

@section('meta_title', 'Galeri Foto')
@section('meta_description', 'Galeri foto kegiatan dan aktivitas Pesantren Mahasiswa An-Nur')

@push('styles')
<style>
    /* Custom Styling untuk Card Galeri */
    .album-card {
        border-radius: 16px;
        overflow: hidden;
        background: #ffffff;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
        border: 1px solid rgba(0,0,0,0.03);
        transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
        position: relative;
        display: block;
        text-decoration: none !important;
    }
    .album-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 12px 30px rgba(0, 0, 0, 0.12);
    }
    
    .album-img-wrapper {
        height: 250px;
        overflow: hidden;
        position: relative;
    }
    
    .album-img-wrapper img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.6s cubic-bezier(0.165, 0.84, 0.44, 1);
    }
    
    .album-card:hover .album-img-wrapper img {
        transform: scale(1.1);
    }
    
    .album-overlay {
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        height: 50%;
        background: linear-gradient(to top, rgba(0,0,0,0.4) 0%, transparent 100%);
        opacity: 0;
        transition: opacity 0.4s ease;
        z-index: 1;
    }

    .album-card:hover .album-overlay {
        opacity: 1;
    }

    .album-badge {
        position: absolute;
        top: 16px;
        right: 16px;
        background: rgba(255, 255, 255, 0.9);
        color: #1a1a2e;
        padding: 6px 14px;
        border-radius: 30px;
        font-size: 13px;
        font-weight: 700;
        box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        z-index: 2;
        display: flex;
        align-items: center;
        gap: 6px;
        backdrop-filter: blur(4px);
    }

    .album-content {
        padding: 24px 20px;
        position: relative;
        z-index: 2;
        background: #fff;
    }

    .album-title {
        font-size: 19px;
        font-weight: 700;
        color: #1a1a2e;
        margin-bottom: 8px;
        transition: color 0.3s ease;
        line-height: 1.4;
    }

    .album-card:hover .album-title {
        color: var(--color-primary, #007bff);
    }

    .album-desc {
        color: #6b7385;
        font-size: 14px;
        margin: 0;
        line-height: 1.6;
    }

    .empty-gallery {
        background: #f8f9fa;
        border: 2px dashed #e2e5ec;
        border-radius: 16px;
        padding: 60px 20px;
    }
</style>
@endpush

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
                        <li class="rbt-breadcrumb-item active">Galeri</li>
                    </ul>
                    <h2 class="title">Galeri Foto</h2>
                    <p class="description">Koleksi momen berharga dari berbagai kegiatan pesantren.</p>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Album Grid --}}
<div class="rbt-section-gap">
    <div class="container">
        <div class="row g-4">
            @forelse($albums as $album)
            <div class="col-lg-4 col-md-6 col-12">
                <a href="{{ url('/galeri/' . $album->slug) }}" class="album-card">
                    
                    {{-- Logika Gambar (Tidak Diubah) --}}
                    @php
                        $coverUrl = $album->cover_image 
                            ? asset('storage/' . $album->cover_image) 
                            : ($album->galleries->first() 
                                ? asset('storage/' . $album->galleries->first()->image) 
                                : asset('frontend/assets/images/gallery/gallery-01.jpg'));
                    @endphp
                    
                    {{-- Bagian Gambar & Badge --}}
                    <div class="album-img-wrapper">
                        <div class="album-badge">
                            <i class="feather-image"></i> {{ $album->galleries_count }} Foto
                        </div>
                        <img src="{{ $coverUrl }}" alt="{{ $album->title }}">
                        <div class="album-overlay"></div>
                    </div>

                    {{-- Bagian Teks --}}
                    <div class="album-content">
                        <h5 class="album-title">{{ $album->title }}</h5>
                        @if($album->description)
                            <p class="album-desc">{{ Str::limit($album->description, 50) }}</p>
                        @endif
                    </div>
                </a>
            </div>
            @empty
            {{-- Tampilan Kosong (Empty State) yang Lebih Menarik --}}
            <div class="col-12 text-center">
                <div class="empty-gallery">
                    <div class="mb-3">
                        <i class="feather-camera" style="font-size: 56px; color: #cbd5e1;"></i>
                    </div>
                    <h4 class="fw-bold text-dark mb-2">Belum Ada Album</h4>
                    <p class="text-muted mb-0">Koleksi foto dan momen kegiatan akan ditampilkan di sini.<br>Silakan tambahkan album melalui Admin Panel.</p>
                </div>
            </div>
            @endforelse
        </div>
    </div>
</div>
@endsection