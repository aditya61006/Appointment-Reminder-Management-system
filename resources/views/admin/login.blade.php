<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin login | Appointment Manager</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body {
            background: #f3f6f9;
            color: #1d2b3f;
            min-height: 100vh;
        }

        .login-shell {
            align-items: center;
            display: flex;
            justify-content: center;
            min-height: 100vh;
            padding: 2rem 1rem;
        }

        .login-card {
            background: #fff;
            border: 1px solid #e5eaf0;
            border-radius: 1rem;
            box-shadow: 0 12px 36px rgba(29, 43, 63, .08);
            max-width: 440px;
            width: 100%;
        }

        .login-mark {
            align-items: center;
            background: #356b83;
            border-radius: .75rem;
            color: #fff;
            display: inline-flex;
            font-size: 1.1rem;
            font-weight: 700;
            height: 2.75rem;
            justify-content: center;
            width: 2.75rem;
        }

        .login-card .form-label {
            color: #344256;
            font-size: .9rem;
            font-weight: 600;
        }

        .login-card .form-control {
            border-color: #dce3eb;
            border-radius: .55rem;
            min-height: 2.8rem;
        }

        .login-card .form-control:focus {
            border-color: #80a9ba;
            box-shadow: 0 0 0 .2rem rgba(53, 107, 131, .13);
        }

        .login-card .btn-primary {
            background: #356b83;
            border-color: #356b83;
            border-radius: .55rem;
            font-weight: 600;
            min-height: 2.8rem;
        }

        .login-card .btn-primary:hover {
            background: #2b596e;
            border-color: #2b596e;
        }
    </style>
</head>

<body>
    <main class="login-shell">
        <section class="login-card p-4 p-md-5">
            <div class="text-center mb-4">
                <span class="login-mark mb-3" aria-hidden="true">A</span>
                <h1 class="h3 fw-semibold mb-2">Welcome back</h1>
                <p class="text-secondary mb-0">Sign in to manage appointments and reminders.</p>
            </div>

            @if(session('error'))
                <div class="alert alert-danger" role="alert">{{ session('error') }}</div>
            @endif
            @if($errors->any())
                <div class="alert alert-danger" role="alert">
                    @foreach($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('admin.authenticate') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="email" class="form-label">Email address</label>
                    <input id="email" type="email" name="email"
                        class="form-control @error('email') is-invalid @enderror"
                        value="{{ old('email') }}" placeholder="name@example.com"
                        autocomplete="username" required autofocus>
                    @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="mb-4">
                    <label for="password" class="form-label">Password</label>
                    <input id="password" type="password" name="password"
                        class="form-control @error('password') is-invalid @enderror"
                        placeholder="Enter your password" autocomplete="current-password" required>
                <div class="text-end mb-3">
                            <a href="{{ route('admin.password.request') }}" class="text-decoration-none">
                                Forgot Password?
                            </a>
                </div>
                    @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <button type="submit" class="btn btn-primary w-100">Sign in</button>
                <div class="text-center my-3">
                    <span>OR</span>
                </div>
                <a href="{{ route('google.login') }}" class="btn btn-outline-dark w-100">
                    <i class="bi bi-google me-2"></i>
                    Continue with Google
                </a>
                <a href="{{ route('github.login') }}" class="btn btn-outline-dark w-100 mt-2">
                    <i class="bi bi-github me-2"></i>
                    Sign in with GitHub
                </a>
                <a href="{{ route('microsoft.login') }}" class="btn btn-outline-dark w-100 mb-3">
                    <i class="bi bi-microsoft"></i>
                    Sign in with Microsoft
                </a>
                <div class="text-center mt-3">
                    Don't have an account?
                    <a href="{{ route('admin.register') }}">Register</a>
                </div>
            </form>
        </section>
    </main>
</body>

</html>
