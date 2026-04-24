<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Plans & Billing — MyAwesomeApp</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
</head>
<body class="bg-gray-50 font-sans antialiased text-gray-900">

<div class="min-h-screen flex">
    @include('admin.partials.sidebar')

    <div class="flex-1 flex flex-col min-w-0">
        <header class="bg-white border-b border-gray-200 px-8 py-5 flex items-center justify-between shadow-sm">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Plans & Billing</h1>
                <p class="text-sm text-gray-500 mt-0.5">Manage your subscription and usage</p>
            </div>
        </header>

        <main class="p-8 w-full">

            {{-- Current Status Alert --}}
            <div class="mb-10 p-6 rounded-3xl {{ $gym->subscription_ends_at && $gym->subscription_ends_at->isFuture() ? 'bg-green-50 border border-green-100' : 'bg-red-50 border border-red-100' }}">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-[10px] font-bold uppercase tracking-widest {{ $gym->subscription_ends_at && $gym->subscription_ends_at->isFuture() ? 'text-green-600' : 'text-red-600' }} mb-1">Subscription Status</p>
                        <h4 class="text-xl font-black text-gray-800 uppercase">
                            {{ $gym->plan }} Plan 
                            <span class="text-sm font-medium lowercase">
                                — 
                                @if($gym->subscription_ends_at)
                                    expires {{ $gym->subscription_ends_at->format('M d, Y') }} ({{ now()->diffInDays($gym->subscription_ends_at, false) }} days left)
                                @else
                                    No active subscription
                                @endif
                            </span>
                        </h4>
                    </div>
                    <div class="text-3xl {{ $gym->subscription_ends_at && $gym->subscription_ends_at->isFuture() ? 'text-green-500' : 'text-red-500' }}">
                        <i class="fas {{ $gym->subscription_ends_at && $gym->subscription_ends_at->isFuture() ? 'fa-check-circle' : 'fa-exclamation-triangle' }}"></i>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                @foreach($plans as $id => $plan)
                    <div class="bg-white rounded-[2.5rem] border-2 {{ $gym->plan === $id ? 'border-indigo-600 ring-4 ring-indigo-50' : 'border-gray-100 hover:border-gray-200' }} p-10 flex flex-col relative overflow-hidden transition shadow-sm">
                        
                        @if($gym->plan === $id)
                            <div class="absolute top-0 right-0 bg-indigo-600 text-white text-[10px] font-black uppercase px-6 py-2 rounded-bl-3xl tracking-widest shadow-lg">Current Plan</div>
                        @endif

                        <h3 class="text-2xl font-black text-gray-900 mb-2">{{ $plan['name'] }}</h3>
                        <div class="flex items-baseline gap-1 mb-6">
                            <span class="text-4xl font-black text-gray-900">₹{{ $plan['price'] }}</span>
                            <span class="text-gray-400 font-bold">/month</span>
                        </div>

                        <ul class="space-y-4 mb-10 flex-1">
                            @foreach($plan['features'] as $feature)
                                <li class="flex items-center gap-3 text-sm font-medium text-gray-600">
                                    <i class="fas fa-check-circle text-green-500"></i>
                                    {{ $feature }}
                                </li>
                            @endforeach
                        </ul>

                        <button onclick="startPayment('{{ $id }}')"
                                class="w-full py-4 rounded-2xl font-black transition-all hover:scale-[1.02] active:scale-[0.98] {{ $gym->plan === $id ? 'bg-gray-100 text-gray-400 cursor-not-allowed' : 'bg-indigo-600 text-white shadow-xl shadow-indigo-100 hover:bg-indigo-700' }}"
                                {{ $gym->plan === $id ? 'disabled' : '' }}>
                            {{ $gym->plan === $id ? 'Active' : 'Upgrade Now' }}
                        </button>
                    </div>
                @endforeach
            </div>

            <div class="mt-12 text-center">
                <p class="text-sm text-gray-400 font-medium italic">Payments are securely processed via Razorpay. Zero hidden fees.</p>
            </div>

        </main>
    </div>
</div>

<script>
    async function startPayment(planId) {
        try {
            const res = await fetch("{{ route('admin.billing.order') }}", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": "{{ csrf_token() }}",
                },
                body: JSON.stringify({ plan: planId })
            });
            const data = await res.json();
            
            if (data.error) throw new Error(data.error);

            const options = {
                key: data.key,
                amount: data.amount,
                currency: "INR",
                name: "MyAwesomeApp Gym SaaS",
                description: `Subscription Upgrade to ${planId.toUpperCase()}`,
                order_id: data.order_id,
                handler: async function (response) {
                    const verifyRes = await fetch("{{ route('admin.billing.verify') }}", {
                        method: "POST",
                        headers: {
                            "Content-Type": "application/json",
                            "X-CSRF-TOKEN": "{{ csrf_token() }}",
                        },
                        body: JSON.stringify({
                            ...response,
                            plan: planId
                        })
                    });
                    const verifyData = await verifyRes.json();
                    if (verifyData.success) {
                        window.location.reload();
                    } else {
                        alert("Payment verification failed. Please contact support.");
                    }
                },
                prefill: {
                    name: "{{ auth()->user()->name }}",
                    email: "{{ auth()->user()->email }}"
                },
                theme: { color: "#4f46e5" }
            };

            const rzp = new Razorpay(options);
            rzp.open();
        } catch (err) {
            alert("Error: " + err.message);
        }
    }
</script>

</body>
</html>
