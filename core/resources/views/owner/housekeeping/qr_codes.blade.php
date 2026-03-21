@extends('owner.layouts.app')
@section('panel')
<div class="row">
    <div class="col-lg-12">
        <div class="card b-radius--10 ">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h6 class="card-title">@lang('Room QR Codes')</h6>
                <button onclick="printDiv('qr-print-area')" class="btn btn-sm btn--primary">
                    <i class="la la-print"></i> @lang('Print')
                </button>
            </div>
            <div class="card-body" id="qr-print-area">
                <div class="row">
                    @forelse($rooms as $room)
                    <div class="col-md-3 col-sm-6 mb-4 text-center">
                        <div class="card shadow-sm border p-3">
                            <img src="https://api.qrserver.com/v1/create-qr-code/?size=150x150&data={{ route('owner.housekeeping.qr.scan.action', $room->id) }}" alt="Room {{ $room->room_number }}" class="img-fluid mb-2">
                            <h5>@lang('Room'): {{ $room->room_number }}</h5>
                            <p class="text-muted">{{ $room->roomType->name ?? '' }}</p>
                        </div>
                    </div>
                    @empty
                    <div class="col-12 text-center">
                        <p>@lang('No rooms found')</p>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('script')
<script>
    function printDiv(divName) {
        var printContents = document.getElementById(divName).innerHTML;
        var originalContents = document.body.innerHTML;

        document.body.innerHTML = printContents;

        window.print();

        document.body.innerHTML = originalContents;
    }
</script>
@endpush
