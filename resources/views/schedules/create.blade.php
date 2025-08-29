<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Schedule Smoke Emission Test - Super Carry Emission Testing Co</title>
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
                <h2 class="text-3xl font-extrabold text-slate-900 mb-2">Schedule Smoke Emission Test</h2>
                <p class="text-slate-600 text-lg">Book your vehicle for emission testing</p>
            </div>

            <!-- Schedule Form -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-8">
                <form method="POST" action="{{ route('schedules.store') }}" class="space-y-6">
                    @csrf
                    
                    <!-- Vehicle Selection -->
                    <div>
                        <label for="vehicle_id" class="block text-sm font-semibold text-slate-700 mb-2">Select Vehicle</label>
                        <select name="vehicle_id" id="vehicle_id" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors">
                            <option value="">Choose your vehicle</option>
                                                         @foreach($vehicles as $vehicle)
                                 <option value="{{ $vehicle->id }}" data-vehicle-type="{{ $vehicle->vehicle_type }}">
                                     {{ $vehicle->year }} {{ $vehicle->make }} {{ $vehicle->model }} - {{ $vehicle->plate_number }} ({{ strtoupper($vehicle->vehicle_type) }})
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
                            <input type="date" name="test_date" id="test_date" required min="{{ date('Y-m-d', strtotime('+1 day')) }}" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors">
                            <p class="mt-1 text-sm text-slate-500">Select a date for your emission test</p>
                            @error('test_date')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label for="test_time" class="block text-sm font-semibold text-slate-700 mb-2">Test Time</label>
                            <select name="test_time" id="test_time" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors">
                                <option value="">Select a time</option>
                                <option value="08:00">8:00 AM</option>
                                <option value="09:00">9:00 AM</option>
                                <option value="10:00">10:00 AM</option>
                                <option value="11:00">11:00 AM</option>
                                <option value="12:00">12:00 PM</option>
                                <option value="13:00">1:00 PM</option>
                                <option value="14:00">2:00 PM</option>
                                <option value="15:00">3:00 PM</option>
                            </select>
                            <p class="mt-1 text-sm text-slate-500">Select a start time (2-hour session, open 8:00 AM - 5:00 PM)</p>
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

                    <!-- Test Type and Pricing -->
                    <div>
                        <label for="test_type" class="block text-sm font-semibold text-slate-700 mb-2">Test Type</label>
                        <select name="test_type" id="test_type" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors">
                            <option value="">Choose test type</option>
                            <option value="initial">Initial Test</option>
                            <option value="renewal">Renewal Test</option>
                            <option value="retest">Retest</option>
                        </select>
                        @error('test_type')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                        
                        <!-- Pricing Information -->
                        <div id="pricing-info" class="mt-3 p-4 bg-blue-50 border border-blue-200 rounded-lg hidden">
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
                                <div>
                                    <span class="text-slate-600">Total Amount:</span>
                                    <div class="font-semibold text-slate-900" id="total-amount">₱0.00</div>
                                </div>
                                <div>
                                    <span class="text-slate-600">Downpayment (50%):</span>
                                    <div class="font-semibold text-blue-600" id="downpayment-amount">₱0.00</div>
                                </div>
                                <div>
                                    <span class="text-slate-600">Remaining Balance:</span>
                                    <div class="font-semibold text-slate-900" id="remaining-balance">₱0.00</div>
                                </div>
                            </div>
                            <p class="text-xs text-blue-700 mt-2">💡 Pay the downpayment to secure your booking. The remaining balance is due on the test date.</p>
                        </div>
                    </div>

                    <!-- Payment Method -->
                    <div>
                        <label for="payment_method" class="block text-sm font-semibold text-slate-700 mb-2">Payment Method</label>
                        <select name="payment_method" id="payment_method" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors">
                            <option value="gcash">Gcash (for downpayment only)</option>
                        </select>
                        <p class="mt-1 text-sm text-blue-600">Only Gcash is available for downpayment. The remaining balance will be paid in cash at the counter on your test day.</p>
                    </div>

                    <!-- Notes -->
                    <div>
                        <label for="notes" class="block text-sm font-semibold text-slate-700 mb-2">Additional Notes (Optional)</label>
                        <textarea name="notes" id="notes" rows="3" placeholder="Any special requirements or notes..." class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors resize-none"></textarea>
                        @error('notes')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Form Actions -->
                    <div class="flex items-center justify-end pt-6 border-t border-gray-200">
                        <button type="submit" class="w-full px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors font-semibold text-lg">Pay Downpayment</button>
                    </div>
                </form>
            </div>

            <!-- Info Box -->
            <div class="mt-8 bg-blue-50 border border-blue-200 rounded-lg p-6">
                <h3 class="text-lg font-semibold text-blue-900 mb-2">What to Expect</h3>
                <ul class="text-blue-800 space-y-1 text-sm">
                    <li>• Please arrive 15 minutes before your scheduled time</li>
                    <li>• Bring your vehicle registration and insurance documents</li>
                    <li>• Ensure your vehicle is in good working condition</li>
                    <li>• Test typically takes 30-45 minutes to complete</li>
                </ul>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-white border-t border-gray-200 py-8">
        <div class="max-w-7xl mx-auto px-4 text-center">
            <p class="text-slate-600">&copy; 2025 Super Carry Emission Testing Co. All rights reserved.</p>
        </div>
    </footer>

    <!-- Add this modal markup just before </body> -->
    <div id="gcash-modal" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-40 hidden">
        <div class="bg-white rounded-xl shadow-lg p-8 max-w-md w-full relative">
            <button onclick="closeGcashModal()" class="absolute top-3 right-3 text-slate-400 hover:text-red-600 text-xl">&times;</button>
            <h3 class="text-xl font-bold text-center mb-4 text-blue-700">Pay Downpayment via GCash</h3>
            <img src="/gcash-qr.png" alt="GCash QR Code" class="mx-auto mb-4 w-40 h-40 object-contain border border-blue-200 rounded-lg">
            <p class="text-center text-slate-700 mb-4">Scan the QR code above using your GCash app and pay the downpayment amount. After payment, enter your GCash Transaction ID below to confirm.</p>
            <div class="mb-4">
                <label for="transaction_id" class="block text-sm font-semibold text-slate-700 mb-2">GCash Transaction ID <span class="text-red-500">*</span></label>
                <input type="text" id="transaction_id" name="transaction_id" required class="w-full border border-slate-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors" placeholder="Enter your GCash Transaction ID">
                <p id="transaction-id-error" class="text-sm text-red-600 mt-2 hidden">Transaction ID is required.</p>
            </div>
            <button onclick="submitGcashPayment()" class="w-full px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors font-semibold text-lg">Submit Payment</button>
        </div>
    </div>

    <script>
        // Booked time slots from the server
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
            }
            
            return false; // No conflicts
        }
        
        // Event listeners
        document.getElementById('test_date').addEventListener('change', checkTimeSlotAvailability);
        document.getElementById('test_time').addEventListener('change', checkTimeSlotAvailability);
        
        // Vehicle type pricing
        const vehicleTypePricing = {
            'motorcycle': {
                'initial': 800.00,
                'renewal': 600.00,
                'retest': 400.00
            },
            'tricycle': {
                'initial': 900.00,
                'renewal': 700.00,
                'retest': 500.00
            },
            'auto': {
                'initial': 1200.00,
                'renewal': 900.00,
                'retest': 600.00
            },
            'suv': {
                'initial': 1800.00,
                'renewal': 1400.00,
                'retest': 900.00
            },
            'truck': {
                'initial': 2500.00,
                'renewal': 2000.00,
                'retest': 1200.00
            },
            'bus': {
                'initial': 3500.00,
                'renewal': 2800.00,
                'retest': 1800.00
            }
        };

        // Pricing display
        function updatePricing() {
            const selectedVehicle = document.getElementById('vehicle_id').options[document.getElementById('vehicle_id').selectedIndex];
            const selectedTestType = document.getElementById('test_type').options[document.getElementById('test_type').selectedIndex];
            const pricingInfo = document.getElementById('pricing-info');
            const submitButton = document.querySelector('button[type="submit"]');
            
            if (selectedVehicle.value && selectedTestType.value) {
                const vehicleType = selectedVehicle.dataset.vehicleType;
                const testType = selectedTestType.value;
                const price = vehicleTypePricing[vehicleType][testType];
                const downpayment = price * 0.5;
                const remaining = price - downpayment;
                
                // Show pricing info
                pricingInfo.classList.remove('hidden');
                document.getElementById('total-amount').textContent = '₱' + price.toFixed(2);
                document.getElementById('downpayment-amount').textContent = '₱' + downpayment.toFixed(2);
                document.getElementById('remaining-balance').textContent = '₱' + remaining.toFixed(2);
                
                // Update submit button
                submitButton.textContent = `Create Schedule (₱${downpayment.toFixed(2)} Downpayment)`;
            } else {
                pricingInfo.classList.add('hidden');
                submitButton.textContent = 'Create Schedule (₱0.00 Downpayment)';
            }
        }

        // Event listeners for pricing updates
        document.getElementById('vehicle_id').addEventListener('change', updatePricing);
        document.getElementById('test_type').addEventListener('change', updatePricing);

        // Modal logic
        const gcashModal = document.getElementById('gcash-modal');
        const payBtn = document.querySelector('button[type="submit"]');
        const form = payBtn.closest('form');
        const transactionIdInput = document.getElementById('transaction_id');
        const transactionIdError = document.getElementById('transaction-id-error');

        payBtn.addEventListener('click', function(e) {
            e.preventDefault();
            gcashModal.classList.remove('hidden');
        });

        function closeGcashModal() {
            gcashModal.classList.add('hidden');
        }

        function submitGcashPayment() {
            if (!transactionIdInput.value.trim()) {
                transactionIdError.classList.remove('hidden');
                transactionIdInput.focus();
                return;
            }
            transactionIdError.classList.add('hidden');
            // Add the transaction ID to the form as a hidden input
            let hiddenInput = document.getElementById('hidden-transaction-id');
            if (!hiddenInput) {
                hiddenInput = document.createElement('input');
                hiddenInput.type = 'hidden';
                hiddenInput.name = 'transaction_id';
                hiddenInput.id = 'hidden-transaction-id';
                form.appendChild(hiddenInput);
            }
            hiddenInput.value = transactionIdInput.value.trim();
            form.submit();
        }
    </script>
</body>
</html>
