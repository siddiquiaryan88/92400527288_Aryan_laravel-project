@extends('layouts.app')

@section('title', 'Student Document Vault & Profile | Student Document')
@section('page_title', 'Student Document Portal')

@section('content')
<div class="container-fluid px-0">
    @if (! $student)
        <!-- Fallback if student record not yet mapped -->
        <div class="card-luxury p-5 text-center">
            <i class="fa-solid fa-user-clock fa-3x text-warning mb-3"></i>
            <h4 class="fw-bold brand-font text-dark">Profile Pending Initial Setup</h4>
            <p class="text-muted">Your student account has been created, but your academic student profile has not yet been linked by the Administrator.</p>
            <p class="text-muted small">Please contact your academic administrator or department coordinator with your registered email: <strong>{{ auth()->user()->email }}</strong>.</p>
        </div>
    @else
        <!-- Welcome Hero Banner -->
        <div class="card-luxury mb-4 overflow-hidden" style="background: linear-gradient(135deg, #040d1a 0%, #0d2238 60%, #15324d 100%); color: #fff; border: 1px solid rgba(197, 160, 89, 0.35);">
            <div class="card-body p-4 p-md-5">
                <div class="row align-items-center g-4">
                    <div class="col-md-auto text-center text-md-start">
                        <div class="position-relative d-inline-block">
                            @if ($student->profile_photo)
                                <img src="{{ asset('storage/' . $student->profile_photo) }}"
                                     alt="{{ $student->full_name }}"
                                     class="rounded-circle border border-3 shadow-lg"
                                     style="width: 110px; height: 110px; object-fit: cover; border-color: var(--mu-gold) !important;">
                            @else
                                <div class="rounded-circle border border-3 d-flex align-items-center justify-content-center shadow-lg"
                                     style="width: 110px; height: 110px; background: rgba(255,255,255,0.08); border-color: var(--mu-gold) !important;">
                                    <i class="fa-solid fa-user-graduate fa-3x text-warning"></i>
                                </div>
                            @endif
                            <span class="position-absolute bottom-0 end-0 badge rounded-pill bg-success border border-2 border-dark p-2" title="Active Student">
                                <span class="visually-hidden">Active</span>
                            </span>
                        </div>
                    </div>

                    <div class="col-md">
                        <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                            <span class="badge-student-id fs-6 px-3 py-1">
                                <i class="fa-solid fa-id-card me-1 text-warning"></i>STUDENT ID: {{ $student->student_id }}
                            </span>
                            <span class="badge bg-light bg-opacity-10 text-white border border-light border-opacity-25 px-2 py-1 font-monospace" style="font-size: 0.75rem;">
                                ENROLL: {{ $student->enrollment_number }}
                            </span>
                            <span class="badge bg-warning text-dark fw-bold px-2 py-1" style="font-size: 0.72rem;">
                                SEMESTER {{ $student->semester }}
                            </span>
                        </div>

                        <h3 class="fw-bold brand-font text-white mb-1">{{ $student->full_name }}</h3>
                        <p class="text-light text-opacity-75 small mb-2">
                            <i class="fa-solid fa-building-columns text-warning me-1"></i>{{ $student->department->name ?? 'General Department' }}
                            <span class="mx-2 text-warning">&bull;</span>
                            <i class="fa-solid fa-graduation-cap text-warning me-1"></i>{{ $student->course->name ?? 'Degree Program' }}
                        </p>

                        <div class="d-flex flex-wrap gap-3 text-light text-opacity-50 small">
                            <span><i class="fa-regular fa-envelope me-1 text-warning"></i>{{ $student->email }}</span>
                            <span><i class="fa-solid fa-phone me-1 text-warning"></i>{{ $student->mobile_number }}</span>
                            <span><i class="fa-regular fa-calendar-check me-1 text-warning"></i>Admitted: {{ \Carbon\Carbon::parse($student->admission_date)->format('M d, Y') }}</span>
                        </div>
                    </div>

                    <div class="col-md-auto text-md-end">
                        <button type="button" class="btn btn-luxury px-4 py-2 rounded-pill shadow" data-bs-toggle="modal" data-bs-target="#uploadDocModal">
                            <i class="fa-solid fa-cloud-arrow-up me-2"></i>Upload Document
                        </button>
                    </div>
                </div>
            </div>

            <!-- Notice bar -->
            <div class="px-4 py-2 border-top border-light border-opacity-10 d-flex flex-wrap align-items-center justify-content-between small text-light text-opacity-75" style="background: rgba(0,0,0,0.25);">
                <div>
                    <i class="fa-solid fa-shield-halved text-warning me-1"></i>
                    <strong>Protected Profile:</strong> Your student details are officially managed by the administration. You have full access to view records, upload required files, and track real-time verification status.
                </div>
                <div class="d-none d-md-block">
                    <span class="text-warning"><i class="fa-solid fa-lock me-1"></i>Only Self-Access Permitted</span>
                </div>
            </div>
        </div>

        <!-- Verification Stat Counters -->
        <div class="row g-3 mb-4">
            <div class="col-6 col-lg-3">
                <div class="card-luxury p-3">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <div class="text-muted small text-uppercase fw-semibold" style="font-size: 0.72rem;">Total Documents</div>
                            <div class="fs-3 fw-bold text-dark mt-1">{{ $totalDocuments }}</div>
                        </div>
                        <div class="rounded-circle p-3 d-flex align-items-center justify-content-center" style="background: rgba(13, 34, 56, 0.08); width: 48px; height: 48px;">
                            <i class="fa-solid fa-folder-closed text-primary fs-5"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-6 col-lg-3">
                <div class="card-luxury p-3">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <div class="text-muted small text-uppercase fw-semibold" style="font-size: 0.72rem;">Approved & Verified</div>
                            <div class="fs-3 fw-bold text-success mt-1">{{ $verifiedDocuments }}</div>
                        </div>
                        <div class="rounded-circle p-3 d-flex align-items-center justify-content-center" style="background: rgba(25, 135, 84, 0.1); width: 48px; height: 48px;">
                            <i class="fa-solid fa-circle-check text-success fs-5"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-6 col-lg-3">
                <div class="card-luxury p-3">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <div class="text-muted small text-uppercase fw-semibold" style="font-size: 0.72rem;">Pending Review</div>
                            <div class="fs-3 fw-bold text-warning mt-1">{{ $pendingDocuments }}</div>
                        </div>
                        <div class="rounded-circle p-3 d-flex align-items-center justify-content-center" style="background: rgba(255, 193, 7, 0.12); width: 48px; height: 48px;">
                            <i class="fa-solid fa-hourglass-half text-warning fs-5"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-6 col-lg-3">
                <div class="card-luxury p-3">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <div class="text-muted small text-uppercase fw-semibold" style="font-size: 0.72rem;">Rejected / Action Required</div>
                            <div class="fs-3 fw-bold text-danger mt-1">{{ $rejectedDocuments }}</div>
                        </div>
                        <div class="rounded-circle p-3 d-flex align-items-center justify-content-center" style="background: rgba(220, 53, 69, 0.1); width: 48px; height: 48px;">
                            <i class="fa-solid fa-triangle-exclamation text-danger fs-5"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        @if ($rejectedDocuments > 0)
            <div class="alert alert-danger border-0 rounded-3 mb-4 shadow-sm" role="alert">
                <div class="d-flex align-items-start">
                    <i class="fa-solid fa-triangle-exclamation fs-4 me-3 mt-1 text-danger"></i>
                    <div>
                        <h6 class="fw-bold mb-1">Attention Required: You have {{ $rejectedDocuments }} rejected document(s)</h6>
                        <p class="small mb-2">The administration has reviewed your documents and requested corrections. Please check the admin remarks in the tracking table below and click <strong>"Replace / Re-upload"</strong> to provide an updated file.</p>
                    </div>
                </div>
            </div>
        @endif

        <!-- Document Vault & Status Tracking Table -->
        <div class="card-luxury">
            <div class="card-header bg-transparent py-3 d-flex flex-wrap align-items-center justify-content-between gap-2 border-bottom">
                <div class="d-flex align-items-center gap-2">
                    <i class="fa-solid fa-file-shield text-warning fs-5"></i>
                    <h5 class="fw-bold brand-font text-dark mb-0">Document Upload Status & Verification Tracking</h5>
                </div>
                <button type="button" class="btn btn-luxury btn-sm rounded-pill px-3" data-bs-toggle="modal" data-bs-target="#uploadDocModal">
                    <i class="fa-solid fa-plus me-1"></i>Add Another Document
                </button>
            </div>

            <div class="table-responsive">
                <table class="table table-luxury table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Document Title</th>
                            <th>File Info</th>
                            <th>Upload Date</th>
                            <th>Verification Status</th>
                            <th>Admin Remarks / Review Notes</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($documents as $doc)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="rounded-3 p-2 me-3 d-flex align-items-center justify-content-center" style="background: rgba(13, 34, 56, 0.06); width: 40px; height: 40px;">
                                            @if ($doc->file_extension === 'pdf')
                                                <i class="fa-solid fa-file-pdf text-danger fs-5"></i>
                                            @else
                                                <i class="fa-solid fa-file-image text-primary fs-5"></i>
                                            @endif
                                        </div>
                                        <div>
                                            <div class="fw-bold text-dark small">{{ $doc->document_type }}</div>
                                            <div class="text-muted small" style="font-size: 0.72rem;">{{ $doc->original_name }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark border font-monospace" style="font-size: 0.72rem;">
                                        {{ strtoupper($doc->file_extension) }} &bull; {{ $doc->formatted_file_size }}
                                    </span>
                                </td>
                                <td>
                                    <div class="small text-secondary">{{ $doc->created_at->format('M d, Y') }}</div>
                                    <div class="text-muted" style="font-size: 0.7rem;">{{ $doc->created_at->format('h:i A') }}</div>
                                </td>
                                <td>
                                    @if ($doc->verification_status === 'approved')
                                        <span class="badge badge-approved">
                                            <i class="fa-solid fa-circle-check me-1"></i>Approved
                                        </span>
                                        @if ($doc->verifier)
                                            <div class="text-muted small mt-1" style="font-size: 0.7rem;">By {{ $doc->verifier->name }}</div>
                                        @endif
                                    @elseif ($doc->verification_status === 'rejected')
                                        <span class="badge badge-rejected">
                                            <i class="fa-solid fa-circle-xmark me-1"></i>Rejected
                                        </span>
                                    @else
                                        <span class="badge badge-pending">
                                            <i class="fa-solid fa-clock me-1"></i>Pending Verification
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    @if ($doc->admin_remarks)
                                        <div class="p-2 rounded-2 small {{ $doc->verification_status === 'rejected' ? 'bg-danger-subtle text-danger border border-danger-subtle' : 'bg-light text-dark border' }}" style="max-width: 320px;">
                                            <i class="fa-solid fa-message me-1"></i><strong>Admin Note:</strong> {{ $doc->admin_remarks }}
                                        </div>
                                    @else
                                        <span class="text-muted small fst-italic">No remarks yet</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <div class="btn-group btn-group-sm">
                                        <!-- View -->
                                        <a href="{{ route('documents.view', $doc) }}" target="_blank" class="btn btn-outline-secondary py-1 px-2" title="Preview Document">
                                            <i class="fa-regular fa-eye"></i>
                                        </a>

                                        <!-- Download -->
                                        <a href="{{ route('documents.download', $doc) }}" class="btn btn-outline-secondary py-1 px-2" title="Download Document">
                                            <i class="fa-solid fa-download"></i>
                                        </a>

                                        <!-- Replace (allowed for pending or rejected) -->
                                        @if ($doc->verification_status !== 'approved')
                                            <button type="button"
                                                    class="btn btn-outline-warning py-1 px-2"
                                                    title="Replace / Re-upload Document"
                                                    onclick="openReplaceModal('{{ $doc->id }}', '{{ addslashes($doc->document_type) }}')">
                                                <i class="fa-solid fa-arrow-rotate-right"></i>
                                            </button>
                                        @endif

                                        <!-- Delete (allowed for pending only) -->
                                        @if ($doc->verification_status === 'pending')
                                            <form action="{{ route('documents.destroy', $doc) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this pending document upload?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-outline-danger py-1 px-2" title="Delete Upload">
                                                    <i class="fa-regular fa-trash-can"></i>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5">
                                    <div class="text-muted">
                                        <i class="fa-solid fa-cloud-arrow-up fa-3x mb-3 text-warning opacity-50"></i>
                                        <h6 class="fw-bold brand-font text-dark">No Documents Uploaded Yet</h6>
                                        <p class="mb-3 small">You have not submitted any academic or identity documents.</p>
                                        <button type="button" class="btn btn-luxury btn-sm rounded-pill px-4" data-bs-toggle="modal" data-bs-target="#uploadDocModal">
                                            <i class="fa-solid fa-upload me-1"></i>Upload Your First Document
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @endif
</div>

<!-- Upload Document Modal -->
@if ($student)
<div class="modal fade" id="uploadDocModal" tabindex="-1" aria-labelledby="uploadDocModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content card-luxury border-0">
            <div class="modal-header border-bottom py-3">
                <div class="d-flex align-items-center gap-2">
                    <i class="fa-solid fa-cloud-arrow-up text-warning fs-5"></i>
                    <h5 class="modal-title fw-bold brand-font text-dark mb-0" id="uploadDocModalLabel">Upload Academic Document</h5>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('documents.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="student_id" value="{{ $student->id }}">

                <div class="modal-body p-4">
                    <div class="p-2 mb-3 bg-light rounded-3 border small">
                        <strong>Student:</strong> {{ $student->full_name }} &bull;
                        <span class="badge-student-id" style="font-size: 0.68rem; padding: 0.15rem 0.4rem;">ID: {{ $student->student_id }}</span>
                    </div>

                    <div class="mb-3">
                        <label for="document_type" class="form-label small fw-semibold">
                            Document Classification / Type <span class="text-danger">*</span>
                        </label>
                        <select name="document_type" id="document_type" class="form-select @error('document_type') is-invalid @enderror" required>
                            <option value="">-- Choose Document Category --</option>
                            @foreach ($documentTypes as $type)
                                <option value="{{ $type }}" {{ old('document_type') === $type ? 'selected' : '' }}>
                                    {{ $type }}
                                </option>
                            @endforeach
                        </select>
                        @error('document_type')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="document_file" class="form-label small fw-semibold">
                            Select Document File <span class="text-danger">*</span>
                        </label>
                        <input type="file"
                               name="document_file"
                               id="document_file"
                               class="form-control @error('document_file') is-invalid @enderror"
                               accept=".pdf,.jpg,.jpeg,.png"
                               required>
                        <div class="form-text small">Accepted formats: PDF, JPG, PNG &bull; Max file size: 5MB</div>
                        @error('document_file')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="modal-footer border-top py-3">
                    <button type="button" class="btn btn-light rounded-pill px-3" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-luxury rounded-pill px-4">
                        <i class="fa-solid fa-upload me-1"></i>Upload Document
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Replace Document Modal -->
<div class="modal fade" id="replaceDocModal" tabindex="-1" aria-labelledby="replaceDocModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content card-luxury border-0">
            <div class="modal-header border-bottom py-3">
                <div class="d-flex align-items-center gap-2">
                    <i class="fa-solid fa-arrow-rotate-right text-warning fs-5"></i>
                    <h5 class="modal-title fw-bold brand-font text-dark mb-0" id="replaceDocModalLabel">Replace / Correct Document</h5>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="replaceDocForm" action="" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body p-4">
                    <div class="alert alert-warning border-0 rounded-3 small mb-3">
                        <i class="fa-solid fa-circle-info me-1"></i>
                        Uploading a new file will reset this document's verification status back to <strong>Pending Verification</strong> so administrators can review it.
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Document Type</label>
                        <input type="text" id="replaceDocType" class="form-control bg-light" readonly>
                    </div>

                    <div class="mb-3">
                        <label for="replace_document_file" class="form-label small fw-semibold">
                            Choose Updated File <span class="text-danger">*</span>
                        </label>
                        <input type="file"
                               name="document_file"
                               id="replace_document_file"
                               class="form-control"
                               accept=".pdf,.jpg,.jpeg,.png"
                               required>
                        <div class="form-text small">Accepted formats: PDF, JPG, PNG &bull; Max size: 5MB</div>
                    </div>
                </div>

                <div class="modal-footer border-top py-3">
                    <button type="button" class="btn btn-light rounded-pill px-3" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-luxury rounded-pill px-4">
                        <i class="fa-solid fa-check me-1"></i>Submit Updated File
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif
@endsection

@push('scripts')
<script>
    function openReplaceModal(docId, docType) {
        const form = document.getElementById('replaceDocForm');
        form.action = `/documents/${docId}/replace`;
        document.getElementById('replaceDocType').value = docType;
        const modal = new bootstrap.Modal(document.getElementById('replaceDocModal'));
        modal.show();
    }
</script>
@endpush
