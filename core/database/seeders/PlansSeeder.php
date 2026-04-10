<?php

namespace Database\Seeders;

use App\Models\BusinessPlan;
use App\Models\Plan;
use Illuminate\Database\Seeder;

class PlansSeeder extends Seeder
{
    public function run(): void
    {
        // Legacy Subscription Plans (for backward compatibility if needed)
        Plan::updateOrCreate(['name' => 'Basic Hotel Plan'], [
            'slug' => 'basic-hotel-plan',
            'price' => 19.99,
            'duration_days' => 30,
            'is_active' => 1
        ]);
        Plan::updateOrCreate(['name' => 'Premium Multi-Business Plan'], [
            'slug' => 'premium-multi-business-plan',
            'price' => 99.99,
            'duration_days' => 30,
            'is_active' => 1
        ]);

        // Modular Business Plans
        $businessPlans = [
            [
                'name' => 'Premium Hotel Operations',
                'modes' => ['hotel'],
                'base_price' => 49.00,
                'additional_outlet_price' => 20.00,
                'billing_cycle' => 'monthly',
                'features' => ['Front Desk Management', 'Online Booking Engine', 'Channel Manager Integration', 'Dynamic Room Pricing', 'Housekeeping & Maintenance Module', 'Guest App Access', 'Automated Invoicing & Billing', 'Staff Role Management', '1 Hotel Property Included'],
                'status' => 1
            ],
            [
                'name' => 'Restaurant & POS Management',
                'modes' => ['restaurant'],
                'base_price' => 39.00,
                'additional_outlet_price' => 15.00,
                'billing_cycle' => 'monthly',
                'features' => ['Cloud POS System', 'Kitchen Display System (KDS)', 'Waiter App for Tableside Ordering', 'Digital QR Menus', 'Inventory & Recipe Management', 'Supplier & Purchase Order Tracking', 'Split Bills & Multi-Tender Payments', '1 Restaurant Outlet Included'],
                'status' => 1
            ],
            [
                'name' => 'Bar & Lounge System',
                'modes' => ['bar'],
                'base_price' => 29.00,
                'additional_outlet_price' => 15.00,
                'billing_cycle' => 'monthly',
                'features' => ['Liquor Inventory & Variance Tracking', 'Happy Hour & Dynamic Pricing Rules', 'Quick Billing POS', 'Mixology & Recipe Costing', 'Age Verification Prompts', 'Tab Management', '1 Bar Outlet Included'],
                'status' => 1
            ],
            [
                'name' => 'Banquet & Events Engine',
                'modes' => ['banquet'],
                'base_price' => 59.00,
                'additional_outlet_price' => 25.00,
                'billing_cycle' => 'monthly',
                'features' => ['Venue Booking Calendar', 'Custom Catering Packages', 'Event Invoicing & Quotations', 'Vendor & Decorator Management', 'Task Assignments & Scheduling', 'Multi-Session Event Tracking', '1 Banquet/Lawn Property Included'],
                'status' => 1
            ],
            [
                'name' => 'Resort Booking Engine',
                'modes' => ['resort'],
                'base_price' => 69.00,
                'additional_outlet_price' => 30.00,
                'billing_cycle' => 'monthly',
                'features' => ['Multi-Property Accommodation', 'Activity & Recreation Bookings', 'Spa & Wellness Scheduling', 'Customizable Packages & Add-ons', 'Advanced Multi-Night Billing', 'Comprehensive GST Compliance', '1 Resort Property Included'],
                'status' => 1
            ],
            [
                'name' => 'All-in-One Enterprise Suite',
                'modes' => ['hotel', 'restaurant', 'bar', 'banquet', 'resort'],
                'base_price' => 199.00,
                'additional_outlet_price' => 50.00,
                'billing_cycle' => 'monthly',
                'features' => ['All Hotel, Restaurant, Bar, Banquet & Resort Features', 'Unified Dashboard Analytics', 'Cross-Department Billing', 'Dedicated Account Manager', 'Priority 24/7 Support', 'Custom Webhooks & API Access', 'Multi-Outlet Scalability Ready'],
                'status' => 1
            ]
        ];

        foreach ($businessPlans as $planData) {
            BusinessPlan::updateOrCreate(
                ['name' => $planData['name']],
                $planData
            );
        }
    }
}
