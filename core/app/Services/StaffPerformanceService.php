<?php

namespace App\Services;

use App\Models\HrmAttendance;
use App\Models\HousekeepingTask;
use App\Models\Owner;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;

/**
 * Staff performance metrics, built on the app's real HRM schema.
 *
 * Staff are Owner sub-accounts (parent_id != 0), scoped to the current
 * owner tenant via getOwnerParentId() when an owner is authenticated
 * (queue/CLI context falls back to every sub-owner).
 *
 * Real data sources:
 *  - HousekeepingTask.assigned_staff_id / status (pending|in_progress|completed)
 *  - HrmAttendance.staff_id / date / clock_in / status
 * There is no staff-linked ratings table, no skill/training/certification
 * tables, and maintenance tickets carry no assignee, so those metric
 * groups honestly report zero/empty until such data exists.
 *
 * Public API is date-range based: every aggregate method takes
 * (Carbon $startDate, Carbon $endDate). This is the contract the web
 * controller, the API controller and the GenerateReport job all call.
 */
class StaffPerformanceService
{
    // -----------------------------------------------------------------
    // Staff scope
    // -----------------------------------------------------------------

    /**
     * Staff (sub-owner) query scoped to the current owner tenant.
     */
    private function staffQuery()
    {
        $query = Owner::query()->where('parent_id', '!=', 0)->where('status', 1);

        $tenantId = null;
        try {
            $tenantId = function_exists('getOwnerParentId') ? getOwnerParentId() : null;
        } catch (\Throwable $e) {
            $tenantId = null;
        }
        if ($tenantId) {
            $query->where('parent_id', $tenantId);
        }

        return $query;
    }

    /**
     * Staff ids in scope, optionally restricted to one department.
     */
    private function staffIds(?int $departmentId = null): array
    {
        $query = $this->staffQuery();
        if ($departmentId) {
            $query->where('hrm_department_id', $departmentId);
        }

        return $query->pluck('id')->all();
    }

    // -----------------------------------------------------------------
    // Public aggregate API (date-range based)
    // -----------------------------------------------------------------

    /**
     * Staff list with per-staff scores for the dashboard.
     * Returns ['staff_list' => [...], 'summary' => [...]].
     */
    public function getStaffPerformance(Carbon $startDate, Carbon $endDate, ?int $departmentId = null, ?int $staffId = null): array
    {
        $staffList = [];
        $query = $this->staffQuery();
        if ($departmentId) {
            $query->where('hrm_department_id', $departmentId);
        }
        if ($staffId) {
            $query->where('id', $staffId);
        }

        foreach ($query->orderBy('firstname')->get() as $staff) {
            $performance = $this->computeStaffPerformance($staff->id, $startDate, $endDate, false);
            $staffList[] = [
                'id' => $staff->id,
                'name' => $performance['staff_info']['name'],
                'department' => $performance['staff_info']['department'],
                'overall_score' => $performance['overall_score'],
                'tasks_completed' => $performance['task_metrics']['completed'],
                'guest_rating' => $performance['guest_interaction_metrics']['average_rating'],
                'staff_info' => $performance['staff_info'],
                'task_metrics' => $performance['task_metrics'],
            ];
        }

        $scores = array_column($staffList, 'overall_score');

        return [
            'staff_list' => $staffList,
            'summary' => [
                'total_staff' => count($staffList),
                'average_score' => count($scores) > 0 ? round(array_sum($scores) / count($scores), 2) : 0,
                'top_score' => count($scores) > 0 ? max($scores) : 0,
                'period' => $startDate->format('Y-m-d') . ' to ' . $endDate->format('Y-m-d'),
            ],
        ];
    }

