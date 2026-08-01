@extends('layouts.app')

@section('title', 'Edit Employee')
@section('page-title', 'Edit Employee')
@section('page-subtitle', 'Update employee record')

@section('content')

<div class="container mt-4 mb-4">

    <div class="card shadow-sm border-0">

        <div class="card-body p-4">

            <form action="{{ route('employees.update', $employee->id) }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf
                @method('PUT')


                <!-- Employee Name -->
                <div class="mb-3">

                    <label class="form-label">
                        Name <span class="text-danger">*</span>
                    </label>

                    <input type="text"
                           name="name"
                           class="form-control @error('name') is-invalid @enderror"
                           value="{{ old('name', $employee->name) }}"
                           required>

                    @error('name')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror

                </div>


                <!-- Employee Email -->
                <div class="mb-3">

                    <label class="form-label">
                        Email <span class="text-danger">*</span>
                    </label>

                    <input type="email"
                           name="email"
                           class="form-control @error('email') is-invalid @enderror"
                           value="{{ old('email', $employee->email) }}"
                           required>

                    @error('email')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror

                </div>


                <!-- Employee Phone -->
                <div class="mb-3">

                    <label class="form-label">
                        Phone <span class="text-danger">*</span>
                    </label>

                    <input type="text"
                           name="phone"
                           class="form-control @error('phone') is-invalid @enderror"
                           value="{{ old('phone', $employee->phone) }}"
                           placeholder="01712345678"
                           required>

                    @error('phone')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror

                    <small class="text-muted">
                        Must be exactly 11 digits (e.g., 01712345678)
                    </small>

                </div>


                <!-- Department -->
                <div class="mb-3">

                    <label class="form-label">
                        Department <span class="text-danger">*</span>
                    </label>

                    <input type="text"
                           name="department"
                           class="form-control @error('department') is-invalid @enderror"
                           value="{{ old('department', $employee->department) }}"
                           required>

                    @error('department')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror

                </div>


                <!-- Salary -->
                <div class="mb-3">

                    <label class="form-label">
                        Salary <span class="text-danger">*</span>
                    </label>

                    <input type="number"
                           name="salary"
                           step="0.01"
                           class="form-control @error('salary') is-invalid @enderror"
                           value="{{ old('salary', $employee->salary) }}"
                           required>

                    @error('salary')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror

                </div>


                <!-- Current Profile Picture -->
                <div class="mb-3">

                    <label class="form-label">
                        Current Profile Picture
                    </label>

                    @if($employee->avatar && Storage::disk('public')->exists($employee->avatar))

                        <div class="mb-2">

                            <img src="{{ asset('storage/' . $employee->avatar) }}"
                                 alt="{{ $employee->name }}"
                                 width="120"
                                 height="120"
                                 class="rounded-circle border border-3 border-primary"
                                 style="object-fit: cover;">

                        </div>

                    @else

                        <!-- Default Avatar -->
                        <div class="mb-2">

                            <div class="bg-secondary rounded-circle d-inline-flex align-items-center justify-content-center"
                                 style="
                                    width: 120px;
                                    height: 120px;
                                    color: white;
                                    font-size: 48px;
                                 ">

                                <i class="bi bi-person-fill"></i>

                            </div>

                        </div>

                    @endif


                    <!-- Change Profile Picture -->
                    <label class="form-label">
                        Change Profile Picture
                    </label>

                    <input type="file"
                           name="avatar"
                           class="form-control @error('avatar') is-invalid @enderror"
                           accept="image/*">

                    @error('avatar')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror

                    <small class="text-muted">
                        Allowed: JPG, PNG, GIF (Max: 5MB)
                    </small>

                </div>


                <!-- Form Buttons -->
                <button type="submit"
                        class="btn btn-primary">

                    <i class="bi bi-check-circle me-1"></i>
                    Update Employee

                </button>


                <a href="{{ route('employees.index') }}"
                   class="btn btn-secondary">

                    <i class="bi bi-arrow-left me-1"></i>
                    Cancel

                </a>

            </form>

        </div>

    </div>

</div>

@endsection
