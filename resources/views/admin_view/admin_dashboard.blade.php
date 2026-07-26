@extends('layouts.admin_layout')

@section('title', 'Dashboard')

@push('styles')
<style>

.dashboard-row {
    display: flex;
    gap: 1rem;
    align-items: stretch; 
}

/* Chart Cards */
.chart-card {
    background: #fff;
    border-radius: 12px;
    padding: 0.5rem;
    display: flex;
    flex-direction: column;
}

.chart-card .chart-title {
    font-weight: bold;
    margin: 0;
    padding: 0.25rem 0;
    color: rgb(160, 31, 31);
    text-align: center;
}

/* Individual chart container */
.chart-container {
    flex: 1;
    position: relative;
}

.row.g-4 .chart-card {
    min-height: 290px; 
}

.chart-container canvas {
    width: 100% !important;
    height: 100% !important;
}

/* Doughnuts Section */
.doughnut-card {
    flex: 1;
    display: flex;
    flex-direction: column;
}

.doughnut-container {
    flex: 1;
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 2rem;
    flex-wrap: wrap;
}

.doughnut-container > div {
    flex: 1;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
}

.doughnut {
    width: 100% !important;
    height: 100% !important;
    max-width: 220px;
    max-height: 220px;
}

/* Map Card */
.map-card {
    flex: 1;
    display: flex;
    flex-direction: column;
}

#map {
    flex: 1;
    width: 100%;
    border-radius: 12px;
    min-height: 750px;
}

/* Responsive */
@media (max-width: 992px) {
    .dashboard-row {
        flex-direction: column;
    }
    .doughnut-container {
        flex-direction: column;
        gap: 2rem;
    }
    #map {
        height: 400px;
        margin-top: 1rem;
    }
     .row.g-4 .chart-card {
        min-height: 250px;
    }
}
</style>
@endpush

@section('content')
<div class="container-fluid py-4">
    <h1 class="fw-bold mb-4" style="color:rgb(160, 31, 31);">Dashboard Overview</h1>

    <div class="dashboard-row">
        <!-- Left Column: Charts + Doughnuts -->
        <div class="col-lg-8 d-flex flex-column gap-4">
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="chart-card">
                        <h5 class="chart-title">Volunteers Per Month</h5>
                        <div class="chart-container">
                            <canvas id="volunteerChart"></canvas>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="chart-card">
                        <h5 class="chart-title">Events Per Month</h5>
                        <div class="chart-container">
                            <canvas id="eventChart"></canvas>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="chart-card">
                        <h5 class="chart-title">Event Attendance</h5>
                        <div class="chart-container">
                            <canvas id="attendanceChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Doughnuts -->
            <div class="chart-card doughnut-card">
                <h5 class="chart-title text-center">Volunteer Participation Rate</h5>
                <div class="doughnut-container">
                    @if ($recentAttendance->isEmpty())
                        <p class="text-center text-muted">No recent events found.</p>
                    @else
                        @foreach ($recentAttendance->take(3) as $index => $event)
                            <div class="text-center">
                                <canvas id="participationChart{{ $index }}" class="doughnut"></canvas>
                                <p class="mt-2 mb-0">{{ $event->title }}</p>
                            </div>
                        @endforeach
                    @endif
                </div>
            </div>
        </div>

        <!-- Right Column: Map -->
        <div class="col-lg-4 map-card">
            <div class="card bg-white shadow p-2 rounded h-100">
                <div id="map"></div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels"></script>

<script type="module">
// Months array
const months = Array.from({ length: 12 }, (_, i) => new Date(0, i).toLocaleString('en', { month: 'short' }));

// Volunteers per Month
const volunteerData = @json($volunteersPerMonth);
const volunteerCounts = months.map((_, i) => volunteerData[i + 1] || 0);

