# Comprehensive Documentation for PixelGo HMS
**User:** @sunmughan

## Documentation Summary

Go through the complete app and understand its schema, architecture, relationships, and logics and flows and generate readme, system architecture, er diagram, schema diagram, project structure, technology stack, database schema, installation & setup, api documentation, key workflows, configuration, security, support & maintenance.

```markdown name=README.md
# PixelGo HMS - Unified Hotel, Restaurant, Bar & Banquet Management SaaS

**Version:** 3.1.0
**Status:** Production Ready  
**Technology Stack:** Laravel 11, PHP 8.2, JavaScript, Bootstrap 5, Flutter (Mobile)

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

**PixelGo HMS** is a comprehensive, multi-vendor SaaS platform that empowers hospitality business owners to manage their properties and operations efficiently. Evolving beyond just hotels, version 3.1.0 provides a complete unified ecosystem for **Hotels, Restaurants, Bars, and Banquet Halls**, complete with Master Folio billing, Point of Sale (POS) systems, thermal printing, and a synchronized Flutter mobile app API.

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

### 🏢 Multi-Business Modes (New in v3.0.0+)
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

### 🎉 Banquet & Event Management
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

### 🛏️ Hotel & Room Management
- Dynamic pricing by type and duration (Daily, Hourly, Monthly).
- Corporate rates with contract management.
- Room availability tracking and housekeeping schedules.

### 🔐 KYC & Verification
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

### Architecture Pattern:  **Multi-Tenant Laravel Application**

```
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
         │                       │                      │
         └───────────────────────┼──────────────────────┘
                                │
┌─────────────────────────────────────────────────────────────────┐
│                 EXTERNAL SERVICES                                │
│  ┌──────────────┐ ┌──────────────┐ ┌──────────────────────────┐ │
│  │ Payment      │ │ Email/SMS    │ │ Cloud Storage (AWS/etc)  │ │
│  │ Gateways     │ │ Notification │ │ CDN, File Storage        │ │
│  │ (Stripe,etc) │ │ Service      │ │ Analytics, Monitoring    │ │
│  └──────────────┘ └──────────────┘ └──────────────────────────┘ │
└─────────────────────────────────────────────────────────────────┘
```

### Key Components

#### 1. **Authentication Layer**
- **Sanctum**: API token authentication for users
- **Session-based**: Admin and owner authentication
- **Guard types**: User, Owner, Admin, Guest
- **2FA Support**: Email/Mobile verification

#### 2. **Booking Engine**
- Room availability calculation
- Price computation (daily, hourly, monthly)
- Discount & tax application
- Multi-room booking handling
- Booking type validation

#### 3. **Payment Engine**
- Multi-gateway support
- Payment initiation and tracking
- Webhook handling
- Refund processing
- Financial reporting

#### 4. **Pricing Engine**
- Base pricing
- Corporate rate application
- Dynamic discount calculation
- Tax computation (GST, VAT)
- Loyalty program pricing

#### 5. **Notification System**
- Email notifications
- Push notifications
- SMS/WhatsApp integration
- Event-driven notifications
- Scheduled reminders

---

## 📂 Project Structure

```
pixelgo_hms/
├── core/                                 # Main Laravel application
│   ├── app/
│   │   ├── Http/
│   │   │   ├── Controllers/
│   │   │   │   ├── Api/                  # API controllers
│   │   │   │   ├── Owner/                # Vendor dashboard controllers
│   │   │   │   ├── Admin/                # Admin panel controllers
│   │   │   │   ├── Guest/                # Guest/User portal controllers
│   │   │   │   └── Gateway/              # Payment gateway handlers
│   │   │   ├── Middleware/               # Request middleware
│   │   │   ├── Requests/                 # Form validation requests
│   │   │   └── Resources/                # API response resources
│   │   │
│   │   ├── Models/                       # Database models
│   │   │   ├── User. php
│   │   │   ├── Owner.php
│   │   │   ├── Hotel.php
│   │   │   ├── Room.php
│   │   │   ├── RoomType.php
│   │   │   ├── Booking.php
│   │   │   ├── Guest.php
│   │   │   ├── BookedRoom.php
│   │   │   ├── Payment.php
│   │   │   ├── PaymentSystem.php
│   │   │   ├── Transaction.php
│   │   │   ├── BookingRequest.php
│   │   │   ├── StaffShift.php
│   │   │   ├── TransportBooking.php
│   │   │   ├── RestaurantOrder.php
│   │   │   └── ...  (40+ models)
│   │   │
│   │   ├── Services/                     # Business logic services
│   │   │   ├── BookingService.php
│   │   │   ├── PaymentService.php
│   │   │   ├── PricingService.php
│   │   │   └── NotificationService.php
│   │   │
│   │   ├── Traits/                       # Reusable traits
│   │   │   ├── CurrentOwner.php
│   │   │   ├── ApiQuery.php
│   │   │   └── ... 
│   │   │
│   │   ├── Constants/                    # Application constants
│   │   └── Lib/                          # Helper libraries
│   │
│   ├── database/
│   │   ├── migrations/                   # Database schema files (50+)
│   │   ├── seeders/                      # Database seeders
│   │   └── factories/                    # Model factories
│   │
│   ├── routes/
│   │   ├── api.php                       # API routes
│   │   ├── web.php                       # Web routes
│   │   ├── owner.php                     # Vendor dashboard routes
│   │   ├── admin.php                     # Admin panel routes
│   │   └── guest.php                     # Guest portal routes
│   │
│   ├── resources/
│   │   ├── views/
│   │   │   ├── admin/                    # Admin panel views
│   │   │   ├── owner/                    # Vendor dashboard views
│   │   │   ├── guest/                    # Guest portal views
│   │   │   ├── templates/                # Frontend templates
│   │   │   └── components/               # Reusable components
│   │   │
│   │   ├── js/                           # Frontend JavaScript
│   │   └── css/                          # Stylesheets
│   │
│   ├── config/
│   │   ├── database.php                  # DB configuration
│   │   ├── app.php                       # App configuration
│   │   ├── mail.php                      # Email configuration
│   │   └── services.php                  # Service provider config
│   │
│   ├── storage/                          # File uploads directory
│   ├── bootstrap/                        # Bootstrap files
│   ├── public/                           # Public assets
│   └── . env                              # Environment variables
│
├── assets/                               # Static assets (JS, CSS)
├── vendor/                               # Composer dependencies
├── VERSION                               # Version file
└── README.md                             # This file
```

---

## 💻 Technology Stack

### Backend
- **Framework**: Laravel 11+
- **Language**: PHP 8.1+
- **Database**: MySQL 8.0 / MariaDB
- **ORM**: Eloquent
- **Authentication**: Laravel Sanctum
- **Payment Gateways**: Stripe SDK, Razorpay SDK, PayPal SDK

### Frontend
- **Templating**: Blade, HTML5
- **Styling**: CSS3, Bootstrap 5
- **JavaScript**:  Vanilla JS, jQuery, AJAX
- **Charts**: Chart.js (for analytics)

### Additional Technologies
- **Queue**: Laravel Queue (Background jobs)
- **Cache**: Redis / File Cache
- **Validation**: Laravel Validation Rules
- **Scheduling**: Laravel Task Scheduling (Cron)
- **Email**:  SMTP/Mailable classes
- **File Storage**: Local / AWS S3

---

## 🗄️ Database Schema

### Core Tables

#### **Users Table**
- User accounts for app customers
- Email/password authentication
- KYC data storage
- Balance wallet
- Verification status

#### **Owners Table**
- Hotel vendor accounts
- Business information
- Subscription/expiration tracking
- KYC verification status
- Parent-child hierarchy (multi-level)

#### **Hotels Table**
- Hotel properties per owner
- Location information
- Default hotel flag
- Status management

#### **Rooms Table**
- Individual room inventory
- Room-type assignment
- Active/inactive status
- Unique room number per hotel

#### **Room Types Table**
- Different room categories
- Pricing tiers (daily, hourly, monthly)
- Capacity (adults, children)
- Discount percentage
- Availability settings

#### **Bookings Table**
- Booking records
- User/Guest association
- Check-in/Check-out dates & times
- Pricing and charges
- Payment tracking
- Booking status
- Special flags (late checkout, loyalty notes)

#### **Booked Rooms Table**
- Per-day room allocations in a booking
- Multiple room tracking
- Fare and tax per room per day
- Cancellation fee tracking

#### **Guests Table**
- Walk-in guest information
- ID proof storage
- Email, phone, address

#### **Payments Table**
- Payment records
- Amount, currency, date
- Payment status
- Gateway information

#### **Transactions Table**
- Financial transactions
- Deposits, withdrawals
- Commission tracking

#### **Payment Systems Table**
- Configured payment gateways per hotel
- API credentials
- Enabled/disabled status

---

## 🚀 Installation & Setup

### Prerequisites
```bash
- PHP 8.1 or higher
- Composer
- MySQL 8.0 or MariaDB
- Node.js & npm (optional, for frontend build)
```

### Step 1: Clone Repository
```bash
git clone https://github.com/sunmughan/pixelgo_hms.git
cd pixelgo_hms/core
```

### Step 2: Install Dependencies
```bash
composer install
npm install  # if frontend build required
```

### Step 3: Environment Configuration
```bash
cp .env.example . env
php artisan key:generate
```

Configure your `.env`:
```env
APP_NAME="PixelGo HMS"
APP_URL=http://localhost

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=pixelgo_hms
DB_USERNAME=root
DB_PASSWORD=

