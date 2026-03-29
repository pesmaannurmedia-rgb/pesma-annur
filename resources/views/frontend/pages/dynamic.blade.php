@php($bodyClass = 'rbt-header-sticky')
@extends('frontend.layouts.app')
@section('content')
    @if($page->sections->isEmpty())
        <div class="container py-5 my-5 text-center">
            <h3>Halaman ini belum memiliki konten HTML/Section.</h3>
            <p class="text-muted">Silahkan login ke Admin Panel dan tambahkan section untuk halaman ini.</p>
        </div>
    @endif

    @foreach($page->sections as $section)
        @if(!empty($section->type) && view()->exists('frontend.sections.' . $section->type))
            @include('frontend.sections.' . $section->type, ['section' => $section])
        @else
            <!-- Partial for section type '{{ $section->type }}' not found. -->
            @if(config('app.debug'))
                <div class="container py-3">
                    <div class="alert alert-warning text-center">
                        Template Section <code>frontend.sections.{{ $section->type }}</code> belum dibuat oleh developer.
                    </div>
                </div>
            @endif
        @endif
    @endforeach
@endsection
