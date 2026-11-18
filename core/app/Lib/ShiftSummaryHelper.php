<?php

namespace App\Lib;

use App\Models\Booking;
use App\Models\Restaurant\RestaurantOrder;
use App\Models\BarOrder;
use App\Models\Owner;
use Illuminate\Support\Facades\DB;

class ShiftSummaryHelper
{
    public static function sendShiftSummary($attendance)
    {
        try {
            $ownerId = $attendance->owner_id;
            $hotelId = $attendance->hotel_id;
            $start = $attendance->clock_in;
            $end = $attendance->clock_out ?? now();

            // 1. Fetch Main Owner (recipient)
            $mainOwner = Owner::find($ownerId);
            if (!$mainOwner) return;

            // 2. Fetch staff name
            $staff = Owner::find($attendance->staff_id);
            $staffName = $staff ? ($staff->firstname . ' ' . $staff->lastname) : 'Staff';

            // 3. Aggregate Hotel Booking Payments
            $bookingPayments = DB::table('payment_logs')
                ->join('bookings', 'payment_logs.booking_id', '=', 'bookings.id')
                ->where('bookings.hotel_id', $hotelId)
                ->where('payment_logs.type', 'BOOKING_PAYMENT_RECEIVED')
                ->whereBetween('payment_logs.created_at', [$start, $end])
                ->sum('payment_logs.amount');

            // 4. Aggregate Restaurant Orders
            $restaurantSales = RestaurantOrder::where('hotel_id', $hotelId)
                ->whereBetween('created_at', [$start, $end])
                ->sum('grand_total');

            $restaurantCgst = RestaurantOrder::where('hotel_id', $hotelId)
                ->whereBetween('created_at', [$start, $end])
                ->sum('cgst_amount');

            $restaurantSgst = RestaurantOrder::where('hotel_id', $hotelId)
                ->whereBetween('created_at', [$start, $end])
                ->sum('sgst_amount');

            // 5. Aggregate Bar Orders
            $barSales = BarOrder::where('hotel_id', $hotelId)
                ->whereBetween('created_at', [$start, $end])
                ->sum('total_amount');

            $barCgst = BarOrder::where('hotel_id', $hotelId)
                ->whereBetween('created_at', [$start, $end])
                ->sum('cgst_amount');

            $barSgst = BarOrder::where('hotel_id', $hotelId)
                ->whereBetween('created_at', [$start, $end])
                ->sum('sgst_amount');

            // Total sales and tax splits
            $totalSales = $bookingPayments + $restaurantSales + $barSales;
            $totalCgst = $restaurantCgst + $barCgst;
            $totalSgst = $restaurantSgst + $barSgst;
            $totalGst = $totalCgst + $totalSgst;

            $propertyName = \App\Models\Hotel::find($hotelId)->name ?? 'Property';

            // Build Message
            $msg = "*Shift Closure Summary*\n";
            $msg .= "Property: $propertyName\n";
            $msg .= "Staff: $staffName\n";
            $msg .= "Shift duration: " . showDateTime($start, 'd M, H:i') . " to " . showDateTime($end, 'd M, H:i') . "\n\n";
            $msg .= "*Sales Summary:*\n";
            $msg .= "- Booking Receipts: " . showAmount($bookingPayments) . "\n";
            $msg .= "- Restaurant Sales: " . showAmount($restaurantSales) . "\n";
            $msg .= "- Bar Sales: " . showAmount($barSales) . "\n";
            $msg .= "*Total Shift Revenue: " . showAmount($totalSales) . "*\n\n";
            $msg .= "*GST Collections:*\n";
            $msg .= "- CGST: " . showAmount($totalCgst) . "\n";
            $msg .= "- SGST: " . showAmount($totalSgst) . "\n";
            $msg .= "*Total GST Collected: " . showAmount($totalGst) . "*\n\n";
            $msg .= "Thank you!";

            // Send via WhatsApp to Main Owner
            if ($mainOwner->mobile) {
                $recipient = (object) [
                    'fullname' => $mainOwner->fullname ?? $mainOwner->username,
                    'mobileNumber' => $mainOwner->dial_code . $mainOwner->mobile,
                    'email' => $mainOwner->email,
                    'username' => $mainOwner->username,
                    'owner_id' => $ownerId
                ];
                notify($recipient, 'DEFAULT', [
                    'subject' => 'Shift Closure Summary - ' . $propertyName,
                    'message' => $msg
                ], ['whatsapp'], false);
            }
        } catch (\Exception $e) {
            \Log::error("Failed to send shift summary WhatsApp notification: " . $e->getMessage());
        }
    }
}
