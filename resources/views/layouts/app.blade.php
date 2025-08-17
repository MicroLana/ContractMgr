<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">
    <link rel="icon" href="{{ asset('favicon.ico') }}">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Contracts - Kenac Computer Systems</title>

    <link rel="stylesheet" href="{{ asset('css/simplebar.css') }}">
    <!-- Fonts CSS -->
    <link href="https://fonts.googleapis.com/css2?family=Overpass:ital,wght@0,100;0,200;0,300;0,400;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
    <!-- Icons CSS -->
    <link rel="stylesheet" href="{{ asset('css/feather.css') }}">
    <!-- Date Range Picker CSS -->
    <link rel="stylesheet" href="{{ asset('css/daterangepicker.css') }}">
    <!-- App CSS -->
    <link rel="stylesheet" href="{{ asset('css/app-light.css') }}" id="lightTheme">
    <link rel="stylesheet" href="{{ asset('css/app-dark.css') }}" id="darkTheme" disabled>

    @stack('styles')

    <!-- Scripts -->
{{--    @vite(['resources/sass/app.scss', 'resources/js/app.js'])--}}
    <livewire:styles />
</head>
<body class="vertical  light  ">
@if(auth()->user()->getRoleNames()->isNotEmpty())
    <div class="wrapper">

        <nav class="topnav navbar navbar-light">
            <button type="button" class="navbar-toggler text-muted mt-2 p-0 mr-3 collapseSidebar">
                <i class="fe fe-menu navbar-toggler-icon"></i>
            </button>
{{--            <form class="form-inline mr-auto searchform text-muted">--}}
{{--                <input class="form-control mr-sm-2 bg-transparent border-0 pl-4 text-muted" type="search" placeholder="Type something..." aria-label="Search">--}}
{{--            </form>--}}
            <ul class="nav">
                <li class="nav-item">
                    <a class="nav-link text-uppercase my-2" href="{{ route('user.profile') }}">{{ auth()->user()->firstname . ' ' . auth()->user()->lastname }}</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-muted my-2" href="#" id="modeSwitcher" data-mode="light">
                        <i class="fe fe-sun fe-16"></i>
                    </a>
                </li>
                <li class="nav-item nav-notif">
                    <a class="nav-link text-muted my-2" href="./#" data-toggle="modal" data-target=".modal-notif">
                        <span class="fe fe-bell fe-16"></span>
                        <span class="dot dot-md bg-success"></span>
                    </a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle text-muted pr-0" href="#" id="navbarDropdownMenuLink" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                  <span class="avatar avatar-sm mt-2">
                    <img src="{{ asset('assets/avatars/user.png') }}" alt="..." class="avatar-img rounded-circle">
                  </span>
                    </a>
                    <div class="dropdown-menu dropdown-menu-right" aria-labelledby="navbarDropdownMenuLink">
                        <a class="dropdown-item" href="{{ route('user.profile') }}"><span class="fe fe-user"></span>  Profile</a>
                        <a class="dropdown-item" href="#"><span class="fe fe-settings"></span>  Settings</a>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="dropdown-item"><span class="fe fe-log-out"></span>  Logout</button>
                        </form>
                    </div>
                </li>
            </ul>
        </nav>

        <aside class="sidebar-left border-right bg-white shadow" id="leftSidebar" data-simplebar>
            <a href="#" class="btn collapseSidebar toggle-btn d-lg-none text-muted ml-2 mt-3" data-toggle="toggle">
                <i class="fe fe-x"><span class="sr-only"></span></i>
            </a>
            <nav class="vertnav navbar navbar-light">
                <!-- nav bar -->
                <div class="w-100 d-flex">
                    <a class="navbar-brand mx-auto mt-2 flex-fill text-center" href="/dashboard">
                        <img src="{{ asset('assets/logo.png') }}" alt="KENAC" class=" mx-auto mb-4" width="160" height="35">
                    </a>
                </div>
                <ul class="navbar-nav flex-fill w-100">
                    <li class="nav-item dropdown">
                        <a href="{{ route('dashboard') }}" class="nav-link">
                            <i class="fe fe-home fe-16"></i>
                            <span class="ml-3 item-text">Dashboard</span><span class="sr-only">(current)</span>
                        </a>
                    </li>
                    <li class="nav-item dropdown">
                        <a href="{{ route('reports.index') }}" class="nav-link">
                            <i class="fe fe-bar-chart-2 fe-16"></i>
                            <span class="ml-3 item-text">Reports</span>
                        </a>
                    </li>
                </ul>
                @can('contract:write')
                    <p class="text-muted nav-heading mt-2 mb-1">
                        <span>Company Contracts</span>
                    </p>
                    <ul class="navbar-nav flex-fill w-100 mb-2">
                        <li class="nav-item dropdown">
                            <a href="{{ route('contract.index') }}" class="nav-link">
                                <i class="fe fe-file-text fe-16"></i>
                                <span class="ml-3 item-text">Business Contracts</span>
                            </a>
                        </li>
                        <li class="nav-item w-100">
                            <a class="nav-link" href="{{ route('loan.index') }}">
                                <i class="fe fe-file-text fe-16"></i>
                                <span class="ml-3 item-text">Loan Contracts</span>
                            </a>
                        </li>
                        <li class="nav-item w-100">
                            <a class="nav-link" href="{{ route('vehicle.index') }}">
                                <i class="fe fe-file-text fe-16"></i>
                                <span class="ml-3 item-text">Vehicle Contracts</span>
                            </a>
                        </li>
                        <li class="nav-item w-100">
                            <a class="nav-link" href="{{ route('license.index') }}">
                                <i class="fe fe-package fe-16"></i>
                                <span class="ml-3 item-text">Internal Licenses</span>
                            </a>
                        </li>
                    </ul>
                @endcan
                <p class="text-muted nav-heading mt-2 mb-1">
                    <span>Organizations</span>
                </p>
                <ul class="navbar-nav flex-fill w-100 mb-2">
                    <li class="nav-item w-100">
                        <a class="nav-link" href="{{ route('company.index') }}">
                            <i class="fe fe-command fe-16"></i>
                            <span class="ml-3 item-text">Companies</span>
                        </a>
                    </li>
                </ul>
                @can('employee:write')
                    <p class="text-muted nav-heading mt-2 mb-1">
                        <span>Employee Contracts</span>
                    </p>
                    <ul class="navbar-nav flex-fill w-100 mb-2">
                        <li class="nav-item w-100">
                            <a href="{{ route('employee.index') }}" class="nav-link">
                                <i class="fe fe-file-text fe-16"></i>
                                <span class="ml-3 item-text">Contracts</span>
                            </a>
                        </li>
                    </ul>
                    <ul class="navbar-nav flex-fill w-100 mb-2">
                        <li class="nav-item w-100">
                            <a href="{{ route('training.index') }}" class="nav-link">
                                <i class="fe fe-pen-tool fe-16"></i>
                                <span class="ml-3 item-text">Trainings</span>
                            </a>
                        </li>
                    </ul>
                    <ul class="navbar-nav flex-fill w-100 mb-2">
                        <li class="nav-item w-100">
                            <a href="{{ route('person.index') }}" class="nav-link">
                                <i class="fe fe-users fe-16"></i>
                                <span class="ml-3 item-text">Employees</span>
                            </a>
                        </li>
                    </ul>
                @endcan
{{--                <p class="text-muted nav-heading mt-4 mb-1">--}}
{{--                    <span>Calendar</span>--}}
{{--                </p>--}}

