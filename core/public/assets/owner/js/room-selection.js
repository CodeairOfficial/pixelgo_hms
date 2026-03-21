"use strict";

/**
 * Room Selection JavaScript Functions
 * Handles room selection functionality for booking system
 */

// Global variable to store selected rooms
let selectedRooms = [];

/**
 * Select rooms for booking
 * @param {number} roomTypeId - The room type ID
 * @param {Array} roomNumbers - Array of room numbers to select
 * @param {number} fare - Room fare per night
 * @param {number} days - Number of days
 */
function selectRooms(roomTypeId, roomNumbers, fare, days) {
    // Remove existing selection for this room type
    selectedRooms = selectedRooms.filter(room => room.roomTypeId !== roomTypeId);
    
    // Add new selection
    if (roomNumbers && roomNumbers.length > 0) {
        selectedRooms.push({
            roomTypeId: roomTypeId,
            roomNumbers: roomNumbers,
            fare: fare,
            days: days,
            total: fare * days * roomNumbers.length
        });
    }
    
    // Update the order list
    updateOrderList();
}

/**
 * Initialize room selection functionality with checkbox handling
 */
function initializeRoomSelection() {
    // Room selection functionality with checkbox handling
    $('.room-checkbox').on('change', function() {
        var isChecked = $(this).is(':checked');
        var label = $(this).next('label');
        var requiredRooms = parseInt($('#rooms').val()) || 1;
        var selectedRooms = $('.room-checkbox:checked').length;
        
        if (isChecked) {
            // Check if we've reached the maximum number of rooms
            if (selectedRooms > requiredRooms) {
                $(this).prop('checked', false);
                alert('You can only select ' + requiredRooms + ' room(s).');
                return;
            }
            label.addClass('selected').removeClass('btn--primary').addClass('btn--success');
        } else {
            label.removeClass('selected btn--success').addClass('btn--primary');
        }
        
        // Update order list and enable/disable booking button
        updateOrderList();
        updateBookingButton();
    });
    
    // Handle label clicks to trigger checkbox
    $('.room-label').on('click', function(e) {
        e.preventDefault();
        var checkbox = $(this).prev('input[type="checkbox"]');
        checkbox.trigger('click');
    });
}

/**
 * Update booking button state based on selection
 */
function updateBookingButton() {
    var selectedCount = $('.room-btn.selected').length;
    var totalRequiredRooms = 0;
    
    // Calculate total required rooms across all room types
    $('.roomType').each(function() {
        const requiredForType = parseInt($(this).find('.room-column').data('number_of_rooms')) || 0;
        totalRequiredRooms += requiredForType;
    });
    
    var bookingButton = $('.confirmBookingBtn');
    
    if (selectedCount === totalRequiredRooms && selectedCount > 0) {
        bookingButton.prop('disabled', false).removeClass('btn--secondary').addClass('btn--primary');
        bookingButton.text('Book Now (' + selectedCount + ' room' + (selectedCount > 1 ? 's' : '') + ')');
    } else {
        bookingButton.prop('disabled', true).removeClass('btn--primary').addClass('btn--secondary');
        if (selectedCount === 0) {
            bookingButton.text('Select ' + totalRequiredRooms + ' room' + (totalRequiredRooms > 1 ? 's' : '') + ' to continue');
        } else {
            const remaining = totalRequiredRooms - selectedCount;
            bookingButton.text('Select ' + remaining + ' more room' + (remaining > 1 ? 's' : ''));
        }
    }
}

/**
 * Get selected rooms data
 * @returns {Array} Array of selected room objects
 */
function getSelectedRooms() {
    var selectedRooms = [];
    $('.room-btn.selected').each(function() {
        const $button = $(this);
        selectedRooms.push({
            roomNumber: $button.attr('room').replace('room-', ''),
            roomTypeId: $button.data('room_type_id'),
            fare: $button.data('unit_fare'),
            discount: $button.data('discount'),
            date: $button.data('date'),
            isHourly: $button.data('is_hourly'),
            isMonthly: $button.data('is_monthly'),
            checkinTime: $button.data('checkin_time'),
            checkoutTime: $button.data('checkout_time'),
            durationMonths: $button.data('duration_months')
        });
    });
    return selectedRooms;
}

/**
 * Clear all selected rooms
 */
function clearSelectedRooms() {
    selectedRooms = [];
    updateOrderList();
}

/**
 * Update the order list display
 */
