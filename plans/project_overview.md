# Hotel Management System - Comprehensive Project Overview

## Project Summary
**Project Name:** PixelGo Hotel Management System (HMS)  
**Version:** 3.6.5 (Backend), 3.2.0+1 (Mobile App)  
**Type:** Multi-tenant Hotel Booking Platform with Room Extension Management  
**Architecture:** Laravel Backend + Flutter Mobile App (Cross-platform)

## System Architecture

### 1. Backend (Laravel)
- **Framework:** Laravel 11.x with PHP 8.3+
- **Authentication:** Laravel Sanctum for API token-based authentication
- **Database:** MySQL with extensive migrations (150+ tables)
- **Key Features:**
  - Multi-tenant architecture supporting multiple hotels per owner
  - Role-based permission system with granular access control
  - RESTful API with separate routes for Admin, Owner, User, and Guest
  - Payment gateway integration (Stripe, Razorpay, PayPal, etc.)
  - Real-time notifications and messaging
  - File management with image optimization
  - Cron jobs for automated tasks

### 2. Mobile App (Flutter)
- **Framework:** Flutter 3.11.0+
- **Platforms:** Android, iOS, Web, Windows, macOS, Linux
- **State Management:** Provider pattern
- **Navigation:** GoRouter for advanced routing
- **Key Features:**
  - Multi-role support (Admin, Owner, Guest)
  - Firebase integration for push notifications
  - Offline logging and error tracking
  - Secure storage for authentication tokens
  - Camera and file picker integration
  - Google Maps integration

## User Roles and Permissions

### 1. **Admin**
- System-wide management
- Hotel owner management
- Platform configuration
- Financial oversight

### 2. **Owner/Hotel Manager**
- Multi-hotel management (can own/manage multiple properties)
- Staff management with HRM module
- Financial reporting and analytics
- Room and inventory management
- Restaurant and bar operations

### 3. **Staff**
- Role-based permissions (Front Desk, Housekeeping, Restaurant, etc.)
- Task assignment and completion tracking
- Limited access based on assigned modules

### 4. **Guest**
- Room booking and management
- Restaurant ordering
- Service requests
- Payment processing

## Core Business Modules

### 1. **Hotel Management**
- Multi-hotel support with individual settings
- Room type management with pricing rules
- Amenity and facility configuration
- Seasonal and demand-based pricing
- Corporate rate management

### 2. **Booking & Reservation System**
- Real-time availability checking
- Multiple booking types (Daily, Hourly, Monthly)
- Grace period and waiver management
- Extension and early checkout handling
- Loyalty program integration

### 3. **Restaurant & Bar Management**
- Menu management with variants
- Inventory tracking and stock alerts
- Table management with occupancy status
- Order processing (Dine-in, Takeaway, Delivery)
- Kitchen display system
- Waste and damage logging

### 4. **Human Resource Management (HRM)**
- Department and position management
- Attendance tracking with shift management
- Payroll processing
- Leave management with approval workflow
- Duty roster scheduling
- Holiday configuration

### 5. **Housekeeping & Operations**
- Cleaning workflow management
- Maintenance ticket system
- Laundry service management
- Task assignment and tracking
- Quality control checklists

### 6. **Financial Management**
- Transaction tracking
- Payment gateway integration
- GST reporting (India-specific)
- Financial analytics and reporting
- Commission management for resellers

### 7. **Website & Guest Portal**
- Custom domain and subdomain support
- Hotel website builder
- Guest account management
- Online booking engine
- Review and testimonial system

### 8. **Additional Modules**
- **Parking Management:** Slot allocation and vehicle tracking
- **Event Management:** Venue booking and package management
- **Banquet Management:** Large event planning and booking
- **Resort Activities:** Activity booking and management
- **Bar Management:** Separate from restaurant with alcohol tracking
- **POS System:** Point of sale for retail operations

## Database Schema Highlights

### Core Entities:
- **Users:** Admin, Owner, Guest, Staff
- **Hotels:** Multi-tenant property management
- **Rooms:** Room types, amenities, pricing
- **Bookings:** Reservation management with extensions
- **Transactions:** Financial records
- **Inventory:** Restaurant, bar, and housekeeping items

