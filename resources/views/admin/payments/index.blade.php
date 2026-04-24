<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment History — Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body class="bg-gray-50 font-sans antialiased text-gray-900">

<div class="min-h-screen flex">

    {{-- Shared Sidebar --}}
    @include('admin.partials.sidebar')

    <div class="flex-1 flex flex-col min-w-0">

        {{-- Top Bar --}}
        <header class="bg-white border-b border-gray-200 px-8 py-4 flex items-center justify-between shadow-sm">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Financial Ledger</h1>
                <p class="text-sm text-gray-500 mt-0.5">Track membership fees and recurring payments</p>
            </div>
            <a href="{{ route('admin.payments.create') }}"
               class="inline-flex items-center gap-2 px-6 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-sm font-bold shadow-lg shadow-indigo-100 transition">
                <i class="fas fa-plus-circle"></i> Record Payment
            </a>
        </header>

        <main class="flex-1 p-8">

            {{-- Flash Messages --}}
            @include('admin.partials.flash')

            <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead>
                            <tr class="bg-gray-50/50 border-b border-gray-100">
                                <th class="px-6 py-4 text-[11px] font-bold text-gray-400 uppercase tracking-widest">Transaction ID</th>
                                <th class="px-6 py-4 text-[11px] font-bold text-gray-400 uppercase tracking-widest">Member</th>
                                <th class="px-6 py-4 text-[11px] font-bold text-gray-400 uppercase tracking-widest text-center">Amount</th>
                                <th class="px-6 py-4 text-[11px] font-bold text-gray-400 uppercase tracking-widest">Method</th>
                                <th class="px-6 py-4 text-[11px] font-bold text-gray-400 uppercase tracking-widest text-right">Date</th>
                                <th class="px-6 py-4 text-[11px] font-bold text-gray-400 uppercase tracking-widest text-right">Management</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            @forelse ($payments as $payment)
                                <tr class="hover:bg-gray-50/50 transition">
                                    <td class="px-6 py-5">
                                        <span class="text-xs font-mono font-bold text-gray-500">#{{ strtoupper(substr($payment->transaction_id ?? md5($payment->id), 0, 8)) }}</span>
                                    </td>
                                    <td class="px-6 py-5">
                                        <div class="flex items-center gap-3">
                                            <div class="w-8 h-8 bg-gray-100 text-gray-600 rounded-lg flex items-center justify-center font-bold text-[10px]">
                                                {{ strtoupper(substr($payment->member->name, 0, 1)) }}
                                            </div>
                                            <span class="text-sm font-bold text-gray-900">{{ $payment->member->name }}</span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-5 text-center">
                                        <span class="text-sm font-black text-indigo-600">₹{{ number_format($payment->amount, 2) }}</span>
                                    </td>
                                    <td class="px-6 py-5">
                                        <span class="inline-flex items-center gap-1 text-[10px] font-bold text-gray-500 bg-gray-100 px-2 py-0.5 rounded uppercase tracking-tighter">
                                            <i class="fas fa-credit-card"></i> {{ $payment->payment_method }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-5 text-right">
                                        <span class="text-xs text-gray-400 font-medium">{{ $payment->paid_at->format('M d, Y H:i') }}</span>
                                    </td>
                                    <td class="px-6 py-5 text-right whitespace-nowrap">
                                        <div class="flex items-center justify-end gap-1">
                                            @can('update', $payment)
                                            <a href="{{ route('admin.payments.edit', $payment) }}"
                                               class="w-8 h-8 flex items-center justify-center text-amber-500 hover:bg-amber-50 rounded-lg transition-all" title="Modify Record">
                                                <i class="fas fa-edit text-xs"></i>
                                            </a>
                                            @endcan

                                            @can('delete', $payment)
                                            <form method="POST" action="{{ route('admin.payments.destroy', $payment) }}" onsubmit="return confirm('Purge this transaction from the ledger?')">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="w-8 h-8 flex items-center justify-center text-rose-500 hover:bg-rose-50 rounded-lg transition-all" title="Delete">
                                                    <i class="fas fa-trash-alt text-xs"></i>
                                                </button>
                                            </form>
                                            @endcan
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-20 text-center text-gray-400 font-medium italic">No transactions recorded yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="mt-8">
                {{ $payments->links() }}
            </div>

        </main>
    </div>
</div>

</body>
</html>
