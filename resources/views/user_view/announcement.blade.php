@extends('layouts.user_layout')

@section('title', 'Announcements')

@section('content')

@push('styles')
<style>
.announcement-grid {
    display: flex;
    flex-direction: column;
    gap: 1.5rem;
    max-width: 700px; /* keeps the content centered and not too wide */
    margin: 0 auto;
}

.announcement-card {
    background: #fff;
    border-radius: 16px;
    box-shadow: 0 6px 18px rgba(0, 0, 0, 0.08);
    padding: 1.25rem;
    transition: transform 0.2s ease, box-shadow 0.2s ease;
    display: flex;
    flex-direction: column;
}

.announcement-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.12);
}

.announcement-card header h5 {
    margin: 0;
    font-size: 1.25rem;
    word-break: break-word; /* ensures long titles wrap instead of overflowing */
    overflow-wrap: break-word;
}

.announcement-body {
    color: #333;
    margin-top: 0.5rem;
    margin-bottom: 1rem;
    flex: 1;
    overflow: auto;
}

.announcement-meta {
    font-size: 0.9rem;
    color: #666;
}

.announcement-card footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 0.5rem;
}

.modal-body {
    max-height: 60vh; /* limits modal height to 60% of viewport */
    overflow-y: auto; /* adds vertical scroll if content is too tall */
    word-wrap: break-word; /* ensures long words or links wrap */
}

.modal-dialog {
    max-width: 700px; /* consistent width with cards */
    margin: 1.5rem auto;
}

.modal-header h5 {
    word-break: break-word; /* wrap long titles */
    overflow-wrap: break-word;
}

.modal-footer {
    display: flex;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 0.5rem;
}

@media (max-width: 767px) {
    .top-bar { flex-direction: column; align-items: stretch; }
    .announcement-card footer { flex-direction: column; align-items: flex-start; }
}
</style>
@endpush

  {{-- PAGE HEADER --}}
  <div class="container my-4">
    <div class="text-center mb-4">
        <h1 class="fw-bold" style="font-size: 2.5rem; color:rgb(160, 31, 31)">Announcements</h1>
    </div>

    {{-- Announcement cards grid --}}
    <div class="announcement-grid mb-5">
      @forelse($announcements as $announcement)
  <article class="announcement-card bg-white position-relative">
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
        </div>
    </header>

    <div class="announcement-body mt-2">
        {!! nl2br(e(Str::limit($announcement->content, 200))) !!}
    </div>

    <footer class="d-flex justify-content-between align-items-center mt-3">
        <small class="text-muted">{{ $announcement->created_at->diffForHumans() }}</small>
        <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#announcementModal{{ $announcement->id }}">
            View
        </button>
    </footer>
</article>

<!-- Modal -->
<div class="modal fade" id="announcementModal{{ $announcement->id }}" tabindex="-1" aria-labelledby="announcementLabel{{ $announcement->id }}" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header nv-color text-white">
        <h5 class="modal-title" id="announcementLabel{{ $announcement->id }}">{{ $announcement->title }}</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        {!! nl2br(e($announcement->content)) !!}
      </div>
      <div class="modal-footer">
        <small class="text-muted">{{ $announcement->created_at->format('F d, Y H:i') }}</small>
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>
@empty
<div class="col-12">
  <div class="alert alert-secondary text-center">
    No announcements available.
  </div>
</div>
@endforelse
    </div>

    {{-- Pagination (if enabled) --}}
    @if(method_exists($announcements, 'links'))
      <div class="d-flex justify-content-center">
        {{ $announcements->links() }}
      </div>
    @endif
  </div>

@endsection  
