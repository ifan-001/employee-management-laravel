@extends('layouts.master')
@section('page-title', 'Dashboard')

@section('page-subtitle', 'Dashboard Overview')

@section('content')

@section('content')
<h2 class="mb-3 fw-bold dashboard-title">

    Dashboard

</h2>

<div class="row g-3">

    <div class="col-md-4">

        <div class="card shadow-sm dashboard-card">

            <div class="card-body text-center">


                <!-- ICON -->

                <i class="bi bi-people-fill dashboard-icon text-primary"></i>


                <!-- TITLE -->

                <h5 class="mt-2 mb-1">

                    Total Employees
                </h5>
                <!-- TOTAL COUNT -->

                <h2 class="mb-0 fw-bold">

                    {{ \App\Models\Employee::count() }}

                </h2>


            </div>

        </div>

    </div>

    <div class="col-md-4">

        <div class="card shadow-sm dashboard-card">

            <div class="card-body text-center">


                <!-- ICON -->

                <i class="bi bi-person-plus-fill dashboard-icon text-success"></i>


                <!-- TITLE -->

                <h5 class="mt-2 mb-1">

                    Add Employee

                </h5>


                <!-- BUTTON -->

                <a href="{{ route('employees.create') }}"
                    class="btn btn-success btn-sm mt-2">

                    <i class="bi bi-plus-circle me-1"></i>

                    Add Now

                </a>


            </div>

        </div>

    </div>

    <div class="col-md-4">

        <div class="card shadow-sm dashboard-card">

            <div class="card-body text-center">


                <!-- ICON -->

                <i class="bi bi-table dashboard-icon text-warning"></i>


                <!-- TITLE -->

                <h5 class="mt-2 mb-1">

                    Employee List

                </h5>


                <!-- BUTTON -->

                <a href="{{ route('employees.index') }}"
                    class="btn btn-primary btn-sm mt-2">

                    <i class="bi bi-eye me-1"></i>

                    View List

                </a>


            </div>

        </div>

    </div>


</div>

<style>

    /* Dashboard Title */

    .dashboard-title {

        font-size: 22px;

        color: #1E293B;

    }

    .dashboard-card {

        border-radius: 10px;

        min-height: 150px;

        transition: all .3s ease;

    }


    .dashboard-card .card-body {

        padding: 20px 15px;

    }


    /* Dashboard Icons */

    .dashboard-icon {

        font-size: 34px;

        display: inline-block;

        transition: all .3s ease;

    }


    /* Card Title */

    .dashboard-card h5 {

        font-size: 15px;

        font-weight: 600;

        color: #334155;

    }


    /* Total Employee Number */

    .dashboard-card h2 {

        font-size: 24px;

        color: #1E293B;

    }


    /* Button */

    .dashboard-card .btn {

        font-size: 12px;

        padding: 6px 12px;

        border-radius: 6px;

    }


    /* Hover Effect */

    .dashboard-card:hover {

        transform: translateY(-4px);

        box-shadow: 0 10px 25px rgba(0, 0, 0, .08) !important;

    }


    /* Icon Hover */

    .dashboard-card:hover .dashboard-icon {

        transform: scale(1.08);

    }

</style>


@endsection