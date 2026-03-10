<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
use Inertia\Inertia;

class EstudianteController extends Controller
{
    public function index()
    {
        $students = Student::all();
        return Inertia::render('Student/Index', ['students' => $students]);
    }

    public function create()
    {
        return Inertia::render('Student/Create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'student_code' => 'required|unique:students',
            'name' => 'required',
            'email' => 'required|email|unique:students',
            'semester' => 'required|integer',
            'faculty_id' => 'required|integer',
        ]);

        Student::create($request->all());

        return redirect()->route('student.index');
    }

    public function show($id) {}
    public function edit($id) {}
    public function update(Request $request, $id) {}
    public function destroy($id) {}
}
