<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Department;
use App\Models\Course;
use App\Models\Student;
use App\Models\Document;
use App\Models\ActivityLog;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Create Departments
        $cse = Department::firstOrCreate(
            ['code' => 'CSE'],
            ['name' => 'Computer Science & Engineering', 'description' => 'Department of Computing, AI and Software Systems']
        );

        $it = Department::firstOrCreate(
            ['code' => 'IT'],
            ['name' => 'Information Technology', 'description' => 'Department of Information Infrastructure and Cloud Systems']
        );

        $me = Department::firstOrCreate(
            ['code' => 'ME'],
            ['name' => 'Mechanical Engineering', 'description' => 'Department of Design, Robotics and Thermal Systems']
        );

        $ece = Department::firstOrCreate(
            ['code' => 'ECE'],
            ['name' => 'Electronics & Communication Engineering', 'description' => 'Embedded Systems, VLSI and Communications']
        );

        $ce = Department::firstOrCreate(
            ['code' => 'CE'],
            ['name' => 'Civil Engineering', 'description' => 'Structural, Environmental and Construction Engineering']
        );

        $mba = Department::firstOrCreate(
            ['code' => 'DOMS'],
            ['name' => 'Department of Management Studies', 'description' => 'Business, Marketing, Finance and HR Analytics']
        );

        $pharm = Department::firstOrCreate(
            ['code' => 'PHARM'],
            ['name' => 'Faculty of Pharmacy', 'description' => 'Pharmaceutical Science, Clinical Research and Drug Discovery']
        );

        $law = Department::firstOrCreate(
            ['code' => 'LAW'],
            ['name' => 'Faculty of Law', 'description' => 'Corporate Law, Constitutional Law and Judicial Sciences']
        );

        $sci = Department::firstOrCreate(
            ['code' => 'SCI'],
            ['name' => 'Department of Science & Research', 'description' => 'Applied Chemistry, Microbiology and Data Science']
        );

        // 2. Create Default Users (Admin, Staff, Employee/Faculty, Student)
        $admin = User::firstOrCreate(
            ['email' => 'admin@studentdms.com'],
            [
                'name' => 'System Administrator',
                'password' => Hash::make('password123'),
                'role' => 'admin',
                'employee_id' => 'EMP-2026-0001',
                'designation' => 'Director of Admissions & Records',
                'department_id' => $cse->id,
                'phone' => '+91 9876543210',
                'status' => 'active',
            ]
        );

        $faculty1 = User::firstOrCreate(
            ['email' => 'faculty@studentdms.com'],
            [
                'name' => 'Prof. Rajesh Trivedi (Faculty)',
                'password' => Hash::make('password123'),
                'role' => 'faculty',
                'employee_id' => 'EMP-2026-0101',
                'designation' => 'Professor & Head of Department',
                'department_id' => $cse->id,
                'phone' => '+91 9876543213',
                'status' => 'active',
            ]
        );

        $studentUser = User::firstOrCreate(
            ['email' => 'student@studentdms.com'],
            [
                'name' => 'Aarav Sharma (Student)',
                'password' => Hash::make('password123'),
                'role' => 'student',
                'student_id' => '130947',
                'phone' => '+91 9876540001',
                'status' => 'active',
            ]
        );

        $faculty2 = User::firstOrCreate(
            ['email' => 'rahul.sharma@studentdms.com'],
            [
                'name' => 'Dr. Rahul Sharma (Faculty)',
                'password' => Hash::make('password123'),
                'role' => 'faculty',
                'employee_id' => 'EMP-2026-0003',
                'designation' => 'Associate Professor & Academic Coordinator',
                'department_id' => $cse->id,
                'phone' => '+91 9876543212',
                'status' => 'active',
            ]
        );

        // 3. Create Comprehensive Course Options
        $courses = [
            // Computer Science
            ['dept' => $cse, 'code' => 'BTECH-CSE', 'name' => 'B.Tech Computer Science & Engineering', 'years' => 4, 'sems' => 8],
            ['dept' => $cse, 'code' => 'BTECH-AI', 'name' => 'B.Tech Artificial Intelligence & Machine Learning', 'years' => 4, 'sems' => 8],
            ['dept' => $cse, 'code' => 'BTECH-CYBER', 'name' => 'B.Tech Cybersecurity & Cloud Computing', 'years' => 4, 'sems' => 8],
            ['dept' => $cse, 'code' => 'MTECH-SE', 'name' => 'M.Tech Software Engineering', 'years' => 2, 'sems' => 4],
            // Information Technology
            ['dept' => $it, 'code' => 'BTECH-IT', 'name' => 'B.Tech Information Technology', 'years' => 4, 'sems' => 8],
            ['dept' => $it, 'code' => 'BCA', 'name' => 'Bachelor of Computer Applications (BCA)', 'years' => 3, 'sems' => 6],
            ['dept' => $it, 'code' => 'MCA', 'name' => 'Master of Computer Applications (MCA)', 'years' => 2, 'sems' => 4],
            // Mechanical Engineering
            ['dept' => $me, 'code' => 'BTECH-ME', 'name' => 'B.Tech Mechanical Engineering', 'years' => 4, 'sems' => 8],
            ['dept' => $me, 'code' => 'BTECH-ROBOT', 'name' => 'B.Tech Robotics & Industrial Automation', 'years' => 4, 'sems' => 8],
            // Electronics
            ['dept' => $ece, 'code' => 'BTECH-ECE', 'name' => 'B.Tech Electronics & Communication', 'years' => 4, 'sems' => 8],
            ['dept' => $ece, 'code' => 'BTECH-VLSI', 'name' => 'B.Tech VLSI Design & Embedded Systems', 'years' => 4, 'sems' => 8],
            // Civil
            ['dept' => $ce, 'code' => 'BTECH-CE', 'name' => 'B.Tech Civil Engineering', 'years' => 4, 'sems' => 8],
            // Management
            ['dept' => $mba, 'code' => 'BBA', 'name' => 'Bachelor of Business Administration (BBA)', 'years' => 3, 'sems' => 6],
            ['dept' => $mba, 'code' => 'MBA-FIN', 'name' => 'Master of Business Administration (Finance & Analytics)', 'years' => 2, 'sems' => 4],
            ['dept' => $mba, 'code' => 'MBA-MKT', 'name' => 'Master of Business Administration (Marketing & HR)', 'years' => 2, 'sems' => 4],
            // Pharmacy
            ['dept' => $pharm, 'code' => 'BPHARM', 'name' => 'Bachelor of Pharmacy (B.Pharm)', 'years' => 4, 'sems' => 8],
            ['dept' => $pharm, 'code' => 'PHARMD', 'name' => 'Doctor of Pharmacy (Pharm.D)', 'years' => 6, 'sems' => 12],
            // Law
            ['dept' => $law, 'code' => 'BALLB', 'name' => 'BA LL.B (Honours)', 'years' => 5, 'sems' => 10],
            ['dept' => $law, 'code' => 'BCOMLLB', 'name' => 'B.Com LL.B (Honours)', 'years' => 5, 'sems' => 10],
            // Science
            ['dept' => $sci, 'code' => 'BSC-CHEM', 'name' => 'B.Sc. Chemistry & Analytical Science', 'years' => 3, 'sems' => 6],
            ['dept' => $sci, 'code' => 'MSC-DS', 'name' => 'M.Sc. Data Science & Big Data Analytics', 'years' => 2, 'sems' => 4],
        ];

        $createdCourses = [];
        foreach ($courses as $c) {
            $createdCourses[$c['code']] = Course::firstOrCreate(
                ['code' => $c['code']],
                [
                    'department_id' => $c['dept']->id,
                    'name' => $c['name'],
                    'duration_years' => $c['years'],
                    'semesters_count' => $c['sems'],
                    'description' => "Official curriculum for {$c['name']}."
                ]
            );
        }

        // 4. Create Sample Storage Files
        $samplePdfContent = "%PDF-1.4\n1 0 obj<</Type/Catalog/Pages 2 0 R>>endobj\n2 0 obj<</Type/Pages/Kids[3 0 R]/Count 1>>endobj\n3 0 obj<</Type/Page/MediaBox[0 0 612 792]/Parent 2 0 R/Resources<<>>>>endobj\nxref\n0 4\n0000000000 65535 f\n0000000009 00000 n\n0000000052 00000 n\n0000000101 00000 n\ntrailer<</Size 4/Root 1 0 R>>\nstartxref\n178\n%%EOF";
        Storage::disk('public')->put('documents/samples/sample_doc.pdf', $samplePdfContent);

        if (function_exists('imagecreatetruecolor')) {
            $img = imagecreatetruecolor(600, 400);
            $bgColor = imagecolorallocate($img, 30, 144, 255);
            $textColor = imagecolorallocate($img, 255, 255, 255);
            imagefilledrectangle($img, 0, 0, 600, 400, $bgColor);
            imagestring($img, 5, 180, 190, "Verified Student Document", $textColor);
            ob_start();
            imagepng($img);
            $imageBytes = ob_get_clean();
            imagedestroy($img);
            Storage::disk('public')->put('documents/samples/sample_id.png', $imageBytes);
        }

        // 5. Create Sample Students with 6-digit numeric Student IDs (e.g. 130947, 130948, 130949...)
        $studentsData = [
            [
                'student_id' => '130947',
                'enrollment_number' => '92200103001',
                'full_name' => 'Aarav Sharma',
                'email' => 'aarav.sharma@example.com',
                'mobile_number' => '9876540001',
                'date_of_birth' => '2004-03-15',
                'gender' => 'Male',
                'address' => '42 Park Street, Indiranagar, Bengaluru, Karnataka - 560038',
                'department_id' => $cse->id,
                'course_id' => $createdCourses['BTECH-CSE']->id,
                'semester' => 4,
                'admission_date' => '2024-08-01',
            ],
            [
                'student_id' => '130948',
                'enrollment_number' => '92200103002',
                'full_name' => 'Priya Patel',
                'email' => 'priya.patel@example.com',
                'mobile_number' => '9876540002',
                'date_of_birth' => '2005-07-22',
                'gender' => 'Female',
                'address' => '102 Sunrise Heights, Vastrapur, Ahmedabad, Gujarat - 380015',
                'department_id' => $cse->id,
                'course_id' => $createdCourses['BTECH-AI']->id,
                'semester' => 2,
                'admission_date' => '2025-08-10',
            ],
            [
                'student_id' => '130949',
                'enrollment_number' => '92200103003',
                'full_name' => 'Rohan Mukherjee',
                'email' => 'rohan.mukherjee@example.com',
                'mobile_number' => '9876540003',
                'date_of_birth' => '2003-11-09',
                'gender' => 'Male',
                'address' => '78 Southern Avenue, Lake Gardens, Kolkata, West Bengal - 700029',
                'department_id' => $it->id,
                'course_id' => $createdCourses['BTECH-IT']->id,
                'semester' => 6,
                'admission_date' => '2023-08-05',
            ],
            [
                'student_id' => '130950',
                'enrollment_number' => '92200103004',
                'full_name' => 'Ananya Iyer',
                'email' => 'ananya.iyer@example.com',
                'mobile_number' => '9876540004',
                'date_of_birth' => '2002-05-18',
                'gender' => 'Female',
                'address' => '15 Anna Salai, T. Nagar, Chennai, Tamil Nadu - 600017',
                'department_id' => $mba->id,
                'course_id' => $createdCourses['MBA-FIN']->id,
                'semester' => 3,
                'admission_date' => '2024-07-20',
            ],
            [
                'student_id' => '130951',
                'enrollment_number' => '92200103005',
                'full_name' => 'Vikramaditya Singh',
                'email' => 'vikram.singh@example.com',
                'mobile_number' => '9876540005',
                'date_of_birth' => '2004-09-30',
                'gender' => 'Male',
                'address' => '204 Malviya Nagar, Jaipur, Rajasthan - 302017',
                'department_id' => $me->id,
                'course_id' => $createdCourses['BTECH-ME']->id,
                'semester' => 4,
                'admission_date' => '2024-08-12',
            ],
            [
                'student_id' => '130952',
                'enrollment_number' => '92200103006',
                'full_name' => 'Sneha Kulkarni',
                'email' => 'sneha.kulkarni@example.com',
                'mobile_number' => '9876540006',
                'date_of_birth' => '2005-01-14',
                'gender' => 'Female',
                'address' => '55 FC Road, Shivajinagar, Pune, Maharashtra - 411005',
                'department_id' => $ece->id,
                'course_id' => $createdCourses['BTECH-ECE']->id,
                'semester' => 1,
                'admission_date' => '2026-08-01',
            ],
        ];

        foreach ($studentsData as $sData) {
            $student = Student::where('enrollment_number', $sData['enrollment_number'])
                ->orWhere('email', $sData['email'])
                ->first();

            if ($student) {
                \Illuminate\Support\Facades\DB::table('students')
                    ->where('id', $student->id)
                    ->update(array_merge($sData, ['updated_at' => now()]));
                $student->refresh();
            } else {
                $studentId = \Illuminate\Support\Facades\DB::table('students')->insertGetId(
                    array_merge($sData, ['created_at' => now(), 'updated_at' => now()])
                );
                $student = Student::find($studentId);
            }

            // Add sample documents for student 130947
            if ($student->student_id === '130947') {
                Document::firstOrCreate(
                    ['student_id' => $student->id, 'document_type' => 'Aadhaar Card'],
                    [
                        'file_path' => 'documents/samples/sample_id.png',
                        'original_filename' => 'aadhaar_aarav_sharma.png',
                        'file_size' => 45200,
                        'mime_type' => 'image/png',
                        'verification_status' => 'approved',
                        'admin_remarks' => 'Verified with official UIDAI database record.',
                        'uploaded_by' => $staff->id,
                        'verified_by' => $admin->id,
                        'verified_at' => now()->subDays(10),
                    ]
                );

                Document::firstOrCreate(
                    ['student_id' => $student->id, 'document_type' => '10th Marksheet'],
                    [
                        'file_path' => 'documents/samples/sample_doc.pdf',
                        'original_filename' => 'class_10th_marksheet.pdf',
                        'file_size' => 125000,
                        'mime_type' => 'application/pdf',
                        'verification_status' => 'approved',
                        'admin_remarks' => 'Scanned copy authentic and legible.',
                        'uploaded_by' => $staff->id,
                        'verified_by' => $admin->id,
                        'verified_at' => now()->subDays(8),
                    ]
                );

                Document::firstOrCreate(
                    ['student_id' => $student->id, 'document_type' => 'Transfer Certificate'],
                    [
                        'file_path' => 'documents/samples/sample_doc.pdf',
                        'original_filename' => 'transfer_certificate_inter.pdf',
                        'file_size' => 88400,
                        'mime_type' => 'application/pdf',
                        'verification_status' => 'pending',
                        'uploaded_by' => $staff->id,
                    ]
                );
            } elseif ($student->student_id === '130948') {
                Document::firstOrCreate(
                    ['student_id' => $student->id, 'document_type' => 'PAN Card'],
                    [
                        'file_path' => 'documents/samples/sample_id.png',
                        'original_filename' => 'pan_card_priya.png',
                        'file_size' => 41200,
                        'mime_type' => 'image/png',
                        'verification_status' => 'approved',
                        'admin_remarks' => 'Valid PAN verified.',
                        'uploaded_by' => $staff->id,
                        'verified_by' => $admin->id,
                        'verified_at' => now()->subDays(5),
                    ]
                );

                Document::firstOrCreate(
                    ['student_id' => $student->id, 'document_type' => '12th Marksheet'],
                    [
                        'file_path' => 'documents/samples/sample_doc.pdf',
                        'original_filename' => '12th_board_marksheet.pdf',
                        'file_size' => 112000,
                        'mime_type' => 'application/pdf',
                        'verification_status' => 'rejected',
                        'admin_remarks' => 'Marksheet scan is blurred and principal stamp is cut off. Please re-upload high resolution scan.',
                        'uploaded_by' => $staff->id,
                        'verified_by' => $admin->id,
                        'verified_at' => now()->subDays(2),
                    ]
                );
            } elseif ($student->student_id === '130949') {
                Document::firstOrCreate(
                    ['student_id' => $student->id, 'document_type' => 'Aadhaar Card'],
                    [
                        'file_path' => 'documents/samples/sample_id.png',
                        'original_filename' => 'aadhaar_rohan.png',
                        'file_size' => 38900,
                        'mime_type' => 'image/png',
                        'verification_status' => 'pending',
                        'uploaded_by' => $staff2->id,
                    ]
                );
            }
        }

        // 6. Activity log
        ActivityLog::firstOrCreate(
            ['description' => 'System initialized with default roles, departments, courses and sample records.'],
            [
                'user_id' => $admin->id,
                'action' => 'SYSTEM_INIT',
                'model_type' => null,
                'model_id' => null,
                'ip_address' => '127.0.0.1',
                'created_at' => now()->subDays(12),
            ]
        );
    }
}
