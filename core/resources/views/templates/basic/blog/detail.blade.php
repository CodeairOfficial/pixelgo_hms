@extends($activeTemplate . 'layouts.marketing')

@push('style')
<style>
    /* LUXURY BLOG DETAIL THEME */
    .blog-detail-hero {
        padding: 140px 20px 60px;
        background: radial-gradient(circle at 50% 15%, rgba(201, 168, 76, 0.16), transparent 70%), #0b0e1d;
        border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        position: relative;
        text-align: center;
    }
    .blog-breadcrumb {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        font-size: 0.88rem;
        color: #838fae;
        margin: 0 auto 25px auto;
        flex-wrap: wrap;
        text-align: center;
        width: 100%;
    }
    .blog-breadcrumb a {
        color: #cbd5e1;
        text-decoration: none;
        transition: color 0.3s;
    }
    .blog-breadcrumb a:hover {
        color: #c9a84c;
    }
    .blog-detail-title {
        font-size: clamp(2rem, 4vw, 3.2rem);
        font-weight: 800;
        color: #ffffff;
        line-height: 1.25;
        max-width: 960px;
        margin: 0 auto 25px auto;
        letter-spacing: -0.02em;
        text-align: center;
        width: 100%;
    }
    .blog-detail-meta {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 20px;
        font-size: 0.92rem;
        color: #a0a8c0;
        flex-wrap: wrap;
        text-align: center;
        width: 100%;
        margin: 0 auto;
    }
    .blog-detail-meta i {
        color: #c9a84c;
        margin-right: 6px;
    }
    .blog-detail-badge {
        background: rgba(201, 168, 76, 0.15);
        color: #c9a84c;
        border: 1px solid rgba(201, 168, 76, 0.4);
        padding: 4px 14px;
        border-radius: 20px;
        font-weight: 700;
        font-size: 0.8rem;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }

    /* MAIN CONTENT WRAPPER */
    .blog-detail-main {
        padding: 60px 20px 100px;
        background: #090c18;
    }
    .blog-content-layout {
        max-width: 920px;
        margin: 0 auto;
    }
    .blog-cover-img {
        width: 100%;
        max-height: 480px;
        object-fit: cover;
        border-radius: 16px;
        box-shadow: 0 25px 50px rgba(0, 0, 0, 0.5);
        border: 1px solid rgba(255, 255, 255, 0.1);
        margin-bottom: 45px;
    }

    /* MARKDOWN TYPOGRAPHY (.blog-article-body) */
    .blog-article-body {
        color: #d1d8ec;
        font-size: 1.15rem;
        line-height: 1.85;
    }
    .blog-article-body h1,
    .blog-article-body .blog-h1 {
        font-size: 2.3rem;
        font-weight: 800;
        color: #ffffff;
        margin: 45px 0 20px;
    }
    .blog-article-body h2,
    .blog-article-body .blog-h2 {
        font-size: 1.8rem;
        font-weight: 700;
        color: #ffffff;
        margin: 40px 0 18px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        padding-bottom: 12px;
    }
    .blog-article-body h3,
    .blog-article-body .blog-h3 {
        font-size: 1.45rem;
        font-weight: 700;
        color: #f1f5f9;
        margin: 30px 0 14px;
    }
    .blog-article-body h4,
    .blog-article-body .blog-h4 {
        font-size: 1.25rem;
        font-weight: 600;
        color: #e2e8f0;
        margin: 25px 0 12px;
    }
    .blog-article-body p,
    .blog-article-body .blog-p {
        margin-bottom: 24px;
        color: #cbd5e1;
    }
    .blog-article-body strong {
        color: #ffffff;
        font-weight: 700;
    }
    .blog-article-body em {
        color: #e2e8f0;
    }
    .blog-article-body .blog-link {
        color: #c9a84c;
        text-decoration: underline;
        text-underline-offset: 4px;
        transition: color 0.3s;
    }
    .blog-article-body .blog-link:hover {
        color: #fff;
    }
    .blog-article-body .blog-quote {
        background: rgba(201, 168, 76, 0.08);
        border-left: 4px solid #c9a84c;
        padding: 24px 30px;
        border-radius: 0 12px 12px 0;
        margin: 35px 0;
        font-style: italic;
        color: #f8fafc;
        font-size: 1.2rem;
    }
    .blog-article-body .blog-code-box {
        background: #0d1120;
        border: 1px solid rgba(255, 255, 255, 0.12);
        border-radius: 12px;
        padding: 20px;
        margin: 30px 0;
        overflow-x: auto;
        box-shadow: inset 0 2px 10px rgba(0,0,0,0.5);
    }
    .blog-article-body .blog-code-box code {
        font-family: 'Courier New', Courier, monospace;
        color: #38bdf8;
        font-size: 0.96rem;
    }
    .blog-article-body .blog-inline-code {
        background: rgba(255, 255, 255, 0.1);
        color: #f43f5e;
        padding: 3px 8px;
        border-radius: 6px;
        font-family: monospace;
        font-size: 0.94rem;
    }
    .blog-article-body ul, .blog-article-body ol {
        margin-bottom: 28px;
        padding-left: 28px;
    }
    .blog-article-body li {
        margin-bottom: 12px;
        color: #cbd5e1;
    }
    .blog-article-body figure {
        margin: 35px 0;
        text-align: center;
    }
    .blog-article-body figure img {
        max-width: 100%;
        border-radius: 12px;
        border: 1px solid rgba(255,255,255,0.1);
    }
    .blog-article-body figure figcaption {
        color: #838fae;
        font-size: 0.9rem;
        margin-top: 10px;
    }

    /* SHARE BAR & TAGS */
    .blog-share-bar {
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        text-align: center;
        flex-wrap: wrap;
        gap: 20px;
        padding: 30px 0;
        margin-top: 50px;
        border-top: 1px solid rgba(255, 255, 255, 0.1);
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    }
    .blog-tags {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        align-items: center;
        gap: 8px;
    }
    .blog-tag-pill {
        background: rgba(255, 255, 255, 0.04);
        border: 1px solid rgba(255, 255, 255, 0.1);
        color: #a0a8c0;
        font-size: 0.85rem;
        padding: 6px 14px;
        border-radius: 20px;
        text-decoration: none;
        transition: all 0.3s;
    }
    .blog-tag-pill:hover {
        border-color: #c9a84c;
        color: #c9a84c;
        background: rgba(201, 168, 76, 0.1);
    }
    .blog-social-buttons {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 12px;
    }
    .blog-social-btn {
        width: 42px;
        height: 42px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid rgba(255, 255, 255, 0.15);
        color: #ffffff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
        text-decoration: none;
        transition: all 0.3s;
    }
    .blog-social-btn:hover {
        background: #c9a84c;
        color: #0e1224;
        border-color: #c9a84c;
        transform: translateY(-3px);
    }

    /* AUTHOR PROFILE CARD */
    .blog-author-card {
        margin-top: 60px;
        background: linear-gradient(135deg, rgba(20, 25, 45, 0.8) 0%, rgba(14, 18, 36, 0.95) 100%);
        border: 1px solid rgba(201, 168, 76, 0.3);
        border-radius: 20px;
        padding: 40px;
        display: flex;
        align-items: center;
        gap: 30px;
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.4);
    }
    @media (max-width: 640px) {
        .blog-author-card {
            flex-direction: column;
            text-align: center;
            padding: 30px 20px;
        }
    }
    .author-card-avatar {
        width: 90px;
        height: 90px;
        border-radius: 50%;
        background: linear-gradient(135deg, #c9a84c, #917523);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2.2rem;
        font-weight: 800;
        color: #0e1224;
        flex-shrink: 0;
        box-shadow: 0 0 25px rgba(201, 168, 76, 0.3);
    }
    .author-card-info h4 {
        color: #ffffff;
        font-size: 1.4rem;
        font-weight: 700;
        margin-bottom: 4px;
    }
    .author-card-info .role {
        color: #c9a84c;
        font-size: 0.92rem;
        font-weight: 600;
        margin-bottom: 12px;
        display: block;
    }
    .author-card-info p {
        color: #a0a8c0;
        font-size: 0.96rem;
        line-height: 1.6;
        margin-bottom: 0;
    }

    /* RELATED ARTICLES SECTION */
    .blog-related-section {
        margin-top: 80px;
        padding-top: 60px;
        border-top: 1px solid rgba(255, 255, 255, 0.08);
    }
    .related-title {
        color: #ffffff;
        font-size: 1.8rem;
        font-weight: 800;
        margin-bottom: 30px;
    }
    .related-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 24px;
    }
    @media (max-width: 991px) {
        .related-grid { grid-template-columns: repeat(2, 1fr); }
    }
    @media (max-width: 640px) {
        .related-grid { grid-template-columns: 1fr; }
    }
    .related-card {
        background: linear-gradient(160deg, rgba(20, 25, 45, 0.9) 0%, rgba(10, 13, 26, 0.95) 100%);
        border: 1px solid rgba(255, 255, 255, 0.08);
        border-radius: 18px;
        overflow: hidden;
        display: flex;
        flex-direction: column;
        transition: all 0.45s cubic-bezier(0.165, 0.84, 0.44, 1);
    }
    .related-card:hover {
        transform: translateY(-8px);
        border-color: rgba(201, 168, 76, 0.45);
        box-shadow: 0 20px 45px rgba(0, 0, 0, 0.5), 0 0 20px rgba(201, 168, 76, 0.12);
    }
    .related-card-img {
        position: relative;
        height: 180px;
        overflow: hidden;
        background: linear-gradient(135deg, #141a2e, #0c1022);
    }
    .related-card-img img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.6s ease;
    }
    .related-card:hover .related-card-img img {
        transform: scale(1.08);
    }
    .related-card-img::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        height: 60%;
        background: linear-gradient(to top, rgba(10, 13, 26, 0.95), transparent);
        pointer-events: none;
    }
    .related-card-badge {
        position: absolute;
        top: 14px;
        left: 14px;
        z-index: 2;
        padding: 5px 14px;
        background: rgba(201, 168, 76, 0.2);
        border: 1px solid rgba(201, 168, 76, 0.45);
        color: #c9a84c;
        font-size: 0.72rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        border-radius: 20px;
        backdrop-filter: blur(8px);
    }
    .related-card-body {
        padding: 22px 20px;
        display: flex;
        flex-direction: column;
        flex: 1;
    }
    .related-card-title {
        color: #ffffff;
        font-family: var(--font-display, 'Playfair Display', serif);
        font-size: 1.15rem;
        font-weight: 700;
        line-height: 1.4;
        margin-bottom: 12px;
        text-decoration: none;
        transition: color 0.3s;
        display: block;
    }
    .related-card-title:hover {
        color: #c9a84c;
    }
    .related-card-meta {
        display: flex;
        align-items: center;
        gap: 16px;
        font-size: 0.8rem;
        color: #5a6480;
        margin-top: auto;
        padding-top: 14px;
        border-top: 1px solid rgba(255, 255, 255, 0.06);
    }
    .related-card-meta i {
        margin-right: 4px;
        color: #c9a84c;
    }
    .related-card-arrow {
        margin-left: auto;
        width: 30px;
        height: 30px;
        border-radius: 50%;
        background: rgba(201, 168, 76, 0.1);
        border: 1px solid rgba(201, 168, 76, 0.25);
        display: flex;
        align-items: center;
        justify-content: center;
        color: #c9a84c;
        font-size: 0.85rem;
        transition: all 0.3s;
    }
    .related-card:hover .related-card-arrow {
        background: rgba(201, 168, 76, 0.25);
        transform: translateX(3px);
    }
