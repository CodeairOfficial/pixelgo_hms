function setTotalAmount() {
            var amount = 0;
            var totalDiscount = 0;
            var subtotal = $(document).find('.subTotal');

            $.each(subtotal, function (index, element) {
                amount += parseFloat($(element).attr('sub_total'));
                totalDiscount += parseFloat($(element).attr('discount'));
            });

            $(document).find('.totalFare').text(amount + ' ' + curText);

            if (totalDiscount > 0) {
                $(document).find('.discountLi').removeClass('d-none');
                $(document).find('.totalDiscount').text(totalDiscount + ' ' + curText);
            } else {
                $(document).find('.totalDiscount').text('');
                $(document).find('.discountLi').addClass('d-none');
            }

            var taxTotalCharge = 0;
            var discountedAmount = amount - totalDiscount;
            var taxCharge = $(document).find('.taxCharge');

            if (taxCharge.data('percent_charge') != undefined) {
                var taxPercentCharge = taxCharge.data('percent_charge') * 1;
                taxTotalCharge = discountedAmount * taxPercentCharge / 100;
                taxCharge.text(taxTotalCharge);
            } else {
                taxTotalCharge = taxCharge.text() * 1;
            }

            amount = discountedAmount + taxTotalCharge;

            $(document).find('[name="tax_charge"]').val(taxTotalCharge);
            $(document).find('.grandTotalFare').text(amount + ' ' + curText);
            $('[name=total_amount]').val(amount);
    }

    function enableDisableBooking() {
            var disabledStatus = false;
            var roomColumns = $('.room-column');
            var bookBtn = $(document).find('.btn-book');

            $.each(roomColumns, function (index, element) {
                var numberOfRooms = Number($(element).data('number_of_rooms'));
                if ($(element).find('.selected').length < numberOfRooms || $(element).find('.selected')
                    .length > numberOfRooms) {
                    if ($(element).find('.selected').length < numberOfRooms) {
                        lowFromLimit = true;
                    }
                    if ($(element).find('.selected').length > numberOfRooms) {
                        limitCross = true;
                    }

                    $(element).siblings("td").first().removeClass('text-warning').addClass('text-danger');

                    bookBtn.attr("disabled", true);
                    disabledStatus = true;
                } else {
                    if (needChanged) {
                        $(element).siblings("td").first().removeClass('text-danger').addClass(
                            'text-warning');
                    } else {
                        $(element).siblings("td").first().removeClass('text-danger').removeClass('text-warning');
                    }
                }
            });

            if (!disabledStatus) {
                bookBtn.attr("disabled", false);
            }
    }

function initializeRoomSelection() {    
    $(document).off('click', '.room-btn');
    
    $(document).on('click', '.room-btn', function(e) {
        e.preventDefault();
        
        let bookedStatus = $(this).data('booked_status');
        
        if (!bookedStatus) {
            $(this).removeClass('btn--primary').addClass('btn--success selected');
            $(this).data('booked_status', 1);
        } else {
            $(this).data('booked_status', 0);
            $(this).removeClass('btn--success selected').addClass('btn--primary');
        }
        
        updateOrderList();
    });
    
    console.log('Room selection handlers initialized');
}


function validateBookingForm() {
    console.log('Validating booking form');
    
    const selectedRooms = $('.room-btn.selected');
    
    if (selectedRooms.length === 0) {
        notify('error', 'Please select at least one room');
        return false;
    }
    
    const isQuickMode = $('#quickModeToggle').length ? $('#quickModeToggle').is(':checked') : false;
    
    if (isQuickMode) {
        const name = $('[name=name]').val();
        const mobile = $('[name=mobile]').val();
        
        if (!name || !name.trim()) {
            notify('error', 'Please enter guest name');
            return false;
        }
        if (!mobile || !mobile.trim()) {
            notify('error', 'Please enter guest mobile number');
            return false;
        }
        return true;
    }
    
    const guestType = $('[name=guest_type]').val() || '1';
    
    if (guestType == '1') {
        const name = $('[name=name]').val();
        const mobile = $('[name=mobile]').val();
        const address = $('[name=address]').val();
        
        if (!name || !name.trim() || !mobile || !mobile.trim()) {
            notify('error', 'Please enter guest name and mobile number');
            return false;
        }
        if (!address || !address.trim()) {
            notify('error', 'Please enter guest address');
            return false;
        }
    } else {
        const email = $('[name=email]').val();
        
        if (!email || !email.trim()) {
            notify('error', 'Please enter guest email');
            return false;
        }
    }
    
    const totalAdult = parseInt($('[name=total_adult]').val()) || 1;
    
    if (totalAdult <= 0) {
        notify('error', 'Total adult must be at least 1');
        return false;
    } 
    return true;
}



