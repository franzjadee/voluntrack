@extends('layouts.admin_layout')

@section('title', 'Archived Events')

@push('styles')
<style>
.custom-header th {
    background-color: rgb(160, 31, 31) !important;
    color: white !important;
}

#archivedTable {
    table-layout: auto;
    width: 100%;
}

#archivedTable td {
    word-wrap: break-word;
}

#archivedTable thead th {
    position: sticky;
    top: 0;
    z-index: 100;
    background-color: rgb(160, 31, 31); 
    color: white;
}

#archivedTable tbody tr {
    height: 60px; 
}

/* Mobile adjustments */
@media (max-width: 575.98px) {
    #archivedTable td, #archivedTable th {
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        font-size: 0.85rem;
    }
}

@media (min-width: 768px) {
    #archivedTable th:nth-child(1) { width: 15%; } /* Title */
    #archivedTable th:nth-child(2) { width: 12%; } /* Service */
    #archivedTable th:nth-child(3) { width: 15%; } /* Schedule */
    #archivedTable th:nth-child(4) { width: auto; } /* Location flexible */
    #archivedTable th:nth-child(5) { width: 10%; } /* Attended */
    #archivedTable th:nth-child(6) { width: 10%; } /* Absent */
    #archivedTable th:nth-child(7) { width: 10%; } /* View */
}
</style>
@endpush

@section('content')
<div class="container mt-4">

    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center mb-3 gap-2">
        <h1 class="fw-bold" style="color:rgb(160, 31, 31)">Archived Events</h1>
        <div class="d-flex flex-column flex-sm-row gap-2">
            <a href="{{ route('admin_schedule') }}" class="btn btn-outline-secondary">
                Return to Active Events
            </a>
            <select id="filterService" class="form-select" style="width:200px;">
                <option value="">All Services</option>
                <option value="Health">Health</option>
                <option value="Blood">Blood</option>
                <option value="Safety">Safety</option>
            </select>
        </div>
    </div>

    <div class="table-responsive rounded shadow-lg" style="background-color: white; min-height: 640px;">
        <table class="table table-hover align-middle mb-0 text-center" id="archivedTable">
            <thead class="custom-header">
                <tr>
                    <th>Title</th>
                    <th>Service</th>
                    <th>Schedule</th>
                    <th>Location</th>
                    <th>Attended</th>
                    <th>Absent</th>
                    <th>View</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
            @forelse($archivedEvents as $event)
                @php
                    $attended = $event->volunteers->where('pivot.attended', true);
                    $absent = $event->volunteers->where('pivot.attended', false);
                @endphp
                <tr data-service="{{ $event->service }}">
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
                        <a href="{{ route('admin_schedule.records_pdf', $event->id) }}" class="btn btn-sm btn-warning" style="font-size: 9px">
                                Download PDF
                        </a>
                    </td>
                </tr>

                <!-- Modal for Volunteers -->
                <div class="modal fade" id="eventVolunteersModal{{ $event->id }}" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered modal-lg">
                        <div class="modal-content">
                            <div class="modal-header nv-color text-white">
                                <h5 class="modal-title">{{ $event->title }} Volunteers</h5>
                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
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
                                <small class="text-muted">{{ $event->created_at->format('F d, Y H:i') }}</small>
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            </div>
                        </div>
                    </div>
                </div>

            @empty
                <tr>
                    <td colspan="7" class="text-center text-muted">No archived events found.</td>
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
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {

    const rowsPerPage = 9;
    let currentPage = 1;

    const tbody = document.querySelector('#archivedTable tbody');
    const rows = Array.from(tbody.querySelectorAll('tr[data-service]'));
    const filterService = document.getElementById('filterService');
    const prevBtn = document.getElementById('prevPage');
    const nextBtn = document.getElementById('nextPage');
    const pageInfo = document.getElementById('pageInfo');

    function showPage(page) {
        const selectedFilter = filterService.value;
        const filteredRows = rows.filter(r => !selectedFilter || r.dataset.service === selectedFilter);

        const totalPages = Math.max(Math.ceil(filteredRows.length / rowsPerPage), 1);
        currentPage = Math.min(Math.max(page, 1), totalPages);

        rows.forEach(r => r.style.display = 'none');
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
