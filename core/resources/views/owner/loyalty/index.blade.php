@extends('owner.layouts.app')

@section('panel')
<div class="row">
    <div class="col-lg-12">
        <div class="card b-radius--10">
            <div class="card-body p-0">
                <div class="table-responsive--sm">
                    <table class="table table--light style--two">
                        <thead>
                            <tr>
                                <th>@lang('Reward')</th>
                                <th>@lang('Description')</th>
                                <th>@lang('Points Required')</th>
                                <th>@lang('Status')</th>
                                <th>@lang('Action')</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($rewards as $reward)
                            <tr>
                                <td>
                                    <span class="fw-bold">{{ $reward->name }}</span><br>
                                    <small class="text-muted">ID: {{ $reward->id }}</small>
                                </td>
                                <td>{{ \Illuminate\Support\Str::limit($reward->description, 80) }}</td>
                                <td><span class="badge bg--primary">{{ $reward->points_required }} pts</span></td>
                                <td>
                                    @if($reward->is_active)
                                    <span class="badge badge--success">@lang('Active')</span>
                                    @else
                                    <span class="badge badge--danger">@lang('Inactive')</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="button--group">
                                        <button type="button"
                                                class="btn btn-sm btn-outline--primary edit-reward"
                                                data-id="{{ $reward->id }}"
                                                data-name="{{ $reward->name }}"
                                                data-description="{{ $reward->description }}"
                                                data-points="{{ $reward->points_required }}"
                                                data-active="{{ $reward->is_active ? 1 : 0 }}"
                                                data-bs-toggle="modal"
                                                data-bs-target="#rewardEditModal">
                                            <i class="las la-pen"></i> @lang('Edit')
                                        </button>
                                        <form action="{{ route('owner.loyalty.toggle', $reward->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-outline--info">
                                                <i class="las la-power-off"></i>
                                                @if($reward->is_active) @lang('Deactivate') @else @lang('Activate') @endif
                                            </button>
                                        </form>
                                        <button type="button" class="btn btn-sm btn-outline--danger confirmBtn"
                                                data-action="{{ route('owner.loyalty.delete', $reward->id) }}"
                                                data-question="@lang('Delete this reward?')">
                                            <i class="las la-trash"></i> @lang('Delete')
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr><td class="text-muted text-center" colspan="100%">{{ __($emptyMessage) }}</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            @if($rewards->hasPages())
            <div class="card-footer py-4">{{ paginateLinks($rewards) }}</div>
            @endif
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-lg-12">
        <div class="card b-radius--10">
            <div class="card-header"><h5 class="card-title">@lang('Add New Reward')</h5></div>
            <div class="card-body">
                <form action="{{ route('owner.loyalty.store') }}" method="POST">
                    @csrf
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label>@lang('Name') *</label>
                            <input type="text" class="form-control" name="name" value="{{ old('name') }}" required>
                        </div>
                        <div class="col-md-6 form-group">
                            <label>@lang('Points Required') *</label>
                            <input type="number" min="1" class="form-control" name="points_required" value="{{ old('points_required') }}" required>
                        </div>
                        <div class="col-md-12 form-group">
                            <label>@lang('Description')</label>
                            <textarea class="form-control" name="description" rows="3">{{ old('description') }}</textarea>
                        </div>
                        <div class="col-md-6 form-group">
                            <label class="form-check-label">
                                <input type="checkbox" class="form-check-input" name="is_active" value="1" checked>
                                @lang('Active')
                            </label>
                        </div>
                    </div>
                    <div class="form-group text-end">
                        <button type="submit" class="btn btn--primary h-45">@lang('Create Reward')</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="rewardEditModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="rewardEditForm" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">@lang('Edit Reward')</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label>@lang('Name') *</label>
                        <input type="text" id="edit_name" class="form-control" name="name" required>
                    </div>
                    <div class="form-group">
                        <label>@lang('Description')</label>
                        <textarea id="edit_description" class="form-control" name="description" rows="3"></textarea>
                    </div>
                    <div class="form-group">
                        <label>@lang('Points Required') *</label>
                        <input type="number" min="1" id="edit_points" class="form-control" name="points_required" required>
                    </div>
                    <div class="form-group">
                        <label class="form-check-label">
                            <input type="checkbox" id="edit_active" class="form-check-input" name="is_active" value="1">
                            @lang('Active')
                        </label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">@lang('Close')</button>
                    <button type="submit" class="btn btn--primary">@lang('Save')</button>
                </div>
            </form>
        </div>
    </div>
</div>

<x-confirmation-modal />
@endsection

@push('breadcrumb-plugins')
<a href="{{ route('owner.loyalty.redemptions') }}" class="btn btn-sm btn-outline--primary">
    <i class="las la-inbox"></i> @lang('Redemption Inbox')
</a>
@endpush

@push('script')
<script>
    (function () {
        const modal = document.getElementById('rewardEditModal');
        const form = document.getElementById('rewardEditForm');
        document.querySelectorAll('.edit-reward').forEach(btn => {
            btn.addEventListener('click', () => {
                const id = btn.dataset.id;
                form.action = `{{ url('owner/loyalty/rewards') }}/${id}/update`;
                document.getElementById('edit_name').value = btn.dataset.name || '';
                document.getElementById('edit_description').value = btn.dataset.description || '';
                document.getElementById('edit_points').value = btn.dataset.points || '';
                document.getElementById('edit_active').checked = btn.dataset.active === '1';
            });
        });
    })();
</script>
@endpush
