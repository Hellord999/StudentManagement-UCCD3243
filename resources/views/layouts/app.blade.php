<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Event Tracker') – Co-curricular Management</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link
        href="https://fonts.googleapis.com/css2?family=DM+Serif+Display:ital@0;1&family=DM+Sans:wght@300;400;500;600&display=swap"
        rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --primary: #1a3c5e;
            --accent: #e8a838;
            --accent-lt: #fdf3de;
            --surface: #f7f8fc;
            --card-bg: #ffffff;
            --text: #1c2437;
            --muted: #6b7a99;
            --border: #e2e8f4;
            --danger: #d94040;
            --success: #1e8c5a;
            --radius: 12px;
            --shadow: 0 2px 16px rgba(26, 60, 94, 0.09);
        }

        [data-theme="reading"] {
            --surface: #f5f0e8;
            --card-bg: #fdf8f0;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--surface);
            color: var(--text);
            min-height: 100vh;
        }

        .navbar-custom {
            background: var(--primary);
            padding: 0.75rem 1.5rem;
            box-shadow: 0 2px 12px rgba(0, 0, 0, 0.18);
        }

        .navbar-brand-text {
            font-family: 'DM Serif Display', serif;
            color: #fff !important;
            font-size: 1.25rem;
            letter-spacing: 0.01em;
        }

        .navbar-brand-text span {
            color: var(--accent);
        }

        .nav-link-custom {
            color: rgba(255, 255, 255, 0.75) !important;
            font-size: 0.875rem;
            font-weight: 500;
            transition: color 0.2s;
        }

        .nav-link-custom:hover {
            color: #fff !important;
        }

        .nav-user-badge {
            background: rgba(255, 255, 255, 0.12);
            border-radius: 20px;
            padding: 4px 14px;
            color: rgba(255, 255, 255, 0.9);
            font-size: 0.82rem;
        }

        .page-header {
            background: linear-gradient(135deg, var(--primary) 0%, #254d7a 100%);
            padding: 2.5rem 0 2rem;
            margin-bottom: 2rem;
            position: relative;
            overflow: hidden;
        }

        .page-header::after {
            content: '';
            position: absolute;
            right: -60px;
            top: -40px;
            width: 320px;
            height: 320px;
            border-radius: 50%;
            background: rgba(232, 168, 56, 0.08);
            pointer-events: none;
        }

        .page-header h1 {
            font-family: 'DM Serif Display', serif;
            color: #fff;
            margin: 0;
            font-size: 2rem;
        }

        .page-header .subtitle {
            color: rgba(255, 255, 255, 0.65);
            font-size: 0.9rem;
            margin-top: 4px;
        }

        .card-custom {
            background: var(--card-bg);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            box-shadow: var(--shadow);
        }

        .btn-primary-custom {
            background: var(--primary);
            color: #fff;
            border: none;
            border-radius: 8px;
            padding: 0.5rem 1.25rem;
            font-weight: 500;
            font-size: 0.875rem;
            transition: background 0.2s, transform 0.1s;
        }

        .btn-primary-custom:hover {
            background: #14304f;
            color: #fff;
            transform: translateY(-1px);
        }

        .btn-accent {
            background: var(--accent);
            color: #2a1a00;
            border: none;
            border-radius: 8px;
            padding: 0.5rem 1.25rem;
            font-weight: 600;
            font-size: 0.875rem;
            transition: background 0.2s, transform 0.1s;
        }

        .btn-accent:hover {
            background: #d4942a;
            color: #1a1000;
            transform: translateY(-1px);
        }

        .btn-outline-custom {
            background: transparent;
            color: var(--primary);
            border: 1.5px solid var(--primary);
            border-radius: 8px;
            padding: 0.45rem 1.1rem;
            font-weight: 500;
            font-size: 0.875rem;
            transition: all 0.2s;
        }

        .btn-outline-custom:hover {
            background: var(--primary);
            color: #fff;
        }

        .badge-type {
            background: #e8f0fb;
            color: #1a3c5e;
            border-radius: 6px;
            font-size: 0.75rem;
            font-weight: 600;
            padding: 3px 9px;
        }

        .badge-role {
            background: var(--accent-lt);
            color: #7a4a00;
            border-radius: 6px;
            font-size: 0.75rem;
            font-weight: 600;
            padding: 3px 9px;
        }

        .alert-flash {
            border-radius: 10px;
            border: none;
            font-size: 0.88rem;
            padding: 0.75rem 1.1rem;
        }

        .alert-success-custom {
            background: #e6f7ee;
            color: var(--success);
        }

        .alert-danger-custom {
            background: #fdeaea;
            color: var(--danger);
        }

        .form-control,
        .form-select {
            border-radius: 8px;
            border: 1.5px solid var(--border);
            font-size: 0.88rem;
            padding: 0.55rem 0.85rem;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(26, 60, 94, 0.1);
        }

        .form-label {
            font-weight: 600;
            font-size: 0.83rem;
            color: var(--muted);
            text-transform: uppercase;
            letter-spacing: 0.04em;
            margin-bottom: 5px;
        }

        .form-text {
            font-size: 0.78rem;
            color: var(--muted);
        }

        .upload-zone {
            border: 2px dashed var(--border);
            border-radius: 10px;
            padding: 1.5rem;
            text-align: center;
            background: var(--surface);
            transition: border-color 0.2s, background 0.2s;
            cursor: pointer;
        }

        .upload-zone:hover,
        .upload-zone.drag-over {
            border-color: var(--accent);
            background: var(--accent-lt);
        }

        .upload-zone i {
            font-size: 2rem;
            color: var(--muted);
        }

        .upload-zone p {
            margin: 0.4rem 0 0;
            font-size: 0.82rem;
            color: var(--muted);
        }

        .upload-zone input[type=file] {
            display: none;
        }

        .sort-link {
            color: inherit;
            text-decoration: none;
            white-space: nowrap;
        }

        .sort-link:hover {
            color: var(--accent);
        }

        .sort-link .bi {
            font-size: 0.75rem;
            vertical-align: middle;
        }

        .event-row {
            cursor: pointer;
            transition: background 0.15s;
        }

        .event-row:hover td {
            background: #f0f5ff;
        }

        footer {
            text-align: center;
            padding: 1.5rem;
            font-size: 0.78rem;
            color: var(--muted);
            border-top: 1px solid var(--border);
            margin-top: 3rem;
        }
    </style>

    @stack('styles')
    <script>
        (function () {
            var theme = localStorage.getItem('theme') ||
                (document.cookie.split('; ').find(function (r) { return r.startsWith('theme='); }) || '=').split('=')[1] ||
                'light';
            if (theme === 'reading') {
                document.documentElement.setAttribute('data-theme', 'reading');
            }
        })();
    </script>
</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-custom">
        <div class="container">
            @if(request()->routeIs('dashboard'))
                <a class="navbar-brand navbar-brand-text" href="{{ route('dashboard') }}">
                    <i class="bi bi-mortarboard-fill me-2" style="color:var(--accent)"></i>
                    Student Co-curricular <span>Management System</span>
                </a>
            @elseif(request()->routeIs('achievements.*'))
                <a class="navbar-brand navbar-brand-text" href="{{ route('achievements.index') }}">
                    <i class="bi bi-trophy-fill me-2" style="color:var(--accent)"></i>
                    Achievement <span>Tracker Module</span>
                </a>
            @elseif(request()->routeIs('merits.*'))
                <a class="navbar-brand navbar-brand-text" href="{{ route('merits.index') }}">
                    <i class="bi bi-award-fill me-2" style="color:var(--accent)"></i>
                    Merit <span>Tracker Module</span>
                </a>
            @elseif(request()->routeIs('events.*'))
                <a class="navbar-brand navbar-brand-text" href="{{ route('events.index') }}">
                    <i class="bi bi-calendar-event-fill me-2" style="color:var(--accent)"></i>
                    Event <span>Tracker Module</span>
                </a>
            @elseif(request()->routeIs('clubs.*'))
                <a class="navbar-brand navbar-brand-text" href="{{ route('clubs.index') }}">
                    <i class="bi bi-people-fill me-2" style="color:var(--accent)"></i>
                    Club <span>Tracker Module</span>
                </a>
            @else
            @endif

            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
                <i class="bi bi-list" style="color:#fff;font-size:1.4rem"></i>
            </button>

            <div class="collapse navbar-collapse" id="navMenu">
                <ul class="navbar-nav me-auto ms-4 gap-1">
                    <li class="nav-item">
                        <a class="nav-link nav-link-custom" href="{{ route('dashboard') }}">
                            <i class="bi bi-speedometer2 me-1"></i> Dashboard
                        </a>
                    </li>

                    @if(request()->routeIs('events.*'))
                        <li class="nav-item">
                            <a class="nav-link nav-link-custom" href="{{ route('events.index') }}">
                                <i class="bi bi-grid me-1"></i> My Events
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link nav-link-custom" href="{{ route('events.create') }}">
                                <i class="bi bi-plus-circle me-1"></i> Add Event
                            </a>
                        </li>
                    @elseif(request()->routeIs('achievements.*'))
                        <li class="nav-item">
                            <a class="nav-link nav-link-custom" href="{{ route('achievements.index') }}">
                                <i class="bi bi-grid me-1"></i> My Achievements
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link nav-link-custom" href="{{ route('achievements.create') }}">
                                <i class="bi bi-plus-circle me-1"></i> Add Achievement
                            </a>
                        </li>
                    @elseif(request()->routeIs('merits.*'))
                        <li class="nav-item">
                            <a class="nav-link nav-link-custom" href="{{ route('merits.index') }}">
                                <i class="bi bi-grid me-1"></i> My Merits
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link nav-link-custom" href="{{ route('merits.create') }}">
                                <i class="bi bi-plus-circle me-1"></i> Add Merit Record
                            </a>
                        </li>
                    @elseif(request()->routeIs('clubs.*'))
                    <li class="nav-item">
                        <a class="nav-link nav-link-custom" href="{{ route('clubs.index') }}">
                            <i class="bi bi-grid me-1"></i> My Clubs & Societies
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-link-custom" href="{{ route('clubs.create') }}">
                            <i class="bi bi-plus-circle me-1"></i> Add Club or Society
                        </a>
                    </li>
                    @endif
                </ul>

                <div class="d-flex align-items-center gap-3">
                    @auth
                        <button id="themeToggle" type="button"
                            style="display:inline-flex;align-items:center;gap:6px;padding:4px 14px;border-radius:20px;border:1px solid rgba(255,255,255,0.35);background:rgba(255,255,255,0.1);color:#fff;font-size:0.8rem;font-weight:500;cursor:pointer;transition:background 0.2s;"
                            onmouseover="this.style.background='rgba(255,255,255,0.2)'"
                            onmouseout="this.style.background='rgba(255,255,255,0.1)'">
                            <i id="themeIcon" class="bi bi-sun-fill"></i>
                            <span id="themeLabel">Light</span>
                        </button>
                        <span class="nav-user-badge">
                            <i class="bi bi-person-circle me-1"></i>
                            {{ Auth::user()->name }}
                        </span>
                        <form method="POST" action="{{ route('logout') }}" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-light btn-sm" style="font-size:0.8rem;">
                                <i class="bi bi-box-arrow-right me-1"></i>Logout
                            </button>
                        </form>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    @if(session('success'))
        <div class="container mt-3">
            <div class="alert alert-flash alert-success-custom d-flex align-items-center gap-2">
                <i class="bi bi-check-circle-fill"></i>
                {{ session('success') }}
            </div>
        </div>
    @endif

    @if(session('error'))
        <div class="container mt-3">
            <div class="alert alert-flash alert-danger-custom d-flex align-items-center gap-2">
                <i class="bi bi-exclamation-circle-fill"></i>
                {{ session('error') }}
            </div>
        </div>
    @endif

    @yield('content')

    <footer>
        &copy; {{ date('Y') }} Student Co-curricular Management System &nbsp;·&nbsp; UCCD3243
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        (function () {
            var COOKIE_DAYS = 365;
            var html = document.documentElement;
            var btn = document.getElementById('themeToggle');
            var icon = document.getElementById('themeIcon');
            var label = document.getElementById('themeLabel');

            function savePref(theme) {
                localStorage.setItem('theme', theme);
                var d = new Date();
                d.setTime(d.getTime() + COOKIE_DAYS * 86400000);
                document.cookie = 'theme=' + theme + ';expires=' + d.toUTCString() + ';path=/;SameSite=Lax';
            }

            function applyTheme(theme) {
                if (theme === 'reading') {
                    html.setAttribute('data-theme', 'reading');
                    if (icon) { icon.className = 'bi bi-book-fill'; }
                    if (label) { label.textContent = 'Reading'; }
                } else {
                    html.removeAttribute('data-theme');
                    if (icon) { icon.className = 'bi bi-sun-fill'; }
                    if (label) { label.textContent = 'Light'; }
                }
                savePref(theme);
            }

            var stored = localStorage.getItem('theme') ||
                (document.cookie.split('; ').find(function (r) { return r.startsWith('theme='); }) || '=').split('=')[1] ||
                'light';
            applyTheme(stored);

            if (btn) {
                btn.addEventListener('click', function () {
                    var current = html.getAttribute('data-theme') || 'light';
                    applyTheme(current === 'reading' ? 'light' : 'reading');
                });
            }
        })();
    </script>
    @stack('scripts')
</body>

</html>