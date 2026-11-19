@extends($activeTemplate . 'layouts.marketing')

@section('content')
<section class="pg-hero">
    <h1>Hospitality SaaS <span class="accent">insights</span></h1>
    <p class="lede">Articles on Revenue AI, cloud POS performance, property automation, and the engineering behind PixelGo's 14-minute guest response standard.</p>
    <div class="cta-row">
        <form action="{{ route('blog.index') }}" method="GET" style="display:flex;gap:8px;flex-wrap:wrap;justify-content:center;width:100%;max-width:640px">
            @if($category && $category !== 'all')
                <input type="hidden" name="category" value="{{ $category }}">
            @endif
            <input type="text" name="search" class="input" style="flex:1;min-width:200px" placeholder="Search by topic, RevPAR, AI, cloud technology..." value="{{ $search }}">
            <button type="submit" class="btn">Search</button>
        </form>
    </div>
    <div class="cta-row">
        <a href="{{ route('blog.index') }}" class="btn{{ !$category || $category == 'all' ? '' : '-ghost' }}">All articles</a>
        @foreach(['SaaS Insights', 'Revenue AI', 'POS & KDS', 'Product Updates', 'Hospitality Tech'] as $cat)
        <a href="{{ route('blog.byCategory', $cat) }}" class="btn{{ $category == $cat ? '' : '-ghost' }}">{{ $cat }}</a>
        @endforeach
    </div>
</section>

<section class="sec">
    <div class="wrap">
        @if($search || $tag || ($category && $category !== 'all'))
        <p style="margin-bottom:24px">
            @if($search) Showing results for: <strong>"{{ $search }}"</strong> @endif
            @if($category && $category !== 'all') Category: <strong>{{ $category }}</strong> @endif
            @if($tag) Tag: <strong>#{{ $tag }}</strong> @endif
            <a href="{{ route('blog.index') }}" class="link-arrow" style="margin-left:12px">Clear filters</a>
        </p>
        @endif

        <div class="card-grid">
            @forelse($posts as $post)
            <article class="m-card" style="padding:0;overflow:hidden;display:flex;flex-direction:column">
                @php($fallbackImgs = ['/assets/templates/basic/mistral/images/img1.jpeg', '/assets/templates/basic/mistral/images/img2.jpeg', '/assets/templates/basic/mistral/images/img3.jpeg', '/assets/templates/basic/mistral/images/img4.jpeg'])
                @if($post->cover_image)
                    <img src="{{ $post->coverImageUrl ?: $fallbackImgs[$loop->index % 4] }}" alt="{{ $post->title }}" width="640" height="640" style="width:100%;height:220px;object-fit:cover">
                @else
                    <img src="{{ $fallbackImgs[$loop->index % 4] }}" alt="{{ $post->title }}" width="640" height="640" style="width:100%;height:220px;object-fit:cover">
                @endif
                <div style="padding:24px;display:flex;flex-direction:column;flex:1">
                    <p><span class="m-tag">{{ $post->category }}</span></p>
                    <p style="margin-top:12px">{{ showDateTime($post->published_at, 'd M, Y') }} &middot; {{ $post->reading_time_minutes }} min read &middot; {{ number_format($post->views) }} views</p>
                    <h3 style="margin-top:8px"><a href="{{ route('blog.detail', $post->slug) }}">{{ $post->title }}</a></h3>
                    <p style="margin-top:8px;flex:1">{{ $post->excerpt ?: strLimit(strip_tags($post->content_md), 140) }}</p>
                    <p style="margin-top:16px">{{ $post->author_name ?: 'PixelGo Team' }}</p>
                    <p style="margin-top:12px"><a href="{{ route('blog.detail', $post->slug) }}" class="link-arrow">Read article</a></p>
                </div>
            </article>
            @empty
            <div class="empty" style="grid-column:1 / -1">
                <h2>No articles found</h2>
                <p>We could not find any blog posts matching your search criteria. Check back soon or clear your filters to view all our published articles.</p>
                <p style="margin-top:16px"><a href="{{ route('blog.index') }}" class="btn">View all articles</a></p>
            </div>
            @endforelse
        </div>

        @if($posts->hasPages())
        <div style="margin-top:40px;display:flex;justify-content:center">
            {{ paginateLinks($posts) }}
        </div>
        @endif
    </div>
</section>
@endsection