</style>
@endpush

@section('content')
<!-- JSON-LD SEO SCHEMA -->
<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "Article",
    "headline": "{{ e($post->title) }}",
    "description": "{{ e($post->excerpt ?: strLimit(strip_tags($post->content_md), 160)) }}",
    "image": "{{ $seoImage ?: asset('assets/images/default.png') }}",
    "author": {
        "@type": "Organization",
        "name": "{{ e($post->author_name ?: 'PixelGo Engineering') }}"
    },
    "publisher": {
        "@type": "Organization",
        "name": "PixelGo Hospitality SaaS",
        "logo": {
            "@type": "ImageObject",
            "url": "{{ getImage(getFilePath('logoIcon') . '/logo.png') }}"
        }
    },
    "datePublished": "{{ $post->published_at ? $post->published_at->toIso8601String() : $post->created_at->toIso8601String() }}",
    "dateModified": "{{ $post->updated_at->toIso8601String() }}"
}
</script>

<!-- HERO HEADER -->
<section class="blog-detail-hero">
    <div class="container">
        <div class="blog-breadcrumb">
            <a href="{{ route('home') }}">Home</a>
            <i class="las la-angle-right"></i>
            <a href="{{ route('blog.index') }}">Blog</a>
            <i class="las la-angle-right"></i>
            <a href="{{ route('blog.byCategory', $post->category) }}">{{ $post->category }}</a>
            <i class="las la-angle-right"></i>
            <span>Article Detail</span>
        </div>

        <h1 class="blog-detail-title">{{ $post->title }}</h1>

        <div class="blog-detail-meta">
            <span class="blog-detail-badge">{{ $post->category }}</span>
            <span><i class="las la-user-circle"></i> {{ $post->author_name ?: 'PixelGo Team' }}</span>
            <span><i class="las la-calendar-alt"></i> {{ showDateTime($post->published_at, 'M d, Y') }}</span>
            <span><i class="las la-clock"></i> {{ $post->reading_time_minutes }} min read</span>
            <span><i class="las la-eye"></i> {{ number_format($post->views) }} views</span>
        </div>
    </div>
