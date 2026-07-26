@extends('layouts.admin_layout')

@section('title', 'Schedule')

@push('styles')
<style>
.custom-header th {
    background-color: rgb(160, 31, 31) !important;
    color: white !important;
}

/* Table container for vertical + horizontal scrolling */
#tableContainer {
    overflow-x: auto; /* horizontal scroll only on small screens */
    -webkit-overflow-scrolling: touch;
}

/* Table styling */
#scheduleTable {
    border-collapse: collapse;
    width: 100%;               /* default full width */
}

#scheduleTable th, #scheduleTable td {
    padding: 0.5rem 0.75rem;
    text-align: center;
    vertical-align: middle;
    word-wrap: break-word;
    min-width: 0;              /* allows table to shrink inside container */
}

/* Sticky headers */
#scheduleTable thead th {
    position: sticky;
    top: 0;
    z-index: 100;
    background-color: rgb(160, 31, 31);
    color: white;
}

/* Row height */
#scheduleTable tbody tr {
    height: 60px;
}

/* Pagination */
#paginationWrapper {
    display: flex;
    justify-content: space-between;
    align-items: center;
    min-height: 60px;
    margin-top: 10px;
}

/* Desktop column widths */
@media (min-width: 768px) {
    #scheduleTable th:nth-child(1) { width: 10%; }
    #scheduleTable th:nth-child(2) { width: 10%; }
    #scheduleTable th:nth-child(3) { width: 12%; }
    #scheduleTable th:nth-child(4) { width: auto; }
    #scheduleTable th:nth-child(5) { width: 10%; }
    #scheduleTable th:nth-child(6) { width: 10%; }
    #scheduleTable th:nth-child(7) { width: 10%; }
    #scheduleTable th:nth-child(8) { width: 10%; }

      #tableContainer {
        height: auto;      /* let table height expand naturally */
        overflow-y: visible; /* no vertical scroll */
    }
}

/* Mobile adjustments */
@media (max-width: 767px) {
    #tableContainer {
        overflow-x: auto; /* horizontal scroll only */
        height: 585px;    /* vertical scroll for mobile */
    }

    #scheduleTable {
        min-width: 600px; /* table won’t squish too much */
        width: auto;
        font-size: 0.85rem;
    }

    #scheduleTable th, #scheduleTable td {
        padding: 0.4rem 0.5rem;
        white-space: normal; /* allow wrapping */
        font-size: 0.85rem;
    }
}
</style>
@endpush



