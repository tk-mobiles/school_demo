<!doctype html>
<html lang="km">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', config('app.name', 'ប្រព័ន្ធសាលារៀន'))</title>

    {{-- BOOTSTRAP --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- BOOTSTRAP ICONS --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    {{-- FLATPICKR CSS --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">

    {{-- DATETIME PICKER CSS --}}
    <link rel="stylesheet" href="{{ asset('css/app_blade/DatetimePickerSelection.css') }}">

    {{-- TURBO DRIVE --}}
    <script src="https://cdn.jsdelivr.net/npm/@hotwired/turbo@8.0.12/dist/turbo.es2017-umd.js"></script>

    {{-- VITE CSS & JS --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- CUSTOM CSS --}}
    <link rel="stylesheet" href="{{ asset('css/app_blade/sidebar.css') }}">
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">

    {{-- PAGE STYLES --}}
    @stack('styles')
</head>

<body>

    {{-- SIDEBAR --}}
    <aside class="sidebar" id="sidebar" data-turbo-permanent>

        {{-- BRAND --}}
        <div class="sidebar-brand">
            <div class="brand-logo">
                <i class="bi bi-mortarboard-fill"></i>
            </div>

            <div class="brand-text">
                <strong>ប្រព័ន្ធសាលារៀន</strong>
                <small>SCHOOL MANAGEMENT</small>
            </div>
        </div>

        {{-- SIDEBAR MENU --}}
        <ul class="sidebar-menu">

            {{-- DASHBOARD --}}
            <li>
                <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <i class="bi bi-house-door-fill"></i>
                    <span>ទំព័រដើម</span>
                </a>
            </li>

            {{-- STUDENT MANAGEMENT --}}
            <li class="menu-parent">

                <a href="#studentSubMenu" class="menu-toggle" aria-expanded="{{ request()->routeIs('students.*', 'student-types.*', 'student-stays.*', 'academic-years.*') ? 'true' : 'false' }}">

                    <span>
                        <i class="bi bi-people-fill"></i>
                        <span>សិស្ស</span>
                    </span>

                    <i class="bi bi-chevron-down menu-arrow"></i>
                </a>

                <ul class="collapse list-unstyled submenu {{ request()->routeIs('students.*', 'student-types.*', 'student-stays.*', 'academic-years.*') ? 'show' : '' }}" id="studentSubMenu">

                    <li>
                        <a href="{{ route('students.index') }}" class="{{ request()->routeIs('students.index') ? 'active' : '' }}">
                            <i class="bi bi-list-ul"></i>
                            <span>បញ្ជីសិស្សទាំងអស់</span>
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('students.create') }}" class="{{ request()->routeIs('students.create') ? 'active' : '' }}">
                            <i class="bi bi-person-plus-fill"></i>
                            <span>បន្ថែមសិស្សថ្មី</span>
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('student-types.index') }}" class="{{ request()->routeIs('student-types.*') ? 'active' : '' }}">
                            <i class="bi bi-person-plus-fill"></i>
                            <span>ប្រភេទសិស្ស</span>
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('student-stays.index') }}" class="{{ request()->routeIs('student-stays.*') ? 'active' : '' }}">
                            <i class="bi bi-person-plus-fill"></i>
                            <span>ការស្នាក់នៅ</span>
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('academic-years.index') }}" class="{{ request()->routeIs('academic-years.*') ? 'active' : '' }}">
                            <i class="bi bi-calendar-range"></i>
                            <span>ឆ្នាំសិក្សា</span>
                        </a>
                    </li>

                </ul>
            </li>

            {{-- CLASS MANAGEMENT --}}
            <li class="menu-parent">

                <a href="#classSubMenu" class="menu-toggle" aria-expanded="{{ request()->routeIs('schoolclass.*', 'classlevels.*', 'classtypes.*', 'studentclass.*') ? 'true' : 'false' }}">

                    <span>
                        <i class="bi bi-book-fill"></i>
                        <span>ថ្នាក់រៀន</span>
                    </span>

                    <i class="bi bi-chevron-down menu-arrow"></i>
                </a>

                <ul class="collapse list-unstyled submenu {{ request()->routeIs('schoolclass.*', 'classlevels.*', 'classtypes.*', 'studentclass.*') ? 'show' : '' }}" id="classSubMenu">

                    <li>
                        <a href="{{ route('schoolclass.index') }}" class="{{ request()->routeIs('schoolclass.*') ? 'active' : '' }}">
                            <i class="bi bi-journal-bookmark-fill"></i>
                            <span>បញ្ជីថ្នាក់រៀន</span>
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('studentclass.index') }}" class="{{ request()->routeIs('studentclass.*') ? 'active' : '' }}">
                            <i class="bi bi-person-lines-fill"></i>
                            <span>ចាត់សិស្សចូលថ្នាក់</span>
                        </a>
                    </li>

                    <li>
                        <a href="#">
                            <i class="bi bi-clock-history"></i>
                            <span>ប្រវត្តិថ្នាក់របស់សិស្ស</span>
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('classlevels.index') }}" class="{{ request()->routeIs('classlevels.*') ? 'active' : '' }}">
                            <i class="bi bi-diagram-3-fill"></i>
                            <span>កម្រិតថ្នាក់</span>
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('classtypes.index') }}" class="{{ request()->routeIs('classtypes.*') ? 'active' : '' }}">
                            <i class="bi bi-translate"></i>
                            <span>ប្រភេទថ្នាក់</span>
                        </a>
                    </li>

                </ul>
            </li>

            {{-- ROOM MANAGEMENT --}}
            <li class="menu-parent">

                <a href="#roomSubMenu" class="menu-toggle" aria-expanded="{{ request()->routeIs('rooms.*', 'studentroom.*') ? 'true' : 'false' }}">

                    <span>
                        <i class="bi bi-door-open-fill"></i>
                        <span>បន្ទប់រៀន</span>
                    </span>

                    <i class="bi bi-chevron-down menu-arrow"></i>
                </a>

                <ul class="collapse list-unstyled submenu {{ request()->routeIs('rooms.*', 'studentroom.*') ? 'show' : '' }}" id="roomSubMenu">

                    <li>
                        <a href="{{ route('rooms.index') }}" class="{{ request()->routeIs('rooms.*') ? 'active' : '' }}">
                            <i class="bi bi-door-closed-fill"></i>
                            <span>បញ្ជីបន្ទប់រៀន</span>
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('studentroom.index') }}" class="{{ request()->routeIs('studentroom.*') ? 'active' : '' }}">
                            <i class="bi bi-people-fill"></i>
                            <span>ចាត់សិស្សចូលបន្ទប់</span>
                        </a>
                    </li>

                </ul>
            </li>

            {{-- TEACHER MANAGEMENT --}}
            <li class="menu-parent">

                <a href="#teacherSubMenu" class="menu-toggle" aria-expanded="{{ request()->routeIs('teachers.*') ? 'true' : 'false' }}">

                    <span>
                        <i class="bi bi-person-badge-fill"></i>
                        <span>គ្រូបង្រៀន</span>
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

            {{-- SCORE MANAGEMENT --}}
            <li class="menu-parent">

                <a href="#scoreSubMenu" class="menu-toggle" aria-expanded="{{ request()->routeIs('scores.*') ? 'true' : 'false' }}">

                    <span>
                        <i class="bi bi-journal-check"></i>
                        <span>ពិន្ទុសិស្ស</span>
                    </span>

                    <i class="bi bi-chevron-down menu-arrow"></i>
                </a>

                <ul class="collapse list-unstyled submenu {{ request()->routeIs('scores.*') ? 'show' : '' }}" id="scoreSubMenu">

                    <li>
                        <a href="{{ route('scores.index') }}" class="{{ request()->routeIs('scores.index') ? 'active' : '' }}">
                            <i class="bi bi-list-ul"></i>
                            <span>បញ្ជីពិន្ទុសិស្ស</span>
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('scores.create') }}" class="{{ request()->routeIs('scores.create') ? 'active' : '' }}">
                            <i class="bi bi-pencil-square"></i>
                            <span>បញ្ចូលពិន្ទុសិស្ស</span>
                        </a>
                    </li>

                </ul>
            </li>

            {{-- SUBJECT MANAGEMENT --}}
            <li class="menu-parent">

                <a href="#subjectSubMenu" class="menu-toggle" aria-expanded="{{ request()->routeIs('subjects.*', 'sub-subjects.*', 'class-subjects.*') ? 'true' : 'false' }}">

                    <span>
                        <i class="bi bi-journal-bookmark-fill"></i>
                        <span>មុខវិជ្ជា</span>
                    </span>

                    <i class="bi bi-chevron-down menu-arrow"></i>
                </a>

                <ul class="collapse list-unstyled submenu {{ request()->routeIs('subjects.*', 'sub-subjects.*', 'class-subjects.*') ? 'show' : '' }}" id="subjectSubMenu">

                    <li>
                        <a href="{{ route('subjects.index') }}" class="{{ request()->routeIs('subjects.index') ? 'active' : '' }}">
                            <i class="bi bi-list-ul"></i>
                            <span>បញ្ជីមុខវិជ្ជាទាំងអស់</span>
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('subjects.create') }}" class="{{ request()->routeIs('subjects.create') ? 'active' : '' }}">
                            <i class="bi bi-plus-circle-fill"></i>
                            <span>បន្ថែមមុខវិជ្ជាថ្មី</span>
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('sub-subjects.index') }}" class="{{ request()->routeIs('sub-subjects.*') ? 'active' : '' }}">
                            <i class="bi bi-book-half"></i>
                            <span>មុខវិជ្ជារង</span>
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('class-subjects.index') }}" class="{{ request()->routeIs('class-subjects.*') ? 'active' : '' }}">
                            <i class="bi bi-journal-bookmark"></i>
                            <span>កំណត់មុខវិជ្ជាតាមថ្នាក់</span>
                        </a>
                    </li>

                </ul>
            </li>

            {{-- FINANCIAL MANAGEMENT --}}
            <li class="menu-parent">

                <a href="#feeSubMenu" class="menu-toggle" aria-expanded="{{ request()->routeIs('fees.*') ? 'true' : 'false' }}">

                    <span>
                        <i class="bi bi-cash-coin"></i>
                        <span>បង់ថ្លៃសិក្សា</span>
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

                    <li>
                        <a href="#">
                            <i class="bi bi-cash-stack"></i>
                            <span>ការបង់ប្រាក់</span>
                        </a>
                    </li>

                </ul>
            </li>

            {{-- REPORTS --}}
            <li>
                <a href="#">
                    <i class="bi bi-graph-up-arrow"></i>
                    <span>របាយការណ៍</span>
                </a>
            </li>

            {{-- SETTINGS --}}
            <li>
                <a href="#">
                    <i class="bi bi-gear-fill"></i>
                    <span>ការកំណត់ប្រព័ន្ធ</span>
                </a>
            </li>

        </ul>

        {{-- SIDEBAR USER --}}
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
            <a href="{{ route('logout') }}" class="logout-button" data-logout>
                <i class="bi bi-power"></i>
                ចាកចេញ
            </a>

            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none" data-turbo="false">
                @csrf
            </form>

        </div>
        @endauth

    </aside>

    {{-- SIDEBAR TOGGLE --}}
    <button type="button" class="sidebar-toggle" id="sidebarToggle" data-turbo-permanent>
        <i class="bi bi-chevron-left"></i>
    </button>

    {{-- MAIN CONTENT --}}
    <main class="main-content" id="mainContent">

        <div class="content-area" id="mainContentArea">
            @yield('content')
        </div>

        {{-- FOOTER --}}
        <footer class="footer">
            រក្សាសិទ្ធិគ្រប់យ៉ាង © {{ date('Y') }}
            {{ config('app.name', 'ប្រព័ន្ធសាលារៀន') }}
        </footer>

    </main>

    {{-- JAVASCRIPT LIBRARIES --}}

    {{-- JQUERY --}}
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    {{-- FLATPICKR --}}
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

    {{-- SWEETALERT --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    {{-- BOOTSTRAP --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>

    {{-- DATETIME PICKER --}}
    <script src="{{ asset('js/LayoutBladeControll/app_blade/DatetimePickerSelection.js') }}"></script>

    {{-- SIDEBAR SCRIPT --}}
    <script src="{{ asset('js/LayoutBladeControll/app_blade/sidebar.js') }}"></script>

    {{-- PAGE SCRIPTS --}}
    @stack('scripts')

</body>
</html>
