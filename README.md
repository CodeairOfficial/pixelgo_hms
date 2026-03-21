# PixelGo HMS - Hotel Management & Booking System

**Version:** 2.7.2
**Status:** Production Ready  
**Technology Stack:** Laravel (Blade), PHP, JavaScript, CSS  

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

**PixelGo HMS** is a comprehensive, multi-vendor hotel booking SaaS platform that empowers hotel owners to manage their properties efficiently.  It provides a complete ecosystem for property management, bookings, payments, and guest services.

### Core Capabilities

- **Multi-Tenant Architecture**: Support unlimited hotels and vendors
- **Multiple Booking Types**: Daily, Hourly, Monthly room bookings
- **Payment Integration**: Stripe, Razorpay, PayPal, Flutterwave, Bank Transfer, Cash
- **Advanced Pricing**: Dynamic pricing, corporate rates, loyalty programs
- **Staff & HRM**: Employee management, departments, positions, shifts
- **Services**: Restaurant management, transport/parking services
- **Guest Experience**: KYC verification, loyalty tracking, service requests
- **Financial Management**: Real-time reports, commissions, settlements
- **Vendor Websites**: Dedicated websites for each hotel with custom domain support
- **CMS & Page Builder**: Drag-and-drop builder for vendor websites

---

## ✨ Features

### 🌐 Vendor Website System (New in v2.6.9)
- **Dedicated Hotel Websites**: Each vendor/hotel gets a unique, standalone website.
- **Subdomain Support**: Instant subdomains (e.g., `hotelname.pixelgo.com`).
- **Custom Domain Support**: Vendors can connect their own domains (e.g., `www.luxuryhotel.com`).
- **Cloudflare Integration**: Automatic SSL provisioning for custom domains.
- **Theme Customization**: Vendors can customize logos, colors, fonts, and layout.

### 📝 Vendor CMS & Page Builder
- **Drag-and-Drop Page Builder**: Manage Homepage, Features, Gallery, FAQ, and About pages.
- **Content Management**: Dynamic control over testimonials, sliders, and SEO meta tags.
- **Blog & Newsletter**: Integrated blogging platform and newsletter subscription for each hotel.
- **Analytics & Widgets**: Google Analytics, Facebook Pixel, and Chat widgets integration per site.

### 👥 User & Guest Portals
- **Unified Guest Account**: Guests can log in across all vendor websites with a single account.
- **Vendor-Specific Guest Portal**: Dedicated dashboard for guests on each vendor's website.
- **Booking Management**: Guests can view history, manage bookings, and download invoices.
- **Wishlist & Reviews**: Guests can save hotels and leave reviews with moderation.

### 🏨 Hotel Management
- Multiple hotels per vendor
- Hotel settings (name, location, contact, tax configuration)
- Room type management (daily, hourly, monthly pricing)
- Room inventory management
- Hotel-specific configurations

### 🛏️ Room Management
- Dynamic pricing by type and duration
- Discounts and promotional pricing
- Corporate rates with contract management
- Room availability tracking
- Multi-room bookings

### 📅 Booking System
- **Daily Bookings**: Standard room bookings with check-in/check-out dates
- **Hourly Bookings**: Flexible hourly rental with specific times
- **Monthly Bookings**:  Long-term stays with monthly pricing
- **Booking Requests**: Customers can request bookings (approval-based)
- **Booking States**: Initial, Confirmed, Cancelled, Checked-out
- **Booking Modifications**: Date changes, room changes, cancellations

### 💰 Payment Processing
- Multiple payment gateways
- Partial and full payments
- Cash, bank transfer, and wallet payments
- Payment logs and history
- Refund management
- Currency support

### 👥 User Management
- **Guests**: Walk-in and registered guests
- **Users**: App users (customers)
- **Owners**: Hotel vendors (property managers)
- **Admin**: Platform administrators
- **Staff**: Hotel staff (reception, housekeeping, management)

### 🔐 KYC & Verification
- ID proof upload (front/back)
- Multiple ID types support (Passport, Driving License, Aadhar, etc.)
- Email verification
- Mobile verification
- Two-factor authentication (2FA)

### 🍽️ Restaurant Management
- Menu management with categories
- Table reservation system
- Restaurant orders and billing
- Integration with room charges
- Payment tracking

### 🚗 Transport & Parking
- Vehicle management
- Driver management
- Transport bookings
- Parking zone and slot management
- Vehicle tracking

### 👨‍💼 Staff & HRM
- Department management
- Position/designation management
- Employee records
- Attendance tracking
- Leave management (with approval workflow)
- Holiday management
- Staff shifts (day, night shifts)
- Awards and recognition

### 📊 Loyalty Program
- Guest booking history tracking
- Loyalty points/waivers
- Repeat customer discounts
- Guest preferences

### 🔔 Notifications
- Push notifications
- Email notifications
- SMS notifications (WhatsApp integration available)
- Booking reminders
- Admin alerts

### 📱 API & Integration
- **RESTful API**: Comprehensive API for all system functions.
- **Social Login**: Google, Facebook, Apple login support.
- **Multi-language**: Global language support.
- **SEO Automation**: Automatic Sitemap, Robots.txt, and Meta Tag generation for all vendor sites.
- **Custom Domain API**: Endpoints for domain verification and configuration.

### 📝 Changelog Management System (New in v2.7.2)
- **Rich Text Editor**: Integrated TinyMCE for creating rich, formatted changelogs.
- **Structured Updates**: Dedicated fields for Added, Fixed, Improved, Technical, and Business Impact.
- **HTML Storage**: Content is stored as HTML for rendering nested lists, code blocks, and media.
- **Smart Popups**: Automatic "What's New" popup for users/admins to see the latest changes.

---

## 🏗️ System Architecture

### Architecture Pattern:  **Multi-Tenant Laravel Application**
