@extends('layouts.app')

@section('title', 'Executive Dashboard')
@section('page_title', 'Executive Overview & Analytics')

@section('content')
<div class="container-fluid px-0">
    <!-- Student Document Luxury Welcome Banner -->
    <div class="card-luxury p-4 p-md-5 mb-4 position-relative overflow-hidden" style="background: linear-gradient(135deg, #040d1a 0%, #091a33 60%, #102647 100%) !important; border-top: 4px solid var(--mu-gold); border-color: rgba(197, 160, 89, 0.3);">
        <div class="row align-items-center position-relative" style="z-index: 2;">
            <div class="col-lg-8">
                <div class="d-flex align-items-center flex-wrap gap-2 mb-3">
                    <span class="badge" style="background: var(--mu-gold-gradient); color: #040d1a; font-weight: 800; font-size: 0.72rem; letter-spacing: 0.05em;">
                        <i class="fa-solid fa-award me-1"></i>ACCREDITED REGISTRY
                    </span>
                    <span class="badge bg-dark border border-secondary text-warning text-uppercase px-2 py-1" style="font-size: 0.7rem;">
                        <i class="fa-solid fa-shield-halved me-1"></i>Role: {{ auth()->user()->role }}
                    </span>
                    <span class="text-light opacity-75 small ms-1">
                        <i class="fa-regular fa-calendar me-1 text-warning"></i>{{ date('l, d F Y') }}
                    </span>
                </div>
                <h2 class="fw-bold brand-font text-white mb-2" style="letter-spacing: 0.03em;">
                    Welcome back, {{ auth()->user()->name }}!
                </h2>
                <p class="text-light opacity-75 mb-0" style="font-size: 0.95rem; max-width: 650px;">
                    Student Document Management Portal &bull; Centralized dossier verification, 6-digit numeric Student ID registry, and academic department governance.
                </p>
            </div>
            <div class="col-lg-4 text-lg-end mt-4 mt-lg-0">
                <div class="d-flex flex-wrap gap-2 justify-content-lg-end">
                    <a href="{{ route('students.create') }}" class="btn btn-luxury px-3 py-2 rounded-3">
                        <i class="fa-solid fa-user-plus me-1"></i>Register Student
                    </a>
                    <a href="{{ route('documents.index') }}" class="btn btn-luxury-outline px-3 py-2 rounded-3">
                        <i class="fa-solid fa-folder-open me-1"></i>Document Vault
                    </a>
                </div>
            </div>
        </div>
        <!-- Decorative subtle background crest watermark -->
        <div class="position-absolute end-0 top-50 translate-middle-y me-4 opacity-10 d-none d-xl-block" style="font-size: 14rem; pointer-events: none; color: #c5a059;">
            <i class="fa-solid fa-graduation-cap"></i>
        </div>
    </div>

    <!-- Statistics Cards Grid -->
    <div class="row g-3 mb-4">
        <!-- Total Students -->
        <div class="col-sm-6 col-xl-3">
            <div class="stat-card-luxury h-100">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="text-muted small fw-bold text-uppercase brand-font">Total Students</span>
                    <div class="icon-shape-luxury">
                        <i class="fa-solid fa-user-graduate"></i>
                    </div>
                </div>
                <div class="d-flex align-items-baseline">
                    <h2 class="fw-bold text-dark mb-0 brand-font">{{ number_format($totalStudents) }}</h2>
                    <span class="text-success small ms-2 fw-semibold"><i class="fa-solid fa-circle-check me-1"></i>Active</span>
                </div>
                <div class="mt-2 text-muted small">
                    Across {{ $totalDepartments }} departments & {{ $totalCourses }} courses
                </div>
            </div>
        </div>

        <!-- Total Documents -->
        <div class="col-sm-6 col-xl-3">
            <div class="stat-card-luxury h-100">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="text-muted small fw-bold text-uppercase brand-font">Document Vault</span>
                    <div class="icon-shape-luxury">
                        <i class="fa-solid fa-file-shield"></i>
                    </div>
                </div>
                <div class="d-flex align-items-baseline">
                    <h2 class="fw-bold text-dark mb-0 brand-font">{{ number_format($totalDocuments) }}</h2>
                    <span class="text-muted small ms-2">Total Files</span>
                </div>
                <div class="mt-2 text-muted small">
                    Identity IDs, Marksheets & Certificates
                </div>
            </div>
        </div>

        <!-- Verified Documents -->
        <div class="col-sm-6 col-xl-3">
            <div class="stat-card-luxury h-100">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="text-muted small fw-bold text-uppercase brand-font">Verified Records</span>
                    <div class="icon-shape-luxury" style="color: #059669; background: rgba(5, 150, 105, 0.12); border-color: rgba(5, 150, 105, 0.25);">
                        <i class="fa-solid fa-circle-check"></i>
                    </div>
                </div>
                <div class="d-flex align-items-baseline">
                    <h2 class="fw-bold text-dark mb-0 brand-font">{{ number_format($verifiedDocuments) }}</h2>
                    @php
                        $verifiedRate = $totalDocuments > 0 ? round(($verifiedDocuments / $totalDocuments) * 100) : 0;
                    @endphp
                    <span class="badge badge-approved ms-2">{{ $verifiedRate }}% Verified</span>
                </div>
                <div class="mt-2 text-muted small">
                    Officially validated & approved
                </div>
            </div>
        </div>

        <!-- Pending Documents -->
        <div class="col-sm-6 col-xl-3">
            <div class="stat-card-luxury h-100">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="text-muted small fw-bold text-uppercase brand-font">Pending Review</span>
                    <div class="icon-shape-luxury" style="color: #d97706; background: rgba(217, 119, 6, 0.12); border-color: rgba(217, 119, 6, 0.25);">
                        <i class="fa-solid fa-hourglass-half"></i>
                    </div>
                </div>
                <div class="d-flex align-items-baseline">
                    <h2 class="fw-bold text-dark mb-0 brand-font">{{ number_format($pendingDocuments) }}</h2>
                    <span class="badge badge-pending ms-2">Awaiting Action</span>
                </div>
                <div class="mt-2 text-muted small">
                    {{ $rejectedDocuments }} rejected awaiting correction
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Row -->
    <div class="row g-3 mb-4">
        <!-- Monthly Admissions Chart -->
        <div class="col-lg-7">
            <div class="card-luxury h-100">
                <div class="card-header bg-transparent d-flex justify-content-between align-items-center py-3">
                    <div>
                        <h6 class="fw-bold mb-0 text-dark brand-font">
                            <i class="fa-solid fa-chart-column text-warning me-2"></i>Student Registrations by Month
                        </h6>
                        <small class="text-muted">Enrollment velocity over the last 6 academic cycles</small>
                    </div>
                    <a href="{{ route('students.index') }}" class="btn btn-sm btn-luxury-outline rounded-pill px-3">Directory &rarr;</a>
                </div>
                <div class="card-body p-3">
                    <div style="height: 280px; position: relative;">
                        <canvas id="monthlyRegistrationsChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Document Verification Status Chart -->
        <div class="col-lg-5">
            <div class="card-luxury h-100">
                <div class="card-header bg-transparent d-flex justify-content-between align-items-center py-3">
                    <div>
                        <h6 class="fw-bold mb-0 text-dark brand-font">
                            <i class="fa-solid fa-chart-pie text-warning me-2"></i>Document Verification Pipeline
                        </h6>
                        <small class="text-muted">Approved vs Pending vs Rejected files</small>
                    </div>
                    <a href="{{ route('documents.index') }}" class="btn btn-sm btn-luxury-outline rounded-pill px-3">Review &rarr;</a>
                </div>
                <div class="card-body p-3 d-flex flex-column align-items-center justify-content-center">
                    <div style="height: 220px; width: 100%; position: relative;">
                        <canvas id="docStatusChart"></canvas>
                    </div>
                    <div class="d-flex justify-content-center gap-3 mt-3 w-100 text-center small">
                        <div>
                            <span class="badge bg-success rounded-pill px-3 py-1 fw-bold">{{ $verifiedDocuments }}</span>
                            <div class="text-muted mt-1 fw-semibold">Approved</div>
                        </div>
                        <div>
                            <span class="badge bg-warning text-dark rounded-pill px-3 py-1 fw-bold">{{ $pendingDocuments }}</span>
                            <div class="text-muted mt-1 fw-semibold">Pending</div>
                        </div>
                        <div>
                            <span class="badge bg-danger rounded-pill px-3 py-1 fw-bold">{{ $rejectedDocuments }}</span>
                            <div class="text-muted mt-1 fw-semibold">Rejected</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Tables Row -->
    <div class="row g-3">
        <!-- Recently Registered Students -->
        <div class="col-lg-6">
            <div class="card-luxury h-100">
                <div class="card-header bg-transparent d-flex justify-content-between align-items-center py-3">
                    <div>
                        <h6 class="fw-bold mb-0 text-dark brand-font">
                            <i class="fa-solid fa-user-graduate text-warning me-2"></i>Recently Enrolled Students
                        </h6>
                        <small class="text-muted">Latest additions with 6-digit Student IDs</small>
                    </div>
                    <a href="{{ route('students.index') }}" class="btn btn-sm btn-link text-decoration-none text-warning-emphasis fw-semibold">
                        View All Directory &rarr;
                    </a>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light small text-muted text-uppercase">
                            <tr>
                                <th>Student & ID</th>
                                <th>Department & Course</th>
                                <th>Documents</th>
                                <th class="text-end">Dossier</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($recentStudents as $s)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <img src="{{ $s->profile_photo_url }}" class="rounded-circle me-2 border border-warning" style="width: 38px; height: 38px; object-fit: cover;">
                                            <div>
                                                <a href="{{ route('students.show', $s) }}" class="fw-bold text-dark text-decoration-none d-block small">
                                                    {{ $s->full_name }}
                                                </a>
                                                <span class="badge-student-id" style="font-size: 0.68rem; padding: 0.15rem 0.45rem;">
                                                    <i class="fa-solid fa-hashtag me-1"></i>{{ $s->student_id }}
                                                </span>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="small fw-semibold text-dark">{{ $s->course->name ?? 'N/A' }}</div>
                                        <small class="text-muted">{{ $s->department->code ?? 'N/A' }} &bull; Sem {{ $s->semester }}</small>
                                    </td>
                                    <td>
                                        @php
                                            $docTotal = $s->documents->count();
                                            $docApproved = $s->documents->where('verification_status', 'approved')->count();
                                        @endphp
                                        <span class="badge {{ $docTotal > 0 && $docApproved === $docTotal ? 'bg-success' : 'bg-secondary' }}" style="font-size: 0.72rem;">
                                            {{ $docApproved }}/{{ $docTotal }} Verified
                                        </span>
                                    </td>
                                    <td class="text-end">
                                        <a href="{{ route('students.show', $s) }}" class="btn btn-sm btn-luxury-outline py-1 px-2 rounded-pill" title="View Dossier">
                                            <i class="fa-regular fa-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center py-4 text-muted small">No students registered yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Recent Document Uploads -->
        <div class="col-lg-6">
            <div class="card-luxury h-100">
                <div class="card-header bg-transparent d-flex justify-content-between align-items-center py-3">
                    <div>
                        <h6 class="fw-bold mb-0 text-dark brand-font">
                            <i class="fa-solid fa-folder-closed text-warning me-2"></i>Recent Document Uploads
                        </h6>
                        <small class="text-muted">Files submitted for verification review</small>
                    </div>
                    <a href="{{ route('documents.index') }}" class="btn btn-sm btn-link text-decoration-none text-warning-emphasis fw-semibold">
                        Document Vault &rarr;
                    </a>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light small text-muted text-uppercase">
                            <tr>
                                <th>Document</th>
                                <th>Student</th>
                                <th>Status</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($recentDocuments as $doc)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="me-2 text-secondary fs-5">
                                                @if($doc->isPdf())
                                                    <i class="fa-solid fa-file-pdf text-danger"></i>
                                                @elseif($doc->isImage())
                                                    <i class="fa-solid fa-file-image text-primary"></i>
                                                @else
                                                    <i class="fa-solid fa-file text-warning"></i>
                                                @endif
                                            </div>
                                            <div>
                                                <span class="fw-bold small d-block text-dark">{{ $doc->document_type }}</span>
                                                <small class="text-muted" style="font-size: 0.72rem;">{{ $doc->formattedFileSize() }} &bull; {{ $doc->created_at->diffForHumans() }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <a href="{{ route('students.show', $doc->student) }}" class="text-dark small text-decoration-none fw-semibold">
                                            {{ $doc->student->full_name }}
                                        </a>
                                        <div class="text-muted" style="font-size: 0.7rem;">ID: {{ $doc->student->student_id }}</div>
                                    </td>
                                    <td>
                                        @if ($doc->verification_status === 'approved')
                                            <span class="badge badge-approved">
                                                <i class="fa-solid fa-circle-check me-1"></i>Approved
                                            </span>
                                        @elseif ($doc->verification_status === 'rejected')
                                            <span class="badge badge-rejected" title="{{ $doc->admin_remarks }}">
                                                <i class="fa-solid fa-circle-xmark me-1"></i>Rejected
                                            </span>
                                        @else
                                            <span class="badge badge-pending">
                                                <i class="fa-solid fa-hourglass-half me-1"></i>Pending
                                            </span>
                                        @endif
                                    </td>
                                    <td class="text-end">
                                        <div class="btn-group btn-group-sm">
                                            <a href="{{ route('documents.view', $doc) }}" target="_blank" class="btn btn-outline-secondary py-1 px-2" title="Preview Document">
                                                <i class="fa-regular fa-eye"></i>
                                            </a>
                                            <a href="{{ route('documents.download', $doc) }}" class="btn btn-outline-secondary py-1 px-2" title="Download">
                                                <i class="fa-solid fa-download"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center py-4 text-muted small">No documents uploaded yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Monthly Admissions Chart in Luxury Gold & Navy
        const ctxMonthly = document.getElementById('monthlyRegistrationsChart').getContext('2d');
        const goldGradient = ctxMonthly.createLinearGradient(0, 0, 0, 280);
        goldGradient.addColorStop(0, '#dfb86c');
        goldGradient.addColorStop(1, '#997726');

        new Chart(ctxMonthly, {
            type: 'bar',
            data: {
                labels: @json($monthLabels),
                datasets: [{
                    label: 'New Students Enrolled',
                    data: @json($monthlyAdmissions),
                    backgroundColor: goldGradient,
                    borderColor: '#c5a059',
                    borderWidth: 1.5,
                    borderRadius: 8,
                    maxBarThickness: 38
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { stepSize: 1, color: '#64748b' },
                        grid: { color: 'rgba(226, 232, 240, 0.6)' }
                    },
                    x: {
                        grid: { display: false },
                        ticks: { color: '#64748b' }
                    }
                }
            }
        });

        // Document Status Doughnut Chart
        const ctxStatus = document.getElementById('docStatusChart').getContext('2d');
        new Chart(ctxStatus, {
            type: 'doughnut',
            data: {
                labels: @json($docStatusChart['labels']),
                datasets: [{
                    data: @json($docStatusChart['data']),
                    backgroundColor: ['#10b981', '#f59e0b', '#ef4444'],
                    borderWidth: 3,
                    borderColor: '#ffffff',
                    hoverOffset: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: { boxWidth: 12, padding: 14, color: '#334155' }
                    }
                },
                cutout: '72%'
            }
        });
    });
</script>
@endpush
