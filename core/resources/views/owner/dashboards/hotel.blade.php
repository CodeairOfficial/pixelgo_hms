@if(true)
    <!-- Astryx High-Density Operational KPI Command Ribbon -->
    <div class="col-12 mb-4">
        <div class="astryx-pms-ribbon">
            <!-- Delayed Checkout Alert -->
            <a href="{{ route('owner.delayed.booking.checkout') }}" class="ribbon-cell {{ ($widget['delayed_checkout'] ?? 0) > 0 ? 'cell-urgent' : '' }}">
                <div class="cell-head">
                    <span class="micro-lbl">Delayed Checkout</span>
                    @if(($widget['delayed_checkout'] ?? 0) > 0)
                        <span class="pulse-tag text-danger"><i class="las la-exclamation-circle"></i> Overdue</span>
                    @endif
                </div>
                <div class="cell-body">
                    <span class="kpi-num {{ ($widget['delayed_checkout'] ?? 0) > 0 ? 'text-danger' : 'text-dark' }}">{{ $widget['delayed_checkout'] ?? 0 }}</span>
                    <span class="kpi-hint">Rooms pending departure</span>
                </div>
            </a>

            <!-- Pending Arrivals -->
            <a href="{{ route('owner.pending.booking.checkin') }}" class="ribbon-cell">
                <div class="cell-head">
                    <span class="micro-lbl">Pending Check-In</span>
                    <span class="subtle-badge">Today</span>
                </div>
                <div class="cell-body">
                    <span class="kpi-num text-warning">{{ $widget['pending_checkin'] ?? 0 }}</span>
                    <span class="kpi-hint">Guests arriving today</span>
                </div>
            </a>

            <!-- Occupancy Rate -->
            @php
                $booked = $widget['today_booked'] ?? 0;
                $avail = $widget['today_available'] ?? 0;
                $totalRooms = max(1, $booked + $avail);
                $occPercent = round(($booked / $totalRooms) * 100);
            @endphp
            <div class="ribbon-cell">
                <div class="cell-head">
                    <span class="micro-lbl">Today's Occupancy</span>
                    <span class="subtle-badge text-primary">{{ $occPercent }}%</span>
                </div>
                <div class="cell-body">
                    <span class="kpi-num text-primary">{{ $booked }} <small class="text-muted fs-6">/ {{ $totalRooms }}</small></span>
                    <span class="kpi-hint">{{ $avail }} Available Rooms</span>
                </div>
            </div>

            <!-- In-House Active Bookings -->
            <a href="{{ route('owner.booking.active') }}" class="ribbon-cell">
                <div class="cell-head">
                    <span class="micro-lbl">Active In-House</span>
                    <span class="subtle-badge text-success">Live</span>
                </div>
                <div class="cell-body">
                    <span class="kpi-num text-success">{{ $widget['active'] ?? 0 }}</span>
                    <span class="kpi-hint">Total folio stays</span>
                </div>
            </a>

            <!-- Total Reservations -->
            <a href="{{ route('owner.booking.all') }}" class="ribbon-cell">
                <div class="cell-head">
                    <span class="micro-lbl">Total Bookings</span>
                    <span class="subtle-badge">All Time</span>
                </div>
                <div class="cell-body">
                    <span class="kpi-num text-dark">{{ $widget['total'] ?? 0 }}</span>
                    <span class="kpi-hint">Recorded reservations</span>
                </div>
            </a>

            <!-- Quick Action Hub -->
            <div class="ribbon-actions">
                <a href="{{ route('owner.book.room') }}" class="astryx-btn-action btn-primary">
                    <i class="las la-plus-circle"></i> New Walk-In
                </a>
                <a href="{{ route('owner.booking.todays.booked') }}" class="astryx-btn-action btn-outline">
                    <i class="las la-calendar-day"></i> Today's Sheet
                </a>
            </div>
        </div>
    </div>

    <!-- Front-Desk Real-Time Status Bar -->
    <div class="col-12 mb-4">
        <div class="astryx-card pms-quick-rack">
            <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                <div class="d-flex align-items-center gap-2">
                    <h6 class="mb-0 fw-bold text-dark"><i class="las la-th-large text-primary me-1"></i> Front-Desk Operations Status</h6>
                    <span class="badge bg-light text-secondary border">Real-Time Sync</span>
                </div>
                <div class="rack-legend d-flex gap-3 small">
                    <span class="d-flex align-items-center gap-1"><span class="legend-dot bg-success"></span> Available ({{ $avail }})</span>
                    <span class="d-flex align-items-center gap-1"><span class="legend-dot bg-primary"></span> Occupied ({{ $booked }})</span>
                    <span class="d-flex align-items-center gap-1"><span class="legend-dot bg-warning"></span> Pending Check-In ({{ $widget['pending_checkin'] ?? 0 }})</span>
                    <span class="d-flex align-items-center gap-1"><span class="legend-dot bg-danger"></span> Delayed Out ({{ $widget['delayed_checkout'] ?? 0 }})</span>
                </div>
            </div>

            <div class="progress" style="height: 10px; border-radius: 6px;">
                <div class="progress-bar bg-primary" role="progressbar" style="width: {{ $occPercent }}%" aria-valuenow="{{ $occPercent }}" aria-valuemin="0" aria-valuemax="100" title="Occupied ({{ $occPercent }}%)"></div>
                <div class="progress-bar bg-success" role="progressbar" style="width: {{ 100 - $occPercent }}%" aria-valuenow="{{ 100 - $occPercent }}" aria-valuemin="0" aria-valuemax="100" title="Available ({{ 100 - $occPercent }}%)"></div>
            </div>
        </div>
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

