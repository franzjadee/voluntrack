<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Event Check-in</title>
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
</head>
<body class="d-flex justify-content-center align-items-center vh-100">

    <p>Checking you in… Please wait.</p>
    <form id="checkinForm" action="{{ route('volunteer.attendance.checkin', $event->id) }}" method="POST">
    @csrf
</form>

<script>
document.addEventListener("DOMContentLoaded", function() {
    document.getElementById("checkinForm").submit();
});
</script>

</body>
</html>
