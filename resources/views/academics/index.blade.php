@extends('layouts.app')

@section('title', 'Departments & Courses')
@section('page_title', 'Academic Hierarchy & Programs')

@section('content')
<div class="container-fluid px-0">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
        <div>
            <div class="d-flex align-items-center gap-2">
                <h4 class="fw-bold brand-font text-dark mb-0">Academic Departments & Courses</h4>
                <span class="badge" style="background: var(--mu-gold-gradient); color: #040d1a; font-weight: 800; font-size: 0.72rem;">
                    {{ $departments->count() }} FACULTIES
                </span>
            </div>
            <p class="text-muted small mb-0 mt-1">Student Document academic faculty departments, degree programs, and enrollment tracks.</p>
        </div>
        <div class="d-flex gap-2">
            <button type="button" class="btn btn-luxury-outline btn-sm rounded-pill px-3" data-bs-toggle="modal" data-bs-target="#newDeptModal">
                <i class="fa-solid fa-plus me-1"></i>Add Department
            </button>
            <button type="button" class="btn btn-luxury btn-sm rounded-pill px-3" data-bs-toggle="modal" data-bs-target="#newCourseModal">
                <i class="fa-solid fa-graduation-cap me-1"></i>Add Course
            </button>
        </div>
    </div>

    <div class="row g-4">
        <!-- Departments Column -->
        <div class="col-lg-5">
            <div class="card-luxury h-100">
                <div class="card-header bg-transparent d-flex justify-content-between align-items-center py-3">
                    <h6 class="fw-bold mb-0 text-dark brand-font">
                        <i class="fa-solid fa-building-columns text-warning me-2"></i>Academic Departments
                    </h6>
                    <span class="badge bg-light text-muted border">{{ $departments->count() }} total</span>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light small text-muted text-uppercase">
                            <tr>
                                <th>Department</th>
                                <th>Code</th>
                                <th>Students</th>
                                <th class="text-end">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($departments as $dept)
                                <tr>
                                    <td>
                                        <div class="fw-bold text-dark small">{{ $dept->name }}</div>
                                        <small class="text-muted">{{ $dept->courses_count }} courses offered</small>
                                    </td>
                                    <td>
                                        <span class="badge bg-secondary-subtle text-secondary font-monospace">{{ $dept->code }}</span>
                                    </td>
                                    <td>
                                        <span class="badge-student-id" style="font-size: 0.68rem; padding: 0.15rem 0.45rem;">
                                            {{ $dept->students_count }} Enrolled
                                        </span>
                                    </td>
                                    <td class="text-end">
                                        <div class="btn-group btn-group-sm">
                                            <button type="button"
                                                    class="btn btn-outline-secondary py-1 px-2"
                                                    title="Edit Department"
                                                    onclick="editDept('{{ route('departments.update', $dept) }}', '{{ addslashes($dept->name) }}', '{{ $dept->code }}', '{{ addslashes($dept->description ?? '') }}')">
                                                <i class="fa-regular fa-pen-to-square"></i>
                                            </button>
                                            @if($dept->students_count == 0)
                                                <button type="button"
                                                        class="btn btn-outline-danger py-1 px-2"
                                                        title="Delete Department"
                                                        onclick="confirmDelete('{{ route('departments.destroy', $dept) }}', 'Department {{ addslashes($dept->name) }}')">
                                                    <i class="fa-regular fa-trash-can"></i>
                                                </button>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center py-4 text-muted small">No departments configured yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Courses Column -->
        <div class="col-lg-7">
            <div class="card-luxury h-100">
                <div class="card-header bg-transparent d-flex justify-content-between align-items-center py-3">
                    <h6 class="fw-bold mb-0 text-dark brand-font">
                        <i class="fa-solid fa-graduation-cap text-warning me-2"></i>Degree & Diploma Courses
                    </h6>
                    <span class="badge bg-light text-muted border">{{ $courses->count() }} total</span>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light small text-muted text-uppercase">
                            <tr>
                                <th>Course Name</th>
                                <th>Department</th>
                                <th>Duration</th>
                                <th>Students</th>
                                <th class="text-end">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($courses as $c)
                                <tr>
                                    <td>
                                        <div class="fw-bold text-dark small">{{ $c->name }}</div>
                                        <span class="badge bg-light text-secondary border font-monospace" style="font-size: 0.7rem;">{{ $c->code }}</span>
                                    </td>
                                    <td class="small text-secondary">
                                        <span class="badge bg-dark text-warning border border-warning" style="font-size: 0.7rem;">
                                            {{ $c->department->code ?? 'N/A' }}
                                        </span>
                                    </td>
                                    <td class="small text-muted">
                                        {{ $c->duration_years }} Yrs &bull; {{ $c->semesters_count }} Sem
                                    </td>
                                    <td>
                                        <span class="badge bg-primary-subtle text-primary fw-bold">{{ $c->students_count }}</span>
                                    </td>
                                    <td class="text-end">
                                        <div class="btn-group btn-group-sm">
                                            <button type="button"
                                                    class="btn btn-outline-secondary py-1 px-2"
                                                    title="Edit Course"
                                                    onclick="editCourse('{{ route('courses.update', $c) }}', '{{ $c->department_id }}', '{{ addslashes($c->name) }}', '{{ $c->code }}', '{{ $c->duration_years }}', '{{ $c->semesters_count }}', '{{ addslashes($c->description ?? '') }}')">
                                                <i class="fa-regular fa-pen-to-square"></i>
                                            </button>
                                            @if($c->students_count == 0)
                                                <button type="button"
                                                        class="btn btn-outline-danger py-1 px-2"
                                                        title="Delete Course"
                                                        onclick="confirmDelete('{{ route('courses.destroy', $c) }}', 'Course {{ addslashes($c->name) }}')">
                                                    <i class="fa-regular fa-trash-can"></i>
                                                </button>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-4 text-muted small">No courses configured yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal: New Department -->
