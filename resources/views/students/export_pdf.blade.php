<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Students Registry Report - {{ date('d M Y') }} | Student Document</title>
    <!-- Google Fonts: Cinzel & Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@700;800;900&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        body { font-family: 'Plus Jakarta Sans', Arial, sans-serif; background: #fff; color: #1e293b; font-size: 0.85rem; }
        .brand-font { font-family: 'Cinzel', Georgia, serif; letter-spacing: 0.04em; }
        @media print {
            .no-print { display: none !important; }
            body { padding: 0; }
        }
    </style>
</head>
<body class="p-4">
    <!-- Toolbar -->
    <div class="no-print d-flex justify-content-between align-items-center mb-4 p-3 bg-light rounded border border-warning">
        <div>
            <h5 class="mb-0 fw-bold brand-font text-dark">Student Document Directory Roster</h5>
            <small class="text-muted">Total {{ $students->count() }} enrolled student records</small>
        </div>
        <div class="d-flex gap-2">
            <button onclick="window.print()" class="btn btn-warning btn-sm fw-bold px-3">
                <i class="fa-solid fa-print me-1"></i>Print / Save as PDF
            </button>
            <button onclick="window.close()" class="btn btn-outline-secondary btn-sm">Close</button>
        </div>
    </div>

    <!-- Header -->
    <div class="border-bottom pb-2 mb-3 d-flex justify-content-between align-items-end">
        <div>
            <div class="d-flex align-items-center gap-2">
                <div style="width: 38px; height: 38px; background: linear-gradient(135deg, #dfb86c, #997726); border-radius: 8px; display: inline-flex; align-items: center; justify-content: center; color: #040d1a; font-size: 1.2rem;">
                    <i class="fa-solid fa-graduation-cap"></i>
                </div>
                <h4 class="fw-bold mb-0 brand-font text-dark">STUDENT DOCUMENT</h4>
            </div>
            <p class="mb-0 text-muted small mt-1">
                <span class="badge bg-dark text-warning border border-warning me-1">ACCREDITED REGISTRY</span>
                Official Student Document Verification & Enrollment Roster
            </p>
        </div>
        <div class="text-end text-muted small">
            Date Generated: {{ date('d F Y, H:i') }}
        </div>
    </div>

    <table class="table table-sm table-bordered table-striped align-middle mb-4">
        <thead class="table-dark small text-uppercase">
            <tr>
                <th style="width: 4%;">#</th>
                <th style="width: 14%;">Student ID</th>
                <th style="width: 20%;">Student Name</th>
                <th style="width: 22%;">Department & Course</th>
                <th style="width: 8%;">Sem</th>
                <th style="width: 14%;">Mobile</th>
                <th style="width: 18%;">Doc Verification</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($students as $index => $s)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td class="font-monospace fw-bold text-dark">{{ $s->student_id }}</td>
                    <td>
                        <div class="fw-bold">{{ $s->full_name }}</div>
                        <small class="text-muted">{{ $s->email }}</small>
                    </td>
                    <td>
                        <div class="fw-semibold">{{ $s->course->name ?? 'N/A' }}</div>
                        <small class="text-secondary">{{ $s->department->name ?? 'N/A' }}</small>
                    </td>
                    <td>Sem {{ $s->semester }}</td>
                    <td>{{ $s->mobile_number }}</td>
                    <td>
                        @php
                            $total = $s->documents->count();
                            $appr = $s->documents->where('verification_status', 'approved')->count();
                            $pend = $s->documents->where('verification_status', 'pending')->count();
                            $rej = $s->documents->where('verification_status', 'rejected')->count();
                        @endphp
                        @if($total === 0)
                            <span class="badge bg-secondary">No docs</span>
                        @else
                            <span class="badge bg-success">{{ $appr }} Apr</span>
                            @if($pend > 0)
                                <span class="badge bg-warning text-dark">{{ $pend }} Pnd</span>
                            @endif
                            @if($rej > 0)
                                <span class="badge bg-danger">{{ $rej }} Rej</span>
                            @endif
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="d-flex justify-content-between pt-4 mt-5 text-muted small border-top">
        <span>Confidential Student Document Academic Registry - Not for unauthorized public circulation</span>
        <span>Registrar / Authorized Officer Signature</span>
    </div>
</body>
</html>
