@extends('frontend.layouts.app')

@section('meta_title', $article->meta_title ?? $article->title)
@section('meta_description', $article->meta_description ?? $article->excerpt)
@if($article->meta_keywords)
@section('meta_keywords', $article->meta_keywords)
@endif

@section('content')
{{-- Breadcrumb minimal --}}
<div class="rbt-overlay-page-has-sidebar rbt-section-gapTop">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 mx-auto">
                {{-- Breadcrumb --}}
                <nav class="mb--20">
                    <ul class="rbt-meta" style="list-style: none; padding: 0; display: flex; gap: 8px; flex-wrap: wrap;">
                        <li><a href="/" style="color: var(--color-primary);">Beranda</a></li>
                        <li>/</li>
                        <li><a href="{{ url('/artikel') }}" style="color: var(--color-primary);">Artikel</a></li>
                        @if($article->category)
                        <li>/</li>
                        <li><a href="{{ url('/artikel') }}" style="color: var(--color-primary);">{{ $article->category->name }}</a></li>
                        @endif
                    </ul>
                </nav>

                {{-- Title --}}
                <h1 class="title w-600 mb--15" style="font-size: 2.8rem; line-height: 1.25; letter-spacing: -0.5px;">{{ $article->title }}</h1>

                <style>
                    :root {
                        --article-body-color: #333;
                        --article-meta-color: #666;
                        --article-muted-color: #555;
                        --article-heading-color: inherit;
                        --article-bg-author: #f8f9fa;
                        --article-bg-pre: #f4f4f5;
                        --article-tag-bg: #f0f0f0;
                        --article-tag-color: #555;
                        --article-tag-border: #e0e0e0;
                        --article-img-bg: #f5f5f5;
                    }
                    [data-bs-theme="dark"],
                    .dark-mode {
                        --article-body-color: #d4d4d8;
                        --article-meta-color: #a1a1aa;
                        --article-muted-color: #a1a1aa;
                        --article-heading-color: #f4f4f5;
                        --article-bg-author: #1e293b;
                        --article-bg-pre: #1e293b;
                        --article-tag-bg: #27272a;
                        --article-tag-color: #d4d4d8;
                        --article-tag-border: #3f3f46;
                        --article-img-bg: #18181b;
                    }
                    @media (prefers-color-scheme: dark) {
                        :root:not([data-bs-theme="light"]) {
                            --article-body-color: #d4d4d8;
                            --article-meta-color: #a1a1aa;
                            --article-muted-color: #a1a1aa;
                            --article-heading-color: #f4f4f5;
                            --article-bg-author: #1e293b;
                            --article-bg-pre: #1e293b;
                            --article-tag-bg: #27272a;
                            --article-tag-color: #d4d4d8;
                            --article-tag-border: #3f3f46;
                            --article-img-bg: #18181b;
                        }
                    }
                    .post-content { color: var(--article-body-color); }
                    .post-content h1, .post-content h2, .post-content h3, .post-content h4, .post-content h5, .post-content h6 { color: var(--article-heading-color); }
                    .post-content h2 { font-size: 1.8rem !important; font-weight: 700 !important; margin-top: 1.5em !important; }
                    .post-content h3 { font-size: 1.5rem !important; font-weight: 700 !important; margin-top: 1.3em !important; }
                    .post-content h4 { font-size: 1.25rem !important; font-weight: 600 !important; margin-top: 1.2em !important; }
                    .post-content .ql-align-center { text-align: center; }
                    .post-content .ql-align-right { text-align: right; }
                    .post-content .ql-align-justify { text-align: justify; }
                    .post-content img { max-width: 100%; height: auto; border-radius: 8px; }
                    .post-content blockquote { border-left: 4px solid var(--color-primary); padding-left: 16px; margin: 1.5em 0; color: var(--article-muted-color); font-style: italic; }
                    .post-content pre { background: var(--article-bg-pre); padding: 16px; border-radius: 8px; overflow-x: auto; color: var(--article-body-color); }
                    .post-content p, .post-content li, .post-content span, .post-content td, .post-content th { color: var(--article-body-color); }
                </style>

                {{-- Meta info --}}
                <div class="d-flex flex-wrap align-items-center gap-3 mb--30" style="color: var(--article-meta-color); font-size: 14px;">
                    <span class="d-flex align-items-center gap-1">
                        <i class="feather-user" style="width: 16px;"></i>
                        {{ $article->user->name ?? 'Redaksi' }}
                    </span>
                    <span class="d-flex align-items-center gap-1">
                        <i class="feather-calendar" style="width: 16px;"></i>
                        {{ $article->published_at ? $article->published_at->translatedFormat('d F Y') : $article->created_at->translatedFormat('d F Y') }}
                    </span>
                    @if($article->category)
                    <span class="badge bg-primary-opacity" style="font-size: 12px; padding: 4px 12px;">{{ $article->category->name }}</span>
                    @endif
                </div>

                {{-- Excerpt --}}
                @if($article->excerpt)
                <p class="subtitle-3 mb--30" style="font-size: 1.15rem; color: var(--article-muted-color); line-height: 1.7; border-left: 3px solid var(--color-primary); padding-left: 16px;">
                    {{ $article->excerpt }}
                </p>
                @endif

                {{-- Featured image --}}
                @if($article->image_path)
                <div class="mb--30">
                    <figure class="m-0">
                        <img src="{{ asset('storage/' . $article->image_path) }}" alt="{{ $article->image_caption ?? $article->title }}" class="radius-10" style="width: 100%; max-height: 550px; object-fit: contain; background: var(--article-img-bg); border-radius: 10px;">
                        @if($article->image_caption)
                        <figcaption class="text-center mt--10" style="color: #888; font-size: 13px; font-style: italic;">{{ $article->image_caption }}</figcaption>
                        @endif
                    </figure>
                </div>
                @endif

                {{-- Article Body --}}
                <div class="post-content" style="font-size: 1.05rem; line-height: 1.85; color: var(--article-body-color);">
                    {!! $article->body_content !!}
                </div>

                {{-- Keywords / Tags --}}
                @if($article->meta_keywords)
                <div class="mt--40 mb--20">
                    <div class="d-flex flex-wrap align-items-center gap-2">
                        <span style="font-weight: 600; color: var(--article-body-color); font-size: 14px;"><i class="feather-tag"></i> Tags:</span>
                        @foreach(explode(',', $article->meta_keywords) as $keyword)
                        <span class="badge" style="background: var(--article-tag-bg); color: var(--article-tag-color); font-size: 12px; padding: 6px 12px; border: 1px solid var(--article-tag-border); border-radius: 20px;">{{ trim($keyword) }}</span>
                        @endforeach
                    </div>
                </div>
                @endif

                {{-- Share Buttons --}}
                <div class="border-top mt--30 pt--30">
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                        <span style="font-weight: 600; color: var(--article-body-color); font-size: 14px;">Bagikan Artikel:</span>
                        <div class="d-flex gap-2">
                            {{-- WhatsApp --}}
                            <a href="https://wa.me/?text={{ urlencode($article->title . ' ' . url()->current()) }}" target="_blank" rel="noopener" class="btn btn-sm rounded-pill d-flex align-items-center gap-1" style="background: #25D366; color: white; padding: 6px 14px; font-size: 13px;">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                                WhatsApp
                            </a>
                            {{-- Telegram --}}
                            <a href="https://t.me/share/url?url={{ urlencode(url()->current()) }}&text={{ urlencode($article->title) }}" target="_blank" rel="noopener" class="btn btn-sm rounded-pill d-flex align-items-center gap-1" style="background: #0088cc; color: white; padding: 6px 14px; font-size: 13px;">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M11.944 0A12 12 0 000 12a12 12 0 0012 12 12 12 0 0012-12A12 12 0 0012 0zm4.962 7.224c.1-.002.321.023.465.14a.506.506 0 01.171.325c.016.093.036.306.02.472-.18 1.898-.962 6.502-1.36 8.627-.168.9-.499 1.201-.82 1.23-.696.065-1.225-.46-1.9-.902-1.056-.693-1.653-1.124-2.678-1.8-1.185-.78-.417-1.21.258-1.91.177-.184 3.247-2.977 3.307-3.23.007-.032.014-.15-.056-.212s-.174-.041-.249-.024c-.106.024-1.793 1.14-5.061 3.345-.479.33-.913.49-1.302.48-.428-.008-1.252-.241-1.865-.44-.752-.245-1.349-.374-1.297-.789.027-.216.325-.437.893-.663 3.498-1.524 5.83-2.529 6.998-3.014 3.332-1.386 4.025-1.627 4.476-1.635z"/></svg>
                                Telegram
                            </a>
                            {{-- X (Twitter) --}}
                            <a href="https://twitter.com/intent/tweet?text={{ urlencode($article->title) }}&url={{ urlencode(url()->current()) }}" target="_blank" rel="noopener" class="btn btn-sm rounded-pill d-flex align-items-center gap-1" style="background: #000; color: white; padding: 6px 14px; font-size: 13px;">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                                X
                            </a>
                            {{-- Facebook --}}
                            <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url()->current()) }}" target="_blank" rel="noopener" class="btn btn-sm rounded-pill d-flex align-items-center gap-1" style="background: #1877F2; color: white; padding: 6px 14px; font-size: 13px;">
                                <i class="feather-facebook" style="font-size: 14px;"></i>
                                Facebook
                            </a>
                        </div>
                    </div>
                </div>

                {{-- Author Box --}}
                @if($article->user)
                <div class="border-top mt--30 pt--30">
                    <div class="d-flex align-items-start gap-3" style="background: var(--article-bg-author); border-radius: 12px; padding: 24px;">
                        <div style="flex-shrink: 0;">
                            @if($article->user->avatar)
                            <img src="{{ asset('storage/' . $article->user->avatar) }}" alt="{{ $article->user->name }}" style="width: 70px; height: 70px; border-radius: 50%; object-fit: cover; border: 3px solid var(--color-primary);">
                            @else
                            <div style="width: 70px; height: 70px; border-radius: 50%; background: linear-gradient(135deg, var(--color-primary), #6366f1); display: flex; align-items: center; justify-content: center; border: 3px solid #e0e0e0;">
                                <span style="color: #fff; font-size: 1.6rem; font-weight: 700;">{{ strtoupper(substr($article->user->name, 0, 1)) }}</span>
                            </div>
                            @endif
                        </div>
                        <div>
                            <small class="text-muted d-block mb-1" style="font-size: 12px; text-transform: uppercase; letter-spacing: 1px;">Ditulis oleh</small>
                            <h5 class="mb-1" style="font-size: 1.1rem; font-weight: 700; color: var(--article-heading-color);">{{ $article->user->name }}</h5>
                            <span class="badge bg-primary-opacity mb-2" style="font-size: 11px;">{{ $article->user->role_label }}</span>
                            @if($article->user->bio)
                            <p class="mb-0 text-muted" style="font-size: 13px; line-height: 1.6;">{{ $article->user->bio }}</p>
                            @endif
                        </div>
                    </div>
                </div>
                @endif

                {{-- Prev / Next Navigation --}}
                <div class="border-top mt--30 pt--30 mb--30">
                    <div class="row">
                        <div class="col-6">
                            @if($prevArticle)
                            <a href="{{ route('article.show', $prevArticle->slug) }}" class="d-block text-decoration-none" style="color: var(--article-body-color);">
                                <small class="text-muted d-flex align-items-center gap-1 mb-1"><i class="feather-arrow-left" style="width: 14px;"></i> Artikel Sebelumnya</small>
                                <span class="fw-medium" style="font-size: 14px; line-height: 1.4; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">{{ $prevArticle->title }}</span>
                            </a>
                            @endif
                        </div>
                        <div class="col-6 text-end">
                            @if($nextArticle)
                            <a href="{{ route('article.show', $nextArticle->slug) }}" class="d-block text-decoration-none" style="color: var(--article-body-color);">
                                <small class="text-muted d-flex align-items-center justify-content-end gap-1 mb-1">Artikel Berikutnya <i class="feather-arrow-right" style="width: 14px;"></i></small>
                                <span class="fw-medium" style="font-size: 14px; line-height: 1.4; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">{{ $nextArticle->title }}</span>
                            </a>
                            @endif
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

