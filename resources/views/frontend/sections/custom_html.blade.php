{{-- Custom HTML Section --}}
@if($section->content)
<div class="rbt-section-gap">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                @if($section->title)
                <div class="section-title text-center mb--40">
                    @if($section->subtitle)
                    <span class="subtitle bg-primary-opacity">{{ $section->subtitle }}</span>
                    @endif
                    <h2 class="title w-600">{!! $section->title !!}</h2>
                </div>
                @endif
                <div class="post-content">
                    {!! $section->content !!}
                </div>
            </div>
        </div>
    </div>
</div>
@endif
