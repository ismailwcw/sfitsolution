@extends('frontend.layouts.app')

@section('title', ($pageSettings->services_title ?? 'Services') . ' | ')
@section('show_intouch', true)
@section('show_outro', true)

@section('content')
<section class="cb-tophead">
    <div class="cb-tophead-container -lg">
        <div class="cb-tophead-header"><h1>{{ $pageSettings->services_title ?? 'Our services' }}</h1></div>
        <div class="cb-tophead-title -lg">
            <h2>{{ $pageSettings->services_description ?? 'We offer comprehensive digital solutions.' }}</h2>
        </div>
    </div>
</section>
<section class="cb-entrylist">
    <div class="cb-entrylist-container -lg">
        <div class="cb-entrylist-header">
            <h2>Explore our services</h2>
        </div>
        <div class="cb-entrylist-text">
            <p>{{ $pageSettings->services_description ?? 'Browse the services we provide.' }}</p>
        </div>
        <div class="cb-entrylist-items -cards">
            @forelse($services as $service)
                <div class="cb-entrylist-item" data-categories='{{ json_encode([$service->category ?? 'Service']) }}'>
                    <a href="{{ $service->slug ? route('services.show', $service->slug) : '#' }}" class="cb-card">
                        <div class="cb-card-preview -sm">
                            <div class="cb-card-preview-media">
                                <picture>
                                    <img src="{{ $service->image ? asset('uploads/services/' . $service->image) : asset('frontend/assets/service-default.jpg') }}" alt="{{ $service->title }}">
                                </picture>
                            </div>
                        </div>
                        <div class="cb-card-caption">
                            <b>{{ $service->title }}</b>
                            <p>{{ $service->short_description }}</p>
                        </div>
                    </a>
                </div>
            @empty
                <div class="cb-entrylist-item">
                    <p>No services found yet. Add services from the admin panel.</p>
                </div>
            @endforelse
        </div>
    </div>
</section>
<section class="cb-summary" data-cursor="-inverse" id="services-summary">
    <div class="cb-summary-content -rt">
        <div class="cb-summary-container -lg">
            <div class="cb-summary-header">
                <h2>Why choose our services?</h2>
            </div>
            <div class="cb-summary-divider">
                <div class="cb-divider"></div>
            </div>
            <div class="cb-summary-grid">
                <div class="cb-summary-grid-col -left">
                    <div class="cb-summary-caption">
                        <h3>Quality and innovation</h3>
                    </div>
                </div>
                <div class="cb-summary-grid-col -right">
                    <div class="cb-summary-info">
                        <div class="cb-summary-text">
                            <p>We deliver high-quality services with innovative solutions tailored to your needs.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
