@extends('admin.layouts.app')

@section('title', 'Appointments')

@section('content')
    <div class="page-heading">
        <div>
            <h1>Appointments</h1>
            <p>Review and manage your scheduled appointments.</p>
        </div>
        <a href="{{ route('admin.appointments.create') }}" class="btn btn-primary">
            Create appointment
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <section class="admin-card mb-4" aria-label="Appointment filters">
        <div class="card-body">
            <form action="{{ route('admin.appointments.index') }}" method="GET">
                <div class="row g-3 align-items-end">
                    <div class="col-md-6 col-lg-7">
                        <label for="appointment-search" class="form-label">Search appointments</label>
                        <input id="appointment-search" type="search" name="search" class="form-control"
                            placeholder="Customer name or email" value="{{ request('search') }}">
                    </div>
                    <div class="col-md-3">
                        <label for="appointment-status" class="form-label">Status</label>
                        <select id="appointment-status" name="status" class="form-select">
                            <option value="">All statuses</option>
                            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                            <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                        </select>
                    </div>
                    <div class="row g-3 mt-1">

                        <div class="col-md-4">
                            <label class="form-label">Sort By</label>
                            <select name="sort" class="form-select">
                                <option value="created_at" {{ request('sort', 'created_at') == 'created_at' ? 'selected' : '' }}>Created Date
                                </option>
                                <option value="customer_name" {{ request('sort') == 'customer_name' ? 'selected' : '' }}>Customer Name
                                </option>
                                <option value="appointment_date" {{ request('sort') == 'appointment_date' ? 'selected' : '' }}>Appointment
                                    Date</option>
                                <option value="appointment_time" {{ request('sort') == 'appointment_time' ? 'selected' : '' }}>Appointment
                                    Time</option>
                                <option value="status" {{ request('sort') == 'status' ? 'selected' : '' }}>Status</option>
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Direction</label>
                            <select name="direction" class="form-select">
                                <option value="asc" {{ request('direction') == 'asc' ? 'selected' : '' }}>Ascending (A-Z / Oldest)</option>
                                <option value="desc" {{ request('direction', 'desc') == 'desc' ? 'selected' : '' }}>Descending (Z-A / Newest)
                                </option>
                            </select>
                        </div>

                    </div>  
                    <div class="col-md-3 d-flex gap-2">
                        <button type="submit" class="btn btn-primary flex-grow-1">Apply filters</button>
                        <a href="{{ route('admin.appointments.index') }}" class="btn btn-outline-secondary">Reset</a>
                    </div>
                </div>

            </form>
        </div>
    </section>

    <section class="admin-card" aria-label="Appointment list">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th scope="col">ID</th>
                        <th scope="col">Customer</th>
                        <th scope="col">Email</th>
                        <th scope="col">Phone</th>
                        <th scope="col">Date</th>
                        <th scope="col">Time</th>
                        <th scope="col">Status</th>
                        <th scope="col"><span class="visually-hidden">Actions</span></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($appointments as $appointment)
                        <tr>
                            <td class="text-muted">#{{ $appointment->id }}</td>
                            <td class="fw-semibold">{{ $appointment->customer_name }}</td>
                            <td>{{ $appointment->customer_email }}</td>
                            <td>{{ $appointment->phone }}</td>
                            <td>{{ $appointment->appointment_date }}</td>
                            <td>{{ $appointment->appointment_time }}</td>
                            <td>
                                @if($appointment->status == 'pending')
                                    <span class="badge rounded-pill bg-warning-subtle text-warning-emphasis">Pending</span>
                                @elseif($appointment->status == 'completed')
                                    <span class="badge rounded-pill bg-success-subtle text-success-emphasis">Completed</span>
                                @elseif($appointment->status == 'cancelled')
                                    <span class="badge rounded-pill bg-danger-subtle text-danger-emphasis">Cancelled</span>
                                @endif
                            </td>
                            <td>
                                <div class="d-flex flex-wrap gap-2">
                                    <a href="{{ route('admin.appointments.view', $appointment->id) }}"
                                        class="btn btn-sm btn-outline-secondary">View</a>
                                    <a href="{{ route('admin.appointments.edit', $appointment->id) }}"
                                        class="btn btn-sm btn-outline-primary">Edit</a>
                                    <a href="{{ route('admin.reminders.create', $appointment->id) }}"
                                        class="btn btn-sm btn-outline-success {{ in_array($appointment->status, ['completed', 'cancelled']) ? 'disabled' : '' }}"
                                        @if(in_array($appointment->status, ['completed', 'cancelled'])) aria-disabled="true" tabindex="-1" @endif>
                                        Reminder
                                    </a>
                                    <form action="{{ route('admin.appointments.delete', $appointment->id) }}" method="POST"
                                        onsubmit="return confirm('Are you sure you want to delete this appointment?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="admin-empty">No appointments match your filters.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    @if($appointments->hasPages())
        <div class="mt-4">
            {{ $appointments->links() }}
        </div>
    @endif
@endsection
