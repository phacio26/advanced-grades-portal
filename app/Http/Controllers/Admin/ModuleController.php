<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Module;
use App\Models\Program;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ModuleController extends Controller
{
    public function index()
    {
        $modules = Module::with('program')->latest()->paginate(10);
        return view('admin.modules.index', compact('modules'));
    }

    public function create()
    {
        return view('admin.modules.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'code' => 'required|string|unique:modules,code',
            'name' => 'required|string|max:255',
            'program_name' => 'required|string|max:255',
            'year_of_study' => 'required|integer|min:1|max:5',
            'credits' => 'required|integer|min:1|max:15', // Validation was already here
        ]);

        $program = Program::firstOrCreate(
            ['name' => $request->program_name],
            ['code' => $this->generateProgramCode($request->program_name)]
        );

        Module::create([
            'code' => $request->code,
            'name' => $request->name,
            'program_id' => $program->id,
            'year_of_study' => $request->year_of_study,
            'credits' => $request->credits, // ADDED: Save credits on creation
        ]);

        return redirect()->route('admin.modules.index')->with('success', 'Module created successfully.');
    }

    /**
     * Show the form for editing the specified module.
     */
    public function edit(Module $module)
    {
        return view('admin.modules.edit', compact('module'));
    }

    /**
     * Update the specified module in storage.
     */
    public function update(Request $request, Module $module)
    {
        $request->validate([
            'code' => ['required', 'string', Rule::unique('modules')->ignore($module->id)],
            'name' => 'required|string|max:255',
            'program_name' => 'required|string|max:255',
            'year_of_study' => 'required|integer|min:1|max:5',
            'credits' => 'required|integer|min:1|max:15',  
        ]);

        $program = Program::firstOrCreate(
            ['name' => $request->program_name],
            ['code' => $this->generateProgramCode($request->program_name)]
        );

        $module->update([
            'code' => $request->code,
            'name' => $request->name,
            'program_id' => $program->id,
            'year_of_study' => $request->year_of_study,
            'credits' => $request->credits, // ADDED: Save credits on update
        ]);
        
        return redirect()->route('admin.modules.index')->with('success', 'Module updated successfully.');
    }

    public function destroy(Module $module)
    {
        $module->delete();
        return redirect()->route('admin.modules.index')->with('success', 'Module deleted successfully.');
    }

    private function generateProgramCode(string $name): string
    {
        preg_match_all('/\b\w/', $name, $matches);
        $acronym = implode('', $matches[0]);
        $originalAcronym = strtoupper($acronym);
        $finalAcronym = $originalAcronym;
        $counter = 2;
        while (Program::where('code', $finalAcronym)->exists()) {
            $finalAcronym = $originalAcronym . $counter;
            $counter++;
        }
        return $finalAcronym;
    }
}