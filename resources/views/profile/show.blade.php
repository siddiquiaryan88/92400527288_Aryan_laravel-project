@extends('layouts.app')

@section('title', 'My Profile')
@section('page_title', 'Officer Profile & Security Credentials')

@section('content')
<div class="container-fluid px-0">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <h4 class="fw-bold brand-font text-dark mb-1">Account & Security Settings</h4>
            <p class="text-muted small mb-4">Manage your Student Document credentials, profile information, and password security.</p>

            <!-- Profile Info Card -->
            <div class="card-luxury mb-4">
                <div class="card-header bg-transparent py-3">
                    <h6 class="fw-bold text-dark mb-0 brand-font">
                        <i class="fa-regular fa-user text-warning me-2"></i>Officer Information
                    </h6>
                </div>
                <div class="card-body p-4 p-md-5">
                    <form action="{{ route('profile.update') }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label for="name" class="form-label small fw-semibold">Full Name <span class="text-danger">*</span></label>
                                <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $user->name) }}" required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="email" class="form-label small fw-semibold">Institutional Email Address</label>
                                <input type="email" id="email" class="form-control bg-light" value="{{ $user->email }}" readonly>
                                <div class="form-text small">Email cannot be modified directly. Contact administrative registrar.</div>
                            </div>

                            <div class="col-md-6">
                                <label for="phone" class="form-label small fw-semibold">Contact Phone</label>
                                <input type="text" name="phone" id="phone" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone', $user->phone) }}" placeholder="+91 9876543210">
                                @error('phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Assigned Portal Role</label>
                                <div>
                                    <span class="badge {{ $user->isAdmin() ? 'bg-dark text-warning border border-warning' : 'bg-primary' }} text-uppercase px-3 py-2 font-monospace" style="font-size: 0.76rem;">
                                        <i class="fa-solid fa-shield-halved me-1"></i>{{ $user->role }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end">
                            <button type="submit" class="btn btn-luxury btn-sm rounded-pill px-4">
                                <i class="fa-solid fa-check me-1"></i>Update Profile
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Change Password Card -->
            <div class="card-luxury">
                <div class="card-header bg-transparent py-3">
                    <h6 class="fw-bold text-dark mb-0 brand-font">
                        <i class="fa-solid fa-lock text-warning me-2"></i>Change Security Password
                    </h6>
                </div>
                <div class="card-body p-4 p-md-5">
                    <form action="{{ route('profile.password') }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="row g-3 mb-3">
                            <div class="col-md-12">
                                <label for="current_password" class="form-label small fw-semibold">Current Password <span class="text-danger">*</span></label>
                                <input type="password" name="current_password" id="current_password" class="form-control @error('current_password') is-invalid @enderror" required>
                                @error('current_password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="password" class="form-label small fw-semibold">New Password <span class="text-danger">*</span></label>
                                <input type="password" name="password" id="password" class="form-control @error('password') is-invalid @enderror" placeholder="Min 8 characters" required>
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="password_confirmation" class="form-label small fw-semibold">Confirm New Password <span class="text-danger">*</span></label>
                                <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" required>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end">
                            <button type="submit" class="btn btn-luxury btn-sm rounded-pill px-4">
                                <i class="fa-solid fa-key me-1"></i>Change Password
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
