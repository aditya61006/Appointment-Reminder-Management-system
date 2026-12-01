@extends('admin.layouts.app')

@section('content')

        <h2 class="mb-4">Create Reminder</h2>
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif
        <div class="card p-4 shadow-sm">

            <form action="{{ route('admin.reminders.store') }}" method="POST">
                @csrf


                {{-- Selected Appointment Details --}}
                <div class="card bg-light p-3 mb-4">
                    <h5 class="mb-3">Selected Appointment</h5>

                    <p>
                        <strong>Customer:</strong>
                        {{ $appointment->customer_name }}
                    </p>

                    <p>
                        <strong>Email:</strong>
                        {{ $appointment->customer_email }}
                    </p>

                    <p>
                        <strong>Phone:</strong>
                        {{ $appointment->phone }}
                    </p>

                    <p>
                        <strong>Appointment Date:</strong>
                        {{ $appointment->appointment_date }}
                    </p>

                    <p class="mb-0">
                        <strong>Appointment Time:</strong>
                        {{ $appointment->appointment_time }}
                    </p>

                    <input type="hidden" name="appointment_id" value="{{ $appointment->id }}">
                </div>

                {{-- Reminder Options --}}
                <div class="mb-4">

                    <label class="form-label fw-bold">
                        Select Reminder Options
                    </label>

                    <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" name="reminder_types[]" value="15_minutes"
                            id="15_minutes">

                        <label class="form-check-label" for="15_minutes">
                            15 Minutes Before
                        </label>
                    </div>

                    <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" name="reminder_types[]" value="30_minutes"
                            id="30_minutes">

                        <label class="form-check-label" for="30_minutes">
                            30 Minutes Before
                        </label>
                    </div>

                    <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" name="reminder_types[]" value="1_hour" id="1_hour">

                        <label class="form-check-label" for="1_hour">
                            1 Hour Before
                        </label>
                    </div>

                    <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" name="reminder_types[]" value="1_day" id="1_day">

                        <label class="form-check-label" for="1_day">
                            1 Day Before
                        </label>
                    </div>

                </div>

                {{-- Reminder Message --}}
                <div class="mb-4">
                    <label for="message" class="form-label fw-bold">
                        Reminder Message
                    </label>

                    <textarea name="message" id="message" class="form-control" rows="4"
                        placeholder="Enter reminder message (optional)"></textarea>
                </div>

                {{-- Buttons --}}
                <button type="submit" class="btn btn-primary">
                    Save Reminder
                </button>

                <a href="{{ route('admin.appointments.index') }}" class="btn btn-secondary">
                    Cancel
                </a>

            </form>

        </div>

@endsection