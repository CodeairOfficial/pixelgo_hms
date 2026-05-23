# PixelGo HMS - Unified Hotel, Restaurant, Bar & Banquet Management SaaS

**Version:** 3.7.0
**Status:** Production Ready  
**Technology Stack:** Laravel 11, PHP 8.3, JavaScript, Bootstrap 5, Flutter (Mobile)

---

## 📋 Table of Contents

1. [Overview](#overview)
2. [Features](#features)
3. [System Architecture](#system-architecture)
4. [Project Structure](#project-structure)
5. [Technology Stack](#technology-stack)
6. [Database Schema](#database-schema)
7. [Installation & Setup](#installation--setup)
8. [API Documentation](#api-documentation)
9. [Key Workflows](#key-workflows)
10. [Configuration](#configuration)
11. [Security](#security)
12. [Support & Maintenance](#support--maintenance)
13. [Vendor Website & Domain Architecture](#vendor-website--domain-architecture)

---

## 🎯 Overview

**PixelGo HMS** is a comprehensive, multi-vendor SaaS platform that empowers hospitality business owners to manage their properties and operations efficiently. Evolving beyond just hotels, version 3.7.0 provides a complete unified ecosystem for **Hotels, Restaurants, Bars, and Banquet Halls**, complete with Master Folio billing, Point of Sale (POS) systems, thermal printing, multi-outlet scoping, loyalty program, GST reporting (GSTR-1/3B/4/9, CMP-08), demand & seasonal pricing, and a synchronized Flutter mobile app API.

### Core Capabilities

- **Unified Multi-Tenant Architecture**: Support unlimited vendors operating in Hotel, Restaurant, Bar, or Banquet modes.
- **Master Guest Ledger**: Seamlessly merge Room charges, Restaurant POS orders, and Bar tabs into a single consolidated folio.
- **Multiple Booking Types**: Daily, Hourly, Monthly room bookings, plus Event & Lawn venue scheduling.
- **Comprehensive POS**: Dedicated Restaurant POS and Bar POS with table management, walk-in support, and thermal receipt printing.
- **Payment Integration**: Stripe, Razorpay, PayPal, Flutterwave, Bank Transfer, Cash.
- **Advanced Pricing**: Dynamic pricing, corporate rates, loyalty programs, seasonal variations.
- **Staff & HRM**: Employee management, departments, shifts, and payroll.
- **Mobile API Parity**: 100% synchronized REST API ensuring the Flutter mobile app mirrors the web dashboard perfectly.

---

## ✨ Features

### � Multi-Business Modes (New in v3.0.0+)
- **Dynamic Mode Selection**: Vendors can choose their operating modes (Hotel, Restaurant, Bar, Banquet) during onboarding.
- **Adaptive Dashboards**: The Owner Dashboard and Super Admin panels dynamically hide/show menus based on active business modes.

### 🍽️ Restaurant & Kitchen POS
- **Advanced POS System**: Cart management, dynamic variants (Half/Full), tax calculations, and table selection.
- **Charge to Room**: Hotel guests can charge meals directly to their room folio.
- **Kitchen & Operations**: Inventory tracking, stock movement, waste logs, damage reports, and supplier management.
- **Thermal Printing**: ESC/POS compatible 80mm bills for kitchen orders and guest receipts.

### 🍸 Bar Operations (New in v3.1.0)
- **Bar POS**: Dedicated interface for fast-paced bar environments with table/lounge mapping.
- **Categorized Inventory**: Manage Drinks (Beer, Wine, Spirits), Snacks, Ice Cubes, and Cigarettes.
- **Stock Automation**: Real-time deduction of ml/bottles upon order placement.

### � Banquet & Event Management
- **Venue & Package Builder**: Manage Lawns, Halls, and Meeting Rooms with hourly/daily rates.
- **BEO Generation**: Automatically generate printable A4 Banquet Event Orders for clients.

### 📱 Flutter Mobile App Sync (New in v3.1.0)
- **100% API Parity**: Over 66 backend controllers completely mirrored to JSON REST APIs (`Api/Owner` namespace).
- **Standardized Responses**: Strict JSON formatting (`responseSuccess` / `responseError`) across all mobile requests.
- **Feature Complete**: Mobile app can now manage POS, inventory, bookings, HRM, and reports seamlessly.

### 🌐 Vendor Website System
- **Dedicated Hotel Websites**: Each vendor gets a unique, standalone website.
- **Custom Domain Support**: Vendors can connect their own domains with automatic Cloudflare SSL provisioning.
- **Drag-and-Drop Page Builder**: Manage Homepage, Gallery, FAQ, and SEO.

### 👥 User & Guest Portals
- **Unified Guest Account**: Guests log in across all vendor websites with a single account.
- **Guest Dashboard**: Manage bookings, companions, payments, and KYC documents.

### �️ Hotel & Room Management
- Dynamic pricing by type and duration (Daily, Hourly, Monthly).
- Corporate rates with contract management.
- Room availability tracking and housekeeping schedules.

### � KYC & Verification
- ID proof upload (front/back) with multiple ID types support.
- Email/Mobile verification and Two-factor authentication (2FA).

### 👨‍💼 Staff & HRM
- Department and designation management.
- Attendance tracking, leave workflows, and payroll generation.

### 📝 Changelog Management System
- **Rich Text Editor**: Integrated TinyMCE for formatted changelogs.
- **Smart Popups**: Automatic "What's New" popup for users/admins.

---

## 🏗️ System Architecture

### Architecture Pattern: **Multi-Tenant Laravel Application**

```text
┌─────────────────────────────────────────────────────────────────┐
│                        CLIENT LAYER                              │
├──────────────────────┬──────────────────────┬──────────────────┤
│  Flutter Mobile App  │  Vendor Dashboard    │  Super Admin     │
│  (iOS / Android)     │  (Web UI)            │  (Web UI)        │
└──────────────────────┴──────────────────────┴──────────────────┘
         │                       │                      │
         └───────────────────────┼──────────────────────┘
                                │
┌─────────────────────────────────────────────────────────────────┐
│                      API LAYER (REST)                            │
│  ┌──────────────────────────────────────────────────────────┐   │
│  │  Sanctum Auth   │ Bookings │ POS Orders │ Event Venues   │   │
│  │  Housekeeping   │ Reports  │ HRM & Staff│ Web Builder    │   │
│  └──────────────────────────────────────────────────────────┘   │
└─────────────────────────────────────────────────────────────────┘
         │                       │                      │
         └───────────────────────┼──────────────────────┘
                                │
┌─────────────────────────────────────────────────────────────────┐
│                    APPLICATION LAYER                             │
│  ┌────────────────────────────────────────────────────────────┐ │
│  │  Controllers │ Services │ Models │ Middleware │ Validators │ │
│  │  Booking Engine │ POS Engine │ Pricing Engine              │ │
│  └────────────────────────────────────────────────────────────┘ │
└─────────────────────────────────────────────────────────────────┘
         │                       │                      │
         └───────────────────────┼──────────────────────┘
                                │
┌─────────────────────────────────────────────────────────────────┐
│                      DATA LAYER                                  │
│  ┌──────────────────────────────────────────────────────────┐   │
│  │           MySQL/MariaDB Database                         │   │
│  │  ┌────────────────────────────────────────────────────┐  │   │
│  │  │ Owners │ Bookings │ POS Orders │ Rooms │ Venues    │  │   │
│  │  └────────────────────────────────────────────────────┘  │   │
│  └──────────────────────────────────────────────────────────┘   │
└─────────────────────────────────────────────────────────────────┘
```

### Key Components
1. **Authentication Layer**
   - **Sanctum**: API token authentication for the Flutter App.
   - **Session-based**: Admin and owner authentication for web dashboards.
2. **Booking & Event Engine**
   - Room availability calculation and dynamic pricing.
   - BEO (Banquet Event Order) conflict resolution.
3. **POS & Inventory Engine**
   - Real-time stock deduction for Kitchen and Bar.
   - Table mapping and room-charge transfers.

---

## 📂 Project Structure

```text
pixelgo_hms/
├── core/                                 # Main Laravel application
│   ├── app/
│   │   ├── Http/
│   │   │   ├── Controllers/
│   │   │   │   ├── Api/Owner/            # Flutter API Controllers (100% synced)
│   │   │   │   ├── Owner/                # Web Vendor dashboard controllers
│   │   │   │   ├── Admin/                # Admin panel controllers
│   │   │   │   └── Gateway/              # Payment gateway handlers
│   │   ├── Models/                       # Database models (Owner, Booking, BarOrder, etc.)
│   │   └── Services/                     # Business logic (PrintService, PricingService)
│   ├── database/
│   │   ├── migrations/                   # Database schema files
│   │   └── seeders/                      # Database seeders
│   ├── routes/
│   │   ├── api_owner.php                 # Mobile App REST Routes
│   │   ├── owner.php                     # Vendor Web Routes
│   │   └── admin.php                     # Admin panel routes
│   └── resources/views/                  # Blade templates (admin, owner, themes)
├── hotel-app/                            # Flutter Mobile Application
│   ├── lib/
│   │   ├── core/                         # API Client & State Management
│   │   ├── features/                     # Mobile UI Modules
│   │   └── main.dart                     # Flutter entry point
└── README.md                             # This file
```

---

## 💻 Technology Stack

### Backend
- **Framework**: Laravel 11.x
- **Language**: PHP 8.2+
- **Database**: MySQL 8.0 / MariaDB
- **ORM**: Eloquent
- **Authentication**: Laravel Sanctum

### Frontend (Web)
- **Templating**: Blade, HTML5
- **Styling**: CSS3, Bootstrap 5
- **JavaScript**: jQuery, AJAX, Chart.js

### Mobile App
- **Framework**: Flutter
- **Language**: Dart
- **State Management**: Riverpod / Provider

---

## 🗄️ Database Schema

### Core Tables
- **`owners`**: Hotel/Vendor accounts, Business Modes (JSON array), subscriptions.
- **`bookings`**: Master Folio containing room reservations, check-in/out dates, and total ledgers.
- **`booked_rooms`**: Per-day room allocations mapped to `bookings`.
- **`booking_restaurant_charges` / `booking_bar_charges`**: Link tables bridging POS orders to the Master Folio.
- **`restaurant_orders` / `bar_orders`**: POS transactions.
- **`restaurant_items` / `bar_items`**: Inventory and stock quantities.
- **`restaurant_tables` / `bar_tables`**: Occupancy tracking.
- **`event_venues` / `event_bookings`**: Banquet/Lawn management and BEO tracking.

---

## 🚀 Installation & Setup

### Prerequisites
- PHP 8.2 or higher
- Composer
- MySQL 8.0 or MariaDB
- Flutter SDK (for mobile app compilation)

### Backend Setup
```bash
git clone https://github.com/sunmughan/pixelgo_hms.git
cd pixelgo_hms/core
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

### Flutter App Setup
```bash
cd pixelgo_hms/hotel-app
flutter pub get
# Update lib/core/utils/constants.dart with your backend API URL
flutter run
```

---

## 🔌 API Documentation

**Base URL:** `/api/owner/`  
**Authorization:** `Bearer {sanctum_token}`

All API endpoints follow a strict JSON response standard:
```json
{
  "remark": "success",
  "status": "success",
  "message": ["Data fetched successfully"],
  "data": { ... }
}
```

**Key Endpoints:**
- `POST /login` - Vendor login
- `GET /hotel/settings` - Fetch hotel/business config
- `GET /restaurant/pos` - Fetch menu, categories, and tables
- `POST /restaurant/order` - Submit POS cart (Cash, Online, Room Charge)
- `GET /bar/items` - Fetch liquor/snack inventory
- `GET /events/venues` - Fetch Banquet halls

---

## 🔄 Key Workflows

### Unified POS & Room Charge Workflow
1. Waiter opens POS Dashboard (Restaurant/Bar).
2. Selects Table & adds items (e.g., Pizza, Whiskey).
3. Selects Payment Method: **"Charge to Room"**.
4. Selects active Guest Booking ID.
5. POS Order Confirmed & Thermal Receipt Printed.
6. Cost is automatically appended to Guest's Master Folio.
7. Guest pays total aggregated balance at Front Desk during Checkout.

### Banquet Booking (BEO) Workflow
1. Vendor selects Venue (Lawn) & Package.
2. System checks for Date/Time conflicts.
3. Vendor enters custom BEO details (Stage setup, timings).
4. Booking Created & A4 BEO PDF Generated for internal staff.

---

## ⚙️ Configuration

- **Thermal Printer Setup**: The system supports ESC/POS raw printing for 80mm thermal printers.
- **Payment Gateways**: Configure Stripe/Razorpay keys in `.env`.
- **Cron Jobs**: Run `php artisan schedule:run` to auto-renew subscriptions and generate daily reports.

---

## 🔒 Security

- **API Sanctum Tokens**: The Flutter app communicates securely using tokenized requests.
- **Tenant Isolation**: Every controller explicitly checks `where('owner_id', getOwnerParentId())` to prevent cross-tenant data leakage.
- **Role Verification**: Sub-staff and managers are restricted by role-based access control (RBAC).

---

## 📞 Support & Maintenance

For support and documentation: 
- Email: support@pixelgo.com

---

## 🌐 Vendor Website & Domain Architecture

- **Subdomains**: Handled dynamically via Wildcard DNS (`*.pixelgo.com`).
- **Custom Domains**: Vendors map their CNAME/A records to the server IP. Cloudflare integration provisions SSL certificates automatically.
- **Page Builder**: Saved as JSON schemas and rendered dynamically by the public controller.

---

**Last Updated:** March 2026  
**Maintained By:** PixelGo Development Team Powered by Codeair Software Solutions
