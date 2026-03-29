@php($bodyClass = 'rbt-header-sticky')
@extends('frontend.layouts.app')

@section('meta_title', 'Pencarian: ' . $query)

@section('content')
<!-- Breadcrumb -->
<div class="rbt-breadcrumb-default ptb--100 ptb_md--50 ptb_sm--30 bg-gradient-1">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="breadcrumb-inner text-center">
                    <h2 class="title">Hasil Pencarian</h2>
                    <ul class="page-list">
                        <li class="rbt-breadcrumb-item"><a href="/">Beranda</a></li>
                        <li><div class="icon-right"><i class="feather-chevron-right"></i></div></li>
                        <li class="rbt-breadcrumb-item active">Pencarian</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="rbt-section-gap">
    <div class="container">
        <!-- Search Form -->
        <div class="row mb--40">
            <div class="col-lg-8 offset-lg-2">
                <form action="{{ url('/cari') }}" method="GET">
                    <div class="rbt-search-style-1 d-flex" style="border: 2px solid #e5e5e5; border-radius: 50px; overflow: hidden;">
                        <input type="text" name="q" value="{{ $query }}" placeholder="Cari artikel, program, produk, FAQ..."
                               class="form-control border-0 shadow-none" style="padding: 15px 25px; font-size: 16px;">
                        <button type="submit" class="btn btn-gradient px-4" style="border-radius: 0 50px 50px 0;">
                            <i class="feather-search"></i> Cari
                        </button>
                    </div>
                </form>
            </div>
        </div>

        @if(!empty($query))
        <!-- Results Info -->
        <div class="row mb--30">
            <div class="col-12">
                <p class="text-muted">
                    @if($totalResults > 0)
                        Ditemukan <strong>{{ $totalResults }}</strong> hasil untuk "<strong>{{ $query }}</strong>"
                    @else
                        Tidak ditemukan hasil untuk "<strong>{{ $query }}</strong>"
                    @endif
                </p>
            </div>
        </div>

        @if($totalResults > 0)
        <div class="row g-5">
            @foreach($results as $result)
            <div class="col-lg-6 col-md-6 col-12">
                <div class="rbt-card variation-01 rbt-hover card-list-2 shadow-sm" style="border-radius: 12px; overflow: hidden;">
                    <div class="rbt-card-body p-4">
                        <div class="d-flex align-items-start">
                            @if(isset($result->image) && $result->image)
                            <div class="me-3 flex-shrink-0">
                                <img src="{{ asset('storage/' . $result->image) }}" alt="{{ $result->title }}"
                                     style="width: 80px; height: 80px; object-fit: cover; border-radius: 8px;">
                            </div>
                            @endif
                            <div class="flex-grow-1">
                                <span class="badge bg-soft-primary text-primary mb-2" style="font-size: 11px; padding: 4px 10px; border-radius: 20px;">
                                    {{ $result->type }}
                                </span>
                                <h5 class="mb-2">
                                    <a href="{{ $result->url }}" class="text-dark">
                                        {!! preg_replace('/(' . preg_quote($query, '/') . ')/i', '<mark>$1</mark>', e($result->title)) !!}
                                    </a>
                                </h5>
                                @if(isset($result->excerpt) && $result->excerpt)
                                <p class="text-muted mb-0" style="font-size: 14px; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                                    {{ \Illuminate\Support\Str::limit(strip_tags($result->excerpt), 150) }}
                                </p>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        @else
        <div class="row">
            <div class="col-12 text-center py-5">
                <div class="mb-4">
                    <i class="feather-search" style="font-size: 60px; color: #ddd;"></i>
                </div>
                <h4 class="text-muted">Tidak ada hasil ditemukan</h4>
                <p class="text-muted">Coba gunakan kata kunci lain atau periksa ejaan Anda.</p>
                <a href="/" class="rbt-btn btn-gradient btn-sm radius-round mt--10">Kembali ke Beranda</a>
            </div>
        </div>
        @endif
        @endif
    </div>
</div>
@endsection
