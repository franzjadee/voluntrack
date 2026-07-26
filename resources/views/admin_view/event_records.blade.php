@extends('layouts.admin_layout')

@section('title', 'Event Records')

@push('styles')
<style>
.custom-header th {
    background-color: rgb(160, 31, 31) !important;
    color: white !important;
}

#recordsTable {
    table-layout: auto; /* allow flexibility for mobile */
    width: 100%;
}

#recordsTable td {
    word-wrap: break-word;
}

#recordsTable thead th {
    position: sticky;
    top: 0;
    z-index: 100;
    background-color: rgb(160, 31, 31); 
    color: white;
}

#recordsTable tbody tr {
    height: 60px; 
}

/* Mobile adjustments */
@media (max-width: 575.98px) {
    #recordsTable td, #recordsTable th {
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        font-size: 0.85rem;
    }
}


@media (min-width: 768px) { /* applies on tablets+ */
    #recordsTable th:nth-child(1) { width: 10%; } /* Title */
    #recordsTable th:nth-child(2) { width: 10%; } /* Service */
    #recordsTable th:nth-child(3) { width: 12%; } /* Schedule */
    #recordsTable th:nth-child(4) { width: auto; } /* Location flexible */
    #recordsTable th:nth-child(5) { width: 10%; } /* Volunteers */
    #recordsTable th:nth-child(6) { width: 10%; } /* View Volunteers */
    #recordsTable th:nth-child(7) { width: 10%; } /* Attendance */
    #recordsTable th:nth-child(8) { width: 10%; } /* Action */
}
</style>
@endpush

@section('content')
<div class="container mt-4">

      {{-- Page Header --}}
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center mb-3 gap-2">
        <h1 class="fw-bold" style="color:rgb(160, 31, 31)">Event Records</h1>
        <div class="d-flex flex-column flex-sm-row gap-2">
            <div class="d-flex gap-2">
                <a href="{{ route('admin_schedule') }}" class="btn btn-danger">
                    Schedule
                </a>
                <a href="{{ route('admin_archived_events') }}" class="btn btn-secondary">
                    View Archived Events
                </a>
                <select id="filterService" class="form-select" style="width:200px;">
                    <option value="">All Services</option>
                    <option value="Health">Health</option>
                    <option value="Blood">Blood</option>
                    <option value="Safety">Safety</option>
                </select>
            </div>
        </div>
    </div>

    <div class="table-responsive rounded shadow-lg" style="background-color: white; min-height: 640px;">
        <table class="table table-hover align-middle mb-0 text-center" id="recordsTable">
            <thead class="custom-header">
                <tr>
                    <th>Title</th>
                    <th>Service</th>
                    <th>Schedule</th>
                    <th>Location</th>
                    <th>Attendees</th>
                    <th>Absentees</th>
                    <th>View</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
            @forelse($events as $event)
                @php
                    $attended = $event->volunteers->where('pivot.attended', true);
                    $absent = $event->volunteers->where('pivot.attended', false);
                @endphp
                <tr>
                    <td>{{ $event->title }}</td>
                    <td>{{ $event->service }}</td>
                    <td>
                        {{ \Carbon\Carbon::parse($event->start_date)->format('M d, Y') }}
                        {{ $event->end_date && $event->end_date != $event->start_date ? '– ' . \Carbon\Carbon::parse($event->end_date)->format('M d, Y') : '' }}<br>
                        <small>{{ $event->start_time }} – {{ $event->end_time }}</small>
                    </td>
                    <td>{{ $event->location }}</td>
                    <td>{{ $attended->count() }}</td>
                    <td>{{ $absent->count() }}</td>
                    <td>
                        <button class="btn btn-sm btn-info text-white" data-bs-toggle="modal" data-bs-target="#eventVolunteersModal{{ $event->id }}">
                            View
                        </button>
                    </td>
                   <td>
                        <div class="d-inline-flex align-items-center gap-2 flex-nowrap">
                           <a href="{{ route('admin_schedule.records_pdf', $event->id) }}" class="btn btn-sm btn-warning" style="font-size: 9px">
                                Download PDF
                            </a>
                    
                            <button 
                                class="btn btn-sm btn-danger"
                                data-bs-toggle="modal" 
                                data-bs-target="#archiveModal"
                                data-event-id="{{ $event->id }}"
                                data-event-title="{{ $event->title }}">
                                Archive
                            </button>
                    </div>
                    </td>
                </tr>

                {{-- Modal for Volunteer Details --}}
                <div class="modal fade" id="eventVolunteersModal{{ $event->id }}" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered modal-lg">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">{{ $event->title }} Volunteers</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <h6>Attended</h6>
                                @if($attended->count())
                                    <ul class="list-group mb-3">
                                        @foreach($attended as $vol)
                                            <li class="list-group-item">{{ $vol->first_name }} {{ $vol->last_name }} ({{ $vol->service }})</li>
                                        @endforeach
                                    </ul>
                                @else
                                    <p class="text-muted">No volunteers attended.</p>
                                @endif

                                <h6>Absent</h6>
                                @if($absent->count())
                                    <ul class="list-group">
                                        @foreach($absent as $vol)
                                            <li class="list-group-item">{{ $vol->first_name }} {{ $vol->last_name }} ({{ $vol->service }})</li>
                                        @endforeach
                                    </ul>
                                @else
                                    <p class="text-muted">No volunteers were absent.</p>
                                @endif
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            </div>
                        </div>
                    </div>
                </div>

            @empty
                <tr>
                    <td colspan="8" class="text-center text-muted">No event records found.</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <div id="paginationWrapper" class="d-flex justify-content-between align-items-center mt-3">
        <button id="prevPage" class="btn btn-danger btn-sm">Prev</button>
        <span id="pageInfo" class="mx-2"></span>
        <button id="nextPage" class="btn btn-danger btn-sm">Next</button>
    </div>

    <!-- Archive Confirmation Modal -->
    <div class="modal fade" id="archiveModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form id="archiveForm" method="POST">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title">Archive Event</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <p>Are you sure you want to archive <strong id="eventTitle"></strong>?</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-danger">Archive</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Toast Container -->
    @if(session('success'))
    <div id="liveToastWrapper" class="position-fixed" style="top: 95%; left: 90%; transform: translate(-50%, -50%); z-index: 1100;">
        <div id="liveToast" class="toast align-items-center text-white bg-success border-0" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="d-flex">
                <div class="toast-body" id="toastMessage">
                    {{ session('success') }}
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
        </div>
    </div>
    @endif

