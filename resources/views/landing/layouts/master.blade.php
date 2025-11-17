<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    @include('landing.layouts.head')
    <style>
        /* Show loader immediately */
        #loader {
            position: fixed;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            z-index: 9999;
            background: #007bff url('{{ asset('landing/images/favicon.png') }}') no-repeat center center;
            background-size: 80px 80px;
            transition: opacity 1s ease;
        }

        /* Hide body until loader fade */
        body {
            opacity: 0;
            transition: opacity 1s ease;
        }
        body.loaded {
            opacity: 1;
        }

        /* Go to top button */
        #goTopBtn {
            display: none;
            position: fixed;
            bottom: 30px;
            right: 30px;
            z-index: 100;
            font-size: 18px;
            background-color: #ffffff;
            color: #007bff;
            border: none;
            padding: 12px 16px;
            border-radius: 50%;
            cursor: pointer;
            box-shadow: 0 4px 6px rgba(0,0,0,0.3);
        }
        #goTopBtn:hover {
            background-color: #e6e6e6;
        }

        /* Sticky navbar */
        .navbar.sticky {
            position: fixed;
            top: 0;
            width: 100%;
            z-index: 999;
            transition: all 0.3s;
        }
    </style>
</head>

<body>

    <!-- Loader -->
    <div id="loader"></div>

    <!-- Navbar -->
    <nav id="navbar" class="navbar navbar-expand-lg navbar-light bg-white shadow-sm py-3">
        @include('landing.layouts.navbar')
    </nav>

    @yield('content')

    <!-- Footer -->
    <footer class="bg-dark text-light py-5">
        @include('landing.layouts.footer')
    </footer>

    <!-- Go to Top Button -->
    <button id="goTopBtn" title="Go to top">&#8679;</button>

    @include('landing.layouts.js')

    
</body>
</html>
