<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Sign up - {{ config('app.name', 'Super Carry Emission Testing Co') }}</title>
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
                    <a href="/login" class="px-4 py-1.5 text-sm font-medium text-slate-700 hover:text-slate-900">Log in</a>
                </div>
            </nav>
        </header>

        <main class="mx-auto max-w-7xl px-4 flex-1">
            <section class="pt-16 pb-12">
                <h1 class="text-center mx-auto max-w-3xl text-4xl lg:text-5xl font-extrabold tracking-tight text-slate-900">Create your account</h1>
                <p class="text-center mx-auto max-w-2xl mt-4 text-slate-600 leading-relaxed">Join Super Carry Emission Testing Co to schedule smoke emission tests easily and get results digitally.</p>

                <div class="mt-8 mx-auto max-w-xl bg-white border border-[#e7e7e7] rounded-sm shadow-sm p-6">
                    <form method="POST" action="/register" class="space-y-4">
                        @csrf
                        <div>
                            <label class="block text-sm font-semibold text-slate-800 mb-1" for="name">Full name</label>
                            <input id="name" name="name" type="text" value="{{ old('name') }}" required class="w-full border border-[#e7e7e7] rounded-sm px-3 py-2 focus:outline-none focus:ring-2 focus:ring-emerald-400" />
                            @error('name')
                                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-slate-800 mb-1" for="email">Email</label>
                            <input id="email" name="email" type="email" value="{{ old('email') }}" required class="w-full border border-[#e7e7e7] rounded-sm px-3 py-2 focus:outline-none focus:ring-2 focus:ring-emerald-400" />
                            @error('email')
                                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-slate-800 mb-1" for="password">Password</label>
                            <input id="password" name="password" type="password" required class="w-full border border-[#e7e7e7] rounded-sm px-3 py-2 focus:outline-none focus:ring-2 focus:ring-emerald-400" />
                            @error('password')
                                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-slate-800 mb-1" for="password_confirmation">Confirm password</label>
                            <input id="password_confirmation" name="password_confirmation" type="password" required class="w-full border border-[#e7e7e7] rounded-sm px-3 py-2 focus:outline-none focus:ring-2 focus:ring-emerald-400" />
                        </div>

                        <div class="pt-2 flex items-center justify-between">
                            <a href="/" class="text-sm text-slate-600 hover:underline">Back to homepage</a>
                            <button type="submit" class="px-6 py-2 rounded-sm bg-[#16a34a] text-white border border-[#15803d] hover:bg-[#15803d] text-sm">Create account</button>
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


