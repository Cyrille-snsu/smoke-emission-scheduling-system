<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Log in - {{ config('app.name', 'Super Carry Emission Testing Co') }}</title>
        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @else
            <script src="https://cdn.tailwindcss.com"></script>
        @endif
    </head>
    <body class="bg-[#F7F7F7] text-[#1b1b18] min-h-screen flex flex-col">
        <header class="w-full border-b border-[#e7e7e7] bg-white/90 backdrop-blur">
            <nav class="mx-auto max-w-7xl px-4 py-3 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <a href="/" class="flex items-center gap-3">
                        <span class="inline-flex items-center justify-center w-9 h-9 rounded-full bg-[#ECFDF5] text-[#16a34a] border border-[#d9eadf]">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-5 h-5"><path d="M7 21a1 1 0 0 1-1-1v-1.382a4 4 0 0 1 1.172-2.829l6.647-6.647a2 2 0 1 1 2.828 2.829L10 18.618A4 4 0 0 1 7.171 20H7Z"/><path d="M15 3a4 4 0 0 1 4 4v2h-2V7a2 2 0 1 0-4 0v.586l-2 2V7a4 4 0 0 1 4-4Z"/></svg>
                        </span>
                        <span class="font-semibold text-slate-800">Super Carry Emission Testing Co</span>
                    </a>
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
                        <a href="/register" class="px-5 py-2 text-sm rounded-full bg-emerald-400/90 text-slate-900 font-semibold hover:bg-emerald-400 transition">Sign up</a>
                    @endauth
                </div>
            </nav>
        </header>

        <main class="mx-auto max-w-7xl px-4 flex-1">
            <section class="pt-16 pb-12">
                <h1 class="text-center mx-auto max-w-3xl text-4xl lg:text-5xl font-extrabold tracking-tight text-slate-900">Welcome back</h1>
                <p class="text-center mx-auto max-w-2xl mt-4 text-slate-600 leading-relaxed">Log in to manage your appointments and view your digital results.</p>

                <div class="mt-8 mx-auto max-w-xl bg-white border border-[#e7e7e7] rounded-sm shadow-sm p-6">
                    <form class="space-y-4" method="POST" action="/login">
                        @csrf
                        <div>
                            <label class="block text-sm font-semibold text-slate-800 mb-1" for="email">Email</label>
                            <input id="email" name="email" type="email" value="{{ old('email') }}" class="w-full border border-[#e7e7e7] rounded-sm px-3 py-2 focus:outline-none focus:ring-2 focus:ring-emerald-400" required />
                            @error('email')
                                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-slate-800 mb-1" for="password">Password</label>
                            <input id="password" name="password" type="password" class="w-full border border-[#e7e7e7] rounded-sm px-3 py-2 focus:outline-none focus:ring-2 focus:ring-emerald-400" required />
                        </div>

                        <div class="flex items-center justify-between">
                            <label class="inline-flex items-center gap-2 text-sm text-slate-600">
                                <input type="checkbox" name="remember" value="1" class="rounded border-[#e7e7e7]" />
                                Remember me
                            </label>
                            <a href="#" class="text-sm text-slate-600 hover:underline">Forgot password?</a>
                        </div>

                        <div class="pt-2 flex items-center justify-between">
                            <a href="/" class="text-sm text-slate-600 hover:underline">Back to homepage</a>
                            <button type="submit" class="px-6 py-2 rounded-sm bg-[#1b1b18] text-white border border-black hover:bg-black text-sm">Log in</button>
                        </div>
                    </form>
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


