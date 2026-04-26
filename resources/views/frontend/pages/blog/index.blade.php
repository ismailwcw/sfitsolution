@extends('frontend.layouts.app')

@section('title', ($pageSettings->blog_title ?? 'Blog') . ' | ')
@section('show_intouch', true)
@section('show_outro', true)

@section('content')
<section class="cb-tophead">
    <div class="cb-tophead-container -lg">
        <div class="cb-tophead-header"><h1>{{ $pageSettings->blog_title ?? 'Blog' }}</h1></div>
        <div class="cb-tophead-title -lg">
            <h2>{{ $pageSettings->blog_description ?? 'News and insights on all things design by our team.' }}</h2>
        </div>
    </div>
</section>
<section class="cb-entrylist">
    <div class="cb-entrylist-container">
        <div class="cb-entrylist-header">
            <h2>Latest posts</h2>
        </div>
        <div class="cb-entrylist-text">
            <p>Read the latest posts managed from the backend CMS.</p>
        </div>
        <div class="cb-entrylist-items">
            @forelse($blogs as $blog)
                <div class="cb-entrylist-item" data-categories='{{ json_encode([$blog->category ? $blog->category->name : 'News']) }}'>
                    <a class="cb-entry" href="{{ route('blog.show', $blog->slug) }}">
                        <div class="cb-entry-thumbnail">
                            <picture>
                                <img src="{{ $blog->image ? asset('uploads/blogs/' . $blog->image) : asset('frontend/assets/uploads/default-blog.jpg') }}"
                                    loading="lazy" alt="{{ $blog->title }}">
                            </picture>
                        </div>
                        <div class="cb-entry-category">{{ $blog->category ? $blog->category->name : 'News' }}</div>
                        <div class="cb-entry-title">{{ $blog->title }}</div>
                        <div class="cb-entry-date">{{ $blog->formatted_publish_date ?? ($blog->publish_date ? \Carbon\Carbon::parse($blog->publish_date)->format('m/d/Y') : ($blog->created_at ? \Carbon\Carbon::parse($blog->created_at)->format('m/d/Y') : '')) }}</div>
                    </a>
                </div>
            @empty
                <div class="cb-entrylist-item">
                    <div class="cb-entry-title">No blog posts are published yet.</div>
                </div>
            @endforelse
        </div>

        <!-- Pagination -->
        @if($blogs->hasPages())
            <div class="cb-pagination">
                {{ $blogs->links() }}
            </div>
        @endif
    </div>
</section>
@endsection
