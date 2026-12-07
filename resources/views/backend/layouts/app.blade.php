<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale() ?? 'en') }}">


<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Admin Dashboard — LIVA')</title>

    <!-- Bootstrap 5.3.3 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">


    <!-- Custom Admin CSS -->
    <link rel="stylesheet" href="{{ asset('backend/css/admin.css') }}">

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    @stack('styles')
</head>


<body>
    <!-- Mobile Overlay -->
    <div class="overlay" id="overlay"></div>

    @include('backend.partials.sidebar')

    <!-- Main Content -->
    <main class="main" id="main">
        @include('backend.partials.topbar')

        <section class="content" id="content">
            @yield('content')
        </section>
    </main>

    <form id="adminLogoutForm" action="{{ route('admin.logout') }}" method="POST" class="d-none">
        @csrf
    </form>

    <script
        src="{{ asset('backend/js/admin.js') }}?v={{ file_exists(public_path('backend/js/admin.js')) ? filemtime(public_path('backend/js/admin.js')) : '1.0.0' }}">
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    @stack('scripts')
</body>

</html>
