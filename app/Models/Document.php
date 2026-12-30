<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class Document extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'document_type',
        'file_path',
        'original_filename',
        'file_size',
        'mime_type',
        'verification_status',
        'admin_remarks',
        'uploaded_by',
        'verified_by',
        'verified_at',
    ];

    protected function casts(): array
    {
        return [
            'file_size' => 'integer',
            'verified_at' => 'datetime',
        ];
    }

    public const DOCUMENT_TYPES = [
        'Aadhaar Card',
        'PAN Card',
        'Passport',
        '10th Marksheet',
        '12th Marksheet',
        'Graduation Marksheet',
        'Transfer Certificate',
        'Migration Certificate',
        'Caste Certificate',
        'Income Certificate',
        'Other Documents',
    ];

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function getFileUrlAttribute(): string
    {
        return asset('storage/' . $this->file_path);
    }

    public function isPdf(): bool
    {
        return strtolower($this->mime_type) === 'application/pdf' ||
               str_ends_with(strtolower($this->file_path), '.pdf');
    }

    public function isImage(): bool
    {
        return in_array(strtolower($this->mime_type), ['image/jpeg', 'image/png', 'image/jpg']) ||
               preg_match('/\.(jpg|jpeg|png)$/i', $this->file_path);
    }

    public function formattedFileSize(): string
    {
        $bytes = $this->file_size;
        if ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 2) . ' MB';
        } elseif ($bytes >= 1024) {
            return number_format($bytes / 1024, 2) . ' KB';
        } elseif ($bytes > 1) {
            return $bytes . ' bytes';
        } elseif ($bytes == 1) {
            return '1 byte';
        } else {
            return '0 bytes';
        }
    }

    public function statusBadgeClass(): string
    {
        return match ($this->verification_status) {
            'approved' => 'bg-success',
            'rejected' => 'bg-danger',
            default => 'bg-warning text-dark',
        };
    }
}
