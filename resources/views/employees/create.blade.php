@extends('layouts.app')

@section('title', 'Add Employee')
@section('page-title', 'Add Employee')
@section('page-subtitle', 'Create a new employee record')

@section('content')
<div class="container mt-4 mb-4">
    <div class="card shadow-sm border-0">
        <div class="card-body p-4">
            <form action="{{ route('employees.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Name <span class="text-danger">*</span></label>
                    <input type="text"
                           name="name"
                           class="form-control @error('name') is-invalid @enderror"
                           value="{{ old('name') }}"
                           required>
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Email <span class="text-danger">*</span></label>
                    <input type="email"
                           name="email"
                           class="form-control @error('email') is-invalid @enderror"
                           value="{{ old('email') }}"
                           required>
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Phone <span class="text-danger">*</span></label>
                    <input type="text"
                           name="phone"
                           class="form-control @error('phone') is-invalid @enderror"
                           value="{{ old('phone') }}"
                           required>
                    @error('phone')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <small class="text-muted">Must be exactly 11 digits (e.g., 01712345678)</small>
                </div>

                <div class="mb-3">
                    <label class="form-label">Department <span class="text-danger">*</span></label>
                    <input type="text"
                           name="department"
                           class="form-control @error('department') is-invalid @enderror"
                           value="{{ old('department') }}"
                           required>
                    @error('department')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Salary <span class="text-danger">*</span></label>
                    <input type="number"
                           step="0.01"
                           name="salary"
                           class="form-control @error('salary') is-invalid @enderror"
                           value="{{ old('salary') }}"
                           required>
                    @error('salary')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Profile Picture with Preview -->
                <div class="mb-3">
                    <label class="form-label">Profile Picture</label>

                    <!-- Image Preview -->
                    <div id="avatarPreview" class="mb-2" style="display: none;">
                        <img id="previewImage"
                             src="#"
                             alt="Preview"
                             width="120"
                             height="120"
                             class="rounded-circle border border-3 border-primary"
                             style="object-fit: cover;">
                    </div>

                    <input type="file"
                           name="avatar"
                           id="avatarInput"
                           class="form-control @error('avatar') is-invalid @enderror"
                           accept="image/*"
                           onchange="previewAvatar(this)">
                    @error('avatar')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <small class="text-muted">Allowed: JPG, PNG, GIF (Max: 5MB)</small>
                </div>

                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-circle me-1"></i>
                    Save Employee
                </button>

                <a href="{{ route('employees.index') }}" class="btn btn-secondary">
                    <i class="bi bi-arrow-left me-1"></i>
                    Cancel
                </a>
            </form>
        </div>
    </div>
</div>

<!-- JavaScript for Image Preview -->
<script>
function previewAvatar(input) {
    var preview = document.getElementById('avatarPreview');
    var previewImage = document.getElementById('previewImage');

    if (input.files && input.files[0]) {
        var reader = new FileReader();

        reader.onload = function(e) {
            previewImage.src = e.target.result;
            preview.style.display = 'block';
        }

        reader.readAsDataURL(input.files[0]);
    } else {
        preview.style.display = 'none';
        previewImage.src = '#';
    }
}
</script>
@endsection
