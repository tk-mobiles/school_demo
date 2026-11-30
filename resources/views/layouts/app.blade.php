<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Page Title -->
    <title>
        @yield('title', config('app.name', 'School System'))
    </title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Vite -->
    @vite(['resources/js/app.js'])

    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/sidebar.css') }}">
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">

    <!-- Page CSS -->
    @stack('styles')

</head>

<body>

    <!-- =====================
         SIDEBAR
    ====================== -->
    <div class="sidebar">

        <a href="{{ url('/home') }}" class="sidebar-brand">
            <i class="bi bi-mortarboard-fill"></i>
            School System
        </a>

        <ul class="sidebar-menu">

            <!-- Dashboard -->
            <li>
                <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">

                    <i class="bi bi-speedometer2"></i>
                    Dashboard

                </a>
            </li>

            <!-- Students -->
            <li>
                <a href="{{ route('students.index') }}" class="{{ request()->routeIs('students.*') ? 'active' : '' }}">

                    <i class="bi bi-person-plus-fill"></i>
                    Students

                </a>
            </li>
            <li>
                <a href="{{ route('category.index') }}" class="{{ request()->routeIs('category.*') ? 'active' : '' }}">
                    <i class="bi bi-grid"></i>
                    Category
                </a>
            </li>
            <!-- Teachers -->
            <li>
                <a href="{{ route('teachers.index') }}" class="{{ request()->routeIs('teachers.*') ? 'active' : '' }}">

                    <i class="bi bi-person-badge-fill"></i>
                    Teachers

                </a>
            </li>

            <!-- Class -->
            <li>
                <a href="#">
                    <i class="bi bi-book-fill"></i>
                    Class
                </a>
            </li>

            <!-- Room -->
            <li>
                <a href="#">
                    <i class="bi bi-door-open-fill"></i>
                    Room
                </a>
            </li>

            <!-- Shift -->
            <li>
                <a href="#">
                    <i class="bi bi-clock-fill"></i>
                    Shift
                </a>
            </li>

            <!-- Payments -->
            <li>
                <a href="#">
                    <i class="bi bi-cash-stack"></i>
                    Payments
                </a>
            </li>

            <!-- Reports -->
            <li>
                <a href="#">
                    <i class="bi bi-graph-up-arrow"></i>
                    Reports
                </a>
            </li>

            <!-- Settings -->
            <li>
                <a href="#">
                    <i class="bi bi-gear-fill"></i>
                    Settings
                </a>
            </li>

        </ul>

    </div>


    <!-- =====================
         MAIN CONTENT
    ====================== -->
    <div class="main-content">

        <!-- =====================
             PROFILE BAR
        ====================== -->
        <div class="profile-bar">

            <div>
                <h5 class="mb-0">

                    @if(request()->routeIs('dashboard'))

                    Dashboard

                    @elseif(request()->routeIs('students.*'))

                    Manage Students

                    @elseif(request()->routeIs('teachers.*'))

                    Manage Teachers

                    @else

                    School System

                    @endif

                </h5>
            </div>


            <!-- USER PROFILE -->
            @auth

            <div class="dropdown">

                <button class="profile-button dropdown-toggle" type="button" data-bs-toggle="dropdown"
                    aria-expanded="false">

                    <span class="profile-icon">
                        <i class="bi bi-person-fill"></i>
                    </span>

                    <span>{{ auth()->user()->name }}</span>

                </button>


                <ul class="dropdown-menu dropdown-menu-end">

                    <li>
                        <span class="dropdown-item-text">

                            <strong>{{ auth()->user()->name }}</strong>

                            <br>

                            <small>{{ auth()->user()->email }}</small>

                        </span>
                    </li>


                    <li>
                        <hr class="dropdown-divider">
                    </li>


                    <!-- LOGOUT -->
                    <li>

                        <a class="dropdown-item text-danger" href="{{ route('logout') }}" onclick="event.preventDefault();
                               document.getElementById('logout-form').submit();">

                            <i class="bi bi-box-arrow-right me-2"></i>
                            Logout

                        </a>

                    </li>

                </ul>

            </div>


            <!-- LOGOUT FORM -->
            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">

                @csrf

            </form>

            @endauth

        </div>


        <!-- =====================
             PAGE CONTENT
        ====================== -->
        <div class="content-area">

            @yield('content')

        </div>


        <!-- =====================
             FOOTER
        ====================== -->
        <div class="footer">

            © {{ date('Y') }}
            {{ config('app.name', 'School System') }}

        </div>

    </div>


    <!-- =====================
         JAVASCRIPT LIBRARIES
    ====================== -->

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>


    <!-- =====================
         PAGE SCRIPTS
    ====================== -->

    @stack('scripts')

</body>

</html>