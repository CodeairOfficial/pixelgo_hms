<div class="col-xxl-4 col-sm-6">
    <x-widget color="primary" icon="la la-calendar-check" icon_style="false" link="owner.features.events.bookings.index" style="2" overlay_icon="0" cover_cursor="1" title="Upcoming Events" value="{{ $widget['upcoming_events'] ?? 0 }}" />
</div>
<div class="col-xxl-4 col-sm-6">
    <x-widget color="warning" icon="la la-glass-cheers" icon_style="false" link="owner.features.events.bookings.index" style="2" overlay_icon="0" cover_cursor="1" title="Today's Events" value="{{ $widget['today_events'] ?? 0 }}" />
</div>
<div class="col-xxl-4 col-sm-6">
    <x-widget color="success" icon="la la-money-bill" icon_style="false" link="owner.features.events.bookings.index" style="2" overlay_icon="0" cover_cursor="1" title="Total Event Revenue" value="{{ showAmount($widget['total_event_revenue'] ?? 0) }} {{ gs('cur_text') }}" />
</div>

<div class="col-12 mt-4">
    <div class="card shadow-sm border-0" style="border-radius: 16px;">
        <div class="card-header bg-transparent d-flex justify-content-between align-items-center py-3 px-4 border-bottom">
            <h5 class="card-title mb-0 d-flex align-items-center gap-2"><i class="las la-glass-cheers text--primary"></i> @lang('Banquet Operations & Event Management')</h5>
            <a href="{{ route('owner.features.events.bookings.index') }}" class="btn btn--primary btn-sm px-3 py-2"><i class="las la-calendar-plus text-white me-1"></i> New Event Booking</a>
        </div>
        <div class="card-body p-4">
            <div class="row g-3">
                <div class="col-md-6 col-sm-6">
                    <a href="{{ route('owner.features.events.bookings.index') }}" class="d-flex align-items-center p-3 rounded text-decoration-none shadow-sm" style="background: rgba(16, 185, 129, 0.08); border: 1px solid rgba(16, 185, 129, 0.2); transition: all 0.2s;">
                        <div class="rounded-circle d-flex align-items-center justify-content-center bg--primary text-white me-3" style="width: 48px; height: 48px; flex-shrink: 0;"><i class="las la-calendar-check fs-4 text-white"></i></div>
                        <div><h6 class="mb-1 text-dark fw-bold">Event Bookings</h6><span class="text-muted small">View schedule, halls & guest lists</span></div>
                    </a>
                </div>
                <div class="col-md-6 col-sm-6">
                    <a href="{{ route('owner.features.events.bookings.index') }}" class="d-flex align-items-center p-3 rounded text-decoration-none shadow-sm" style="background: rgba(16, 185, 129, 0.08); border: 1px solid rgba(16, 185, 129, 0.2); transition: all 0.2s;">
                        <div class="rounded-circle d-flex align-items-center justify-content-center bg--primary text-white me-3" style="width: 48px; height: 48px; flex-shrink: 0;"><i class="las la-file-invoice-dollar fs-4 text-white"></i></div>
                        <div><h6 class="mb-1 text-dark fw-bold">Event Billing & Revenue</h6><span class="text-muted small">Track advances & final settlements</span></div>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
</div>
