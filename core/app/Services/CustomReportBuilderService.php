<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\Room;
use App\Models\RoomType;
use App\Models\Transaction;
use App\Models\Guest;
use App\Models\Restaurant\RestaurantOrder;
use App\Models\Restaurant\RestaurantOrderItem;
use App\Models\Bar\BarOrder;
use App\Models\Banquet\BanquetBooking;
use App\Models\Resort\ResortBooking;
use App\Models\Hotel;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class CustomReportBuilderService
{
    protected $ownerId;
    protected $hotelId;
    protected $module;
    protected $filters = [];
    protected $columns = [];
    protected $sorting = [];
    protected $grouping = [];
    protected $aggregations = [];
    protected $limit = 1000;
    protected $offset = 0;

    public function __construct($ownerId = null, $hotelId = null)
    {
        $this->ownerId = $ownerId;
        $this->hotelId = $hotelId;
    }

    /**
     * Set report configuration
     */
    public function configure(array $config): self
    {
        $this->module = $config['module'] ?? 'hotel';
        $this->filters = $config['filters'] ?? [];
        $this->columns = $config['columns'] ?? [];
        $this->sorting = $config['sorting'] ?? [];
        $this->grouping = $config['grouping'] ?? [];
        $this->aggregations = $config['aggregations'] ?? [];
        $this->limit = $config['limit'] ?? 1000;
        $this->offset = $config['offset'] ?? 0;

        return $this;
    }

    /**
     * Generate report based on configuration
     */
    public function generate(): array
    {
        $data = $this->fetchData();
        
        if (!empty($this->grouping)) {
            $data = $this->applyGrouping($data);
        }
        
        if (!empty($this->aggregations)) {
            $data = $this->applyAggregations($data);
        }
        
        if (!empty($this->sorting)) {
            $data = $this->applySorting($data);
        }

        return [
            'data' => $data,
            'metadata' => $this->generateMetadata($data),
            'columns' => $this->getColumnDefinitions(),
        ];
    }

    /**
     * Fetch data based on module
     */
    protected function fetchData(): Collection
    {
        switch ($this->module) {
            case 'hotel':
                return $this->fetchHotelData();
            case 'restaurant':
                return $this->fetchRestaurantData();
            case 'bar':
                return $this->fetchBarData();
            case 'banquet':
                return $this->fetchBanquetData();
            case 'resort':
                return $this->fetchResortData();
            case 'financial':
                return $this->fetchFinancialData();
            case 'guest':
                return $this->fetchGuestData();
            case 'room':
                return $this->fetchRoomData();
            default:
                return collect();
        }
    }

    /**
     * Fetch hotel booking data
     */
    protected function fetchHotelData(): Collection
    {
        $query = Booking::query();
        
        // Apply owner/hotel scope
        if ($this->ownerId) {
            $query->where('owner_id', $this->ownerId);
        }
        if ($this->hotelId) {
            $query->where('hotel_id', $this->hotelId);
        }

        // Apply filters
        $this->applyFilters($query, [
            'date_range' => ['check_in', 'check_out'],
            'status' => 'status',
            'room_type_id' => 'room_type_id',
            'booking_type' => 'booking_type',
            'payment_status' => 'payment_status',
        ]);

        // Select columns
        $selectColumns = $this->getSelectColumns('bookings', [
            'id', 'booking_number', 'guest_id', 'room_type_id', 'check_in', 'check_out',
            'total_amount', 'paid_amount', 'due_amount', 'status', 'payment_status',
            'booking_type', 'created_at'
        ]);

        $query->select($selectColumns)
              ->with(['guest:id,name,email,phone', 'roomType:id,name']);

        // Apply sorting
        $this->applyQuerySorting($query);

        // Apply pagination
        $query->skip($this->offset)->take($this->limit);

        return $query->get();
    }

    /**
     * Fetch restaurant order data
     */
    protected function fetchRestaurantData(): Collection
    {
        $query = RestaurantOrder::query();
        
        if ($this->ownerId) {
            $query->where('owner_id', $this->ownerId);
        }
        if ($this->hotelId) {
            $query->where('hotel_id', $this->hotelId);
        }

        $this->applyFilters($query, [
            'date_range' => ['created_at'],
            'order_type' => 'order_type',
            'payment_status' => 'payment_status',
            'table_id' => 'table_id',
        ]);

        $selectColumns = $this->getSelectColumns('restaurant_orders', [
            'id', 'order_number', 'guest_id', 'table_id', 'order_type', 'total_amount',
            'paid_amount', 'payment_status', 'status', 'created_at'
        ]);

        $query->select($selectColumns)
              ->with(['guest:id,name,email', 'table:id,table_number']);

        $this->applyQuerySorting($query);
        $query->skip($this->offset)->take($this->limit);

        return $query->get();
    }

    /**
     * Fetch bar order data
     */
    protected function fetchBarData(): Collection
    {
        $query = BarOrder::query();
        
        if ($this->ownerId) {
            $query->where('owner_id', $this->ownerId);
        }
        if ($this->hotelId) {
            $query->where('hotel_id', $this->hotelId);
        }

        $this->applyFilters($query, [
            'date_range' => ['created_at'],
            'payment_status' => 'payment_status',
            'table_id' => 'table_id',
        ]);

        $selectColumns = $this->getSelectColumns('bar_orders', [
            'id', 'order_number', 'guest_id', 'table_id', 'total_amount',
            'paid_amount', 'payment_status', 'status', 'created_at'
        ]);

        $query->select($selectColumns)
              ->with(['guest:id,name,email', 'table:id,table_number']);

        $this->applyQuerySorting($query);
        $query->skip($this->offset)->take($this->limit);

        return $query->get();
    }

    /**
     * Fetch financial transaction data
     */
    protected function fetchFinancialData(): Collection
    {
        $query = Transaction::query();
        
        if ($this->ownerId) {
            $query->where('owner_id', $this->ownerId);
        }
        if ($this->hotelId) {
            $query->where('hotel_id', $this->hotelId);
        }

        $this->applyFilters($query, [
            'date_range' => ['created_at'],
            'trx_type' => 'trx_type',
            'remark' => 'remark',
            'payment_method' => 'payment_method',
        ]);

        $selectColumns = $this->getSelectColumns('transactions', [
            'id', 'trx', 'trx_type', 'remark', 'amount', 'post_balance',
            'details', 'payment_method', 'created_at'
        ]);

        $query->select($selectColumns);
        $this->applyQuerySorting($query);
        $query->skip($this->offset)->take($this->limit);

        return $query->get();
    }

    /**
     * Fetch guest data
     */
    protected function fetchGuestData(): Collection
    {
        $query = Guest::query();
        
        if ($this->ownerId) {
            $query->where('owner_id', $this->ownerId);
        }
        if ($this->hotelId) {
            $query->where('hotel_id', $this->hotelId);
        }

        $this->applyFilters($query, [
            'date_range' => ['created_at'],
            'country' => 'country',
            'status' => 'status',
        ]);

        $selectColumns = $this->getSelectColumns('guests', [
            'id', 'name', 'email', 'phone', 'country', 'id_proof_type',
            'id_proof_number', 'total_bookings', 'total_spent', 'loyalty_points',
            'status', 'created_at'
        ]);

        $query->select($selectColumns);
        $this->applyQuerySorting($query);
        $query->skip($this->offset)->take($this->limit);

        return $query->get();
    }

    /**
     * Apply filters to query
     */
    protected function applyFilters($query, array $fieldMapping): void
    {
        foreach ($this->filters as $filter) {
            $field = $filter['field'] ?? null;
            $operator = $filter['operator'] ?? '=';
            $value = $filter['value'] ?? null;
            
            if (!$field || $value === null) {
                continue;
            }

            // Handle date range filters
            if ($field === 'date_range' && isset($fieldMapping['date_range'])) {
                $dateFields = (array) $fieldMapping['date_range'];
                $startDate = $value['start'] ?? null;
                $endDate = $value['end'] ?? null;
                
                if ($startDate && $endDate) {
                    $query->where(function ($q) use ($dateFields, $startDate, $endDate) {
                        foreach ($dateFields as $dateField) {
                            $q->orWhereBetween($dateField, [$startDate, $endDate]);
                        }
                    });
                }
                continue;
            }

            // Handle mapped fields
            $dbField = $fieldMapping[$field] ?? $field;
            
            switch ($operator) {
                case '=':
                case '!=':
                case '>':
                case '>=':
                case '<':
                case '<=':
                    $query->where($dbField, $operator, $value);
                    break;
                case 'like':
                    $query->where($dbField, 'like', "%{$value}%");
                    break;
                case 'in':
                    if (is_array($value)) {
                        $query->whereIn($dbField, $value);
                    }
                    break;
                case 'not_in':
                    if (is_array($value)) {
                        $query->whereNotIn($dbField, $value);
                    }
                    break;
                case 'between':
                    if (is_array($value) && count($value) === 2) {
                        $query->whereBetween($dbField, $value);
                    }
                    break;
            }
        }
    }

    /**
     * Get select columns with aliases
     */
    protected function getSelectColumns(string $table, array $defaultColumns): array
    {
        if (empty($this->columns)) {
            return array_map(fn($col) => "{$table}.{$col}", $defaultColumns);
        }

        $select = [];
        foreach ($this->columns as $column) {
            $field = $column['field'] ?? null;
            $alias = $column['alias'] ?? null;
            
            if ($field) {
                $select[] = $alias ? "{$table}.{$field} as {$alias}" : "{$table}.{$field}";
            }
        }

        return $select;
    }

    /**
     * Apply sorting to query
     */
    protected function applyQuerySorting($query): void
    {
        foreach ($this->sorting as $sort) {
            $field = $sort['field'] ?? null;
            $direction = $sort['direction'] ?? 'asc';
            
            if ($field) {
                $query->orderBy($field, $direction);
            }
        }
    }

    /**
     * Apply grouping to collection data
     */
    protected function applyGrouping(Collection $data): Collection
    {
        if (empty($this->grouping)) {
            return $data;
        }

        $groupBy = $this->grouping['fields'] ?? [];
        $aggregations = $this->grouping['aggregations'] ?? [];

        return $data->groupBy($groupBy)->map(function ($group) use ($aggregations) {
            $result = [];
            
            // Get first item for group fields
            $firstItem = $group->first();
            foreach ($groupBy as $field) {
                $result[$field] = $firstItem[$field] ?? null;
            }
            
            // Apply aggregations
            foreach ($aggregations as $agg) {
                $field = $agg['field'] ?? null;
                $function = $agg['function'] ?? 'sum';
                $alias = $agg['alias'] ?? $field;
                
                if ($field) {
                    switch ($function) {
                        case 'sum':
                            $result[$alias] = $group->sum($field);
                            break;
                        case 'avg':
                            $result[$alias] = $group->avg($field);
                            break;
                        case 'min':
                            $result[$alias] = $group->min($field);
                            break;
                        case 'max':
                            $result[$alias] = $group->max($field);
                            break;
                        case 'count':
                            $result[$alias] = $group->count();
                            break;
                    }
                }
            }
            
            return $result;
        })->values();
    }

    /**
     * Apply aggregations to collection data
     */
    protected function applyAggregations(Collection $data): Collection
    {
        if (empty($this->aggregations) || $data->isEmpty()) {
            return $data;
        }

        $result = [];
        
        foreach ($this->aggregations as $agg) {
            $field = $agg['field'] ?? null;
            $function = $agg['function'] ?? 'sum';
            $alias = $agg['alias'] ?? $function . '_' . $field;
            
            if ($field) {
                switch ($function) {
                    case 'sum':
                        $result[$alias] = $data->sum($field);
                        break;
                    case 'avg':
                        $result[$alias] = $data->avg($field);
                        break;
                    case 'min':
                        $result[$alias] = $data->min($field);
                        break;
                    case 'max':
                        $result[$alias] = $data->max($field);
                        break;
                    case 'count':
                        $result[$alias] = $data->count();
                        break;
                }
            }
        }
        
        return collect([$result]);
    }

    /**
     * Apply sorting to collection data
     */
    protected function applySorting(Collection $data): Collection
    {
        if (empty($this->sorting) || $data->isEmpty()) {
            return $data;
        }

        $sortConfig = $this->sorting[0] ?? null;
        if (!$sortConfig) {
            return $data;
        }

        $field = $sortConfig['field'] ?? null;
        $direction = $sortConfig['direction'] ?? 'asc';
        
        if ($field) {
            return $direction === 'desc' 
                ? $data->sortByDesc($field)->values()
                : $data->sortBy($field)->values();
        }
        
        return $data;
    }

    /**
     * Generate metadata about the report
     */
    protected function generateMetadata(Collection $data): array
    {
        return [
            'record_count' => $data->count(),
            'generated_at' => now()->toISOString(),
            'module' => $this->module,
            'filters_applied' => count($this->filters),
            'columns_selected' => count($this->columns),
            'has_grouping' => !empty($this->grouping),
            'has_aggregations' => !empty($this->aggregations),
        ];
    }

    /**
     * Get column definitions for the current module
     */
    public function getColumnDefinitions(): array
    {
        $definitions = [
            'hotel' => [
                ['field' => 'booking_number', 'label' => 'Booking Number', 'type' => 'string'],
                ['field' => 'guest.name', 'label' => 'Guest Name', 'type' => 'string'],
                ['field' => 'room_type.name', 'label' => 'Room Type', 'type' => 'string'],
                ['field' => 'check_in', 'label' => 'Check-in Date', 'type' => 'date'],
                ['field' => 'check_out', 'label' => 'Check-out Date', 'type' => 'date'],
                ['field' => 'total_amount', 'label' => 'Total Amount', 'type' => 'currency'],
                ['field' => 'paid_amount', 'label' => 'Paid Amount', 'type' => 'currency'],
                ['field' => 'due_amount', 'label' => 'Due Amount', 'type' => 'currency'],
                ['field' => 'status', 'label' => 'Status', 'type' => 'string'],
                ['field' => 'payment_status', 'label' => 'Payment Status', 'type' => 'string'],
                ['field' => 'booking_type', 'label' => 'Booking Type', 'type' => 'string'],
                ['field' => 'created_at', 'label' => 'Created Date', 'type' => 'datetime'],
            ],
            'restaurant' => [
                ['field' => 'order_number', 'label' => 'Order Number', 'type' => 'string'],
                ['field' => 'guest.name', 'label' => 'Guest Name', 'type' => 'string'],
                ['field' => 'table.table_number', 'label' => 'Table Number', 'type' => 'string'],
                ['field' => 'order_type', 'label' => 'Order Type', 'type' => 'string'],
                ['field' => 'total_amount', 'label' => 'Total Amount', 'type' => 'currency'],
                ['field' => 'paid_amount', 'label' => 'Paid Amount', 'type' => 'currency'],
                ['field' => 'payment_status', 'label' => 'Payment Status', 'type' => 'string'],
                ['field' => 'status', 'label' => 'Status', 'type' => 'string'],
                ['field' => 'created_at', 'label' => 'Order Date', 'type' => 'datetime'],
            ],
            'financial' => [
                ['field' => 'trx', 'label' => 'Transaction ID', 'type' => 'string'],
                ['field' => 'trx_type', 'label' => 'Transaction Type', 'type' => 'string'],
                ['field' => 'remark', 'label' => 'Remark', 'type' => 'string'],
                ['field' => 'amount', 'label' => 'Amount', 'type' => 'currency'],
                ['field' => 'post_balance', 'label' => 'Post Balance', 'type' => 'currency'],
                ['field' => 'payment_method', 'label' => 'Payment Method', 'type' => 'string'],
                ['field' => 'created_at', 'label' => 'Transaction Date', 'type' => 'datetime'],
            ],
            'guest' => [
                ['field' => 'name', 'label' => 'Name', 'type' => 'string'],
                ['field' => 'email', 'label' => 'Email', 'type' => 'string'],
                ['field' => 'phone', 'label' => 'Phone', 'type' => 'string'],
                ['field' => 'country', 'label' => 'Country', 'type' => 'string'],
                ['field' => 'total_bookings', 'label' => 'Total Bookings', 'type' => 'number'],
                ['field' => 'total_spent', 'label' => 'Total Spent', 'type' => 'currency'],
                ['field' => 'loyalty_points', 'label' => 'Loyalty Points', 'type' => 'number'],
                ['field' => 'status', 'label' => 'Status', 'type' => 'string'],
                ['field' => 'created_at', 'label' => 'Registered Date', 'type' => 'datetime'],
            ],
        ];

        return $definitions[$this->module] ?? [];
    }

    /**
     * Get available modules
     */
    public static function getAvailableModules(): array
    {
        return [
            ['value' => 'hotel', 'label' => 'Hotel Bookings', 'description' => 'Booking and reservation data'],
            ['value' => 'restaurant', 'label' => 'Restaurant Orders', 'description' => 'Restaurant order and sales data'],
            ['value' => 'bar', 'label' => 'Bar Orders', 'description' => 'Bar order and sales data'],
            ['value' => 'banquet', 'label' => 'Banquet Bookings', 'description' => 'Banquet hall bookings'],
            ['value' => 'resort', 'label' => 'Resort Bookings', 'description' => 'Resort package bookings'],
            ['value' => 'financial', 'label' => 'Financial Transactions', 'description' => 'All financial transactions'],
            ['value' => 'guest', 'label' => 'Guest Profiles', 'description' => 'Guest information and history'],
            ['value' => 'room', 'label' => 'Room Inventory', 'description' => 'Room status and inventory'],
        ];
    }

    /**
     * Get available filter operators
     */
    public static function getFilterOperators(): array
    {
        return [
            ['value' => '=', 'label' => 'Equals'],
            ['value' => '!=', 'label' => 'Not Equals'],
            ['value' => '>', 'label' => 'Greater Than'],
            ['value' => '>=', 'label' => 'Greater Than or Equal'],
            ['value' => '<', 'label' => 'Less Than'],
            ['value' => '<=', 'label' => 'Less Than or Equal'],
            ['value' => 'like', 'label' => 'Contains'],
            ['value' => 'in', 'label' => 'In List'],
            ['value' => 'not_in', 'label' => 'Not In List'],
            ['value' => 'between', 'label' => 'Between'],
        ];
    }

    /**
     * Get available aggregation functions
     */
    public static function getAggregationFunctions(): array
    {
        return [
            ['value' => 'sum', 'label' => 'Sum', 'description' => 'Total of all values'],
            ['value' => 'avg', 'label' => 'Average', 'description' => 'Average of all values'],
            ['value' => 'min', 'label' => 'Minimum', 'description' => 'Smallest value'],
            ['value' => 'max', 'label' => 'Maximum', 'description' => 'Largest value'],
            ['value' => 'count', 'label' => 'Count', 'description' => 'Number of records'],
        ];
    }
}