</section>

<!-- MAIN CONTENT & PROFILE CARD -->
<section class="blog-detail-main">
    <div class="container">
        <div class="blog-content-layout">
            @if($post->cover_image)
                <img src="{{ $post->coverImageUrl ?: asset('assets/images/default.png') }}" alt="{{ $post->title }}" class="blog-cover-img">
            @endif

            <!-- MARKDOWN RENDERED BODY -->
            <div class="blog-article-body">
                @if($post->content_html)
                    @php echo $post->content_html; @endphp
                @else
                    @php echo \App\Helpers\MarkdownHelper::parse($post->content_md); @endphp
                @endif
            </div>

            <!-- SHARE BAR & TAGS -->
            <div class="blog-share-bar">
                <div class="blog-tags">
                    <span class="fw-bold text-white me-2 align-self-center"><i class="las la-tags text--primary"></i> Tags:</span>
                    @if(is_array($post->tags))
                        @foreach($post->tags as $tag)
                            <a href="{{ route('blog.byTag', trim($tag)) }}" class="blog-tag-pill">#{{ trim($tag) }}</a>
                        @endforeach
                    @else
                        <span class="blog-tag-pill">#HospitalitySaaS</span>
                        <span class="blog-tag-pill">#RevPAR</span>
                    @endif
                </div>

                <div class="blog-social-buttons">
                    <span class="fw-bold text-white me-2">Share:</span>
                    <a href="https://www.linkedin.com/shareArticle?mini=true&url={{ urlencode(request()->fullUrl()) }}&title={{ urlencode($post->title) }}" target="_blank" class="blog-social-btn" title="Share on LinkedIn">
                        <i class="lab la-linkedin-in"></i>
                    </a>
                    <a href="https://twitter.com/intent/tweet?url={{ urlencode(request()->fullUrl()) }}&text={{ urlencode($post->title) }}" target="_blank" class="blog-social-btn" title="Tweet on X">
                        <i class="lab la-twitter"></i>
                    </a>
                    <a href="https://api.whatsapp.com/send?text={{ urlencode($post->title . ' - ' . request()->fullUrl()) }}" target="_blank" class="blog-social-btn" title="Share on WhatsApp">
                        <i class="lab la-whatsapp"></i>
                    </a>
                    <button type="button" class="blog-social-btn border-0" id="copyArticleLink" data-url="{{ request()->fullUrl() }}" title="Copy Link">
                        <i class="las la-link"></i>
                    </button>
                </div>
            </div>

            <!-- AUTHOR PROFILE CARD -->
            <div class="blog-author-card">
                <div class="author-card-avatar">
                    {{ strtoupper(substr($post->author_name ?: 'P', 0, 1)) }}
                </div>
                <div class="author-card-info">
                    <h4>{{ $post->author_name ?: 'PixelGo Engineering' }}</h4>
                    <span class="role">{{ $post->author_role ?: 'Hospitality SaaS & AI Architecture Team' }}</span>
                    <p>
                        We build cloud-native POS, Property Management System (PMS), and automated RevPAR intelligence engines for modern luxury hotels and enterprise restaurant chains globally. Our mission is 99.99% uptime and sub-second KDS order routing.
                    </p>
                </div>
            </div>

            <!-- RELATED ARTICLES -->
            @if(isset($relatedPosts) && $relatedPosts->count() > 0)
            <div class="blog-related-section">
                <h3 class="related-title"><i class="las la-lightbulb" style="color:#c9a84c"></i> Related Articles & Insights</h3>
                <div class="related-grid">
                    @foreach($relatedPosts as $item)
                    <a href="{{ route('blog.detail', $item->slug) }}" class="related-card" style="text-decoration:none;">
                        <div class="related-card-img">
                            @if($item->cover_image)
                                <img src="{{ $item->coverImageUrl ?: asset('assets/images/default.png') }}" alt="{{ $item->title }}">
                            @else
                                <div style="width:100%;height:100%;display:flex;align-items:center;justify-content:center;background:linear-gradient(135deg,#182040,#0c1022);">
                                    <span style="font-size:3rem;opacity:0.5;">📄</span>
                                </div>
                            @endif
                            <span class="related-card-badge">{{ $item->category }}</span>
                        </div>
                        <div class="related-card-body">
                            <span class="related-card-title">{{ strLimit($item->title, 60) }}</span>
                            <div class="related-card-meta">
                                <span><i class="las la-clock"></i> {{ $item->reading_time_minutes }} min</span>
                                <span><i class="las la-eye"></i> {{ number_format($item->views) }}</span>
                                <span class="related-card-arrow"><i class="las la-arrow-right"></i></span>
                            </div>
                        </div>
                    </a>
                    @endforeach
                </div>
            </div>
            @endif
        </div>
    </div>
</section>
@endsection

@push('script')
<script>
    (function($){
        "use strict";
        $('#copyArticleLink').on('click', function(){
            const url = $(this).data('url');
            navigator.clipboard.writeText(url).then(() => {
                alert('Article URL copied to clipboard!');
            });
        });
    })(jQuery);
</script>
@endpush
