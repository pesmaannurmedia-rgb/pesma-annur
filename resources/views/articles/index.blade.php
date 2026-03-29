@extends('frontend.layouts.app')

@section('meta_title', 'Artikel & Blog')

@section('content')
<div class="rbt-breadcrumb-default ptb--100 ptb_md--50 ptb_sm--30 bg-gradient-1">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="breadcrumb-inner text-center">
                    <h2 class="title">Berita & Artikel</h2>
                    <ul class="page-list">
                        <li class="rbt-breadcrumb-item"><a href="/">Beranda</a></li>
                        <li>
                            <div class="icon-right"><i class="feather-chevron-right"></i></div>
                        </li>
                        <li class="rbt-breadcrumb-item active">Artikel</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Category Filter Section --}}
@if($categories->isNotEmpty())
<div class="rbt-categories-area bg-color-white pt--40 pb--20">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="rbt-category-filter d-flex flex-wrap align-items-center justify-content-center gap-2">
                    {{-- All Articles Pill --}}
                    <a href="{{ route('article.index') }}" 
                       class="rbt-badge-2 {{ !$activeCategory ? 'active-category' : '' }}"
                       style="{{ !$activeCategory ? 'background: var(--color-primary); color: #fff; border-color: var(--color-primary);' : '' }}">
                        <i class="feather-grid me-1"></i> Semua
                        <span class="category-count">{{ $posts->total() > 0 && !$activeCategory ? $posts->total() : '' }}</span>
                    </a>

                    {{-- Category Pills --}}
                    @foreach($categories as $category)
                        @php
                            $isActive = $activeCategory && $activeCategory->id === $category->id;
                        @endphp
                        <a href="{{ route('article.index', ['category' => $category->slug]) }}" 
                           class="rbt-badge-2 {{ $isActive ? 'active-category' : '' }}"
                           style="{{ $isActive ? 'background: var(--color-primary); color: #fff; border-color: var(--color-primary);' : '' }}">
                            {{ $category->name }}
                            @if($category->posts_count > 0)
                                <span class="category-count">({{ $category->posts_count }})</span>
                            @endif
                        </a>
                    @endforeach
                </div>

                @if($activeCategory)
                <div class="text-center mt--15">
                    <p class="mb-0" style="color: var(--color-body); font-size: 14px;">
                        <i class="feather-filter" style="color: var(--color-primary);"></i>
                        Menampilkan artikel kategori: <strong style="color: var(--color-primary);">{{ $activeCategory->name }}</strong>
                        <a href="{{ route('article.index') }}" style="color: var(--color-danger); margin-left: 8px; text-decoration: none; font-size: 13px;">
                            <i class="feather-x"></i> Reset
                        </a>
                    </p>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endif

