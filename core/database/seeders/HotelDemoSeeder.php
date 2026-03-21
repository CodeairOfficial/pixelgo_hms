<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use App\Models\Owner;
use App\Models\Hotel;
use App\Models\RoomType;
use App\Models\Room;
use App\Models\Plan;
use App\Constants\Status;
use Illuminate\Support\Facades\Hash;

class HotelDemoSeeder extends Seeder
{
    public function run(): void
    {
        $plan = Plan::first();
        if (!$plan) {
            $plan = new Plan();
            $plan->name = 'Standard';
            $plan->slug = Str::slug($plan->name);
            $plan->price = 499;
            $plan->duration_days = 30;
            $plan->max_hotels = 5;
            $plan->description = 'Standard subscription plan';
            $plan->features = [];
            $plan->hotel_features = [];
            $plan->restaurant_features = [];
            $plan->integration_features = [];
            $plan->allow_custom_domain = 1;
            $plan->trial_days = 0;
            $plan->is_active = 1;
            $plan->is_trial = 0;
            $plan->save();
        }

        $ownersData = [
            [
                'email' => 'owner1@example.com',
                'firstname' => 'Alice',
                'lastname' => 'Vendor',
                'mobile' => '900000001',
                'dial_code' => '+91',
                'password' => 'Password123!',
            ],
            [
                'email' => 'owner2@example.com',
                'firstname' => 'Bob',
                'lastname' => 'Vendor',
                'mobile' => '900000002',
                'dial_code' => '+91',
                'password' => 'Password123!',
            ],
        ];

        foreach ($ownersData as $data) {
            $owner = Owner::where('email', $data['email'])->first();
            if (!$owner) {
                $owner = new Owner();
                $owner->email = $data['email'];
                $owner->firstname = $data['firstname'];
                $owner->lastname = $data['lastname'];
                $owner->mobile = $data['mobile'];
                $owner->dial_code = $data['dial_code'];
                $owner->password = Hash::make($data['password']);
                $owner->status = Status::USER_ACTIVE;
                $owner->is_featured = Status::NO;
                $owner->plan_id = null;
                $owner->expire_at = now()->addDays(7);
                $owner->auto_payment = 0;
                $owner->setup_step = 1;
                $owner->balance = 0;
                $owner->save();
            }

            $ownerSlug = Str::slug(explode('@', $data['email'])[0]);
            for ($i = 1; $i <= 2; $i++) {
                $hotelName = "{$ownerSlug}-hotel-{$i}";
                $hotel = Hotel::where('owner_id', $owner->id)->where('name', $hotelName)->first();
                if (!$hotel) {
                    $hotel = new Hotel();
                    $hotel->owner_id = $owner->id;
                    $hotel->name = $hotelName;
                    $hotel->slug = Str::slug($hotelName);
                    $hotel->city_id = 1;
                    $hotel->location_id = 1;
                    $hotel->is_default = $i === 1 ? 1 : 0;
                    $hotel->status = Status::ENABLE;
                    $hotel->save();
                }

                $rtName = "Deluxe Room {$i}";
                $roomType = RoomType::where('owner_id', $owner->id)->where('hotel_id', $hotel->id)->where('name', $rtName)->first();
                if (!$roomType) {
                    $roomType = new RoomType();
                    $roomType->owner_id = $owner->id;
                    $roomType->hotel_id = $hotel->id;
                    $roomType->name = $rtName;
                    $roomType->total_room = 3;
                    $roomType->daily_price = 2000;
                    $roomType->hourly_price = 300;
                    $roomType->monthly_price = 45000;
                    $roomType->discount_percentage = 0;
                    $roomType->cancellation_fee = 0;
                    $roomType->description = 'Comfortable room for demo';
                    $roomType->is_hourly_enabled = 1;
                    $roomType->is_daily_enabled = 1;
                    $roomType->is_monthly_enabled = 0;
                    $roomType->status = Status::ENABLE;
                    $roomType->save();

                    for ($r = 1; $r <= 3; $r++) {
                        $room = new Room();
                        $room->owner_id = $owner->id;
                        $room->hotel_id = $hotel->id;
                        $room->room_type_id = $roomType->id;
                        $room->room_no = "R{$i}{$r}";
                        $room->status = Status::ENABLE;
                        $room->save();
                    }
                }
            }
        }
    }
}
