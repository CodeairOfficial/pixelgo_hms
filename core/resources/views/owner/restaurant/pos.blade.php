@extends('owner.layouts.app')

@section('panel')
<div class="row">
    <div class="col-lg-7">
        <div class="card b-radius--10">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <select name="order_type" id="order-type" class="form-control">
                                <option value="1">@lang('Dine-In')</option>
                                <option value="2">@lang('Takeaway')</option>
                                <option value="3">@lang('Delivery')</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-8">
                        <div class="form-group">
                            <div class="input-group">
                                <input type="text" class="form-control" placeholder="@lang('Search Food Item')">
                                <div class="input-group-append">
                                    <span class="input-group-text"><i class="fa fa-search"></i></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12">
                        <div class="category-slider">
                            @foreach($categories as $category)
                            <div class="category-item" data-id="{{ $category->id }}">
                                <h6>{{ $category->name }}</h6>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="row mt-4 item-container">

                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="card b-radius--10">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <h5>@lang('Order Cart')</h5>
                    <button type="button" class="btn btn-sm btn--primary box--shadow1 text--small" data-toggle="modal" data-target="#customerModal"><i class="fa fa-user"></i></button>
                </div>

                <div class="cart-items mt-4">

                </div>

                <div class="mt-4">
                    <div class="d-flex justify-content-between">
                        <h6>@lang('Subtotal')</h6>
                        <h6 class="subtotal">{{ $general->cur_sym }}0.00</h6>
                    </div>
                    <div class="d-flex justify-content-between">
                        <h6>@lang('Tax')</h6>
                        <h6 class="tax">{{ $general->cur_sym }}0.00</h6>
                    </div>
                    <div class="d-flex justify-content-between">
                        <h6>@lang('Discount')</h6>
                        <h6 class="discount">{{ $general->cur_sym }}0.00</h6>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between">
                        <h5>@lang('Total')</h5>
                        <h5 class="total">{{ $general->cur_sym }}0.00</h5>
                    </div>
                </div>

                <div class="mt-4">
                    <button class="btn btn--primary btn-block" data-toggle="modal" data-target="#paymentModal">@lang('Place Order')</button>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Customer Modal --}}
