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

<div class="col-12 mt-4">
    <div class="card shadow-sm border-0" style="border-radius: 16px;">
        <div class="card-header bg-transparent d-flex justify-content-between align-items-center py-3 px-4 border-bottom">
            <h5 class="card-title mb-0 d-flex align-items-center gap-2"><i class="las la-utensils text--primary"></i> @lang('Restaurant Operations & POS')</h5>
            <a href="{{ route('owner.restaurant.pos.index') }}" class="btn btn--primary btn-sm px-3 py-2"><i class="las la-cash-register text-white me-1"></i> Open Restaurant POS</a>
        </div>
        <div class="card-body p-4">
            <div class="row g-3">
                <div class="col-md-4 col-sm-6">
                    <a href="{{ route('owner.restaurant.pos.index') }}" class="d-flex align-items-center p-3 rounded text-decoration-none shadow-sm" style="background: rgba(234, 88, 12, 0.08); border: 1px solid rgba(234, 88, 12, 0.2); transition: all 0.2s;">
                        <div class="rounded-circle d-flex align-items-center justify-content-center bg--primary text-white me-3" style="width: 48px; height: 48px; flex-shrink: 0;"><i class="las la-cash-register fs-4 text-white"></i></div>
                        <div><h6 class="mb-1 text-dark fw-bold">Live POS Terminal</h6><span class="text-muted small">Table billing & direct ordering</span></div>
                    </a>
                </div>
                <div class="col-md-4 col-sm-6">
                    <a href="{{ route('owner.restaurant.order.all') }}" class="d-flex align-items-center p-3 rounded text-decoration-none shadow-sm" style="background: rgba(59, 130, 246, 0.08); border: 1px solid rgba(59, 130, 246, 0.2); transition: all 0.2s;">
                        <div class="rounded-circle d-flex align-items-center justify-content-center bg--info text-white me-3" style="width: 48px; height: 48px; flex-shrink: 0;"><i class="las la-receipt fs-4 text-white"></i></div>
                        <div><h6 class="mb-1 text-dark fw-bold">Food Orders</h6><span class="text-muted small">View all live and past orders</span></div>
                    </a>
                </div>
                <div class="col-md-4 col-sm-6">
                    <a href="{{ route('owner.restaurant.inventory.item.all') }}" class="d-flex align-items-center p-3 rounded text-decoration-none shadow-sm" style="background: rgba(16, 185, 129, 0.08); border: 1px solid rgba(16, 185, 129, 0.2); transition: all 0.2s;">
                        <div class="rounded-circle d-flex align-items-center justify-content-center bg--success text-white me-3" style="width: 48px; height: 48px; flex-shrink: 0;"><i class="las la-boxes fs-4 text-white"></i></div>
                        <div><h6 class="mb-1 text-dark fw-bold">Kitchen Inventory</h6><span class="text-muted small">Stock alerts & raw materials</span></div>
                    </a>
                </div>
            </div>
        </div>
    </div>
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
</div>
