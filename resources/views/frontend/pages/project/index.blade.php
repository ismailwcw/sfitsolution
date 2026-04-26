@extends('frontend.layouts.app')

@section('title', 'Our projects |  ')
@section('show_intouch', true)
@section('show_outro', true)

@section('content')
<section class="cb-tophead">
    <div class="cb-tophead-container -lg">
        <div class="cb-tophead-header"><h1>Our projects</h1></div>
        <div class="cb-tophead-title -lg">
            <h2>We help bring ideas to life and create digital products that work.</h2>
        </div>
    </div>
</section>
<section class="cb-entrylist">
    <div class="cb-entrylist-container -lg">
        <div class="cb-entrylist-header">
            <h2>Featured work</h2>
        </div>
        <div class="cb-entrylist-text">
            <p>Browse the latest projects managed from the CMS.</p>
        </div>
        <div class="cb-entrylist-items -cards">
            @forelse($projects as $project)
                <div class="cb-entrylist-item" data-categories='{{ json_encode([$project->category ?? 'Project']) }}'>
                    <a class="cb-card" href="{{ route('projects.show', $project->slug) }}" data-cursor-text="Explore" aria-label="{{ $project->title }}">
                        <div class="cb-card-preview -sm">
                            <div class="cb-card-preview-media">
                                <picture>
                                    <img src="{{ $project->thumbnail ? asset('uploads/projects/' . $project->thumbnail) : asset('frontend/assets/projects/default-cover.jpg') }}"
                                        alt="{{ $project->title }}">
                                </picture>
                            </div>
                        </div>
                        <div class="cb-card-caption">
                            <b>{{ $project->title }}</b>
                            <span>{{ $project->subtitle ?: \Illuminate\Support\Str::limit($project->short_description, 80) }}</span>
                        </div>
                    </a>
                </div>
            @empty
                <div class="cb-entrylist-item">
                    <p>No projects found yet. Add projects from the admin panel.</p>
                </div>
            @endforelse
        </div>
    </div>
</section>
<section class="cb-summary" data-cursor="-inverse" id="projects-summary">
    <div class="cb-summary-content -rt">
        <div class="cb-summary-container -lg">
            <div class="cb-summary-header">
                <h2>From concept to launch</h2>
            </div>
            <div class="cb-summary-divider">
                <div class="cb-divider"></div>
            </div>
            <div class="cb-summary-grid">
                <div class="cb-summary-grid-col -left">
                    <div class="cb-summary-caption">
                        <h3>Design, development, and growth</h3>
                    </div>
                </div>
                <div class="cb-summary-grid-col -right">
                    <div class="cb-summary-info">
                        <div class="cb-summary-text">
                            <p>Every project is built to meet business goals, improve user experience, and launch with confidence.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
