@extends('templates.basic.layouts.frontend')
@section('content')

<section class="pg-hero">
    <h1>Restaurant POS and <span class="accent">KOT Management</span></h1>
    <p class="lede">High-speed touchscreen POS, multi-station KOT kitchen routing, QR digital menus, and ingredient-level inventory control built for dining outlets.</p>
    <div class="cta-row">
        <a class="btn" href="{{ route('vendor.request') }}">Register Business (14-Day Free)</a>
        <a class="btn btn-ghost" href="{{ route('contact') }}">Speak to an Architect</a>
    </div>
</section>
<section class="sec">
    <div class="wrap">
        <div class="sec-head">
            <h2>Fire KOTs In Under 3 Seconds and Stop Kitchen Chaos</h2>
        <p>Handwritten paper tickets get lost, orders are delayed, and room service meals fail to post to hotel guest folios. PixelGo POS connects table waiters directly to kitchen display screens and bluetooth thermal printers. Track every ingredient gram, monitor table prep times, and eliminate cash register discrepancies with supervisor audit rules.</p>
        </div>
        <div class="card-grid">
            <div class="m-card">
                <div class="mk">1</div>
                <h3>Multi-Station KOT Routing</h3>
                <p>Orders automatically split and route to specific kitchen stations (Tandoor, Chinese, Pantry, Bar) simultaneously.</p>
            </div>
            <div class="m-card">
                <div class="mk">2</div>
                <h3>QR Contactless Table Order</h3>
                <p>Guests scan table QR codes to view photo menus, customize dishes, and pay via UPI directly from their phone.</p>
            </div>
        </div>
    </div>
</section>
<section class="sec">
    <div class="wrap">
        <div class="sec-head">
            <h2>6 Capabilities Built For This Business</h2>
        </div>
        <div class="card-grid">
            <div class="m-card">
                <div class="mk">1</div>
                <h3>Visual Floor and Table Layout</h3>
                <p>Custom interactive floor map showing live table status (Occupied, Reserved, Billed, Vacant) with billing timer indicators.</p>
            </div>
            <div class="m-card">
                <div class="mk">2</div>
                <h3>Raw Ingredient Recipe Inventory</h3>
                <p>Deduct paneer, chicken, spices, and oil in real-time as dishes are billed, triggering low-stock reorder warnings.</p>
            </div>
            <div class="m-card">
                <div class="mk">3</div>
                <h3>Direct Room Charge Sync</h3>
                <p>Hotel room guests can charge dining bills directly to their room folio with guest signature validation.</p>
            </div>
            <div class="m-card">
                <div class="mk">4</div>
                <h3>Combos, Modifiers and Discounts</h3>
                <p>Configure item modifiers (Less Spicy, Extra Cheese), meal combos, and manager-permission discount approvals.</p>
            </div>
            <div class="m-card">
                <div class="mk">5</div>
                <h3>Zomato and Swiggy Integration</h3>
                <p>Consolidate third-party online delivery channels into your central KOT queue without extra tablet screens.</p>
            </div>
            <div class="m-card">
                <div class="mk">6</div>
                <h3>Cashier Drawer Shift Audit</h3>
                <p>Reconcile cash, UPI, card, and room-charge sales at shift handover with zero audit blind spots.</p>
            </div>
        </div>
    </div>
</section>
<section class="sec">
    <div class="wrap">
        <div class="sec-head">
            <h2>Automated Workflow In 3 Steps</h2>
        </div>
        <ol class="m-steps">
<li><div><strong>Waiter Punch and KOT Fire</strong><p style="color:var(--muted);margin:4px 0 0">Waiter punches table order on smartphone or POS terminal; KOT instantly prints at kitchen station.</p></div></li>
<li><div><strong>Stock Auto-Deduction</strong><p style="color:var(--muted);margin:4px 0 0">Ingredients are deducted from central inventory stock based on dish master recipe standards.</p></div></li>
<li><div><strong>1-Click Settlement</strong><p style="color:var(--muted);margin:4px 0 0">Bill is generated with GST tax breakdown and settled via UPI QR code, cash, or posted to room folio.</p></div></li>
        </ol>
    </div>
</section>
<section class="sec">
    <div class="wrap">
        <div class="sec-head center">
            <h2>Loved by Hospitality Leaders Across India</h2>
        </div>
        <div class="card-grid">
            <div class="m-card">
                <h3>"We switched from eZee six months ago. The difference is night and day, our restaurant revenue is now fully captured on every room bill. We recovered ₹40,000 in the first month alone."</h3>
                <p>Hans Ojha, Owner, HRG Hospitality Group, Raipur</p>
            </div>
            <div class="m-card">
                <h3>"We run a hotel, a restaurant, and a banquet hall. Before PixelGo we had three different systems. Now everything is one screen. Banquet invoices, food orders, room bills, all in one place."</h3>
                <p>Rajesh Sharma, GM, The Grand Residency, Nagpur</p>
            </div>
            <div class="m-card">
                <h3>"The hourly booking feature alone pays for the subscription. We get transit guests and couples that we were turning away before. The grace buffer is something no other HMS in India offers natively."</h3>
                <p>Pankaj Kumar, Owner, Shiv Palace Hotels, Indore</p>
            </div>
        </div>
    </div>
</section>
<section class="sec">
    <div class="wrap">
        <div class="sec-head center">
            <h2>Ready to Scale Your Restaurant Operations With PixelGo?</h2>
            <p>Setup your restaurant POS workspace in under 10 minutes with preloaded Indian menu master items.</p>
        </div>
        <div class="cta-row" style="display:flex;gap:12px;justify-content:center;flex-wrap:wrap">
        <a class="btn" href="{{ route('vendor.request') }}">Start Your 14-Day Free Trial</a>
        </div>
    </div>
</section>

@endsection
