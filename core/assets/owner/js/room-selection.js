/**
 * Room Selection JavaScript - Complete Implementation
 * Handles room button selection, color coding, and booking functionality
 */

(function($) {
    'use strict';

    // Global variables
    window.roomSelectionData = {
        selectedRooms: [],
        roomTypes: {},
        totalSelectedRooms: 0,
        maxRoomsPerType: {}
    };

    /**
     * Initialize room selection functionality
     */
    function initializeRoomSelection() {
        console.log('Initializing room selection...');
        
        // Remove any existing event handlers to prevent duplicates
        $('.room-btn').off('click.roomSelection');
        
        // Bind click events to room buttons
        $(document).on('click.roomSelection', '.room-btn.available', function(e) {
            e.preventDefault();
            handleRoomButtonClick($(this));
        });

        // Initialize room button states
        updateRoomButtonStates();
        
        console.log('Room selection initialized successfully');
    }

    /**
     * Handle room button click events
     */
    function handleRoomButtonClick($button) {
        const roomNumber = $button.attr('room');
        const roomTypeId = $button.data('room_type_id');
        const isSelected = $button.hasClass('selected');
        const maxRooms = getMaxRoomsForType(roomTypeId);
        const currentSelectedCount = getSelectedRoomsCountForType(roomTypeId);

        console.log('Room button clicked:', {
            roomNumber: roomNumber,
            roomTypeId: roomTypeId,
            isSelected: isSelected,
            maxRooms: maxRooms,
            currentSelected: currentSelectedCount
        });

        if (isSelected) {
            // Deselect room
            deselectRoom($button);
        } else {
            // Check if we can select more rooms for this type
            if (currentSelectedCount >= maxRooms) {
                notify('error', `Maximum ${maxRooms} rooms can be selected for this room type.`);
                return;
            }
            // Select room
            selectRoom($button);
        }

        // Update order list and UI
        updateOrderList();
        updateRoomSelectionSummary();
    }

    /**
     * Select a room button
     */
    function selectRoom($button) {
        const roomNumber = $button.attr('room');
        const roomTypeId = $button.data('room_type_id');
        
        // Update button appearance
        $button.removeClass('btn--primary')
               .addClass('btn--success selected')
               .data('booked_status', 1);
        
        // Add to selected rooms data
        if (!window.roomSelectionData.selectedRooms.includes(roomNumber)) {
            window.roomSelectionData.selectedRooms.push(roomNumber);
        }
        
        // Update room type data
        if (!window.roomSelectionData.roomTypes[roomTypeId]) {
            window.roomSelectionData.roomTypes[roomTypeId] = [];
        }
        if (!window.roomSelectionData.roomTypes[roomTypeId].includes(roomNumber)) {
            window.roomSelectionData.roomTypes[roomTypeId].push(roomNumber);
        }
        
        console.log('Room selected:', roomNumber);
    }

    /**
     * Deselect a room button
     */
    function deselectRoom($button) {
        const roomNumber = $button.attr('room');
        const roomTypeId = $button.data('room_type_id');
        
        // Update button appearance
        $button.removeClass('btn--success selected')
               .addClass('btn--primary')
               .data('booked_status', 0);
        
        // Remove from selected rooms data
        const index = window.roomSelectionData.selectedRooms.indexOf(roomNumber);
        if (index > -1) {
            window.roomSelectionData.selectedRooms.splice(index, 1);
        }
        
        // Update room type data
        if (window.roomSelectionData.roomTypes[roomTypeId]) {
            const typeIndex = window.roomSelectionData.roomTypes[roomTypeId].indexOf(roomNumber);
            if (typeIndex > -1) {
                window.roomSelectionData.roomTypes[roomTypeId].splice(typeIndex, 1);
            }
        }
        
        console.log('Room deselected:', roomNumber);
    }

    /**
     * Get maximum rooms allowed for a room type
     */
    function getMaxRoomsForType(roomTypeId) {
        const $roomColumn = $(`.room-column[data-room_type_id="${roomTypeId}"]`);
        return parseInt($roomColumn.data('number_of_rooms')) || 1;
    }

    /**
     * Get count of selected rooms for a specific room type
     */
    function getSelectedRoomsCountForType(roomTypeId) {
        return $(`.room-btn.selected[data-room_type_id="${roomTypeId}"]`).length;
    }

    /**
     * Update room button states based on current selection
     */
    function updateRoomButtonStates() {
        $('.room-btn').each(function() {
            const $button = $(this);
            const roomNumber = $button.attr('room');
            
            if ($button.prop('disabled')) {
                // Already booked rooms - keep red
                $button.removeClass('btn--primary btn--success')
                       .addClass('btn--danger');
            } else if (window.roomSelectionData.selectedRooms.includes(roomNumber)) {
                // Selected rooms - make green
                $button.removeClass('btn--primary btn--danger')
                       .addClass('btn--success selected')
                       .data('booked_status', 1);
            } else {
                // Available rooms - make blue
                $button.removeClass('btn--success btn--danger selected')
                       .addClass('btn--primary available')
                       .data('booked_status', 0);
            }
        });
    }

    /**
     * Auto-select rooms based on provided data
     */
    function autoSelectRooms(selectedRoomsData) {
        if (!selectedRoomsData || selectedRoomsData.length === 0) {
            return;
        }

        console.log('Auto-selecting rooms:', selectedRoomsData);
        
        selectedRoomsData.forEach(function(roomNumber) {
            const $roomBtn = $(`.room-btn[room="room-${roomNumber}"]`);
            if ($roomBtn.length && $roomBtn.hasClass('available') && !$roomBtn.prop('disabled')) {
                selectRoom($roomBtn);
            }
        });
        
        updateOrderList();
        updateRoomSelectionSummary();
    }

    /**
     * Update room selection summary display
     */
    function updateRoomSelectionSummary() {
        $('.roomType').each(function() {
            const $card = $(this);
            const roomTypeId = $card.data('room_type');
            const selectedCount = getSelectedRoomsCountForType(roomTypeId);
            const maxRooms = getMaxRoomsForType(roomTypeId);
            
            const $summary = $card.find('.card-title small');
            const currentText = $summary.text();
            const updatedText = currentText.replace(/Selected Room: \d+/, `Selected Room: ${selectedCount}`);
            $summary.text(updatedText);
        });
    }

    /**
     * Get all selected room data for booking
     */
    function getSelectedRoomData() {
        const selectedData = [];
        
        $('.room-btn.selected').each(function() {
            const $button = $(this);
            selectedData.push({
                room_number: $button.attr('room').replace('room-', ''),
                room_type_id: $button.data('room_type_id'),
                date: $button.data('date'),
                unit_fare: $button.data('unit_fare'),
                discount: $button.data('discount'),
                is_hourly: $button.data('is_hourly'),
                checkin_time: $button.data('checkin_time'),
                checkout_time: $button.data('checkout_time'),
                room_data: $button.data('room')
            });
        });
        
        return selectedData;
    }

    /**
     * Clear all room selections
     */
    function clearAllSelections() {
        $('.room-btn.selected').each(function() {
            deselectRoom($(this));
        });
        
        window.roomSelectionData.selectedRooms = [];
        window.roomSelectionData.roomTypes = {};
        
        updateOrderList();
        updateRoomSelectionSummary();
    }

    /**
     * Validate room selection before booking
     */
    function validateRoomSelection() {
        const selectedRooms = $('.room-btn.selected').length;
        
        if (selectedRooms === 0) {
            notify('error', 'Please select at least one room to proceed with booking.');
            return false;
        }
        
        // Check if each room type has the required number of rooms selected
        let isValid = true;
        $('.roomType').each(function() {
            const roomTypeId = $(this).data('room_type');
            const selectedCount = getSelectedRoomsCountForType(roomTypeId);
            const requiredCount = getMaxRoomsForType(roomTypeId);
            
            if (selectedCount !== requiredCount) {
                const roomTypeName = $(this).find('.card-title h5').text();
                notify('error', `Please select exactly ${requiredCount} room(s) for ${roomTypeName}.`);
                isValid = false;
            }
        });
        
        return isValid;
    }

    // Legacy function for backward compatibility
    window.selectRooms = function(roomType, selectedRoomsData) {
        console.log('Legacy selectRooms called:', roomType, selectedRoomsData);
        if (selectedRoomsData && selectedRoomsData.length > 0) {
            autoSelectRooms(selectedRoomsData);
        }
    };

    // Expose functions globally
    window.roomSelection = {
        init: initializeRoomSelection,
        autoSelect: autoSelectRooms,
        getSelectedData: getSelectedRoomData,
        clearAll: clearAllSelections,
        validate: validateRoomSelection,
        updateStates: updateRoomButtonStates
    };

    // Initialize when document is ready
    $(document).ready(function() {
        // Wait for other scripts to load
        setTimeout(function() {
            initializeRoomSelection();
            console.log('Room selection system ready');
        }, 200);
    });

    // Re-initialize when new room content is loaded via AJAX
    $(document).on('DOMNodeInserted', '.room-btn', function() {
        setTimeout(function() {
            updateRoomButtonStates();
        }, 100);
    });

})(jQuery);