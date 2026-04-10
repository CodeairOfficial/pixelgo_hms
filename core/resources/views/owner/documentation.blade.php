@extends('owner.layouts.app')

@section('panel')
<style>
    :root {
        --notion-bg: #ffffff;
        --notion-sidebar-bg: #f7f7f5;
        --notion-text: #37352f;
        --notion-gray: #f1f1ef;
        --notion-border: #e9e9e7;
        --notion-blue: #e8f3ff;
        --notion-red: #fde8e8;
        --notion-yellow: #fdf5d3;
        --notion-green: #edfdf0;
    }

    /* Reset & Base */
    .notion-wrapper {
        font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Helvetica, "Apple Color Emoji", Arial, sans-serif, "Segoe UI Emoji", "Segoe UI Symbol";
        color: var(--notion-text);
        background: var(--notion-bg);
        line-height: 1.5;
        display: flex;
        height: calc(100vh - 100px); /* Adjust based on admin header height */
        border: 1px solid var(--notion-border);
        border-radius: 4px;
        overflow: hidden;
        position: relative;
    }

    /* Sidebar */
    .notion-sidebar {
        width: 260px;
        background: var(--notion-sidebar-bg);
        border-right: 1px solid var(--notion-border);
        overflow-y: auto;
        padding: 16px 8px;
        flex-shrink: 0;
        transition: transform 0.3s ease;
    }

    .notion-nav-group {
        margin-bottom: 16px;
    }

    .notion-nav-header {
        font-size: 11px;
        font-weight: 600;
        color: rgba(55, 53, 47, 0.5);
        margin: 8px 12px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .notion-nav-item {
        display: flex;
        align-items: center;
        padding: 4px 12px;
        color: rgba(55, 53, 47, 0.65);
        text-decoration: none;
        border-radius: 4px;
        font-size: 14px;
        margin-bottom: 1px;
        transition: background 0.1s;
        cursor: pointer;
    }

    .notion-nav-item:hover {
        background: rgba(55, 53, 47, 0.08);
        color: var(--notion-text);
    }

    .notion-nav-item.active {
        background: rgba(55, 53, 47, 0.08);
        color: var(--notion-text);
        font-weight: 500;
    }

    .notion-nav-icon {
        margin-right: 8px;
        font-size: 16px;
        width: 20px;
        text-align: center;
    }

    /* Main Content */
    .notion-content {
        flex-grow: 1;
        overflow-y: auto;
        padding: 40px 60px;
        scroll-behavior: smooth;
    }

    .notion-page-width {
        max-width: 900px;
        margin: 0 auto;
    }

    /* Typography */
    .notion-title {
        font-size: 36px;
        font-weight: 700;
        margin-bottom: 8px;
        line-height: 1.2;
    }

    .notion-subtitle {
        font-size: 18px;
        color: rgba(55, 53, 47, 0.65);
        margin-bottom: 32px;
    }

    .notion-h1 {
        font-size: 28px;
        font-weight: 600;
        margin-top: 36px;
        margin-bottom: 12px;
        padding-bottom: 8px;
        border-bottom: 1px solid var(--notion-border);
    }

    .notion-h2 {
        font-size: 22px;
        font-weight: 600;
        margin-top: 24px;
        margin-bottom: 8px;
    }

    .notion-h3 {
        font-size: 18px;
        font-weight: 600;
        margin-top: 16px;
        margin-bottom: 4px;
    }

    .notion-text {
        margin-bottom: 8px;
        font-size: 16px;
    }

    /* Components */
    .notion-callout {
        padding: 16px;
        background: var(--notion-gray);
        border-radius: 4px;
        display: flex;
        gap: 12px;
        margin: 16px 0;
        border: 1px solid transparent;
    }
    
    .notion-callout.blue { background: var(--notion-blue); }
    .notion-callout.red { background: var(--notion-red); }
    .notion-callout.yellow { background: var(--notion-yellow); }
    .notion-callout.green { background: var(--notion-green); }

    .notion-callout-icon {
        font-size: 24px;
        flex-shrink: 0;
    }

    .notion-list-ul {
        list-style-type: disc;
        padding-left: 24px;
        margin-bottom: 16px;
    }
    
    .notion-list-ol {
        list-style-type: decimal;
        padding-left: 24px;
        margin-bottom: 16px;
    }

    .notion-list-item {
        margin-bottom: 4px;
    }

    /* Tables */
    .notion-table-wrapper {
        margin: 16px 0;
        border: 1px solid var(--notion-border);
        border-radius: 4px;
        overflow-x: auto;
    }

    .notion-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 14px;
        min-width: 600px;
    }

    .notion-table th, .notion-table td {
        border-right: 1px solid var(--notion-border);
        border-bottom: 1px solid var(--notion-border);
        padding: 8px 12px;
        text-align: left;
        vertical-align: top;
    }
    
    .notion-table tr:last-child td {
        border-bottom: none;
    }
    
    .notion-table th:last-child, .notion-table td:last-child {
        border-right: none;
    }

    .notion-table th {
        background: #fbfbfa;
        font-weight: 600;
        color: rgba(55, 53, 47, 0.65);
    }

    /* Code Block */
    .notion-code {
        background: var(--notion-gray);
        padding: 4px 6px;
        border-radius: 4px;
        font-family: monospace;
        font-size: 0.9em;
        color: #eb5757;
    }

    /* Mobile Menu Toggle */
    .notion-menu-toggle {
        display: none;
        position: fixed;
        bottom: 24px;
        right: 24px;
        background: #2f2f2f;
        color: white;
        width: 48px;
        height: 48px;
        border-radius: 50%;
        align-items: center;
        justify-content: center;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        z-index: 1001;
        cursor: pointer;
        font-size: 24px;
    }

    /* Responsive */
    @media (max-width: 991px) {
        .notion-content {
            padding: 30px;
        }
    }

    @media (max-width: 768px) {
        .notion-wrapper {
            height: auto;
            min-height: 100vh;
            display: block;
        }

        .notion-sidebar {
            position: fixed;
            top: 0;
            left: -280px;
            height: 100vh;
            z-index: 1000;
            box-shadow: 2px 0 10px rgba(0,0,0,0.1);
            background: white;
        }

        .notion-sidebar.open {
            transform: translateX(280px);
        }

        .notion-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0,0,0,0.3);
            z-index: 999;
        }

        .notion-overlay.open {
            display: block;
        }

        .notion-menu-toggle {
            display: flex;
        }

        .notion-content {
            padding: 20px;
        }

        .notion-title {
            font-size: 28px;
        }

        /* Mobile Table Card Style */
        .notion-table, .notion-table tbody, .notion-table tr, .notion-table td {
            display: block;
            width: 100%;
            min-width: 0;
        }
        
        .notion-table thead {
            display: none;
        }

        .notion-table tr {
            margin-bottom: 16px;
            border: 1px solid var(--notion-border);
            border-radius: 4px;
            background: #fff;
        }

        .notion-table td {
            border: none;
            border-bottom: 1px solid var(--notion-border);
            padding: 12px;
            position: relative;
            padding-left: 12px;
        }

        .notion-table td:last-child {
            border-bottom: none;
        }

        .notion-table td[data-label]:before {
            content: attr(data-label);
            font-weight: 600;
            display: block;
            margin-bottom: 4px;
            color: rgba(55, 53, 47, 0.65);
            font-size: 12px;
            text-transform: uppercase;
        }
    }
