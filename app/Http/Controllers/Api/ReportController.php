<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Traits\ApiResponse;
use Illuminate\Support\Facades\Response;

class ReportController extends Controller
{
    use ApiResponse;

    public function export()
    {
        $user = auth('api')->user();
        $query = Student::with('school.area');
        if ($user->role === 'teacher') {
            $query->where('school_id', $user->school_id);
        }
        if (request('school_id')) {
            $query->where('school_id', request('school_id'));
        }
        if (request('area_id')) {
            $query->whereHas('school', fn($q) => $q->where('area_id', request('area_id')));
        }

        $filename = 'students_export_' . now()->toDateString() . '.csv';
        $students = $query->get();
        return Response::streamDownload(function () use ($students) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['ID', 'Name', 'Age', 'Gender', 'Caste', 'Class', 'Section', 'School', 'Area', 'Enrollment Date', 'Family Income', 'Parent Education', 'Parent Occupation', 'Marks%', 'Attendance%', 'Status', 'Risk Level', 'Dropout Date', 'Dropout Reason']);
            foreach ($students as $s) {
                fputcsv($out, [$s->id, $s->name, $s->age, $s->gender, $s->caste, $s->class, $s->section, $s->school?->name, $s->school?->area?->name, $s->enrollment_date, $s->family_income, $s->parent_education, $s->parent_occupation, $s->marks_percentage, $s->attendance_percentage, $s->status, $s->risk_level, $s->dropout_date, $s->dropout_reason]);
            }
            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv']);
    }

    public function summary()
    {
        return $this->successResponse('Report summary fetched.', [
            'total_students' => Student::count(),
            'active' => Student::where('status', 'active')->count(),
            'dropouts' => Student::where('status', 'dropout')->count(),
            'by_risk' => Student::selectRaw('risk_level, count(*) as total')->groupBy('risk_level')->get(),
        ]);
    }

    public function atRisk()
    {
        $students = Student::with('school')->whereIn('risk_level', ['high', 'medium'])->paginate((int) request('per_page', 15));
        return $this->successResponse('At-risk students fetched.', $students->items(), [
            'pagination' => [
                'current_page' => $students->currentPage(),
                'last_page' => $students->lastPage(),
                'total' => $students->total(),
                'per_page' => $students->perPage(),
            ],
        ]);
    }
}
