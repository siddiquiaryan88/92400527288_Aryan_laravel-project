<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sign In') - Student Document</title>

    <!-- Google Fonts: Cinzel & Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600;700;800;900&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        :root {
            --mu-navy-dark: #040d1a;
            --mu-navy: #091a33;
            --mu-navy-surface: #0f274a;
            --mu-gold: #c5a059;
            --mu-gold-light: #dfb86c;
            --mu-gold-gradient: linear-gradient(135deg, #f7e199 0%, #c5a059 50%, #997726 100%);
        }

        body {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
            background: radial-gradient(circle at 50% 20%, #102647 0%, #061122 55%, #020710 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #e2e8f0;
            padding: 2rem 1rem;
            position: relative;
            overflow-x: hidden;
        }

        body::before {
            content: '';
            position: absolute;
            width: 500px;
            height: 500px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(197, 160, 89, 0.08) 0%, transparent 70%);
            top: -100px;
            right: -100px;
            pointer-events: none;
        }

        body::after {
            content: '';
            position: absolute;
            width: 450px;
            height: 450px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(13, 110, 253, 0.08) 0%, transparent 70%);
            bottom: -80px;
            left: -80px;
            pointer-events: none;
        }

        .brand-font {
            font-family: 'Cinzel', Georgia, serif;
            letter-spacing: 0.05em;
        }

        .login-card-luxury {
            border: 1px solid rgba(197, 160, 89, 0.28);
            border-top: 4px solid var(--mu-gold);
            border-radius: 1.25rem;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.45);
            background: rgba(9, 26, 51, 0.85);
            backdrop-filter: blur(16px);
            overflow: hidden;
            position: relative;
            z-index: 10;
        }

        .brand-crest-large {
            width: 72px;
            height: 72px;
            border-radius: 18px;
            background: var(--mu-gold-gradient);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #040d1a;
            font-size: 2.1rem;
            box-shadow: 0 8px 25px rgba(197, 160, 89, 0.4);
            border: 2px solid #f7e199;
        }

        .btn-luxury {
            background: var(--mu-gold-gradient);
            color: #040d1a !important;
            font-weight: 700;
            border: none;
            box-shadow: 0 4px 18px rgba(197, 160, 89, 0.35);
            transition: all 0.2s ease;
        }

        .btn-luxury:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(197, 160, 89, 0.5);
            color: #000000 !important;
        }

        .form-control, .form-select {
            background-color: rgba(255, 255, 255, 0.07);
            border: 1px solid rgba(255, 255, 255, 0.15);
            color: #ffffff;
            border-radius: 0.5rem;
        }

        .form-control:focus, .form-select:focus {
            background-color: rgba(255, 255, 255, 0.12);
            border-color: var(--mu-gold);
            box-shadow: 0 0 0 0.25rem rgba(197, 160, 89, 0.25);
            color: #ffffff;
        }

        .form-control::placeholder {
            color: rgba(255, 255, 255, 0.4);
        }

        .input-group-text {
            background-color: rgba(255, 255, 255, 0.05);
            border-color: rgba(255, 255, 255, 0.15);
            color: var(--mu-gold-light);
        }

        .badge-naac-pill {
            background: linear-gradient(135deg, #d4af37, #aa8623);
            color: #040d1a;
            font-weight: 800;
            padding: 0.25rem 0.65rem;
            border-radius: 50rem;
            font-size: 0.68rem;
            letter-spacing: 0.06em;
            display: inline-flex;
            align-items: center;
        }
    </style>
    @stack('styles')
</head>
<body>
    @yield('content')

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
