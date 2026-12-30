<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Document - Student Document Management System</title>

    <!-- Google Fonts: Cinzel & Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600;700;800;900&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Libre+Barcode+39&display=swap" rel="stylesheet">

    <!-- Bootstrap 5.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome 6.5 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        :root {
            --mu-navy-dark: #040d1a;
            --mu-navy: #091a33;
            --mu-navy-surface: #0f274a;
            --mu-gold: #c5a059;
            --mu-gold-light: #dfb86c;
            --mu-gold-gradient: linear-gradient(135deg, #f7e199 0%, #c5a059 50%, #997726 100%);
            --mu-navy-gradient: linear-gradient(145deg, #040d1a 0%, #0a1b33 50%, #11284a 100%);
        }

        body {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
            background-color: #040d1a;
            color: #e2e8f0;
            overflow-x: hidden;
        }

        .brand-font {
            font-family: 'Cinzel', Georgia, serif;
            letter-spacing: 0.05em;
        }

        /* Top Ticker */
        .mu-ticker {
            background: #02060d;
            border-bottom: 1px solid rgba(197, 160, 89, 0.3);
            color: #d1d5db;
            font-size: 0.78rem;
            padding: 0.45rem 0;
        }

        .badge-naac {
            background: var(--mu-gold-gradient);
            color: #040d1a;
            font-weight: 800;
            padding: 0.2rem 0.6rem;
            border-radius: 4px;
            font-size: 0.7rem;
            letter-spacing: 0.05em;
        }

        /* Navbar */
        .mu-navbar {
            background: rgba(9, 26, 51, 0.95);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(197, 160, 89, 0.25);
            padding: 0.85rem 0;
        }

        .brand-crest {
            width: 46px;
            height: 46px;
            border-radius: 12px;
            background: var(--mu-gold-gradient);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #040d1a;
            font-size: 1.5rem;
            box-shadow: 0 4px 18px rgba(197, 160, 89, 0.4);
            border: 2px solid #f7e199;
        }

        .btn-luxury {
            background: var(--mu-gold-gradient);
            color: #040d1a !important;
            font-weight: 700;
            border: none;
            box-shadow: 0 4px 18px rgba(197, 160, 89, 0.35);
            transition: all 0.25s ease;
        }

        .btn-luxury:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(197, 160, 89, 0.55);
            color: #000000 !important;
        }

        .btn-luxury-outline {
            background: transparent;
            color: var(--mu-gold-light) !important;
            border: 1.5px solid var(--mu-gold);
            font-weight: 600;
            transition: all 0.25s ease;
        }

        .btn-luxury-outline:hover {
            background: var(--mu-gold);
            color: #040d1a !important;
            box-shadow: 0 6px 20px rgba(197, 160, 89, 0.35);
        }

        /* Hero Section */
        .hero-section {
            position: relative;
            padding: 5rem 0 4rem;
            background: radial-gradient(circle at 50% 25%, #10264a 0%, #061122 65%, #020710 100%);
            overflow: hidden;
        }

        .hero-section::before {
            content: '';
            position: absolute;
            top: -150px;
            right: -150px;
            width: 600px;
            height: 600px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(197, 160, 89, 0.12) 0%, transparent 70%);
            pointer-events: none;
        }

        .hero-section::after {
            content: '';
            position: absolute;
            bottom: -150px;
            left: -150px;
            width: 550px;
            height: 550px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(13, 110, 253, 0.1) 0%, transparent 70%);
            pointer-events: none;
        }

        /* Luxury Feature Cards */
        .card-luxury-landing {
            background: rgba(9, 26, 51, 0.7);
            border: 1px solid rgba(197, 160, 89, 0.22);
            border-top: 3px solid var(--mu-gold);
            border-radius: 1rem;
            backdrop-filter: blur(10px);
            padding: 2rem 1.75rem;
            transition: all 0.3s ease;
            height: 100%;
        }

        .card-luxury-landing:hover {
            transform: translateY(-6px);
            border-color: var(--mu-gold);
            box-shadow: 0 16px 40px rgba(0, 0, 0, 0.5);
            background: rgba(15, 39, 74, 0.85);
        }

        .feature-icon-shape {
            width: 58px;
            height: 58px;
            border-radius: 14px;
            background: linear-gradient(135deg, rgba(197, 160, 89, 0.2), rgba(153, 119, 38, 0.3));
            color: var(--mu-gold-light);
            border: 1px solid rgba(197, 160, 89, 0.4);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.6rem;
            margin-bottom: 1.25rem;
        }

        /* Verification Widget */
        .verification-widget {
            background: rgba(4, 13, 26, 0.8);
            border: 1px solid rgba(197, 160, 89, 0.35);
            border-radius: 1.25rem;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.5);
            padding: 2.25rem;
            backdrop-filter: blur(16px);
        }

        /* Footer */
        .mu-footer {
            background: #020710;
            border-top: 1px solid rgba(197, 160, 89, 0.2);
            color: #94a3b8;
            padding: 3.5rem 0 2rem;
            font-size: 0.88rem;
        }
    </style>