{{--                <ul class="navbar-nav flex-fill w-100 mb-2">--}}
{{--                    <li class="nav-item w-100">--}}
{{--                        <a href="{{ route('calendar') }}" class="nav-link">--}}
{{--                            <i class="fe fe-calendar fe-16"></i>--}}
{{--                            <span class="ml-3 item-text">Calendar</span>--}}
{{--                        </a>--}}
{{--                    </li>--}}
{{--                </ul>--}}
                <p class="text-muted nav-heading mt-2 mb-1">
                    <span>Archive</span>
                </p>
                <ul class="navbar-nav flex-fill w-100 mb-2">
                    <li class="nav-item dropdown">
                        <a href="#ui-elements" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle nav-link">
                            <i class="fe fe-archive fe-16"></i>
                            <span class="ml-3 item-text">Contracts Archive</span>
                        </a>
                        <ul class="collapse list-unstyled pl-4 w-100" id="ui-elements">
                            <li class="nav-item">
                                <a class="nav-link pl-3" href="{{ route('archive.business') }}"><span class="ml-1 item-text">Business Contracts</span></a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link pl-3" href="#"><span class="ml-1 item-text">Empoloyee Contracts</span></a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link pl-3" href="#"><span class="ml-1 item-text">Staff Loans</span></a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link pl-3" href="#"><span class="ml-1 item-text">Vehicle Loans</span></a>
                            </li>
                        </ul>
                    </li>
                </ul>
                @role('administrator')
                    <p class="text-muted nav-heading mt-2 mb-1">
                        <span>System Management</span>
                    </p>
                    <ul class="navbar-nav flex-fill w-100 mb-2">
                        <li class="nav-item w-100">
                            <a href="{{ route('category.index') }}" class="nav-link">
                                <i class="fe fe-settings fe-16"></i>
                                <span class="ml-3 item-text">Categories</span>
                            </a>
                        </li>
                        <li class="nav-item w-100">
                            <a href="{{ route('user.index') }}" class="nav-link">
                                <i class="fe fe-user-check fe-16"></i>
                                <span class="ml-3 item-text">Registered Users</span>
                            </a>
                        </li>
                        <li class="nav-item w-100">
                            <ul class="navbar-nav flex-fill w-100 mb-2">
                                <li class="nav-item dropdown">
                                    <a href="#authorization" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle nav-link">
                                        <i class="fe fe-anchor fe-16"></i>
                                        <span class="ml-3 item-text">Roles & Permissions</span>
                                    </a>
                                    <ul class="collapse list-unstyled pl-4 w-100" id="authorization">
                                        <li class="nav-item">
                                            <a class="nav-link pl-3" href="{{ route('roles.index') }}"><span class="ml-1 item-text">Roles</span></a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link pl-3" href="{{ route('permissions.index') }}"><span class="ml-1 item-text">Permissions</span></a>
                                        </li>
                                    </ul>
                                </li>
                            </ul>
                        </li>
                    </ul>
                    <p class="text-muted nav-heading mt-2 mb-1">
                        <span>System Activity</span>
                    </p>
                    <ul class="navbar-nav flex-fill w-100 mb-2">
                        <li class="nav-item w-100">
                            <a href="{{ route('activity.index') }}" class="nav-link">
                                <i class="fe fe-activity fe-16"></i>
                                <span class="ml-3  item-text">Activity Logs</span>
                            </a>
                        </li>
                    </ul>
                @endrole
            </nav>
        </aside>

        @yield('content')


    </div> <!-- .wrapper -->
