<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard') | Appointment Manager</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        :root {
            --admin-ink: #1d2b3f;
            --admin-muted: #6b788b;
            --admin-border: #e5eaf0;
            --admin-canvas: #f5f7fa;
            --admin-accent: #356b83;
        }

        body {
            min-width: 320px;
            background: var(--admin-canvas);
            color: var(--admin-ink);
            font-family: var(--font-sans);
        }

        .admin-sidebar {
            background: #19283c;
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
            background: #356b83;
            border-radius: .65rem;
            display: inline-flex;
            height: 2.25rem;
            justify-content: center;
            width: 2.25rem;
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
            box-shadow: inset 3px 0 #7db2c5;
        }

        .admin-main {
            min-width: 0;
        }

        .admin-topbar {
            align-items: center;
            background: #fff;
            border-bottom: 1px solid var(--admin-border);
            display: flex;
            justify-content: space-between;
            min-height: 4.5rem;
            padding: .75rem 2rem;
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
            background: #fff;
            border: 1px solid var(--admin-border);
            border-radius: .85rem;
            box-shadow: 0 3px 12px rgba(29, 43, 63, .035);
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
            color: #344256;
            font-size: .9rem;
            font-weight: 600;
            margin-bottom: .45rem;
        }

        .form-control,
        .form-select {
            border-color: #dce3eb;
            border-radius: .55rem;
            min-height: 2.7rem;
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
            color: #344256;
            margin-bottom: 0;
            vertical-align: middle;
        }

        .table thead th {
            background: #f7f9fb;
            border-bottom: 1px solid var(--admin-border);
            color: #59677a;
            font-size: .76rem;
            font-weight: 700;
            letter-spacing: .035em;
            padding: .85rem 1rem;
            text-transform: uppercase;
            white-space: nowrap;
        }

        .table tbody td {
            border-color: #edf0f4;
            padding: .85rem 1rem;
        }

        .table-hover tbody tr:hover > * {
            --bs-table-bg-state: #fafbfd;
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
                    <span class="admin-brand-mark" aria-hidden="true">A</span>
                    <span>Appointment Manager</span>
                </a>

                <nav class="admin-nav" aria-label="Admin navigation">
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
</body>

</html>
