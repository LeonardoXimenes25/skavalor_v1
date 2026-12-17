<?php

namespace App\Http\Controllers;
use App\Models\Enrollment;
use App\Models\Student;


class StudentController extends Controller
{
    public function index()
    {
        $students = Enrollment::query()->get(); // Fetch all enrollments from the database

        dd($students); // Debugging line to inspect the $students variable
        return view('aprendeSql', ['students' => $students]);
    }
}
