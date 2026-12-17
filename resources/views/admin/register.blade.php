<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Registration</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-light">

    <div class="container d-flex justify-content-center align-items-center min-vh-100">
        <div class="card shadow p-4" style="max-width: 450px; width: 100%;">

            <h3 class="text-center mb-2">Create Account</h3>
            <p class="text-muted text-center">Register for your account</p>

            @if($errors->any())
                <div class="alert alert-danger">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('admin.register.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Full Name</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Email Address</label>
                    <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Confirm Password</label>
                    <input type="password" name="password_confirmation" class="form-control" required>
                </div>

                <button type="submit" class="btn btn-primary w-100">
                    Register
                </button>
                <div class="text-center my-3">
                    <span>OR</span>
                </div>
                <a href="{{ route('google.login') }}" class="btn btn-outline-dark w-100">
                    <i class="bi bi-google me-2"></i>
                    Continue with Google
                </a>
                <a href="{{ route('github.login') }}" class="btn btn-outline-dark w-100 mt-2">
                    <i class="bi bi-github me-2"></i>
                    Sign up with GitHub
                </a>
            </form>

            <div class="text-center mt-3">
                Already have an account?
                <a href="{{ route('admin.login') }}">Login</a>
            </div>

        </div>
    </div>

</body>

</html>