<?php

namespace App\Observers;

use App\Models\AuditLog;
use App\Models\Student;
use App\Services\StudentService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;

class StudentObserver
{
    public function creating(Student $student): void
    {
        $student->risk_level = app(StudentService::class)->calculateRisk(
            (float) $student->attendance_percentage,
            (float) $student->marks_percentage
        );
    }

    public function updating(Student $student): void
    {
        $student->risk_level = app(StudentService::class)->calculateRisk(
            (float) $student->attendance_percentage,
            (float) $student->marks_percentage
        );
    }

    public function created(Student $student): void
    {
        $this->log('created', $student, null, $student->getAttributes());
    }

    public function updated(Student $student): void
    {
        $this->log('updated', $student, $student->getOriginal(), $student->getAttributes());
    }

    public function deleted(Student $student): void
    {
        $this->log('deleted', $student, $student->getOriginal(), null);
    }

    private function log(string $action, Student $student, ?array $oldValues, ?array $newValues): void
    {
        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => $action,
            'model_type' => Student::class,
            'model_id' => $student->id,
            'old_values' => $oldValues,
            'new_values' => $newValues,
            'ip_address' => Request::ip(),
        ]);
    }
}
