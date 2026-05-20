<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreSchoolRequest;
use App\Http\Requests\UpdateSchoolRequest;
use App\Models\School;
use App\Traits\ApiResponse;

class SchoolController extends Controller
{
    use ApiResponse;

    public function index()
    {
        $schools = School::with('area')
            ->withCount('students')
            ->get()
            ->map(fn($s) => array_merge($s->toArray(), [
                'dropout_count' => $s->students()->where('status', 'dropout')->count(),
            ]));
        return $this->successResponse('Schools fetched.', $schools);
    }

    public function show(int $id)
    {
        $school = School::with('area')->withCount('students')->findOrFail($id);
        return $this->successResponse('School details fetched.', [
            'school' => $school,
            'stats' => [
                'dropouts' => $school->students()->where('status', 'dropout')->count(),
                'active' => $school->students()->where('status', 'active')->count(),
            ],
        ]);
    }

    public function store(StoreSchoolRequest $request)
    {
        return $this->successResponse('School created.', School::create($request->validated()), [], 201);
    }

    public function update(UpdateSchoolRequest $request, int $id)
    {
        $school = School::findOrFail($id);
        $school->update($request->validated());
        return $this->successResponse('School updated.', $school);
    }
}
