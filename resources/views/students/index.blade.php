@extends('layouts.app')

@section('title', 'Students Directory')
@section('page_title', 'Student Records & Academic Registry')

@section('content')
<div class="container-fluid px-0">
    <!-- Header with Action Buttons -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
        <div>
            <div class="d-flex align-items-center gap-2">
                <h4 class="fw-bold brand-font text-dark mb-0">Students Directory</h4>
                <span class="badge" style="background: var(--mu-gold-gradient); color: #040d1a; font-weight: 800; font-size: 0.72rem;">
                    {{ $students->total() }} ENROLLED
                </span>
            </div>
            <p class="text-muted small mb-0 mt-1">Student Document central repository with automated 6-digit Student IDs</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('students.export.excel', request()->query()) }}" class="btn btn-outline-success btn-sm rounded-pill px-3">
                <i class="fa-solid fa-file-excel me-1"></i>Export to Excel
            </a>
            <a href="{{ route('students.export.pdf', request()->query()) }}" target="_blank" class="btn btn-luxury-outline btn-sm rounded-pill px-3">
                <i class="fa-solid fa-print me-1"></i>Print Report
            </a>
            <a href="{{ route('students.create') }}" class="btn btn-luxury btn-sm rounded-pill px-3">
                <i class="fa-solid fa-user-plus me-1"></i>Register New Student
            </a>
        </div>
    </div>

    <!-- Advanced Filter Card -->
    <div class="card-luxury mb-4">
        <div class="card-body p-3 p-md-4">
            <form method="GET" action="{{ route('students.index') }}" id="filterForm">
                <div class="row g-3">
                    <!-- Keyword Search -->
                    <div class="col-md-4">
                        <label class="form-label small fw-bold text-muted text-uppercase" style="font-size: 0.72rem;">Search Records</label>
                        <div class="input-group input-group-sm">
                            <span class="input-group-text bg-light text-muted border-end-0">
                                <i class="fa-solid fa-magnifying-glass"></i>
                            </span>
                            <input type="text"
                                   name="search"
                                   class="form-control border-start-0"
                                   placeholder="Student ID, Enrollment No, Name, Mobile, Email..."
                                   value="{{ request('search') }}">
                        </div>
                    </div>

                    <!-- Department Filter -->
                    <div class="col-md-3">
                        <label class="form-label small fw-bold text-muted text-uppercase" style="font-size: 0.72rem;">Department</label>
                        <select name="department_id" id="filter_department_id" class="form-select form-select-sm">
                            <option value="">All Departments</option>
                            @foreach ($departments as $dept)
                                <option value="{{ $dept->id }}" {{ request('department_id') == $dept->id ? 'selected' : '' }}>
                                    {{ $dept->name }} ({{ $dept->code }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Course Filter -->
                    <div class="col-md-3">
                        <label class="form-label small fw-bold text-muted text-uppercase" style="font-size: 0.72rem;">Course / Program</label>
                        <select name="course_id" id="filter_course_id" class="form-select form-select-sm">
                            <option value="">All Courses</option>
                            @foreach ($courses as $c)
                                <option value="{{ $c->id }}" data-department="{{ $c->department_id }}" {{ request('course_id') == $c->id ? 'selected' : '' }}>
                                    {{ $c->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Semester Filter -->
                    <div class="col-md-2">
                        <label class="form-label small fw-bold text-muted text-uppercase" style="font-size: 0.72rem;">Semester</label>
                        <select name="semester" class="form-select form-select-sm">
                            <option value="">All Semesters</option>
                            @for ($i = 1; $i <= 8; $i++)
                                <option value="{{ $i }}" {{ request('semester') == $i ? 'selected' : '' }}>Semester {{ $i }}</option>
                            @endfor
                        </select>
                    </div>

                    <!-- Document Verification Status Filter -->
                    <div class="col-md-3">
                        <label class="form-label small fw-bold text-muted text-uppercase" style="font-size: 0.72rem;">Document Status</label>
                        <select name="doc_status" class="form-select form-select-sm">
                            <option value="">All Verification Statuses</option>
                            <option value="has_pending" {{ request('doc_status') === 'has_pending' ? 'selected' : '' }}>Pending Verification</option>
                            <option value="all_approved" {{ request('doc_status') === 'all_approved' ? 'selected' : '' }}>All Approved</option>
                            <option value="has_rejected" {{ request('doc_status') === 'has_rejected' ? 'selected' : '' }}>Has Rejected Docs</option>
                            <option value="no_documents" {{ request('doc_status') === 'no_documents' ? 'selected' : '' }}>No Documents Uploaded</option>
                        </select>
                    </div>

                    <!-- Admission Date Range -->
                    <div class="col-md-2">
                        <label class="form-label small fw-bold text-muted text-uppercase" style="font-size: 0.72rem;">Admitted From</label>
                        <input type="date" name="date_from" class="form-control form-control-sm" value="{{ request('date_from') }}">
                    </div>

                    <div class="col-md-2">
                        <label class="form-label small fw-bold text-muted text-uppercase" style="font-size: 0.72rem;">Admitted To</label>
                        <input type="date" name="date_to" class="form-control form-control-sm" value="{{ request('date_to') }}">
                    </div>

                    <!-- Buttons -->
                    <div class="col-md-5 d-flex align-items-end gap-2">
                        <button type="submit" class="btn btn-sm btn-luxury flex-grow-1 rounded-pill">
                            <i class="fa-solid fa-filter me-1"></i>Apply Filters
                        </button>
                        <a href="{{ route('students.index') }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
                            <i class="fa-solid fa-rotate-left me-1"></i>Reset
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Students Table Card -->
    <div class="card-luxury">
        <div class="table-responsive">
            <table class="table table-luxury table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>Student & ID</th>
                        <th>Contact Information</th>
                        <th>Department & Course</th>
                        <th>Semester</th>
                        <th>Admission Date</th>
                        <th>Document Verification</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($students as $student)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <img src="{{ $student->profile_photo_url }}"
                                         alt="{{ $student->full_name }}"
                                         class="rounded-circle me-3 border border-warning shadow-sm"
                                         style="width: 44px; height: 44px; object-fit: cover;">
                                    <div>
                                        <a href="{{ route('students.show', $student) }}" class="fw-bold text-dark text-decoration-none">
                                            {{ $student->full_name }}
                                        </a>
                                        <div class="d-flex align-items-center gap-1 mt-1 flex-wrap">
                                            <span class="badge-student-id" title="6-digit Numeric Student ID">
                                                <i class="fa-solid fa-hashtag me-1"></i>{{ $student->student_id }}
                                            </span>
                                            @if($student->enrollment_number)
                                                <span class="badge-enrollment" title="University Enrollment Number">
                                                    <i class="fa-solid fa-award text-warning me-1"></i>ENR: {{ $student->enrollment_number }}
                                                </span>
                                            @endif
                                            <span class="badge bg-light text-muted border" style="font-size: 0.7rem;">
                                                {{ $student->gender }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="small fw-semibold text-dark">{{ $student->email }}</div>
                                <div class="small text-muted"><i class="fa-solid fa-phone me-1 text-warning" style="font-size:0.75rem;"></i>{{ $student->mobile_number }}</div>
                            </td>
                            <td>
                                <div class="fw-bold text-dark small">{{ $student->course->name ?? 'Course Pending' }}</div>
                                <div class="small text-muted" style="font-size: 0.75rem;">
                                    <i class="fa-solid fa-building-columns me-1 text-warning"></i>{{ $student->department->name ?? 'Dept Pending' }}
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-dark text-warning border border-warning px-2 py-1 font-monospace" style="font-size: 0.74rem;">
                                    Sem {{ $student->semester }}
                                </span>
                            </td>
                            <td class="small text-muted">
                                {{ $student->admission_date ? $student->admission_date->format('d M Y') : 'N/A' }}
                            </td>
                            <td>
                                @php
                                    $totalDocs = $student->documents->count();
                                    $approved = $student->documents->where('verification_status', 'approved')->count();
                                    $pending = $student->documents->where('verification_status', 'pending')->count();
                                    $rejected = $student->documents->where('verification_status', 'rejected')->count();
                                @endphp
                                @if ($totalDocs === 0)
                                    <span class="badge bg-light text-muted border">No docs uploaded</span>
                                @else
                                    <div class="d-flex gap-1 flex-wrap">
                                        @if($approved > 0)
                                            <span class="badge badge-approved" title="{{ $approved }} Approved Documents">
                                                <i class="fa-solid fa-check me-1"></i>{{ $approved }} Approved
                                            </span>
                                        @endif
                                        @if($pending > 0)
                                            <span class="badge badge-pending" title="{{ $pending }} Pending Review">
                                                <i class="fa-solid fa-clock me-1"></i>{{ $pending }} Pending
                                            </span>
                                        @endif
                                        @if($rejected > 0)
                                            <span class="badge badge-rejected" title="{{ $rejected }} Rejected Documents">
                                                <i class="fa-solid fa-xmark me-1"></i>{{ $rejected }} Rejected
                                            </span>
                                        @endif
                                    </div>
                                @endif
                            </td>
                            <td class="text-end">
                                <div class="btn-group btn-group-sm">
                                    <a href="{{ route('students.show', $student) }}" class="btn btn-luxury-outline py-1 px-2" title="View Profile & Documents">
                                        <i class="fa-regular fa-eye"></i>
                                    </a>
                                    <a href="{{ route('students.edit', $student) }}" class="btn btn-outline-secondary py-1 px-2" title="Edit Student">
                                        <i class="fa-regular fa-pen-to-square"></i>
                                    </a>
                                    <a href="{{ route('students.print', $student) }}" target="_blank" class="btn btn-outline-info py-1 px-2" title="Print Dossier">
                                        <i class="fa-solid fa-print"></i>
                                    </a>
                                    @if(auth()->user()->isAdmin())
                                        <button type="button"
                                                class="btn btn-outline-danger py-1 px-2"
                                                title="Delete Student"
                                                onclick="confirmDelete('{{ route('students.destroy', $student) }}', '{{ addslashes($student->full_name) }} ({{ $student->student_id }})')">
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
                                    <i class="fa-solid fa-user-slash fs-1 d-block mb-3 opacity-50 text-warning"></i>
                                    <h5 class="fw-bold brand-font text-dark">No Students Found</h5>
                                    <p class="small mb-3">No student matched your search parameters. Try adjusting the filters.</p>
                                    <a href="{{ route('students.create') }}" class="btn btn-sm btn-luxury rounded-pill px-4">
                                        <i class="fa-solid fa-user-plus me-1"></i>Register New Student
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($students->hasPages())
            <div class="card-footer bg-transparent d-flex justify-content-between align-items-center py-3 border-top">
                <small class="text-muted">
                    Showing {{ $students->firstItem() }} to {{ $students->lastItem() }} of {{ $students->total() }} students
                </small>
                <div>
                    {{ $students->links('pagination::bootstrap-5') }}
                </div>
            </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Dynamic Course filtering based on Department selection in Filter Bar
    document.addEventListener('DOMContentLoaded', function () {
        const deptSelect = document.getElementById('filter_department_id');
        const courseSelect = document.getElementById('filter_course_id');

        if (deptSelect && courseSelect) {
            function filterCourses() {
                const selectedDept = deptSelect.value;
                const currentCourse = courseSelect.value;

                Array.from(courseSelect.options).forEach(opt => {
                    if (!opt.value) return; // Keep "All Courses"
                    const deptId = opt.getAttribute('data-department');
                    if (!selectedDept || deptId === selectedDept) {
                        opt.style.display = '';
                    } else {
                        opt.style.display = 'none';
                        if (opt.value === currentCourse) {
                            courseSelect.value = '';
                        }
                    }
                });
            }

            deptSelect.addEventListener('change', filterCourses);
            filterCourses();
        }
    });
</script>
@endpush
