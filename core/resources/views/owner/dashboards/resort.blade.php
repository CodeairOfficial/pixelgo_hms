<div class="col-xxl-4 col-sm-6">
    <x-widget color="info" icon="la la-umbrella-beach" icon_style="false" link="owner.resort.booking.index" style="2" overlay_icon="0" cover_cursor="1" title="Active Packages" value="{{ $widget['active_resort_bookings'] ?? 0 }}" />
</div>
<div class="col-xxl-4 col-sm-6">
    <x-widget color="warning" icon="la la-users" icon_style="false" link="owner.resort.booking.index" style="2" overlay_icon="0" cover_cursor="1" title="Today's Guests" value="{{ $widget['today_resort_guests'] ?? 0 }}" />
</div>
<div class="col-xxl-4 col-sm-6">
    <x-widget color="success" icon="la la-money-bill" icon_style="false" link="owner.resort.booking.index" style="2" overlay_icon="0" cover_cursor="1" title="Total Resort Revenue" value="{{ showAmount($widget['total_resort_revenue'] ?? 0) }} {{ gs('cur_text') }}" />
</div>

<div class="col-12 mt-4">
    <div class="card shadow-sm border-0" style="border-radius: 16px;">
        <div class="card-header bg-transparent d-flex justify-content-between align-items-center py-3 px-4 border-bottom">
            <h5 class="card-title mb-0 d-flex align-items-center gap-2"><i class="las la-umbrella-beach text--primary"></i> @lang('Resort Operations & Activities')</h5>
            <a href="{{ route('owner.resort.package.index') }}" class="btn btn--primary btn-sm px-3 py-2"><i class="las la-plus-circle text-white me-1"></i> Manage Packages</a>
        </div>
        <div class="card-body p-4">
            <div class="row g-3">
                <div class="col-md-4 col-sm-6">
                    <a href="{{ route('owner.resort.booking.index') }}" class="d-flex align-items-center p-3 rounded text-decoration-none shadow-sm" style="background: rgba(39, 174, 96, 0.08); border: 1px solid rgba(39, 174, 96, 0.2); transition: all 0.2s;">
                        <div class="rounded-circle d-flex align-items-center justify-content-center bg--primary text-white me-3" style="width: 48px; height: 48px; flex-shrink: 0;"><i class="las la-calendar-check fs-4 text-white"></i></div>
                        <div><h6 class="mb-1 text-dark fw-bold">Package Bookings</h6><span class="text-muted small">View active stays & guests</span></div>
                    </a>
                </div>
                <div class="col-md-4 col-sm-6">
                    <a href="{{ route('owner.resort.package.index') }}" class="d-flex align-items-center p-3 rounded text-decoration-none shadow-sm" style="background: rgba(39, 174, 96, 0.08); border: 1px solid rgba(39, 174, 96, 0.2); transition: all 0.2s;">
                        <div class="rounded-circle d-flex align-items-center justify-content-center bg--primary text-white me-3" style="width: 48px; height: 48px; flex-shrink: 0;"><i class="las la-box fs-4 text-white"></i></div>
                        <div><h6 class="mb-1 text-dark fw-bold">Tour & Stay Packages</h6><span class="text-muted small">Configure resort combos</span></div>
                    </a>
                </div>
                <div class="col-md-4 col-sm-6">
                    <a href="{{ route('owner.resort.activity.index') }}" class="d-flex align-items-center p-3 rounded text-decoration-none shadow-sm" style="background: rgba(39, 174, 96, 0.08); border: 1px solid rgba(39, 174, 96, 0.2); transition: all 0.2s;">
                        <div class="rounded-circle d-flex align-items-center justify-content-center bg--primary text-white me-3" style="width: 48px; height: 48px; flex-shrink: 0;"><i class="las la-swimmer fs-4 text-white"></i></div>
                        <div><h6 class="mb-1 text-dark fw-bold">Resort Activities</h6><span class="text-muted small">Manage recreation & tours</span></div>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
</div>
