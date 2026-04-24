<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard — Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
@include('admin.partials.branding')
<body class="bg-gray-50 font-sans antialiased text-gray-900">

<div class="min-h-screen flex">

    {{-- Shared Sidebar --}}
    @include('admin.partials.sidebar')

    <div class="flex-1 flex flex-col min-w-0">

        {{-- Top Bar --}}
        <header class="bg-white border-b border-gray-200 px-8 py-5 flex items-center justify-between shadow-sm">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Admin Dashboard</h1>
                <p class="text-sm text-gray-500 mt-0.5">Welcome back, {{ Auth::user()->name }}</p>
            </div>
            <div class="flex items-center gap-4">
                {{-- 2FA Status --}}
                @if(Auth::user()->hasTwoFactorEnabled())
                    <div class="hidden sm:flex items-center gap-2 px-3 py-1.5 bg-green-50 border border-green-100 rounded-lg text-xs font-bold text-green-600">
                        <i class="fas fa-shield-alt"></i> 2FA Secured
                    </div>
                @endif
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit" class="p-2.5 text-gray-400 hover:text-red-600 transition">
                        <i class="fas fa-sign-out-alt"></i>
                    </button>
                </form>
            </div>
        </header>

        <main class="flex-1 p-8">

            {{-- Subscription Warning Alert (For Owner) --}}
            @php 
                $gym = auth()->user()->gym;
                $daysLeft = ($gym && $gym->subscription_ends_at) ? now()->diffInDays($gym->subscription_ends_at, false) : null;
            @endphp
            @if($gym && $daysLeft !== null && $daysLeft <= 3)
                <div class="mb-8 p-4 bg-amber-50 border-l-4 border-amber-500 rounded-r-2xl flex items-center justify-between">
                    <div class="flex items-center gap-3 text-amber-800">
                        <i class="fas fa-exclamation-triangle text-lg"></i>
                        <span class="text-sm font-bold tracking-tight">
                            Your SaaS subscription {{ $daysLeft <= 0 ? 'has expired' : "expires in {$daysLeft} days" }}. 
                            Renew now to avoid service disruption.
                        </span>
                    </div>
                    <a href="{{ route('admin.billing.index') }}" class="text-xs font-black uppercase bg-amber-500 text-white px-4 py-2 rounded-xl hover:bg-amber-600 transition shadow-lg shadow-amber-100">Renew Plan</a>
                </div>
            @endif

            {{-- Metric Cards --}}
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
                
                <div class="bg-white p-7 rounded-[2rem] shadow-sm border border-gray-100 flex items-center gap-6 hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                    <div class="w-16 h-16 bg-gradient-to-br from-orange-400 to-orange-600 text-white rounded-2xl flex items-center justify-center text-2xl shadow-lg shadow-orange-100">
                        <i class="fas fa-users"></i>
                    </div>
                    <div>
                        <p class="text-[10px] font-black text-gray-400 uppercase tracking-[0.15em] mb-1">Total Members</p>
                        <h3 class="text-3xl font-black text-gray-800 tracking-tight">{{ number_format($totalMembers) }}</h3>
                    </div>
                </div>

                {{-- Active Members --}}
                <div class="bg-white p-7 rounded-[2rem] shadow-sm border border-gray-100 flex items-center gap-6 hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                    <div class="w-16 h-16 bg-gradient-to-br from-emerald-400 to-emerald-600 text-white rounded-2xl flex items-center justify-center text-2xl shadow-lg shadow-emerald-100">
                        <i class="fas fa-user-check"></i>
                    </div>
                    <div>
                        <p class="text-[10px] font-black text-gray-400 uppercase tracking-[0.15em] mb-1">Active Now</p>
                        <h3 class="text-3xl font-black text-gray-800 tracking-tight">{{ number_format($activeMembers) }}</h3>
                    </div>
                </div>

                {{-- Expired Members --}}
                <div class="bg-white p-7 rounded-[2rem] shadow-sm border border-gray-100 flex items-center gap-6 hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                    <div class="w-16 h-16 bg-gradient-to-br from-rose-400 to-rose-600 text-white rounded-2xl flex items-center justify-center text-2xl shadow-lg shadow-rose-100">
                        <i class="fas fa-user-clock"></i>
                    </div>
                    <div>
                        <p class="text-[10px] font-black text-gray-400 uppercase tracking-[0.15em] mb-1">Expired</p>
                        <h3 class="text-3xl font-black text-gray-800 tracking-tight">{{ number_format($expiredMembers) }}</h3>
                    </div>
                </div>

                <div class="bg-white p-7 rounded-[2rem] shadow-sm border border-gray-100 flex items-center gap-6 hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                    <div class="w-16 h-16 bg-gradient-to-br from-blue-500 to-blue-700 text-white rounded-2xl flex items-center justify-center text-2xl shadow-lg shadow-blue-100">
                        <i class="fas fa-wallet"></i>
                    </div>
                    <div>
                        <p class="text-[10px] font-black text-gray-400 uppercase tracking-[0.15em] mb-1">Revenue (MTD)</p>
                        <h3 class="text-3xl font-black text-gray-800 tracking-tight">₹{{ number_format($monthlyRevenue) }}</h3>
                    </div>
                </div>

            </div>

            {{-- Main Dashboard Layout --}}
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

                {{-- Expiring Soon Table --}}
                <div class="lg:col-span-2 bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="px-8 py-5 border-b border-gray-50 flex items-center justify-between">
                        <h3 class="font-bold text-gray-800 flex items-center gap-2">
                            <i class="fas fa-hourglass-half text-amber-500"></i>
                            Expiring in Next 3 Days
                        </h3>
                        <span class="text-[10px] font-bold text-amber-500 bg-amber-50 px-2 py-1 rounded uppercase">{{ $expiringIn3Days->count() }} members</span>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left">
                            <thead>
                                <tr class="bg-gray-50/30">
                                    <th class="px-8 py-4 text-[11px] font-bold text-gray-400 uppercase tracking-widest">Member</th>
                                    <th class="px-8 py-4 text-[11px] font-bold text-gray-400 uppercase tracking-widest">Plan</th>
                                    <th class="px-8 py-4 text-[11px] font-bold text-gray-400 uppercase tracking-widest">End Date</th>
                                    <th class="px-8 py-4 text-[11px] font-bold text-gray-400 uppercase tracking-widest text-right">Days Left</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-50">
                                @forelse($expiringIn3Days as $member)
                                    @php 
                                        $daysLeft = now()->startOfDay()->diffInDays($member->end_date->startOfDay(), false);
                                    @endphp
                                    <tr class="hover:bg-gray-50/50 transition">
                                        <td class="px-8 py-4">
                                            <div class="flex flex-col">
                                                <span class="text-sm font-bold text-gray-900">{{ $member->name }}</span>
                                                <span class="text-[10px] text-gray-400 font-medium">{{ $member->phone }}</span>
                                            </div>
                                        </td>
                                        <td class="px-8 py-4">
                                            <span class="text-xs font-semibold text-gray-600">{{ $member->plan->name }}</span>
                                        </td>
                                        <td class="px-8 py-4 text-xs font-medium text-gray-500">
                                            {{ $member->end_date->format('M d, Y') }}
                                        </td>
                                        <td class="px-8 py-4 text-right">
                                            @if($daysLeft == 0)
                                                <span class="text-xs font-bold text-red-600">Today</span>
                                            @else
                                                <span class="text-xs font-bold {{ $daysLeft <= 1 ? 'text-red-500' : 'text-amber-500' }}">{{ $daysLeft }} Day{{ $daysLeft > 1 ? 's' : '' }}</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="px-8 py-10 text-center text-gray-400 font-medium italic">No memberships expiring soon.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- Side Section: Quick Links / Notifications --}}
                <div class="space-y-8">
                    
                    {{-- Expiring Today Card --}}
                    <div class="bg-orange-600 rounded-3xl p-6 text-white shadow-xl shadow-orange-100 relative overflow-hidden">
                        <div class="absolute -right-4 -bottom-4 opacity-10">
                            <img src="{{ asset('images/branded-logo.png') }}" class="w-24 h-24 brightness-0 invert">
                        </div>
                        <div class="flex items-center justify-between mb-4">
                            <h4 class="text-sm font-bold opacity-80 uppercase tracking-widest">Expiring Today</h4>
                            <i class="fas fa-bell animate-pulse"></i>
                        </div>
                        <div class="text-4xl font-black mb-1">{{ $expiringToday->count() }}</div>
                        <p class="text-xs opacity-70 font-medium tracking-tight leading-relaxed">
                            Members need renewal today to avoid service disruption.
                        </p>
                        <a href="{{ route('admin.members.index') }}" class="mt-6 inline-flex items-center gap-2 text-xs font-bold bg-white text-orange-600 px-4 py-2.5 rounded-xl hover:bg-orange-50 transition">
                            Process Renewals <i class="fas fa-chevron-right text-[10px]"></i>
                        </a>
                    </div>

                    {{-- Quick Action Card --}}
                    <div class="bg-white rounded-3xl p-6 border border-gray-100 shadow-sm">
                        <h4 class="text-gray-800 font-bold mb-4">Quick Operations</h4>
                        <div class="grid grid-cols-2 gap-3">
                            <a href="{{ route('admin.members.create') }}" class="flex flex-col items-center gap-2 p-3 bg-gray-50 rounded-2xl hover:bg-indigo-50 hover:text-indigo-600 transition group border border-transparent hover:border-indigo-100">
                                <i class="fas fa-user-plus text-gray-400 group-hover:text-indigo-500"></i>
                                <span class="text-[10px] font-bold uppercase">New Member</span>
                            </a>
                            <a href="{{ route('admin.payments.create') }}" class="flex flex-col items-center gap-2 p-3 bg-gray-50 rounded-2xl hover:bg-indigo-50 hover:text-indigo-600 transition group border border-transparent hover:border-indigo-100">
                                <i class="fas fa-receipt text-gray-400 group-hover:text-indigo-500"></i>
                                <span class="text-[10px] font-bold uppercase">Payment</span>
                            </a>
                        </div>
                    </div>

                </div>

            </div>

        </main>
    </div>
</div>

</body>
</html>
