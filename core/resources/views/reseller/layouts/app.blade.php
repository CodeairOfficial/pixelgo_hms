@extends('reseller.layouts.master')
@section('content')
    <!-- page-wrapper start -->
    <div class="page-wrapper default-version">
        @include('reseller.partials.sidenav')
        @include('reseller.partials.topnav')

        <div class="container-fluid px-3 px-sm-0">
            <div class="body-wrapper">
                <div class="bodywrapper__inner">

                    @include('reseller.partials.breadcrumb')

                    @yield('panel')
                    <x-changelog-popup />

                </div><!-- bodywrapper__inner end -->
            </div><!-- body-wrapper end -->
        </div>
    </div>
@endsection
