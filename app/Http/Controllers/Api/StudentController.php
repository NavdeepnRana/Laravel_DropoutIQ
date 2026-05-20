<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreStudentRequest;
use App\Http\Requests\UpdateStudentRequest;
use App\Models\Student;
use App\Traits\ApiResponse;
use App\Services\StudentService;
use Illuminate\Support\Facades\Mail;

class StudentController extends Controller
{
    use ApiResponse;

    public function index()
    {
        $user = auth('api')->user();
        $query = Student::with('school.area');
        if ($user->role === 'teacher') {
            $query->where('school_id', $user->school_id);
        }
        foreach (['school_id', 'gender', 'caste', 'class', 'status', 'risk_level'] as $f) {
            if (request()->filled($f)) {
                $query->where($f, request($f));
            }
        }
        if (request()->filled('area_id')) {
            $query->whereHas('school', fn($q) => $q->where('area_id', request('area_id')));
        }
        if (request()->filled('search')) {
            $query->where('name', 'like', '%' . request('search') . '%');
        }
        $sortBy = request('sort_by', 'id');
        $sortDir = request('sort_dir', 'desc');
        $students = $query->orderBy($sortBy, $sortDir)->paginate((int) request('per_page', 15));

        return $this->successResponse('Students fetched.', $students->items(), [
            'pagination' => [
                'current_page' => $students->currentPage(),
                'last_page' => $students->lastPage(),
                'total' => $students->total(),
                'per_page' => $students->perPage(),
            ],
        ]);
    }

    public function store(StoreStudentRequest $request, StudentService $service)
    {
        $data = $request->validated();
        if (auth('api')->user()->role === 'teacher') {
            $data['school_id'] = auth('api')->user()->school_id;
        }
        $service->validateDropoutFields($data);
        $student = Student::create($data);
        return $this->successResponse('Student created.', $student->load('school'), [], 201);
    }

    public function show(int $id)
    {
        $student = Student::with('school.area', 'attendance')->findOrFail($id);
        $user = auth('api')->user();
        if ($user->role === 'teacher' && (int) $student->school_id !== (int) $user->school_id) {
            return $this->errorResponse('You are not allowed to access this student.', [], 403);
        }

        return $this->successResponse('Student detail fetched.', [
            'student' => $student,
            'attendance_summary' => [
                'present' => $student->attendance()->where('status', 'present')->count(),
                'absent' => $student->attendance()->where('status', 'absent')->count(),
                'late' => $student->attendance()->where('status', 'late')->count(),
            ],
        ]);
    }

    public function update(UpdateStudentRequest $request, int $id, StudentService $service)
    {
        $student = Student::findOrFail($id);
        $user = auth('api')->user();
        if ($user->role === 'teacher' && (int) $student->school_id !== (int) $user->school_id) {
            return $this->errorResponse('You are not allowed to update this student.', [], 403);
        }

        $data = $request->validated();
        $service->validateDropoutFields($data);
        $student->update($data);
        return $this->successResponse('Student updated.', $student->fresh()->load('school'));
    }

    public function destroy(int $id)
    {
        $student = Student::findOrFail($id);
        $user = auth('api')->user();
        if ($user->role === 'teacher' && (int) $student->school_id !== (int) $user->school_id) {
            return $this->errorResponse('You are not allowed to delete this student.', [], 403);
        }

        $student->delete();
        return $this->successResponse('Student deleted.');
    }

    public function attendance(int $id)
    {
        $student = Student::with('attendance')->findOrFail($id);
        $user = auth('api')->user();
        if ($user->role === 'teacher' && (int) $student->school_id !== (int) $user->school_id) {
            return $this->errorResponse('You are not allowed to view attendance for this student.', [], 403);
        }

        return $this->successResponse('Attendance history fetched.', $student->attendance);
    }

    public function sendAlert(int $id)
    {
        $student = Student::findOrFail($id);
        if (empty($student->email)) {
            return $this->errorResponse('Student does not have an email address configured. Update their profile first.', [], 400);
        }
        
        try {
            Mail::raw("Dear Parent/Student,\n\nThis is an automated alert from DropoutIQ regarding {$student->name}.\n\nCurrent Attendance: {$student->attendance_percentage}%\nMarks: {$student->marks_percentage}%\n\nPlease contact the school as soon as possible to discuss this matter.\n\nThank you,\nDropoutIQ Team", function ($message) use ($student) {
                $message->to($student->email)
                        ->subject('DropoutIQ - Urgent Attendance Alert');
            });
        } catch (\Exception $e) {
            return $this->errorResponse('Email could not be sent. Please verify mail configuration.', [], 500);
        }
        
        return $this->successResponse("Alert email successfully sent to {$student->email}");
    }
}
