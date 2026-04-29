<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin - K-BeriNews</title>

    <!-- Material Symbols Icons -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50">

    {{-- NAVBAR ADMIN --}}
    @include('layouts.navigation')

    {{-- SIDEBAR ADMIN --}}
    @include('admin.sidebar')

    {{-- CONTENT --}}
    <main class="pt-16 ms-64">
        <div class="p-6">
            {{ $slot }}
        </div>
    </main>

</body>
</html>