<div class="modal fade" id="customerModal" tabindex="-1" role="dialog" aria-labelledby="customerModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="customerModalLabel">@lang('Select Customer')</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <select name="customer_id" id="customer" class="form-control">
                    <option value="">@lang('Select Customer')</option>
                    @foreach($customers as $customer)
                    <option value="{{ $customer->id }}">{{ $customer->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn--dark" data-dismiss="modal">@lang('Close')</button>
                <button type="button" class="btn btn--primary select-customer-btn">@lang('Select')</button>
            </div>
        </div>
    </div>
</div>

{{-- Payment Modal --}}
<div class="modal fade" id="paymentModal" tabindex="-1" role="dialog" aria-labelledby="paymentModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="paymentModalLabel">@lang('Payment')</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ route('owner.restaurant.pos.order') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <input type="hidden" name="order_type">
                    <input type="hidden" name="customer_id">
                    <input type="hidden" name="table_id">
                    <input type="hidden" name="items">

                    <div class="form-group">
                        <label for="payment_method">@lang('Payment Method')</label>
                        <select name="payment_method" id="payment_method" class="form-control" required>
                            <option value="cash">@lang('Cash')</option>
                            <option value="card">@lang('Card')</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="amount">@lang('Amount')</label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text">{{ $general->cur_sym }}</span>
                            </div>
                            <input type="number" step="any" class="form-control" name="amount" id="amount" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn--dark" data-dismiss="modal">@lang('Close')</button>
                    <button type="submit" class="btn btn--primary">@lang('Place Order')</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('style-lib')
<link rel="stylesheet" href="{{ asset('assets/owner/css/slick.css') }}">
@endpush

@push('script-lib')
<script src="{{ asset('assets/owner/js/slick.min.js') }}"></script>
@endpush

@push('script')
<script>
    (function ($) {
        "use strict";

        var cart = {};

        $('.category-slider').slick({
            slidesToShow: 5,
            slidesToScroll: 1,
            autoplay: true,
            autoplaySpeed: 2000,
            dots: false,
            arrows: false,
            responsive: [
                {
                    breakpoint: 768,
                    settings: {
                        slidesToShow: 3
                    }
                },
                {
                    breakpoint: 480,
                    settings: {
                        slidesToShow: 2
                    }
                }
            ]
        });

        $('.category-item').on('click', function(){
            var categoryId = $(this).data('id');
            var url = "{{ route('owner.restaurant.pos.items', '') }}/" + categoryId;

            $.get(url, function(data){
                var html = '';
                data.forEach(function(item){
                    html += `
                        <div class="col-md-3 mb-4">
                            <div class="item-card" data-item='${JSON.stringify(item)}'>
                                <img src="${item.image_url}" alt="${item.name}">
                                <h6>${item.name}</h6>
                                <p>${item.price}</p>
                            </div>
                        </div>
                    `;
                });
                $('.item-container').html(html);
            });
        });

        $(document).on('click', '.item-card', function(){
            var item = $(this).data('item');
            addToCart(item);
        });

        function addToCart(item, variant = null) {
            var itemId = item.id;
            if(variant){
                itemId += '-' + variant.id;
            }

            if (cart[itemId]) {
                cart[itemId].quantity++;
            } else {
                cart[itemId] = {
                    id: item.id,
                    name: item.name,
                    price: variant ? variant.price : item.price,
                    quantity: 1,
                    variant: variant
                };
            }
            renderCart();
        }

        function renderCart(){
            var html = '';
            var subtotal = 0;

            for(var key in cart){
                var item = cart[key];
                var total = item.price * item.quantity;
                subtotal += total;

                html += `
                    <div class="cart-item">
                        <div class="d-flex justify-content-between">
                            <h6>${item.name} ${item.variant ? '(' + item.variant.name + ')' : ''}</h6>
                            <h6>{{ $general->cur_sym }}${total.toFixed(2)}</h6>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mt-2">
                            <div>
                                <button class="btn btn-sm btn-outline--primary quantity-minus" data-id="${key}">-</button>
                                <span class="mx-2">${item.quantity}</span>
                                <button class="btn btn-sm btn-outline--primary quantity-plus" data-id="${key}">+</button>
                            </div>
                            <button class="btn btn-sm btn-outline--danger remove-item" data-id="${key}"><i class="fa fa-trash"></i></button>
                        </div>
                    </div>
                `;
            }

            $('.cart-items').html(html);
            updateTotal(subtotal);
        }

        function updateTotal(subtotal){
            var tax = subtotal * 0.1; // Example tax
            var discount = 0; // Example discount
            var total = subtotal + tax - discount;

            $('.subtotal').text('{{ $general->cur_sym }}' + subtotal.toFixed(2));
            $('.tax').text('{{ $general->cur_sym }}' + tax.toFixed(2));
            $('.discount').text('{{ $general->cur_sym }}' + discount.toFixed(2));
            $('.total').text('{{ $general->cur_sym }}' + total.toFixed(2));

            $('#paymentModal input[name=amount]').val(total.toFixed(2));
        }

        $(document).on('click', '.quantity-plus', function(){
            var id = $(this).data('id');
            cart[id].quantity++;
            renderCart();
        });

        $(document).on('click', '.quantity-minus', function(){
            var id = $(this).data('id');
            if(cart[id].quantity > 1){
                cart[id].quantity--;
            }else{
                delete cart[id];
            }
            renderCart();
        });

        $(document).on('click', '.remove-item', function(){
            var id = $(this).data('id');
            delete cart[id];
            renderCart();
        });

        $('.select-customer-btn').on('click', function(){
            var customerId = $('#customer').val();
            $('#paymentModal input[name=customer_id]').val(customerId);
            $('#customerModal').modal('hide');
        });

        $('#paymentModal form').on('submit', function(e){
            var items = [];
            for(var key in cart){
                items.push(cart[key]);
            }
            $(this).find('input[name=items]').val(JSON.stringify(items));
            $(this).find('input[name=order_type]').val($('#order-type').val());
        });

    })(jQuery);
</script>
@endpush