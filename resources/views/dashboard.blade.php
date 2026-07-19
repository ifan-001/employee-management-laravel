@extends('layouts.master')

@section('content')

<h2 class="mb-4 fw-bold">

    Dashboard

</h2>

<div class="row">

    <div class="col-md-4">

        <div class="card shadow">

            <div class="card-body text-center">

                <i class="bi bi-people-fill display-3 text-primary"></i>

                <h5 class="mt-3">

                    Total Employees

                </h5>

                <h1>

                    {{ \App\Models\Employee::count() }}

                </h1>

            </div>

        </div>

    </div>

    <div class="col-md-4">

        <div class="card shadow">

            <div class="card-body text-center">

                <i class="bi bi-person-plus-fill display-3 text-success"></i>

                <h5 class="mt-3">

                    Add Employee

                </h5>

                <a href="{{ route('employees.create') }}"
                   class="btn btn-success mt-2">

                    Add Now

                </a>

            </div>

        </div>

    </div>

    <div class="col-md-4">

        <div class="card shadow">

            <div class="card-body text-center">

                <i class="bi bi-table display-3 text-warning"></i>

                <h5 class="mt-3">

                    Employee List

                </h5>

                <a href="{{ route('employees.index') }}"
                   class="btn btn-primary mt-2">

                    View List

                </a>

            </div>

        </div>

    </div>

</div>

@endsection
