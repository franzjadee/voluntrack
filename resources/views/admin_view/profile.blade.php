@extends('layouts.admin_layout')

@section('title', 'Profile')

@push('styles')
<style>
.profile-card {
    max-width: 900px;
    width: 100%;
    margin: auto;
    min-height: 500px;
    font-size: 1rem;
    border-radius: 0.5rem;
}
.profile-card .profile-icon {
    width: 150px;
    height: 150px;
    object-fit: cover;
    border-radius: 50%;
}

.modal {
    overflow-y: auto;
    z-index: 1060 !important;
}

.modal-backdrop {
    z-index: 1050 !important;
}

/* Adjust font sizes on mobile */
@media (max-width: 576px) {
    .modal-dialog {
        max-width: 95%;   /* modal takes up almost full width */
        margin: 1rem auto; 
        transform: none;  /* disables vertical centering */
    }
    
#pastDeploymentsModal {
    position: fixed;  /* not fixed anymore */
    top: 50%; 
    left: 50%;
    transform: translate(-50%, -50%);
    width: 90%;          /* adjust to taste */
    max-width: 800px;
    z-index: 1055;
    display: none;       /* hidden by default */
}

/* Show modal when bootstrap adds 'show' */
#pastDeploymentsModal.show {
    display: block;
}

/* Optional: backdrop inside the card */
#pastDeploymentsModal::backdrop {
    background-color: rgba(0, 0, 0, 0.5);
}
}

</style>
@endpush

@section('content')
<div class="ms-3 me-3 mt-5">

    <div class="card bg-white mx-auto p-4 profile-card">
        <!-- Profile Header -->
        <div class="d-flex flex-column align-items-center w-100 text-center">
            <img class="profile-icon mt-3 mb-3" src="{{ asset('images/profilepicture.png') }}" alt="profilePicture">
            <div id="profile">                  
                <h1 class="fw-bold">{{ $currentUser->first_name }} {{ $currentUser->last_name }}</h1>   
                <h4>{{ $currentUser->username }}</h4>
                <h4 class="text-danger">Admin</h4>
            </div>
        </div>

        <hr class="mx-auto my-3" style="width: 95%;"> 

        <!-- Information -->
        <div class="px-2 px-md-4">
            <div class="row mb-3">
                <div class="col-12 col-md-6 d-flex flex-column align-items-start mb-3 mb-md-0">
                    <h3 class="fw-bold">Information</h3>
                </div>
                <div class="col-12 col-md-6 d-flex flex-column align-items-start align-items-md-end">
                    <a href="{{ route('admin_profile.edit') }}" class="btn btn-warning">Edit</a>
                </div>
            </div>

            <div class="row">
                <div class="col-12 col-md-6 d-flex flex-column align-items-start mb-3 mb-md-0">
                    <h5 class="mb-1"><span class="fw-bold">Phone:</span> {{ $currentUser->phone }}</h5>
                    <h5 class="mb-1"><span class="fw-bold">Email:</span> {{ $currentUser->email }}</h5>
                    <h5 class="mb-1"><span class="fw-bold">Address:</span> {{ $currentUser->address }}</h5>
                </div>

                <div class="col-12 col-md-6 d-flex flex-column align-items-start align-items-md-end">
                    <h5 class="mb-1"><span class="fw-bold">Join Date:</span> {{ $currentUser->created_at->format('m/d/Y') }}</h5>
                    <h5 class="mb-1"><span class="fw-bold">Volunteer ID:</span> {{ $currentUser->id }}</h5>
                    <h5 class="mb-1"><span class="fw-bold">Service:</span> {{ $currentUser->service }}</h5>
                </div>
            </div>
        </div>

        <hr class="mx-auto my-3" style="width: 95%;"> 

        <!-- Currently Assigned Events -->
        <div class="px-2 px-md-4 mt-3">
            <h4 class="fw-bold mb-2">Currently Assigned Events</h4>
        
            @php
                $currentEvents = $currentUser->events->filter(fn($e) => $e->pivot->status === 'pending');
            @endphp
        
            @if($currentEvents->count() > 0)
                <ul class="list-group list-group-flush">
                    @foreach($currentEvents as $event)
                        <li class="list-group-item d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center py-2">
                            <div class="mb-2 mb-md-0">
                                <strong>{{ $event->title }}</strong><br>
                                <small>
                                    {{ $event->location }}<br>
                                    {{ \Carbon\Carbon::parse($event->start_date)->format('M d, Y') }}
                                    {{ $event->end_date && $event->end_date != $event->start_date 
                                        ? '– ' . \Carbon\Carbon::parse($event->end_date)->format('M d, Y') : '' }}<br>
                                    {{ \Carbon\Carbon::parse($event->start_time)->format('h:i A') ?? 'N/A' }}
                                     – 
                                    {{ \Carbon\Carbon::parse($event->end_time)->format('h:i A') ?? 'N/A' }}
                                </small>
                            </div>
                            <span class="badge bg-secondary mt-2 mt-md-0">{{ ucfirst($event->pivot->status) }}</span>
                        </li>
                    @endforeach
                </ul>
            @else
                <p class="text-muted mb-0">No pending events.</p>
            @endif
        </div>

        <hr class="mx-auto my-3" style="width: 95%;"> 

        <!-- Past Deployments -->
        <div class="px-2 px-md-4 mt-3 text-center">
            <button class="btn btn-danger mb-3" data-bs-toggle="modal" data-bs-target="#pastDeploymentsModal" id="loadDeployments">
                View Past Deployments
            </button>
        </div>

        <div class="modal fade" id="pastDeploymentsModal" tabindex="-1" aria-labelledby="pastDeploymentsLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
                <div class="modal-content rounded-3 shadow">
                    <div class="modal-header nv-color text-white">
                        <h5 class="modal-title" id="pastDeploymentsLabel">Past Deployments</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="table-responsive">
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

    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const btn = document.getElementById('loadDeployments');

    btn.addEventListener('click', () => {
        fetch('{{ route('admin.pastDeployments') }}')
            .then(res => res.json())
            .then(data => {
                const tbody = document.getElementById('pastDeploymentsTableBody');
                tbody.innerHTML = '';

                // Convert object with numeric keys to array
                const events = Object.values(data);

                if (events.length === 0) {
                    tbody.innerHTML = `<tr><td colspan="4" class="text-muted">No past deployments yet.</td></tr>`;
                    return;
                }

                events.forEach(dep => {
                    const formattedDate = dep.start_date
                        ? new Date(dep.start_date).toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' })
                        : 'N/A';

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
            .catch(err => {
                console.error('Fetch error:', err);
                document.getElementById('pastDeploymentsTableBody').innerHTML =
                    `<tr><td colspan="4" class="text-danger">Failed to load deployments.</td></tr>`;
            });
    });
});
</script>
@endpush
