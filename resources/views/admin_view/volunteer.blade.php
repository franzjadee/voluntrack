@extends('layouts.admin_layout')

@section('title', 'Volunteer')

@section('content')

<style>
    .custom-header th {
    background-color: rgb(160, 31, 31) !important;
    color: white !important;
}

    #volunteerTable {
        table-layout: fixed; /* fixes column widths */
        width: 100%;          /* ensures table takes full width */
    }
    #volunteerTable th, #volunteerTable td {
        word-wrap: break-word; /* optional: avoid overflow */
    }
</style>

<!-- Toast Container -->
<div class="position-fixed" style="top: 95%; left: 90%; transform: translate(-50%, -50%); z-index: 1100;">
    @if(session('success'))
    <div class="toast align-items-center text-bg-success border-0 show" role="alert">
        <div class="d-flex">
            <div class="toast-body">{{ session('success') }}</div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto"
                    data-bs-dismiss="toast"></button>
        </div>
    </div>
    @endif

    @if(session('error'))
    <div class="toast align-items-center text-bg-danger border-0 show" role="alert">
        <div class="d-flex">
            <div class="toast-body">{{ session('error') }}</div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto"
                    data-bs-dismiss="toast"></button>
        </div>
    </div>
    @endif
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const toastElList = [].slice.call(document.querySelectorAll('.toast'));
    toastElList.map(function (toastEl) {
        const toast = new bootstrap.Toast(toastEl, { delay: 4000 });
        toast.show();
    });
});
</script>

{{-- Page Header --}}
<div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center mb-3 gap-2">
    <h1 class="fw-bold" style="color:rgb(160, 31, 31)">Volunteer Management</h1>
    <div class="d-flex flex-column flex-sm-row gap-2">
        <a href="{{ route('admin_volunteer.archived') }}" class="btn btn-outline-secondary">
                Archived Volunteers
        </a>
        <form method="GET" action="{{ route('admin_volunteer') }}" id="searchForm" class="d-flex flex-column flex-sm-row gap-2">
            <input type="text" name="search" id="searchInput" value="{{ request('search') }}" class="form-control w-sm-25"
                placeholder="Search volunteers">
        </form>
    </div>
</div>

{{-- Volunteer Table --}}
    <div class="rounded shadow-lg overflow-hidden">
        <table class="table table-hover align-middle mb-0" id="volunteerTable">
            <thead class="custom-header">
                <tr>
                    <th class="text-white" scope="col">#</th>
                    <th class="text-white" scope="col">Full Name</th>
                    <th class="text-white" scope="col">Ultimatum</th>
                    <th class="text-white" scope="col">Status</th>
                    <th class="text-white text-center" scope="col">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($volunteers as $index => $user)
                <tr data-name="{{ strtolower($user->first_name.' '.$user->last_name) }}">
                    <td>{{ $volunteers->firstItem() + $index }}</td>
                    <td>{{ $user->first_name }} {{ $user->last_name }}</td>
                    <td>{{ $user->ultimatum ? 'Yes' : 'No' }}</td>
                    <td>{{ $user->status ?? 'Active' }}</td>
                    <td class="text-center">
                        <div class="d-flex justify-content-center flex-wrap gap-2">
                            <a href="{{ route('admin_volunteer.show', $user->id) }}" class="btn btn-sm btn-primary">View</a>
                            <button class="btn btn-sm btn-warning editBtn"
                                data-id="{{ $user->id }}"
                                data-ultimatum="{{ $user->ultimatum }}"
                                data-status="{{ $user->status ?? 'Active' }}"
                                data-bs-toggle="modal" data-bs-target="#editModal">
                                Edit
                            </button>
                            @if($user->status === 'Inactive' && $user->ultimatum)
                            <form action="{{ route('admin_volunteer.archive', $user->id) }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-danger">Archive</button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center text-muted">No volunteers found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

{{-- Pagination --}}
<div class="d-flex justify-content-center mt-3">
    {{ $volunteers->links('pagination::bootstrap-5') }}
</div>

{{-- Edit Modal --}}
<div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <form id="editForm" method="POST">@csrf
        <div class="modal-header">
          <h5 class="modal-title" id="editModalLabel">Edit Volunteer</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
            <div class="mb-3">
                <label class="form-label">Ultimatum</label>
                <select id="ultimatumSelect" name="ultimatum" class="form-select" required>
                    <option value="1">Yes</option>
                    <option value="0">No</option>
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label">Status</label>
                <select id="statusSelect" name="status" class="form-select" required>
                    <option value="Active">Active</option>
                    <option value="Inactive">Inactive</option>
                </select>
            </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-primary">Save Changes</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    // Toasts
    const toastElList = [].slice.call(document.querySelectorAll('.toast'));
    toastElList.map(function (toastEl) {
        const toast = new bootstrap.Toast(toastEl, { delay: 4000 });
        toast.show();
    });

    // Auto-submit search
    const searchInput = document.getElementById('searchInput');
    const volunteerTableBody = document.querySelector('#volunteerTable tbody');
    let typingTimer;
    const delay = 50;

    searchInput.addEventListener('keyup', function() {
        clearTimeout(typingTimer);
        typingTimer = setTimeout(() => {
            const term = this.value;

            fetch(`/admin/volunteers/search?search=${term}`)
                .then(response => response.text())
                .then(data => {
                    volunteerTableBody.innerHTML = data;

                    // Rebind the edit buttons after AJAX refresh
                    const editButtons = document.querySelectorAll('.editBtn');
                    editButtons.forEach(button => {
                        button.addEventListener('click', () => {
                            const id = button.dataset.id;
                            const ultimatum = button.dataset.ultimatum;
                            const status = button.dataset.status;

                            document.getElementById('ultimatumSelect').value = ultimatum;
                            document.getElementById('statusSelect').value = status;
                            document.getElementById('editForm').action = `/admin/volunteers/${id}/update`;
                        });
                    });
                });
        }, delay);
    });

    // Edit modal logic
    const editButtons = document.querySelectorAll('.editBtn');
    const form = document.getElementById('editForm');
    const ultimatumField = document.getElementById('ultimatumSelect');
    const statusField = document.getElementById('statusSelect');

    editButtons.forEach(button => {
        button.addEventListener('click', () => {
            const id = button.dataset.id;
            const ultimatum = button.dataset.ultimatum;
            const status = button.dataset.status;

            ultimatumField.value = ultimatum;
            statusField.value = status;

            form.action = `/admin/volunteers/${id}/update`;
        });
    });
});
</script>

@endsection
