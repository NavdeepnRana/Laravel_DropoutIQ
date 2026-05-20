<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
class AdminPageController extends Controller
{
    public function dashboard() { return view('admin.dashboard'); }
    public function students() { return view('admin.students'); }
    public function schools() { return view('admin.schools'); }
    public function areas() { return view('admin.areas'); }
    public function reports() { return view('admin.reports'); }
    public function auditLogs() { return view('admin.audit-logs'); }
}
