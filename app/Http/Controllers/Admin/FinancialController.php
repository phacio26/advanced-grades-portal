<?php

// FIX: Namespace separators must be backslashes (\), not hyphens (-).
namespace App\Http\Controllers\Admin;

// FIX: The path to the base Controller also uses backslashes.
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class FinancialController extends Controller
{
    /**
     * Display a paginated list of all students.
     */
    public function index(): View
    {
        $students = User::where('role', 'student')->orderBy('surname')->paginate(20);
        return view('admin.financials.index', compact('students'));
    }

    /**
     * Show the financial management page for a single student.
     */
    public function manage(User $student): View
    {
        // SUGGESTION: You can load the relationship directly as a property.
        // This is slightly cleaner than calling ->get().
        $transactions = $student->transactions;

        // Balance is calculated as Total Debits - Total Credits
        $balance = $transactions->sum('debit') - $transactions->sum('credit');
        
        return view('admin.financials.manage', compact('student', 'transactions', 'balance'));
    }

    /**
     * Store a new financial transaction for a student.
     */
    public function store(Request $request, User $student): RedirectResponse
    {
        $request->validate([
            'date' => 'required|date',
            'description' => 'required|string|max:255',
            'type' => 'required|in:DEBIT,CREDIT', // Type is expected in uppercase
            'amount' => 'required|numeric|min:0.01',
        ]);

        $student->transactions()->create([
            'date' => $request->date,
            'description' => $request->description,
            // FIX: The database column is likely 'debit' or 'credit' (lowercase).
            // We convert the request 'type' to lowercase to use as the array key.
            strtolower($request->type) => $request->amount,
        ]);

        return redirect()->route('admin.financials.manage', $student)->with('success', 'Transaction added successfully.');
    }

    /**
     * Delete a specific transaction.
     */
    public function destroy(Transaction $transaction): RedirectResponse
    {
        // Get the student before deleting the transaction to ensure we can redirect back.
        $student = $transaction->user;
        
        $transaction->delete();
        
        return redirect()->route('admin.financials.manage', $student)->with('success', 'Transaction deleted successfully.');
    }
}