function handleBookingSubmission() {
    if (!validateBookingForm()) return false;
    
    const selectedRooms = $('.room-btn.selected');
    const roomData = [];

    // Determine booking type from first selected room
    const firstSelected = selectedRooms.first();
    const isHourly = parseInt(firstSelected.data('is_hourly')) === 1;
    const isMonthly = parseInt(firstSelected.data('is_monthly')) === 1;
    
    let bookingType = 'daily';
    if (isHourly) {
        bookingType = 'hourly';
    } else if (isMonthly) {
        bookingType = 'monthly';
    }

    // Build room data with proper format
    selectedRooms.each(function() {
        const roomId = $(this).data('room_id');
        const date = $(this).data('date');
        
        // For hourly bookings, include time information
        if (isHourly) {
            const checkinTime = $(this).data('checkin_time');
            const checkoutTime = $(this).data('checkout_time');
            roomData.push(`${roomId}-${date}-${checkinTime}-${checkoutTime}`);
        } else {
            roomData.push(`${roomId}-${date}`);
        }
    });

    // Clear existing room inputs
    $('#bookingForm').find('[name="room[]"]').remove();
    
    // Add room data to form
    roomData.forEach(function(room) {
        $('#bookingForm').append(`<input type="hidden" name="room[]" value="${room}">`);
    });

    // Ensure booking_type is set in the form
    $('#bookingForm').find('[name="booking_type"]').remove();
    $('#bookingForm').append(`<input type="hidden" name="booking_type" value="${bookingType}">`);

    // For hourly bookings, ensure checkin_time and checkout_time are included
    if (isHourly) {
        const checkinTime = firstSelected.data('checkin_time');
        const checkoutTime = firstSelected.data('checkout_time');
        
        $('#bookingForm').find('[name="checkin_time"]').remove();
        $('#bookingForm').find('[name="checkout_time"]').remove();
        
        if (checkinTime) {
            $('#bookingForm').append(`<input type="hidden" name="checkin_time" value="${checkinTime}">`);
        }
        if (checkoutTime) {
            $('#bookingForm').append(`<input type="hidden" name="checkout_time" value="${checkoutTime}">`);
        }
    }

    // Add total amount (should reflect hourly rate * hours)
    const grandTotal = window.bookingData.grandTotal || 0;
    $('#bookingForm').find('[name="total_amount"]').remove();
    $('#bookingForm').append(`<input type="hidden" name="total_amount" value="${grandTotal.toFixed(2)}">`);

    let formData = new FormData($('#bookingForm')[0]);

    $('.btn-confirm').prop('disabled', true).text('Processing...');
    $('.confirmBookingBtn').prop('disabled', true).html('<i class="las la-spinner la-spin"></i> Processing...');

    $.ajax({
        type: "POST",
        url: $('#bookingForm').attr('action'),
        data: formData,
        processData: false,
        contentType: false,
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        xhrFields: {
            withCredentials: true
        },
        success: function(response) {
            console.log('Booking response:', response);
            
            if (response.success) {
                const bookingId = response.booking_id;
                const paymentMethod = response.payment_method ? response.payment_method.toLowerCase() : null;

                if (!bookingId) {
                    console.error('Booking ID not found in response');
                    notify('error', 'Booking ID missing from response');
                    $('.btn-confirm').prop('disabled', false).text('Confirm Booking');
                    $('.confirmBookingBtn').prop('disabled', false).text('Book Now');
                    return;
                }

                if (paymentMethod === 'cash') {
                    notify('success', 'Booking confirmed successfully with cash payment');
                    setTimeout(function() {
                        window.location.href = window.AppRoutes.bookingApproved;
                    }, 1000);
                    return;
                }

                // Initiate payment
                $.ajax({
                    type: "POST",
                    url: window.AppRoutes.bookingPaymentInitiate,
                    data: {
                        booking_id: bookingId, 
                        gateway: 'razorpay',
                        currency: 'INR',
                        _token: $('[name="_token"]').val()
                    },
                    success: function(paymentResponse) {
                        console.log('Payment response:', paymentResponse);
                        
                        if (paymentResponse.success) {
                            $.ajax({
                                type: "GET",
                                url: window.AppRoutes.bookingPaymentGetDetails || paymentResponse.redirect_url,
                                success: function(depositData) {
                                    $('.confirmBookingBtn').prop('disabled', false).text('Book Now');
                                    openRazorpayModal(depositData, bookingId);
                                },
                                error: function() {
                                    window.location.href = paymentResponse.redirect_url;
                                }
                            });
                        } else {
                            notify('error', paymentResponse.error || 'Payment initiation failed');
                            $('.btn-confirm').prop('disabled', false).text('Confirm Booking');
                            $('.confirmBookingBtn').prop('disabled', false).text('Book Now');
                        }
                    },
                    error: function(xhr) {
                        console.error('Payment initiation error:', xhr);
                        let errorMsg = 'Failed to initiate payment';
                        
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            errorMsg = xhr.responseJSON.message;
                        }
                        
                        notify('error', errorMsg);
                        $('.btn-confirm').prop('disabled', false).text('Confirm Booking');
                        $('.confirmBookingBtn').prop('disabled', false).text('Book Now');
                    }
                });
            } else {
                notify('error', response.error || 'Booking failed');
                $('.btn-confirm').prop('disabled', false).text('Confirm Booking');
                $('.confirmBookingBtn').prop('disabled', false).text('Book Now');
            }
        },
        error: function(xhr) {
            console.error('Booking submission error:', xhr);
            let errorMsg = 'Failed to submit booking';
            
            if (xhr.responseJSON && xhr.responseJSON.message) {
                errorMsg = xhr.responseJSON.message;
            }
            
            notify('error', errorMsg);
            $('.btn-confirm').prop('disabled', false).text('Confirm Booking');
            $('.confirmBookingBtn').prop('disabled', false).text('Book Now');
        }
    });

    return false;
}

