<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class CustomSavedReport extends Model
{
    use HasFactory;

    protected $fillable = [
        'owner_id',
        'hotel_id',
        'template_id',
        'name',
        'description',
        'module',
        'filters',
        'data',
        'metadata',
        'format',
        'file_path',
        'record_count',
        'generated_at',
    ];

    protected $casts = [
        'filters' => 'array',
        'data' => 'array',
        'metadata' => 'array',
        'generated_at' => 'datetime',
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
     * Relationship with template
     */
    public function template(): BelongsTo
    {
        return $this->belongsTo(CustomReportTemplate::class, 'template_id');
    }

    /**
     * Scope for reports by module
     */
    public function scopeByModule($query, $module)
    {
        return $query->where('module', $module);
    }

    /**
     * Scope for recent reports
     */
    public function scopeRecent($query, $days = 30)
    {
        return $query->where('generated_at', '>=', now()->subDays($days));
    }

    /**
     * Scope for reports with exported files
     */
    public function scopeWithFiles($query)
    {
        return $query->whereNotNull('file_path');
    }

    /**
     * Get the file URL if exists
     */
    public function getFileUrlAttribute(): ?string
    {
        if (!$this->file_path || !Storage::exists($this->file_path)) {
            return null;
        }

        return Storage::url($this->file_path);
    }

    /**
     * Get the file size if exists
     */
    public function getFileSizeAttribute(): ?string
    {
        if (!$this->file_path || !Storage::exists($this->file_path)) {
            return null;
        }

        $bytes = Storage::size($this->file_path);
        
        if ($bytes >= 1073741824) {
            return number_format($bytes / 1073741824, 2) . ' GB';
        } elseif ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 2) . ' MB';
        } elseif ($bytes >= 1024) {
            return number_format($bytes / 1024, 2) . ' KB';
        } else {
            return $bytes . ' bytes';
        }
    }

    /**
     * Check if report has exported file
     */
    public function hasFile(): bool
    {
        return !empty($this->file_path) && Storage::exists($this->file_path);
    }

    /**
     * Delete associated file
     */
    public function deleteFile(): bool
    {
        if ($this->hasFile()) {
            Storage::delete($this->file_path);
            $this->file_path = null;
            return $this->save();
        }
        
        return false;
    }

    /**
     * Get report data as CSV string
     */
    public function getAsCsv(): string
    {
        $data = $this->data;
        if (empty($data)) {
            return '';
        }

        $output = fopen('php://temp', 'r+');
        
        // Write headers
        if (!empty($data[0])) {
            fputcsv($output, array_keys((array) $data[0]));
        }
        
        // Write data
        foreach ($data as $row) {
            fputcsv($output, (array) $row);
        }
        
        rewind($output);
        $csv = stream_get_contents($output);
        fclose($output);
        
        return $csv;
    }

    /**
     * Get formatted date range from filters
     */
    public function getDateRangeAttribute(): ?string
    {
        $filters = $this->filters ?? [];
        
        foreach ($filters as $filter) {
            if (($filter['field'] ?? null) === 'date_range' && isset($filter['value'])) {
                $start = $filter['value']['start'] ?? null;
                $end = $filter['value']['end'] ?? null;
                
                if ($start && $end) {
                    return date('M d, Y', strtotime($start)) . ' - ' . date('M d, Y', strtotime($end));
                }
            }
        }
        
        return null;
    }

    /**
     * Get applied filters as readable text
     */
    public function getAppliedFiltersTextAttribute(): string
    {
        $filters = $this->filters ?? [];
        $texts = [];
        
        foreach ($filters as $filter) {
            $field = $filter['field'] ?? '';
            $operator = $filter['operator'] ?? '';
            $value = $filter['value'] ?? '';
            
            if ($field === 'date_range' && is_array($value)) {
                $start = $value['start'] ?? '';
                $end = $value['end'] ?? '';
                if ($start && $end) {
                    $texts[] = "Date: {$start} to {$end}";
                }
            } elseif (is_array($value)) {
                $texts[] = ucfirst($field) . ': ' . implode(', ', $value);
            } elseif (!empty($value)) {
                $texts[] = ucfirst($field) . ': ' . $value;
            }
        }
        
        return implode(' | ', $texts);
    }

    /**
     * Clean up old reports
     */
    public static function cleanupOldReports($days = 90): int
    {
        $oldDate = now()->subDays($days);
        $reports = self::where('generated_at', '<', $oldDate)->get();
        
        $deletedCount = 0;
        foreach ($reports as $report) {
            $report->deleteFile();
            $report->delete();
            $deletedCount++;
        }
        
        return $deletedCount;
    }
}