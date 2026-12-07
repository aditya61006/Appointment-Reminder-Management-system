@extends('admin.layouts.app')

@section('title', 'Edit appointment')

@section('content')
    <div class="page-heading">
        <div>
            <h1>Edit appointment</h1>
            <p>Update the customer, schedule, or status for this appointment.</p>
        </div>
        <a href="{{ route('admin.appointments.index') }}" class="btn btn-outline-secondary">
            Back to appointments
        </a>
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

    <section class="admin-card">
        <div class="card-body">
            <form action="{{ route('admin.appointments.update', $appointment->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="customer-name" class="form-label">Customer name</label>
                        <input id="customer-name" type="text" name="customer_name"
                            class="form-control @error('customer_name') is-invalid @enderror"
                            value="{{ old('customer_name', $appointment->customer_name) }}" autocomplete="name" required>
                        @error('customer_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-6">
                        <label for="customer-email" class="form-label">Email address</label>
                        <input id="customer-email" type="email" name="customer_email"
                            class="form-control @error('customer_email') is-invalid @enderror"
                            value="{{ old('customer_email', $appointment->customer_email) }}" autocomplete="email" required>
                        @error('customer_email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-6">
                        <label for="phone" class="form-label">Phone number</label>
                        <input id="phone" type="tel" name="phone"
                            class="form-control @error('phone') is-invalid @enderror"
                            value="{{ old('phone', $appointment->phone) }}" autocomplete="tel">
                        @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-6">
                        <label for="appointment-date" class="form-label">Appointment date</label>
                        <input id="appointment-date" type="date" name="appointment_date"
                            class="form-control @error('appointment_date') is-invalid @enderror"
                            value="{{ old('appointment_date', $appointment->appointment_date) }}" required>
                        @error('appointment_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-6">
                        <label for="appointment-time" class="form-label">Appointment time</label>
                        <input id="appointment-time" type="time" name="appointment_time"
                            class="form-control @error('appointment_time') is-invalid @enderror"
                            value="{{ old('appointment_time', $appointment->appointment_time) }}" required>
                        @error('appointment_time') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-6">
                        <label for="status" class="form-label">Appointment status</label>
                        <select id="status" name="status" class="form-select @error('status') is-invalid @enderror" required>
                            <option value="pending" {{ old('status', $appointment->status) == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="completed" {{ old('status', $appointment->status) == 'completed' ? 'selected' : '' }}>Completed</option>
                            <option value="cancelled" {{ old('status', $appointment->status) == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                        </select>
                        @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-12">
                        <label for="description" class="form-label">Notes <span class="text-muted fw-normal">(optional)</span></label>
                        <textarea id="description" name="description"
                            class="form-control @error('description') is-invalid @enderror" rows="4"
                            placeholder="Add any useful details for this appointment">{{ old('description', $appointment->description) }}</textarea>
                        @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>
                <div class="d-flex flex-wrap justify-content-end gap-2 border-top mt-4 pt-3">
                    <a href="{{ route('admin.appointments.index') }}" class="btn btn-outline-secondary">Cancel</a>
                    <button type="submit" class="btn btn-primary">Update appointment</button>
                </div>
            </form>
        </div>
    </section>
@endsection
