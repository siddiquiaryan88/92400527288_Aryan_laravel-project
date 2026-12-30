@extends('layouts.app')

@section('title', 'Edit ' . $student->full_name . ' | Student Document')
@section('page_title', 'Edit Student Information')

@section('content')
<div class="container-fluid px-0">
    <div class="row justify-content-center">
        <div class="col-lg-10 col-xl-9">
            <div class="d-flex align-items-center justify-content-between mb-4">
                <div>
                    <h4 class="fw-bold brand-font text-dark mb-1">Edit Student: {{ $student->full_name }}</h4>
                    <p class="text-muted small mb-0">Update personal dossier, academic department/course enrollment, and contact information.</p>
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('students.show', $student) }}" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
                        <i class="fa-solid fa-arrow-left me-1"></i>View Profile
                    </a>
                </div>
            </div>

            <div class="card-luxury">
                <div class="card-body p-4 p-md-5">
                    <form action="{{ route('students.update', $student) }}" method="POST" enctype="multipart/form-data" novalidate>
                        @csrf
                        @method('PUT')

                        <!-- Section: Unique Identifiers -->
                        <div class="p-3 bg-light rounded-3 mb-4 border" style="border-left: 4px solid var(--mu-gold) !important;">
                            <h6 class="fw-bold brand-font text-dark text-uppercase mb-2 small">
                                <i class="fa-solid fa-id-card text-warning me-2"></i>1. Distinct Student Identifiers
                            </h6>
                            <p class="text-muted small mb-3">Both Student ID (Campus & Access ID) and University Enrollment Number are maintained distinctly for complete traceability.</p>

                            <div class="row g-3">
                                <!-- Student ID (Readonly - Not manually editable) -->
                                <div class="col-md-6">
                                    <label class="form-label small fw-semibold">
                                        Student ID <span class="badge-student-id ms-1" style="font-size:0.68rem;">Read-Only / Permanent</span>
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light text-muted"><i class="fa-solid fa-hashtag text-warning"></i></span>
                                        <input type="text"
                                               class="form-control font-monospace bg-light fw-bold text-dark"
                                               value="{{ $student->student_id }}"
                                               readonly
                                               disabled>
                                    </div>
                                    <div class="form-text small">Permanent 6-digit numeric Student ID (system-locked & cannot be altered).</div>
                                </div>

                                <!-- Enrollment Number -->
                                <div class="col-md-6">
                                    <label for="enrollment_number" class="form-label small fw-semibold">
                                        Enrollment Number <span class="text-muted fw-normal">(University Board Registration)</span>
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-white text-muted"><i class="fa-solid fa-award text-warning"></i></span>
                                        <input type="text"
                                               name="enrollment_number"
                                               id="enrollment_number"
                                               class="form-control font-monospace @error('enrollment_number') is-invalid @enderror"
                                               placeholder="e.g. 92200103001"
                                               value="{{ old('enrollment_number', $student->enrollment_number) }}">
                                    </div>
                                    <div class="form-text small">Official university registration number used on marksheets and degree records.</div>
                                    @error('enrollment_number')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Section: Personal Details -->
                        <h6 class="fw-bold text-dark brand-font text-uppercase border-bottom pb-2 mb-3 small">
                            <i class="fa-regular fa-user text-warning me-2"></i>2. Personal Details
                        </h6>

                        <div class="row g-3 mb-4">
                            <!-- Full Name -->
                            <div class="col-md-6">
                                <label for="full_name" class="form-label small fw-semibold">Full Name <span class="text-danger">*</span></label>
                                <input type="text"
                                       name="full_name"
                                       id="full_name"
                                       class="form-control @error('full_name') is-invalid @enderror"
                                       value="{{ old('full_name', $student->full_name) }}"
                                       required>
                                @error('full_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Email Address -->
                            <div class="col-md-6">
                                <label for="email" class="form-label small fw-semibold">Email Address <span class="text-danger">*</span></label>
                                <input type="email"
                                       name="email"
                                       id="email"
                                       class="form-control @error('email') is-invalid @enderror"
                                       value="{{ old('email', $student->email) }}"
                                       required>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Mobile Number -->
                            <div class="col-md-4">
                                <label for="mobile_number" class="form-label small fw-semibold">Mobile Number <span class="text-danger">*</span></label>
                                <input type="text"
                                       name="mobile_number"
                                       id="mobile_number"
                                       class="form-control @error('mobile_number') is-invalid @enderror"
                                       value="{{ old('mobile_number', $student->mobile_number) }}"
                                       required>
                                @error('mobile_number')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Date of Birth -->
                            <div class="col-md-4">
                                <label for="date_of_birth" class="form-label small fw-semibold">Date of Birth <span class="text-danger">*</span></label>
                                <input type="date"
                                       name="date_of_birth"
                                       id="date_of_birth"
                                       class="form-control @error('date_of_birth') is-invalid @enderror"
                                       value="{{ old('date_of_birth', $student->date_of_birth ? $student->date_of_birth->format('Y-m-d') : '') }}"
                                       required>
                                @error('date_of_birth')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Gender -->
                            <div class="col-md-4">
                                <label for="gender" class="form-label small fw-semibold">Gender <span class="text-danger">*</span></label>
                                <select name="gender" id="gender" class="form-select @error('gender') is-invalid @enderror" required>
                                    <option value="Male" {{ old('gender', $student->gender) === 'Male' ? 'selected' : '' }}>Male</option>
                                    <option value="Female" {{ old('gender', $student->gender) === 'Female' ? 'selected' : '' }}>Female</option>
                                    <option value="Other" {{ old('gender', $student->gender) === 'Other' ? 'selected' : '' }}>Other</option>
                                </select>
                                @error('gender')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Address -->
                            <div class="col-12">
                                <label for="address" class="form-label small fw-semibold">Residential Address</label>
                                <textarea name="address"
                                          id="address"
                                          rows="2"
                                          class="form-control @error('address') is-invalid @enderror">{{ old('address', $student->address) }}</textarea>
                                @error('address')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Section: Academic Details & Auto Dropdowns -->
                        <h6 class="fw-bold text-dark brand-font text-uppercase border-bottom pb-2 mb-3 small">
                            <i class="fa-solid fa-graduation-cap text-warning me-2"></i>3. Academic Department & Course Selection
                        </h6>

                        <div class="row g-3 mb-4">
                            <!-- Department -->
                            <div class="col-md-6">
                                <label for="department_id" class="form-label small fw-semibold">
                                    Academic Department / Faculty <span class="text-danger">*</span>
                                </label>
                                <select name="department_id" id="department_id" class="form-select @error('department_id') is-invalid @enderror" required onchange="onDepartmentChanged()">
                                    <option value="">-- Select Department --</option>
                                    @foreach ($departments as $dept)
                                        <option value="{{ $dept->id }}" {{ old('department_id', $student->department_id) == $dept->id ? 'selected' : '' }}>
                                            {{ $dept->name }} ({{ $dept->code }})
                                        </option>
                                    @endforeach
                                </select>
                                <small class="text-muted" style="font-size: 0.72rem;">Selecting a department automatically populates its courses.</small>
                                @error('department_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Course -->
                            <div class="col-md-6">
                                <label for="course_id" class="form-label small fw-semibold">
                                    Course / Degree Program <span class="text-danger">*</span>
                                </label>
                                <select name="course_id" id="course_id" class="form-select @error('course_id') is-invalid @enderror" required onchange="onCourseChanged()">
                                    <option value="">-- Select Course --</option>
                                    @foreach ($courses as $c)
                                        <option value="{{ $c->id }}"
                                                data-dept="{{ $c->department_id }}"
                                                {{ old('course_id', $student->course_id) == $c->id ? 'selected' : '' }}>
                                            {{ $c->name }} ({{ $c->code }})
                                        </option>
                                    @endforeach
                                </select>
                                <small class="text-muted" style="font-size: 0.72rem;">Automatically filtered based on selected department.</small>
                                @error('course_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Semester -->
                            <div class="col-md-6">
                                <label for="semester" class="form-label small fw-semibold">Current Semester <span class="text-danger">*</span></label>
                                <select name="semester" id="semester" class="form-select @error('semester') is-invalid @enderror" required>
                                    @for ($s = 1; $s <= 8; $s++)
                                        <option value="{{ $s }}" {{ old('semester', $student->semester) == $s ? 'selected' : '' }}>Semester {{ $s }}</option>
                                    @endfor
                                </select>
                                @error('semester')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Admission Date -->
                            <div class="col-md-6">
                                <label for="admission_date" class="form-label small fw-semibold">Admission Date <span class="text-danger">*</span></label>
                                <input type="date"
                                       name="admission_date"
                                       id="admission_date"
                                       class="form-control @error('admission_date') is-invalid @enderror"
                                       value="{{ old('admission_date', $student->admission_date ? $student->admission_date->format('Y-m-d') : '') }}"
                                       required>
                                @error('admission_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Profile Photo Update -->
                        <h6 class="fw-bold text-dark brand-font text-uppercase border-bottom pb-2 mb-3 small">
                            <i class="fa-regular fa-image text-warning me-2"></i>4. Profile Photograph
                        </h6>

                        <div class="row g-3 mb-4 align-items-center">
                            <div class="col-auto">
                                <img id="photoPreview"
                                     src="{{ $student->profile_photo_url }}"
                                     alt="{{ $student->full_name }}"
                                     class="rounded-circle border border-warning shadow-sm"
                                     style="width: 80px; height: 80px; object-fit: cover;">
                            </div>
                            <div class="col">
                                <label for="profile_photo" class="form-label small fw-semibold">Change Profile Photo</label>
                                <input type="file"
                                       name="profile_photo"
                                       id="profile_photo"
                                       class="form-control @error('profile_photo') is-invalid @enderror"
                                       accept="image/jpeg,image/png,image/jpg"
                                       onchange="previewImage(this)">
                                <small class="text-muted">Leave empty to retain the current photograph.</small>
                                @error('profile_photo')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                            <a href="{{ route('students.show', $student) }}" class="btn btn-light rounded-pill px-3">Cancel</a>
                            <button type="submit" class="btn btn-luxury px-4 rounded-pill">
                                <i class="fa-solid fa-check me-1"></i>Update Student Information
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const allCourses = @json($courses);

    function onDepartmentChanged() {
        const deptSelect = document.getElementById('department_id');
        const courseSelect = document.getElementById('course_id');
        const selectedDeptId = deptSelect.value;
        const currentCourseId = "{{ old('course_id', $student->course_id) }}";

        courseSelect.innerHTML = '<option value="">-- Select Course --</option>';

        if (!selectedDeptId) {
            allCourses.forEach(c => {
                const opt = document.createElement('option');
                opt.value = c.id;
                opt.dataset.dept = c.department_id;
                opt.textContent = `${c.name} (${c.code})`;
                if (c.id == currentCourseId) opt.selected = true;
                courseSelect.appendChild(opt);
            });
            return;
        }

        const filtered = allCourses.filter(c => c.department_id == selectedDeptId);
        filtered.forEach(c => {
            const opt = document.createElement('option');
            opt.value = c.id;
            opt.dataset.dept = c.department_id;
            opt.textContent = `${c.name} (${c.code})`;
            if (c.id == currentCourseId) {
                opt.selected = true;
            }
            courseSelect.appendChild(opt);
        });

        // If only 1 course exists for department, auto select it
        if (filtered.length === 1) {
            courseSelect.value = filtered[0].id;
        }
    }

    function onCourseChanged() {
        const courseSelect = document.getElementById('course_id');
        const selectedOpt = courseSelect.options[courseSelect.selectedIndex];
        if (selectedOpt && selectedOpt.dataset.dept) {
            const deptSelect = document.getElementById('department_id');
            if (deptSelect.value != selectedOpt.dataset.dept) {
                deptSelect.value = selectedOpt.dataset.dept;
            }
        }
    }

    function previewImage(input) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('photoPreview').src = e.target.result;
            }
            reader.readAsDataURL(input.files[0]);
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        const deptSelect = document.getElementById('department_id');
        if (deptSelect.value) {
            onDepartmentChanged();
            const savedCourse = "{{ old('course_id', $student->course_id) }}";
            if (savedCourse) {
                document.getElementById('course_id').value = savedCourse;
            }
        }
    });
</script>
@endpush
