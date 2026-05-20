<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Area;
use App\Models\School;
use App\Models\Student;
use App\Traits\ApiResponse;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    use ApiResponse;

    public function admin()
    {
        $total = Student::count();
        $driver = DB::connection()->getDriverName();
        $monthlyDropoutTrendQuery = Student::whereNotNull('dropout_date')
            ->where('dropout_date', '>=', now()->subMonths(12));

        if ($driver === 'mysql') {
            $monthlyDropoutTrendQuery = $monthlyDropoutTrendQuery
                ->selectRaw("DATE_FORMAT(dropout_date, '%Y') as year, DATE_FORMAT(dropout_date, '%m') as month, COUNT(*) as count")
                ->groupByRaw("DATE_FORMAT(dropout_date, '%Y'), DATE_FORMAT(dropout_date, '%m')")
                ->orderByRaw("DATE_FORMAT(dropout_date, '%Y'), DATE_FORMAT(dropout_date, '%m')");
        } elseif ($driver === 'sqlite') {
            $monthlyDropoutTrendQuery = $monthlyDropoutTrendQuery
                ->selectRaw("strftime('%Y', dropout_date) as year, strftime('%m', dropout_date) as month, COUNT(*) as count")
                ->groupByRaw("strftime('%Y', dropout_date), strftime('%m', dropout_date)")
                ->orderByRaw("strftime('%Y', dropout_date), strftime('%m', dropout_date)");
        } else {
            $monthlyDropoutTrendQuery = $monthlyDropoutTrendQuery
                ->selectRaw("EXTRACT(YEAR FROM dropout_date) as year, EXTRACT(MONTH FROM dropout_date) as month, COUNT(*) as count")
                ->groupByRaw("EXTRACT(YEAR FROM dropout_date), EXTRACT(MONTH FROM dropout_date)")
                ->orderByRaw("EXTRACT(YEAR FROM dropout_date), EXTRACT(MONTH FROM dropout_date)");
        }

        return $this->successResponse('Admin dashboard data fetched.', [
            'overview' => [
                'total_students' => $total,
                'total_active' => Student::where('status', 'active')->count(),
                'total_dropouts' => Student::where('status', 'dropout')->count(),
                'total_transferred' => Student::where('status', 'transferred')->count(),
                'dropout_percentage' => $total ? round((Student::where('status', 'dropout')->count() * 100) / $total, 2) : 0,
                'high_risk_count' => Student::where('risk_level', 'high')->count(),
                'medium_risk_count' => Student::where('risk_level', 'medium')->count(),
                'low_risk_count' => Student::where('risk_level', 'low')->count(),
            ],
            'gender_wise' => Student::select('gender', DB::raw('COUNT(*) total'))->groupBy('gender')->get(),
            'class_wise' => Student::select('class', DB::raw('COUNT(*) total'))->groupBy('class')->orderBy('class')->get(),
            'dropout_reasons' => Student::whereNotNull('dropout_reason')->select('dropout_reason as reason', DB::raw('COUNT(*) count'))->groupBy('dropout_reason')->orderByDesc('count')->get(),
            'top_5_high_risk_schools' => School::withCount(['students as high_risk_count' => fn($q) => $q->where('risk_level', 'high'), 'students as total_students'])->orderByDesc('high_risk_count')->limit(5)->get(['id', 'name as school_name']),
            'monthly_dropout_trend' => $monthlyDropoutTrendQuery->get(),
            'recent_dropouts' => Student::with('school')->where('status', 'dropout')->latest('dropout_date')->limit(10)->get(['id', 'name', 'school_id', 'class', 'dropout_date', 'dropout_reason']),
            'school_wise' => School::with(['area', 'students'])->get()->map(fn($s) => [
                'school_id' => $s->id, 'school_name' => $s->name, 'area_name' => $s->area?->name, 'total' => $s->students->count(),
                'active' => $s->students->where('status', 'active')->count(), 'dropouts' => $s->students->where('status', 'dropout')->count(),
                'dropout_rate' => $s->students->count() ? round($s->students->where('status', 'dropout')->count() * 100 / $s->students->count(), 2) : 0,
                'high_risk' => $s->students->where('risk_level', 'high')->count(),
            ])->sortByDesc('dropout_rate')->values(),
            'area_wise' => Area::with('schools.students')->get()->map(fn($a) => ['area_name' => $a->name, 'district' => $a->district, 'state' => $a->state, 'total_schools' => $a->schools->count(), 'total_students' => $a->schools->sum(fn($s) => $s->students->count()), 'total_dropouts' => $a->schools->sum(fn($s) => $s->students->where('status', 'dropout')->count())]),
            'caste_wise' => Student::select('caste', DB::raw('COUNT(*) total'), DB::raw("SUM(CASE WHEN status='dropout' THEN 1 ELSE 0 END) dropouts"))->groupBy('caste')->get(),
        ]);
    }

    public function teacher()
    {
        $user = auth('api')->user();
        $students = Student::where('school_id', $user->school_id);
        return $this->successResponse('Teacher dashboard data fetched.', [
            'overview' => [
                'school_name' => $user->school?->name,
                'total_students' => $students->count(),
                'active_students' => (clone $students)->where('status', 'active')->count(),
                'total_dropouts' => (clone $students)->where('status', 'dropout')->count(),
                'average_attendance' => round((clone $students)->avg('attendance_percentage') ?? 0, 2),
                'average_marks' => round((clone $students)->avg('marks_percentage') ?? 0, 2),
            ],
            'risk_breakdown' => [
                'high' => (clone $students)->where('risk_level', 'high')->count(),
                'medium' => (clone $students)->where('risk_level', 'medium')->count(),
                'low' => (clone $students)->where('risk_level', 'low')->count(),
            ],
            'at_risk_students' => (clone $students)->whereIn('risk_level', ['high', 'medium'])->orderByRaw("CASE risk_level WHEN 'high' THEN 1 WHEN 'medium' THEN 2 WHEN 'low' THEN 3 END")->get(['id', 'name', 'class', 'section', 'risk_level', 'attendance_percentage', 'marks_percentage']),
            'low_attendance_alerts' => (clone $students)->where('attendance_percentage', '<', 60)->get(['id', 'name', 'class', 'attendance_percentage']),
            'recent_activity' => (clone $students)->latest('updated_at')->limit(5)->get(['id', 'name', 'updated_at']),
            'class_wise_summary' => (clone $students)->select('class', 'section', DB::raw('COUNT(*) as total'), DB::raw("SUM(CASE WHEN risk_level IN ('high','medium') THEN 1 ELSE 0 END) as at_risk"))->groupBy('class', 'section')->get(),
            'dropout_this_month' => (clone $students)->where('status', 'dropout')->whereBetween('dropout_date', [now()->startOfMonth(), now()->endOfMonth()])->count(),
        ]);
    }
}