</head>
<body>

    <!-- Top Prestige Ticker -->
    <div class="mu-ticker">
        <div class="container d-flex flex-wrap align-items-center justify-content-between gap-2">
            <div class="d-flex align-items-center gap-2">
                <span class="badge-naac"><i class="fa-solid fa-award me-1"></i>ACCREDITED REGISTRY</span>
                <span class="text-white fw-semibold">STUDENT DOCUMENT</span>
                <span class="text-secondary">&bull;</span>
                <span class="text-light opacity-75">Academic Verification & Document Vault</span>
                <span class="text-secondary d-none d-md-inline">&bull;</span>
                <span class="text-warning-emphasis fst-italic d-none d-md-inline">"Secure &bull; Verified Records"</span>
            </div>
            <div class="d-flex align-items-center gap-3">
                <span class="small"><i class="fa-solid fa-phone text-warning me-1"></i>+91 281 7123456</span>
                <span class="text-secondary">|</span>
                <a href="mailto:support@studentdms.com" class="text-light text-decoration-none small opacity-75 hover-opacity-100">
                    <i class="fa-regular fa-envelope text-warning me-1"></i>support@studentdms.com
                </a>
            </div>
        </div>
    </div>

    <!-- Executive Navigation Bar -->
    <nav class="mu-navbar sticky-top">
        <div class="container d-flex align-items-center justify-content-between">
            <a href="{{ url('/') }}" class="text-decoration-none d-flex align-items-center gap-3">
                <div class="brand-crest">
                    <i class="fa-solid fa-graduation-cap"></i>
                </div>
                <div>
                    <div class="brand-font text-white fw-bold fs-4 lh-1">STUDENT DOCUMENT</div>
                    <small class="text-warning text-uppercase fw-semibold" style="letter-spacing: 0.1em; font-size: 0.72rem;">Management & Verification System</small>
                </div>
            </a>

            <div class="d-flex align-items-center gap-2">
                @auth
                    <a href="{{ route('dashboard') }}" class="btn btn-luxury px-3 py-2 rounded-pill">
                        <i class="fa-solid fa-gauge me-2"></i>Access Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-luxury-outline px-3 py-2 rounded-pill">
                        <i class="fa-solid fa-arrow-right-to-bracket me-1"></i>Portal Sign In
                    </a>
                    <a href="{{ route('login') }}" class="btn btn-luxury px-3 py-2 rounded-pill d-none d-sm-inline-flex">
                        <i class="fa-solid fa-shield-halved me-1"></i>Sign In (3 Roles)
                    </a>
                @endauth
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section text-center text-lg-start">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-7">
                    <div class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill mb-3" style="background: rgba(197, 160, 89, 0.15); border: 1px solid rgba(197, 160, 89, 0.4);">
                        <i class="fa-solid fa-circle-check text-warning"></i>
                        <span class="small text-warning fw-semibold">Official University Academic Registry</span>
                    </div>

                    <h1 class="brand-font display-4 fw-bold text-white mb-3 lh-sm">
                        Enterprise Student Document <br>
                        <span style="background: var(--mu-gold-gradient); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">
                            Repository & Verification System
                        </span>
                    </h1>

                    <p class="lead text-light opacity-75 mb-4" style="font-size: 1.15rem; max-width: 640px;">
                        Comprehensive academic management enabling student records with <strong>unique 6-digit numeric IDs</strong>, instant department & course mapping, and verified document storage across all academic faculties.
                    </p>

                    <div class="d-flex flex-wrap gap-3 justify-content-center justify-content-lg-start mb-4">
                        @auth
                            <a href="{{ route('dashboard') }}" class="btn btn-luxury btn-lg px-4 py-3 rounded-pill">
                                <i class="fa-solid fa-gauge-high me-2"></i>Go to Admin Dashboard
                            </a>
                            <a href="{{ route('students.index') }}" class="btn btn-luxury-outline btn-lg px-4 py-3 rounded-pill">
                                <i class="fa-solid fa-user-graduate me-2"></i>Browse Students
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="btn btn-luxury btn-lg px-4 py-3 rounded-pill">
                                <i class="fa-solid fa-right-to-bracket me-2"></i>Officer & Student Login
                            </a>
                            <a href="#quick-lookup" class="btn btn-luxury-outline btn-lg px-4 py-3 rounded-pill">
                                <i class="fa-solid fa-magnifying-glass me-2"></i>Quick Verification Lookup
                            </a>
                        @endauth
                    </div>

                    <!-- Quick University Highlights Pills -->
                    <div class="d-flex flex-wrap gap-4 text-light opacity-90 pt-3 border-top border-secondary border-opacity-25 justify-content-center justify-content-lg-start">
                        <div>
                            <div class="fw-bold fs-4 text-warning">NAAC A+</div>
                            <small class="text-muted">Accredited</small>
                        </div>
                        <div class="vr bg-secondary opacity-50"></div>
                        <div>
                            <div class="fw-bold fs-4 text-warning">6-Digit</div>
                            <small class="text-muted">Auto Student ID</small>
                        </div>
                        <div class="vr bg-secondary opacity-50"></div>
                        <div>
                            <div class="fw-bold fs-4 text-warning">5 MB</div>
                            <small class="text-muted">Max File Size</small>
                        </div>
                        <div class="vr bg-secondary opacity-50"></div>
                        <div>
                            <div class="fw-bold fs-4 text-warning">100%</div>
                            <small class="text-muted">Audit Trail</small>
                        </div>
                    </div>
                </div>

                <!-- Right Side: Real-time Quick Verification / Search Widget -->
                <div class="col-lg-5" id="quick-lookup">
                    <div class="verification-widget">
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <span class="badge" style="background: var(--mu-gold-gradient); color: #040d1a; font-weight: 800;">
                                <i class="fa-solid fa-shield-halved me-1"></i>ACADEMIC VERIFICATION
                            </span>
                            <span class="small text-muted">Real-Time Search</span>
                        </div>

                        <h4 class="brand-font fw-bold text-white mb-2">Student Dossier Lookup</h4>
                        <p class="text-light opacity-75 small mb-4">
                            Enter the student's 6-digit numeric Student ID (e.g. <code>130947</code>) or official Enrollment Number.
                        </p>

                        <form action="{{ route('students.index') }}" method="GET">
                            <div class="mb-3">
                                <label class="form-label small text-warning fw-semibold">Student ID or Enrollment Number</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-dark border-secondary text-warning">
                                        <i class="fa-solid fa-hashtag"></i>
                                    </span>
                                    <input type="text"
                                           name="search"
                                           class="form-control bg-dark text-white border-secondary"
                                           placeholder="e.g. 130947 or ENR-..."
                                           required>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-luxury w-100 py-2 rounded-pill">
                                <i class="fa-solid fa-magnifying-glass me-2"></i>Verify Records
                            </button>
                        </form>

                        <!-- Quick One-Touch Demo Access -->
                        <div class="mt-4 pt-3 border-top border-secondary border-opacity-25">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="small text-muted fw-semibold">Quick Portal Access:</span>
                                <a href="{{ route('login') }}" class="small text-warning text-decoration-none">Direct Login &rarr;</a>
                            </div>
                            <div class="d-grid gap-2">
                                <a href="{{ route('login') }}" class="btn btn-sm text-start py-2 px-3 border border-warning border-opacity-25 text-white" style="background: rgba(9, 26, 51, 0.9);">
                                    <i class="fa-solid fa-shield-halved text-danger me-2"></i><strong>Admin Portal:</strong> admin@studentdms.com
                                </a>
                                <a href="{{ route('login') }}" class="btn btn-sm text-start py-2 px-3 border border-secondary border-opacity-25 text-white" style="background: rgba(9, 26, 51, 0.9);">
                                    <i class="fa-solid fa-user-tie text-primary me-2"></i><strong>Staff Portal:</strong> staff@studentdms.com
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Key Institutional Features -->
    <section class="py-5" style="background: #061122;">
        <div class="container py-4">
            <div class="text-center mb-5">
                <span class="badge px-3 py-1 rounded-pill mb-2" style="background: rgba(197, 160, 89, 0.15); color: var(--mu-gold); border: 1px solid rgba(197, 160, 89, 0.3);">
                    SYSTEM CAPABILITIES
                </span>
                <h2 class="brand-font fw-bold text-white">Engineered for Academic Excellence</h2>
                <p class="text-muted small mx-auto" style="max-width: 600px;">
                    Built to ensure absolute document authenticity, streamlined verification workflows, and seamless record access.
                </p>
            </div>

            <div class="row g-4">
                <!-- Feature 1 -->
                <div class="col-md-6 col-lg-3">
                    <div class="card-luxury-landing">
                        <div class="feature-icon-shape">
                            <i class="fa-solid fa-fingerprint"></i>
                        </div>
                        <h5 class="fw-bold text-white mb-2 brand-font">6-Digit Student ID</h5>
                        <p class="text-light opacity-75 small mb-0">
                            Automated generation of unique 6-digit numeric identifiers (e.g. 130947) ensuring quick lookup and immutable registration.
                        </p>
                    </div>
                </div>

                <!-- Feature 2 -->
                <div class="col-md-6 col-lg-3">
                    <div class="card-luxury-landing">
                        <div class="feature-icon-shape">
                            <i class="fa-solid fa-building-columns"></i>
                        </div>
                        <h5 class="fw-bold text-white mb-2 brand-font">Department Mapping</h5>
                        <p class="text-light opacity-75 small mb-0">
                            Dynamic cascading selection across 9 departments (Engineering, IT, Management, Pharmacy, Law) and all academic courses.
                        </p>
                    </div>
                </div>

                <!-- Feature 3 -->
                <div class="col-md-6 col-lg-3">
                    <div class="card-luxury-landing">
                        <div class="feature-icon-shape">
                            <i class="fa-solid fa-file-shield"></i>
                        </div>
                        <h5 class="fw-bold text-white mb-2 brand-font">Secure Vault</h5>
                        <p class="text-light opacity-75 small mb-0">
                            Supports Aadhaar, PAN, Marksheets, Transfer & Migration certificates up to 5 MB with admin approval & rejection remarks.
                        </p>
                    </div>
                </div>

                <!-- Feature 4 -->
                <div class="col-md-6 col-lg-3">
                    <div class="card-luxury-landing">
                        <div class="feature-icon-shape">
                            <i class="fa-solid fa-clock-rotate-left"></i>
                        </div>
                        <h5 class="fw-bold text-white mb-2 brand-font">Audit & Reporting</h5>
                        <p class="text-light opacity-75 small mb-0">
                            Instant printable student dossiers, full Excel/PDF directory exports, and real-time audit logging for complete accountability.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Academic Faculties Grid -->
    <section class="py-5" style="background: #040d1a;">
        <div class="container py-4">
            <div class="row align-items-center mb-5">
                <div class="col-md-8 text-center text-md-start">
                    <span class="badge px-3 py-1 rounded-pill mb-2" style="background: rgba(197, 160, 89, 0.15); color: var(--mu-gold); border: 1px solid rgba(197, 160, 89, 0.3);">
                        ACADEMIC DIVISIONS
                    </span>
                    <h2 class="brand-font fw-bold text-white mb-1">Departments & Programs</h2>
                    <p class="text-muted small mb-0">Managing student documentation across all academic departments and faculties.</p>
                </div>
                <div class="col-md-4 text-center text-md-end mt-3 mt-md-0">
                    <a href="{{ route('login') }}" class="btn btn-luxury-outline px-4 py-2 rounded-pill">
                        <i class="fa-solid fa-arrow-right-to-bracket me-1"></i>Sign In to Registry
                    </a>
                </div>
            </div>

            <div class="row g-3">
                <div class="col-md-4">
                    <div class="p-3 rounded-3" style="background: rgba(9, 26, 51, 0.6); border: 1px solid rgba(197, 160, 89, 0.2);">
                        <h6 class="fw-bold text-warning mb-1"><i class="fa-solid fa-laptop-code me-2"></i>Computer Science & IT</h6>
                        <small class="text-light opacity-75">B.Tech CSE, Cyber Security, AI & ML, BCA, MCA</small>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="p-3 rounded-3" style="background: rgba(9, 26, 51, 0.6); border: 1px solid rgba(197, 160, 89, 0.2);">
                        <h6 class="fw-bold text-warning mb-1"><i class="fa-solid fa-gears me-2"></i>Faculty of Engineering</h6>
                        <small class="text-light opacity-75">Mechanical, Civil, Electrical & Electronics Engineering</small>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="p-3 rounded-3" style="background: rgba(9, 26, 51, 0.6); border: 1px solid rgba(197, 160, 89, 0.2);">
                        <h6 class="fw-bold text-warning mb-1"><i class="fa-solid fa-chart-line me-2"></i>Faculty of Management</h6>
                        <small class="text-light opacity-75">MBA Executive, BBA Honors, B.Com Professional</small>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="p-3 rounded-3" style="background: rgba(9, 26, 51, 0.6); border: 1px solid rgba(197, 160, 89, 0.2);">
                        <h6 class="fw-bold text-warning mb-1"><i class="fa-solid fa-pills me-2"></i>Faculty of Pharmacy</h6>
                        <small class="text-light opacity-75">B.Pharm, Pharm.D, M.Pharm Pharmacology</small>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="p-3 rounded-3" style="background: rgba(9, 26, 51, 0.6); border: 1px solid rgba(197, 160, 89, 0.2);">
                        <h6 class="fw-bold text-warning mb-1"><i class="fa-solid fa-scale-balanced me-2"></i>Faculty of Law</h6>
                        <small class="text-light opacity-75">BA LL.B, B.Com LL.B, LL.M Constitutional Law</small>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="p-3 rounded-3" style="background: rgba(9, 26, 51, 0.6); border: 1px solid rgba(197, 160, 89, 0.2);">
                        <h6 class="fw-bold text-warning mb-1"><i class="fa-solid fa-flask-vial me-2"></i>Faculty of Science</h6>
                        <small class="text-light opacity-75">B.Sc Microbiology, Biotechnology, Chemistry, Mathematics</small>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="mu-footer">
        <div class="container">
            <div class="row g-4 pb-4 border-bottom border-secondary border-opacity-25">
                <div class="col-lg-5">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="brand-crest" style="width: 38px; height: 38px; font-size: 1.2rem;">
                            <i class="fa-solid fa-graduation-cap"></i>
                        </div>
                        <span class="brand-font text-white fw-bold fs-5">STUDENT DOCUMENT</span>
                    </div>
                    <p class="small text-light opacity-75 mb-3" style="max-width: 420px;">
                        Student Document is a specialized academic record repository and verification system. Designed for high-integrity document vaults, multi-role verification, and audit security.
                    </p>
                    <div class="d-flex gap-2">
                        <span class="badge-naac"><i class="fa-solid fa-award me-1"></i>ACCREDITED REGISTRY</span>
                        <span class="badge bg-secondary-subtle text-light" style="font-size: 0.7rem;">Verified Vault</span>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <h6 class="text-warning brand-font fw-bold mb-3">System Directory</h6>
                    <p class="small text-light opacity-75 mb-1">
                        <i class="fa-solid fa-folder-tree text-warning me-2"></i>Document Vault
                    </p>
                    <p class="small text-light opacity-75 mb-1">
                        <i class="fa-solid fa-id-card text-warning me-2"></i>6-Digit Numeric Student IDs
                    </p>
                    <p class="small text-light opacity-75">
                        <i class="fa-solid fa-shield-halved text-warning me-2"></i>Role Isolation & Control
                    </p>
                </div>
                <div class="col-6 col-lg-4">
                    <h6 class="text-warning brand-font fw-bold mb-3">Helpdesk & Support</h6>
                    <p class="small text-light opacity-75 mb-1">
                        <i class="fa-solid fa-phone text-warning me-2"></i>+91 281 7123456
                    </p>
                    <p class="small text-light opacity-75 mb-1">
                        <i class="fa-regular fa-envelope text-warning me-2"></i>support@studentdms.com
                    </p>
                    <p class="small text-light opacity-75">
                        <i class="fa-solid fa-shield-halved text-warning me-2"></i>Student Document Registry
                    </p>
                </div>
            </div>

            <div class="d-flex flex-column flex-sm-row justify-content-between align-items-center pt-3 small">
                <span>&copy; {{ date('Y') }} Student Document. All rights reserved.</span>
                <span class="text-warning fst-italic mt-2 mt-sm-0">"Secure &bull; Verified &bull; Accredited"</span>
            </div>
        </div>
    </footer>

    <!-- Bootstrap 5 Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
