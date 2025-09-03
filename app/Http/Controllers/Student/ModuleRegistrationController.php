<?php
namespace App\Http\Controllers\Student;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Module;
use Illuminate\Support\Facades\Auth;

class ModuleRegistrationController extends Controller
{
    public function index()
    {
        $student = Auth::user();
        
        // If student details are incomplete, redirect them.
        if (!$student->program_id || !$student->admission_year) {
            return redirect()->route('student.dashboard')->with('error', 'Please complete your profile to register for modules.');
        }

        // Calculate current year of study. Assumes academic year starts in Jan.
        // For more complex scenarios (e.g., Sept start), this logic would need adjustment.
        $currentYearOfStudy = (date('Y') - $student->admission_year) + 1;

        $registeredModuleIds = $student->modules->pluck('id')->toArray();

        // The intelligent filter!
        $availableModules = Module::where('program_id', $student->program_id)
            ->where('year_of_study', $currentYearOfStudy)
            ->whereNotIn('id', $registeredModuleIds)
            ->orderBy('name')->get();

        $registeredModules = $student->modules()->orderBy('name')->get();
        return view('student.modules.register', compact('availableModules', 'registeredModules', 'currentYearOfStudy'));
    }

    public function store(Request $request)
    {
        $request->validate(['modules' => 'nullable|array']);
        $student = Auth::user();
        $student->modules()->sync($request->modules ?? []);
        return redirect()->route('student.modules.register.index')->with('success', 'Your module registrations have been updated.');
    }
}