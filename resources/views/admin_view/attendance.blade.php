<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Voluntrack - Event Attendance</title>

    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
</head>
<body class="bg-color d-flex flex-column" style="background-color: #CED5DB;">

<!-- Toast Container -->
<div id="liveToastWrapper" class="position-fixed" style="top: 95%; left: 90%; transform: translate(-50%, -50%); z-index: 1100;">
    <div id="liveToast" class="toast align-items-center border-0" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="d-flex">
            <div class="toast-body" id="toastMessage"></div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
    </div>
</div>

<!-- Navbar with Back Button -->
<nav class="nv-color navbar navbar-expand-lg">
    <div class="container-fluid">
        <a href="{{ route('admin_schedule') }}" class="navbar-brand text-white" style="font-size: 20px;">
            &larr; Back
        </a>
    </div>
</nav>

<!-- Page Title -->
<div class="container text-center my-3">
    <h1 class="text-center" style="color:rgb(160, 31, 31); font-size: 2rem; font-weight: bold">
        {{ $event->title }} — Attendance
    </h1>
</div>

<!-- Volunteer Table -->
<div class="container mb-5">
    <div class="d-flex justify-content-end mb-2">
        <input type="text" id="volunteerSearch" class="form-control w-50 w-md-25" placeholder="Search Volunteer...">
    </div>

    <div class="card bg-white rounded-2 shadow p-3 overflow-auto">
        <table class="table table-responsive text-center align-middle m-0" style="font-size: 1rem;">
            <thead>
                <tr>
                    <th>Volunteer</th>
                    <th>Status</th>
                    <th>Check-in Time</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($volunteers as $volunteer)
                <tr>
                    <td>{{ $volunteer->first_name }} {{ $volunteer->last_name }}</td>
                    <td>{{ ucfirst($volunteer->pivot->status) }}</td>
                    <td>
                        {{ $volunteer->pivot->check_in_time 
                            ? \Carbon\Carbon::parse($volunteer->pivot->check_in_time)->format('h:i A') 
                            : '—' }}
                    </td>
                    <td>
                        @if($volunteer->pivot->attended)
                            <button class="btn btn-success" disabled>Confirmed</button>
                        @else
                            <form action="{{ route('admin_attendance.confirm', ['event' => $event->id, 'volunteer' => $volunteer->id]) }}" 
                                method="POST">
                                @csrf
                                <button type="submit" class="btn btn-primary">Confirm</button>
                            </form>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- QR Code Modal -->
<div class="modal fade" id="qrCodeModal" tabindex="-1" aria-labelledby="qrCodeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-3 shadow">
            <div class="modal-header nv-color text-white">
                <h5 class="modal-title" id="qrCodeModalLabel">QR Code for {{ $event->title }}</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center">
                <p class="text-muted">Volunteers can scan this QR code to mark attendance.</p>
                <div id="qrCodeContainer" class="d-flex justify-content-center"></div>
            </div>
        </div>
    </div>
</div>

<!-- QR Button & Back Button -->
<div class="container text-center mb-5">
    <button class="btn btn-danger mb-3" data-bs-toggle="modal" data-bs-target="#qrCodeModal">
        Show Event QR Code
    </button>
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    // QR Code generation
    const checkinUrl = "{{ route('volunteer.attendance.token', ['token' => $event->checkin_token]) }}";

    new QRCode(document.getElementById("qrCodeContainer"), {
        text: checkinUrl,
        width: 250,
        height: 250
    });

    // Volunteer search filter
    const searchInput = document.getElementById("volunteerSearch");
    searchInput.addEventListener("keyup", function() {
        const filter = searchInput.value.toLowerCase();
        const rows = document.querySelectorAll("table tbody tr");

        rows.forEach(row => {
            const name = row.cells[0].textContent.toLowerCase();
            row.style.display = name.includes(filter) ? "" : "none";
        });
    });
});
</script>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const toastEl = document.getElementById('liveToast');
    const toastBody = document.getElementById('toastMessage');

    @if(session('success'))
        toastBody.textContent = "{{ session('success') }}";
        toastEl.classList.add('text-bg-success');
        new bootstrap.Toast(toastEl).show();
    @endif

    @if(session('error'))
        toastBody.textContent = "{{ session('error') }}";
        toastEl.classList.add('text-bg-danger');
        new bootstrap.Toast(toastEl).show();
    @endif
});
</script>

</body>
</html>
