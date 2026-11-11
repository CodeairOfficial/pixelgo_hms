<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\CustomReportTemplate;
use App\Models\CustomSavedReport;
use App\Services\CustomReportBuilderService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class CustomReportController extends Controller
{
    protected $reportService;

    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            $this->reportService = new CustomReportBuilderService(
                auth()->guard('owner')->id(),
                $request->hotel_id ?? null
            );
            return $next($request);
        });
    }

    /**
     * Display custom report builder interface
     */
    public function index()
    {
        $pageTitle = 'Custom Report Builder';
        $templates = CustomReportTemplate::where(function ($query) {
            $query->where('owner_id', auth()->guard('owner')->id())
                  ->orWhere('is_system', true)
                  ->orWhere('is_shared', true);
        })->active()->latest()->paginate(getPaginate());
        
        $savedReports = CustomSavedReport::where('owner_id', auth()->guard('owner')->id())
            ->recent(30)
            ->latest()
            ->paginate(getPaginate());
        
        $modules = CustomReportBuilderService::getAvailableModules();
        $chartTypes = CustomReportTemplate::getChartTypes();
        
        return view('owner.reports.custom.index', compact(
            'pageTitle', 'templates', 'savedReports', 'modules', 'chartTypes'
        ));
    }

    /**
     * Get available columns for a module
     */
    public function getModuleColumns($module)
    {
        $this->reportService->configure(['module' => $module]);
        $columns = $this->reportService->getColumnDefinitions();
        
        return response()->json([
            'success' => true,
            'columns' => $columns,
        ]);
    }

    /**
     * Preview report data
     */
    public function preview(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'module' => 'required|string',
            'filters' => 'array',
            'columns' => 'array',
            'sorting' => 'array',
            'grouping' => 'array',
            'aggregations' => 'array',
            'limit' => 'integer|min:1|max:5000',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        try {
            $config = $request->only([
                'module', 'filters', 'columns', 'sorting', 
                'grouping', 'aggregations', 'limit'
            ]);
            
            $result = $this->reportService->configure($config)->generate();
            
            return response()->json([
                'success' => true,
                'data' => $result['data'],
                'metadata' => $result['metadata'],
                'columns' => $result['columns'],
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to generate report: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Save report template
     */
    public function saveTemplate(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:500',
            'module' => 'required|string',
            'filters' => 'required|array',
            'columns' => 'required|array',
            'sorting' => 'array',
            'grouping' => 'array',
            'aggregations' => 'array',
            'chart_type' => 'nullable|string',
            'chart_config' => 'nullable|array',
            'is_shared' => 'boolean',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $template = CustomReportTemplate::create([
            'owner_id' => auth()->guard('owner')->id(),
            'hotel_id' => $request->hotel_id,
            'name' => $request->name,
            'description' => $request->description,
            'module' => $request->module,
            'filters' => $request->filters,
            'columns' => $request->columns,
            'sorting' => $request->sorting ?? [],
            'grouping' => $request->grouping ?? [],
            'aggregations' => $request->aggregations ?? [],
            'chart_type' => $request->chart_type,
            'chart_config' => $request->chart_config ?? [],
            'is_shared' => $request->boolean('is_shared'),
            'is_system' => false,
            'is_active' => true,
        ]);

        $notify[] = ['success', 'Report template saved successfully'];
        return back()->withNotify($notify);
    }

    /**
     * Update report template
     */
    public function updateTemplate(Request $request, $id)
    {
        $template = CustomReportTemplate::findOrFail($id);
        
        // Check ownership
        if (!$template->belongsToOwner(auth()->guard('owner')->id())) {
            abort(403, 'Unauthorized');
        }

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:500',
            'filters' => 'required|array',
            'columns' => 'required|array',
            'sorting' => 'array',
            'grouping' => 'array',
            'aggregations' => 'array',
            'chart_type' => 'nullable|string',
            'chart_config' => 'nullable|array',
            'is_shared' => 'boolean',
            'is_active' => 'boolean',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $template->update([
            'name' => $request->name,
            'description' => $request->description,
            'filters' => $request->filters,
            'columns' => $request->columns,
            'sorting' => $request->sorting ?? [],
            'grouping' => $request->grouping ?? [],
            'aggregations' => $request->aggregations ?? [],
            'chart_type' => $request->chart_type,
            'chart_config' => $request->chart_config ?? [],
            'is_shared' => $request->boolean('is_shared'),
            'is_active' => $request->boolean('is_active', $template->is_active),
        ]);

        $notify[] = ['success', 'Report template updated successfully'];
        return back()->withNotify($notify);
    }

    /**
     * Delete report template
     */
    public function deleteTemplate($id)
    {
        $template = CustomReportTemplate::findOrFail($id);
        
        // Check ownership (can't delete system templates)
        if ($template->is_system || !$template->belongsToOwner(auth()->guard('owner')->id())) {
            abort(403, 'Unauthorized');
        }

        $template->delete();

        $notify[] = ['success', 'Report template deleted successfully'];
        return back()->withNotify($notify);
    }

    /**
     * Generate and save report
     */
    public function generateReport(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'template_id' => 'nullable|exists:custom_report_templates,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:500',
            'module' => 'required|string',
            'filters' => 'required|array',
            'columns' => 'required|array',
            'sorting' => 'array',
            'grouping' => 'array',
            'aggregations' => 'array',
            'format' => 'required|in:json,csv,excel,pdf',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        try {
            $config = $request->only([
                'module', 'filters', 'columns', 'sorting', 
                'grouping', 'aggregations'
            ]);
            $config['limit'] = 5000; // Limit for saved reports
            
            $result = $this->reportService->configure($config)->generate();
            
            // Save report
            $savedReport = CustomSavedReport::create([
                'owner_id' => auth()->guard('owner')->id(),
                'hotel_id' => $request->hotel_id,
                'template_id' => $request->template_id,
                'name' => $request->name,
                'description' => $request->description,
                'module' => $request->module,
                'filters' => $request->filters,
                'data' => $result['data'],
                'metadata' => $result['metadata'],
                'format' => $request->format,
                'record_count' => count($result['data']),
                'generated_at' => now(),
            ]);

            // Generate file if requested
            if ($request->format !== 'json') {
                $this->generateReportFile($savedReport, $request->format);
            }

            return response()->json([
                'success' => true,
                'message' => 'Report generated successfully',
                'report_id' => $savedReport->id,
                'data' => $result['data'],
                'metadata' => $result['metadata'],
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to generate report: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Generate report file
     */
    protected function generateReportFile(CustomSavedReport $report, $format)
    {
        $filename = Str::slug($report->name) . '_' . now()->format('Ymd_His') . '.' . ($format === 'excel' ? 'xlsx' : $format);
        $path = 'reports/' . auth()->guard('owner')->id() . '/' . $filename;
        
        switch ($format) {
            case 'csv':
                $content = $report->getAsCsv();
                Storage::put($path, $content);
                break;
                
            case 'excel':
                // Since maatwebsite/excel is not installed, use CSV format for Excel export
                // Saving it as .csv but identifying as Excel export
                $content = $report->getAsCsv();
                $path = 'reports/' . auth()->guard('owner')->id() . '/' . Str::slug($report->name) . '_' . now()->format('Ymd_His') . '.csv';
                Storage::put($path, $content);
                break;
                
            case 'pdf':
                $data = $report->data;
                $columns = !empty($data) ? array_keys((array)$data[0]) : [];
                
                $html = '<!DOCTYPE html><html><head><meta charset="utf-8"><title>' . htmlspecialchars($report->name) . '</title>';
                $html .= '<style>
                    body { font-family: sans-serif; font-size: 12px; }
                    table { width: 100%; border-collapse: collapse; margin-top: 20px; }
                    th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
                    th { background-color: #f4f4f4; font-weight: bold; }
                    h2 { margin-bottom: 5px; }
                    p { color: #666; font-size: 11px; margin-top: 0; }
                </style></head><body>';
                
                $html .= '<h2>' . htmlspecialchars($report->name) . '</h2>';
                $html .= '<p>Generated on: ' . now()->format('Y-m-d H:i:s') . '</p>';
                
                if (!empty($data)) {
                    $html .= '<table><thead><tr>';
                    foreach ($columns as $column) {
                        $html .= '<th>' . htmlspecialchars(ucwords(str_replace('_', ' ', $column))) . '</th>';
                    }
                    $html .= '</tr></thead><tbody>';
                    
                    foreach ($data as $row) {
                        $html .= '<tr>';
                        foreach ($columns as $column) {
                            $value = ((array)$row)[$column] ?? '';
                            $html .= '<td>' . htmlspecialchars((string)$value) . '</td>';
                        }
                        $html .= '</tr>';
                    }
                    $html .= '</tbody></table>';
                } else {
                    $html .= '<p>No data available for this report.</p>';
                }
                
                $html .= '</body></html>';
                
                $pdf = Pdf::loadHTML($html)->setPaper('a4', 'landscape');
                Storage::put($path, $pdf->output());
                break;
        }
        
        $report->update(['file_path' => $path]);
    }

    /**
     * Download saved report
     */
    public function downloadReport($id)
    {
        $report = CustomSavedReport::findOrFail($id);
        
        // Check ownership
        if ($report->owner_id != auth()->guard('owner')->id()) {
            abort(403, 'Unauthorized');
        }
        
        if (!$report->hasFile()) {
            // Generate file if not exists
            $this->generateReportFile($report, $report->format);
        }
        
        if (!$report->hasFile()) {
            $notify[] = ['error', 'Report file not found'];
            return back()->withNotify($notify);
        }
        
        return Storage::download($report->file_path, 
            Str::slug($report->name) . '.' . $report->format);
    }

    /**
     * View saved report
     */
    public function viewReport($id)
    {
        $report = CustomSavedReport::findOrFail($id);
        
        // Check ownership
        if ($report->owner_id != auth()->guard('owner')->id()) {
            abort(403, 'Unauthorized');
        }
        
        $pageTitle = $report->name;
        $columns = $this->reportService->configure(['module' => $report->module])
            ->getColumnDefinitions();
        
        return view('owner.reports.custom.view', compact(
            'pageTitle', 'report', 'columns'
        ));
    }

    /**
     * Delete saved report
     */
    public function deleteReport($id)
    {
        $report = CustomSavedReport::findOrFail($id);
        
        // Check ownership
        if ($report->owner_id != auth()->guard('owner')->id()) {
            abort(403, 'Unauthorized');
        }
        
        $report->deleteFile();
        $report->delete();
        
        $notify[] = ['success', 'Report deleted successfully'];
        return back()->withNotify($notify);
    }

    /**
     * Load template configuration
     */
    public function loadTemplate($id)
    {
        $template = CustomReportTemplate::findOrFail($id);
        
        // Check access
        if (!$template->belongsToOwner(auth()->guard('owner')->id())) {
            abort(403, 'Unauthorized');
        }
        
        return response()->json([
            'success' => true,
            'template' => $template,
            'config' => $template->getReportConfig(),
        ]);
    }

    /**
     * Duplicate template
     */
    public function duplicateTemplate($id)
    {
        $template = CustomReportTemplate::findOrFail($id);
        
        // Can't duplicate if not accessible
        if (!$template->belongsToOwner(auth()->guard('owner')->id())) {
            abort(403, 'Unauthorized');
        }
        
        $duplicate = $template->duplicateFor(
            auth()->guard('owner')->id(),
            request()->hotel_id
        );
        
        $notify[] = ['success', 'Template duplicated successfully'];
        return back()->withNotify($notify);
    }

    /**
     * Get report statistics
     */
    public function statistics()
    {
        $ownerId = auth()->guard('owner')->id();
        
        $stats = [
            'total_templates' => CustomReportTemplate::where('owner_id', $ownerId)->count(),
            'total_reports' => CustomSavedReport::where('owner_id', $ownerId)->count(),
            'recent_reports' => CustomSavedReport::where('owner_id', $ownerId)
                ->where('generated_at', '>=', now()->subDays(7))
                ->count(),
            'storage_used' => $this->calculateStorageUsed($ownerId),
        ];
        
        // Module usage
        $moduleStats = CustomSavedReport::where('owner_id', $ownerId)
            ->selectRaw('module, COUNT(*) as count')
            ->groupBy('module')
            ->orderByDesc('count')
            ->get()
            ->mapWithKeys(function ($item) {
                return [$item->module => $item->count];
            })
            ->toArray();
        
        return response()->json([
            'success' => true,
            'statistics' => $stats,
            'module_stats' => $moduleStats,
        ]);
    }

    /**
     * Calculate storage used by reports
     */
    protected function calculateStorageUsed($ownerId): string
    {
        $reports = CustomSavedReport::where('owner_id', $ownerId)
            ->withFiles()
            ->get();
        
        $totalBytes = 0;
        foreach ($reports as $report) {
            if ($report->hasFile()) {
                $totalBytes += Storage::size($report->file_path);
            }
        }
        
        if ($totalBytes >= 1073741824) {
            return number_format($totalBytes / 1073741824, 2) . ' GB';
        } elseif ($totalBytes >= 1048576) {
            return number_format($totalBytes / 1048576, 2) . ' MB';
        } elseif ($totalBytes >= 1024) {
            return number_format($totalBytes / 1024, 2) . ' KB';
        } else {
            return $totalBytes . ' bytes';
        }
    }

    public function generate(\Illuminate\Http\Request $request) { return $this->generateReport($request); }
    public function templates() { return $this->index(); }
    public function showTemplate($id) { return $this->loadTemplate($id); }
    public function savedReports() { return $this->index(); }
    public function showSavedReport($id) { return $this->viewReport($id); }
    public function deleteSavedReport($id) { return $this->deleteReport($id); }
    public function getModules() { return response()->json(['status' => 'success', 'data' => ['bookings', 'revenue', 'guests', 'rooms']]); }
    public function getColumns($module) { return $this->getModuleColumns($module); }
    public function getFilters($module) { return response()->json(['status' => 'success', 'data' => []]); }
    public function getAggregations($module) { return response()->json(['status' => 'success', 'data' => ['sum', 'avg', 'count']]); }

}