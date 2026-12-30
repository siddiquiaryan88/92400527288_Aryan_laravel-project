<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dossier - {{ $student->student_id }} - {{ $student->full_name }} | Student Document</title>
    <!-- Google Fonts: Cinzel & Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@700;800;900&family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Libre+Barcode+39&display=swap" rel="stylesheet">
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', Arial, sans-serif;
            background: #ffffff;
            color: #0f172a;
        }
        .brand-font {
            font-family: 'Cinzel', Georgia, serif;
            letter-spacing: 0.04em;
        }
        .barcode-font {
            font-family: 'Libre Barcode 39', cursive;
            font-size: 2.2rem;
            line-height: 1;
        }
        @media print {
            .no-print {
                display: none !important;
            }
            body {
                padding: 0;
            }
            .page-break {
                page-break-before: always;
            }
        }
        .header-seal {
            border-bottom: 3px double #c5a059;
            padding-bottom: 14px;
            margin-bottom: 20px;
        }
        .student-photo {
            width: 120px;
            height: 120px;
            object-fit: cover;
            border: 2px solid #c5a059;
            border-radius: 8px;
        }
        .info-table td, .info-table th {
            padding: 6px 10px;
            font-size: 0.88rem;
        }
    </style>
</head>
<body class="p-4">
    <!-- Print toolbar -->
    <div class="no-print d-flex justify-content-between align-items-center mb-4 p-3 bg-light rounded border border-warning">
        <div>
            <h5 class="mb-0 fw-bold brand-font text-dark">Student Document Official Student Dossier</h5>
            <small class="text-muted">Verified Registry Record &bull; Ready for Print or PDF Save</small>
        </div>
        <div class="d-flex gap-2">
            <button onclick="window.print()" class="btn btn-warning btn-sm fw-bold px-3">
                <i class="fa-solid fa-print me-1"></i>Print / Save as PDF
            </button>
            <button onclick="window.close()" class="btn btn-outline-secondary btn-sm">
                Close
            </button>
        </div>
    </div>

    <!-- Institutional Header -->
    <div class="header-seal d-flex justify-content-between align-items-center">
        <div class="d-flex align-items-center gap-3">
            <div style="width: 50px; height: 50px; background: linear-gradient(135deg, #dfb86c, #997726); border-radius: 12px; display: flex; align-items: center; justify-content: center; color: #040d1a; font-size: 1.6rem; border: 2px solid #f7e199;">
                <i class="fa-solid fa-graduation-cap"></i>
            </div>
            <div>
                <h3 class="fw-bold mb-0 brand-font text-dark">STUDENT DOCUMENT</h3>
                <p class="mb-0 text-muted small fw-semibold">
                    <span class="badge bg-dark text-warning border border-warning me-1">ACCREDITED REGISTRY</span>
                    Student Document Verification Registry &bull; Academic Records Office
                </p>
                <small class="text-secondary fst-italic">"Secure &bull; Verified &bull; Official Student Record Verification Dossier"</small>
            </div>
        </div>
        <div class="text-end">
            <div class="barcode-font text-dark">*{{ $student->student_id }}*</div>
            <div class="font-monospace fw-bold fs-6 text-dark">Student ID: {{ $student->student_id }}</div>
            <small class="text-muted">Generated: {{ date('d M Y, H:i') }}</small>
        </div>
    </div>

    <!-- Student Bio Grid -->
    <div class="row mb-4 align-items-center">
        <div class="col-8">
            <table class="table table-sm table-bordered info-table mb-0">
                <tbody>
                    <tr>
                        <th class="bg-light" style="width: 32%;">Full Name</th>
                        <td class="fw-bold fs-6">{{ $student->full_name }}</td>
                    </tr>
                    <tr>
                        <th class="bg-light">Student ID (Auto)</th>
                        <td class="fw-bold font-monospace">{{ $student->student_id }}</td>
                    </tr>
                    <tr>
                        <th class="bg-light">Enrollment Number</th>
                        <td class="font-monospace">{{ $student->enrollment_number ?? 'Pending Allocation' }}</td>
                    </tr>
                    <tr>
                        <th class="bg-light">Academic Department</th>
                        <td>{{ $student->department->name ?? 'N/A' }} ({{ $student->department->code ?? '' }})</td>
                    </tr>
                    <tr>
                        <th class="bg-light">Course / Degree</th>
                        <td class="fw-semibold">{{ $student->course->name ?? 'N/A' }}</td>
                    </tr>
                    <tr>
                        <th class="bg-light">Current Semester</th>
                        <td>Semester {{ $student->semester }}</td>
                    </tr>
                    <tr>
                        <th class="bg-light">Email Address</th>
                        <td>{{ $student->email }}</td>
                    </tr>
                    <tr>
                        <th class="bg-light">Mobile Number</th>
                        <td>{{ $student->mobile_number }}</td>
                    </tr>
                    <tr>
                        <th class="bg-light">Admission Date</th>
                        <td>{{ $student->admission_date ? $student->admission_date->format('d F Y') : 'N/A' }}</td>
                    </tr>
                    <tr>
                        <th class="bg-light">Date of Birth / Gender</th>
                        <td>{{ $student->date_of_birth ? $student->date_of_birth->format('d M Y') : 'N/A' }} ({{ $student->gender }})</td>
                    </tr>
                    <tr>
                        <th class="bg-light">Residential Address</th>
                        <td>{{ $student->address ?: 'N/A' }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
        <div class="col-4 text-center">
            <img src="{{ $student->profile_photo_url }}" alt="{{ $student->full_name }}" class="student-photo mb-2 shadow-sm">
            <div class="small fw-bold text-dark font-monospace">CAMPUS ID: {{ $student->student_id }}</div>
            <div class="mt-2">
                <span class="badge bg-dark text-warning border border-warning px-2 py-1 small">
                    STATUS: ACTIVE ENROLLMENT
                </span>
            </div>
        </div>
    </div>

    <!-- Document Verification Record -->
    <h5 class="fw-bold border-bottom pb-2 mb-3 brand-font fs-6">
        <i class="fa-solid fa-file-shield text-warning me-2"></i>Institutional Document Verification Status
    </h5>

    <table class="table table-sm table-bordered info-table mb-4">
        <thead class="table-light">
            <tr>
                <th style="width: 5%;">#</th>
                <th style="width: 25%;">Document Type</th>
                <th style="width: 25%;">Original Filename</th>
                <th style="width: 15%;">Verification</th>
                <th style="width: 30%;">Admin Remarks & Verified Date</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($student->documents as $index => $doc)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td class="fw-bold">{{ $doc->document_type }}</td>
                    <td class="small">{{ $doc->original_filename }}</td>
                    <td>
                        @if ($doc->verification_status === 'approved')
                            <span class="badge bg-success">APPROVED</span>
                        @elseif ($doc->verification_status === 'rejected')
                            <span class="badge bg-danger">REJECTED</span>
                        @else
                            <span class="badge bg-warning text-dark">PENDING</span>
                        @endif
                    </td>
                    <td class="small">
                        @if ($doc->verification_status === 'approved')
                            Verified by {{ $doc->verifier->name ?? 'Admin' }} on {{ $doc->verified_at ? $doc->verified_at->format('d M Y') : 'N/A' }}
                            @if($doc->admin_remarks)
                                <div class="text-muted">Remarks: {{ $doc->admin_remarks }}</div>
                            @endif
                        @elseif ($doc->verification_status === 'rejected')
                            <span class="text-danger fw-semibold">Remarks: {{ $doc->admin_remarks ?: 'Rejected by Verification Authority' }}</span>
                        @else
                            <span class="text-muted">Pending administrative review</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center py-3 text-muted">No documents have been submitted for verification.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <!-- Signature and Verification Seals -->
    <div class="row pt-5 mt-4">
        <div class="col-4 text-center">
            <div class="border-top border-dark pt-2">
                <small class="fw-bold">Student Signature</small>
            </div>
        </div>
        <div class="col-4 text-center">
            <div class="border-top border-dark pt-2">
                <small class="fw-bold">Verification Officer</small>
            </div>
        </div>
        <div class="col-4 text-center">
            <div class="border-top border-dark pt-2">
                <small class="fw-bold">Registrar / Administrative Head</small>
            </div>
        </div>
    </div>
</body>
</html>
