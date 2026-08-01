@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')
@section('page-subtitle', 'Welcome to Employee Management System')

@section('content')

<div class="row">

    <!-- Total Employees -->
    <div class="col-md-3 mb-4">

        <div class="card bg-primary text-white">

            <div class="card-body">

                <h5 class="card-title">
                    Total Employees
                </h5>

                <h2>
                    {{ $totalEmployees }}
                </h2>

            </div>

        </div>

    </div>


    <!-- Total Departments -->
    <div class="col-md-3 mb-4">

        <div class="card bg-success text-white">

            <div class="card-body">

                <h5 class="card-title">
                    Departments
                </h5>

                <h2>
                    {{ $totalDepartments }}
                </h2>

            </div>

        </div>

    </div>


    <!-- Total Salary -->
    <div class="col-md-3 mb-4">

        <div class="card bg-warning text-white">

            <div class="card-body">

                <h5 class="card-title">
                    Total Salary
                </h5>

                <h2>
                    ${{ number_format($totalSalary, 0) }}
                </h2>

            </div>

        </div>

    </div>


    <!-- Recent Employees -->
    <div class="col-md-3 mb-4">

        <div class="card bg-info text-white">

            <div class="card-body">

                <h5 class="card-title">
                    Recent Joined
                </h5>

                <h2>
                    {{ $recentEmployees->count() }}
                </h2>

            </div>

        </div>

    </div>

</div>


<!-- Quick Actions -->
<div class="row">

    <div class="col-md-12">

        <div class="card">

            <div class="card-header">
                <h5>Quick Actions</h5>
            </div>

            <div class="card-body">

                <a href="{{ route('employees.create') }}"
                   class="btn btn-primary">

                    <i class="bi bi-person-plus"></i>
                    Add New Employee

                </a>


                <a href="{{ route('employees.index') }}"
                   class="btn btn-success">

                    <i class="bi bi-people-fill"></i>
                    View All Employees

                </a>

            </div>

        </div>

    </div>

</div>


<!-- Recent Employees -->
<div class="row mt-4">

    <div class="col-md-12">

        <div class="card">

            <div class="card-header">
                <h5>Recent Employees</h5>
            </div>

            <div class="card-body">

                @if($recentEmployees->count() > 0)

                    <div class="table-responsive">

                        <table class="table table-striped">

                            <thead>

                                <tr>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Department</th>
                                    <th>Salary</th>
                                </tr>

                            </thead>

                            <tbody>

                                @foreach($recentEmployees as $employee)

                                    <tr>

                                        <td>
                                            {{ $employee->name }}
                                        </td>

                                        <td>
                                            {{ $employee->email }}
                                        </td>

                                        <td>
                                            {{ $employee->department }}
                                        </td>

                                        <td>
                                            ${{ number_format($employee->salary, 2) }}
                                        </td>

                                    </tr>

                                @endforeach

                            </tbody>

                        </table>

                    </div>

                @else

                    <p class="text-muted mb-0">
                        No employees found.
                    </p>

                @endif

            </div>

        </div>

    </div>

</div>

@endsection
