{{--
    Owner create webhook (WebhookController::create).

    Variables: $pageTitle, $events (available events from
    WebhookService::getAvailableEvents(), passed by the controller).
    Posts to owner.webhooks.store. Fields match the store() validation:
    name, url, events[], method, content_type, timeout, retry_count,
    verify_ssl.
--}}
@extends('owner.layouts.app')

@section('panel')
<div class="row mb-3 align-items-center">
    <div class="col-md-6">
        <h5 class="mb-0 font-weight-bold text-dark">{{ $pageTitle }}</h5>
    </div>
    <div class="col-md-6 text-md-end">
        <a href="{{ route('owner.webhooks.index') }}" class="btn btn-sm btn--secondary">
            <i class="las la-arrow-left"></i> @lang('Back to Webhooks')
        </a>
    </div>
</div>

<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-body">
                <form method="POST" action="{{ route('owner.webhooks.store') }}">
                    @csrf
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>@lang('Name') <span class="text-danger">*</span></label>
                                <input type="text" name="name" class="form-control" value="{{ old('name') }}" required maxlength="255">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>@lang('URL') <span class="text-danger">*</span></label>
                                <input type="url" name="url" class="form-control" value="{{ old('url') }}" required maxlength="500" placeholder="https://example.com/webhook">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>@lang('Method')</label>
                                <select name="method" class="form-control">
                                    <option value="POST" {{ old('method', 'POST') == 'POST' ? 'selected' : '' }}>POST</option>
                                    <option value="PUT" {{ old('method') == 'PUT' ? 'selected' : '' }}>PUT</option>
                                    <option value="PATCH" {{ old('method') == 'PATCH' ? 'selected' : '' }}>PATCH</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>@lang('Content Type')</label>
                                <select name="content_type" class="form-control">
                                    <option value="application/json" {{ old('content_type', 'application/json') == 'application/json' ? 'selected' : '' }}>application/json</option>
                                    <option value="application/x-www-form-urlencoded" {{ old('content_type') == 'application/x-www-form-urlencoded' ? 'selected' : '' }}>application/x-www-form-urlencoded</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <label>@lang('Timeout (sec)')</label>
                                <input type="number" name="timeout" class="form-control" value="{{ old('timeout', 30) }}" min="1" max="120">
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <label>@lang('Retry Count')</label>
                                <input type="number" name="retry_count" class="form-control" value="{{ old('retry_count', 3) }}" min="0" max="10">
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <div class="form-check">
                                    <input type="checkbox" name="verify_ssl" value="1" class="form-check-input" id="verify_ssl" {{ old('verify_ssl', true) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="verify_ssl">@lang('Verify SSL Certificate')</label>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label>@lang('Events')</label>
                                <div class="row">
                                    @forelse($events ?? [] as $key => $label)
                                        <div class="col-md-4">
                                            <div class="form-check">
                                                <input type="checkbox" name="events[]" value="{{ $key }}" class="form-check-input" id="event-{{ $loop->index }}" {{ in_array($key, old('events', [])) ? 'checked' : '' }}>
                                                <label class="form-check-label" for="event-{{ $loop->index }}">{{ $label }}</label>
                                            </div>
                                        </div>
                                    @empty
                                        <div class="col-12">
                                            <p class="text-muted mb-0">@lang('No events available')</p>
                                        </div>
                                    @endforelse
                                </div>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <button type="submit" class="btn btn--primary">@lang('Create Webhook')</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
