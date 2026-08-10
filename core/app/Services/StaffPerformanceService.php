<?php

namespace App\Services;

use App\Models\Staff;
use App\Models\HousekeepingTask;
use App\Models\MaintenanceTicket;
use App\Models\Booking;
use App\Models\Review;
use App\Models\StaffRating;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class StaffPerformanceService
{
    /**
     * Get comprehensive staff performance metrics
     */
    public function getStaffPerformance(int $staffId, string $period = 'month'): array
    {
        $staff = Staff::find($staffId);
        if (!$staff) {
            return ['error' => 'Staff not found'];
        }

        $dateRange = $this->getDateRange($period);
        $startDate = $dateRange['start'];
        $endDate = $dateRange['end'];

        $performance = [
            'staff_info' => $this->getStaffInfo($staff),
            'task_metrics' => $this->getTaskMetrics($staffId, $startDate, $endDate),
            'maintenance_metrics' => $this->getMaintenanceMetrics($staffId, $startDate, $endDate),
            'guest_interaction_metrics' => $this->getGuestInteractionMetrics($staffId, $startDate, $endDate),
            'attendance_metrics' => $this->getAttendanceMetrics($staffId, $startDate, $endDate),
            'skill_metrics' => $this->getSkillMetrics($staffId),
            'overall_score' => 0,
            'performance_trend' => $this->getPerformanceTrend($staffId, $period),
            'comparison' => $this->getDepartmentComparison($staffId, $startDate, $endDate),
        ];

        // Calculate overall performance score
        $performance['overall_score'] = $this->calculateOverallScore($performance);

        return $performance;
    }

    /**
     * Get staff information
     */
    private function getStaffInfo(Staff $staff): array
    {
        return [
            'id' => $staff->id,
            'name' => $staff->name,
            'email' => $staff->email,
            'phone' => $staff->phone,
            'role' => $staff->role->name ?? 'N/A',
            'department' => $staff->department->name ?? 'N/A',
            'position' => $staff->position->name ?? 'N/A',
            'hire_date' => $staff->created_at->format('Y-m-d'),
            'employment_duration' => $staff->created_at->diffForHumans(),
            'status' => $staff->status,
        ];
    }

    /**
     * Get task performance metrics
     */
    private function getTaskMetrics(int $staffId, Carbon $startDate, Carbon $endDate): array
    {
        $tasks = HousekeepingTask::where('assigned_to', $staffId)
            ->whereBetween('created_at', [$startDate, $endDate])
            ->get();

        $totalTasks = $tasks->count();
        $completedTasks = $tasks->where('status', 'completed')->count();
        $inProgressTasks = $tasks->where('status', 'in_progress')->count();
        $pendingTasks = $tasks->where('status', 'pending')->count();
        $overdueTasks = $tasks->where('status', '!=', 'completed')
            ->where('due_date', '<', now())
            ->count();

        // Calculate completion times
        $completedTaskTimes = $tasks->where('status', 'completed')
            ->whereNotNull('completed_at')
            ->whereNotNull('created_at')
            ->map(function ($task) {
                return $task->created_at->diffInMinutes($task->completed_at);
            });

        $avgCompletionTime = $completedTaskTimes->isNotEmpty() ? $completedTaskTimes->avg() : 0;
        $minCompletionTime = $completedTaskTimes->isNotEmpty() ? $completedTaskTimes->min() : 0;
        $maxCompletionTime = $completedTaskTimes->isNotEmpty() ? $completedTaskTimes->max() : 0;

        // Quality metrics
        $qualityChecks = $tasks->where('status', 'completed')
            ->whereNotNull('quality_check_score');

        $avgQualityScore = $qualityChecks->isNotEmpty() ? $qualityChecks->avg('quality_check_score') : 0;
        $qualityPassRate = $qualityChecks->isNotEmpty() 
            ? ($qualityChecks->where('quality_check_score', '>=', 8)->count() / $qualityChecks->count()) * 100 
            : 0;

        return [
            'total_tasks' => $totalTasks,
            'completed' => $completedTasks,
            'in_progress' => $inProgressTasks,
            'pending' => $pendingTasks,
            'overdue' => $overdueTasks,
            'completion_rate' => $totalTasks > 0 ? ($completedTasks / $totalTasks) * 100 : 0,
            'avg_completion_time' => round($avgCompletionTime, 2),
            'min_completion_time' => $minCompletionTime,
            'max_completion_time' => $maxCompletionTime,
            'avg_quality_score' => round($avgQualityScore, 2),
            'quality_pass_rate' => round($qualityPassRate, 2),
            'efficiency_score' => $this->calculateEfficiencyScore($completedTasks, $totalTasks, $avgCompletionTime),
        ];
    }

    /**
     * Get maintenance performance metrics
     */
    private function getMaintenanceMetrics(int $staffId, Carbon $startDate, Carbon $endDate): array
    {
        $maintenanceTickets = MaintenanceTicket::where('assigned_to', $staffId)
            ->whereBetween('created_at', [$startDate, $endDate])
            ->get();

        $totalTickets = $maintenanceTickets->count();
        $resolvedTickets = $maintenanceTickets->where('status', 'resolved')->count();
        $inProgressTickets = $maintenanceTickets->where('status', 'in_progress')->count();
        $openTickets = $maintenanceTickets->where('status', 'open')->count();

        // Calculate resolution times
        $resolvedTicketTimes = $maintenanceTickets->where('status', 'resolved')
            ->whereNotNull('resolved_at')
            ->whereNotNull('created_at')
            ->map(function ($ticket) {
                return $ticket->created_at->diffInHours($ticket->resolved_at);
            });

        $avgResolutionTime = $resolvedTicketTimes->isNotEmpty() ? $resolvedTicketTimes->avg() : 0;

        // Priority distribution
        $priorityDistribution = [
            'high' => $maintenanceTickets->where('priority', 'high')->count(),
            'medium' => $maintenanceTickets->where('priority', 'medium')->count(),
            'low' => $maintenanceTickets->where('priority', 'low')->count(),
        ];

        return [
            'total_tickets' => $totalTickets,
            'resolved' => $resolvedTickets,
            'in_progress' => $inProgressTickets,
            'open' => $openTickets,
            'resolution_rate' => $totalTickets > 0 ? ($resolvedTickets / $totalTickets) * 100 : 0,
            'avg_resolution_time' => round($avgResolutionTime, 2),
            'priority_distribution' => $priorityDistribution,
            'maintenance_score' => $this->calculateMaintenanceScore($resolvedTickets, $totalTickets, $avgResolutionTime),
        ];
    }

    /**
     * Get guest interaction metrics
     */
    private function getGuestInteractionMetrics(int $staffId, Carbon $startDate, Carbon $endDate): array
    {
        // Guest ratings for staff
        $ratings = StaffRating::where('staff_id', $staffId)
            ->whereBetween('created_at', [$startDate, $endDate])
            ->get();

        $totalRatings = $ratings->count();
        $avgRating = $ratings->isNotEmpty() ? $ratings->avg('rating') : 0;

        // Rating distribution
        $ratingDistribution = [
            5 => $ratings->where('rating', 5)->count(),
            4 => $ratings->where('rating', 4)->count(),
            3 => $ratings->where('rating', 3)->count(),
            2 => $ratings->where('rating', 2)->count(),
            1 => $ratings->where('rating', 1)->count(),
        ];

        // Guest complaints/resolutions
        $guestInteractions = \App\Models\GuestInteraction::where('staff_id', $staffId)
            ->whereBetween('created_at', [$startDate, $endDate])
            ->get();

        $totalInteractions = $guestInteractions->count();
        $positiveInteractions = $guestInteractions->where('interaction_type', 'positive')->count();
        $neutralInteractions = $guestInteractions->where('interaction_type', 'neutral')->count();
        $negativeInteractions = $guestInteractions->where('interaction_type', 'negative')->count();
        $resolvedComplaints = $guestInteractions->where('interaction_type', 'complaint')
            ->where('status', 'resolved')
            ->count();

        // Guest feedback sentiment
        $feedback = $guestInteractions->whereNotNull('feedback')
            ->pluck('feedback')
            ->toArray();

        return [
            'total_ratings' => $totalRatings,
            'average_rating' => round($avgRating, 2),
            'rating_distribution' => $ratingDistribution,
            'total_interactions' => $totalInteractions,
            'positive_interactions' => $positiveInteractions,
            'neutral_interactions' => $neutralInteractions,
            'negative_interactions' => $negativeInteractions,
            'resolved_complaints' => $resolvedComplaints,
            'satisfaction_score' => $totalInteractions > 0 ? ($positiveInteractions / $totalInteractions) * 100 : 0,
            'complaint_resolution_rate' => $negativeInteractions > 0 ? ($resolvedComplaints / $negativeInteractions) * 100 : 0,
            'guest_feedback' => array_slice($feedback, 0, 10), // Limit to 10 feedback items
            'interaction_score' => $this->calculateInteractionScore($avgRating, $positiveInteractions, $totalInteractions),
        ];
    }

    /**
     * Get attendance metrics
     */
    private function getAttendanceMetrics(int $staffId, Carbon $startDate, Carbon $endDate): array
    {
        $attendanceRecords = \App\Models\StaffAttendance::where('staff_id', $staffId)
            ->whereBetween('date', [$startDate, $endDate])
            ->get();

        $totalDays = $startDate->diffInDays($endDate) + 1;
        $presentDays = $attendanceRecords->where('status', 'present')->count();
        $absentDays = $attendanceRecords->where('status', 'absent')->count();
        $lateDays = $attendanceRecords->where('status', 'late')->count();
        $leaveDays = $attendanceRecords->where('status', 'leave')->count();

        // Punctuality
        $onTimeRecords = $attendanceRecords->where('check_in_time', '<=', '09:15:00')->count();
        $lateRecords = $attendanceRecords->where('check_in_time', '>', '09:15:00')->count();

        // Overtime
        $overtimeHours = $attendanceRecords->sum('overtime_hours');
        $avgOvertime = $presentDays > 0 ? $overtimeHours / $presentDays : 0;

        return [
            'total_days' => $totalDays,
            'present_days' => $presentDays,
            'absent_days' => $absentDays,
            'late_days' => $lateDays,
            'leave_days' => $leaveDays,
            'attendance_rate' => $totalDays > 0 ? ($presentDays / $totalDays) * 100 : 0,
            'punctuality_rate' => $presentDays > 0 ? ($onTimeRecords / $presentDays) * 100 : 0,
            'total_overtime_hours' => round($overtimeHours, 2),
            'average_overtime_per_day' => round($avgOvertime, 2),
            'attendance_score' => $this->calculateAttendanceScore($presentDays, $totalDays, $lateDays, $presentDays),
        ];
    }

    /**
     * Get skill metrics
     */
    private function getSkillMetrics(int $staffId): array
    {
        $staffSkills = \App\Models\StaffSkill::where('staff_id', $staffId)
            ->with('skill')
            ->get();

        $skills = $staffSkills->map(function ($staffSkill) {
            return [
                'skill' => $staffSkill->skill->name ?? 'Unknown',
                'level' => $staffSkill->level,
                'certified' => (bool) $staffSkill->certified,
                'last_assessed' => $staffSkill->last_assessed ? $staffSkill->last_assessed->format('Y-m-d') : null,
            ];
        })->toArray();

        // Training completion
        $trainings = \App\Models\StaffTraining::where('staff_id', $staffId)->get();
        $completedTrainings = $trainings->where('status', 'completed')->count();
        $totalTrainings = $trainings->count();

        // Certifications
        $certifications = \App\Models\StaffCertification::where('staff_id', $staffId)->get();
        $activeCertifications = $certifications->where('status', 'active')->count();
        $expiredCertifications = $certifications->where('status', 'expired')->count();

        return [
            'skills' => $skills,
            'total_skills' => count($skills),
            'average_skill_level' => $staffSkills->isNotEmpty() ? $staffSkills->avg('level') : 0,
            'training_completion_rate' => $totalTrainings > 0 ? ($completedTrainings / $totalTrainings) * 100 : 0,
            'active_certifications' => $activeCertifications,
            'expired_certifications' => $expiredCertifications,
            'skill_score' => $this->calculateSkillScore($staffSkills, $completedTrainings, $totalTrainings, $activeCertifications),
        ];
    }

    /**
     * Get performance trend over time
     */
    private function getPerformanceTrend(int $staffId, string $period): array
    {
        $trend = [];
        $interval = $this->getTrendInterval($period);
        
        for ($i = 3; $i >= 0; $i--) {
            $startDate = now()->sub($interval * ($i + 1));
            $endDate = now()->sub($interval * $i);
            
            $periodPerformance = $this->calculatePeriodPerformance($staffId, $startDate, $endDate);
            $trend[] = [
                'period' => $this->formatTrendPeriod($startDate, $endDate, $period),
                'score' => $periodPerformance['overall_score'],
                'tasks_completed' => $periodPerformance['tasks_completed'],
                'avg_rating' => $periodPerformance['avg_rating'],
                'attendance_rate' => $periodPerformance['attendance_rate'],
            ];
        }
        
        return $trend;
    }

    /**
     * Get department comparison
     */
    private function getDepartmentComparison(int $staffId, Carbon $startDate, Carbon $endDate): array
    {
        $staff = Staff::find($staffId);
        if (!$staff || !$staff->department_id) {
            return [];
        }

        $departmentStaff = Staff::where('department_id', $staff->department_id)
            ->where('id', '!=', $staffId)
            ->get();

        $departmentMetrics = [];
        foreach ($departmentStaff as $deptStaff) {
            $deptPerformance = $this->calculatePeriodPerformance($deptStaff->id, $startDate, $endDate);
            $departmentMetrics[] = [
                'staff_id' => $deptStaff->id,
                'name' => $deptStaff->name,
                'score' => $deptPerformance['overall_score'],
                'tasks_completed' => $deptPerformance['tasks_completed'],
                'avg_rating' => $deptPerformance['avg_rating'],
            ];
        }

        // Sort by score
        usort($departmentMetrics, function ($a, $b) {
            return $b['score'] <=> $a['score'];
        });

        // Find staff position in department
        $staffPerformance = $this->calculatePeriodPerformance($staffId, $startDate, $endDate);
        $staffPosition = 0;
        foreach ($departmentMetrics as $index => $metric) {
            if ($metric['score'] <= $staffPerformance['overall_score']) {
                $staffPosition = $index + 1;
                break;
            }
        }
        if ($staffPosition === 0) {
            $staffPosition = count($departmentMetrics) + 1;
        }

        return [
            'department_size' => count($departmentMetrics) + 1,
            'staff_position' => $staffPosition,
            'department_average' => count($departmentMetrics) > 0 
                ? array_sum(array_column($departmentMetrics, 'score')) / count($departmentMetrics) 
                : 0,
            'top_performers' => array_slice($departmentMetrics, 0, 3),
            'comparison_data' => $departmentMetrics,
        ];
    }

    /**
     * Calculate overall performance score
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
     * Calculate efficiency score
     */
    private function calculateEfficiencyScore(int $completed, int $total, float $avgTime): float
    {
        if ($total === 0) {
            return 0;
        }

        $completionRate = ($completed / $total) * 100;
        
        // Normalize time (lower is better)
        $timeScore = $avgTime > 0 ? max(0, 100 - ($avgTime / 10)) : 100; // 10 minutes as baseline
        
        return ($completionRate * 0.6) + ($timeScore * 0.4);
    }

    /**
     * Calculate maintenance score
     */
    private function calculateMaintenanceScore(int $resolved, int $total, float $avgTime): float
    {
        if ($total === 0) {
            return 0;
        }

        $resolutionRate = ($resolved / $total) * 100;
        
        // Normalize time (lower is better)
        $timeScore = $avgTime > 0 ? max(0, 100 - ($avgTime / 2)) : 100; // 2 hours as baseline
        
        return ($resolutionRate * 0.7) + ($timeScore * 0.3);
    }

    /**
     * Calculate interaction score
     */
    private function calculateInteractionScore(float $avgRating, int $positiveInteractions, int $totalInteractions): float
    {
        $ratingScore = $avgRating * 20; // Convert 5-star to percentage
        
        $interactionScore = $totalInteractions > 0 
            ? ($positiveInteractions / $totalInteractions) * 100 
            : 0;
        
        return ($ratingScore * 0.6) + ($interactionScore * 0.4);
    }

    /**
     * Calculate attendance score
     */
    private function calculateAttendanceScore(int $present, int $total, int $late, int $presentDays): float
    {
        $attendanceRate = $total > 0 ? ($present / $total) * 100 : 0;
        
        $punctualityRate = $presentDays > 0 
            ? (($presentDays - $late) / $presentDays) * 100 
            : 100;
        
        return ($attendanceRate * 0.7) + ($punctualityRate * 0.3);
    }

    /**
     * Calculate skill score
     */
    private function calculateSkillScore($staffSkills, int $completedTrainings, int $totalTrainings, int $activeCerts): float
    {
        $avgSkillLevel = $staffSkills->isNotEmpty() ? $staffSkills->avg('level') : 0;
        $skillScore = $avgSkillLevel * 20; // Convert 5-level to percentage
        
        $trainingScore = $totalTrainings > 0 
            ? ($completedTrainings / $totalTrainings) * 100 
            : 0;
        
        $certScore = min(100, $activeCerts * 20); // 5 certs = 100%
        
        return ($skillScore * 0.5) + ($trainingScore * 0.3) + ($certScore * 0.2);
    }

    /**
     * Calculate period performance
     */
    private function calculatePeriodPerformance(int $staffId, Carbon $startDate, Carbon $endDate): array
    {
        // Simplified calculation for trend
        $tasks = HousekeepingTask::where('assigned_to', $staffId)
            ->whereBetween('created_at', [$startDate, $endDate])
            ->get();

        $completedTasks = $tasks->where('status', 'completed')->count();
        $totalTasks = $tasks->count();

        $ratings = StaffRating::where('staff_id', $staffId)
            ->whereBetween('created_at', [$startDate, $endDate])
            ->get();
        $avgRating = $ratings->isNotEmpty() ? $ratings->avg('rating') : 0;

        $attendance = \App\Models\StaffAttendance::where('staff_id', $staffId)
            ->whereBetween('date', [$startDate, $endDate])
            ->get();
        $presentDays = $attendance->where('status', 'present')->count();
        $totalDays = $startDate->diffInDays($endDate) + 1;
        $attendanceRate = $totalDays > 0 ? ($presentDays / $totalDays) * 100 : 0;

        // Calculate a simple overall score
        $taskScore = $totalTasks > 0 ? ($completedTasks / $totalTasks) * 100 : 0;
        $ratingScore = $avgRating * 20; // Convert to percentage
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
     * Get date range based on period
     */
    private function getDateRange(string $period): array
    {
        $endDate = now();
        
        switch ($period) {
            case 'week':
                $startDate = now()->subWeek();
                break;
            case 'month':
                $startDate = now()->subMonth();
                break;
            case 'quarter':
                $startDate = now()->subMonths(3);
                break;
            case 'year':
                $startDate = now()->subYear();
                break;
            default:
                $startDate = now()->subMonth();
                break;
        }
        
        return [
            'start' => $startDate,
            'end' => $endDate,
        ];
    }

    /**
     * Get trend interval based on period
     */
    private function getTrendInterval(string $period): \DateInterval
    {
        switch ($period) {
            case 'week':
                return new \DateInterval('P1W');
            case 'month':
                return new \DateInterval('P1M');
            case 'quarter':
                return new \DateInterval('P3M');
            case 'year':
                return new \DateInterval('P1Y');
            default:
                return new \DateInterval('P1M');
        }
    }

    /**
     * Format trend period label
     */
    private function formatTrendPeriod(Carbon $startDate, Carbon $endDate, string $period): string
    {
        switch ($period) {
            case 'week':
                return $startDate->format('M d') . ' - ' . $endDate->format('M d');
            case 'month':
                return $startDate->format('M Y');
            case 'quarter':
                $quarter = ceil($startDate->month / 3);
                return 'Q' . $quarter . ' ' . $startDate->format('Y');
            case 'year':
                return $startDate->format('Y');
            default:
                return $startDate->format('M d') . ' - ' . $endDate->format('M d');
        }
    }

    /**
     * Get staff performance report
     */
    public function getPerformanceReport(int $staffId, string $period = 'month'): array
    {
        $performance = $this->getStaffPerformance($staffId, $period);
        
        // Add recommendations
        $performance['recommendations'] = $this->generateRecommendations($performance);
        
        // Add strengths and weaknesses
        $performance['strengths'] = $this->identifyStrengths($performance);
        $performance['improvement_areas'] = $this->identifyImprovementAreas($performance);
        
        // Add action plan
        $performance['action_plan'] = $this->generateActionPlan($performance);
        
        return $performance;
    }

    /**
     * Generate performance recommendations
     */
    private function generateRecommendations(array $performance): array
    {
        $recommendations = [];
        
        // Task efficiency recommendations
        if ($performance['task_metrics']['efficiency_score'] < 70) {
            $recommendations[] = [
                'area' => 'Task Efficiency',
                'recommendation' => 'Focus on improving task completion time. Consider time management training.',
                'priority' => 'medium',
            ];
        }
        
        // Guest interaction recommendations
        if ($performance['guest_interaction_metrics']['satisfaction_score'] < 80) {
            $recommendations[] = [
                'area' => 'Guest Interaction',
                'recommendation' => 'Improve guest communication skills. Consider customer service training.',
                'priority' => 'high',
            ];
        }
        
        // Attendance recommendations
        if ($performance['attendance_metrics']['attendance_rate'] < 90) {
            $recommendations[] = [
                'area' => 'Attendance',
                'recommendation' => 'Improve attendance consistency. Discuss any scheduling issues.',
                'priority' => 'high',
            ];
        }
        
        // Skill development recommendations
        if ($performance['skill_metrics']['average_skill_level'] < 3) {
            $recommendations[] = [
                'area' => 'Skill Development',
                'recommendation' => 'Participate in skill development workshops and training programs.',
                'priority' => 'medium',
            ];
        }
        
        return $recommendations;
    }

    /**
     * Identify strengths
     */
    private function identifyStrengths(array $performance): array
    {
        $strengths = [];
        
        if ($performance['task_metrics']['completion_rate'] > 90) {
            $strengths[] = 'High task completion rate';
        }
        
        if ($performance['guest_interaction_metrics']['average_rating'] > 4) {
            $strengths[] = 'Excellent guest ratings';
        }
        
        if ($performance['attendance_metrics']['attendance_rate'] > 95) {
            $strengths[] = 'Strong attendance record';
        }
        
        if ($performance['skill_metrics']['training_completion_rate'] > 80) {
            $strengths[] = 'Commitment to training and development';
        }
        
        return $strengths;
    }

    /**
     * Identify improvement areas
     */
    private function identifyImprovementAreas(array $performance): array
    {
        $areas = [];
        
        if ($performance['task_metrics']['avg_completion_time'] > 60) {
            $areas[] = 'Task completion time needs improvement';
        }
        
        if ($performance['guest_interaction_metrics']['negative_interactions'] > 5) {
            $areas[] = 'Reduce negative guest interactions';
        }
        
        if ($performance['attendance_metrics']['late_days'] > 3) {
            $areas[] = 'Improve punctuality';
        }
        
        if ($performance['skill_metrics']['expired_certifications'] > 0) {
            $areas[] = 'Renew expired certifications';
        }
        
        return $areas;
    }

    /**
     * Generate action plan
     */
    private function generateActionPlan(array $performance): array
    {
        $actionPlan = [];
        
        // Add actions based on improvement areas
        $improvementAreas = $this->identifyImprovementAreas($performance);
        
        foreach ($improvementAreas as $area) {
            $actionPlan[] = [
                'action' => $this->getActionForArea($area),
                'timeline' => '30 days',
                'responsible' => 'Staff & Supervisor',
                'status' => 'pending',
            ];
        }
        
        // Add development actions
        if ($performance['skill_metrics']['average_skill_level'] < 4) {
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
     * Get specific action for improvement area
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
     * Get department performance summary
     */
    public function getDepartmentPerformance(int $departmentId, string $period = 'month'): array
    {
        $staffMembers = Staff::where('department_id', $departmentId)->get();
        
        $departmentMetrics = [
            'total_staff' => $staffMembers->count(),
            'performance_scores' => [],
            'average_scores' => [],
            'top_performers' => [],
            'needs_improvement' => [],
        ];
        
        foreach ($staffMembers as $staff) {
            $performance = $this->getStaffPerformance($staff->id, $period);
            
            $departmentMetrics['performance_scores'][] = [
                'staff_id' => $staff->id,
                'name' => $staff->name,
                'score' => $performance['overall_score'],
                'role' => $staff->role->name ?? 'N/A',
            ];
        }
        
        // Calculate averages
        if (!empty($departmentMetrics['performance_scores'])) {
            $scores = array_column($departmentMetrics['performance_scores'], 'score');
            $departmentMetrics['average_scores'] = [
                'overall' => array_sum($scores) / count($scores),
                'min' => min($scores),
                'max' => max($scores),
                'median' => $this->calculateMedian($scores),
            ];
            
            // Sort for top performers and needs improvement
            usort($departmentMetrics['performance_scores'], function ($a, $b) {
                return $b['score'] <=> $a['score'];
            });
            
            $departmentMetrics['top_performers'] = array_slice($departmentMetrics['performance_scores'], 0, 3);
            $departmentMetrics['needs_improvement'] = array_slice($departmentMetrics['performance_scores'], -3, 3);
        }
        
        return $departmentMetrics;
    }

    /**
     * Calculate median of array
     */
    private function calculateMedian(array $numbers): float
    {
        sort($numbers);
        $count = count($numbers);
        $middle = floor($count / 2);
        
        if ($count % 2 == 0) {
            return ($numbers[$middle - 1] + $numbers[$middle]) / 2;
        } else {
            return $numbers[$middle];
        }
    }
}