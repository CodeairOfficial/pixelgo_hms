(function($) {
    'use strict';

    // Global booking data
    window.bookingData = {
        selectedRooms: [],
        totalFare: 0,
        taxCharge: 0,
        grandTotal: 0,
        discount: 0
    };

    function updateOrderList() {
        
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
            const unitFare = parseFloat($room.data('unit_fare')) || 0;
            const discount = parseFloat($room.data('discount')) || 0;
            const isHourly = $room.data('is_hourly') === 1;
            const date = $room.data('date');
            
            let days = 1;
            if (!isHourly) {
                const checkInDate = new Date($('[name=checkin_date]').val());
                const checkOutDate = new Date($('[name=checkout_date]').val());
                if (checkInDate && checkOutDate) {
                    days = Math.ceil((checkOutDate - checkInDate) / (1000 * 60 * 60 * 24));
                    days = days > 0 ? days : 1;
                }
            }
            
            const roomTotal = unitFare * days;
            const roomDiscount = discount * days;
            
            if (!roomsByType[roomTypeId]) {
                roomsByType[roomTypeId] = {
                    rooms: [],
                    totalFare: 0,
                    totalDiscount: 0,
                    days: days,
                    isHourly: isHourly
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
                        <span>${roomGroup.days} ${roomGroup.days > 1 ? 'days' : 'day'}</span>
                        <span>$${room.fare.toFixed(2)}</span>
                        <span class="fw-bold">$${room.total.toFixed(2)}</span>
                    </li>
                `;
                orderItemContainer.append(orderItemHtml);
            });
        });
        
        const taxPercent = parseFloat($('.taxCharge').data('percent_charge')) || 0;
        const taxAmount = (totalFare - totalDiscount) * (taxPercent / 100);
        const grandTotal = totalFare - totalDiscount + taxAmount;
        $('.totalFare').text(`$${totalFare.toFixed(2)}`);
        $('.totalDiscount').text(`$${totalDiscount.toFixed(2)}`);
        $('.grandTotalFare').text(`$${grandTotal.toFixed(2)}`);
        if (totalDiscount > 0) {
            $('.discountLi').removeClass('d-none');
        } else {
            $('.discountLi').addClass('d-none');
        }
        window.bookingData.totalFare = totalFare;
        window.bookingData.discount = totalDiscount;
        window.bookingData.taxCharge = taxAmount;
        window.bookingData.grandTotal = grandTotal;
        orderList.removeClass('d-none');
    }
    function getSelectedRoomData() {
        const selectedData = [];
        $('.room-btn.selected').each(function() {
            const $room = $(this);
            selectedData.push({
                room_number: $room.attr('room').replace('room-', ''),
                room_type_id: $room.data('room_type_id'),
                room_id: $room.data('room_id'),
                date: $room.data('date'),
                unit_fare: $room.data('unit_fare'),
                discount: $room.data('discount'),
                is_hourly: $room.data('is_hourly') === 1,
                is_monthly: $room.data('is_monthly') === 1,
                duration_months: $room.data('duration_months'),
                checkin_time: $room.data('checkin_time'),
                checkout_time: $room.data('checkout_time')
            });
        });
        return selectedData;
    }
    
    function validateBookingForm() {
        const selectedRooms = $('.room-btn.selected').length;
        
        if (selectedRooms === 0) {
            notify('error', 'Please select at least one room to proceed with booking.');
            return false;
        }
        
        const requiredFields = ['name', 'email', 'mobile', 'address'];
        let isValid = true;
        
        requiredFields.forEach(function(field) {
            const $field = $(`[name="${field}"]`);
            if ($field.is(':visible') && $field.prop('required') && !$field.val().trim()) {
                $field.focus();
                notify('error', `Please fill in the ${field.replace('_', ' ')} field.`);
                isValid = false;
                return false;
            }
        });
        
        return isValid;
    }
    
    function handleBookingSubmission() {
        if (!validateBookingForm()) {
            return false;
        }
        const selectedRoomData = getSelectedRoomData();
        const $form = $('#bookingForm');
        $form.find('input[name="room[]"]').remove();
        let bookingType = $form.find('[name="booking_type"]').val();
        if (!bookingType) {
            bookingType = selectedRoomData[0]?.is_hourly ? 'hourly' : (selectedRoomData[0]?.is_monthly ? 'monthly' : 'daily');
            $form.find('input[name="booking_type"]').remove();
            $('<input>').attr({ type: 'hidden', name: 'booking_type', value: bookingType }).appendTo($form);
        }
        if (selectedRoomData.length === 0) {
            return false;
        }
        const first = selectedRoomData[0];
        if (bookingType === 'hourly') {
            $form.find('input[name="checkin_time"]').remove();
            $form.find('input[name="checkout_time"]').remove();
            $('<input>').attr({ type: 'hidden', name: 'checkin_time', value: first.checkin_time }).appendTo($form);
            $('<input>').attr({ type: 'hidden', name: 'checkout_time', value: first.checkout_time }).appendTo($form);
        }
        selectedRoomData.forEach(function(r) {
            let value = '' + r.room_id + '-' + r.date;
            if (bookingType === 'hourly') {
                value = value + '-' + r.checkin_time + '-' + r.checkout_time;
            }
            $('<input>').attr({ type: 'hidden', name: 'room[]', value: value }).appendTo($form);
        });
        $form.find('input[name="total_fare"]').remove();
        $form.find('input[name="tax_charge"]').remove();
        $form.find('input[name="grand_total"]').remove();
        $('<input>').attr({ type: 'hidden', name: 'total_fare', value: window.bookingData.totalFare }).appendTo($form);
        $('<input>').attr({ type: 'hidden', name: 'tax_charge', value: window.bookingData.taxCharge }).appendTo($form);
        $('<input>').attr({ type: 'hidden', name: 'grand_total', value: window.bookingData.grandTotal }).appendTo($form);
        return true;
    }
    
    // Expose functions globally
    window.updateOrderList = updateOrderList;
    window.getSelectedRoomData = getSelectedRoomData;
    window.validateBookingForm = validateBookingForm;
    window.handleBookingSubmission = handleBookingSubmission;
    
    // Initialize booking functionality
    $(document).ready(function() {
        console.log('Booking system initialized');
        
        // Handle booking confirmation
        $('.confirmBookingBtn').on('click', function(e) {
            e.preventDefault();
            
            if (validateBookingForm()) {
                if ($('#quickModeToggle').is(':checked')) {
                    // Quick mode: submit directly with spinner
                    var $btn = $(this);
                    var originalText = $btn.html();
                    $btn.prop('disabled', true).html('<i class="las la-spinner la-spin"></i> @lang("Booking...")');
                    
                    if (handleBookingSubmission()) {
                        $('#bookingForm').submit();
                    } else {
                        $btn.prop('disabled', false).html(originalText);
                    }
                } else {
                    $('#confirmBookingModal').modal('show');
                }
            }
        });
        
        // Handle final booking submission
        $('.btn-confirm').on('click', function() {
            if (handleBookingSubmission()) {
                $('#bookingForm').submit();
            }
        });
        
        // Update paid amount when grand total changes
        $(document).on('DOMSubtreeModified', '.grandTotalFare', function() {
            const grandTotal = window.bookingData.grandTotal || 0;
            $('[name="paid_amount"]').val(grandTotal.toFixed(2));
        });
    });
    
})(jQuery);

// Legacy support for existing code
if (typeof selectRooms === 'undefined') {
    window.selectRooms = function(roomType, selectedRooms) {
        console.log('Legacy selectRooms function called');
        // This will be handled by the new room-selection.js
    };
}