    /**
     * Department performance summary. With no department id, aggregates
     * every department in scope. Shape matches what the department view
     * consumes: total_staff, performance_scores, average_scores,
     * top_performers, needs_improvement.
     */
    public function getDepartmentPerformance(Carbon $startDate, Carbon $endDate, ?int $departmentId = null): array
    {
        $staffMembers = $this->staffQuery();
        if ($departmentId) {
            $staffMembers->where('hrm_department_id', $departmentId);
        }
        $staffMembers = $staffMembers->get();

        $metrics = [
            'total_staff' => $staffMembers->count(),
            'performance_scores' => [],
            'average_scores' => [],
            'top_performers' => [],
            'needs_improvement' => [],
        ];

        foreach ($staffMembers as $staff) {
            $performance = $this->computeStaffPerformance($staff->id, $startDate, $endDate, false);
            $metrics['performance_scores'][] = [
                'staff_id' => $staff->id,
                'name' => $performance['staff_info']['name'],
                'score' => $performance['overall_score'],
                'role' => $performance['staff_info']['role'],
            ];
        }

        if (!empty($metrics['performance_scores'])) {
            $scores = array_column($metrics['performance_scores'], 'score');
            $metrics['average_scores'] = [
                'overall' => round(array_sum($scores) / count($scores), 2),
                'min' => min($scores),
                'max' => max($scores),
                'median' => $this->calculateMedian($scores),
            ];

            usort($metrics['performance_scores'], function ($a, $b) {
                return $b['score'] <=> $a['score'];
            });

            $metrics['top_performers'] = array_slice($metrics['performance_scores'], 0, 3);
            $metrics['needs_improvement'] = array_slice($metrics['performance_scores'], -3, 3);
        }

        return $metrics;
    }

    /**
     * Full per-staff performance report.
     */
    public function getPerformanceReport(int $staffId, Carbon $startDate, Carbon $endDate): array
    {
        $performance = $this->computeStaffPerformance($staffId, $startDate, $endDate, true);
        if (isset($performance['error'])) {
            return $performance;
        }

        $performance['recommendations'] = $this->generateRecommendations($performance);
        $performance['strengths'] = $this->identifyStrengths($performance);
        $performance['improvement_areas'] = $this->identifyImprovementAreas($performance);
        $performance['action_plan'] = $this->generateActionPlan($performance);

        return $performance;
    }

    /**
     * Improvement recommendations. Accepts a per-staff performance array
     * (the controller path) or a date range (the report-job path, which
     * derives them from all-staff averages for the range).
     */
    public function generateRecommendations(array|Carbon $performanceOrStart, ?Carbon $end = null): array
    {
        if ($performanceOrStart instanceof Carbon) {
            $startDate = $performanceOrStart;
            $endDate = $end ?? Carbon::now();
            $aggregate = $this->getStaffPerformance($startDate, $endDate);
            $list = $aggregate['staff_list'];
            if (empty($list)) {
                return [];
            }
            $count = count($list);
            // Only keys with real data are passed: metric groups with no
            // source data are omitted, so no recommendation fires for them.
            $performance = [
                'task_metrics' => [
                    'efficiency_score' => array_sum(array_column(array_column($list, 'task_metrics'), 'efficiency_score')) / $count,
                ],
            ];
            if (HrmAttendance::query()->whereBetween('date', [$startDate->toDateString(), $endDate->toDateString()])->exists()) {
                $performance['attendance_metrics'] = ['attendance_rate' => $this->averageAttendanceRate($startDate, $endDate)];
            }

            return $this->recommendationsFor($performance);
        }

        return $this->recommendationsFor($performanceOrStart);
    }

    /**
     * Per-department comparison for the range.
     */
    public function getDepartmentComparison(Carbon $startDate, Carbon $endDate): array
    {
        $comparison = [];
        $departmentIds = $this->staffQuery()
            ->whereNotNull('hrm_department_id')
            ->distinct()
            ->pluck('hrm_department_id')
            ->all();

        foreach ($departmentIds as $departmentId) {
            $department = $this->getDepartmentPerformance($startDate, $endDate, (int) $departmentId);
            if ($department['total_staff'] === 0) {
                continue;
            }
            $staff = $this->staffQuery()->where('hrm_department_id', $departmentId)->first();
            $comparison[] = [
                'department_id' => (int) $departmentId,
                'department_name' => $staff?->hrmDepartment?->department_name ?? 'Department ' . $departmentId,
                'average_score' => $department['average_scores']['overall'] ?? 0,
                'total_staff' => $department['total_staff'],
                'top_performer' => $department['top_performers'][0] ?? null,
            ];
        }

        usort($comparison, function ($a, $b) {
            return $b['average_score'] <=> $a['average_score'];
        });

        return $comparison;
    }

    /**
     * Weekly trend points for the dashboard (real aggregates, no samples):
     * date, overall_score, task_efficiency, guest_satisfaction,
     * attendance_rate.
     */
    public function getPerformanceTrends(Carbon $startDate, Carbon $endDate, ?int $departmentId = null): array
    {
        $points = [];
        foreach ($this->weekBuckets($startDate, $endDate) as $bucket) {
            $points[] = $this->weeklyAggregate($bucket['start'], $bucket['end'], $departmentId);
        }

        return $points;
    }

