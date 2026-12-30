<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') - Student Document</title>

    <!-- Google Fonts: Cinzel (Luxury Serif) & Plus Jakarta Sans (Modern Body) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600;700;800;900&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Libre+Barcode+39&display=swap" rel="stylesheet">

    <!-- Bootstrap 5.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome 6.5 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Student Document Luxury Theme Stylesheet -->
    <style>
        :root {
            --sidebar-width: 270px;
            --topbar-height: 70px;
            --mu-navy-dark: #040d1a;
            --mu-navy: #091a33;
            --mu-navy-surface: #0f274a;
            --mu-navy-border: #1a365d;
            --mu-gold: #c5a059;
            --mu-gold-light: #dfb86c;
            --mu-gold-pale: #fbf5e8;
            --mu-gold-dark: #997726;
            --mu-gold-gradient: linear-gradient(135deg, #f7e199 0%, #c5a059 50%, #997726 100%);
            --mu-navy-gradient: linear-gradient(180deg, #040d1a 0%, #091a33 60%, #0e2447 100%);
            --body-bg: #f4f6fa;
            --card-shadow: 0 10px 30px rgba(4, 13, 26, 0.07);
        }

        body {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
            background-color: var(--body-bg);
            color: #243242;
            min-height: 100vh;
            overflow-x: hidden;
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

        /* Top Executive University Marquee / Ticker */
        .mu-top-ticker {
            background: #02070e;
            color: #d1d5db;
            font-size: 0.76rem;
            padding: 0.4rem 1.5rem;
            border-bottom: 1px solid rgba(197, 160, 89, 0.3);
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 1040;
        }

        .mu-top-ticker .badge-naac {
            background: linear-gradient(135deg, #d4af37, #aa8623);
            color: #040d1a;
            font-weight: 800;
            padding: 0.2rem 0.55rem;
            border-radius: 4px;
            font-size: 0.7rem;
            letter-spacing: 0.05em;
        }

        /* Sidebar Styling */
        #sidebar {
            width: var(--sidebar-width);
            min-height: 100vh;
            background: var(--mu-navy-gradient);
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1030;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 4px 0 25px rgba(0, 0, 0, 0.25);
            border-right: 1px solid rgba(197, 160, 89, 0.2);
            display: flex;
            flex-direction: column;
        }

        #sidebar .brand {
            padding: 1.25rem 1.25rem 1rem;
            color: #ffffff;
            border-bottom: 1px solid rgba(197, 160, 89, 0.2);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 0.85rem;
            background: rgba(4, 13, 26, 0.6);
        }

        .brand-crest {
            width: 44px;
            height: 44px;
            border-radius: 10px;
            background: linear-gradient(135deg, #f7e199 0%, #c5a059 50%, #997726 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #040d1a;
            font-size: 1.4rem;
            box-shadow: 0 4px 15px rgba(197, 160, 89, 0.35);
            flex-shrink: 0;
        }

        .brand-text-title {
            font-family: 'Cinzel', serif;
            font-size: 1.05rem;
            font-weight: 800;
            color: #ffffff;
            line-height: 1.15;
            letter-spacing: 0.05em;
        }

        .brand-text-sub {
            font-size: 0.68rem;
            color: var(--mu-gold-light);
            text-transform: uppercase;
            letter-spacing: 0.08em;
            font-weight: 600;
        }

        #sidebar .nav-scroller {
            flex-grow: 1;
            overflow-y: auto;
            padding: 1rem 0;
        }

        #sidebar .nav-link {
            color: #9cb1cf;
            padding: 0.75rem 1.25rem;
            margin: 0.25rem 0.85rem;
            border-radius: 0.55rem;
            font-weight: 500;
            display: flex;
            align-items: center;
            transition: all 0.2s ease;
            font-size: 0.9rem;
            border: 1px solid transparent;
        }

        #sidebar .nav-link i {
            width: 24px;
            font-size: 1.1rem;
            margin-right: 0.75rem;
            color: #688ab5;
            transition: color 0.2s;
        }

        #sidebar .nav-link:hover {
            color: #ffffff;
            background: rgba(197, 160, 89, 0.12);
            border-color: rgba(197, 160, 89, 0.25);
            transform: translateX(3px);
        }

        #sidebar .nav-link:hover i {
            color: var(--mu-gold-light);
        }

        #sidebar .nav-link.active {
            color: #040d1a;
            background: var(--mu-gold-gradient);
            font-weight: 700;
            box-shadow: 0 6px 18px rgba(197, 160, 89, 0.4);
            border-color: #f7e199;
        }

        #sidebar .nav-link.active i {
            color: #040d1a;
        }

        .nav-heading {
            font-size: 0.7rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            color: var(--mu-gold);
            padding: 1.2rem 1.5rem 0.4rem;
            opacity: 0.9;
        }

        /* Content Wrapper */
        #content-wrapper {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        /* Topbar Header */
        #topbar {
            height: var(--topbar-height);
            background: #ffffff;
            border-bottom: 1px solid #e5e9f2;
            box-shadow: 0 2px 10px rgba(4, 13, 26, 0.03);
            position: sticky;
            top: 0;
            z-index: 1020;
            display: flex;
            align-items: center;
            padding: 0 1.75rem;
        }

        /* Luxury Cards */
        .card-luxury {
            background: #ffffff;
            border-radius: 1rem;
            border: 1px solid rgba(197, 160, 89, 0.22);
            border-top: 3.5px solid var(--mu-gold);
            box-shadow: var(--card-shadow);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .card-luxury:hover {
            box-shadow: 0 14px 35px rgba(4, 13, 26, 0.1);
        }

        .card {
            border-radius: 0.85rem;
            border: 1px solid #e5e9f2;
            box-shadow: var(--card-shadow);
        }

        /* Luxury Buttons */
        .btn-luxury {
            background: var(--mu-gold-gradient);
            color: #040d1a !important;
            font-weight: 700;
            border: none;
            box-shadow: 0 4px 15px rgba(197, 160, 89, 0.35);
            transition: all 0.2s ease;
            letter-spacing: 0.02em;
        }

        .btn-luxury:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 22px rgba(197, 160, 89, 0.5);
            color: #000000 !important;
        }

        .btn-luxury-outline {
            background: transparent;
            color: var(--mu-gold-dark) !important;
            border: 1.5px solid var(--mu-gold);
            font-weight: 600;
            transition: all 0.2s ease;
        }

        .btn-luxury-outline:hover {
            background: var(--mu-gold);
            color: #040d1a !important;
            box-shadow: 0 4px 14px rgba(197, 160, 89, 0.3);
        }

        .btn-navy {
            background: var(--mu-navy);
            color: #ffffff !important;
            font-weight: 600;
            border: 1px solid var(--mu-navy-surface);
            transition: all 0.2s ease;
        }

        .btn-navy:hover {
            background: var(--mu-navy-dark);
            color: var(--mu-gold-light) !important;
            box-shadow: 0 4px 15px rgba(4, 13, 26, 0.25);
        }

        /* Luxury Stat Card */
        .stat-card-luxury {
            background: #ffffff;
            border-radius: 1rem;
            border: 1px solid rgba(197, 160, 89, 0.2);
            border-top: 3.5px solid var(--mu-gold);
            box-shadow: var(--card-shadow);
            padding: 1.25rem;
            transition: all 0.25s ease;
            position: relative;
            overflow: hidden;
        }

        .stat-card-luxury::before {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            width: 70px;
            height: 70px;
            background: radial-gradient(circle at top right, rgba(197, 160, 89, 0.12), transparent 70%);
            pointer-events: none;
        }

        .stat-card-luxury:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 28px rgba(4, 13, 26, 0.1);
            border-color: var(--mu-gold);
        }

        .icon-shape-luxury {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            background: linear-gradient(135deg, rgba(197, 160, 89, 0.15), rgba(153, 119, 38, 0.22));
            color: var(--mu-gold-dark);
            border: 1px solid rgba(197, 160, 89, 0.3);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.35rem;
        }

        /* Luxury Table */
        .table-luxury {
            border-collapse: separate;
            border-spacing: 0;
        }

        .table-luxury thead th {
            background: var(--mu-navy);
            color: #ffffff;
            font-family: 'Cinzel', serif;
            font-size: 0.76rem;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            padding: 0.95rem 1rem;
            border: none;
        }

        .table-luxury thead th:first-child {
            border-top-left-radius: 0.75rem;
        }

        .table-luxury thead th:last-child {
            border-top-right-radius: 0.75rem;
        }

        .table-luxury tbody td {
            padding: 0.95rem 1rem;
            vertical-align: middle;
            border-bottom: 1px solid #f1f4f9;
        }

        .table-luxury tbody tr:hover td {
            background-color: #fafbfc;
        }

        /* Badges */
        .badge-student-id {
            background: linear-gradient(135deg, #091a33, #040d1a);
            color: var(--mu-gold-light);
            border: 1px solid var(--mu-gold);
            font-family: 'Consolas', monospace;
            font-size: 0.76rem;
            letter-spacing: 0.06em;
            padding: 0.35rem 0.65rem;
            border-radius: 6px;
            font-weight: 700;
        }

        .badge-enrollment {
            background: #ffffff;
            color: #091a33;
            border: 1px solid #cbd5e1;
            font-family: 'Consolas', monospace;
            font-size: 0.72rem;
            letter-spacing: 0.04em;
            padding: 0.3rem 0.55rem;
            border-radius: 6px;
            font-weight: 600;
        }

        .badge-pending {
            background-color: #fff8e6;
            color: #b45309;
            border: 1px solid #fde68a;
            font-weight: 600;
        }

        .badge-approved {
            background-color: #ecfdf5;
            color: #047857;
            border: 1px solid #a7f3d0;
            font-weight: 600;
        }

        .badge-rejected {
            background-color: #fef2f2;
            color: #b91c1c;
            border: 1px solid #fecaca;
            font-weight: 600;
        }

        /* Mobile Sidebar Toggle */
        @media (max-width: 991.98px) {
            #sidebar {
                margin-left: calc(-1 * var(--sidebar-width));
            }
            #sidebar.show {
                margin-left: 0;
            }
            #content-wrapper {
                margin-left: 0;
            }
            .sidebar-backdrop {
                position: fixed;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                background: rgba(4, 13, 26, 0.7);
                backdrop-filter: blur(4px);
                z-index: 1025;
                display: none;
            }
            .sidebar-backdrop.show {
                display: block;
            }
        }
    </style>
    @stack('styles')
