<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Admin Dashboard - MMI Technologies Ltd</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Tailwind CSS (via CDN fallback) -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Local Styles / Scripts (If manual build exists) -->
    {{-- @vite(['resources/css/app.css', 'resources/js/app.js']) --}}

    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        [x-cloak] {
            display: none !important;
        }

        body {
            font-family: 'Outfit', sans-serif;
        }
    </style>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'mmi-orange': '#f7941d',
                        'mmi-blue': '#0072bc',
                        'mmi-red': '#ed1c24',
                        'mmi-dark': '#1a1a1a',
                        yellow: {
                            50: '#fff9f0',
                            100: '#ffefd6',
                            500: '#f7941d', // Primary
                            600: '#e07d1a',
                        },
                         blue: {
                            500: '#0072bc',
                        }
                    }
                }
            }
        }
    </script>
</head>

<body class="antialiased bg-gray-100 text-gray-900">
    <div class="min-h-screen flex flex-col">
        <!-- Admin Header -->
        <header class="bg-gray-900 text-white py-4 shadow-lg">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <img src="{{ asset('images/logo.jpg') }}" alt="MMI Logo" class="h-8 w-auto rounded-md shadow-sm border border-white/10">
                    <span class="text-xl font-bold tracking-tight">MMI Technologies Ltd <span class="text-yellow-400 font-medium text-sm ml-2 px-2 py-0.5 bg-white/10 rounded-full uppercase tracking-widest">Admin</span></span>
                </div>
                <div class="flex items-center gap-6">
                    <a href="{{ route('home') }}"
                        class="text-sm font-bold text-gray-400 hover:text-white transition">Visit Site</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="text-sm font-bold text-gray-400 hover:text-red-400 transition"
                            onclick="event.preventDefault(); this.closest('form').submit();">
                            Logout
                        </button>
                    </form>
                    <nav>
                        <a href="{{ route('admin.leads.index') }}"
                            class="font-bold text-sm bg-yellow-500 hover:bg-yellow-600 text-white py-2 px-4 rounded-xl transition">Leads
                            Dashboard</a>
                    </nav>
                </div>
            </div>
        </header>

        <!-- Main Content -->
        <main class="grow py-12">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                @if (session('success'))
                    <div
                        class="bg-green-100 border border-green-200 text-green-700 px-6 py-4 rounded-2xl mb-8 font-bold flex items-center gap-3">
                        <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" stroke-width="2"
                            viewBox="0 0 24 24">
                            <path d="M5 13l4 4L19 7"></path>
                        </svg>
                        {{ session('success') }}
                    </div>
                @endif

                @yield('admin_content')
            </div>
        </main>

        <footer class="bg-white border-t border-gray-200 py-6 text-center text-gray-400 text-sm">
            MMI Technologies Ltd &centerdot; {{ date('Y') }}
        </footer>
    </div>

    @stack('scripts')
</body>

</html>
