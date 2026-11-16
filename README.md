<p align="center">
  <img src="docs/assets/pixelgo-hero.svg" alt="PixelGo HMS — Hotel Operations OS" width="1200">
</p>

<p align="center">
  <a href="https://github.com/sunmughan/pixelgo_hms/releases/tag/v5.0.0"><img src="https://img.shields.io/badge/Version-5.0.0-ff8204" alt="Version 5.0.0"></a>
  <a href="https://laravel.com"><img src="https://img.shields.io/badge/Laravel-11.x-FF2D20.svg?logo=laravel&logoColor=white" alt="Laravel 11"></a>
  <a href="https://php.net"><img src="https://img.shields.io/badge/PHP-8.3-777BB4.svg?logo=php&logoColor=white" alt="PHP 8.3"></a>
  <a href="https://flutter.dev"><img src="https://img.shields.io/badge/Flutter-3.x-02569B.svg?logo=flutter&logoColor=white" alt="Flutter"></a>
  <a href="https://mariadb.org"><img src="https://img.shields.io/badge/MariaDB-10.11-C0765A.svg?logo=mariadb&logoColor=white" alt="MariaDB"></a>
  <a href="https://pixelgo.live"><img src="https://img.shields.io/badge/Live-pixelgo.live-ff8204" alt="Live at pixelgo.live"></a>
</p>

<p align="center">
  <b>PixelGo HMS</b> is a multi-vendor hotel operations OS. One core runs the whole property:
  rooms, restaurant POS, bar, banquets, resort outlets, billing, and the guest-facing
  website and apps — with every charge landing on one master folio.
  <br>
  <a href="https://pixelgo.live">Live site</a> ·
  <a href="https://github.com/sunmughan/pixelgo_hms/releases/tag/v5.0.0">Latest release v5.0.0</a> ·
  <a href="https://github.com/sunmughan/pixelgo_hms/releases">All releases</a>
</p>

---

## Contents

