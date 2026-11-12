<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Guest;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class KycController extends Controller
{
    public function index(Request $request)
    {
        $pageTitle = 'KYC Management';
        
        // Get guests with KYC data through bookings for current owner
        $query = Guest::whereHas('bookings', function($q) {
            $q->where('owner_id', auth('owner')->id());
        })->with(['bookings' => function($q) {
            $q->where('owner_id', auth('owner')->id())
              ->latest()
              ->take(1);
        }]);

        // Apply search filter
        if ($request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('mobile', 'like', "%{$search}%")
                  ->orWhere('id_proof_number', 'like', "%{$search}%");
            });
        }

        // Apply ID proof type filter
        if ($request->id_proof_type) {
            $query->where('id_proof_type', $request->id_proof_type);
        }

        // Apply KYC status filter
        if ($request->kyc_status) {
            if ($request->kyc_status == 'complete') {
                $query->whereNotNull('id_proof_type')
                      ->where(function($q) {
                          $q->whereNotNull('id_proof_front_image')
                            ->orWhereNotNull('id_proof_back_image');
                      });
            } elseif ($request->kyc_status == 'incomplete') {
                $query->where(function($q) {
                    $q->whereNull('id_proof_type')
                      ->orWhere(function($q2) {
                          $q2->whereNull('id_proof_front_image')
                             ->whereNull('id_proof_back_image');
                      });
                });
            }
        }

        // Apply date range filter
        if ($request->date_from) {
            $query->whereHas('bookings', function($q) use ($request) {
                $q->where('created_at', '>=', $request->date_from);
            });
        }

        if ($request->date_to) {
            $query->whereHas('bookings', function($q) use ($request) {
                $q->where('created_at', '<=', $request->date_to . ' 23:59:59');
            });
        }

        $guests = $query->orderBy('created_at', 'desc')->paginate(getPaginate());

        // Get filter options
        $idProofTypes = Guest::whereHas('bookings', function($q) {
            $q->where('owner_id', auth('owner')->id());
        })->whereNotNull('id_proof_type')
          ->distinct()
          ->pluck('id_proof_type');

        $view = $request->view_type == 'grid' ? 'grid' : 'list';

        return view('owner.kyc.index', compact('pageTitle', 'guests', 'idProofTypes', 'view'));
    }

    public function show($id)
    {
        $pageTitle = 'KYC Details';
        
        $guest = Guest::whereHas('bookings', function($q) {
            $q->where('owner_id', auth('owner')->id());
        })->with(['bookings' => function($q) {
            $q->where('owner_id', auth('owner')->id())
              ->with('bookedRooms.room', 'bookedRooms.roomType')
              ->orderBy('created_at', 'desc');
        }])->findOrFail($id);

        return view('owner.kyc.show', compact('pageTitle', 'guest'));
    }

   public function download($id, $type)
        {
            $guest = Guest::whereHas('bookings', function($q) {
                $q->where('owner_id', auth('owner')->id());
            })->findOrFail($id);

            $filename = null;
            if ($type == 'front' && $guest->id_proof_front_image) {
                $filename = $guest->id_proof_front_image;
            } elseif ($type == 'back' && $guest->id_proof_back_image) {
                $filename = $guest->id_proof_back_image;
            }

            if (!$filename) {
                $notify[] = ['error', 'File not found'];
                return back()->withNotify($notify);
            }

            $relativePath = str_replace('core/', '', $filename);
            $filePath = $this->resolveKycFilePath($relativePath);

            if (!$filePath) {
                $notify[] = ['error', 'File not found on server'];
                return back()->withNotify($notify);
            }

            return response()->download($filePath);
        }

    /**
     * Group 10 (W63): the stored KYC filename is data, not a path.
     * Resolve it inside the uploads tree (base_path('assets')); a
     * stored '../' that escapes the tree returns null instead of
     * handing out an arbitrary file (e.g. .env).
     */
    private function resolveKycFilePath(string $relativePath): ?string
    {
        $uploadsDir = realpath(base_path('assets')) ?: base_path('assets');
        $filePath = realpath(base_path($relativePath));
        if (!$filePath || !str_starts_with($filePath, $uploadsDir) || !is_file($filePath)) {
            return null;
        }
        return $filePath;
    }

    /**
     * Group 10 (K5): verify a guest's KYC. Until now there was NO
     * verify/reject action anywhere — the vendor could look at
     * documents but never record a decision, so every guest's
     * kyc_status stayed 'pending' forever. Writes the existing
     * kyc_status enum column (verified) + who/when.
     */
    public function verify($id)
    {
        $guest = Guest::whereHas('bookings', function ($q) {
            $q->where('owner_id', auth('owner')->id());
        })->findOrFail($id);

        if (!$guest->id_proof_type || (!$guest->id_proof_front_image && !$guest->id_proof_back_image)) {
            $notify[] = ['error', 'This guest has not submitted KYC documents yet.'];
            return back()->withNotify($notify);
        }

        $oldStatus = $guest->kyc_verification_status;
        $guest->kyc_status = 'verified';
        $guest->kyc_verified_at = now();
        $guest->kyc_verified_by = auth('owner')->id();
        $guest->kyc_rejection_reason = null;
        $guest->save();

        event(new \App\Events\KycStatusChanged($guest, 'status_updated', $oldStatus, 'verified'));

        $notify[] = ['success', 'KYC verified for ' . $guest->name];
        return back()->withNotify($notify);
    }

    /**
     * Group 10 (K5): reject a guest's KYC with a reason the guest
     * sees on their KYC page (and can resubmit against — a resubmit
     * resets the decision to pending, see
     * Guest\DashboardController::kycUpdate).
     */
    public function reject(Request $request, $id)
    {
        $request->validate(['reason' => 'required|string|max:500']);

        $guest = Guest::whereHas('bookings', function ($q) {
            $q->where('owner_id', auth('owner')->id());
        })->findOrFail($id);

        $oldStatus = $guest->kyc_verification_status;
        $guest->kyc_status = 'rejected';
        $guest->kyc_verified_at = null;
        $guest->kyc_verified_by = auth('owner')->id();
        $guest->kyc_rejection_reason = $request->reason;
        $guest->save();

        event(new \App\Events\KycStatusChanged($guest, 'status_updated', $oldStatus, 'rejected'));

        $notify[] = ['success', 'KYC rejected for ' . $guest->name];
        return back()->withNotify($notify);
    }


    public function export(Request $request)
    {
        $query = Guest::whereHas('bookings', function($q) {
            $q->where('owner_id', auth('owner')->id());
        })->with(['bookings' => function($q) {
            $q->where('owner_id', auth('owner')->id())
              ->latest()
              ->take(1);
        }]);

        // Apply same filters as index
        if ($request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('mobile', 'like', "%{$search}%")
                  ->orWhere('id_proof_number', 'like', "%{$search}%");
            });
        }

        if ($request->id_proof_type) {
            $query->where('id_proof_type', $request->id_proof_type);
        }

        if ($request->kyc_status) {
            if ($request->kyc_status == 'complete') {
                $query->whereNotNull('id_proof_type')
                      ->where(function($q) {
                          $q->whereNotNull('id_proof_front_image')
                            ->orWhereNotNull('id_proof_back_image');
                      });
            } elseif ($request->kyc_status == 'incomplete') {
                $query->where(function($q) {
                    $q->whereNull('id_proof_type')
                      ->orWhere(function($q2) {
                          $q2->whereNull('id_proof_front_image')
                             ->whereNull('id_proof_back_image');
                      });
                });
            }
        }

        $guests = $query->get();

        $filename = 'kyc_records_' . date('Y-m-d_H-i-s') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($guests) {
            $file = fopen('php://output', 'w');
            
            // CSV headers
            fputcsv($file, [
                'Name',
                'Email', 
                'Mobile',
                'Address',
                'ID Proof Type',
                'ID Proof Number',
                'KYC Status',
                'Last Booking Date',
                'Total Bookings'
            ]);

            foreach ($guests as $guest) {
                $kycStatus = 'Incomplete';
                if ($guest->id_proof_type && ($guest->id_proof_front_image || $guest->id_proof_back_image)) {
                    $kycStatus = 'Complete';
                }

                $lastBooking = $guest->bookings->first();
                $lastBookingDate = $lastBooking ? $lastBooking->created_at->format('Y-m-d') : 'N/A';
                $totalBookings = $guest->bookings->count();

                fputcsv($file, [
                    $guest->name,
                    $guest->email,
                    $guest->mobile,
                    $guest->address,
                    $guest->id_proof_type ?? 'N/A',
                    $guest->id_proof_number ?? 'N/A',
                    $kycStatus,
                    $lastBookingDate,
                    $totalBookings
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
