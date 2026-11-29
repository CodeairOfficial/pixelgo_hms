@extends('owner.layouts.app')

@section('panel')
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('owner.website.pages.update', $page->id) }}" method="POST" enctype="multipart/form-data" id="pageEditorForm">
                        @csrf
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>@lang('Title')</label>
                                    <input type="text" name="title" class="form-control" value="{{ $page->title }}" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>@lang('Slug')</label>
                                    <input type="text" name="slug" class="form-control" value="{{ $page->slug }}">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>@lang('Content Blocks')</label>
                                    <div class="mb-2">
                                        <span class="text-muted small me-2">@lang('Add Block:')</span>
                                        <button type="button" class="btn btn-sm btn-outline-primary" data-add-block="heading">@lang('Heading')</button>
                                        <button type="button" class="btn btn-sm btn-outline-primary" data-add-block="text">@lang('Text')</button>
                                        <button type="button" class="btn btn-sm btn-outline-primary" data-add-block="image">@lang('Image')</button>
                                        <button type="button" class="btn btn-sm btn-outline-primary" data-add-block="gallery">@lang('Gallery')</button>
                                        <button type="button" class="btn btn-sm btn-outline-primary" data-add-block="button">@lang('Button')</button>
                                    </div>
                                    <div id="blocksWrap"></div>
                                    <input type="hidden" name="blocks_json" id="blocksJson">
                                    {{-- Legacy textarea: used as-is when JS is off; the block editor writes its output here on submit. --}}
                                    <textarea name="content" id="legacyContent" class="form-control nicEdit" rows="10">{{ $page->content }}</textarea>
                                    <small class="text-muted">@lang('Blocks are stored in the page content (structured data + rendered HTML), so the public page keeps rendering unchanged.')</small>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>@lang('Published')</label>
                                    <input type="checkbox" data-width="100%" data-onstyle="-success" data-offstyle="-danger" data-bs-toggle="toggle" data-on="@lang('Yes')" data-off="@lang('No')" name="is_published" @if($page->is_published) checked @endif>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>@lang('Show in Menu')</label>
                                    <input type="checkbox" data-width="100%" data-onstyle="-success" data-offstyle="-danger" data-bs-toggle="toggle" data-on="@lang('Yes')" data-off="@lang('No')" name="display_in_menu" @if($page->display_in_menu) checked @endif>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>@lang('Featured Image')</label>
                                    <input type="file" name="featured_image" class="form-control">
                                    @if($page->featured_image)
                                        <img src="{{ asset('storage/' . $page->featured_image) }}" alt="" height="60" class="mt-2 border rounded">
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class="form-group mt-3 d-flex gap-2">
                            <button type="submit" name="publish_action" value="draft" class="btn btn--dark w-100 h-45">@lang('Save Draft')</button>
                            <button type="submit" name="publish_action" value="publish" class="btn btn--primary w-100 h-45">@lang('Publish Page')</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('breadcrumb-plugins')
    <a href="{{ route('owner.website.pages.index') }}" class="btn btn-sm btn--dark">
        <i class="la la-arrow-left"></i> @lang('Back')
    </a>
@endpush

