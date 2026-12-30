<?php

use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DepartmentCourseController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;

// Public / Root Route
Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }
    return view('welcome');
})->name('home');

// Guest Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::get('/forgot-password', [AuthController::class, 'showForgotPasswordForm'])->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'resetForgotPassword'])->name('password.update');
});

// Authenticated Routes (Admin & Staff)
Route::middleware(['auth'])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // User Profile
    Route::get('/profile', [AuthController::class, 'showProfile'])->name('profile.show');
    Route::put('/profile', [AuthController::class, 'updateProfile'])->name('profile.update');
    Route::put('/profile/password', [AuthController::class, 'updatePassword'])->name('profile.password');

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Student Management (CRUD & Exports)
    Route::get('/students/export/excel', [StudentController::class, 'exportExcel'])->name('students.export.excel');
    Route::get('/students/export/pdf', [StudentController::class, 'exportPdf'])->name('students.export.pdf');
    Route::get('/students/{student}/print', [StudentController::class, 'printProfile'])->name('students.print');
    Route::resource('students', StudentController::class)->except(['destroy']);

    // Documents Management
    Route::get('/documents', [DocumentController::class, 'index'])->name('documents.index');
    Route::post('/documents', [DocumentController::class, 'store'])->name('documents.store');
    Route::get('/documents/{document}/view', [DocumentController::class, 'view'])->name('documents.view');
    Route::get('/documents/{document}/download', [DocumentController::class, 'download'])->name('documents.download');
    Route::post('/documents/{document}/replace', [DocumentController::class, 'replace'])->name('documents.replace');
    Route::delete('/documents/{document}', [DocumentController::class, 'destroy'])->name('documents.destroy');

    // Dynamic dropdown API
    Route::get('/api/departments/{department}/courses', [DepartmentCourseController::class, 'getCoursesByDepartment'])->name('api.department.courses');

    // Administrator Only Routes
    Route::middleware(['admin'])->group(function () {
        // Student Deletion (Admin only)
        Route::delete('/students/{student}', [StudentController::class, 'destroy'])->name('students.destroy');

        // Document Verification (Admin only)
        Route::post('/documents/{document}/verify', [DocumentController::class, 'verify'])->name('documents.verify');

        // Staff & User Management (Admin only)
        Route::resource('staff', StaffController::class);
        Route::post('/staff/{staff}/toggle-status', [StaffController::class, 'toggleStatus'])->name('staff.toggle-status');

        // Academic Departments & Courses Management (Admin only)
        Route::get('/academics', [DepartmentCourseController::class, 'index'])->name('academics.index');
        Route::post('/departments', [DepartmentCourseController::class, 'storeDepartment'])->name('departments.store');
        Route::put('/departments/{department}', [DepartmentCourseController::class, 'updateDepartment'])->name('departments.update');
        Route::delete('/departments/{department}', [DepartmentCourseController::class, 'destroyDepartment'])->name('departments.destroy');

        Route::post('/courses', [DepartmentCourseController::class, 'storeCourse'])->name('courses.store');
        Route::put('/courses/{course}', [DepartmentCourseController::class, 'updateCourse'])->name('courses.update');
        Route::delete('/courses/{course}', [DepartmentCourseController::class, 'destroyCourse'])->name('courses.destroy');

        // Activity Logs (Admin only)
        Route::get('/activity-logs', [ActivityLogController::class, 'index'])->name('activity-logs.index');
    });
});