function openRazorpayModal(depositData, bookingId) {
    console.log('Opening Razorpay modal', depositData);
    
    if (typeof Razorpay === 'undefined') {
        notify('error', 'Payment gateway not loaded. Please refresh the page.');
        $('.btn-confirm').prop('disabled', false).text('Confirm Booking');
        return;
    }
    
    var razorpayKey = depositData.razorpay_key || window.razorpayKey;
    
    if (!razorpayKey) {
        notify('error', 'Razorpay configuration error');
        $('.btn-confirm').prop('disabled', false).text('Confirm Booking');
        return;
    }
    
    var options = {
        key: razorpayKey,
        amount: depositData.amount * 100,
        currency: depositData.currency || 'INR',
        name: depositData.business_name || 'Hotel Booking',
        description: 'Booking Payment',
        order_id: depositData.order_id,
        handler: function(response) {
            console.log('Payment successful, verifying...', response);
            
            $('.btn-confirm').text('Verifying payment...');
            
            $.ajax({
                type: "POST",
                url: window.AppRoutes.bookingPaymentVerify,
                data: {
                    razorpay_order_id: response.razorpay_order_id,
                    razorpay_payment_id: response.razorpay_payment_id,
                    razorpay_signature: response.razorpay_signature,
                    _token: $('[name="_token"]').val()
                },
                success: function(data) {
                    console.log('Verification response:', data);
                    
                    if (data.success) {
                        notify('success', data.message || 'Payment successful!');
                        
                        $('#confirmBookingModal').modal('hide');
                        
                        $(document).find('.bookingInfo').html('');
                        $(document).find('.booking-wrapper').addClass('d-none');
                        $(document).find('.orderItem').html('');
                        $(document).find('.order-list').addClass('d-none');
                        $(document).find('.formRoomSearch').trigger('reset');
                        $(document).find('#bookingForm').trigger('reset');
                        
                        setTimeout(function() {
                            window.location.reload();
                        }, 1500);
                    } else {
                        notify('error', data.error || 'Verification failed');
                        $('.btn-confirm').prop('disabled', false).text('Confirm Booking');
                    }
                },
                error: function(xhr) {
                    console.error('Verification error:', xhr);
                    
                    let errorMsg = 'Verification failed';
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        errorMsg = xhr.responseJSON.message;
                    } else if (xhr.responseJSON && xhr.responseJSON.error) {
                        errorMsg = xhr.responseJSON.error;
                    }
                    
                    notify('error', errorMsg);
                    $('.btn-confirm').prop('disabled', false).text('Confirm Booking');
                }
            });
        },
        prefill: {
            name: depositData.user_name || '',
            email: depositData.user_email || '',
            contact: depositData.user_mobile || ''
        },
        theme: { 
            color: '#3399cc' 
        },
        modal: {
            ondismiss: function() {
                notify('info', 'Payment cancelled by user');
                $('.btn-confirm').prop('disabled', false).text('Confirm Booking');
            },
            escape: true,
            backdropclose: false
        }
    };

    try {
        var rzp = new Razorpay(options);
        rzp.on('payment.failed', function(response) {
            console.error('Payment failed:', response.error);
            notify('error', response.error.description || 'Payment failed');
            $('.btn-confirm').prop('disabled', false).text('Confirm Booking');
        });
        rzp.open();
    } catch (error) {
        console.error('Razorpay initialization error:', error);
        notify('error', 'Failed to initialize payment gateway');
        $('.btn-confirm').prop('disabled', false).text('Confirm Booking');
    }
}

