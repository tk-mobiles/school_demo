<!doctype html>
<html lang="km">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', config('app.name', 'ប្រព័ន្ធគ្រប់គ្រងសាលារៀន'))</title>

    {{-- BOOTSTRAP --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- BOOTSTRAP ICONS --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    {{-- VITE --}}
    @vite(['resources/js/app.js'])

    {{-- CUSTOM CSS --}}
    <link rel="stylesheet" href="{{ asset('css/sidebar.css') }}">
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">

    @stack('styles')
</head>

<body>

    {{-- =====================================================
         SIDEBAR
    ====================================================== --}}
    <aside class="sidebar" id="sidebar">

        {{-- BRAND --}}
        <div class="sidebar-brand">

            <div class="brand-logo">
                <i class="bi bi-mortarboard-fill"></i>
            </div>

            <div class="brand-text">
                <strong>ប្រព័ន្ធគ្រប់គ្រងសាលារៀន</strong>
                <small>SCHOOL MANAGEMENT</small>
            </div>

        </div>


        {{-- =================================================
             SIDEBAR MENU
        ================================================== --}}
        <ul class="sidebar-menu">

            {{-- DASHBOARD --}}
            <li>
                <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">

                    <i class="bi bi-house-door-fill"></i>
                    <span>ទំព័រដើម</span>

                </a>
            </li>


            {{-- =================================================
                 STUDENT MANAGEMENT
            ================================================== --}}
            <li class="menu-section">
                <span>ការគ្រប់គ្រងសិស្ស</span>
            </li>

            <li class="menu-parent">

                <a href="#studentSubMenu" data-bs-toggle="collapse" aria-expanded="{{ request()->routeIs('students.*') ? 'true' : 'false' }}" class="menu-toggle">

                    <span>
                        <i class="bi bi-people-fill"></i>
                        <span>គ្រប់គ្រងសិស្ស</span>
                    </span>

                    <i class="bi bi-chevron-down menu-arrow"></i>

                </a>


                <ul class="collapse list-unstyled submenu {{ request()->routeIs('students.*') ? 'show' : '' }}" id="studentSubMenu">

                    {{-- STUDENT LIST --}}
                    <li>
                        <a href="{{ route('students.index') }}" class="{{ request()->routeIs('students.index') ? 'active' : '' }}">

                            <i class="bi bi-list-ul"></i>
                            <span>បញ្ជីសិស្សទាំងអស់</span>

                        </a>
                    </li>

                    {{-- ADD STUDENT --}}
                    <li>
                        <a href="{{ route('students.create') }}" class="{{ request()->routeIs('students.create') ? 'active' : '' }}">

                            <i class="bi bi-person-plus-fill"></i>
                            <span>បន្ថែមសិស្សថ្មី</span>

                        </a>
                    </li>

                </ul>

            </li>


            {{-- =================================================
                 CLASS AND ROOM MANAGEMENT
            ================================================== --}}
            <li class="menu-section">
                <span>ការគ្រប់គ្រងថ្នាក់ និងបន្ទប់</span>
            </li>

            <li class="menu-parent">

                <a href="#classSubMenu" data-bs-toggle="collapse" aria-expanded="{{ request()->routeIs(
                       'schoolclass.*',
                       'classlevels.*',
                       'classtypes.*',
                       'studentclass.*',
                       'rooms.*',
                       'studentroom.*'
                   ) ? 'true' : 'false' }}" class="menu-toggle">

                    <span>
                        <i class="bi bi-book-fill"></i>
                        <span>គ្រប់គ្រងថ្នាក់</span>
                    </span>

                    <i class="bi bi-chevron-down menu-arrow"></i>

                </a>


                <ul class="collapse list-unstyled submenu {{ request()->routeIs(
                    'schoolclass.*',
                    'classlevels.*',
                    'classtypes.*',
                    'studentclass.*',
                    'rooms.*',
                    'studentroom.*'
                ) ? 'show' : '' }}" id="classSubMenu">


                    {{-- SCHOOL CLASS --}}
                    <li>
                        <a href="{{ route('schoolclass.index') }}" class="{{ request()->routeIs('schoolclass.*') ? 'active' : '' }}">

                            <i class="bi bi-journal-bookmark-fill"></i>
                            <span>គ្រប់គ្រងថ្នាក់រៀន</span>

                        </a>
                    </li>


                    {{-- STUDENT CLASS ASSIGNMENT --}}
                    <li>
                        <a href="{{ route('studentclass.index') }}" class="{{ request()->routeIs('studentclass.*') ? 'active' : '' }}">

                            <i class="bi bi-person-lines-fill"></i>
                            <span>ចាត់សិស្សចូលថ្នាក់</span>

                        </a>
                    </li>


                    {{-- ROOM MANAGEMENT --}}
                    <li>
                        <a href="{{ route('rooms.index') }}" class="{{ request()->routeIs('rooms.*') ? 'active' : '' }}">

                            <i class="bi bi-door-open-fill"></i>
                            <span>គ្រប់គ្រងបន្ទប់រៀន</span>

                        </a>
                    </li>


                    {{-- STUDENT ROOM ASSIGNMENT --}}
                    <li>
                        <a href="{{ route('studentroom.index') }}" class="{{ request()->routeIs('studentroom.*') ? 'active' : '' }}">

                            <i class="bi bi-people-fill"></i>
                            <span>ចាត់សិស្សចូលបន្ទប់</span>

                        </a>
                    </li>


                    {{-- STUDENT CLASS HISTORY --}}
                    <li>
                        <a href="#">

                            <i class="bi bi-clock-history"></i>
                            <span>ប្រវត្តិថ្នាក់របស់សិស្ស</span>

                        </a>
                    </li>


                    {{-- CLASS LEVEL --}}
                    <li>
                        <a href="{{ route('classlevels.index') }}" class="{{ request()->routeIs('classlevels.*') ? 'active' : '' }}">

                            <i class="bi bi-diagram-3-fill"></i>
                            <span>គ្រប់គ្រងកម្រិតថ្នាក់</span>

                        </a>
                    </li>


                    {{-- CLASS TYPE --}}
                    <li>
                        <a href="{{ route('classtypes.index') }}" class="{{ request()->routeIs('classtypes.*') ? 'active' : '' }}">

                            <i class="bi bi-translate"></i>
                            <span>គ្រប់គ្រងប្រភេទថ្នាក់</span>

                        </a>
                    </li>

                </ul>

            </li>


            {{-- =================================================
                 OTHER MANAGEMENT
            ================================================== --}}
            <li class="menu-section">
                <span>ការគ្រប់គ្រងផ្សេងៗ</span>
            </li>


            {{-- TEACHER MANAGEMENT --}}
            <li class="menu-parent">

                <a href="#teacherSubMenu" data-bs-toggle="collapse" aria-expanded="{{ request()->routeIs('teachers.*') ? 'true' : 'false' }}" class="menu-toggle">

                    <span>
                        <i class="bi bi-person-badge-fill"></i>
                        <span>គ្រប់គ្រងគ្រូបង្រៀន</span>
                    </span>

                    <i class="bi bi-chevron-down menu-arrow"></i>

                </a>


                <ul class="collapse list-unstyled submenu {{ request()->routeIs('teachers.*') ? 'show' : '' }}" id="teacherSubMenu">

                    <li>
                        <a href="{{ route('teachers.index') }}" class="{{ request()->routeIs('teachers.index') ? 'active' : '' }}">

                            <i class="bi bi-list-ul"></i>
                            <span>បញ្ជីគ្រូបង្រៀន</span>

                        </a>
                    </li>

                    <li>
                        <a href="{{ route('teachers.create') }}" class="{{ request()->routeIs('teachers.create') ? 'active' : '' }}">

                            <i class="bi bi-person-plus-fill"></i>
                            <span>បន្ថែមគ្រូបង្រៀន</span>

                        </a>
                    </li>

                </ul>

            </li>


            {{-- CATEGORY MANAGEMENT --}}
            <li>
                <a href="{{ route('category.index') }}" class="{{ request()->routeIs('category.*') ? 'active' : '' }}">

                    <i class="bi bi-grid-fill"></i>
                    <span>គ្រប់គ្រងប្រភេទ</span>

                </a>
            </li>


            {{-- =================================================
                 FINANCIAL MANAGEMENT
            ================================================== --}}
            <li class="menu-section">
                <span>ការគ្រប់គ្រងហិរញ្ញវត្ថុ</span>
            </li>


            {{-- FEE MANAGEMENT --}}
            <li class="menu-parent">

                <a href="#feeSubMenu" data-bs-toggle="collapse" aria-expanded="{{ request()->routeIs('fees.*') ? 'true' : 'false' }}" class="menu-toggle">

                    <span>
                        <i class="bi bi-cash-coin"></i>
                        <span>គ្រប់គ្រងថ្លៃសិក្សា</span>
                    </span>

                    <i class="bi bi-chevron-down menu-arrow"></i>

                </a>


                <ul class="collapse list-unstyled submenu {{ request()->routeIs('fees.*') ? 'show' : '' }}" id="feeSubMenu">

                    <li>
                        <a href="{{ route('fees.index') }}" class="{{ request()->routeIs('fees.index') ? 'active' : '' }}">

                            <i class="bi bi-list-ul"></i>
                            <span>បញ្ជីថ្លៃសិក្សា</span>

                        </a>
                    </li>

                    <li>
                        <a href="{{ route('fees.create') }}" class="{{ request()->routeIs('fees.create') ? 'active' : '' }}">

                            <i class="bi bi-plus-circle-fill"></i>
                            <span>បន្ថែមថ្លៃសិក្សា</span>

                        </a>
                    </li>

                </ul>

            </li>


            {{-- PAYMENT MANAGEMENT --}}
            <li>
                <a href="#">

                    <i class="bi bi-cash-stack"></i>
                    <span>គ្រប់គ្រងការបង់ប្រាក់</span>

                </a>
            </li>


            {{-- =================================================
                 REPORT AND SYSTEM
            ================================================== --}}
            <li class="menu-section">
                <span>របាយការណ៍ និងប្រព័ន្ធ</span>
            </li>


            {{-- REPORTS --}}
            <li>
                <a href="#">

                    <i class="bi bi-graph-up-arrow"></i>
                    <span>របាយការណ៍</span>

                </a>
            </li>


            {{-- SYSTEM SETTINGS --}}
            <li>
                <a href="#">

                    <i class="bi bi-gear-fill"></i>
                    <span>ការកំណត់ប្រព័ន្ធ</span>

                </a>
            </li>

        </ul>


        {{-- =================================================
             SIDEBAR USER
        ================================================== --}}
        @auth

        <div class="sidebar-user">

            <div class="user-info">

                <div class="user-avatar">
                    <i class="bi bi-person-fill"></i>
                </div>

                <div class="user-details">
                    <small>អ្នកកំពុងប្រើប្រាស់៖</small>
                    <strong>{{ auth()->user()->name }}</strong>
                </div>

            </div>


            {{-- LOGOUT --}}
            <a href="{{ route('logout') }}" class="logout-button" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">

                <i class="bi bi-power"></i>
                ចាកចេញ

            </a>


            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">

                @csrf

            </form>

        </div>

        @endauth

    </aside>


    {{-- =====================================================
         SIDEBAR TOGGLE
    ====================================================== --}}
    <button type="button" class="sidebar-toggle" id="sidebarToggle">

        <i class="bi bi-chevron-left"></i>

    </button>


    {{-- =====================================================
         MAIN CONTENT
    ====================================================== --}}
    <main class="main-content" id="mainContent">

        <div class="content-area">

            @yield('content')

        </div>


        {{-- FOOTER --}}
        <footer class="footer">

            រក្សាសិទ្ធិគ្រប់យ៉ាង © {{ date('Y') }}

            {{ config('app.name', 'ប្រព័ន្ធគ្រប់គ្រងសាលារៀន') }}

        </footer>

    </main>


    {{-- =====================================================
         JAVASCRIPT
    ====================================================== --}}

    {{-- JQUERY --}}
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    {{-- SWEETALERT --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    {{-- BOOTSTRAP --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>


    {{-- SIDEBAR TOGGLE SCRIPT --}}
    <script>
        document.getElementById('sidebarToggle').addEventListener('click', function() {

            document.body.classList.toggle('sidebar-collapsed');

            const icon = this.querySelector('i');

            icon.classList.toggle('bi-chevron-left');
            icon.classList.toggle('bi-chevron-right');

        });

    </script>


    {{-- PAGE SCRIPTS --}}
    @stack('scripts')

</body>
</html>
