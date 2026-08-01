@extends('layouts.app')

@section('title', 'Add Employee')
@section('page-title', 'Add Employee')
@section('page-subtitle', 'Create a new employee record')

@section('content')

<div class="container mt-4 mb-4">

    <div class="card shadow-sm border-0">

        <div class="card-body p-4">

            <form action="{{ route('employees.store') }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf

                <!-- Employee Name -->
                <div class="mb-3">

                    <label class="form-label">
                        Name <span class="text-danger">*</span>
                    </label>

                    <input type="text"
                           name="name"
                           class="form-control @error('name') is-invalid @enderror"
                           value="{{ old('name') }}"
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
                           value="{{ old('email') }}"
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
                           value="{{ old('phone') }}"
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
                           value="{{ old('department') }}"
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
                           value="{{ old('salary') }}"
                           required>

                    @error('salary')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror

                </div>


                <!-- Profile Picture -->
                <div class="mb-3">

                    <label class="form-label">
                        Profile Picture
                    </label>


                    <!-- Image Preview -->
                    <div id="avatarPreview"
                         class="mb-2"
                         style="display: none;">

                        <img id="previewImage"
                             src="#"
                             alt="Image Preview"
                             width="120"
                             height="120"
                             class="rounded-circle border border-3 border-primary"
                             style="object-fit: cover;">

                    </div>


                    <!-- Image Upload -->
                    <input type="file"
                           name="avatar"
                           id="avatarInput"
                           class="form-control @error('avatar') is-invalid @enderror"
                           accept="image/*"
                           onchange="previewAvatar(this)">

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
                    Save Employee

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


<!-- Image Preview Script -->
<script>
    function previewAvatar(input) {

        const preview = document.getElementById('avatarPreview');
        const previewImage = document.getElementById('previewImage');

        if (input.files && input.files[0]) {

            const reader = new FileReader();

            reader.onload = function (event) {
                previewImage.src = event.target.result;
                preview.style.display = 'block';
            };

            reader.readAsDataURL(input.files[0]);

        } else {

            preview.style.display = 'none';
            previewImage.src = '#';

        }
    }
</script>

@endsection
