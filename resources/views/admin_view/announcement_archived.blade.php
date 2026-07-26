@extends('layouts.admin_layout')

@section('title', 'Archived Announcements')

@section('content')

<div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
    <h1 class="fw-bold" style="color: rgb(160, 31, 31); font-size: 2.5rem; margin:0;">Archived Announcements</h1>

    <a href="{{ route('admin_announcement') }}" class="btn btn-outline-secondary btn-lg">
        Return to Active Announcements
    </a>
</div>

<!-- Announcement Grid -->
<div class="announcement-grid">
    @forelse($announcements as $announcement)
    <article class="announcement-card bg-white border-secondary position-relative">
        <header>
            <h5>{{ $announcement->title }}</h5>
            <div class="text-muted small mb-2">
                Archived on {{ $announcement->updated_at->format('F d, Y') }}
            </div>
        </header>

        <p>{!! nl2br(e(Str::limit($announcement->content, 200))) !!}</p>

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
    <div class="alert alert-secondary text-center w-100">No archived announcements found.</div>
    @endforelse
</div>

@push('styles')
<style>
.announcement-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
    gap: 1.25rem;
}

.announcement-card {
    border-radius: 12px;
    box-shadow: 0 4px 14px rgba(0,0,0,0.06);
    padding: 1rem;
}
</style>
@endpush

@endsection
