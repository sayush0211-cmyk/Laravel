@extends('users.layout')

@section('title', 'Create User')

@section('content')
<div class="card">
    <div class="card-header">
        <h2 class="h4 mb-0">
            <i class="fas fa-user-plus me-2"></i>Create New User
        </h2>
    </div>

    <form action="{{ route('users.store') }}" method="POST" enctype="multipart/form-data" class="p-4">
        @csrf
        
        <div class="row g-3">
            <!-- Name -->
            <div class="col-md-6">
                <label for="name" class="form-label">
                    Name <span class="text-danger">*</span>
                </label>
                <input type="text" 
                       id="name" 
                       name="name" 
                       value="{{ old('name') }}"
                       class="form-control @error('name') is-invalid @enderror"
                       required>
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <!-- Email -->
            <div class="col-md-6">
                <label for="email" class="form-label">
                    Email <span class="text-danger">*</span>
                </label>
                <input type="email" 
                       id="email" 
                       name="email" 
                       value="{{ old('email') }}"
                       class="form-control @error('email') is-invalid @enderror"
                       required>
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <!-- Phone -->
            <div class="col-md-6">
                <label for="phone" class="form-label">Phone</label>
                <input type="text" 
                       id="phone" 
                       name="phone" 
                       value="{{ old('phone') }}"
                       class="form-control @error('phone') is-invalid @enderror">
                @error('phone')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <!-- Password -->
            <div class="col-md-6">
                <label for="password" class="form-label">
                    Password <span class="text-danger">*</span>
                </label>
                <input type="password" 
                       id="password" 
                       name="password" 
                       class="form-control @error('password') is-invalid @enderror"
                       required>
                @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <!-- Profile Picture -->
            <div class="col-md-6">
                <label for="profile_pic" class="form-label">Profile Picture</label>
                <input type="file" 
                       id="profile_pic" 
                       name="profile_pic" 
                       accept="image/*"
                       class="form-control @error('profile_pic') is-invalid @enderror">
                <div class="form-text">Accepted formats: JPEG, PNG, JPG, GIF (Max: 2MB)</div>
                @error('profile_pic')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <!-- Resume -->
            <div class="col-md-6">
                <label for="resume" class="form-label">Resume</label>
                <input type="file" 
                       id="resume" 
                       name="resume" 
                       accept=".pdf,.doc,.docx"
                       class="form-control @error('resume') is-invalid @enderror">
                <div class="form-text">Accepted formats: PDF, DOC, DOCX (Max: 10MB)</div>
                @error('resume')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <!-- Form Actions -->
        <div class="mt-4 d-flex justify-content-end gap-2">
            <a href="{{ route('users.index') }}" 
               class="btn btn-secondary">
                <i class="fas fa-times me-1"></i>Cancel
            </a>
            <button type="submit" 
                    class="btn btn-primary">
                <i class="fas fa-save me-1"></i>Create User
            </button>
        </div>
    </form>
</div>
@endsection
