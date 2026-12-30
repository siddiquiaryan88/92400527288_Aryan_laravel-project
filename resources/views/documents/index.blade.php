@extends('layouts.app')

@section('title', 'Document Management')
@section('page_title', 'Master Document Repository')

@section('content')
<div class="container-fluid px-0">
    <!-- Header -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
        <div>
            <div class="d-flex align-items-center gap-2">
                <h4 class="fw-bold brand-font text-dark mb-0">Student Documents Vault</h4>
                <span class="badge" style="background: var(--mu-gold-gradient); color: #040d1a; font-weight: 800; font-size: 0.72rem;">
                    {{ $documents->total() }} ARCHIVED FILES
                </span>
            </div>
            <p class="text-muted small mb-0 mt-1">Student Document centralized digital repository for identity, marks, and certificate verification</p>
        </div>
        <div class="d-flex gap-2">
            @if (!auth()->user()->isStudent())
                <a href="{{ route('students.index') }}" class="btn btn-luxury-outline btn-sm rounded-pill px-3">
                    <i class="fa-solid fa-user-graduate me-1"></i>Students Directory
                </a>
            @endif
        </div>
    </div>

    <!-- Filter & Search Toolbar -->
    <div class="card-luxury mb-4">
        <div class="card-body p-3">
            <form method="GET" action="{{ route('documents.index') }}">
                <div class="row g-2 align-items-center">
                    <!-- Search Input -->
                    <div class="col-md-4">
                        <div class="input-group input-group-sm">
                            <span class="input-group-text bg-light text-muted border-end-0">
                                <i class="fa-solid fa-magnifying-glass text-warning"></i>
                            </span>
                            <input type="text"
                                   name="search"
                                   class="form-control border-start-0"
                                   placeholder="Student name, 6-digit ID or file name..."
                                   value="{{ request('search') }}">
                        </div>
                    </div>

                    <!-- Status Filter -->
                    <div class="col-md-3">
                        <select name="status" class="form-select form-select-sm">
                            <option value="">All Verification Statuses</option>
                            <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending Review</option>
                            <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>Approved</option>
                            <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Rejected</option>
                        </select>
                    </div>

                    <!-- Document Type Filter -->
                    <div class="col-md-3">
                        <select name="document_type" class="form-select form-select-sm">
                            <option value="">All Document Types</option>
                            @foreach ($documentTypes as $type)
                                <option value="{{ $type }}" {{ request('document_type') === $type ? 'selected' : '' }}>
                                    {{ $type }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Action Buttons -->
                    <div class="col-md-2 d-flex gap-1">
                        <button type="submit" class="btn btn-luxury btn-sm flex-grow-1 rounded-pill">
                            <i class="fa-solid fa-filter me-1"></i>Filter
                        </button>
                        <a href="{{ route('documents.index') }}" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
                            <i class="fa-solid fa-rotate-left"></i>
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Documents List Table -->
    <div class="card-luxury">
        <div class="table-responsive">
            <table class="table table-luxury table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>Document & File</th>
                        <th>Student & ID</th>
                        <th>Course / Dept</th>
                        <th>Status</th>
                        <th>Verification Details</th>
                        <th>Uploaded By</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($documents as $doc)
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
                                <a href="{{ route('students.show', $doc->student) }}" class="fw-bold text-dark text-decoration-none small d-block">
                                    {{ $doc->student->full_name }}
                                </a>
                                <span class="badge-student-id" style="font-size: 0.68rem; padding: 0.15rem 0.45rem;">
                                    <i class="fa-solid fa-hashtag me-1"></i>{{ $doc->student->student_id }}
                                </span>
                            </td>
                            <td>
                                <div class="small fw-semibold text-dark">{{ $doc->student->course->code ?? 'N/A' }}</div>
                                <small class="text-muted">{{ $doc->student->department->code ?? 'N/A' }}</small>
                            </td>
                            <td>
                                @if ($doc->verification_status === 'approved')
                                    <span class="badge badge-approved">
                                        <i class="fa-solid fa-circle-check me-1"></i>Approved
                                    </span>
                                @elseif ($doc->verification_status === 'rejected')
                                    <span class="badge badge-rejected" title="{{ $doc->admin_remarks }}">
                                        <i class="fa-solid fa-circle-xmark me-1"></i>Rejected
                                    </span>
                                @else
                                    <span class="badge badge-pending">
                                        <i class="fa-solid fa-hourglass-half me-1"></i>Pending
                                    </span>
                                @endif
                            </td>
                            <td>
                                @if ($doc->verification_status === 'approved')
                                    <div class="small text-success" style="font-size: 0.72rem;">
                                        <i class="fa-solid fa-check me-1"></i>By {{ $doc->verifier->name ?? 'Admin' }}<br>
                                        {{ $doc->verified_at ? $doc->verified_at->format('d M Y') : '' }}
                                    </div>
                                @elseif ($doc->verification_status === 'rejected')
                                    <div class="small text-danger" style="font-size: 0.72rem;">
                                        <strong>Reason:</strong> {{ $doc->admin_remarks ?: 'No remarks' }}
                                    </div>
                                @else
                                    <span class="small text-muted" style="font-size: 0.72rem;">Awaiting Review</span>
                                @endif
                            </td>
                            <td class="small text-muted" style="font-size: 0.75rem;">
                                {{ $doc->uploader->name ?? 'System' }}<br>
                                {{ $doc->created_at->format('d M Y, h:i A') }}
                            </td>
                            <td class="text-end">
                                <div class="btn-group btn-group-sm">
                                    <!-- View/Stream -->
                                    <a href="{{ route('documents.view', $doc) }}" target="_blank" class="btn btn-outline-secondary py-1 px-2" title="View Document">
                                        <i class="fa-regular fa-eye"></i>
                                    </a>
                                    <!-- Download -->
                                    <a href="{{ route('documents.download', $doc) }}" class="btn btn-outline-secondary py-1 px-2" title="Download File">
                                        <i class="fa-solid fa-download"></i>
                                    </a>
                                    <!-- Replace -->
                                    <button type="button"
                                            class="btn btn-outline-warning py-1 px-2"
                                            title="Replace File"
                                            onclick="openReplaceModal('{{ route('documents.replace', $doc) }}', '{{ $doc->document_type }} - {{ addslashes($doc->student->full_name) }}')">
                                        <i class="fa-solid fa-arrow-rotate-right"></i>
                                    </button>
                                    <!-- Admin Verify -->
                                    @if(auth()->user()->isAdmin())
                                        <button type="button"
                                                class="btn btn-outline-success py-1 px-2"
                                                title="Approve / Reject Document"
                                                onclick="openVerifyModal('{{ route('documents.verify', $doc) }}', '{{ $doc->document_type }} ({{ addslashes($doc->student->full_name) }})', '{{ $doc->verification_status }}', '{{ addslashes($doc->admin_remarks ?? '') }}')">
                                            <i class="fa-solid fa-shield-halved"></i>
                                        </button>
                                    @endif
                                    <!-- Delete -->
                                    @if(auth()->user()->isAdmin() || ($doc->uploaded_by === auth()->id() && $doc->verification_status === 'pending'))
                                        <button type="button"
                                                class="btn btn-outline-danger py-1 px-2"
                                                title="Delete Document"
                                                onclick="confirmDelete('{{ route('documents.destroy', $doc) }}', '{{ $doc->document_type }} of {{ addslashes($doc->student->full_name) }}')">
                                            <i class="fa-regular fa-trash-can"></i>
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5">
                                <div class="text-muted">
                                    <i class="fa-solid fa-folder-open fs-1 d-block mb-3 opacity-50 text-warning"></i>
                                    <h6 class="fw-bold brand-font text-dark">No Documents Found</h6>
                                    <p class="small mb-0">Documents will appear here once uploaded under student profile dossiers.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($documents->hasPages())
            <div class="card-footer bg-transparent d-flex justify-content-between align-items-center py-3 border-top">
                <small class="text-muted">
                    Showing {{ $documents->firstItem() }} to {{ $documents->lastItem() }} of {{ $documents->total() }} documents
                </small>
                <div>
                    {{ $documents->links('pagination::bootstrap-5') }}
                </div>
            </div>
        @endif
    </div>
</div>

<!-- Modal: Replace Document -->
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
                        <label for="doc_replace_file" class="form-label small fw-semibold">Select New File (Max 5 MB) <span class="text-danger">*</span></label>
                        <input type="file" name="document_file" id="doc_replace_file" class="form-control" accept=".pdf,.jpg,.jpeg,.png" required>
                        <div class="form-text small">Status will reset to pending review upon replacement.</div>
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

<!-- Modal: Admin Document Verification -->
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
                        <label class="form-label small fw-semibold">Document Details</label>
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
                            Admin Remarks / Reason for Rejection <span id="remarksAsterisk" class="text-danger d-none">*</span>
                        </label>
                        <textarea name="admin_remarks"
                                  id="admin_remarks"
                                  rows="3"
                                  class="form-control form-control-sm"
                                  placeholder="Provide feedback on why this document is rejected..."></textarea>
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
    function openReplaceModal(actionUrl, docDescription) {
        document.getElementById('replaceDocForm').action = actionUrl;
        document.getElementById('replaceDocPrompt').innerText = `You are replacing the file for: ${docDescription}`;
        const modal = new bootstrap.Modal(document.getElementById('replaceDocModal'));
        modal.show();
    }

    function openVerifyModal(actionUrl, docDescription, currentStatus, remarks) {
        document.getElementById('verifyDocForm').action = actionUrl;
        document.getElementById('verifyDocName').value = docDescription;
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
        const asterisk = document.getElementById('remarksAsterisk');
        if (isRequired) {
            remarksInput.setAttribute('required', 'required');
            asterisk.classList.remove('d-none');
        } else {
            remarksInput.removeAttribute('required');
            asterisk.classList.add('d-none');
        }
    }
</script>
@endpush
