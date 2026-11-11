<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Room {{ $room_number }} - Guest Services | {{ $hotel->name }}</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/line-awesome/1.3.0/line-awesome/css/line-awesome.min.css">
    <style>
        body { background-color: #f8fafc; font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif; }
        .hero-banner { background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%); color: white; padding: 2rem 1rem; border-radius: 0 0 1.5rem 1.5rem; }
        .service-card { transition: all 0.2s; cursor: pointer; border: 2px solid transparent; }
        .service-card:hover, .service-card.selected { border-color: #3b82f6; background-color: #eff6ff; }
    </style>
</head>
<body>
    <div class="hero-banner text-center shadow-sm">
        <h4 class="fw-bold mb-1">{{ $hotel->name }}</h4>
        <span class="badge bg-white text-primary px-3 py-2 rounded-pill font-weight-bold fs-6 mt-1">
            <i class="las la-key"></i> Room {{ $room_number }}
        </span>
        <p class="text-white-50 small mt-2 mb-0">Digital In-Room Concierge & Quick Services</p>
    </div>

    <div class="container py-4" style="max-width: 600px;">
        <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
            <h5 class="fw-bold text-dark mb-3"><i class="las la-hand-sparkles text-primary me-2"></i>Select Service Needed</h5>

            <form id="guestServiceForm">
                @csrf
                <input type="hidden" name="hotel_id" value="{{ $hotel->id }}">
                <input type="hidden" name="room_number" value="{{ $room_number }}">
                <input type="hidden" name="request_type" id="selectedServiceType" value="water_bottles">

                <div class="row g-3 mb-4">
                    <div class="col-6">
                        <div class="card p-3 text-center service-card selected rounded-3" onclick="selectService('water_bottles', this)">
                            <i class="las la-tint display-5 text-primary mb-2"></i>
                            <h6 class="fw-bold mb-0">Water Bottles</h6>
                            <small class="text-muted">Fresh packaged water</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="card p-3 text-center service-card rounded-3" onclick="selectService('extra_towels', this)">
                            <i class="las la-bath display-5 text-info mb-2"></i>
                            <h6 class="fw-bold mb-0">Extra Towels</h6>
                            <small class="text-muted">Clean bath linen</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="card p-3 text-center service-card rounded-3" onclick="selectService('housekeeping', this)">
                            <i class="las la-broom display-5 text-warning mb-2"></i>
                            <h6 class="fw-bold mb-0">Room Cleaning</h6>
                            <small class="text-muted">Tidy up room</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="card p-3 text-center service-card rounded-3" onclick="selectService('maintenance', this)">
                            <i class="las la-tools display-5 text-danger mb-2"></i>
                            <h6 class="fw-bold mb-0">Maintenance</h6>
                            <small class="text-muted">AC / TV / Plumbing</small>
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold text-dark small">Special Instructions / Additional Notes</label>
                    <textarea name="notes" class="form-control" rows="2" placeholder="e.g. Please bring 2 extra pillows"></textarea>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-bold text-dark small">Your Mobile Number (Optional for SMS/WhatsApp update)</label>
                    <input type="tel" name="guest_phone" class="form-control" placeholder="10-digit mobile number">
                </div>

                <button type="submit" class="btn btn-primary btn-lg w-100 py-3 rounded-3 fw-bold shadow-sm d-flex align-items-center justify-content-center gap-2" id="submitBtn">
                    <i class="las la-paper-plane"></i>
                    <span>Submit Request to Front Desk</span>
                </button>
            </form>

            <div id="successMsg" class="alert alert-success text-center d-none mt-4 rounded-3">
                <i class="las la-check-circle display-4 text-success mb-2"></i>
                <h5 class="fw-bold">Request Sent Successfully!</h5>
                <p class="mb-0 text-muted small">Our staff has received your alert and is attending to Room {{ $room_number }}.</p>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        function selectService(type, el) {
            $('.service-card').removeClass('selected');
            $(el).addClass('selected');
            $('#selectedServiceType').val(type);
        }

        $('#guestServiceForm').on('submit', function(e) {
            e.preventDefault();
            $('#submitBtn').prop('disabled', true).text('Sending...');

            $.ajax({
                url: "{{ route('room_service.submit') }}",
                method: "POST",
                data: $(this).serialize(),
                success: function(res) {
                    $('#guestServiceForm').addClass('d-none');
                    $('#successMsg').removeClass('d-none');
                },
                error: function(err) {
                    alert('Error submitting request. Please call front desk.');
                    $('#submitBtn').prop('disabled', false).text('Submit Request to Front Desk');
                }
            });
        });
    </script>
</body>
</html>
