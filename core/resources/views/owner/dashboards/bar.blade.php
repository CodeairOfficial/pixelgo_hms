<div class="col-xxl-4 col-sm-6">
    <x-widget color="dark" icon="la la-glass-martini" icon_style="false" link="owner.bar.orders.index" style="2" overlay_icon="0" cover_cursor="1" title="Today's Bar Orders" value="{{ $widget['today_bar_orders'] ?? 0 }}" />
</div>
<div class="col-xxl-4 col-sm-6">
    <x-widget color="success" icon="la la-money-bill" icon_style="false" link="owner.bar.orders.index" style="2" overlay_icon="0" cover_cursor="1" title="Today's Revenue" value="{{ showAmount($widget['today_bar_revenue'] ?? 0) }} {{ gs('cur_text') }}" />
</div>
<div class="col-xxl-4 col-sm-6">
    <x-widget color="danger" icon="la la-exclamation-triangle" icon_style="false" link="owner.bar.items.index" style="2" overlay_icon="0" cover_cursor="1" title="Low Stock Liquor" value="{{ $widget['low_stock_liquor'] ?? 0 }}" />   
</div>

<div class="col-12 mt-4">
    <div class="card shadow-sm border-0" style="border-radius: 16px;">
        <div class="card-header bg-transparent d-flex justify-content-between align-items-center py-3 px-4 border-bottom">
            <h5 class="card-title mb-0 d-flex align-items-center gap-2"><i class="las la-cocktail text--primary"></i> @lang('Bar Operations & Quick Actions')</h5>
            <a href="{{ route('owner.bar.pos.index') }}" class="btn btn--primary btn-sm px-3 py-2"><i class="las la-plus-circle text-white me-1"></i> Open Bar POS</a>
        </div>
        <div class="card-body p-4">
            <div class="row g-3">
                <div class="col-md-4 col-sm-6">
                    <a href="{{ route('owner.bar.orders.index') }}" class="d-flex align-items-center p-3 rounded text-decoration-none shadow-sm" style="background: rgba(139, 92, 246, 0.08); border: 1px solid rgba(139, 92, 246, 0.2); transition: all 0.2s;">
                        <div class="rounded-circle d-flex align-items-center justify-content-center bg--primary text-white me-3" style="width: 48px; height: 48px; flex-shrink: 0;"><i class="las la-list-alt fs-4 text-white"></i></div>
                        <div><h6 class="mb-1 text-dark fw-bold">Live Orders</h6><span class="text-muted small">Manage serving drinks</span></div>
                    </a>
                </div>
                <div class="col-md-4 col-sm-6">
                    <a href="{{ route('owner.bar.items.index') }}" class="d-flex align-items-center p-3 rounded text-decoration-none shadow-sm" style="background: rgba(139, 92, 246, 0.08); border: 1px solid rgba(139, 92, 246, 0.2); transition: all 0.2s;">
                        <div class="rounded-circle d-flex align-items-center justify-content-center bg--primary text-white me-3" style="width: 48px; height: 48px; flex-shrink: 0;"><i class="las la-wine-bottle fs-4 text-white"></i></div>
                        <div><h6 class="mb-1 text-dark fw-bold">Liquor Menu</h6><span class="text-muted small">Update drinks & pricing</span></div>
                    </a>
                </div>
                <div class="col-md-4 col-sm-6">
                    <a href="{{ route('owner.bar.pos.index') }}" class="d-flex align-items-center p-3 rounded text-decoration-none shadow-sm" style="background: rgba(139, 92, 246, 0.08); border: 1px solid rgba(139, 92, 246, 0.2); transition: all 0.2s;">
                        <div class="rounded-circle d-flex align-items-center justify-content-center bg--primary text-white me-3" style="width: 48px; height: 48px; flex-shrink: 0;"><i class="las la-cash-register fs-4 text-white"></i></div>
                        <div><h6 class="mb-1 text-dark fw-bold">Bar POS Terminal</h6><span class="text-muted small">Quick billing & orders</span></div>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
</div>
