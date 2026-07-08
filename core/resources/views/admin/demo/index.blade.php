@extends('admin.layouts.app')

@section('panel')
<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between">
                <h5 class="card-title">@lang('Demo Data Management')</h5>
                <span class="badge bg--{{ $demoExists ? 'success' : 'dark' }}">
                    @if($demoExists)
                        <i class="las la-check-circle"></i> @lang('Demo Data Present')
                    @else
                        @lang('No Demo Data')
                    @endif
                </span>
            </div>
            <div class="card-body">
                <div class="alert alert-info">
                    <i class="las la-info-circle"></i>
                    @lang('Creates 1 demo vendor with 5 business models (Hotel, Restaurant, Bar, Banquet, Resort), 10 outlets, rooms, full restaurant & bar menus, bookings, events, resort packages, staff, and website.')
                </div>

                <div class="row gy-4">
                    <div class="col-md-6">
                        <div class="card border-primary">
                            <div class="card-body text-center p-4">
                                <i class="las la-play-circle fa-3x text--primary mb-3"></i>
                                <h5>@lang('Import Demo Data')</h5>
                                <p class="text-muted small">@lang('Seeds realistic Indian hospitality data for testing and client demos.')</p>
                                <code class="d-block mb-3">demo@grandindian.com / password</code>
                                <button class="btn btn--primary w-100 demoActionBtn" data-action="seed">
                                    <i class="las la-play-circle"></i> @lang('Import Demo Data')
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card border-danger">
                            <div class="card-body text-center p-4">
                                <i class="las la-trash-alt fa-3x text--danger mb-3"></i>
                                <h5>@lang('Delete Demo Data')</h5>
                                <p class="text-muted small">@lang('Removes all demo data including bookings, rooms, menus, and test accounts. Production data is NOT affected.')</p>
                                <div class="mb-3">&nbsp;</div>
                                <button class="btn btn--danger w-100 demoActionBtn" data-action="clean">
                                    <i class="las la-trash-alt"></i> @lang('Delete All Demo Data')
                                </button>
                            </div>
                        </div>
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
$('.demoActionBtn').on('click', function() {
    const action = $(this).data('action');
    const $btn = $(this);
    const $result = $('#demoResult');
    const confirmMsg = action === 'clean'
        ? 'Are you sure? This will delete ALL demo data including bookings, rooms, menus, etc.'
        : 'This will seed demo data. Continue?';

    if (!confirm(confirmMsg)) return;

    $btn.prop('disabled', true).html('<i class="las la-spinner la-spin"></i> ' + (action === 'clean' ? 'Cleaning...' : 'Seeding...'));
    $result.html('');

    $.post('{{ route('admin.demo.data.handle') }}', {
        _token: '{{ csrf_token() }}',
        action: action
    }, function(res) {
        $result.html('<div class="alert alert-success"><i class="las la-check-circle"></i> ' + res.message + '</div>');
        setTimeout(() => location.reload(), 2000);
    }).fail(function(xhr) {
        $result.html('<div class="alert alert-danger"><i class="las la-times-circle"></i> ' + (xhr.responseJSON?.message || 'Failed') + '</div>');
        $btn.prop('disabled', false).html(action === 'clean' ? '<i class="las la-trash-alt"></i> Delete All Demo Data' : '<i class="las la-play-circle"></i> Import Demo Data');
    });
});
</script>
@endpush
