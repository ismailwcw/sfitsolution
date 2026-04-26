@extends('frontend.layouts.app')

@section('title', $blog->title . ' | Blog')
@section('show_intouch', true)
@section('show_outro', true)

@section('content')
<article class="cb-article">
    <div class="cb-article-container">
        <div class="cb-article-details">
            <div class="cb-article-detail -category">
                {{ $blog->category ? $blog->category->name : 'News' }}
            </div>
            <time
                class="cb-article-detail -date"
                datetime="{{ $blog->publish_date ?? $blog->created_at }}"
            >
                {{ $blog->formatted_publish_date ?? ($blog->publish_date ? \Carbon\Carbon::parse($blog->publish_date)->format('m/d/Y') : ($blog->created_at ? \Carbon\Carbon::parse($blog->created_at)->format('m/d/Y') : '')) }}
            </time>
        </div>
        <div class="cb-article-header">
            <h1>{{ $blog->title }}</h1>
        </div>
        <div class="cb-article-brief">
            <p>{{ $blog->short_description }}</p>
        </div>
        <div class="cb-article-poster">
            @if($blog->video)
                <video
                    src="{{ asset('uploads/blogs/' . $blog->video) }}"
                    autoplay=""
                    playsinline=""
                    loop=""
                    muted=""
                ></video>
            @elseif($blog->image)
                <img src="{{ asset('uploads/blogs/' . $blog->image) }}" alt="{{ $blog->title }}">
            @else
                <div class="cb-article-poster-placeholder">
                    <img src="{{ asset('frontend/assets/uploads/default-blog.jpg') }}" alt="{{ $blog->title }}">
                </div>
            @endif
        </div>
        <div class="cb-article-grid">
            <div class="cb-article-grid-col -left">
                <div class="cb-article-text">
                    {!! $blog->long_description !!}
                </div>
            </div>
            <div class="cb-article-grid-col -right">
                <aside class="cb-article-aside">
                    <div class="cb-article-title">Share</div>
                    <div class="cb-article-socials">
                        <div class="cb-article-social">
                            <button
                                class="cb-btn cb-btn_round -sm -inverse"
                                data-clipboard-copy="{{ route('blog.show', $blog->slug) }}"
                                title="Copy link"
                            >
                                <span class="cb-btn_round-icon">
                                    <svg class="cb-svgsprite -link">
                                        <use xlink:href="{{ asset('frontend/assets/sprites/svgsprites.svg#link') }}"></use>
                                    </svg>
                                </span>
                                <span class="cb-btn_round-alt">
                                    <span class="cb-btn_round-icon">
                                        <svg class="cb-svgsprite -check" style="stroke-width: 3px;">
                                            <use xlink:href="{{ asset('frontend/assets/sprites/svgsprites.svg#check') }}"></use>
                                        </svg>
                                    </span>
                                </span>
                            </button>
                        </div>
                        <div class="cb-article-social">
                            <a
                                class="cb-btn cb-btn_round -sm -inverse"
                                href="https://twitter.com/intent/tweet?url={{ urlencode(route('blog.show', $blog->slug)) }}&text={{ urlencode($blog->title) }}"
                                target="_blank"
                                title="Share on Twitter"
                            >
                                <span class="cb-btn_round-icon">
                                    <svg class="cb-svgsprite -twitter">
                                        <use xlink:href="{{ asset('frontend/assets/sprites/svgsprites.svg#twitter') }}"></use>
                                    </svg>
                                </span>
                            </a>
                        </div>
                        <div class="cb-article-social">
                            <a
                                class="cb-btn cb-btn_round -sm -inverse"
                                href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(route('blog.show', $blog->slug)) }}"
                                target="_blank"
                                title="Share on Facebook"
                            >
                                <span class="cb-btn_round-icon">
                                    <svg class="cb-svgsprite -facebook">
                                        <use xlink:href="{{ asset('frontend/assets/sprites/svgsprites.svg#facebook') }}"></use>
                                    </svg>
                                </span>
                            </a>
                        </div>
                        <div class="cb-article-social">
                            <a
                                class="cb-btn cb-btn_round -sm -inverse"
                                href="https://www.linkedin.com/sharing/share-offsite/?url={{ urlencode(route('blog.show', $blog->slug)) }}"
                                target="_blank"
                                title="Share on LinkedIn"
                            >
                                <span class="cb-btn_round-icon">
                                    <svg class="cb-svgsprite -linkedin">
                                        <use xlink:href="{{ asset('frontend/assets/sprites/svgsprites.svg#linkedin') }}"></use>
                                    </svg>
                                </span>
                            </a>
                        </div>
                    </div>
                    @if($blog->user)
                        <div class="cb-article-title">Author</div>
                        <div class="cb-article-author">
                            <div class="cb-article-author-name">{{ $blog->user->name }}</div>
                        </div>
                    @endif
                </aside>
            </div>
        </div>
    </div>
</article>
@endsection