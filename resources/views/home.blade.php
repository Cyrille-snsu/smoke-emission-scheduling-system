<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ config('app.name', 'Online Smoke Scheduling') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

        <!-- Styles / Scripts -->
        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @else
            <script src="https://cdn.tailwindcss.com"></script>
            <script>
                tailwind.config = {
                    darkMode: 'media'
                }
            </script>
        @endif
    </head>
    <body class="bg-[#F7F7F7] text-[#1b1b18] min-h-screen flex flex-col">
        <header class="w-full border-b border-[#e7e7e7] bg-white/90 backdrop-blur">
            <nav class="mx-auto max-w-7xl px-4 py-3 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <span class="inline-flex items-center justify-center w-9 h-9 rounded-full bg-[#ECFDF5] text-[#16a34a] border border-[#d9eadf]">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-5 h-5"><path d="M7 21a1 1 0 0 1-1-1v-1.382a4 4 0 0 1 1.172-2.829l6.647-6.647a2 2 0 1 1 2.828 2.829L10 18.618A4 4 0 0 1 7.171 20H7Z"/><path d="M15 3a4 4 0 0 1 4 4v2h-2V7a2 2 0 1 0-4 0v.586l-2 2V7a4 4 0 0 1 4-4Z"/></svg>
                    </span>
                    <span class="font-semibold text-slate-800">Super Carry Emission Testing Co</span>
                </div>
                <div class="flex items-center gap-3">
                    @auth
                        <a href="/profile" class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full border border-[#e7e7e7] bg-white hover:border-[#1b1b18]">
                            <span class="inline-flex items-center justify-center w-7 h-7 rounded-full bg-emerald-100 text-emerald-700 text-sm font-semibold">
                                {{ strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}
                            </span>
                            <span class="text-sm font-medium text-slate-800">{{ auth()->user()->name }}</span>
                        </a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="px-0 py-1.5 text-sm font-medium text-slate-700 hover:text-slate-900">Sign out</button>
                        </form>
                    @else
                        <a href="/login" class="px-4 py-1.5 text-sm font-medium text-slate-700 hover:text-slate-900">Log in</a>
                        <a href="/register" class="px-5 py-2 text-sm rounded-full bg-emerald-400/90 text-slate-900 font-semibold hover:bg-emerald-400 transition">Sign up</a>
                    @endauth
                </div>
            </nav>
        </header>

        <main class="mx-auto max-w-7xl px-4 flex-1">
            <section class="pt-16 pb-12 text-center">
                <h1 class="mx-auto max-w-3xl text-4xl lg:text-5xl font-extrabold tracking-tight text-slate-900">Book Your Test Now</h1>
                <p class="mx-auto max-w-2xl mt-4 text-slate-600 leading-relaxed">No more waiting in long queues at emission testing centers. With our online platform, you can schedule your smoke emission test in just a few clicks, saving you valuable time. Get in and out quickly, with results delivered digitally for your convenience.</p>
                <div class="mt-6 flex items-center justify-center">
                    @auth
                        <a href="/schedules/create" class="px-6 py-2 rounded-sm bg-[#16a34a] text-white border border-[#15803d] hover:bg-[#15803d] text-sm">Create schedule</a>
                    @else
                        <a href="/register" class="px-6 py-2 rounded-sm bg-[#16a34a] text-white border border-[#15803d] hover:bg-[#15803d] text-sm">Create schedule</a>
                    @endauth
                </div>
            </section>
            <section class="grid grid-cols-1 md:grid-cols-3 gap-4 lg:gap-6 pb-16">
                <div class="p-6 rounded-sm border border-[#e7e7e7] bg-white text-left shadow-sm">
                    <h3 class="font-semibold text-slate-800 mb-1">Convenient Online Booking</h3>
                    <p class="text-sm text-slate-600">Our easy-to-use online booking system allows you to pick a date and time that fits your schedule. Whether you’re at home, at work, or on the go, you can secure your smoke emission test without any hassle.</p>
                </div>
                <div class="p-6 rounded-sm border border-[#e7e7e7] bg-white text-left shadow-sm">
                    <h3 class="font-semibold text-slate-800 mb-1">Eco-Friendly Compliance</h3>
                    <p class="text-sm text-slate-600">Help keep the environment clean and your vehicle legally compliant. Our smoke emission testing ensures that your vehicle meets government regulations, reducing harmful emissions and contributing to a healthier community.</p>
                </div>
                <div class="p-6 rounded-sm border border-[#e7e7e7] bg-white text-left shadow-sm">
                    <h3 class="font-semibold text-slate-800 mb-1">Trusted Professionals</h3>
                    <p class="text-sm text-slate-600">Our trained and certified technicians provide reliable smoke emission testing every time. You can trust that your results are official, accurate, and accepted by authorities, giving you peace of mind.</p>
                </div>
            </section>
        </main>
        <footer class="border-t border-[#e7e7e7] bg-white/80">
            <div class="mx-auto max-w-7xl px-4 py-6 text-sm text-[#525252] flex items-center justify-between">
                <span>© {{ date('Y') }} Super Carry Emission Testing Co</span>
                <div class="flex gap-4">
                    <a href="#" class="hover:underline">Privacy</a>
                    <a href="#" class="hover:underline">Terms</a>
                </div>
            </div>
        </footer>
    </body>
</html>

