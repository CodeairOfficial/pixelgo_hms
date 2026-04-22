# Technical Specifications: Phase 0 - Emergency Stabilization

## Overview
This document provides detailed technical specifications for fixing critical issues identified in the Hotel Management System. These specifications are intended for the development team to implement immediate fixes.

## 1. Database Connection Fix

### 1.1 Environment Configuration
**File**: `core/.env`
**Current Issues**: Database connection refused errors

**Required Configuration**:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=hotel_management
DB_USERNAME=root
DB_PASSWORD=your_password_here
DB_SOCKET=
DB_CHARSET=utf8mb4
DB_COLLATION=utf8mb4_unicode_ci
DB_PREFIX=
```

**Validation Steps**:
1. Test MySQL service is running:
   ```bash
   mysqladmin -u root -p status
   ```
2. Verify database exists:
   ```sql
   SHOW DATABASES;
   CREATE DATABASE IF NOT EXISTS hotel_management;
   ```
3. Test connection from Laravel:
   ```bash
   php artisan tinker
   DB::connection()->getPdo();
   ```

### 1.2 Database Service Verification
**For Windows**:
```cmd
# Check if MySQL service is running
sc query MySQL

# Start MySQL service if stopped
net start MySQL
```

**For Linux/macOS**:
```bash
# Check MySQL service status
sudo systemctl status mysql

# Start MySQL if stopped
sudo systemctl start mysql
```

## 2. Migration Resolution

### 2.1 Migration Strategy
**Approach**: Fresh migration with data backup

**Step 1: Backup Existing Data** (if any exists)
```bash
# Backup database
mysqldump -u root -p hotel_management > backup_$(date +%Y%m%d_%H%M%S).sql

# Backup specific tables that might have data
mysqldump -u root -p hotel_management users roles permissions > users_backup.sql
```

**Step 2: Reset Database**
```bash
# Drop and recreate database
php artisan db:wipe
# OR
php artisan migrate:fresh
```

**Step 3: Run All Migrations**
```bash
# Run migrations
php artisan migrate

# Check migration status
php artisan migrate:status
```

**Step 4: Seed Test Data** (optional)
```bash
php artisan db:seed
# OR seed specific seeders
php artisan db:seed --class=DatabaseSeeder
```

### 2.2 Migration File Analysis
**Missing Columns Identified**:
1. `username` column - Check migration: `create_users_table`
2. `slug` column - Check migration: `create_hotels_table`
3. `total_room` column - Check migration: `create_hotels_table`
4. `hotel_name` column - Check migration: `create_bookings_table`
5. `status` column - Multiple tables

**Required Migration Updates**:
```php
// Example: Add missing column to users table
Schema::table('users', function (Blueprint $table) {
    $table->string('username')->unique()->nullable()->after('email');
});

// Example: Add missing columns to hotels table
Schema::table('hotels', function (Blueprint $table) {
    $table->string('slug')->unique()->after('name');
    $table->integer('total_room')->default(0)->after('slug');
});
```

## 3. Font File Configuration

### 3.1 Font File Requirements
**Location**: `assets/global/fonts/`

**Required Font Files**:
1. `arial.ttf` - For general text
2. `roboto.ttf` - For modern UI
3. `opensans.ttf` - For web display
4. Any custom fonts referenced in code

**Font Path Configuration**:
**File**: `core/app/Lib/Captcha.php`
```php
// Current problematic code (line 58):
$font = 'assets/global/fonts/arial.ttf';

// Fix: Use absolute path
$font = public_path('assets/global/fonts/arial.ttf');

// Alternative: Use storage path
$font = storage_path('fonts/arial.ttf');
```

**File**: `core/app/Http/Controllers/SiteController.php`
```php
// Check all image generation functions
// Look for imagettftext(), imagettfbbox() calls
```

### 3.2 Font Installation Script
```bash
#!/bin/bash
# install_fonts.sh

FONT_DIR="assets/global/fonts"

# Create directory if it doesn't exist
mkdir -p "$FONT_DIR"

# Download required fonts (example)
# curl -o "$FONT_DIR/arial.ttf" https://example.com/fonts/arial.ttf
# curl -o "$FONT_DIR/roboto.ttf" https://example.com/fonts/roboto.ttf

# Alternatively, copy from system fonts
# cp /usr/share/fonts/truetype/msttcorefonts/arial.ttf "$FONT_DIR/"
```

## 4. Core Functionality Test Specifications

### 4.1 Authentication Test Suite
**Test File**: `core/tests/Feature/AuthTest.php`
```php
<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;

class AuthTest extends TestCase
{
    /** @test */
    public function user_can_login_with_valid_credentials()
    {
        $user = User::factory()->create([
            'email' => 'test@example.com',
            'password' => bcrypt('password123'),
        ]);

        $response = $this->post('/api/login', [
            'email' => 'test@example.com',
            'password' => 'password123',
        ]);

        $response->assertStatus(200);
        $response->assertJsonStructure(['token', 'user']);
    }

    /** @test */
    public function user_cannot_login_with_invalid_credentials()
    {
        $response = $this->post('/api/login', [
            'email' => 'wrong@example.com',
            'password' => 'wrongpassword',
        ]);

        $response->assertStatus(401);
    }
}
```

### 4.2 Role Permission Test
**Test File**: `core/tests/Feature/RolePermissionTest.php`
```php
<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Role;
use App\Models\Permission;

class RolePermissionTest extends TestCase
{
    /** @test */
    public function role_has_permissions()
    {
        $role = Role::factory()->create(['name' => 'admin']);
        $permission = Permission::factory()->create(['name' => 'manage_users']);
        
        $role->permissions()->attach($permission);
        
        $this->assertTrue($role->hasPermission('manage_users'));
    }

    /** @test */
    public function user_inherits_role_permissions()
    {
        $user = User::factory()->create();
        $role = Role::factory()->create(['name' => 'manager']);
        $permission = Permission::factory()->create(['name' => 'view_reports']);
        
        $role->permissions()->attach($permission);
        $user->roles()->attach($role);
        
        $this->assertTrue($user->hasPermission('view_reports'));
    }
}
```

## 5. API Endpoint Validation

### 5.1 Core API Endpoints to Test
**Authentication**:
- `POST /api/login` - User login
- `POST /api/register` - User registration
- `POST /api/logout` - User logout
- `GET /api/user` - Get current user

**Hotel Management**:
- `GET /api/hotels` - List hotels
- `POST /api/hotels` - Create hotel
- `GET /api/hotels/{id}` - Get hotel details
- `PUT /api/hotels/{id}` - Update hotel
- `DELETE /api/hotels/{id}` - Delete hotel

**Booking Management**:
- `GET /api/bookings` - List bookings
- `POST /api/bookings` - Create booking
- `GET /api/bookings/{id}` - Get booking details
- `PUT /api/bookings/{id}` - Update booking
- `DELETE /api/bookings/{id}` - Cancel booking

### 5.2 API Test Script
**File**: `scripts/test_api.sh`
```bash
#!/bin/bash

BASE_URL="http://localhost:8000/api"
AUTH_TOKEN=""

# Function to make API request
api_request() {
    local method=$1
    local endpoint=$2
    local data=$3
    
    curl -X $method \
         -H "Content-Type: application/json" \
         -H "Authorization: Bearer $AUTH_TOKEN" \
         -d "$data" \
         "$BASE_URL$endpoint"
}

# Test login
echo "Testing login..."
LOGIN_RESPONSE=$(api_request POST "/login" '{"email":"admin@example