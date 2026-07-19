@extends('layouts.master')

@section('content')

<div class="container mt-5 mb-5">

    <h2 class="mb-4">Create Employee</h2>

    <form action="{{ route('employees.store') }}" method="POST">

        @csrf

        <div class="mb-3">
            <label>Name</label>
            <input type="text" name="name" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Phone</label>
            <input type="text" name="phone" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Department</label>
            <input type="text" name="department" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Salary</label>
            <input type="number" name="salary" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-primary">
            Save
        </button>

    </form>

</div>

@endsection
