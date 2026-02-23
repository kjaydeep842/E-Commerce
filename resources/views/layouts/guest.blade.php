<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'ShopLaravel') }} — Login / Register</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        .auth-bg {
            background: radial-gradient(circle at top right, #f5f3ff 0%, #ffffff 100%);
            position: relative;
            overflow: hidden;
        }

        .auth-bg::before {
            content: '';
            position: absolute;
            top: -10%;
            right: -10%;
            width: 40%;
            height: 40%;
            background: linear-gradient(135deg, rgba(124, 58, 237, 0.1) 0%, rgba(79, 70, 229, 0.1) 100%);
            filter: blur(80px);
            border-radius: 50%;
            z-index: 0;
        }

        .auth-bg::after {
            content: '';
            position: absolute;
            bottom: -10%;
            left: -10%;
            width: 30%;
            height: 30%;
            background: linear-gradient(135deg, rgba(236, 72, 153, 0.1) 0%, rgba(139, 92, 246, 0.1) 100%);
            filter: blur(80px);
            border-radius: 50%;
            z-index: 0;
        }
    </style>
</head>

<body class="antialiased selection:bg-violet-100 selection:text-violet-700">
    <div class="min-h-screen auth-bg flex flex-col justify-center items-center p-6">
        <div class="z-10 w-full flex flex-col items-center">
            <a href="/" class="mb-8 flex items-center gap-2 group transition-all duration-300">
                <div
                    class="w-12 h-12 bg-gradient-to-br from-violet-600 to-indigo-600 rounded-2xl flex items-center justify-center shadow-lg shadow-violet-200 group-hover:scale-110 group-hover:rotate-3 transition-all">
                    <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                            d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                    </svg>
                </div>
                <span
                    class="text-2xl font-extrabold bg-clip-text text-transparent bg-gradient-to-r from-slate-900 to-slate-700 tracking-tight">Shop<span
                        class="text-violet-600">Laravel</span></span>
            </a>

            <div
                class="w-full sm:max-w-md bg-white/70 backdrop-blur-xl border border-white/40 shadow-[0_20px_50px_rgba(0,0,0,0.05)] rounded-[2.5rem] overflow-hidden">
                <div class="px-8 pt-8 pb-10">
                    {{ $slot }}
                </div>
            </div>

            <p class="mt-8 text-sm text-slate-400 font-medium">
                &copy; {{ date('Y') }} ShopLaravel. Designed for Excellence.
            </p>
        </div>
    </div>
</body>

</html>