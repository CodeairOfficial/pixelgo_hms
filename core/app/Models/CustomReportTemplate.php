<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CustomReportTemplate extends Model
{
    use HasFactory;

    protected $fillable = [
        'owner_id',
        'hotel_id',
        'name',
        'description',
        'module',
        'filters',
        'columns',
        'sorting',
        'grouping',
        'aggregations',
        'chart_type',
        'chart_config',
        'is_shared',
        'is_system',
        'is_active',
    ];

    protected $casts = [
        'filters' => 'array',
        'columns' => 'array',
        'sorting' => 'array',
        'grouping' => 'array',
        'aggregations' => 'array',
        'chart_config' => 'array',
        'is_shared' => 'boolean',
        'is_system' => 'boolean',
        'is_active' => 'boolean',
    ];

    /**
     * Relationship with owner
     */
    public function owner(): BelongsTo
    {
        return $this->belongsTo(Owner::class);
    }

    /**
     * Relationship with hotel
     */
    public function hotel(): BelongsTo
    {
        return $this->belongsTo(Hotel::class);
    }

    /**
     * Relationship with saved reports
     */
    public function savedReports(): HasMany
    {
        return $this->hasMany(CustomSavedReport::class, 'template_id');
    }

    /**
     * Relationship with report schedules
     */
    public function schedules(): HasMany
    {
        return $this->hasMany(ReportSchedule::class, 'template_id');
    }

    /**
     * Scope for active templates
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope for templates by module
     */
    public function scopeByModule($query, $module)
    {
        return $query->where('module', $module);
    }

    /**
     * Scope for shared templates
     */
    public function scopeShared($query)
    {
        return $query->where('is_shared', true);
    }

    /**
     * Scope for system templates
     */
    public function scopeSystem($query)
    {
        return $query->where('is_system', true);
    }

    /**
     * Scope for user templates (non-system)
     */
    public function scopeUser($query)
    {
        return $query->where('is_system', false);
    }

    /**
     * Get the configuration for the report builder service
     */
    public function getReportConfig(): array
    {
        return [
            'module' => $this->module,
            'filters' => $this->filters ?? [],
            'columns' => $this->columns ?? [],
            'sorting' => $this->sorting ?? [],
            'grouping' => $this->grouping ?? [],
            'aggregations' => $this->aggregations ?? [],
            'limit' => 1000,
            'offset' => 0,
        ];
    }

    /**
     * Check if template belongs to specific owner
     */
    public function belongsToOwner($ownerId): bool
    {
        return $this->owner_id == $ownerId || $this->is_system || $this->is_shared;
    }

    /**
     * Check if template can be accessed by specific hotel
     */
    public function accessibleByHotel($hotelId): bool
    {
        if ($this->hotel_id === null) {
            return true; // Global template
        }
        
        return $this->hotel_id == $hotelId;
    }

    /**
     * Duplicate template for another owner/hotel
     */
    public function duplicateFor($ownerId, $hotelId = null): self
    {
        $duplicate = $this->replicate();
        $duplicate->owner_id = $ownerId;
        $duplicate->hotel_id = $hotelId;
        $duplicate->is_system = false;
        $duplicate->is_shared = false;
        $duplicate->name = $this->name . ' (Copy)';
        $duplicate->save();

        return $duplicate;
    }

    /**
     * Get available chart types
     */
    public static function getChartTypes(): array
    {
        return [
            ['value' => 'bar', 'label' => 'Bar Chart', 'description' => 'Vertical bar chart for comparisons'],
            ['value' => 'line', 'label' => 'Line Chart', 'description' => 'Line chart for trends over time'],
            ['value' => 'pie', 'label' => 'Pie Chart', 'description' => 'Pie chart for proportions'],
            ['value' => 'doughnut', 'label' => 'Doughnut Chart', 'description' => 'Doughnut chart for proportions'],
            ['value' => 'area', 'label' => 'Area Chart', 'description' => 'Area chart for cumulative data'],
            ['value' => 'scatter', 'label' => 'Scatter Plot', 'description' => 'Scatter plot for correlations'],
            ['value' => 'table', 'label' => 'Data Table', 'description' => 'Tabular data display'],
        ];
    }

    /**
     * Get default system templates
     */
    public static function getDefaultSystemTemplates(): array
    {
        return [
            [
                'name' => 'Daily Booking Summary',
                'description' => 'Summary of daily bookings with revenue',
                'module' => 'hotel',
                'filters' => [
                    ['field' => 'date_range', 'operator' => 'between', 'value' => ['start' => now()->subDays(7)->toDateString(), 'end' => now()->toDateString()]]
                ],
                'columns' => [
                    ['field' => 'booking_number', 'alias' => 'booking_number'],
                    ['field' => 'check_in', 'alias' => 'check_in'],
                    ['field' => 'check_out', 'alias' => 'check_out'],
                    ['field' => 'total_amount', 'alias' => 'total_amount'],
                    ['field' => 'paid_amount', 'alias' => 'paid_amount'],
                    ['field' => 'status', 'alias' => 'status'],
                ],
                'sorting' => [['field' => 'check_in', 'direction' => 'desc']],
                'grouping' => [],
                'aggregations' => [],
                'chart_type' => 'bar',
                'chart_config' => [
                    'x_axis' => 'check_in',
                    'y_axis' => 'total_amount',
                    'title' => 'Daily Booking Revenue',
                ],
                'is_system' => true,
                'is_shared' => true,
            ],
            [
                'name' => 'Monthly Revenue Report',
                'description' => 'Monthly revenue breakdown by room type',
                'module' => 'hotel',
                'filters' => [
                    ['field' => 'date_range', 'operator' => 'between', 'value' => ['start' => now()->startOfMonth()->toDateString(), 'end' => now()->endOfMonth()->toDateString()]]
                ],
                'columns' => [
                    ['field' => 'room_type_id', 'alias' => 'room_type_id'],
                    ['field' => 'total_amount', 'alias' => 'total_amount'],
                ],
                'sorting' => [['field' => 'total_amount', 'direction' => 'desc']],
                'grouping' => [
                    'fields' => ['room_type_id'],
                    'aggregations' => [
                        ['field' => 'total_amount', 'function' => 'sum', 'alias' => 'total_revenue'],
                        ['field' => 'id', 'function' => 'count', 'alias' => 'booking_count'],
                    ]
                ],
                'aggregations' => [],
                'chart_type' => 'pie',
                'chart_config' => [
                    'label_field' => 'room_type_id',
                    'value_field' => 'total_revenue',
                    'title' => 'Revenue by Room Type',
                ],
                'is_system' => true,
                'is_shared' => true,
            ],
            [
                'name' => 'Guest Loyalty Report',
                'description' => 'Top guests by spending and bookings',
                'module' => 'guest',
                'filters' => [],
                'columns' => [
                    ['field' => 'name', 'alias' => 'guest_name'],
                    ['field' => 'total_bookings', 'alias' => 'total_bookings'],
                    ['field' => 'total_spent', 'alias' => 'total_spent'],
                    ['field' => 'loyalty_points', 'alias' => 'loyalty_points'],
                ],
                'sorting' => [['field' => 'total_spent', 'direction' => 'desc']],
                'grouping' => [],
                'aggregations' => [],
                'chart_type' => 'table',
                'chart_config' => [],
                'is_system' => true,
                'is_shared' => true,
            ],
        ];
    }
}