<div class="modal fade" id="newDeptModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold text-dark brand-font" id="deptModalTitle">
                    <i class="fa-solid fa-building-columns text-warning me-2"></i>Add New Department
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="deptForm" method="POST" action="{{ route('departments.store') }}">
                @csrf
                <div id="deptMethodField"></div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="dept_name" class="form-label small fw-semibold">Department Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" id="dept_name" class="form-control" placeholder="e.g. Computer Science & Engineering" required>
                    </div>
                    <div class="mb-3">
                        <label for="dept_code" class="form-label small fw-semibold">Department Code <span class="text-danger">*</span></label>
                        <input type="text" name="code" id="dept_code" class="form-control font-monospace text-uppercase" placeholder="e.g. CSE" required>
                    </div>
                    <div class="mb-3">
                        <label for="dept_description" class="form-label small fw-semibold">Description</label>
                        <textarea name="description" id="dept_description" rows="2" class="form-control" placeholder="Optional brief summary..."></textarea>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light btn-sm rounded-pill px-3" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-luxury btn-sm rounded-pill px-4">Save Department</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal: New Course -->
<div class="modal fade" id="newCourseModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold text-dark brand-font" id="courseModalTitle">
                    <i class="fa-solid fa-graduation-cap text-warning me-2"></i>Add New Course
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="courseForm" method="POST" action="{{ route('courses.store') }}">
                @csrf
                <div id="courseMethodField"></div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="course_department_id" class="form-label small fw-semibold">Department <span class="text-danger">*</span></label>
                        <select name="department_id" id="course_department_id" class="form-select" required>
                            <option value="">Select Department</option>
                            @foreach ($departments as $d)
                                <option value="{{ $d->id }}">{{ $d->name }} ({{ $d->code }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="course_name" class="form-label small fw-semibold">Course Program Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" id="course_name" class="form-control" placeholder="e.g. B.Tech Computer Science" required>
                    </div>
                    <div class="mb-3">
                        <label for="course_code" class="form-label small fw-semibold">Course Code <span class="text-danger">*</span></label>
                        <input type="text" name="code" id="course_code" class="form-control font-monospace text-uppercase" placeholder="e.g. BTECH-CSE" required>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label for="course_duration_years" class="form-label small fw-semibold">Duration (Years) <span class="text-danger">*</span></label>
                            <input type="number" name="duration_years" id="course_duration_years" class="form-control" value="4" min="1" max="6" required>
                        </div>
                        <div class="col-6">
                            <label for="course_semesters_count" class="form-label small fw-semibold">Total Semesters <span class="text-danger">*</span></label>
                            <input type="number" name="semesters_count" id="course_semesters_count" class="form-control" value="8" min="1" max="12" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="course_description" class="form-label small fw-semibold">Description</label>
                        <textarea name="description" id="course_description" rows="2" class="form-control" placeholder="Optional course description..."></textarea>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light btn-sm rounded-pill px-3" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-luxury btn-sm rounded-pill px-4">Save Course</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function editDept(actionUrl, name, code, description) {
        document.getElementById('deptForm').action = actionUrl;
        document.getElementById('deptModalTitle').innerHTML = '<i class="fa-solid fa-building-columns text-warning me-2"></i>Edit Department';
        document.getElementById('deptMethodField').innerHTML = '@method("PUT")';
        document.getElementById('dept_name').value = name;
        document.getElementById('dept_code').value = code;
        document.getElementById('dept_description').value = description;
        const modal = new bootstrap.Modal(document.getElementById('newDeptModal'));
        modal.show();
    }

    function editCourse(actionUrl, deptId, name, code, duration, sems, description) {
        document.getElementById('courseForm').action = actionUrl;
        document.getElementById('courseModalTitle').innerHTML = '<i class="fa-solid fa-graduation-cap text-warning me-2"></i>Edit Course';
        document.getElementById('courseMethodField').innerHTML = '@method("PUT")';
        document.getElementById('course_department_id').value = deptId;
        document.getElementById('course_name').value = name;
        document.getElementById('course_code').value = code;
        document.getElementById('course_duration_years').value = duration;
        document.getElementById('course_semesters_count').value = sems;
        document.getElementById('course_description').value = description;
        const modal = new bootstrap.Modal(document.getElementById('newCourseModal'));
        modal.show();
    }
</script>
@endpush
