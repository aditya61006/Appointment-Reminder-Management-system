@extends('admin.layouts.app')

@section('title', 'Create reminder')

@section('content')
    <div class="page-heading">
        <div>
            <h1>Create reminder</h1>
            <p>Choose when to remind the customer about their appointment.</p>
        </div>
        <a href="{{ route('admin.appointments.index') }}" class="btn btn-outline-secondary">Back to appointments</a>
    </div>

    @if($errors->any())
        <div class="alert alert-danger" role="alert">
            <p class="fw-semibold mb-2">Please check the following fields:</p>
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if(session('success'))
        <div class="alert alert-success" role="alert">{{ session('success') }}</div>
    @endif

    <section class="admin-card mb-4">
        <div class="card-body">
            <h2 class="admin-card-title mb-3">Selected appointment</h2>
            <div class="row g-3">
                <div class="col-sm-6 col-lg-3">
                    <p class="detail-label">Customer</p>
                    <p class="detail-value mb-0">{{ $appointment->customer_name }}</p>
                </div>
                <div class="col-sm-6 col-lg-3">
                    <p class="detail-label">Email address</p>
                    <p class="detail-value mb-0">{{ $appointment->customer_email }}</p>
                </div>
                <div class="col-sm-6 col-lg-3">
                    <p class="detail-label">Phone number</p>
                    <p class="detail-value mb-0">{{ $appointment->phone ?: 'Not provided' }}</p>
                </div>
                <div class="col-sm-6 col-lg-3">
                    <p class="detail-label">Appointment</p>
                    <p class="detail-value mb-0">{{ $appointment->appointment_date }} at {{ $appointment->appointment_time }}</p>
                </div>
            </div>
        </div>
    </section>

    <section class="admin-card">
        <div class="card-body">
            <form action="{{ route('admin.reminders.store') }}" method="POST">
                @csrf
                <input type="hidden" name="appointment_id" value="{{ $appointment->id }}">

                <fieldset class="mb-4">
                    <legend class="form-label mb-1">Reminder schedule</legend>
                    <p class="form-text mb-3">Select one or more times to send a reminder.</p>
                    <div class="row g-2">
                        @php($reminderOptions = [
                            '15_minutes' => '15 minutes before',
                            '30_minutes' => '30 minutes before',
                            '1_hour' => '1 hour before',
                            '1_day' => '1 day before',
                        ])
                        @foreach($reminderOptions as $value => $label)
                            <div class="col-sm-6 col-lg-3">
                                <label class="admin-card d-flex align-items-center gap-2 p-3 h-100" for="reminder-{{ $value }}">
                                    <input class="form-check-input m-0" type="checkbox" name="reminder_types[]"
                                        value="{{ $value }}" id="reminder-{{ $value }}"
                                        {{ in_array($value, (array) old('reminder_types', []), true) ? 'checked' : '' }}>
                                    <span class="small fw-semibold">{{ $label }}</span>
                                </label>
                            </div>
                        @endforeach
                    </div>
                    @error('reminder_types') <div class="text-danger small mt-2">{{ $message }}</div> @enderror
                </fieldset>

                <div class="mb-4">
                    <label for="message" class="form-label">Reminder message <span class="text-muted fw-normal">(optional)</span></label>
                    <textarea name="message" id="message" rows="4"
                        class="form-control @error('message') is-invalid @enderror"
                        placeholder="Write a short message to include with the reminder">{{ old('message') }}</textarea>
                    @error('message') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="d-flex flex-wrap justify-content-end gap-2 border-top pt-3">
                    <a href="{{ route('admin.appointments.index') }}" class="btn btn-outline-secondary">Cancel</a>
                    <button type="submit" class="btn btn-primary">Save reminder</button>
                </div>
            </form>
        </div>
    </section>
@endsection
