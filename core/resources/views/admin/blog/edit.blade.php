@extends('admin.layouts.app')

@section('panel')
<div class="row gy-4">
    <div class="col-lg-12">
        <form action="{{ route('admin.blog.update', $post->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="row gy-4">
                <!-- Left: Main Content & Markdown Editor -->
                <div class="col-xl-8 col-lg-7">
                    <div class="card b-radius--10 mb-4 box--shadow1">
                        <div class="card-header bg--primary text--white d-flex justify-content-between align-items-center">
                            <h5 class="card-title text-white mb-0"><i class="las la-edit"></i> Edit Post: {{ strLimit($post->title, 40) }}</h5>
                            <button type="button" class="btn btn-sm btn--light" id="togglePreviewBtn">
                                <i class="las la-eye"></i> Live Preview Mode
                            </button>
                        </div>
                        <div class="card-body p-4">
                            <div class="form-group mb-3">
                                <label class="fw-bold">Article Title <span class="text-danger">*</span></label>
                                <input type="text" name="title" id="postTitle" class="form-control form-control-lg" required value="{{ old('title', $post->title) }}">
                            </div>

                            <div class="form-group mb-3">
                                <label class="fw-bold">URL Slug</label>
                                <div class="input-group">
                                    <span class="input-group-text bg--light">{{ url('/blog') }}/</span>
                                    <input type="text" name="slug" class="form-control" value="{{ old('slug', $post->slug) }}">
                                </div>
                            </div>

                            <div class="form-group mb-3">
                                <label class="fw-bold">Short Excerpt / Summary</label>
                                <textarea name="excerpt" class="form-control" rows="3">{{ old('excerpt', $post->excerpt) }}</textarea>
                            </div>

                            <!-- Markdown Editor / Preview Switch -->
                            <div class="form-group mb-0">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <label class="fw-bold mb-0">Markdown Content <span class="text-danger">*</span></label>
                                    <small class="text--info"><i class="las la-lightbulb"></i> Supports # Headings, ```code blocks```, > blockquotes, **bold**, and ![alt](url) images</small>
                                </div>

                                <div id="editorArea">
                                    <textarea name="content_md" id="markdownInput" class="form-control" rows="18" style="font-family: 'Courier New', Courier, monospace; font-size: 0.95rem; line-height: 1.6;" required>{{ old('content_md', $post->content_md) }}</textarea>
                                </div>

                                <div id="previewArea" class="p-4 border b-radius--5 bg--white d-none" style="min-height: 420px; max-height: 600px; overflow-y: auto;">
                                    <div id="previewContainer" class="blog-detail-content"></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Compiled HTML Status Card -->
                    <div class="card b-radius--10 box--shadow1">
                        <div class="card-header bg--info text--white d-flex justify-content-between align-items-center">
                            <h6 class="text-white mb-0"><i class="las la-check-circle"></i> Compiled HTML Output Status</h6>
                            <span class="badge bg--white text--info">{{ strlen($post->content_html ?? '') }} bytes generated</span>
                        </div>
                        <div class="card-body p-3">
                            <p class="text--muted mb-0 font-size-13">
                                Every time you update the Markdown content above, our server-side engine (`MarkdownHelper`) automatically recompiles clean, sanitized, high-performance HTML with proper SEO heading tags, styled code blocks (`blog-code-box`), and responsive quotes.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Right: Metadata, SEO & Author -->
                <div class="col-xl-4 col-lg-5">
                    <div class="card b-radius--10 mb-4 box--shadow1">
                        <div class="card-header bg--primary text--white d-flex justify-content-between align-items-center">
                            <h5 class="card-title text-white mb-0"><i class="las la-cog"></i> Publishing & Category</h5>
                            <a href="{{ route('blog.detail', $post->slug) }}" target="_blank" class="btn btn-sm btn--light"><i class="las la-external-link-alt"></i> View Live</a>
                        </div>
                        <div class="card-body p-4">
                            <div class="form-group mb-3">
                                <label class="fw-bold">Category <span class="text-danger">*</span></label>
                                <select name="category" class="form-control" required>
                                    @foreach($categories as $cat)
                                        <option value="{{ $cat }}" {{ old('category', $post->category) == $cat ? 'selected' : '' }}>{{ $cat }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="form-group mb-3">
                                <label class="fw-bold">Tags <span class="text-muted">(Comma separated)</span></label>
                                <input type="text" name="tags" class="form-control" value="{{ old('tags', is_array($post->tags) ? implode(', ', $post->tags) : $post->tags) }}">
                            </div>

                            <div class="form-group mb-3">
                                <label class="fw-bold">Estimated Reading Time (Minutes)</label>
                                <input type="number" name="reading_time_minutes" class="form-control" value="{{ old('reading_time_minutes', $post->reading_time_minutes) }}">
                            </div>

                            <div class="form-group mb-4">
                                <label class="form-check-label fw-bold d-flex align-items-center gap-2">
                                    <input type="checkbox" name="is_published" class="form-check-input mt-0" value="1" {{ $post->is_published ? 'checked' : '' }}>
                                    Published on Live Site
                                </label>
                            </div>

                            <div class="d-flex gap-2">
                                <a href="{{ route('admin.blog.index') }}" class="btn btn--secondary w-50"><i class="las la-arrow-left"></i> Back</a>
                                <button type="submit" class="btn btn--primary w-50"><i class="las la-save"></i> Update Article</button>
                            </div>
                        </div>
                    </div>

                    <!-- Cover Image Upload -->
                    <div class="card b-radius--10 mb-4 box--shadow1">
                        <div class="card-header bg--dark text--white">
                            <h5 class="card-title text-white mb-0"><i class="las la-image"></i> Cover Image</h5>
                        </div>
                        <div class="card-body p-4 text-center">
                            @if($post->cover_image)
                                <div class="mb-3">
                                    <img src="{{ $post->coverImageUrl }}" alt="Current cover" style="max-height: 180px; width: 100%; object-fit: cover; border-radius: 8px; border: 1px solid #ddd;">
                                </div>
                            @endif
                            <div class="form-group mb-0">
                                <input type="file" name="cover_image" class="form-control" accept=".png, .jpg, .jpeg, .webp">
                                <small class="text--muted mt-2 d-block">Recommended Size: <strong>1200x630 px</strong>. Uploading a new image will replace existing.</small>
                            </div>
                        </div>
                    </div>

                    <!-- Author Profile Box -->
                    <div class="card b-radius--10 mb-4 box--shadow1">
                        <div class="card-header bg--dark text--white">
                            <h5 class="card-title text-white mb-0"><i class="las la-user-tie"></i> Author Attribution</h5>
                        </div>
                        <div class="card-body p-4">
                            <div class="form-group mb-3">
                                <label class="fw-bold">Author Name</label>
                                <input type="text" name="author_name" class="form-control" value="{{ old('author_name', $post->author_name) }}">
                            </div>
                            <div class="form-group mb-0">
                                <label class="fw-bold">Author Role / Bio Title</label>
                                <input type="text" name="author_role" class="form-control" value="{{ old('author_role', $post->author_role) }}">
                            </div>
                        </div>
                    </div>

                    <!-- SEO & Meta Tags Box -->
                    <div class="card b-radius--10 box--shadow1">
                        <div class="card-header bg--dark text--white">
                            <h5 class="card-title text-white mb-0"><i class="las la-search-dollar"></i> SEO Optimization</h5>
                        </div>
                        <div class="card-body p-4">
                            <div class="form-group mb-3">
                                <label class="fw-bold">Meta Title</label>
                                <input type="text" name="meta_title" class="form-control" value="{{ old('meta_title', $post->meta_title) }}">
                            </div>
                            <div class="form-group mb-3">
                                <label class="fw-bold">Meta Description</label>
                                <textarea name="meta_description" class="form-control" rows="3">{{ old('meta_description', $post->meta_description) }}</textarea>
                            </div>
                            <div class="form-group mb-0">
                                <label class="fw-bold">Meta Keywords</label>
                                <input type="text" name="meta_keywords" class="form-control" value="{{ old('meta_keywords', $post->meta_keywords) }}">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@push('script')
<script>
    (function($){
        "use strict";
        let isPreview = false;
        const btn = $('#togglePreviewBtn');
        const editorArea = $('#editorArea');
        const previewArea = $('#previewArea');
        const previewContainer = $('#previewContainer');
        const markdownInput = $('#markdownInput');

        btn.on('click', function(){
            isPreview = !isPreview;
            if(isPreview){
                let text = markdownInput.val();
                
                text = text.replace(/```([\s\S]*?)```/g, '<div class="blog-code-box" style="background:#0e1224; color:#fff; padding:15px; border-radius:8px; margin:15px 0; overflow-x:auto;"><pre><code>$1</code></pre></div>');
                text = text.replace(/^#### (.*$)/gim, '<h4 style="color:#111; margin-top:20px;">$1</h4>');
                text = text.replace(/^### (.*$)/gim, '<h3 style="color:#111; margin-top:25px;">$1</h3>');
                text = text.replace(/^## (.*$)/gim, '<h2 style="color:#111; margin-top:30px; border-bottom:1px solid #eee; padding-bottom:10px;">$1</h2>');
                text = text.replace(/^# (.*$)/gim, '<h1 style="color:#111; margin-top:30px;">$1</h1>');
                text = text.replace(/^\> (.*$)/gim, '<blockquote style="border-left:4px solid #c9a84c; background:#fdfaf2; padding:15px; margin:20px 0; font-style:italic;">$1</blockquote>');
                text = text.replace(/\*\*(.*)\*\*/gim, '<strong>$1</strong>');
                text = text.replace(/\*(.*)\*/gim, '<em>$1</em>');
                text = text.replace(/^\- (.*$)/gim, '<li style="margin-left:20px;">$1</li>');
                
                previewContainer.html(text);
                editorArea.addClass('d-none');
                previewArea.removeClass('d-none');
                btn.html('<i class="las la-edit"></i> Return to Editor Mode').removeClass('btn--light').addClass('btn--warning');
            } else {
                previewArea.addClass('d-none');
                editorArea.removeClass('d-none');
                btn.html('<i class="las la-eye"></i> Live Preview Mode').removeClass('btn--warning').addClass('btn--light');
            }
        });
    })(jQuery);
</script>
@endpush
