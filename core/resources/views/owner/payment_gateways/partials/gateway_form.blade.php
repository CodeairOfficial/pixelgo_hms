@php
    $gateway = $gateways->get($key);
    $credentials = $gateway ? $gateway->credentials : [];
@endphp
<div class="accordion-item mb-3 border rounded">
    <h2 class="accordion-header" id="heading-{{ $key }}">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse-{{ $key }}" aria-expanded="false" aria-controls="collapse-{{ $key }}">
            <div class="d-flex justify-content-between align-items-center w-100 me-3">
                <h6 class="mb-0">{{ $title }}</h6>
                @if($gateway && $gateway->is_active)
                    <span class="badge badge--success">@lang('Active')</span>
                @else
                    <span class="badge badge--danger">@lang('Inactive')</span>
                @endif
            </div>
        </button>
    </h2>
    <div id="collapse-{{ $key }}" class="accordion-collapse collapse" aria-labelledby="heading-{{ $key }}" data-bs-parent="#gatewayAccordion">
        <div class="accordion-body">
            <form action="{{ route('owner.payment-gateways.update') }}" method="POST">
                @csrf
                <input type="hidden" name="gateway_name" value="{{ $key }}">
                
                <div class="row">
                    @foreach($fields as $fieldKey => $fieldLabel)
                        <div class="col-md-12 form-group">
                            <label>{{ __($fieldLabel) }}</label>
                            <input type="text" name="credentials[{{ $fieldKey }}]" class="form-control" value="{{ $credentials[$fieldKey] ?? '' }}" required>
                        </div>
                    @endforeach
                    
                    <div class="col-md-12 form-group mt-2">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="is_active" id="active-{{ $key }}" {{ ($gateway && $gateway->is_active) ? 'checked' : '' }}>
                            <label class="form-check-label" for="active-{{ $key }}">@lang('Enable') {{ $title }}</label>
                        </div>
                    </div>
                </div>

                @if(in_array($key, ['payu', 'cashfree', 'phonepe', 'paytm', 'ccavenue', 'gokwik']))
                <div class="mt-3">
                    <p class="text-muted text-sm">
                        <i class="la la-info-circle"></i> @lang('Webhook URL (Configure this in your') {{ $title }} @lang('dashboard):')<br>
                        <code>{{ route('webhook.payment', ['gateway' => $key, 'owner_id' => authOwner()->id]) }}</code>
                    </p>
                </div>
                @endif

                <div class="mt-3">
                    <button type="submit" class="btn btn--primary w-100 h-45">@lang('Save Configuration')</button>
                </div>
            </form>
        </div>
    </div>
</div>
