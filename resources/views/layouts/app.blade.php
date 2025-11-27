<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'My App')</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    @yield('styles')

</head>
<body class="flex flex-col min-h-screen">
    @include('layouts.partials.navbar')

    <main class="flex-grow">
        @yield('content')
    </main>

    @if (Route::currentRouteName() !== 'login')
        @include('layouts.partials.footer')
    @endif

    @if (Route::currentRouteName() !== 'properties.index')
        <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    @endif

    @yield('scripts')
</body>
</html>