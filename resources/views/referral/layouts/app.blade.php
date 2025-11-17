<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'TeliHand Score')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="icon" type="image/png" href="{{ asset('landing/images/favicon.png') }}">
    <style>
        :root {
            --primary-color: #007bff;
            --secondary-color: #6c757d;
            --success-color: #28a745;
            --warning-color: #ffc107;
            --danger-color: #dc3545;
            --light-color: #f8f9fa;
            --dark-color: #343a40;
            --sidebar-bg: #2c3e50;
            --sidebar-hover: #34495e;
            --sidebar-active: #007bff;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background-color: #f8f9fa;
            overflow-x: hidden;
        }
        
        /* Desktop Sidebar */
        .desktop-sidebar {
            background: var(--sidebar-bg);
            min-height: 100vh;
            color: white;
            position: fixed;
            left: 0;
            top: 0;
            width: 280px;
            z-index: 1000;
            transition: all 0.3s ease;
        }
        
        .desktop-sidebar .nav-link {
            color: #ecf0f1;
            padding: 12px 20px;
            border-radius: 8px;
            margin: 4px 8px;
            transition: all 0.3s ease;
            font-weight: 500;
            display: flex;
            align-items: center;
        }
        
        .desktop-sidebar .nav-link:hover {
            background: var(--sidebar-hover);
            color: white;
            transform: translateX(5px);
        }
        
        .desktop-sidebar .nav-link.active {
            background: var(--sidebar-active);
            color: white;
            box-shadow: 0 2px 8px rgba(0, 123, 255, 0.3);
        }
        
        .desktop-sidebar .nav-link i {
            width: 20px;
            margin-right: 12px;
            font-size: 1.1em;
        }
        
        /* Main Content */
        .main-content {
            background-color: #f8f9fa;
            min-height: 100vh;
            margin-left: 280px;
            transition: all 0.3s ease;
        }
        
        /* Navbar */
        .navbar-custom {
            background: white;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            border-bottom: 1px solid #e9ecef;
            padding: 1rem 1.5rem;
            position: sticky;
            top: 0;
            z-index: 999;
        }
        
        /* Cards */
        .balance-card {
            background: linear-gradient(135deg, var(--primary-color) 0%, #0056b3 100%);
            color: white;
            border-radius: 12px;
            border: none;
        }
        
        .stat-card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 2px 12px rgba(0,0,0,0.08);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        
        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 20px rgba(0,0,0,0.12);
        }
        
        .sidebar-brand {
            padding: 25px 20px;
            border-bottom: 1px solid #3a506b;
            text-align: center;
            background: rgba(0, 0, 0, 0.1);
        }
        
        .sidebar-logo {
            max-width: 120px;
            height: auto;
            margin-bottom: 10px;
        }
        
        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: var(--primary-color);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            font-size: 16px;
        }
        
        /* Mobile Sidebar */
        .mobile-sidebar {
            background: var(--sidebar-bg);
            position: fixed;
            top: 0;
            left: 0;
            width: 280px;
            height: 100vh;
            z-index: 1050;
            transform: translateX(-100%);
            transition: transform 0.3s ease;
        }
        
        .mobile-sidebar.show {
            transform: translateX(0);
        }
        
        .mobile-backdrop {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            z-index: 1040;
            display: none;
        }
        
        .mobile-backdrop.show {
            display: block;
        }
        
        .mobile-header {
            padding: 1rem;
            border-bottom: 1px solid #3a506b;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        
        .mobile-nav .nav-link {
            color: #ecf0f1;
            padding: 15px 20px;
            border-radius: 0;
            border-left: 4px solid transparent;
            margin: 0;
            display: flex;
            align-items: center;
        }
        
        .mobile-nav .nav-link.active {
            background: var(--sidebar-active);
            border-left-color: white;
        }
        
        .mobile-nav .nav-link i {
            width: 24px;
            margin-right: 12px;
            font-size: 1.2em;
        }
        
        /* Mobile Bottom Navigation */
        .mobile-bottom-nav {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            background: white;
            border-top: 1px solid #e9ecef;
            padding: 0.5rem;
            z-index: 1030;
            display: none;
            box-shadow: 0 -2px 10px rgba(0,0,0,0.1);
        }
        
        .mobile-bottom-nav .nav-item {
            flex: 1;
            text-align: center;
        }
        
        .mobile-bottom-nav .nav-link {
            color: #6c757d;
            padding: 0.5rem;
            border-radius: 8px;
            font-size: 0.75rem;
            transition: all 0.3s ease;
            display: flex;
            flex-direction: column;
            align-items: center;
            text-decoration: none;
        }
        
        .mobile-bottom-nav .nav-link.active {
            color: var(--primary-color);
            background: rgba(0, 123, 255, 0.1);
        }
        
        .mobile-bottom-nav .nav-link i {
            font-size: 1.25rem;
            margin-bottom: 0.25rem;
        }
        
        /* Responsive Design */
        @media (max-width: 991.98px) {
            .desktop-sidebar {
                transform: translateX(-100%);
            }
            
            .main-content {
                margin-left: 0 !important;
            }
            
            .desktop-sidebar.show {
                transform: translateX(0);
            }
            
            .navbar-custom {
                padding: 0.75rem 1rem;
            }
        }
        
        @media (max-width: 767.98px) {
            .mobile-bottom-nav {
                display: flex;
            }
            
            .main-content {
                padding-bottom: 70px;
            }
            
            .container-fluid {
                padding-left: 15px;
                padding-right: 15px;
            }
            
            .balance-card .btn-lg {
                padding: 0.5rem 1rem;
                font-size: 0.9rem;
            }
            
            .stat-card .fs-1 {
                font-size: 2rem !important;
            }
            
            .navbar-custom {
                padding: 0.5rem 1rem;
            }
        }
        
        @media (max-width: 575.98px) {
            .mobile-sidebar {
                width: 100%;
            }
            
            .col-6 {
                padding: 0 5px;
            }
            
            .balance-card {
                margin: 0 -15px;
                border-radius: 0;
            }
            
            .balance-card .container-fluid {
                padding: 1rem;
            }
        }
        
        /* Loading and Animations */
        .page-content {
            animation: fadeIn 0.3s ease-in-out;
        }
        
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        /* Utility Classes */
        .min-h-100 {
            min-height: 100vh;
        }
        
        .flex-1 {
            flex: 1;
        }
    </style>
</head>
<body>
    <!-- Mobile Backdrop -->
    <div class="mobile-backdrop" id="mobileBackdrop"></div>

    <div class="d-flex">
        <!-- Desktop Sidebar -->
        <div class="desktop-sidebar d-none d-lg-block">
            <div class="sidebar-brand">
                <img src="{{ asset('landing/images/logo-blue.png') }}" alt="TeliHand Score" class="sidebar-logo">
                <div class="text-white small opacity-75">Referral Program</div>
            </div>

            <nav class="nav flex-column mt-4">
                <a class="nav-link {{ $activeTab === 'dashboard' ? 'active' : '' }}" href="{{ route('referral.dashboard') }}">
                    <i class="bi bi-house"></i> Dashboard
                </a>
                <a class="nav-link {{ $activeTab === 'share' ? 'active' : '' }}" href="{{ route('referral.share') }}">
                    <i class="bi bi-share"></i> Share & Earn
                </a>
                <a class="nav-link {{ $activeTab === 'plan' ? 'active' : '' }}" href="{{ route('referral.plan') }}">
                    <i class="bi bi-card-checklist"></i> Plan Details
                </a>
                <a class="nav-link {{ $activeTab === 'payout' ? 'active' : '' }}" href="{{ route('referral.payout') }}">
                    <i class="bi bi-wallet2"></i> Payout
                </a>
                <a class="nav-link {{ $activeTab === 'guide' ? 'active' : '' }}" href="{{ route('referral.guide') }}">
                    <i class="bi bi-cash-coin"></i> Earning Guide
                </a>
            </nav>
            
            <!-- User Info at Bottom -->
            <div class="position-absolute bottom-0 start-0 end-0 p-3" style="border-top: 1px solid #3a506b;">
                <div class="d-flex align-items-center">
                    <div class="user-avatar me-3">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                    <div class="flex-1">
                        <div class="text-white small fw-bold">{{ auth()->user()->name }}</div>
                        <small class="text-light opacity-75">Member</small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="main-content flex-1">
            <!-- Top Navigation -->
            <nav class="navbar navbar-expand-lg navbar-custom">
                <div class="container-fluid">
                    <!-- Mobile Sidebar Toggle -->
                    <button class="navbar-toggler d-lg-none" type="button" id="mobileSidebarToggle">
                        <span class="navbar-toggler-icon"></span>
                    </button>
                    
                    <!-- Brand Logo for Mobile -->
                    <div class="d-flex align-items-center">
                        <img src="{{ asset('landing/images/logo-blue.png') }}" alt="TeliHand" height="32" class="d-lg-none me-2">
                        <span class="navbar-brand mb-0 h1 d-none d-lg-block">Dashboard</span>
                    </div>
                    
                    <!-- User Menu -->
                    <div class="d-flex align-items-center ms-auto">
                        <div class="dropdown">
                            <button class="btn btn-light dropdown-toggle d-flex align-items-center" type="button" data-bs-toggle="dropdown">
                                <div class="user-avatar me-2">
                                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                </div>
                                <span class="d-none d-sm-inline">{{ auth()->user()->name }}</span>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="{{ url('/drive') }}"><i class="bi bi-person me-2"></i>Drive</a></li>
                                <li><a class="dropdown-item" href="{{ url('/account-settings') }}"><i class="bi bi-gear me-2"></i>Settings</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="dropdown-item text-danger">
                                            <i class="bi bi-box-arrow-right me-2"></i>Logout
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </nav>

            <!-- Mobile Sidebar -->
            <div class="mobile-sidebar d-lg-none" id="mobileSidebar">
                <div class="mobile-header">
                    <div class="d-flex align-items-center">
                        <img src="{{ asset('landing/images/logo-blue.png') }}" alt="TeliHand Score" height="32" class="me-2">
                    </div>
                    <button class="btn-close btn-close-white" id="closeMobileSidebar"></button>
                </div>
                
                <nav class="nav flex-column mobile-nav mt-3">
                    <a class="nav-link {{ $activeTab === 'dashboard' ? 'active' : '' }}" href="{{ route('referral.dashboard') }}">
                        <i class="bi bi-house"></i> Dashboard
                    </a>
                    <a class="nav-link {{ $activeTab === 'share' ? 'active' : '' }}" href="{{ route('referral.share') }}">
                        <i class="bi bi-share"></i> Share & Earn
                    </a>
                    <a class="nav-link {{ $activeTab === 'plan' ? 'active' : '' }}" href="{{ route('referral.plan') }}">
                        <i class="bi bi-card-checklist"></i> Plan Details
                    </a>
                    <a class="nav-link {{ $activeTab === 'payout' ? 'active' : '' }}" href="{{ route('referral.payout') }}">
                        <i class="bi bi-wallet2"></i> Payout
                    </a>
                    <a class="nav-link {{ $activeTab === 'guide' ? 'active' : '' }}" href="{{ route('referral.guide') }}">
                        <i class="bi bi-cash-coin"></i> Earning Guide
                    </a>
                </nav>

                <!-- User Info at Bottom -->
                <div class="position-absolute bottom-0 start-0 end-0 p-3 border-top border-secondary">
                    <div class="d-flex align-items-center">
                        <div class="user-avatar me-3">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </div>
                        <div class="flex-1">
                            <div class="text-white small fw-bold">{{ auth()->user()->name }}</div>
                            <small class="text-light opacity-75">Active Member</small>
                        </div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-outline-light">
                                <i class="bi bi-box-arrow-right"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Page Content -->
            <div class="container-fluid mt-3 page-content">
                @yield('content')
            </div>
        </div>
    </div>

    <!-- Mobile Bottom Navigation -->
    <nav class="mobile-bottom-nav d-lg-none">
        <div class="nav nav-pills w-100">
            <div class="nav-item">
                <a class="nav-link {{ $activeTab === 'dashboard' ? 'active' : '' }}" href="{{ route('referral.dashboard') }}">
                    <i class="bi bi-house"></i>
                    <span>Home</span>
                </a>
            </div>
            <div class="nav-item">
                <a class="nav-link {{ $activeTab === 'share' ? 'active' : '' }}" href="{{ route('referral.share') }}">
                    <i class="bi bi-share"></i>
                    <span>Share</span>
                </a>
            </div>
            <div class="nav-item">
                <a class="nav-link {{ $activeTab === 'payout' ? 'active' : '' }}" href="{{ route('referral.payout') }}">
                    <i class="bi bi-wallet2"></i>
                    <span>Payout</span>
                </a>
            </div>
            <div class="nav-item">
                <a class="nav-link {{ $activeTab === 'guide' ? 'active' : '' }}" href="{{ route('referral.guide') }}">
                    <i class="bi bi-cash-coin"></i>
                    <span>Guide</span>
                </a>
            </div>
        </div>
    </nav>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const mobileSidebar = document.getElementById('mobileSidebar');
            const mobileBackdrop = document.getElementById('mobileBackdrop');
            const mobileSidebarToggle = document.getElementById('mobileSidebarToggle');
            const closeMobileSidebar = document.getElementById('closeMobileSidebar');
            const desktopSidebar = document.querySelector('.desktop-sidebar');

            // Mobile sidebar functions
            function showMobileSidebar() {
                mobileSidebar.classList.add('show');
                mobileBackdrop.classList.add('show');
                document.body.style.overflow = 'hidden';
            }

            function hideMobileSidebar() {
                mobileSidebar.classList.remove('show');
                mobileBackdrop.classList.remove('show');
                document.body.style.overflow = '';
            }

            // Event listeners for mobile sidebar
            mobileSidebarToggle.addEventListener('click', showMobileSidebar);
            closeMobileSidebar.addEventListener('click', hideMobileSidebar);
            mobileBackdrop.addEventListener('click', hideMobileSidebar);

            // Close sidebar when clicking on nav links
            document.querySelectorAll('.mobile-nav .nav-link').forEach(link => {
                link.addEventListener('click', hideMobileSidebar);
            });

            // Handle window resize
            window.addEventListener('resize', function() {
                if (window.innerWidth >= 992) {
                    hideMobileSidebar();
                }
            });

            // Active state for mobile bottom nav
            const currentPath = window.location.pathname;
            document.querySelectorAll('.mobile-bottom-nav .nav-link').forEach(link => {
                if (link.getAttribute('href') === currentPath) {
                    link.classList.add('active');
                }
            });

            // Auto-hide mobile bottom nav on scroll
            let lastScrollTop = 0;
            const mobileBottomNav = document.querySelector('.mobile-bottom-nav');
            
            if (mobileBottomNav) {
                window.addEventListener('scroll', function() {
                    const scrollTop = window.pageYOffset || document.documentElement.scrollTop;
                    
                    if (scrollTop > lastScrollTop && scrollTop > 100) {
                        mobileBottomNav.style.transform = 'translateY(100%)';
                    } else {
                        mobileBottomNav.style.transform = 'translateY(0)';
                    }
                    
                    lastScrollTop = scrollTop;
                });
            }
        });
    </script>
    
    @yield('scripts')
</body>
</html>