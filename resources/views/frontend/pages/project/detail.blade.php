@extends('frontend.layouts.app')

@section('title', $project->title . ' | Projects')
@section('show_intouch', true)

@section('content')
<section class="cb-tophead">
    <div class="cb-tophead-container -lg">
        <div class="cb-tophead-header"><h1>{{ $project->title }}</h1></div>
        <div class="cb-tophead-title">
            <h2>
                {{ $project->subtitle ?: 'Project showcase' }}
            </h2>
        </div>
    </div>
</section>
<section class="cb-preview">
    <div class="cb-preview-container -sm">
        <div class="cb-preview-main -lg">
            <div class="cb-preview-media">
                @if($project->video)
                    <video
                        src="{{ asset('uploads/projects/' . $project->video) }}"
                        autoplay=""
                        playsinline=""
                        loop=""
                        muted=""
                    ></video>
                @elseif($project->featured_image)
                    <img src="{{ asset('uploads/projects/' . $project->featured_image) }}" alt="{{ $project->title }}">
                @elseif($project->thumbnail)
                    <img src="{{ asset('uploads/projects/' . $project->thumbnail) }}" alt="{{ $project->title }}">
                @else
                    <div class="cb-preview-placeholder">
                        <img src="{{ asset('frontend/assets/uploads/default-project.jpg') }}" alt="{{ $project->title }}">
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>
<section class="cb-overview" id="overview">
    <div class="cb-overview-content -rp">
        <div class="cb-overview-container -lg">
            <div class="cb-overview-grid">
                <div class="cb-overview-grid-col -left">
                    <div class="cb-overview-caption">
                        <h2>The project</h2>
                    </div>
                </div>
                <div class="cb-overview-grid-col -right">
                    <div class="cb-overview-info">
                        <div class="cb-overview-text">
                            <p>{{ $project->long_description ?: $project->short_description }}</p>
                        </div>
                        <div class="cb-overview-links">
                            @if($project->project_url)
                                <a
                                    class="cb-overview-link"
                                    href="{{ $project->project_url }}"
                                    rel="noopener"
                                    target="_blank"
                                ><span>Launch project</span></a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@if($project->client_name || $project->category || $project->technologies)
<section class="cb-overview" id="details">
    <div class="cb-overview-content">
        <div class="cb-overview-container -lg">
            <div class="cb-overview-header">
                <h2>Project details</h2>
            </div>
            <div class="cb-overview-divider">
                <div class="cb-divider"></div>
            </div>
            <div class="cb-overview-grid">
                <div class="cb-overview-grid-col -left">
                    <div class="cb-overview-caption">
                        <h3>Technical specs</h3>
                    </div>
                </div>
                <div class="cb-overview-grid-col -right">
                    <div class="cb-overview-info">
                        <div class="cb-overview-text">
                            <ul class="cb-list">
                                @if($project->client_name)
                                    <li><strong>Client:</strong> {{ $project->client_name }}</li>
                                @endif
                                @if($project->category)
                                    <li><strong>Category:</strong> {{ $project->category }}</li>
                                @endif
                                @if($project->technologies)
                                    <li><strong>Technologies:</strong> {{ $project->technologies }}</li>
                                @endif
                                @if($project->status)
                                    <li><strong>Status:</strong> {{ ucfirst($project->status) }}</li>
                                @endif
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endif
@endsection