{{-- Related Articles --}}
@if($relatedArticles->count() > 0)
<div class="rbt-blog-area rbt-section-gap bg-color-extra2">
    <div class="container">
        <div class="row mb--40">
            <div class="col-lg-12">
                <div class="section-title text-center">
                    <h4 class="title w-600">Artikel Terkait</h4>
                </div>
            </div>
        </div>
        <div class="row g-5">
            @foreach($relatedArticles as $index => $related)
            <div class="col-lg-4 col-md-6 col-sm-12 col-12">
                <div class="rbt-card variation-02 rbt-hover">
                    <div class="rbt-card-img">
                        <a href="{{ route('article.show', $related->slug) }}">
                            <img src="{{ !empty($related->image_path) ? asset('storage/' . $related->image_path) : asset('frontend/assets/images/blog/islamic-blog-0' . (($index % 3) + 1) . '.png') }}" alt="{{ $related->title }}">
                        </a>
                    </div>
                    <div class="rbt-card-body">
                        <ul class="rbt-meta">
                            <li><i class="feather-calendar"></i>{{ $related->published_at ? $related->published_at->format('d M Y') : '' }}</li>
                        </ul>
                        <h5 class="rbt-card-title"><a href="{{ route('article.show', $related->slug) }}">{{ $related->title }}</a></h5>
                        <p class="rbt-card-text">{{ Str::limit(strip_tags($related->excerpt ?? $related->body_content), 80) }}</p>
                        <div class="rbt-card-bottom">
                            <a class="transparent-button" href="{{ route('article.show', $related->slug) }}">Baca Selengkapnya<i><svg width="17" height="12" xmlns="http://www.w3.org/2000/svg"><g stroke="#27374D" fill="none" fill-rule="evenodd"><path d="M10.614 0l5.629 5.629-5.63 5.629"/><path stroke-linecap="square" d="M.663 5.572h14.594"/></g></svg></i></a>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endif

@endsection
