<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Verify OTP</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-light">

    <div class="container d-flex justify-content-center align-items-center min-vh-100">
        <div class="card shadow p-4" style="max-width: 420px; width: 100%;">

            <h3 class="text-center mb-3">Verify Your Email</h3>

            <p class="text-muted text-center">
                Enter the six-digit OTP sent to your registered email .
            </p>

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('admin.otp.verify') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Enter OTP</label>
                    <input type="text" name="otp" class="form-control text-center" maxlength="6" inputmode="numeric"
                        pattern="[0-9]{6}" placeholder="Enter 6-digit OTP" required autofocus>
                </div>

                <button type="submit" class="btn btn-primary w-100">
                    Verify OTP
                </button>
            </form>

        </div>
    </div>

</body>

</html>
