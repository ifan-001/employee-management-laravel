<div class="sidebar">

    <!-- Application Logo -->
    <div class="logo">
        <a href="{{ route('home') }}" class="logo-link">

            <div class="logo-icon">
                <i class="bi bi-person-workspace"></i>
            </div>

            <div class="logo-text">
                <div class="logo-title">Employee</div>
                <div class="logo-subtitle">Management</div>
            </div>

        </a>
    </div>

    <!-- Dashboard -->
    <a href="{{ route('dashboard') }}"
       class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">

        <i class="bi bi-speedometer2"></i>
        <span>Dashboard</span>

    </a>

    <!-- Employee List -->
    <a href="{{ route('employees.index') }}"
       class="{{ request()->routeIs('employees.index') ? 'active' : '' }}">

        <i class="bi bi-people-fill"></i>
        <span>Employee List</span>

    </a>

    <!-- Add Employee -->
    <a href="{{ route('employees.create') }}"
       class="{{ request()->routeIs('employees.create') ? 'active' : '' }}">

        <i class="bi bi-person-plus-fill"></i>
        <span>Add Employee</span>

    </a>

</div>
