@extends('layouts.user_layout')

@section('title', 'Dashboard')

@section('content')
<!-- Page Title -->
<div class="text-center mb-4">
        <h1 class="fw-bold" style="font-size: 2.5rem; color:rgb(160, 31, 31)">Dashboard</h1>
</div>

<!-- Content -->
<div class="container-fluid">
    <div class="row g-3 m-3">

        <!-- LEFT SIDE - USER SCHEDULES -->
        <div class="col-12 col-md-6 d-flex flex-column" style="height: 700px;">
            <div class="mt-2 mb-3" style="font-size: 40px; font-weight: bold">
                Your Schedule
            </div>
            <div class="overflow-y-auto flex-grow-1" style="max-height: 600px; scrollbar-width: thin;">
                @if($schedules->isEmpty())
                    <div class="alert alert-secondary text-center">
                        You have no assigned schedules yet.
                    </div>
                @else
                    <div class="d-flex flex-column gap-3">
                        @foreach ($schedules as $schedule)
                            <div class="card shadow-sm">
                                <div class="card-body">
                                    <h4 class="card-title text-danger fw-bold">{{ $schedule->title }}</h4>
                                    <p class="card-text mb-1"><strong>Date:</strong> {{ \Carbon\Carbon::parse($schedule->date)->format('F d, Y') }}</p>
                                    <p class="card-text mb-1"><strong>Location:</strong> {{ $schedule->location }}</p>
                                    <p class="card-text mb-1">
                                        <strong>Status:</strong>
                                        <span class="
                                            @if($schedule->computed_status === 'Upcoming') text-primary
                                            @elseif($schedule->computed_status === 'Ongoing') text-success
                                            @else text-secondary
                                            @endif
                                        ">
                                            {{ $schedule->computed_status }}
                                        </span>
                                    </p>
                                    <button class="btn btn-danger btn-sm mt-2 view-details-btn"
                                        data-title="{{ $schedule->title }}"
                                        data-date="{{ \Carbon\Carbon::parse($schedule->date)->format('F d, Y') }}"
                                        data-location="{{ $schedule->location }}"
                                        data-description="{{ $schedule->description }}">
                                        View Details
                                    </button>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        <!-- RIGHT SIDE - EVENT MAP -->
        <div class="col-12 col-md-6">
            <div class="p-3" style="font-size: 40px; font-weight: bold">Event Map</div>
            <div class="card bg-white shadow p-2">
                <div id="map" style="flex:1; min-height: 600px; width: 100%;"></div>
            </div>
        </div>

    </div>
</div>

<!-- Event Details Modal -->
<div class="modal fade" id="eventModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="modalTitle"></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p><strong>Date:</strong> <span id="modalDate"></span></p>
                <p><strong>Location:</strong> <span id="modalLocation"></span></p>
                <hr>
                <p id="modalDescription"></p>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script type="module">
    import { initEventMap } from "{{ asset('js/eventmap.js') }}";
    const events = @json($events);
    initEventMap('map', events);
</script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const modal = new bootstrap.Modal(document.getElementById('eventModal'));

    document.querySelectorAll('.view-details-btn').forEach(button => {
        button.addEventListener('click', function () {
            document.getElementById('modalTitle').textContent = this.dataset.title;
            document.getElementById('modalDate').textContent = this.dataset.date;
            document.getElementById('modalLocation').textContent = this.dataset.location;
            document.getElementById('modalDescription').textContent = this.dataset.description;

            modal.show();
        });
    });
});
</script>
@endpush


