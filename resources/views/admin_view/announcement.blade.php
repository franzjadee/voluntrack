@extends('layouts.admin_layout')

@section('title', 'Announcements')

@section('content')

@include('layouts.alert')

@push('styles')
<style>
/* Small visual polish for announcements */
.announcement-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
  gap: 1.25rem;
  align-items: start;
}

.announcement-card {
  border-radius: 12px;
  box-shadow: 0 4px 14px rgba(0,0,0,0.06);
  padding: 1rem;
  height: 100%;
  display: flex;
  flex-direction: column;
  justify-content: space-between;
  overflow-wrap: break-word; /* only break really long words */
}

/* Scrollable title */
.announcement-card h5 {
  margin-bottom: 0.5rem;
  overflow-wrap: anywhere;
  max-height: 3rem; 
  overflow-y: auto;
}

/* Scrollable content */
.announcement-body {
  color: #333;
  margin-top: 0.5rem;
  margin-bottom: 1rem;
  flex: 1;
  max-height: 150px; 
  overflow-y: auto;
  padding-right: 0.25rem;
}

.announcement-meta {
  font-size: 0.9rem;
  color: #666;
}

.card-actions {
  display:flex;
  gap:0.5rem;
  justify-content: flex-end;
  margin-top: 0.5rem;
}

.top-bar {
  display:flex;
  justify-content: space-between;
  align-items: center;
  gap: 1rem;
  margin-bottom: 1rem;
}

@media (max-width: 767px) {
  .top-bar { flex-direction: column; align-items: stretch; }
}

/* Modal fixes */
.modal-body {
  max-height: 60vh; /* limits height of modal content */
  overflow-y: auto;
  word-break: break-word;
}
</style>
@endpush

  <div id="liveToastWrapper" class="position-fixed" style="top: 95%; left: 90%; transform: translate(-50%, -50%); z-index: 1100;">
    <div id="liveToast" class="toast align-items-center text-white bg-success border-0" role="alert" aria-live="assertive" aria-atomic="true">
      <div class="d-flex">
        <div class="toast-body" id="toastMessage">
          @if(session('success'))
          <script>
              document.addEventListener('DOMContentLoaded', () => showToast("{{ session('success') }}", 'success'));
          </script>
          @endif

          @if(session('error'))
          <script>
              document.addEventListener('DOMContentLoaded', () => showToast("{{ session('error') }}", 'error'));
          </script>
          @endif
        </div>
        <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
      </div>
    </div>
  </div>

  <div class="container my-4">
  <div class="top-bar">
     <h1 class="fw-bold" style="color:rgb(160, 31, 31)">Announcements</h1>
  
    <div class="d-flex flex-wrap gap-2">
      @if(request()->routeIs('admin_announcement'))
        <a href="{{ route('admin_announcement.archived') }}" class="btn btn-outline-secondary btn-lg">
          Archived Announcements
        </a>
      @else
        <a href="{{ route('admin_announcement') }}" class="btn btn-outline-secondary btn-lg">
          Return to Active Announcements
        </a>
      @endif
  
      <button class="btn btn-danger btn-lg" data-bs-toggle="modal" data-bs-target="#createAnnouncementModal">
        + Create Announcement
      </button>
    </div>
  </div>


    <!-- Announcement cards grid -->
    <div class="announcement-grid mb-5">
      @forelse($announcements as $announcement)
        <article class="announcement-card bg-white">
          <header>
            <div class="d-flex justify-content-between align-items-start gap-2">
              <div>
                <h5 style="margin:0;">{{ $announcement->title }}</h5>
                <div class="announcement-meta">
                  {{ $announcement->created_at->format('F d, Y') }} •
                  <span class="{{ $announcement->active ? 'text-success' : 'text-muted' }}">
                    {{ $announcement->active ? 'Active' : 'Archived' }}
                  </span>
                </div>
              </div>

              <div class="ms-auto text-end">
                <!-- Actions -->
                <div class="card-actions">
                  <button class="btn btn-sm btn-primary" 
                          data-bs-toggle="modal" data-bs-target="#editAnnouncementModal"
                          data-id="{{ $announcement->id }}"
                          data-title="{{ e($announcement->title) }}"
                          data-content="{{ e($announcement->content) }}">
                    Edit
                  </button>

                    <form id="archiveForm-{{ $announcement->id }}"
                            action="{{ route('admin_announcement.archive', $announcement->id) }}"
                            method="POST" class="d-inline">
                        @csrf
                        <button type="button" class="btn btn-sm btn-warning text-white"
                                onclick="showConfirmModal('Archive this announcement?', () => document.getElementById('archiveForm-{{ $announcement->id }}').submit())">
                            Archive
                        </button>
                    </form>
                </div>
              </div>
            </div>
          </header>

          <div class="announcement-body mt-2">
            {!! nl2br(e(Str::limit($announcement->content, 500))) !!}
          </div>

          <footer class="d-flex justify-content-between align-items-center mt-3">
            <small class="text-muted">{{ $announcement->created_at->diffForHumans() }}</small>
          </footer>
        </article>
      @empty
        <div class="col-12">
          <div class="alert alert-secondary text-center">No announcements yet.</div>
        </div>
      @endforelse
    </div>

    <!-- Pagination (if you have it) -->
    @if(method_exists($announcements, 'links'))
      <div class="d-flex justify-content-center">
        {{ $announcements->links() }}
      </div>
    @endif
  </div>

  {{-- CREATE ANNOUNCEMENT MODAL --}}
  <div class="modal fade" id="createAnnouncementModal" tabindex="-1" aria-labelledby="createAnnouncementLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
      <div class="modal-content">
        <form method="POST" action="{{ route('admin_announcement.store') }}">
          @csrf
          <div class="modal-header">
            <h5 class="modal-title" id="createAnnouncementLabel">Create Announcement</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>

          <div class="modal-body">
            <div class="mb-3">
              <label for="createTitle" class="form-label fw-bold">Title</label>
              <input type="text" id="createTitle" name="title" class="form-control" required maxlength="255">
            </div>

            <div class="mb-3">
              <label for="createContent" class="form-label fw-bold">Announcement</label>
              <textarea id="createContent" name="content" class="form-control" rows="8" required></textarea>
            </div>
          </div>

          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" class="btn btn-danger">Post Announcement</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  {{-- EDIT ANNOUNCEMENT MODAL --}}
  <div class="modal fade" id="editAnnouncementModal" tabindex="-1" aria-labelledby="editAnnouncementLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
      <div class="modal-content">
        <form id="editAnnouncementForm" method="POST" action="">
          @csrf
          <div class="modal-header">
            <h5 class="modal-title" id="editAnnouncementLabel">Edit Announcement</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>

          <div class="modal-body">
            <div class="mb-3">
              <label for="editTitle" class="form-label fw-bold">Title</label>
              <input type="text" id="editTitle" name="title" class="form-control" required maxlength="255">
            </div>

            <div class="mb-3">
              <label for="editContent" class="form-label fw-bold">Announcement</label>
              <textarea id="editContent" name="content" class="form-control" rows="8" required></textarea>
            </div>
          </div>

          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
            <!-- form action will be set dynamically in JS -->
            <button type="submit" class="btn btn-success">Save Changes</button>
          </div>
        </form>
      </div>
    </div>
  </div>
  
  @endsection

