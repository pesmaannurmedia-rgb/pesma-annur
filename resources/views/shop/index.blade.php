@extends('frontend.layouts.app')

@section('meta_title', 'Katalog Produk & Layanan')

@section('content')
<!-- Start breadcrumb Area -->
<div class="rbt-breadcrumb-default ptb--100 ptb_md--50 ptb_sm--30 bg-gradient-1">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="breadcrumb-inner text-center">
                    <h2 class="title">Katalog Produk</h2>
                    <ul class="page-list">
                        <li class="rbt-breadcrumb-item"><a href="{{ url('/') }}">Beranda</a></li>
                        <li>
                            <div class="icon-right"><i class="feather-chevron-right"></i></div>
                        </li>
                        <li class="rbt-breadcrumb-item active">Produk</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- End Breadcrumb Area -->

<div class="rbt-shop-area rbt-section-gap bg-color-white">
    <div class="container">
        <div class="row g-5">
            @forelse($products as $product)
            <!-- Start Single Product  -->
            <div class="col-lg-3 col-md-4 col-sm-6 col-12">
                <div class="rbt-card variation-01 rbt-hover">
                    <div class="rbt-card-img">
                        <a href="{{ route('shop.show', $product->slug) }}">
                            @if($product->image)
                                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" style="object-fit:contain; background-color: #f8f9fa; height: 200px; width: 100%;">
                            @else
                                <img src="{{ asset('frontend/assets/images/course/quran-course-01.jpg') }}" alt="{{ $product->name }}" style="object-fit:contain; background-color: #f8f9fa; height: 200px; width: 100%;">
                            @endif
                        </a>
                    </div>
                    <div class="rbt-card-body">
                        <div class="rbt-card-top">
                            <div class="rbt-bookmark-btn">
                                <a class="rbt-round-btn" title="Bookmark" href="#"><i class="feather-bookmark"></i></a>
                            </div>
                        </div>
                        <h4 class="rbt-card-title"><a href="{{ route('shop.show', $product->slug) }}">{{ $product->name }}</a>
                        </h4>
                        <div class="rbt-card-bottom">
                            <div class="rbt-price">
                                @if($product->discount_price > 0 && $product->discount_price < $product->price)
                                    <span class="current-price">Rp {{ number_format($product->discount_price, 0, ',', '.') }}</span>
                                    <span class="off-price">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                                @else
                                    <span class="current-price">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                                @endif
                            </div>
                            <a class="rbt-btn-link" href="{{ route('shop.show', $product->slug) }}">Lihat Detail<i class="feather-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
            </div>
            <!-- End Single Product  -->
            @empty
            <div class="col-12">
                <div class="text-center w-100 py-5">
                    <i class="feather-box display-1 text-muted mb-3"></i>
                    <h4 class="fw-bold">Belum Ada Produk</h4>
                    <p class="text-muted">Katalog toko sedang dalam persiapan. Harap kembali lagi nanti.</p>
                </div>
            </div>
            @endforelse
        </div>
        
        <!-- Pagination -->
        @if($products->hasPages())
        <div class="row">
            <div class="col-lg-12 mt--60">
                <nav>
                    {{ $products->links('pagination::bootstrap-5') }}
                </nav>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
