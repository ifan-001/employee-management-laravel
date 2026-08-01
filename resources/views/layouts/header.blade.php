<header>
    <div class="d-flex justify-content-between align-items-center">

        <!-- Page Title -->
        <div class="page-heading">
            <h3 class="fw-bold mb-1">
                @yield('page-title', 'Dashboard')
            </h3>

            <small class="text-muted">
                @yield('page-subtitle', 'Dashboard Overview')
            </small>
        </div>

        <!-- Header Features -->
        <div class="header-features">

            <!-- Search -->
            <a href="{{ route('employees.index') }}"
               class="header-menu text-decoration-none">
                <i class="bi bi-search"></i>
                <span>Search</span>
            </a>

            <!-- Notifications -->
            <div class="header-menu">
                <i class="bi bi-bell"></i>
                <span>Notifications</span>
            </div>

            <!-- Profile Dropdown -->
            <div class="dropdown profile-dropdown">

                <button
                    class="header-menu profile-button"
                    type="button"
                    data-bs-toggle="dropdown"
                    aria-expanded="false"
                >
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

                        <!-- User Information -->
                        <li>
                            <div class="profile-header">
                                <div class="profile-avatar">
                                    <i class="bi bi-person-fill"></i>
                                </div>

                                <div>
                                    <div class="profile-name">
                                        {{ Auth::user()->name }}
                                    </div>

                                    <div class="profile-email">
                                        {{ Auth::user()->email }}
                                    </div>
                                </div>
                            </div>
                        </li>

                        <li>
                            <hr class="dropdown-divider">
                        </li>

                        <!-- Dashboard -->
                        <li>
                            <a class="dropdown-item"
                               href="{{ route('dashboard') }}">
                                <i class="bi bi-speedometer2 me-2"></i>
                                Dashboard
                            </a>
                        </li>

                        <!-- Employee List -->
                        <li>
                            <a class="dropdown-item"
                               href="{{ route('employees.index') }}">
                                <i class="bi bi-people-fill me-2"></i>
                                Employee List
                            </a>
                        </li>

                        <li>
                            <hr class="dropdown-divider">
                        </li>

                        <!-- Logout -->
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf

                                <button type="submit"
                                        class="dropdown-item logout-item">
                                    <i class="bi bi-box-arrow-right me-2"></i>
                                    Logout
                                </button>
                            </form>
                        </li>

                    @else

                        <!-- Login -->
                        <li>
                            <a class="dropdown-item"
                               href="{{ route('login') }}">
                                <i class="bi bi-box-arrow-in-right me-2"></i>
                                Login
                            </a>
                        </li>

                        <!-- Register -->
                        <li>
                            <a class="dropdown-item"
                               href="{{ route('register') }}">
                                <i class="bi bi-person-plus me-2"></i>
                                Register
                            </a>
                        </li>

                    @endauth

                </ul>
            </div>

        </div>
    </div>
</header>
