<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Account Archived</title>
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

</head>
<body class="d-flex justify-content-center align-items-center vh-100 bg-light">

<div class="card shadow p-4 text-center" style="width: 400px;">
    <h3 class="text-danger fw-bold">Account Archived</h3>
    <p class="mt-3">Your account has been archived and you can no longer access the system.</p>
    <p>Please contact your Red Cross administrator for assistance.</p>

    <a href="{{ route('login.form') }}" class="btn btn-danger mt-3">Back to Login</a>
</div>

</body>
</html>
