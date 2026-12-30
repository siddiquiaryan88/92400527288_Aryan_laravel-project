@extends('layouts.auth')

@section('title', 'Forgot Password | Student Document')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-9 col-lg-7 col-xl-5">
            <div class="login-card-luxury p-4 p-md-5">
                <!-- Branding Header -->
                <div class="text-center mb-4">
                    <div class="brand-crest-large mb-3">
                        <i class="fa-solid fa-key text-warning"></i>
                    </div>
                    <div class="mb-2">
                        <span class="badge-naac-pill">
                            <i class="fa-solid fa-shield-halved me-1"></i>INSTITUTIONAL IDENTITY VERIFICATION
                        </span>
                    </div>
                    <h3 class="fw-bold brand-font text-white mb-1" style="letter-spacing: 0.06em;">STUDENT DOCUMENT</h3>
                    <p class="text-warning-emphasis small mb-1 fw-semibold">PASSWORD RECOVERY PORTAL</p>
                    <small class="text-light text-opacity-75">Verify your official credentials to reset your account password</small>
                </div>

                @if (session('error'))
                    <div class="alert alert-danger alert-dismissible fade show border-0 rounded-3 small" role="alert">
                        <i class="fa-solid fa-circle-exclamation me-2"></i>{{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger border-0 rounded-3 small mb-4" role="alert">
                        <i class="fa-solid fa-circle-exclamation me-2"></i>
                        @foreach ($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                @endif

                <div class="p-3 mb-4 rounded-3" style="background: rgba(212, 175, 55, 0.08); border-left: 3px solid var(--mu-gold);">
                    <small class="text-light text-opacity-90 d-block">
                        <i class="fa-solid fa-circle-info text-warning me-1"></i>
                        <strong>First-time account?</strong> Your profile is provisioned by the Administrator. Provide your registered email and unique ID below to reset or establish a new password.
                    </small>
                </div>

                <form method="POST" action="{{ route('password.update') }}" novalidate>
                    @csrf

                    <!-- Email -->
                    <div class="mb-3">
                        <label for="email" class="form-label small fw-semibold text-light text-opacity-75">
                            Registered Email Address <span class="text-danger">*</span>
                        </label>
                        <div class="input-group">
                            <span class="input-group-text border-end-0">
                                <i class="fa-regular fa-envelope"></i>
                            </span>
                            <input type="email"
                                   id="email"
                                   name="email"
                                   class="form-control border-start-0 @error('email') is-invalid @enderror"
                                   placeholder="student@studentdms.com"
                                   value="{{ old('email') }}"
                                   required
                                   autofocus>
                        </div>
                    </div>

                    <!-- Unique Identifier -->
                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <label for="identifier" class="form-label small fw-semibold text-light text-opacity-75 mb-0">
                                Student ID or Employee ID <span class="text-danger">*</span>
                            </label>
                            <span class="text-warning small" style="font-size: 0.72rem;">Unique 6-digit or EMP ID</span>
                        </div>
                        <div class="input-group">
                            <span class="input-group-text border-end-0">
                                <i class="fa-solid fa-id-card-clip"></i>
                            </span>
                            <input type="text"
                                   id="identifier"
                                   name="identifier"
                                   class="form-control font-monospace border-start-0 @error('identifier') is-invalid @enderror"
                                   placeholder="e.g. 130947 or EMP-2026-0101"
                                   value="{{ old('identifier') }}"
                                   required>
                        </div>
                        <small class="text-light text-opacity-50" style="font-size: 0.72rem;">
                            Students: Enter 6-digit numeric ID. Faculty/Admin: Enter Employee ID.
                        </small>
                    </div>

                    <!-- New Password -->
                    <div class="mb-3">
                        <label for="password" class="form-label small fw-semibold text-light text-opacity-75">
                            New Password <span class="text-danger">*</span>
                        </label>
                        <div class="input-group">
                            <span class="input-group-text border-end-0">
                                <i class="fa-solid fa-lock"></i>
                            </span>
                            <input type="password"
                                   id="password"
                                   name="password"
                                   class="form-control border-start-0 @error('password') is-invalid @enderror"
                                   placeholder="Min. 8 characters"
                                   required>
                        </div>
                    </div>

                    <!-- Confirm Password -->
                    <div class="mb-4">
                        <label for="password_confirmation" class="form-label small fw-semibold text-light text-opacity-75">
                            Confirm New Password <span class="text-danger">*</span>
                        </label>
                        <div class="input-group">
                            <span class="input-group-text border-end-0">
                                <i class="fa-solid fa-lock-open"></i>
                            </span>
                            <input type="password"
                                   id="password_confirmation"
                                   name="password_confirmation"
                                   class="form-control border-start-0"
                                   placeholder="Re-enter new password"
                                   required>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-luxury w-100 py-2 mb-3">
                        <i class="fa-solid fa-key me-2"></i>Reset & Set New Password
                    </button>

                    <div class="text-center">
                        <a href="{{ route('login') }}" class="text-decoration-none small text-warning-emphasis">
                            <i class="fa-solid fa-arrow-left me-1"></i>Back to Sign In
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
