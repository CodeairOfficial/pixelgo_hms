@extends('owner.layouts.app')
@section('panel')
<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-body">
                <form action="{{ route('owner.features.events.bookings.store') }}" method="POST">
                    @csrf
                    <h5 class="mb-3">Event Details</h5>
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label>Event Name</label>
                            <input type="text" class="form-control" name="event_name" value="{{ old('event_name') }}" required>
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Estimated Guests</label>
                            <input type="number" class="form-control" name="guest_count" value="{{ old('guest_count') }}" required>
                        </div>
                        <div class="col-md-4 form-group">
                            <label>Event Date</label>
                            <input type="date" class="form-control" name="event_date" value="{{ old('event_date') }}" required>
                        </div>
                        <div class="col-md-4 form-group">
                            <label>Start Time</label>
                            <input type="time" class="form-control" name="start_time" value="{{ old('start_time') }}" required>
                        </div>
                        <div class="col-md-4 form-group">
                            <label>End Time</label>
                            <input type="time" class="form-control" name="end_time" value="{{ old('end_time') }}" required>
                        </div>
                    </div>

                    <h5 class="mb-3 mt-4">Venue & Package</h5>
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label>Select Venue</label>
                            <select class="form-control" name="venue_id" required>
                                <option value="" selected disabled>Select Venue</option>
                                @foreach($venues as $venue)
                                    <option value="{{ $venue->id }}">{{ $venue->name }} ({{ $venue->capacity }} Guests)</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Select Package (Optional)</label>
                            <select class="form-control" name="package_id">
                                <option value="">No Package (Custom)</option>
                                @foreach($packages as $package)
                                    <option value="{{ $package->id }}">{{ $package->name }} - {{ getAmount($package->price) }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <h5 class="mb-3 mt-4">Guest Details</h5>
                    <div class="row">
                        <div class="col-md-4 form-group">
                            <label>Guest Name</label>
                            <input type="text" class="form-control" name="guest_name" value="{{ old('guest_name') }}" required>
                        </div>
                        <div class="col-md-4 form-group">
                            <label>Guest Phone</label>
                            <input type="text" class="form-control" name="guest_phone" value="{{ old('guest_phone') }}" required>
                        </div>
                        <div class="col-md-4 form-group">
                            <label>Guest Email</label>
                            <input type="email" class="form-control" name="guest_email" value="{{ old('guest_email') }}">
                        </div>
                        <div class="col-md-6 form-group">
                            <label>GSTIN (Optional)</label>
                            <input type="text" class="form-control" name="customer_gstin" value="{{ old('customer_gstin') }}" placeholder="e.g. 22AAAAA0000A1Z5" maxlength="15">
                        </div>
                        <div class="col-md-6 form-group">
                            <label>State / Union Territory</label>
                            <select class="form-control" name="place_of_supply">
                                <option value="">Select State</option>
                                @foreach(\App\Lib\TaxHelper::getStateList() as $code => $state)
                                    <option value="{{ $code }}">{{ $state }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <h5 class="mb-3 mt-4">Pricing & Billing</h5>
                    <div class="row">
                        <div class="col-md-3 form-group">
                            <label>Hall/Venue Price</label>
                            <input type="number" step="0.01" class="form-control" name="hall_price" value="{{ old('hall_price', 0) }}" required>
                        </div>
                        <div class="col-md-3 form-group">
                            <label>Catering Price</label>
                            <input type="number" step="0.01" class="form-control" name="catering_price" value="{{ old('catering_price', 0) }}">
                        </div>
                        <div class="col-md-3 form-group">
                            <label>Decoration Price</label>
                            <input type="number" step="0.01" class="form-control" name="decoration_price" value="{{ old('decoration_price', 0) }}">
                        </div>
                        <div class="col-md-3 form-group">
                            <label>Discount Amount</label>
                            <input type="number" step="0.01" class="form-control" name="discount" value="{{ old('discount', 0) }}">
                        </div>
                    </div>
                    
                    <button type="submit" class="btn btn--primary w-100 h-45 mt-3">Create Booking (BEO)</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('breadcrumb-plugins')
    <a href="{{ route('owner.features.events.bookings.index') }}" class="btn btn-sm btn-outline--dark">
        <i class="las la-undo"></i>Back
    </a>
@endpush