    /**
     * Weekly trend points for one staff member: date, overall_score,
     * tasks_completed, avg_task_time, guest_rating.
     */
    public function getStaffTrends(int $staffId, Carbon $startDate, Carbon $endDate): array
    {
        $points = [];
        foreach ($this->weekBuckets($startDate, $endDate) as $bucket) {
            $period = $this->calculatePeriodPerformance($staffId, $bucket['start'], $bucket['end']);
            $points[] = [
                'date' => $bucket['start']->format('Y-m-d'),
                'overall_score' => $period['overall_score'],
                'tasks_completed' => $period['tasks_completed'],
                'avg_task_time' => 0,
                'guest_rating' => $period['avg_rating'],
            ];
        }

        return $points;
    }

    /**
     * Weekly points for one chart metric: period, value, date.
     */
    public function getMetricTrendData(string $metric, Carbon $startDate, Carbon $endDate, ?int $departmentId = null): array
    {
        $points = [];
        $week = 1;
        foreach ($this->weekBuckets($startDate, $endDate) as $bucket) {
            $aggregate = $this->weeklyAggregate($bucket['start'], $bucket['end'], $departmentId);
            $value = match ($metric) {
                'overall_score' => $aggregate['overall_score'],
                'task_efficiency' => $aggregate['task_efficiency'],
                'guest_satisfaction' => $aggregate['guest_satisfaction'],
                'attendance_rate' => $aggregate['attendance_rate'],
                'skill_rating' => 0,
                default => $aggregate['overall_score'],
            };
            $points[] = [
                'period' => 'Week ' . $week . ' (' . $bucket['start']->format('M d') . ' - ' . $bucket['end']->format('M d') . ')',
                'value' => round($value, 2),
                'date' => $bucket['start']->format('Y-m-d'),
            ];
            $week++;
        }

        return $points;
    }

    /**
     * Top 3 performers for the range.
     */
    public function getTopPerformers(Carbon $startDate, Carbon $endDate, ?int $departmentId = null): array
    {
        $aggregate = $this->getStaffPerformance($startDate, $endDate, $departmentId);
        $list = $aggregate['staff_list'];
        usort($list, function ($a, $b) {
            return $b['overall_score'] <=> $a['overall_score'];
        });

        return array_slice($list, 0, 3);
    }

    // -----------------------------------------------------------------
    // Report generation (download endpoints + report job)
    // -----------------------------------------------------------------

    public function generateSummaryReport(Carbon $startDate, Carbon $endDate): array
    {
        $aggregate = $this->getStaffPerformance($startDate, $endDate);
        $departments = $this->getDepartmentComparison($startDate, $endDate);

        return [
            'report_type' => 'summary',
            'period' => $startDate->format('Y-m-d') . ' to ' . $endDate->format('Y-m-d'),
            'total_staff' => $aggregate['summary']['total_staff'],
            'average_score' => $aggregate['summary']['average_score'],
            'top_score' => $aggregate['summary']['top_score'],
            'staff_scores' => array_map(function ($row) {
                return ['id' => $row['id'], 'name' => $row['name'], 'department' => $row['department'], 'score' => $row['overall_score']];
            }, $aggregate['staff_list']),
            'departments' => $departments,
            'generated_at' => now()->toISOString(),
        ];
    }

    public function generateDetailedReport(Carbon $startDate, Carbon $endDate, ?int $departmentId = null): array
    {
        $aggregate = $this->getStaffPerformance($startDate, $endDate, $departmentId);
        $reports = [];
        foreach ($aggregate['staff_list'] as $row) {
            $reports[] = $this->getPerformanceReport((int) $row['id'], $startDate, $endDate);
        }

        return [
            'report_type' => 'detailed',
            'period' => $startDate->format('Y-m-d') . ' to ' . $endDate->format('Y-m-d'),
            'department_id' => $departmentId,
            'summary' => $aggregate['summary'],
            'staff_reports' => $reports,
            'generated_at' => now()->toISOString(),
        ];
    }

    public function generateDepartmentReport(Carbon $startDate, Carbon $endDate): array
    {
        return [
            'report_type' => 'department',
            'period' => $startDate->format('Y-m-d') . ' to ' . $endDate->format('Y-m-d'),
            'departments' => $this->getDepartmentComparison($startDate, $endDate),
            'generated_at' => now()->toISOString(),
        ];
    }

