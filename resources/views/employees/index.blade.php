@extends('layouts.app')

@section('title', 'Employee List')
@section('page-title', 'Employee List')
@section('page-subtitle', 'Manage your employees')

@section('content')

<div class="container mt-4">

    <!-- Search and Add Employee -->
    <div class="row mb-3">

        <!-- Search -->
        <div class="col-md-6">

            <form action="{{ route('employees.index') }}"
                  method="GET"
                  class="d-flex">

                <input type="text"
                       name="search"
                       class="form-control me-2"
                       placeholder="Search by name, email or department..."
                       value="{{ request('search') }}">

                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-search"></i>
                    Search
                </button>

                @if(request('search'))

                    <a href="{{ route('employees.index') }}"
                       class="btn btn-secondary ms-2">

                        <i class="bi bi-x-circle"></i>
                        Clear

                    </a>

                @endif

            </form>

        </div>

        <!-- Add Employee -->
        <div class="col-md-6 text-end">

            <a href="{{ route('employees.create') }}"
               class="btn btn-success">

                <i class="bi bi-plus-circle"></i>
                Add Employee

            </a>

        </div>

    </div>


    <!-- Employee Table -->
    <div class="card shadow-sm">

        <div class="card-body">

            <!-- Success Message -->
            @if(session('success'))

                <div class="alert alert-success alert-dismissible fade show"
                     role="alert">

                    <i class="bi bi-check-circle"></i>
                    {{ session('success') }}

                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="alert">
                    </button>

                </div>

            @endif


            @if($employees->count() > 0)

                <div class="table-responsive">

                    <table class="table table-hover table-striped">

                        <thead class="table-dark">

                            <tr>
                                <th>#</th>
                                <th>Avatar</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Department</th>
                                <th>Salary</th>
                                <th width="150">Actions</th>
                            </tr>

                        </thead>


                        <tbody>

                            @foreach($employees as $employee)

                                <tr>

                                    <!-- Serial Number -->
                                    <td>
                                        <span class="badge bg-secondary">
                                            {{ $employee->serial_number }}
                                        </span>
                                    </td>


                                    <!-- Avatar -->
                                    <td>

                                        @if($employee->avatar)

                                            <img src="{{ asset('storage/' . $employee->avatar) }}"
                                                 alt="Employee Avatar"
                                                 style="
                                                    width: 40px;
                                                    height: 40px;
                                                    object-fit: cover;
                                                    border-radius: 50%;
                                                 ">

                                        @else

                                            <div style="
                                                width: 40px;
                                                height: 40px;
                                                background: #ddd;
                                                border-radius: 50%;
                                                display: flex;
                                                align-items: center;
                                                justify-content: center;
                                            ">

                                                <i class="bi bi-person"></i>

                                            </div>

                                        @endif

                                    </td>


                                    <!-- Employee Information -->
                                    <td>{{ $employee->name }}</td>

                                    <td>{{ $employee->email }}</td>

                                    <td>{{ $employee->phone }}</td>


                                    <!-- Department -->
                                    <td>

                                        <span class="badge bg-info">
                                            {{ $employee->department }}
                                        </span>

                                    </td>


                                    <!-- Salary -->
                                    <td>
                                        ${{ number_format($employee->salary, 2) }}
                                    </td>


                                    <!-- Actions -->
                                    <td>

                                        <div class="btn-group"
                                             role="group">

                                            <!-- Edit -->
                                            <a href="{{ route('employees.edit', $employee) }}"
                                               class="btn btn-sm btn-warning">

                                                <i class="bi bi-pencil"></i>

                                            </a>


                                            <!-- Delete -->
                                            <form action="{{ route('employees.destroy', $employee) }}"
                                                  method="POST"
                                                  style="display: inline;"
                                                  onsubmit="return confirm('Are you sure you want to delete this employee?')">

                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        class="btn btn-sm btn-danger">

                                                    <i class="bi bi-trash"></i>

                                                </button>

                                            </form>

                                        </div>

                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>


                <!-- Pagination -->
                <div class="d-flex justify-content-between align-items-center mt-3">

                    <div>
                        Showing {{ $employees->firstItem() }}
                        to {{ $employees->lastItem() }}
                        of {{ $employees->total() }} employees
                    </div>

                    <div>
                        {{ $employees->links() }}
                    </div>

                </div>

            @else

                <!-- No Employees Found -->
                <div class="text-center py-5">

                    <i class="bi bi-people"
                       style="font-size: 48px; color: #ccc;">
                    </i>

                    <h5 class="mt-3">
                        No employees found
                    </h5>

                    <p class="text-muted">
                        Try adjusting your search or add a new employee.
                    </p>

                </div>

            @endif

        </div>

    </div>

</div>

@endsection
