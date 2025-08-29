<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Super Carry Emission Testing Co</title>
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.tailwindcss.com"></script>
    @endif
</head>
<body class="bg-[#F7F7F7] min-h-screen flex flex-col">
    <header class="bg-white border-b">
        <div class="max-w-7xl mx-auto px-4 py-4 flex items-center justify-between">
            <h1 class="text-2xl font-bold">Admin Panel</h1>
            <a href="/" class="text-sm text-slate-600 hover:text-slate-800">← Back to site</a>
        </div>
    </header>
    <main class="flex-1">
        <div class="max-w-7xl mx-auto px-4 py-8">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
                <div class="p-4 bg-white border rounded-lg"><div class="text-sm text-slate-600">Pending</div><div class="text-2xl font-bold">{{ $counts['pending'] }}</div></div>
                <div class="p-4 bg-white border rounded-lg"><div class="text-sm text-slate-600">Confirmed</div><div class="text-2xl font-bold">{{ $counts['confirmed'] }}</div></div>
                <div class="p-4 bg-white border rounded-lg"><div class="text-sm text-slate-600">Completed</div><div class="text-2xl font-bold">{{ $counts['completed'] }}</div></div>
                <div class="p-4 bg-white border rounded-lg"><div class="text-sm text-slate-600">Cancelled</div><div class="text-2xl font-bold">{{ $counts['cancelled'] }}</div></div>
            </div>

            <div class="bg-white border rounded-lg overflow-hidden">
                <div class="px-4 py-3 border-b flex items-center justify-between">
                    <h2 class="font-semibold">Schedules</h2>
                    <form method="GET" class="flex items-center gap-2">
                        <select name="status" class="border rounded px-3 py-2 text-sm">
                            <option value="">All</option>
                            <option value="pending" {{ $status === 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="confirmed" {{ $status === 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                            <option value="completed" {{ $status === 'completed' ? 'selected' : '' }}>Completed</option>
                            <option value="cancelled" {{ $status === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                        </select>
                        <button class="px-3 py-2 bg-slate-800 text-white rounded text-sm">Filter</button>
                    </form>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead class="bg-slate-50">
                            <tr>
                                <th class="text-left px-4 py-2">Date/Time</th>
                                <th class="text-left px-4 py-2">Customer</th>
                                <th class="text-left px-4 py-2">Vehicle</th>
                                <th class="text-left px-4 py-2">Amount</th>
                                <th class="text-left px-4 py-2">Downpayment</th>
                                <th class="text-left px-4 py-2">Txn ID</th>
                                <th class="text-left px-4 py-2">Status</th>
                                <th class="text-left px-4 py-2">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($schedules as $s)
                                <tr class="border-t {{ $s->downpayment_status === 'pending' ? 'bg-yellow-50' : '' }}">
                                    <td class="px-4 py-2">{{ $s->test_date->format('Y-m-d') }} {{ \Carbon\Carbon::parse($s->test_time)->format('g:i A') }}</td>
                                    <td class="px-4 py-2">{{ $s->user->name }}<div class="text-slate-500">{{ $s->user->email }}</div></td>
                                    <td class="px-4 py-2">{{ $s->vehicle->year }} {{ $s->vehicle->make }} {{ $s->vehicle->model }}<div class="text-slate-500">{{ $s->vehicle->plate_number }}</div></td>
                                    <td class="px-4 py-2">₱{{ number_format($s->total_amount, 2) }}</td>
                                    <td class="px-4 py-2">₱{{ number_format($s->downpayment_amount, 2) }} <span class="ml-2 text-xs px-2 py-0.5 rounded-full {{ $s->downpayment_status==='paid' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' }}">{{ ucfirst($s->downpayment_status) }}</span></td>
                                    <td class="px-4 py-2">{{ $s->transaction_id ? $s->transaction_id : '—' }}</td>
                                    <td class="px-4 py-2 capitalize">{{ $s->status }}</td>
                                    <td class="px-4 py-2 flex items-center gap-3">
                                        <a href="{{ route('admin.schedules.show', $s) }}" class="text-blue-600 hover:underline">View</a>
                                        <form method="POST" action="{{ route('admin.schedules.destroy', $s) }}" onsubmit="return confirm('Delete this schedule? This cannot be undone.')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:underline">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="px-4 py-3 border-t">
                    {{ $schedules->withQueryString()->links() }}
                </div>
            </div>
        </div>
    </main>
</body>
</html>
