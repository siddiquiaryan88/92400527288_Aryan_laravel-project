<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Course;
use App\Models\Department;
use Illuminate\Http\Request;

class DepartmentCourseController extends Controller
{
    public function index()
    {
        $departments = Department::withCount(['courses', 'students'])->orderBy('name')->get();
        $courses = Course::with(['department'])->withCount('students')->orderBy('name')->get();

        return view('academics.index', compact('departments', 'courses'));
    }

    public function storeDepartment(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:20', 'unique:departments,code'],
            'description' => ['nullable', 'string', 'max:500'],
        ]);

        $dept = Department::create($validated);

        ActivityLog::log('DEPARTMENT_CREATED', "Created department {$dept->name} ({$dept->code}).", $dept);

        return back()->with('success', "Department {$dept->name} created successfully.");
    }

    public function updateDepartment(Request $request, Department $department)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:20', 'unique:departments,code,' . $department->id],
            'description' => ['nullable', 'string', 'max:500'],
        ]);

        $department->update($validated);

        ActivityLog::log('DEPARTMENT_UPDATED', "Updated department {$department->name}.", $department);

        return back()->with('success', "Department updated successfully.");
    }

    public function destroyDepartment(Department $department)
    {
        if ($department->students()->exists()) {
            return back()->with('error', 'Cannot delete department with enrolled students.');
        }

        $name = $department->name;
        $department->delete();

        ActivityLog::log('DEPARTMENT_DELETED', "Deleted department {$name}.");

        return back()->with('success', "Department {$name} deleted successfully.");
    }

    public function storeCourse(Request $request)
    {
        $validated = $request->validate([
            'department_id' => ['required', 'exists:departments,id'],
            'name' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:30', 'unique:courses,code'],
            'duration_years' => ['required', 'integer', 'min:1', 'max:6'],
            'semesters_count' => ['required', 'integer', 'min:1', 'max:12'],
            'description' => ['nullable', 'string', 'max:500'],
        ]);

        $course = Course::create($validated);

        ActivityLog::log('COURSE_CREATED', "Created course {$course->name} ({$course->code}).", $course);

        return back()->with('success', "Course {$course->name} created successfully.");
    }

    public function updateCourse(Request $request, Course $course)
    {
        $validated = $request->validate([
            'department_id' => ['required', 'exists:departments,id'],
            'name' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:30', 'unique:courses,code,' . $course->id],
            'duration_years' => ['required', 'integer', 'min:1', 'max:6'],
            'semesters_count' => ['required', 'integer', 'min:1', 'max:12'],
            'description' => ['nullable', 'string', 'max:500'],
        ]);

        $course->update($validated);

        ActivityLog::log('COURSE_UPDATED', "Updated course {$course->name}.", $course);

        return back()->with('success', "Course updated successfully.");
    }

    public function destroyCourse(Course $course)
    {
        if ($course->students()->exists()) {
            return back()->with('error', 'Cannot delete course with enrolled students.');
        }

        $name = $course->name;
        $course->delete();

        ActivityLog::log('COURSE_DELETED', "Deleted course {$name}.");

        return back()->with('success', "Course {$name} deleted successfully.");
    }

    public function getCoursesByDepartment(Department $department)
    {
        $courses = $department->courses()->select('id', 'name', 'code', 'semesters_count')->get();
        return response()->json($courses);
    }
}
