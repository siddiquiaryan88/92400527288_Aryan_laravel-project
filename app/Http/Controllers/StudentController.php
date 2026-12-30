<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreStudentRequest;
use App\Http\Requests\UpdateStudentRequest;
use App\Models\ActivityLog;
use App\Models\Course;
use App\Models\Department;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        // Students can only access their own profile, not browse other students
        if ($user && $user->isStudent()) {
            $student = $user->student;
            if ($student) {
                return redirect()->route('students.show', $student);
            }
            return redirect()->route('dashboard')->with('error', 'Your student record has not been configured yet.');
        }

        $query = Student::with(['department', 'course', 'documents']);

        // Search by keyword (Name, Student ID, Email, Phone)
        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                  ->orWhere('student_id', 'like', "%{$search}%")
                  ->orWhere('enrollment_number', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('mobile_number', 'like', "%{$search}%");
            });
        }

        // Filter by Department
        if ($deptId = $request->input('department_id')) {
            $query->where('department_id', $deptId);
        }

        // Filter by Course
        if ($courseId = $request->input('course_id')) {
            $query->where('course_id', $courseId);
        }

        // Filter by Semester
        if ($semester = $request->input('semester')) {
            $query->where('semester', $semester);
        }

        // Filter by Gender
        if ($gender = $request->input('gender')) {
            $query->where('gender', $gender);
        }

        // Filter by Admission Date Range
        if ($fromDate = $request->input('date_from')) {
            $query->whereDate('admission_date', '>=', $fromDate);
        }
        if ($toDate = $request->input('date_to')) {
            $query->whereDate('admission_date', '<=', $toDate);
        }

        // Filter by Document Verification Status
        if ($docStatus = $request->input('doc_status')) {
            if ($docStatus === 'has_pending') {
                $query->whereHas('documents', function ($q) {
                    $q->where('verification_status', 'pending');
                });
            } elseif ($docStatus === 'all_approved') {
                $query->whereHas('documents')
                    ->whereDoesntHave('documents', function ($q) {
                        $q->where('verification_status', '!=', 'approved');
                    });
            } elseif ($docStatus === 'has_rejected') {
                $query->whereHas('documents', function ($q) {
                    $q->where('verification_status', 'rejected');
                });
            } elseif ($docStatus === 'no_documents') {
                $query->doesntHave('documents');
            }
        }

        // Sorting
        $sortBy = $request->input('sort_by', 'created_at');
        $sortOrder = $request->input('sort_order', 'desc');
        $allowedSorts = ['full_name', 'student_id', 'admission_date', 'created_at', 'semester'];
        if (in_array($sortBy, $allowedSorts)) {
            $query->orderBy($sortBy, $sortOrder === 'asc' ? 'asc' : 'desc');
        } else {
            $query->latest();
        }

        $students = $query->paginate(10)->withQueryString();

        $departments = Department::orderBy('name')->get();
        $courses = Course::orderBy('name')->get();

        return view('students.index', compact('students', 'departments', 'courses'));
    }

    public function create()
    {
        // Students cannot add student profiles
        if (auth()->user()->isStudent()) {
            abort(403, 'Students are not authorized to create student profiles. Profiles must be created by an Administrator.');
        }

        $departments = Department::orderBy('name')->get();
        $courses = Course::with('department')->orderBy('name')->get();

        return view('students.create', compact('departments', 'courses'));
    }

    public function store(StoreStudentRequest $request)
    {
        // Students cannot add student profiles
        if (auth()->user()->isStudent()) {
            abort(403, 'Students are not authorized to create student profiles. Profiles must be created by an Administrator.');
        }

        $validated = $request->validated();

        // Student ID is auto-generated (unique 6-digit numeric) and cannot be manually edited
        unset($validated['student_id']);
        $validated['student_id'] = Student::generateUniqueStudentId();

        // Handle profile photo upload
        if ($request->hasFile('profile_photo')) {
            $file = $request->file('profile_photo');
            $filename = 'student_' . time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('students/photos', $filename, 'public');
            $validated['profile_photo'] = $path;
        }

        $student = Student::create($validated);

        ActivityLog::log(
            'STUDENT_CREATED',
            "Created student record for {$student->full_name} ({$student->student_id}).",
            $student
        );

        return redirect()->route('students.show', $student)
            ->with('success', "Student {$student->full_name} ({$student->student_id}) registered successfully.");
    }

    public function show(Student $student)
    {
        $user = auth()->user();

        // Students can only access their own profile
        if ($user->isStudent()) {
            $myStudent = $user->student;
            if (!$myStudent || $myStudent->id !== $student->id) {
                abort(403, 'Unauthorized access. Students can only view their own profile and documents.');
            }
        }

        $student->load([
            'department',
            'course',
            'documents.uploader',
            'documents.verifier',
        ]);

        return view('students.show', compact('student'));
    }

    public function edit(Student $student)
    {
        // Students cannot edit student profiles
        if (auth()->user()->isStudent()) {
            abort(403, 'Students are not authorized to edit student profiles. Only administrators can modify academic records.');
        }

        $departments = Department::orderBy('name')->get();
        $courses = Course::with('department')->orderBy('name')->get();

        return view('students.edit', compact('student', 'departments', 'courses'));
    }

    public function update(UpdateStudentRequest $request, Student $student)
    {
        // Students cannot edit student profiles
        if (auth()->user()->isStudent()) {
            abort(403, 'Students are not authorized to edit student profiles. Only administrators can modify academic records.');
        }

        $validated = $request->validated();

        // Student ID must not be manually editable
        unset($validated['student_id']);

        // Handle photo upload and replace old
        if ($request->hasFile('profile_photo')) {
            if ($student->profile_photo && Storage::disk('public')->exists($student->profile_photo)) {
                Storage::disk('public')->delete($student->profile_photo);
            }

            $file = $request->file('profile_photo');
            $filename = 'student_' . time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('students/photos', $filename, 'public');
            $validated['profile_photo'] = $path;
        }

        $student->update($validated);

        ActivityLog::log(
            'STUDENT_UPDATED',
            "Updated student record for {$student->full_name} ({$student->student_id}).",
            $student
        );

        return redirect()->route('students.show', $student)
            ->with('success', "Student {$student->full_name} updated successfully.");
    }

    public function destroy(Student $student)
    {
        if (! auth()->user()->isAdmin()) {
            abort(403, 'Only administrators can delete student records.');
        }

        $studentName = $student->full_name;
        $studentId = $student->student_id;

        // Delete profile photo
        if ($student->profile_photo && Storage::disk('public')->exists($student->profile_photo)) {
            Storage::disk('public')->delete($student->profile_photo);
        }

        // Delete all student documents from storage
        foreach ($student->documents as $doc) {
            if ($doc->file_path && Storage::disk('public')->exists($doc->file_path)) {
                Storage::disk('public')->delete($doc->file_path);
            }
        }

        $student->delete();

        ActivityLog::log(
            'STUDENT_DELETED',
            "Deleted student record {$studentName} ({$studentId}) and associated documents."
        );

        return redirect()->route('students.index')
            ->with('success', "Student {$studentName} ({$studentId}) deleted successfully.");
    }

    public function exportExcel(Request $request): StreamedResponse
    {
        if (auth()->user()->isStudent()) {
            abort(403, 'Students are not authorized to export institutional directories.');
        }

        $students = Student::with(['department', 'course', 'documents'])->get();

        $filename = 'students_export_' . date('Y-m-d_His') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=utf-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        return response()->stream(function () use ($students) {
            $handle = fopen('php://output', 'w');

            // UTF-8 BOM for Microsoft Excel compatibility
            fprintf($handle, chr(0xEF).chr(0xBB).chr(0xBF));

            // Header row
            fputcsv($handle, [
                'Student ID',
                'Full Name',
                'Email',
                'Mobile Number',
                'Date of Birth',
                'Gender',
                'Department',
                'Course',
                'Semester',
                'Admission Date',
                'Address',
                'Total Documents',
                'Approved Documents',
                'Pending Documents',
                'Rejected Documents',
            ]);

            foreach ($students as $s) {
                fputcsv($handle, [
                    $s->student_id,
                    $s->full_name,
                    $s->email,
                    $s->mobile_number,
                    $s->date_of_birth ? $s->date_of_birth->format('Y-m-d') : '',
                    $s->gender,
                    $s->department->name ?? 'N/A',
                    $s->course->name ?? 'N/A',
                    'Semester ' . $s->semester,
                    $s->admission_date ? $s->admission_date->format('Y-m-d') : '',
                    $s->address,
                    $s->documents->count(),
                    $s->documents->where('verification_status', 'approved')->count(),
                    $s->documents->where('verification_status', 'pending')->count(),
                    $s->documents->where('verification_status', 'rejected')->count(),
                ]);
            }

            fclose($handle);
        }, 200, $headers);
    }

    public function exportPdf(Request $request)
    {
        if (auth()->user()->isStudent()) {
            abort(403, 'Students are not authorized to export institutional rosters.');
        }

        $students = Student::with(['department', 'course', 'documents'])->get();

        return view('students.export_pdf', compact('students'));
    }

    public function printProfile(Student $student)
    {
        $user = auth()->user();

        // Students can only print their own profile
        if ($user->isStudent()) {
            $myStudent = $user->student;
            if (!$myStudent || $myStudent->id !== $student->id) {
                abort(403, 'Unauthorized access.');
            }
        }

        $student->load([
            'department',
            'course',
            'documents.uploader',
            'documents.verifier',
        ]);

        return view('students.print_profile', compact('student'));
    }
}
