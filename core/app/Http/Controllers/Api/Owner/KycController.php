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

        return responseSuccess('success', ['Data fetched successfully'], ['guests' => $guests, 'idProofTypes' => $idProofTypes, 'view' => $view]);
    }

    public function show($id)
    {
        
        
        $guest = Guest::whereHas('bookings', function($q) {
            $q->where('owner_id', auth('owner')->id());
        })->with(['bookings' => function($q) {
            $q->where('owner_id', auth('owner')->id())
              ->with('bookedRooms.room', 'bookedRooms.roomType')
              ->orderBy('created_at', 'desc');
        }])->findOrFail($id);

        return responseSuccess('success', ['Data fetched successfully'], ['guest' => $guest]);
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
                return responseError('validation_error', ['File not found']);
            }

            $relativePath = str_replace('core/', '', $filename);
            $filePath = base_path($relativePath);


            if (!file_exists($filePath)) {
                return responseError('validation_error', ['File not found on server']);
            }

            return response()->download($filePath);
        }

    /**
     * Return a short-lived signed URL that the mobile client can hand off to
     * the system browser (no Bearer token survives the launchUrl handoff, so
     * we mint a temporary signed URL the public route can verify).
     */
    public function signedUrl($id, $type)
    {
        $guest = Guest::whereHas('bookings', function ($q) {
            $q->where('owner_id', auth('owner')->id());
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
