<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Voluntrack - Volunteer Profile</title>

    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body class="bg-color d-flex flex-column" style="background-color: #CED5DB;">

<nav class="nv-color navbar navbar-expand-lg">
    <div class="container-fluid">
        <a class="navbar-brand text-white" href="{{ route('admin_volunteer') }}" style="font-size: 20px;">
            &larr; Back
        </a>
    </div>
</nav>

<div class="ms-3 me-3 mt-5">

    <div class="card bg-white mx-auto p-4" style="max-width: 900px; font-size: 16px;">
        <!-- Profile Header -->
        <div class="d-flex flex-column align-items-center w-100">
            <img class="profile-icon mt-3" src="{{ asset('images/profilepicture.png') }}" alt="profilePicture">
            <div class="mt-3 text-center" id="profile">                  
                <h1 class="fw-bold">{{ $volunteer->first_name }} {{ $volunteer->last_name }}</h1>   
                <h4>{{ $volunteer   ->username }}</h4>
                <h4 class="text-success">Active</h4>
                <h4>Ultimatum: None</h4>
            </div>
        </div>

        <hr class="mx-auto" style="width: 95%"> 

        <!-- Information -->
        <div class="px-4">
            <div class="row mb-3">
                <div class="col d-flex flex-column align-items-start">
                    <h3 class="fw-bold">Information</h3>
                </div>
            </div>

            <div class="row">
                <div class="col d-flex flex-column align-items-start">
                    <h5 class="mb-1"><span class="fw-bold">Phone:</span> {{ $volunteer->phone }}</h5>
                    <h5 class="mb-1"><span class="fw-bold">Email:</span> {{ $volunteer->email }}</h5>
                    <h5 class="mb-1"><span class="fw-bold">Address:</span> {{ $volunteer->address }}</h5>
                </div>

                <div class="col d-flex flex-column align-items-end">
                    <h5 class="mb-1"><span class="fw-bold">Join Date:</span> {{ $volunteer->created_at->format('m/d/Y') }}</h5>
                    <h5 class="mb-1"><span class="fw-bold">Volunteer ID:</span> {{ $volunteer->id }}</h5>
                    <h5 class="mb-1"><span class="fw-bold">Service:</span> {{ $volunteer->service }}</h5>
                </div>
            </div>
        </div>

        <hr class="mx-auto mt-3" style="width: 95%">

        <!-- Currently Assigned Events -->
        <div class="px-4 mt-3">
            <h4 class="fw-bold mb-2">Currently Assigned Events</h4>
        
            @php
                $currentDate = \Carbon\Carbon::now();
                 $currentEvents = $volunteer->events->filter(function($e) use ($currentDate) {
                    $eventEnd = $e->end_date ? \Carbon\Carbon::parse($e->end_date) : \Carbon\Carbon::parse($e->start_date);
                    return $e->pivot->status === 'pending' && $eventEnd->isFuture();
                });
            @endphp
        
            @if($currentEvents->count() > 0)
                <ul class="list-group list-group-flush">
                    @foreach($currentEvents as $event)
                        <li class="list-group-item d-flex justify-content-between align-items-center py-2">
                            <div>
                                <strong>{{ $event->title }}</strong><br>
                                <small>
                                    {{ $event->location }}<br>
                                    {{ \Carbon\Carbon::parse($event->start_date)->format('M d, Y') }}
                                    {{ $event->end_date && $event->end_date != $event->start_date 
                                        ? '– ' . \Carbon\Carbon::parse($event->end_date)->format('M d, Y') : '' }}<br>
                                    {{ $event->start_time }} – {{ $event->end_time }}
                                </small>
                            </div>
                            <span class="badge bg-secondary">Pending</span>
                        </li>
                    @endforeach
                </ul>
            @else
                <p class="text-muted mb-0">No pending events.</p>
            @endif
        </div>

        <hr class="mx-auto mt-3" style="width: 95%">

        <!-- Past Deployments -->
        <div class="px-4 mt-3 text-center">
            <button class="btn btn-danger mb-3" data-bs-toggle="modal" data-bs-target="#pastDeploymentsModal">
                View Past Deployments
            </button>
        </div>

        <div class="modal fade" id="pastDeploymentsModal" tabindex="-1" aria-labelledby="pastDeploymentsLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content rounded-3 shadow">
                    <div class="modal-header nv-color text-white">
                        <h5 class="modal-title" id="pastDeploymentsLabel">Past Deployments</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <table class="table text-center align-middle">
                            <thead>
                                <tr>
                                    <th>Event</th>
                                    <th>Location</th>
                                    <th>Date</th>
                                    <th>Attendance</th>
                                </tr>
                            </thead>
                            <tbody id="pastDeploymentsTableBody">
                                <tr><td colspan="4" class="text-muted">Loading...</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const loadBtn = document.querySelector('[data-bs-target="#pastDeploymentsModal"]');

    loadBtn.addEventListener('click', () => {
        const volunteerId = {{ $volunteer->id }};
        const tbody = document.getElementById('pastDeploymentsTableBody');

        tbody.innerHTML = `<tr><td colspan="4" class="text-muted">Loading...</td></tr>`;

        fetch(`/admin/volunteer/${volunteerId}/past-deployments`)
            .then(res => res.json())
            .then(data => {
                tbody.innerHTML = '';

                if (!Array.isArray(data) || data.length === 0) {
                    tbody.innerHTML = `<tr><td colspan="4" class="text-muted">No past deployments yet.</td></tr>`;
                    return;
                }

                data.forEach(dep => {
    const formattedDate = dep.start_date
        ? new Date(dep.start_date).toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' })
        : 'N/A';

    // 0 = absent, 1 = present
    const status = dep.attended == 1 ? 'present' : 'absent';
    const badgeClass = status === 'present' ? 'bg-primary' : 'bg-danger';
    const badgeText = status.charAt(0).toUpperCase() + status.slice(1);

    tbody.innerHTML += `
        <tr>
            <td>${dep.title}</td>
            <td>${dep.location}</td>
            <td>${formattedDate}</td>
            <td><span class="badge ${badgeClass}">${badgeText}</span></td>
        </tr>
    `;
});
            })
            .catch(() => {
                tbody.innerHTML = `<tr><td colspan="4" class="text-danger">Failed to load deployments.</td></tr>`;
            });
    });
});
</script>


</body>
</html>