</head>
<body>
    <!-- Top Prestige Marquee Ticker -->
    <div class="mu-top-ticker d-none d-md-flex">
        <div class="d-flex align-items-center gap-3">
            <span class="badge-naac"><i class="fa-solid fa-award me-1"></i>ACCREDITED REGISTRY</span>
            <span><i class="fa-solid fa-graduation-cap text-warning me-1"></i><strong>STUDENT DOCUMENT</strong> &bull; Official Student Document Management System</span>
            <span class="text-secondary">|</span>
            <span class="fst-italic text-warning-emphasis">"Secure &bull; Verified &bull; Verified Records"</span>
        </div>
        <div class="d-flex align-items-center gap-3">
            <span><i class="fa-solid fa-headset me-1 text-warning"></i>Registry Helpline: +91 281 7123456</span>
            <span class="text-secondary">|</span>
            <a href="mailto:support@studentdms.com" class="text-decoration-none text-light opacity-75 hover-opacity-100">
                <i class="fa-regular fa-envelope me-1 text-warning"></i>support@studentdms.com
            </a>
        </div>
    </div>

    <!-- Mobile Sidebar Backdrop -->
    <div id="sidebarBackdrop" class="sidebar-backdrop" onclick="toggleSidebar()"></div>

    <!-- Sidebar Navigation -->
    <nav id="sidebar">
        <!-- University Crest Header -->
        <a href="{{ route('dashboard') }}" class="brand">
            <div class="brand-crest">
                <i class="fa-solid fa-graduation-cap"></i>
            </div>
            <div>
                <div class="brand-text-title">STUDENT</div>
                <div class="brand-text-sub">DOCUMENT SYSTEM</div>
            </div>
        </a>

        <div class="nav-scroller">
            @if (auth()->user()->isStudent())
                <div class="nav-heading">Student Portal</div>
                <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <i class="fa-solid fa-gauge-high"></i>
                    <span>My Document Portal</span>
                </a>
                <a href="{{ route('documents.index') }}" class="nav-link {{ request()->routeIs('documents.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-folder-closed"></i>
                    <span>My Document Vault</span>
                </a>
            @else
                <div class="nav-heading">Academic Portal</div>
                <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <i class="fa-solid fa-gauge-high"></i>
                    <span>Executive Dashboard</span>
                </a>

                <div class="nav-heading">Student Repository</div>
                <a href="{{ route('students.index') }}" class="nav-link {{ request()->routeIs('students.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-user-graduate"></i>
                    <span>Students Directory</span>
                </a>
                <a href="{{ route('documents.index') }}" class="nav-link {{ request()->routeIs('documents.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-folder-closed"></i>
                    <span>Document Vault</span>
                    @php
                        $pendingCount = \App\Models\Document::where('verification_status', 'pending')->count();
                    @endphp
                    @if ($pendingCount > 0)
                        <span class="badge bg-warning text-dark ms-auto fw-bold">{{ $pendingCount }}</span>
                    @endif
                </a>

                @if (auth()->user()->isAdmin())
                    <div class="nav-heading">Administration</div>
                    <a href="{{ route('academics.index') }}" class="nav-link {{ request()->routeIs('academics.*') ? 'active' : '' }}">
                        <i class="fa-solid fa-building-columns"></i>
                        <span>Departments & Courses</span>
                    </a>
                    <a href="{{ route('staff.index') }}" class="nav-link {{ request()->routeIs('staff.*') ? 'active' : '' }}">
                        <i class="fa-solid fa-users-gear"></i>
                        <span>User & Faculty Management</span>
                    </a>
                    <a href="{{ route('activity-logs.index') }}" class="nav-link {{ request()->routeIs('activity-logs.*') ? 'active' : '' }}">
                        <i class="fa-solid fa-clock-rotate-left"></i>
                        <span>Audit Trail Logs</span>
                    </a>
                @endif
            @endif

            <div class="nav-heading">Account</div>
            <a href="{{ route('profile.show') }}" class="nav-link {{ request()->routeIs('profile.*') ? 'active' : '' }}">
                <i class="fa-solid fa-circle-user"></i>
                <span>My Profile</span>
            </a>
            <form action="{{ route('logout') }}" method="POST" class="px-3 mt-4">
                @csrf
                <button type="submit" class="btn btn-outline-danger btn-sm w-100 text-start py-2">
                    <i class="fa-solid fa-right-from-bracket me-2"></i>Sign Out
                </button>
            </form>
        </div>

        <div class="p-3 border-top border-secondary border-opacity-25 bg-black bg-opacity-25 text-center">
            <small class="text-muted d-block" style="font-size: 0.7rem;">Student Document &copy; {{ date('Y') }}</small>
            <span class="badge bg-secondary-subtle text-secondary" style="font-size: 0.65rem;">Academic Vault</span>
        </div>
    </nav>

    <!-- Main Content Wrapper -->
    <div id="content-wrapper">
        <!-- Topbar -->
        <header id="topbar" class="d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center">
                <button class="btn btn-light border-0 me-3 d-lg-none" type="button" onclick="toggleSidebar()">
                    <i class="fa-solid fa-bars fs-5 text-dark"></i>
                </button>
                <div>
                    <h5 class="mb-0 fw-bold brand-font text-dark">@yield('page_title', 'Student Document Management System')</h5>
                    <small class="text-muted">Student Document Academic Registry &bull; Session {{ date('Y') }}-{{ date('y') + 1 }}</small>
                </div>
            </div>

            <!-- User Menu & Quick Action -->
            <div class="d-flex align-items-center gap-3">
                @if (!auth()->user()->isStudent())
                    <a href="{{ route('students.create') }}" class="btn btn-sm btn-luxury d-none d-md-inline-flex align-items-center px-3">
                        <i class="fa-solid fa-user-plus me-1"></i>New Student
                    </a>
                @endif

                <div class="dropdown">
                    <button class="btn btn-light bg-white border dropdown-toggle d-flex align-items-center py-1 px-2 rounded-3 shadow-sm" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&background=091a33&color=c5a059&size=64&bold=true" alt="avatar" class="rounded-circle me-2 border border-warning" style="width: 34px; height: 34px;">
                        <div class="text-start me-2 d-none d-sm-block">
                            <div class="small fw-bold text-dark lh-1">{{ auth()->user()->name }}</div>
                            <span class="badge {{ auth()->user()->isAdmin() ? 'bg-dark text-warning border border-warning-subtle' : 'bg-primary-subtle text-primary' }} text-uppercase mt-1" style="font-size: 0.65rem;">
                                {{ auth()->user()->role }}
                            </span>
                        </div>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow border-0 rounded-3 mt-2">
                        <li class="px-3 py-2 bg-light border-bottom">
                            <div class="small text-muted">Officer Credentials</div>
                            <strong class="text-dark small">{{ auth()->user()->email }}</strong>
                            <div class="small text-secondary">{{ auth()->user()->department ?? 'Administration' }}</div>
                        </li>
                        <li>
                            <a class="dropdown-item py-2" href="{{ route('profile.show') }}">
                                <i class="fa-regular fa-user me-2 text-warning"></i>Profile & Security
                            </a>
                        </li>
                        @if(auth()->user()->isAdmin())
                            <li>
                                <a class="dropdown-item py-2" href="{{ route('activity-logs.index') }}">
                                    <i class="fa-solid fa-clock-rotate-left me-2 text-warning"></i>System Audit Trail
                                </a>
                            </li>
                        @endif
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="dropdown-item text-danger py-2">
                                    <i class="fa-solid fa-right-from-bracket me-2"></i>Sign Out
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </header>

        <!-- Main Body Content -->
        <main class="flex-grow-1 p-3 p-md-4">
            <!-- Flash Notifications -->
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show d-flex align-items-center mb-4 border-0 shadow-sm rounded-3" role="alert">
                    <i class="fa-solid fa-circle-check fs-5 me-2 text-success"></i>
                    <div>{{ session('success') }}</div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center mb-4 border-0 shadow-sm rounded-3" role="alert">
                    <i class="fa-solid fa-triangle-exclamation fs-5 me-2 text-danger"></i>
                    <div>{{ session('error') }}</div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show mb-4 border-0 shadow-sm rounded-3" role="alert">
                    <div class="d-flex align-items-center mb-1">
                        <i class="fa-solid fa-circle-exclamation me-2 fs-5"></i>
                        <strong>Please resolve the following errors:</strong>
                    </div>
                    <ul class="mb-0 ps-4 small">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @yield('content')
        </main>

        <!-- Footer -->
        <footer class="py-3 px-4 bg-white border-top text-center text-muted small mt-auto">
            <div class="d-flex flex-column flex-sm-row justify-content-between align-items-center">
                <span>
                    <strong>Student Document</strong> &bull; Student Document Management System &copy; {{ date('Y') }}.
                </span>
                <span class="text-secondary mt-1 mt-sm-0">
                    <i class="fa-solid fa-award text-warning me-1"></i>Official Registry &bull; <i class="fa-solid fa-shield-halved text-primary me-1"></i>Secure Document Vault
                </span>
            </div>
        </footer>
    </div>

    <!-- Generic Confirmation Modal for Deletions -->
    <div class="modal fade" id="deleteConfirmModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg rounded-4">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold text-danger">
                        <i class="fa-solid fa-triangle-exclamation me-2"></i>Confirm Deletion
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body py-3">
                    <p class="mb-1" id="deleteConfirmMessage">Are you sure you want to delete this record?</p>
                    <p class="text-muted small mb-0">This action is irreversible and associated student documents will be permanently removed.</p>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light rounded-pill px-3" data-bs-dismiss="modal">Cancel</button>
                    <form id="deleteConfirmForm" method="POST" action="">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger rounded-pill px-4">
                            <i class="fa-solid fa-trash me-1"></i>Delete Permanently
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap 5 Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Chart.js CDN -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>

    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const backdrop = document.getElementById('sidebarBackdrop');
            sidebar.classList.toggle('show');
            backdrop.classList.toggle('show');
        }

        function confirmDelete(actionUrl, itemName = 'this item') {
            const modal = new bootstrap.Modal(document.getElementById('deleteConfirmModal'));
            document.getElementById('deleteConfirmForm').action = actionUrl;
            document.getElementById('deleteConfirmMessage').innerHTML = `Are you sure you want to permanently delete <strong>${itemName}</strong>?`;
            modal.show();
        }
    </script>
    @stack('scripts')
</body>
</html>
