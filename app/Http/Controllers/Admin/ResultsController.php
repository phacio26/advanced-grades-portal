<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ResultsController extends Controller
{
    public function index()
    {
        $status = DB::table('settings')->where('key', 'results_status')->value('value');
        return view('admin.results.control', compact('status'));
    }

    public function update(Request $request)
    {
        $request->validate(['status' => 'required|in:published,hidden']);

        DB::table('settings')->where('key', 'results_status')->update([
            'value' => $request->status,
            'updated_at' => now(),
        ]);

        return redirect()->route('admin.results.control')
            ->with('success', 'Results status has been updated successfully!');
    }
}