MAIL_DRIVER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=465

STRIPE_PUBLIC_KEY=pk_test_xxxxx
STRIPE_SECRET_KEY=sk_test_xxxxx

RAZORPAY_KEY_ID=rzp_test_xxxxx
RAZORPAY_KEY_SECRET=xxxxx
```

### Step 4: Database Setup
```bash
php artisan migrate
php artisan db:seed
php artisan storage:link
```

### Step 5: Generate Application Key
```bash
php artisan key:generate
```

### Step 6: Run Application
```bash
php artisan serve
# Access at http://localhost:8000
```

### Step 7: Cron Setup (Background Jobs)
Add to crontab:
```bash
* * * * * cd /path/to/pixelgo_hms/core && php artisan schedule:run >> /dev/null 2>&1
```

---

## 🔌 API Documentation

### Authentication
```
Base URL: /api/v1/
Authorization: Bearer {sanctum_token}
```


### Key API Endpoints

#### **Auth**
- `POST /api/login` - User login
- `POST /api/register` - User registration
- `POST /api/password/email` - Forgot password
- `POST /api/password/verify-code` - Verify reset code
- `POST /api/password/reset` - Reset password

#### **Hotel Search**
- `GET /api/hotel/search` - Search hotels with filters
- `GET /api/popular-cities` - Get popular cities
- `GET /api/popular-hotels` - Get featured hotels
- `GET /api/featured-hotels` - Get featured properties

#### **Bookings**
- `GET /api/booking/history` - Booking history
- `GET /api/booking/detail/{id}` - Booking details
- `POST /api/booking/create` - Create booking request

#### **Payments**
- `GET /api/payment/history` - Payment history
- `POST /api/payment/process` - Process payment

#### **User Profile**
- `GET /api/user-info` - User information
- `POST /api/profile-setting` - Update profile
- `POST /api/change-password` - Change password

---

## 🔄 Key Workflows

### 1. **Booking Workflow**
```
User Search Hotels
    ↓
Select Room Type & Dates
    ↓
Check Availability & Pricing
    ↓
Select Rooms & Guests
    ↓
Apply Discounts/Coupons
    ↓
Add Extra Services (if any)
    ↓
Review & Confirm Booking
    ↓
Complete Payment
    ↓
Booking Confirmation Sent
    ↓
Guest Check-in at Hotel
    ↓
Guest Check-out
    ↓
Booking Closed
```

### 2. **Payment Workflow**
```
Select Payment Method
    ↓
Validate Payment System
    ↓
Initiate Gateway Transaction
    ↓
User Completes Payment
    ↓
Webhook Received from Gateway
    ↓
Verify & Log Payment
    ↓
Update Booking Status
    ↓
Send Confirmation Emails
    ↓
Update Owner Balance
```

### 3. **Booking Request Workflow**
```
User Creates Booking Request
    ↓
Owner Receives Notification
    ↓
Owner Reviews Details
    ↓
Owner Accepts/Rejects Request
    ↓
If Accepted:  Convert to Booking
    ↓
Process Payment (if not pre-paid)
    ↓
Send Confirmation to User
```

### 4. **Staff Shift & Attendance**
```
Manager Creates Shift
    ↓
Assign Staff to Shift
    ↓
Staff Clock-In (Morning)
    ↓
Record Attendance
    ↓
Staff Clock-Out (Evening)
    ↓
Calculate Hours Worked
    ↓
Generate Payroll
```

### 5. **Leave Request Workflow**
```
Employee Submits Leave Request
    ↓
Manager Receives Notification
    ↓
Manager Reviews Request
    ↓
Manager Approves/Rejects
    ↓
