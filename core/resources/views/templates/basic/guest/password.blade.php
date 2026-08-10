@extends($activeTemplate . 'guest.layouts.master')
@section('panel')
    <div class="row">
        <div class="col-lg-12">
            <div class="card b-radius--10">
                <div class="card-body">
                    <form action="{{ route('guest.password.update') }}" method="POST">
                        @csrf
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label class="form-label">@lang('Current Password')</label>
                                <input type="password" name="current_password" class="form-control" required>
                            </div>
                            <div class="col-md-12 mb-3">
                                <label class="form-label">@lang('New Password')</label>
                                <input type="password" name="password" class="form-control" required>
                            </div>
                            <div class="col-md-12 mb-3">
                                <label class="form-label">@lang('Confirm Password')</label>
                                <input type="password" name="password_confirmation" class="form-control" required>
                            </div>
                        </div>
                        <div class="form-group text-end">
                            <button type="submit" class="btn btn--primary btn-lg">@lang('Change Password')</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
