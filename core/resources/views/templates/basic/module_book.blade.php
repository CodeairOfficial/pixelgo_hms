@extends('theme::layouts.frontend')

@section('content')
@php
    // §20.4 L2: booking-request form for the non-room models. This writes
    // a real BookingRequest row (owner + module hotel + outlet + date +
    // contact in JSON); the owner confirms it in the panel. No payment
    // is taken here, and the page says so.
    $copy = [
        'restaurant' => ['cta' => 'Book a Table', 'party' => 'Party size', 'intro' => 'Pick a location, date and party size — the restaurant confirms your table.'],
        'bar' => ['cta' => 'Book a Table', 'party' => 'Party size', 'intro' => 'Pick a location, date and party size — the bar confirms your table.'],
        'banquet' => ['cta' => 'Send Enquiry', 'party' => 'Expected guests', 'intro' => 'Tell us the venue, date and guest count — the events team gets back to you with availability.'],
    ][$module->module] ?? ['cta' => 'Send Request', 'party' => 'Party size', 'intro' => 'Send a booking request — the team confirms it.'];
@endphp

<section class="pt-120 pb-120">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="section-header text-center mb-5">
                    <span class="badge bg-white text-primary mb-3 px-3 py-2 rounded-pill">{{ $module->label }}</span>
                    @if(!empty($businessName))
                        <p class="mb-1 text-muted fw-semibold">{{ $businessName }}</p>
                    @endif
                    <h2 class="section-title">{{ isset($bookingRequest) ? 'Request received' : $copy['cta'] }}</h2>
                    <p class="mt-3">{{ $copy['intro'] }}</p>
                    @if(!isset($bookingRequest))
                        <p class="text-muted small">No account needed. Just your name, phone and email.</p>
                    @endif
                </div>

                @if(isset($bookingRequest))
                    @php $info = json_decode($bookingRequest->contact_info ?? '{}', true) ?: []; @endphp
                    <div class="booking-widget p-5 border rounded shadow-sm bg-white text-center">
                        <p class="mb-2">Thank you, {{ $info['name'] ?? '' }}. Your request is with the {{ $module->label }} team.</p>
                        <p class="mb-1"><strong>Reference:</strong> #{{ $bookingRequest->id }}</p>
                        <p class="mb-1"><strong>Location:</strong> {{ $info['outlet_name'] ?? '' }}</p>
                        <p class="mb-1"><strong>Date:</strong> {{ $bookingRequest->check_in }} @if(!empty($info['time'])) at {{ $info['time'] }} @endif</p>
                        <p class="mb-4"><strong>{{ $copy['party'] }}:</strong> {{ $bookingRequest->total_adult }}</p>
                        <p class="text-muted small mb-4">The team will confirm by phone or email. No payment is taken now.</p>
                        <a href="{{ url('/' . $module->section_slug) }}" class="btn btn--primary rounded-pill px-4 me-2">Back to {{ $module->label }}</a>
                        <a href="{{ url('/') }}" class="btn btn-outline rounded-pill px-4">Home</a>
                    </div>
                @elseif(!isset($outlets) || !$outlets->count())
                    <div class="booking-widget p-5 border rounded shadow-sm bg-white text-center">
                        <p class="text-muted mb-4">No locations are bookable online right now. Please contact us directly and we will arrange it.</p>
                        <a href="{{ route('vendor.contact') }}" class="btn btn--primary rounded-pill px-4">Contact Us</a>
                    </div>
                @else
                    <div class="booking-widget p-5 border rounded shadow-sm bg-white">
                        <form action="{{ route('vendor.module.book.store', ['module' => $module->module]) }}" method="POST">
                            @csrf
                            <div class="row gy-3">
                                <div class="col-md-6">
                                    <label class="form-label">Location</label>
                                    <select name="outlet_id" class="form-control" required>
                                        @foreach($outlets as $outlet)
                                            <option value="{{ $outlet->id }}" {{ (string)($selectedOutlet ?? '') === (string)$outlet->id ? 'selected' : '' }}>{{ $outlet->name }}</option>
                                        @endforeach
                                    </select>
                                    @error('outlet_id')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">{{ $copy['party'] }}</label>
                                    <input type="number" name="party_size" class="form-control" min="1" max="200" value="{{ old('party_size', 2) }}" required>
                                    @error('party_size')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Date</label>
                                    <input type="date" name="date" class="form-control" required min="{{ date('Y-m-d') }}" value="{{ old('date') }}">
                                    @error('date')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Time</label>
                                    <input type="time" name="time" class="form-control" required value="{{ old('time') }}">
                                    @error('time')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Your name</label>
                                    <input type="text" name="name" class="form-control" required maxlength="255" value="{{ old('name') }}">
                                    @error('name')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Phone</label>
                                    <input type="tel" name="phone" class="form-control" required maxlength="20" value="{{ old('phone') }}">
                                    @error('phone')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-12">
                                    <label class="form-label">Email</label>
                                    <input type="email" name="email" class="form-control" required maxlength="255" value="{{ old('email') }}">
                                    @error('email')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-12">
                                    <label class="form-label">Notes (optional)</label>
                                    <textarea name="notes" class="form-control" rows="3" maxlength="1000">{{ old('notes') }}</textarea>
                                </div>
                                <div class="col-12">
                                    <button type="submit" class="btn btn--base w-100 mt-3">{{ $copy['cta'] }}</button>
                                    <p class="text-muted small text-center mt-3 mb-0">No payment is taken now. The {{ $module->label }} team confirms your request by phone or email.</p>
                                </div>
                            </div>
                        </form>
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>
@endsection