@push('scripts')
  <script>
    document.addEventListener('DOMContentLoaded', function () {
      // Edit modal: prefill fields & set form action
      const editModal = document.getElementById('editAnnouncementModal');
      const editForm = document.getElementById('editAnnouncementForm');
      const editTitle = document.getElementById('editTitle');
      const editContent = document.getElementById('editContent');

      editModal.addEventListener('show.bs.modal', function (event) {
        const button = event.relatedTarget;
        const id = button.getAttribute('data-id');
        const title = button.getAttribute('data-title') || '';
        const content = button.getAttribute('data-content') || '';

        // Set form action to your update route pattern
        editForm.action = `/admin/announcements/${id}/update`;
        editTitle.value = title;
        editContent.value = content;
      });

      // Optional: focus the first field when create modal opens
      const createModal = document.getElementById('createAnnouncementModal');
      createModal.addEventListener('shown.bs.modal', function () {
        document.getElementById('createTitle').focus();
      });

      // Keyboard-conscious: submit form on Ctrl+Enter inside modals
      [editContent, document.getElementById('createContent')].forEach(el => {
        if (!el) return;
        el.addEventListener('keydown', function (e) {
          if (e.ctrlKey && e.key === 'Enter') {
            e.preventDefault();
            el.closest('form').submit();
          }
        });
      });
    });
  </script>

  <script>
  function showToast(message, type = 'success') {
    const toastEl = document.getElementById('liveToast');
    const toastBody = document.getElementById('toastMessage');
    toastBody.textContent = message;

    // Change color depending on type
    toastEl.classList.remove('bg-success', 'bg-danger', 'bg-warning');
    if (type === 'error') toastEl.classList.add('bg-danger');
    else if (type === 'warning') toastEl.classList.add('bg-warning');
    else toastEl.classList.add('bg-success');

    const toast = new bootstrap.Toast(toastEl);
    toast.show();
  }
  </script>
@endpush