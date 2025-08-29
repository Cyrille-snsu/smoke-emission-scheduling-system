<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Schedule #{{ $schedule->id }} - Admin - Super Carry Emission Testing Co</title>
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.tailwindcss.com"></script>
    @endif
</head>
<body class="bg-[#F7F7F7] min-h-screen">
    <div class="max-w-4xl mx-auto px-4 py-8">
        <a href="{{ route('admin.index') }}" class="text-slate-600 hover:text-slate-800">← Back to Admin</a>
        <h1 class="text-2xl font-bold mt-4 mb-6">Schedule #{{ $schedule->id }}</h1>

        <div class="bg-white border rounded-lg p-6 mb-6">
            <h2 class="font-semibold mb-3">Customer & Vehicle</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                <div>
                    <div class="text-slate-600">Customer</div>
                    <div class="font-medium">{{ $schedule->user->name }}</div>
                    <div class="text-slate-600">{{ $schedule->user->email }}</div>
                </div>
                <div>
                    <div class="text-slate-600">Vehicle</div>
                    <div class="font-medium">{{ $schedule->vehicle->year }} {{ $schedule->vehicle->make }} {{ $schedule->vehicle->model }}</div>
                    <div class="text-slate-600">Plate: {{ $schedule->vehicle->plate_number }}</div>
                </div>
            </div>
        </div>

        <div class="bg-white border rounded-lg p-6">
            <h2 class="font-semibold mb-3">Payment</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm mb-4">
                <div>
                    <div class="text-slate-600">Total Amount</div>
                    <div class="font-bold">₱{{ number_format($schedule->total_amount, 2) }}</div>
                </div>
                <div>
                    <div class="text-slate-600">Downpayment (50%)</div>
                    <div class="font-bold">₱{{ number_format($schedule->downpayment_amount, 2) }}</div>
                </div>
                <div>
                    <div class="text-slate-600">Status</div>
                    <div class="font-semibold capitalize">{{ $schedule->downpayment_status }}</div>
                </div>
            </div>
            <div class="text-sm text-slate-700">
                <div>Method: <span class="font-medium">{{ strtoupper($schedule->payment_method) }}</span></div>
                @if($schedule->downpayment_paid_at)
                    <div>Paid on: <span class="font-medium">{{ $schedule->downpayment_paid_at->format('M d, Y g:i A') }}</span></div>
                @endif
                <div>Transaction ID: <span class="font-mono font-semibold">{{ $schedule->transaction_id ?? '—' }}</span></div>
                @if($schedule->payment_notes)
                    <div class="mt-2 p-3 bg-blue-50 border border-blue-200 rounded">{{ $schedule->payment_notes }}</div>
                @endif
            </div>
        </div>

        <div class="mt-6 flex items-center gap-3">
            @if($schedule->status === 'pending')
                <form method="POST" action="{{ route('admin.schedules.confirm', $schedule) }}">
                    @csrf
                    <button class="px-4 py-2 bg-emerald-600 text-white rounded hover:bg-emerald-700">Accept (Confirm)</button>
                </form>
                <form method="POST" action="{{ route('admin.schedules.reject', $schedule) }}" onsubmit="return confirm('Reject this booking?')">
                    @csrf
                    <button class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700">Reject</button>
                </form>
            @endif
        </div>
    </div>
</body>
</html>
