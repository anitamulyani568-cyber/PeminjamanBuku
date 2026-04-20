<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --maroon-950: #2f0f14;
            --maroon-900: #4a171d;
            --maroon-800: #6b1f28;
            --maroon-700: #8a2431;
            --cream-50: #fffaf4;
            --cream-100: #f8efe4;
            --cream-200: #ead9c4;
            --cream-300: #d8c0a7;
        }

        body {
            position: relative;
            overflow-x: hidden;
            background:
                radial-gradient(circle at top left 12%, rgba(138, 36, 49, 0.12), transparent 32%),
                radial-gradient(circle at right 12%, rgba(216, 192, 167, 0.28), transparent 24%),
                linear-gradient(180deg, var(--cream-50), #fff 68%, #fbf4ec);
            color: #2d1b1f;
        }

        body::before,
        body::after {
            content: "";
            position: fixed;
            inset: auto;
            width: 18rem;
            height: 18rem;
            border-radius: 999px;
            filter: blur(10px);
            opacity: 0.2;
            pointer-events: none;
            z-index: -1;
        }

        body::before {
            top: -5rem;
            right: -4rem;
            background: radial-gradient(circle, var(--maroon-700), transparent 72%);
        }

        body::after {
            left: -6rem;
            bottom: 2rem;
            background: radial-gradient(circle, var(--cream-200), transparent 72%);
        }

        .page-hero {
            position: relative;
            overflow: hidden;
            background:
                linear-gradient(135deg, rgba(47, 15, 20, 0.96), rgba(138, 36, 49, 0.93)),
                radial-gradient(circle at top right, rgba(248, 239, 228, 0.18), transparent 34%);
            color: var(--cream-50);
            border-radius: 1.5rem;
            box-shadow: 0 1rem 3rem rgba(74, 23, 29, 0.22);
            border: 1px solid rgba(248, 239, 228, 0.12);
        }

        .page-hero::after {
            content: "";
            position: absolute;
            inset: 0;
            background:
                linear-gradient(135deg, transparent 35%, rgba(255, 250, 244, 0.08) 36%, transparent 60%);
            pointer-events: none;
        }

        .card {
            position: relative;
            border: 0;
            border-radius: 1rem;
            box-shadow: 0 0.85rem 2rem rgba(74, 23, 29, 0.08);
            background: linear-gradient(180deg, #fffdf8, #fff9f1);
            border: 1px solid rgba(138, 36, 49, 0.08);
            transition: transform 160ms ease, box-shadow 160ms ease, border-color 160ms ease;
        }

        .card:hover {
            transform: translateY(-2px);
            box-shadow: 0 1rem 2.4rem rgba(74, 23, 29, 0.12);
            border-color: rgba(138, 36, 49, 0.16);
        }

        .table thead th {
            background: var(--cream-100);
            color: var(--maroon-950);
        }

        .table > :not(caption) > * > * {
            padding: 0.9rem 1rem;
            border-color: rgba(138, 36, 49, 0.08);
        }

        .table tbody tr:hover {
            background: rgba(248, 239, 228, 0.55);
        }

        .navbar-maroon {
            background: linear-gradient(90deg, rgba(47, 15, 20, 0.96), rgba(106, 31, 40, 0.94));
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(248, 239, 228, 0.1);
        }

        .btn-primary {
            background-color: var(--maroon-800);
            border-color: var(--maroon-800);
        }

        .btn-primary:hover,
        .btn-primary:focus {
            background-color: var(--maroon-900);
            border-color: var(--maroon-900);
        }

        .btn-outline-primary {
            color: var(--maroon-800);
            border-color: var(--maroon-800);
        }

        .btn-outline-primary:hover,
        .btn-outline-primary:focus {
            background-color: var(--maroon-800);
            border-color: var(--maroon-800);
            color: #fff;
        }

        .btn-dark {
            background-color: var(--maroon-950);
            border-color: var(--maroon-950);
        }

        .btn-outline-light {
            border-color: rgba(255, 250, 244, 0.8);
            color: var(--cream-50);
        }

        .btn-outline-light:hover,
        .btn-outline-light:focus {
            background: var(--cream-50);
            color: var(--maroon-900);
        }

        .badge.text-bg-secondary {
            background-color: var(--maroon-700) !important;
        }

        .admin-layout {
            display: flex;
            gap: 1.5rem;
            align-items: stretch;
        }

        .admin-sidebar {
            width: 280px;
            background:
                radial-gradient(circle at top right, rgba(248, 239, 228, 0.1), transparent 28%),
                linear-gradient(180deg, var(--maroon-950), var(--maroon-800));
            color: var(--cream-50);
            border-radius: 1.25rem;
            padding: 1.25rem;
            flex-shrink: 0;
            box-shadow: 0 1rem 2rem rgba(47, 15, 20, 0.14);
        }

        .admin-sidebar a {
            color: rgba(255, 250, 244, 0.86);
        }

        .admin-sidebar a.active,
        .admin-sidebar a:hover {
            color: #fff;
            background: rgba(255, 250, 244, 0.12);
        }

        .admin-main {
            flex: 1;
            min-width: 0;
        }

        .auth-shell {
            min-height: calc(100vh - 7rem);
            display: flex;
            align-items: center;
        }

        .soft-badge {
            display: inline-flex;
            align-items: center;
            padding: 0.35rem 0.75rem;
            border-radius: 999px;
            font-size: 0.875rem;
            letter-spacing: 0.02em;
            border: 1px solid rgba(138, 36, 49, 0.1);
            box-shadow: 0 0.5rem 1rem rgba(74, 23, 29, 0.08);
        }

        .text-clamp-2,
        .text-clamp-3 {
            display: -webkit-box;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .text-clamp-2 {
            -webkit-line-clamp: 2;
        }

        .text-clamp-3 {
            -webkit-line-clamp: 3;
        }

        .min-w-0 {
            min-width: 0;
        }

        .form-control,
        .form-select {
            background-color: #fffdf9;
            border-color: rgba(138, 36, 49, 0.18);
            border-radius: 0.8rem;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: rgba(106, 31, 40, 0.6);
            box-shadow: 0 0 0 0.25rem rgba(138, 36, 49, 0.12);
        }

        .alert {
            border: 0;
            border-left: 4px solid var(--maroon-800);
            box-shadow: 0 0.7rem 1.6rem rgba(74, 23, 29, 0.06);
            background: #fffdf8;
        }

        @media (max-width: 991.98px) {
            .admin-layout {
                flex-direction: column;
            }

            .admin-sidebar {
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark navbar-maroon shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-semibold" href="{{ route('home') }}">{{ config('app.name', 'Peminjaman Buku') }}</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navContent">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navContent">
                <ul class="navbar-nav ms-auto gap-lg-2">
                    @auth
                        @if (auth()->user()->isAdmin())
                            <li class="nav-item"><a class="nav-link" href="{{ route('admin.dashboard') }}">Admin</a></li>
                        @else
                            <li class="nav-item"><a class="nav-link" href="{{ route('user.dashboard') }}">Dashboard</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{ route('user.books.index') }}">Buku</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{ route('user.borrowings.index') }}">Dipinjam</a></li>
                        @endif
                        <li class="nav-item">
                            <form method="POST" action="{{ route('logout') }}" class="d-inline">
                                @csrf
                                <button class="btn btn-outline-light btn-sm">Logout</button>
                            </form>
                        </li>
                    @else
                        <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Login</a></li>
                        <li class="nav-item"><a class="btn btn-primary btn-sm" href="{{ route('register') }}">Register</a></li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <main class="py-4">
        <div class="container">
            @include('partials.flash')
            @yield('content')
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