function updateOrderList() {
    var selectedRooms = getSelectedRooms();
    var orderList = $('.order-list');
    var orderItem = $('.orderItem');
    var selectedCount = selectedRooms.length;
    var requiredRooms = parseInt($('#rooms').val()) || 1;
    
    if (selectedRooms.length > 0) {
        // Clear existing items
        orderItem.empty();
        
        var subtotal = 0;
        
        // Add each selected room to the order list
        selectedRooms.forEach(function(room) {
            var roomFare = parseFloat(room.fare) - parseFloat(room.discount || 0);
            var days = parseInt(room.days) || 1;
            var roomTotal = roomFare * days;
            subtotal += roomTotal;
            
            var listItem = '<li class="list-group-item d-flex justify-content-between align-items-center">';
            listItem += '<span>Room ' + room.roomNumber + '</span>';
            listItem += '<span>' + days + '</span>';
            listItem += '<span>' + roomFare.toFixed(2) + '</span>';
            listItem += '<span>' + roomTotal.toFixed(2) + '</span>';
            listItem += '</li>';
            
            orderItem.append(listItem);
        });
        
        // Update totals
        $('.totalFare').text(subtotal.toFixed(2));
        
        // Calculate tax if applicable
        var taxPercent = parseFloat($('.taxCharge').data('percent_charge')) || 0;
        var taxAmount = (subtotal * taxPercent) / 100;
        $('.taxCharge').text(taxAmount.toFixed(2));
        
        // Calculate grand total
        var grandTotal = subtotal + taxAmount;
        $('.grandTotalFare').text(grandTotal.toFixed(2));
        
        // Show the order list
        orderList.removeClass('d-none');
    } else {
        orderList.addClass('d-none');
    }
}

/**
 * Handle room button clicks (updated for button-based selection)
 */
$(document).on('click', '.room-btn.available', function(e) {
    e.preventDefault();
    
    const $button = $(this);
    const roomTypeId = $button.data('room_type_id');
    const roomNumber = $button.attr('room').replace('room-', '');
    const unitFare = parseFloat($button.data('unit_fare')) || 0;
    const isHourly = $button.data('is_hourly') === 1;
    const isMonthly = $button.data('is_monthly') === 1;
    
    // Calculate days for pricing
    let days = 1;
    if (isMonthly) {
        days = parseInt($button.data('duration_months')) * 30 || 30;
    } else if (!isHourly) {
        const checkInDate = new Date($('[name=checkin_date]').val());
        const checkOutDate = new Date($('[name=checkout_date]').val());
        if (checkInDate && checkOutDate) {
            days = Math.ceil((checkOutDate - checkInDate) / (1000 * 60 * 60 * 24));
            days = days > 0 ? days : 1;
        }
    }
    
    // Toggle selection
    if ($button.hasClass('selected')) {
        $button.removeClass('selected btn--success').addClass('btn--primary');
    } else {
        // Check if we can select more rooms
        const roomTypeContainer = $button.closest('.roomType');
        const maxRooms = parseInt(roomTypeContainer.find('.room-column').data('number_of_rooms')) || 1;
        const selectedInType = roomTypeContainer.find('.room-btn.selected').length;
        
        if (selectedInType >= maxRooms) {
            notify('error', `You can only select ${maxRooms} room(s) for this room type.`);
            return;
        }
        
        $button.removeClass('btn--primary').addClass('btn--success selected');
    }
    
    // Update order list and booking button
    if (typeof window.updateOrderList === 'function') {
        window.updateOrderList();
    }
    updateBookingButton();
});

/**
 * Initialize room selection functionality
 */
$(document).ready(function() {
    initializeRoomSelection();
    
    // Handle room type changes
    $('#room_type_id').on('change', function() {
        $('.room-checkbox').prop('checked', false);
        $('.room-label').removeClass('selected btn--success').addClass('btn--primary');
        updateOrderList();
        updateBookingButton();
    });
    
    // Handle rooms count changes
    $('#rooms').on('change', function() {
        $('.room-checkbox').prop('checked', false);
        $('.room-label').removeClass('selected btn--success').addClass('btn--primary');
        updateOrderList();
        updateBookingButton();
    });
    
    // Re-initialize after AJAX room search
    $(document).on('ajaxComplete', function(event, xhr, settings) {
        if (settings.url && settings.url.includes('get-rooms')) {
            setTimeout(function() {
                initializeRoomSelection();
                updateBookingButton();
            }, 100);
        }
    });
    
    // Handle select all checkbox
    $(document).on('change', '.select-all-rooms', function() {
        const roomTypeId = $(this).data('room-type-id');
        const isChecked = $(this).is(':checked');
        
        $(`.room-checkbox[data-room-type-id="${roomTypeId}"]`).prop('checked', isChecked).trigger('change');
    });
});