<div class="rbt-blog-area rbt-section-gap bg-color-white">
    <div class="container">
        <div class="row g-5">
        @forelse($posts as $index => $post)
            <div class="col-lg-4 col-md-6 col-sm-12 col-12" data-sal="slide-up" data-sal-delay="{{ ($index % 3) * 100 }}" data-sal-duration="800">
                <div class="rbt-card variation-02 rbt-hover" style="border-radius: 12px; overflow: hidden; box-shadow: 0 2px 15px rgba(0,0,0,0.06); transition: all 0.3s ease;">
                    <div class="rbt-card-img" style="position: relative; overflow: hidden;">
                        <a href="{{ route('article.show', $post->slug) }}">
                            <img src="{{ !empty($post->image_path) ? asset('storage/' . $post->image_path) : asset('frontend/assets/images/blog/islamic-blog-0' . (($index % 3) + 1) . '.png') }}" 
                                 alt="{{ $post->title }}"
                                 style="transition: transform 0.4s ease; width: 100%; height: 220px; object-fit: cover;">
                        </a>
                        @if($post->category)
                        <div style="position: absolute; top: 12px; left: 12px;">
                            <a href="{{ route('article.index', ['category' => $post->category->slug]) }}" 
                               class="rbt-badge-5" 
                               style="background: var(--color-primary); color: #fff; padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: 500; text-decoration: none;">
                                {{ $post->category->name }}
                            </a>
                        </div>
                        @endif
                    </div>
                    <div class="rbt-card-body" style="padding: 20px;">
                        <ul class="rbt-meta" style="margin-bottom: 10px;">
                            <li><i class="feather-calendar"></i>{{ $post->published_at ? $post->published_at->format('d M Y') : $post->created_at->format('d M Y') }}</li>
                            <li><i class="feather-user"></i>{{ $post->user->name ?? 'Redaksi' }}</li>
                        </ul>
                        <h5 class="rbt-card-title" style="line-height: 1.4; min-height: 50px;">
                            <a href="{{ route('article.show', $post->slug) }}" style="transition: color 0.2s ease;">{{ Str::limit($post->title, 60) }}</a>
                        </h5>
                        <p class="rbt-card-text" style="color: var(--color-body); font-size: 14px; line-height: 1.6;">{{ Str::limit(strip_tags($post->excerpt ?? $post->body_content), 100) }}</p>
                        <div class="rbt-card-bottom" style="margin-top: 15px; padding-top: 15px; border-top: 1px solid #f0f0f0;">
                            <a class="transparent-button" href="{{ route('article.show', $post->slug) }}">Baca Selengkapnya<i><svg width="17" height="12" xmlns="http://www.w3.org/2000/svg"><g stroke="#27374D" fill="none" fill-rule="evenodd"><path d="M10.614 0l5.629 5.629-5.63 5.629"/><path stroke-linecap="square" d="M.663 5.572h14.594"/></g></svg></i></a>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center py-5">
                <div class="section-title">
                    <i class="feather-file-text" style="font-size: 3rem; color: var(--color-primary); opacity: 0.5;"></i>
                    @if($activeCategory)
                        <h4 class="mt--20">Belum Ada Artikel di Kategori "{{ $activeCategory->name }}"</h4>
                        <p class="text-muted">Coba lihat kategori lain atau lihat <a href="{{ route('article.index') }}">semua artikel</a>.</p>
                    @else
                        <h4 class="mt--20">Belum Ada Artikel</h4>
                        <p class="text-muted">Artikel baru sedang dalam penulisan.</p>
                    @endif
                </div>
            </div>
        @endforelse
        </div>

        <!-- Pagination -->
        @if($posts->hasPages())
        <div class="row mt--60">
            <div class="col-lg-12">
                <nav>
                    <ul class="rbt-pagination justify-content-center">
                        @if($posts->onFirstPage())
                            <li class="disabled"><a><i class="feather-chevron-left"></i></a></li>
                        @else
                            <li><a href="{{ $posts->previousPageUrl() }}"><i class="feather-chevron-left"></i></a></li>
                        @endif

                        @foreach ($posts->getUrlRange(1, $posts->lastPage()) as $page => $url)
                            <li class="{{ $page == $posts->currentPage() ? 'active' : '' }}"><a href="{{ $url }}">{{ $page }}</a></li>
                        @endforeach

                        @if($posts->hasMorePages())
                            <li><a href="{{ $posts->nextPageUrl() }}"><i class="feather-chevron-right"></i></a></li>
                        @else
                            <li class="disabled"><a><i class="feather-chevron-right"></i></a></li>
                        @endif
                    </ul>
                </nav>
            </div>
        </div>
        @endif
    </div>
</div>

@push('styles')
<style>
/* Category Filter Pills */
.rbt-category-filter .rbt-badge-2 {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    padding: 8px 18px;
    border: 1px solid #e0e0e0;
    border-radius: 50px;
    font-size: 14px;
    font-weight: 500;
    color: var(--color-body);
    background: #fff;
    text-decoration: none;
    transition: all 0.3s ease;
    white-space: nowrap;
}

.rbt-category-filter .rbt-badge-2:hover {
    border-color: var(--color-primary);
    color: var(--color-primary);
    background: rgba(47, 87, 239, 0.05);
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(47, 87, 239, 0.15);
}

.rbt-category-filter .rbt-badge-2.active-category {
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(47, 87, 239, 0.25);
}

.rbt-category-filter .category-count {
    font-size: 12px;
    opacity: 0.8;
}

/* Card hover effects */
.rbt-card.variation-02:hover {
    transform: translateY(-6px);
    box-shadow: 0 12px 30px rgba(0,0,0,0.12) !important;
}

.rbt-card.variation-02:hover .rbt-card-img img {
    transform: scale(1.05);
}

.rbt-card .rbt-card-title a:hover {
    color: var(--color-primary) !important;
}
</style>
@endpush
@endsection
