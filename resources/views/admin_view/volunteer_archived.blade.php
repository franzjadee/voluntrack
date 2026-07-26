@extends('layouts.admin_layout')

@section('title', 'Archived Volunteers')

@section('content')

<div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center mb-3 gap-2">
    <h1 class="fw-bold" style="color:rgb(160, 31, 31)">Archived Volunteers</h1>

    <div class="d-flex flex-column flex-sm-row gap-2">
        <a href="{{ route('admin_volunteer') }}" class="btn btn-outline-secondary">
            Return to Active Volunteers
        </a>
        <input type="text" id="searchInput" class="form-control w-sm-25" placeholder="Search volunteers...">
    </div>
</div>

<!-- Volunteer Grid -->
<div class="row g-3" id="volunteerGrid">
    @forelse($volunteers as $user)
    <div class="col-12 col-sm-6 col-md-4 col-lg-3 volunteer-card" data-name="{{ strtolower($user->first_name.' '.$user->last_name) }}">
        <div class="card h-100 shadow-sm">
            <div class="card-body d-flex flex-column justify-content-between">
                <h5 class="card-title">{{ $user->first_name }} {{ $user->last_name }}</h5>
                <p class="mb-1"><strong>Ultimatum:</strong> {{ $user->ultimatum ? 'Yes' : 'No' }}</p>
                <p class="mb-3"><strong>Status:</strong> {{ $user->status ?? 'Active' }}</p>

                <div class="d-flex justify-content-between mt-auto flex-wrap gap-2">
                    <a href="{{ route('admin_volunteer.show', $user->id) }}" class="btn btn-sm btn-primary flex-fill">View</a>

                    <button 
                        class="btn btn-sm btn-success flex-fill"
                        data-bs-toggle="modal"
                        data-bs-target="#reactivateVolunteerModal"
                        data-user-name="{{ $user->first_name }} {{ $user->last_name }}"
                        data-action="{{ route('admin_volunteer.reactivate', $user->id) }}">
                        Reactivate
                    </button>
                </div>
            </div>
        </div>
    </div>
    @empty
        <div class="mt-4">
            <div class="alert alert-secondary d-inline-block">
                No archived volunteers found.
            </div>
        </div>
    @endforelse
</div>

<!-- Reactivate Modal -->
<div class="modal fade" id="reactivateVolunteerModal" tabindex="-1" aria-labelledby="reactivateVolunteerModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <form id="reactivateForm" method="POST">
        @csrf
        <div class="modal-header">
          <h5 class="modal-title" id="reactivateVolunteerModalLabel">Reactivate Volunteer</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
            <p id="reactivateVolunteerName"></p>
            <p>Are you sure you want to reactivate this volunteer?</p>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-success">Yes, Reactivate</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Toast Container -->
<div class="position-fixed" style="top: 95%; left: 90%; transform: translate(-50%, -50%); z-index: 1100;">
    @if(session('success'))
    <div class="toast align-items-center text-bg-success border-0 show" role="alert">
        <div class="d-flex">
            <div class="toast-body">{{ session('success') }}</div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>
    </div>
    @endif

    @if(session('error'))
    <div class="toast align-items-center text-bg-danger border-0 show" role="alert">
        <div class="d-flex">
            <div class="toast-body">{{ session('error') }}</div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>
    </div>
    @endif
</div>

@push('styles')
<style>
.volunteer-card .card {
    border-radius: 12px;
    transition: transform 0.2s, box-shadow 0.2s;
}
.volunteer-card .card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.15);
}

@media (max-width: 576px) {
    #searchInput {
        width: 100% !important;
        margin-top: 10px;
    }
}
</style>
@endpush

@push('scripts')
<script>
const searchInput = document.getElementById('searchInput');
const cards = document.querySelectorAll('.volunteer-card');

searchInput.addEventListener('input', function () {
    const term = this.value.toLowerCase();
    cards.forEach(card => {
        const name = card.dataset.name;
        card.style.display = name.includes(term) ? '' : 'none';
    });
});

// Reactivate Modal Setup
const modal = document.getElementById('reactivateVolunteerModal');
const form = document.getElementById('reactivateForm');
const nameField = document.getElementById('reactivateVolunteerName');

modal.addEventListener('show.bs.modal', event => {
    const button = event.relatedTarget;
    const userName = button.getAttribute('data-user-name');
    const action = button.getAttribute('data-action');

    nameField.textContent = `Volunteer: ${userName}`;
    form.action = action;
});

document.querySelectorAll('.toast').forEach(toastEl => {
    const toast = new bootstrap.Toast(toastEl, { delay: 3500 });
    toast.show();
});
</script>
@endpush

@endsection