<style>
/* Astryx PMS Dashboard Tokens */
.astryx-pms-ribbon {
    display: grid;
    grid-template-columns: repeat(5, 1fr) auto;
    gap: 12px;
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    padding: 14px 18px;
    align-items: center;
    box-shadow: 0 1px 3px rgba(0,0,0,0.04);
}
@media (max-width: 1200px) {
    .astryx-pms-ribbon {
        grid-template-columns: repeat(3, 1fr);
    }
}
@media (max-width: 768px) {
    .astryx-pms-ribbon {
        grid-template-columns: 1fr;
    }
}

.ribbon-cell {
    border-right: 1px solid #f1f5f9;
    padding-right: 14px;
    text-decoration: none;
    display: flex;
    flex-direction: column;
    justify-content: center;
    transition: background 0.15s ease;
}
.ribbon-cell:hover {
    background: #f8fafc;
    border-radius: 6px;
}
.ribbon-cell.cell-urgent {
    border-left: 3px solid #dc2626;
    padding-left: 8px;
    background: #fef2f2;
    border-radius: 6px;
}

.cell-head {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 2px;
}
.micro-lbl {
    font-size: 0.72rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    color: #64748b;
}
.subtle-badge {
    font-size: 0.68rem;
    font-weight: 700;
    background: #f1f5f9;
    padding: 1px 6px;
    border-radius: 4px;
    color: #475569;
}
.pulse-tag {
    font-size: 0.68rem;
    font-weight: 700;
}

.cell-body {
    display: flex;
    flex-direction: column;
}
.kpi-num {
    font-size: 1.45rem;
    font-weight: 800;
    font-variant-numeric: tabular-nums;
    line-height: 1.2;
}
.kpi-hint {
    font-size: 0.72rem;
    color: #94a3b8;
    margin-top: 2px;
}

.ribbon-actions {
    display: flex;
    flex-direction: column;
    gap: 6px;
    padding-left: 8px;
}
.astryx-btn-action {
    padding: 6px 14px;
    font-size: 0.8rem;
    font-weight: 600;
    border-radius: 6px;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    white-space: nowrap;
    transition: all 0.15s ease;
}
.astryx-btn-action.btn-primary {
    background: #0284c7;
    color: #ffffff;
    border: 1px solid transparent;
}
.astryx-btn-action.btn-primary:hover {
    background: #0369a1;
    color: #ffffff;
}
.astryx-btn-action.btn-outline {
    background: #ffffff;
    color: #334155;
    border: 1px solid #cbd5e1;
}
.astryx-btn-action.btn-outline:hover {
    background: #f8fafc;
    color: #0f172a;
}

.pms-quick-rack {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    padding: 16px 20px;
}
.legend-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    display: inline-block;
}
</style>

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

        @if(false)
        <div class="col-xxl-4 col-sm-6">
            <x-widget color="info" icon="la la-umbrella-beach" icon_style="false" link="owner.resort.booking.index" style="2" overlay_icon="0" cover_cursor="1" title="Active Packages" value="{{ $widget['active_resort_bookings'] ?? 0 }}" />
        </div>
        <div class="col-xxl-4 col-sm-6">
            <x-widget color="warning" icon="la la-users" icon_style="false" link="owner.resort.booking.index" style="2" overlay_icon="0" cover_cursor="1" title="Today's Guests" value="{{ $widget['today_resort_guests'] ?? 0 }}" />
        </div>
        <div class="col-xxl-4 col-sm-6">
            <x-widget color="success" icon="la la-money-bill" icon_style="false" link="owner.resort.booking.index" style="2" overlay_icon="0" cover_cursor="1" title="Total Resort Revenue" value="{{ showAmount($widget['total_resort_revenue'] ?? 0) }} {{ gs('cur_text') }}" />
        </div>
        @endif

    </div>
