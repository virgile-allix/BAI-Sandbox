<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    {{-- SECURITY NOTE:
         No CSP, no security headers → intentional vulnerabilities !!!!!!!!!!!! n--}}
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Sandbox</title>

    {{-- Tailwind (from Breeze build) --}}
    @vite(['resources/css/app.css', 'resources/js/app.js', 'resources/css/cookie-banner.css', 'resources/js/cookie-banner.js', 'resources/css/footer.css'])
</head>

<body class="bg-gray-100 min-h-screen flex flex-col">

{{-- Top navigation bar --}}
<nav class="bg-white shadow mb-6">
    <div class="max-w-7xl mx-auto px-4 py-4 flex justify-between">

        <div class="flex space-x-4">
            <a href="{{ route('ideas.index') }}" class="font-bold">Idées</a>
            @auth
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('logs.index') }}">Logs</a>
                    <a href="{{ route('admin.users.index') }}">Utilisateurs</a>
                @endif
            @endauth
        </div>

        <div class="flex space-x-4">
            @auth
                <span>{{ auth()->user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="text-red-600">Logout</button>
                </form>
            @else
                <a href="{{ route('login') }}">Login</a>
                <a href="{{ route('register') }}">Register</a>
            @endauth
        </div>

    </div>
</nav>

{{-- Main content section --}}
<main class="flex-grow max-w-7xl mx-auto px-4 mb-6 w-full">
    @yield('content')
</main>

{{-- Footer --}}
<x-footer />

{{-- Cookie Banner --}}
<x-cookie-banner />

</body>
</html>
