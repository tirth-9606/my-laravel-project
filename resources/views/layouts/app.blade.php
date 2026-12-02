<!DOCTYPE html>
<html @yield('html_attr')>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'GMCA Portal')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    @yield('head_scripts')
    <style>
        body { margin: 0; padding: 0; background-color: #f8fafc; font-family: Arial, sans-serif; }
        .navbar-container { display: grid; grid-template-columns: 1fr auto 1fr; align-items: center; padding: 6px 20px; background-color: lightgrey; box-sizing: border-box; min-height: 42px; }
        .nav-center { display: flex; align-items: center; justify-content: center; gap: 16px; }
        .nav-right { display: flex; justify-content: flex-end; align-items: center; gap: 10px; }
        .dropdown { position: relative; display: inline-block; }
        .dropbtn { color: purple; text-decoration: none; font-weight: bold; cursor: pointer; }
        .dropdown-content { display: none; position: absolute; background-color: #f9f9f9; min-width: 180px; max-height: 500px; overflow-y: auto; box-shadow: 0 8px 16px rgba(0,0,0,0.2); z-index: 1000; text-align: left; top: 100%; left: 0; }
        .dropdown-content a { color: purple !important; padding: 7px 12px; text-decoration: none; display: block; font-weight: normal; font-size: 13px; white-space: nowrap; }
        .dropdown-content a:hover { background-color: #e2e8f0; }
        .dropdown:hover .dropdown-content { display: block; }
        .php-menu-heading { background-color: #1e3c72; color: white; padding: 8px 12px; font-weight: bold; font-size: 13px; white-space: nowrap; }
        .nav-link-custom { color: purple; text-decoration: none; font-weight: bold; }
        .nav-link-custom:hover, .dropbtn:hover { color: #4b0082; }
        .btn-nav { padding: 5px 13px; border-radius: 4px; font-weight: bold; text-decoration: none; font-size: 13px; display: inline-block; }
        .btn-nav-login { background-color: #2a5298; color: #ffffff; border: 1px solid #1e3c72; }
        .btn-nav-reg { background-color: #ffffff; color: #2a5298; border: 1px solid #2a5298; }
        .btn-nav-logout { background-color: #dc2626; color: #ffffff; border: none; cursor: pointer; }
        @yield('extra_css')
    </style>
</head>
<body @yield('body_attr') vlink="purple" alink="purple" link="purple">

    @php
        $isHrAdmin = auth()->check() && auth()->user()->role === 'hr_manager';
    @endphp

    <table width="100%" border="0" cellpadding="0" cellspacing="0">
        <!-- HEADER -->
        <tr align="center" bgcolor="orange">
            <td colspan="3" style="padding: 18px 0;">
                <font color="white">
                    @if($isHrAdmin)
                        <h1 id="page-header-title" style="margin: 0; font-size: 34px;">
                            {{ auth()->user()->company->name ?? 'Company' }} — HR Admin Portal
                        </h1>
                        <h3 id="page-header-subtitle" style="margin: 5px 0 0 0; font-weight: normal;">
                            Recruitment &amp; Applicant Management Dashboard
                        </h3>
                    @else
                        <h1 id="page-header-title" style="margin: 0; font-size: 36px;">@yield('header_title', 'Welcome to Our Webpage')</h1>
                        <h3 id="page-header-subtitle" style="margin: 5px 0 0 0; font-weight: normal;">@yield('header_subtitle', 'Group 17 Student id : 26GMCA31, 26GMCA24, 26GMCA28')</h3>
                    @endif
                </font>
            </td>
        </tr>

        <!-- NAVBAR -->
        <tr>
            <td colspan="3">
                <div class="navbar-container">
                    <div></div>
                    <div class="nav-center">
                        @if($isHrAdmin)
                            <!-- HR Manager (Admin) ke liye sirf uska Dashboard link -->
                            <a class="nav-link-custom" href="{{ route('applications.view') }}">
                                {{ auth()->user()->company->name ?? 'Company' }} — Recruitment Dashboard
                            </a>
                        @else
                            <!-- Normal Users / Guests ke liye saare links -->
                            <a class="nav-link-custom" href="{{ route('home') }}">Home</a>

                            @php
                                $studentMap = ['abhay_111' => '101', 'tirth_111' => '102', 'vishvjitsinh_111' => '103'];
                                $activeStudentId = auth()->check() ? ($studentMap[strtolower(auth()->user()->username)] ?? null) : null;
                            @endphp

                            @if($activeStudentId)
                                <a class="nav-link-custom" href="{{ route('about', ['id' => $activeStudentId]) }}">AboutUs</a>
                            @else
                                <div class="dropdown">
                                    <span class="dropbtn">AboutUs &#9662;</span>
                                    <div class="dropdown-content">
                                        <a href="{{ route('about', ['id' => '101']) }}">26GMCA31 (Abhay)</a>
                                        <a href="{{ route('about', ['id' => '102']) }}">26GMCA24 (Tirth)</a>
                                        <a href="{{ route('about', ['id' => '103']) }}">26GMCA28 (Vishvjitsinh)</a>
                                    </div>
                                </div>
                            @endif

                            <a class="nav-link-custom" href="{{ route('application.form') }}">Job Application</a>
                            <a class="nav-link-custom" href="{{ route('calculator') }}">Calculator</a>

                            @auth
                                <a class="nav-link-custom" href="{{ route('applications.view') }}">My Applications</a>
                            @endauth

                            <!-- PHP PRACTICALS -->
                            <div class="dropdown">
                                <span class="dropbtn">PHP Practicals &#9662;</span>
                                <div class="dropdown-content">
                                    <div class="php-menu-heading">9. PHP Basics</div>
                                    <a href="/phpprograms/php_9_1.php">9.1 Max of 3 Values</a>
                                    <a href="/phpprograms/php_9_2.php">9.2 Print 1 to N</a>
                                    <a href="/phpprograms/php_9_3.php">9.3 Pyramid Patterns</a>
                                    <div class="php-menu-heading">10. PHP Array</div>
                                    <a href="/phpprograms/php_10_1_1.php">10.1.1 Print Array</a>
                                    <a href="/phpprograms/php_10_1_2.php">10.1.2 Reverse Array</a>
                                    <a href="/phpprograms/php_10_1_3.php">10.1.3 Merge Arrays</a>
                                    <a href="/phpprograms/php_10_1_4.php">10.1.4 Array Sum</a>
                                    <a href="/phpprograms/php_10_2_1.php">10.2.1 Print Name</a>
                                    <a href="/phpprograms/php_10_2_2.php">10.2.2 String Size</a>
                                    <div class="php-menu-heading">11. Control Structures</div>
                                    <a href="/phpprograms/php_11_1.php">11.1 Maximum &amp; Minimum</a>
                                    <a href="/phpprograms/php_11_2.php">11.2 Date &amp; Time</a>
                                    <a href="/phpprograms/php_11_3.php">11.3 User Profile</a>
                                    <a href="/phpprograms/php_11_4.php">11.4 String Operations</a>
                                </div>
                            </div>
                        @endif
                    </div>

                    <!-- LOGIN / LOGOUT -->
                    <div class="nav-right">
                        @guest
                            <a href="{{ route('login') }}" class="btn-nav btn-nav-login">Login</a>
                            <a href="{{ route('register') }}" class="btn-nav btn-nav-reg">Register</a>
                        @else
                            <span style="font-weight: bold; color: #1e3c72; font-size: 13px;">
                                Welcome, {{ auth()->user()->username }} 
                                ({{ $isHrAdmin ? 'HR Admin' : 'Member' }})
                            </span>
                            <form action="{{ route('logout') }}" method="POST" style="margin:0;">
                                @csrf
                                <button type="submit" class="btn-nav btn-nav-logout">Logout</button>
                            </form>
                        @endguest
                    </div>
                </div>
            </td>
        </tr>

        @yield('content')

        <!-- FOOTER -->
        <tr bgcolor="green">
            <td colspan="3" align="center" style="padding: 10px 0;">
                <font color="white">
                    <b>&copy; 2026 Government MCA College, Maninagar. All Rights Reserved.</b>
                </font>
            </td>
        </tr>
    </table>

    <script>
        window.ACTIVE_USERNAME = "{{ auth()->check() ? auth()->user()->username : '' }}";
    </script>
    @yield('body_scripts')
</body>
</html>