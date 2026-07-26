<nav class="nv-color d-none d-md-flex flex-column flex-shrink-0 p-3 text-white" style="width: 250px; min-height: 100vh;">
    <!-- Logo -->
    <a href="#" class="d-flex align-items-center mb-3 mb-md-0 me-md-auto text-white text-decoration-none">
        <img src="{{ asset('images/redcross_logo.png') }}" alt="Logo" width="auto" height="40" class="me-2">
        <span class="fs-4">Volunteer</span>
    </a>
    <hr>
    
    <!-- Menu Links -->
    <ul class="nav nav-pills flex-column mb-auto">
        <li class="nav-item">
            <a href="{{ route('user_dashboard') }}" 
               class="nav-link text-white {{ request()->routeIs('user_dashboard') ? 'active fw-bold' : '' }}">
                Dashboard
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('user_eventmap') }}" 
               class="nav-link text-white {{ request()->routeIs('user_eventmap*') ? 'active fw-bold' : '' }}">
                Event Map
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('user_announcement') }}" 
               class="nav-link text-white {{ request()->routeIs('user_announcement*') ? 'active fw-bold' : '' }}">
                Announcements
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('user_profile') }}" 
               class="nav-link text-white {{ request()->routeIs('user_profile*') ? 'active fw-bold' : '' }}">
                Profile
            </a>
        </li>
    </ul>
    <hr>
    
    <!-- Logout -->
    <div>
        <a href="{{ route('logout') }}" class="nav-link text-white"
           onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
           Logout
        </a>
        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">
            @csrf
        </form>
    </div>
</nav>