@section('content')

    {{-- Main Container --}}
    <div class="container mt-4">

    <!-- Toast Container -->
    <div id="liveToastWrapper" class="position-fixed" style="top: 95%; left: 90%; transform: translate(-50%, -50%); z-index: 1100;">
        <div id="liveToast" class="toast align-items-center text-white bg-success border-0" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="d-flex">
                <div class="toast-body" id="toastMessage">
                    <!-- Message goes here -->
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
        </div>
    </div>


    {{-- Page Header --}}
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center mb-3 gap-2">
        <h1 class="fw-bold" style="color:rgb(160, 31, 31)">Schedule</h1>
        <div class="d-flex flex-column flex-sm-row gap-2">
            <div class="d-flex gap-2">
                <button class="btn btn-danger px-4" data-bs-toggle="modal" data-bs-target="#createEventModal">+ Create Event</button>
                <a href="{{ route('admin_event_records') }}" class="btn btn-danger">
                    View Event Records
                </a>
                <a href="{{ route('admin_archived_events') }}" class="btn btn-secondary">
                    View Archived Events
                </a>
                <select id="filterService" class="form-select" style="width:200px;">
                    <option value="">All Services</option>
                    <option value="Health">Health</option>
                    <option value="Blood">Blood</option>
                    <option value="Safety">Safety</option>
                    <option value="Red Cross Youth">Red Cross Youth</option>
                </select>
            </div>
        </div>
    </div>

    {{-- Schedule Table --}}
    <div id="tableContainer" class="rounded shadow-lg" style="min-height: 630px; background-color: white;">
        <table class="table table-hover align-middle mb-0 text-center" id="scheduleTable">
                    <thead class="custom-header">
                        <tr>
                            <th>Title</th>
                            <th>Service</th>
                            <th>Schedule</th>
                            <th>Location</th>
                            <th>Volunteers</th>
                            <th>View Volunteers</th>
                            <th>Attendance</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody id="eventTable">
                        @forelse($events->where('status', 'active')->sortByDesc('start_date') as $event)
                            <tr data-service="{{ $event->service }}" data-start-date="{{ $event->start_date }}" data-end-date="{{ $event->end_date ?? $event->start_date }}" data-event-id="{{ $event->id }}">
                                <td>{{ $event->title }}</td>
                                <td>{{ $event->service }}</td>
                                <td>
                                    {{ \Carbon\Carbon::parse($event->start_date)->format('M d, Y') }}
                                    {{ $event->end_date && $event->end_date != $event->start_date ? '– ' . \Carbon\Carbon::parse($event->end_date)->format('M d, Y') : '' }}<br>
                                    <small>{{ $event->start_time }} – {{ $event->end_time }}</small>
                                </td>
                                <td>{{ $event->location }}</td>
                                <td>
                                    @if($event->status === 'active')
                                        <button class="btn btn-sm btn-primary"
                                            data-bs-toggle="modal"
                                            data-bs-target="#assignVolunteerModal"
                                            data-event-id="{{ $event->id }}"
                                            data-event-service="{{ $event->service }}">
                                            Assign
                                        </button>
                                    @else
                                        <button class="btn btn-sm btn-secondary" disabled>N/A</button>
                                    @endif
                                </td>
                                <td>
                                    <button type="button" class="btn btn-sm btn-info text-white" data-bs-toggle="modal" data-bs-target="#viewVolunteersModal{{ $event->id }}">
                                        View
                                    </button>
                                </td>
                                <td>
                                    @if($event->status === 'active')
                                        <a href="{{ route('admin_attendance.show', ['event' => $event->id]) }}" class="btn btn-sm btn-success">Manage</a>
                                    @else
                                        <button class="btn btn-sm btn-secondary" disabled>N/A</button>
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex justify-content-center flex-wrap gap-2">
                                            <form action="{{ route('admin_schedule.finish', $event->id) }}" method="POST">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-warning text-white">Finish</button>
                                            </form>
                                    </div>
                                </td>
                            </tr>
                    @if($loop->first)
                        <tr id="noEventsRow" class="text-center text-muted" style="display: none;">
                            <td colspan="9">No events found for this service.</td>
                        </tr>
                    @endif

                    @empty
                        <tr>
                            <td colspan="9" class="text-center text-muted">No events yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

           <div id="paginationWrapper" style="margin-top: auto; min-height: 60px;">
                <button id="prevPage" class="btn btn-danger btn-sm">Prev</button>
                <span id="pageInfo" class="mx-2"></span>
                <button id="nextPage" class="btn btn-danger btn-sm">Next</button>
            </div>
            
    </div>

    {{-- View Volunteers Modals --}}
    @foreach($events as $event)
        <div class="modal fade" id="viewVolunteersModal{{ $event->id }}" tabindex="-1" aria-labelledby="viewVolunteersLabel{{ $event->id }}" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="viewVolunteersLabel{{ $event->id }}">
                            Volunteers for {{ $event->title }}
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        @php
                            $sortedVolunteers = $event->volunteers->sortBy(fn($v) => strtolower($v->first_name . ' ' . $v->last_name));
                        @endphp

                        @if($sortedVolunteers->count() > 0)
                            <div class="mb-3">
                                <input type="text" id="volunteerSearch{{ $event->id }}" 
                                       class="form-control volunteer-search" 
                                       data-target-list="volunteerList{{ $event->id }}"
                                       placeholder="Search volunteer name or service...">
                            </div>

                            <div style="max-height: 400px; overflow-y: auto;">
                                <ul class="list-group" id="volunteerList{{ $event->id }}">
                                    @foreach($sortedVolunteers as $volunteer)
                                        @php
                                            // Check if volunteer attended this event
                                            $attendance = \DB::table('event_volunteer')
                                                ->where('event_id', $event->id)
                                                ->where('volunteer_id', $volunteer->id)
                                                ->first();
                                        @endphp

                                        <li class="list-group-item d-flex justify-content-between align-items-center"
                                            data-name="{{ strtolower($volunteer->first_name.' '.$volunteer->last_name) }}"
                                            data-service="{{ $volunteer->service }}">
                                            
                                            <div>
                                                <label class="form-check-label" for="v{{ $volunteer->id }}">
                                                    {{ $volunteer->first_name }} {{ $volunteer->last_name }}
                                                    <small class="text-muted">({{ $volunteer->service }})</small>
                                                </label>
                                            </div>
                                        
                                            <div class="d-flex gap-2">
                                                @if($event->status === 'active')
                                                    @if($attendance && $attendance->attended)
                                                        <button class="btn btn-sm btn-secondary" disabled>Attended</button>
                                                    @else
                                                        <form method="POST" action="{{ route('admin_schedule.removeVolunteer', [$event->id, $volunteer->id]) }}" class="m-0">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-sm btn-danger">Unassign</button>
                                                        </form>
                                                    @endif
                                                @endif
                                            </div>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @else
                            <p class="text-muted mb-0 text-center">No volunteers assigned yet.</p>
                        @endif
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>
    @endforeach

     {{-- Create Event Modal --}}
    <div class="modal fade" id="createEventModal" tabindex="-1" aria-labelledby="createEventModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Create New Event</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <form method="POST" action="{{ route('admin_schedule.store') }}">
                    @csrf
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6">
                                <label class="fw-bold mb-1">Start Date</label>
                                <input type="text" id="start_datepicker" name="start_date" class="form-control" required>

                                <div class="mt-3">
                                    <label class="fw-bold mb-1">End Date</label>
                                    <input type="text" id="end_datepicker" name="end_date" class="form-control">
                                    <small class="text-muted">Leave blank if single-day event.</small>
                                </div>

                                <div class="mt-3 row">
                                    <div class="col-md-6">
                                        <label class="fw-bold mb-1">Start Time</label>
                                        <input type="time" name="start_time" class="form-control" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="fw-bold mb-1">End Time</label>
                                        <input type="time" name="end_time" class="form-control" required>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="fw-bold mb-1">Volunteer Service</label>
                              <div class="btn-group" role="group" aria-label="Service Select">
                                    <input type="radio" class="btn-check" name="service" id="s1" value="Health" autocomplete="off" checked>
                                    <label class="btn btn-outline-danger" for="s1">Health</label>
                                
                                    <input type="radio" class="btn-check" name="service" id="s2" value="Blood" autocomplete="off">
                                    <label class="btn btn-outline-danger" for="s2">Blood</label>
                                
                                    <input type="radio" class="btn-check" name="service" id="s3" value="Safety" autocomplete="off">
                                    <label class="btn btn-outline-danger" for="s3">Safety</label>
                                    
                                    <input type="radio" class="btn-check" name="service" id="s4" value="Red Cross Youth" autocomplete="off">
                                    <label class="btn btn-outline-danger" for="s4">Red Cross Youth</label>
                                </div>
                            </div>
                        </div>

                        <div class="mt-3">
                            <label class="fw-bold mb-1">Event Title</label>
                            <input type="text" name="title" class="form-control" placeholder="Enter event title" required>
                        </div>

                        <div class="mb-3 mt-2">
                            <div id="map" style="height: 400px; border-radius: 8px;"></div>

                            <input type="hidden" id="latitude" name="latitude">
                            <input type="hidden" id="longitude" name="longitude">
                            <input type="text" class="form-control mt-2" id="location" name="location" placeholder="Enter location...">
                        </div>

                        <div class="mt-3">
                            <label class="fw-bold mb-1">Description</label>
                            <textarea name="description" class="form-control" rows="3" placeholder="Optional"></textarea>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-danger">Create</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Assign Volunteers Modal --}}
