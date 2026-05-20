<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
class TeacherPageController extends Controller
{
    public function dashboard() { return view('teacher.dashboard'); }
    public function students() { return view('teacher.students'); }
    public function addStudent() { return view('students.form'); }
    public function attendance() { return view('teacher.attendance'); }
}
