<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Program;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class StudentController extends Controller
{
    /**
     * Display a listing of all students.
     */
    public function index()
    {
        $students = User::where('role', 'student')->with('program')->latest()->paginate(15);
        return view('admin.students.index', compact('students'));
    }

    /**
     * Show the form for creating a new student.
     */
    public function create()
    {
        $programs = Program::orderBy('name')->get();
        return view('admin.students.create', compact('programs'));
    }

    /**
     * Store a newly created student in the database.
     */
    public function store(Request $request)
    {
        $request->validate([
            'first_name' => ['required', 'string', 'max:255'],
            'surname' => ['required', 'string', 'max:255'],
            'student_id' => ['required', 'string', 'max:255', 'unique:users,student_id'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'program_id' => ['required', 'exists:programs,id'],
            'admission_year' => ['required', 'integer', 'min:2000'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        User::create([
            'first_name' => $request->first_name,
            'surname' => $request->surname,
            'student_id' => $request->student_id,
            'email' => $request->email,
            'program_id' => $request->program_id,
            'admission_year' => $request->admission_year,
            'password' => Hash::make($request->password),
            // Optional fields can be added here if needed
            'gender' => $request->gender,
            'date_of_birth' => $request->date_of_birth,
        ]);

        return redirect()->route('admin.students.index')->with('success', 'Student created successfully.');
    }

    /**
     * Show the form for editing the specified student.
     */
    public function edit(User $student)
    {
        $programs = Program::orderBy('name')->get();
        return view('admin.students.edit', compact('student', 'programs'));
    }

    /**
     * Update the specified student in the database.
     */
    public function update(Request $request, User $student)
    {
        $request->validate([
            'first_name' => ['required', 'string', 'max:255'],
            'surname' => ['required', 'string', 'max:255'],
            'student_id' => ['required', 'string', 'max:255', Rule::unique('users')->ignore($student->id)],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($student->id)],
            'program_id' => ['required', 'exists:programs,id'],
            'admission_year' => ['required', 'integer', 'min:2000'],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'], // Password is now optional
        ]);

        // Update basic details
        $student->update($request->except('password'));

        // If a new password was entered, update it
        if ($request->filled('password')) {
            $student->password = Hash::make($request->password);
            $student->save();
        }

        return redirect()->route('admin.students.index')->with('success', 'Student details updated successfully.');
    }

    /**
     * Remove the specified student from the database.
     */
    public function destroy(User $student)
    {
        // Optional: Add logic here to delete profile photos from storage if they exist
        $student->delete();
        return redirect()->route('admin.students.index')->with('success', 'Student deleted successfully.');
    }
}