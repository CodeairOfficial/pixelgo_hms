# Hotel Management System - Database Schema Analysis

## Overview
Based on analysis of 150+ migration files, this document provides a comprehensive view of the database schema for the PixelGo Hotel Management System. The schema supports multi-tenant architecture with extensive business modules.

## Core Entity Relationships

```mermaid
erDiagram
    users ||--o{ owners : "becomes"
    owners ||--o{ hotels : "owns"
    hotels ||--o{ rooms : "contains"
    hotels ||--o{ staff : "employs"
    hotels ||--o{ bookings : "receives"
    bookings ||--o{ booked_rooms : "includes"
    bookings ||--o{ transactions : "generates"
    bookings ||--o{ restaurant_orders : "linked_to"
    bookings ||--o{ bar_orders : "linked_to"
    rooms ||--o{ room_types : "belongs_to"
    staff ||--o{ roles : "assigned"
    roles ||--o{ permissions : "has"
    restaurant_orders ||--o{ restaurant_order_items : "contains"
    bar_orders ||--o{ bar_order_items : "contains"
```

## Core Tables Analysis

### 1. Users Table (`users`)
**Primary table for all user accounts**
```sql
CREATE TABLE users (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    firstname VARCHAR(40) NULL,
    lastname VARCHAR(40) NULL,
    username VARCHAR(40) UNIQUE NOT NULL,
    email VARCHAR(40) UNIQUE NOT NULL,
    dial_code VARCHAR(10) NULL,
    mobile VARCHAR(20) NULL,
    email_verified_at TIMESTAMP NULL,
    password VARCHAR(255) NOT NULL,
    country_code VARCHAR(10) NULL,
    country_name VARCHAR(80) NULL,
    city VARCHAR(50) NULL,
    state VARCHAR(50) NULL,
    zip VARCHAR(10) NULL,
    address TEXT NULL,
    status TINYINT DEFAULT 1 COMMENT '0: banned, 1: active',
    kyc_status TINYINT DEFAULT 0 COMMENT '0: unverified, 1: pending, 2: verified',
    ev TINYINT DEFAULT 0 COMMENT '0: email unverified, 1: email verified',
    sv TINYINT DEFAULT 0 COMMENT '0: mobile unverified, 1: mobile verified',
    ts TINYINT DEFAULT 0 COMMENT '0: 2FA off, 1: 2FA on',
    tv TINYINT DEFAULT 1 COMMENT '0: 2FA unverified, 1: 2FA verified',
    tsc VARCHAR(255) NULL,
    balance DECIMAL(28,8) DEFAULT 0,
    kyc_data TEXT NULL,
    kyc_rejection_reason VARCHAR(255) NULL,
    ver_code VARCHAR(40) NULL,
    ver_code_send_at TIMESTAMP NULL,
    remember_token VARCHAR(100) NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    deleted_at TIMESTAMP NULL
);
```

### 2. Owners Table (`owners`)
**Hotel owners/property managers**
```sql
CREATE TABLE owners (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    user_id BIGINT UNSIGNED NOT NULL,
    business_name VARCHAR(255) NULL,
    business_type VARCHAR(50) NULL,
    gstin VARCHAR(20) NULL,
    pan VARCHAR(20) NULL,
    status TINYINT DEFAULT 1,
    allowed_hotel_ids TEXT NULL, -- JSON array of hotel IDs
    business_mode VARCHAR(20) DEFAULT 'hotel',
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);
```

### 3. Hotels Table (`hotels`)
**Multi-tenant hotel properties**
```sql
CREATE TABLE hotels (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    owner_id BIGINT UNSIGNED NOT NULL,
    name VARCHAR(255) NOT NULL,
    slug VARCHAR(255) NULL,
    city_id BIGINT UNSIGNED NULL,
    location_id BIGINT UNSIGNED NULL,
    is_default BOOLEAN DEFAULT TRUE,
    status TINYINT DEFAULT 1,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    FOREIGN KEY (owner_id) REFERENCES owners(id) ON DELETE CASCADE,
    INDEX idx_owner_status (owner_id, status)
);
```

