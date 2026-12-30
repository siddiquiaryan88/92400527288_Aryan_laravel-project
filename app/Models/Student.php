<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Student extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'enrollment_number',
        'full_name',
        'email',
        'mobile_number',
        'date_of_birth',
        'gender',
        'address',
        'department_id',
        'course_id',
        'semester',
        'admission_date',
        'profile_photo',
    ];

    protected function casts(): array
    {
        return [
            'date_of_birth' => 'date',
            'admission_date' => 'date',
            'semester' => 'integer',
        ];
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($student) {
            // Automatically generate unique 6-digit numeric Student ID
            if (empty($student->student_id) || !preg_match('/^[0-9]{6}$/', $student->student_id)) {
                $student->student_id = static::generateUniqueStudentId();
            }
            if (empty($student->enrollment_number)) {
                $student->enrollment_number = static::generateUniqueEnrollmentNumber();
            }
        });

        static::updating(function ($student) {
            // Student ID must not be manually editable
            if ($student->isDirty('student_id')) {
                $student->student_id = $student->getOriginal('student_id');
            }
        });
    }

    /**
     * Generate a unique 6-digit numeric Student ID automatically for every new student.
     * Examples: 130947, 130948, 130949.
     */
    public static function generateUniqueStudentId(): string
    {
        $latest = static::whereRaw('LENGTH(student_id) = 6')
            ->where('student_id', '>=', '100000')
            ->where('student_id', '<=', '999999')
            ->orderByDesc('student_id')
            ->first();

        if ($latest && is_numeric($latest->student_id)) {
            $nextNumber = intval($latest->student_id) + 1;
        } else {
            // Default start point per specification (e.g. 130947)
            $nextNumber = 130947;
        }

        while (static::where('student_id', str_pad((string)$nextNumber, 6, '0', STR_PAD_LEFT))->exists()) {
            $nextNumber++;
            if ($nextNumber > 999999) {
                $nextNumber = 100000;
            }
        }

        return str_pad((string)$nextNumber, 6, '0', STR_PAD_LEFT);
    }

    public static function previewNextStudentId(): string
    {
        return static::generateUniqueStudentId();
    }

    public static function generateUniqueEnrollmentNumber(): string
    {
        $yearCode = date('y'); // e.g. 26
        $prefix = "9" . $yearCode . "0010"; // e.g. 9260010

        $latest = static::where('enrollment_number', 'like', "{$prefix}%")
            ->orderByDesc('id')
            ->first();

        if ($latest && preg_match('/' . preg_quote($prefix, '/') . '(\d+)/', $latest->enrollment_number, $matches)) {
            $nextNumber = intval($matches[1]) + 1;
        } else {
            $nextNumber = 101;
        }

        $candidate = $prefix . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);
        while (static::where('enrollment_number', $candidate)->exists()) {
            $nextNumber++;
            $candidate = $prefix . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);
        }

        return $candidate;
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function documents(): HasMany
    {
        return $this->hasMany(Document::class);
    }

    public function getProfilePhotoUrlAttribute(): string
    {
        if ($this->profile_photo && Storage::disk('public')->exists($this->profile_photo)) {
            return asset('storage/' . $this->profile_photo);
        }

        // Return a default SVG avatar based on initials
        $name = urlencode($this->full_name);
        return "https://ui-avatars.com/api/?name={$name}&background=0D6EFD&color=fff&size=150&bold=true";
    }

    public function pendingDocumentsCount(): int
    {
        return $this->documents()->where('verification_status', 'pending')->count();
    }

    public function approvedDocumentsCount(): int
    {
        return $this->documents()->where('verification_status', 'approved')->count();
    }

    public function rejectedDocumentsCount(): int
    {
        return $this->documents()->where('verification_status', 'rejected')->count();
    }
}