(function($) {
    'use strict';

    
        function updateOrderList() {
                window.bookingData = {
                    totalFare: 0,
                    discount: 0,
                    taxCharge: 0,
                    grandTotal: 0
                };

                const selectedRooms = $('.room-btn.selected');
                const orderList = $('.order-list');
                const orderItemContainer = $('.orderItem');

                if (selectedRooms.length === 0) {
                    orderList.addClass('d-none');
                    return;
                }

                orderItemContainer.empty();

                let totalFare = 0;
                let totalDiscount = 0;
                const roomsByType = {};

                selectedRooms.each(function() {
                    const $room = $(this);
                    const roomNumber = $room.attr('room').replace('room-', '');
                    const roomTypeId = $room.data('room_type_id');
                    const isHourly = parseInt($room.data('is_hourly')) === 1;
                    const isMonthly = parseInt($room.data('is_monthly')) === 1;

                    // Use data attributes directly - this is already the correct hourly/daily/monthly rate
                    const unitFare = parseFloat($room.data('unit_fare')) || 0;
                    const discount = parseFloat($room.data('discount')) || 0;

                    let duration = 1;
                    let durationUnit = 'day';

                    if (isHourly) {
                        // For hourly bookings, calculate hours between checkin and checkout
                        const checkinTime = $room.data('checkin_time');
                        const checkoutTime = $room.data('checkout_time');
                        
                        if (checkinTime && checkoutTime) {
                            const [checkinHour, checkinMin] = checkinTime.split(':').map(Number);
                            const [checkoutHour, checkoutMin] = checkoutTime.split(':').map(Number);
                            
                            const checkinMinutes = checkinHour * 60 + checkinMin;
                            const checkoutMinutes = checkoutHour * 60 + checkoutMin;
                            
                            // Calculate hours (minimum 1 hour)
                            duration = Math.max(1, Math.ceil((checkoutMinutes - checkinMinutes) / 60));
                        } else {
                            duration = 1; // Default to 1 hour if times not available
                        }
                        
                        durationUnit = duration > 1 ? 'hours' : 'hour';
                    } else if (isMonthly) {
                        duration = parseInt($room.data('duration_months')) || 1;
                        durationUnit = duration > 1 ? 'months' : 'month';
                    } else {
                        const checkInDate = new Date($('[name=checkin_date]').val());
                        const checkOutDate = new Date($('[name=checkout_date]').val());

                        if (checkInDate && checkOutDate) {
                            duration = Math.ceil((checkOutDate - checkInDate) / (1000 * 60 * 60 * 24));
                            duration = duration > 0 ? duration : 1;
                            durationUnit = duration > 1 ? 'days' : 'day';
                        }
                    }

                    const roomTotal = unitFare * duration;
                    const roomDiscount = discount * duration;

                    if (!roomsByType[roomTypeId]) {
                        roomsByType[roomTypeId] = {
                            rooms: [],
                            totalFare: 0,
                            totalDiscount: 0,
                            duration: duration,
                            durationUnit: durationUnit
                        };
                    }

                    roomsByType[roomTypeId].rooms.push({
                        number: roomNumber,
                        fare: unitFare,
                        discount: discount,
                        total: roomTotal,
                        discountAmount: roomDiscount
                    });

                    roomsByType[roomTypeId].totalFare += roomTotal;
                    roomsByType[roomTypeId].totalDiscount += roomDiscount;

                    totalFare += roomTotal;
                    totalDiscount += roomDiscount;
                });

                Object.keys(roomsByType).forEach(function(roomTypeId) {
                    const roomGroup = roomsByType[roomTypeId];
                    const roomTypeName = $(`.roomType[data-room_type="${roomTypeId}"] .card-title h5`).text() || 'Room Type';

                    roomGroup.rooms.forEach(function(room) {
                        const orderItemHtml = `
                            <li class="list-group-item d-flex justify-content-between align-items-center order-list-type-${roomTypeId}">
                                <span>${roomTypeName} - ${room.number}</span>
                                <span>${roomGroup.duration} ${roomGroup.durationUnit}</span>
                                <span>₹${room.fare.toFixed(2)}</span>
                                <span class="fw-bold">₹${room.total.toFixed(2)}</span>
                            </li>
                        `;
                        orderItemContainer.append(orderItemHtml);
                    });
                });

                const taxPercent = parseFloat($('.taxCharge').data('percent_charge')) || 0;
                const taxableAmount = Math.max(0, totalFare - totalDiscount);
                const taxAmount = taxableAmount * (taxPercent / 100);
                const grandTotal = taxableAmount + taxAmount;

                window.bookingData.grandTotal = Math.max(0, grandTotal);

                $('.totalFare').text(`₹${totalFare.toFixed(2)}`);
                $('.totalDiscount').text(`₹${totalDiscount.toFixed(2)}`);
                $('.grandTotalFare').text(`₹${window.bookingData.grandTotal.toFixed(2)}`);

                if (totalDiscount > 0) {
                    $('.discountLi').removeClass('d-none');
                } else {
                    $('.discountLi').addClass('d-none');
                }

                window.bookingData.totalFare = totalFare;
                window.bookingData.discount = totalDiscount;
                window.bookingData.taxCharge = taxAmount;

                orderList.removeClass('d-none');
            }


    
        window.updateOrderList = updateOrderList;
        window.initializeRoomSelection = initializeRoomSelection;
        window.validateBookingForm = validateBookingForm;
        window.handleBookingSubmission = handleBookingSubmission;
    
        $(document).ready(function() {
                
                initializeRoomSelection();
                
                $('.confirmBookingBtn').on('click', function(e) {
                    e.preventDefault();
                    console.log('Confirm Booking Clicked');
                    if (validateBookingForm()) {
                        // Check if quick mode is active
                        const isQuickMode = $('#quickModeToggle').is(':checked');
                        if (isQuickMode) {
                            // Skip modal, submit directly
                            handleBookingSubmission();
                        } else {
                            $('#confirmBookingModal').modal('show');
                        }
                    }
                });
                
                $('.btn-confirm').on('click', function() {
                    console.log('Final Booking Submission');
                    handleBookingSubmission();
                });
                
                $(document).on('DOMSubtreeModified', '.grandTotalFare', function() {
                    const grandTotal = window.bookingData.grandTotal || 0;
                    $('[name="paid_amount"]').val(grandTotal.toFixed(2));
                });
        });
})(jQuery);

    $(document).on('submit', '#bookingForm', function (e) {
        e.preventDefault();
        console.log('Form submit prevented - use button handler instead');
    });

    $(document).on('click', '.removeItem', function () {
        let li = $(this).parents('li');
        var roomNumber = li.data('room_number');
        let allSelectedRooms = $(`[room=room-${roomNumber}].selected`);
        allSelectedRooms.removeClass('btn--success selected').addClass('btn--primary').data('booked_status', 0);
        updateOrderList();
    });