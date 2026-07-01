@extends('admin.layouts.app')

@section('title', 'Dashboard')
@section('breadcrumb', 'Admin')

@section('actions')
    <a href="{{ route('admin.users.index') }}" class="btn btn-primary d-none d-sm-inline-block">
        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 5l0 14"/><path d="M5 12l14 0"/></svg>
        New User
    </a>
@endsection

@section('content')

    {{-- Stats row --}}
    <div class="row row-deck row-cards mb-4">
        <div class="col-sm-6 col-lg-3">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="subheader">Total Users</div>
                    </div>
                    <div class="h1 mb-3">{{ $stats['total_users'] }}</div>
                    <div class="d-flex mb-2">
                        <div>Registered users</div>
                        <div class="ms-auto">
                            <span class="text-green d-inline-flex align-items-center lh-1">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon me-1" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M3 17l6 -6l4 4l8 -10"/></svg>
                                All time
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="subheader">New This Month</div>
                    </div>
                    <div class="h1 mb-3">{{ $stats['new_this_month'] }}</div>
                    <div class="d-flex mb-2">
                        <div>Users joined in {{ date('F') }}</div>
                        <div class="ms-auto">
                            <span class="text-blue d-inline-flex align-items-center lh-1">
                                Current month
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="subheader">Verified Users</div>
                    </div>
                    <div class="h1 mb-3">{{ $stats['verified_users'] }}</div>
                    <div class="d-flex mb-2">
                        <div>Email confirmed</div>
                        <div class="ms-auto">
                            <span class="text-green d-inline-flex align-items-center lh-1">Active</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="subheader">Unverified</div>
                    </div>
                    <div class="h1 mb-3">{{ $stats['unverified_users'] }}</div>
                    <div class="d-flex mb-2">
                        <div>Pending verification</div>
                        <div class="ms-auto">
                            <span class="text-yellow d-inline-flex align-items-center lh-1">Pending</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="subheader">Super Admins</div>
                    </div>
                    <div class="h1 mb-3">{{ $stats['super_admins'] }}</div>
                    <div class="d-flex mb-2">
                        <div>Admin panel access</div>
                        <div class="ms-auto">
                            <span class="text-purple d-inline-flex align-items-center lh-1">Privileged</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row row-deck row-cards">
        {{-- User growth chart --}}
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">User Registrations (Last 7 Days)</h3>
                </div>
                <div class="card-body">
                    <div id="chart-registrations" style="height: 240px;"></div>
                </div>
            </div>
        </div>

        {{-- Quick stats --}}
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Quick Overview</h3>
                </div>
                <div class="card-body">
                    <div class="divide-y">
                        <div class="row">
                            <div class="col">
                                <div class="text-truncate">
                                    <span class="badge badge-sm bg-blue-lt me-1"></span>
                                    Total Users
                                </div>
                            </div>
                            <div class="col-auto">
                                <strong>{{ $stats['total_users'] }}</strong>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col">
                                <div class="text-truncate">
                                    <span class="badge badge-sm bg-green-lt me-1"></span>
                                    Verified
                                </div>
                            </div>
                            <div class="col-auto">
                                <strong>{{ $stats['verified_users'] }}</strong>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col">
                                <div class="text-truncate">
                                    <span class="badge badge-sm bg-yellow-lt me-1"></span>
                                    Unverified
                                </div>
                            </div>
                            <div class="col-auto">
                                <strong>{{ $stats['unverified_users'] }}</strong>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col">
                                <div class="text-truncate">
                                    <span class="badge badge-sm bg-purple-lt me-1"></span>
                                    New This Month
                                </div>
                            </div>
                            <div class="col-auto">
                                <strong>{{ $stats['new_this_month'] }}</strong>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col">
                                <div class="text-truncate">
                                    <span class="badge badge-sm bg-red-lt me-1"></span>
                                    Super Admins
                                </div>
                            </div>
                            <div class="col-auto">
                                <strong>{{ $stats['super_admins'] }}</strong>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card mt-3">
                <div class="card-header">
                    <h3 class="card-title">Verification Rate</h3>
                </div>
                <div class="card-body">
                    @php
                        $rate = $stats['total_users'] > 0 ? round(($stats['verified_users'] / $stats['total_users']) * 100) : 0;
                    @endphp
                    <div class="mb-2 d-flex justify-content-between">
                        <span>{{ $rate }}% verified</span>
                        <span class="text-secondary">{{ $stats['verified_users'] }}/{{ $stats['total_users'] }}</span>
                    </div>
                    <div class="progress progress-sm">
                        <div class="progress-bar bg-blue" style="width: {{ $rate }}%" role="progressbar">
                            <span class="visually-hidden">{{ $rate }}% complete</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Recent users table --}}
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Recent Users</h3>
                    <div class="card-options">
                        <a href="{{ route('admin.users.index') }}" class="btn btn-sm btn-outline-secondary">View all</a>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table table-vcenter card-table">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Verified</th>
                                <th>Joined</th>
                                <th class="w-1"></th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recent_users as $user)
                                <tr>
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
                                        @if($user->email_verified_at)
                                            <span class="badge bg-success-lt">Verified</span>
                                        @else
                                            <span class="badge bg-warning-lt">Pending</span>
                                        @endif
                                    </td>
                                    <td class="text-secondary">{{ $user->created_at->diffForHumans() }}</td>
                                    <td>
                                        <a href="{{ route('admin.users.show', $user) }}" class="btn btn-sm btn-ghost-secondary">View</a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-secondary py-4">No users found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<script>
    const chartData = @json($chart_data);

    const options = {
        series: [{
            name: 'Registrations',
            data: chartData.counts,
        }],
        chart: {
            type: 'area',
            height: 240,
            toolbar: { show: false },
            animations: { enabled: true },
        },
        dataLabels: { enabled: false },
        stroke: { curve: 'smooth', width: 2 },
        fill: {
            type: 'gradient',
            gradient: {
                shadeIntensity: 1,
                opacityFrom: 0.4,
                opacityTo: 0.05,
                stops: [0, 100],
            },
        },
        xaxis: {
            categories: chartData.dates,
            labels: { style: { colors: '#9ba3af' } },
        },
        yaxis: {
            labels: { style: { colors: '#9ba3af' } },
            min: 0,
        },
        colors: ['#206bc4'],
        grid: { borderColor: '#f1f3f4' },
        tooltip: { theme: 'light' },
    };

    const chart = new ApexCharts(document.getElementById('chart-registrations'), options);
    chart.render();
</script>
@endpush