    /**
     * Builds the detailed report and writes it as a real JSON file on the
     * public disk, returning its URL and file name. (PDF rendering is a
     * future step; the controllers already return JSON today.)
     */
    public function generateDownloadableReport(Carbon $startDate, Carbon $endDate, ?int $departmentId = null, string $format = 'pdf'): array
    {
        $report = $this->generateDetailedReport($startDate, $endDate, $departmentId);
        $fileName = 'staff-performance-' . $startDate->format('Y-m-d') . '-to-' . $endDate->format('Y-m-d') . '-' . now()->format('His') . '.json';
        $path = 'staff-performance-reports/' . $fileName;

        Storage::disk('public')->put($path, json_encode($report, JSON_PRETTY_PRINT));

        return [
            'url' => asset('storage/' . $path),
            'file_name' => $fileName,
        ];
    }

    // -----------------------------------------------------------------
    // Per-staff engine (real schema)
    // -----------------------------------------------------------------

    /**
     * Comprehensive per-staff metrics. $detailed=false skips the
     * department comparison and the trend series (aggregate paths).
     */
    private function computeStaffPerformance(int $staffId, Carbon $startDate, Carbon $endDate, bool $detailed = true): array
    {
        $staff = Owner::find($staffId);
        if (!$staff || $staff->parent_id == 0) {
            return ['error' => 'Staff not found'];
        }

        $performance = [
            'staff_info' => $this->getStaffInfo($staff),
            'task_metrics' => $this->getTaskMetrics($staffId, $startDate, $endDate),
            'maintenance_metrics' => $this->getMaintenanceMetrics($staffId, $startDate, $endDate),
            'guest_interaction_metrics' => $this->getGuestInteractionMetrics($staffId, $startDate, $endDate),
            'attendance_metrics' => $this->getAttendanceMetrics($staffId, $startDate, $endDate),
            'skill_metrics' => $this->getSkillMetrics($staffId),
            'overall_score' => 0,
        ];

        $performance['overall_score'] = $this->calculateOverallScore($performance);

        if ($detailed) {
            $performance['performance_trend'] = $this->buildStaffTrend($staffId, $startDate, $endDate);
            $performance['comparison'] = $this->getDepartmentComparisonForStaff($staffId, $startDate, $endDate);
        } else {
            $performance['performance_trend'] = [];
            $performance['comparison'] = [];
        }

        return $performance;
    }

    /**
     * Staff information from the Owner record.
     */
    private function getStaffInfo(Owner $staff): array
    {
        return [
            'id' => $staff->id,
            'name' => $staff->fullname ?? trim(($staff->firstname ?? '') . ' ' . ($staff->lastname ?? '')),
            'email' => $staff->email,
            'phone' => $staff->mobile,
            'role' => $staff->role->name ?? 'N/A',
            'department' => $staff->hrmDepartment->department_name ?? 'N/A',
            'position' => $staff->hrmPosition->position_name ?? 'N/A',
            'hire_date' => $staff->created_at ? $staff->created_at->format('Y-m-d') : null,
            'employment_duration' => $staff->created_at ? $staff->created_at->diffForHumans() : null,
            'status' => $staff->status,
        ];
    }

    /**
     * Task metrics from housekeeping_tasks (assigned_staff_id).
     * The table has no due_date / completed_at / quality columns, so
     * overdue, completion times and quality scores report 0.
     */
    private function getTaskMetrics(int $staffId, Carbon $startDate, Carbon $endDate): array
    {
        $tasks = HousekeepingTask::where('assigned_staff_id', $staffId)
            ->whereBetween('created_at', [$startDate, $endDate])
            ->get();

        $totalTasks = $tasks->count();
        $completedTasks = $tasks->where('status', 'completed')->count();
        $inProgressTasks = $tasks->where('status', 'in_progress')->count();
        $pendingTasks = $tasks->where('status', 'pending')->count();
        $completionRate = $totalTasks > 0 ? ($completedTasks / $totalTasks) * 100 : 0;

        return [
            'total_tasks' => $totalTasks,
            'completed' => $completedTasks,
            'in_progress' => $inProgressTasks,
            'pending' => $pendingTasks,
            'overdue' => 0,
            'completion_rate' => round($completionRate, 2),
            'avg_completion_time' => 0,
            'min_completion_time' => 0,
            'max_completion_time' => 0,
            'avg_quality_score' => 0,
            'quality_pass_rate' => 0,
            'efficiency_score' => round($this->calculateEfficiencyScore($completedTasks, $totalTasks, 0), 2),
        ];
    }

