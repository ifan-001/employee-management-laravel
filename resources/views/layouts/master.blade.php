<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <style>
        :root {
            --primary: #2563EB;
            --primary-light: #3B82F6;
            --dark: #1E293B;
            --dark-2: #0F172A;
            --bg: #F8FAFC;
            --text: #CBD5E1;
            --white: #ffffff;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html,
        body {
            min-height: 100%;
            font-family: "Segoe UI", sans-serif;
            background: var(--bg);
        }

        body {
            overflow-x: hidden;
        }

        .wrapper {
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: 220px;
            min-height: 100vh;
            background: linear-gradient(180deg, var(--dark), var(--dark-2));
            box-shadow: 4px 0 20px rgba(0, 0, 0, .18);
            flex-shrink: 0;
        }

        .logo {
            padding: 22px 12px 20px;
            text-align: center;
            border-bottom: 1px solid rgba(255, 255, 255, .08);
            margin-bottom: 15px;
            overflow: hidden;
        }

        .logo-link {
            display: block;
            width: 100%;
            text-decoration: none;
        }

        .logo-icon {
            width: 52px;
            height: 52px;
            margin: 0 auto 10px;
            background: linear-gradient(135deg, #2563EB, #3B82F6);
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #ffffff;
            font-size: 25px;
            box-shadow: 0 6px 18px rgba(37, 99, 235, .25);
            transition: all .3s ease;
        }

        .logo-link:hover .logo-icon {
            transform: translateY(-2px) scale(1.05);
            box-shadow: 0 10px 22px rgba(37, 99, 235, .35);
        }

        .logo-title {
            color: #ffffff;
            font-size: 18px;
            font-weight: 700;
            line-height: 1.2;
            white-space: nowrap;
        }

        .logo-subtitle {
            color: #94A3B8;
            font-size: 10px;
            font-weight: 500;
            margin-top: 4px;
            line-height: 1.2;
            white-space: nowrap;
        }

        .sidebar a {
            position: relative;
            display: flex;
            align-items: center;
            gap: 11px;
            margin: 5px 10px;
            padding: 10px 13px;
            color: #CBD5E1;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            border-radius: 8px;
            transition: all .25s ease;
        }

        .sidebar a i {
            width: 20px;
            font-size: 17px;
            text-align: center;
            transition: all .25s ease;
        }

        .sidebar a span {
            transition: all .25s ease;
        }

        .sidebar a:hover {
            background: rgba(59, 130, 246, .12);
            color: #ffffff;
            transform: translateX(3px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, .12);
        }

        .sidebar a:hover i {
            transform: scale(1.08);
            color: #93C5FD;
        }

        .sidebar a:hover span {
            letter-spacing: .2px;
        }

        .sidebar a.active {
            background: var(--primary);
            color: #ffffff;
            box-shadow: 0 5px 15px rgba(37, 99, 235, .25);
        }

        .sidebar a.active::before {
            content: "";
            position: absolute;
            left: 0;
            top: 8px;
            bottom: 8px;
            width: 4px;
            background: #7DD3FC;
            border-radius: 0 4px 4px 0;
        }

        .sidebar a.active i {
            color: #ffffff;
        }

        .content {
            flex: 1;
            min-width: 0;
            padding: 25px;
        }

        header {
            background: #ffffff;
            border-radius: 10px;
            padding: 10px 16px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, .05);
            margin-bottom: 18px;
        }

        .page-heading h3 {
            font-size: 17px;
            color: #1E293B;
        }

        .page-heading small {
            font-size: 10px;
        }

        .header-features {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .header-menu {
            display: flex;
            align-items: center;
            gap: 5px;
            padding: 6px 8px;
            color: #64748B;
            cursor: pointer;
            font-size: 12px;
            font-weight: 500;
            border-radius: 7px;
            transition: all .25s ease;
        }

        .header-menu:hover {
            color: #2563EB;
            background: #EFF6FF;
            transform: translateY(-2px);
            box-shadow: 0 4px 10px rgba(37, 99, 235, .08);
        }

        .header-menu i {
            font-size: 15px;
            transition: all .25s ease;
        }

        .header-menu:hover i {
            transform: scale(1.12);
        }

        .profile-dropdown {
            position: relative;
        }

        .profile-button {
            border: none;
            background: transparent;
        }

        .profile-button::after {
            display: none;
        }

        .profile-chevron {
            font-size: 9px !important;
            margin-left: 2px;
            transition: transform .25s ease;
        }

        .profile-button[aria-expanded="true"] .profile-chevron {
            transform: rotate(180deg);
        }

        .profile-dropdown-menu {
            min-width: 230px;
            margin-top: 10px !important;
            padding: 8px;
            border: none;
            border-radius: 12px;
            box-shadow: 0 12px 30px rgba(15, 23, 42, .15);
            animation: dropdownFade .2s ease;
        }

        @keyframes dropdownFade {
            from {
                opacity: 0;
                transform: translateY(-5px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .profile-header {
            padding: 10px 12px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .profile-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, #2563EB, #3B82F6);
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            flex-shrink: 0;
        }

        .profile-name {
            font-size: 14px;
            font-weight: 600;
            color: #1E293B;
            margin-bottom: 2px;
        }

        .profile-email {
            font-size: 11px;
            color: #64748B;
            word-break: break-word;
        }

        .profile-dropdown-menu .dropdown-item {
            padding: 9px 11px;
            border-radius: 7px;
            font-size: 13px;
            font-weight: 500;
            color: #475569;
            transition: all .2s ease;
        }

        .profile-dropdown-menu .dropdown-item:hover {
            background: #EFF6FF;
            color: #2563EB;
        }

        .profile-dropdown-menu .dropdown-item i {
            width: 20px;
            text-align: center;
        }

        .profile-dropdown-menu .logout-item {
            color: #DC2626;
        }

        .profile-dropdown-menu .logout-item:hover {
            background: #FEF2F2;
            color: #DC2626;
        }

        .profile-dropdown-menu .dropdown-divider {
            margin: 6px 0;
        }

        .card {
            border: none;
            border-radius: 12px;
            transition: all .3s ease;
        }

        .card:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, .07);
        }

        footer {
            background: #ffffff;
            padding: 15px;
            text-align: center;
            border-top: 1px solid #E5E7EB;
            color: #64748B;
            font-size: 13px;
            font-weight: 500;
        }

        ::-webkit-scrollbar {
            width: 7px;
        }

        ::-webkit-scrollbar-thumb {
            background: var(--primary);
            border-radius: 20px;
        }

        @media (max-width: 900px) {
            .sidebar {
                width: 200px;
            }

            .content {
                padding: 20px;
            }

            .header-menu span {
                display: none;
            }

            .header-menu {
                padding: 9px;
            }
        }

        @media (max-width: 600px) {
            .sidebar {
                width: 70px;
            }

            .logo-title,
            .logo-subtitle,
            .sidebar a span {
                display: none;
            }

            .logo {
                padding: 20px 5px;
            }

            .logo-icon {
                width: 45px;
                height: 45px;
                font-size: 22px;
            }

            .sidebar a {
                justify-content: center;
                padding: 11px;
            }

            .sidebar a i {
                font-size: 18px;
            }

            .content {
                padding: 15px;
            }
        }
    </style>
</head>

<body>
    <div class="wrapper">
        <!-- SIDEBAR -->
        <div class="sidebar">
            <div class="logo">
                <a href="{{ route('employees.index') }}" class="logo-link">
                    <div class="logo-icon"><i class="bi bi-person-workspace"></i></div>
                    <div class="logo-title">Employee</div>
                    <div class="logo-subtitle">Management</div>
                    <div class="logo-subtitle">System</div>
                </a>
            </div>
            <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="bi bi-speedometer2"></i>
                <span>Dashboard</span>
            </a>
            <a href="{{ route('employees.index') }}"
                class="{{ request()->routeIs('employees.index') ? 'active' : '' }}">
                <i class="bi bi-people-fill"></i>
                <span>Employee List</span>
            </a>
            <a href="{{ route('employees.create') }}"
                class="{{ request()->routeIs('employees.create') ? 'active' : '' }}">
                <i class="bi bi-person-plus-fill"></i>
                <span>Add Employee</span>
            </a>
        </div>
        <!-- MAIN CONTENT -->
        <div class="content">
            <!-- HEADER -->
            <header>
                <div class="d-flex justify-content-between align-items-center">
                    <div class="page-heading">
                        <h3 class="fw-bold mb-1">@yield('page-title', 'Dashboard')</h3>
                        <small class="text-muted">@yield('page-subtitle', 'Dashboard Overview')</small>
                    </div>
                    <div class="header-features">
                        <a href="{{ route('employees.index') }}" class="header-menu text-decoration-none">
                            <i class="bi bi-search"></i>
                            <span>Search</span>
                        </a>
                        <div class="header-menu">
                            <i class="bi bi-bell"></i>
                            <span>Notifications</span>
                        </div>
                        <div class="header-menu">
                            <i class="bi bi-chat-dots"></i>
                            <span>Messages</span>
                        </div>
                        <div class="header-menu">
                            <i class="bi bi-gear"></i>
                            <span>Settings</span>
                        </div>
                        <!-- PROFILE DROPDOWN -->
                        <div class="dropdown profile-dropdown">
                            <button class="header-menu profile-button" type="button" data-bs-toggle="dropdown"
                                aria-expanded="false">
                                <i class="bi bi-person-circle"></i>
                                @auth
                                    <span>{{ Auth::user()->name }}</span>
                                @else
                                    <span>Profile</span>
                                @endauth
                                <i class="bi bi-chevron-down profile-chevron"></i>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end profile-dropdown-menu">
                                @auth
                                    <li>
                                        <div class="profile-header">
                                            <div class="profile-avatar"><i class="bi bi-person-fill"></i></div>
                                            <div>
                                                <div class="profile-name">{{ Auth::user()->name }}</div>
                                                <div class="profile-email">{{ Auth::user()->email }}</div>
                                            </div>
                                        </div>
                                    </li>
                                    <li>
                                        <hr class="dropdown-divider">
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="{{ route('dashboard') }}">
                                            <i class="bi bi-speedometer2 me-2"></i>Dashboard
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="{{ route('employees.index') }}">
                                            <i class="bi bi-people-fill me-2"></i>Employee List
                                        </a>
                                    </li>
                                    <li>
                                        <hr class="dropdown-divider">
                                    </li>
                                    <li>
                                        <form method="POST" action="{{ route('logout') }}">
                                            @csrf
                                            <button type="submit" class="dropdown-item logout-item">
                                                <i class="bi bi-box-arrow-right me-2"></i>Logout
                                            </button>
                                        </form>
                                    </li>
                                @else
                                    <li>
                                        <a class="dropdown-item" href="{{ route('login') }}">
                                            <i class="bi bi-box-arrow-in-right me-2"></i>Login
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="{{ route('register') }}">
                                            <i class="bi bi-person-plus me-2"></i>Register
                                        </a>
                                    </li>
                                @endauth
                            </ul>
                        </div>
                    </div>
                </div>
            </header>
            <!-- PAGE CONTENT -->
            @yield('content')
        </div>
    </div>
    <!-- FOOTER -->
    <footer>
        © {{ date('Y') }} Employee Management System. All Rights Reserved.
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
