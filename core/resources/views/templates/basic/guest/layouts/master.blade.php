@extends($activeTemplate . 'guest.layouts.app')
@section('content')
    <div class="page-wrapper default-version">
        @include($activeTemplate . 'guest.partials.sidenav')
        @include($activeTemplate . 'guest.partials.topnav')
        <div class="body-wrapper">
            <div class="bodywrapper__inner">
                <div class="row align-items-center mb-30 justify-content-between">
                    <div class="col-lg-6 col-sm-6">
                        <h6 class="page-title">{{ __($pageTitle) }}</h6>
                    </div>
                    <div class="col-lg-6 col-sm-6 text-sm-end mt-sm-0 mt-3 right-part">
                        @stack('breadcrumb-plugins')
                    </div>
                </div>
                @yield('panel')
            </div>
        </div>
    </div>
@endsection
