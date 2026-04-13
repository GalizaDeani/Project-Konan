<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Konan BPS')</title> 
    
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap-icons/bootstrap-icons.css') }}">

    <link rel="stylesheet" href="{{ asset('css/main.css') }}">
</head>
<body>

<div class="sidebar-overlay" id="overlay" onclick="toggleSidebar()"></div>

<div class="wrapper">
    
    @include('layouts.sidebar')

    <main class="main-content">
        <button class="mobile-toggle-btn" onclick="toggleSidebar()">
            <i class="bi bi-list"></i> Menu
        </button>

        @yield('content')
    </main>

</div>

<script src="{{ asset('js/layouts.js') }}"></script>

@stack('scripts')    
</body>
</html>