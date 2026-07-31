@extends('layouts.app')

@section('title', 'Welcome')
@section('page-title', 'Employee Management System')
@section('page-subtitle', 'Welcome to our Employee Management Platform')

@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="card bg-primary text-white text-center p-5">
                <div class="card-body">
                    <h1 class="display-3 fw-bold">👋 Welcome!</h1>
                    <p class="lead">Manage your employees efficiently with our powerful system</p>
                    <div class="mt-4">
                        @auth
                            <a href="{{ route('dashboard') }}" class="btn btn-light btn-lg">
                                <i class="bi bi-speedometer2"></i> Go to Dashboard
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="btn btn-light btn-lg me-2">
                                <i class="bi bi-box-arrow-in-right"></i> Login
                            </a>
                            <a href="{{ route('register') }}" class="btn btn-outline-light btn-lg">
                                <i class="bi bi-person-plus"></i> Register
                            </a>
                        @endauth
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-md-4">
            <div class="card text-center">
                <div class="card-body">
                    <i class="bi bi-people-fill display-1 text-primary"></i>
                    <h4 class="mt-2">Employee Management</h4>
                    <p>Add, edit, delete, and manage all employees</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-center">
                <div class="card-body">
                    <i class="bi bi-search display-1 text-success"></i>
                    <h4 class="mt-2">Advanced Search</h4>
                    <p>Search employees by name, email, or department</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-center">
                <div class="card-body">
                    <i class="bi bi-graph-up display-1 text-warning"></i>
                    <h4 class="mt-2">Dashboard Analytics</h4>
                    <p>View employee statistics and insights</p>
                </div>
            </div>
        </div>
    </div>

    @auth
        <div class="row mt-4">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h5>Quick Stats</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-3">
                                <div class="border rounded p-3 text-center">
                                    <h3>{{ \App\Models\Employee::count() }}</h3>
                                    <p class="text-muted">Total Employees</p>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="border rounded p-3 text-center">
                                    <h3>{{ \App\Models\Employee::distinct('department')->count('department') }}</h3>
                                    <p class="text-muted">Departments</p>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="border rounded p-3 text-center">
                                    <h3>${{ number_format(\App\Models\Employee::sum('salary'), 0) }}</h3>
                                    <p class="text-muted">Total Salary</p>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="border rounded p-3 text-center">
                                    <h3>{{ \App\Models\Employee::latest()->take(5)->count() }}</h3>
                                    <p class="text-muted">Recent Joined</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endauth
@endsection