<div class="modal fade" id="assignVolunteerModal" tabindex="-1" aria-labelledby="assignVolunteerLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="assignVolunteerLabel">Assign Volunteers</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="assignVolunteerForm" method="POST" action="">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="volunteerServiceFilter" class="form-label">Filter by Service:</label>
                        <select id="volunteerServiceFilter" class="form-select">
                            <option value="">All Services</option>
                            <option value="Health">Health</option>
                            <option value="Blood">Blood</option>
                            <option value="Safety">Safety</option>
                            <option value="Red Cross Youth">Red Cross Youth</option>
                        </select>
                    </div>

                    <div id="volunteerListContainer" style="max-height: 400px; overflow-y: auto; position: relative;">
                        <div id="volunteerList">
                            @foreach($volunteers as $volunteer)
                                @if($volunteer->status === 'Active' && !$volunteer->archived)
                                    @php
                                        $assignedDates = $volunteer->events
                                            ->where('status', 'active')
                                            ->pluck('start_date')
                                            ->map(fn($d) => \Carbon\Carbon::parse($d)->format('Y-m-d'))
                                            ->values();

                                        $assignedEventIds = $volunteer->events->pluck('id')->toArray();
                                    @endphp

                                    <div class="form-check mb-2 volunteer-item"
                                        data-service="{{ $volunteer->service }}"
                                        data-event-dates='@json($assignedDates)'
                                        data-assigned-event-ids='@json($assignedEventIds)'>
                                        <input class="form-check-input" type="checkbox"
                                            name="volunteers[]" value="{{ $volunteer->id }}"
                                            id="v{{ $volunteer->id }}">
                                        <label class="form-check-label" for="v{{ $volunteer->id }}">
                                            {{ $volunteer->first_name }} {{ $volunteer->last_name }}
                                            <small class="text-muted">({{ $volunteer->service }})</small>
                                        </label>
                                    </div>
                                @endif
                            @endforeach
                        </div>

                        <div id="noVolunteersMessage" class="text-center text-muted p-3" style="display:none;">
                            No available volunteers for this service or date.
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger">Assign Selected</button>
                </div>
            </form>
        </div>
    </div>
