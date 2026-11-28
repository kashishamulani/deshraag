<!DOCTYPE html>
<html lang="en">
<head>
    @include('admin.partials.header')
    <title>@yield('title') | Deshraag Admin</title>
    @stack('styles')
</head>

<body class="nav-md">
    <div class="container body">
        <div class="main_container">
            @include('admin.partials.left-menu')
            @include('admin.partials.top_nav')

            <div class="right_col" role="main">
                @yield('content')
            </div>

            @include('admin.partials.footer')
            @stack('scripts')
        </div>
    </div>
</body>
</html>