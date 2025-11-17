@extends('users.layout')

@section('title', 'All Users')

@section('content')
<div class="card">
    <div class="card-header">
        <div class="d-flex justify-content-between align-items-center">
            <h2 class="h4 mb-0">
                <i class="fas fa-users me-2"></i>All Users
            </h2>
            <div class="btn-group">
                <a href="{{ route('users.export.csv') }}" class="btn btn-success">
                    <i class="fas fa-file-csv me-1"></i>Export CSV
                </a>
                <a href="{{ route('users.export.pdf') }}" class="btn btn-danger">
                    <i class="fas fa-file-pdf me-1"></i>Export PDF
                </a>
            </div>
        </div>
    </div>

    <!-- Search and Filter Section -->
    <div class="search-form">
        <form method="GET" action="{{ route('users.index') }}" class="row g-3">
            <div class="col-md-4">
                <label for="search" class="form-label">Search</label>
                <input type="text" 
                       id="search" 
                       name="search" 
                       value="{{ request('search') }}"
                       placeholder="Search by name, email, or phone..."
                       class="form-control">
            </div>
            
            <div class="col-md-3">
                <label for="sort_by" class="form-label">Sort By</label>
                <select name="sort_by" id="sort_by" class="form-select">
                    <option value="created_at" {{ request('sort_by') == 'created_at' ? 'selected' : '' }}>Created Date</option>
                    <option value="name" {{ request('sort_by') == 'name' ? 'selected' : '' }}>Name</option>
                    <option value="email" {{ request('sort_by') == 'email' ? 'selected' : '' }}>Email</option>
                    <option value="phone" {{ request('sort_by') == 'phone' ? 'selected' : '' }}>Phone</option>
                </select>
            </div>
            
            <div class="col-md-3">
                <label for="sort_direction" class="form-label">Direction</label>
                <select name="sort_direction" id="sort_direction" class="form-select">
                    <option value="desc" {{ request('sort_direction') == 'desc' ? 'selected' : '' }}>Descending</option>
                    <option value="asc" {{ request('sort_direction') == 'asc' ? 'selected' : '' }}>Ascending</option>
                </select>
            </div>
            
            <div class="col-md-2 d-flex align-items-end">
                <div class="btn-group w-100">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-search me-1"></i>Search
                    </button>
                    <a href="{{ route('users.index') }}" class="btn btn-secondary">
                        <i class="fas fa-times me-1"></i>Clear
                    </a>
                </div>
            </div>
        </form>
    </div>

    <!-- Users Table -->
    <div class="table-responsive">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>Profile</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Files</th>
                    <th>Created</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                <tr>
                    <td>
                        @if($user->profile_pic)
                            <img src="{{ asset('storage/' . $user->profile_pic) }}" 
                                 alt="Profile" 
                                 class="profile-img rounded-circle">
                        @else
                            <div class="profile-img rounded-circle bg-light d-flex align-items-center justify-content-center">
                                <i class="fas fa-user text-muted"></i>
                            </div>
                        @endif
                    </td>
                    <td>
                        <strong>{{ $user->name }}</strong>
                    </td>
                    <td>{{ $user->email }}</td>
                    <td>{{ $user->phone ?? 'N/A' }}</td>
                    <td>
                        <div class="d-flex gap-2">
                            @if($user->profile_pic)
                                <a href="{{ route('users.download.profile-pic', $user) }}" 
                                   class="btn btn-sm btn-outline-primary action-btn" 
                                   title="Download Profile Picture">
                                    <i class="fas fa-image"></i>
                                </a>
                            @endif
                            @if($user->resume)
                                <a href="{{ route('users.download.resume', $user) }}" 
                                   class="btn btn-sm btn-outline-success action-btn" 
                                   title="Download Resume">
                                    <i class="fas fa-file-pdf"></i>
                                </a>
                            @endif
                        </div>
                    </td>
                    <td>
                        <small class="text-muted">{{ $user->created_at->format('M d, Y') }}</small>
                    </td>
                    <td>
                        <div class="btn-group" role="group">
                            <a href="{{ route('users.show', $user) }}" 
                               class="btn btn-sm btn-outline-primary action-btn" 
                               title="View">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="{{ route('users.edit', $user) }}" 
                               class="btn btn-sm btn-outline-warning action-btn" 
                               title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('users.destroy', $user) }}" 
                                  method="POST" 
                                  class="d-inline"
                                  onsubmit="return confirmDelete('Are you sure you want to delete {{ $user->name }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" 
                                        class="btn btn-sm btn-outline-danger action-btn" 
                                        title="Delete">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center py-5">
                        <div class="d-flex flex-column align-items-center">
                            <i class="fas fa-users text-muted" style="font-size: 3rem;"></i>
                            <p class="text-muted mt-3">No users found.</p>
                            @if(request('search'))
                                <p class="text-muted small">Try adjusting your search criteria.</p>
                            @endif
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    @if($users->hasPages())
    <div class="card-footer">
        {{ $users->links() }}
    </div>
    @endif
</div>
@endsection
