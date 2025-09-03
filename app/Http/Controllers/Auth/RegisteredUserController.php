<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Program;
use App\Providers\RouteServiceProvider;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;
use Illuminate\Support\Str;

class RegisteredUserController extends Controller
{
    public function create(): View
    {
        return view('auth.register');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'first_name' => ['required', 'string', 'max:255'],
            'surname' => ['required', 'string', 'max:255'],
            'student_id' => ['required', 'string', 'max:255', 'unique:'.User::class],
            'profile_photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'], // <-- Image Validation
            'gender' => ['required', 'string'],
            'date_of_birth' => ['required', 'date'],
            'program_name' => ['required', 'string', 'max:255'],
            'admission_year' => ['required', 'integer', 'min:2000', 'max:' . date('Y')],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        // Handle the file upload
        $photoPath = null;
        if ($request->hasFile('profile_photo')) {
            $photoPath = $request->file('profile_photo')->store('profile-photos', 'public');
        }

        $program = Program::firstOrCreate(
            ['name' => $request->program_name],
            ['code' => $this->generateProgramCode($request->program_name)]
        );

        $user = User::create([
            'first_name' => $request->first_name,
            'surname' => $request->surname,
            'student_id' => $request->student_id,
            'profile_photo_path' => $photoPath,  
            'gender' => $request->gender,
            'date_of_birth' => $request->date_of_birth,
            'program_id' => $program->id,
            'admission_year' => $request->admission_year,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        event(new Registered($user));
        Auth::login($user);
        return redirect(RouteServiceProvider::HOME);
    }
    
    // ... generateProgramCode() method remains the same ...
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