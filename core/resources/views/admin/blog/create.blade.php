@extends('admin.layouts.app')

@section('panel')
<div class="row gy-4">
    <div class="col-lg-12">
        <form action="{{ route('admin.blog.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="row gy-4">
                <!-- Left: Main Content & Markdown Editor -->
                <div class="col-xl-8 col-lg-7">
                    <div class="card b-radius--10 mb-4 box--shadow1">
                        <div class="card-header bg--primary text--white d-flex justify-content-between align-items-center">
                            <h5 class="card-title text-white mb-0"><i class="las la-feather"></i> Post Content (Markdown Supported)</h5>
                            <button type="button" class="btn btn-sm btn--light" id="togglePreviewBtn">
                                <i class="las la-eye"></i> Live Preview Mode
                            </button>
                        </div>
                        <div class="card-body p-4">
                            <div class="form-group mb-3">
                                <label class="fw-bold">Article Title <span class="text-danger">*</span></label>
                                <input type="text" name="title" id="postTitle" class="form-control form-control-lg" placeholder="e.g. How Revenue AI Maximizes RevPAR in 2026" required value="{{ old('title') }}">
                            </div>

                            <div class="form-group mb-3">
                                <label class="fw-bold">URL Slug (Optional - Auto generated from title if left empty)</label>
                                <div class="input-group">
                                    <span class="input-group-text bg--light">{{ url('/blog') }}/</span>
                                    <input type="text" name="slug" class="form-control" placeholder="how-revenue-ai-maximizes-revpar-2026" value="{{ old('slug') }}">
                                </div>
                            </div>

                            <div class="form-group mb-3">
                                <label class="fw-bold">Short Excerpt / Summary <span class="text-muted">(Displayed on homepage cards & social share cards)</span></label>
                                <textarea name="excerpt" class="form-control" rows="3" placeholder="Write a compelling 2-line summary...">{{ old('excerpt') }}</textarea>
                            </div>

                            <!-- Markdown Editor / Preview Switch -->
                            <div class="form-group mb-0">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <label class="fw-bold mb-0">Markdown Content <span class="text-danger">*</span></label>
                                    <small class="text--info"><i class="las la-lightbulb"></i> Supports # Headings, ```code blocks```, > blockquotes, **bold**, and ![alt](url) images</small>
                                </div>

                                <div id="editorArea">
                                    <textarea name="content_md" id="markdownInput" class="form-control" rows="18" placeholder="Write your full article here using Markdown..." style="font-family: 'Courier New', Courier, monospace; font-size: 0.95rem; line-height: 1.6;" required>{{ old('content_md') }}</textarea>
                                </div>

                                <div id="previewArea" class="p-4 border b-radius--5 bg--white d-none" style="min-height: 420px; max-height: 600px; overflow-y: auto;">
                                    <div id="previewContainer" class="blog-detail-content"></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Markdown Cheatsheet -->
                    <div class="card b-radius--10 box--shadow1">
                        <div class="card-header bg--dark text--white">
                            <h6 class="text-white mb-0"><i class="las la-code"></i> Markdown Formatting Cheatsheet</h6>
                        </div>
                        <div class="card-body p-3">
                            <div class="row text--muted font-size-13">
                                <div class="col-md-4 mb-2">
                                    <strong># Heading 1</strong> &nbsp;/&nbsp; <strong>## Heading 2</strong><br>
                                    <strong>**Bold Text**</strong> &nbsp;/&nbsp; <em>*Italic Text*</em>
                                </div>
                                <div class="col-md-4 mb-2">
                                    <strong>> Quote / Callout Block</strong><br>
                                    <strong>- Bullet list item</strong> &nbsp;/&nbsp; <strong>1. Numbered item</strong>
                                </div>
                                <div class="col-md-4 mb-2">
                                    <strong>[Link Text](https://url.com)</strong><br>
                                    <strong>```php ...code... ```</strong> (Fenced Code Box)
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right: Metadata, SEO & Author -->
                <div class="col-xl-4 col-lg-5">
                    <div class="card b-radius--10 mb-4 box--shadow1">
                        <div class="card-header bg--primary text--white">
                            <h5 class="card-title text-white mb-0"><i class="las la-cog"></i> Publishing & Category</h5>
                        </div>
                        <div class="card-body p-4">
                            <div class="form-group mb-3">
                                <label class="fw-bold">Category <span class="text-danger">*</span></label>
                                <select name="category" class="form-control" required>
                                    @foreach($categories as $cat)
                                        <option value="{{ $cat }}" {{ old('category') == $cat ? 'selected' : '' }}>{{ $cat }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="form-group mb-3">
                                <label class="fw-bold">Tags <span class="text-muted">(Comma separated)</span></label>
                                <input type="text" name="tags" class="form-control" placeholder="SaaS, AI, RevPAR, POS" value="{{ old('tags', 'SaaS, Hospitality, PixelGo') }}">
                            </div>

                            <div class="form-group mb-3">
                                <label class="fw-bold">Estimated Reading Time (Minutes)</label>
                                <input type="number" name="reading_time_minutes" class="form-control" placeholder="Auto-calculated if 0" value="{{ old('reading_time_minutes') }}">
                            </div>

                            <div class="form-group mb-4">
                                <label class="form-check-label fw-bold d-flex align-items-center gap-2">
                                    <input type="checkbox" name="is_published" class="form-check-input mt-0" value="1" checked>
                                    Publish Immediately to Live Blog
                                </label>
                            </div>

                            <button type="submit" class="btn btn--primary w-100 btn-lg"><i class="las la-check-circle"></i> Save & Publish Article</button>
                        </div>
                    </div>

                    <!-- Cover Image Upload -->
                    <div class="card b-radius--10 mb-4 box--shadow1">
                        <div class="card-header bg--dark text--white">
                            <h5 class="card-title text-white mb-0"><i class="las la-image"></i> Cover Image (SEO & Social Card)</h5>
                        </div>
                        <div class="card-body p-4 text-center">
                            <div class="form-group mb-3">
                                <input type="file" name="cover_image" class="form-control" accept=".png, .jpg, .jpeg, .webp">
                                <small class="text--muted mt-2 d-block">Recommended Size: <strong>1200x630 px</strong> (Aspect ratio 1.9:1 for Twitter/LinkedIn cards).</small>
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
                                <input type="text" name="author_name" class="form-control" value="{{ old('author_name', 'PixelGo Engineering') }}">
                            </div>
                            <div class="form-group mb-0">
                                <label class="fw-bold">Author Role / Bio Title</label>
                                <input type="text" name="author_role" class="form-control" value="{{ old('author_role', 'Hospitality SaaS & AI Architecture Team') }}">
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
                                <label class="fw-bold">Meta Title <span class="text-muted">(Max 60 chars)</span></label>
                                <input type="text" name="meta_title" class="form-control" placeholder="SEO optimized title..." value="{{ old('meta_title') }}">
                            </div>
                            <div class="form-group mb-3">
                                <label class="fw-bold">Meta Description <span class="text-muted">(Max 160 chars)</span></label>
                                <textarea name="meta_description" class="form-control" rows="3" placeholder="Description for Google search preview...">{{ old('meta_description') }}</textarea>
                            </div>
                            <div class="form-group mb-0">
                                <label class="fw-bold">Meta Keywords</label>
                                <input type="text" name="meta_keywords" class="form-control" placeholder="hotel management software, revpar ai, kds" value="{{ old('meta_keywords') }}">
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
                // Basic JS client-side markdown preview renderer for quick feedback
                let text = markdownInput.val();
                
                // Code blocks
                text = text.replace(/```([\s\S]*?)```/g, '<div class="blog-code-box" style="background:#0e1224; color:#fff; padding:15px; border-radius:8px; margin:15px 0; overflow-x:auto;"><pre><code>$1</code></pre></div>');
                // Headings
                text = text.replace(/^#### (.*$)/gim, '<h4 style="color:#111; margin-top:20px;">$1</h4>');
                text = text.replace(/^### (.*$)/gim, '<h3 style="color:#111; margin-top:25px;">$1</h3>');
                text = text.replace(/^## (.*$)/gim, '<h2 style="color:#111; margin-top:30px; border-bottom:1px solid #eee; padding-bottom:10px;">$1</h2>');
                text = text.replace(/^# (.*$)/gim, '<h1 style="color:#111; margin-top:30px;">$1</h1>');
                // Blockquotes
                text = text.replace(/^\> (.*$)/gim, '<blockquote style="border-left:4px solid #c9a84c; background:#fdfaf2; padding:15px; margin:20px 0; font-style:italic;">$1</blockquote>');
                // Bold/Italics
                text = text.replace(/\*\*(.*)\*\*/gim, '<strong>$1</strong>');
                text = text.replace(/\*(.*)\*/gim, '<em>$1</em>');
                // Lists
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