- [Download the apps](#download-the-apps)
- [What PixelGo HMS is](#what-pixelgo-hms-is)
- [System at a glance](#system-at-a-glance)
- [Modules](#modules)
- [Guest booking flow](#guest-booking-flow)
- [Check-in and check-out](#check-in-and-check-out)
- [Payments and Razorpay Route split](#payments-and-razorpay-route-split)
- [Guest cancel and refunds](#guest-cancel-and-refunds)
- [Vendor onboarding](#vendor-onboarding)
- [Vendor website and CMS](#vendor-website-and-cms)
- [Mobile apps](#mobile-apps)
- [Roles and access](#roles-and-access)
- [API](#api)
- [Security](#security)
- [Tech stack](#tech-stack)
- [Installation](#installation)
- [Project layout](#project-layout)
- [Support](#support)

---

## Download the apps

Android builds for the two Flutter apps ship with GitHub releases.

| App | Who uses it | Download |
| --- | --- | --- |
| **Vendor app** | Owners and staff — run the property from a phone | [Releases page](https://github.com/sunmughan/pixelgo_hms/releases) |
| **Guest app** | Guests — discover, book, and manage stays | [Releases page](https://github.com/sunmughan/pixelgo_hms/releases) |

> Latest release: **v5.0.0** — [release page](https://github.com/sunmughan/pixelgo_hms/releases/tag/v5.0.0).
> App source lives in `mobile-apps/vendor_app` and `mobile-apps/customer_app`.

---

## What PixelGo HMS is

A hotel is not one business. It is a property with rooms, a restaurant, a bar,
banquet halls, and sometimes a resort — each with its own till, its own stock,
and its own staff. PixelGo HMS puts all of them on one core, one database,
and one guest folio, so a dinner or a drink can be charged to the room and
settled on a single invoice.

```mermaid
flowchart LR
    subgraph Property["One property"]
        R["Rooms"]
        P["Restaurant POS"]
        B["Bar"]
        Q["Banquets"]
        S["Resort outlets"]
    end
    Property --> F["Master Folio"]
    F --> I["One invoice with GST"]
    I --> G["Guest"]
```

- **Multi-vendor SaaS** — one installation serves many independent properties
  (`owners` table). Tenant scoping keeps every property's data separate.
- **Five business modes** — a vendor runs any mix of Hotel, Restaurant, Bar,
  Banquet, and Resort. Menus, dashboards, and KPIs adapt to the modes enabled.
- **Master Folio billing** — room rent, restaurant orders, bar tabs, and event
  charges post to the same booking ledger. No double entry, one checkout.
- **Guest-facing everything** — every vendor gets a public booking website,
  and guests get a web account plus a Flutter app.
- **Mistral design** — the homepage and all 19 frontend views use the Mistral
  design language: ink `#101013`, Mistral orange `#ff8204`.

---

## System at a glance

<p align="center">
  <img src="docs/assets/architecture-animated.svg" alt="PixelGo HMS architecture — clients, Laravel core, database and services" width="1200">
</p>

```mermaid
flowchart TB
    subgraph Clients["Clients"]
        GW["Guest website"]
        VP["Vendor portal"]
        FA["Flutter apps"]
    end
    subgraph Core["Laravel 11 Core"]
        RT["Routing: web, vendor, admin, API"]
        TN["Tenant isolation middleware"]
        MF["Master Folio billing"]
        PY["Payment verify and refunds"]
    end
    subgraph Services["Services and storage"]
        DB["MariaDB / MySQL"]
        RZ["Razorpay"]
        FC["FCM push"]
        WA["WhatsApp gateway"]
    end
    GW --> RT
    VP --> RT
    FA --> RT
    RT --> TN
    TN --> MF
    MF --> PY
    MF --> DB
    PY --> RZ
    PY --> DB
    Core --> FC
    Core --> WA
```

### How the pieces fit

| Layer | What it does | Where it lives |
| --- | --- | --- |
| Guest website | Public booking portal per vendor, on subdomain or custom domain | `core/routes/vendor.php`, `core/app/Http/Controllers/VendorWebsite/` |
| Vendor portal | Owner dashboard: bookings, POS, inventory, reports, CMS | `core/routes/owner.php` (`/vendor`), `core/app/Http/Controllers/Owner/` |
| Super admin | SaaS control: vendors, plans, demo requests, settings | `core/routes/admin.php` (`/admin`), `core/app/Http/Controllers/Admin/` |
| Flutter apps | Vendor app for owners and staff, Guest app for customers | `mobile-apps/vendor_app`, `mobile-apps/customer_app` |
| API | Sanctum-authenticated REST for the apps | `core/routes/api_owner.php`, `api_owner_v1.php`, `api_user*.php`, `api_staff.php`, `api_admin*.php` |
| Payments | Razorpay checkout, Route split, verify, refunds, webhooks | `core/app/Http/Controllers/Gateway/Razorpay/`, `core/app/Services/RazorpayVerifyService.php` |
| Database | 188 models, tenant scoped by owner | `core/app/Models/`, `core/database/migrations/` |

### Route inventory

Route declarations counted in the code (`Route::` lines per file):

```mermaid
pie title Route declarations by surface
    "Owner web" : 847
    "Owner API" : 709
    "Admin web" : 393
    "Admin API" : 369
    "Guest web" : 160
    "Guest and staff APIs" : 203
    "Vendor site, reseller, user, IPN" : 111
```

| Route file | Declarations | Surface |
| --- | ---: | --- |
| `core/routes/owner.php` | 847 | Owner web portal (`/vendor`) |
| `core/routes/api_owner.php` | 656 | Owner API (`/api/owner`) |
| `core/routes/admin.php` | 393 | Super admin web (`/admin`) |
| `core/routes/api_admin.php` | 308 | Admin API (`/api/admin`) |
| `core/routes/web.php` | 160 | Public and guest web |
| `core/routes/api_v1.php` | 89 | Versioned public API (`/api/v1`) |
| `core/routes/api_user_v1.php` | 65 | Guest API v1 (`/api/v1/user`) |
| `core/routes/api_admin_v1.php` | 61 | Admin API v1 (`/api/v1/admin`) |
| `core/routes/api_owner_v1.php` | 53 | Owner API v1 (`/api/v1/owner`) |
| `core/routes/reseller.php` | 36 | Reseller web (`/reseller`) |
| `core/routes/vendor.php` | 33 | Vendor public website |
| `core/routes/api_staff.php` | 30 | Staff API (`/api/staff`) |
| `core/routes/ipn.php` | 28 | Payment IPN callbacks (`/ipn`) |
| `core/routes/api_user.php` | 19 | Guest API (`/api/user`) |
| `core/routes/user.php` | 14 | User web (`/user`) |

Total: **2,792** route declarations. The versioned `/api/v1/*` routes are
canonical; the legacy `/api/*` routes are kept for backward compatibility.

---

## Modules

| Module | What it does | Code |
| --- | --- | --- |
| **Hotel and rooms** | Room types, live room grid, daily / hourly / monthly bookings, housekeeping workflows, late check-out charges | `Api/Owner/RoomController.php`, `RoomTypeController.php`, `BookingManageController.php`, `CleaningWorkflowController.php` |
| **Restaurant POS** | Table grid, dine-in / takeaway / room service, variants, inventory deduction, waste and damage tracking | `Api/Owner/Restaurant*.php`, `RestaurantOrderChannelController.php` |
| **Bar** | Drink POS, bottle and ml stock, pour sizes as JSON, tabs charged to the room folio | `Api/Owner/Bar/`, `BarItem.php` (`pour_sizes`) |
| **Banquet and events** | Venues, packages, BEO contracts, Razorpay event payments with verify | `Api/Owner/EventBookingController.php` (`beo`, `initiateRazorpay`, `verifyRazorpay`), `EventVenueController.php`, `EventPackageController.php` |
| **Resort** | Day-use passes and zone outlets with their own POS | `BusinessOutletController.php`, resort outlet routes |
| **HRM and staff** | Staff sub-accounts, roles and permissions, shifts, duty roster, attendance | `Api/Owner/StaffController.php`, `RolesController.php`, `ShiftController.php`, `DutyRosterController.php` |
| **Vendor website and CMS** | Public vendor site with rooms, outlets, search, gallery; CMS for pages, header, footer, rooms, menus, venues, media library | `VendorWebsite/`, `Owner/` CMS controllers |
| **Guest account** | Guest login and register, My Bookings, cancel, dashboard, KYC | `Guest/DashboardController.php`, `VendorWebsite/GuestDashboardController.php` |
| **Billing and GST** | Master Folio, consolidated invoice, GST reports GSTR-1, GSTR-3B, GSTR-4, GSTR-9, CMP-08 | `GstReportController.php`, `FinancialReportController.php`, `EInvoiceController.php` |
| **Payments** | Razorpay checkout, Route split to linked accounts, signature verify, refunds, 30+ gateway drivers | `Gateway/Razorpay/`, `Gateway/` (31 driver directories) |
| **Notifications and push** | FCM web push to guests, notification log, booking and payment triggers, WhatsApp gateway | `NotificationController.php`, `Notify/WhatsappGateway.php` |
| **Subscriptions** | Vendor plans, checkout, renewals | `SubscriptionController.php`, `BusinessPlan.php`, `PlansSeeder.php` |
| **Demo requests** | Public demo form, admin inbox with read and reply tracking | `DemoRequestController.php`, `POST /demo-request` |
| **Channel manager** | Channex settings in admin, inbound reservation webhook | `ChannelManagerController.php`, `POST /api/webhooks/channex` |
| **PWA** | Manifest and service worker for staff phones | `PwaManifestController.php` (`/manifest.json`, `/sw.js`) |

---

## Guest booking flow

<p align="center">
  <img src="docs/assets/booking-flow-animated.svg" alt="Guest booking flow — search, select room, guest details, pay, confirmed" width="1200">
</p>

```mermaid
flowchart LR
    A["Guest opens vendor site"] --> B["Search dates and rooms"]
    B --> C["Pick room type"]
    C --> D["Guest login"]
    D --> E["Checkout and pay"]
    E --> F["Booking confirmed"]
    D -- "New guest" --> G["Register"] --> E
```

How it works in the code:

1. **Search** — vendor site `/search` checks availability for the dates.
2. **Select** — room detail `/rooms/{slug}` shows the room and the booking form.
3. **Guest login** — booking requires a guest login; an anonymous selection
   redirects to guest login and resumes after auth.
4. **Checkout** — `/booking/checkout` creates the booking and passes its id
   to payment.
5. **Pay** — `/booking/payment` runs Razorpay checkout.
6. **Confirmed** — the booking number is issued and shows in My Bookings.

The same flow runs on the vendor's public website and in the Guest app,
against the same booking and payment code.

---

## Check-in and check-out

```mermaid
flowchart TD
    A["Reservation confirmed"] --> B["Guest arrives"]
    B --> C["KYC and ID check"]
    C --> D["Check-in and key handover"]
    D --> E["Stay: POS charges post to folio"]
    E --> F["Check-out and folio settled"]
    F --> G["Invoice with GST"]
    E -- "Late check-out" --> H["Late check-out charge"] --> F
    A -- "Guest cancels" --> I["Cancel and Razorpay refund"]
```

- **Today lists** — today's check-ins, today's check-outs, and delayed
  check-outs are first-class views (`BookingManageController`).
- **Key handover** — `handoverKey` tracks the physical key against the booking.
- **Room charges** — restaurant and bar orders can post to the active room
  folio instead of being paid at the table.
- **Late check-out** — the charge reads `booking_daily_price`, so the rate
  always matches the booked tariff.

---

## Payments and Razorpay Route split

A guest payment is split at the moment the Razorpay order is created: the
platform keeps its share and the vendor's linked account receives the rest.
Transfers are verified with proof — a transfer is never treated as done
without it.

```mermaid
flowchart TD
    A["Guest pays at checkout"] --> B["Order created with Route split"]
    B --> C["Platform share"]
    B --> D["Vendor linked account share"]
    B --> E["Transfer verification with proof"]
    E --> F["Payment marked captured"]
```

```mermaid
sequenceDiagram
    participant Guest
    participant Web
    participant Server
    participant Razorpay
    participant Vendor
    Guest->>Web: Pay at checkout
    Web->>Server: Create order with split
    Server->>Razorpay: Create order and transfers
    Razorpay-->>Server: Order and transfer ids
    Server-->>Web: Checkout session
    Web->>Razorpay: Customer completes payment
    Razorpay-->>Server: Webhook and signature
    Server->>Server: Verify signature and amount
    alt Payment captured
        Server->>Vendor: Transfer marked processed with proof
        Server-->>Guest: Booking confirmed
    else Payment failed
        Server-->>Guest: Booking stays unpaid, retry offered
    end
```

### Payment facts

| Item | Detail |
| --- | --- |
| Primary gateway | Razorpay — checkout, Route split, verify, refunds |
| Split | Created with the order via `RazorpayVerifyService::createOrderWithSplit` |
| Verify | Signature and amount verified server-side; replayed payment ids rejected |
| KYC | Linked-account KYC status via `PaymentGatewayController::kycStatus` |
| Fallback | No mock order fallback — a gateway failure fails loudly |
| Other gateways | 31 gateway driver directories under `core/app/Http/Controllers/Gateway/` (Stripe, PayPal, Paytm, Mollie, Flutterwave, and more) |

---

## Guest cancel and refunds

```mermaid
sequenceDiagram
    participant Guest
    participant Web
    participant Server
    participant Razorpay
    Guest->>Web: Cancel booking
    Web->>Server: Cancel request
    Server->>Razorpay: Refund principal minus fee
    alt Refund confirmed
        Razorpay-->>Server: Refund id
        Server->>Server: Mark payment refunded
        Server-->>Guest: Booking cancelled
    else Refund failed
        Server-->>Guest: Booking not cancelled, try again
    end
```

- Cancel is available from the guest web dashboard, the vendor-site guest
  dashboard, and the owner API (`CancelBookingController`).
- The refund is the cancelled fare minus the cancellation fee.
- A payment is marked refunded only after Razorpay confirms the refund.
- A failed refund leaves the booking uncancelled — the guest is never left
  with a cancelled stay and no money back.
- Partial-amount refund retries are hardened against double refunds.

---

## Vendor onboarding

```mermaid
flowchart LR
    A["Owner signs up"] --> B["Choose plan"]
    B --> C["Pay for subscription"]
    C --> D["Pick subdomain"]
    D --> E["Choose template"]
    E --> F["Vendor site goes live"]
```

The onboarding controller walks the owner through plan, payment, subdomain,
and template (`Owner/OnboardingController.php`). After onboarding, the vendor
gets a public website on their subdomain, a custom domain option, and the
owner portal with the modules for their business modes.

---

## Vendor website and CMS

Every vendor gets a public website that reads real data from their own
property — no demo content.

- **Pages** — home, rooms, outlets, search, gallery, module pages for
  restaurant, bar, and banquet, each bound to live data.
- **Booking on the site** — room booking and module bookings
  (`/{module}/book` for restaurant, bar, banquet) with login enforcement
  at checkout.
- **CMS** — dashboard, header and footer editors, pages CRUD with block
  editor, rooms, menus, venues, model toggles, booking settings, media
  library, vendor profile.
- **Search** — `/search` availability search with real per-module data.
- **Custom domains** — vendors can connect their own domain; subdomain
  routing is resolved by `TenantCustomDomainMiddleware`.
- **Guest account on the site** — login with email or mobile and
  remember-me, register, forgot and reset password, My Bookings, cancel,
  checkout view.

---

## Mobile apps

| App | Users | Source | What it does |
| --- | --- | --- | --- |
| **Vendor app** | Owners and staff | `mobile-apps/vendor_app` | Dashboard, bookings, check-in and check-out, POS orders, KOT, reports, staff login |
| **Guest app** | Guests | `mobile-apps/customer_app` | Discover properties, search, real booking, My Bookings, verification flow |
| **Shared core** | Both apps | `mobile-apps/shared_core` | Shared Dart code used by both apps |

- Flutter with Dart SDK `^3.11.0`.
- Both apps talk to the same Sanctum API as the web portal.
- Vendor app includes Firebase messaging, secure storage, and Razorpay
  Flutter bindings (`razorpay_flutter`).
- The vendor app Mistral theme, real staff login, and FCM token sync are
  in the app code; the fake OTP screen was deleted.

---

## Roles and access

| Role | Signs in at | Can do |
| --- | --- | --- |
| **Super Admin** | `/admin` | Vendors, plans, demo-request inbox, settings, channel manager, reports |
| **Owner** | `/vendor` web portal, Vendor app | Own property only: bookings, POS, inventory, staff, CMS, reports, payouts |
| **Staff** | Vendor app (sub-account) | Assigned outlets and duties only, scoped by role and permissions |
| **Guest** | Guest login on vendor site, Guest app | Search, book, pay, My Bookings, cancel, KYC |
| **Reseller** | `/reseller` | Reseller workspace |

- Staff are owner sub-accounts. Permissions are enforced with
  `Role::hasPermission`, deny by default, and staff tokens cannot call
  legacy owner endpoints.
- Owner staff login-as impersonation was deleted.

---

## API

**Base URLs**

| API | Base URL | Auth |
| --- | --- | --- |
| Owner API v1 | `/api/v1/owner` | Sanctum token |
| Owner API (legacy) | `/api/owner` | Sanctum token |
| Guest API v1 | `/api/v1/user` | Sanctum token |
| Staff API | `/api/staff` | Sanctum token |
| Admin API | `/api/v1/admin`, `/api/admin` | Sanctum token |
| Public API v1 | `/api/v1` | Mixed |

**Auth** — `Authorization: Bearer {sanctum_token}`. Owner tokens are
scoped to the main owner; staff tokens are scoped to their outlets.

**Response envelope** — every owner API response uses one envelope:

```json
{
  "remark": "success",
  "status": "success",
  "message": ["Data fetched successfully"],
  "data": {
    "active_bookings": 47,
    "available_rooms": 20,
    "month_revenue": "₹3.2L",
    "delayed_checkouts": 4
  }
}
```

**Key endpoint groups** (`/api/owner` and `/api/v1/owner`):

| Group | Purpose |
| --- | --- |
| `POST /login` | Vendor auth, returns Sanctum token and profile |
| `dashboard` | Live metrics, occupancy, recent activity |
| `hotel/rooms`, `hotel/room-type` | Room grid and room types |
| `hotel/booking/create` | Walk-in check-in and advance reservation |
| `bookings` | All, active, cancelled, checked-out, today's lists |
| `restaurant/pos`, `restaurant/order` | Menu, tables, place order, charge to folio |
| `bar/items` | Liquor stock with bottle and ml counts |
| `staff`, `roles` | Staff accounts, role templates, permissions |
| `subscriptions` | Vendor plans and renewals |
| `payment-gateways` | Gateway settings and Razorpay KYC status |
| `e-invoice` | E-invoicing |
| `channel-manager` | Channex property mapping and sync |
| `transactions` | Payment transactions |
| `notifications` | Owner notifications |
| `shift`, `duty-roster` | Shifts and rosters |
| `onboarding` | Vendor onboarding steps |
| `custom-domain` | Custom domain setup |
| `theme` | Website theme settings |

**Public webhooks**

| Endpoint | Purpose |
| --- | --- |
| `POST /api/webhooks/channex` | Inbound OTA reservations, idempotent by external booking id |
| `POST /demo-request` | Public demo-request form submission |
| `/secure-config/gmaps`, `/secure-config/firebase` | API keys served auth-guarded, never in page source |

---

## Security

| Control | How it works in code |
| --- | --- |
| Tenant scoping | Owner queries scope by `owner_id` via `getOwnerParentId()` |
| API auth | Sanctum guards, rate limiting, staff tokens scoped to outlets |
| CSRF | All web forms and AJAX validate `@csrf` / `X-CSRF-TOKEN` |
| Input sanitization | HTML Purifier (`ezyang/htmlpurifier`) on rich-text inputs |
| Credentials at rest | Gateway credentials, general-settings credentials, and webhook secrets use the `encrypted` cast |
| Webhook secrets | `Webhook.secret` is `encrypted`; migration `2026_11_15_000002_encrypt_webhook_secrets_at_rest` re-encrypted stored secrets in place |
| API key zero-exposure | Google Maps and Firebase config served only via authenticated `/secure-config/*` endpoints, with referrer validation and `no-cache` headers |
| Payment verify | Razorpay signatures verified server-side; no mock order fallback |
| Password resets | Reset codes are expiry-bound, email-bound, and single-use |
| Staff auth | No impersonation login routes; no dummy staff identity; no fake OTP |

---

## Tech stack

| Layer | Technology |
| --- | --- |
| Backend | Laravel 11, PHP 8.3 |
| Database | MariaDB 10.11 / MySQL 8 |
| Frontend | Blade, Bootstrap 5, Mistral design tokens |
| Mobile | Flutter, Dart SDK `^3.11.0` |
| API auth | Laravel Sanctum |
| Payments | Razorpay SDK, plus 30 more gateway drivers |
| Push | Firebase Cloud Messaging (web push) |
| Social login | Laravel Socialite (Google, Facebook) |
| PDF and print | Dompdf, ESC/POS thermal printing |
| Queue and cache | Database queue, file and database cache, Redis supported |
| Mail | SMTP, Mailjet, SendGrid, PHPMailer |

---

## Installation

### Prerequisites

- PHP `^8.3` with common extensions
- Composer `v2.x`
- MySQL 8.0+ or MariaDB 10.6+
- Node.js `v18.x+` (only if compiling web assets)
- Flutter SDK with Dart `^3.11.0` (only for the mobile apps)

### 1. Backend — Laravel (`core/`)

```bash
# Clone the repository
git clone https://github.com/sunmughan/pixelgo_hms.git
cd pixelgo_hms/core

# Install PHP dependencies
composer install --no-dev --optimize-autoloader

# Create the environment file
cp .env.example .env

# Generate the application key
php artisan key:generate

# Run migrations and seed master data
php artisan migrate --seed

# Storage symlink for uploads (logos, KYC documents, menu images)
php artisan storage:link

# Clear caches
php artisan view:clear && php artisan cache:clear && php artisan config:clear

# Start the local server
php artisan serve
```

Then open:

| Portal | URL |
| --- | --- |
| Super Admin | `http://127.0.0.1:8000/admin` |
| Vendor portal | `http://127.0.0.1:8000/vendor` |
| Public site | `http://127.0.0.1:8000/` |

### 2. Configure `.env`

Copy `.env.example` to `.env` and set at least these keys:

| Key | Purpose |
| --- | --- |
| `DB_CONNECTION`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` | Database connection |
| `APP_URL` | Public URL of the installation |
| `RAZORPAY_KEY`, `RAZORPAY_SECRET` | Razorpay payments and Route split |
| `GOOGLE_CLIENT_ID`, `GOOGLE_CLIENT_SECRET`, `GOOGLE_REDIRECT_URI` | Google social login |
| `FACEBOOK_CLIENT_ID`, `FACEBOOK_CLIENT_SECRET`, `FACEBOOK_REDIRECT_URI` | Facebook social login |
| `MAIL_MAILER`, `MAIL_HOST`, `MAIL_PORT`, `MAIL_USERNAME`, `MAIL_PASSWORD`, `MAIL_FROM_ADDRESS` | Outgoing mail |
| `PUSHER_APP_ID`, `PUSHER_APP_KEY`, `PUSHER_APP_SECRET`, `PUSHER_APP_CLUSTER` | Realtime broadcasts |

### 3. Mobile apps (`mobile-apps/`)

```bash
# Vendor app
cd ../mobile-apps/vendor_app
flutter pub get
flutter run

# Guest app
cd ../mobile-apps/customer_app
flutter pub get
flutter run
```

Point each app at your API base URL before running it on a device or
emulator.

---

## Project layout

```text
pixelgo_hms/
├── README.md                  # This file
├── docs/
│   └── assets/                # Animated README art (original SVG, SMIL)
│       ├── pixelgo-hero.svg
│       ├── booking-flow-animated.svg
│       └── architecture-animated.svg
├── index.php                  # Web entry point
├── assets/                    # Served web assets (admin, owner, templates)
├── core/                      # Laravel 11 application
│   ├── app/
│   │   ├── Http/Controllers/  # Admin, Owner, Api, Guest, Gateway, VendorWebsite
│   │   ├── Models/            # 188 models
│   │   ├── Services/          # RazorpayVerifyService, StaffPerformanceService
│   │   └── Lib/               # SocialLogin and helpers
│   ├── routes/                # web, owner, admin, vendor, api_*, ipn, reseller
│   ├── config/                # app, services, auth, payment gateways
│   ├── database/
│   │   ├── migrations/        # Includes credential-encryption migrations
│   │   └── seeders/           # Plans, templates, permissions, demo data
│   ├── resources/views/       # Blade templates, Mistral frontend
│   └── public/                # Public web root assets
└── mobile-apps/
    ├── vendor_app/            # Flutter owner and staff app
    ├── customer_app/          # Flutter guest app
    └── shared_core/           # Shared Dart code
```

---

## Support

- **Live site**: [https://pixelgo.live](https://pixelgo.live)
- **Latest release**: [v5.0.0](https://github.com/sunmughan/pixelgo_hms/releases/tag/v5.0.0)
- **All releases**: [https://github.com/sunmughan/pixelgo_hms/releases](https://github.com/sunmughan/pixelgo_hms/releases)
- **Issues**: [https://github.com/sunmughan/pixelgo_hms/issues](https://github.com/sunmughan/pixelgo_hms/issues)
- **Support**: support@pixelgo.live

License: MIT (as declared in `core/composer.json`).

---

<div align="center">
  <b>PixelGo HMS v5.0.0</b> — <i>Hotel Operations OS, built for Indian hospitality.</i>
</div>
