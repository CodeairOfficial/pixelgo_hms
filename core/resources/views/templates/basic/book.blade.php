@extends($activeTemplate . 'layouts.frontend')

@section('content')
<section class="pt-120 pb-120">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="section-header text-center mb-5">
                    <h2 class="section-title">@lang('Book Your Stay')</h2>
                    <p class="mt-3">@lang('Find the perfect room for your needs.')</p>
                </div>
                
                <div class="booking-widget p-5 border rounded shadow-sm bg-white">
                <!-- Group 10: the old action named a route
                     (guest.booking.search) that never existed, so this page
                     500d. The search submits to the rooms list, whose
                     controller already filters on ?adults= (and ?children=);
                     checkin/checkout ride along as query params for the
                     booking flow. -->
                    <form action="{{ route('vendor.rooms') }}" method="GET">
                        <div class="row gy-3">
                            <div class="col-md-6">
                                <label class="form-label">@lang('Check-In Date')</label>
                                <input type="date" name="checkin" class="form-control" required min="{{ date('Y-m-d') }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">@lang('Check-Out Date')</label>
                                <input type="date" name="checkout" class="form-control" required min="{{ date('Y-m-d', strtotime('+1 day')) }}">
                            </div>
                            <div class="col-md-12">
                                <label class="form-label">@lang('Guests')</label>
                                <input type="number" name="adults" class="form-control" min="1" value="1" required>
                            </div>
                            @if(isset($outlets) && $outlets->count() > 1)
                            <div class="col-md-12">
                                <label class="form-label">@lang('Location')</label>
                                <select name="outlet" class="form-control">
                                    <option value="">@lang('All locations')</option>
                                    @foreach($outlets as $outlet)
                                        <option value="{{ $outlet->id }}" {{ (string)($selectedOutlet ?? '') === (string)$outlet->id ? 'selected' : '' }}>{{ $outlet->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            @elseif(isset($outlets) && $outlets->count() === 1)
                                <input type="hidden" name="outlet" value="{{ $outlets->first()->id }}">
                            @endif
                            <div class="col-12">
                                <button type="submit" class="btn btn--base w-100 mt-3">@lang('Search Rooms')</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