### 4. Bookings Table (`bookings`)
**Core reservation management**
```sql
CREATE TABLE bookings (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    booking_number VARCHAR(40) UNIQUE NOT NULL,
    user_id BIGINT UNSIGNED NULL,
    guest_id BIGINT UNSIGNED NULL,
    owner_id BIGINT UNSIGNED NOT NULL,
    check_in DATE NOT NULL,
    check_out DATE NOT NULL,
    check_in_time TIME NULL,
    check_out_time TIME NULL,
    total_room INT NOT NULL,
    booking_daily_price DECIMAL(28,8) DEFAULT 0,
    tax_charge DECIMAL(28,8) DEFAULT 0,
    service_cost DECIMAL(28,8) DEFAULT 0,
    extra_charge DECIMAL(28,8) DEFAULT 0,
    extra_charge_subtracted DECIMAL(28,8) DEFAULT 0,
    cancellation_fee DECIMAL(28,8) DEFAULT 0,
    paid_amount DECIMAL(28,8) DEFAULT 0,
    status TINYINT DEFAULT 1 COMMENT '0: canceled, 1: active, 9: checked out',
    key_status TINYINT DEFAULT 0 COMMENT '0: not given, 1: given',
    contact_info TEXT NULL,
    checked_out_at TIMESTAMP NULL,
    booking_type VARCHAR(20) DEFAULT 'daily' COMMENT 'daily, hourly, monthly',
    duration_hours INT NULL,
    duration_days INT NULL,
    duration_months INT NULL,
    grace_period_minutes INT DEFAULT 0,
    late_checkout_type VARCHAR(20) NULL COMMENT 'waiver, charge',
    waived_off_amount DECIMAL(28,8) DEFAULT 0,
    loyalty_notes TEXT NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    FOREIGN KEY (guest_id) REFERENCES guests(id) ON DELETE SET NULL,
    FOREIGN KEY (owner_id) REFERENCES owners(id) ON DELETE CASCADE
);
```

### 5. Rooms & Room Types
**Room inventory management**
```sql
-- Room Types Table
CREATE TABLE room_types (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    owner_id BIGINT UNSIGNED NOT NULL,
    name VARCHAR(255) NOT NULL,
    description TEXT NULL,
    base_price DECIMAL(28,8) DEFAULT 0,
    hourly_price DECIMAL(28,8) DEFAULT 0,
    monthly_price DECIMAL(28,8) DEFAULT 0,
    is_hourly_enabled BOOLEAN DEFAULT FALSE,
    max_adults INT DEFAULT 2,
    max_children INT DEFAULT 2,
    status TINYINT DEFAULT 1,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    FOREIGN KEY (owner_id) REFERENCES owners(id) ON DELETE CASCADE
);

-- Rooms Table
CREATE TABLE rooms (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    room_number VARCHAR(40) NOT NULL,
    room_type_id BIGINT UNSIGNED NOT NULL,
    owner_id BIGINT UNSIGNED NOT NULL,
    floor VARCHAR(20) NULL,
    status TINYINT DEFAULT 1 COMMENT '0: inactive, 1: active',
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    FOREIGN KEY (room_type_id) REFERENCES room_types(id) ON DELETE CASCADE,
    FOREIGN KEY (owner_id) REFERENCES owners(id) ON DELETE CASCADE,
    UNIQUE KEY unique_room_owner (room_number, owner_id)
);
```

## Restaurant Module Schema

### 6. Restaurant Orders (`restaurant_orders`)
**POS order management**
```sql
CREATE TABLE restaurant_orders (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    vendor_id BIGINT UNSIGNED NOT NULL,
    mode ENUM('dine_in','takeaway','room_delivery') NOT NULL,
    table_id BIGINT UNSIGNED NULL,
    status ENUM('open','in_kitchen','served','billed','paid') DEFAULT 'open',
    booking_id BIGINT UNSIGNED NULL,
    room_no_snapshot VARCHAR(50) NULL,
    guest_name_snapshot VARCHAR(255) NULL,
    subtotal DECIMAL(28,8) DEFAULT 0,
    tax_total DECIMAL(28,8) DEFAULT 0,
    discount_total DECIMAL(28,8) DEFAULT 0,
    grand_total DECIMAL(28,8) DEFAULT 0,
    paid_amount DECIMAL(28,8) DEFAULT 0,
    payment_method VARCHAR(20) NULL,
    charge_to_room BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    INDEX idx_vendor_status (vendor_id, status),
    INDEX idx_mode (mode)
);
```

