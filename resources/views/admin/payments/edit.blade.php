<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Adjust Transaction — Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body class="bg-gray-50 font-sans antialiased text-gray-900">

<div class="min-h-screen flex">

    {{-- Shared Sidebar --}}
    @include('admin.partials.sidebar')

    <div class="flex-1 flex flex-col min-w-0">

        {{-- Top Bar --}}
        <header class="bg-white border-b border-gray-200 px-8 py-4 flex items-center gap-3 shadow-sm">
            <a href="{{ route('admin.payments.index') }}"
               class="w-10 h-10 flex items-center justify-center bg-gray-50 hover:bg-indigo-50 text-gray-400 hover:text-indigo-600 rounded-xl transition border border-gray-100">
                <i class="fas fa-arrow-left text-sm"></i>
            </a>
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Adjust Transaction</h1>
                <p class="text-sm text-gray-500 mt-0.5">Modifying recorded payment #{{ strtoupper(substr($payment->transaction_id ?? md5($payment->id), 0, 8)) }}</p>
            </div>
        </header>

        <main class="flex-1 flex flex-col px-8 pt-8 w-full">

            {{-- Flash Messages --}}
            @include('admin.partials.flash')

            <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
                <form method="POST" action="{{ route('admin.payments.update', $payment) }}" class="flex-1 flex flex-col">
                    <div class="p-8 space-y-6 flex-1">
                    @csrf
                    @method('PUT')

                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Member</label>
                        <select name="member_id" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition" required>
                            @foreach($members as $member)
                                <option value="{{ $member->id }}" {{ $payment->member_id == $member->id ? 'selected' : '' }}>
                                    {{ $member->name }} ({{ $member->phone }})
                                </option>
                            @endforeach
                        </select>
                        @error('member_id') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Amount Paid (₹)</label>
                            <input type="number" step="0.01" name="amount" value="{{ old('amount', $payment->amount) }}"
                                   class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition"
                                   placeholder="0.00" required>
                            @error('amount') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Payment Method</label>
                            <select name="payment_method" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition" required>
                                <option value="cash" {{ old('payment_method', $payment->payment_method) == 'cash' ? 'selected' : '' }}>Cash</option>
                                <option value="upi" {{ old('payment_method', $payment->payment_method) == 'upi' ? 'selected' : '' }}>UPI / Transfer</option>
                                <option value="card" {{ old('payment_method', $payment->payment_method) == 'card' ? 'selected' : '' }}>Credit/Debit Card</option>
                                <option value="online" {{ old('payment_method', $payment->payment_method) == 'online' ? 'selected' : '' }}>Online / Portal</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Notes (Optional)</label>
                        <textarea name="notes" rows="3"
                                  class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition"
                                  placeholder="Ref ID, Month name, etc.">{{ old('notes', $payment->notes) }}</textarea>
                    </div>

                    <div class="sticky bottom-0 bg-white/90 backdrop-blur-md border-t border-gray-100 p-8 flex items-center justify-end gap-3 z-30">
                        <a href="{{ route('admin.payments.index') }}"
                           class="px-8 py-3.5 border border-gray-200 text-gray-600 font-bold rounded-xl hover:bg-gray-50 transition">
                            Cancel
                        </a>
                        <button type="submit"
                                class="px-12 py-3.5 bg-amber-500 hover:bg-amber-600 text-white font-bold rounded-xl shadow-lg shadow-amber-100 transition">
                            <i class="fas fa-save mr-2"></i>
                            Update Transaction
                        </button>
                    </div>
                </form>
            </div>

        </main>
    </div>
</div>

</body>
</html>