If Approved: Block Dates
    ↓
Send Notification to Employee
    ↓
Update Availability Calendar
```

---

## ⚙️ Configuration

### Payment Gateway Setup

#### **Stripe**
```php
// config/services.php
'stripe' => [
    'public' => env('STRIPE_PUBLIC_KEY'),
    'secret' => env('STRIPE_SECRET_KEY'),
]
```

#### **Razorpay**
```php
'razorpay' => [
    'key_id' => env('RAZORPAY_KEY_ID'),
    'key_secret' => env('RAZORPAY_KEY_SECRET'),
]
```

### Email Configuration
```env
MAIL_DRIVER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=your-app-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@pixelgo.com
```

### SMS/WhatsApp Configuration
```env
TWILIO_ACCOUNT_SID=your_sid
TWILIO_AUTH_TOKEN=your_token
TWILIO_PHONE_NUMBER=+1xxx
```

---

## 🔒 Security

### Best Practices Implemented

1. **Authentication**
   - Sanctum token-based API auth
   - Password hashing (bcrypt)
   - Session management

2. **Authorization**
   - Role-based access control
   - Policy-based permissions
   - Multi-tenant isolation

3. **Data Protection**
   - CSRF token validation
   - SQL injection prevention (parameterized queries)
   - XSS protection (HTML escaping)

4. **Payment Security**
   - PCI compliance (no card storage)
   - Webhook signature verification
   - Encrypted transactions

5. **Rate Limiting**
   - API rate limiting
   - Login attempt throttling

6. **Data Privacy**
   - Guest ID proof encryption
   - Personal data segregation
   - GDPR compliance consideration

### Security Checklist

- [ ] Enable HTTPS/SSL
- [ ] Set secure cookie flags
- [ ] Configure CORS properly
- [ ] Implement API rate limiting
- [ ] Regular security audits
- [ ] Update dependencies regularly
- [ ] Implement logging & monitoring
- [ ] Configure firewall rules

---

## 🛠️ Support & Maintenance

### Scheduled Tasks

The system runs the following cron jobs:

```php
// In routes/console. php
Schedule:: command('subscription:auto-renew')->dailyAt('02:00');
Schedule::command('domain:verify')->everyFiveMinutes();
Schedule::command('owner:daily-digest')->dailyAt('07:00');
```

### Monitoring

Monitor these key metrics: 
- Booking success rate
- Payment gateway uptime
- API response times
- Database query performance
- Disk space usage
- Memory consumption

### Troubleshooting

**Common Issues:**

1. **Payment Gateway Errors**
   - Verify API credentials
   - Check webhook endpoints
   - Review transaction logs

2. **Booking Availability Issues**
   - Clear cache:  `php artisan cache:clear`
   - Verify room availability logic
   - Check booked_rooms table

3. **Email Delivery**
   - Verify SMTP credentials
   - Check firewall ports
   - Review mail logs

---

## 📞 Support

For support and documentation: 
- Email: support@pixelgo.com
- Documentation: [Wiki](https://github.com/sunmughan/pixelgo_hms/wiki)
- Issues: [GitHub Issues](https://github.com/sunmughan/pixelgo_hms/issues)

---

## 📄 License

This project is proprietary software. All rights reserved.

---

**Last Updated:** December 2024  
**Maintained By:** PixelGo Development Team
```

Now, let me create the System Architecture document:

```markdown name=SYSTEM_ARCHITECTURE.md
# PixelGo HMS - System Architecture Document

## 1. Overview

PixelGo HMS is a **multi-tenant Laravel-based SaaS application** designed for managing hotel bookings, payments, and related services at scale.  The system supports unlimited hotels, vendors, users, bookings, and staff.

---

## 2. Architectural Patterns

### 2.1 Multi-Tenant Architecture
```
┌─────────────────────────────────────────────────┐
│           Shared Application Layer              │
│         (Single Laravel Codebase)               │
└─────────────────────────────────────────────────┘
              ↓         ↓         ↓
    ┌─────────┴─────────┴─────────┬─────────┐
    ↓         ↓         ↓         ↓         ↓
┌────────┐┌────────┐┌────────┐┌────────┐┌────────┐
│Tenant1 ││Tenant2 ││Tenant3 ││Tenant4 ││Tenant5 │
│(Owner) ││(Owner) ││(Owner) ││(Owner) ││(Owner) │
│Hotels  ││Hotels  ││Hotels  ││Hotels  ││Hotels  │
│Data    ││Data    ││Data    ││Data    ││Data    │
└────────┘└────────┘└────────┘└────────┘└────────┘
    ↓         ↓         ↓         ↓         ↓
└─────────────────────────────────────────────────┘
      Shared Database (Schema-based Isolation)
```

**Implementation**: Data isolation using `owner_id` and `hotel_id` fields with scoped queries via `CurrentOwner` trait.

### 2.2 MVC + Service Layer Pattern

```
Request → Middleware → Route → Controller ↔ Service → Model → Database
              ↓                    ↓                        ↓
          Validation           Validation              Relationships
          Logging              Business Logic          Scoping
          Auth                 Data Processing         Caching