### 7. Restaurant Order Items (`restaurant_order_items`)
**Order line items**
```sql
CREATE TABLE restaurant_order_items (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    order_id BIGINT UNSIGNED NOT NULL,
    item_id BIGINT UNSIGNED NOT NULL,
    variant_id BIGINT UNSIGNED NULL,
    quantity DECIMAL(10,2) NOT NULL,
    unit_price DECIMAL(28,8) NOT NULL,
    total_price DECIMAL(28,8) NOT NULL,
    notes TEXT NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    FOREIGN KEY (order_id) REFERENCES restaurant_orders(id) ON DELETE CASCADE
);
```

### 8. Restaurant Inventory (`restaurant_inventory_items`)
**Stock management**
```sql
CREATE TABLE restaurant_inventory_items (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    vendor_id BIGINT UNSIGNED NOT NULL,
    name VARCHAR(255) NOT NULL,
    sku VARCHAR(100) NULL,
    unit VARCHAR(50) NOT NULL,
    current_stock DECIMAL(10,2) DEFAULT 0,
    min_stock_alert DECIMAL(10,2) DEFAULT 0,
    alert_sent BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    INDEX idx_vendor (vendor_id)
);
```

## Bar Management Module

### 9. Bar Orders (`bar_orders`)
**Alcohol and beverage sales**
```sql
CREATE TABLE bar_orders (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    vendor_id BIGINT UNSIGNED NOT NULL,
    booking_id BIGINT UNSIGNED NULL,
    guest_name VARCHAR(255) NULL,
    subtotal DECIMAL(28,8) DEFAULT 0,
    tax_total DECIMAL(28,8) DEFAULT 0,
    discount_total DECIMAL(28,8) DEFAULT 0,
    grand_total DECIMAL(28,8) DEFAULT 0,
    paid_amount DECIMAL(28,8) DEFAULT 0,
    payment_status VARCHAR(20) DEFAULT 'pending',
    payment_method VARCHAR(20) NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    FOREIGN KEY (booking_id) REFERENCES bookings(id) ON DELETE SET NULL
);
```

### 10. Bar Items (`bar_items`)
**Alcohol inventory**
```sql
CREATE TABLE bar_items (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    vendor_id BIGINT UNSIGNED NOT NULL,
    category_id BIGINT UNSIGNED NULL,
    name VARCHAR(255) NOT NULL,
    description TEXT NULL,
    price DECIMAL(28,8) DEFAULT 0,
    alcohol_percentage DECIMAL(5,2) NULL,
    is_alcoholic BOOLEAN DEFAULT FALSE,
    status TINYINT DEFAULT 1,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    INDEX idx_vendor_category (vendor_id, category_id)
);
```

## HRM Module Schema

### 11. Staff Table (`staff`)
**Employee management**
```sql
CREATE TABLE staff (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    hotel_id BIGINT UNSIGNED NOT NULL,
    user_id BIGINT UNSIGNED NOT NULL,
    department_id BIGINT UNSIGNED NULL,
    position_id BIGINT UNSIGNED NULL,
    employee_id VARCHAR(50) UNIQUE,
    joining_date DATE NULL,
    salary DECIMAL(28,8) DEFAULT 0,
    status TINYINT DEFAULT 1 COMMENT '0: inactive, 1: active',
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    FOREIGN KEY (hotel_id) REFERENCES hotels(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);
```

### 12. HRM Attendance (`hrm_attendance`)
**Employee attendance tracking**
```sql
CREATE TABLE hrm_attendance (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    staff_id BIGINT UNSIGNED NOT NULL,
    date DATE NOT NULL,
    check_in TIME NULL,
    check_out TIME NULL,
    shift_id BIGINT UNSIGNED NULL,
    status ENUM('present','absent','half_day','leave') DEFAULT 'present',
    notes TEXT NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    UNIQUE KEY unique_staff_date (staff_id, date),
    FOREIGN KEY (staff_id) REFERENCES staff(id) ON DELETE CASCADE
);
```

