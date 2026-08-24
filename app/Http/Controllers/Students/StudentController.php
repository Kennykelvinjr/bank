<?php

namespace App\Http\Controllers\Students;

use App\Http\Controllers\Controller;
use App\Models\Guardian\Guardian;
use App\Models\Student\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index()
    {
        $students = Student::with('guardian')->latest()->get();

        return view('students.students', compact('students'));
    }

    public function create()
    {
        $guardians = Guardian::all();

        return view('students.create', compact('guardians'));
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'first_name' => 'required|string|max:255',
            'middle_name' => 'nullable|string|max:255',
            'last_name' => 'required|string|max:255',
            'gender' => 'required|in:male,female,other',
            'date_of_birth' => 'required|date',
            'guardian_id' => 'required|exists:guardians,id',
            'address' => 'required|string|max:255',
        ]);

        Student::create($validatedData);

        return redirect()->route('students.index')->with('success', 'Student created successfully.');
    }
}