</div>

    {{-- Overlap Modal --}}
        <div class="modal fade" id="overlapModal" tabindex="-1" aria-labelledby="overlapModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="overlapModalLabel">Overlapping Events Detected</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>The following events overlap with the one you are trying to create:</p>
                    <ul id="overlapList" class="list-group mb-3"></ul>
                    <p class="text-muted">Do you want to continue anyway?</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" id="confirmCreateEvent" class="btn btn-danger">Continue Anyway</button>
                </div>
                </div>
            </div>
        </div>
        
        @endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {

    // -------------------------------
    // 1. Pagination & Service Filter
    // -------------------------------
    const rowsPerPage = 9;
    let currentPage = 1;
    const tbody = document.getElementById('eventTable');
    const rows = Array.from(tbody.querySelectorAll('tr[data-start-date]'));
    const noEventsRow = document.getElementById('noEventsRow');
    const prevBtn = document.getElementById('prevPage');
    const nextBtn = document.getElementById('nextPage');
    const pageInfo = document.getElementById('pageInfo');
    const filterService = document.getElementById('filterService');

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

        // Safely toggle noEventsRow if it exists
        if (noEventsRow) {
            noEventsRow.style.display = filteredRows.length ? 'none' : '';
        }
    }


    prevBtn.addEventListener('click', () => showPage(currentPage - 1));
    nextBtn.addEventListener('click', () => showPage(currentPage + 1));
    filterService.addEventListener('change', () => showPage(1));

    showPage(1);

    // -------------------------------
    // 2. Event Table Initial Sorting
    // -------------------------------
    function sortEventTable() {
        const visibleRows = Array.from(tbody.querySelectorAll('tr[data-start-date]'))
                                 .filter(r => r.style.display !== 'none');
        visibleRows.sort((a, b) => new Date(b.dataset.startDate) - new Date(a.dataset.startDate));
        visibleRows.forEach(row => tbody.appendChild(row));
    }
    sortEventTable();

    // -------------------------------
    // 3. Flatpickr Datepickers
    // -------------------------------
    flatpickr("#start_datepicker", { 
        dateFormat: "Y-m-d",
        minDate: "today",
        onChange: (selectedDates, dateStr) => flatpickr("#end_datepicker", { dateFormat: "Y-m-d", minDate: dateStr || "today" })
    });
    flatpickr("#end_datepicker", { dateFormat: "Y-m-d", minDate: "today" });

    // -------------------------------
    // 4. Assign Volunteers Modal Logic
    // -------------------------------
    const assignForm = document.getElementById('assignVolunteerForm');
    const noVolMsg = document.getElementById('noVolunteersMessage');

    function updateVolunteerList(eventId, eventService) {
        const volunteerItems = assignForm.querySelectorAll('.volunteer-item');
        const eventDate = assignForm.dataset.eventDate;
        let visibleCount = 0;

        volunteerItems.forEach(v => {
            const assignedEventIds = (JSON.parse(v.dataset.assignedEventIds || '[]')).map(Number);
            const alreadyAssigned = assignedEventIds.includes(eventId);
            const dateConflict = (JSON.parse(v.dataset.eventDates || '[]')).includes(eventDate);
            const matchesService = !eventService || v.dataset.service.toLowerCase() === eventService.toLowerCase();
            const show = matchesService && !dateConflict && !alreadyAssigned;

            v.style.display = show ? '' : 'none';
            v.querySelector('input').checked = false;
            if (show) visibleCount++;
        });

        noVolMsg.style.display = visibleCount ? 'none' : 'block';
    }

    document.getElementById('assignVolunteerModal').addEventListener('show.bs.modal', e => {
        const eventId = parseInt(e.relatedTarget.dataset.eventId);
        const eventService = e.relatedTarget.dataset.eventService || '';
        assignForm.dataset.eventDate = document.querySelector(`#eventTable tr[data-event-id='${eventId}']`)?.dataset.startDate;
        assignForm.action = `/admin/schedule/${eventId}/assign-volunteers`;

        updateVolunteerList(eventId, eventService);

        const serviceFilter = document.getElementById('volunteerServiceFilter');
        serviceFilter.value = eventService;
        serviceFilter.onchange = () => updateVolunteerList(eventId, serviceFilter.value);
    });

    // -------------------------------
    // 5. Create Event Modal: Overlap & Location
    // -------------------------------
    const createForm = document.querySelector('#createEventModal form');
    const overlapModal = new bootstrap.Modal(document.getElementById('overlapModal'));
    const overlapList = document.getElementById('overlapList');
    let confirmed = false;

    if (createForm) {
        createForm.addEventListener('submit', e => {
            if (confirmed) return;

             e.preventDefault();

            const startTime = document.querySelector("input[name='start_time']").value;
            const endTime = document.querySelector("input[name='end_time']").value;
    
            if (startTime === endTime) {
                alert("Start time and end time cannot be the same.");
                return;
            }
            const start = document.getElementById('start_datepicker').value;
            const end = document.getElementById('end_datepicker').value || start;
            const loc = document.getElementById('location').value;
            const lat = document.getElementById('latitude').value;
            const lng = document.getElementById('longitude').value;

            // Location check
            if (!loc || !lat || !lng) {
                if (!document.getElementById('locationWarningModal')) {
                    document.body.insertAdjacentHTML('beforeend', `
                        <div class="modal fade" id="locationWarningModal" tabindex="-1">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">
                                    <div class="modal-header"><h5 class="modal-title">Location Required</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body"><p>Select a location on the map.</p></div>
                                    <div class="modal-footer"><button type="button" class="btn btn-danger" data-bs-dismiss="modal">OK</button></div>
                                </div>
                            </div>
                        </div>
                    `);
                }
                new bootstrap.Modal(document.getElementById('locationWarningModal')).show();
                return;
            }

            // Overlap check
            const conflicts = [];
            document.querySelectorAll('#eventTable tr[data-start-date]').forEach(r => {
                const exDate = r.dataset.startDate;
                if (!exDate) return;
                if (new Date(exDate) >= new Date(start) && new Date(exDate) <= new Date(end)) {
                    conflicts.push(`${r.querySelector('td:first-child')?.innerText.trim()} (${r.dataset.service}) on ${exDate}`);
                }
            });

            if (conflicts.length) {
                overlapList.innerHTML = conflicts.map(c => `<li class="list-group-item">${c}</li>`).join('');
                overlapModal.show();
            } else createForm.submit();
        });

        document.getElementById('confirmCreateEvent')?.addEventListener('click', () => {
            confirmed = true;
            overlapModal.hide();
            createForm.submit();
        });
    }

    // -------------------------------