## Financial Module

### 13. Transactions Table (`transactions`)
**Financial transaction records**
```sql
CREATE TABLE transactions (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    user_id BIGINT UNSIGNED NULL,
    owner_id BIGINT UNSIGNED NULL,
    amount DECIMAL(28,8) NOT NULL,
    charge DECIMAL(28,8) DEFAULT 0,
    post_balance DECIMAL(28,8) NOT NULL,
    trx_type ENUM('+','-') NOT NULL,
    trx VARCHAR(255) NOT NULL,
    details TEXT NULL,
    remark TEXT NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    INDEX idx_user_trx (user_id, trx),
    INDEX idx_owner_trx (owner_id, trx)
);
```

### 14. Payment Gateway Transactions
**Payment processing records**
```sql
CREATE TABLE payment_gateway_transactions (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    user_id BIGINT UNSIGNED NOT NULL,
    gateway VARCHAR(50) NOT NULL,
    transaction_id VARCHAR(255) NOT NULL,
    amount DECIMAL(28,8) NOT NULL,
    currency VARCHAR(10) DEFAULT 'USD',
    status VARCHAR(20) DEFAULT 'pending',
    response_data JSON NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    INDEX idx_user_gateway (user_id, gateway),
    INDEX idx_transaction_id (transaction_id)
);
```

## Permission & Role System

### 15. Roles & Permissions
**Granular access control**
```sql
-- Roles Table
CREATE TABLE roles (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(255) NOT NULL,
    type VARCHAR(50) NOT NULL COMMENT 'admin, owner, staff',
    is_default BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    UNIQUE KEY unique_role_name (name, type)
);

-- Permissions Table
CREATE TABLE permissions (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    code VARCHAR(255) NOT NULL UNIQUE,
    name VARCHAR(255) NOT NULL,
    section VARCHAR(100) NOT NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
);

-- Role Permissions Junction
CREATE TABLE role_permissions (
    role_id BIGINT UNSIGNED NOT NULL,
    permission_id BIGINT UNSIGNED NOT NULL,
    created_at TIMESTAMP NULL,
    PRIMARY KEY (role_id, permission_id),
    FOREIGN KEY (role_id) REFERENCES roles(id) ON DELETE CASCADE,
    FOREIGN KEY (permission_id) REFERENCES permissions(id) ON DELETE CASCADE
);
```

## Multi-tenancy Implementation

### Hotel ID Integration Pattern
Recent migrations show a shift to multi-hotel architecture:

```sql
-- Example: Adding hotel_id to existing tables
ALTER TABLE owner_business_settings ADD COLUMN hotel_id BIGINT UNSIGNED NULL;
ALTER TABLE bar_tables ADD COLUMN hotel_id BIGINT UNSIGNED NULL;
ALTER TABLE event_tables ADD COLUMN hotel_id BIGINT UNSIGNED NULL;
ALTER TABLE resort_tables ADD COLUMN hotel_id BIGINT UNSIGNED NULL;

-- Adding foreign key constraints
ALTER TABLE owner_business_settings 
ADD CONSTRAINT fk_owner_business_settings_hotel 
FOREIGN KEY (hotel_id) REFERENCES hotels(id) ON DELETE CASCADE;
```

## Indexing Strategy

### Primary Indexes
1. **Users**: `username`, `email`, `status`
2. **Bookings**: `booking_number`, `owner_id`, `status`, `check_in`, `check_out`
3. **Rooms**: `room_number` + `owner_id` (composite unique)
4. **Transactions**: `user_id` + `trx`, `owner_id` + `trx`
5. **Restaurant Orders**: `vendor_id` + `status`, `mode`
6. **Staff**: `hotel_id`, `user_id`, `employee_id`

### Foreign Key Constraints
- **Cascade Delete**: Owner → Hotels → Rooms/Staff/Bookings
- **Set Null**: User references in bookings/transactions
- **Restrict**: Critical financial transactions

## Data Types Analysis

