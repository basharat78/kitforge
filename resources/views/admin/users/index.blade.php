@extends('admin.layouts.app')

@section('title', 'Users')
@section('breadcrumb', 'Admin')

@section('actions')
    <a href="{{ route('admin.users.create') }}" class="btn btn-primary">
        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 5l0 14"/><path d="M5 12l14 0"/></svg>
        New User
    </a>
@endsection

@section('content')

    {{-- Search bar --}}
    <div class="card mb-3">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.users.index') }}">
                <div class="row g-2">
                    <div class="col">
                        <div class="input-group">
                            <span class="input-group-text">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><circle cx="10" cy="10" r="7"/><path d="M21 21l-6 -6"/></svg>
                            </span>
                            <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Search by name or email…">
                        </div>
                    </div>
                    {{-- Role filter dropdown --}}
                    <div class="col-auto">
                        <select name="role" class="form-select">
                            <option value="">All Roles</option>
                            <option value="user"        {{ request('role') === 'user'        ? 'selected' : '' }}>User</option>
                            <option value="super_admin" {{ request('role') === 'super_admin' ? 'selected' : '' }}>Super Admin</option>
                        </select>
                    </div>
                    <div class="col-auto">
                        <button type="submit" class="btn btn-primary">Search</button>
                        @if(request('search') || request('role'))
                            <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary ms-1">Clear</a>
                        @endif
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h3 class="card-title">
                All Users
                <span class="badge bg-blue-lt ms-2">{{ $users->total() }}</span>
            </h3>
        </div>
        <div class="table-responsive">
            <table class="table table-vcenter card-table table-hover">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th>Joined</th>
                        <th class="w-1">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                        <tr>
                            <td class="text-secondary">{{ $user->id }}</td>
                            <td>
                                <div class="d-flex py-1 align-items-center">
                                    <span class="avatar avatar-sm me-2" style="background-image: url(https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=random)"></span>
                                    <div class="flex-fill">
                                        <div class="font-weight-medium">{{ $user->name }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="text-secondary">{{ $user->email }}</td>
                            <td>
                                @if($user->role === 'super_admin')
                                    <span class="badge bg-purple-lt">Super Admin</span>
                                @else
                                    <span class="badge bg-blue-lt">User</span>
                                @endif
                            </td>
                            <td>
                                @if($user->email_verified_at)
                                    <span class="badge bg-success-lt">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-sm me-1" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M5 12l5 5l10 -10"/></svg>
                                        Verified
                                    </span>
                                @else
                                    <span class="badge bg-warning-lt">Pending</span>
                                @endif
                            </td>
                            <td class="text-secondary">{{ $user->created_at->format('M d, Y') }}</td>
                            <td>
                                <div class="btn-list flex-nowrap">
                                    <a href="{{ route('admin.users.show', $user) }}" class="btn btn-sm btn-ghost-secondary">View</a>
                                    <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-sm btn-ghost-primary">Edit</a>
                                    <form method="POST" action="{{ route('admin.users.destroy', $user) }}" onsubmit="return confirm('Delete this user?')">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-sm btn-ghost-danger">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-secondary py-5">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-lg mb-2 d-block mx-auto" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><circle cx="9" cy="7" r="4"/><path d="M3 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2"/></svg>
                                No users found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($users->hasPages())
            <div class="card-footer d-flex align-items-center">
                <p class="m-0 text-secondary">
                    Showing <span>{{ $users->firstItem() }}–{{ $users->lastItem() }}</span> of <span>{{ $users->total() }}</span> users
                </p>
                <ul class="pagination m-0 ms-auto">
                    {{ $users->withQueryString()->links('admin.partials.pagination') }}
                </ul>
            </div>
        @endif
    </div>

@endsection