    /**
     * Maintenance tickets carry no assignee column, so per-staff
     * maintenance metrics are always zero. Kept for shape parity.
     */
    private function getMaintenanceMetrics(int $staffId, Carbon $startDate, Carbon $endDate): array
    {
        return [
            'total_tickets' => 0,
            'resolved' => 0,
            'in_progress' => 0,
            'open' => 0,
            'resolution_rate' => 0,
            'avg_resolution_time' => 0,
            'priority_distribution' => ['high' => 0, 'medium' => 0, 'low' => 0],
            'maintenance_score' => 0,
        ];
    }

    /**
     * No staff-linked ratings/interactions table exists in this database
     * (reviews are hotel-level and empty), so guest metrics are zero.
     * Kept for shape parity.
     */
    private function getGuestInteractionMetrics(int $staffId, Carbon $startDate, Carbon $endDate): array
    {
        return [
            'total_ratings' => 0,
            'average_rating' => 0,
            'rating_distribution' => [5 => 0, 4 => 0, 3 => 0, 2 => 0, 1 => 0],
            'total_interactions' => 0,
            'positive_interactions' => 0,
            'neutral_interactions' => 0,
            'negative_interactions' => 0,
            'resolved_complaints' => 0,
            'satisfaction_score' => 0,
            'complaint_resolution_rate' => 0,
            'guest_feedback' => [],
            'interaction_score' => 0,
        ];
    }

    /**
     * Attendance from hrm_attendances (staff_id, date, clock_in/out,
     * status). No overtime column exists, so overtime reports 0.
     */
    private function getAttendanceMetrics(int $staffId, Carbon $startDate, Carbon $endDate): array
    {
        $records = HrmAttendance::where('staff_id', $staffId)
            ->whereBetween('date', [$startDate->toDateString(), $endDate->toDateString()])
            ->get();

        $totalDays = $startDate->diffInDays($endDate) + 1;
        $presentDays = $records->where('status', 'present')->count();
        $absentDays = $records->where('status', 'absent')->count();
        $lateDays = $records->where('status', 'late')->count();
        $leaveDays = $records->where('status', 'leave')->count();

        $onTimeRecords = $records->filter(function ($record) {
            return $record->clock_in && Carbon::parse($record->clock_in)->format('H:i:s') <= '09:15:00';
        })->count();

        $attendanceRate = $totalDays > 0 ? ($presentDays / $totalDays) * 100 : 0;

        return [
            'total_days' => $totalDays,
            'present_days' => $presentDays,
            'absent_days' => $absentDays,
            'late_days' => $lateDays,
            'leave_days' => $leaveDays,
            'attendance_rate' => round($attendanceRate, 2),
            'rate' => round($attendanceRate, 2),
            'punctuality_rate' => $presentDays > 0 ? round(($onTimeRecords / $presentDays) * 100, 2) : 0,
            'total_overtime_hours' => 0,
            'average_overtime_per_day' => 0,
            'attendance_score' => round($this->calculateAttendanceScore($presentDays, $totalDays, $lateDays, $presentDays), 2),
        ];
    }

    /**
     * No skill/training/certification tables exist, so skill metrics are
     * empty. Kept for shape parity.
     */
    private function getSkillMetrics(int $staffId): array
    {
        return [
            'skills' => [],
            'total_skills' => 0,
            'average_skill_level' => 0,
            'training_completion_rate' => 0,
            'active_certifications' => 0,
            'expired_certifications' => 0,
            'skill_score' => 0,
        ];
    }

    /**
     * Weekly trend series for one staff member over the range.
     */
    private function buildStaffTrend(int $staffId, Carbon $startDate, Carbon $endDate): array
    {
        $trend = [];
        foreach ($this->weekBuckets($startDate, $endDate) as $bucket) {
            $period = $this->calculatePeriodPerformance($staffId, $bucket['start'], $bucket['end']);
            $trend[] = [
                'period' => $bucket['start']->format('M d') . ' - ' . $bucket['end']->format('M d'),
                'score' => $period['overall_score'],
                'tasks_completed' => $period['tasks_completed'],
                'avg_rating' => $period['avg_rating'],
                'attendance_rate' => $period['attendance_rate'],
            ];
        }

        return $trend;
    }

