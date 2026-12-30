<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreDocumentRequest;
use App\Http\Requests\VerifyDocumentRequest;
use App\Models\ActivityLog;
use App\Models\Document;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DocumentController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $query = Document::with(['student.department', 'student.course', 'uploader', 'verifier']);

        // Students only see their own documents
        if ($user->isStudent()) {
            $myStudent = $user->student;
            $query->where('student_id', $myStudent ? $myStudent->id : 0);
        }

        // Search by student name, ID or document type
        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('document_type', 'like', "%{$search}%")
                  ->orWhere('original_filename', 'like', "%{$search}%")
                  ->orWhereHas('student', function ($sq) use ($search) {
                      $sq->where('full_name', 'like', "%{$search}%")
                         ->orWhere('student_id', 'like', "%{$search}%");
                  });
            });
        }

        // Filter by Verification Status
        if ($status = $request->input('status')) {
            if (in_array($status, ['pending', 'approved', 'rejected'])) {
                $query->where('verification_status', $status);
            }
        }

        // Filter by Document Type
        if ($docType = $request->input('document_type')) {
            $query->where('document_type', $docType);
        }

        // Filter by Student (for admin/faculty)
        if (! $user->isStudent() && ($studentId = $request->input('student_id'))) {
            $query->where('student_id', $studentId);
        }

        $documents = $query->latest()->paginate(12)->withQueryString();
        $documentTypes = Document::DOCUMENT_TYPES;

        return view('documents.index', compact('documents', 'documentTypes'));
    }

    public function store(StoreDocumentRequest $request)
    {
        $user = Auth::user();
        $validated = $request->validated();
        $student = Student::findOrFail($validated['student_id']);

        // Security: Student can ONLY upload documents for their own profile
        if ($user->isStudent()) {
            $myStudent = $user->student;
            if (!$myStudent || $myStudent->id !== $student->id) {
                abort(403, 'Unauthorized. Students can only upload documents to their own profile.');
            }
        }

        $file = $request->file('document_file');

        // Sanitize and format filename
        $extension = $file->getClientOriginalExtension();
        $cleanDocType = preg_replace('/[^a-zA-Z0-9_-]/', '_', strtolower($validated['document_type']));
        $filename = "{$student->student_id}_{$cleanDocType}_" . time() . '.' . $extension;

        // Store file in storage/app/public/documents
        $filePath = $file->storeAs('documents/' . $student->student_id, $filename, 'public');

        $document = Document::create([
            'student_id' => $student->id,
            'document_type' => $validated['document_type'],
            'file_path' => $filePath,
            'original_filename' => $file->getClientOriginalName(),
            'file_size' => $file->getSize(),
            'mime_type' => $file->getMimeType() ?: 'application/octet-stream',
            'verification_status' => 'pending',
            'uploaded_by' => $user->id,
        ]);

        ActivityLog::log(
            'DOCUMENT_UPLOADED',
            "Uploaded {$document->document_type} for student {$student->full_name} ({$student->student_id}).",
            $document
        );

        return back()->with('success', "Document \"{$document->document_type}\" uploaded successfully.");
    }

    public function view(Document $document)
    {
        $user = Auth::user();

        // Students can only view their own documents
        if ($user->isStudent()) {
            $myStudent = $user->student;
            if (!$myStudent || $myStudent->id !== $document->student_id) {
                abort(403, 'Unauthorized access. Students can only view their own documents.');
            }
        }

        if (! Storage::disk('public')->exists($document->file_path)) {
            abort(404, 'The requested document file could not be found in storage.');
        }

        $path = Storage::disk('public')->path($document->file_path);
        $mime = $document->mime_type ?: mime_content_type($path);

        return response()->file($path, [
            'Content-Type' => $mime,
            'Content-Disposition' => 'inline; filename="' . $document->original_filename . '"',
        ]);
    }

    public function download(Document $document): BinaryFileResponse
    {
        $user = Auth::user();

        // Students can only download their own documents
        if ($user->isStudent()) {
            $myStudent = $user->student;
            if (!$myStudent || $myStudent->id !== $document->student_id) {
                abort(403, 'Unauthorized access. Students can only download their own documents.');
            }
        }

        if (! Storage::disk('public')->exists($document->file_path)) {
            abort(404, 'The requested document file could not be found.');
        }

        $path = Storage::disk('public')->path($document->file_path);

        ActivityLog::log(
            'DOCUMENT_DOWNLOADED',
            "Downloaded {$document->document_type} of student {$document->student->full_name} ({$document->student->student_id}).",
            $document
        );

        return response()->download($path, $document->original_filename);
    }

    public function replace(Request $request, Document $document)
    {
        $user = Auth::user();
        $student = $document->student;

        // Permissions check:
        // Admin can replace any document.
        // Student can replace their own document if pending or rejected (to resolve remarks).
        // Faculty can replace if uploaded by them and pending.
        if ($user->isStudent()) {
            $myStudent = $user->student;
            if (!$myStudent || $myStudent->id !== $document->student_id) {
                abort(403, 'Unauthorized. You may only replace your own documents.');
            }
            if (!in_array($document->verification_status, ['pending', 'rejected'])) {
                abort(403, 'Approved documents cannot be replaced directly. Please contact an administrator.');
            }
        } elseif (! $user->isAdmin()) {
            if ($document->uploaded_by !== $user->id || $document->verification_status !== 'pending') {
                abort(403, 'You do not have permission to replace this document.');
            }
        }

        $request->validate([
            'document_file' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
        ]);

        $file = $request->file('document_file');

        // Delete old file if exists
        if ($document->file_path && Storage::disk('public')->exists($document->file_path)) {
            Storage::disk('public')->delete($document->file_path);
        }

        // Upload new file
        $extension = $file->getClientOriginalExtension();
        $cleanDocType = preg_replace('/[^a-zA-Z0-9_-]/', '_', strtolower($document->document_type));
        $filename = "{$student->student_id}_{$cleanDocType}_" . time() . '.' . $extension;
        $filePath = $file->storeAs('documents/' . $student->student_id, $filename, 'public');

        $document->update([
            'file_path' => $filePath,
            'original_filename' => $file->getClientOriginalName(),
            'file_size' => $file->getSize(),
            'mime_type' => $file->getMimeType() ?: 'application/octet-stream',
            'verification_status' => 'pending',
            'admin_remarks' => null,
            'verified_by' => null,
            'verified_at' => null,
            'uploaded_by' => $user->id,
        ]);

        ActivityLog::log(
            'DOCUMENT_REPLACED',
            "Replaced {$document->document_type} file for student {$student->full_name}.",
            $document
        );

        return back()->with('success', "Document \"{$document->document_type}\" was successfully replaced and queued for review.");
    }

    public function verify(VerifyDocumentRequest $request, Document $document)
    {
        if (! auth()->user()->isAdmin()) {
            abort(403, 'Only administrators can verify or approve/reject documents.');
        }

        $validated = $request->validated();
        $status = $validated['verification_status'];
        $remarks = $validated['admin_remarks'] ?? null;

        $document->update([
            'verification_status' => $status,
            'admin_remarks' => $remarks,
            'verified_by' => Auth::id(),
            'verified_at' => now(),
        ]);

        $statusLabel = ucfirst($status);
        ActivityLog::log(
            "DOCUMENT_{$statusLabel}",
            "{$statusLabel} document \"{$document->document_type}\" for student {$document->student->full_name} ({$document->student->student_id}). Remarks: " . ($remarks ?: 'None'),
            $document
        );

        return back()->with('success', "Document \"{$document->document_type}\" marked as {$statusLabel}.");
    }

    public function destroy(Document $document)
    {
        $user = Auth::user();

        // Permissions check:
        // Admin can delete any document.
        // Student can delete only their own document while status is pending.
        // Faculty can delete if uploaded by them and pending.
        if ($user->isStudent()) {
            $myStudent = $user->student;
            if (!$myStudent || $myStudent->id !== $document->student_id || $document->verification_status !== 'pending') {
                abort(403, 'Students can only delete their own pending documents.');
            }
        } elseif (! $user->isAdmin()) {
            if ($document->uploaded_by !== $user->id || $document->verification_status !== 'pending') {
                abort(403, 'You do not have permission to delete this document.');
            }
        }

        $docType = $document->document_type;
        $studentName = $document->student->full_name;

        // Delete from storage
        if ($document->file_path && Storage::disk('public')->exists($document->file_path)) {
            Storage::disk('public')->delete($document->file_path);
        }

        $document->delete();

        ActivityLog::log(
            'DOCUMENT_DELETED',
            "Deleted document \"{$docType}\" for student {$studentName}."
        );

        return back()->with('success', "Document \"{$docType}\" deleted successfully.");
    }
}
