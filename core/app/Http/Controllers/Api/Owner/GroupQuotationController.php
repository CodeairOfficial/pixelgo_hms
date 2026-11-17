<?php

namespace App\Http\Controllers\Api\Owner;

use App\Http\Controllers\Controller;
use App\Models\GroupBooking;
use App\Models\GroupQuotation;
use App\Models\RoomType;
use Carbon\Carbon;
use Illuminate\Http\Request;

/**
 * Phase 10 G1 — group quotations (competitor row 1115: group quotations
 * cannot be created, screenshots are used instead) with e-sign on
 * acceptance (row 1084: no e-sign capability for the contract).
 *
 * A quote is priced from real room-type rates: each line names a room
 * type, nights and rooms, and the rate is the room type's daily price
 * unless the line overrides it. Tax uses the config-driven room rate,
 * never a hardcoded value.
 */
class GroupQuotationController extends Controller
{
    public function index($groupId)
    {
        $group = GroupBooking::currentOwner()->findOrFail($groupId);
        $quotes = $group->quotations()->orderByDesc('id')->paginate(getPaginate());

        return responseSuccess('group_quotations', ['Quotations fetched'], ['quotations' => $quotes]);
    }

    public function store(Request $request, $groupId)
    {
        $group = GroupBooking::currentOwner()->findOrFail($groupId);

        $request->validate([
            'lines' => 'required|array|min:1',
            'lines.*.room_type_id' => 'required|integer|exists:room_types,id',
            'lines.*.nights' => 'required|integer|min:1|max:365',
            'lines.*.rooms' => 'required|integer|min:1|max:500',
            'lines.*.rate' => 'nullable|numeric|min:0',
            'lines.*.description' => 'nullable|string|max:255',
            'discount_percent' => 'nullable|numeric|min:0|max:100',
        ]);

        $owner = auth('sanctum')->user();
        $lines = [];
        $subtotal = 0;

        foreach ($request->lines as $line) {
            $roomType = RoomType::where('owner_id', $owner->id)->findOrFail($line['room_type_id']);
            $rate = $line['rate'] ?? (float) $roomType->daily_price;
            $amount = round($rate * $line['nights'] * $line['rooms'], 2);
            $subtotal += $amount;
            $lines[] = [
                'room_type_id' => $roomType->id,
                'room_type_name' => $roomType->name,
                'description' => $line['description'] ?? $roomType->name,
                'nights' => (int) $line['nights'],
                'rooms' => (int) $line['rooms'],
                'rate' => $rate,
                'amount' => $amount,
            ];
        }

        $discountPercent = $request->discount_percent ?? (float) $group->group_discount_percent;
        $discountAmount = round($subtotal * $discountPercent / 100, 2);
        $taxRate = (float) config('pixelgo_competitor.tax.room_rate', 12.0);
        $taxAmount = round(($subtotal - $discountAmount) * $taxRate / 100, 2);

        $quote = GroupQuotation::create([
            'group_booking_id' => $group->id,
            'owner_id' => $owner->id,
            'lines' => $lines,
            'subtotal' => round($subtotal, 2),
            'discount_percent' => $discountPercent,
            'discount_amount' => $discountAmount,
            'tax_amount' => $taxAmount,
            'total' => round($subtotal - $discountAmount + $taxAmount, 2),
            'valid_until' => Carbon::now()->addDays((int) config('pixelgo_competitor.group_booking.quotation_valid_days', 14))->toDateString(),
            'status' => 'draft',
        ]);

        return responseSuccess('group_quotation_created', ['Quotation created'], ['quotation' => $quote]);
    }

    public function show($groupId, $quoteId)
    {
        $group = GroupBooking::currentOwner()->findOrFail($groupId);
        $quote = $group->quotations()->findOrFail($quoteId);

        return responseSuccess('group_quotation', ['Quotation fetched'], ['quotation' => $quote]);
    }

    public function send($groupId, $quoteId)
    {
        $quote = $this->findQuote($groupId, $quoteId);
        if ($quote->status !== 'draft') {
            return responseError('validation_error', ['Only a draft quotation can be sent']);
        }
        $quote->status = 'sent';
        $quote->save();

        return responseSuccess('success', ['Quotation sent'], ['quotation' => $quote]);
    }

    public function accept($groupId, $quoteId)
    {
        $quote = $this->findQuote($groupId, $quoteId);
        if ($quote->status !== 'sent') {
            return responseError('validation_error', ['Only a sent quotation can be accepted']);
        }
        if ($quote->valid_until && Carbon::parse($quote->valid_until)->isPast()) {
            $quote->status = 'expired';
            $quote->save();

            return responseError('validation_error', ['Quotation expired on ' . $quote->valid_until->toDateString()]);
        }
        $quote->status = 'accepted';
        $quote->save();

        return responseSuccess('success', ['Quotation accepted'], ['quotation' => $quote]);
    }

    /** E-sign the accepted quotation: signer name + drawn/typed signature. */
    public function sign(Request $request, $groupId, $quoteId)
    {
        $quote = $this->findQuote($groupId, $quoteId);
        if ($quote->status !== 'accepted') {
            return responseError('validation_error', ['Only an accepted quotation can be signed']);
        }

        $request->validate([
            'signer_name' => 'required|string|max:255',
            'signature_data' => 'required|string|max:102400|starts_with:data:image/',
        ]);

        $quote->signer_name = $request->signer_name;
        $quote->signature_data = $request->signature_data;
        $quote->signed_at = now();
        $quote->status = 'signed';
        $quote->save();

        return responseSuccess('success', ['Quotation signed'], ['quotation' => $quote->fresh()]);
    }

    private function findQuote($groupId, $quoteId): GroupQuotation
    {
        $group = GroupBooking::currentOwner()->findOrFail($groupId);

        return $group->quotations()->findOrFail($quoteId);
    }
}
