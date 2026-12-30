<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Migrate all staff and employee roles strictly to faculty
        DB::table('users')
            ->whereIn('role', ['staff', 'employee'])
            ->update([
                'role' => 'faculty',
            ]);

        // Clean up any remaining designation / name relics
        DB::table('users')
            ->where('email', 'staff@studentdms.com')
            ->update([
                'name' => 'Admissions Coordinator (Faculty)',
                'designation' => 'Senior Admissions & Verification Faculty',
                'role' => 'faculty',
            ]);

        DB::table('users')
            ->where('email', 'rahul.sharma@studentdms.com')
            ->update([
                'name' => 'Dr. Rahul Sharma (Faculty)',
                'designation' => 'Associate Professor & Academic Coordinator',
                'role' => 'faculty',
            ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // No reversal needed as roles are standardized
    }
};
