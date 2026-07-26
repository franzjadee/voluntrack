@extends('layouts.admin_layout')

@section('title', 'Admin Management')

@section('content')

{{-- Page Header --}}
<div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center mb-3 gap-2">
    <h1 class="fw-bold" style="color:rgb(160, 31, 31)">Admin Management</h1>
    <input type="text" id="searchInput" class="form-control w-sm-25" placeholder="Search users...">
</div>

{{-- User Grid --}}
<div class="row g-3" id="userGrid">
    @forelse($users as $user)
    <div class="col-12 col-sm-6 col-md-4 col-lg-3 user-card" data-name="{{ strtolower($user->first_name.' '.$user->last_name) }}">
        <div class="card h-100 shadow-sm">
            <div class="card-body d-flex flex-column justify-content-between">
                <h5 class="card-title">{{ $user->first_name }} {{ $user->last_name }}</h5>
                <p class="mb-3"><strong>Admin:</strong> {{ $user->admin_status ? 'Yes' : 'No' }}</p>
                <div class="d-flex justify-content-between mt-auto flex-wrap gap-2">
                    <button class="btn btn-sm flex-fill toggleAdminBtn {{ $user->admin_status ? 'btn-danger' : 'btn-warning' }}"
                            data-id="{{ $user->id }}"
                            data-admin_status="{{ $user->admin_status ? 1 : 0 }}"
                            data-bs-toggle="modal" data-bs-target="#toggleAdminModal">
                        {{ $user->admin_status ? 'Revoke Admin' : 'Make Admin' }}
                    </button>
                </div>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12">
        <p class="text-muted text-center">No users found.</p>
    </div>
    @endforelse
</div>

{{-- Toggle Admin Modal --}}
<div class="modal fade" id="toggleAdminModal" tabindex="-1" aria-labelledby="toggleAdminModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <form id="toggleAdminForm" method="POST">
        @csrf
        @method('PATCH')
        <div class="modal-header">
          <h5 class="modal-title" id="toggleAdminModalLabel">Change Admin Permission</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
            <p id="modalUserName"></p>
            <div class="form-check">
                <input class="form-check-input" type="checkbox" name="admin_status" id="adminCheckbox" required>
                <label class="form-check-label" id="adminCheckboxLabel" for="adminCheckbox">
                    Grant Admin Permission
                </label>
            </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn" id="submitBtn">Save Changes</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
    
document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('searchInput');
    const cards = document.querySelectorAll('.user-card');

    // Search functionality
    searchInput.addEventListener('input', function () {
        const term = this.value.toLowerCase();
        cards.forEach(card => {
            const name = card.dataset.name;
            card.style.display = name.includes(term) ? '' : 'none';
        });
    });
    
    const toggleButtons = document.querySelectorAll('.toggleAdminBtn');
    const form = document.getElementById('toggleAdminForm');
    const checkbox = document.getElementById('adminCheckbox');
    const checkboxLabel = document.getElementById('adminCheckboxLabel');
    const modalUserName = document.getElementById('modalUserName');
    const submitBtn = document.getElementById('submitBtn');
    const modalTitle = document.getElementById('toggleAdminModalLabel');

    toggleButtons.forEach(button => {
        button.addEventListener('click', () => {
            const id = button.dataset.id;
            const isAdmin = button.dataset.admin_status === "1";
            const name = button.closest('.card-body').querySelector('.card-title').innerText;

            // Always start unchecked
            checkbox.checked = false;

            // Update modal text
            modalUserName.textContent = `User: ${name}`;
            if (isAdmin) {
                modalTitle.textContent = 'Revoke Admin Permission';
                checkboxLabel.textContent = 'Are you sure you want to revoke Admin permission for this user?';
                submitBtn.className = 'btn btn-danger';
                submitBtn.textContent = 'Confirm';
            } else {
                modalTitle.textContent = 'Grant Admin Permission';
                checkboxLabel.textContent = 'Are you sure you want to grant Admin permission for this user?';
                submitBtn.className = 'btn btn-primary';
                submitBtn.textContent = 'Confirm';
            }

            // Update form action dynamically
            form.action = `/admin/users/${id}/toggle-admin`;
        });
    });
});
</script>

@endsection
