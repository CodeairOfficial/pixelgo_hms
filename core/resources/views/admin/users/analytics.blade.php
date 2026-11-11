@extends('admin.layouts.app')
@section('panel')
    <div class="row"><div class="col-xl-12"><div class="card"><div class="card-body"><h5 class="card-title">@lang('Analytics for') {{ $user->username }}</h5><p>@lang('Account created at'): {{ showDateTime($user->created_at) }}</p><p>@lang('Balance'): {{ showAmount($user->balance) }}</p></div></div></div></div>
@endsection