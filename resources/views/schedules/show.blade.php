<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Schedule Details - Super Carry Emission Testing Co</title>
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
            <div class="flex items-center justify-between mb-8">
                <div>
                    <h2 class="text-3xl font-extrabold text-slate-900 mb-2">Schedule Details</h2>
                    <p class="text-slate-600 text-lg">View your smoke emission test appointment</p>
                </div>
                <div class="flex items-center space-x-3">
                    @if($schedule->status === 'pending')
                        <a href="{{ route('schedules.edit', $schedule) }}" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-4 py-2 rounded-lg transition-colors">
                            Edit Schedule
                        </a>
                    @endif
                </div>
            </div>

            <!-- Schedule Details Card -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                <!-- Status Header -->
                <div class="px-6 py-4 border-b border-gray-200 
                    @if($schedule->status === 'pending') bg-yellow-50 border-yellow-200
                    @elseif($schedule->status === 'confirmed') bg-blue-50 border-blue-200
                    @elseif($schedule->status === 'completed') bg-green-50 border-green-200
                    @else bg-red-50 border-red-200
                    @endif">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-3">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium capitalize
                                @if($schedule->status === 'pending') bg-yellow-100 text-yellow-800
                                @elseif($schedule->status === 'confirmed') bg-blue-100 text-blue-800
                                @elseif($schedule->status === 'completed') bg-green-100 text-green-800
                                @else bg-red-100 text-red-800
                                @endif">
                                {{ $schedule->status }}
                            </span>
                            <span class="text-sm text-slate-600">
                                @if($schedule->status === 'pending')
                                    Awaiting confirmation
                                @elseif($schedule->status === 'confirmed')
                                    Confirmed and ready
                                @elseif($schedule->status === 'completed')
                                    Test completed
                                @else
                                    Appointment cancelled
                                @endif
                            </span>
                        </div>
                        <div class="text-sm text-slate-500">
                            Created {{ $schedule->created_at->diffForHumans() }}
                        </div>
                    </div>
                </div>

                <!-- Schedule Information -->
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <!-- Test Details -->
                        <div>
                            <h3 class="text-lg font-semibold text-slate-900 mb-4">Test Information</h3>
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-sm font-medium text-slate-500 mb-1">Test Type</label>
                                    <div class="text-slate-900 font-medium capitalize">{{ $schedule->test_type }}</div>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-slate-500 mb-1">Test Date</label>
                                    <div class="text-slate-900 font-medium">{{ $schedule->test_date->format('l, F d, Y') }}</div>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-slate-500 mb-1">Test Time</label>
                                    <div class="text-slate-900 font-medium">{{ \Carbon\Carbon::parse($schedule->test_time)->format('g:i A') }}</div>
                                </div>
                                @if($schedule->notes)
                                    <div>
                                        <label class="block text-sm font-medium text-slate-500 mb-1">Additional Notes</label>
                                        <div class="text-slate-900">{{ $schedule->notes }}</div>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <!-- Vehicle Information -->
                        <div>
                            <h3 class="text-lg font-semibold text-slate-900 mb-4">Vehicle Information</h3>
                            <div class="bg-slate-50 rounded-lg p-4">
                                <div class="space-y-3">
                                    <div class="flex items-center space-x-3">
                                        <div class="w-10 h-10 bg-emerald-100 rounded-lg flex items-center justify-center">
                                            <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                            </svg>
                                        </div>
                                        <div>
                                            <div class="font-medium text-slate-900">{{ $schedule->vehicle->year }} {{ $schedule->vehicle->make }} {{ $schedule->vehicle->model }}</div>
                                            <div class="text-sm text-slate-600">Plate: {{ $schedule->vehicle->plate_number }}</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Important Information -->
                    <div class="mt-8 p-4 bg-blue-50 border border-blue-200 rounded-lg">
                        <h4 class="font-semibold text-blue-900 mb-2">Important Information</h4>
                        <ul class="text-blue-800 text-sm space-y-1">
                            <li>• Please arrive 15 minutes before your scheduled time</li>
                            <li>• Bring your vehicle registration and insurance documents</li>
                            <li>• Ensure your vehicle is in good working condition</li>
                            <li>• Test typically takes 30-45 minutes to complete</li>
                            @if($schedule->status === 'pending')
                                <li>• You will receive a confirmation email once your appointment is confirmed</li>
                            @endif
                        </ul>
                    </div>

                                         <!-- Payment Information -->
                     <div class="mt-8 p-6 bg-slate-50 border border-slate-200 rounded-lg">
                         <h3 class="text-lg font-semibold text-slate-900 mb-4">Payment Details</h3>
                         <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-4">
                             <div>
                                 <span class="text-sm text-slate-600">Total Amount:</span>
                                 <div class="text-lg font-bold text-slate-900">₱{{ number_format($schedule->total_amount, 2) }}</div>
                             </div>
                             <div>
                                 <span class="text-sm text-slate-600">Downpayment (50%):</span>
                                 <div class="text-lg font-bold text-blue-600">₱{{ number_format($schedule->downpayment_amount, 2) }}</div>
                             </div>
                             <div>
                                 <span class="text-sm text-slate-600">Remaining Balance:</span>
                                 <div class="text-lg font-bold text-slate-900">₱{{ number_format($schedule->getRemainingBalance(), 2) }}</div>
                             </div>
                         </div>
                         
                         <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                             <div>
                                 <span class="text-sm text-slate-600">Payment Method:</span>
                                 <div class="font-medium text-slate-900 capitalize">{{ str_replace('_', ' ', $schedule->payment_method) }}</div>
                             </div>
                             <div>
                                 <span class="text-sm text-slate-600">Downpayment Status:</span>
                                 <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium capitalize
                                     @if($schedule->downpayment_status === 'paid') bg-green-100 text-green-800
                                     @elseif($schedule->downpayment_status === 'pending') bg-yellow-100 text-yellow-800
                                     @else bg-red-100 text-red-800
                                     @endif">
                                     {{ $schedule->downpayment_status }}
                                 </span>
                             </div>
                         </div>
                         
                         @if($schedule->downpayment_paid_at)
                             <div class="text-sm text-slate-600">
                                 Downpayment received on: <span class="font-medium text-slate-900">{{ $schedule->downpayment_paid_at->format('M d, Y g:i A') }}</span>
                                 @if($schedule->transaction_id)
                                     <span class="ml-3">Transaction ID: <span class="font-mono font-semibold text-slate-900">{{ $schedule->transaction_id }}</span></span>
                                 @endif
                             </div>
                         @endif
                         
                         @if($schedule->payment_notes)
                             <div class="mt-3 p-3 bg-blue-50 border border-blue-200 rounded text-sm text-blue-800">
                                 {{ $schedule->payment_notes }}
                             </div>
                         @endif
                     </div>

                     <!-- Action Buttons -->
                     @if($schedule->status === 'pending')
                         <div class="mt-6 flex items-center justify-between pt-6 border-t border-gray-200">
                             <form method="POST" action="{{ route('schedules.destroy', $schedule) }}" class="inline" onsubmit="return confirm('Are you sure you want to cancel this schedule?')">
                                 @csrf
                                 @method('DELETE')
                                 <button type="submit" class="bg-red-600 hover:bg-red-700 text-white font-semibold px-6 py-2 rounded-lg transition-colors">
                                     Cancel Appointment
                                 </button>
                             </form>
                             
                             <div class="flex items-center space-x-3">
                                 @if($schedule->isDownpaymentRequired())
                                     <form id="downpayment-form" method="POST" action="{{ route('schedules.downpayment', $schedule) }}" class="inline">
                                         @csrf
                                         <button type="button" id="open-gcash-modal" class="bg-emerald-600 hover:bg-emerald-700 text-white font-semibold px-6 py-2 rounded-lg transition-colors">
                                             💳 Pay Downpayment (₱{{ number_format($schedule->downpayment_amount, 2) }})
                                         </button>
                                     </form>
                                 @endif
                                 
                                 <a href="{{ route('schedules.edit', $schedule) }}" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-6 py-2 rounded-lg transition-colors">
                                     Edit Schedule
                                 </a>
                             </div>
                         </div>
                     @endif
                 </div>
             </div>
         </div>
     </main>
 
     <!-- GCash Modal -->
     <div id="gcash-modal" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-40 hidden">
         <div class="bg-white rounded-xl shadow-lg p-8 max-w-md w-full relative">
             <button onclick="closeGcashModal()" class="absolute top-3 right-3 text-slate-400 hover:text-red-600 text-xl">&times;</button>
             <h3 class="text-xl font-bold text-center mb-4 text-blue-700">Pay Downpayment via GCash</h3>
             <img src="/gcash-qr.png" alt="GCash QR Code" class="mx-auto mb-4 w-40 h-40 object-contain border border-blue-200 rounded-lg">
             <p class="text-center text-slate-700 mb-4">Scan the QR code using your GCash app and pay the downpayment amount. After payment, enter your GCash Transaction ID below to confirm.</p>
             <div class="mb-4">
                 <label for="transaction_id" class="block text-sm font-semibold text-slate-700 mb-2">GCash Transaction ID <span class="text-red-500">*</span></label>
                 <input type="text" id="transaction_id" class="w-full border border-slate-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors" placeholder="Enter your GCash Transaction ID">
                 <p id="transaction-id-error" class="text-sm text-red-600 mt-2 hidden">Transaction ID is required.</p>
             </div>
             <button onclick="submitGcashPayment()" class="w-full px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors font-semibold text-lg">Submit Payment</button>
         </div>
     </div>
 
     <script>
         const gcashModal = document.getElementById('gcash-modal');
         const openBtn = document.getElementById('open-gcash-modal');
         const form = document.getElementById('downpayment-form');
         const transactionIdInput = document.getElementById('transaction_id');
         const transactionIdError = document.getElementById('transaction-id-error');
 
         if (openBtn) {
             openBtn.addEventListener('click', function () {
                 gcashModal.classList.remove('hidden');
             });
         }
 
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

    <!-- Footer -->
    <footer class="bg-white border-t border-gray-200 py-8">
        <div class="max-w-7xl mx-auto px-4 text-center">
            <p class="text-slate-600">&copy; 2025 Super Carry Emission Testing Co. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>
