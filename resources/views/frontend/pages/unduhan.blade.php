@php($bodyClass = 'rbt-header-sticky')
@extends('frontend.layouts.app')

@section('meta_title', 'Unduhan')
@section('meta_description', 'Download brosur, formulir, panduan, dan dokumen lainnya dari Pesantren Mahasiswa An-Nur.')

@section('content')
<!-- Breadcrumb -->
<div class="rbt-breadcrumb-default ptb--100 ptb_md--50 ptb_sm--30 bg-gradient-1">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="breadcrumb-inner text-center">
                    <h2 class="title">Pusat Unduhan</h2>
                    <ul class="page-list">
                        <li class="rbt-breadcrumb-item"><a href="/">Beranda</a></li>
                        <li><div class="icon-right"><i class="feather-chevron-right"></i></div></li>
                        <li class="rbt-breadcrumb-item active">Unduhan</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="rbt-section-gap">
    <div class="container">
        @if($downloads->isEmpty())
        <div class="text-center py-5">
            <i class="feather-download" style="font-size: 60px; color: #ddd;"></i>
            <h4 class="text-muted mt-3">Belum ada file yang tersedia untuk diunduh.</h4>
            <a href="/" class="rbt-btn btn-gradient btn-sm radius-round mt--10">Kembali ke Beranda</a>
        </div>
        @else
            @foreach($downloads as $categoryKey => $items)
            <div class="mb-5">
                <div class="section-title mb--30">
                    <h4 class="fw-bold">
                        <i class="feather-folder me-2 text-primary"></i>
                        {{ $categories[$categoryKey] ?? ucfirst($categoryKey) }}
                    </h4>
                    <hr class="mt-2">
                </div>

                <div class="row g-4">
                    @foreach($items as $download)
                    <div class="col-lg-6 col-md-6 col-12" data-sal="slide-up" data-sal-delay="{{ $loop->index * 50 }}" data-sal-duration="600">
                        <div class="card border shadow-sm h-100" style="border-radius: 12px; border-color: #eee !important; transition: all 0.3s;">
                            <div class="card-body p-4">
                                <div class="d-flex align-items-start">
                                    <div class="flex-shrink-0 me-3">
                                        <div style="width:48px; height:48px; background: linear-gradient(135deg, #2f57ef15, #b966e715); border-radius: 10px; display:flex; align-items:center; justify-content:center;">
                                            <i class="{{ $download->file_icon }}" style="font-size: 22px; color: #2f57ef;"></i>
                                        </div>
                                    </div>
                                    <div class="flex-grow-1">
                                        <h5 class="mb-1 fw-semibold">{{ $download->title }}</h5>
                                        @if($download->description)
                                        <p class="text-muted mb-2" style="font-size: 14px;">{{ $download->description }}</p>
                                        @endif
                                        <div class="d-flex align-items-center gap-3 mb-3">
                                            <small class="text-muted"><i class="feather-hard-drive me-1"></i>{{ $download->file_size_human }}</small>
                                            <small class="text-muted text-uppercase fw-semibold">{{ strtoupper($download->file_type) }}</small>
                                        </div>
                                        <a href="{{ route('unduhan.download', $download->id) }}" class="rbt-btn btn-gradient btn-xs radius-round">
                                            <i class="feather-download me-1"></i> Unduh
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endforeach
        @endif
    </div>
</div>

<style>
    .card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.08) !important;
    }
</style>
@endsection
