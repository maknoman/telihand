<div class="container">
    <a class="navbar-brand fw-bold text-primary d-flex align-items-center" href="{{ url('/') }}">
    <img src="{{ asset('landing/images/logo-blue.png') }}" alt="Logo" class="me-2" height="40px">
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
    <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
    <ul class="navbar-nav ms-auto align-items-lg-center">
        <li class="nav-item dropdown">
        <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">Get App</a>
        <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="#">TeliHand for PC</a></li>
            <li><a class="dropdown-item" href="#">TeliHand APK</a></li>
        </ul>
        </li>
        
        <li class="nav-item"><a class="nav-link" href="{{ route('pricing') }}">Pricing</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ route('referral') }}">Referral</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ route('help') }}">Help</a></li>
        <li class="nav-item"><a class="nav-link" href="#">Blog</a></li>
    </ul>
    <div class="auth-buttons d-flex ms-lg-3 mt-3 mt-lg-0 align-items-center">
        @guest
            <a href="{{ url('/login') }}" class="btn btn-outline-dark me-2">Login</a>
            <a href="{{ url('/register') }}" class="btn btn-gradient">Sign Up</a>
        @else
            <div class="dropdown">
                <button class="btn btn-outline-dark dropdown-toggle d-flex align-items-center gap-2" type="button" id="navbarUserMenu" data-bs-toggle="dropdown" aria-expanded="false">
                    <img src="{{ auth()->user()->image }}" alt="avatar" class="rounded-circle" width="32" height="32">
                    <span class="fw-semibold text-dark">{{ auth()->user()->name }}</span>
                </button>
                <ul class="dropdown-menu dropdown-menu-end mt-2" aria-labelledby="navbarUserMenu">
                    <li><a class="dropdown-item" href="{{ url('/drive') }}">Drive</a></li>
                    <li><a class="dropdown-item" href="{{ url('/account-settings') }}">Account Settings</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <form method="POST" action="{{ route('logout') }}" id="navbarLogoutForm" class="m-0">
                            @csrf
                            <button type="submit" class="dropdown-item">Logout</button>
                        </form>
                    </li>
                </ul>
            </div>
        @endguest
    </div>
    </div>
</div>
