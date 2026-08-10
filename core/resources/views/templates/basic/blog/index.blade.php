@extends($activeTemplate . 'layouts.marketing')

@section('content')
<style>
    /* BLOG LISTING LUXURY THEME */
    .blog-hero {
        padding: 150px 20px 80px;
        position: relative;
        overflow: hidden;
        background: radial-gradient(circle at 50% 20%, rgba(201, 168, 76, 0.18), transparent 70%), #0a0d1a;
        border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        text-align: center;
    }
    .blog-hero::before {
        content: '';
        position: absolute;
        top: -100px;
        left: 50%;
        transform: translateX(-50%);
        width: 600px;
        height: 300px;
        background: radial-gradient(circle, rgba(201, 168, 76, 0.2) 0%, transparent 70%);
        filter: blur(60px);
        pointer-events: none;
    }
    .blog-hero-title {
        font-size: clamp(2.2rem, 4.5vw, 3.5rem);
        font-weight: 800;
        color: #ffffff;
        letter-spacing: -0.02em;
        margin-bottom: 15px;
        line-height: 1.2;
    }
    .blog-hero-title span {
        background: linear-gradient(135deg, #fff 0%, #c9a84c 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }
    .blog-hero-subtitle {
        font-size: 1.15rem;
        color: #a0a8c0;
        max-width: 680px;
        margin: 0 auto 35px;
        line-height: 1.6;
    }

    /* SEARCH & FILTER BAR */
    .blog-filter-bar {
        max-width: 900px;
        margin: 0 auto;
    }
    .blog-search-form {
        display: flex;
        gap: 10px;
        background: rgba(255, 255, 255, 0.04);
        border: 1px solid rgba(255, 255, 255, 0.12);
        padding: 8px 12px;
        border-radius: 50px;
        backdrop-filter: blur(10px);
        margin-bottom: 25px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
    }
    .blog-search-input {
        flex: 1;
        background: transparent;
        border: none;
        color: #fff;
        font-size: 1rem;
        padding: 6px 15px;
        outline: none;
    }
    .blog-search-input::placeholder {
        color: #6a7490;
    }
    .blog-search-btn {
        background: linear-gradient(135deg, #c9a84c 0%, #a68529 100%);
        color: #0e1224;
        font-weight: 700;
        border: none;
        padding: 10px 24px;
        border-radius: 40px;
        cursor: pointer;
        transition: transform 0.2s, box-shadow 0.2s;
    }
    .blog-search-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(201, 168, 76, 0.4);
    }

    .blog-categories {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        justify-content: center;
    }
    .blog-cat-pill {
        padding: 8px 18px;
        border-radius: 30px;
        font-size: 0.9rem;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.3s ease;
        border: 1px solid rgba(255, 255, 255, 0.1);
        background: rgba(255, 255, 255, 0.03);
        color: #cbd5e1;
    }
    .blog-cat-pill:hover, .blog-cat-pill.active {
        background: #c9a84c;
        color: #0e1224;
        border-color: #c9a84c;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(201, 168, 76, 0.3);
    }

    /* GRID & CARD STYLES */
    .blog-grid-section {
        padding: 80px 20px 100px;
        background: #0b0e1d;
        min-height: 600px;
    }
    .blog-grid {
        max-width: 1240px;
        margin: 0 auto;
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(360px, 1fr));
        gap: 30px;
    }
    @media (max-width: 768px) {
        .blog-grid {
            grid-template-columns: 1fr;
        }
    }
    .blog-card {
        background: rgba(255, 255, 255, 0.025);
        border: 1px solid rgba(255, 255, 255, 0.07);
        border-radius: 16px;
        overflow: hidden;
        transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
        display: flex;
        flex-direction: column;
        position: relative;
    }
    .blog-card:hover {
        transform: translateY(-8px);
        border-color: rgba(201, 168, 76, 0.4);
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.5), 0 0 20px rgba(201, 168, 76, 0.15);
    }
    .blog-card-img-wrap {
        position: relative;
        width: 100%;
        height: 220px;
        overflow: hidden;
        background: #14192d;
    }
    .blog-card-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.6s ease;
    }
    .blog-card:hover .blog-card-img {
        transform: scale(1.08);
    }
    .blog-card-cat {
        position: absolute;
        top: 16px;
        left: 16px;
        background: rgba(14, 18, 36, 0.85);
        backdrop-filter: blur(6px);
        border: 1px solid rgba(201, 168, 76, 0.5);
        color: #c9a84c;
        font-size: 0.78rem;
        font-weight: 700;
        padding: 5px 12px;
        border-radius: 20px;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }
    .blog-card-body {
        padding: 24px;
        display: flex;
        flex-direction: column;
        flex: 1;
    }
    .blog-card-meta {
        display: flex;
        align-items: center;
        gap: 15px;
        font-size: 0.84rem;
        color: #838fae;
        margin-bottom: 12px;
    }
    .blog-card-meta i {
        color: #c9a84c;
        margin-right: 4px;
    }
    .blog-card-title {
        font-size: 1.3rem;
        font-weight: 700;
        color: #ffffff;
        margin-bottom: 12px;
        line-height: 1.4;
        transition: color 0.3s;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    .blog-card:hover .blog-card-title {
        color: #c9a84c;
    }
    .blog-card-excerpt {
        font-size: 0.94rem;
        color: #9ba4c0;
        line-height: 1.6;
        margin-bottom: 24px;
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
        overflow: hidden;
        flex: 1;
    }
    .blog-card-footer {
        padding-top: 18px;
        border-top: 1px solid rgba(255, 255, 255, 0.06);
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .blog-author {
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .blog-author-avatar {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        background: linear-gradient(135deg, #c9a84c, #1e2540);
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        font-weight: 700;
        font-size: 0.85rem;
    }
    .blog-author-name {
        font-size: 0.88rem;
        font-weight: 600;
        color: #e2e8f0;
    }
    .blog-read-more {
        font-size: 0.88rem;
        font-weight: 700;
        color: #c9a84c;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        transition: gap 0.3s;
    }
    .blog-read-more:hover {
        gap: 8px;
        color: #fff;
    }
</style>

<!-- HERO & SEARCH SECTION -->
<section class="blog-hero">
    <div class="container">
        <h1 class="blog-hero-title">Hospitality SaaS <span>Insights & Architecture</span></h1>
        <p class="blog-hero-subtitle">
            Explore cutting-edge articles on Revenue AI, cloud POS performance, property automation, and the engineering behind PixelGo's 14-minute guest response standard.
        </p>

        <div class="blog-filter-bar">
            <form action="{{ route('blog.index') }}" method="GET" class="blog-search-form">
                @if($category && $category !== 'all')
                    <input type="hidden" name="category" value="{{ $category }}">
                @endif
                <input type="text" name="search" class="blog-search-input" placeholder="Search by topic, RevPAR, AI, cloud technology..." value="{{ $search }}">
                <button type="submit" class="blog-search-btn"><i class="las la-search"></i> Search</button>
            </form>

            <div class="blog-categories">
                <a href="{{ route('blog.index') }}" class="blog-cat-pill {{ !$category || $category == 'all' ? 'active' : '' }}">
                    All Articles
                </a>
                @foreach(['SaaS Insights', 'Revenue AI', 'POS & KDS', 'Product Updates', 'Hospitality Tech'] as $cat)
                <a href="{{ route('blog.byCategory', $cat) }}" class="blog-cat-pill {{ $category == $cat ? 'active' : '' }}">
                    {{ $cat }}
                </a>
                @endforeach
            </div>
        </div>
    </div>
</section>

<!-- ARTICLES GRID -->
<section class="blog-grid-section">
    <div class="container">
        @if($search || $tag || ($category && $category !== 'all'))
        <div class="d-flex justify-content-between align-items-center mb-4 pb-3" style="border-bottom: 1px solid rgba(255,255,255,0.08); max-width: 1240px; margin: 0 auto;">
            <span class="text--light fs-5">
                @if($search) Showing results for: <strong class="text--primary">"{{ $search }}"</strong> @endif
                @if($category && $category !== 'all') Category: <strong class="text--primary">{{ $category }}</strong> @endif
                @if($tag) Tag: <strong class="text--primary">#{{ $tag }}</strong> @endif
            </span>
            <a href="{{ route('blog.index') }}" class="btn btn-sm btn-outline--danger"><i class="las la-times"></i> Clear Filters</a>
        </div>
        @endif

        <div class="blog-grid">
            @forelse($posts as $post)
            <article class="blog-card">
                <div class="blog-card-img-wrap">
                    @if($post->cover_image)
                        <img src="{{ $post->coverImageUrl ?: asset('assets/images/default.png') }}" alt="{{ $post->title }}" class="blog-card-img">
                    @else
                        <div style="width:100%; height:100%; display:flex; align-items:center; justify-content:center; background:linear-gradient(135deg, #161c33 0%, #0e1224 100%);">
                            <i class="las la-newspaper fs-1 style='color:#c9a84c; opacity:0.4; font-size:4rem;'"></i>
                        </div>
                    @endif
                    <span class="blog-card-cat">{{ $post->category }}</span>
                </div>

                <div class="blog-card-body">
                    <div class="blog-card-meta">
                        <span><i class="las la-calendar"></i> {{ showDateTime($post->published_at, 'd M, Y') }}</span>
                        <span><i class="las la-clock"></i> {{ $post->reading_time_minutes }} min read</span>
                        <span><i class="las la-eye"></i> {{ number_format($post->views) }} views</span>
                    </div>

                    <a href="{{ route('blog.detail', $post->slug) }}" class="text-decoration-none">
                        <h2 class="blog-card-title">{{ $post->title }}</h2>
                    </a>

                    <p class="blog-card-excerpt">
                        {{ $post->excerpt ?: strLimit(strip_tags($post->content_md), 140) }}
                    </p>

                    <div class="blog-card-footer">
                        <div class="blog-author">
                            <div class="blog-author-avatar">
                                {{ strtoupper(substr($post->author_name ?: 'P', 0, 1)) }}
                            </div>
                            <span class="blog-author-name">{{ $post->author_name ?: 'PixelGo Team' }}</span>
                        </div>
                        <a href="{{ route('blog.detail', $post->slug) }}" class="blog-read-more">
                            Read Article <i class="las la-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </article>
            @empty
            <div class="col-12 text-center py-5" style="grid-column: 1 / -1;">
                <div style="max-width: 480px; margin: 60px auto; padding: 40px; background: rgba(255,255,255,0.02); border: 1px solid rgba(255,255,255,0.06); border-radius: 16px;">
                    <i class="las la-folder-open fs-1 mb-3" style="color: #c9a84c; font-size: 3.5rem;"></i>
                    <h3 class="text-white mb-2">No Articles Found</h3>
                    <p class="text--muted mb-4">We couldn't find any blog posts matching your search criteria. Check back soon or clear your filters to view all our published articles.</p>
                    <a href="{{ route('blog.index') }}" class="btn btn--primary"><i class="las la-redo"></i> View All Articles</a>
                </div>
            </div>
            @endforelse
        </div>

        @if($posts->hasPages())
        <div class="mt-5 d-flex justify-content-center">
            {{ paginateLinks($posts) }}
        </div>
        @endif
    </div>
</section>
@endsection
