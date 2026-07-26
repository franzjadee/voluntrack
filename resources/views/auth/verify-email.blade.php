<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verify Your Email - Voluntrack</title>
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body class="bg-color d-flex flex-column">

<div class="container mt-5" style="max-width: 600px;">
    <div class="card shadow p-4 text-center">
        <h2 class="fw-bold mb-3">Verify Your Email</h2>

        @if(session('status') == 'verification-link-sent')
            <div class="alert alert-success">
                A new verification link has been sent to your email.
            </div>
        @endif

        <p class="mb-3">
            Before proceeding, please check your email for a verification link.
            If you did not receive the email, you can request another one below.
        </p>

        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <button type="submit" class="btn btn-danger mb-3">Resend Verification Email</button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn btn-secondary">Logout</button>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
