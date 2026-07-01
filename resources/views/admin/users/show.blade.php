@extends('admin.layouts.app')

@section('title', $user->name)
@section('breadcrumb', 'Admin / Users')

@section('actions')
    <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-primary">
        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1"/><path d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z"/></svg>
        Edit User
    </a>
@endsection

@section('content')

<div class="row">
    <div class="col-lg-4">
        <div class="card">
            <div class="card-body p-4 text-center">
                <span class="avatar avatar-xl mb-3" style="background-image: url(https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&size=128&background=random)"></span>
                <h3 class="m-0 mb-1">{{ $user->name }}</h3>
                <div class="text-secondary mb-3">{{ $user->email }}</div>
                @if($user->role === 'super_admin')
                    <span class="badge bg-purple-lt me-1">Super Admin</span>
                @else
                    <span class="badge bg-blue-lt me-1">User</span>
                @endif
                @if($user->email_verified_at)
                    <span class="badge bg-success-lt">Verified</span>
                @else
                    <span class="badge bg-warning-lt">Unverified</span>
                @endif
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">User Details</h3>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-sm-4 text-secondary">Full name</div>
                    <div class="col-sm-8">{{ $user->name }}</div>
                </div>
                <div class="row mb-3">
                    <div class="col-sm-4 text-secondary">Email</div>
                    <div class="col-sm-8">{{ $user->email }}</div>
                </div>
                <div class="row mb-3">
                    <div class="col-sm-4 text-secondary">Email Verified</div>
                    <div class="col-sm-8">
                        {{ $user->email_verified_at ? $user->email_verified_at->format('M d, Y H:i') : 'Not verified' }}
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-sm-4 text-secondary">Role</div>
                    <div class="col-sm-8">
                        @if($user->role === 'super_admin')
                            <span class="badge bg-purple-lt">Super Admin</span>
                        @else
                            <span class="badge bg-blue-lt">User</span>
                        @endif
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-sm-4 text-secondary">Joined</div>
                    <div class="col-sm-8">{{ $user->created_at->format('M d, Y H:i') }}</div>
                </div>
                <div class="row mb-3">
                    <div class="col-sm-4 text-secondary">Last Login</div>
                    <div class="col-sm-8">
                        @if($user->last_login_at)
                            {{ $user->last_login_at->format('M d, Y H:i') }}
                            <span class="text-secondary ms-1">({{ $user->last_login_ip }})</span>
                        @else
                            <span class="text-secondary">Never</span>
                        @endif
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-sm-4 text-secondary">Last Updated</div>
                    <div class="col-sm-8">{{ $user->updated_at->diffForHumans() }}</div>
                </div>
            </div>
        </div>

        <div class="card mt-3">
            <div class="card-header">
                <h3 class="card-title text-danger">Danger Zone</h3>
            </div>
            <div class="card-body">
                <p class="text-secondary">Permanently delete this user and all associated data.</p>
                <form method="POST" action="{{ route('admin.users.destroy', $user) }}" onsubmit="return confirm('Are you sure? This cannot be undone.')">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-danger">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M4 7l16 0"/><path d="M10 11l0 6"/><path d="M14 11l0 6"/><path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12"/><path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3"/></svg>
                        Delete User
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection
