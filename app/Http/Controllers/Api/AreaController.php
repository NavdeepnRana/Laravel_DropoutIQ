<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreAreaRequest;
use App\Models\Area;
use App\Traits\ApiResponse;

class AreaController extends Controller
{
    use ApiResponse;

    public function index()
    {
        return $this->successResponse(
            'Areas fetched.',
            Area::withCount('schools')->get()
        );
    }

    public function store(StoreAreaRequest $request)
    {
        return $this->successResponse('Area created.', Area::create($request->validated()), [], 201);
    }
}
