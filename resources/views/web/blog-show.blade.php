@extends('web.master')

@section('title', ($blog['title'] ?? 'Blog') . ' | Dream Capture')
@section('description', \Illuminate\Support\Str::limit(strip_tags($blog['description'] ?? 'Blog details'), 160))

@section('styles')
<link rel="stylesheet" href="{{ asset('css/web/blog-show.css') }}">
@endsection

@section('content')
<section id="blog-show-hero">
    <div class="blog-show__header">
        <a href="{{ route('blog') }}" class="blog-show__back">Back to Blog</a>

        <div class="blog-show__meta">
            <span class="meta-tag">{{ $blog['category'] }}</span>
            <span class="meta-tag">{{ $blog['date'] }}</span>
        </div>

        <h1 class="blog-show__title">{{ $blog['title'] }}</h1>
    </div>

    <div class="blog-show__visual" style="{{ filled($blog['image']) ? "background-image: url('{$blog['image']}');" : '' }}"></div>
</section>

<section id="blog-show-body">
    <div class="blog-show__content">
        {!! $blog['description'] !!}
    </div>
</section>

@if(!empty($relatedPosts))
<section id="blog-show-related">
    <div class="blog-show__related-head">
        <div class="section-label">More Articles</div>
        <h2 class="blog-show__related-title">Read more from the journal</h2>
    </div>

    <div class="blog-show__related-grid">
        @foreach($relatedPosts as $relatedPost)
            <a href="{{ route('blog.show', $relatedPost['slug']) }}" class="blog-show__card">
                <div class="blog-show__card-image" style="{{ filled($relatedPost['image']) ? "background-image: url('{$relatedPost['image']}');" : '' }}"></div>
                <div class="blog-show__card-body">
                    <div class="blog-show__card-meta">
                        <span class="meta-tag">{{ $relatedPost['category'] }}</span>
                        <span class="meta-tag">{{ $relatedPost['date'] }}</span>
                    </div>
                    <h3 class="blog-show__card-title">{{ $relatedPost['title'] }}</h3>
                </div>
            </a>
        @endforeach
    </div>
</section>
@endif
@endsection

@section('scripts')
<script src="{{ asset('js/web/common.js') }}"></script>
@endsection