### Key Relationships:
- One Owner → Many Hotels
- One Hotel → Many Rooms, Staff, Bookings
- One Booking → Many Services (Restaurant, Bar, Laundry, etc.)
- Role-based permission system with wildcard support

## API Structure

### Base URLs:
- Admin: `https://pixelgo.live/api/admin`
- Owner: `https://pixelgo.live/api/owner` 
- User/Guest: `https://pixelgo.live/api/user`

### Authentication:
- Token-based authentication using Laravel Sanctum
- Role-specific API endpoints
- Middleware for permission checking and hotel context

### Key Endpoint Categories:
- Authentication (Login, Register, Password Reset)
- Hotel Management (CRUD operations, settings)
- Booking Management (Availability, booking, extensions)
- Restaurant Operations (Orders, inventory, tables)
- HRM (Attendance, payroll, leaves)
- Financial (Transactions, reports, payments)

## Mobile App Features

### Owner App Features:
1. **Dashboard:** Real-time analytics and KPIs
2. **Hotel Management:** Multi-hotel switching and configuration
3. **Booking Management:** Check-in/out, extensions, service addition
4. **Restaurant POS:** Table management, order taking, billing
5. **HRM:** Staff management, attendance, payroll
6. **Housekeeping:** Task assignment and tracking
7. **Reports:** Financial, occupancy, performance analytics
8. **Website Management:** Guest portal configuration

### Guest App Features:
1. **Booking:** Search, book, modify reservations
2. **Services:** Restaurant ordering, laundry, amenities
3. **Payments:** Secure payment processing
4. **Communication:** Chat with hotel staff
5. **Reviews:** Submit feedback and ratings

## Technical Stack

### Backend:
- **PHP 8.3+** with Laravel 11.x
- **MySQL** database
- **Redis** for caching (implied by Laravel cache usage)
- **Payment Gateways:** Stripe, Razorpay, PayPal, Authorize.net, CoinGate, BTC Pay Server
- **Email Services:** SendGrid, Mailjet, PHPMailer
- **SMS Services:** Twilio, Vonage, MessageBird
- **File Storage:** Local and cloud storage options
- **Image Processing:** Intervention Image

### Mobile App:
- **Flutter 3.11.0+** with Dart
- **State Management:** Provider
- **Navigation:** GoRouter
- **Storage:** Shared Preferences, Secure Storage
- **Networking:** HTTP package with custom API client
- **Notifications:** Firebase Cloud Messaging
- **Permissions:** Permission Handler
- **File Handling:** File Picker, Image Picker

### Frontend (Web Admin):
- **Bootstrap 5** with custom CSS
- **jQuery** for interactive elements
- **Chart.js** for data visualization
- **Select2** for enhanced dropdowns
- **Date Range Picker** for date selection

## Deployment & Configuration

### Backend Deployment:
- Standard Laravel deployment requirements
- Environment configuration via `.env`
- Database migrations and seeding
- Cron job setup for scheduled tasks
- Storage link configuration for file access

### Mobile App Deployment:
- **Android:** Gradle-based build with signing configuration
- **iOS:** Xcode project with proper provisioning
- **Firebase:** Configuration for push notifications
- **API Configuration:** Base URL and endpoint configuration

### Configuration Files:
- `core/.env` - Laravel environment configuration
- `hotel-app/android/key.properties` - Android signing keys
- `hotel-app/pubspec.yaml` - Flutter dependencies
- `core/composer.json` - PHP dependencies

## Business Logic Highlights

### 1. **Multi-tenancy:**
- Each hotel operates as independent business unit
- Shared owner account across multiple hotels
- Hotel-specific configurations and settings
- Cross-hotel reporting for owners with multiple properties

### 2. **Pricing Engine:**
- Base pricing with seasonal adjustments
- Demand-based dynamic pricing
- Corporate and negotiated rates
- Discount rules and promotional pricing
- Hourly, daily, and monthly rate structures

