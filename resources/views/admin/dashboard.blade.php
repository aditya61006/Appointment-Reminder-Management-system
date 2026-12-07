@extends('admin.layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="page-heading">
        <div>
            <h1>Dashboard</h1>
            <p>Welcome back. Here is an overview of your appointments.</p>
        </div>
        <div class="d-flex align-items-center flex-wrap gap-3">
            @if(\App\Models\GoogleToken::where('id', 1)->exists())
                <span class="badge rounded-pill bg-success-subtle text-success-emphasis px-3 py-2">
                    Google Calendar connected
                </span>
                <form action="{{ route('google.calendar.disconnect') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-outline-secondary">Disconnect</button>
                </form>
            @else
                <span class="badge rounded-pill bg-light text-secondary border px-3 py-2">
                    Google Calendar not connected
                </span>
                <a href="{{ route('google.calendar.connect') }}" class="btn btn-primary">Connect calendar</a>
            @endif
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3">
            <section class="admin-card h-100">
                <div class="card-body">
                    <p class="text-muted small fw-semibold mb-2">Total appointments</p>
                    <p class="h2 fw-semibold mb-0">{{ $totalAppointments }}</p>
                </div>
            </section>
        </div>
        <div class="col-sm-6 col-xl-3">
            <section class="admin-card h-100">
                <div class="card-body">
                    <p class="text-muted small fw-semibold mb-2">Today's appointments</p>
                    <p class="h2 fw-semibold mb-0">{{ $todaysAppointments }}</p>
                </div>
            </section>
        </div>
        <div class="col-sm-6 col-xl-3">
            <section class="admin-card h-100">
                <div class="card-body">
                    <p class="text-muted small fw-semibold mb-2">Pending</p>
                    <p class="h2 fw-semibold mb-0">{{ $pendingAppointments }}</p>
                </div>
            </section>
        </div>
        <div class="col-sm-6 col-xl-3">
            <section class="admin-card h-100">
                <div class="card-body">
                    <p class="text-muted small fw-semibold mb-2">Completed</p>
                    <p class="h2 fw-semibold mb-0">{{ $completedAppointments }}</p>
                </div>
            </section>
        </div>
    </div>

    <section class="admin-card">
        <div class="card-body border-bottom">
            <h2 class="admin-card-title">Recent appointments</h2>
        </div>
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th scope="col">No.</th>
                        <th scope="col">Customer</th>
                        <th scope="col">Appointment date</th>
                        <th scope="col">Time</th>
                        <th scope="col">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentAppointments as $apmt)
                        <tr>
                            <td class="text-muted">{{ $loop->iteration }}</td>
                            <td class="fw-semibold">{{ $apmt->customer_name }}</td>
                            <td>{{ $apmt->appointment_date }}</td>
                            <td>{{ $apmt->appointment_time }}</td>
                            <td>
                                @if($apmt->status == 'pending')
                                    <span class="badge rounded-pill bg-warning-subtle text-warning-emphasis">Pending</span>
                                @elseif($apmt->status == 'completed')
                                    <span class="badge rounded-pill bg-success-subtle text-success-emphasis">Completed</span>
                                @elseif($apmt->status == 'cancelled')
                                    <span class="badge rounded-pill bg-danger-subtle text-danger-emphasis">Cancelled</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="admin-empty">No appointments to show yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
