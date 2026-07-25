@extends('layouts.master')

@section('page-title', 'Add Employee')

@section('page-subtitle', 'Create a new employee record')

@section('content')

<div class="container mt-4 mb-4">

    <div class="card shadow-sm border-0">

        <div class="card-body p-4">

            <form action="{{ route('employees.store') }}" method="POST">

                @csrf

                <div class="mb-3">
                    <label class="form-label">Name</label>
                    <input type="text"
                           name="name"
                           class="form-control"
                           value="{{ old('name') }}"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email"
                           name="email"
                           class="form-control"
                           value="{{ old('email') }}"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Phone</label>
                    <input type="text"
                           name="phone"
                           class="form-control"
                           value="{{ old('phone') }}"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Department</label>
                    <input type="text"
                           name="department"
                           class="form-control"
                           value="{{ old('department') }}"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Salary</label>
                    <input type="number"
                           name="salary"
                           class="form-control"
                           value="{{ old('salary') }}"
                           required>
                </div>

                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-circle me-1"></i>
                    Save Employee
                </button>

            </form>

        </div>

    </div>

</div>

@endsection