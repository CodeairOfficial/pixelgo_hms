@extends('owner.layouts.app')

@section('panel')
<div class="row justify-content-center">
    <div class="col-lg-10">
        <div class="card">
            <div class="card-header">
                <h5>@lang('Setup Your Multi-Business Website')</h5>
                <small class="text-muted">@lang('Create one unified website showcasing all your business models')</small>
            </div>
            <div class="card-body">
                <form action="{{ route('owner.website.setup.store') }}" method="POST">
                    @csrf

                    <div class="form-group">
                        <label>@lang('Website Name / Brand')</label>
                        <input type="text" name="website_name" class="form-control" placeholder="My Premium Business" required maxlength="255">
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>@lang('Subdomain')</label>
                                <div class="input-group">
                                    <input type="text" name="subdomain" class="form-control" placeholder="mybrand" required minlength="3" maxlength="30" pattern="[a-z0-9-]+">
                                    <span class="input-group-text">.{{ config('app.domain', 'pixelgohms.com') }}</span>
                                </div>
                                <small class="text-muted">@lang('Only letters, numbers and hyphens allowed')</small>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>@lang('Website Template')</label>
                                <select name="template_id" class="form-control select2" required>
                                    <option value="">@lang('Select Template')</option>
                                    @foreach($templates as $tpl)
                                        <option value="{{ $tpl->id }}">{{ $tpl->name }} - {{ $tpl->category }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Business Model Sections -->
                    <div class="mt-4">
                        <h6 class="border-bottom pb-2">@lang('Enable Business Model Sections')</h6>
                        <p class="text-muted small">@lang('Your website URL will be:') <code>yourdomain.com/hotel</code>, <code>yourdomain.com/restaurant</code>, <code>yourdomain.com/bar</code>, etc.</p>
                        
                        @foreach($businessModes as $mode)
                        <div class="card border mb-3">
                            <div class="card-body">
                                <div class="row align-items-center">
                                    <div class="col-md-3">
                                        <div class="form-check">
                                            <input type="checkbox" name="modules.{{ $mode }}.enabled" value="1" checked class="form-check-input module-toggle" id="module_{{ $mode }}" data-module="{{ $mode }}">
                                            <label class="form-check-label" for="module_{{ $mode }}">
                                                <strong>{{ ucfirst($mode) }}</strong>
                                                <br><small class="text-muted">/{{ $mode }}</small>
                                            </label>
                                        </div>
                                    </div>
                                    <div class="col-md-9">
                                        <div class="module-outlets" id="outlets_{{ $mode }}">
                                            <label class="small text-muted mb-1">@lang('Link Outlets'):</label>
                                            <div class="row">
                                                @forelse($outletsByModule[$mode] ?? [] as $outlet)
                                                <div class="col-md-4">
                                                    <div class="form-check">
                                                        <input type="checkbox" name="modules.{{ $mode }}.outlets[]" value="{{ $outlet->id }}" class="form-check-input" id="outlet_{{ $outlet->id }}">
                                                        <label class="form-check-label" for="outlet_{{ $outlet->id }}">
                                                            {{ $outlet->display_name }}
                                                        </label>
                                                    </div>
                                                </div>
                                                @empty
                                                <div class="col-12">
                                                    <small class="text-warning">@lang('No outlets created yet for this module. You can add them later.')</small>
                                                </div>
                                                @endforelse
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>

                    <hr>
                    <div class="alert alert-info">
                        <i class="las la-info-circle"></i> @lang('After setup, you can customize each business section individually in Website Settings.')
                    </div>

                    <div class="text-end">
                        <button type="submit" class="btn btn--primary btn-lg">
                            <i class="las la-rocket"></i> @lang('Create My Website')
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('script')
<script>
$('.module-toggle').on('change', function() {
    var module = $(this).data('module');
    $('#outlets_' + module).toggle(this.checked);
});
</script>
@endpush
