<?php

namespace App\Http\Controllers\Api\Owner;

use App\Http\Controllers\Controller;
use App\Models\DiningTableReservation;
use Illuminate\Http\Request;

class DiningReservationController extends Controller
{
    /**
     * GET /api/owner/dining-reservations
     */
    public function index(Request $request)
    {
        $q = DiningTableReservation::currentOwner()->with(['outlet:id,name,module']);

        if ($request->filled('outlet_id')) {
            $q->where('outlet_id', $request->outlet_id);
        }
        if ($request->filled('status') && $request->status !== 'all') {
            $q->where('status', $request->status);
        }
        if ($request->filled('date')) {
            $q->where('reservation_date', $request->date);
        }

        $reservations = $q->orderByDesc('reservation_date')
            ->orderByDesc('time_slot')
            ->paginate(20);

        return responseSuccess('reservations', ['Reservations retrieved successfully'], [
            'reservations' => $reservations,
            'counts' => [
                'pending' => DiningTableReservation::currentOwner()->where('status', 'pending')->count(),
                'confirmed' => DiningTableReservation::currentOwner()->where('status', 'confirmed')->count(),
                'seated' => DiningTableReservation::currentOwner()->where('status', 'seated')->count(),
                'completed' => DiningTableReservation::currentOwner()->where('status', 'completed')->count(),
            ],
        ]);
    }

    /**
     * POST /api/owner/dining-reservations/{id}/confirm
     */
    public function confirm($id)
    {
        $res = DiningTableReservation::currentOwner()->findOrFail($id);
        $res->update(['status' => 'confirmed']);
        return responseSuccess('confirmed', ['Reservation confirmed.'], ['reservation' => $res->fresh()]);
    }

    /**
     * POST /api/owner/dining-reservations/{id}/seat
     */
    public function seat($id)
    {
        $res = DiningTableReservation::currentOwner()->findOrFail($id);
        $res->update(['status' => 'seated']);
        return responseSuccess('seated', ['Guest marked as seated.'], ['reservation' => $res->fresh()]);
    }

    /**
     * POST /api/owner/dining-reservations/{id}/complete
     */
    public function complete($id)
    {
        $res = DiningTableReservation::currentOwner()->findOrFail($id);
        $res->update(['status' => 'completed']);
        return responseSuccess('completed', ['Reservation marked completed.'], ['reservation' => $res->fresh()]);
    }

    /**
     * POST /api/owner/dining-reservations/{id}/cancel
     */
    public function cancel(Request $request, $id)
    {
        $res = DiningTableReservation::currentOwner()->findOrFail($id);
        $res->update(['status' => 'cancelled']);
        return responseSuccess('cancelled', ['Reservation cancelled.'], ['reservation' => $res->fresh()]);
    }
}
