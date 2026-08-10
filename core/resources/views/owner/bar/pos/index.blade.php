@extends('owner.layouts.app')

@section('panel')
<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-8">
                        <h5 class="mb-3">@lang('Bar Items')</h5>
                        
                        <div class="mb-3 position-relative">
                             <input type="text" id="pos-search" class="form-control" placeholder="@lang('Search items...')" style="padding-left: 2.5rem;">
                             <i class="las la-search position-absolute text-muted" style="left: 10px; top: 50%; transform: translateY(-50%); font-size: 1.2rem;"></i>
                        </div>

                        <div class="od-section mb-3">
                            <div class="d-flex align-items-center mb-2">
                                <label class="me-3 fw-bold mb-0">@lang('Filter Type:')</label>
                                <div class="btn-group" role="group">
                                    <input type="radio" class="btn-check type-filter" name="typeFilter" id="typeAll" value="all" checked>
                                    <label class="btn btn-outline-primary btn-sm" for="typeAll">All</label>

                                    <input type="radio" class="btn-check type-filter" name="typeFilter" id="typeAlcohol" value="1">
                                    <label class="btn btn-outline-primary btn-sm" for="typeAlcohol">Alcohol</label>

                                    <input type="radio" class="btn-check type-filter" name="typeFilter" id="typeNonAlcohol" value="0">
                                    <label class="btn btn-outline-primary btn-sm" for="typeNonAlcohol">Non-Alcohol</label>
                                </div>
                            </div>
                            <div id="category-filters">
                                <button class="btn btn-sm btn--primary me-1 category-filter" data-category="all">@lang('All Categories')</button>
                                @foreach($categories as $cat)
                                    <button class="btn btn-sm btn--dark me-1 category-filter" data-category="{{ $cat->id }}">{{ $cat->name }}</button>
                                @endforeach
                            </div>
                        </div>
                        <div id="items-scroll-container" style="height: 60vh; overflow-y: auto; overflow-x: hidden; padding-right: 5px;">
                        <div class="row" id="items-grid">
                            @forelse($items as $item)
                            <div class="col-6 col-md-3 mb-3 item-card" data-category="{{ $item->category_id }}" data-type="{{ $item->is_alcohol }}" data-name="{{ strtolower($item->name) }}">
                                <div class="card h-100 pos-item-card">
                                    <div class="card-body text-center d-flex flex-column justify-content-between p-2">
                                        <div>
                                            <p class="mb-1 fw-bold small text-truncate" title="{{ $item->name }}">{{ $item->name }}</p>
                                            <p class="text-muted small">
                                                @if($item->variants->count() > 0)
                                                    @lang('From') {{ showAmount($item->variants->min('price')) }}
                                                @else
                                                    {{ showAmount($item->price) }}
                                                @endif
                                                @if($item->is_alcohol)
                                                <span class="badge badge--danger ms-1" style="font-size:0.6rem">A</span>
                                                @endif
                                            </p>
                                        </div>
                                        @if($item->variants->count() > 0)
                                        <button class="btn btn--info btn-sm select-variant w-100 mt-2" 
                                            data-id="{{ $item->id }}" 
                                            data-name="{{ $item->name }}" 
                                            data-variants="{{ json_encode($item->variants->map(fn($v) => ['id' => $v->id, 'name' => $v->name, 'price' => (float)$v->price])) }}">
                                            @lang('Select Size')
                                        </button>
                                        @else
                                        <button class="btn btn--primary btn-sm add-to-cart w-100 mt-2" 
                                            data-id="{{ $item->id }}" 
                                            data-name="{{ $item->name }}" 
                                            data-price="{{ $item->price }}"
                                            data-stock="{{ $item->stock_qty }}">
                                            @lang('Add')
                                        </button>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            @empty
                                <div class="col-12">
                                    <div class="alert alert--primary">@lang('No items found. Please add bar items first.')</div>
                                </div>
                            @endforelse
                        </div>
                        </div>
                    </div>
                    <div class="col-md-4"><div class="order-details-sticky">
                        <h5 class="mb-3">@lang('Order Details')</h5>
                        <div class="od-section mb-3">
                            <label class="d-block mb-2">@lang('Guest Type')</label>
                            <div>
                                <label class="me-3"><input type="radio" name="guest_type" value="new" checked> @lang('New Guest')</label>
                                <label><input type="radio" name="guest_type" value="hotel_guest"> @lang('Existing Hotel Guest')</label>
                            </div>
                        </div>

                        <div class="od-section mb-3 guest-new-fields">
                            <label for="guest_name">@lang('Name')</label>
                            <input type="text" id="guest_name" class="form-control" placeholder="@lang('Guest Name (optional)')">
                        </div>

                        <div class="od-section mb-3 guest-new-fields">
                            <label class="d-block mb-1">@lang('Payment Method')</label>
                            <div>
                                <label class="me-3"><input type="radio" name="payment_method" value="cash" checked> @lang('Cash')</label>
                                <label class="me-3"><input type="radio" name="payment_method" value="upi"> @lang('UPI (Dynamic QR)')</label>
                                <label><input type="radio" name="payment_method" value="online"> @lang('Online')</label>
                            </div>
                        </div>

                        <div class="od-section mb-3 guest-hotel-fields d-none">
                            <label for="booking_id">@lang('Select Booking')</label>
                            <select id="booking_id" class="form-control">
                                <option value="">@lang('Select Booking')</option>
                                @php($sortedBookings = $bookings->sortBy(function($b){ return (string) data_get($b, 'activeBookedRooms.0.room.room_number', ''); }))
                                @foreach($sortedBookings as $booking)
                                    @php($guestName = $booking->guest->name ?? trim(($booking->user->firstname ?? '').' '.($booking->user->lastname ?? '')))
                                    @php($roomNo = data_get($booking, 'activeBookedRooms.0.room.room_number'))
                                    <option value="{{ $booking->id }}">{{ $guestName ?: ('#'.$booking->id) }}@if($roomNo) — Room {{ $roomNo }}@endif</option>
                                @endforeach
                            </select>
                            <div class="form-check mt-2">
                                <input class="form-check-input" type="checkbox" id="charge_to_room">
                                <label class="form-check-label" for="charge_to_room">@lang('Charge to Room')</label>
                            </div>
                        </div>

                        <div class="od-section mb-3">
                            <label class="d-block mb-1">@lang('Order Mode')</label>
                            <div>
                                <label class="me-3"><input type="radio" name="mode" value="dine_in" checked> @lang('Dine-In')</label>
                                <label class="me-3"><input type="radio" name="mode" value="takeaway"> @lang('Takeaway')</label>
                                <label><input type="radio" name="mode" value="room_delivery"> @lang('Room Delivery')</label>
                            </div>
                        </div>

                        <div class="form-group">
                            <label>@lang('Table Selection')</label>
                            <select id="table_no" class="form-control">
                                <option value="">@lang('Select Table / Walk-in')</option>
                                @foreach($tables as $table)
                                    <option value="{{ $table->name }}" @if($table->is_occupied) disabled @endif>
                                        {{ $table->name }} @if($table->is_occupied) - @lang('Occupied') @endif
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div id="cart" class="od-section mb-3">
                            <p>@lang('Select items to add to the order.')</p>
                        </div>
                        <button class="btn btn--success btn-block" id="place-order">@lang('Place Order')</button>
                    </div></div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="variantModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">@lang('Select Variant')</h5>
                <button type="button" class="close" data-dismiss="modal" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="variantOptions" class="list-group"></div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('style')
