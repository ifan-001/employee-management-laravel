<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Employee Management System</title>

    <!-- Bootstrap CSS -->

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->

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

            height: 100%;

            font-family: "Segoe UI", sans-serif;

            background: var(--bg);

        }

        .wrapper {

            display: flex;

            min-height: 100vh;

        }


        .sidebar {

            width: 270px;

            background: linear-gradient(180deg,
                    var(--dark),
                    var(--dark-2));

            min-height: 100vh;

            box-shadow: 5px 0 25px rgba(0, 0, 0, .18);

            overflow: hidden;

        }

        .logo {

            padding: 35px 20px;

            text-align: center;

            border-bottom: 1px solid rgba(255, 255, 255, .08);

            margin-bottom: 20px;

        }

        .logo a {

            text-decoration: none;

        }

        .logo-icon {

            width: 80px;

            height: 80px;

            margin: auto;

            background: linear-gradient(135deg,
                    var(--primary),
                    var(--primary-light));

            border-radius: 22px;

            display: flex;

            align-items: center;

            justify-content: center;

            color: white;

            font-size: 38px;

            margin-bottom: 18px;

            transition: .45s;

            box-shadow: 0 15px 35px rgba(37, 99, 235, .35);

        }

        .logo:hover .logo-icon {

            transform: rotate(10deg) scale(1.08);

        }

        .logo h4 {

            color: #ffffff;

            font-size: 24px;

            font-weight: 700;

            margin-bottom: 4px;

            line-height: 1.2;

        }

        .logo small {

            display: block;

            color: #94A3B8;

            font-size: 13px;

            line-height: 1.4;

            word-break: break-word;

            white-space: normal;

        }

        .sidebar a {

            display: flex;

            align-items: center;

            gap: 15px;

            margin: 10px 15px;

            padding: 15px 18px;

            text-decoration: none;

            color: var(--text);

            border-radius: 14px;

            transition: all .35s ease;

            font-weight: 500;

            position: relative;

        }

        .sidebar a i {

            font-size: 20px;

            transition: .35s;

        }

        .sidebar a span {

            transition: .35s;

        }

        .sidebar a:hover {

            background: rgba(37, 99, 235, .15);

            color: white;

            transform: translateX(8px);

        }

        .sidebar a:hover i {

            transform: scale(1.2) rotate(-8deg);

        }

        .sidebar a:hover span {

            letter-spacing: .5px;

        }

        .sidebar a.active {

            background: var(--primary);

            color: white;

            box-shadow: 0 10px 25px rgba(37, 99, 235, .30);

        }

        .sidebar a.active::before {

            content: "";

            position: absolute;

            left: 0;

            top: 10px;

            bottom: 10px;

            width: 5px;

            background: #7DD3FC;

            border-radius: 5px;

        }


        .content {

            flex: 1;

            padding: 30px;

        }


        header {

            background: white;

            border-radius: 15px;

            padding: 18px 25px;

            box-shadow: 0 10px 30px rgba(0, 0, 0, .05);

            margin-bottom: 30px;

        }

        .header-menu {

            display: flex;

            align-items: center;

            gap: 8px;

            color: #6B7280;

            cursor: pointer;

            transition: .30s;

            font-weight: 500;

        }

        .header-menu:hover {

            color: var(--primary);

            transform: translateY(-3px);

        }

        .header-menu i {

            font-size: 20px;

        }


        footer {

            background: white;

            padding: 18px;

            text-align: center;

            border-top: 1px solid #E5E7EB;

            color: #64748B;

            font-weight: 500;

        }

        .card {

            border: none;

            border-radius: 15px;

            transition: .35s;

        }

        .card:hover {

            transform: translateY(-5px);

            box-shadow: 0 20px 40px rgba(0, 0, 0, .08);

        }


        ::-webkit-scrollbar {

            width: 8px;

        }

        ::-webkit-scrollbar-thumb {

            background: var(--primary);

            border-radius: 20px;

        }
    </style>

</head>

<body>

    <div class="wrapper">


        <div class="sidebar">

            <div class="logo">

                <a href="{{ route('home') }}" class="logo-link">

                    <div class="logo-icon">
                        <i class="bi bi-building-fill"></i>
                    </div>

                    <div class="logo-text">

                        <h4>Employee</h4>

                        <small>Management System</small>

                    </div>

                </a>

            </div>

            <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">

                <i class="bi bi-speedometer2"></i>

                <span>Dashboard</span>

            </a>

            <a href="{{ route('employees.index') }}" class="{{ request()->routeIs('employees.*') ? 'active' : '' }}">

                <i class="bi bi-people-fill"></i>

                <span>Employee List</span>

            </a>

            <a href="{{ route('employees.create') }}"
                class="{{ request()->routeIs('employees.create') ? 'active' : '' }}">

                <i class="bi bi-person-plus-fill"></i>

                <span>Add Employee</span>

            </a>

        </div>


        <div class="content">

            <!-- Header -->

            <header>

                <div class="d-flex justify-content-between align-items-center">

                    <div>

                        <h3 class="fw-bold mb-1">

                            @yield('page-title', 'Dashboard')

                        </h3>

                        <small class="text-muted">

                            Employee Management System

                        </small>

                    </div>

                    <div class="d-flex align-items-center gap-4">

                        <div class="header-menu">

                            <i class="bi bi-search"></i>

                            <span>Search</span>

                        </div>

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

                        <div class="header-menu">

                            <i class="bi bi-person-circle"></i>

                            <span>Profile</span>

                        </div>

                    </div>

                </div>

            </header>

            @yield('content')

        </div>

    </div>

    <footer>

        © {{ date('Y') }} Employee Management System. All Rights Reserved.

    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>
