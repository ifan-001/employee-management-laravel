@extends('layouts.master')
@section('page-title', 'Employee List')

@section('page-subtitle', 'Manage all employees')

@section('content')

@section('content')

<div class="container mt-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Employee List</h2>

    <a href="{{ route('employees.create') }}" class="btn btn-primary">
        + Add Employee
    </a>
</div>

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Department</th>
                <th>Salary</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody>
            @foreach($employees as $employee)
            <tr>
                <td>{{ $employee->id }}</td>
                <td>{{ $employee->name }}</td>
                <td>{{ $employee->email }}</td>
                <td>{{ $employee->phone }}</td>
                <td>{{ $employee->department }}</td>
                <td>{{ $employee->salary }}</td>
                <td>
    <a href="{{ route('employees.edit', $employee->id) }}" class="btn btn-warning btn-sm">
        Edit
    </a>

    <form action="{{ route('employees.destroy', $employee->id) }}"
          method="POST"
          style="display:inline;">

        @csrf
        @method('DELETE')

        <button type="submit"
                class="btn btn-danger btn-sm"
                onclick="return confirm('Are you sure you want to delete this employee?')">
            Delete
        </button>

    </form>
</td>
            </tr>
            @endforeach
        </tbody>

    </table>

</div>

@endsection
