<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Plan;

class UpdatePlanFeaturesSeeder extends Seeder
{
    public function run()
    {
        $starter = Plan::where('name', 'Starter')->first();
        if ($starter) {
            $starter->features = [
                "Basic Support",
                "1 Business Location",
                "Subdomain Included",
                "Hotel & Room Management",
                "Restaurant POS System",
                "Standard Reporting"
            ];
            $starter->save();
        }

        $pro = Plan::where('name', 'Pro')->first();
        if ($pro) {
            $pro->features = [
                "Priority 24/7 Support",
                "Up to 3 Business Locations",
                "Custom Domain Support",
                "Advanced Hotel Management",
                "Banquet & Event Bookings (BEO)",
                "Bar & Liquor Inventory",
                "Master Guest Ledger (Unified Billing)",
                "Thermal Receipt Printing (ESC/POS)"
            ];
            $pro->save();
        }
    }
}