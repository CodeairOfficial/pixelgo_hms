
<div class="d-flex mb-30 flex-wrap gap-3 justify-content-between align-items-center">
    <h6 class="page-title">{{ __($pageTitle) }}</h6>
    <div class="d-flex flex-wrap justify-content-end gap-2 align-items-center breadcrumb-plugins">
        @stack('breadcrumb-plugins')
    </div>
</div>
@push('style')
<style>
.breadcrumb-plugins .input-group{align-items:center}
.breadcrumb-plugins .form-control{height:45px}
.breadcrumb-plugins .input-group .input-group-text{height:45px}
.breadcrumb-plugins .btn{height:45px;display:inline-flex;align-items:center}
.breadcrumb-plugins form{margin-bottom:0}
.breadcrumb-plugins .btn i{line-height:1}
.table .icon-btn{margin-right:8px}
.table td .btn{margin-right:8px}
.table .icon-btn:last-child{margin-right:0}
</style>
@endpush
