<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Admin Login - MMI Technologies Ltd</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Tailwind CSS (via CDN fallback) -->
    <script src="https://cdn.tailwindcss.com"></script>

    {{-- @vite(['resources/css/app.css', 'resources/js/app.js']) --}}

    <style>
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
                        }
                    }
                }
            }
        }
    </script>
</head>

<body class="antialiased bg-gray-900 flex items-center justify-center min-h-screen p-4">

    <div class="w-full max-w-lg bg-white rounded-[3rem] shadow-2xl p-10 md:p-14 overflow-hidden relative">

        <div class="absolute top-0 right-0 w-40 h-40 bg-yellow-500/10 rounded-full -translate-y-1/2 translate-x-1/2">
        </div>
        <div class="absolute bottom-0 left-0 w-32 h-32 bg-yellow-500/5 rounded-full translate-y-1/2 -translate-x-1/2">
        </div>

        <div class="relative">
                <div class="flex items-center gap-4 mb-10 justify-center">
                    <img src="{{ asset('images/logo.jpg') }}" alt="MMI Logo" class="h-14 w-auto rounded-xl shadow-lg">
                    <span class="text-3xl font-extrabold tracking-tighter text-gray-900 leading-tight">MMI <span class="text-yellow-500 font-bold opacity-40 uppercase text-sm block tracking-widest mt-1">Technologies Ltd</span></span>
                </div>

            <h1
                class="text-2xl font-extrabold text-gray-900 mb-2 text-center underline decoration-yellow-300 decoration-4 underline-offset-8">
                Welcome Back</h1>
            <p class="text-center text-gray-500 font-bold text-xs uppercase tracking-widest mb-10 opacity-70">Admin
                Access Portal</p>

            <form action="{{ route('login') }}" method="POST" class="space-y-6">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2 ml-1">Admin Email
                        Address</label>
                    <input type="email" name="email" value="{{ old('email') }}" required autofocus
                        class="w-full p-5 bg-gray-50 border border-transparent rounded-3xl focus:bg-white focus:border-yellow-500 focus:ring-4 focus:ring-yellow-500/10 transition outline-none font-bold text-gray-900">
                    @error('email')
                        <p class="mt-2 text-red-500 text-xs font-bold">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label
                        class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2 ml-1">Password</label>
                    <input type="password" name="password" required
                        class="w-full p-5 bg-gray-50 border border-transparent rounded-3xl focus:bg-white focus:border-yellow-500 focus:ring-4 focus:ring-yellow-500/10 transition outline-none font-bold text-gray-900">
                    @error('password')
                        <p class="mt-2 text-red-500 text-xs font-bold">{{ $message }}</p>
                    @enderror
                </div>

                <div class="pt-4">
                    <button type="submit"
                        class="w-full bg-gray-900 hover:bg-black text-white font-extrabold py-5 rounded-3xl shadow-xl transition-all duration-300 transform active:scale-95 group flex items-center justify-center gap-3">
                        <span>Proceed to Dashboard</span>
                        <svg class="w-5 h-5 opacity-40 group-hover:opacity-100 transition" fill="none"
                            stroke="currentColor" stroke-width="3" viewBox="0 0 24 24">
                            <path d="M13 17l5-5-5-5M6 17l5-5-5-5"></path>
                        </svg>
                    </button>
                </div>

                <div class="text-center">
                    <a href="{{ route('home') }}"
                        class="text-xs font-bold text-gray-400 hover:text-yellow-600 transition uppercase tracking-widest">&larr;
                        Return to main website</a>
                </div>
            </form>
        </div>
    </div>
</body>

</html>
