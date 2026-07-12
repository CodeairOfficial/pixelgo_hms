@extends('owner.layouts.app')
@section('panel')
    <div class="row">
        <div class="col-lg-12">
            <div class="card b-radius--10">
                <div class="card-header">
                    <h5 class="card-title mb-0">{{ $pageTitle }}</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('owner.resort.booking.store') }}" method="POST" id="bookingForm">
                        @csrf
                        <div class="row">
                            {{-- Package Selection --}}
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label required">@lang('Select Package')</label>
                                    <select name="resort_package_id" class="form-control" id="packageSelect" required>
                                        <option value="">@lang('-- Choose Package --')</option>
                                        @foreach($packages as $pkg)
                                            <option value="{{ $pkg->id }}"
                                                    data-price="{{ $pkg->price }}"
                                                    data-type="{{ $pkg->type }}"
                                                    {{ old('resort_package_id') == $pkg->id ? 'selected' : '' }}>
                                                {{ $pkg->name }} ({{ $pkg->type_label }}) — {{ showAmount($pkg->price) }}/adult
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            {{-- Booking Date --}}
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="form-label required">@lang('Date')</label>
                                    <input type="date" name="date" class="form-control" value="{{ old('date', date('Y-m-d')) }}" min="{{ date('Y-m-d') }}" required>
                                </div>
                            </div>

                            {{-- Checkout Date (overnight only) --}}
                            <div class="col-md-3" id="checkoutDateWrap" style="display:none;">
                                <div class="form-group">
                                    <label class="form-label">@lang('Checkout Date')</label>
                                    <input type="date" name="checkout_date" class="form-control" value="{{ old('checkout_date') }}" min="{{ date('Y-m-d', strtotime('+1 day')) }}">
                                </div>
                            </div>

                            {{-- Adults & Kids --}}
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="form-label required">@lang('Adults')</label>
                                    <input type="number" name="total_adults" class="form-control" id="adultsInput" value="{{ old('total_adults', 1) }}" min="1" required>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="form-label">@lang('Kids')</label>
                                    <input type="number" name="total_kids" class="form-control" value="{{ old('total_kids', 0) }}" min="0">
                                </div>
                            </div>

                            {{-- Payment Method --}}
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="form-label required">@lang('Payment Method')</label>
                                    <select name="payment_method" class="form-control" required>
                                        <option value="cash" {{ old('payment_method') == 'cash' ? 'selected' : '' }}>@lang('Cash')</option>
                                        <option value="razorpay" {{ old('payment_method') == 'razorpay' ? 'selected' : '' }}>@lang('Razorpay (Online)')</option>
                                        <option value="bank_transfer" {{ old('payment_method') == 'bank_transfer' ? 'selected' : '' }}>@lang('Bank Transfer')</option>
                                    </select>
                                </div>
                            </div>

                            {{-- Amount Paid --}}
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="form-label">@lang('Amount Paid')</label>
                                    <input type="number" name="paid_amount" class="form-control" value="{{ old('paid_amount', 0) }}" min="0" step="0.01">
                                </div>
                            </div>
                        </div>

                        <hr>

                        {{-- Guest Selection --}}
                        <div class="row">
                            <div class="col-md-12">
                                <h6 class="mb-3">@lang('Guest Information')</h6>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="form-label required">@lang('Guest Type')</label>
                                    <select name="guest_type" class="form-control" id="guestTypeSelect" required>
                                        <option value="walkin" {{ old('guest_type', 'walkin') == 'walkin' ? 'selected' : '' }}>@lang('Walk-in Guest')</option>
                                        <option value="existing" {{ old('guest_type') == 'existing' ? 'selected' : '' }}>@lang('Existing Guest')</option>
                                    </select>
                                </div>
                            </div>

                            {{-- Existing Guest --}}
                            <div class="col-md-9" id="existingGuestWrap" style="display:none;">
                                <div class="form-group">
                                    <label class="form-label">@lang('Search Guest')</label>
                                    <input type="hidden" name="user_id" id="userId">
                                    <input type="text" class="form-control" id="guestSearch" placeholder="@lang('Type guest name or phone...')">
                                    <div id="guestResults" class="dropdown-menu w-100" style="display:none;"></div>
                                </div>
                            </div>

                            {{-- Walk-in Guest --}}
                            <div id="walkinGuestWrap">
                                <div class="row">
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label class="form-label required">@lang('Guest Name')</label>
                                            <input type="text" name="guest_name" class="form-control" value="{{ old('guest_name') }}">
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label class="form-label required">@lang('Phone')</label>
                                            <input type="text" name="guest_phone" class="form-control" value="{{ old('guest_phone') }}">
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label class="form-label">@lang('Email')</label>
                                            <input type="email" name="guest_email" class="form-control" value="{{ old('guest_email') }}">
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label class="form-label">@lang('GSTIN (Optional)')</label>
                                            <input type="text" name="customer_gstin" class="form-control" value="{{ old('customer_gstin') }}" placeholder="@lang('e.g. 22AAAAA0000A1Z5')" maxlength="15">
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label class="form-label">@lang('State / Union Territory')</label>
                                            <select name="place_of_supply" class="form-control">
                                                <option value="">@lang('-- Choose State --')</option>
                                                @foreach(\App\Lib\TaxHelper::getStateList() as $code => $state)
                                                    <option value="{{ $code }}" {{ old('place_of_supply') == $code ? 'selected' : '' }}>
                                                        {{ $state }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <hr>

                        {{-- Activity Add-ons --}}
                        @if($activities->count())
                        <div class="row">
                            <div class="col-md-12">
                                <h6 class="mb-3">@lang('Activity Add-ons') <small class="text-muted">(@lang('Optional'))</small></h6>
                            </div>
                            @foreach($activities as $i => $activity)
                                <div class="col-md-4 mb-3">
                                    <div class="card border">
                                        <div class="card-body p-3">
                                            <div class="d-flex justify-content-between align-items-start">
                                                <div>
                                                    <strong>{{ $activity->name }}</strong>
                                                    <br><small class="text-muted">{{ $activity->type === 'free' ? 'Free' : showAmount($activity->price) . '/person' }}</small>
                                                </div>
                                                <div style="width:80px">
                                                    <input type="hidden" name="activities[{{ $i }}][id]" value="{{ $activity->id }}" disabled id="actId{{ $i }}">
                                                    <input type="number" name="activities[{{ $i }}][qty]" class="form-control form-control-sm activityQty"
                                                           data-index="{{ $i }}" data-price="{{ $activity->price }}"
                                                           value="0" min="0" id="actQty{{ $i }}">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        @endif

                        {{-- Notes --}}
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label class="form-label">@lang('Notes')</label>
                                    <textarea name="notes" class="form-control" rows="2" placeholder="@lang('Any special requests or notes...')">{{ old('notes') }}</textarea>
                                </div>
                            </div>
                        </div>

                        {{-- Price Summary --}}
                        <div class="row mt-3">
                            <div class="col-md-4 ms-auto">
                                <div class="card bg-light">
                                    <div class="card-body">
                                        <h6>@lang('Price Summary')</h6>
                                        <div class="d-flex justify-content-between mb-1">
                                            <span>@lang('Package')</span>
                                            <span id="packageTotal">{{ gs('cur_sym') }}0</span>
                                        </div>
                                        <div class="d-flex justify-content-between mb-1">
                                            <span>@lang('Activities')</span>
                                            <span id="activitiesTotal">{{ gs('cur_sym') }}0</span>
                                        </div>
                                        <hr class="my-2">
                                        <div class="d-flex justify-content-between fw-bold">
                                            <span>@lang('Estimated Total')</span>
                                            <span id="grandTotal">{{ gs('cur_sym') }}0</span>
                                        </div>
                                        <small class="text-muted">@lang('Tax will be applied server-side')</small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="mt-3">
                            <button type="submit" class="btn btn--primary w-100">
                                <i class="las la-check-circle"></i> @lang('Create Booking')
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
    'use strict';
    $(document).ready(function () {
        const curSym = '{{ gs("cur_sym") }}';

        function calc() {
            let pkg = $('#packageSelect option:selected');
            let price = parseFloat(pkg.data('price')) || 0;
            let adults = parseInt($('#adultsInput').val()) || 1;
            let pkgTotal = price * adults;
            let actTotal = 0;

            $('.activityQty').each(function () {
                let qty = parseInt($(this).val()) || 0;
                let p = parseFloat($(this).data('price')) || 0;
                actTotal += qty * p;

                let idx = $(this).data('index');
                if (qty > 0) {
                    $('#actId' + idx).prop('disabled', false);
                } else {
                    $('#actId' + idx).prop('disabled', true);
                }
            });

            $('#packageTotal').text(curSym + pkgTotal.toFixed(2));
            $('#activitiesTotal').text(curSym + actTotal.toFixed(2));
            $('#grandTotal').text(curSym + (pkgTotal + actTotal).toFixed(2));
        }

        $('#packageSelect, #adultsInput').on('change input', function () {
            let type = $('#packageSelect option:selected').data('type');
            if (type === 'overnight') {
                $('#checkoutDateWrap').show();
            } else {
                $('#checkoutDateWrap').hide();
            }
            calc();
        });

        $('.activityQty').on('change input', calc);

        $('#guestTypeSelect').on('change', function () {
            if ($(this).val() === 'existing') {
                $('#existingGuestWrap').show();
                $('#walkinGuestWrap').hide();
            } else {
                $('#existingGuestWrap').hide();
                $('#walkinGuestWrap').show();
            }
        }).trigger('change');

        $('#packageSelect').trigger('change');
    });
</script>
@endpush