</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    var archiveModal = document.getElementById('archiveModal');
    var eventTitleEl = document.getElementById('eventTitle');
    var archiveForm = document.getElementById('archiveForm');

    // Set modal title and form action dynamically
    archiveModal.addEventListener('show.bs.modal', function (event) {
        var button = event.relatedTarget;
        var eventId = button.getAttribute('data-event-id');
        var eventTitle = button.getAttribute('data-event-title');

        eventTitleEl.textContent = eventTitle;
        archiveForm.action = `/admin/schedule/${eventId}/archive`; // POST route
    });

    // Show toast if it exists
    var toastEl = document.getElementById('liveToast');
    if(toastEl) {
        var toast = new bootstrap.Toast(toastEl);
        toast.show();
    }
});
</script>

<script>
document.addEventListener('DOMContentLoaded', function() {

    // -------------------------------
    // 1. Pagination & Service Filter
    // -------------------------------
    const rowsPerPage = 9;
    let currentPage = 1;

    const tbody = document.querySelector('#recordsTable tbody');
    const rows = Array.from(tbody.querySelectorAll('tr'));
    const filterService = document.getElementById('filterService');
    const prevBtn = document.getElementById('prevPage');
    const nextBtn = document.getElementById('nextPage');
    const pageInfo = document.getElementById('pageInfo');

    function showPage(page) {
        const selectedFilter = filterService.value;
        const filteredRows = rows.filter(r => !selectedFilter || r.querySelector('td:nth-child(2)').textContent === selectedFilter);

        const totalPages = Math.max(Math.ceil(filteredRows.length / rowsPerPage), 1);
        currentPage = Math.min(Math.max(page, 1), totalPages);

        // Hide all rows first
        rows.forEach(r => r.style.display = 'none');

        // Show only current page rows
        filteredRows.slice((currentPage - 1) * rowsPerPage, currentPage * rowsPerPage)
                    .forEach(r => r.style.display = '');

        pageInfo.textContent = `Page ${currentPage} of ${totalPages}`;
        prevBtn.disabled = currentPage === 1;
        nextBtn.disabled = currentPage === totalPages;
    }

    prevBtn.addEventListener('click', () => showPage(currentPage - 1));
    nextBtn.addEventListener('click', () => showPage(currentPage + 1));
    filterService.addEventListener('change', () => showPage(1));

    showPage(1);

});
</script>
@endpush
