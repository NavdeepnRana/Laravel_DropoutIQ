<?php

namespace App\Services;

use Illuminate\Validation\ValidationException;

class StudentService
{
    public function calculateRisk(float $attendance, float $marks): string
    {
        if ($attendance < 50 && $marks < 40) {
            return 'high';
        }

        if ($attendance < 70) {
            return 'medium';
        }

        return 'low';
    }

    public function validateDropoutFields(array &$data): void
    {
        if (($data['status'] ?? null) === 'dropout') {
            if (empty($data['dropout_reason']) || empty($data['dropout_date'])) {
                throw ValidationException::withMessages([
                    'dropout_reason' => ['Dropout reason is required when status is dropout.'],
                    'dropout_date' => ['Dropout date is required when status is dropout.'],
                ]);
            }

            return;
        }

        $data['dropout_reason'] = null;
        $data['dropout_date'] = null;
    }
}
