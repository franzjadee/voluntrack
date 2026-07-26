<nav class="navbar navbar-dark nv-color d-md-none">
    <div class="container-fluid d-flex justify-content-between align-items-center">
        <!-- Logo + Admin Text -->
        <a class="navbar-brand text-white d-flex align-items-center m-0">
            <img src="{{ asset('images/redcross_logo.png') }}" alt="Logo" height="40" class="me-2">
            <span>Volunteer</span>
        </a>

        <!-- Hamburger Menu -->
        <button class="navbar-toggler ms-2" type="button" data-bs-toggle="collapse" data-bs-target="#mobileMenu">
            <span class="navbar-toggler-icon"></span>
        </button>
    </div>

    <!-- Collapsible Menu -->
    <div class="collapse navbar-collapse" id="mobileMenu">
        <ul class="navbar-nav px-3">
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
                <div>
                    <a href="{{ route('logout') }}" class="nav-link text-white"
                       onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                       Logout
                    </a>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">
                        @csrf
                    </form>
                </div>
            </li>
        </ul>
    </div>
</nav>
