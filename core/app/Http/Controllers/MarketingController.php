<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MarketingController extends Controller
{
    private function pageData(string $key): array
    {
        $pages = [
            'hotel-management' => [
                'title' => 'Hotel Management',
                'eyebrow' => 'Hotel Operations',
                'hero' => 'Control Rooms, Rates, Guests — In One System.',
                'sub' => 'Run daily, hourly, and monthly bookings with automated check‑in, KYC, housekeeping workflows, and revenue reporting.',
                'features' => [
                    ['title' => 'Daily / Hourly / Monthly Bookings', 'desc' => 'Support multiple booking models with availability control, date/time selection, and rate calculation per stay type.'],
                    ['title' => 'Room & Room Type Management', 'desc' => 'Create room types, add rooms, set pricing, seasonal rates, and availability rules per property.'],
                    ['title' => 'Guest KYC & History', 'desc' => 'Capture ID details, maintain guest records, and access booking history quickly for repeat guests.'],
                    ['title' => 'Check‑in / Check‑out Automation', 'desc' => 'Streamline front desk operations with faster allocation, billing consolidation, and checkout processing.'],
                    ['title' => 'Housekeeping Tasks', 'desc' => 'Assign tasks to staff, track status, and use checklists to ensure consistent room readiness.'],
                    ['title' => 'Maintenance Requests', 'desc' => 'Log issues, set severity, track ticket status, and keep rooms operational with clear ownership.'],
                    ['title' => 'Parking Management', 'desc' => 'Manage zones, slots, vehicle entry/exit, fees, and history for a smooth guest experience.'],
                    ['title' => 'Staff & HRM', 'desc' => 'Departments, positions, attendance, leave, payroll, and duty rosters to run your team reliably.'],
                    ['title' => 'Vendor Website & Booking', 'desc' => 'Control website settings, pages, sliders, and allow guest booking when enabled.'],
                    ['title' => 'Reports & Analytics', 'desc' => 'Track revenue, occupancy, booking trends, and operational KPIs to improve profitability.'],
                ],
                'benefits' => [
                    ['title' => 'Higher Occupancy', 'desc' => 'Better availability control and faster booking flow reduces lost bookings.'],
                    ['title' => 'Less Revenue Leakage', 'desc' => 'Unified billing and tracked services ensure every charge is captured.'],
                    ['title' => 'Faster Operations', 'desc' => 'Automation reduces manual work at the front desk and back office.'],
                    ['title' => 'Better Guest Experience', 'desc' => 'Faster check‑in, clear billing, and reliable service workflows.'],
                ],
            ],
            'restaurant-pos' => [
                'title' => 'Restaurant POS',
                'eyebrow' => 'Restaurant & Kitchen',
                'hero' => 'Fast POS. Instant KOT. Smooth Service.',
                'sub' => 'Run dine‑in, takeaway, room service, and kitchen operations with live order status and revenue tracking.',
                'features' => [
                    ['title' => 'Table & Area Management', 'desc' => 'Create restaurant areas and tables to manage dine‑in operations cleanly.'],
                    ['title' => 'POS Billing', 'desc' => 'Quick billing with taxes, discounts, and multiple payment options.'],
                    ['title' => 'Kitchen Order Tickets (KOT)', 'desc' => 'Auto-generate KOTs and track kitchen status to reduce delays.'],
                    ['title' => 'Menu Management', 'desc' => 'Categories, items, variants, and pricing in one place.'],
                    ['title' => 'Inventory Items & Movements', 'desc' => 'Track stock, purchases, usage, and movements to reduce wastage.'],
                    ['title' => 'Wastage & Damage Logs', 'desc' => 'Record wastage/damage to understand leakage and enforce controls.'],
                    ['title' => 'Returns & Adjustments', 'desc' => 'Handle returns and corrections without losing reporting accuracy.'],
                    ['title' => 'Order Payments', 'desc' => 'Capture payments and keep order-level accounting clean.'],
                    ['title' => 'Outlet Reporting', 'desc' => 'Understand best-selling items, peak hours, and outlet performance.'],
                    ['title' => 'Multi‑Outlet Control', 'desc' => 'Run multiple restaurant outlets under the same vendor account.'],
                ],
                'benefits' => [
                    ['title' => 'Faster Table Turnover', 'desc' => 'Instant KOT and efficient service improves throughput.'],
                    ['title' => 'Reduced Wastage', 'desc' => 'Inventory tracking highlights leakage and prevents loss.'],
                    ['title' => 'Accurate Reporting', 'desc' => 'Clean order-level data means better decisions and planning.'],
                    ['title' => 'Consistent Operations', 'desc' => 'Standardized menu and processes across outlets.'],
                ],
            ],
            'bar-system' => [
                'title' => 'Bar System',
                'eyebrow' => 'Bar & Lounge',
                'hero' => 'Track Every Pour. Control Every Bottle.',
                'sub' => 'Run bar billing with tight inventory control and reporting designed to reduce shrinkage and improve margins.',
                'features' => [
                    ['title' => 'Bar Billing Workflow', 'desc' => 'Maintain accurate billing flow aligned with bar operations.'],
                    ['title' => 'Inventory Control', 'desc' => 'Track stock, consumption, and balance to reduce leakage.'],
                    ['title' => 'Purchase & Stock Logs', 'desc' => 'Record procurement and monitor stock movement across periods.'],
                    ['title' => 'Wastage & Breakage Tracking', 'desc' => 'Capture losses with accountability and audit trails.'],
                    ['title' => 'Brand-wise Performance', 'desc' => 'See which brands drive profit and optimize your bar menu.'],
                    ['title' => 'Staff Accountability', 'desc' => 'Track shift-wise performance and reduce pilferage.'],
                    ['title' => 'Pricing Consistency', 'desc' => 'Keep rates consistent across outlets while allowing outlet-specific controls.'],
                    ['title' => 'Unified Billing', 'desc' => 'Link bar charges to room bills or event bills when applicable.'],
                    ['title' => 'Compliance-ready Reports', 'desc' => 'Maintain structured records for audits and internal controls.'],
                    ['title' => 'Multi‑Outlet Bars', 'desc' => 'Operate multiple bar counters with central visibility.'],
                ],
                'benefits' => [
                    ['title' => 'Lower Shrinkage', 'desc' => 'Tight stock control reduces loss and improves margins.'],
                    ['title' => 'Better Pricing Decisions', 'desc' => 'Brand-level performance helps refine your menu and pricing.'],
                    ['title' => 'Cleaner Audits', 'desc' => 'Structured logs make stock reconciliation easier.'],
                    ['title' => 'Higher Profitability', 'desc' => 'Less leakage + better sales focus improves gross profit.'],
                ],
            ],
            'banquet-events' => [
                'title' => 'Banquet & Events',
                'eyebrow' => 'Events & Venues',
                'hero' => 'Book Slots, Manage Events, Bill Seamlessly.',
                'sub' => 'Manage banquet halls and lawns with availability, event details, packages, deposits, and clear invoicing.',
                'features' => [
                    ['title' => 'Venue & Slot Booking', 'desc' => 'Track date-wise availability and avoid double bookings across venues.'],
                    ['title' => 'Event Details & Guest Count', 'desc' => 'Store event type, guest count, and special notes for operations.'],
                    ['title' => 'Packages & Pricing', 'desc' => 'Offer packages and manage pricing that fits your business.'],
                    ['title' => 'Deposit & Payment Tracking', 'desc' => 'Track deposits and balances for each booking.'],
                    ['title' => 'Service Add‑ons', 'desc' => 'Add catering, decor, or other add-ons and keep billing clean.'],
                    ['title' => 'Unified Invoice', 'desc' => 'Combine venue + services with transparent invoices.'],
                    ['title' => 'Operational Notes', 'desc' => 'Share required details across teams for smooth execution.'],
                    ['title' => 'Multi‑Venue Management', 'desc' => 'Run multiple halls/lawns with one admin panel.'],
                    ['title' => 'Reporting', 'desc' => 'Measure revenue per venue, seasonality, and booking conversion.'],
                    ['title' => 'Customer Communication', 'desc' => 'Keep booking info clear so the customer experience stays strong.'],
                ],
                'benefits' => [
                    ['title' => 'Fewer Booking Conflicts', 'desc' => 'Clear availability prevents double-booking.'],
                    ['title' => 'Higher Event Revenue', 'desc' => 'Packages and add-ons help increase average booking value.'],
                    ['title' => 'Smoother Execution', 'desc' => 'Operational notes and checklists reduce last-minute chaos.'],
                    ['title' => 'Cleaner Payments', 'desc' => 'Deposit and balance tracking improves cashflow visibility.'],
                ],
            ],
            'resort-management' => [
                'title' => 'Resort Management',
                'eyebrow' => 'Resorts & Clubs',
                'hero' => 'Multi‑Property Control. Resort‑Level Experience.',
                'sub' => 'Manage rooms, facilities, restaurants, events, and staff operations across properties with one unified system.',
                'features' => [
                    ['title' => 'Multi‑Property Dashboard', 'desc' => 'Central overview for properties with outlet-wise control where needed.'],
                    ['title' => 'Room & Booking Management', 'desc' => 'Handle daily/hourly/monthly bookings with availability tracking.'],
                    ['title' => 'Restaurant & Bar Modules', 'desc' => 'Run POS and bar inventory under the same resort account.'],
                    ['title' => 'Events & Banquets', 'desc' => 'Book venues and manage event operations from the same platform.'],
                    ['title' => 'Housekeeping & Maintenance', 'desc' => 'Keep rooms and facilities ready with staff workflows.'],
                    ['title' => 'Staff Management', 'desc' => 'Attendance, leave, payroll, and duty rosters for operational discipline.'],
                    ['title' => 'Guest Profiles', 'desc' => 'Centralized guest history improves repeat conversion.'],
                    ['title' => 'Unified Billing', 'desc' => 'Combine all charges into transparent invoices.'],
                    ['title' => 'Reports & Analytics', 'desc' => 'Track occupancy, revenue, outlet performance, and staff KPIs.'],
                    ['title' => 'Scalable Setup', 'desc' => 'Add new properties and outlets without changing your workflow.'],
                ],
                'benefits' => [
                    ['title' => 'Better Guest Retention', 'desc' => 'Smooth operations create premium guest experiences.'],
                    ['title' => 'More Upsells', 'desc' => 'Unified billing makes it easier to sell add-ons across outlets.'],
                    ['title' => 'Central Visibility', 'desc' => 'One dashboard for multiple properties helps you scale confidently.'],
                    ['title' => 'Operational Discipline', 'desc' => 'Standardized workflows reduce daily chaos.'],
                ],
            ],
            'mobile-app' => [
                'title' => 'Mobile App',
                'eyebrow' => 'Flutter App',
                'hero' => 'Your Business, In Your Pocket.',
                'sub' => 'Run daily operations from mobile — bookings, kitchen updates, housekeeping tasks, maintenance, and quick insights.',
                'features' => [
                    ['title' => 'Real‑Time Dashboard', 'desc' => 'Track high-level KPIs and operational updates from anywhere.'],
                    ['title' => 'Bookings & Requests', 'desc' => 'View and manage booking requests, history, and guest details.'],
                    ['title' => 'Housekeeping Tasks', 'desc' => 'Staff can receive tasks, update status, and follow checklists on mobile.'],
                    ['title' => 'Kitchen Workflow', 'desc' => 'Update order statuses and reduce delays with live order handling.'],
                    ['title' => 'Maintenance Tickets', 'desc' => 'Create tickets, track severity, and close issues from the field.'],
                    ['title' => 'Parking Operations', 'desc' => 'Track entries/exits and history quickly during peak times.'],
                    ['title' => 'Notifications', 'desc' => 'Get timely updates for important operational events.'],
                    ['title' => 'Secure Access', 'desc' => 'Role-based access for owners, staff, and guests.'],
                    ['title' => 'Vendor Website Controls', 'desc' => 'Manage website essentials (where enabled) without desktop dependency.'],
                    ['title' => 'Faster Decision Making', 'desc' => 'Act on live data rather than waiting for end-of-day reports.'],
                ],
                'benefits' => [
                    ['title' => 'Operate Anywhere', 'desc' => 'Stay in control even when you’re away from the property.'],
                    ['title' => 'Faster Response', 'desc' => 'React to issues quickly and reduce downtime.'],
                    ['title' => 'Better Team Execution', 'desc' => 'Clear task assignments and statuses improve reliability.'],
                    ['title' => 'Higher Guest Satisfaction', 'desc' => 'Faster service resolution drives better reviews.'],
                ],
            ],
            'analytics-dashboard' => [
                'title' => 'Analytics Dashboard',
                'eyebrow' => 'Insights & Reporting',
                'hero' => 'See What’s Working. Fix What’s Not.',
                'sub' => 'Dashboards for owners, guests, and resellers — track bookings, revenue, commissions, and operational performance.',
                'features' => [
                    ['title' => 'Owner Performance KPIs', 'desc' => 'Track occupancy, revenue, outlet performance, and service efficiency.'],
                    ['title' => 'Booking Trends', 'desc' => 'Understand seasonality, demand, and cancellation patterns.'],
                    ['title' => 'Restaurant & Bar Reports', 'desc' => 'Analyze item performance and inventory usage to improve margins.'],
                    ['title' => 'Staff & HR Insights', 'desc' => 'Attendance, payroll totals, and staff productivity signals.'],
                    ['title' => 'Guest History & Spend', 'desc' => 'See repeat guests and spending behavior to improve retention.'],
                    ['title' => 'Reseller Analytics', 'desc' => 'Track referral performance, commission earnings, and payout history.'],
                    ['title' => 'Outlet‑Wise Breakdown', 'desc' => 'Compare outlets side-by-side for growth decisions.'],
                    ['title' => 'Operational Exceptions', 'desc' => 'Spot pending tasks, open tickets, and bottlenecks quickly.'],
                    ['title' => 'Export‑Friendly Data', 'desc' => 'Structured data helps finance teams with reconciliation.'],
                    ['title' => 'Decision‑Ready Views', 'desc' => 'Less noise, more signal — dashboards built for business owners.'],
                ],
                'benefits' => [
                    ['title' => 'Better Decisions', 'desc' => 'Use real data to guide pricing, staffing, and marketing.'],
                    ['title' => 'Faster Growth', 'desc' => 'Identify what performs best and scale it across outlets.'],
                    ['title' => 'Higher Profit Margins', 'desc' => 'Inventory and sales analytics reduce waste and increase margin.'],
                    ['title' => 'Stronger Accountability', 'desc' => 'Visibility improves team performance and discipline.'],
                ],
            ],
            'about' => [
                'title' => 'About PixelGo',
                'eyebrow' => 'Company',
                'hero' => 'Built for Hospitality Teams That Want Control.',
                'sub' => 'PixelGo HMS helps vendors run hotels, restaurants, bars, resorts, and banquets through one unified operating system.',
                'features' => [
                    ['title' => 'One Platform, Many Businesses', 'desc' => 'Run multiple business models and outlets under one account.'],
                    ['title' => 'Designed for Indian Hospitality', 'desc' => 'Built for operational realities: multi-outlet billing, staff workflows, and rapid service.'],
                    ['title' => 'Operational + Growth Focused', 'desc' => 'Not just software — a system that improves execution and performance.'],
                ],
                'benefits' => [
                    ['title' => 'Reliable Operations', 'desc' => 'Standardize workflows and reduce day-to-day chaos.'],
                    ['title' => 'Revenue Protection', 'desc' => 'Track every charge across modules.'],
                    ['title' => 'Scalable Growth', 'desc' => 'Add outlets and expand confidently.'],
                ],
            ],
            'mission' => [
                'title' => 'Our Mission',
                'eyebrow' => 'Company',
                'hero' => 'Make Hospitality Businesses Easier to Run — and Easier to Grow.',
                'sub' => 'We build systems that reduce complexity, prevent leakage, and help vendors deliver consistently great guest experiences.',
                'features' => [
                    ['title' => 'Operational Simplicity', 'desc' => 'Reduce manual work and streamline workflows across teams.'],
                    ['title' => 'Revenue Visibility', 'desc' => 'Make revenue capture and reporting transparent across outlets.'],
                    ['title' => 'Customer‑First Experience', 'desc' => 'Enable teams to deliver better service with less friction.'],
                ],
                'benefits' => [
                    ['title' => 'Better Guest Outcomes', 'desc' => 'Faster operations means better reviews and retention.'],
                    ['title' => 'Better Business Outcomes', 'desc' => 'More control and analytics means smarter growth.'],
                ],
            ],
            'careers' => [
                'title' => 'Careers',
                'eyebrow' => 'Company',
                'hero' => 'Build the Future of Hospitality Tech.',
                'sub' => 'Join a team building systems that power hotels, restaurants, bars, resorts, and banquet businesses.',
                'features' => [
                    ['title' => 'Meaningful Problems', 'desc' => 'Solve real operational challenges for real businesses.'],
                    ['title' => 'Product Culture', 'desc' => 'Build with craft, iterate with feedback, ship with quality.'],
                    ['title' => 'Growth & Ownership', 'desc' => 'Take ownership and grow with the platform.'],
                ],
                'benefits' => [
                    ['title' => 'Learn Fast', 'desc' => 'Work across product and operations domains.'],
                    ['title' => 'Ship Impact', 'desc' => 'Your work shows up in real workflows daily.'],
                ],
                'cta' => ['label' => 'Email Your Resume', 'href' => 'mailto:careers@pixelgo.in'],
            ],
            'partner-program' => [
                'title' => 'Partner Program',
                'eyebrow' => 'Partners',
                'hero' => 'Help Vendors Grow. Earn With Them.',
                'sub' => 'Partner with PixelGo to onboard vendors and earn recurring commissions as they scale.',
                'features' => [
                    ['title' => 'Reseller Dashboard', 'desc' => 'Track referrals, commissions, and payouts.'],
                    ['title' => 'Transparent Earnings', 'desc' => 'Clear commission visibility and payout history.'],
                    ['title' => 'Sales Enablement', 'desc' => 'Assets and support to help you close faster.'],
                    ['title' => 'Long-Term Growth', 'desc' => 'Earn as your referred vendors expand outlets and modules.'],
                ],
                'benefits' => [
                    ['title' => 'Recurring Income', 'desc' => 'Earn on vendor renewals and growth.'],
                    ['title' => 'Trusted Product', 'desc' => 'Sell a system built for real hospitality operations.'],
                ],
                'cta' => ['label' => 'Register as Reseller', 'href' => '__URL_RESELLER_REGISTER__'],
            ],
            'features' => [
                // E12 fix (2026-11-27): /features 404d because no route or
                // pageData entry existed for it (the homepage only has a
                // #feature anchor section). Restored as a real page that
                // aggregates the feature lists of every module below.
                'title' => 'Features',
                'eyebrow' => 'Platform',
                'hero' => 'Every Feature Your Hotel Needs — In One System.',
                'sub' => 'Rooms, restaurant POS, bar, banquets, resorts, mobile app and analytics, built for Indian multi-outlet properties.',
                'features' => [
                    ['title' => 'Hotel Management', 'desc' => 'Daily, hourly and monthly bookings, room types, guest KYC, check-in and check-out automation, housekeeping and maintenance.'],
                    ['title' => 'Restaurant POS', 'desc' => 'Table and area management, POS billing, kitchen order tickets, menu, inventory, wastage logs and outlet reporting.'],
                    ['title' => 'Bar System', 'desc' => 'Bar billing with tight inventory control, purchase and stock logs, wastage and breakage tracking, and brand-wise performance.'],
                    ['title' => 'Banquet & Events', 'desc' => 'Venue booking, packages, decoration pricing, BEO and event billing in one flow.'],
                    ['title' => 'Resort Management', 'desc' => 'Resort packages, activities and bookings alongside rooms, with unified billing.'],
                    ['title' => 'Mobile App', 'desc' => 'Staff app for housekeeping, waiter orders and offline KOT sync, plus the guest booking app.'],
                    ['title' => 'Analytics Dashboard', 'desc' => 'Revenue, occupancy, booking trends and operational KPIs across every outlet.'],
                    ['title' => 'Staff & HRM', 'desc' => 'Departments, positions, attendance, leave, payroll and duty rosters to run your team reliably.'],
                    ['title' => 'Vendor Website & Booking', 'desc' => 'Control website settings, pages, sliders, and allow guest booking when enabled.'],
                    ['title' => 'Reports & Billing', 'desc' => 'GST reports, unified billing, deposits, withdrawals and payment gateway support.'],
                ],
                'benefits' => [
                    ['title' => 'Higher Occupancy', 'desc' => 'Better availability control and faster booking flow reduces lost bookings.'],
                    ['title' => 'Less Revenue Leakage', 'desc' => 'Unified billing and tracked services ensure every charge is captured.'],
                    ['title' => 'Faster Operations', 'desc' => 'Automation reduces manual work at the front desk and back office.'],
                    ['title' => 'Better Guest Experience', 'desc' => 'Faster check-in, clear billing, and reliable service workflows.'],
                ],
            ],
            'support-center' => [
                'title' => 'Support Center',
                'eyebrow' => 'Support',
                'hero' => 'Help When You Need It.',
                'sub' => 'Create tickets, get guidance, and keep your operations running smoothly.',
                'features' => [
                    ['title' => 'Ticket System', 'desc' => 'Raise issues and track status with clear communication.'],
                    ['title' => 'Operational Guidance', 'desc' => 'Get help configuring workflows for your business model.'],
                    ['title' => 'Best Practices', 'desc' => 'Learn recommended setups for rooms, POS, inventory, and staff roles.'],
                    ['title' => 'Reliable Response', 'desc' => 'We focus on clarity, resolution, and repeat prevention.'],
                ],
                'benefits' => [
                    ['title' => 'Less Downtime', 'desc' => 'Quick fixes keep revenue operations running.'],
                    ['title' => 'Better Adoption', 'desc' => 'Guidance helps teams use the system correctly.'],
                ],
                'cta' => ['label' => 'Contact Support', 'href' => '__URL_CONTACT__'],
            ],
        ];

        abort_unless(isset($pages[$key]), 404);
        return $pages[$key];
    }


    /** No-cache headers — same reason as SiteController@index (2026-11-10):
     * these pages are single self-contained responses (CSS+JS inlined)
     * served over a flaky tunnel to phones; never let a proxy/browser
     * cache serve a stale copy again. */
    private function noCache($view, $data = [])
    {
        return response()->view($view, $data)
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0')
            ->header('Pragma', 'no-cache')
            ->header('Expires', '0');
    }

    /**
     * Inline a Mistral photo as a base64 data URI so the page makes zero
     * separate image requests (the free tunnel drops them on slow phone
     * connections and the images render broken). Files on disk are the
     * source of truth; result is cached per request. Falls back to the
     * plain URL if the file is ever missing.
     */
    private function mistralDataUri(string $file): string
    {
        static $cache = [];
        if (!isset($cache[$file])) {
            $path = public_path('assets/templates/basic/mistral/images/' . $file);
            $cache[$file] = is_file($path)
                ? 'data:image/jpeg;base64,' . base64_encode(file_get_contents($path))
                : '/assets/templates/basic/mistral/images/' . $file;
        }
        return $cache[$file];
    }

    public function show(string $key)
    {

        if ($key === 'support-center') {
            $pageTitle = 'Support Center';
            return $this->noCache('Template::marketing.support_center', compact('pageTitle'));
        }

        $page = $this->pageData($key);
        $pageTitle = $page['title'];

        $images = [
            'hotel-management' => [
                'hero' => $this->mistralDataUri('img2.jpeg'),
                'mid' => $this->mistralDataUri('img4.jpeg'),
            ],
            'restaurant-pos' => [
                'hero' => $this->mistralDataUri('img1.jpeg'),
                'mid' => $this->mistralDataUri('img5.jpeg'),
            ],
            'bar-system' => [
                'hero' => $this->mistralDataUri('img1.jpeg'),
                'mid' => $this->mistralDataUri('img5.jpeg'),
            ],
            'banquet-events' => [
                'hero' => $this->mistralDataUri('img1.jpeg'),
                'mid' => $this->mistralDataUri('img2.jpeg'),
            ],
            'resort-management' => [
                'hero' => $this->mistralDataUri('img2.jpeg'),
                'mid' => $this->mistralDataUri('img4.jpeg'),
            ],
            'mobile-app' => [
                'hero' => $this->mistralDataUri('img5.jpeg'),
                'mid' => $this->mistralDataUri('img4.jpeg'),
            ],
            'analytics-dashboard' => [
                'hero' => $this->mistralDataUri('img5.jpeg'),
                'mid' => $this->mistralDataUri('img4.jpeg'),
            ],
            'about' => [
                'hero' => $this->mistralDataUri('img2.jpeg'),
                'mid' => $this->mistralDataUri('img4.jpeg'),
            ],
            'mission' => [
                'hero' => $this->mistralDataUri('img4.jpeg'),
                'mid' => $this->mistralDataUri('img5.jpeg'),
            ],
            'careers' => [
                'hero' => $this->mistralDataUri('img4.jpeg'),
                'mid' => $this->mistralDataUri('img5.jpeg'),
            ],
            'partner-program' => [
                'hero' => $this->mistralDataUri('img5.jpeg'),
                'mid' => $this->mistralDataUri('img4.jpeg'),
            ],
        ];

        $outcomes = [
            ['title' => 'Faster Execution', 'desc' => 'Clear workflows reduce manual steps and delays across teams.'],
            ['title' => 'Less Leakage', 'desc' => 'Tracked operations + unified billing ensures revenue is captured.'],
            ['title' => 'Cleaner Visibility', 'desc' => 'Dashboards and reports help owners spot issues early.'],
            ['title' => 'Scalable Growth', 'desc' => 'Add outlets and modules without rebuilding your process.'],
        ];

        $defaultCta = [
            'label' => 'Book Free Demo',
            'href' => route('vendor.request'),
        ];

        $cta = $page['cta'] ?? $defaultCta;
        if (($cta['href'] ?? '') === '__URL_VENDOR_REQUEST__') $cta['href'] = route('vendor.request');
        if (($cta['href'] ?? '') === '__URL_RESELLER_REGISTER__') $cta['href'] = route('reseller.register');
        if (($cta['href'] ?? '') === '__URL_CONTACT__') $cta['href'] = route('contact');

        $viewName = 'Template::marketing.' . $key;
        if (view()->exists($viewName)) {
            return $this->noCache($viewName, [
                'pageTitle' => $pageTitle,
                'eyebrow' => $page['eyebrow'],
                'hero' => $page['hero'],
                'sub' => $page['sub'],
                'features' => $page['features'],
                'benefits' => $page['benefits'] ?? [],
                'cta' => $cta,
                'key' => $key,
                'heroImage' => $images[$key]['hero'] ?? null,
                'midImage' => $images[$key]['mid'] ?? null,
                'outcomes' => $outcomes,
            ]);
        }

        return $this->noCache('Template::marketing.page', [
            'pageTitle' => $pageTitle,
            'eyebrow' => $page['eyebrow'],
            'hero' => $page['hero'],
            'sub' => $page['sub'],
            'features' => $page['features'],
            'benefits' => $page['benefits'] ?? [],
            'cta' => $cta,
            'key' => $key,
            'heroImage' => $images[$key]['hero'] ?? null,
            'midImage' => $images[$key]['mid'] ?? null,
            'outcomes' => $outcomes,
        ]);
    }
}
