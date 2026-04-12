@extends('web.master')

@section('title', ($project['title'] ?? 'Project') . ' | Dream Capture')
@section('description', \Illuminate\Support\Str::limit(strip_tags($project['description'] ?? 'Project details'), 160))

@section('styles')
<link rel="stylesheet" href="{{ asset('css/web/project-show.css') }}">
@endsection

@section('content')
<section id="project-show-hero">
    <div class="project-show__header">
        <a href="{{ route('projects') }}" class="project-show__back">Back to Projects</a>

        <div class="project-show__meta">
            <span class="project-show__tag">{{ $project['category'] }}</span>
            @if($project['date'])
                <span class="project-show__tag">{{ $project['date'] }}</span>
            @endif
        </div>

        <h1 class="project-show__title">{{ $project['title'] }}</h1>
        <p class="project-show__intro">{{ strip_tags($project['description']) }}</p>
    </div>

    <div class="project-show__visual" style="{{ filled($project['image']) ? "background-image: url('{$project['image']}');" : '' }}" aria-label="{{ $project['image_alt'] ?? $project['title'] }}"></div>
</section>

<section id="project-show-body">
    <div class="project-show__content">
        <div class="project-show__content-label">Project Overview</div>
        <div class="project-show__content-copy">
            {!! $project['description'] !!}
        </div>
    </div>
</section>

@if(!empty($relatedProjects))
<section id="project-show-related">
    <div class="project-show__related-head">
        <div class="section-label">More Projects</div>
        <h2 class="project-show__related-title">Keep exploring the work</h2>
    </div>

    <div class="project-show__related-grid">
        @foreach($relatedProjects as $relatedProject)
            <a href="{{ route('project.show', $relatedProject['slug']) }}" class="project-show__card">
                <div class="project-show__card-image" style="{{ filled($relatedProject['image']) ? "background-image: url('{$relatedProject['image']}');" : '' }}" aria-label="{{ $relatedProject['image_alt'] ?? $relatedProject['title'] }}"></div>
                <div class="project-show__card-body">
                    <div class="project-show__card-meta">
                        <span class="project-show__tag">{{ $relatedProject['category'] }}</span>
                        <span class="project-show__tag">{{ $relatedProject['year'] }}</span>
                    </div>
                    <h3 class="project-show__card-title">{{ $relatedProject['title'] }}</h3>
                    <p class="project-show__card-desc">{{ strip_tags($relatedProject['description']) }}</p>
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
