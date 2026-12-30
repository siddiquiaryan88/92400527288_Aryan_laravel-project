@extends('layouts.app')

@section('title', 'Edit Account: ' . $staff->name . ' | Student Document')
@section('page_title', 'Edit User Profile')

@section('content')
<div class="container-fluid px-0">
    <div class="row justify-content-center">
        <div class="col-lg-9">
            <div class="d-flex align-items-center justify-content-between mb-4">
                <div>
                    <h4 class="fw-bold brand-font text-dark mb-1">Edit Account: {{ $staff->name }}</h4>
                    <p class="text-muted small mb-0">Update credentials, profile role, institutional identifier, and department.</p>
                </div>
                <a href="{{ route('staff.index') }}" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
                    <i class="fa-solid fa-arrow-left me-1"></i>Back to User List
                </a>
            </div>

            <div class="card-luxury">
                <div class="card-body p-4 p-md-5">
                    <form action="{{ route('staff.update', $staff) }}" method="POST" novalidate>
                        @csrf
                        @method('PUT')

                        <!-- Role & Identification Section -->
                        <div class="p-3 bg-light rounded-3 mb-4 border" style="border-left: 4px solid var(--mu-gold) !important;">
                            <h6 class="fw-bold brand-font text-dark text-uppercase mb-2 small">
                                <i class="fa-solid fa-user-tag text-warning me-2"></i>1. Role & Identity Credentials
                            </h6>

                            <div class="row g-3">
                                <!-- Role Selection -->
                                <div class="col-md-6">
                                    <label for="role" class="form-label small fw-semibold">
                                        Account Role <span class="text-danger">*</span>
                                    </label>
                                    <select name="role" id="role" class="form-select @error('role') is-invalid @enderror" required>
                                        <option value="faculty" {{ old('role', $staff->role) === 'faculty' || old('role', $staff->role) === 'employee' || old('role', $staff->role) === 'staff' ? 'selected' : '' }}>Faculty (Faculty & Academic Records)</option>
                                        <option value="student" {{ old('role', $staff->role) === 'student' ? 'selected' : '' }}>Student (Student Portal Access)</option>
                                        <option value="admin" {{ old('role', $staff->role) === 'admin' ? 'selected' : '' }}>Administrator (Full Access & Verifier)</option>
                                    </select>
                                    @error('role')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Employee ID -->
                                <div class="col-md-6">
                                    <label for="employee_id" class="form-label small fw-semibold">
                                        Employee ID / Identifier <span class="text-muted fw-normal">(Unique Institutional ID)</span>
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-white text-muted"><i class="fa-solid fa-id-badge text-warning"></i></span>
                                        <input type="text"
                                               name="employee_id"
                                               id="employee_id"
                                               class="form-control font-monospace @error('employee_id') is-invalid @enderror"
                                               value="{{ old('employee_id', $staff->employee_id) }}"
                                               placeholder="e.g. EMP-2026-0101">
                                    </div>
                                    <div class="form-text small">Institutional employee or faculty registration code.</div>
                                    @error('employee_id')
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
                                <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $staff->name) }}" required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Email -->
                            <div class="col-md-6">
                                <label for="email" class="form-label small fw-semibold">Email Address <span class="text-danger">*</span></label>
                                <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $staff->email) }}" required>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Phone -->
                            <div class="col-md-4">
                                <label for="phone" class="form-label small fw-semibold">Phone Number</label>
                                <input type="text" name="phone" id="phone" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone', $staff->phone) }}">
                                @error('phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Department -->
                            <div class="col-md-4">
                                <label for="department_id" class="form-label small fw-semibold">Assigned Department</label>
                                <select name="department_id" id="department_id" class="form-select @error('department_id') is-invalid @enderror">
                                    <option value="">-- No Department --</option>
                                    @foreach ($departments as $dept)
                                        <option value="{{ $dept->id }}" {{ old('department_id', $staff->department_id) == $dept->id ? 'selected' : '' }}>
                                            {{ $dept->name }} ({{ $dept->code }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('department_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Designation -->
                            <div class="col-md-4">
                                <label for="designation" class="form-label small fw-semibold">Designation / Title</label>
                                <input type="text"
                                       name="designation"
                                       id="designation"
                                       class="form-control @error('designation') is-invalid @enderror"
                                       placeholder="e.g. Associate Professor"
                                       value="{{ old('designation', $staff->designation) }}">
                                @error('designation')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Status -->
                            <div class="col-md-4">
                                <label for="status" class="form-label small fw-semibold">Account Status <span class="text-danger">*</span></label>
                                <select name="status" id="status" class="form-select @error('status') is-invalid @enderror" required>
                                    <option value="active" {{ old('status', $staff->status) === 'active' ? 'selected' : '' }}>Active (Can Login)</option>
                                    <option value="inactive" {{ old('status', $staff->status) === 'inactive' ? 'selected' : '' }}>Inactive (Deactivated)</option>
                                </select>
                                @error('status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Reset Password Section -->
                        <div class="mb-4">
                            <div class="p-3 bg-light rounded border">
                                <h6 class="fw-bold mb-1 small text-dark"><i class="fa-solid fa-lock text-warning me-1"></i>Reset Password (Optional)</h6>
                                <p class="text-muted small mb-3">Leave blank if you wish to retain the user's current password.</p>
                                <div class="row g-2">
                                    <div class="col-md-6">
                                        <input type="password" name="password" class="form-control form-control-sm @error('password') is-invalid @enderror" placeholder="New Password (min 8 chars)">
                                        @error('password')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-6">
                                        <input type="password" name="password_confirmation" class="form-control form-control-sm" placeholder="Confirm New Password">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                            <a href="{{ route('staff.index') }}" class="btn btn-light rounded-pill px-3">Cancel</a>
                            <button type="submit" class="btn btn-luxury px-4 rounded-pill">
                                <i class="fa-solid fa-check me-1"></i>Save Changes
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
