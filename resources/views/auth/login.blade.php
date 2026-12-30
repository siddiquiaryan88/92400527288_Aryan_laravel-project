@extends('layouts.auth')

@section('title', 'Sign In | Student Document')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-9 col-lg-7 col-xl-5">
            <div class="login-card-luxury p-4 p-md-5">
                <!-- Branding Header -->
                <div class="text-center mb-4">
                    <div class="brand-crest-large mb-3">
                        <i class="fa-solid fa-graduation-cap"></i>
                    </div>
                    <div class="mb-2">
                        <span class="badge-naac-pill">
                            <i class="fa-solid fa-award me-1"></i>INSTITUTIONAL DOCUMENT PORTAL
                        </span>
                    </div>
                    <h3 class="fw-bold brand-font text-white mb-1" style="letter-spacing: 0.06em;">STUDENT DOCUMENT</h3>
                    <p class="text-warning-emphasis small mb-1 fw-semibold">AUTHENTICATION & VERIFICATION REGISTRY</p>
                    <small class="text-light text-opacity-75">Secure Academic Records & Student Document Vault</small>
                </div>

                <!-- 3 Institutional Role Quick Select Tabs -->
                <div class="mb-4">
                    <label class="form-label small fw-semibold text-light text-opacity-75 d-block text-center mb-2">
                        <i class="fa-solid fa-id-card-clip text-warning me-1"></i>Select Portal Profile (3 Roles)
                    </label>
                    <div class="btn-group w-100 role-selector-group" role="group">
                        <button type="button" class="btn btn-outline-warning btn-sm active text-nowrap" id="btnRoleAdmin" onclick="selectRole('admin')">
                            <i class="fa-solid fa-shield-halved me-1"></i>Admin
                        </button>
                        <button type="button" class="btn btn-outline-warning btn-sm text-nowrap" id="btnRoleFaculty" onclick="selectRole('faculty')">
                            <i class="fa-solid fa-chalkboard-user me-1"></i>Faculty
                        </button>
                        <button type="button" class="btn btn-outline-warning btn-sm text-nowrap" id="btnRoleStudent" onclick="selectRole('student')">
                            <i class="fa-solid fa-user-graduate me-1"></i>Student
                        </button>
                    </div>
                </div>

                @if (session('error'))
                    <div class="alert alert-danger alert-dismissible fade show border-0 rounded-3 small" role="alert">
                        <i class="fa-solid fa-circle-exclamation me-2"></i>{{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show border-0 rounded-3 small" role="alert">
                        <i class="fa-solid fa-circle-check me-2"></i>{{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <form method="POST" action="{{ route('login.post') }}" novalidate>
                    @csrf

                    <div class="mb-3">
                        <label for="email" class="form-label small fw-semibold text-light text-opacity-75">
                            Institutional Email Address
                        </label>
                        <div class="input-group">
                            <span class="input-group-text border-end-0">
                                <i class="fa-regular fa-envelope"></i>
                            </span>
                            <input type="email"
                                   id="email"
                                   name="email"
                                   class="form-control border-start-0 @error('email') is-invalid @enderror"
                                   placeholder="user@studentdms.com"
                                   value="{{ old('email', 'admin@studentdms.com') }}"
                                   required
                                   autofocus>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <label for="password" class="form-label small fw-semibold text-light text-opacity-75 mb-0">
                                Secure Password
                            </label>
                            <a href="{{ route('password.request') }}" class="small text-warning text-decoration-none">
                                <i class="fa-solid fa-key me-1"></i>Forgot Password?
                            </a>
                        </div>
                        <div class="input-group">
                            <span class="input-group-text border-end-0">
                                <i class="fa-solid fa-lock"></i>
                            </span>
                            <input type="password"
                                   id="password"
                                   name="password"
                                   class="form-control border-start-0 @error('password') is-invalid @enderror"
                                   placeholder="••••••••"
                                   value="password123"
                                   required>
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div class="form-check">
                            <input class="form-check-input bg-dark border-secondary" type="checkbox" name="remember" id="remember" checked>
                            <label class="form-check-label small text-light text-opacity-75" for="remember">
                                Keep session active
                            </label>
                        </div>
                        <a href="{{ url('/') }}" class="text-decoration-none small text-warning-emphasis">
                            <i class="fa-solid fa-arrow-left me-1"></i>Portal Home
                        </a>
                    </div>

                    <button type="submit" class="btn btn-luxury w-100 py-2 mb-4">
                        <i class="fa-solid fa-right-to-bracket me-2"></i>Sign In to Student Document
                    </button>
                </form>

                <!-- 1-Click Test Credentials Pill -->
                <div class="p-3 rounded-3" style="background: rgba(255, 255, 255, 0.05); border: 1px solid rgba(197, 160, 89, 0.2);">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="badge" style="background: linear-gradient(135deg, #d4af37, #aa8623); color: #040d1a;">
                            <i class="fa-solid fa-key me-1"></i>1-Click Test Credentials (3 Roles)
                        </span>
                        <span class="small text-warning-emphasis" style="font-size: 0.72rem;">Tap to auto-fill</span>
                    </div>
                    <div class="d-grid gap-2">
                        <button type="button" class="btn btn-sm text-start py-1 px-2 border border-warning border-opacity-25 text-white" style="background: rgba(4, 13, 26, 0.6);" onclick="selectRole('admin')">
                            <span class="badge bg-danger me-1">ADMIN</span> <strong>admin@studentdms.com</strong>
                        </button>
                        <button type="button" class="btn btn-sm text-start py-1 px-2 border border-secondary border-opacity-25 text-white" style="background: rgba(4, 13, 26, 0.6);" onclick="selectRole('faculty')">
                            <span class="badge bg-info text-dark me-1">FACULTY</span> <strong>faculty@studentdms.com</strong>
                        </button>
                        <button type="button" class="btn btn-sm text-start py-1 px-2 border border-secondary border-opacity-25 text-white" style="background: rgba(4, 13, 26, 0.6);" onclick="selectRole('student')">
                            <span class="badge bg-success me-1">STUDENT</span> <strong>student@studentdms.com</strong>
                        </button>
                    </div>
                </div>

                <div class="text-center mt-4">
                    <small class="text-light text-opacity-50" style="font-size: 0.72rem;">
                        Student Document Management System &copy; {{ date('Y') }} &bull; All Rights Reserved
                    </small>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const roleCredentials = {
        admin: { email: 'admin@studentdms.com', pass: 'password123' },
        faculty: { email: 'faculty@studentdms.com', pass: 'password123' },
        student: { email: 'student@studentdms.com', pass: 'password123' }
    };

    function selectRole(role) {
        document.querySelectorAll('.role-selector-group button').forEach(b => {
            b.classList.remove('active');
            b.classList.remove('btn-warning');
            b.classList.add('btn-outline-warning');
        });

        const btn = document.getElementById('btnRole' + role.charAt(0).toUpperCase() + role.slice(1));
        if (btn) {
            btn.classList.add('active');
        }

        const creds = roleCredentials[role];
        if (creds) {
            const emailInput = document.getElementById('email');
            const passInput = document.getElementById('password');
            if (emailInput && passInput) {
                emailInput.value = creds.email;
                passInput.value = creds.pass;
            }
        }
    }
</script>
@endpush
