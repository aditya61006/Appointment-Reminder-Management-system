@extends('admin.layouts.app')

@section('title', 'Appointment details')

@section('content')
    <div class="page-heading">
        <div>
            <h1>Appointment details</h1>
            <p>Appointment <span class="text-muted">#{{ $appointment->id }}</span></p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('admin.appointments.index') }}" class="btn btn-outline-secondary">Back to appointments</a>
            <a href="{{ route('admin.appointments.edit', $appointment->id) }}" class="btn btn-primary">Edit appointment</a>
        </div>
    </div>

    <section class="admin-card">
        <div class="card-body">
            <div class="row g-4">
                <div class="col-sm-6 col-lg-4">
                    <p class="detail-label">Customer</p>
                    <p class="detail-value mb-0">{{ $appointment->customer_name }}</p>
                </div>
                <div class="col-sm-6 col-lg-4">
                    <p class="detail-label">Email address</p>
                    <p class="detail-value mb-0">{{ $appointment->customer_email }}</p>
                </div>
                <div class="col-sm-6 col-lg-4">
                    <p class="detail-label">Phone number</p>
                    <p class="detail-value mb-0">{{ $appointment->phone ?: 'Not provided' }}</p>
                </div>
                <div class="col-sm-6 col-lg-4">
                    <p class="detail-label">Date</p>
                    <p class="detail-value mb-0">{{ $appointment->appointment_date }}</p>
                </div>
                <div class="col-sm-6 col-lg-4">
                    <p class="detail-label">Time</p>
                    <p class="detail-value mb-0">{{ $appointment->appointment_time }}</p>
                </div>
                <div class="col-sm-6 col-lg-4">
                    <p class="detail-label">Status</p>
                    <p class="mb-0">
                        @if($appointment->status == 'pending')
                            <span class="badge rounded-pill bg-warning-subtle text-warning-emphasis">Pending</span>
                        @elseif($appointment->status == 'completed')
                            <span class="badge rounded-pill bg-success-subtle text-success-emphasis">Completed</span>
                        @elseif($appointment->status == 'cancelled')
                            <span class="badge rounded-pill bg-danger-subtle text-danger-emphasis">Cancelled</span>
                        @endif
                    </p>
                </div>
                <div class="col-12 border-top pt-3">
                    <p class="detail-label">Notes</p>
                    <p class="detail-value mb-0">{{ $appointment->description ?: 'No notes added.' }}</p>
                </div>
            </div>
        </div>
    </section>
@endsection
