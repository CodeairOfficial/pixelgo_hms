@extends('owner.layouts.app')

@section('panel')
<details class="advanced-settings border rounded p-3">
    <summary>@lang('Advanced settings: suggestion models')</summary>
    <p class="text-muted mt-2">@lang('These are the automatic suggestion models. Most hotels never need to open this.')</p>
<div class="row">
    <div class="col-lg-12">
        <div class="card b-radius--10">
            <div class="card-body p-0">
                <div class="table-responsive--sm table-responsive">
                    <table class="table table--light style--two">
                        <thead>
                            <tr>
                                <th>@lang('Name')</th>
                                <th>@lang('Type')</th>
                                <th>@lang('Target Entity')</th>
                                <th>@lang('Accuracy Score')</th>
                                <th>@lang('Training Samples')</th>
                                <th>@lang('Status')</th>
                                <th>@lang('Created At')</th>
                                <th>@lang('Action')</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($models as $model)
                                <tr>
                                    <td data-label="@lang('Name')">
                                        <strong>{{ __($model->name) }}</strong>
                                    </td>
                                    <td data-label="@lang('Type')">
                                        <span class="badge badge--primary">{{ __($model->type) }}</span>
                                    </td>
                                    <td data-label="@lang('Target Entity')">
                                        <span class="badge badge--success">{{ __($model->target_entity) }}</span>
                                    </td>
                                    <td data-label="@lang('Accuracy Score')">
                                        <div class="progress" style="height: 20px;">
                                            <div class="progress-bar bg-{{ $model->accuracy_score >= 0.7 ? 'success' : ($model->accuracy_score >= 0.4 ? 'warning' : 'danger') }}" 
                                                 role="progressbar" 
                                                 style="width: {{ $model->accuracy_score * 100 }}%;" 
                                                 aria-valuenow="{{ $model->accuracy_score * 100 }}" 
                                                 aria-valuemin="0" 
                                                 aria-valuemax="100">
                                                {{ number_format($model->accuracy_score * 100, 1) }}%
                                            </div>
                                        </div>
                                    </td>
                                    <td data-label="@lang('Training Samples')">
                                        <span class="badge badge--info">{{ $model->training_samples }}</span>
                                    </td>
                                    <td data-label="@lang('Status')">
                                        @if($model->is_active)
                                            <span class="badge badge--success">@lang('Active')</span>
                                        @else
                                            <span class="badge badge--danger">@lang('Inactive')</span>
                                        @endif
                                    </td>
                                    <td data-label="@lang('Created At')">
                                        {{ showDateTime($model->created_at) }}
                                    </td>
                                    <td data-label="@lang('Action')">
                                        <div class="button--group">
                                            <a href="{{ route('owner.recommendations.models.edit', $model->id) }}" 
                                               class="btn btn-sm btn-outline--primary">
                                                <i class="las la-edit"></i> @lang('Edit')
                                            </a>
                                            <button type="button" 
                                                    class="btn btn-sm btn-outline--{{ $model->is_active ? 'danger' : 'success' }} toggle-status"
                                                    data-id="{{ $model->id }}"
                                                    data-status="{{ $model->is_active ? 0 : 1 }}">
                                                <i class="las la-{{ $model->is_active ? 'ban' : 'check-circle' }}"></i> 
                                                {{ $model->is_active ? __('Deactivate') : __('Activate') }}
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td class="text-muted text-center" colspan="100%">{{ __($emptyMessage) }}</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            @if($models->hasPages())
                <div class="card-footer py-4">
                    {{ paginateLinks($models) }}
                </div>
            @endif
        </div>
    </div>
</div>
</details>

<!-- Create Modal -->
<div class="modal fade" id="createModelModal" tabindex="-1" role="dialog" aria-labelledby="createModelModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="createModelModalLabel">@lang('Create Recommendation Model')</h5>
                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                    <i class="las la-times"></i>
                </button>
            </div>
            <form action="{{ route('owner.recommendations.models.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>@lang('Model Name')</label>
                                <input type="text" class="form-control" name="name" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>@lang('Type')</label>
                                <select class="form-control" name="type" required>
                                    <option value="collaborative_filtering">@lang('Collaborative Filtering')</option>
                                    <option value="content_based">@lang('Content Based')</option>
                                    <option value="hybrid">@lang('Hybrid')</option>
                                    <option value="rule_based">@lang('Rule Based')</option>
                                    <option value="popularity">@lang('Popularity')</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>@lang('Target Entity')</label>
                                <select class="form-control" name="target_entity" required>
                                    <option value="room">@lang('Room')</option>
                                    <option value="service">@lang('Service')</option>
                                    <option value="package">@lang('Package')</option>
                                    <option value="activity">@lang('Activity')</option>
                                    <option value="dining">@lang('Dining')</option>
                                    <option value="general">@lang('General')</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>@lang('Status')</label>
                                <select class="form-control" name="is_active">
                                    <option value="1">@lang('Active')</option>
                                    <option value="0">@lang('Inactive')</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-group">
                                <label>@lang('Configuration (JSON)')</label>
                                <textarea class="form-control" name="configuration" rows="3" placeholder='{"key": "value"}'></textarea>
                                <small class="form-text text-muted">@lang('Optional configuration for the recommendation model')</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn--dark" data-bs-dismiss="modal">@lang('Close')</button>
                    <button type="submit" class="btn btn--primary">@lang('Create')</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('breadcrumb-plugins')
    <button class="btn btn-sm btn-outline--primary" data-bs-toggle="modal" data-bs-target="#createModelModal">
        <i class="las la-plus"></i> @lang('Add New Model')
    </button>
@endpush

@push('script')
<script>
    $('.toggle-status').on('click', function() {
        let modelId = $(this).data('id');
        let status = $(this).data('status');
        let button = $(this);
        
        $.ajax({
            url: '{{ route("owner.recommendations.models.update", "") }}/' + modelId,
            type: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                is_active: status
            },
            success: function(response) {
                if (response.success) {
                    notify('success', response.message);
                    setTimeout(() => {
                        window.location.reload();
                    }, 1000);
                } else {
                    notify('error', response.message || 'Something went wrong');
                }
            },
            error: function(xhr) {
                notify('error', xhr.responseJSON?.message || 'Something went wrong');
            }
        });
    });
</script>
@endpush