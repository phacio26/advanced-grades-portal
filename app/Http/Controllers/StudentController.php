<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Grade;
use App\Models\Announcement; 
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Barryvdh\DomPDF\Facade\Pdf;

class StudentController extends Controller
{
    /**
     * Display the main student dashboard.
     */
    public function dashboard()
    {
        $registrationStatus = DB::table('settings')->where('key', 'registration_status')->value('value');
        $resultsStatus = DB::table('settings')->where('key', 'results_status')->value('value');
        $user = Auth::user()->load('program');
 
        $announcements = Announcement::where('is_published', true)->latest()->take(5)->get();
        // =======================================================

        // Pass the new 'announcements' variable to the view
        return view('student.dashboard', compact('registrationStatus', 'resultsStatus', 'user', 'announcements'));
    }

    /**
     * Show the dedicated examination results page with ALL grades.
     */
    public function showResults()
    {
        $user = Auth::user();
        $grades = $user->grades()->with('module')
                    ->orderBy('academic_year', 'desc')
                    ->orderBy('semester', 'desc')
                    ->get();
        
        $senateRecommendation = $this->generateSenateRecommendation($grades->where('score', '<', 50)->count(), $grades->count());

        return view('student.results', compact('grades', 'senateRecommendation'));
    }

    /**
     * Show the student's financial statement.
     */
    public function showFinancials()
    {
        $student = Auth::user();
        $transactions = $student->transactions()->get();
        $balance = $transactions->sum('debit') - $transactions->sum('credit');
        
        return view('student.financials', compact('transactions', 'balance'));
    }

    /**
     * Generate and download a PDF of ALL the student's results.
     */
    public function downloadResults()
    {
        $user = Auth::user();
        $grades = $user->grades()->with('module')
                    ->orderBy('academic_year', 'desc')
                    ->orderBy('semester', 'desc')
                    ->get();
        
        $failedCount = $grades->where('score', '<', 50)->count();
        $letterBody = ''; $footerNote = ''; $closingRemark = '';
        if ($grades->count() === 0) { $letterBody = "This document contains the full academic record. No results have been entered to date."; } 
        elseif ($failedCount === 0) {
            $letterBody = "Following the Senate meeting, the Senate has approved the University Examination Board's recommendation that you PASS your examinations and be allowed to PROCEED to the next level of your studies. Your grades were as follows:";
            $footerNote = "Kindly note that The University shall register you after having paid the tuition and accommodation fees accordingly. The University's Policy is no fees no registration.";
            $closingRemark = "Congratulations";
        } elseif ($failedCount <= 4) {
            $letterBody = "Following the Senate meeting, the Senate has approved the University Examination Board's recommendation regarding your examinations. Unfortunately, you did not meet the requirements to proceed. Your grades were as follows:";
            $footerNote = "Please consult the academic office for guidance on supplementation or repeating the course as per the Senate's recommendation.";
        } else {
            $letterBody = "Following the Senate meeting, the Senate has approved the University Examination Board's recommendation regarding your examinations. We regret to inform you that you have been withdrawn from your program of study. Your grades were as follows:";
            $footerNote = "You are advised to contact the admissions office to arrange for the collection of your personal documents.";
        }
        $averageScore = $grades->count() > 0 ? round($grades->avg('score')) : 0;
        foreach ($grades as $grade) { $grade->class = $this->getGradeClass($grade->score); }
        $pdf = PDF::loadView('student.results_pdf', [
            'user' => $user, 'grades' => $grades, 'averageScore' => $averageScore, 'averageClass' => $this->getGradeClass($averageScore),
            'letterBody' => $letterBody, 'footerNote' => $footerNote, 'closingRemark' => $closingRemark,
        ]);
        $fileName = 'MUST-Full-Transcript-' . Str::slug($user->name) . '.pdf';
        return $pdf->download($fileName);
    }
    
    private function getGradeClass(int $score): string { if ($score >= 75) return 'DS'; if ($score >= 70) return 'CR'; if ($score >= 50) return 'PS'; return 'FL'; }
    private function generateSenateRecommendation(int $failedCount, int $totalGradesCount): array { if ($totalGradesCount === 0) { return ['message' => 'Your academic results are not yet available for a Senate recommendation.', 'class' => 'alert-info']; } if ($failedCount === 0) { return ['message' => 'Pass and Proceed.', 'class' => 'alert-success']; } if ($failedCount <= 2) { return ['message' => 'Required to supplement in the module(s) you failed.', 'class' => 'alert-warning']; } if ($failedCount <= 4) { return ['message' => 'Required to repeat the course due to multiple failed modules.', 'class' => 'alert-danger']; } return ['message' => 'Proven untrainable and therefore withdrawn from the school.', 'class' => 'alert-danger font-weight-bold']; }
}