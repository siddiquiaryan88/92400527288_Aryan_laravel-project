@extends('layouts.app')

@section('title', 'User & Faculty Management | Student Document')
@section('page_title', 'Institutional Profiles & Users')

@section('content')
<div class="container-fluid px-0">
    <!-- Header -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
        <div>
            <div class="d-flex align-items-center gap-2">
                <h4 class="fw-bold brand-font text-dark mb-0">Institutional User Directory</h4>
                <span class="badge" style="background: var(--mu-gold-gradient); color: #040d1a; font-weight: 800; font-size: 0.72rem;">
                    {{ $users->total() }} ACCOUNTS
                </span>
            </div>
            <p class="text-muted small mb-0 mt-1">Student Document system accounts: Administrator, Faculty, and Student profiles.</p>
        </div>
        <div>
            <a href="{{ route('staff.create') }}" class="btn btn-luxury btn-sm rounded-pill px-3">
                <i class="fa-solid fa-user-plus me-1"></i>Add New User / Faculty
            </a>
        </div>
    </div>

    <!-- Filters & Search -->
    <div class="card-luxury mb-4">
        <div class="card-body p-3">
            <form method="GET" action="{{ route('staff.index') }}">
                <div class="row g-2 align-items-center">
                    <div class="col-md-5">
                        <div class="input-group input-group-sm">
                            <span class="input-group-text bg-light text-muted border-end-0">
                                <i class="fa-solid fa-magnifying-glass text-warning"></i>
                            </span>
                            <input type="text"
                                   name="search"
                                   class="form-control border-start-0"
                                   placeholder="Search by name, ID, email, phone..."
                                   value="{{ request('search') }}">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <select name="role" class="form-select form-select-sm">
                            <option value="">All Institutional Roles</option>
                            <option value="admin" {{ request('role') === 'admin' ? 'selected' : '' }}>Administrator</option>
                            <option value="faculty" {{ request('role') === 'faculty' ? 'selected' : '' }}>Faculty</option>
                            <option value="student" {{ request('role') === 'student' ? 'selected' : '' }}>Student</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <select name="status" class="form-select form-select-sm">
                            <option value="">All Statuses</option>
                            <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
                            <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                        </select>
                    </div>
                    <div class="col-md-2 d-flex gap-1">
                        <button type="submit" class="btn btn-luxury btn-sm flex-grow-1 rounded-pill">Filter</button>
                        <a href="{{ route('staff.index') }}" class="btn btn-outline-secondary btn-sm rounded-pill px-3"><i class="fa-solid fa-rotate-left"></i></a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Staff Table -->
    <div class="card-luxury">
        <div class="table-responsive">
            <table class="table table-luxury table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>User Profile</th>
                        <th>Identifier & Role</th>
                        <th>Department & Designation</th>
                        <th>Contact</th>
                        <th>Status</th>
                        <th>Activity Summary</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $u)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <img src="https://ui-avatars.com/api/?name={{ urlencode($u->name) }}&background=091a33&color=c5a059&size=64&bold=true"
                                         alt="{{ $u->name }}"
                                         class="rounded-circle me-3 border border-warning"
                                         style="width: 40px; height: 40px;">
                                    <div>
                                        <div class="fw-bold text-dark small">{{ $u->name }}</div>
                                        <div class="text-muted small" style="font-size: 0.75rem;">{{ $u->email }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="mb-1">
                                    @if($u->employee_id)
                                        <span class="badge bg-light text-dark border font-monospace" style="font-size: 0.72rem;">
                                            <i class="fa-solid fa-id-badge text-warning me-1"></i>{{ $u->employee_id }}
                                        </span>
                                    @elseif($u->student_id)
                                        <span class="badge-student-id" style="font-size: 0.68rem; padding: 0.15rem 0.45rem;">
                                            <i class="fa-solid fa-hashtag me-1"></i>{{ $u->student_id }}
                                        </span>
                                    @else
                                        <span class="text-muted small">&mdash;</span>
                                    @endif
                                </div>
                                <div>
                                    @if($u->role === 'admin')
                                        <span class="badge bg-danger-subtle text-danger border border-danger-subtle" style="font-size: 0.68rem;">
                                            <i class="fa-solid fa-shield-halved me-1"></i>ADMINISTRATOR
                                        </span>
                                    @elseif($u->role === 'faculty' || $u->role === 'employee')
                                        <span class="badge bg-info-subtle text-info border border-info-subtle" style="font-size: 0.68rem;">
                                            <i class="fa-solid fa-chalkboard-user me-1"></i>FACULTY
                                        </span>
                                    @elseif($u->role === 'student')
                                        <span class="badge bg-success-subtle text-success border border-success-subtle" style="font-size: 0.68rem;">
                                            <i class="fa-solid fa-graduation-cap me-1"></i>STUDENT
                                        </span>
                                    @endif
                                </div>
                            </td>
                            <td>
                                @if($u->department)
                                    <div class="small fw-semibold text-dark">{{ $u->department->name }}</div>
                                @endif
                                @if($u->designation)
                                    <div class="text-muted small" style="font-size: 0.72rem;">{{ $u->designation }}</div>
                                @elseif(!$u->department)
                                    <span class="text-muted small">&mdash;</span>
                                @endif
                            </td>
                            <td>
                                <div class="small text-secondary">{{ $u->phone ?: 'No phone' }}</div>
                            </td>
                            <td>
                                @if($u->status === 'active')
                                    <span class="badge badge-approved">
                                        <i class="fa-solid fa-circle-check me-1"></i>Active
                                    </span>
                                @else
                                    <span class="badge bg-secondary-subtle text-secondary border">
                                        <i class="fa-solid fa-circle-xmark me-1"></i>Inactive
                                    </span>
                                @endif
                            </td>
                            <td>
                                <small class="text-muted d-block">
                                    <i class="fa-solid fa-upload text-warning me-1"></i>{{ $u->uploaded_documents_count }} uploaded
                                </small>
                                @if($u->role === 'admin')
                                    <small class="text-muted d-block">
                                        <i class="fa-solid fa-check-double text-success me-1"></i>{{ $u->verified_documents_count }} verified
                                    </small>
                                @endif
                            </td>
                            <td class="text-end">
                                <div class="btn-group btn-group-sm">
                                    <a href="{{ route('staff.edit', $u) }}" class="btn btn-outline-secondary py-1 px-2" title="Edit Profile Details">
                                        <i class="fa-regular fa-pen-to-square"></i>
                                    </a>

                                    @if($u->id !== auth()->id())
                                        <form action="{{ route('staff.toggle-status', $u) }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit"
                                                    class="btn btn-outline-{{ $u->status === 'active' ? 'warning' : 'success' }} py-1 px-2"
                                                    title="{{ $u->status === 'active' ? 'Deactivate Account' : 'Activate Account' }}">
                                                <i class="fa-solid {{ $u->status === 'active' ? 'fa-user-slash' : 'fa-user-check' }}"></i>
                                            </button>
                                        </form>

                                        <button type="button"
                                                class="btn btn-outline-danger py-1 px-2"
                                                title="Delete Account"
                                                onclick="confirmDelete('{{ route('staff.destroy', $u) }}', '{{ addslashes($u->name) }}')">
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
                                    <i class="fa-solid fa-users fa-3x mb-3 text-warning opacity-50"></i>
                                    <h6 class="fw-bold brand-font text-dark">No Accounts Found</h6>
                                    <p class="mb-0 small">No user accounts matched your search criteria.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($users->hasPages())
            <div class="card-footer bg-transparent py-3 border-top">
                {{ $users->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
