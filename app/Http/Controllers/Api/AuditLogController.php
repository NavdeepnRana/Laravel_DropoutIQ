<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Traits\ApiResponse;

class AuditLogController extends Controller
{
    use ApiResponse;

    public function index()
    {
        $query = AuditLog::with('user')->latest();
        if (request('user_id')) {
            $query->where('user_id', request('user_id'));
        }
        if (request('action')) {
            $query->where('action', request('action'));
        }
        return $this->successResponse('Audit logs fetched.', $query->paginate((int) request('per_page', 20))->items());
    }
}
