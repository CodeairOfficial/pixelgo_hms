<?php

namespace App\Http\Controllers\Api\Owner;

use App\Http\Controllers\Controller;
use App\Jobs\GenerateReport;
use App\Models\Booking;
use App\Models\BookedRoom;
use App\Models\CustomReport;
use App\Models\Hotel;
use App\Models\ReportTemplate;
use App\Models\Review;
use App\Models\Room;
use App\Models\RoomType;
use App\Models\Restaurant\RestaurantOrder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;

class CustomReportController extends Controller
{
    /**
     * Get all custom reports for owner
     */
    public function index(Request $request)
    {
        $owner = auth()->user();
        
        if (!$owner) {
            return responseError('authentication_required', 'Please login as owner to view custom reports');
        }

        $hotelId = $request->get('hotel_id');
        $reportType = $request->get('report_type');
        $status = $request->get('status');
        
        $query = CustomReport::where('owner_id', $owner->id);
        
        if ($hotelId) {
            $query->where('hotel_id', $hotelId);
        }
        
        if ($reportType) {
            $query->where('report_type', $reportType);
        }
        
        if ($status) {
            $query->where('status', $status);
        }
        
        $reports = $query->with(['hotel', 'template'])
            ->orderBy('created_at', 'desc')
            ->paginate($request->get('per_page', 20))
            ->through(function($report) {
                return [
                    'id' => $report->id,
                    'name' => $report->name,
                    'report_type' => $report->report_type,
                    'status' => $report->status,
                    'format' => $report->format,
                    'file_size' => $report->file_size,
                    'generated_at' => $report->generated_at,
                    'hotel' => $report->hotel ? [
                        'id' => $report->hotel->id,
                        'name' => $report->hotel->name,
                    ] : null,
                    'template' => $report->template ? [
                        'id' => $report->template->id,
                        'name' => $report->template->name,
                    ] : null,
                    'created_at' => $report->created_at,
                    'parameters' => $report->parameters,
                ];
            });

        $notify = 'Custom reports loaded successfully';
        
        return responseSuccess('custom_reports_list', $notify, [
            'reports' => $reports,
            'total' => $reports->total(),
            'per_page' => $reports->perPage(),
            'current_page' => $reports->currentPage(),
            'last_page' => $reports->lastPage(),
        ]);
    }

