<?php

namespace App\Http\Controllers\Api\Owner;

use App\Http\Controllers\Controller;
use App\Models\LinenItem;
use App\Models\LinenMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * C12 — real linen tracking. Replaces the hardcoded linen numbers that
 * GenerateReport.php used to return (120 total / 85 in use / 35
 * available). Every quantity here comes from linen_items + movements.
 */
class LinenController extends Controller
{
    public function index(Request $request)
    {
        $owner = auth('sanctum')->user();
        $items = LinenItem::where('owner_id', $owner->id)
            ->when($request->filled('category'), fn ($q) => $q->where('category', $request->category))
            ->orderBy('name')
            ->paginate(getPaginate());

        $items->setCollection($items->getCollection()->map(function (LinenItem $item) {
            $data = $item->toArray();
            $data['available_quantity'] = $item->availableQuantity();
            $data['is_low_stock'] = $item->isLowStock();

            return $data;
        }));

        $totals = LinenItem::where('owner_id', $owner->id)->get()->reduce(function ($carry, LinenItem $item) {
            $carry['total'] += $item->total_quantity;
            $carry['in_use'] += $item->in_use_quantity;
            $carry['in_laundry'] += $item->in_laundry_quantity;
            $carry['damaged'] += $item->damaged_quantity;
            $carry['available'] += $item->availableQuantity();
            return $carry;
        }, ['total' => 0, 'in_use' => 0, 'in_laundry' => 0, 'damaged' => 0, 'available' => 0]);

        return responseSuccess('linen_items', ['Linen stock fetched'], [
            'items' => $items,
            'totals' => $totals,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'nullable|string|in:bed,bath,table,general,other',
            'total_quantity' => 'required|integer|min:0',
            'minimum_quantity' => 'nullable|integer|min:0',
        ]);

        $owner = auth('sanctum')->user();
        $item = LinenItem::create([
            'owner_id' => $owner->id,
            'hotel_id' => $request->header('X-Property-Id') ?: null,
            'name' => $request->name,
            'category' => $request->category ?? 'general',
            'total_quantity' => $request->total_quantity,
            'minimum_quantity' => $request->minimum_quantity ?? 0,
        ]);

        return responseSuccess('linen_created', ['Linen item created'], ['item' => $item]);
    }

    /** Record a movement; quantities update in the same transaction. */
    public function move(Request $request, $id)
    {
        $request->validate([
            'movement_type' => 'required|string|in:' . implode(',', LinenMovement::TYPES),
            'quantity' => 'required|integer|min:1',
            'room_id' => 'nullable|integer|exists:rooms,id',
            'booking_id' => 'nullable|integer|exists:bookings,id',
            'notes' => 'nullable|string',
        ]);

        $owner = auth('sanctum')->user();
        $item = LinenItem::where('owner_id', $owner->id)->findOrFail($id);

        return DB::transaction(function () use ($request, $owner, $item) {
            $qty = (int) $request->quantity;
            switch ($request->movement_type) {
                case 'issue': // shelf -> room
                    if ($item->availableQuantity() < $qty) {
                        return responseError('validation_error', ['Not enough available linen (have ' . $item->availableQuantity() . ')']);
                    }
                    $item->in_use_quantity += $qty;
                    break;
                case 'return': // room -> shelf
                    $item->in_use_quantity = max(0, $item->in_use_quantity - $qty);
                    break;
                case 'laundry_out': // shelf/room -> laundry
                    $item->in_use_quantity = max(0, $item->in_use_quantity - $qty);
                    $item->in_laundry_quantity += $qty;
                    break;
                case 'laundry_in': // laundry -> shelf
                    $item->in_laundry_quantity = max(0, $item->in_laundry_quantity - $qty);
                    break;
                case 'damage':
                    $item->in_use_quantity = max(0, $item->in_use_quantity - $qty);
                    $item->damaged_quantity += $qty;
                    break;
                case 'discard':
                    $item->damaged_quantity = max(0, $item->damaged_quantity - $qty);
                    $item->total_quantity = max(0, $item->total_quantity - $qty);
                    break;
                case 'purchase':
                    $item->total_quantity += $qty;
                    break;
            }
            $item->save();

            $movement = LinenMovement::create([
                'linen_item_id' => $item->id,
                'owner_id' => $owner->id,
                'movement_type' => $request->movement_type,
                'quantity' => $qty,
                'room_id' => $request->room_id,
                'booking_id' => $request->booking_id,
                'notes' => $request->notes,
                'recorded_by' => $owner->id,
            ]);

            return responseSuccess('success', ['Linen movement recorded'], [
                'item' => $item->fresh(),
                'movement' => $movement,
                'available_quantity' => $item->fresh()->availableQuantity(),
            ]);
        });
    }

    public function movements($id)
    {
        $owner = auth('sanctum')->user();
        $item = LinenItem::where('owner_id', $owner->id)->findOrFail($id);
        $movements = LinenMovement::where('linen_item_id', $item->id)
            ->orderByDesc('id')
            ->paginate(getPaginate());

        return responseSuccess('linen_movements', ['Linen movements fetched'], ['movements' => $movements]);
    }

    /** Live linen summary for reports — the real numbers. */
    public static function summaryForOwner(int $ownerId): array
    {
        if (!Schema::hasTable('linen_items')) {
            return ['total' => 0, 'in_use' => 0, 'available' => 0, 'in_laundry' => 0, 'damaged' => 0, 'tracked' => false];
        }

        $items = LinenItem::where('owner_id', $ownerId)->get();
        $totals = ['total' => 0, 'in_use' => 0, 'available' => 0, 'in_laundry' => 0, 'damaged' => 0, 'tracked' => true];
        foreach ($items as $item) {
            $totals['total'] += $item->total_quantity;
            $totals['in_use'] += $item->in_use_quantity;
            $totals['in_laundry'] += $item->in_laundry_quantity;
            $totals['damaged'] += $item->damaged_quantity;
            $totals['available'] += $item->availableQuantity();
        }
        $totals['low_stock_items'] = $items->filter(fn (LinenItem $i) => $i->isLowStock())->map(fn (LinenItem $i) => $i->name)->values()->all();

        return $totals;
    }
}
