<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Schedule - Super Carry Emission Testing Co</title>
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
        <div class="max-w-4xl mx-auto px-4 py-8">
            <!-- Page Header -->
            <div class="text-center mb-8">
                <h2 class="text-3xl font-extrabold text-slate-900 mb-2">Edit Schedule</h2>
                <p class="text-slate-600 text-lg">Modify your smoke emission test appointment</p>
            </div>

            <!-- Edit Form -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-8">
                <form method="POST" action="{{ route('schedules.update', $schedule) }}" class="space-y-6">
                    @csrf
                    @method('PUT')
                    
                    <!-- Vehicle Selection -->
                    <div>
                        <label for="vehicle_id" class="block text-sm font-semibold text-slate-700 mb-2">Select Vehicle</label>
                        <select name="vehicle_id" id="vehicle_id" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors">
                            @foreach($vehicles as $vehicle)
                                <option value="{{ $vehicle->id }}" {{ $schedule->vehicle_id == $vehicle->id ? 'selected' : '' }}>
                                    {{ $vehicle->year }} {{ $vehicle->make }} {{ $vehicle->model }} - {{ $vehicle->plate_number }}
                                </option>
                            @endforeach
                        </select>
                        @error('vehicle_id')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Test Date and Time -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="test_date" class="block text-sm font-semibold text-slate-700 mb-2">Test Date</label>
                            <input type="date" name="test_date" id="test_date" required min="{{ date('Y-m-d', strtotime('+1 day')) }}" value="{{ $schedule->test_date->format('Y-m-d') }}" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors">
                            <p class="mt-1 text-sm text-slate-500">Select a date for your emission test</p>
                            @error('test_date')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label for="test_time" class="block text-sm font-semibold text-slate-700 mb-2">Test Time</label>
                            <input type="time" name="test_time" id="test_time" required value="{{ \Carbon\Carbon::parse($schedule->test_time)->format('H:i') }}" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors">
                            <p class="mt-1 text-sm text-slate-500">Select a time (test takes 2 hours)</p>
                            @error('test_time')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Time Slot Availability Check -->
                    <div id="time-slot-availability" class="hidden">
                        <div class="p-4 rounded-lg border">
                            <div class="flex items-center space-x-2 mb-2">
                                <span class="text-sm font-semibold text-slate-700">Time Slot Availability:</span>
                                <span id="availability-status" class="text-sm font-medium"></span>
                            </div>
                            <p id="availability-message" class="text-sm"></p>
                        </div>
                    </div>

                    <!-- Test Type -->
                    <div>
                        <label for="test_type" class="block text-sm font-semibold text-slate-700 mb-2">Test Type</label>
                        <select name="test_type" id="test_type" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors">
                            <option value="initial" {{ $schedule->test_type === 'initial' ? 'selected' : '' }}>Initial Test</option>
                            <option value="renewal" {{ $schedule->test_type === 'renewal' ? 'selected' : '' }}>Renewal Test</option>
                            <option value="retest" {{ $schedule->test_type === 'retest' ? 'selected' : '' }}>Retest</option>
                        </select>
                        @error('test_type')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Notes -->
                    <div>
                        <label for="notes" class="block text-sm font-semibold text-slate-700 mb-2">Additional Notes (Optional)</label>
                        <textarea name="notes" id="notes" rows="3" placeholder="Any special requirements or notes..." class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors resize-none">{{ old('notes', $schedule->notes) }}</textarea>
                        @error('notes')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Form Actions -->
                    <div class="flex items-center justify-between pt-6 border-t border-gray-200">
                        <a href="{{ route('schedules.show', $schedule) }}" class="text-slate-600 hover:text-slate-800 font-medium transition-colors">
                            ← Back to Schedule
                        </a>
                        <div class="flex items-center space-x-3">
                            <a href="{{ route('schedules.show', $schedule) }}" class="px-6 py-3 border border-gray-300 text-slate-700 font-semibold rounded-lg hover:bg-slate-50 transition-colors">
                                Cancel
                            </a>
                            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-6 py-3 rounded-lg transition-colors">
                                Update Schedule
                            </button>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Current Schedule Info -->
            <div class="mt-8 bg-slate-50 border border-slate-200 rounded-lg p-6">
                <h3 class="text-lg font-semibold text-slate-900 mb-3">Current Schedule Information</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
                    <div>
                        <span class="text-slate-500">Vehicle:</span>
                        <div class="font-medium text-slate-900">{{ $schedule->vehicle->year }} {{ $schedule->vehicle->make }} {{ $schedule->vehicle->model }}</div>
                    </div>
                    <div>
                        <span class="text-slate-500">Date:</span>
                        <div class="font-medium text-slate-900">{{ $schedule->test_date->format('M d, Y') }}</div>
                    </div>
                    <div>
                        <span class="text-slate-500">Time:</span>
                        <div class="font-medium text-slate-900">{{ \Carbon\Carbon::parse($schedule->test_time)->format('g:i A') }}</div>
                    </div>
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

    <script>
        // Booked time slots from the server (excluding current schedule)
        const bookedTimeSlots = @json($bookedTimeSlots);
        
        // Time slot availability checking
        function checkTimeSlotAvailability() {
            const selectedDate = document.getElementById('test_date').value;
            const selectedTime = document.getElementById('test_time').value;
            const availabilityDiv = document.getElementById('time-slot-availability');
            const availabilityStatus = document.getElementById('availability-status');
            const availabilityMessage = document.getElementById('availability-message');
            const submitButton = document.querySelector('button[type="submit"]');
            
            if (selectedDate && selectedTime) {
                // Check if the selected time slot conflicts with existing schedules
                const isConflict = checkForTimeConflict(selectedDate, selectedTime);
                
                if (isConflict) {
                    // Time slot is not available
                    availabilityDiv.classList.remove('hidden');
                    availabilityStatus.textContent = '❌ Not Available';
                    availabilityStatus.className = 'text-sm font-medium text-red-600';
                    availabilityMessage.textContent = 'This time slot conflicts with an existing schedule. Tests take 2 hours, so please choose a different time.';
                    availabilityMessage.className = 'text-sm text-red-600';
                    
                    // Disable the submit button
                    submitButton.disabled = true;
                    submitButton.classList.add('opacity-50', 'cursor-not-allowed');
                } else {
                    // Time slot is available
                    availabilityDiv.classList.remove('hidden');
                    availabilityStatus.textContent = '✅ Available';
                    availabilityStatus.className = 'text-sm font-medium text-green-600';
                    availabilityMessage.textContent = 'This time slot is available for scheduling.';
                    availabilityMessage.className = 'text-sm text-green-600';
                    
                    // Enable the submit button
                    submitButton.disabled = false;
                    submitButton.classList.remove('opacity-50', 'cursor-not-allowed');
                }
            } else {
                availabilityDiv.classList.add('hidden');
                submitButton.disabled = false;
                submitButton.classList.remove('opacity-50', 'cursor-not-allowed');
            }
        }
        
        // Check for time conflicts (2-hour test duration)
        function checkForTimeConflict(date, time) {
            if (!bookedTimeSlots[date]) {
                return false; // No schedules on this date
            }
            
            const requestedTime = new Date(date + 'T' + time);
            const requestedEnd = new Date(requestedTime.getTime() + (2 * 60 * 60 * 1000)); // +2 hours
            
            for (const bookedTime of bookedTimeSlots[date]) {
                const bookedStart = new Date(date + 'T' + bookedTime);
                const bookedEnd = new Date(bookedStart.getTime() + (2 * 60 * 60 * 1000)); // +2 hours
                
                // Check for overlap
                if (requestedTime < bookedEnd && requestedEnd > bookedStart) {
                    return true; // Conflict found
                }
            
            return false; // No conflicts
        }
        
        // Event listeners
        document.getElementById('test_date').addEventListener('change', checkTimeSlotAvailability);
        document.getElementById('test_time').addEventListener('change', checkTimeSlotAvailability);
        
        // Check availability on page load
        window.addEventListener('load', checkTimeSlotAvailability);
    </script>
</body>
</html>
