@extends('frontend.layouts.app')

@section('meta_title', $product->meta_title ?? $product->name)
@section('meta_description', $product->meta_description ?? Str::limit(strip_tags($product->description), 160))
@section('meta_keywords', $product->meta_keywords)

@php
    // Auto-detect if this product is a book/publication based on metadata
    $isBook = $product->isbn || $product->doi || (is_array($product->authors) && count($product->authors) > 0);
@endphp

@push('meta')
    {{-- Open Graph Meta Tags (for sharing with image preview) --}}
    <meta property="og:type" content="{{ $isBook ? 'book' : 'product' }}">
    <meta property="og:title" content="{{ $product->name }}">
    <meta property="og:description" content="{{ Str::limit(strip_tags($product->description), 200) }}">
    <meta property="og:url" content="{{ url()->current() }}">
    @if($product->image)
    <meta property="og:image" content="{{ asset('storage/' . $product->image) }}">
    <meta property="og:image:width" content="600">
    <meta property="og:image:height" content="800">
    @endif
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $product->name }}">
    @if($product->image)
    <meta name="twitter:image" content="{{ asset('storage/' . $product->image) }}">
    @endif

    @if($isBook)
    {{-- Highwire Press Meta Tags (Zotero/Mendeley/Google Scholar) --}}
    <meta name="citation_title" content="{{ $product->name }}">
    @if(is_array($product->authors))
        @foreach($product->authors as $author)
            <meta name="citation_author" content="{{ trim($author) }}">
        @endforeach
    @endif
    @if(is_array($product->editors))
        @foreach($product->editors as $editor)
            <meta name="citation_editor" content="{{ trim($editor) }}">
        @endforeach
    @endif
    @if(is_array($product->translators))
        @foreach($product->translators as $translator)
            <meta name="citation_translator" content="{{ trim($translator) }}">
        @endforeach
    @endif
    @if($product->publication_date)
        <meta name="citation_publication_date" content="{{ $product->publication_date->format('Y/m/d') }}">
        <meta name="citation_date" content="{{ $product->publication_date->format('Y/m/d') }}">
    @endif
    @if($product->isbn)
        <meta name="citation_isbn" content="{{ $product->isbn }}">
    @endif
    @if($product->doi)
        <meta name="citation_doi" content="{{ $product->doi }}">
    @endif
    @if($product->publisher_imprint)
        <meta name="citation_publisher" content="{{ $product->publisher_imprint }}">
    @endif
    @if($product->preview_document_path)
        <meta name="citation_pdf_url" content="{{ asset('storage/' . $product->preview_document_path) }}">
    @endif
    <meta name="citation_language" content="id">

    {{-- Dublin Core Meta Tags (helps Zotero identify as Book) --}}
    <meta name="DC.title" content="{{ $product->name }}">
    <meta name="DC.type" content="Book">
    @if(is_array($product->authors))
        @foreach($product->authors as $author)
            <meta name="DC.creator" content="{{ trim($author) }}">
        @endforeach
    @endif
    @if(is_array($product->editors))
        @foreach($product->editors as $editor)
            <meta name="DC.contributor" content="{{ trim($editor) }} (Editor)">
        @endforeach
    @endif
    @if(is_array($product->translators))
        @foreach($product->translators as $translator)
            <meta name="DC.contributor" content="{{ trim($translator) }} (Translator)">
        @endforeach
    @endif
    @if($product->publication_date)
        <meta name="DC.date" content="{{ $product->publication_date->format('Y-m-d') }}">
    @endif
    @if($product->publisher_imprint)
        <meta name="DC.publisher" content="{{ $product->publisher_imprint }}">
    @endif
    @if($product->isbn)
        <meta name="DC.identifier" content="ISBN:{{ $product->isbn }}">
    @endif
    @if($product->doi)
        <meta name="DC.identifier" content="doi:{{ $product->doi }}">
    @endif
    <meta name="DC.language" content="id">

    {{-- JSON-LD Schema for Book (Google Scholar / Rich Results) --}}
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "Book",
        "name": "{{ $product->name }}",
        @if(is_array($product->authors) && count($product->authors) > 0)
        "author": [{!! collect($product->authors)->map(fn($a) => '{"@type":"Person","name":"'.trim($a).'"}')->join(',') !!}],
        @endif
        @if($product->publisher_imprint)
        "publisher": {
            "@type": "Organization",
            "name": "{{ $product->publisher_imprint }}"
        },
        @endif
        @if($product->isbn)
        "isbn": "{{ $product->isbn }}",
        @endif
        @if($product->pages)
        "numberOfPages": {{ $product->pages }},
        @endif
        @if($product->publication_date)
        "datePublished": "{{ $product->publication_date->format('Y-m-d') }}",
        @endif
        @if($product->image)
        "image": "{{ asset('storage/' . $product->image) }}",
        @endif
        "url": "{{ url()->current() }}"
    }
    </script>
    @else
    {{-- JSON-LD Schema for Product --}}
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "Product",
        "name": "{{ $product->name }}",
        @if($product->image)
        "image": "{{ asset('storage/' . $product->image) }}",
        @endif
        @if($product->price > 0)
        "offers": {
            "@type": "Offer",
            "price": "{{ $product->discount_price > 0 ? $product->discount_price : $product->price }}",
            "priceCurrency": "IDR"
        },
        @endif
        "url": "{{ url()->current() }}"
    }
    </script>
    @endif
