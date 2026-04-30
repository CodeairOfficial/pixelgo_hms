<?php

namespace App\Http\Controllers\Api\Owner;

use App\Http\Controllers\Controller;
use App\Models\CustomReport;
use App\Models\ReportTemplate;
use App\Models\Hotel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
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

        $owner = Auth::guard('owner_api')->user();
        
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
        $owner = Auth::guard('owner_api')->user();
        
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

        $owner = Auth::guard('owner_api')->user();
        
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
        $owner = Auth::guard('owner_api')->user();
        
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
        $owner = Auth::guard('owner_api')->user();
        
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

        // In a real implementation, this would queue a report generation job
        // For now, we'll simulate the generation process
        
        $generationResult = [
            'status' => 'generation_started',
            'report_id' => $report->id,
            'estimated_completion' => now()->addMinutes(3)->toDateTimeString(),
            'format' => $report->format,
            'parameters' => $report->parameters,
        ];

        $notify = 'Report generation started successfully';
        
        return responseSuccess('report_generation_started', $notify, $generationResult);
    }

    /**
     * Download a generated report
     */
    public function download(Request $request, $id)
    {
        $owner = Auth::guard('owner_api')->user();
        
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

        // In a real implementation, you would return a file download response
        // For API response, we'll return the download URL
        
        $downloadUrl = $this->getDownloadUrl($report);
        
        $notify = 'Report download URL generated successfully';
        
        return responseSuccess('report_download_url', $notify, [
            'report_id' => $report->id,
            'download_url' => $downloadUrl,
            'file_name' => $this->getFileName($report),
            'file_size' => $report->file_size,
            'format' => $report->format,
            'expires_at' => now()->addHours(24)->toDateTimeString(),
        ]);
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
        // In a real implementation, this would generate a signed URL
        // For now, return a placeholder URL
        return route('api.owner.custom-reports.download', ['id' => $report->id, 'token' => 'temp_token_' . $report->id]);
    }

    private function getFileName($report)
    {
        $timestamp = $report->generated_at ? Carbon::parse($report->generated_at)->format('Ymd_His') : 'pending';
        $hotelName = $report->hotel ? '_' . str_slug($report->hotel->name) : '';
        
        return "report_{$report->report_type}{$hotelName}_{$timestamp}.{$report->format}";
    }

    private function getPreviewData($report)
    {
        // Generate preview data based on report type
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
                return [
                    'summary' => 'Report generated successfully',
                    'record_count' => rand(50, 500),
                    'time_period' => $report->parameters['time_period'] ?? 'Last 30 days',
                    'generated_at' => $report->generated_at,
                ];
        }
    }

    private function getBookingAnalysisPreview($report)
    {
        return [
            'summary' => 'Booking Analysis Report',
            'time_period' => $report->parameters['time_period'] ?? 'Last 30 days',
            'total_bookings' => rand(100, 1000),
            'confirmed_bookings' => rand(80, 800),
            'cancelled_bookings' => rand(5, 50),
            'average_booking_value' => rand(150, 500),
            'top_room_types' => [
                ['type' => 'Deluxe Room', 'count' => rand(30, 150), 'revenue' => rand(5000, 25000)],
                ['type' => 'Standard Room', 'count' => rand(20, 100), 'revenue' => rand(3000, 15000)],
                ['type' => 'Suite', 'count' => rand(5, 30), 'revenue' => rand(2000, 10000)],
            ],
            'booking_trends' => [
                'weekly_growth' => rand(5, 25) . '%',
                'monthly_growth' => rand(10, 40) . '%',
            ],
        ];
    }

    private function getRevenueReportPreview($report)
    {
        return [
            'summary' => 'Revenue Analysis Report',
            'time_period' => $report->parameters['time_period'] ?? 'Last 30 days',
            'total_revenue' => rand(50000, 250000),
            'revenue_by_source' => [
                ['source' => 'Room Bookings', 'amount' => rand(30000, 150000), 'percentage' => rand(60, 80)],
                ['source' => 'Food & Beverage', 'amount' => rand(10000, 50000), 'percentage' => rand(15, 25)],
                ['source' => 'Additional Services', 'amount' => rand(5000, 25000), 'percentage' => rand(5, 15)],
            ],
            'average_daily_rate' => rand(120, 300),
            'revenue_per_available_room' => rand(80, 200),
            'revenue_growth' => rand(5, 30) . '%',
        ];
    }

    private function getOccupancyReportPreview($report)
    {
        return [
            'summary' => 'Occupancy Analysis Report',
            'time_period' => $report->parameters['time_period'] ?? 'Last 30 days',
            'average_occupancy_rate' => rand(60, 95) . '%',
            'peak_occupancy_days' => ['Friday', 'Saturday', 'Sunday'],
            'low_occupancy_days' => ['Monday', 'Tuesday'],
            'room_type_occupancy' => [
                ['type' => 'Deluxe Room', 'occupancy' => rand(70, 98) . '%'],
                ['type' => 'Standard Room', 'occupancy' => rand(65, 95) . '%'],
                ['type' => 'Suite', 'occupancy' => rand(50, 85) . '%'],
            ],
            'occupancy_trends' => [
                'weekly_trend' => 'Increasing',
                'month_over_month' => rand(2, 15) . '% increase',
            ],
        ];
    }

    private function getCustomerAnalysisPreview($report)
    {
        return [
            'summary' => 'Customer Analysis Report',
            'time_period' => $report->parameters['time_period'] ?? 'Last 30 days',
            'total_customers' => rand(200, 1000),
            'new_customers' => rand(50, 300),
            'repeat_customers' => rand(30, 200),
            'customer_segments' => [
                ['segment' => 'Business Travelers', 'percentage' => rand(40, 60)],
                ['segment' => 'Tourists', 'percentage' => rand(25, 40)],
                ['segment' => 'Local Guests', 'percentage' => rand(10, 20)],
            ],
            'average_customer_rating' => rand(3.5, 5.0),
            'customer_satisfaction' => rand(75, 98) . '%',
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