<style>
    #category-filters{overflow-x:auto;white-space:nowrap;-webkit-overflow-scrolling:touch;padding:.5rem .75rem;background-color:#f8f9fa;border:1px solid #e9ecef;border-radius:.5rem}
    #category-filters .btn{display:inline-block}
    #category-filters .category-filter.active{transform:scale(1.06);box-shadow:0 0 0 .15rem rgba(0,0,0,.08);border:1px solid rgba(0,0,0,.12)}
    .pos-item-card{border:1px solid #e9ecef;box-shadow:0 6px 16px rgba(0,0,0,.08);transition:transform .08s ease,box-shadow .2s ease}
    .pos-item-card:hover{box-shadow:0 8px 24px rgba(0,0,0,.12);transform:translateY(-2px)}
    .order-details-sticky{position:sticky;top:1rem;z-index:2}
    .od-section+.od-section{border-top:1px solid #e9ecef;padding-top:.75rem;margin-top:.5rem}
</style>
@endpush

<div class="modal fade" id="orderSuccessModal" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">@lang('Order Placed')</h5>
        <button type="button" class="close" data-dismiss="modal" data-bs-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <div id="orderSuccessSummary"></div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn--dark" data-bs-dismiss="modal">@lang('Close')</button>
        <a href="#" class="btn btn--primary" id="orderSuccessPrintBot" target="_blank">
            <i class="la la-print"></i> @lang('Print BOT')
        </a>
      </div>
    </div>
  </div>
</div>

<!-- UPI Payment Modal -->
<div class="modal fade" id="upiPaymentModal" tabindex="-1" role="dialog" aria-hidden="true" data-bs-backdrop="static" data-backdrop="static">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content border-0 shadow">
      <div class="modal-header bg--success text-white">
        <h5 class="modal-title text-white"><i class="las la-qrcode"></i> @lang('UPI Dynamic QR Payment')</h5>
        <button type="button" class="close text-white" data-dismiss="modal" data-bs-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body text-center p-4">
        <h4 class="mb-3 text--success" style="font-weight: 600;">@lang('Amount Due'): {{ $general->cur_sym }}<span id="upiModalAmount">0.00</span></h4>
        <p class="text-muted mb-4" style="font-size: 0.9rem;">@lang('Scan the QR code below using any UPI App (GPay, PhonePe, Paytm, BHIM) to pay.')</p>
        
        <div class="qr-container mb-4 p-3 bg-light rounded d-inline-block shadow-sm">
          <img id="upiModalQrImg" src="" alt="UPI QR Code" style="max-width: 220px; height: 220px;">
        </div>

        <div class="mb-3">
          <a id="upiModalDeepLink" href="#" class="btn btn-outline--success btn-sm d-md-none w-100 mb-2">
            <i class="las la-mobile"></i> @lang('Open in UPI App')
          </a>
        </div>
        
        <div class="alert alert-info py-2" role="alert" style="font-size: 0.85rem;">
          <i class="las la-info-circle"></i> @lang('Ask guest to scan, complete the payment on their device, then verify the payment below.')
        </div>
      </div>
      <div class="modal-footer justify-content-between">
        <button type="button" class="btn btn--dark" data-dismiss="modal" data-bs-dismiss="modal">@lang('Cancel')</button>
        <button type="button" class="btn btn--success" id="upiModalConfirmBtn">
          <i class="las la-check-circle"></i> @lang('Confirm Payment Received')
        </button>
      </div>
    </div>
  </div>
</div>

@push('script')
    <script>
        (function ($) {
            "use strict";
            let cart = {};
            var notify = window.notify || function(type, msg){ alert(msg); };

            // Make booking select searchable
            if ($.fn.select2) {
                $('#booking_id').select2({
                    placeholder: "@lang('Select Booking')",
                    width: '100%',
                    allowClear: true,
                    dropdownAutoWidth: true,
                    dropdownParent: $('.guest-hotel-fields')
                });
            }

            // Filters
            let currentCategory = 'all';
            let currentSearch = '';
            let currentType = 'all';

            function filterItems() {
                $('.item-card').each(function() {
                    const itemCat = $(this).data('category');
                    const itemType = $(this).data('type');
                    const itemName = $(this).data('name') + ''; // ensure string
                    
                    const catMatch = currentCategory === 'all' || itemCat == currentCategory;
                    const searchMatch = currentSearch === '' || itemName.includes(currentSearch);
                    const typeMatch = currentType === 'all' || itemType == currentType;
                    
                    if (catMatch && searchMatch && typeMatch) {
                        $(this).show();
                    } else {
                        $(this).hide();
                    }
                });
            }

            $('.type-filter').on('change', function() {
                currentType = $(this).val();
                filterItems();
            });

            $('#pos-search').on('keyup', function() {
                currentSearch = $(this).val().toLowerCase();
                filterItems();
            });

            $('.category-filter').on('click', function () {
                currentCategory = $(this).data('category');
                $('.category-filter').removeClass('btn--primary').addClass('btn--dark');
                $('.category-filter').removeClass('active');
                $(this).removeClass('btn--dark').addClass('btn--primary');
                $(this).addClass('active');
                filterItems();
            });

            $('.add-to-cart').on('click', function () {
                let itemId = $(this).data('id');
                let name = $(this).data('name');
                let price = parseFloat($(this).data('price'));
                let stock = parseInt($(this).data('stock'));

                addToCart(itemId, name, price, stock);
            });

            $('.select-variant').on('click', function() {
                let itemId = $(this).data('id');
                let name = $(this).data('name');
                let variants = $(this).data('variants');
                let stock = 999; // Stock logic for variants is simplified for now
                
                let html = '';
                variants.forEach(function(v) {
                    html += `<button type="button" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center variant-item-add" data-id="${itemId}_${v.id}" data-item-id="${itemId}" data-name="${name} - ${v.name}" data-price="${v.price}" data-stock="${stock}">
                        <span>${v.name}</span>
                        <span>{{ gs('cur_sym') }}${parseFloat(v.price).toFixed(2)}</span>
                    </button>`;
                });
                $('#variantOptions').html(html);
                $('#variantModal').modal('show');
            });

            $(document).on('click', '.variant-item-add', function() {
                let key = $(this).data('id');
                let itemId = $(this).data('item-id');
                let name = $(this).data('name');
                let price = parseFloat($(this).data('price'));
                let stock = parseInt($(this).data('stock'));
                addToCart(key, name, price, stock, itemId);
                $('#variantModal').modal('hide');
            });

            function addToCart(key, name, price, stock, realItemId = null) {
                if (cart[key]) {
                    if(cart[key].quantity < stock) {
                        cart[key].quantity++;
                    } else {
                        notify('error', 'Not enough stock available');
                    }
                } else {
                    if(stock > 0) {
                        cart[key] = { id: key, realItemId: realItemId || key, quantity: 1, name, price, stock: stock };
                    } else {
                        notify('error', 'Item out of stock');
                    }
                }
                updateCart();
            }

            function updateCart() {
                if (Object.keys(cart).length === 0) {
                    $('#cart').html('<p>Select items to add to the order.</p>');
                    return;
                }

                let cartHtml = '<ul class="list-unstyled">';
                let total = 0;
                for (let key in cart) {
                    let item = cart[key];
                    cartHtml += `<li class="d-flex justify-content-between align-items-center mb-2">
                        <span>${item.name} x ${item.quantity}</span>
                        <span>{{ $general->cur_sym }}${(item.price * item.quantity).toFixed(2)}</span>
                        <div>
                            <button class="btn btn-sm btn-outline-secondary me-1 dec" data-key="${key}">-</button>
                            <button class="btn btn-sm btn-outline-secondary inc" data-key="${key}">+</button>
                            <button class="btn btn-sm btn-outline-danger ms-1 del" data-key="${key}">×</button>
                        </div>
                    </li>`;
                    total += item.price * item.quantity;
                }
                cartHtml += '</ul>';
                cartHtml += `<hr><p class="fw-bold">@lang('Total'): {{ $general->cur_sym }}${total.toFixed(2)}</p>`;
                $('#cart').html(cartHtml);

                // quantity update handlers
                $('#cart').off('click', '.inc').on('click', '.inc', function () {
                    const key = $(this).data('key');
                    cart[key].quantity++;
                    updateCart();
                });
                $('#cart').off('click', '.dec').on('click', '.dec', function () {
                    const key = $(this).data('key');
                    if (cart[key].quantity > 1) cart[key].quantity--; else delete cart[key];
                    updateCart();
                });
                $('#cart').off('click', '.del').on('click', '.del', function () {
                    const key = $(this).data('key');
                    delete cart[key];
                    updateCart();
                });
            }

            // toggle guest type fields
            $('input[name=guest_type]').on('change', function () {
                const type = $(this).val();
                if (type === 'hotel_guest') {
                    $('.guest-hotel-fields').removeClass('d-none');
                    $('.guest-new-fields').addClass('d-none');
                    if ($.fn.select2) { $('#booking_id').select2('open'); }
                } else {
                    $('.guest-hotel-fields').addClass('d-none');
                    $('.guest-new-fields').removeClass('d-none');
                }
            });

            // toggle dine-in table selector
            $('input[name=mode]').on('change', function () {
                const mode = $(this).val();
                if (mode === 'dine_in') {
                    $('.dinein-fields').removeClass('d-none');
                } else {
                    $('.dinein-fields').addClass('d-none');
                }
            });

            $('#place-order').on('click', function () {
                const items = Object.values(cart).map(item => ({ 
                    id: item.realItemId, 
                    variant_id: (item.id !== item.realItemId) ? item.id.split('_')[1] : null,
                    quantity: item.quantity 
                }));

                if (items.length === 0) {
                    notify('error', "@lang('Please add items to the order.')");
                    return;
                }

                const guestType = $('input[name=guest_type]:checked').val();
                if (guestType === 'new' && !$('input[name=payment_method]:checked').val()) {
                    notify('error', "@lang('Please select a payment method.')");
                    return;
                }
                if (guestType === 'hotel_guest' && !$('#booking_id').val()) {
                    notify('error', "@lang('Please select a booking.')");
                    return;
                }

                const payload = {
                    _token: '{{ csrf_token() }}',
                    guest_type: guestType,
                    table_no: $('#table_no').val() || null,
                    guest_name: $('#guest_name').val() || null,
                    booking_id: $('#booking_id').val() || null,
                    payment_method: $('input[name=payment_method]:checked').val() || null,
                    items
                };

                $.ajax({
                    url: '{{ route('owner.bar.pos.order') }}',
                    method: 'POST',
                    data: payload,
                    success: function (response) {
                        const orderId = response.order_id;
                        let summaryHtml = '<ul class="list-unstyled">';
                        let total = 0;
                        Object.values(cart).forEach(function(line){
                            const lineTotal = (line.price * line.quantity);
                            total += lineTotal;
                            summaryHtml += `<li class="d-flex justify-content-between"><span>${line.name} x ${line.quantity}</span><span>{{ $general->cur_sym }}${lineTotal.toFixed(2)}</span></li>`;
                        });
                        summaryHtml += '</ul>';
                        summaryHtml += `<hr><p class=\"fw-bold\">@lang('Total'): {{ $general->cur_sym }}${total.toFixed(2)}</p>`;

                        $('#orderSuccessSummary').html(summaryHtml);
                        
                        let printUrl = `{{ route('owner.print.bot', '') }}/${orderId}`;
                        $('#orderSuccessPrintBot').attr('href', printUrl);
                        
                        if (response.data && response.data.payment_method === 'upi') {
                            $('#upiModalAmount').text(parseFloat(response.data.total_amount).toFixed(2));
                            $('#upiModalQrImg').attr('src', response.data.qr_code_url);
                            $('#upiModalDeepLink').attr('href', response.data.upi_string);
                            $('#upiModalConfirmBtn').data('order-id', response.data.order_id);
                            $('#upiPaymentModal').modal('show');
                        } else {
                            $('#orderSuccessModal').modal('show');
                        }

                        notify('success', response.message || 'Order placed successfully');
                        cart = {};
                        updateCart();
                    },
                    error: function (xhr) {
                        const res = xhr.responseJSON;
                        if (res && res.message) {
                            notify('error', res.message);
                        } else {
                            notify('error', "@lang('Something went wrong')");
                        }
                    }
                });
            });

            $('#orderSuccessModal').on('hidden.bs.modal', function () {
                window.location.reload();
            });

            $('#upiModalConfirmBtn').on('click', function(){
                const orderId = $(this).data('order-id');
                $(this).prop('disabled', true).html('<i class="las la-spinner la-spin"></i> Processing...');

                $.ajax({
                    url: `{{ url('vendor/bar/orders/status') }}/${orderId}`,
                    method: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        status: 'served',
                        payment_status: 'paid'
                    },
                    success: function() {
                        notify('success', "@lang('Payment verified and recorded successfully!')");
                        $('#upiPaymentModal').modal('hide');
                        $('#upiModalConfirmBtn').prop('disabled', false).html('<i class="las la-check-circle"></i> Confirm Payment Received');
                        
                        $('#orderSuccessModal').modal('show');
                    },
                    error: function(xhr) {
                        const msg = xhr.responseJSON?.message || '@lang('Failed to record payment.')';
                        notify('error', msg);
                        $('#upiModalConfirmBtn').prop('disabled', false).html('<i class="las la-check-circle"></i> Confirm Payment Received');
                    }
                });
            });

        })(jQuery);
    </script>
@endpush
