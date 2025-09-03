<?php

namespace App\Http\Controllers;

use App\Models\Grade;
use App\Models\User;
use Illuminate\Http\Request;

class GradeController extends Controller
{
    public function create(Request $request)
    {
        $students = User::where('role', 'student')->orderBy('surname')->orderBy('first_name')->get();
        $selectedStudentId = $request->query('student_id');
        return view('admin.grades.create', [
            'students' => $students,
            'selectedStudentId' => $selectedStudentId,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'module_id' => 'required|exists:modules,id',
            'score' => 'required|integer|min:0|max:100',
            'academic_year' => 'required|string|regex:/^\d{4}\/\d{4}$/', // Validates format like 2023/2024
            'semester' => 'required|integer|in:1,2',
        ]);
        
        Grade::updateOrCreate(
            ['user_id' => $request->user_id, 'module_id' => $request->module_id],
            [
                'score' => $request->score,
                'academic_year' => $request->academic_year,
                'semester' => $request->semester,
            ]
        );

        return redirect()->route('admin.dashboard')->with('success', 'Grade added/updated successfully!');
    }

    public function edit(Grade $grade)
    {
        $grade->load('user', 'module');
        return view('admin.grades.edit', compact('grade'));
    }

    public function update(Request $request, Grade $grade)
    {
        // Note: To make this fully featured, you would also add academic_year and semester here.
        // For now, it only updates the score to keep it simple.
        $request->validate([
            'score' => 'required|integer|min:0|max:100',
        ]);

        $grade->update([
            'score' => $request->score,
        ]);
        
        return redirect()->route('admin.dashboard')->with('success', 'Grade updated successfully!');
    }

    public function destroy(Grade $grade)
    {
        $grade->delete();
        return redirect()->route('admin.dashboard')->with('success', 'Grade deleted successfully!');
    }
}