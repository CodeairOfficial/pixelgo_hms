@extends($activeTemplate . 'layouts.marketing')

@section('content')
<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "Article",
    "headline": "{{ e($post->title) }}",
    "description": "{{ e($post->excerpt ?: strLimit(strip_tags($post->content_md), 160)) }}",
    "image": "{{ $seoImage ?: '/assets/templates/basic/mistral/images/img1.jpeg' }}",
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

<section class="pg-hero">
    <p><a href="{{ route('home') }}" class="back-link">Home</a> &nbsp;/&nbsp; <a href="{{ route('blog.index') }}" class="back-link">Blog</a> &nbsp;/&nbsp; <a href="{{ route('blog.byCategory', $post->category) }}" class="back-link">{{ $post->category }}</a></p>
    <h1>{{ $post->title }}</h1>
    <p class="lede">{{ $post->author_name ?: 'PixelGo Team' }} &middot; {{ showDateTime($post->published_at, 'M d, Y') }} &middot; {{ $post->reading_time_minutes }} min read &middot; {{ number_format($post->views) }} views</p>
    <p style="margin-top:16px"><span class="m-tag">{{ $post->category }}</span></p>
</section>

<section class="sec">
    <div class="wrap">
        <div class="prose" style="max-width:920px">
            <div class="hero-media" style="margin:0 auto 40px">
                <img src="{{ $post->coverImageUrl ?: '/assets/images/default.png' }}" alt="{{ $post->title }}" width="640" height="640">
            </div>
            @if($post->content_html)
                @php echo $post->content_html; @endphp
            @else
                @php echo \App\Helpers\MarkdownHelper::parse($post->content_md); @endphp
            @endif
        </div>

        <div style="max-width:920px;margin:48px auto 0;padding-top:24px;border-top:1px solid var(--line)">
            <p><strong>Tags:</strong>
                @if(is_array($post->tags))
                    @foreach($post->tags as $tag)
                        <a href="{{ route('blog.byTag', trim($tag)) }}" class="m-tag" style="text-decoration:none">#{{ trim($tag) }}</a>
                    @endforeach
                @else
                    <span class="m-tag">#HospitalitySaaS</span>
                    <span class="m-tag">#RevPAR</span>
                @endif
            </p>
            <p style="margin-top:16px"><strong>Share:</strong>
                <a href="https://www.linkedin.com/shareArticle?mini=true&url={{ urlencode(request()->fullUrl()) }}&title={{ urlencode($post->title) }}" target="_blank" rel="noopener">LinkedIn</a> &middot;
                <a href="https://twitter.com/intent/tweet?url={{ urlencode(request()->fullUrl()) }}&text={{ urlencode($post->title) }}" target="_blank" rel="noopener">X</a> &middot;
                <a href="https://api.whatsapp.com/send?text={{ urlencode($post->title . ' - ' . request()->fullUrl()) }}" target="_blank" rel="noopener">WhatsApp</a> &middot;
                <button type="button" class="btn btn-ghost btn-sm" id="copyArticleLink" data-url="{{ request()->fullUrl() }}">Copy link</button>
            </p>
        </div>

        <div class="m-card" style="max-width:920px;margin:40px auto 0;display:flex;gap:20px;align-items:center;flex-wrap:wrap">
            <div class="author-avatar-badge" style="width:52px;height:52px;border-radius:14px;background:linear-gradient(135deg, #0284c7, #0369a1);color:#fff;display:flex;align-items:center;justify-content:center;font-weight:800;font-size:20px;box-shadow:0 4px 12px rgba(2,132,199,0.25);flex-shrink:0;">{{ strtoupper(substr($post->author_name ?: 'P', 0, 1)) }}</div>
            <div style="flex:1;min-width:240px">
                <h3>{{ $post->author_name ?: 'PixelGo Engineering' }}</h3>
                <p>{{ $post->author_role ?: 'Hospitality SaaS and AI Architecture Team' }}</p>
                <p style="margin-top:8px">We build cloud-native POS, Property Management System (PMS), and automated RevPAR intelligence engines for modern hotels and restaurant chains. Our mission is 99.99% uptime and sub-second KDS order routing.</p>
            </div>
        </div>

        @if(isset($relatedPosts) && $relatedPosts->count() > 0)
        <div style="max-width:920px;margin:56px auto 0">
            <h2>Related articles</h2>
            <div class="card-grid" style="margin-top:24px">
                @foreach($relatedPosts as $item)
                <article class="m-card" style="padding:0;overflow:hidden;display:flex;flex-direction:column">
                    @php($relFallback = ['/assets/templates/basic/mistral/images/img1.jpeg', '/assets/templates/basic/mistral/images/img2.jpeg', '/assets/templates/basic/mistral/images/img3.jpeg', '/assets/templates/basic/mistral/images/img4.jpeg'])
                    <img src="{{ $item->coverImageUrl ?: $relFallback[$loop->index % 4] }}" alt="{{ $item->title }}" width="640" height="640" style="width:100%;height:180px;object-fit:cover">
                    <div style="padding:24px;display:flex;flex-direction:column;flex:1">
                        <p><span class="m-tag">{{ $item->category }}</span></p>
                        <h3 style="margin-top:8px"><a href="{{ route('blog.detail', $item->slug) }}">{{ strLimit($item->title, 60) }}</a></h3>
                        <p style="margin-top:12px">{{ $item->reading_time_minutes }} min &middot; {{ number_format($item->views) }} views</p>
                    </div>
                </article>
                @endforeach
            </div>
        </div>
        @endif
    </div>
</section>
@endsection

@push('script')
<script>
    (function(){
        "use strict";
        var btn = document.getElementById('copyArticleLink');
        if (btn) {
            btn.addEventListener('click', function(){
                var url = btn.getAttribute('data-url');
                if (navigator.clipboard) {
                    navigator.clipboard.writeText(url).then(function(){
                        alert('Article URL copied to clipboard!');
                    });
                }
            });
        }
    })();
</script>
@endpush