new Chart(document.getElementById('volunteerChart'), {
    type: 'line',
    data: {
        labels: months,
        datasets: [{
            label: 'Volunteers',
            data: volunteerCounts,
            borderColor: 'rgb(160, 31, 31)',
            backgroundColor: 'rgba(160, 31, 31, 0.2)',
            tension: 0.3
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false, 
        plugins: { legend: { display: false } },
        scales: { y: { beginAtZero: true, ticks: { stepSize: 1, callback: v => Number.isInteger(v) ? v : null } } }
    }
});

// Events per Month
const eventData = @json($eventsPerMonth);
const eventCounts = months.map((_, i) => eventData[i + 1] || 0);

new Chart(document.getElementById('eventChart'), {
    type: 'bar',
    data: { 
        labels: months, 
        datasets: [{ data: eventCounts, backgroundColor: 'rgba(160, 31, 31, 0.7)' }] 
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: {
            x: {
                ticks: {
                    autoSkip: false,
                    maxRotation: 45, 
                    minRotation: 0
                }
            },
            y: {
                beginAtZero: true,
                ticks: {
                    stepSize: 1, // force integer steps
                    callback: function(value) {
                        return Number.isInteger(value) ? value : null; // show only integers
                    }
                }
            }
        }
    }
});

// Event Attendance
let attendanceLabels = {!! json_encode($recentAttendance->pluck('title')) !!};
let attendanceCounts = {!! json_encode($recentAttendance->pluck('attendees_count')) !!};

// If no events, show a placeholder
if (!attendanceLabels || attendanceLabels.length === 0) {
    attendanceLabels = ['No event found'];
    attendanceCounts = [0];
}

new Chart(document.getElementById('attendanceChart'), {
    type: 'bar',
    data: { 
        labels: attendanceLabels, 
        datasets: [{
            data: attendanceCounts, 
            backgroundColor: 'rgb(160, 31, 31)', 
            borderColor: 'rgba(163, 100, 100, 1)', 
            borderWidth: 3
        }] 
    },
    options: { 
        responsive: true,
        maintainAspectRatio: false,  
        plugins: { legend: { display: false } }, 
        scales: { 
            y: { 
                beginAtZero: true,
                ticks: {
                    stepSize: 1, // integer steps
                    callback: function(value) { return Number.isInteger(value) ? value : null; } 
                }
            } 
        } 
    }
});


// Participation Rate
const recentAttendanceData = @json($recentAttendance);

recentAttendanceData.slice(0,3).forEach((event, index) => {
    const ctx = document.getElementById(`participationChart${index}`);
    if(!ctx) return;

    const attended = event.attendees_count || 0;
    const total = event.total_volunteers_count || attended + 2;
    const notAttended = Math.max(total - attended, 0);

    new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: ['Attended','Did Not Attend'],
            datasets: [{
                data: [attended, notAttended],
                backgroundColor: ['rgb(160, 31, 31)', 'rgba(182, 182, 182, 0.8)'],
                borderColor: ['rgba(163,100,100,1)','rgba(114,114,114,1)'],
                borderWidth: 2
            }]
        },
        options: {
            cutout: '65%',
            plugins: {
                legend: { display: false },
                datalabels: {
                    color: '#fff',
                    textStrokeColor: '#0000007e',
                    textStrokeWidth: 3,
                    font: { weight: 'bold' },
                    formatter: (value, context) => {
                        const total = context.chart.data.datasets[0].data.reduce((a,b)=>a+b,0);
                        return total ? (value/total*100).toFixed(0)+'%' : '0%';
                    }
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            const total = context.dataset.data.reduce((a,b)=>a+b,0);
                            const value = context.parsed;
                            const percent = total ? ((value/total)*100).toFixed(1) : 0;
                            return `${context.label}: ${value} (${percent}%)`;
                        }
                    }
                }
            }
        },
        plugins: [ChartDataLabels]
    });
});

// Event Map
import { initEventMap } from "{{ asset('js/eventmap.js') }}";
window.addEventListener('load', () => {
    const mapContainer = document.getElementById('map');
    if(mapContainer && mapContainer.offsetParent !== null) {
        initEventMap('map', @json($events));
    }
});
</script>
@endpush
