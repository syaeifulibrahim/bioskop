<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>{{ config('app.name', 'Bioskop') }}</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-100">

    @include('layouts.navigation')

    <div class="flex">
        @auth
            @if(in_array(auth()->user()->role, ['admin','staff']))
                @include('layouts.sidebar')
            @endif
        @endauth

        <main class="flex-1 p-6">
            @yield('content')
        </main>
    </div>

</body>
</html>
