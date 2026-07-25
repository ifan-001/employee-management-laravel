@extends('layouts.master')
@section('page-title', 'Edit Employee')

@section('page-subtitle', 'Update employee information')

@section('content')

@section('content')

<div class="container mt-5 mb-5">

    <h2 class="mb-4">Edit Employee</h2>

    <form action="{{ route('employees.update', $employee->id) }}" method="POST">

    @csrf
    @method('PUT')

    <div class="mb-3">
        <label>Name</label>
        <input type="text" name="name" class="form-control"
               value="{{ old('name', $employee->name) }}">

        @error('name')
            <div class="text-danger mt-1">
                {{ $message }}
            </div>
        @enderror
    </div>

    <div class="mb-3">
        <label>Email</label>
        <input type="email" name="email" class="form-control"
               value="{{ old('email', $employee->email) }}">

        @error('email')
            <div class="text-danger mt-1">
                {{ $message }}
            </div>
        @enderror
    </div>

    <div class="mb-3">
        <label>Phone</label>
        <input type="text" name="phone" class="form-control"
               value="{{ old('phone', $employee->phone) }}">

        @error('phone')
            <div class="text-danger mt-1">
                {{ $message }}
            </div>
        @enderror
    </div>

    <div class="mb-3">
        <label>Department</label>
        <input type="text" name="department" class="form-control"
               value="{{ old('department', $employee->department) }}">

        @error('department')
            <div class="text-danger mt-1">
                {{ $message }}
            </div>
        @enderror
    </div>

    <div class="mb-3">
        <label>Salary</label>
        <input type="number" name="salary" class="form-control"
               value="{{ old('salary', $employee->salary) }}">

        @error('salary')
            <div class="text-danger mt-1">
                {{ $message }}
            </div>
        @enderror
    </div>

    <button type="submit" class="btn btn-primary">
        Update
    </button>

</form>

</div>

@endsection