</style>

<div class="notion-wrapper">
    <!-- Overlay for mobile -->
    <div class="notion-overlay" id="sidebarOverlay"></div>

    <!-- Sidebar -->
    <div class="notion-sidebar" id="notionSidebar">
        <div class="notion-nav-group">
            <div class="notion-nav-header">Getting Started</div>
            <a href="#intro" class="notion-nav-item active" id="nav-intro">
                <span class="notion-nav-icon">👋</span> Introduction
            </a>
            <a href="#dashboard" class="notion-nav-item" id="nav-dashboard">
                <span class="notion-nav-icon">📊</span> Dashboard
            </a>
        </div>

        <div class="notion-nav-group">
            <div class="notion-nav-header">Front Office</div>
            <a href="#booking-management" class="notion-nav-item" id="nav-booking">
                <span class="notion-nav-icon">📅</span> Booking Mgmt
            </a>
            <a href="#room-management" class="notion-nav-item" id="nav-room">
                <span class="notion-nav-icon">🔑</span> Room Mgmt
            </a>
        </div>

        <div class="notion-nav-group">
            <div class="notion-nav-header">Operations</div>
            <a href="#events-banquets" class="notion-nav-item" id="nav-banquet">
                <span class="notion-nav-icon">🎉</span> Events & Banquets
            </a>
            <a href="#bar-operations" class="notion-nav-item" id="nav-bar">
                <span class="notion-nav-icon">🍸</span> Bar & Liquor
            </a>
            <a href="#restaurant-management" class="notion-nav-item" id="nav-restaurant">
                <span class="notion-nav-icon">🍽️</span> Restaurant & POS
            </a>
            <a href="#master-bill" class="notion-nav-item" id="nav-master-bill">
                <span class="notion-nav-icon">🧾</span> Master Guest Ledger
            </a>
            <a href="#resort-management" class="notion-nav-item" id="nav-resort">
                <span class="notion-nav-icon">🏖️</span> Resort Management
            </a>
            <a href="#day-shift" class="notion-nav-item">
                <span class="notion-nav-icon">🌅</span> Day Shift
            </a>
             <a href="#housekeeping" class="notion-nav-item">
                <span class="notion-nav-icon">🧹</span> Housekeeping
            </a>
             <a href="#maintenance" class="notion-nav-item">
                <span class="notion-nav-icon">🛠️</span> Maintenance
            </a>
        </div>

        <div class="notion-nav-group">
            <div class="notion-nav-header">Back Office</div>
             <a href="#demand-pricing" class="notion-nav-item">
                <span class="notion-nav-icon">📈</span> Demand Pricing
            </a>
             <a href="#inventory" class="notion-nav-item">
                <span class="notion-nav-icon">📦</span> Inventory
            </a>
            <a href="#hrm-management" class="notion-nav-item">
                <span class="notion-nav-icon">👥</span> HRM & Payroll
            </a>
            <a href="#parking-management" class="notion-nav-item">
                <span class="notion-nav-icon">🚗</span> Parking
            </a>
        </div>

        <div class="notion-nav-group">
            <div class="notion-nav-header">Admin & Config</div>
            <a href="#reports-analytics" class="notion-nav-item">
                <span class="notion-nav-icon">📊</span> Reports
            </a>
            <a href="#vendor-onboarding" class="notion-nav-item">
                <span class="notion-nav-icon">🏢</span> Business Modes & KYC
            </a>
            <a href="#system-settings" class="notion-nav-item">
                <span class="notion-nav-icon">⚙️</span> Settings
            </a>
        </div>
    </div>

    <!-- Mobile Toggle -->
    <div class="notion-menu-toggle" id="menuToggle">
        <i class="las la-bars"></i>
    </div>

    <!-- Main Content -->
    <div class="notion-content">
        <div class="notion-page-width">
            
            <div class="d-flex justify-content-end mb-4">
                <button class="btn btn-outline--primary btn-sm" id="start-tour"><i class="las la-route"></i> @lang('Start Feature Tour')</button>
            </div>

            <!-- Introduction -->
            <section id="intro">
                <div class="notion-title">Hotel Management Documentation</div>
                <div class="notion-subtitle">The complete guide to mastering your hotel operations system.</div>

                <div class="notion-callout">
                    <span class="notion-callout-icon">💡</span>
                    <div class="notion-callout-content">
                        <strong>Welcome!</strong> This system helps you manage everything from bookings and room service to staff payroll and inventory. Use the sidebar to navigate to specific modules.
                    </div>
                </div>
            </section>

            <!-- Dashboard -->
            <section id="dashboard">
                <div class="notion-h1">📊 Dashboard Overview</div>
                <p class="notion-text">Your command center for daily operations. Get a snapshot of what's happening right now.</p>
                
                <div class="notion-h2">Real-time Insights</div>
                <div class="row">
                    <div class="col-md-6">
                        <ul class="notion-list-ul">
                            <li><strong>Delayed Checkout:</strong> <span class="notion-code">Action Required</span> Rooms that have exceeded checkout time.</li>
                            <li><strong>Pending Check-In:</strong> Guests who should have arrived but haven't.</li>
                            <li><strong>Today's Booked:</strong> Total rooms occupied for the night.</li>
                        </ul>
                    </div>
                    <div class="col-md-6">
                        <ul class="notion-list-ul">
                            <li><strong>Available Rooms:</strong> Real-time vacancy count.</li>
                            <li><strong>Upcoming Check-In:</strong> Arrivals scheduled for the next 7 days.</li>
                            <li><strong>Active Bookings:</strong> Total live reservations in the system.</li>
                        </ul>
                    </div>
                </div>
            </section>

            <!-- Booking Management -->
            <section id="booking-management">
                <div class="notion-h1">📅 Booking Management</div>
                <p class="notion-text">The core of your hotel operations. Create, manage, and finalize guest reservations.</p>

                <div class="notion-h2">Creating a Booking</div>
                <p class="notion-text">Go to <strong>Booking -> Book Room</strong> to start a new reservation.</p>
                <div class="notion-table-wrapper">
                    <table class="notion-table">
                        <thead>
                            <tr>
                                <th>Step</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td data-label="Step"><strong>1. Search</strong></td>
                                <td data-label="Action">Select dates (Daily/Monthly) or time (Hourly). Choose Room Type to see availability.</td>
                            </tr>
                            <tr>
                                <td data-label="Step"><strong>2. Select Guest</strong></td>
                                <td data-label="Action">Choose an existing guest (search by mobile/email) or register a new one.</td>
                            </tr>
                            <tr>
                                <td data-label="Step"><strong>3. Payment</strong></td>
                                <td data-label="Action">Record initial payment (Cash, Card, Online). You can take partial payment now.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="notion-h2">Check-In & Key Handover</div>
                <div class="notion-callout blue">
                    <span class="notion-callout-icon">ℹ️</span>
                    <div class="notion-callout-content">
                        <strong>Important:</strong> You cannot handover keys before the check-in time.
                    </div>
                </div>
                <ol class="notion-list-ol">
                    <li>Go to <strong>Booking -> Today's Check-In</strong>.</li>
                    <li>Locate the booking.</li>
                    <li>Click the <strong>Key</strong> icon or "Handover Key" action.</li>
                    <li>The status changes to <strong>Active</strong>.</li>
                </ol>

                <div class="notion-h2">Managing Active Bookings</div>
                <p class="notion-text">For guests currently staying:</p>
                <ul class="notion-list-ul">
                    <li><strong>Add Extra Charges:</strong> Add spa, laundry, or damage charges via the "Extra Service" menu.</li>
                    <li><strong>Partial Payment:</strong> Record mid-stay payments via "Payment" tab.</li>
                    <li><strong>Merge Bookings:</strong> Combine multiple bookings (e.g., group stay) into one master invoice.</li>
                </ul>

                <div class="notion-h2">Check-Out Process</div>
                <p class="notion-text">Finalize the stay and settle accounts.</p>
                <ol class="notion-list-ol">
                    <li>Go to <strong>Booking -> Active Bookings</strong> or <strong>Today's Checkout</strong>.</li>
                    <li>Click <strong>Check Out</strong>.</li>
                    <li>Review the final bill (Room charges + Service + Restaurant + Taxes - Payments).</li>
                    <li>Collect remaining balance.</li>
                    <li>Confirm checkout. The room becomes "Dirty" for housekeeping.</li>
                </ol>
            </section>

            <!-- Room Management -->
            <section id="room-management">
                <div class="notion-h1">🔑 Room Management</div>
                
                <div class="notion-h2">Room Structure</div>
                <p class="notion-text">Organize your property inventory.</p>
                <div class="notion-table-wrapper">
                    <table class="notion-table">
                        <thead>
                            <tr>
                                <th>Component</th>
                                <th>Description</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td data-label="Component"><strong>Room Types</strong></td>
                                <td data-label="Description">Categories (e.g., Deluxe, Suite). Define base price, adult/child capacity, and amenities here.</td>
                            </tr>
                            <tr>
                                <td data-label="Component"><strong>Rooms</strong></td>
                                <td data-label="Description">Physical units (e.g., 101, 102). Each must belong to a Room Type.</td>
                            </tr>
                            <tr>
                                <td data-label="Component"><strong>Amenities</strong></td>
                                <td data-label="Description">Features like "WiFi", "AC", "Sea View". Assign these to Room Types.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>

            <!-- Events & Banquets -->
            <section id="events-banquets">
                <div class="notion-h1">🎉 Events & Banquets</div>
                <p class="notion-text">Complete management system for Banquets, Lawns, and Meeting Rooms.</p>

                <div class="notion-h2">Setup</div>
                <ol class="notion-list-ol">
                    <li><strong>Venues:</strong> Define your spaces (e.g., Grand Ballroom) with capacity, hourly/daily rates.</li>
                    <li><strong>Packages:</strong> Create F&B + Decor packages (e.g., Wedding Silver Package) with per-pax pricing.</li>
                </ol>

                <div class="notion-h2">BEO (Banquet Event Order) Workflow</div>
                <ol class="notion-list-ol">
                    <li><strong>Check Availability:</strong> Use the Calendar to ensure no overlapping bookings.</li>
                    <li><strong>Create Booking:</strong> Select Venue, Date, Time Slot, and expected guests.</li>
                    <li><strong>Add F&B/POS Items:</strong> Add extra items (e.g., Projector, Extra Snacks) directly to the event folio from the Restaurant POS.</li>
                    <li><strong>Invoicing:</strong> Generate a professional A4 BEO invoice. GST (usually 18%) is automatically calculated.</li>
                </ol>
            </section>

            <!-- Bar Operations -->
            <section id="bar-operations">
                <div class="notion-h1">🍸 Bar & Liquor Operations</div>
                <p class="notion-text">Manage liquor inventory, POS orders, and table service.</p>

                <div class="notion-h2">Liquor Inventory</div>
                <p class="notion-text">Add items specifying Volume (ml), ABV %, and Price. Stock is tracked in real-time.</p>

                <div class="notion-h2">Bar POS</div>
                <ul class="notion-list-ul">
                    <li>Place orders for tables or walk-ins.</li>
                    <li>Stock is automatically deducted when an order is placed.</li>
                    <li>If an order is cancelled, stock is restored.</li>
                    <li>Print 80mm thermal BOT (Bar Order Tickets) directly from the dashboard.</li>
                </ul>
            </section>

            <!-- Restaurant Management -->
            <section id="restaurant-management">
                <div class="notion-h1">🍽️ Restaurant & POS</div>
                <p class="notion-text">Complete food & beverage management system with integrated POS.</p>

                <div class="notion-h2">POS Operations</div>
                <p class="notion-text">Go to <strong>Restaurant -> POS</strong> to open the Point of Sale interface.</p>
                
                <div class="notion-h3">Taking an Order</div>
                <ol class="notion-list-ol">
                    <li><strong>Select Mode:</strong> Dine-in, Takeaway, or Room Delivery.</li>
                    <li><strong>Select Customer:</strong>
                        <ul class="notion-list-ul">
                            <li><em>Walk-in:</em> Enter name/number.</li>
                            <li><em>Hotel Guest:</em> Select active booking (Bill can be charged to room).</li>
                        </ul>
                    </li>
                    <li><strong>Add Items:</strong> Click items from the menu grid. Select variants (e.g., Small/Large) if available.</li>
                    <li><strong>Place Order:</strong> This sends the order to the Kitchen (KOT).</li>
                </ol>

                <div class="notion-callout green">
                    <span class="notion-callout-icon">💳</span>
                    <div class="notion-callout-content">
                        <strong>Charge to Room:</strong> For hotel guests, you can select "Charge to Room" to add the food bill to their final hotel invoice instead of collecting payment immediately.
                    </div>
                </div>

                <div class="notion-h2">Inventory Management</div>
                <p class="notion-text">Track ingredients and stock levels.</p>
                <ul class="notion-list-ul">
                    <li><strong>Purchase:</strong> Record stock coming from suppliers. Increases inventory.</li>
                    <li><strong>Consumption:</strong> Link ingredients to Menu Items. Selling a "Burger" automatically deducts "Bun" and "Patty" from stock.</li>
                    <li><strong>Adjustments:</strong> Manually correct stock for wastage or theft.</li>
                </ul>
            </section>

            <!-- Master Bill -->
            <section id="master-bill">
                <div class="notion-h1">🧾 Master Guest Ledger</div>
                <p class="notion-text">Unify guest charges across Hotel, Restaurant, and Bar into a single master invoice.</p>

                <div class="notion-h2">How to use "Charge to Room"</div>
                <ol class="notion-list-ol">
                    <li>When a hotel guest orders food or drinks at the Restaurant or Bar, select their active Room during checkout at the POS.</li>
                    <li>The order status becomes <strong>"Room Charge"</strong>.</li>
                    <li>During Hotel Checkout, the system automatically pulls all Room Charges, Extra Services, unpaid Restaurant orders, and unpaid Bar orders.</li>
                    <li>A single, consolidated Master Invoice is generated for the guest to pay.</li>
                </ol>
            </section>

            <!-- Resort Management -->
            <section id="resort-management">
                <div class="notion-h1">🏖️ Resort Management</div>
                <p class="notion-text">Manage large-scale multi-night bookings, spa services, and outdoor activities.</p>

                <div class="notion-h2">Activity Booking</div>
                <ul class="notion-list-ul">
                    <li>Create custom activities (e.g., Scuba Diving, Safari, Spa Session) with capacity limits and time slots.</li>
                    <li><strong>Charge to Room:</strong> If a guest books an activity, you can charge it directly to their hotel room instead of taking immediate payment.</li>
                </ul>
            </section>

            <!-- Day Shift -->
            <section id="day-shift">
                <div class="notion-h1">🌅 Day Shift Management</div>
                <p class="notion-text">Control your cash flow by opening and closing daily shifts.</p>

                <div class="notion-h2">Workflow</div>
                <ol class="notion-list-ol">
                    <li><strong>Open Shift:</strong> At the start of the day, declare your <strong>Opening Balance</strong> (cash in drawer).</li>
                    <li><strong>Operations:</strong> Process payments throughout the day.</li>
                    <li><strong>Close Shift:</strong> At the end of the day, declare your <strong>Closing Balance</strong>. The system will calculate the expected cash based on recorded transactions.</li>
                </ol>

                <div class="notion-callout yellow">
                    <span class="notion-callout-icon">⚠️</span>
                    <div class="notion-callout-content">
                        <strong>Discrepancies:</strong> If the Closing Balance doesn't match the Expected Balance, check for missing receipts or unrecorded expenses.
                    </div>
                </div>
            </section>

            <!-- Housekeeping -->
            <section id="housekeeping">
                <div class="notion-h1">🧹 Housekeeping</div>
                <p class="notion-text">Maintain room hygiene and track cleaning tasks.</p>

                <div class="notion-h2">Workflow</div>
                <ol class="notion-list-ol">
                    <li><strong>Dirty Status:</strong> When a guest checks out, the room automatically becomes "Dirty".</li>
                    <li><strong>Assign Task:</strong> Create a cleaning task and assign it to a housekeeper.</li>
                    <li><strong>Cleaning:</strong> Housekeeper cleans the room and marks the task "Completed".</li>
                    <li><strong>Clean Status:</strong> The room status updates to "Clean", making it available for new bookings.</li>
                </ol>

                <div class="notion-h2">Consumables</div>
                <p class="notion-text">Track items used during cleaning (e.g., Soap, Shampoo). These are deducted from the main inventory when a cleaning task is completed.</p>
            </section>

            <!-- Maintenance -->
            <section id="maintenance">
                <div class="notion-h1">🛠️ Maintenance</div>
                <p class="notion-text">Track repairs and reported issues.</p>

                <div class="notion-h2">Ticket Lifecycle</div>
                <div class="notion-table-wrapper">
                    <table class="notion-table">
                        <thead>
                            <tr>
                                <th>Status</th>
                                <th>Meaning</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td data-label="Status"><span class="notion-code">Open</span></td>
                                <td data-label="Meaning">Issue reported but not yet addressed.</td>
                            </tr>
                            <tr>
                                <td data-label="Status"><span class="notion-code">In Progress</span></td>
                                <td data-label="Meaning">Staff is currently working on the fix.</td>
                            </tr>
                            <tr>
                                <td data-label="Status"><span class="notion-code">Resolved</span></td>
                                <td data-label="Meaning">Work is done, awaiting verification.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>

            <!-- Demand Pricing -->
            <section id="demand-pricing">
                <div class="notion-h1">📈 Demand Pricing</div>
                <p class="notion-text">Dynamic pricing engine to maximize revenue.</p>
                
                <div class="notion-h2">How it Works</div>
                <p class="notion-text">The system automatically adjusts room rates based on rules you define.</p>
                
                <div class="notion-table-wrapper">
                    <table class="notion-table">
                        <thead>
                            <tr>
                                <th>Trigger</th>
                                <th>Example Rule</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td data-label="Trigger"><strong>Occupancy</strong></td>
                                <td data-label="Example">If occupancy > 80%, increase price by 15%.</td>
                            </tr>
                            <tr>
                                <td data-label="Trigger"><strong>Booking Velocity</strong></td>
                                <td data-label="Example">If 5 bookings received in last hour, increase price by $10.</td>
                            </tr>
                            <tr>
                                <td data-label="Trigger"><strong>Seasonal</strong></td>
                                <td data-label="Example">From Dec 20 to Jan 5, increase base price by 50%.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>

            <!-- Inventory -->
            <section id="inventory">
                <div class="notion-h1">📦 Inventory Management</div>
                <p class="notion-text">Centralized stock management for Housekeeping, Maintenance, and General items.</p>

                <div class="notion-h2">Stock Flow</div>
                <ul class="notion-list-ul">
                    <li><strong>Suppliers:</strong> Manage vendor profiles.</li>
                    <li><strong>Purchase:</strong> Add stock via Purchase Orders. Requires Supplier selection.</li>
                    <li><strong>Distribution:</strong> Issue stock to departments (e.g., issuing "Towels" to "Gym").</li>
                </ul>
            </section>

            <!-- HRM -->
            <section id="hrm-management">
                <div class="notion-h1">👥 HRM & Payroll</div>
                
                <div class="notion-h2">Employee Management</div>
                <ul class="notion-list-ul">
                    <li><strong>Departments:</strong> Organize staff (e.g., Front Desk, Kitchen).</li>
                    <li><strong>Designations:</strong> Define roles (e.g., Chef, Receptionist).</li>
                    <li><strong>Attendance:</strong> Track daily check-in/out times.</li>
                </ul>

                <div class="notion-h2">Payroll</div>
                <p class="notion-text">Auto-calculate salaries based on:</p>
                <div class="notion-code">Net Salary = Basic Pay + Allowances - Deductions</div>
            </section>

            <!-- Parking -->
            <section id="parking-management">
                <div class="notion-h1">🚗 Parking Management</div>
                
                <div class="notion-h2">Setup</div>
                <ol class="notion-list-ol">
                    <li><strong>Create Zones:</strong> Define areas (e.g., "Basement A", "VIP Lot").</li>
                    <li><strong>Add Slots:</strong> Create numbered slots within zones.</li>
                    <li><strong>Assign Vehicle Types:</strong> Specify if a slot is for Car, Bike, or Bus.</li>
                </ol>
                
                <div class="notion-h2">Operations</div>
                <p class="notion-text">When a vehicle arrives, assign it to a slot. The system tracks parked duration and can calculate parking fees if configured.</p>
            </section>

             <!-- Reports & Settings -->
             <section id="reports-analytics">
                <div class="notion-h1">📊 Reports & Analytics</div>
                <p class="notion-text">Gain insights into your business performance.</p>
                
                <ul class="notion-list-ul">
                    <li><strong>Booking Report:</strong> History of all reservations.</li>
                    <li><strong>Payment Report:</strong> Financial log of all income.</li>
                    <li><strong>Expense Report:</strong> Track operational costs.</li>
                </ul>
            </section>

            <!-- Vendor Onboarding -->
            <section id="vendor-onboarding">
                <div class="notion-h1">🏢 Subscriptions & Add-ons</div>
                <p class="notion-text">Customize your HMS experience by purchasing exact modules you need.</p>
                
                <div class="notion-h2">Business Modes (Modules)</div>
                <ul class="notion-list-ul">
                    <li>Available modules: <strong>Hotel</strong>, <strong>Restaurant</strong>, <strong>Bar</strong>, <strong>Banquet</strong>, and <strong>Resort</strong>.</li>
                    <li>You can purchase new modules dynamically from the <strong>Subscription</strong> menu. The dashboard, sidebar, and reports will instantly update to show the features you purchased.</li>
                    <li>You can also configure your own <strong>Payment Gateways</strong> (PayU, Cashfree, UPI, Bank Transfer) directly in the app.</li>
                </ul>

                <div class="notion-h2">Document Upload (KYC)</div>
                <p class="notion-text">Depending on your selected modes, you may need to upload specific licenses (e.g., FSSAI for Restaurant, Liquor License for Bar, GST Certificate). Manage these via the KYC menu.</p>
            </section>

            <section id="system-settings">
                <div class="notion-h1">⚙️ System Settings</div>
                <p class="notion-text">Configure global parameters.</p>
                <ul class="notion-list-ul">
                    <li><strong>General Settings:</strong> Site name, currency, timezone.</li>
                    <li><strong>Logo & Favicon:</strong> Branding assets.</li>
                    <li><strong>Email Configuration:</strong> SMTP settings for system emails.</li>
                </ul>
            </section>

            <!-- System Updates -->
            <section id="system-updates">
                <div class="notion-h1">📢 System Updates</div>
                <p class="notion-text">Stay informed about the latest features and improvements.</p>
                
                <div class="notion-h2">Changelog & What's New</div>
                <p class="notion-text">The system now features an enhanced <strong>Rich Text Changelog</strong> viewer. When new updates are released, you will see:</p>
                <ul class="notion-list-ul">
                    <li><strong>Popup Notifications:</strong> Critical updates appear as a popup upon login.</li>
                    <li><strong>Detailed Formatting:</strong> View changes with full formatting, including lists, links, and code snippets.</li>
                    <li><strong>Categorized Updates:</strong> Changes are clearly split into Added, Fixed, Improved, Technical, and Business Impact sections.</li>
                </ul>
            </section>

            <div style="height: 100px;"></div> <!-- Spacer -->
        </div>
    </div>
