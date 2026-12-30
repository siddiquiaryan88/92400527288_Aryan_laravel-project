<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Department;
use App\Models\Document;
use App\Models\Student;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class StudentDocumentManagementTest extends TestCase
{
    protected User $admin;
    protected User $staff;
    protected Department $department;
    protected Course $course;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::where('role', 'admin')->first() ?? User::factory()->create(['role' => 'admin', 'status' => 'active']);
        $this->staff = User::whereIn('role', ['faculty', 'staff'])->first() ?? User::factory()->create(['role' => 'faculty', 'status' => 'active']);
        $this->department = Department::first();
        $this->course = Course::first();
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $response = $this->get('/dashboard');
        $response->assertRedirect('/login');
    }

    public function test_user_can_login_with_valid_credentials(): void
    {
        $response = $this->post('/login', [
            'email' => $this->admin->email,
            'password' => 'password123',
        ]);

        $response->assertRedirect('/dashboard');
        $this->assertAuthenticatedAs($this->admin);
    }

    public function test_admin_can_view_dashboard_with_statistics(): void
    {
        $response = $this->actingAs($this->admin)->get('/dashboard');
        $response->assertStatus(200);
        $response->assertSee('Total Students');
        $response->assertSee('Total Documents');
        $response->assertSee('Verified Documents');
    }

    public function test_can_view_students_list_and_search(): void
    {
        $response = $this->actingAs($this->admin)->get('/students');
        $response->assertStatus(200);
        $response->assertSee('Students Directory');

        // Test search
        $student = Student::first();
        $searchResponse = $this->actingAs($this->admin)->get('/students?search=' . urlencode($student->full_name));
        $searchResponse->assertStatus(200);
        $searchResponse->assertSee($student->student_id);
    }

    public function test_can_create_student_with_auto_generated_id(): void
    {
        Storage::fake('public');

        $email = 'test.student.' . time() . '@example.com';
        $response = $this->actingAs($this->staff)->post('/students', [
            'full_name' => 'Kavita Krishnan',
            'email' => $email,
            'mobile_number' => '9988776655',
            'date_of_birth' => '2004-06-15',
            'gender' => 'Female',
            'address' => '12 Gandhi Marg, New Delhi',
            'department_id' => $this->department->id,
            'course_id' => $this->course->id,
            'semester' => 1,
            'admission_date' => '2026-08-01',
            'profile_photo' => UploadedFile::fake()->image('kavita.jpg', 200, 200),
        ]);

        $student = Student::where('email', $email)->first();
        $this->assertNotNull($student);
        $this->assertMatchesRegularExpression('/^[0-9]{6}$/', $student->student_id);
        $response->assertRedirect(route('students.show', $student));
    }

    public function test_can_upload_and_verify_document(): void
    {
        Storage::fake('public');
        $student = Student::first();

        // 1. Staff uploads document
        $file = UploadedFile::fake()->create('marksheet_10th.pdf', 500, 'application/pdf');
        $uploadResponse = $this->actingAs($this->staff)->post('/documents', [
            'student_id' => $student->id,
            'document_type' => '10th Marksheet',
            'document_file' => $file,
        ]);
        $uploadResponse->assertSessionHas('success');

        $doc = Document::where('student_id', $student->id)
            ->where('document_type', '10th Marksheet')
            ->latest()
            ->first();

        $this->assertNotNull($doc);
        $this->assertEquals('pending', $doc->verification_status);

        // 2. Admin verifies document (Approves)
        $verifyResponse = $this->actingAs($this->admin)->post("/documents/{$doc->id}/verify", [
            'verification_status' => 'approved',
            'admin_remarks' => 'Verified with national database.',
        ]);
        $verifyResponse->assertSessionHas('success');

        $doc->refresh();
        $this->assertEquals('approved', $doc->verification_status);
        $this->assertEquals($this->admin->id, $doc->verified_by);

        // 3. Admin rejects document with remark
        $rejectResponse = $this->actingAs($this->admin)->post("/documents/{$doc->id}/verify", [
            'verification_status' => 'rejected',
            'admin_remarks' => 'Re-uploaded scan requires school seal.',
        ]);
        $rejectResponse->assertSessionHas('success');

        $doc->refresh();
        $this->assertEquals('rejected', $doc->verification_status);
        $this->assertEquals('Re-uploaded scan requires school seal.', $doc->admin_remarks);
    }

    public function test_student_export_excel_csv(): void
    {
        $response = $this->actingAs($this->admin)->get('/students/export/excel');
        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'text/csv; charset=utf-8');
    }

    public function test_staff_cannot_delete_students_or_access_staff_management(): void
    {
        $student = Student::first();

        // Staff attempting to delete student should be forbidden (403)
        $deleteResponse = $this->actingAs($this->staff)->delete("/students/{$student->id}");
        $deleteResponse->assertStatus(403);

        // Staff attempting to access staff management should be forbidden (403)
        $staffIndexResponse = $this->actingAs($this->staff)->get('/staff');
        $staffIndexResponse->assertStatus(403);
    }

    public function test_student_has_separate_student_id_and_enrollment_number(): void
    {
        Storage::fake('public');
        $randSuffix = rand(1000, 9999);
        $email = 'distinct.ids.' . time() . '.' . $randSuffix . '@example.com';
        $explicitEnrollment = '9' . date('y') . '0010' . $randSuffix;

        $response = $this->actingAs($this->staff)->post('/students', [
            'enrollment_number' => $explicitEnrollment,
            'full_name' => 'Meera Nair ' . $randSuffix,
            'email' => $email,
            'mobile_number' => '987654' . $randSuffix,
            'date_of_birth' => '2004-10-10',
            'gender' => 'Female',
            'department_id' => $this->department->id,
            'course_id' => $this->course->id,
            'semester' => 2,
            'admission_date' => '2026-08-01',
        ]);

        $response->assertSessionHasNoErrors();
        $student = Student::where('email', $email)->first();
        $this->assertNotNull($student);
        // Student ID must be automatically generated 6-digit numeric string (e.g. 130947)
        $this->assertMatchesRegularExpression('/^[0-9]{6}$/', $student->student_id);
        $this->assertEquals($explicitEnrollment, $student->enrollment_number);

        // 2. Search by enrollment number and 6-digit student ID
        $searchResponse = $this->actingAs($this->admin)->get('/students?search=' . $student->student_id);
        $searchResponse->assertStatus(200);
        $searchResponse->assertSee($student->student_id);

        // 3. View student show page has both IDs
        $showResponse = $this->actingAs($this->admin)->get('/students/' . $student->id);
        $showResponse->assertStatus(200);
        $showResponse->assertSee($student->student_id);
        $showResponse->assertSee($explicitEnrollment);

        // 4. Student ID must not be manually editable on update
        $originalId = $student->student_id;
        $this->actingAs($this->staff)->put('/students/' . $student->id, [
            'student_id' => '999999',
            'full_name' => 'Meera Nair Modified',
            'email' => $email,
            'mobile_number' => '987654' . $randSuffix,
            'date_of_birth' => '2004-10-10',
            'gender' => 'Female',
            'department_id' => $this->department->id,
            'course_id' => $this->course->id,
            'semester' => 3,
            'admission_date' => '2026-08-01',
        ]);
        $student->refresh();
        $this->assertEquals($originalId, $student->student_id);
    }

    public function test_can_create_employee_with_distinct_employee_id_and_department(): void
    {
        $randSuffix = rand(1000, 9999);
        $email = 'faculty.test.' . time() . '.' . $randSuffix . '@studentdms.com';
        $empId = 'EMP-' . date('Y') . '-' . $randSuffix;

        $response = $this->actingAs($this->admin)->post('/staff', [
            'name' => 'Dr. Sunita Deshmukh ' . $randSuffix,
            'email' => $email,
            'employee_id' => $empId,
            'role' => 'employee',
            'department_id' => $this->department->id,
            'designation' => 'Associate Professor',
            'phone' => '+91 9123456789',
            'status' => 'active',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertSessionHas('success');
        $employee = User::where('email', $email)->first();
        $this->assertNotNull($employee);
        $this->assertEquals('faculty', $employee->role);
        $this->assertTrue($employee->isFaculty());
        $this->assertEquals($empId, $employee->employee_id);
        $this->assertEquals('Associate Professor', $employee->designation);
        $this->assertEquals($this->department->id, $employee->department_id);

        // Search staff by employee_id
        $searchResponse = $this->actingAs($this->admin)->get('/staff?search=' . $empId);
        $searchResponse->assertStatus(200);
        $searchResponse->assertSee($empId);
    }

    public function test_student_can_only_access_own_profile_and_cannot_create_or_edit(): void
    {
        $studentRecord = Student::first();
        $this->assertNotNull($studentRecord);

        // Find or create user corresponding to this student
        $studentUser = User::where('student_id', $studentRecord->student_id)->first();
        if (! $studentUser) {
            $studentUser = User::create([
                'name' => $studentRecord->full_name,
                'email' => 'student.portal.' . time() . '@example.com',
                'password' => \Illuminate\Support\Facades\Hash::make('password123'),
                'role' => 'student',
                'student_id' => $studentRecord->student_id,
                'status' => 'active',
            ]);
        }

        // 1. Student can access their own profile
        $ownResponse = $this->actingAs($studentUser)->get("/students/{$studentRecord->id}");
        $ownResponse->assertStatus(200);
        $ownResponse->assertSee($studentRecord->student_id);

        // 2. Student cannot access other students' profiles (create dummy student)
        $otherStudent = Student::where('id', '!=', $studentRecord->id)->first();
        if ($otherStudent) {
            $otherResponse = $this->actingAs($studentUser)->get("/students/{$otherStudent->id}");
            $otherResponse->assertStatus(403);
        }

        // 3. Student cannot access directory / gets redirected to own profile
        $indexResponse = $this->actingAs($studentUser)->get('/students');
        $indexResponse->assertRedirect(route('students.show', $studentRecord));

        // 4. Student cannot access student creation form
        $createResponse = $this->actingAs($studentUser)->get('/students/create');
        $createResponse->assertStatus(403);

        // 5. Student cannot store/add any student record
        $storeResponse = $this->actingAs($studentUser)->post('/students', [
            'full_name' => 'Hacker Student',
            'email' => 'hacker@example.com',
            'mobile_number' => '9999999999',
            'date_of_birth' => '2004-01-01',
            'gender' => 'Male',
            'department_id' => $this->department->id,
            'course_id' => $this->course->id,
            'semester' => 1,
            'admission_date' => '2026-08-01',
        ]);
        $storeResponse->assertStatus(403);

        // 6. Student cannot access edit form
        $editResponse = $this->actingAs($studentUser)->get("/students/{$studentRecord->id}/edit");
        $editResponse->assertStatus(403);

        // 7. Student cannot update any student record
        $updateResponse = $this->actingAs($studentUser)->put("/students/{$studentRecord->id}", [
            'full_name' => 'Attempted Change',
        ]);
        $updateResponse->assertStatus(403);
    }

    public function test_forgot_password_reset_workflow(): void
    {
        $studentUser = User::where('role', 'student')->first();
        $this->assertNotNull($studentUser);

        // 1. Access forgot-password view
        $formResponse = $this->get('/forgot-password');
        $formResponse->assertStatus(200);
        $formResponse->assertSee('PASSWORD RECOVERY');

        // 2. Attempt with invalid ID
        $failResponse = $this->post('/forgot-password', [
            'email' => $studentUser->email,
            'identifier' => 'WRONG-ID-999',
            'password' => 'newpassword123',
            'password_confirmation' => 'newpassword123',
        ]);
        $failResponse->assertSessionHasErrors(['identifier']);

        // 3. Attempt with correct email & student_id
        $validIdentifier = $studentUser->student_id ?: $studentUser->student?->student_id;
        if ($validIdentifier) {
            $successResponse = $this->post('/forgot-password', [
                'email' => $studentUser->email,
                'identifier' => $validIdentifier,
                'password' => 'newsecretpass123',
                'password_confirmation' => 'newsecretpass123',
            ]);

            $successResponse->assertRedirect('/login');
            $successResponse->assertSessionHas('success');

            // Verify login with new password
            $loginResponse = $this->post('/login', [
                'email' => $studentUser->email,
                'password' => 'newsecretpass123',
            ]);
            $loginResponse->assertRedirect('/dashboard');
        }
    }
}
