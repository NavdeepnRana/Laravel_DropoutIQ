<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\BulkAttendanceRequest;
use App\Models\Attendance;
use App\Models\Student;
use App\Traits\ApiResponse;
use Illuminate\Support\Facades\DB;

class AttendanceController extends Controller
{
    use ApiResponse;

    public function bulk(BulkAttendanceRequest $request)
    {
        $validated = $request->validated();
        $date = $validated['date'];
        $records = $validated['records'];
        $studentIds = [];

        DB::transaction(function () use ($records, $date, &$studentIds): void {
            foreach ($records as $record) {
                Attendance::updateOrCreate(
                    ['student_id' => $record['student_id'], 'date' => $date],
                    ['status' => $record['status']]
                );
                $studentIds[] = (int) $record['student_id'];
            }
        });

        foreach (array_unique($studentIds) as $studentId) {
            $this->recalculateAttendance($studentId);
        }

        return $this->successResponse('Attendance saved successfully.');
    }

    public function index()
    {
        $query = Attendance::with('student.school');
        if (request()->filled('student_id')) {
            $query->where('student_id', request('student_id'));
        }
        if (request()->filled('date')) {
            $query->whereDate('date', request('date'));
        }
        return $this->successResponse('Attendance records fetched.', $query->get());
    }

    /**
     * Recalculate attendance_percentage for a student based on all their attendance records.
     * present/late = counted as present, absent = counted as absent.
     */
    private function recalculateAttendance(int $studentId): void
    {
        $student = Student::find($studentId);
        if (!$student) {
            return;
        }

        $totalRecords = Attendance::where('student_id', $studentId)->count();
        if ($totalRecords === 0) {
            $student->attendance_percentage = 0;
            $student->save();
            $this->evaluateRisk($student);
            return;
        }

        $presentCount = Attendance::where('student_id', $studentId)
            ->whereIn('status', ['present', 'late'])
            ->count();

        $percentage = round(($presentCount / $totalRecords) * 100, 2);
        $student->attendance_percentage = $percentage;
        $student->save();
        $this->evaluateRisk($student);
    }

    /**
     * Re-evaluate risk level based on attendance and marks.
     */
    private function evaluateRisk(Student $student): void
    {
        $attendance = (float) $student->attendance_percentage;
        $marks = (float) $student->marks_percentage;

        if ($attendance < 40 || $marks < 30) {
            $student->risk_level = 'high';
        } elseif ($attendance < 65 || $marks < 50) {
            $student->risk_level = 'medium';
        } else {
            $student->risk_level = 'low';
        }

        $student->save();
    }
}