    /**
     * This staff member's position among department peers.
     */
    private function getDepartmentComparisonForStaff(int $staffId, Carbon $startDate, Carbon $endDate): array
    {
        $staff = Owner::find($staffId);
        if (!$staff || !$staff->hrm_department_id) {
            return [];
        }

        $peers = Owner::query()
            ->where('parent_id', '!=', 0)
            ->where('hrm_department_id', $staff->hrm_department_id)
            ->where('id', '!=', $staffId)
            ->get();

        $metrics = [];
        foreach ($peers as $peer) {
            $period = $this->calculatePeriodPerformance($peer->id, $startDate, $endDate);
            $metrics[] = [
                'staff_id' => $peer->id,
                'name' => $peer->fullname ?? trim(($peer->firstname ?? '') . ' ' . ($peer->lastname ?? '')),
                'score' => $period['overall_score'],
                'tasks_completed' => $period['tasks_completed'],
                'avg_rating' => $period['avg_rating'],
            ];
        }

        usort($metrics, function ($a, $b) {
            return $b['score'] <=> $a['score'];
        });

        $own = $this->calculatePeriodPerformance($staffId, $startDate, $endDate);
        $position = count($metrics) + 1;
        foreach ($metrics as $index => $metric) {
            if ($metric['score'] <= $own['overall_score']) {
                $position = $index + 1;
                break;
            }
        }

        return [
            'department_size' => count($metrics) + 1,
            'staff_position' => $position,
            'department_average' => count($metrics) > 0
                ? round(array_sum(array_column($metrics, 'score')) / count($metrics), 2)
                : 0,
            'top_performers' => array_slice($metrics, 0, 3),
            'comparison_data' => $metrics,
        ];
    }

    /**
     * 7-day buckets covering [start, end]; the last bucket is capped.
     */
    private function weekBuckets(Carbon $startDate, Carbon $endDate): array
    {
        $buckets = [];
        $cursor = $startDate->copy()->startOfDay();
        $end = $endDate->copy()->endOfDay();

        while ($cursor <= $end) {
            $bucketEnd = $cursor->copy()->addDays(6)->endOfDay();
            if ($bucketEnd > $end) {
                $bucketEnd = $end->copy();
            }
            $buckets[] = ['start' => $cursor->copy(), 'end' => $bucketEnd];
            $cursor = $bucketEnd->copy()->addDay()->startOfDay();
        }

        return $buckets;
    }

    /**
     * One weekly aggregate across staff in scope: overall_score,
     * task_efficiency, guest_satisfaction, attendance_rate. Overall uses
     * the same blend as calculatePeriodPerformance (task 0.4, rating 0.4,
     * attendance 0.2); guest ratings do not exist, so that term is 0.
     */
    private function weeklyAggregate(Carbon $startDate, Carbon $endDate, ?int $departmentId = null): array
    {
        $staffIds = $this->staffIds($departmentId);

        $tasks = HousekeepingTask::query()
            ->whereIn('assigned_staff_id', $staffIds)
            ->whereBetween('created_at', [$startDate, $endDate])
            ->selectRaw('COUNT(*) as total, SUM(CASE WHEN status = "completed" THEN 1 ELSE 0 END) as completed')
            ->first();

        $totalTasks = (int) ($tasks->total ?? 0);
        $completedTasks = (int) ($tasks->completed ?? 0);
        $completionRate = $totalTasks > 0 ? ($completedTasks / $totalTasks) * 100 : 0;

        $days = $startDate->diffInDays($endDate) + 1;
        $present = HrmAttendance::query()
            ->whereIn('staff_id', $staffIds)
            ->where('status', 'present')
            ->whereBetween('date', [$startDate->toDateString(), $endDate->toDateString()])
            ->count();
        $possibleDays = count($staffIds) * $days;
        $attendanceRate = $possibleDays > 0 ? ($present / $possibleDays) * 100 : 0;

        return [
            'date' => $startDate->format('Y-m-d'),
            'overall_score' => round($completionRate * 0.4 + $attendanceRate * 0.2, 2),
            'task_efficiency' => round($completionRate, 2),
            'guest_satisfaction' => 0,
            'attendance_rate' => round($attendanceRate, 2),
        ];
    }

    /**
     * Average attendance rate across staff in scope (for range-based
     * recommendations).
     */
    private function averageAttendanceRate(Carbon $startDate, Carbon $endDate): float
    {
        $staffIds = $this->staffIds();
        if (empty($staffIds)) {
            return 0;
        }
        $days = $startDate->diffInDays($endDate) + 1;
        $present = HrmAttendance::query()
            ->whereIn('staff_id', $staffIds)
            ->where('status', 'present')
            ->whereBetween('date', [$startDate->toDateString(), $endDate->toDateString()])
            ->count();
        $possible = count($staffIds) * $days;

        return $possible > 0 ? round(($present / $possible) * 100, 2) : 0;
    }