// 6. Map Picker
// -------------------------------
const mapEl = document.getElementById('map');
let map, marker;
if (mapEl) {
    const bounds = L.latLngBounds([14.36, 120.20], [14.95, 120.70]);
    map = L.map('map', { center: [14.6417, 120.4818], zoom: 11, maxZoom:16, minZoom:10, maxBounds:bounds, maxBoundsViscosity:1.0 });
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { attribution:'&copy; OpenStreetMap contributors' }).addTo(map);

    const latInput = document.getElementById('latitude');
    const lngInput = document.getElementById('longitude');
    const locInput = document.getElementById('location');

    map.on('click', async e => {
        if (!bounds.contains(e.latlng)) return alert('Select location inside Bataan.');
        if (!marker) marker = L.marker(e.latlng).addTo(map);
        else marker.setLatLng(e.latlng);
        latInput.value = e.latlng.lat;
        lngInput.value = e.latlng.lng;

        try {
            const res = await fetch(`https://nominatim.openstreetmap.org/reverse?format=jsonv2&lat=${e.latlng.lat}&lon=${e.latlng.lng}`);
            const data = await res.json();
            locInput.value = data.display_name || "Unknown Location";
        } catch { locInput.value = "Unknown Location"; }
    });

    document.getElementById('createEventModal')?.addEventListener('shown.bs.modal', () => map.invalidateSize());

    // -------------------------------
    // 7. Location Autocomplete
    // -------------------------------
    let suggestionsEl = null;
    let locTimeout;

    locInput.addEventListener('input', () => {
        const query = locInput.value.trim();
        if (!query) { if (suggestionsEl) suggestionsEl.remove(); return; }

        clearTimeout(locTimeout);
        locTimeout = setTimeout(async () => {
            try {
                const res = await fetch(`https://nominatim.openstreetmap.org/search?format=jsonv2&q=${encodeURIComponent(query)}&addressdetails=1&limit=5&viewbox=120.20,14.95,120.70,14.36&bounded=1`);
                const data = await res.json();

                if (suggestionsEl) suggestionsEl.remove();

                const ul = document.createElement('ul');
                ul.classList.add('list-group', 'position-absolute');
                ul.style.zIndex = 1000;
                ul.style.width = locInput.offsetWidth + 'px';

                data.forEach(place => {
                    const li = document.createElement('li');
                    li.classList.add('list-group-item', 'list-group-item-action');
                    li.textContent = place.display_name;
                    li.style.cursor = 'pointer';
                    li.addEventListener('click', () => {
                        locInput.value = place.display_name;
                        latInput.value = place.lat;
                        lngInput.value = place.lon;
                        ul.remove();

                        const latlng = [parseFloat(place.lat), parseFloat(place.lon)];
                        if (!marker) marker = L.marker(latlng).addTo(map);
                        else marker.setLatLng(latlng);
                        map.setView(latlng, 13);
                    });
                    ul.appendChild(li);
                });

                locInput.parentNode.appendChild(ul);
                suggestionsEl = ul;
            } catch (err) { console.error(err); }
        }, 300);
    });

    document.addEventListener('click', (e) => {
        const list = document.querySelector('.list-group.position-absolute');
        if (list && !locInput.contains(e.target) && !list.contains(e.target)) list.remove();
    });
}

    // -------------------------------
    // 8. Toast Notifications
    // -------------------------------
    function showToast(message, type = 'success') {
        const toastEl = document.getElementById('liveToast');
        const toastBody = document.getElementById('toastMessage');

        toastBody.textContent = message;
        toastEl.className = `toast align-items-center text-white border-0 ${type === 'success' ? 'bg-success' : 'bg-danger'}`;

        const toast = new bootstrap.Toast(toastEl);
        toast.show();
    }

    @if(session('success'))
        showToast("{{ session('success') }}", 'success');
    @endif
    @if(session('error'))
        showToast("{{ session('error') }}", 'danger');
    @endif

});
</script>
@endpush
