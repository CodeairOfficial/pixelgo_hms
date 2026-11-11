@if(false)
        <div class="col-xxl-3 col-sm-6">
            <x-widget color="danger" icon="la la-sign-out transform-rotate-180" overlay_icon="0" cover_cursor="1" link="owner.delayed.booking.checkout" style="2" title="Delayed Checkout" value="{{ $widget['delayed_checkout'] ?? 0 }}" />
        </div>

        <div class="col-xxl-3 col-sm-6">
            <x-widget color="warning" icon="la la-sign-in" link="owner.pending.booking.checkin" style="2" overlay_icon="0" cover_cursor="1" title="Pending Check-In" value="{{ $widget['pending_checkin'] ?? 0 }}" />
        </div>

        <div class="col-xxl-3 col-sm-6">
            <x-widget color="info" icon="la la-sign-in" link="owner.upcoming.booking.checkin" style="2" overlay_icon="0" cover_cursor="1" title="Upcoming Check-In" value="{{ $widget['upcoming_checkin'] ?? 0 }}" />
        </div>

        <div class="col-xxl-3 col-sm-6">
            <x-widget color="info" icon="la la-sign-out transform-rotate-180" link="owner.upcoming.booking.checkout" style="2" overlay_icon="0" cover_cursor="1" title="Upcoming Checkout" value="{{ $widget['upcoming_checkout'] ?? 0 }}" />
        </div>

        <div class="col-xxl-3 col-sm-6">
            <x-widget color="dark" icon="la la-check-circle" icon_style="false" link="owner.booking.todays.booked" style="2" overlay_icon="0" cover_cursor="1" title="Today's Booked Rooms" value="{{ $widget['today_booked'] ?? 0 }}" />
        </div>

        <div class="col-xxl-3 col-sm-6">
            <x-widget color="info" icon="la la-hospital-alt" icon_style="false" link="owner.booking.todays.booked" query_string="type=not_booked" style="2" overlay_icon="0" cover_cursor="1" title="Today's Available Rooms" value="{{ $widget['today_available'] ?? 0 }}" />
        </div>

        <div class="col-xxl-3 col-sm-6">
            <x-widget color="success" icon="la la-clipboard-check" icon_style="false" link="owner.booking.active" style="2" overlay_icon="0" cover_cursor="1" title="Active Booking" value="{{ $widget['active'] ?? 0 }}" />
        </div>

        <div class="col-xxl-3 col-sm-6">
            <x-widget color="primary" icon="la la-city" icon_style="false" link="owner.booking.all" style="2" overlay_icon="0" cover_cursor="1" title="Total Bookings" value="{{ $widget['total'] ?? 0 }}" />
        </div>
        
        <div class="row mb-none-30 mt-30">
            <div class="col-xl-6 mb-30">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex flex-wrap justify-content-between">
                            <div class="d-flex justify-content-start align-items-center gap-1">
                                <h5 class="card-title mb-0">@lang('Booking Report')</h5> <span class="text--small fw-bold">(@lang('Excluding Tax'))</span>
                            </div>

                            <div id="bookingDatePicker" class="border p-1 cursor-pointer rounded">
                                <i class="la la-calendar"></i>&nbsp;
                                <span></span> <i class="la la-caret-down"></i>
                            </div>
                        </div>
                        <div id="bookingReportArea"></div>
                    </div>
                </div>
            </div>
            <div class="col-xl-6 mb-30">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex flex-wrap justify-content-between">
                            <h5 class="card-title">@lang('Payment Report')</h5>

                            <div id="paymentDatePicker" class="border p-1 cursor-pointer rounded">
                                <i class="la la-calendar"></i>&nbsp;
                                <span></span> <i class="la la-caret-down"></i>
                            </div>
                        </div>

                        <div id="paymentReportArea"></div>
                    </div>
                </div>
            </div>
        </div>
        @endif

        @if(false)
        <div class="col-xxl-3 col-sm-6">
            <x-widget color="warning" icon="la la-utensils" icon_style="false" link="owner.restaurant.order.all" style="2" overlay_icon="0" cover_cursor="1" title="Today's Food Orders" value="{{ $widget['today_restaurant_orders'] ?? 0 }}" />
        </div>
        <div class="col-xxl-3 col-sm-6">
            <x-widget color="success" icon="la la-money-bill" icon_style="false" link="owner.restaurant.order.all" style="2" overlay_icon="0" cover_cursor="1" title="Today's Revenue" value="{{ showAmount($widget['today_restaurant_revenue'] ?? 0) }} {{ gs('cur_text') }}" />
        </div>
        <div class="col-xxl-3 col-sm-6">
            <x-widget color="danger" icon="la la-exclamation-triangle" icon_style="false" link="owner.restaurant.inventory.item.alerts" style="2" overlay_icon="0" cover_cursor="1" title="Low Stock Items" value="{{ $widget['low_stock'] ?? 0 }}" />   
        </div>
        <div class="col-xxl-3 col-sm-6">
            <x-widget color="info" icon="la la-credit-card" icon_style="false" link="owner.restaurant.report.guest.room.payments" style="2" overlay_icon="0" cover_cursor="1" title="Room Charges" value="{{ count($recentRoomPayments ?? []) }}" />
        </div>

        <div class="row mb-none-30 mt-30">
            <div class="col-xl-12 mb-30">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
                            <h5 class="card-title mb-0">@lang('Recent Guest Room Payments')</h5>
                            <a href="{{ route('owner.restaurant.report.guest.room.payments') }}" class="btn btn--dark btn-sm">@lang('View All')</a>
                        </div>
                        <div class="table-responsive">
                            <table class="table table--light style--two">
                                <thead>
                                    <tr>
                                        <th>@lang('Order')</th>
                                        <th>@lang('Amount')</th>
                                        <th>@lang('Date')</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($recentRoomPayments ?? [] as $rp)
                                        <tr>
                                            <td>{{ $rp->order_id }}</td>
                                            <td>{{ showAmount($rp->amount) }}</td>
                                            <td>{{ showDateTime($rp->created_at) }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="100%" class="text-muted text-center">@lang('No data')</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endif

        @if(false)
        <div class="col-xxl-3 col-sm-6">
            <x-widget color="dark" icon="la la-glass-martini" icon_style="false" link="owner.bar.orders.index" style="2" overlay_icon="0" cover_cursor="1" title="Today's Bar Orders" value="{{ $widget['today_bar_orders'] ?? 0 }}" />
        </div>
        <div class="col-xxl-3 col-sm-6">
            <x-widget color="success" icon="la la-money-bill" icon_style="false" link="owner.bar.orders.index" style="2" overlay_icon="0" cover_cursor="1" title="Today's Revenue" value="{{ showAmount($widget['today_bar_revenue'] ?? 0) }} {{ gs('cur_text') }}" />
        </div>
        <div class="col-xxl-3 col-sm-6">
            <x-widget color="danger" icon="la la-exclamation-triangle" icon_style="false" link="owner.bar.items.index" style="2" overlay_icon="0" cover_cursor="1" title="Low Stock Liquor" value="{{ $widget['low_stock_liquor'] ?? 0 }}" />   
        </div>
        @endif

        @if(false)
        <div class="col-xxl-4 col-sm-6">
            <x-widget color="primary" icon="la la-calendar-check" icon_style="false" link="owner.features.events.bookings.index" style="2" overlay_icon="0" cover_cursor="1" title="Upcoming Events" value="{{ $widget['upcoming_events'] ?? 0 }}" />
        </div>
        <div class="col-xxl-4 col-sm-6">
            <x-widget color="warning" icon="la la-glass-cheers" icon_style="false" link="owner.features.events.bookings.index" style="2" overlay_icon="0" cover_cursor="1" title="Today's Events" value="{{ $widget['today_events'] ?? 0 }}" />
        </div>
        <div class="col-xxl-4 col-sm-6">
            <x-widget color="success" icon="la la-money-bill" icon_style="false" link="owner.features.events.bookings.index" style="2" overlay_icon="0" cover_cursor="1" title="Total Event Revenue" value="{{ showAmount($widget['total_event_revenue'] ?? 0) }} {{ gs('cur_text') }}" />
        </div>
        @endif

        @if(true)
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
        @endif

    </div>
