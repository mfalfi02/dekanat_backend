<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') | Antrean Dekanat</title>
    @vite('resources/css/app.css')
    @vite('resources/js/app.js')
</head>
<body class="bg-gray-50 dark:bg-gray-900 text-gray-800 dark:text-gray-100">
    <div class="min-h-screen flex flex-col">
        {{-- Navbar --}}
        <header class="bg-white dark:bg-gray-800 shadow p-4 flex justify-between items-center">
            <h1 class="font-bold text-xl">Antrean Dekanat</h1>
            <nav>
                <ul class="flex gap-4">
                    <li><a href="{{ route('dashboard') }}" class="hover:text-blue-500">Dashboard</a></li>
                    <li><a href="{{ route('logout') }}" class="hover:text-red-500">Logout</a></li>
                </ul>
            </nav>
        </header>

        {{-- Main Content --}}
        <main class="flex-1 p-6">
            @yield('content')
        </main>

        {{-- Footer --}}
        <footer class="bg-gray-100 dark:bg-gray-700 p-4 text-center text-sm">
            &copy; {{ date('Y') }} Antrean Dekanat - Universitas Widya Dharma
        </footer>
    </div>
</body>
</html>
