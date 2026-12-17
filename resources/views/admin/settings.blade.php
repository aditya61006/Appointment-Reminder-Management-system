@extends('admin.layouts.app')

@section('content')

    <div class="container-fluid">
        <h2>Settings</h2>
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <div class="card-body">
            <p><strong>Name:</strong> {{ $admin->name }}</p>
            <p><strong>Email:</strong> {{ $admin->email }}</p>
        </div>

        <div class="card-body">

            <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-3 text-center">

                    @if($admin->avatar)
                        <img src="{{ asset('storage/' . $admin->avatar) }}" alt="Profile Picture" class="rounded-circle mb-2"
                            width="120" height="120" style="object-fit: cover;">
                    @else
                        <img src="https://ui-avatars.com/api/?name={{ urlencode($admin->name) }}" alt="Default Profile Picture"
                            class="rounded-circle mb-2" width="120" height="120">
                    @endif

                </div>

                <div class="mb-3">
                    <label class="form-label">Profile Picture</label>

                    <input type="file" name="avatar" class="form-control" accept="image/png,image/jpeg,image/webp">

                    @error('avatar')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror

                    <small class="text-muted">
                        Maximum size: 2 MB. JPG, PNG or WebP.
                    </small>
                </div>      

                <div class="mb-3">
                    <label class="form-label">Admin Name</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name', $admin->name) }}">

                    @error('name')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Admin Email</label>
                    <input type="email" name="email" class="form-control" value="{{ old('email', $admin->email) }}">

                    @error('email')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary">
                    Update Profile
                </button>
            </form>

        </div>

        <div class="card mt-4">
            <div class="card-header">
                Change Password
            </div>

            <div class="card-body">
                <form action="{{ route('admin.settings.password') }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label">Current Password</label>
                        <input type="password" name="current_password" class="form-control">
                        @error('current_password')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">New Password</label>
                        <input type="password" name="password" class="form-control">
                        @error('password')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Confirm New Password</label>
                        <input type="password" name="password_confirmation" class="form-control">
                    </div>

                    <button type="submit" class="btn btn-primary">
                        Change Password
                    </button>
                </form>
            </div>
        </div>
            <hr class="my-4">

            <div class="mt-4">
                <h5 class="text-danger">Delete Account</h5>
                <p class="text-muted">
                    Permanently delete your admin account and profile information.
                    This action cannot be undone.
                </p>
            </div>

            <form action="{{ route('admin.profile.delete') }}" method="POST"
                onsubmit="return confirm('Are you sure you want to permanently delete your profile?');">

                @csrf
                @method('DELETE')

                <button type="submit" class="btn btn-danger">
                    Delete My Profile
                </button>
            </form>
    </div>

@endsection