    /**
     * Threshold recommendations for one performance array.
     */
    private function recommendationsFor(array $performance): array
    {
        $recommendations = [];

        if (($performance['task_metrics']['efficiency_score'] ?? 100) < 70) {
            $recommendations[] = [
                'area' => 'Task Efficiency',
                'recommendation' => 'Focus on improving task completion time. Consider time management training.',
                'priority' => 'medium',
            ];
        }

        if (($performance['guest_interaction_metrics']['satisfaction_score'] ?? 100) < 80) {
            $recommendations[] = [
                'area' => 'Guest Interaction',
                'recommendation' => 'Improve guest communication skills. Consider customer service training.',
                'priority' => 'high',
            ];
        }

        if (($performance['attendance_metrics']['attendance_rate'] ?? 100) < 90) {
            $recommendations[] = [
                'area' => 'Attendance',
                'recommendation' => 'Improve attendance consistency. Discuss any scheduling issues.',
                'priority' => 'high',
            ];
        }

        if (($performance['skill_metrics']['average_skill_level'] ?? 5) < 3) {
            $recommendations[] = [
                'area' => 'Skill Development',
                'recommendation' => 'Participate in skill development workshops and training programs.',
                'priority' => 'medium',
            ];
        }

        return $recommendations;
    }

    /**
     * Calculate overall performance score (same weights as before).
     */
    private function calculateOverallScore(array $performance): float
    {
        $weights = [
            'task_metrics.efficiency_score' => 0.30,
            'maintenance_metrics.maintenance_score' => 0.20,
            'guest_interaction_metrics.interaction_score' => 0.25,
            'attendance_metrics.attendance_score' => 0.15,
            'skill_metrics.skill_score' => 0.10,
        ];

        $totalScore = 0;
        foreach ($weights as $metric => $weight) {
            $value = data_get($performance, $metric, 0);
            $totalScore += $value * $weight;
        }

        return round($totalScore, 2);
    }

    /**
     * Efficiency is the completion rate. The table carries no completion
     * times, so a time adjustment cannot be computed; when timing data
     * exists it is blended in as before.
     */
    private function calculateEfficiencyScore(int $completed, int $total, float $avgTime): float
    {
        if ($total === 0) {
            return 0;
        }

        $completionRate = ($completed / $total) * 100;

        if ($avgTime <= 0) {
            return round($completionRate, 2);
        }

        $timeScore = max(0, 100 - ($avgTime / 10));

        return round(($completionRate * 0.6) + ($timeScore * 0.4), 2);
    }

    /**
     * Maintenance score (no assignee data exists, so always 0 in practice).
     */
    private function calculateMaintenanceScore(int $resolved, int $total, float $avgTime): float
    {
        if ($total === 0) {
            return 0;
        }

        $resolutionRate = ($resolved / $total) * 100;
        $timeScore = $avgTime > 0 ? max(0, 100 - ($avgTime / 2)) : 100;

        return round(($resolutionRate * 0.7) + ($timeScore * 0.3), 2);
    }

    /**
     * Interaction score.
     */
    private function calculateInteractionScore(float $avgRating, int $positiveInteractions, int $totalInteractions): float
    {
        $ratingScore = $avgRating * 20;

        $interactionScore = $totalInteractions > 0
            ? ($positiveInteractions / $totalInteractions) * 100
            : 0;

        return round(($ratingScore * 0.6) + ($interactionScore * 0.4), 2);
    }

    /**
     * Attendance score.
     */
    private function calculateAttendanceScore(int $present, int $total, int $late, int $presentDays): float
    {
        $attendanceRate = $total > 0 ? ($present / $total) * 100 : 0;

        $punctualityRate = $presentDays > 0
            ? (($presentDays - $late) / $presentDays) * 100
            : 100;

        return round(($attendanceRate * 0.7) + ($punctualityRate * 0.3), 2);
    }

    /**
     * Skill score.
     */
    private function calculateSkillScore($staffSkills, int $completedTrainings, int $totalTrainings, int $activeCerts): float
    {
        $avgSkillLevel = $staffSkills->isNotEmpty() ? $staffSkills->avg('level') : 0;
        $skillScore = $avgSkillLevel * 20;

        $trainingScore = $totalTrainings > 0
            ? ($completedTrainings / $totalTrainings) * 100
            : 0;

        $certScore = min(100, $activeCerts * 20);

        return round(($skillScore * 0.5) + ($trainingScore * 0.3) + ($certScore * 0.2), 2);
    }

