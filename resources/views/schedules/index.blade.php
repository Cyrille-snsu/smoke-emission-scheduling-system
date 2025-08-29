<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Schedules - Super Carry Emission Testing Co</title>
            @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @else
            <script src="https://cdn.tailwindcss.com"></script>
        @endif
</head>
<body class="flex flex-col min-h-screen bg-[#F7F7F7]">
    <!-- Header -->
    <header class="bg-white shadow-sm border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 py-4">
            <div class="flex justify-between items-center">
                <div class="flex items-center space-x-4">
                    <h1 class="text-2xl font-extrabold text-slate-900">Super Carry Emission Testing Co</h1>
                </div>
                <div class="flex items-center space-x-6">
                    <a href="{{ route('profile.show') }}" class="flex items-center space-x-2 bg-slate-100 hover:bg-slate-200 px-4 py-2 rounded-full transition-colors">
                        <div class="w-8 h-8 bg-slate-600 text-white rounded-full flex items-center justify-center font-semibold text-sm">
                            {{ substr(auth()->user()->name, 0, 1) }}
                        </div>
                        <span class="font-medium text-slate-700">{{ auth()->user()->name }}</span>
                    </a>
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="text-slate-600 hover:text-slate-800 font-medium transition-colors">Sign out</button>
                    </form>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="flex-1">
        <div class="max-w-7xl mx-auto px-4 py-8">
            <!-- Page Header -->
            <div class="flex justify-between items-center mb-8">
                <div>
                    <h2 class="text-3xl font-extrabold text-slate-900 mb-2">My Schedules</h2>
                    <p class="text-slate-600 text-lg">Manage your smoke emission test appointments</p>
                </div>
                <a href="{{ route('schedules.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-6 py-3 rounded-lg transition-colors">
                    + New Schedule
                </a>
            </div>

            <!-- Availability Info -->
            <div class="mb-6 p-4 bg-blue-50 border border-blue-200 rounded-lg">
                <div class="flex items-center space-x-2">
                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <span class="text-sm font-medium text-blue-900">Time Slot Availability</span>
                </div>
                <p class="text-sm text-blue-800 mt-1">Smoke emission tests take 2 hours each. Multiple tests can be scheduled on the same day at different times. The system automatically prevents overlapping time slots to ensure smooth scheduling.</p>
            </div>

            <!-- Success Message -->
            @if(session('success'))
                <div class="bg-green-50 border border-green-200 rounded-lg p-4 mb-6">
                    <p class="text-green-800 font-medium">{{ session('success') }}</p>
                </div>
            @endif

            <!-- Schedules List -->
            @if($schedules->count() > 0)
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-slate-50 border-b border-gray-200">
                                <tr>
                                    <th class="px-6 py-4 text-left text-sm font-semibold text-slate-700">Vehicle</th>
                                    <th class="px-6 py-4 text-left text-sm font-semibold text-slate-700">Test Date</th>
                                    <th class="px-6 py-4 text-left text-sm font-semibold text-slate-700">Time</th>
                                                                         <th class="px-6 py-4 text-left text-sm font-semibold text-slate-700">Type</th>
                                     <th class="px-6 py-4 text-left text-sm font-semibold text-slate-700">Status</th>
                                     <th class="px-6 py-4 text-left text-sm font-semibold text-slate-700">Payment</th>
                                     <th class="px-6 py-4 text-left text-sm font-semibold text-slate-700">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @foreach($schedules as $schedule)
                                    <tr class="hover:bg-slate-50 transition-colors">
                                        <td class="px-6 py-4">
                                            <div>
                                                <div class="font-medium text-slate-900">{{ $schedule->vehicle->year }} {{ $schedule->vehicle->make }} {{ $schedule->vehicle->model }}</div>
                                                <div class="text-sm text-slate-500">{{ $schedule->vehicle->plate_number }}</div>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4">
                                            <div class="text-slate-900 font-medium">{{ $schedule->test_date->format('M d, Y') }}</div>
                                        </td>
                                        <td class="px-6 py-4">
                                            <div class="text-slate-900">{{ \Carbon\Carbon::parse($schedule->test_time)->format('g:i A') }}</div>
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium capitalize
                                                @if($schedule->test_type === 'initial') bg-blue-100 text-blue-800
                                                @elseif($schedule->test_type === 'renewal') bg-green-100 text-green-800
                                                @else bg-yellow-100 text-yellow-800
                                                @endif">
                                                {{ $schedule->test_type }}
                                            </span>
                                        </td>
                                                                                 <td class="px-6 py-4">
                                             <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium capitalize
                                                 @if($schedule->status === 'pending') bg-yellow-100 text-yellow-800
                                                 @elseif($schedule->status === 'confirmed') bg-blue-100 text-blue-800
                                                 @elseif($schedule->status === 'completed') bg-green-100 text-green-800
                                                 @else bg-red-100 text-red-800
                                                 @endif">
                                                 {{ $schedule->status }}
                                             </span>
                                         </td>
                                         <td class="px-6 py-4">
                                             <div class="space-y-1">
                                                 <div class="text-sm text-slate-900">
                                                     <span class="font-medium">₱{{ number_format($schedule->total_amount, 2) }}</span>
                                                 </div>
                                                 <div class="flex items-center space-x-2">
                                                     <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium
                                                         @if($schedule->downpayment_status === 'paid') bg-green-100 text-green-800
                                                         @elseif($schedule->downpayment_status === 'pending') bg-yellow-100 text-yellow-800
                                                         @else bg-red-100 text-red-800
                                                         @endif">
                                                         {{ $schedule->downpayment_status }}
                                                     </span>
                                                     <span class="text-xs text-slate-500">
                                                         ₱{{ number_format($schedule->downpayment_amount, 2) }}
                                                     </span>
                                                 </div>
                                             </div>
                                         </td>
                                         <td class="px-6 py-4">
                                            <div class="flex items-center space-x-2">
                                                <a href="{{ route('schedules.show', $schedule) }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium transition-colors">
                                                    View
                                                </a>
                                                @if($schedule->status === 'pending')
                                                    <a href="{{ route('schedules.edit', $schedule) }}" class="text-slate-600 hover:text-slate-800 text-sm font-medium transition-colors">
                                                        Edit
                                                    </a>
                                                    <form method="POST" action="{{ route('schedules.destroy', $schedule) }}" class="inline" onsubmit="return confirm('Are you sure you want to cancel this schedule?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="text-red-600 hover:text-red-800 text-sm font-medium transition-colors">
                                                            Cancel
                                                        </button>
                                                    </form>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @else
                <!-- Empty State -->
                <div class="text-center py-12">
                    <div class="mx-auto w-24 h-24 bg-slate-100 rounded-full flex items-center justify-center mb-4">
                        <svg class="w-12 h-12 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                    </div>
                    <h3 class="text-lg font-semibold text-slate-900 mb-2">No schedules yet</h3>
                    <p class="text-slate-600 mb-6">You haven't scheduled any smoke emission tests yet.</p>
                    <a href="{{ route('schedules.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-6 py-3 rounded-lg transition-colors">
                        Schedule Your First Test
                    </a>
                </div>
            @endif

            <!-- Quick Actions -->
            <div class="mt-8 grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-white rounded-lg border border-gray-200 p-6">
                    <div class="flex items-center space-x-3 mb-3">
                        <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                            <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <h3 class="font-semibold text-slate-900">Quick Schedule</h3>
                    </div>
                    <p class="text-slate-600 text-sm mb-4">Book a test in just a few clicks</p>
                    <a href="{{ route('schedules.create') }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium transition-colors">
                        Schedule Now →
                    </a>
                </div>

                <div class="bg-white rounded-lg border border-gray-200 p-6">
                    <div class="flex items-center space-x-3 mb-3">
                        <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center">
                            <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <h3 class="font-semibold text-slate-900">Test Status</h3>
                    </div>
                    <p class="text-slate-600 text-sm mb-4">Track your test progress</p>
                    <span class="text-slate-400 text-sm">View schedules above</span>
                </div>

                <div class="bg-white rounded-lg border border-gray-200 p-6">
                    <div class="flex items-center space-x-3 mb-3">
                        <div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center">
                            <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <h3 class="font-semibold text-slate-900">Need Help?</h3>
                    </div>
                    <p class="text-slate-600 text-sm mb-4">Get assistance with scheduling</p>
                    <span class="text-slate-400 text-sm">Contact support</span>
                </div>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-white border-t border-gray-200 py-8">
        <div class="max-w-7xl mx-auto px-4 text-center">
            <p class="text-slate-600">&copy; 2025 Super Carry Emission Testing Co. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>
