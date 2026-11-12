<?php

namespace App\Http\Controllers\Api\Owner;

use App\Http\Controllers\Controller;
use App\Models\Guest;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;

class KycController extends Controller
{
    public function index(Request $request)
    {
        
        
        // Get guests with KYC data through bookings for current owner
        $query = Guest::whereHas('bookings', function($q) {
            $q->where('owner_id', auth()->id());
        })->with(['bookings' => function($q) {
            $q->where('owner_id', auth()->id())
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
            $q->where('owner_id', auth()->id());
        })->whereNotNull('id_proof_type')
          ->distinct()
          ->pluck('id_proof_type');

        $view = $request->view_type == 'grid' ? 'grid' : 'list';

        return responseSuccess('success', ['Data fetched successfully'], ['guests' => $guests, 'idProofTypes' => $idProofTypes, 'view' => $view]);
    }

    public function show($id)
    {
        
        
        $guest = Guest::whereHas('bookings', function($q) {
            $q->where('owner_id', auth()->id());
        })->with(['bookings' => function($q) {
            $q->where('owner_id', auth()->id())
              ->with('bookedRooms.room', 'bookedRooms.roomType')
              ->orderBy('created_at', 'desc');
        }])->findOrFail($id);

        return responseSuccess('success', ['Data fetched successfully'], ['guest' => $guest]);
    }

   public function download($id, $type)
        {
            $guest = Guest::whereHas('bookings', function($q) {
                $q->where('owner_id', auth()->id());
            })->findOrFail($id);

            $filename = null;
            if ($type == 'front' && $guest->id_proof_front_image) {
                $filename = $guest->id_proof_front_image;
            } elseif ($type == 'back' && $guest->id_proof_back_image) {
                $filename = $guest->id_proof_back_image;
            }

            if (!$filename) {
                return responseError('validation_error', ['File not found']);
            }

            // Group 10 (W63): same traversal guard as the web
            // controller — the stored filename is data, not a path.
            $filePath = $this->resolveKycFilePath(str_replace('core/', '', $filename));

            if (!$filePath) {
                return responseError('validation_error', ['File not found on server']);
            }

            return response()->download($filePath);
        }

    /**
     * Group 10 (W63): resolve a stored KYC filename inside the
     * uploads tree (base_path('assets')); a stored '../' that escapes
     * the tree returns null instead of handing out an arbitrary file.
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
     * Group 10 (K5): verify a guest's KYC (API, vendor app). See
     * Owner\KycController::verify for the why — there was no
     * verify/reject action anywhere, so every guest stayed 'pending'.
     */
    public function verify($id)
    {
        $guest = Guest::whereHas('bookings', function ($q) {
            $q->where('owner_id', auth()->id());
        })->findOrFail($id);

        if (!$guest->id_proof_type || (!$guest->id_proof_front_image && !$guest->id_proof_back_image)) {
            return responseError('validation_error', ['This guest has not submitted KYC documents yet.']);
        }

        $oldStatus = $guest->kyc_verification_status;
        $guest->kyc_status = 'verified';
        $guest->kyc_verified_at = now();
        $guest->kyc_verified_by = auth()->id();
        $guest->kyc_rejection_reason = null;
        $guest->save();

        event(new \App\Events\KycStatusChanged($guest, 'status_updated', $oldStatus, 'verified'));

        return responseSuccess('success', ['KYC verified'], ['guest' => $guest]);
    }

    /**
     * Group 10 (K5): reject a guest's KYC with a reason (API).
     */
    public function reject(Request $request, $id)
    {
        $request->validate(['reason' => 'required|string|max:500']);

        $guest = Guest::whereHas('bookings', function ($q) {
            $q->where('owner_id', auth()->id());
        })->findOrFail($id);

        $oldStatus = $guest->kyc_verification_status;
        $guest->kyc_status = 'rejected';
        $guest->kyc_verified_at = null;
        $guest->kyc_verified_by = auth()->id();
        $guest->kyc_rejection_reason = $request->reason;
        $guest->save();

        event(new \App\Events\KycStatusChanged($guest, 'status_updated', $oldStatus, 'rejected'));

        return responseSuccess('success', ['KYC rejected'], ['guest' => $guest]);
    }

    /**
     * Group 10 (K4): mint a short-lived signed URL for the CSV
     * export. The app's old export opened
     * $base/api/owner/kyc/export in the system browser — no Bearer
     * <redacted> survives that handoff, so the download always failed
     * auth. Same pattern as signedUrl() for document downloads.
     */
    public function exportUrl(Request $request)
    {
        $url = URL::temporarySignedRoute(
            'kyc.export.file',
            now()->addMinutes(10),
            array_merge(
                ['owner' => auth()->id()],
                $request->only(['search', 'id_proof_type', 'kyc_status', 'date_from', 'date_to'])
            )
        );

        return responseSuccess('signed_url', ['Signed URL issued'], ['url' => $url]);
    }

    /**
     * Group 10 (K4): stream the CSV behind the signed URL minted by
     * exportUrl(). No session auth here — the 'signed' middleware on
     * the route proves the URL was minted by an authenticated owner,
     * and the owner id is part of the signature.
     */
    public function exportFile(Request $request, $ownerId)
    {
        $owner = \App\Models\Owner::findOrFail($ownerId);
        $guests = $this->buildExportQuery($request, $owner->id)->get();

        return $this->streamExportCsv($guests);
    }

    /**
     * Return a short-lived signed URL that the mobile client can hand off to
     * the system browser (no Bearer token survives the launchUrl handoff, so
     * we mint a temporary signed URL the public route can verify).
     */
    public function signedUrl($id, $type)
    {
        $guest = Guest::whereHas('bookings', function ($q) {
            $q->where('owner_id', auth()->id());
        })->findOrFail($id);

        if (!in_array($type, ['front', 'back'])) {
            return responseError('validation_error', ['Invalid file type']);
        }
        if ($type == 'front' && !$guest->id_proof_front_image) {
            return responseError('validation_error', ['Front image not on file']);
        }
        if ($type == 'back' && !$guest->id_proof_back_image) {
            return responseError('validation_error', ['Back image not on file']);
        }

        $url = URL::temporarySignedRoute(
            'kyc.file.public',
            now()->addMinutes(10),
            ['guest' => $guest->id, 'type' => $type]
        );

        return responseSuccess('signed_url', ['Signed URL issued'], ['url' => $url]);
    }


    public function export(Request $request)
    {
        // Group 10 (K4): the query + CSV streaming are shared with
        // exportFile() (the signed-URL download); the two used to be
        // separate copies of the same code.
        $guests = $this->buildExportQuery($request, auth()->id())->get();

        return $this->streamExportCsv($guests);
    }

    /**
     * The index/export filter block, parameterised by owner so both
     * the session-auth export() and the signed-URL exportFile() use
     * the same query.
     */
    private function buildExportQuery(Request $request, int $ownerId)
    {
        $query = Guest::whereHas('bookings', function ($q) use ($ownerId) {
            $q->where('owner_id', $ownerId);
        })->with(['bookings' => function ($q) use ($ownerId) {
            $q->where('owner_id', $ownerId)
              ->latest()
              ->take(1);
        }]);

        // Apply same filters as index
        if ($request->search) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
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
                      ->where(function ($q) {
                          $q->whereNotNull('id_proof_front_image')
                            ->orWhereNotNull('id_proof_back_image');
                      });
            } elseif ($request->kyc_status == 'incomplete') {
                $query->where(function ($q) {
                    $q->whereNull('id_proof_type')
                      ->orWhere(function ($q2) {
                          $q2->whereNull('id_proof_front_image')
                             ->whereNull('id_proof_back_image');
                      });
                });
            }
        }

        return $query;
    }

    private function streamExportCsv($guests)
    {
        $filename = 'kyc_records_' . date('Y-m-d_H-i-s') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function () use ($guests) {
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
                'Verification Status',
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
                    // Group 10 (K5): the vendor's verification decision
                    // (pending/verified/rejected), not the document
                    // completeness above.
                    $guest->kyc_verification_status,
                    $lastBookingDate,
                    $totalBookings
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