@else
    <div class="wrapper vh-100">
        <div class="row align-items-center h-100">
            <div class="col-lg-3 col-md-4 col-10 mx-auto text-center">
                <a class="navbar-brand mx-auto mt-2 flex-fill text-center" href="/">
                    <img src="{{ asset('assets/logo.png') }}" class=" mx-auto mb-4" alt="..." width="180" height="40">
                </a>
                <p class="mb-3 mt-4">Good Day <span class="text-uppercase text-warning">{{ auth()->user()->firstname . ' ' . auth()->user()->lastname }}</span> your account is not active please contact your system administrator.</p>
                <p class="mt-4 mb-3 text-muted">&copy; Kenac Computer Systems: {{ date('Y') }}</p>
            </div>
        </div>
    </div>
@endif
<script src="{{ asset('js/jquery.min.js') }}"></script>
<script src="{{ asset('js/popper.min.js') }}"></script>
<script src="{{ asset('js/moment.min.js') }}"></script>
<script src="{{ asset('js/bootstrap.min.js') }}"></script>
<script src="{{ asset('js/simplebar.min.js') }}"></script>
<script src='{{ asset('js/daterangepicker.js') }}'></script>
<script src='{{ asset('js/jquery.stickOnScroll.js') }}'></script>
<script src="{{ asset('js/tinycolor-min.js') }}"></script>
<script src="{{ asset('js/config.js') }}"></script>
<script src="{{ asset('js/d3.min.js') }}"></script>
<script src="{{ asset('js/Chart.min.js') }}"></script>
<script>
    /* defined global options */
    Chart.defaults.global.defaultFontFamily = base.defaultFontFamily;
    Chart.defaults.global.defaultFontColor = colors.mutedColor;
</script>
<script src="{{ asset('js/gauge.min.js') }}"></script>
<script src="{{ asset('js/jquery.sparkline.min.js') }}"></script>
<script src="{{ asset('js/apexcharts.min.js') }}"></script>
<script src="{{ asset('js/apexcharts.custom.js') }}"></script>
<script src="{{ asset('js/apps.js') }}"></script>
@stack('scripts')
<livewire:scripts />
</body>
</html>
