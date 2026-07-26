@extends('layouts.admin_layout')

@section('title', 'Event Map')

@section('content')

<div class="text-center mb-4">
    <h1 class="fw-bold" style="font-size: 2.5rem; color:rgb(160, 31, 31)">Event Map</h1>
</div>

<div class="row g-3 align-items-stretch" style="height: calc(100vh - 100px);">
    <!-- Event Schedule -->
    <div class="col-12 col-md-4 d-flex flex-column">
        <div class="card h-100 shadow flex-fill">
            <h4 class="card-title text-center fw-bold mb-4">Events Schedule</h4>
            <div class="card-body flex-fill" style="overflow-y: auto;">
                @forelse ($events as $event)
                    <p>
                        <strong>{{ $event->title }}</strong><br>
                        Date: {{ \Carbon\Carbon::parse($event->start_date)->format('m/d/Y') }}<br>
                        Location: {{ $event->location }}<br>
                        Status: 
                        <span class="
                            @if($event->computed_status === 'Ongoing') text-success 
                            @elseif($event->computed_status === 'Upcoming') text-primary 
                            @else text-muted 
                            @endif
                        ">
                            {{ $event->computed_status }}
                        </span>
                    </p>
                @empty
                    <p class="text-muted">No events found.</p>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Map -->
    <div class="col-12 col-md-8 d-flex flex-column">
        <div class="card h-100 p-2 shadow flex-fill">
            <div id="map" style="flex:1; min-height: 400px; width: 100%;"></div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script type="module">
    import { initEventMap } from "{{ asset('js/eventmap.js') }}";

    const events = @json($events);
    window.addEventListener('load', () => {
        const mapContainer = document.getElementById('map');
        if (mapContainer && mapContainer.offsetParent !== null) {
            initEventMap('map', events);
        }
    });
</script>
@endpush