### 3. **Inventory Management:**
- Real-time stock tracking
- Minimum stock alerts
- Waste and damage tracking
- Purchase order management
- Supplier management

### 4. **Financial Processing:**
- Multi-currency support
- Tax calculation (GST/VAT)
- Commission tracking for resellers
- Payment reconciliation
- Refund and waiver processing

## Security Features

### 1. **Authentication & Authorization:**
- Multi-factor authentication support
- Role-based access control
- Permission granularity to individual operations
- Session management with token expiration

### 2. **Data Protection:**
- Encrypted sensitive data storage
- Secure payment processing with PCI compliance
- GDPR-ready data handling
- Audit logging for critical operations

### 3. **API Security:**
- Rate limiting on sensitive endpoints
- CORS configuration
- Input validation and sanitization
- SQL injection prevention

## Integration Points

### 1. **Third-party Services:**
- **Payment Gateways:** Multiple options for global coverage
- **SMS Services:** For OTP and notifications
- **Email Services:** Transactional and marketing emails
- **Mapping:** Google Maps for location services
- **Weather:** OpenWeather API integration
- **Cloudflare:** For custom domain management

### 2. **External Systems:**
- **Accounting Software:** GST reporting exports
- **Channel Managers:** Potential integration points
- **Door Lock Systems:** Room access management
- **KYC Verification:** Identity verification services

## Scalability Considerations

### 1. **Database Design:**
- Indexed foreign keys for performance
- Caching layer for frequently accessed data
- Partitioning strategy for large datasets
- Archival strategy for historical data

### 2. **Application Architecture:**
- Service-oriented design with clear separation
- Queue system for background processing
- API rate limiting for resource protection
- Horizontal scaling capabilities

### 3. **Mobile App:**
- Offline capability for critical operations
- Efficient data synchronization
- Battery optimization for background tasks
- Adaptive UI for different device sizes

## Development Status & Roadmap

### Current Version Features:
- ✅ Multi-hotel management
- ✅ Restaurant and bar POS
- ✅ HRM with payroll
- ✅ Housekeeping operations
- ✅ Guest website portal
- ✅ Financial reporting
- ✅ Mobile apps for owners and guests

### Recent Additions (2026):
- Resort activity management
- Bar management with alcohol tracking
- Reseller/affiliate program
- Unified billing across modules
- Enhanced reporting with GST compliance

### Potential Future Enhancements:
- AI-powered pricing recommendations
- Predictive maintenance scheduling
- Guest behavior analytics
- Integration with smart room devices
- Mobile key functionality
- Voice assistant integration

## Project Structure

```
e:/hotel/
├── core/                    # Laravel Backend
│   ├── app/
│   │   ├── Models/         # 100+ Eloquent models
│   │   ├── Http/          # Controllers, Middleware
│   │   ├── Services/      # Business logic services
│   │   └── Traits/        # Reusable traits
│   ├── database/migrations # 150+ migration files
│   ├── routes/            # API and web routes
│   └── resources/views/   # Blade templates
├── hotel-app/              # Flutter Mobile App
│   ├── lib/
│   │   ├── features/      # Feature modules
│   │   │   ├── owner/     # Owner-facing features
│   │   │   ├── guest/     # Guest-facing features  
│   │   │   ├── admin/     # Admin features
│   │   │   └── auth/      # Authentication
│   │   ├── core/          # Shared utilities
│   │   └── shared/        # Common widgets
│   ├── android/           # Android configuration
│   ├── ios/               # iOS configuration
│   └── web/               # Web deployment
└── assets/                # Static assets (CSS, JS, images)
```

## Conclusion

The PixelGo Hotel Management System is a comprehensive, enterprise-grade solution for hotel operations management. Its multi-tenant architecture allows hotel chains and independent properties to manage all aspects of their business through a unified platform. The system's modular design, extensive feature set, and mobile-first approach make it suitable for hotels of all sizes, from small boutique properties to large resort chains.

The project demonstrates mature software architecture with proper separation of concerns, robust security measures, and scalability considerations for growth. The dual-platform approach (web admin + mobile apps) provides flexibility for staff and guests to interact with the system in the most convenient way for their needs.