<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') - SIPAKAR</title>

    <!-- Google Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        body { font-family: 'Inter', sans-serif; }
        [x-cloak] { display: none !important; }
        .bg-custom { background-image: url("{{ asset('images/bg-login.jpeg') }}"); background-size: 100% 100%; background-position: center; background-repeat: no-repeat; }
    </style>
    @stack('styles')
</head>
<body class="h-screen overflow-hidden bg-cover bg-center bg-no-repeat text-slate-800 antialiased"
      style="background-image: url('{{ asset('images/bg-login.jpeg') }}');">

    <!-- Layout Wrapper -->
    <div class="flex flex-row h-screen w-full overflow-hidden">

        @php
            $role = auth()->user()->role ?? 'admin';
        @endphp

        <!-- Sidebar -->
        @include('partials.sidebar.' . $role)

        <!-- Main Container -->
        <div class="flex-1 flex flex-col min-w-0 h-screen overflow-hidden">

            <div class="m-10">
                <!-- Topbar Dinamis Sesuai Role -->
                @include('partials.topbar.' . $role)
            </div>

            <!-- Main Content -->
            <main class="flex-1 overflow-y-auto px-6 pb-6">
                @yield('content')
            </main>

        </div>
    </div>

</body>
</html>