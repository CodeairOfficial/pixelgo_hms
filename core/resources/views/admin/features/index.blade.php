@extends('admin.layouts.app')
@section('panel')
<div class="row">
    <div class="col-lg-12">
        <div class="card b-radius--10 ">
            <div class="card-body">
                <form action="{{ route('admin.features.save') }}" method="POST">
                    @csrf
                    <div class="table-responsive">
                        <table class="table table--light style--two">
                            <thead>
                                <tr>
                                    <th>@lang('Name')</th>
                                    <th>@lang('Code')</th>
                                    <th>@lang('Price')</th>
                                    <th>@lang('Unit')</th>
                                    <th>@lang('Enabled')</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($features as $feature)
                                <tr>
                                    <td>
                                        <input type="text" class="form-control" name="features[{{ $feature->id }}][name]" value="{{ $feature->name }}">
                                    </td>
                                    <td>{{ $feature->code }}</td>
                                    <td>
                                        <div class="input-group">
                                            <span class="input-group-text">{{ gs()->cur_sym }}</span>
                                            <input type="number" step="any" class="form-control" name="features[{{ $feature->id }}][price_amount]" value="{{ getAmount($feature->price_amount) }}">
                                        </div>
                                    </td>
                                    <td>
                                        <input type="text" class="form-control" name="features[{{ $feature->id }}][unit_label]" value="{{ $feature->unit_label }}">
                                    </td>
                                    <td>
                                        <input type="checkbox" name="features[{{ $feature->id }}][enabled]" @if($feature->enabled) checked @endif>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="d-flex justify-content-between mt-3">
                        <a href="{{ route('admin.features.history') }}" class="btn btn--secondary">@lang('View Purchase History')</a>
                        <button type="submit" class="btn btn--primary">@lang('Save')</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
