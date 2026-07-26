<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User - @yield('title')</title>

    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css"/>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">

    <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    
    <style>
    main {
        overflow-y: auto;
        /* Add left padding to avoid fixed sidebar */
        padding-left: 250px;
    }

    /* Mobile: remove padding, sidebar hidden */
    @media (max-width: 767px) {
        main {
            padding-left: 0;
        }
    }

    /* Optional: top spacing for mobile navbar */
    .content-wrapper {
        padding: 1rem;
        max-width: 1480px;
        margin: 0 auto;
        box-sizing: border-box;
    }
</style>

    @stack('styles')
</head>
<body style="background-color: #CED5DB;">

    {{-- Mobile Top Navbar --}}
    @if(!View::hasSection('no-layout'))
        <div class="d-md-none position-fixed top-0 start-0 w-100" style="z-index: 9999;">
            @include('layouts.user_navbar')
        </div>
    @endif

    <div class="d-flex" style="min-height: 100vh;">
            {{-- Sidebar (desktop) --}}
    @if(!View::hasSection('no-layout'))
        <div class="d-none d-md-block position-fixed">
            @include('layouts.user_sidebar')
        </div>
    @endif


        {{-- Main content --}}
        <main class="flex-grow-1" @if(View::hasSection('no-layout')) style="padding-left: 0;" @endif>
            {{-- Spacer for mobile navbar --}}
            @if(!View::hasSection('no-layout'))
                <div class="d-md-none" style="height: 66px;"></div>
            @endif

            {{-- Wrapper ensures everything starts below navbar --}}
            <div class="content-wrapper">
                @yield('content')
            </div>
        </main>
    </div>

    @stack('scripts')
</body>
</html>
