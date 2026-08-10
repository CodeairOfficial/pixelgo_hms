@extends('owner.layouts.app')
@section('panel')
<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-body">
                <form action="{{ route('owner.features.events.packages.store') }}" method="POST">
                    @csrf
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label>Venue</label>
                            <select class="form-control" name="venue_id" required>
                                <option value="" selected disabled>Select Venue</option>
                                @foreach($venues as $venue)
                                    <option value="{{ $venue->id }}">{{ $venue->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Package Name</label>
                            <input type="text" class="form-control" name="name" value="{{ old('name') }}" required>
                        </div>
                        <div class="col-md-4 form-group">
                            <label>Price</label>
                            <input type="number" step="0.01" class="form-control" name="price" value="{{ old('price') }}" required>
                        </div>
                        <div class="col-md-4 form-group">
                            <label>Duration (Hours)</label>
                            <input type="number" class="form-control" name="duration_hours" value="{{ old('duration_hours') }}">
                        </div>
                        <div class="col-md-4 form-group d-flex align-items-center mt-4">
                            <div class="form-check mr-3">
                                <input class="form-check-input" type="checkbox" name="includes_catering" id="catering">
                                <label class="form-check-label" for="catering">Includes Catering</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="includes_decoration" id="decor">
                                <label class="form-check-label" for="decor">Includes Decoration</label>
                            </div>
                        </div>
                        <div class="col-md-12 form-group">
                            <label>Description</label>
                            <textarea name="description" class="form-control" rows="3">{{ old('description') }}</textarea>
                        </div>
                        <div class="col-md-12 form-group">
                            <label>Status</label>
                            <input type="checkbox" data-width="100%" data-onstyle="-success" data-offstyle="-danger"
                                data-toggle="toggle" data-on="Active" data-off="Inactive" name="status" checked>
                        </div>
                    </div>
                    <button type="submit" class="btn btn--primary w-100 h-45">Submit</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('breadcrumb-plugins')
    <a href="{{ route('owner.features.events.packages.index') }}" class="btn btn-sm btn-outline--dark">
        <i class="las la-undo"></i>Back
    </a>
@endpush