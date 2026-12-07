@extends('admin.layouts.app')

@section('title', 'Reminders')

@section('content')
    <div class="page-heading">
        <div>
            <h1>Reminders</h1>
            <p>Keep track of upcoming appointment notifications.</p>
        </div>
        <a href="{{ route('admin.appointments.index') }}" class="btn btn-primary">View appointments</a>
    </div>

    <section class="admin-card" aria-label="Reminder list">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th scope="col">ID</th>
                        <th scope="col">Customer</th>
                        <th scope="col">Appointment date</th>
                        <th scope="col">Reminder time</th>
                        <th scope="col">Message</th>
                        <th scope="col">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($reminders as $reminder)
                        <tr>
                            <td class="text-muted">#{{ $reminder->id }}</td>
                            <td class="fw-semibold">{{ $reminder->appointment->customer_name }}</td>
                            <td>{{ $reminder->appointment->appointment_date }}</td>
                            <td>{{ $reminder->reminder_at }}</td>
                            <td>{{ $reminder->message ?: '—' }}</td>
                            <td>
                                <span class="badge rounded-pill bg-light text-dark border">
                                    {{ ucfirst($reminder->status) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="admin-empty">No reminders yet. Create one from an appointment.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