### Decimal Precision
- Financial amounts: `DECIMAL(28,8)` - High precision for multi-currency
- Quantities: `DECIMAL(10,2)` - Standard precision for counts
- Percentages: `DECIMAL(5,2)` - Alcohol percentage, tax rates

### Status Fields
- `TINYINT` for status flags (0/1 with comments)
- `ENUM` for predefined states (order status, attendance status)
- `BOOLEAN` for true/false flags

### Text Fields
- `TEXT` for descriptions, notes, JSON data
- `VARCHAR(255)` for names, emails, codes
- `VARCHAR(40-100)` for identifiers, codes

## Schema Evolution Patterns

### 1. Feature Addition Pattern
```sql
-- Adding new features to existing tables
ALTER TABLE room_types ADD COLUMN is_hourly_enabled BOOLEAN DEFAULT FALSE;
ALTER TABLE room_types ADD COLUMN hourly_price DECIMAL(28,8) DEFAULT 0;
ALTER TABLE bookings ADD COLUMN booking_type VARCHAR(20) DEFAULT 'daily';
```

### 2. Multi-hotel Migration Pattern
```sql
-- Transition from owner-centric to hotel-centric
CREATE TABLE hotels (...);
ALTER TABLE existing_tables ADD COLUMN hotel_id BIGINT UNSIGNED NULL;
-- Data migration scripts
UPDATE existing_tables SET hotel_id = (SELECT id FROM hotels WHERE owner_id = existing_tables.owner_id LIMIT 1);
-- Add foreign key constraints
ALTER TABLE existing_tables ADD FOREIGN KEY (hotel_id) REFERENCES hotels(id);
```

### 3. Pricing Engine Evolution
```sql
-- Seasonal pricing
CREATE TABLE seasonal_pricing_rules (...);
-- Demand-based pricing  
CREATE TABLE demand_pricing_rules (...);
-- Corporate rates
CREATE TABLE corporate_rates (...);
-- Discount rules
CREATE TABLE discount_rules (...);
```

## Performance Considerations

### 1. Large Data Tables
- **Bookings**: Time-based partitioning by `check_in` date
- **Transactions**: Index on `created_at` for financial reporting
- **Restaurant Orders**: Partition by `vendor_id` for multi-tenant isolation

### 2. Query Optimization
- Composite indexes on frequently joined columns
- Covering indexes for common report queries
- Materialized views for complex aggregations

### 3. Data Archiving
- Historical booking data archiving strategy
- Audit log rotation policies
- Transaction history purging rules

## Security Implementation

### 1. Data Protection
- Sensitive data encryption at application layer
- PCI DSS compliance for payment data
- GDPR-ready data handling with audit trails

### 2. Access Control
- Role-based permissions with wildcard support
- Hotel-level data isolation
- API token authentication with scope limitations

### 3. Audit Trail
- Comprehensive logging of financial transactions
- User action tracking with IP and timestamp
- Change history for critical configuration

## Recommendations for Schema Improvements

### 1. Immediate Improvements
1. **Add missing indexes** on frequently queried foreign keys
2. **Implement table partitioning** for bookings and transactions
3. **Add composite indexes** for common report queries
4. **Optimize text fields** with appropriate VARCHAR lengths

### 2. Medium-term Enhancements
1. **Implement database views** for complex reports
2. **Add full-text search** indexes for guest names, booking notes
3. **Create materialized views** for dashboard metrics
4. **Implement database triggers** for data validation

### 3. Long-term Architecture
1. **Database sharding** by hotel_id for horizontal scaling
2. **Read replicas** for reporting and analytics
3. **Columnar storage** for historical data analysis
4. **Graph database** for relationship analysis

## Conclusion

The database schema demonstrates a well-designed multi-tenant architecture with comprehensive business modules. Key strengths include:

1. **Modular Design**: Clear separation between core, restaurant, bar, HRM, and financial modules
2. **Scalability**: Support for multiple hotels per owner with proper data isolation
3. **Flexibility**: Extensive use of status fields and configuration options
4. **Auditability**: Comprehensive transaction tracking and change logging
5. **Performance**: Thoughtful indexing strategy with room for optimization

The schema evolution shows a mature development process with careful consideration of business requirements and technical constraints.