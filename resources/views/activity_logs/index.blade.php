@extends('layouts.app')

@section('title', 'System Audit Activity Logs')
@section('page_title', 'Security & Audit Trail Logs')

@section('content')
<div class="container-fluid px-0">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
        <div>
            <div class="d-flex align-items-center gap-2">
                <h4 class="fw-bold brand-font text-dark mb-0">System Audit Trail</h4>
                <span class="badge" style="background: var(--mu-gold-gradient); color: #040d1a; font-weight: 800; font-size: 0.72rem;">
                    IMMUTABLE AUDIT LOGS
                </span>
            </div>
            <p class="text-muted small mb-0 mt-1">Student Document system activity records, document verifications, uploads, and modifications.</p>
        </div>
    </div>

    <!-- Filters -->
    <div class="card-luxury mb-4">
        <div class="card-body p-3">
            <form method="GET" action="{{ route('activity-logs.index') }}">
                <div class="row g-2 align-items-center">
                    <div class="col-md-4">
                        <div class="input-group input-group-sm">
                            <span class="input-group-text bg-light text-muted border-end-0">
                                <i class="fa-solid fa-magnifying-glass text-warning"></i>
                            </span>
                            <input type="text" name="search" class="form-control border-start-0" placeholder="Search description, actor, IP..." value="{{ request('search') }}">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <select name="action" class="form-select form-select-sm">
                            <option value="">All Action Types</option>
                            @foreach ($actions as $act)
                                <option value="{{ $act }}" {{ request('action') === $act ? 'selected' : '' }}>{{ $act }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <select name="user_id" class="form-select form-select-sm">
                            <option value="">All Officers</option>
                            @foreach ($users as $u)
                                <option value="{{ $u->id }}" {{ request('user_id') == $u->id ? 'selected' : '' }}>{{ $u->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <input type="date" name="date" class="form-control form-control-sm" value="{{ request('date') }}">
                    </div>
                    <div class="col-md-1 d-flex gap-1">
                        <button type="submit" class="btn btn-luxury btn-sm w-100 rounded-pill">Filter</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Log Table -->
    <div class="card-luxury">
        <div class="table-responsive">
            <table class="table table-luxury table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th style="width: 15%;">Timestamp</th>
                        <th style="width: 15%;">Action</th>
                        <th style="width: 45%;">Description</th>
                        <th style="width: 15%;">Actor</th>
                        <th style="width: 10%;">IP Address</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($logs as $log)
                        <tr>
                            <td class="small text-muted font-monospace" style="font-size: 0.75rem;">
                                {{ $log->created_at ? $log->created_at->format('Y-m-d H:i:s') : 'N/A' }}<br>
                                <span class="text-secondary">{{ $log->created_at ? $log->created_at->diffForHumans() : '' }}</span>
                            </td>
                            <td>
                                @php
                                    $action = $log->action;
                                    $badgeClass = 'bg-secondary';
                                    if (str_contains($action, 'VERIFIED') || str_contains($action, 'APPROVED')) $badgeClass = 'badge-approved';
                                    elseif (str_contains($action, 'REJECTED') || str_contains($action, 'DELETED')) $badgeClass = 'badge-rejected';
                                    elseif (str_contains($action, 'CREATED') || str_contains($action, 'UPLOAD')) $badgeClass = 'badge-pending';
                                    elseif (str_contains($action, 'UPDATED')) $badgeClass = 'badge bg-info-subtle text-info border';
                                    elseif (str_contains($action, 'LOGIN')) $badgeClass = 'badge bg-dark text-warning border border-warning';
                                @endphp
                                <span class="badge {{ $badgeClass }} font-monospace" style="font-size: 0.7rem;">
                                    {{ $action }}
                                </span>
                            </td>
                            <td class="small text-dark fw-medium">
                                {{ $log->description }}
                            </td>
                            <td>
                                @if($log->user)
                                    <div class="fw-bold small text-dark">{{ $log->user->name }}</div>
                                    <span class="badge bg-light text-muted border text-uppercase" style="font-size: 0.65rem;">{{ $log->user->role }}</span>
                                @else
                                    <span class="text-muted small">System / Public</span>
                                @endif
                            </td>
                            <td class="small text-muted font-monospace" style="font-size: 0.75rem;">
                                {{ $log->ip_address ?: '127.0.0.1' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-5">
                                <div class="text-muted">
                                    <i class="fa-solid fa-clock-rotate-left fa-3x mb-3 text-warning opacity-50"></i>
                                    <h6 class="fw-bold brand-font text-dark">No Audit Logs Recorded</h6>
                                    <p class="mb-0 small">Audit trail logs will appear here as users perform operations.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($logs->hasPages())
            <div class="card-footer bg-transparent py-3 border-top">
                {{ $logs->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
