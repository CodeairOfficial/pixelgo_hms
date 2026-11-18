<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\Restaurant\RestaurantOrder;
use App\Models\BarOrder;
use App\Models\EventBooking;
use App\Models\ResortBooking;
use App\Models\Guest;
use App\Models\Hotel;
use App\Lib\TaxHelper;

class MasterGroupInvoiceController extends Controller
{
    /**
     * Generate Unified Master Combined Tax Invoice across Hotel, Restaurant, Bar, Banquet & Resort.
     */
    public function generateMasterInvoice(Request $request, $guestId)
    {
        $owner_id = getOwnerParentId() ?: (authOwner() ? authOwner()->id : 0);
        // guests has no owner_id column; ownership runs through the
        // owner's hotels (guests.hotel_id).
        $guest = Guest::whereIn('hotel_id', Hotel::where('owner_id', $owner_id)->pluck('id'))
            ->findOrFail($guestId);

        // Fetch all linked charges across 5 outlets for this guest.
        // bar_orders and resort_bookings have no guest_id column; the
        // guest link is booking_id -> the guest's hotel bookings.
        $hotelBookings = Booking::where('owner_id', $owner_id)->where('guest_id', $guestId)->get();
        $restaurantOrders = RestaurantOrder::where('owner_id', $owner_id)->where('guest_id', $guestId)->with('table')->get();
        $barOrders = BarOrder::where('owner_id', $owner_id)->whereIn('booking_id', $hotelBookings->pluck('id'))->get();
        $eventBookings = EventBooking::where('owner_id', $owner_id)->where('guest_phone', $guest->mobile)->get();
        $resortBookings = ResortBooking::where('owner_id', $owner_id)->whereIn('booking_id', $hotelBookings->pluck('id'))->get();

        // Compute Multi-Outlet Line Items & Tax Breakdown
        $lineItems = [];
        $hotelSubtotal = 0;
        $restaurantSubtotal = 0;
        $barSubtotal = 0;
        $banquetSubtotal = 0;
        $resortSubtotal = 0;
        $totalWaivedOff = 0;
        $totalAdvancePaid = 0;

        foreach ($hotelBookings as $hb) {
            $amt = $hb->total_amount;
            $hotelSubtotal += $amt;
            $totalWaivedOff += ($hb->waived_off_amount ?? 0);
            $totalAdvancePaid += ($hb->paid_amount ?? 0);

            // bookedRooms/roomNumbersText() is the real room source:
            // Booking has no room_type relation (null->name 500d).
            $roomText = $hb->roomNumbersText();
            $lineItems[] = [
                'outlet' => 'Hotel Room Stay',
                'description' => 'Room Stay' . ($roomText ? " - Rooms {$roomText}" : '') . " (Res ID: #{$hb->booking_number})",
                'hsn' => '996311',
                'amount' => $amt,
                'tax_rate' => 18.0,
                'tax_type' => 'GST'
            ];
        }

        foreach ($restaurantOrders as $ro) {
            // restaurant_orders has grand_total (no total_amount /
            // order_number / table_number columns); the table name comes
            // from the table relation.
            $amt = $ro->grand_total;
            $restaurantSubtotal += $amt;
            $lineItems[] = [
                'outlet' => 'Restaurant POS',
                'description' => "Dine-In F&B Order #{$ro->id}" . ($ro->table?->name ? " (Table {$ro->table->name})" : ''),
                'hsn' => '996331',
                'amount' => $amt,
                'tax_rate' => 5.0,
                'tax_type' => 'GST'
            ];
        }

        foreach ($barOrders as $bo) {
            $amt = $bo->subtotal;
            $barSubtotal += $amt;
            $lineItems[] = [
                'outlet' => 'Bar & Beverage',
                'description' => "Bar Order #{$bo->order_number} (State Excise Permit FL-III)",
                'hsn' => '996331',
                'amount' => $amt,
                'tax_rate' => 20.0,
                'tax_type' => 'VAT'
            ];
        }

        foreach ($eventBookings as $eb) {
            $amt = $eb->subtotal;
            $banquetSubtotal += $amt;
            $totalAdvancePaid += ($eb->paid_amount ?? 0);

            $lineItems[] = [
                'outlet' => 'Banquet & Events',
                'description' => "Event Booking: {$eb->event_name} (BEO #{$eb->booking_number})",
                'hsn' => '996311',
                'amount' => $amt,
                'tax_rate' => 18.0,
                'tax_type' => 'GST'
            ];
        }

        foreach ($resortBookings as $rb) {
            $amt = $rb->total_amount;
            $resortSubtotal += $amt;
            $lineItems[] = [
                'outlet' => 'Resort & Villa',
                'description' => "Resort Stay Pass & Activities (Resort Ref #{$rb->booking_number})",
                'hsn' => '996311',
                'amount' => $amt,
                'tax_rate' => 18.0,
                'tax_type' => 'GST'
            ];
        }

        // Calculate Combined Tax Totals
        $gstTaxable = $hotelSubtotal + $banquetSubtotal + $resortSubtotal;
        $gstSplits = TaxHelper::computeGstSplit($gstTaxable, 18.0, 'intra');
        
        $restGstSplits = TaxHelper::computeGstSplit($restaurantSubtotal, 5.0, 'intra');
        $barVatAmount = ($barSubtotal * 20.0) / 100;

        $grossSubtotal = $gstTaxable + $restaurantSubtotal + $barSubtotal;
        $totalTax = $gstSplits['total_tax'] + $restGstSplits['total_tax'] + $barVatAmount;
        $grandTotal = ($grossSubtotal + $totalTax) - $totalWaivedOff;
        $netPayableBalance = max(0, $grandTotal - $totalAdvancePaid);

        $pageTitle = 'Master Group Combined Tax Invoice';

        return view('owner.reports.master_group_invoice', compact(
            'pageTitle', 'guest', 'lineItems', 'grossSubtotal', 'totalTax',
            'gstSplits', 'restGstSplits', 'barVatAmount', 'totalWaivedOff',
            'totalAdvancePaid', 'grandTotal', 'netPayableBalance'
        ));
    }
}