@push('script')
<script>
(function () {
    var wrap = document.getElementById('blocksWrap');
    var legacy = document.getElementById('legacyContent');
    var form = document.getElementById('pageEditorForm');
    if (!wrap || !form) return;
    var blocks = @json($blocks ?? []);
    legacy.style.display = 'none';

    function esc(s) { return String(s ?? '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;'); }

    function fieldHtml(block, idx) {
        var d = block.data || {};
        if (block.type === 'heading') {
            return '<input type="text" class="form-control mb-2" data-f="text" value="' + esc(d.text || '') + '" placeholder="Heading text">'
                + '<select class="form-control" data-f="level"><option value="2"' + ((d.level || 2) == 2 ? ' selected' : '') + '>H2</option><option value="3"' + ((d.level || 2) == 3 ? ' selected' : '') + '>H3</option></select>';
        }
        if (block.type === 'text') {
            return '<textarea class="form-control" rows="4" data-f="text" placeholder="Paragraph text">' + esc(d.text || '') + '</textarea>';
        }
        if (block.type === 'html') {
            return '<textarea class="form-control" rows="6" data-f="html" placeholder="HTML content">' + esc(d.html || '') + '</textarea><small class="text-muted">Raw HTML (kept as-is from the previous editor).</small>';
        }
        if (block.type === 'image') {
            return '<input type="text" class="form-control mb-2" data-f="src" value="' + esc(d.src || '') + '" placeholder="Image URL or path (e.g. storage/website-media/hero.jpg)">'
                + '<input type="text" class="form-control" data-f="alt" value="' + esc(d.alt || '') + '" placeholder="Alt text">';
        }
        if (block.type === 'gallery') {
            return '<textarea class="form-control" rows="3" data-f="srcs" placeholder="One image URL per line">' + esc(d.srcs || '') + '</textarea>';
        }
        if (block.type === 'button') {
            return '<input type="text" class="form-control mb-2" data-f="label" value="' + esc(d.label || '') + '" placeholder="Button label">'
                + '<input type="text" class="form-control" data-f="url" value="' + esc(d.url || '') + '" placeholder="Button link URL">';
        }
        return '';
    }

    function render() {
        wrap.innerHTML = '';
        blocks.forEach(function (block, idx) {
            var card = document.createElement('div');
            card.className = 'border rounded p-3 mb-2';
            card.innerHTML = '<div class="d-flex justify-content-between align-items-center mb-2">'
                + '<strong>' + esc(block.type.charAt(0).toUpperCase() + block.type.slice(1)) + '</strong>'
                + '<span>'
                + '<button type="button" class="btn btn-sm btn-outline-dark" data-move="-1" data-idx="' + idx + '" ' + (idx === 0 ? 'disabled' : '') + '>&uarr;</button> '
                + '<button type="button" class="btn btn-sm btn-outline-dark" data-move="1" data-idx="' + idx + '" ' + (idx === blocks.length - 1 ? 'disabled' : '') + '>&darr;</button> '
                + '<button type="button" class="btn btn-sm btn-outline-danger" data-remove="' + idx + '">&times;</button>'
                + '</span></div>' + fieldHtml(block, idx);
            wrap.appendChild(card);
        });
        if (!blocks.length) {
            wrap.innerHTML = '<p class="text-muted">No blocks yet — add one above.</p>';
        }
    }

    function readFields() {
        var cards = wrap.querySelectorAll(':scope > div.border');
        cards.forEach(function (card, idx) {
            if (!blocks[idx]) return;
            card.querySelectorAll('[data-f]').forEach(function (el) {
                blocks[idx].data = blocks[idx].data || {};
                blocks[idx].data[el.getAttribute('data-f')] = el.tagName === 'SELECT' ? parseInt(el.value, 10) : el.value;
            });
        });
    }

    wrap.addEventListener('click', function (e) {
        var rm = e.target.closest('[data-remove]');
        var mv = e.target.closest('[data-move]');
        readFields();
        if (rm) { blocks.splice(parseInt(rm.getAttribute('data-remove'), 10), 1); render(); }
        if (mv) {
            var i = parseInt(mv.getAttribute('data-idx'), 10), j = i + parseInt(mv.getAttribute('data-move'), 10);
            if (j >= 0 && j < blocks.length) { var t = blocks[i]; blocks[i] = blocks[j]; blocks[j] = t; render(); }
        }
    });

    document.querySelectorAll('[data-add-block]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            readFields();
            var type = btn.getAttribute('data-add-block');
            var data = { heading: { text: '', level: 2 }, text: { text: '' }, image: { src: '', alt: '' }, gallery: { srcs: '' }, button: { label: '', url: '' } }[type] || {};
            blocks.push({ type: type, data: data });
            render();
        });
    });

    form.addEventListener('submit', function () {
        readFields();
        document.getElementById('blocksJson').value = JSON.stringify(blocks);
    });

    render();
})();
</script>
@endpush
