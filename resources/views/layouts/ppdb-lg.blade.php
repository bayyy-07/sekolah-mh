<!DOCTYPE html>
<html lang="id">
<head>
    
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PPDB - SMK Islam Al-Muhajirin</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100">
    @include('components.navbar-lg-ppdb')

    <main>
        @yield('content')
    </main>

    @include('components.footer')
</body>
</html>
