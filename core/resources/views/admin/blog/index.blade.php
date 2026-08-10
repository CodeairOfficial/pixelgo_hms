@extends('admin.layouts.app')

@section('panel')
<div class="row">
    <div class="col-lg-12">
        <div class="card b-radius--10 mb-4">
            <div class="card-body p-3">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                    <div class="d-flex gap-2 flex-wrap">
                        <a href="{{ route('admin.blog.index') }}" class="btn btn-sm {{ !$category || $category == 'all' ? 'btn--primary' : 'btn--outline-primary' }}">
                            All Posts <span class="badge {{ !$category || $category == 'all' ? 'bg--white text--primary' : 'bg--primary text--white' }}">{{ $totalPosts }}</span>
                        </a>
                        @foreach(['SaaS Insights', 'Revenue AI', 'POS & KDS', 'Product Updates', 'Hospitality Tech'] as $cat)
                        <a href="{{ route('admin.blog.index', ['category' => $cat]) }}" class="btn btn-sm {{ $category == $cat ? 'btn--primary' : 'btn--outline-primary' }}">
                            {{ $cat }}
                        </a>
                        @endforeach
                    </div>

                    <div class="d-flex gap-2 align-items-center flex-wrap">
                        <form action="{{ route('admin.blog.index') }}" method="GET" class="d-flex gap-2">
                            @if($category && $category !== 'all')
                                <input type="hidden" name="category" value="{{ $category }}">
                            @endif
                            <input type="text" name="search" class="form-control form-control-sm" placeholder="Search title, tags, content..." value="{{ $search }}" style="min-width: 220px;">
                            <button class="btn btn-sm btn--primary" type="submit"><i class="las la-search"></i></button>
                            @if($search)
                                <a href="{{ route('admin.blog.index', ['category' => $category]) }}" class="btn btn-sm btn--danger"><i class="las la-times"></i></a>
                            @endif
                        </form>

                        <a href="{{ route('admin.blog.create') }}" class="btn btn-sm btn--success">
                            <i class="las la-plus-circle"></i> Write New Markdown Post
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="card b-radius--10">
            <div class="card-body p-0">
                <div class="table-responsive--sm table-responsive">
                    <table class="table table--light style--two">
                        <thead>
                        <tr>
                            <th>Cover & Title</th>
                            <th>Category & Author</th>
                            <th>Stats (Reading / Views)</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                        </thead>
                        <tbody>
                        @forelse($posts as $post)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        @if($post->cover_image)
                                            <img src="{{ $post->coverImageUrl ?: asset('assets/images/default.png') }}" alt="{{ $post->title }}" style="width: 60px; height: 45px; object-fit: cover; border-radius: 6px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                                        @else
                                            <div style="width: 60px; height: 45px; background: #1e2336; border-radius: 6px; display: flex; align-items: center; justify-content: center; color: #c9a84c;">
                                                <i class="las la-feather-alt fs-4"></i>
                                            </div>
                                        @endif
                                        <div>
                                            <a href="{{ route('admin.blog.edit', $post->id) }}" class="fw-bold text--primary d-block">
                                                {{ strLimit($post->title, 55) }}
                                            </a>
                                            <small class="text--muted"><i class="las la-link"></i> /blog/{{ $post->slug }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    @php echo $post->categoryBadge; @endphp
                                    <br><small class="text--muted mt-1 d-block"><i class="las la-user-circle"></i> {{ $post->author_name }}</small>
                                </td>
                                <td>
                                    <span class="badge badge--info"><i class="las la-clock"></i> {{ $post->reading_time_minutes }} min read</span><br>
                                    <small class="text--muted mt-1 d-block"><i class="las la-eye"></i> {{ number_format($post->views) }} views</small>
                                </td>
                                <td>
                                    @if($post->is_published)
                                        <span class="badge badge--success">Published</span>
                                        <br><small class="text--muted">{{ showDateTime($post->published_at, 'd M, Y') }}</small>
                                    @else
                                        <span class="badge badge--warning">Draft</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex gap-1 justify-content-end">
                                        <a href="{{ route('blog.detail', $post->slug) }}" target="_blank" class="btn btn-sm btn-outline--info" data-bs-toggle="tooltip" title="Preview on Live Site">
                                            <i class="las la-external-link-alt"></i>
                                        </a>
                                        <a href="{{ route('admin.blog.edit', $post->id) }}" class="btn btn-sm btn-outline--primary" data-bs-toggle="tooltip" title="Edit Markdown & SEO">
                                            <i class="las la-edit"></i>
                                        </a>
                                        <form action="{{ route('admin.blog.toggleStatus', $post->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-sm {{ $post->is_published ? 'btn-outline--warning' : 'btn-outline--success' }}" data-bs-toggle="tooltip" title="{{ $post->is_published ? 'Unpublish to Draft' : 'Publish Immediately' }}">
                                                <i class="las {{ $post->is_published ? 'la-eye-slash' : 'la-eye' }}"></i>
                                            </button>
                                        </form>
                                        <button type="button" class="btn btn-sm btn-outline--danger confirmationBtn"
                                                data-action="{{ route('admin.blog.delete', $post->id) }}"
                                                data-question="Are you sure to delete this blog post permanently?"
                                                data-bs-toggle="tooltip" title="Delete">
                                            <i class="las la-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td class="text-muted text-center py-4" colspan="100%">
                                    <i class="las la-newspaper fs-1 d-block mb-2 text--muted"></i>
                                    No blog posts created yet. Click "Write New Markdown Post" to get started!
                                </td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            @if($posts->hasPages())
                <div class="card-footer py-4">
                    {{ paginateLinks($posts) }}
                </div>
            @endif
        </div>
    </div>
</div>

<x-confirmation-modal />
@endsection
