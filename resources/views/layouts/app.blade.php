<!DOCTYPE html>
<html lang="id">
<head>
    <title>Aplikasi Laravel Saya</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
<body>
    @unless(isset($noNavbar))
        @include('navbar')
    @endunless
    <main style="padding: 2rem;">
        @yield('content') 
    </main>
    @stack('scripts')
</body>
</html>