@endpush

@section('content')
{{-- Breadcrumb --}}
<div class="rbt-breadcrumb-default ptb--40 ptb_md--40 ptb_sm--30 bg-color-white border-bottom">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="breadcrumb-inner text-start">
                    <ul class="page-list">
                        <li class="rbt-breadcrumb-item"><a href="{{ url('/') }}">Beranda</a></li>
                        <li><div class="icon-right"><i class="feather-chevron-right"></i></div></li>
                        <li class="rbt-breadcrumb-item"><a href="{{ route('shop.index') }}">Katalog</a></li>
                        <li><div class="icon-right"><i class="feather-chevron-right"></i></div></li>
                        <li class="rbt-breadcrumb-item active">{{ Str::limit($product->name, 40) }}</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Main Content --}}
<div class="rbt-course-details-area ptb--60 bg-color-extra2">
    <div class="container">
        <div class="row g-5">
            {{-- LEFT: Cover & Purchase Sidebar --}}
            <div class="col-lg-4 col-md-5">
                <div class="course-sidebar sticky-top rbt-shadow-box" style="top: 100px;">
                    <div class="inner">
                        {{-- Book Cover --}}
                        <div class="thumbnail text-center mb--20">
                            @if($product->image)
                                <img class="w-100 radius-10" src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" style="box-shadow: 0 6px 20px rgba(0,0,0,0.12);">
                            @else
                                <img class="w-100 radius-10" src="{{ asset('frontend/assets/images/course/quran-course-01.jpg') }}" alt="{{ $product->name }}">
                            @endif
                        </div>

                        {{-- Price + Discount --}}
                        <div class="rbt-price large-size text-center mb--20">
                            @if($product->price > 0 || $product->discount_price > 0)
                                @if($product->discount_price > 0 && $product->discount_price < $product->price)
                                    <span class="current-price text-primary fw-bold">Rp {{ number_format($product->discount_price, 0, ',', '.') }}</span>
                                    <span class="off-price fs-5 text-muted ms-2"><del>Rp {{ number_format($product->price, 0, ',', '.') }}</del></span>
                                    <span class="badge bg-danger ms-2" style="font-size: 11px; vertical-align: middle;">Diskon</span>
                                @else
                                    <span class="current-price text-primary fw-bold">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                                @endif
                            @endif
                        </div>

                        <hr class="mb--20">

                        {{-- Action Buttons --}}
                        <div class="add-to-cart-button mb--20 d-grid gap-3">
                            @if($product->external_link_wa)
                            <a href="{{ str_starts_with($product->external_link_wa, 'http') ? $product->external_link_wa : 'https://wa.me/' . preg_replace('/[^0-9]/', '', $product->external_link_wa) . '?text=' . urlencode('Halo admin, saya tertarik dengan: ' . $product->name) }}" target="_blank" class="rbt-btn btn-success hover-icon-reverse btn-sm w-100 justify-content-center">
                                <span class="icon-reverse-wrapper">
                                    <span class="btn-text">Beli via WhatsApp</span>
                                    <span class="btn-icon"><i class="feather-message-circle"></i></span>
                                    <span class="btn-icon"><i class="feather-message-circle"></i></span>
                                </span>
                            </a>
                            @endif

                            @if($product->external_link_marketplace)
                            <a href="{{ $product->external_link_marketplace }}" target="_blank" class="rbt-btn btn-border hover-icon-reverse btn-sm w-100 justify-content-center">
                                <span class="icon-reverse-wrapper">
                                    <span class="btn-text">Beli via Marketplace</span>
                                    <span class="btn-icon"><i class="feather-shopping-bag"></i></span>
                                    <span class="btn-icon"><i class="feather-shopping-bag"></i></span>
                                </span>
                            </a>
                            @endif

                            @if(!$product->external_link_wa && !$product->external_link_marketplace)
                            <button class="rbt-btn btn-light bg-color-transparent color-body no-hover w-100 justify-content-center" disabled>Belum Tersedia Online</button>
                            @endif

                            @if($product->preview_document_path)
                            <a href="{{ asset('storage/' . $product->preview_document_path) }}" target="_blank" class="rbt-btn btn-border hover-icon-reverse btn-sm w-100 justify-content-center">
                                <span class="icon-reverse-wrapper">
                                    <span class="btn-text">Pratinjau (PDF)</span>
                                    <span class="btn-icon"><i class="feather-book-open"></i></span>
                                    <span class="btn-icon"><i class="feather-book-open"></i></span>
                                </span>
                            </a>
                            @endif
                        </div>

                        {{-- Share --}}
                        <div class="mt--20 text-center border-top pt--20">
                            <span class="d-block text-muted mb-2" style="font-size: 13px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">Bagikan</span>
                            <ul class="social-icon social-default transparent-with-border justify-content-center">
                                <li><a href="https://api.whatsapp.com/send?text={{ urlencode($product->name . ' - ' . url()->current()) }}" target="_blank" title="WhatsApp"><i class="feather-message-circle"></i></a></li>
                                <li><a href="https://t.me/share/url?url={{ urlencode(url()->current()) }}&text={{ urlencode($product->name) }}" target="_blank" title="Telegram"><i class="feather-send"></i></a></li>
                                <li><a href="javascript:void(0)" onclick="copyLink(this)" title="Salin Link"><i class="feather-link"></i></a></li>
                            </ul>
                        </div>

                    </div>
                </div>
            </div>

            {{-- RIGHT: Book Details --}}
            <div class="col-lg-8 col-md-7">
                <div class="course-details-content">

                    {{-- Title & Authors --}}
                    <div class="content mb--30">
                        @if($product->sku)
                        <span class="rbt-badge-6 bg-primary-opacity mb--10">{{ $product->sku }}</span>
                        @endif

                        <h1 class="title fw-bold mb--10" style="font-size: 32px;">{{ $product->name }}</h1>

                        @if(is_array($product->authors) && count($product->authors) > 0)
                        <div class="rbt-meta mb-1" style="font-size: 16px;">
                            <span class="text-muted">Oleh</span>
                            <span class="fw-semibold color-primary">{{ implode(', ', $product->authors) }}</span>
                        </div>
                        @endif

                        @if(is_array($product->editors) && count($product->editors) > 0)
                        <div class="rbt-meta mb-1" style="font-size: 16px;">
                            <span class="text-muted">Editor:</span>
                            <span class="fw-semibold color-primary">{{ implode(', ', $product->editors) }}</span>
                        </div>
                        @endif

                        @if(is_array($product->translators) && count($product->translators) > 0)
                        <div class="rbt-meta mb-1" style="font-size: 16px;">
                            <span class="text-muted">Penerjemah:</span>
                            <span class="fw-semibold color-primary">{{ implode(', ', $product->translators) }}</span>
                        </div>
                        @endif

                        {{-- Quick Meta --}}
                        <div class="d-flex flex-wrap align-items-center gap-3 mt--15" style="font-size: 14px; color: #666;">
                            @if($product->edition)
                            <span><i class="feather-layers" style="width: 14px;"></i> {{ $product->edition }}</span>
                            @endif
                            @if($product->publication_date)
                            <span><i class="feather-calendar" style="width: 14px;"></i> {{ $product->publication_date->format('j F Y') }}</span>
                            @endif
                            @if($product->publisher_imprint)
                            <span><i class="feather-printer" style="width: 14px;"></i> {{ $product->publisher_imprint }}</span>
                            @endif
                            @if($product->pages)
                            <span><i class="feather-file-text" style="width: 14px;"></i> {{ $product->pages }} Halaman</span>
                            @endif
                        </div>

                        {{-- DOI (prominent) --}}
                        @if($product->doi)
                        <div class="mt--10">
                            <span class="text-muted" style="font-size: 13px;">DOI:</span>
                            <a href="{{ str_starts_with($product->doi, 'http') ? $product->doi : 'https://doi.org/'.$product->doi }}" target="_blank" class="color-primary" style="font-size: 14px; text-decoration: underline;">{{ str_starts_with($product->doi, 'http') ? $product->doi : 'https://doi.org/'.$product->doi }}</a>
                        </div>
                        @endif
                    </div>

                    {{-- All Sections as Independent Accordions --}}
                    <div class="rbt-accordion-style rbt-accordion-01 accordion mb--30">
                        <div class="accordion" id="bookAccordion">

                            {{-- 1. Description --}}
                            @if($product->description)
                            <div class="accordion-item card">
                                <h2 class="accordion-header card-header" id="headingDesc">
                                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseDesc" aria-expanded="true" aria-controls="collapseDesc">
                                        Deskripsi
                                    </button>
                                </h2>
                                <div id="collapseDesc" class="accordion-collapse collapse show" aria-labelledby="headingDesc">
                                    <div class="accordion-body card-body">
                                        <div class="overview-text fs-16 text-color-body lh-base content-typography" style="text-align: justify;">
                                            {!! $product->description !!}
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endif

                            {{-- 2. Informasi Detail --}}
                            @if($product->edition || $product->publication_date || $product->isbn || $product->doi || $product->publisher_imprint || $product->publication_location || $product->pages || $product->subjects)
                            <div class="accordion-item card">
                                <h2 class="accordion-header card-header" id="headingDetail">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseDetail" aria-expanded="false" aria-controls="collapseDetail">
                                        Informasi Detail
                                    </button>
                                </h2>
                                <div id="collapseDetail" class="accordion-collapse collapse" aria-labelledby="headingDetail">
                                    <div class="accordion-body card-body">
                                        <ul style="list-style: none; padding: 0; margin: 0;">
                                            @if($product->edition)
                                            <li style="display: flex; justify-content: space-between; padding: 10px 0; border-bottom: 1px solid #f0f0f0;">
                                                <span class="text-muted" style="font-size: 14px;">Edisi / Cetakan</span>
                                                <span class="fw-medium text-dark" style="font-size: 14px;">{{ $product->edition }}</span>
                                            </li>
                                            @endif
                                            @if($product->publication_date)
                                            <li style="display: flex; justify-content: space-between; padding: 10px 0; border-bottom: 1px solid #f0f0f0;">
                                                <span class="text-muted" style="font-size: 14px;">Tanggal Terbit</span>
                                                <span class="fw-medium text-dark" style="font-size: 14px;">{{ $product->publication_date->format('j F Y') }}</span>
                                            </li>
                                            @endif
                                            @if($product->publisher_imprint)
                                            <li style="display: flex; justify-content: space-between; padding: 10px 0; border-bottom: 1px solid #f0f0f0;">
                                                <span class="text-muted" style="font-size: 14px;">Penerbit</span>
                                                <span class="fw-medium text-dark" style="font-size: 14px;">{{ $product->publisher_imprint }}</span>
                                            </li>
                                            @endif
                                            @if($product->publication_location)
                                            <li style="display: flex; justify-content: space-between; padding: 10px 0; border-bottom: 1px solid #f0f0f0;">
                                                <span class="text-muted" style="font-size: 14px;">Lokasi Terbit</span>
                                                <span class="fw-medium text-dark" style="font-size: 14px;">{{ $product->publication_location }}</span>
                                            </li>
                                            @endif
                                            @if($product->pages)
                                            <li style="display: flex; justify-content: space-between; padding: 10px 0; border-bottom: 1px solid #f0f0f0;">
                                                <span class="text-muted" style="font-size: 14px;">Halaman</span>
                                                <span class="fw-medium text-dark" style="font-size: 14px;">{{ $product->pages }}</span>
                                            </li>
                                            @endif
                                            @if($product->isbn)
                                            <li style="display: flex; justify-content: space-between; padding: 10px 0; border-bottom: 1px solid #f0f0f0;">
                                                <span class="text-muted" style="font-size: 14px;">ISBN</span>
                                                <span class="fw-medium text-dark" style="font-size: 14px;">{{ $product->isbn }}</span>
                                            </li>
                                            @endif
                                            @if($product->doi)
                                            <li style="display: flex; justify-content: space-between; padding: 10px 0; border-bottom: 1px solid #f0f0f0;">
                                                <span class="text-muted" style="font-size: 14px;">DOI</span>
                                                <span style="font-size: 14px;"><a href="{{ str_starts_with($product->doi, 'http') ? $product->doi : 'https://doi.org/'.$product->doi }}" target="_blank" class="color-primary text-decoration-underline">{{ $product->doi }}</a></span>
                                            </li>
                                            @endif
                                            @if($product->subjects)
                                            <li style="display: flex; justify-content: space-between; padding: 10px 0;">
                                                <span class="text-muted" style="font-size: 14px;">Subjek</span>
                                                <span class="fw-medium text-dark" style="font-size: 14px;">{{ $product->subjects }}</span>
                                            </li>
                                            @endif
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            @endif

                            {{-- 3. How to Cite (only for books) --}}
                            @if($isBook)
                            @php
                                $c_authors = is_array($product->authors) && count($product->authors) > 0 ? implode(', ', $product->authors) : (is_array($product->editors) && count($product->editors) > 0 ? implode(', ', $product->editors) . ' (Ed.)' : 'Anonymous');
                                $c_year = $product->publication_date ? $product->publication_date->format('Y') : 'n.d.';
                                $c_title = $product->name;
                                $c_pub = $product->publisher_imprint ?: '';
                                $c_loc = $product->publication_location ?: '';
                                
                                $c_ed = is_array($product->editors) && count($product->editors) > 0 && is_array($product->authors) && count($product->authors) > 0 ? implode(', ', $product->editors) . ', Ed.' : '';
                                $c_tr = is_array($product->translators) && count($product->translators) > 0 ? implode(', ', $product->translators) . ', Trans.' : '';
                                
                                $additions = array_filter([$c_ed, $c_tr]);
                                $paren = !empty($additions) ? ' (' . implode('; ', $additions) . ')' : '';

                                $apaFormat = "{$c_authors} ({$c_year}). <i>{$c_title}</i>{$paren}." . ($c_pub ? " {$c_pub}." : "");
                                $chicagoFormat = "{$c_authors}. <i>{$c_title}</i>." . ($c_loc && $c_pub ? " {$c_loc}: {$c_pub}, {$c_year}." : ($c_pub ? " {$c_pub}, {$c_year}." : " {$c_year}."));
                                $mlaFormat = "{$c_authors}. <i>{$c_title}</i>." . ($c_pub ? " {$c_pub}, {$c_year}." : " {$c_year}.");
                            @endphp
                            <div class="accordion-item card">
                                <h2 class="accordion-header card-header" id="headingCite">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseCite" aria-expanded="false" aria-controls="collapseCite">
                                        How to Cite
                                    </button>
                                </h2>
                                <div id="collapseCite" class="accordion-collapse collapse" aria-labelledby="headingCite">
                                    <div class="accordion-body card-body">

                                        {{-- APA --}}
                                        <div class="mb--15" style="background: #f8f9fa; border-left: 4px solid var(--color-primary); padding: 16px 20px; border-radius: 0 6px 6px 0; position: relative;">
                                            <span class="d-block text-muted mb-1" style="font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px;">APA 7th Edition</span>
                                            <p class="mb-0" id="cit-apa" style="font-family: Georgia, serif; font-size: 14px; line-height: 1.7; color: #333; padding-right: 80px;">{!! $apaFormat !!}</p>
                                            <button class="btn btn-sm btn-outline-secondary" onclick="copyCitation('cit-apa', this)" style="position: absolute; top: 50%; right: 16px; transform: translateY(-50%); font-size: 12px; padding: 4px 10px; border-radius: 4px;"><i class="feather-copy"></i> Copy</button>
                                        </div>

                                        {{-- Chicago --}}
                                        <div class="mb--15" style="background: #f8f9fa; border-left: 4px solid #6c757d; padding: 16px 20px; border-radius: 0 6px 6px 0; position: relative;">
                                            <span class="d-block text-muted mb-1" style="font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px;">Chicago / Turabian</span>
                                            <p class="mb-0" id="cit-chi" style="font-family: Georgia, serif; font-size: 14px; line-height: 1.7; color: #333; padding-right: 80px;">{!! $chicagoFormat !!}</p>
                                            <button class="btn btn-sm btn-outline-secondary" onclick="copyCitation('cit-chi', this)" style="position: absolute; top: 50%; right: 16px; transform: translateY(-50%); font-size: 12px; padding: 4px 10px; border-radius: 4px;"><i class="feather-copy"></i> Copy</button>
                                        </div>

                                        {{-- MLA --}}
                                        <div class="mb--15" style="background: #f8f9fa; border-left: 4px solid #198754; padding: 16px 20px; border-radius: 0 6px 6px 0; position: relative;">
                                            <span class="d-block text-muted mb-1" style="font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px;">MLA 9th Edition</span>
                                            <p class="mb-0" id="cit-mla" style="font-family: Georgia, serif; font-size: 14px; line-height: 1.7; color: #333; padding-right: 80px;">{!! $mlaFormat !!}</p>
                                            <button class="btn btn-sm btn-outline-secondary" onclick="copyCitation('cit-mla', this)" style="position: absolute; top: 50%; right: 16px; transform: translateY(-50%); font-size: 12px; padding: 4px 10px; border-radius: 4px;"><i class="feather-copy"></i> Copy</button>
                                        </div>

                                        {{-- Export --}}
                                        <div class="mt--20 d-flex gap-3">
                                            <a href="{{ route('shop.cite.bibtex', $product->slug) }}" class="btn btn-outline-dark rounded-pill px-4 py-2" style="font-size: 15px;"><i class="feather-download"></i> BibTeX</a>
                                            <a href="{{ route('shop.cite.ris', $product->slug) }}" class="btn btn-outline-dark rounded-pill px-4 py-2" style="font-size: 15px;"><i class="feather-download"></i> RIS</a>
                                        </div>

                                    </div>
                                </div>
                            </div>
                            @endif

                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

{{-- Scripts --}}
<script>
function copyCitation(elementId, btnElement) {
    var text = document.getElementById(elementId).innerText;
    var originalHTML = btnElement.innerHTML;
    navigator.clipboard.writeText(text).then(function() {
        btnElement.innerHTML = '<i class="feather-check text-success"></i> Copied!';
        setTimeout(function() {
            btnElement.innerHTML = originalHTML;
        }, 2000);
    });
}
function copyLink(btnElement) {
    var originalHTML = btnElement.innerHTML;
    navigator.clipboard.writeText(window.location.href).then(function() {
        btnElement.innerHTML = '<i class="feather-check text-success"></i> Tersalin!';
        setTimeout(function() {
            btnElement.innerHTML = originalHTML;
        }, 2000);
    });
}
</script>
@endsection