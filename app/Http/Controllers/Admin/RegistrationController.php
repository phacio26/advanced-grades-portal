<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RegistrationController extends Controller
{
    public function index()
    {
        $status = DB::table('settings')->where('key', 'registration_status')->value('value');
        return view('admin.registration.control', compact('status'));
    }

    public function update(Request $request)
    {
        $request->validate(['status' => 'required|in:open,closed']);

        DB::table('settings')->where('key', 'registration_status')->update([
            'value' => $request->status,
            'updated_at' => now(),
        ]);

        return redirect()->route('admin.registration.control')
            ->with('success', 'Registration status has been updated successfully!');
    }
}