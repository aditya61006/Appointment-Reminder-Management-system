<!DOCTYPE html>
<html lang="en" data-bs-theme="light">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard') | Appointment Manager</title>
    <script>
        const savedTheme = localStorage.getItem('theme');
        const preferredTheme = window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
        document.documentElement.setAttribute(
            'data-bs-theme',
            savedTheme === 'dark' || savedTheme === 'light' ? savedTheme : preferredTheme
        );
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        :root {
            color-scheme: light;
            --admin-ink: #1d2b3f;
            --admin-muted: #6b788b;
            --admin-border: #e3e9f1;
            --admin-canvas: #f3f6fb;
            --admin-surface: rgba(255, 255, 255, .94);
            --admin-surface-raised: #fff;
            --admin-field: #fff;
            --admin-field-border: #dce3eb;
            --admin-accent: #356b83;
            --admin-table-head: #f5f8fc;
            --admin-row-border: #e9eef4;
            --admin-row-hover: #f7f9fc;
            --admin-label: #344256;
            --admin-table-ink: #344256;
            --admin-table-muted: #59677a;
        }

        [data-bs-theme="dark"] {
            color-scheme: dark;
            --admin-ink: #edf4ff;
            --admin-muted: #a4b2c5;
            --admin-border: #293a51;
            --admin-canvas: #0c1524;
            --admin-surface: rgba(19, 32, 51, .94);
            --admin-surface-raised: #17263b;
            --admin-field: #101d30;
            --admin-field-border: #33465f;
            --admin-accent: #6fc1d8;
            --admin-table-head: #1a2a40;
            --admin-row-border: #26384f;
            --admin-row-hover: #1b2d44;
            --admin-label: #d0dced;
            --admin-table-ink: #d5e0ef;
            --admin-table-muted: #afbdd0;
        }

        body {
            min-width: 320px;
            background:
                radial-gradient(ellipse at 82% 0%, rgba(87, 151, 190, .12), transparent 34rem),
                var(--admin-canvas);
            color: var(--admin-ink);
            font-family: var(--font-sans);
            transition: background-color .25s ease, color .25s ease;
        }

        .admin-sidebar {
            background: linear-gradient(160deg, #1d304a 0%, #142238 55%, #111d30 100%);
            border-right: 1px solid rgba(255, 255, 255, .07);
            color: #fff;
            min-height: 100vh;
            padding: 1.75rem 1.1rem;
        }

        .admin-brand {
            align-items: center;
            color: #fff;
            display: flex;
            font-size: 1.02rem;
            font-weight: 650;
            gap: .75rem;
            margin: 0 0 2.25rem .4rem;
            text-decoration: none;
        }

        .admin-brand-mark {
            align-items: center;
            background: linear-gradient(145deg, #5ca3bd, #356b83);
            border-radius: .65rem;
            display: inline-flex;
            height: 2.25rem;
            justify-content: center;
            width: 2.25rem;
            box-shadow: 0 5px 16px rgba(53, 107, 131, .3);
        }

        .admin-nav-label {
            color: #93a2b7;
            font-size: .7rem;
            font-weight: 700;
            letter-spacing: .1em;
            margin: 0 0 .65rem .65rem;
            text-transform: uppercase;
        }

        .admin-nav .nav-link {
            border-radius: .6rem;
            color: #c7d0dc;
            font-size: .93rem;
            margin-bottom: .3rem;
            padding: .7rem .75rem;
            transition: background-color .15s ease, color .15s ease;
        }

        .admin-nav .nav-link:hover,
        .admin-nav .nav-link.active {
            background: #2a3c53;
            color: #fff;
        }

        .admin-nav .nav-link.active {
            box-shadow: inset 3px 0 #7db2c5, 0 5px 16px rgba(0, 0, 0, .12);
        }

        .admin-main {
            min-width: 0;
        }

        .admin-topbar {
            align-items: center;
            background: var(--admin-surface);
            border-bottom: 1px solid var(--admin-border);
            display: flex;
            justify-content: space-between;
            min-height: 4.5rem;
            padding: .75rem 2rem;
            backdrop-filter: blur(14px);
        }

        .admin-topbar-title {
            color: var(--admin-ink);
            font-size: .95rem;
            font-weight: 600;
            margin: 0;
        }

        .admin-topbar-subtitle {
            color: var(--admin-muted);
            font-size: .8rem;
            margin: .15rem 0 0;
        }

        .admin-content {
            margin: 0 auto;
            max-width: 1500px;
            padding: 2rem;
        }

        .page-heading {
            align-items: center;
            display: flex;
            flex-wrap: wrap;
            gap: 1rem;
            justify-content: space-between;
            margin-bottom: 1.5rem;
        }

        .page-heading h1 {
            color: var(--admin-ink);
            font-size: clamp(1.4rem, 2vw, 1.75rem);
            font-weight: 650;
            letter-spacing: -.025em;
            margin: 0;
        }

        .page-heading p {
            color: var(--admin-muted);
            margin: .35rem 0 0;
        }

        .admin-card {
            background: var(--admin-surface-raised);
            border: 1px solid var(--admin-border);
            border-radius: .85rem;
            box-shadow: 0 10px 30px rgba(29, 43, 63, .06);
            transition: background-color .25s ease, border-color .25s ease, box-shadow .25s ease;
        }

        [data-bs-theme="dark"] .admin-card {
            box-shadow: 0 12px 32px rgba(0, 0, 0, .2), 0 0 0 1px rgba(132, 174, 218, .025);
        }

        .admin-card .card-body {
            padding: 1.35rem;
        }

        .admin-card-title {
            color: var(--admin-ink);
            font-size: 1rem;
            font-weight: 650;
            margin: 0;
        }

        .text-muted,
        .form-text {
            color: var(--admin-muted) !important;
        }

        .form-label {
            color: var(--admin-label);
            font-size: .9rem;
            font-weight: 600;
            margin-bottom: .45rem;
        }

        .form-control,
        .form-select {
            background-color: var(--admin-field);
            border-color: var(--admin-field-border);
            border-radius: .55rem;
            color: var(--admin-ink);
            min-height: 2.7rem;
        }

        .form-control::placeholder {
            color: var(--admin-muted);
            opacity: .8;
        }

        textarea.form-control {
            min-height: auto;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #80a9ba;
            box-shadow: 0 0 0 .2rem rgba(53, 107, 131, .13);
        }

        .btn {
            border-radius: .55rem;
            font-weight: 550;
            padding: .55rem .9rem;
        }

        .btn-primary {
            background-color: var(--admin-accent);
            border-color: var(--admin-accent);
        }

        .btn-primary:hover,
        .btn-primary:focus {
            background-color: #2b596e;
            border-color: #2b596e;
        }

        .table {
            --bs-table-bg: transparent;
            --bs-table-color: var(--admin-table-ink);
            --bs-table-border-color: var(--admin-row-border);
            --bs-table-hover-bg: var(--admin-row-hover);
            color: var(--admin-table-ink);
            margin-bottom: 0;
            vertical-align: middle;
        }

        .table thead th {
            background: var(--admin-table-head);
            border-bottom: 1px solid var(--admin-border);
            color: var(--admin-table-muted);
            font-size: .76rem;
            font-weight: 700;
            letter-spacing: .035em;
            padding: .85rem 1rem;
            text-transform: uppercase;
            white-space: nowrap;
        }

        .table tbody td {
            border-color: var(--admin-row-border);
            padding: .85rem 1rem;
        }

        .table-hover tbody tr:hover > * {
            --bs-table-bg-state: var(--admin-row-hover);
        }

        .admin-empty {
            color: var(--admin-muted);
            padding: 2.5rem 1rem !important;
            text-align: center;
        }

        .detail-label {
            color: var(--admin-muted);
            font-size: .82rem;
            margin-bottom: .25rem;
        }

        .detail-value {
            color: var(--admin-ink);
            font-weight: 550;
            overflow-wrap: anywhere;
        }

        .theme-toggle {
            align-items: center;
            background: rgba(255, 255, 255, .06);
            border: 1px solid rgba(255, 255, 255, .16);
            border-radius: 999px;
            color: #edf4ff;
            display: inline-flex;
            gap: .55rem;
            justify-content: center;
            margin: 0 0 1.5rem .3rem;
            padding: .5rem .85rem;
            transition: background-color .2s ease, border-color .2s ease, transform .2s ease;
        }

        .theme-toggle:hover {
            background: rgba(255, 255, 255, .13);
            border-color: rgba(255, 255, 255, .3);
            color: #fff;
            transform: translateY(-1px);
        }

        .theme-toggle-icon {
            color: #f5d58b;
            font-size: 1rem;
            line-height: 1;
        }

        [data-bs-theme="dark"] .admin-topbar {
            background: var(--admin-surface);
        }

        @media (max-width: 991.98px) {
            .admin-sidebar {
                min-height: auto;
                padding: 1.1rem 1.25rem;
            }

            .admin-brand {
                margin: 0 0 1rem;
            }

            .admin-nav-list {
                flex-direction: row !important;
                flex-wrap: wrap;
                gap: .25rem;
            }

            .admin-nav .nav-link {
                margin: 0;
                padding: .55rem .7rem;
            }

            .admin-nav .nav-link.active {
                box-shadow: inset 0 -2px #7db2c5;
            }

            .admin-topbar {
                padding: .75rem 1.25rem;
            }

            .admin-content {
                padding: 1.5rem 1.25rem;
            }
        }

        @media (max-width: 575.98px) {
            .admin-content {
                padding: 1.25rem .85rem;
            }

            .admin-topbar {
                padding: .7rem .85rem;
            }

            .admin-card .card-body {
                padding: 1rem;
            }
        }
    </style>
</head>

<body>
    <div class="container-fluid">
        <div class="row">
            
            <aside class="col-lg-2 admin-sidebar">
                <a class="admin-brand" href="{{ route('admin.dashboard') }}">
                    @php
                        $layoutAdmin = auth('admin')->user();
                    @endphp
                    
                    <div class="d-flex align-items-center gap-2 ">
                    
                        @if($layoutAdmin && $layoutAdmin->avatar)
                            <img src="{{ asset('storage/' . $layoutAdmin->avatar) }}" alt="Admin Profile" class="rounded-circle" width="45"
                                height="45" style="object-fit: cover;">
                        @else
                            <img src="https://ui-avatars.com/api/?name={{ urlencode($layoutAdmin->name ?? 'Admin') }}" alt="Admin Profile"
                                class="rounded-circle" width="45" height="45">
                        @endif
                    
                        <div>
                            <strong>{{ $layoutAdmin->name ?? 'Admin' }}</strong>
                            <div class="text-muted small">Administrator</div>
                        </div>
                    
                    </div>
                    
                </a>

                <nav class="admin-nav" aria-label="Admin navigation">
                    <button id="themeToggle" class="btn btn-sm theme-toggle" type="button" aria-pressed="false">
                        <span class="theme-toggle-icon" aria-hidden="true"></span>
                        <span class="theme-toggle-label">Dark theme</span>
                    </button>
                    <p class="admin-nav-label">Workspace</p>
                    <ul class="nav flex-column admin-nav-list">
                        <li class="nav-item">
                            <a href="{{ route('admin.dashboard') }}"
                                class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"
                                @if(request()->routeIs('admin.dashboard')) aria-current="page" @endif>
                                Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.appointments.index') }}"
                                class="nav-link {{ request()->routeIs('admin.appointments.*') ? 'active' : '' }}"
                                @if(request()->routeIs('admin.appointments.*')) aria-current="page" @endif>
                                Appointments
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.reminders.index') }}"
                                class="nav-link {{ request()->routeIs('admin.reminders.*') ? 'active' : '' }}"
                                @if(request()->routeIs('admin.reminders.*')) aria-current="page" @endif>
                                Reminders
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.settings') }}"
                                class="nav-link {{ request()->routeIs('admin.settings', 'admin.settings.*') ? 'active' : '' }}"
                                @if(request()->routeIs('admin.settings', 'admin.settings.*')) aria-current="page" @endif>
                                Settings
                            </a>
                        </li>
                    </ul>
                </nav>
            </aside>

            <div class="col-lg-10 admin-main">
                <header class="admin-topbar">
                    <div>
                        <p class="admin-topbar-title">Appointment Management</p>
                        <p class="admin-topbar-subtitle">A clear view of your schedule and reminders</p>
                    </div>
                    <form action="{{ route('admin.logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-outline-secondary btn-sm">Log out</button>
                    </form>
                </header>

                <main class="admin-content">
                    @yield('content')
                </main>
            </div>
        </div>
    </div>


    <script>
        const themeToggle = document.getElementById('themeToggle');
        const html = document.documentElement;

        function updateThemeToggle(theme) {
            const isDark = theme === 'dark';

            themeToggle.setAttribute('aria-pressed', String(isDark));
            themeToggle.querySelector('.theme-toggle-icon').textContent = isDark ? '☀' : '☾';
            themeToggle.querySelector('.theme-toggle-label').textContent = isDark ? 'Light theme' : 'Dark theme';
        }

        updateThemeToggle(html.getAttribute('data-bs-theme'));

        themeToggle.addEventListener('click', function () {
            const newTheme = html.getAttribute('data-bs-theme') === 'dark' ? 'light' : 'dark';

            html.setAttribute('data-bs-theme', newTheme);
            localStorage.setItem('theme', newTheme);
            updateThemeToggle(newTheme);
        });
    </script>
</body>

</html>
