<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Department;
use App\Models\Document;
use App\Models\Student;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        // Dedicated Student Dashboard
        if ($user && $user->isStudent()) {
            $student = $user->student;

            if ($student) {
                $student->load(['department', 'course']);
                $documents = Document::where('student_id', $student->id)
                    ->with('verifier')
                    ->latest()
                    ->get();

                $totalDocuments = $documents->count();
                $verifiedDocuments = $documents->where('verification_status', 'approved')->count();
                $pendingDocuments = $documents->where('verification_status', 'pending')->count();
                $rejectedDocuments = $documents->where('verification_status', 'rejected')->count();
            } else {
                $documents = collect();
                $totalDocuments = 0;
                $verifiedDocuments = 0;
                $pendingDocuments = 0;
                $rejectedDocuments = 0;
            }

            $documentTypes = [
                '10th Marksheet',
                '12th Marksheet',
                'Transfer Certificate (TC)',
                'Migration Certificate',
                'Aadhaar Card / National ID',
                'Caste Certificate',
                'Income Certificate',
                'Entrance Exam Scorecard',
                'Previous Degree / Diploma',
                'Other Academic Document',
            ];

            return view('dashboard.student', compact(
                'student',
                'documents',
                'totalDocuments',
                'verifiedDocuments',
                'pendingDocuments',
                'rejectedDocuments',
                'documentTypes'
            ));
        }

        // Admin & Faculty Institutional Dashboard
        $totalStudents = Student::count();
        $totalDocuments = Document::count();
        $verifiedDocuments = Document::where('verification_status', 'approved')->count();
        $pendingDocuments = Document::where('verification_status', 'pending')->count();
        $rejectedDocuments = Document::where('verification_status', 'rejected')->count();
        $totalCourses = Course::count();
        $totalDepartments = Department::count();

        // Recent students
        $recentStudents = Student::with(['department', 'course'])
            ->latest()
            ->take(6)
            ->get();

        // Recent document uploads
        $recentDocuments = Document::with(['student', 'uploader'])
            ->latest()
            ->take(6)
            ->get();

        // Chart Data: Document Status Distribution
        $docStatusChart = [
            'labels' => ['Approved', 'Pending Verification', 'Rejected'],
            'data' => [$verifiedDocuments, $pendingDocuments, $rejectedDocuments],
            'colors' => ['#198754', '#ffc107', '#dc3545'],
        ];

        // Chart Data: Monthly admissions (last 6 months)
        $monthlyAdmissions = [];
        $monthLabels = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = Carbon::now()->subMonths($i);
            $monthLabel = $month->format('M Y');
            $monthLabels[] = $monthLabel;
            $count = Student::whereYear('admission_date', $month->year)
                ->whereMonth('admission_date', $month->month)
                ->count();
            $monthlyAdmissions[] = $count;
        }

        // Chart Data: Students per department
        $deptStudents = Department::withCount('students')
            ->having('students_count', '>', 0)
            ->orderByDesc('students_count')
            ->take(5)
            ->get();

        $deptChart = [
            'labels' => $deptStudents->pluck('code')->toArray(),
            'names' => $deptStudents->pluck('name')->toArray(),
            'data' => $deptStudents->pluck('students_count')->toArray(),
        ];

        return view('dashboard.index', compact(
            'totalStudents',
            'totalDocuments',
            'verifiedDocuments',
            'pendingDocuments',
            'rejectedDocuments',
            'totalCourses',
            'totalDepartments',
            'recentStudents',
            'recentDocuments',
            'docStatusChart',
            'monthLabels',
            'monthlyAdmissions',
            'deptChart'
        ));
    }
}