    /**
     * Create a new custom report
     */
    public function create(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'report_type' => 'required|in:booking_analysis,revenue_report,occupancy_report,customer_analysis,staff_performance,inventory_report,financial_summary,marketing_analysis',
            'hotel_id' => 'nullable|exists:hotels,id',
            'template_id' => 'nullable|exists:report_templates,id',
            'parameters' => 'required|array',
            'format' => 'required|in:pdf,excel,csv,html',
            'schedule' => 'nullable|array',
            'email_recipients' => 'nullable|array',
            'email_recipients.*' => 'email',
        ]);

        if ($validator->fails()) {
            return responseError('validation_error', $validator->errors());
        }

        $owner = auth()->user();
        
        if (!$owner) {
            return responseError('authentication_required', 'Please login as owner to create custom report');
        }

        // Check hotel ownership if hotel_id provided
        if ($request->hotel_id) {
            $hotel = Hotel::where('id', $request->hotel_id)
                ->where('owner_id', $owner->id)
                ->first();
                
            if (!$hotel) {
                return responseError('hotel_not_found', 'Hotel not found or you do not have permission');
            }
        }

        // Check template ownership if template_id provided
        if ($request->template_id) {
            $template = ReportTemplate::where('id', $request->template_id)
                ->where(function($query) use ($owner) {
                    $query->where('owner_id', $owner->id)
                          ->orWhere('is_public', true);
                })
                ->first();
                
            if (!$template) {
                return responseError('template_not_found', 'Report template not found or you do not have permission');
            }
        }

        $report = CustomReport::create([
            'owner_id' => $owner->id,
            'hotel_id' => $request->hotel_id,
            'template_id' => $request->template_id,
            'name' => $request->name,
            'report_type' => $request->report_type,
            'parameters' => $request->parameters,
            'format' => $request->format,
            'schedule' => $request->schedule ?? null,
            'email_recipients' => $request->email_recipients ?? [],
            'status' => 'pending',
            'generated_at' => null,
            'file_path' => null,
            'file_size' => null,
        ]);

        $notify = 'Custom report created successfully. Report generation has been queued.';
        
        return responseSuccess('custom_report_created', $notify, [
            'report' => [
                'id' => $report->id,
                'name' => $report->name,
                'report_type' => $report->report_type,
                'status' => $report->status,
                'format' => $report->format,
                'created_at' => $report->created_at,
                'estimated_completion' => now()->addMinutes(2)->toDateTimeString(),
            ],
        ]);
    }

    /**
     * Get a specific custom report
     */
    public function show(Request $request, $id)
    {
        $owner = auth()->user();
        
        if (!$owner) {
            return responseError('authentication_required', 'Please login as owner to view custom report');
        }

        $report = CustomReport::where('id', $id)
            ->where('owner_id', $owner->id)
            ->with(['hotel', 'template'])
            ->first();
            
        if (!$report) {
            return responseError('report_not_found', 'Custom report not found or you do not have permission');
        }

        $reportData = [
            'id' => $report->id,
            'name' => $report->name,
            'report_type' => $report->report_type,
            'status' => $report->status,
            'format' => $report->format,
            'file_path' => $report->file_path,
            'file_size' => $report->file_size,
            'generated_at' => $report->generated_at,
            'parameters' => $report->parameters,
            'schedule' => $report->schedule,
            'email_recipients' => $report->email_recipients,
            'hotel' => $report->hotel ? [
                'id' => $report->hotel->id,
                'name' => $report->hotel->name,
            ] : null,
            'template' => $report->template ? [
                'id' => $report->template->id,
                'name' => $report->template->name,
                'description' => $report->template->description,
            ] : null,
            'created_at' => $report->created_at,
            'updated_at' => $report->updated_at,
            'download_url' => $report->file_path ? $this->getDownloadUrl($report) : null,
            'preview_data' => $report->status === 'completed' ? $this->getPreviewData($report) : null,
        ];

        $notify = 'Custom report details loaded successfully';
        
        return responseSuccess('custom_report_details', $notify, $reportData);
    }

    /**
     * Update a custom report
     */
    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'sometimes|string|max:255',
            'parameters' => 'sometimes|array',
            'schedule' => 'sometimes|array',
            'email_recipients' => 'sometimes|array',
            'email_recipients.*' => 'email',
            'status' => 'sometimes|in:pending,processing,completed,failed',
        ]);

        if ($validator->fails()) {
            return responseError('validation_error', $validator->errors());
        }

        $owner = auth()->user();
        
        if (!$owner) {
            return responseError('authentication_required', 'Please login as owner to update custom report');
        }

        $report = CustomReport::where('id', $id)
            ->where('owner_id', $owner->id)
            ->first();
            
        if (!$report) {
            return responseError('report_not_found', 'Custom report not found or you do not have permission');
        }

        // Only allow updates to certain fields
        $updatableFields = ['name', 'parameters', 'schedule', 'email_recipients', 'status'];
        $updateData = array_intersect_key($request->all(), array_flip($updatableFields));
        
        $report->update($updateData);

        $notify = 'Custom report updated successfully';
        
        return responseSuccess('custom_report_updated', $notify, [
            'report' => [
                'id' => $report->id,
                'name' => $report->name,
                'status' => $report->status,
                'updated_at' => $report->updated_at,
            ],
        ]);
    }

    /**
     * Delete a custom report
     */
    public function destroy(Request $request, $id)
    {
        $owner = auth()->user();
        
        if (!$owner) {
            return responseError('authentication_required', 'Please login as owner to delete custom report');
        }

        $report = CustomReport::where('id', $id)
            ->where('owner_id', $owner->id)
            ->first();
            
        if (!$report) {
            return responseError('report_not_found', 'Custom report not found or you do not have permission');
        }

        // Delete associated file if exists
        if ($report->file_path && Storage::exists($report->file_path)) {
            Storage::delete($report->file_path);
        }

        $report->delete();

        $notify = 'Custom report deleted successfully';
        
        return responseSuccess('custom_report_deleted', $notify, [
            'deleted_id' => $id,
            'deleted_at' => now()->toDateTimeString(),
        ]);
    }

    /**
     * Generate a custom report
     */
    public function generate(Request $request, $id)
    {
        $owner = auth()->user();
        
        if (!$owner) {
            return responseError('authentication_required', 'Please login as owner to generate custom report');
        }

        $report = CustomReport::where('id', $id)
            ->where('owner_id', $owner->id)
            ->first();
            
        if (!$report) {
            return responseError('report_not_found', 'Custom report not found or you do not have permission');
        }

        if ($report->status === 'processing') {
            return responseError('report_processing', 'Report is already being generated. Please wait.');
        }

        // Update report status
        $report->update([
            'status' => 'processing',
            'generated_at' => null,
        ]);

        // Dispatch the real generation job. QUEUE_CONNECTION is sync,
        // so this runs immediately and storeReportMetadata() flips the
        // row to completed with the real file path. Map the custom
        // report type onto a job type the job understands.
        [$startDate, $endDate] = $this->getPeriodRange($report->parameters);

        $jobType = match ($report->report_type) {
            'financial_summary' => 'financial',
            'occupancy_report' => 'occupancy',
            'staff_performance' => 'staff_performance',
            default => 'custom',
        };

        try {
            GenerateReport::dispatch(
                $owner->id,
                $jobType,
                array_merge($report->parameters ?? [], [
                    'custom_report_id' => $report->id,
                    'report_type' => $report->report_type,
                    'start_date' => $startDate->toDateString(),
                    'end_date' => $endDate->toDateString(),
                    'hotel_id' => $report->hotel_id,
                ]),
                $report->format
            );
        } catch (\Exception $e) {
            $report->update(['status' => 'failed']);

            return responseError('report_generation_failed', 'Report generation failed: ' . $e->getMessage());
        }

        // With a sync queue the job has already run; re-read the row
        // so the response reports the real outcome.
        $report->refresh();

        $notify = $report->status === 'completed'
            ? 'Report generated successfully'
            : 'Report generation started successfully';

        return responseSuccess('report_generation_started', $notify, [
            'status' => $report->status,
            'report_id' => $report->id,
            'file_path' => $report->file_path,
            'file_size' => $report->file_size,
            'generated_at' => $report->generated_at,
            'format' => $report->format,
            'parameters' => $report->parameters,
        ]);
    }

    /**
     * Download a generated report
     */
    public function download(Request $request, $id)
    {
        $owner = auth()->user();
        
        if (!$owner) {
            return responseError('authentication_required', 'Please login as owner to download custom report');
        }

        $report = CustomReport::where('id', $id)
            ->where('owner_id', $owner->id)
            ->first();
            
        if (!$report) {
            return responseError('report_not_found', 'Custom report not found or you do not have permission');
        }

        if ($report->status !== 'completed' || !$report->file_path) {
            return responseError('report_not_ready', 'Report is not ready for download. Please generate it first.');
        }

        if (!Storage::exists($report->file_path)) {
            return responseError('file_not_found', 'Report file not found. Please regenerate the report.');
        }

        return Storage::download($report->file_path, $this->getFileName($report));
    }

    /**
     * Get available report templates
     */
    public function templates(Request $request)
    {
        $owner = auth()->user();
        
        if (!$owner) {
            return responseError('authentication_required', 'Please login as owner to view report templates');
        }

        $reportType = $request->get('report_type');
        $category = $request->get('category');
        
        $query = ReportTemplate::where(function($query) use ($owner) {
            $query->where('owner_id', $owner->id)
                  ->orWhere('is_public', true);
        });
        
        if ($reportType) {
            $query->where('report_type', $reportType);
        }
        
        if ($category) {
            $query->where('category', $category);
        }
        
        $templates = $query->orderBy('is_public', 'asc')
            ->orderBy('created_at', 'desc')
            ->paginate($request->get('per_page', 20))
            ->through(function($template) use ($owner) {
                return [
                    'id' => $template->id,
                    'name' => $template->name,
                    'description' => $template->description,
                    'report_type' => $template->report_type,
                    'category' => $template->category,
                    'parameters' => $template->parameters,
                    'is_public' => $template->is_public,
                    'is_owner_template' => $template->owner_id === $owner->id,
                    'owner' => $template->owner_id === $owner->id ? 'You' : 'System',
                    'usage_count' => $template->usage_count,
                    'created_at' => $template->created_at,
                    'updated_at' => $template->updated_at,
                ];
            });

        $notify = 'Report templates loaded successfully';
        
        return responseSuccess('report_templates', $notify, [
            'templates' => $templates,
            'total' => $templates->total(),
            'categories' => $this->getTemplateCategories(),
            'report_types' => $this->getReportTypes(),
        ]);
    }

    /**
     * Helper methods
     */
    
    private function getDownloadUrl($report)
    {
        // Signed URL to the download route, valid 24 hours. The
        // route is registered in routes/api_owner.php; without it
        // there is no URL to give.
        if (!\Illuminate\Support\Facades\Route::has('api.owner.custom-reports.download')) {
            return null;
        }

        return URL::temporarySignedRoute(
            'api.owner.custom-reports.download',
            now()->addHours(24),
            ['id' => $report->id]
        );
    }

    private function getFileName($report)
    {
        $timestamp = $report->generated_at ? Carbon::parse($report->generated_at)->format('Ymd_His') : 'pending';
        $hotelName = $report->hotel ? '_' . \Illuminate\Support\Str::slug($report->hotel->name) : '';
        
        return "report_{$report->report_type}{$hotelName}_{$timestamp}.{$report->format}";
    }

    /**
     * Period for preview queries, from the report parameters.
     * Accepts start_date/end_date, or time_period like
     * "Last 30 days" / "Last 3 months". Defaults to 30 days.
     */
    private function getPeriodRange($parameters): array
    {
        $parameters = $parameters ?? [];

        if (!empty($parameters['start_date']) && !empty($parameters['end_date'])) {
            return [
                Carbon::parse($parameters['start_date'])->startOfDay(),
                Carbon::parse($parameters['end_date'])->endOfDay(),
            ];
        }

        $period = $parameters['time_period'] ?? 'Last 30 days';

        if (preg_match('/Last (\d+) days?/i', (string) $period, $m)) {
            return [now()->subDays((int) $m[1])->startOfDay(), now()->endOfDay()];
        }

        if (preg_match('/Last (\d+) months?/i', (string) $period, $m)) {
            return [now()->subMonths((int) $m[1])->startOfDay(), now()->endOfDay()];
        }

        return [now()->subDays(30)->startOfDay(), now()->endOfDay()];
    }

    private function getPreviewData($report)
    {
        // All preview figures come from live tables for this owner
        // (and hotel, when the report names one) over the report
        // period. Nothing here is sampled or invented.
        switch ($report->report_type) {
            case 'booking_analysis':
                return $this->getBookingAnalysisPreview($report);

            case 'revenue_report':
                return $this->getRevenueReportPreview($report);

            case 'occupancy_report':
                return $this->getOccupancyReportPreview($report);

            case 'customer_analysis':
                return $this->getCustomerAnalysisPreview($report);

            default:
                [$start, $end] = $this->getPeriodRange($report->parameters);

                return [
                    'summary' => 'Report generated successfully',
                    'record_count' => Booking::where('owner_id', $report->owner_id)
                        ->when($report->hotel_id, fn ($q) => $q->where('hotel_id', $report->hotel_id))
                        ->whereBetween('created_at', [$start, $end])
                        ->count(),
                    'time_period' => $report->parameters['time_period'] ?? 'Last 30 days',
                    'generated_at' => $report->generated_at,
                ];
        }
    }

    private function getBookingAnalysisPreview($report)
    {
        [$start, $end] = $this->getPeriodRange($report->parameters);

        $bookings = Booking::where('owner_id', $report->owner_id)
            ->when($report->hotel_id, fn ($q) => $q->where('hotel_id', $report->hotel_id))
            ->whereBetween('created_at', [$start, $end]);

        $total = (clone $bookings)->count();
        $confirmed = (clone $bookings)->where('status', \App\Constants\Status::BOOKING_ACTIVE)->count();
        $cancelled = (clone $bookings)->where('status', \App\Constants\Status::BOOKING_CANCELED)->count();
        $averageValue = (clone $bookings)->avg('paid_amount');

        $topRoomTypes = BookedRoom::whereBetween('created_at', [$start, $end])
            ->when($report->hotel_id, fn ($q) => $q->where('hotel_id', $report->hotel_id))
            ->whereHas('booking', fn ($q) => $q->where('owner_id', $report->owner_id))
            ->with('roomType')
            ->selectRaw('room_type_id, COUNT(*) as count, SUM(fare) as revenue')
            ->groupBy('room_type_id')
            ->orderByDesc('count')
            ->limit(3)
            ->get()
            ->map(fn ($row) => [
                'type' => $row->roomType?->name,
                'count' => (int) $row->count,
                'revenue' => (float) $row->revenue,
            ]);

        $bookingCountIn = function ($from, $to) use ($report) {
            return Booking::where('owner_id', $report->owner_id)
                ->when($report->hotel_id, fn ($q) => $q->where('hotel_id', $report->hotel_id))
                ->whereBetween('created_at', [$from, $to])->count();
        };
        $lastWeek = $bookingCountIn(now()->subDays(7), now());
        $priorWeek = $bookingCountIn(now()->subDays(14), now()->subDays(7));
        $lastMonth = $bookingCountIn(now()->subDays(30), now());
        $priorMonth = $bookingCountIn(now()->subDays(60), now()->subDays(30));

        return [
            'summary' => 'Booking Analysis Report',
            'time_period' => $report->parameters['time_period'] ?? 'Last 30 days',
            'total_bookings' => $total,
            'confirmed_bookings' => $confirmed,
            'cancelled_bookings' => $cancelled,
            'average_booking_value' => $averageValue !== null ? round((float) $averageValue, 2) : null,
            'top_room_types' => $topRoomTypes,
            'booking_trends' => [
                'weekly_growth' => $priorWeek > 0 ? round(($lastWeek - $priorWeek) / $priorWeek * 100, 1) . '%' : null,
                'monthly_growth' => $priorMonth > 0 ? round(($lastMonth - $priorMonth) / $priorMonth * 100, 1) . '%' : null,
            ],
        ];
    }

    private function getRevenueReportPreview($report)
    {
        [$start, $end] = $this->getPeriodRange($report->parameters);
        $days = max(1, $start->diffInDays($end) + 1);

        $paidInPeriod = function (string $table, $from, $to) use ($report): float {
            $q = \Illuminate\Support\Facades\DB::table($table)
                ->where('owner_id', $report->owner_id)
                ->whereBetween('created_at', [$from, $to]);
            if ($report->hotel_id && \Illuminate\Support\Facades\Schema::hasColumn($table, 'hotel_id')) {
                $q->where('hotel_id', $report->hotel_id);
            }
            return (float) $q->sum('paid_amount');
        };

        $roomRevenue = $paidInPeriod('bookings', $start, $end);
        $foodBeverage = $paidInPeriod('restaurant_orders', $start, $end) + $paidInPeriod('bar_orders', $start, $end);
        $otherServices = $paidInPeriod('event_bookings', $start, $end) + $paidInPeriod('resort_bookings', $start, $end);
        $totalRevenue = $roomRevenue + $foodBeverage + $otherServices;

        $totalRooms = Room::where('owner_id', $report->owner_id)
            ->when($report->hotel_id, fn ($q) => $q->where('hotel_id', $report->hotel_id))
            ->count();
        $roomNights = BookedRoom::whereBetween('booked_for', [$start->toDateString(), $end->toDateString()])
            ->when($report->hotel_id, fn ($q) => $q->where('hotel_id', $report->hotel_id))
            ->whereHas('booking', fn ($q) => $q->where('owner_id', $report->owner_id))
            ->selectRaw('COUNT(DISTINCT room_id, booked_for) as nights')
            ->value('nights');

        $priorRevenue = $paidInPeriod('bookings', $start->copy()->subDays($days), $start->copy()->subSecond());

        return [
            'summary' => 'Revenue Analysis Report',
            'time_period' => $report->parameters['time_period'] ?? 'Last 30 days',
            'total_revenue' => round($totalRevenue, 2),
            'revenue_by_source' => [
                ['source' => 'Room Bookings', 'amount' => round($roomRevenue, 2), 'percentage' => $totalRevenue > 0 ? round($roomRevenue / $totalRevenue * 100, 1) : 0],
                ['source' => 'Food & Beverage', 'amount' => round($foodBeverage, 2), 'percentage' => $totalRevenue > 0 ? round($foodBeverage / $totalRevenue * 100, 1) : 0],
                ['source' => 'Additional Services', 'amount' => round($otherServices, 2), 'percentage' => $totalRevenue > 0 ? round($otherServices / $totalRevenue * 100, 1) : 0],
            ],
            'average_daily_rate' => $roomNights > 0 ? round($roomRevenue / (int) $roomNights, 2) : null,
            'revenue_per_available_room' => $totalRooms > 0 ? round($roomRevenue / ($totalRooms * $days), 2) : null,
            'revenue_growth' => $priorRevenue > 0 ? round(($totalRevenue - $priorRevenue) / $priorRevenue * 100, 1) . '%' : null,
        ];
    }

    private function getOccupancyReportPreview($report)
    {
        [$start, $end] = $this->getPeriodRange($report->parameters);
        $days = max(1, $start->diffInDays($end) + 1);

        $totalRooms = Room::where('owner_id', $report->owner_id)
            ->when($report->hotel_id, fn ($q) => $q->where('hotel_id', $report->hotel_id))
            ->count();

        $occupiedDays = function ($from, $to) use ($report) {
            return (int) BookedRoom::whereBetween('booked_for', [$from->toDateString(), $to->toDateString()])
                ->when($report->hotel_id, fn ($q) => $q->where('hotel_id', $report->hotel_id))
                ->whereHas('booking', fn ($q) => $q->where('owner_id', $report->owner_id))
                ->selectRaw('COUNT(DISTINCT room_id, booked_for) as nights')
                ->value('nights');
        };
        $averageOccupancy = ($totalRooms > 0 && $days > 0)
            ? round($occupiedDays($start, $end) / ($totalRooms * $days) * 100, 1)
            : 0;

        // Occupancy by weekday, from real booked room-days.
        $byWeekday = BookedRoom::whereBetween('booked_for', [$start->toDateString(), $end->toDateString()])
            ->when($report->hotel_id, fn ($q) => $q->where('hotel_id', $report->hotel_id))
            ->whereHas('booking', fn ($q) => $q->where('owner_id', $report->owner_id))
            ->selectRaw('DAYOFWEEK(booked_for) as weekday, COUNT(DISTINCT room_id, booked_for) as nights')
            ->groupBy('weekday')
            ->pluck('nights', 'weekday');
        $weekdayNames = [1 => 'Sunday', 2 => 'Monday', 3 => 'Tuesday', 4 => 'Wednesday', 5 => 'Thursday', 6 => 'Friday', 7 => 'Saturday'];
        $peakDays = $byWeekday->sortDesc()->take(3)->keys()->map(fn ($d) => $weekdayNames[$d] ?? null)->filter()->values()->toArray();
        $lowDays = $byWeekday->sort()->take(2)->keys()->map(fn ($d) => $weekdayNames[$d] ?? null)->filter()->values()->toArray();

        $roomTypeOccupancy = RoomType::where('owner_id', $report->owner_id)
            ->when($report->hotel_id, fn ($q) => $q->where('hotel_id', $report->hotel_id))
            ->get()
            ->map(function ($roomType) use ($start, $end, $days) {
                $typeRoomIds = Room::where('room_type_id', $roomType->id)->pluck('id');
                $nights = (int) BookedRoom::whereBetween('booked_for', [$start->toDateString(), $end->toDateString()])
                    ->whereIn('room_id', $typeRoomIds)
                    ->selectRaw('COUNT(DISTINCT room_id, booked_for) as nights')
                    ->value('nights');
                $roomsOfType = $typeRoomIds->count();

                return [
                    'type' => $roomType->name,
                    'occupancy' => ($roomsOfType > 0 && $days > 0)
                        ? round($nights / ($roomsOfType * $days) * 100, 1) . '%'
                        : '0%',
                ];
            });

        $weekOccupancy = function ($from, $to) use ($report, $totalRooms) {
            if ($totalRooms === 0) {
                return null;
            }
            $nights = (int) BookedRoom::whereBetween('booked_for', [$from->toDateString(), $to->toDateString()])
                ->when($report->hotel_id, fn ($q) => $q->where('hotel_id', $report->hotel_id))
                ->whereHas('booking', fn ($q) => $q->where('owner_id', $report->owner_id))
                ->selectRaw('COUNT(DISTINCT room_id, booked_for) as nights')
                ->value('nights');

            return $nights / ($totalRooms * 7) * 100;
        };
        $currentWeek = $weekOccupancy(now()->subDays(7), now());
        $previousWeek = $weekOccupancy(now()->subDays(14), now()->subDays(7));

        return [
            'summary' => 'Occupancy Analysis Report',
            'time_period' => $report->parameters['time_period'] ?? 'Last 30 days',
            'average_occupancy_rate' => $averageOccupancy . '%',
            'peak_occupancy_days' => $peakDays,
            'low_occupancy_days' => $lowDays,
            'room_type_occupancy' => $roomTypeOccupancy,
            'occupancy_trends' => [
                'weekly_trend' => ($currentWeek !== null && $previousWeek !== null && $previousWeek > 0)
                    ? round(($currentWeek - $previousWeek) / $previousWeek * 100, 1) . '% vs prior week'
                    : null,
                'month_over_month' => null,
            ],
        ];
    }

    private function getCustomerAnalysisPreview($report)
    {
        [$start, $end] = $this->getPeriodRange($report->parameters);

        $periodBookings = Booking::where('owner_id', $report->owner_id)
            ->when($report->hotel_id, fn ($q) => $q->where('hotel_id', $report->hotel_id))
            ->whereBetween('created_at', [$start, $end]);

        $totalCustomers = (clone $periodBookings)->distinct('user_id')->count('user_id');
        $newCustomers = Booking::where('owner_id', $report->owner_id)
            ->when($report->hotel_id, fn ($q) => $q->where('hotel_id', $report->hotel_id))
            ->selectRaw('user_id, MIN(created_at) as first_booking')
            ->groupBy('user_id')
            ->havingRaw('MIN(created_at) BETWEEN ? AND ?', [$start, $end])
            ->get()
            ->count();
        $repeatCustomers = (clone $periodBookings)
            ->selectRaw('user_id, COUNT(*) as booking_count')
            ->groupBy('user_id')
            ->havingRaw('COUNT(*) > 1')
            ->get()
            ->count();

        $averageRating = Review::where('owner_id', $report->owner_id)
            ->when($report->hotel_id, fn ($q) => $q->where('hotel_id', $report->hotel_id))
            ->approved()
            ->avg('rating');
        $reviewCount = Review::where('owner_id', $report->owner_id)
            ->when($report->hotel_id, fn ($q) => $q->where('hotel_id', $report->hotel_id))
            ->approved()
            ->count();

        return [
            'summary' => 'Customer Analysis Report',
            'time_period' => $report->parameters['time_period'] ?? 'Last 30 days',
            'total_customers' => $totalCustomers,
            'new_customers' => $newCustomers,
            'repeat_customers' => $repeatCustomers,
            // No customer-segment data exists in this app, so no
            // segment breakdown is shown.
            'average_customer_rating' => $averageRating !== null ? round((float) $averageRating, 1) : null,
            'customer_satisfaction' => $reviewCount > 0 && $averageRating !== null
                ? round((float) $averageRating / 5 * 100, 1) . '%'
                : null,
        ];
    }

    private function getTemplateCategories()
    {
        return [
            'financial' => 'Financial Reports',
            'operational' => 'Operational Reports',
            'marketing' => 'Marketing Reports',
            'customer' => 'Customer Analysis',
            'staff' => 'Staff Performance',
            'inventory' => 'Inventory Reports',
        ];
    }

    private function getReportTypes()
    {
        return [
            'booking_analysis' => 'Booking Analysis',
            'revenue_report' => 'Revenue Report',
            'occupancy_report' => 'Occupancy Report',
            'customer_analysis' => 'Customer Analysis',
            'staff_performance' => 'Staff Performance',
            'inventory_report' => 'Inventory Report',
            'financial_summary' => 'Financial Summary',
            'marketing_analysis' => 'Marketing Analysis',
        ];
    }
}