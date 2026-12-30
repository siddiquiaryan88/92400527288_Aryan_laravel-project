@extends('layouts.app')

@section('title', 'Register New Student')
@section('page_title', 'Student Enrollment & ID Generation')

@section('content')
<div class="container-fluid px-0">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <!-- Header with Back Button -->
            <div class="d-flex align-items-center justify-content-between mb-4">
                <div>
                    <h4 class="fw-bold brand-font text-dark mb-1">Register New Student</h4>
                    <p class="text-muted small mb-0">Student Document academic registration with automatic 6-digit numeric Student ID generation.</p>
                </div>
                <a href="{{ route('students.index') }}" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
                    <i class="fa-solid fa-arrow-left me-1"></i>Back to Directory
                </a>
            </div>

            <div class="card-luxury">
                <div class="card-body p-4 p-md-5">
                    <form action="{{ route('students.store') }}" method="POST" enctype="multipart/form-data" novalidate>
                        @csrf

                        <!-- Section: Identifiers (Student ID & Enrollment Number) -->
                        <h6 class="fw-bold text-dark brand-font text-uppercase border-bottom pb-2 mb-3 small">
                            <i class="fa-solid fa-id-badge text-warning me-2"></i>1. Institutional Identifiers
                        </h6>

                        <div class="row g-3 mb-4">
                            <!-- Student ID (Auto-generated 6-digit numeric) -->
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">
                                    Student ID <span class="badge-student-id ms-1">Auto-Generated 6-Digit</span>
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light text-muted"><i class="fa-solid fa-hashtag text-warning"></i></span>
                                    <input type="text"
                                           class="form-control font-monospace bg-light text-dark fw-bold"
                                           value="Auto-generated on creation (e.g. {{ \App\Models\Student::previewNextStudentId() }})"
                                           readonly
                                           disabled>
                                </div>
                                <small class="text-muted" style="font-size: 0.72rem;">
                                    A unique 6-digit numeric Student ID (e.g. 130947) is generated automatically upon submission and is permanently locked.
                                </small>
                            </div>

                            <!-- Enrollment Number -->
                            <div class="col-md-6">
                                <label for="enrollment_number" class="form-label small fw-semibold">
                                    Enrollment Number <span class="text-muted fw-normal">(Official University ID)</span>
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light text-muted"><i class="fa-solid fa-award text-warning"></i></span>
                                    <input type="text"
                                           name="enrollment_number"
                                           id="enrollment_number"
                                           class="form-control font-monospace @error('enrollment_number') is-invalid @enderror"
                                           placeholder="e.g. 92200103001"
                                           value="{{ old('enrollment_number') }}">
                                </div>
                                <small class="text-muted" style="font-size: 0.72rem;">Leave blank to automatically assign official university enrollment number.</small>
                                @error('enrollment_number')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Section: Personal Information -->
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
                                       placeholder="e.g. Somu Maity"
                                       value="{{ old('full_name') }}"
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
                                       placeholder="student@studentdms.com"
                                       value="{{ old('email') }}"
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
                                       placeholder="e.g. 9876543210"
                                       value="{{ old('mobile_number') }}"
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
                                       value="{{ old('date_of_birth') }}"
                                       max="{{ date('Y-m-d') }}"
                                       required>
                                @error('date_of_birth')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Gender -->
                            <div class="col-md-4">
                                <label for="gender" class="form-label small fw-semibold">Gender <span class="text-danger">*</span></label>
                                <select name="gender" id="gender" class="form-select @error('gender') is-invalid @enderror" required>
                                    <option value="">Select Gender</option>
                                    <option value="Male" {{ old('gender') === 'Male' ? 'selected' : '' }}>Male</option>
                                    <option value="Female" {{ old('gender') === 'Female' ? 'selected' : '' }}>Female</option>
                                    <option value="Other" {{ old('gender') === 'Other' ? 'selected' : '' }}>Other</option>
                                </select>
                                @error('gender')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Residential Address -->
                            <div class="col-12">
                                <label for="address" class="form-label small fw-semibold">Residential Address</label>
                                <textarea name="address"
                                          id="address"
                                          rows="2"
                                          class="form-control @error('address') is-invalid @enderror"
                                          placeholder="Full permanent or correspondence address...">{{ old('address') }}</textarea>
                                @error('address')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Section: Academic Enrollment -->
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
                                        <option value="{{ $dept->id }}" {{ old('department_id') == $dept->id ? 'selected' : '' }}>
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
                                    @foreach ($courses as $course)
                                        <option value="{{ $course->id }}"
                                                data-dept="{{ $course->department_id }}"
                                                {{ old('course_id') == $course->id ? 'selected' : '' }}>
                                            {{ $course->name }} ({{ $course->code }})
                                        </option>
                                    @endforeach
                                </select>
                                <small class="text-muted" style="font-size: 0.72rem;">Automatically filtered by selected department.</small>
                                @error('course_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Semester -->
                            <div class="col-md-6">
                                <label for="semester" class="form-label small fw-semibold">Current Semester <span class="text-danger">*</span></label>
                                <select name="semester" id="semester" class="form-select @error('semester') is-invalid @enderror" required>
                                    @for ($s = 1; $s <= 8; $s++)
                                        <option value="{{ $s }}" {{ old('semester', 1) == $s ? 'selected' : '' }}>Semester {{ $s }}</option>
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
                                       value="{{ old('admission_date', date('Y-m-d')) }}"
                                       required>
                                @error('admission_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Section: Profile Photo -->
                        <h6 class="fw-bold text-dark brand-font text-uppercase border-bottom pb-2 mb-3 small">
                            <i class="fa-regular fa-image text-warning me-2"></i>4. Student Profile Photo
                        </h6>

                        <div class="row g-3 mb-4 align-items-center">
                            <div class="col-auto">
                                <img id="photoPreview"
                                     src="https://ui-avatars.com/api/?name=New+Student&background=091a33&color=c5a059&size=120"
                                     alt="Preview"
                                     class="rounded-circle border border-warning shadow-sm"
                                     style="width: 80px; height: 80px; object-fit: cover;">
                            </div>
                            <div class="col">
                                <label for="profile_photo" class="form-label small fw-semibold">Upload Photo</label>
                                <input type="file"
                                       name="profile_photo"
                                       id="profile_photo"
                                       class="form-control @error('profile_photo') is-invalid @enderror"
                                       accept="image/jpeg,image/png,image/jpg"
                                       onchange="previewImage(this)">
                                <div class="form-text small">Accepted formats: JPG, JPEG, PNG. Max file size: 5 MB.</div>
                                @error('profile_photo')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Submit Buttons -->
                        <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                            <a href="{{ route('students.index') }}" class="btn btn-light rounded-pill px-3">Cancel</a>
                            <button type="submit" class="btn btn-luxury px-4 rounded-pill">
                                <i class="fa-solid fa-check me-1"></i>Save & Register Student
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
    // Master courses data for instant auto-selection
    const allCourses = @json($courses);

    function onDepartmentChanged() {
        const deptId = document.getElementById('department_id').value;
        const courseSelect = document.getElementById('course_id');
        const currentCourseId = courseSelect.value;

        // Reset course options
        courseSelect.innerHTML = '<option value="">-- Select Course --</option>';

        const filtered = deptId ? allCourses.filter(c => c.department_id == deptId) : allCourses;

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

    // Trigger on page load if old value exists
    document.addEventListener('DOMContentLoaded', function () {
        const deptSelect = document.getElementById('department_id');
        if (deptSelect.value) {
            onDepartmentChanged();
            @if(old('course_id'))
                document.getElementById('course_id').value = "{{ old('course_id') }}";
            @endif
        }
    });
</script>
@endpush
