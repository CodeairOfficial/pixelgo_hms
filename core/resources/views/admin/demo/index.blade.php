@extends('admin.layouts.app')

@section('panel')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title"><i class="las la-database"></i> @lang('Demo Data Management')</h5>
                <small class="text-muted">@lang('Quickly seed or clean realistic Indian hospitality data for testing & demos')</small>
            </div>
            <div class="card-body">
                @if($demoExists)
                <div class="alert alert-success d-flex align-items-center">
                    <i class="las la-check-circle fa-2x me-2"></i>
                    <div>
                        <strong>@lang('Demo data is present')</strong><br>
                        <small>@lang('Login') <code>demo@grandindian.com</code> / <code>password</code></small>
                    </div>
                </div>
                @else
                <div class="alert alert-dark d-flex align-items-center">
                    <i class="las la-info-circle fa-2x me-2"></i>
                    <div>
                        <strong>@lang('No demo data found')</strong><br>
                        <small>@lang('Click Import to seed sample data for all 5 business models')</small>
                    </div>
                </div>
                @endif

                <div class="row g-3 mt-2">
                    <div class="col-sm-6">
                        <button class="btn btn--primary btn-lg w-100 py-3 demoBtn" data-action="seed">
                            <i class="las la-play-circle fa-lg"></i><br>
                            <strong>@lang('Import Demo Data')</strong><br>
                            <small>@lang('Hotels · Restaurant · Bar · Banquet · Resort')</small>
                        </button>
                    </div>
                    <div class="col-sm-6">
                        <button class="btn btn--danger btn-lg w-100 py-3 demoBtn" data-action="clean" @if(!$demoExists) disabled @endif>
                            <i class="las la-trash-alt fa-lg"></i><br>
                            <strong>@lang('Delete All Demo Data')</strong><br>
                            <small>@lang('Rooms, bookings, menus, staff, website')</small>
                        </button>
                    </div>
                </div>

                <div id="demoResult" class="mt-3"></div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('script')
<script>
$('.demoBtn').on('click', function() {
    const action = $(this).data('action');
    const $btn = $(this);
    const $result = $('#demoResult');

    if (action === 'clean' && !confirm('Delete ALL demo data? This cannot be undone.')) return;
    if (action === 'seed' && !confirm('This will replace any existing demo data. Continue?')) return;

    $btn.prop('disabled', true);
    $result.html('<div class="alert alert-info"><i class="las la-spinner la-spin"></i> ' + (action === 'clean' ? 'Cleaning...' : 'Seeding data, please wait...') + '</div>');

    $.ajax({
        url: '{{ route('admin.demo.data.handle') }}',
        method: 'POST',
        data: { _token: '{{ csrf_token() }}', action: action },
        dataType: 'json',
        timeout: 30000,
        success: function(res) {
            if (res.success) {
                $result.html('<div class="alert alert-success"><i class="las la-check-circle"></i> ' + res.message + '</div>');
                setTimeout(function() { location.reload(); }, 1500);
            } else {
                $result.html('<div class="alert alert-danger">' + res.message + '</div>');
                $btn.prop('disabled', false);
            }
        },
        error: function(xhr) {
            var msg = 'Request failed';
            try { msg = JSON.parse(xhr.responseText).message; } catch(e) {}
            $result.html('<div class="alert alert-danger"><i class="las la-times-circle"></i> ' + msg + '</div>');
            $btn.prop('disabled', false);
        }
    });
});
</script>
@endpush
