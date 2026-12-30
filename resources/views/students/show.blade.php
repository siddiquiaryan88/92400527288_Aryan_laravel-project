@extends('layouts.app')

@section('title', $student->full_name . ' - Student Profile')
@section('page_title', 'Student Dossier & Document Repository')

@section('content')
<div class="container-fluid px-0">
    <!-- Top Action Bar -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
        <div>
            <div class="d-flex align-items-center flex-wrap gap-2">
                <a href="{{ route('students.index') }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
                    <i class="fa-solid fa-arrow-left me-1"></i>Directory
                </a>
                <h4 class="fw-bold brand-font text-dark mb-0">{{ $student->full_name }}</h4>
                <div class="badge-student-id d-inline-flex align-items-center gap-1" title="Campus 6-digit Student ID">
                    <i class="fa-solid fa-hashtag"></i>
                    <span>{{ $student->student_id }}</span>
                    <button type="button" class="btn btn-link text-warning p-0 ms-1" style="font-size: 0.75rem;" onclick="copyToClipboard('{{ $student->student_id }}', 'Student ID')" title="Copy Student ID">
                        <i class="fa-regular fa-copy"></i>
                    </button>
                </div>
                <div class="badge-enrollment d-inline-flex align-items-center gap-1" title="Official University Enrollment Number">
                    <i class="fa-solid fa-award text-warning"></i>
                    <span>ENR: {{ $student->enrollment_number ?: 'Pending' }}</span>
                    @if($student->enrollment_number)
                    <button type="button" class="btn btn-link text-dark p-0 ms-1" style="font-size: 0.75rem;" onclick="copyToClipboard('{{ $student->enrollment_number }}', 'Enrollment Number')" title="Copy Enrollment">
                        <i class="fa-regular fa-copy"></i>
                    </button>
                    @endif
                </div>
            </div>
            <p class="text-muted small mb-0 ms-1 mt-1">
                Student Document &bull; {{ $student->department->name ?? 'Department Not Assigned' }} &bull; Admitted on {{ $student->admission_date ? $student->admission_date->format('d M, Y') : 'N/A' }}
            </p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <button type="button" class="btn btn-luxury btn-sm rounded-pill px-3" data-bs-toggle="modal" data-bs-target="#uploadDocModal">
                <i class="fa-solid fa-cloud-arrow-up me-1"></i>Upload Document
            </button>
            <a href="{{ route('students.print', $student) }}" target="_blank" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
                <i class="fa-solid fa-print me-1"></i>Print Dossier
            </a>
            @if(!auth()->user()->isStudent())
                <a href="{{ route('students.edit', $student) }}" class="btn btn-luxury-outline btn-sm rounded-pill px-3">
                    <i class="fa-regular fa-pen-to-square me-1"></i>Edit Student
                </a>
            @endif
            @if(auth()->user()->isAdmin())
                <button type="button"
                        class="btn btn-outline-danger btn-sm rounded-pill px-3"
                        onclick="confirmDelete('{{ route('students.destroy', $student) }}', '{{ addslashes($student->full_name) }}')">
                    <i class="fa-regular fa-trash-can me-1"></i>Delete
                </button>
            @endif
        </div>
    </div>

    <div class="row g-4">
        <!-- Student Information Sidebar Card -->
        <div class="col-lg-4">
            <div class="card-luxury mb-4">
                <div class="card-body text-center p-4">
                    <img src="{{ $student->profile_photo_url }}"
                         alt="{{ $student->full_name }}"
                         class="rounded-circle border border-warning shadow-sm mb-3"
                         style="width: 110px; height: 110px; object-fit: cover;">
                    <h5 class="fw-bold brand-font text-dark mb-1">{{ $student->full_name }}</h5>
                    <div class="text-muted small mb-2">{{ $student->email }}</div>
                    <span class="badge" style="background: var(--mu-navy); color: var(--mu-gold-light); border: 1px solid var(--mu-gold); padding: 0.35rem 0.85rem; font-size: 0.76rem;">
                        {{ $student->course->name ?? 'Course Not Assigned' }}
                    </span>

                    <hr class="my-3 opacity-25">

                    <div class="row text-center g-2">
                        <div class="col-4">
                            <div class="p-2 border rounded bg-light">
                                <div class="fs-5 fw-bold text-success">{{ $student->approvedDocumentsCount() }}</div>
                                <div class="text-muted" style="font-size: 0.68rem; font-weight: 600;">Verified</div>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="p-2 border rounded bg-light">
                                <div class="fs-5 fw-bold text-warning">{{ $student->pendingDocumentsCount() }}</div>
                                <div class="text-muted" style="font-size: 0.68rem; font-weight: 600;">Pending</div>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="p-2 border rounded bg-light">
                                <div class="fs-5 fw-bold text-danger">{{ $student->rejectedDocumentsCount() }}</div>
                                <div class="text-muted" style="font-size: 0.68rem; font-weight: 600;">Rejected</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Student Bio Details Card -->
            <div class="card-luxury">
                <div class="card-header bg-transparent py-3">
                    <h6 class="fw-bold text-dark mb-0 brand-font">
                        <i class="fa-regular fa-address-card text-warning me-2"></i>Personal & Academic Dossier
                    </h6>
                </div>
                <div class="card-body p-3">
                    <ul class="list-group list-group-flush small">
                        <li class="list-group-item d-flex justify-content-between align-items-center px-0 py-2">
                            <span class="text-muted"><i class="fa-solid fa-hashtag me-2 text-warning"></i>Student ID (Auto)</span>
                            <span class="badge-student-id">{{ $student->student_id }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center px-0 py-2">
                            <span class="text-muted"><i class="fa-solid fa-award me-2 text-warning"></i>Enrollment No.</span>
                            <span class="badge-enrollment">{{ $student->enrollment_number ?? 'Pending' }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between px-0 py-2">
                            <span class="text-muted"><i class="fa-solid fa-building-columns me-2 text-warning"></i>Department</span>
                            <span class="fw-semibold text-end text-dark">{{ $student->department->name ?? 'N/A' }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between px-0 py-2">
                            <span class="text-muted"><i class="fa-solid fa-graduation-cap me-2 text-warning"></i>Course / Degree</span>
                            <span class="fw-semibold text-end text-dark">{{ $student->course->name ?? 'N/A' }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between px-0 py-2">
                            <span class="text-muted"><i class="fa-solid fa-layer-group me-2 text-warning"></i>Semester</span>
                            <span class="badge bg-dark text-warning border border-warning fw-bold">Semester {{ $student->semester }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between px-0 py-2">
                            <span class="text-muted"><i class="fa-solid fa-phone me-2 text-warning"></i>Mobile Number</span>
                            <span class="fw-semibold text-dark">{{ $student->mobile_number }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between px-0 py-2">
                            <span class="text-muted"><i class="fa-regular fa-envelope me-2 text-warning"></i>Email Address</span>
                            <span class="fw-semibold text-break text-dark">{{ $student->email }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between px-0 py-2">
                            <span class="text-muted"><i class="fa-regular fa-calendar me-2 text-warning"></i>Date of Birth</span>
                            <span class="fw-semibold text-dark">{{ $student->date_of_birth ? $student->date_of_birth->format('d M Y') : 'N/A' }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between px-0 py-2">
                            <span class="text-muted"><i class="fa-solid fa-venus-mars me-2 text-warning"></i>Gender</span>
                            <span class="fw-semibold text-dark">{{ $student->gender }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between px-0 py-2">
                            <span class="text-muted"><i class="fa-solid fa-calendar-check me-2 text-warning"></i>Admission Date</span>
                            <span class="fw-semibold text-dark">{{ $student->admission_date ? $student->admission_date->format('d M Y') : 'N/A' }}</span>
                        </li>
                        <li class="list-group-item px-0 py-2">
                            <span class="text-muted d-block mb-1"><i class="fa-solid fa-location-dot me-2 text-warning"></i>Residential Address</span>
                            <span class="fw-medium text-secondary">{{ $student->address ?: 'No address provided' }}</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Documents Repository Section -->
        <div class="col-lg-8">
            <div class="card-luxury">
                <div class="card-header bg-transparent d-flex justify-content-between align-items-center py-3">
                    <div>
                        <h6 class="fw-bold text-dark mb-0 brand-font">
                            <i class="fa-solid fa-folder-open text-warning me-2"></i>Uploaded Academic Documents
                        </h6>
                        <small class="text-muted">{{ $student->documents->count() }} total files in student vault</small>
                    </div>
                    <button type="button" class="btn btn-luxury btn-sm rounded-pill px-3" data-bs-toggle="modal" data-bs-target="#uploadDocModal">
                        <i class="fa-solid fa-cloud-arrow-up me-1"></i>Upload Document
                    </button>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light small text-muted text-uppercase">
                            <tr>
                                <th>Document</th>
                                <th>Status</th>
                                <th>Upload Info</th>
                                <th>Verification</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($student->documents as $doc)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="me-3 fs-3">
                                                @if($doc->isPdf())
                                                    <i class="fa-solid fa-file-pdf text-danger"></i>
                                                @elseif($doc->isImage())
                                                    <i class="fa-solid fa-file-image text-primary"></i>
                                                @else
                                                    <i class="fa-solid fa-file text-warning"></i>
                                                @endif
                                            </div>
                                            <div>
                                                <span class="fw-bold text-dark d-block small">{{ $doc->document_type }}</span>
                                                <small class="text-muted" style="font-size: 0.72rem;">
                                                    {{ $doc->original_filename }} &bull; {{ $doc->formattedFileSize() }}
                                                </small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        @if ($doc->verification_status === 'approved')
                                            <span class="badge badge-approved">
                                                <i class="fa-solid fa-circle-check me-1"></i>Approved
                                            </span>
                                        @elseif ($doc->verification_status === 'rejected')
                                            <span class="badge badge-rejected">
                                                <i class="fa-solid fa-circle-xmark me-1"></i>Rejected
                                            </span>
                                        @else
                                            <span class="badge badge-pending">
                                                <i class="fa-solid fa-hourglass-half me-1"></i>Pending
                                            </span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="small text-muted" style="font-size: 0.75rem;">
                                            By: {{ $doc->uploader->name ?? 'System' }}<br>
                                            {{ $doc->created_at->format('d M Y, h:i A') }}
                                        </div>
                                    </td>
                                    <td>
                                        @if ($doc->verification_status === 'approved')
                                            <div class="small text-success" style="font-size: 0.72rem;">
                                                <i class="fa-solid fa-check me-1"></i>By {{ $doc->verifier->name ?? 'Admin' }}<br>
                                                {{ $doc->verified_at ? $doc->verified_at->format('d M Y') : '' }}
                                            </div>
                                        @elseif ($doc->verification_status === 'rejected')
                                            <div class="small text-danger" style="font-size: 0.72rem;">
                                                <strong>Remarks:</strong> {{ $doc->admin_remarks ?: 'No remarks' }}
                                            </div>
                                        @else
                                            <span class="text-muted small" style="font-size: 0.72rem;">Awaiting Review</span>
                                        @endif
                                    </td>
                                    <td class="text-end">
                                        <div class="btn-group btn-group-sm">
                                            <!-- View / Preview -->
                                            <a href="{{ route('documents.view', $doc) }}" target="_blank" class="btn btn-outline-secondary py-1 px-2" title="View Document">
                                                <i class="fa-regular fa-eye"></i>
                                            </a>
                                            <!-- Download -->
                                            <a href="{{ route('documents.download', $doc) }}" class="btn btn-outline-secondary py-1 px-2" title="Download Document">
                                                <i class="fa-solid fa-download"></i>
                                            </a>
                                            <!-- Replace Document -->
                                            <button type="button"
                                                    class="btn btn-outline-warning py-1 px-2"
                                                    title="Replace Document File"
                                                    onclick="openReplaceModal('{{ route('documents.replace', $doc) }}', '{{ $doc->document_type }}')">
                                                <i class="fa-solid fa-arrow-rotate-right"></i>
                                            </button>
                                            <!-- Admin Review (Approve/Reject) -->
                                            @if(auth()->user()->isAdmin())
                                                <button type="button"
                                                        class="btn btn-outline-success py-1 px-2"
                                                        title="Verify Document"
                                                        onclick="openVerifyModal('{{ route('documents.verify', $doc) }}', '{{ $doc->document_type }}', '{{ $doc->verification_status }}', '{{ addslashes($doc->admin_remarks ?? '') }}')">
                                                    <i class="fa-solid fa-shield-halved"></i>
                                                </button>
                                            @endif
                                            <!-- Delete Document -->
                                            @if(auth()->user()->isAdmin() || ($doc->uploaded_by === auth()->id() && $doc->verification_status === 'pending'))
                                                <button type="button"
                                                        class="btn btn-outline-danger py-1 px-2"
                                                        title="Delete Document"
                                                        onclick="confirmDelete('{{ route('documents.destroy', $doc) }}', '{{ $doc->document_type }}')">
                                                    <i class="fa-regular fa-trash-can"></i>
                                                </button>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-5">
                                        <div class="text-muted">
                                            <i class="fa-solid fa-file-arrow-up fs-1 d-block mb-3 opacity-50 text-warning"></i>
                                            <h6 class="fw-bold text-dark brand-font">No Documents in Vault</h6>
                                            <p class="small mb-3">Upload required documents like Aadhaar, 10th/12th Marksheets, Migration Certificates, etc.</p>
                                            <button type="button" class="btn btn-sm btn-luxury rounded-pill px-3" data-bs-toggle="modal" data-bs-target="#uploadDocModal">
                                                <i class="fa-solid fa-cloud-arrow-up me-1"></i>Upload First Document
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal 1: Upload Document -->
<div class="modal fade" id="uploadDocModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold text-dark brand-font">
                    <i class="fa-solid fa-cloud-arrow-up text-warning me-2"></i>Upload Student Document
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('documents.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="student_id" value="{{ $student->id }}">

                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Student</label>
                        <input type="text" class="form-control form-control-sm bg-light" value="{{ $student->full_name }} (Student ID: {{ $student->student_id }})" readonly>
                    </div>

                    <div class="mb-3">
                        <label for="document_type" class="form-label small fw-semibold">Document Type <span class="text-danger">*</span></label>
                        <select name="document_type" id="document_type" class="form-select" required>
                            <option value="">Select Document Type</option>
                            @foreach (\App\Models\Document::DOCUMENT_TYPES as $type)
                                <option value="{{ $type }}">{{ $type }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="document_file" class="form-label small fw-semibold">Select File (PDF, JPG, JPEG, PNG - Max 5 MB) <span class="text-danger">*</span></label>
                        <input type="file" name="document_file" id="document_file" class="form-control" accept=".pdf,.jpg,.jpeg,.png" required>
                        <div class="form-text small">Maximum file size: 5 MB. Supported formats: PDF, JPG, PNG.</div>
                    </div>
                </div>

                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light btn-sm rounded-pill px-3" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-luxury btn-sm rounded-pill px-4">
                        <i class="fa-solid fa-upload me-1"></i>Upload Document
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal 2: Replace Document -->
<div class="modal fade" id="replaceDocModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold text-dark brand-font">
                    <i class="fa-solid fa-arrow-rotate-right text-warning me-2"></i>Replace Document
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="replaceDocForm" method="POST" action="" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <p class="small text-muted mb-3" id="replaceDocPrompt"></p>
                    <div class="mb-3">
                        <label for="replace_document_file" class="form-label small fw-semibold">Select New File (Max 5 MB) <span class="text-danger">*</span></label>
                        <input type="file" name="document_file" id="replace_document_file" class="form-control" accept=".pdf,.jpg,.jpeg,.png" required>
                        <div class="form-text small">The existing file will be overwritten, and verification status will reset to pending.</div>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light btn-sm rounded-pill px-3" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-warning btn-sm text-dark fw-bold rounded-pill px-4">
                        <i class="fa-solid fa-arrow-rotate-right me-1"></i>Replace & Re-submit
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal 3: Admin Document Verification (Approve / Reject) -->
@if(auth()->user()->isAdmin())
<div class="modal fade" id="verifyDocModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold text-dark brand-font">
                    <i class="fa-solid fa-shield-halved text-warning me-2"></i>Official Document Verification
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="verifyDocForm" method="POST" action="">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Document Under Review</label>
                        <input type="text" id="verifyDocName" class="form-control form-control-sm bg-light" readonly>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Verification Decision <span class="text-danger">*</span></label>
                        <div class="d-flex gap-4">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="verification_status" id="statusApproved" value="approved" onchange="toggleRemarks(false)" required>
                                <label class="form-check-label text-success fw-bold" for="statusApproved">
                                    <i class="fa-solid fa-circle-check me-1"></i>Approve Document
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="verification_status" id="statusRejected" value="rejected" onchange="toggleRemarks(true)" required>
                                <label class="form-check-label text-danger fw-bold" for="statusRejected">
                                    <i class="fa-solid fa-circle-xmark me-1"></i>Reject Document
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3" id="remarksContainer">
                        <label for="admin_remarks" class="form-label small fw-semibold">
                            Admin Remarks / Reason for Rejection <span id="remarksRequiredAsterisk" class="text-danger d-none">*</span>
                        </label>
                        <textarea name="admin_remarks"
                                  id="admin_remarks"
                                  rows="3"
                                  class="form-control form-control-sm"
                                  placeholder="e.g. Scanned document is blurry, or signature missing..."></textarea>
                        <div class="form-text small">Mandatory when rejecting a document. Will be visible to staff and student.</div>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light btn-sm rounded-pill px-3" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-luxury btn-sm rounded-pill px-4">
                        <i class="fa-solid fa-check me-1"></i>Save Verification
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
    function openReplaceModal(actionUrl, docType) {
        document.getElementById('replaceDocForm').action = actionUrl;
        document.getElementById('replaceDocPrompt').innerText = `You are replacing the file for: ${docType}`;
        const modal = new bootstrap.Modal(document.getElementById('replaceDocModal'));
        modal.show();
    }

    function openVerifyModal(actionUrl, docType, currentStatus, remarks) {
        document.getElementById('verifyDocForm').action = actionUrl;
        document.getElementById('verifyDocName').value = docType;
        document.getElementById('admin_remarks').value = remarks || '';

        if (currentStatus === 'approved') {
            document.getElementById('statusApproved').checked = true;
            toggleRemarks(false);
        } else if (currentStatus === 'rejected') {
            document.getElementById('statusRejected').checked = true;
            toggleRemarks(true);
        } else {
            document.getElementById('statusApproved').checked = true;
            toggleRemarks(false);
        }

        const modal = new bootstrap.Modal(document.getElementById('verifyDocModal'));
        modal.show();
    }

    function toggleRemarks(isRequired) {
        const remarksInput = document.getElementById('admin_remarks');
        const asterisk = document.getElementById('remarksRequiredAsterisk');
        if (isRequired) {
            remarksInput.setAttribute('required', 'required');
            asterisk.classList.remove('d-none');
        } else {
            remarksInput.removeAttribute('required');
            asterisk.classList.add('d-none');
        }
    }

    function copyToClipboard(text, label) {
        if (!text) return;
        if (navigator.clipboard && window.isSecureContext) {
            navigator.clipboard.writeText(text).then(() => {
                alert(`${label} (${text}) copied to clipboard!`);
            }).catch(() => {
                prompt(`Copy ${label}:`, text);
            });
        } else {
            prompt(`Copy ${label}:`, text);
        }
    }
</script>
@endpush
