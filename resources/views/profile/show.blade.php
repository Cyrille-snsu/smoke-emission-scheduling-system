<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>My Profile - {{ config('app.name', 'Super Carry Emission Testing Co') }}</title>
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
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="px-0 py-1.5 text-sm font-medium text-slate-700 hover:text-slate-900">Sign out</button>
                    </form>
                </div>
            </nav>
        </header>

        <main class="mx-auto max-w-7xl px-4 flex-1">
            <div class="pt-8 pb-12">
                <div class="mb-8">
                    <h1 class="text-2xl font-bold text-slate-900">My Profile</h1>
                    <p class="text-slate-600 mt-1">Manage your account information and vehicles</p>
                </div>

                @if (session('status'))
                    <div class="mb-6 p-4 text-sm text-emerald-700 bg-emerald-50 border border-emerald-200 rounded-lg">
                        {{ session('status') }}
                    </div>
                @endif

                <div class="grid grid-cols-1 xl:grid-cols-3 gap-8">
                    <!-- Profile Information Card -->
                    <div class="xl:col-span-1">
                        <div class="bg-white border border-slate-200 rounded-lg shadow-sm">
                            <div class="px-6 py-4 border-b border-slate-100">
                                <h2 class="text-lg font-semibold text-slate-900">Profile Information</h2>
                                <p class="text-sm text-slate-600 mt-1">Update your personal details</p>
                            </div>
                            <div class="p-6">
                                <form method="POST" action="{{ route('profile.update') }}" class="space-y-5">
                                    @csrf
                                    <div>
                                        <label class="block text-sm font-medium text-slate-700 mb-2" for="name">Full Name</label>
                                        <input 
                                            id="name" 
                                            name="name" 
                                            type="text" 
                                            value="{{ old('name', $user->name) }}" 
                                            class="w-full border border-slate-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-colors" 
                                            required 
                                        />
                                        @error('name')
                                            <p class="text-sm text-red-600 mt-2">{{ $message }}</p>
                                        @enderror
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-slate-700 mb-2" for="email">Email Address</label>
                                        <input 
                                            id="email" 
                                            name="email" 
                                            type="email" 
                                            value="{{ old('email', $user->email) }}" 
                                            class="w-full border border-slate-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-colors" 
                                            required 
                                        />
                                        @error('email')
                                            <p class="text-sm text-red-600 mt-2">{{ $message }}</p>
                                        @enderror
                                    </div>
                                    <div class="pt-2">
                                        <button type="submit" class="w-full px-6 py-3 bg-slate-900 text-white rounded-lg hover:bg-slate-800 transition-colors font-medium">
                                            Save Changes
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Quick Actions Card -->
                    <div class="xl:col-span-2 mb-6">
                        <div class="bg-white border border-slate-200 rounded-lg shadow-sm">
                            <div class="px-6 py-4 border-b border-slate-100">
                                <h2 class="text-lg font-semibold text-slate-900">Quick Actions</h2>
                                <p class="text-sm text-slate-600 mt-1">Access your schedules and book tests</p>
                            </div>
                            <div class="p-6">
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <a href="{{ route('schedules.create') }}" class="flex items-center p-4 border border-slate-200 rounded-lg hover:border-emerald-300 hover:bg-emerald-50 transition-colors group">
                                        <div class="w-10 h-10 bg-emerald-100 rounded-lg flex items-center justify-center mr-4 group-hover:bg-emerald-200 transition-colors">
                                            <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                            </svg>
                                        </div>
                                        <div>
                                            <div class="font-medium text-slate-900">Schedule Test</div>
                                            <div class="text-sm text-slate-600">Book a new emission test</div>
                                        </div>
                                    </a>
                                    <a href="{{ route('schedules.index') }}" class="flex items-center p-4 border border-slate-200 rounded-lg hover:border-blue-300 hover:bg-blue-50 transition-colors group">
                                        <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center mr-4 group-hover:bg-blue-200 transition-colors">
                                            <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                            </svg>
                                        </div>
                                        <div>
                                            <div class="font-medium text-slate-900">View Schedules</div>
                                            <div class="text-sm text-slate-600">Check your test appointments</div>
                                        </div>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Vehicles Card -->
                    <div class="xl:col-span-2">
                        <div class="bg-white border border-slate-200 rounded-lg shadow-sm">
                            <div class="px-6 py-4 border-b border-slate-100">
                                <h2 class="text-lg font-semibold text-slate-900">My Vehicles</h2>
                                <p class="text-sm text-slate-600 mt-1">Add and manage your registered vehicles</p>
                            </div>
                            <div class="p-6">
                                                                 <!-- Add Vehicle Form -->
                                 <div class="mb-8 p-6 bg-gradient-to-br from-slate-50 to-blue-50 rounded-xl border border-slate-200 shadow-sm">
                                     <div class="flex items-center space-x-3 mb-6">
                                         <div class="w-10 h-10 bg-emerald-100 rounded-lg flex items-center justify-center">
                                             <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                             </svg>
                                         </div>
                                         <div>
                                             <h3 class="text-lg font-semibold text-slate-900">Add New Vehicle</h3>
                                             <p class="text-sm text-slate-600">Register your vehicle for emission testing</p>
                                         </div>
                                     </div>
                                     
                                     <form method="POST" action="{{ route('profile.vehicles.store') }}" class="space-y-6">
                                         @csrf
                                         
                                         <!-- Vehicle Details Row 1 -->
                                         <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                                             <div class="space-y-2">
                                                 <label class="block text-sm font-medium text-slate-700">Make</label>
                                                 <input 
                                                     name="make" 
                                                     placeholder="e.g., Toyota, Honda, Ford" 
                                                     class="w-full border border-slate-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all duration-200 hover:border-slate-400" 
                                                     required 
                                                 />
                                             </div>
                                             <div class="space-y-2">
                                                 <label class="block text-sm font-medium text-slate-700">Model</label>
                                                 <input 
                                                     name="model" 
                                                     placeholder="e.g., Camry, Civic, F-150" 
                                                     class="w-full border border-slate-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all duration-200 hover:border-slate-400" 
                                                     required 
                                                 />
                                             </div>
                                             <div class="space-y-2">
                                                 <label class="block text-sm font-medium text-slate-700">Year</label>
                                                 <input 
                                                     name="year" 
                                                     type="number"
                                                     placeholder="e.g., 2020" 
                                                     min="1900" 
                                                     max="2030"
                                                     class="w-full border border-slate-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all duration-200 hover:border-slate-400" 
                                                     required 
                                                 />
                                             </div>
                                         </div>
                                         
                                         <!-- Vehicle Details Row 2 -->
                                         <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                             <div class="space-y-2">
                                                 <label class="block text-sm font-medium text-slate-700">Plate Number</label>
                                                 <input 
                                                     name="plate_number" 
                                                     placeholder="e.g., ABC-123, XYZ-789" 
                                                     class="w-full border border-slate-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all duration-200 hover:border-slate-400" 
                                                     required 
                                                 />
                                             </div>
                                             <div class="space-y-2">
                                                 <label class="block text-sm font-medium text-slate-700">Vehicle Type</label>
                                                 <select 
                                                     name="vehicle_type" 
                                                     class="w-full border border-slate-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all duration-200 hover:border-slate-400" 
                                                     required 
                                                 >
                                                     <option value="">Select vehicle type</option>
                                                     <option value="motorcycle">🏍️ Motorcycle</option>
                                                     <option value="tricycle">🛺 Tricycle</option>
                                                     <option value="auto">🚗 Auto/Car</option>
                                                     <option value="suv">🚙 SUV</option>
                                                     <option value="truck">🚛 Truck</option>
                                                     <option value="bus">🚌 Bus</option>
                                                 </select>
                                             </div>
                                         </div>
                                         
                                         <!-- Submit Button -->
                                         <div class="flex justify-end pt-4">
                                             <button type="submit" class="px-8 py-3 bg-gradient-to-r from-emerald-600 to-emerald-700 text-white rounded-lg hover:from-emerald-700 hover:to-emerald-800 transition-all duration-200 font-semibold text-sm shadow-md hover:shadow-lg transform hover:-translate-y-0.5">
                                                 <svg class="w-4 h-4 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                     <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                                 </svg>
                                                 Add Vehicle
                                             </button>
                                         </div>
                                     </form>
                                 </div>

                                <!-- Vehicles List -->
                                <div>
                                    <div class="flex items-center justify-between mb-6">
                                        <h3 class="text-lg font-semibold text-slate-900">Registered Vehicles</h3>
                                        <span class="text-sm text-slate-500">{{ $vehicles->count() }} vehicle(s)</span>
                                    </div>
                                    <div class="space-y-3">
                                        @forelse ($vehicles as $vehicle)
                                            <div class="group p-5 border border-slate-200 rounded-xl hover:border-emerald-300 hover:bg-gradient-to-r hover:from-emerald-50 hover:to-blue-50 transition-all duration-200 shadow-sm hover:shadow-md">
                                                <div class="flex items-center justify-between">
                                                    <div class="flex items-center space-x-4">
                                                        <div class="w-12 h-12 bg-gradient-to-br from-emerald-100 to-blue-100 rounded-xl flex items-center justify-center group-hover:from-emerald-200 group-hover:to-blue-200 transition-all duration-200">
                                                        <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                                        </svg>
                                                    </div>
                                                        <div>
                                                            <div class="font-semibold text-slate-900 text-lg">{{ $vehicle->year }} {{ $vehicle->make }} {{ $vehicle->model }}</div>
                                                            <div class="flex items-center space-x-3 text-sm text-slate-600">
                                                                <span class="flex items-center space-x-1">
                                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                                                    </svg>
                                                                    <span>{{ $vehicle->plate_number }}</span>
                                                                </span>
                                                                <span class="flex items-center space-x-1">
                                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                                                    </svg>
                                                                    <span class="font-medium text-emerald-600">{{ $vehicle->vehicle_type_display }}</span>
                                                                </span>
                                                            </div>
                                                        </div>
                                                </div>
                                                    <form method="POST" action="{{ route('profile.vehicles.destroy', $vehicle) }}" class="flex-shrink-0">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="p-2 text-slate-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition-all duration-200 group-hover:bg-red-100" onclick="return confirm('Are you sure you want to remove this vehicle?')">
                                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                                            </svg>
                                                        </button>
                                                    </form>
                                            </div>
                                        @empty
                                            <div class="text-center py-12 bg-gradient-to-br from-slate-50 to-blue-50 rounded-xl border-2 border-dashed border-slate-300">
                                                <div class="w-16 h-16 bg-slate-200 rounded-full flex items-center justify-center mx-auto mb-4">
                                                    <svg class="w-8 h-8 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                                    </svg>
                                                </div>
                                                <h4 class="text-lg font-semibold text-slate-700 mb-2">No vehicles registered yet</h4>
                                                <p class="text-slate-600 mb-4">Start by adding your first vehicle above to schedule emission tests</p>
                                                <div class="w-8 h-1 bg-emerald-200 rounded-full mx-auto"></div>
                                            </div>
                                        @endforelse
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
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


