<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * Allowed institutional roles (Only 3 profiles: Admin, Faculty, Student)
     */
    public const ROLE_ADMIN = 'admin';
    public const ROLE_FACULTY = 'faculty';
    public const ROLE_STUDENT = 'student';

    public const ROLES = [
        self::ROLE_ADMIN => 'Administrator',
        self::ROLE_FACULTY => 'Faculty',
        self::ROLE_STUDENT => 'Student',
    ];

    protected $fillable = [
        'name',
        'email',
        'password',
        'role', // 'admin', 'faculty' (or legacy 'employee'), 'student'
        'employee_id',
        'student_id',
        'department_id',
        'designation',
        'phone',
        'status',
        'avatar',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($user) {
            // Normalize role: if employee or staff passed, normalize to faculty
            if ($user->role === 'employee' || $user->role === 'staff') {
                $user->role = self::ROLE_FACULTY;
            }

            // Auto generate Employee ID if creating faculty/admin without one
            if (($user->role === self::ROLE_FACULTY || $user->role === self::ROLE_ADMIN) && empty($user->employee_id)) {
                $user->employee_id = static::generateUniqueEmployeeId();
            }
        });
    }

    public static function generateUniqueEmployeeId(): string
    {
        $year = date('Y');
        $prefix = "EMP-{$year}-";

        $latest = static::where('employee_id', 'like', "{$prefix}%")
            ->orderByDesc('id')
            ->first();

        if ($latest && preg_match('/' . preg_quote($prefix, '/') . '(\d+)/', $latest->employee_id, $matches)) {
            $nextNumber = intval($matches[1]) + 1;
        } else {
            $nextNumber = 101;
        }

        $candidate = $prefix . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);
        while (static::where('employee_id', $candidate)->exists()) {
            $nextNumber++;
            $candidate = $prefix . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);
        }

        return $candidate;
    }

    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    public function isFaculty(): bool
    {
        return in_array($this->role, [self::ROLE_FACULTY, 'employee']);
    }

    public function isEmployee(): bool
    {
        return $this->isFaculty();
    }

    public function isStudent(): bool
    {
        return $this->role === self::ROLE_STUDENT;
    }

    /**
     * Backwards-compatibility alias: non-student authorized operators
     */
    public function isStaff(): bool
    {
        return $this->isAdmin() || $this->isFaculty();
    }

    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function studentRecord()
    {
        return $this->hasOne(Student::class, 'email', 'email');
    }

    /**
     * Resolves the linked Student model for a student user by student_id or email
     */
    public function getStudentAttribute(): ?Student
    {
        if (! empty($this->student_id)) {
            $student = Student::where('student_id', $this->student_id)->first();
            if ($student) {
                return $student;
            }
        }

        return Student::where('email', $this->email)->first();
    }

    public function uploadedDocuments(): HasMany
    {
        return $this->hasMany(Document::class, 'uploaded_by');
    }

    public function verifiedDocuments(): HasMany
    {
        return $this->hasMany(Document::class, 'verified_by');
    }
}
