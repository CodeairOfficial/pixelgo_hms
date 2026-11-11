@extends($activeTemplate . 'layouts.marketing')
@section('content')

<section class="pg-hero">
    <h1>Your Entire Hospitality Business <span class="accent">Right In Your Pocket</span></h1>
    <p class="lede">Untether your staff from cumbersome desktop counter terminals. The native PixelGo Mobile App gives owners instant live revenue alerts, empowers captains with pocket order-taking, and guides housekeeping teams with digital checklist workflows.</p>
    <div class="cta-row">
        <a class="btn" href="#download">iOS App Store</a>
        <a class="btn btn-ghost" href="#download">Google Play Store</a>
    </div>
</section>
<section class="sec">
    <div class="wrap">
        <div class="sec-head">
            <h2>3x Table Turnover With Instant Wireless KOT</h2>
        <p>Instead of scribbling orders on paper pads and walking to a shared POS counter to punch them in, waiters take orders right at the guest table using Android or iOS handheld devices. The moment 'Send KOT' is tapped, beverages print directly at the bar while food items route simultaneously to the kitchen KDS screens, shaving 8 to 12 minutes off every table turn during rush hours.</p>
        </div>
        <div class="card-grid">
            <div class="m-card">
                <div class="mk">Z</div>
                <h3>Zero Errors</h3>
                <p>Eliminates handwriting miscommunication.</p>
            </div>
            <div class="m-card">
                <div class="mk">L</div>
                <h3>Live Specials</h3>
                <p>Sold-out items vanish automatically.</p>
            </div>
            <div class="m-card">
                <div class="mk">K</div>
                <h3>Table 14, Dining Room</h3>
                <p>Live KOT #489. Every order below posts to the guest folio in real time.</p>
            </div>
        </div>
        <div class="m-card" style="margin-top:16px">
            <h3>Live KOT #489</h3>
            <table class="tbl"><tbody>
<tr><td>2x Truffle Risotto (Medium Spice)</td><td style="text-align:right">₹1,400</td></tr>
<tr><td>1x Pan-Seared Salmon</td><td style="text-align:right">₹950</td></tr>
<tr><td><strong>Total Order Value</strong></td><td style="text-align:right"><strong>₹2,350</strong></td></tr>
            </tbody></table>
        </div>
    </div>
</section>
<section class="sec">
    <div class="wrap">
        <div class="sec-head">
            <h2>Keep Your Finger On The Pulse Anywhere</h2>
        <p>Whether you are traveling overseas or managing five separate properties, our Owner Pulse mobile view delivers live real-time financial clarity.</p>
        </div>
        <div class="card-grid">
            <div class="m-card">
                <div class="mk">R</div>
                <h3>Live Hourly Revenue Ticker</h3>
                <p>Watch room revenue, F and B sales, and banquet collections tick up in real time with instant comparison to last week's exact hour.</p>
            </div>
            <div class="m-card">
                <div class="mk">A</div>
                <h3>Instant Security Alerts</h3>
                <p>Get push notifications instantly if a cashier attempts a complimentary void over ₹1,000 or performs an unusual after-hours cash drawer opening.</p>
            </div>
            <div class="m-card">
                <div class="mk">O</div>
                <h3>Live Occupancy and Housekeeping</h3>
                <p>See exactly how many hotel rooms are occupied, clean, or undergoing maintenance, and trigger priority cleaning requests directly from your phone.</p>
            </div>
        </div>
    </div>
</section>
<section class="sec">
    <div class="wrap">
        <div class="sec-head">
            <h2>Empowering Room Attendants and Maintenance Teams</h2>
        <p>Housekeepers no longer wait for printed room lists each morning. The app assigns dynamic cleaning queues based on early guest arrivals and VIP priority.</p>
        </div>
        <div class="card-grid">
            <div class="m-card">
                <div class="mk">1</div>
                <h3>One-tap room status update</h3>
                <p>Dirty to Clean to Inspected, in one tap.</p>
            </div>
            <div class="m-card">
                <div class="mk">2</div>
                <h3>Instant photo upload</h3>
                <p>For broken bathroom fixtures or AC leaks.</p>
            </div>
            <div class="m-card">
                <div class="mk">3</div>
                <h3>Automated minibar restock tracking</h3>
                <p>Linked directly to front-desk folio.</p>
            </div>
        </div>
        <div class="m-card" style="margin-top:16px">
            <h3>Housekeeping Checklist Terminal</h3>
            <table class="tbl"><tbody>
                <tr><td>Room 402 (Deluxe Sea View)</td><td style="text-align:right">Ready for Inspection</td></tr>
                <tr><td>Room 508 (Presidential Suite)</td><td style="text-align:right">Cleaning In Progress</td></tr>
                <tr><td>Room 312 (Executive Twin)</td><td style="text-align:right">Maintenance Logged</td></tr>
            </tbody></table>
        </div>
    </div>
</section>
<section class="sec">
    <div class="wrap">
        <div class="sec-head">
            <h2>Offline-First Engine Built To Survive Poor WiFi and Dead Zones</h2>
        <p>Whether deep in a basement banquet hall or on a remote beach cabana, our app never stops working.</p>
        </div>
        <div class="card-grid">
            <div class="m-card">
                <div class="mk">S</div>
                <h3>Local SQLite Buffer</h3>
                <p>If WiFi drops, the mobile app continues taking orders and saving check-ins locally without screen freezing.</p>
            </div>
            <div class="m-card">
                <div class="mk">A</div>
                <h3>Instant Auto-Reconciliation</h3>
                <p>The millisecond connectivity is restored, all offline transactions merge back to the cloud server with zero data loss.</p>
            </div>
            <div class="m-card">
                <div class="mk">B</div>
                <h3>All-Day Battery Optimization</h3>
                <p>Engineered with lightweight native libraries to ensure staff terminals run for 14+ hours on a single charge.</p>
            </div>
        </div>
    </div>
</section>
<section class="sec" id="download">
    <div class="wrap">
        <div class="sec-head center">
            <h2>Equip Your Team With PixelGo Mobile Today</h2>
            <p>Download the app on your Android or Apple terminals right now and log in with your verified property credentials.</p>
        </div>
        <div class="cta-row" style="display:flex;gap:12px;justify-content:center;flex-wrap:wrap">
            <a class="btn" href="{{ route('contact') }}">Download for iOS</a>
            <a class="btn" href="{{ route('contact') }}">Download for Android APK</a>
            <a class="btn-ghost" href="{{ route('vendor.request') }}">Register Your Property</a>
        </div>
    </div>
</section>

@endsection
