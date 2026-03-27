<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Solar Recommendation Platform') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700&display=swap" rel="stylesheet">

        <!-- Tailwind CSS (via CDN fallback) -->
        <script src="https://cdn.tailwindcss.com"></script>
        
        <!-- Local Styles / Scripts (If manual build exists) -->
        {{-- @vite(['resources/css/app.css', 'resources/js/app.js']) --}}
        
        <!-- Alpine.js (via CDN if not bundled via Vite) -->
        <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

        <style>
            [x-cloak] { display: none !important; }
            body { font-family: 'Outfit', sans-serif; }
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
                                200: '#ffdca8',
                                300: '#ffc16e',
                                400: '#ff9c33',
                                500: '#f7941d', // Primary MMI Orange
                                600: '#e07d1a',
                                700: '#ba6118',
                                800: '#944d1a',
                                900: '#7a3f18',
                            },
                             blue: {
                                50: '#f0f7ff',
                                100: '#e0efff',
                                500: '#0072bc', // Primary MMI Blue
                                600: '#005a96',
                                700: '#004775',
                            }
                        },
                        borderRadius: {
                            '4xl': '2rem',
                            '5xl': '3rem',
                        }
                    }
                }
            }
        </script>
    </head>
    <body class="antialiased bg-gray-50 text-gray-900">
        <nav class="bg-white shadow-sm border-b border-gray-100 sticky top-0 z-50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16">
                    <div class="flex">
                        <div class="shrink-0 flex items-center">
                            <a href="{{ route('home') }}" class="flex items-center gap-3">
                                <img src="{{ asset('images/logo.jpg') }}" alt="MMI Logo" class="h-9 w-auto rounded-md shadow-sm">
                                <span class="text-xl font-bold tracking-tight text-mmi-dark">MMI <span class="text-mmi-orange">Technologies Ltd</span></span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </nav>

        <main>
            @yield('content')
        </main>

        <footer class="bg-gray-900 text-white py-12">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8 text-center md:text-left">
                    <div>
                        <div class="flex items-center gap-3 mb-4 justify-center md:justify-start">
                            <img src="{{ asset('images/logo.jpg') }}" alt="MMI Logo" class="h-10 w-auto rounded-lg shadow-lg border border-white/10">
                            <span class="text-xl font-extrabold tracking-tight text-white">MMI Technologies Ltd</span>
                        </div>
                        <p class="text-gray-400 text-sm">Empowering Nigerian homes with affordable, clean energy solutions customized by <span class="text-mmi-blue font-bold">MMI Tech</span>.</p>
                    </div>
                    <div>
                        <h4 class="font-semibold mb-4 text-gray-200">Contact Us</h4>
                        <div class="space-y-2 text-sm text-gray-400">
                            <p>Email: info@mmitech.com.ng</p>
                            <p>Phone: +234 800 SOLAR 01</p>
                            <p>Address: Lagos, Nigeria</p>
                        </div>
                    </div>
                    <div>
                        <h4 class="font-semibold mb-4 text-gray-200">Legal</h4>
                        <div class="flex flex-col gap-2 text-sm text-gray-400">
                            <a href="#" class="hover:text-yellow-400 transition">Privacy Policy</a>
                            <a href="#" class="hover:text-yellow-400 transition">Terms of Service</a>
                        </div>
                    </div>
                </div>
                <div class="mt-8 pt-8 border-t border-gray-800 text-center text-gray-500 text-xs">
                    &copy; {{ date('Y') }} MMI Technologies Ltd. All rights reserved.
                </div>
            </div>
        </footer>

        @stack('scripts')
    </body>
</html>
