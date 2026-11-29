@extends('admin.layouts.app')
@section('panel')
    <div class="row mb-none-30 g-4">
        <div class="col-xl-3 col-lg-5 col-md-5 mb-30">
            <div class="card b-radius--10 overflow-hidden box--shadow1">
                <div class="card-body p-0">
                    <div class="p-3 bg--white">
                        <div class="">
                            <img src="{{ asset('assets/images/default.png') }}" alt="@lang('Profile Image')" class="b-radius--10 w-100">
                        </div>
                        <div class="mt-15">
                            <h4 class="">{{$reseller->fullname}}</h4>
                            <span class="text--small">@lang('Joined At') <strong>{{showDateTime($reseller->created_at,'d M, Y h:i A')}}</strong></span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card b-radius--10 mt-30 box--shadow1">
                <div class="card-body">
                    <h5 class="mb-20 text-muted">@lang('Reseller Information')</h5>
                    <ul class="list-group">
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            @lang('Username')
                            <span class="fw-bold">{{$reseller->username}}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            @lang('Status')
                            @if($reseller->status == 1)
                                <span class="badge badge-pill bg--success">@lang('Active')</span>
                            @else
                                <span class="badge badge-pill bg--danger">@lang('Banned')</span>
                            @endif
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            @lang('Balance')
                            <span class="fw-bold">{{showAmount($reseller->balance)}} {{gs('cur_text')}}</span>
                        </li>
                    </ul>
                </div>
            </div>
            
            <div class="card b-radius--10 mt-30 box--shadow1">
                <div class="card-body">
                    <h5 class="mb-20 text-muted">@lang('Reseller Action')</h5>
                    <div class="row gy-3">
                        <div class="col-6">
                            <button type="button" class="btn btn--success btn--shadow w-100 btn-sm bal-btn" data-bs-toggle="modal" data-bs-target="#addSubModal" data-act="add">
                                <i class="las la-plus-circle"></i> @lang('Balance')
                            </button>
                        </div>
                        <div class="col-6">
                            <button type="button" class="btn btn--danger btn--shadow w-100 btn-sm bal-btn" data-bs-toggle="modal" data-bs-target="#addSubModal" data-act="sub">
                                <i class="las la-minus-circle"></i> @lang('Balance')
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-9 col-lg-7 col-md-7 mb-30">
            <div class="row gy-4 mb-30">
                <div class="col-lg-4 col-sm-6">
                    <div class="widget-two box--shadow2 b-radius--5 bg--white">
                        <i class="lar la-chart-bar overlay-icon text--primary"></i>
                        <div class="widget-two__icon b-radius--5 bg--primary">
                            <i class="las la-users"></i>
                        </div>
                        <div class="widget-two__content">
                            <h3 class="text-white">{{$totalReferrals}}</h3>
                            <p class="text-white">@lang('Total Referrals')</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-sm-6">
                    <div class="widget-two box--shadow2 b-radius--5 bg--white">
                        <i class="las la-wallet overlay-icon text--success"></i>
                        <div class="widget-two__icon b-radius--5 bg--success">
                            <i class="las la-money-bill-wave"></i>
                        </div>
                        <div class="widget-two__content">
                            <h3 class="text-white">{{gs('cur_symbol')}}{{showAmount($totalCommission)}}</h3>
                            <p class="text-white">@lang('Total Commission')</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-sm-6">
                    <div class="widget-two box--shadow2 b-radius--5 bg--white">
                        <i class="las la-hand-holding-usd overlay-icon text--danger"></i>
                        <div class="widget-two__icon b-radius--5 bg--danger">
                            <i class="las la-university"></i>
                        </div>
                        <div class="widget-two__content">
                            <h3 class="text-white">{{gs('cur_symbol')}}{{showAmount($totalWithdrawals)}}</h3>
                            <p class="text-white">@lang('Total Withdrawn')</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card b-radius--10 box--shadow1">
                <div class="card-body">
                    <h5 class="card-title mb-4 border-bottom pb-2">@lang('Information of') {{$reseller->fullname}}</h5>

                    <form action="{{route('admin.resellers.update', $reseller->id)}}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>@lang('First Name')</label>
                                    <input class="form-control" type="text" name="firstname" value="{{$reseller->firstname}}" required>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>@lang('Last Name')</label>
                                    <input class="form-control" type="text" name="lastname" value="{{$reseller->lastname}}" required>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>@lang('Email') </label>
                                    <input class="form-control" type="email" name="email" value="{{$reseller->email}}" required>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>@lang('Mobile Number') </label>
                                    <div class="input-group">
                                        <span class="input-group-text mobile-code">+91</span>
                                        <input class="form-control" type="text" name="mobile" value="{{$reseller->mobile}}" required>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>@lang('Referral Code') </label>
                                    <input class="form-control" type="text" value="{{$reseller->referral_code}}" disabled>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>@lang('Status')</label>
                                    <select name="status" class="form-control">
                                        <option value="1" @selected($reseller->status == 1)>@lang('Active')</option>
                                        <option value="0" @selected($reseller->status == 0)>@lang('Banned')</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row mt-4">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <button type="submit" class="btn btn--primary w-100 h-45">@lang('Submit')
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- Add Sub Balance MODAL --}}
    <div id="addSubModal" class="modal fade" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><span class="type"></span> @lang('Balance')</h5>
                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                        <i class="las la-times"></i>
                    </button>
                </div>
                <form action="{{route('admin.resellers.add.sub.balance', $reseller->id)}}" method="POST">
                    @csrf
                    <input type="hidden" name="act">
                    <div class="modal-body">
                        <div class="form-group">
                            <label>@lang('Amount')</label>
                            <div class="input-group">
                                <input type="number" step="any" name="amount" class="form-control" placeholder="@lang('Please provide positive amount')" required>
                                <div class="input-group-text">{{ gs('cur_text') }}</div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label>@lang('Remark')</label>
                            <textarea class="form-control" name="remark" rows="4" required></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn--primary h-45 w-100">@lang('Submit')</button>
                    </div>
                </form>
            </div>
        </div>
@endsection

@push('breadcrumb-plugins')
    <a class="btn btn-sm btn-outline--dark" href="{{ route('admin.resellers.login', $reseller->id) }}" target="_blank">
        <i class="las la-sign-in-alt"></i>@lang('Login as Reseller')
    </a>
@endpush

@push('script')
<script>
    (function($){
        "use strict";
        $('.bal-btn').on('click', function() {
            var act = $(this).data('act');
            $('#addSubModal').find('input[name=act]').val(act);
            if (act == 'add') {
                $('.type').text('Add');
            } else {
                $('.type').text('Subtract');
            }
        });
    })(jQuery);
</script>
@endpush