    /**
     * Simplified per-period performance for trends.
     */
    private function calculatePeriodPerformance(int $staffId, Carbon $startDate, Carbon $endDate): array
    {
        $tasks = HousekeepingTask::where('assigned_staff_id', $staffId)
            ->whereBetween('created_at', [$startDate, $endDate])
            ->get();

        $completedTasks = $tasks->where('status', 'completed')->count();
        $totalTasks = $tasks->count();

        $attendance = HrmAttendance::where('staff_id', $staffId)
            ->whereBetween('date', [$startDate->toDateString(), $endDate->toDateString()])
            ->get();
        $presentDays = $attendance->where('status', 'present')->count();
        $totalDays = $startDate->diffInDays($endDate) + 1;
        $attendanceRate = $totalDays > 0 ? ($presentDays / $totalDays) * 100 : 0;

        // No staff-linked ratings exist, so the rating term is 0.
        $avgRating = 0;

        $taskScore = $totalTasks > 0 ? ($completedTasks / $totalTasks) * 100 : 0;
        $ratingScore = $avgRating * 20;
        $attendanceScore = $attendanceRate;

        $overallScore = ($taskScore * 0.4) + ($ratingScore * 0.4) + ($attendanceScore * 0.2);

        return [
            'overall_score' => round($overallScore, 2),
            'tasks_completed' => $completedTasks,
            'total_tasks' => $totalTasks,
            'avg_rating' => round($avgRating, 2),
            'attendance_rate' => round($attendanceRate, 2),
        ];
    }

    /**
     * Identify strengths.
     */
    private function identifyStrengths(array $performance): array
    {
        $strengths = [];

        if (($performance['task_metrics']['completion_rate'] ?? 0) > 90) {
            $strengths[] = 'High task completion rate';
        }

        if (($performance['guest_interaction_metrics']['average_rating'] ?? 0) > 4) {
            $strengths[] = 'Excellent guest ratings';
        }

        if (($performance['attendance_metrics']['attendance_rate'] ?? 0) > 95) {
            $strengths[] = 'Strong attendance record';
        }

        if (($performance['skill_metrics']['training_completion_rate'] ?? 0) > 80) {
            $strengths[] = 'Commitment to training and development';
        }

        return $strengths;
    }

    /**
     * Identify improvement areas.
     */
    private function identifyImprovementAreas(array $performance): array
    {
        $areas = [];

        if (($performance['task_metrics']['avg_completion_time'] ?? 0) > 60) {
            $areas[] = 'Task completion time needs improvement';
        }

        if (($performance['guest_interaction_metrics']['negative_interactions'] ?? 0) > 5) {
            $areas[] = 'Reduce negative guest interactions';
        }

        if (($performance['attendance_metrics']['late_days'] ?? 0) > 3) {
            $areas[] = 'Improve punctuality';
        }

        if (($performance['skill_metrics']['expired_certifications'] ?? 0) > 0) {
            $areas[] = 'Renew expired certifications';
        }

        return $areas;
    }

    /**
     * Generate action plan.
     */
    private function generateActionPlan(array $performance): array
    {
        $actionPlan = [];

        $improvementAreas = $this->identifyImprovementAreas($performance);

        foreach ($improvementAreas as $area) {
            $actionPlan[] = [
                'action' => $this->getActionForArea($area),
                'timeline' => '30 days',
                'responsible' => 'Staff & Supervisor',
                'status' => 'pending',
            ];
        }

        if (($performance['skill_metrics']['average_skill_level'] ?? 5) < 4) {
            $actionPlan[] = [
                'action' => 'Complete advanced skill training',
                'timeline' => '60 days',
                'responsible' => 'Training Department',
                'status' => 'pending',
            ];
        }

        return $actionPlan;
    }

    /**
     * Get specific action for improvement area.
     */
    private function getActionForArea(string $area): string
    {
        $actions = [
            'Task completion time needs improvement' => 'Implement time tracking and efficiency techniques',
            'Reduce negative guest interactions' => 'Attend customer service workshop and practice conflict resolution',
            'Improve punctuality' => 'Set earlier arrival time and use reminder system',
            'Renew expired certifications' => 'Schedule certification renewal exams and complete required training',
        ];

        return $actions[$area] ?? 'Develop improvement plan with supervisor';
    }

    /**
     * Calculate median of array.
     */
    private function calculateMedian(array $numbers): float
    {
        sort($numbers);
        $count = count($numbers);
        $middle = floor($count / 2);

        if ($count % 2 == 0) {
            return ($numbers[$middle - 1] + $numbers[$middle]) / 2;
        }

        return $numbers[$middle];
    }
}
