@extends('layouts.app')

@section('title', 'Create User / Faculty Account | Student Document')
@section('page_title', 'Create User Profile')

@section('content')
<div class="container-fluid px-0">
    <div class="row justify-content-center">
        <div class="col-lg-9">
            <div class="d-flex align-items-center justify-content-between mb-4">
                <div>
                    <h4 class="fw-bold brand-font text-dark mb-1">Create Institutional Account</h4>
                    <p class="text-muted small mb-0">Add a new Faculty, Student, or Administrator profile with unique institutional identifiers.</p>
                </div>
                <a href="{{ route('staff.index') }}" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
                    <i class="fa-solid fa-arrow-left me-1"></i>Back to Directory
                </a>
            </div>

            <div class="card-luxury">
                <div class="card-body p-4 p-md-5">
                    <form action="{{ route('staff.store') }}" method="POST" novalidate>
                        @csrf

                        <!-- Role & Identification Section -->
                        <div class="p-3 bg-light rounded-3 mb-4 border" style="border-left: 4px solid var(--mu-gold) !important;">
                            <h6 class="fw-bold brand-font text-dark text-uppercase mb-2 small">
                                <i class="fa-solid fa-user-tag text-warning me-2"></i>1. Role & Identity Credentials
                            </h6>
                            <p class="text-muted small mb-3">Select one of the 3 institutional profiles: Faculty, Student, or Administrator.</p>

                            <div class="row g-3">
                                <!-- Role Selection -->
                                <div class="col-md-6">
                                    <label for="role" class="form-label small fw-semibold">
                                        Account Role <span class="text-danger">*</span>
                                    </label>
                                    <select name="role" id="role" class="form-select @error('role') is-invalid @enderror" required onchange="onRoleChanged()">
                                        <option value="faculty" {{ old('role', 'faculty') === 'faculty' ? 'selected' : '' }}>Faculty (Faculty & Academic Records)</option>
                                        <option value="student" {{ old('role') === 'student' ? 'selected' : '' }}>Student (Student Portal & Uploads)</option>
                                        <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>Administrator (Full Administrative Control)</option>
                                    </select>
                                    <small class="text-muted" style="font-size: 0.72rem;">Defines dashboard permissions and system access.</small>
                                    @error('role')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Employee ID -->
                                <div class="col-md-6" id="employeeIdWrapper">
                                    <label for="employee_id" class="form-label small fw-semibold">
                                        Employee ID <span class="text-muted fw-normal">(Unique Institutional ID)</span>
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-white text-muted"><i class="fa-solid fa-id-badge text-warning"></i></span>
                                        <input type="text"
                                               name="employee_id"
                                               id="employee_id"
                                               class="form-control font-monospace @error('employee_id') is-invalid @enderror"
                                               placeholder="e.g. EMP-{{ date('Y') }}-0101"
                                               value="{{ old('employee_id') }}">
                                    </div>
                                    <small class="text-muted" style="font-size: 0.72rem;">Leave blank to auto-generate unique ID.</small>
                                    @error('employee_id')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Student ID (for Student role) -->
                                <div class="col-md-6 d-none" id="studentIdWrapper">
                                    <label for="student_id" class="form-label small fw-semibold">
                                        Student ID <span class="text-muted fw-normal">(6-digit Numeric ID)</span>
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-white text-muted"><i class="fa-solid fa-hashtag text-warning"></i></span>
                                        <input type="text"
                                               name="student_id"
                                               id="student_id"
                                               class="form-control font-monospace @error('student_id') is-invalid @enderror"
                                               placeholder="e.g. 130947"
                                               value="{{ old('student_id') }}">
                                    </div>
                                    <small class="text-muted" style="font-size: 0.72rem;">Leave blank if linking automatically to a student record.</small>
                                    @error('student_id')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Personal & Department Information -->
                        <h6 class="fw-bold text-dark brand-font text-uppercase border-bottom pb-2 mb-3 small">
                            <i class="fa-regular fa-user text-warning me-2"></i>2. Personal & Department Details
                        </h6>

                        <div class="row g-3 mb-4">
                            <!-- Name -->
                            <div class="col-md-6">
                                <label for="name" class="form-label small fw-semibold">Full Name <span class="text-danger">*</span></label>
                                <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" placeholder="e.g. Dr. Rajesh Sharma" value="{{ old('name') }}" required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Email -->
                            <div class="col-md-6">
                                <label for="email" class="form-label small fw-semibold">Email Address <span class="text-danger">*</span></label>
                                <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror" placeholder="e.g. rajesh.sharma@studentdms.com" value="{{ old('email') }}" required>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Phone -->
                            <div class="col-md-4">
                                <label for="phone" class="form-label small fw-semibold">Phone Number</label>
                                <input type="text" name="phone" id="phone" class="form-control @error('phone') is-invalid @enderror" placeholder="+91 9876543210" value="{{ old('phone') }}">
                                @error('phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Department -->
                            <div class="col-md-4" id="deptWrapper">
                                <label for="department_id" class="form-label small fw-semibold">Assigned Department</label>
                                <select name="department_id" id="department_id" class="form-select @error('department_id') is-invalid @enderror">
                                    <option value="">-- No Department --</option>
                                    @foreach ($departments as $dept)
                                        <option value="{{ $dept->id }}" {{ old('department_id') == $dept->id ? 'selected' : '' }}>
                                            {{ $dept->name }} ({{ $dept->code }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('department_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Designation -->
                            <div class="col-md-4" id="designationWrapper">
                                <label for="designation" class="form-label small fw-semibold">Designation / Title</label>
                                <input type="text"
                                       name="designation"
                                       id="designation"
                                       class="form-control @error('designation') is-invalid @enderror"
                                       placeholder="e.g. Associate Professor, HOD"
                                       value="{{ old('designation') }}">
                                @error('designation')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Security & Credentials -->
                        <h6 class="fw-bold text-dark brand-font text-uppercase border-bottom pb-2 mb-3 small">
                            <i class="fa-solid fa-lock text-warning me-2"></i>3. Password & Account Status
                        </h6>

                        <div class="row g-3 mb-4">
                            <!-- Status -->
                            <div class="col-md-4">
                                <label for="status" class="form-label small fw-semibold">Account Status <span class="text-danger">*</span></label>
                                <select name="status" id="status" class="form-select @error('status') is-invalid @enderror" required>
                                    <option value="active" {{ old('status', 'active') === 'active' ? 'selected' : '' }}>Active (Can Login)</option>
                                    <option value="inactive" {{ old('status') === 'inactive' ? 'selected' : '' }}>Inactive (Deactivated)</option>
                                </select>
                                @error('status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Password -->
                            <div class="col-md-4">
                                <label for="password" class="form-label small fw-semibold">Password <span class="text-danger">*</span></label>
                                <input type="password" name="password" id="password" class="form-control @error('password') is-invalid @enderror" placeholder="Min. 8 characters" required>
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Confirm Password -->
                            <div class="col-md-4">
                                <label for="password_confirmation" class="form-label small fw-semibold">Confirm Password <span class="text-danger">*</span></label>
                                <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" placeholder="Re-type password" required>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                            <a href="{{ route('staff.index') }}" class="btn btn-light rounded-pill px-3">Cancel</a>
                            <button type="submit" class="btn btn-luxury px-4 rounded-pill">
                                <i class="fa-solid fa-check me-1"></i>Create Account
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
    function onRoleChanged() {
        const role = document.getElementById('role').value;
        const employeeIdWrapper = document.getElementById('employeeIdWrapper');
        const studentIdWrapper = document.getElementById('studentIdWrapper');
        const designationWrapper = document.getElementById('designationWrapper');

        if (role === 'student') {
            employeeIdWrapper.classList.add('d-none');
            studentIdWrapper.classList.remove('d-none');
            if (designationWrapper) designationWrapper.classList.add('d-none');
        } else {
            employeeIdWrapper.classList.remove('d-none');
            studentIdWrapper.classList.add('d-none');
            if (designationWrapper) designationWrapper.classList.remove('d-none');
        }
    }
    document.addEventListener('DOMContentLoaded', onRoleChanged);
</script>
@endpush