```

---

## 3. Core Application Layers

### 3.1 Presentation Layer

#### Components
- **Blade Templates**: Server-side rendering for web interfaces
- **API Controllers**: RESTful JSON responses
- **View Components**:  Reusable Blade components

#### Entry Points
- `/` - Public landing page
- `/admin` - Admin dashboard
- `/owner` - Vendor/Property manager dashboard
- `/guest` - Guest portal
- `/api/v1/*` - REST API

#### Key Interfaces
```
Landing Page
    ├── Homepage
    ├── Hotel Listings
    ├── Hotel Details
    ├── User Authentication
    └── Contact/Support

User App (Authenticated)
    ├── Booking Search
    ├── Hotel Details & Availability
    ├── Booking Management
    ├── Payment Processing
    ├── Profile Management
    └── Notification Center

Admin Dashboard
    ├── User Management
    ├── Owner Management
    ├── Payment Verification
    ├── Commission Tracking
    ├── Reports & Analytics
    └── System Configuration

Vendor Dashboard (Owner)
    ├── Hotel Management
    ├── Room Management
    ├── Booking Management
    ├── Staff Management
    ├── Financial Reports
    ├── Guest Management
    ├── Restaurant Management (if enabled)
    └── Services (Transport, Parking, etc.)
```

### 3.2 API Layer

#### Authentication
- **Sanctum Token-Based**: API token generation for users
- **Session-Based**: Admin/Owner authentication via cookies

#### API Structure
```
/api/v1/
├── /auth
│   ├── POST /login
│   ├── POST /register
│   ├── POST /social-login
│   ├── POST /password/email
│   └── POST /password/reset
├── /hotel
│   ├── GET /search
│   ├── GET /details/{id}
│   ├── GET /availability
│   └── GET /filter
├── /booking
│   ├── GET /history
│   ├── GET /detail/{id}
│   ├── POST /create
│   ├── POST /update/{id}
│   └── POST /cancel/{id}
├── /payment
│   ├── GET /history
│   ├── POST /process
│   └── POST /callback/{gateway}
├── /user
│   ├── GET /profile
│   ├── POST /profile/update
│   └── POST /change-password
├── /guest-portal (New)
│   ├── POST /login
│   ├── POST /register
│   ├── GET /bookings
│   ├── GET /invoices
│   └── POST /wishlist
├── /notifications
    ├── GET /list
    ├── POST /read/{id}
    └── POST /push-token
```

### 3.3 Business Logic Layer (Services)

Core services managing complex operations: 

```
BookingService
    ├── searchAvailability()
    ├── validateBooking()
    ├── createBooking()
    ├── updateBooking()
    ├── cancelBooking()
    └── calculatePricing()

PaymentService
    ├── initiatePayment()
    ├── processWebhook()
    ├── refundPayment()
    ├── updatePaymentStatus()
    └── generateInvoice()

PricingService
    ├── getBasePrice()
    ├── applyCorporateRate()
    ├── calculateDiscount()
    ├── calculateTax()
    └── applyLoyaltyDiscount()

NotificationService
    ├── sendEmail()
    ├── sendPushNotification()
    ├── sendSMS()
    ├── sendWhatsApp()
    └── scheduleNotification()

AvailabilityService
    ├── checkRoomAvailability()
    ├── getAvailableRooms()
    ├── reserveRooms()
    └── releaseRooms()
```

### 3.4 Data Access Layer (Models)

#### Key Models & Relationships

```
User (Customer)
    ├── hasMany(Booking)
    ├── hasMany(BookingRequest)
    ├── hasMany(Transaction)
    ├── hasMany(PushNotification)
    └── hasMany(ReviewRating)

Owner (Hotel Vendor)
    ├── hasMany(Hotel)
    ├── hasMany(RoomType)
    ├── hasMany(Booking)
    ├── hasMany(PaymentSystem)
    ├── hasMany(StaffShift)
    ├── hasMany(HRMEmployee)
    ├── hasMany(TransportVehicle)
    ├── hasMany(RestaurantMenu)
    └── hasMany(CorporateRate)

Hotel
    ├── belongsTo(Owner)
    ├── hasOne(HotelSetting)
    ├── hasMany(RoomType)
    ├── hasMany(Room)
    ├── hasMany(Booking)
    └── hasMany(RestaurantTable)

RoomType
    ├── belongsTo(Owner)
    ├── belongsTo(Hotel)
    ├── hasMany(Room)
    ├── hasMany(Booking)
    ├── hasMany(BookedRoom)
    ├── hasMany(CorporateRate)
    └── hasMany(ExtraService)

Room
    ├── belongsTo(RoomType)
    ├── belongsTo(Owner)
    ├── hasMany(BookedRoom)
    └── scopeAvailable()

Booking
    ├── belongsTo(User)
    ├── belongsTo(Guest)
    ├── belongsTo(Owner)
    ├── belongsTo(Hotel)
    ├── hasMany(BookedRoom)
    ├── hasMany(Payment)
    ├── hasMany(ExtraServiceUsed)
    ├── hasMany(BookingActionHistory)
    ├── hasMany(PaymentLog)
    ├── hasMany(TransportBooking)
    ├── hasMany(BookingRestaurantCharge)
    └── hasMany(BookingBarCharge)

RestaurantOrder
    ├── belongsTo(Owner)
    ├── belongsTo(Hotel)
    ├── belongsTo(RestaurantTable)
    ├── belongsTo(Booking)
    └── hasMany(RestaurantOrderItem)

BarOrder
    ├── belongsTo(Owner)
    ├── belongsTo(Hotel)
    ├── belongsTo(Booking)
    └── hasMany(BarOrderItem)

EventBooking
    ├── belongsTo(Owner)
    ├── belongsTo(EventVenue)
    ├── belongsTo(EventPackage)
    └── hasMany(EventBookingItem)

BookedRoom
    ├── belongsTo(Booking)
    ├── belongsTo(Room)
    ├── belongsTo(RoomType)
    └── scopeActive()

Payment
    ├── belongsTo(Booking)
    ├── belongsTo(Owner)
    └── belongsTo(PaymentSystem)

Guest (Walk-in)
    ├── hasMany(Booking)
    ├── hasMany(TransportBooking)
    └── hasMany(Review)

HRMEmployee
    ├── belongsTo(Owner)
    ├── belongsTo(Hotel)
    ├── belongsTo(HRMDepartment)
    ├── belongsTo(HRMPosition)
    ├── hasMany(HRMLeave)
    ├── hasMany(StaffShift)
    └── hasMany(HRMAttendance)
```

---

## 4. Request Flow Diagrams

### 4.1 Booking Flow

```
START
  ↓
User Searches Hotels
  ↓ API:  /api/hotel/search
GET Available Hotels
  ├─ Query rooms availability for dates
  ├─ Filter by location, price, rating
  └─ Return hotel list with availability
  ↓
User Selects Hotel & Room Type
  ↓ API:  /api/booking/availability
GET Room Details & Pricing
  ├─ Fetch room type pricing
  ├─ Apply corporate rates (if applicable)
  ├─ Calculate taxes
  ├─ Get available room count
  └─ Return pricing & availability details
  ↓
User Confirms Booking
  ↓ API: POST /api/booking/create
Validate Booking
  ├─ Check room availability again (race condition prevention)
  ├─ Validate guest details
  ├─ Validate check-in/check-out dates
  ├─ Verify payment method
  └─ Calculate final price
  ↓
Create Booking Record
  ├─ Generate booking number (transaction ID)
  ├─ Create Booking record with status="initial"
  ├─ Create BookedRoom records (one per date/room)
  ├─ Reserve rooms in database
  ├─ Create payment request
  └─ Add booking to queue for notifications
  ↓
Process Payment
  ├─ Validate payment system configuration
  ├─ Initiate payment gateway transaction
  └─ Return payment URL/token
  ↓
User Completes Payment
  ├─ Payment gateway processes payment
  └─ Sends webhook to application
  ↓
Webhook Handler
  ├─ Verify webhook signature
  ├─ Update payment status
  ├─ Update booking status to "confirmed"
  ├─ Log payment
  ├─ Send confirmation email to user
  ├─ Send notification to hotel owner
  └─ Log all actions
  ↓
END
```

### 4.2 Payment Processing Flow

```
START
  ↓
Select Payment Method
  ├─ Stripe
  ├─ Razorpay
  ├─ PayPal
  ├─ Bank Transfer
  ├─ Cash
  └─ Wallet
  ↓
Validate Payment System
  ├─ Check if configured for hotel
  ├─ Verify API credentials available
  └─ Check if active/enabled
  ↓
Create Payment Record
  ├─ Store amount, currency, method
  ├─ Generate reference ID
  └─ Status = "pending"
  ↓
For Online Payments
  ├─ Prepare request for gateway
  ├─ Add booking details
  ├─ Add callback URL
  └─ Send to payment gateway
  ↓
User Completes Payment on Gateway
  ├─ User submits card/account details
  └─ Gateway processes transaction
  ↓
Payment Gateway Returns Result
  ├─ Success:  Sends webhook with transaction ID
  ├─ Failure: Redirects to error page
  └─ Pending: Sends pending status
  ↓
Handle Webhook
  ├─ Extract payment data
  ├─ Verify webhook signature
  ├─ Log webhook receipt
  └─ Process payment status
  ↓
Update Payment Status
  ├─ Status = "paid" / "failed" / "pending"
  ├─ Update payment record
  ├─ Update booking status
  ├─ Log payment transaction
  └─ Update owner balance
  ↓
Send Notifications
  ├─ Email confirmation to user
  ├─ Push notification
  ├─ Notify hotel owner
  └─ Log notification sent
  ↓
END
```

### 4.3 Staff Management Flow

```
START
  ↓
Create Department
  ├─ Owner creates department (e.g., "Housekeeping")
  ├─ Store department name & details
  └─ Assign to hotel
  ↓
Create Position
  ├─ Define role (e.g., "Housekeeper", "Manager")
  ├─ Link to department
  └─ Set salary/wage details
  ↓
Hire Employee
  ├─ Add basic info (name, email, phone)
  ├─ Upload ID proof
  ├─ Assign to position
  ├─ Assign to department
  ├─ Set start date
  └─ Create employee record
  ↓
Create Work Shift
  ├─ Define shift type (day/night/custom)
  ├─ Set start & end times
  ├─ Assign employees to shift
  └─ Set hotel/location
  ↓
Daily Operations
  ├─ Employee clocks in (mobile app / portal)
  ├─ Log check-in time
  ├─ Employee works
  ├─ Employee clocks out
  ├─ Log check-out time
  └─ Calculate hours worked
  ↓
Generate Attendance
  ├─ Record daily attendance
  ├─ Mark present/absent/leave
  ├─ Track hours worked
  └─ Track overtime
  ↓
Handle Leave Request
  ├─ Employee submits leave request
  ├─ Manager receives notification
  ├─ Manager approves/rejects
  ├─ If approved: Block dates, update availability
  └─ Notify employee
  ↓
Generate Payroll
  ├─ Compile attendance data
  ├─ Calculate base salary
  ├─ Add overtime charges
  ├─ Deduct absences
  ├─ Apply bonuses/awards
  └─ Generate payslip
  ↓
END
```

### 4.4 Vendor Website Setup Flow (New)

```
START
  ↓
Vendor Configures Domain
  ├─ Enters subdomain (e.g., "myhotel")
  ├─ OR Enters custom domain (e.g., "hotel.com")
  └─ Saves settings
  ↓
System Validation
  ├─ Check if subdomain available
  ├─ Check DNS for custom domain (CNAME)
  └─ Create VendorWebsite record
  ↓
Theme Customization
  ├─ Vendor uploads logo, favicon
  ├─ Selects colors & fonts
  ├─ Configures Homepage sections
  └─ Publishes pages
  ↓
Guest Visits Website
  ├─ Middleware detects domain
  ├─ Loads Vendor Theme
  └─ Displays Hotel Content
  ↓
END
```

### 4.5 Unified POS & Master Folio Flow (v3.1.0)

```
START
  ↓
Guest orders at Restaurant / Bar
  ├─ Staff opens POS Dashboard (Web or App)
  ├─ Selects Table (e.g. Table 4) or Walk-in
  └─ Adds items to Cart (Pizza, Drinks)
  ↓
Staff Proceeds to Checkout
  ├─ Calculates Subtotal, Tax, Discounts
  └─ Selects Payment Method
  ↓
IF Payment Method = "Charge to Room"
  ├─ System lists Active Bookings (Checked-in Guests)
  ├─ Staff selects Guest Booking ID
  ├─ System validates booking status
  └─ Appends total to `booking_restaurant_charges` or `booking_bar_charges`
  ↓
ELSE IF Payment Method = "Cash/Card"
  ├─ Process payment immediately
  └─ Mark Order as Paid
  ↓
Order Fulfillment
  ├─ Send ticket to Kitchen/Bar via Thermal Printer
  ├─ Update Table Occupancy Status
  └─ Deduct inventory stock (ml for drinks, qty for food)
  ↓
Guest Checkout (Later)
  ├─ Receptionist opens Booking Master Folio
  ├─ System aggregates Room Fares + POS Charges
  ├─ Generates unified PDF Invoice
  └─ Guest pays final balance
  ↓
END
```

---

## 5. Data Flow Architecture

### 5.1 Database Design Pattern

**Schema-based Multi-tenancy with Filtering:**

```sql
-- All tenant tables have owner_id and hotel_id
CREATE TABLE bookings (
    id BIGINT PRIMARY KEY,
    owner_id BIGINT,           -- Tenant identifier
    hotel_id BIGINT,           -- Hotel within tenant
    user_id BIGINT,
    booking_number VARCHAR(40),
    check_in DATE,
    check_out DATE,
    total_room INT,
    booking_daily_price DECIMAL(28,8),
    tax_charge DECIMAL(28,8),
    status TINYINT,
    created_at TIMESTAMP,
    updated_at TIMESTAMP,
    
    FOREIGN KEY (owner_id) REFERENCES owners(id),
    FOREIGN KEY (hotel_id) REFERENCES hotels(id),
    FOREIGN KEY (user_id) REFERENCES users(id),
    INDEX idx_owner_hotel (owner_id, hotel_id),
    INDEX idx_booking_number (booking_number)
);

-- Scope queries with:  Booking:: currentOwner()->where(...)
```

### 5.2 Query Optimization Strategies

```php
// 1. Use eager loading to prevent N+1
$bookings = Booking::with('bookedRooms', 'payments', 'guest')
    ->currentOwner()
    ->paginate();

// 2. Use select for specific columns
$owners = Owner::select('id', 'firstname', 'email', 'status')
    ->where('status', Status::USER_ACTIVE)
    ->get();

// 3. Use indexes on frequent queries
// owner_id, hotel_id, created_at, booking_number, status

// 4. Use caching for expensive queries
Cache::remember("owner_{$ownerId}_stats", 3600, function() {
    return Owner::find($ownerId)->getStatistics();
});
```

---

## 6. Security Architecture

### 6.1 Authentication & Authorization

```
Request
  ↓
Middleware:  Check Token/Session
  ├─ Valid Token → Set Auth Guard
  ├─ Invalid → Return 401 Unauthorized
  └─ Expired → Refresh Token
  ↓
Route: Check Authorization
  ├─ User can view own data
  ├─ Admin can view all data
  ├─ Owner can view own hotel data
  └─ Guest can view own booking
  ↓
Action: Execute with Scoped Context
  ├─ Queries filtered by owner_id
  ├─ Results validated for access
  └─ Audit logged
```

### 6.2 Data Protection

```
Sensitive Fields (Encrypted at Rest)
├─ ID Proof Images (stored in secure folder)
├─ Credit Card Details (via payment gateway, never stored)
├─ Banking Info (encrypted)
└─ Personal Contact (hashed in some cases)

Payment Card Protection
├─ PCI Compliance (no card storage)
├─ All payments via secure gateways
├─ Webhook signature verification
└─ SSL/TLS encryption in transit

Session Management
├─ Secure cookies (HttpOnly, Secure, SameSite)
├─ CSRF token validation
├─ Session timeout (30 minutes)
└─ Token refresh mechanism
```

---

## 7. Integration Points

### 7.1 External Integrations

```
Application ←→ Payment Gateways
    ├─ Stripe (Credit cards, Apple Pay)
    ├─ Razorpay (India)
    ├─ PayPal (Worldwide)
    └─ Flutterwave (Africa)

Application ←→ Email Service
    ├─ SMTP (Gmail, custom)
    ├─ Mailgun
    └─ AWS SES

Application ←→ SMS/WhatsApp
    ├─ Twilio
    ├─ AWS SNS
    └─ Nexmo

Application ←→ Cloud Storage
    ├─ AWS S3
    ├─ Google Cloud Storage
    └─ Azure Blob

Application ←→ Analytics
    ├─ Google Analytics
    ├─ Mixpanel
    └─ Custom logging
```

### 7.2 Webhook Handling

```
External Service
    ↓ (HTTP POST)
Webhook Handler (app/Http/Middleware/VerifyWebhookSignature)
    ├─ Extract signature
    ├─ Verify against secret
    ├─ Log webhook receipt
    ├─ Extract data
    ├─ Queue job for processing
    └─ Return 200 OK immediately
    ↓
Background Job Queue
    ├─ Process webhook data
    ├─ Update database
    ├─ Send notifications
    └─ Log completion
```

---

## 8. Scalability Architecture

### 8.1 Caching Strategy

```
Cache Hierarchy: 
    ↓
1. Redis Cache (Primary)
    ├─ Query results (5 min)
    ├─ User sessions (30 min)
    ├─ Hotel data (1 hour)
    └─ Room availability (5 min)
    ↓
2. Application Cache
    ├─ Configuration
    ├─ Language files
    └─ View components
    ↓
3. Browser Cache
    ├─ Static assets (1 year)
    ├─ API responses (5 min)
    └─ CSS/JS
```

### 8.2 Database Scaling

```
Read Replicas (Optional)
    ↓
Primary Database (Writes)
    ├─ All writes go here
    ├─ Updates propagate to replicas
    └─ Indexing optimized for writes
    ↓
Read Replicas (Read-only)
    ├─ Heavy queries (reports, analytics)
    ├─ Slave lag acceptable
    └─ Reduces load on primary
```

### 8.3 Queue-Based Asynchronous Processing

```
Synchronous Actions
├─ User login
├─ Booking search
└─ Payment initiation

Queued Actions (Background Jobs)
├─ Send emails
├─ Process webhooks
├─ Generate reports
├─ Calculate commissions
├─ Update analytics
├─ Resize images
└─ Sync external data
```

---

## 9. Monitoring & Observability

### 9.1 Application Monitoring

```
Metrics Tracked:
├─ API Response Times
├─ Error Rates
├─ Payment Success Rate
├─ Booking Conversion Rate
├─ Queue Job Failures
├─ Database Query Performance
├─ Cache Hit Rate
└─ Memory/Disk Usage
```

### 9.2 Logging Strategy

```
Logs Collected:
├─ Application Logs (daily rotation)
├─ Access Logs (request/response)
├─ Error Logs (exceptions, errors)
├─ Payment Logs (all transactions)
├─ Booking Logs (lifecycle events)
├─ Audit Logs (admin actions)
└─ System Logs (cron, queue)
```

---

## 10. Deployment Architecture

### 10.1 Deployment Pipeline

```
Code Push to Main Branch
    ↓ (GitHub webhook)
Automated Tests
    ├─ Unit Tests
    ├─ Integration Tests
    └─ API Tests
    ↓
Build Artifacts
    ├─ Compile assets
    ├─ Generate cache files
    └─ Prepare deployment
    ↓
Staging Deployment
    ├─ Deploy to staging server
    ├─ Run smoke tests
    └─ Manual QA
    ↓
Production Deployment (Manual approval)
    ├─ Run migrations
    ├─ Deploy application code
    ├─ Clear cache
    ├─ Warm up cache
    └─ Verify health checks
    ↓
Post-Deployment
    ├─ Monitor error rates
    ├─ Check response times
    ├─ Verify key features
    └─ Monitor user traffic
```

### 10.2 Server Architecture

```
Load Balancer (Nginx)
    ├─ SSL Termination
    ├─ Request routing
    └─ Health checking
    ↓
Application Servers (Multiple)
    ├─ Laravel application
    ├─ PHP-FPM processes
    └─ Background workers
    ↓
Database Server (Managed)
    ├─ MySQL/MariaDB
    ├─ Automated backups
    └─ Point-in-time recovery
    ↓
Cache Server
    ├─ Redis cluster
    └─ Session storage
    ↓
File Storage
    ├─ AWS S3 (or similar)
    ├─ CDN distribution
    └─ Image resizing
```

---

## 11. Performance Considerations

### 11.1 Query Optimization

- Use database indexes on frequently queried columns
- Implement pagination (avoid loading all records)
- Use eager loading (prevents N+1 queries)
- Cache expensive calculations
- Archive old data to cold storage

### 11.2 Frontend Optimization

- Lazy load images
- Minify CSS/JS
- Use CDN for static assets
- Implement progressive enhancement
- Optimize database queries

### 11.3 API Optimization

- Use pagination with cursor-based navigation
- Implement field filtering
- Compress responses (gzip)
- Use HTTP caching headers
- Implement rate limiting

---

## 12. Disaster Recovery

### 12.1 Backup Strategy

```
Database Backups
├─ Hourly snapshots (7 days retention)
├─ Daily backups (30 days retention)
├─ Weekly backups (1 year retention)
└─ Geographic redundancy

File Backups
├─ S3 versioning enabled
├─ Cross-region replication
└─ Point-in-time restore
```

### 12.2 Recovery Procedures

- RTO (Recovery Time Objective): 1 hour
- RPO (Recovery Point Objective): 1 hour
- Automated failover to standby database
- DNS failover for traffic routing
- Regular disaster recovery drills

---

## 13. Vendor Website & Domain Architecture
    
### 13.1 Multi-Site Architecture
The system employs a sophisticated multi-site architecture allowing each vendor to operate a distinct website.

```
Request
  ↓
Middleware (DomainMapping)
  ├─ Check Hostname (e.g., hotel.com, sub.app.com)
  ├─ Lookup Vendor/Hotel in Database
  ├─ Invalid Domain → 404 / Landing Page
  └─ Valid Domain → Set Tenant Context
  ↓
Service Provider (TenantServiceProvider)
  ├─ Load Vendor Settings (Theme, Config)
  ├─ Override View Paths (if custom theme)
  └─ Inject Global Variables (Logo, Contact)
  ↓
Controller
  ├─ Fetch Content filtered by Tenant
  └─ Return View
```

### 13.2 Domain Management
- **Subdomains**: Wildcard DNS record `*.app.com` points to the main server. Middleware extracts the subdomain to identify the vendor.
- **Custom Domains**: Vendors configure CNAME records. The system verifies DNS propagation before activation.
- **SSL**: Cloudflare API integration automatically provisions SSL certificates for custom domains.

### 13.3 Vendor CMS Structure
New database tables supporting the CMS:
- `cms_pages`: Stores dynamic page content (About, Terms, etc.).
- `cms_sections`: Reusable page blocks (Hero, Features, Testimonials).
- `vendor_settings`: Stores theme config (colors, fonts, logos).
- `domain_settings`: Stores custom domain and DNS verification status.

---

## Conclusion

This multi-tenant, service-oriented architecture provides: 

✅ Scalability for unlimited hotels and users  
✅ Security with role-based access control  
✅ Performance with caching and optimization  
✅ Reliability with queue-based processing  
✅ Maintainability with clear separation of concerns  

For detailed code examples and configuration, refer to the README. md and inline code comments. 
```

Here is the ER Diagram: 

````markdown name=ER_DIAGRAM. md
# PixelGo HMS - Entity Relationship Diagram

## Complete ER Diagram (Mermaid Format)

```mermaid
erDiagram
    %% Core Users & Authentication
    USER {
        bigint id PK
        string email UK
        string username UK
        string mobile
        string password
        decimal balance
        tinyint status
    }

    OWNER {
        bigint id PK
        string email UK
        string username UK
        string mobile
        string password
        decimal balance
        date expire_at
        bigint parent_id FK
        tinyint status
    }

    GUEST_ACCOUNT {
        bigint id PK
        bigint hotel_id FK
        string email
        string phone
        string password
        boolean is_active
        timestamp last_login_at
    }

    %% Hotel & Configuration
    HOTEL {
        bigint id PK
        bigint owner_id FK
        string name
        string slug
        boolean is_default
    }

    HOTEL_SETTING {
        bigint id PK
        bigint hotel_id FK
        string tax_name
        decimal tax_percentage
        string currency
    }

    %% Vendor Website & CMS
    VENDOR_WEBSITE {
        bigint id PK
        bigint hotel_id FK
        string domain_type "subdomain|custom"
        string subdomain
        string custom_domain
        boolean is_domain_verified
        string primary_color
        string seo_title
    }

    WEBSITE_PAGE {
        bigint id PK
        bigint vendor_website_id FK
        string title
        string slug
        text content
        boolean is_published
    }

    TENANT_CUSTOM_DOMAIN {
        bigint id PK
        bigint vendor_id FK
        string custom_domain
        string cname_target
        boolean ssl_status
    }

    %% Booking Engine
    ROOM_TYPE {
        bigint id PK
        bigint hotel_id FK
        string name
        decimal daily_price
        integer total_adult
        integer total_child
    }

    ROOM {
        bigint id PK
        bigint room_type_id FK
        string room_number
        tinyint status
    }

    BOOKING {
        bigint id PK
        string booking_number UK
        bigint user_id FK "Platform User"
        bigint guest_account_id FK "Hotel Guest"
        bigint hotel_id FK
        date check_in
        date check_out
        decimal total_amount
        decimal paid_amount
        tinyint status "0:Initial, 1:Confirmed, 3:Cancelled"
    }

    BOOKED_ROOM {
        bigint id PK
        bigint booking_id FK
        bigint room_id FK
        date booked_for
        decimal fare
    }

    %% Payments
    PAYMENT {
        bigint id PK
        bigint booking_id FK
        decimal amount
        string method
        string status
        string transaction_id
    }

    %% Relationships
    OWNER ||--|{ HOTEL : owns
    HOTEL ||--|| HOTEL_SETTING : has
    HOTEL ||--|| VENDOR_WEBSITE : has
    VENDOR_WEBSITE ||--|{ WEBSITE_PAGE : contains
    OWNER ||--|{ TENANT_CUSTOM_DOMAIN : manages

    HOTEL ||--|{ ROOM_TYPE : offers
    ROOM_TYPE ||--|{ ROOM : contains
    
    HOTEL ||--|{ GUEST_ACCOUNT : registers
    GUEST_ACCOUNT ||--|{ BOOKING : makes
    USER ||--|{ BOOKING : makes

    BOOKING ||--|{ BOOKED_ROOM : includes
    ROOM ||--|{ BOOKED_ROOM : reserved_in
    BOOKING ||--|{ PAYMENT : generates

    %% Additional Modules
    HRM_DEPARTMENT {
        bigint id PK
        string name
    }

    HRM_EMPLOYEE {
        bigint id PK
        bigint hotel_id FK
        bigint department_id FK
        string name
        string designation
    }

    EXTRA_SERVICE {
        bigint id PK
        bigint room_type_id FK
        string name
        decimal price
    }

    CORPORATE_RATE {
        bigint id PK
        bigint room_type_id FK
        string company_name
        decimal discount_percentage
    }

    RESTAURANT_ORDER {
        bigint id PK
        bigint hotel_id FK
        decimal total_amount
    }

    HOTEL ||--|{ HRM_EMPLOYEE : employs
    HRM_DEPARTMENT ||--|{ HRM_EMPLOYEE : has
    HOTEL ||--|{ RESTAURANT_ORDER : processes
    ROOM_TYPE ||--|{ EXTRA_SERVICE : offers
    ROOM_TYPE ||--|{ CORPORATE_RATE : offers
```

### 6.1 Detailed Data Dictionary

#### Core Modules
```
HRM_POSITION {
    bigint id PK
    bigint owner_id FK
    bigint hotel_id FK
    string position_name
    text position_details
    timestamp created_at
}

HRM_EMPLOYEE {
    bigint id PK
    bigint owner_id FK
    bigint hotel_id FK
    bigint department_id FK
    bigint position_id FK
    string first_name
    string last_name
    string email
    string phone
    text address
    date date_of_birth
    date hire_date
    decimal salary
    tinyint status
    timestamp created_at
}

HRM_LEAVE_TYPE {
    bigint id PK
    bigint owner_id FK
    bigint hotel_id FK
    string name
    integer total_days
    timestamp created_at
}

HRM_LEAVE {
    bigint id PK
    bigint owner_id FK
    bigint hotel_id FK
    bigint employee_id FK
    bigint leave_type_id FK
    date start_date
    date end_date
    string reason
    tinyint status "0: pending|1:approved|2:rejected"
    timestamp created_at
}

HRM_ATTENDANCE {
    bigint id PK
    bigint owner_id FK
    bigint hotel_id FK
    bigint employee_id FK
    date date
    time check_in_time
    time check_out_time
    string status "present|absent|leave"
    timestamp created_at
}

STAFF_SHIFT {
    bigint id PK
    bigint owner_id FK
    bigint hotel_id FK
    bigint employee_id FK
    string shift_name
    time start_time
    time end_time
    date shift_date
    integer duration_hours
    timestamp created_at
}
```

#### Transport & Parking
```
TRANSPORT_VEHICLE {
    bigint id PK
    bigint owner_id FK
    bigint hotel_id FK
    string vehicle_name
    string vehicle_number
    string vehicle_type
    string vehicle_model
    integer seating_capacity
    bigint driver_id FK
    tinyint status
    timestamp created_at
}

TRANSPORT_DRIVER {
    bigint id PK
    bigint owner_id FK
    bigint hotel_id FK
    string name
    string phone
    string license_number
    string address
    tinyint status
    timestamp created_at
}

TRANSPORT_BOOKING {
    bigint id PK
    bigint owner_id FK
    bigint hotel_id FK
    bigint booking_id FK
    bigint guest_id FK
    bigint vehicle_id FK
    bigint driver_id FK
    string pickup_location
    string drop_location
    datetime pickup_time
    decimal amount
    tinyint status
    timestamp created_at
}

PARKING_ZONE {
    bigint id PK
    bigint owner_id FK
    bigint hotel_id FK
    string name
    string description
    tinyint status
    timestamp created_at
}

PARKING_SLOT {
    bigint id PK
    bigint owner_id FK
    bigint hotel_id FK
    bigint parking_zone_id FK
    string slot_number
    string vehicle_type
    tinyint status
    timestamp created_at
}

PARKING_VEHICLE {
    bigint id PK
    bigint owner_id FK
    bigint parking_slot_id FK
    bigint guest_id FK
    string vehicle_number
    string vehicle_type
    datetime check_in
    datetime check_out
    tinyint status
    timestamp created_at
}
```

#### Restaurant Management
```
RESTAURANT_CATEGORY {
    bigint id PK
    bigint owner_id FK
    string name
    timestamp created_at
}

RESTAURANT_MENU {
    bigint id PK
    bigint owner_id FK
    bigint category_id FK
    string name
    text description
    decimal price
    string image
    tinyint status
    timestamp created_at
}

RESTAURANT_TABLE {
    bigint id PK
    bigint vendor_id FK
    bigint area_id FK
    string name
    integer capacity
    boolean is_active
    timestamp created_at
}

RESTAURANT_ORDER {
    bigint id PK
    bigint owner_id FK
    bigint booking_id FK
    string reference
    decimal subtotal
    decimal tax
    decimal grand_total
    decimal paid_amount
    string status "open|billed|paid"
    text special_instructions
    boolean charge_to_room
    timestamp created_at
}

RESTAURANT_ORDER_ITEM {
    bigint id PK
    bigint order_id FK
    bigint menu_item_id FK
    integer quantity
    decimal unit_price
    decimal total_price
    timestamp created_at
}
```

#### System & Notifications
```
REVIEW_RATING {
    bigint id PK
    bigint user_id FK
    bigint owner_id FK
    decimal rating
    text review
    timestamp created_at
}

ADMIN_NOTIFICATION {
    bigint id PK
    bigint user_id FK
    string title
    string click_url
    timestamp created_at
}

PUSH_NOTIFICATION {
    bigint id PK
    bigint user_id FK
    string title
    string message
    tinyint read
    timestamp created_at
}

BOOKING_ACTION_HISTORY {
    bigint id PK
    bigint booking_id FK
    string action
    text details
    bigint owner_id FK
    bigint action_by FK
    timestamp created_at
}
```

#### Vendor Website & CMS
```
VENDOR_WEBSITE {
    bigint id PK
    bigint owner_id FK
    bigint hotel_id FK
    string domain_type "subdomain|custom"
    string subdomain
    string custom_domain
    boolean is_domain_verified
    string primary_color
    string secondary_color
    text custom_css
    boolean is_active
    timestamp created_at
}

WEBSITE_PAGE {
    bigint id PK
    bigint vendor_website_id FK
    string title
    string slug
    text content
    string template_type
    boolean is_published
    timestamp created_at
}

TENANT_CUSTOM_DOMAIN {
    bigint id PK
    bigint vendor_id FK
    string custom_domain
    string cname_target
    boolean ssl_status
    string verification_status
    timestamp created_at
}

GUEST_ACCOUNT {
    bigint id PK
    bigint hotel_id FK
    string firstname
    string lastname
    string email
    string phone
    string password
    boolean is_active
    timestamp last_login_at
    timestamp created_at
}
```