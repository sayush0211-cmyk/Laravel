@extends('users.layout')

@section('title', 'User Details')

@section('content')
<div class="card">
    <div class="card-header">
        <div class="d-flex justify-content-between align-items-center">
            <h2 class="h4 mb-0">
                <i class="fas fa-user me-2"></i>User Details
            </h2>
            <div class="btn-group">
                <a href="{{ route('users.edit', $user) }}" 
                   class="btn btn-warning">
                    <i class="fas fa-edit me-1"></i>Edit User
                </a>
                <a href="{{ route('users.index') }}" 
                   class="btn btn-secondary">
                    <i class="fas fa-arrow-left me-1"></i>Back to List
                </a>
            </div>
        </div>
    </div>

    <div class="card-body">
        <div class="row">
            <!-- Profile Section -->
            <div class="col-lg-4">
                <div class="text-center">
                    @if($user->profile_pic)
                        <img src="{{ asset('storage/' . $user->profile_pic) }}" 
                             alt="Profile Picture" 
                             class="profile-img-large rounded-circle mx-auto mb-4 border border-3">
                    @else
                        <div class="profile-img-large rounded-circle bg-light d-flex align-items-center justify-content-center mx-auto mb-4 border border-3">
                            <i class="fas fa-user text-muted" style="font-size: 3rem;"></i>
                        </div>
                    @endif
                    
                    <h3 class="h5 mb-2">{{ $user->name }}</h3>
                    <p class="text-muted mb-3">{{ $user->email }}</p>
                    
                    @if($user->phone)
                        <p class="text-muted mb-3">
                            <i class="fas fa-phone me-2"></i>{{ $user->phone }}
                        </p>
                    @endif

                    <div class="d-flex justify-content-center gap-2">
                        @if($user->profile_pic)
                            <a href="{{ route('users.download.profile-pic', $user) }}" 
                               class="btn btn-primary btn-sm">
                                <i class="fas fa-download me-1"></i>Download Photo
                            </a>
                        @endif
                        @if($user->resume)
                            <a href="{{ route('users.download.resume', $user) }}" 
                               class="btn btn-success btn-sm">
                                <i class="fas fa-file-pdf me-1"></i>Download Resume
                            </a>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Details Section -->
            <div class="col-lg-8">
                <div class="row g-4">
                    <!-- Basic Information -->
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="mb-0">
                                    <i class="fas fa-info-circle me-2"></i>Basic Information
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold">Name</label>
                                        <p class="mb-0">{{ $user->name }}</p>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold">Email</label>
                                        <p class="mb-0">{{ $user->email }}</p>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold">Phone</label>
                                        <p class="mb-0">{{ $user->phone ?? 'Not provided' }}</p>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold">Member Since</label>
                                        <p class="mb-0">{{ $user->created_at->format('F d, Y') }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- File Information -->
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="mb-0">
                                    <i class="fas fa-folder me-2"></i>Uploaded Files
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <div class="file-info d-flex align-items-center">
                                            @if($user->profile_pic)
                                                <i class="fas fa-image text-primary me-3" style="font-size: 2rem;"></i>
                                                <div>
                                                    <p class="fw-bold mb-1">Profile Picture</p>
                                                    <p class="text-success mb-0 small">Uploaded</p>
                                                </div>
                                            @else
                                                <i class="fas fa-image text-muted me-3" style="font-size: 2rem;"></i>
                                                <div>
                                                    <p class="fw-bold mb-1 text-muted">Profile Picture</p>
                                                    <p class="text-muted mb-0 small">Not uploaded</p>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-6">
                                        <div class="file-info d-flex align-items-center">
                                            @if($user->resume)
                                                <i class="fas fa-file-pdf text-danger me-3" style="font-size: 2rem;"></i>
                                                <div>
                                                    <p class="fw-bold mb-1">Resume</p>
                                                    <p class="text-success mb-0 small">Uploaded</p>
                                                </div>
                                            @else
                                                <i class="fas fa-file-pdf text-muted me-3" style="font-size: 2rem;"></i>
                                                <div>
                                                    <p class="fw-bold mb-1 text-muted">Resume</p>
                                                    <p class="text-muted mb-0 small">Not uploaded</p>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Account Information -->
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="mb-0">
                                    <i class="fas fa-cog me-2"></i>Account Information
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold">User ID</label>
                                        <p class="mb-0 font-monospace">{{ $user->id }}</p>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold">Email Verified</label>
                                        <p class="mb-0">
                                            @if($user->email_verified_at)
                                                <span class="text-success">
                                                    <i class="fas fa-check-circle me-1"></i>Verified
                                                </span>
                                            @else
                                                <span class="text-danger">
                                                    <i class="fas fa-times-circle me-1"></i>Not Verified
                                                </span>
                                            @endif
                                        </p>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold">Last Updated</label>
                                        <p class="mb-0">{{ $user->updated_at->format('F d, Y \a\t g:i A') }}</p>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold">Account Status</label>
                                        <p class="mb-0">
                                            <span class="text-success">
                                                <i class="fas fa-check-circle me-1"></i>Active
                                            </span>
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
