<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index()
    {
        return response()->json([
            'message' => 'Welcome to the Student API',
        ]);
    }

    public function store(Request $request)
    {
        // Validate the request data
        $validatedData = $request->validate([
            'first_name' => 'required|string|max:255',
            'middle_name' => 'nullable|string|max:255',
            'last_name' => 'required|string|max:255',
            'gender' => 'required|in:male,female,other',
            'date_of_birth' => 'required|date',
            'guardian_id' => 'required|exists:guardians,id',
            'address' => 'required|string|max:255',
        ]);

        // Create a new student record
        $student = Student::create($validatedData);

        return response()->json([
            'message' => 'Student created successfully',
            'student' => $student,
        ], 201);
    }
}
