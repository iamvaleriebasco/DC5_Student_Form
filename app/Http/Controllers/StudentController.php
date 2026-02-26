<?php

namespace App\Http\Controllers;
use App\Models\Student;
use finfo;
use Illuminate\Http\Request;
use Inertia\Inertia;

class StudentController extends Controller
{
    public function index() {
        $students = Student::latest()->get();

        return Inertia::render('Students/Index', ['students' => $students,]);
    }

    public function create() {
        return Inertia::render('Students/Create');
    }

    public function store(Request $request) {
        $validated = $request->validate([
        'student_no' => ['required', 'string', 'max:8'],
        'first_name' => ['required', 'string', 'max:100'],
        'last_name' => ['required', 'string', 'max:100'],
        'email' => ['required', 'string', 'max:255'],
        'birthdate' => ['nullable', 'date'],
        ]);

        Student::create($validated);

        return redirect()
        ->route('students.index')->with('success', 'Student added successfully!');
    }
    public function edit(Student $student){
        return Inertia::render('Students/Edit',[
            'student' => $student, //prefill form from existing
        ]);
    }
    public function update(Request $request, Student $student){
        $validated = $request->validate([
        'student_no' => ['required', 'string', 'max:8'],
        'first_name' => ['required', 'string', 'max:100'],
        'last_name' => ['required', 'string', 'max:100'],
        'email' => ['required', 'string', 'max:255'],
        ]);

        $student->update($validated);

        return redirect()->route('students.index')->with('success', 'Student updated successfully!');
    }

    public function destroy(Student $student){
        $student->delete(); //built in method
        return redirect()->route('students.index')->with('success', 'Student deleted successfully!');
    }

}
