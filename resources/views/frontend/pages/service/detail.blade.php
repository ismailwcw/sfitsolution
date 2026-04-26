@extends('frontend.layouts.app')

@section('title', $service->title . ' | Services')
@section('show_intouch', true)

@section('content')
<section class="cb-tophead">
    <div class="cb-tophead-container -lg">
        <div class="cb-tophead-header">
            <h1>{{ $service->title }}</h1>
        </div>
        <div class="cb-tophead-title">
            <h2>
                {{ $service->short_description ?: 'Professional service offering' }}
            </h2>
        </div>
    </div>
</section>
<section class="cb-preview">
    <div class="cb-preview-container -sm">
        <div class="cb-preview-main -lg">
            <div class="cb-preview-media">
                @if($service->image)
                    <img
                        src="{{ asset('uploads/services/' . $service->image) }}"
                        alt="{{ $service->title }}"
                    >
                @else
                    <div class="cb-preview-placeholder">
                        <img src="{{ asset('frontend/assets/uploads/default-service.jpg') }}" alt="{{ $service->title }}">
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>
<section class="cb-overview" id="brief">
    <div class="cb-overview-content">
        <div class="cb-overview-container -lg">
            <div class="cb-overview-header">
                <h2>
                    Service details
                </h2>
            </div>
            <div class="cb-overview-divider">
                <div class="cb-divider"></div>
            </div>
            <div class="cb-overview-grid">
                <div class="cb-overview-grid-col -left">
                    <div class="cb-overview-caption">
                        <h3>
                            {{ $service->title }}
                        </h3>
                    </div>
                </div>
                <div class="cb-overview-grid-col -right">
                    <div class="cb-overview-info">
                        <div class="cb-overview-text">
                            <p>{{ $service->long_description ?: $service->short_description }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@if($service->category || $service->price)
<section class="cb-overview" id="specs">
    <div class="cb-overview-content">
        <div class="cb-overview-container -lg">
            <div class="cb-overview-header">
                <h2>Service specifications</h2>
            </div>
            <div class="cb-overview-divider">
                <div class="cb-divider"></div>
            </div>
            <div class="cb-overview-grid">
                <div class="cb-overview-grid-col -left">
                    <div class="cb-overview-caption">
                        <h3>Details</h3>
                    </div>
                </div>
                <div class="cb-overview-grid-col -right">
                    <div class="cb-overview-info">
                        <div class="cb-overview-text">
                            <ul class="cb-list">
                                @if($service->category)
                                    <li><strong>Category:</strong> {{ $service->category }}</li>
                                @endif
                                @if($service->price)
                                    <li><strong>Price:</strong> {{ $service->price }}</li>
                                @endif
                                @if($service->status)
                                    <li><strong>Status:</strong> {{ ucfirst($service->status) }}</li>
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