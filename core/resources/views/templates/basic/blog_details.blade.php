@extends($activeTemplate . 'layouts.frontend')

@section('content')
<section class="blog-details-section pt-120 pb-120">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="blog-details-wrapper">
                    <div class="blog-details__thumb">
                        <img src="{{ frontendImage('blog', @$blog->data_values->image, '800x600') }}" alt="{{ __(@$blog->data_values->title) }}" class="w-100 rounded">
                    </div>
                    <div class="blog-details__content mt-4">
                        <div class="d-flex align-items-center mb-3">
                            <span class="date me-3"><i class="las la-calendar"></i> {{ showDateTime($blog->created_at, 'd M, Y') }}</span>
                        </div>
                        <h3 class="title mb-3">{{ __(@$blog->data_values->title) }}</h3>
                        
                        <div class="blog-details__desc">
                            @php echo @$blog->data_values->description; @endphp
                        </div>
                        
                        <div class="blog-details__share d-flex align-items-center flex-wrap mt-5">
                            <h5 class="social-share__title mb-0 me-sm-3 me-1 d-inline-block">@lang('Share This')</h5>
                            <ul class="social-list blog-details">
                                <li class="social-list__item">
                                    <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url()->current()) }}" class="social-list__link"><i class="lab la-facebook-f"></i></a>
                                </li>
                                <li class="social-list__item">
                                    <a href="https://twitter.com/intent/tweet?text={{ __(@$blog->data_values->title) }}%0A{{ url()->current() }}" class="social-list__link"><i class="lab la-twitter"></i></a>
                                </li>
                                <li class="social-list__item">
                                    <a href="http://www.linkedin.com/shareArticle?mini=true&amp;url={{ urlencode(url()->current()) }}&amp;title={{ __(@$blog->data_values->title) }}&amp;summary={{ __(@$blog->data_values->description) }}" class="social-list__link"><i class="lab la-linkedin-in"></i></a>
                                </li>
                                <li class="social-list__item">
                                    <a href="http://pinterest.com/pin/create/button/?url={{ urlencode(url()->current()) }}&amp;description={{ __(@$blog->data_values->title) }}&amp;media={{ frontendImage('blog', @$blog->data_values->image, '800x600') }}" class="social-list__link"><i class="lab la-pinterest"></i></a>
                                </li>
                            </ul>
                        </div>
                        
                        <div class="mt-4">
                            <div class="fb-comments" data-href="{{ route('blog.details', $blog->slug) }}" data-numposts="5"></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 mt-lg-0 mt-5">
                <div class="blog-sidebar">
                    <div class="blog-sidebar__widget">
                        <h4 class="blog-sidebar__widget-title">@lang('Recent Posts')</h4>
                        <ul class="blog-sidebar__widget-list">
                            @php
                                $recentBlogs = App\Models\Frontend::where('data_keys', 'blog.element')->where('id', '!=', $blog->id)->orderBy('id', 'desc')->limit(5)->get();
                            @endphp
                            @foreach($recentBlogs as $recentBlog)
                            <li class="blog-sidebar__widget-item">
                                <div class="thumb">
                                    <a href="{{ route('blog.details', $recentBlog->slug) }}">
                                        <img src="{{ frontendImage('blog', @$recentBlog->data_values->image, '800x600') }}" alt="{{ __(@$recentBlog->data_values->title) }}">
                                    </a>
                                </div>
                                <div class="content">
                                    <h6 class="title"><a href="{{ route('blog.details', $recentBlog->slug) }}">{{ __(@$recentBlog->data_values->title) }}</a></h6>
                                    <span class="date"><i class="las la-calendar"></i> {{ showDateTime($recentBlog->created_at, 'd M, Y') }}</span>
                                </div>
                            </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