</div>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intro.js/7.2.0/introjs.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/intro.js/7.2.0/intro.min.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const menuToggle = document.getElementById('menuToggle');
        const sidebar = document.getElementById('notionSidebar');
        const overlay = document.getElementById('sidebarOverlay');
        const navItems = document.querySelectorAll('.notion-nav-item');

        function toggleSidebar() {
            sidebar.classList.toggle('open');
            overlay.classList.toggle('open');
        }

        menuToggle.addEventListener('click', toggleSidebar);
        overlay.addEventListener('click', toggleSidebar);

        // Close sidebar when clicking a link on mobile
        navItems.forEach(item => {
            item.addEventListener('click', () => {
                if (window.innerWidth <= 768) {
                    toggleSidebar();
                }
                
                // Active state handling
                navItems.forEach(nav => nav.classList.remove('active'));
                item.classList.add('active');
            });
        });

        // Scroll spy for active section
        const sections = document.querySelectorAll('section');
        const navLinks = document.querySelectorAll('.notion-nav-item');
        
        window.addEventListener('scroll', () => {
            let current = '';
            const offset = 100; // Adjust for header/padding

            sections.forEach(section => {
                const sectionTop = section.offsetTop;
                const sectionHeight = section.clientHeight;
                if (pageYOffset >= (sectionTop - offset)) {
                    current = '#' + section.getAttribute('id');
                }
            });

            navLinks.forEach(link => {
                link.classList.remove('active');
                if (link.getAttribute('href') === current) {
                    link.classList.add('active');
                }
            });
        });

        // Start Intro.js Tour if requested
        const startTourBtn = document.getElementById('start-tour');
        if (startTourBtn) {
            startTourBtn.addEventListener('click', function() {
                introJs().setOptions({
                    steps: [
                        {
                            element: document.querySelector('#intro'),
                            title: 'Welcome to the New Update!',
                            intro: 'Let us show you around the new Multi-Business features we have added in v3.3.0.',
                            position: 'bottom'
                        },
                        {
                            element: document.querySelector('#nav-master-bill'),
                            title: 'Unified Master Billing',
                            intro: 'Learn how to charge Bar, Banquet, and Resort bills directly to a Hotel Room!',
                            position: 'right'
                        },
                        {
                            element: document.querySelector('#nav-resort'),
                            title: 'Resort Management',
                            intro: 'Check out the new Resort features, including activity bookings and Spa services.',
                            position: 'right'
                        },
                        {
                            element: document.querySelector('#vendor-onboarding'),
                            title: 'Subscriptions & Gateways',
                            intro: 'You can now dynamically purchase add-ons and configure your own Payment Gateways (PayU, Cashfree, UPI, Bank Transfer) directly in the app!',
                            position: 'top'
                        }
                    ],
                    showProgress: true,
                    showBullets: false,
                    doneLabel: 'End Tour'
                }).start();
            });
        }
    });
</script>
@endsection
