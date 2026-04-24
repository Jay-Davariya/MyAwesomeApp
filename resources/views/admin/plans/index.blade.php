<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Membership Plans — Admin</title>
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
                <h1 class="text-2xl font-bold text-gray-800">Membership Plans</h1>
                <p class="text-sm text-gray-500 mt-0.5">Define your subscription packages and pricing</p>
            </div>
            <div class="flex items-center gap-4">
                {{-- User Profile / Status Badge --}}
                <div class="hidden sm:flex items-center gap-3 px-3 py-1.5 bg-gray-50 border border-gray-100 rounded-lg text-xs font-semibold text-gray-700">
                    <i class="fas fa-user-circle text-indigo-600"></i> {{ Auth::user()->name }}
                </div>
                {{-- Logout --}}
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit" class="p-2.5 text-gray-400 hover:text-red-600 transition">
                        <i class="fas fa-sign-out-alt"></i>
                    </button>
                </form>
            </div>
        </header>

        <main class="flex-1 p-8">

            {{-- Flash Messages --}}
            @include('admin.partials.flash')

            {{-- Toolbar --}}
            <div class="flex items-center justify-between mb-8">
                <div class="text-sm text-gray-500 font-medium">
                    Showing <span class="text-gray-900">{{ $plans->total() }}</span> plans
                </div>
                <a href="{{ route('admin.plans.create') }}"
                   class="inline-flex items-center gap-2 px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-sm font-bold shadow-lg shadow-indigo-100 transition">
                    <i class="fas fa-plus"></i> Create New Plan
                </a>
            </div>

            {{-- Grid --}}
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse ($plans as $plan)
                    <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition">
                        <div class="p-6">
                            <div class="flex items-start justify-between mb-4">
                                <div>
                                    <h3 class="text-xl font-bold text-gray-800">{{ $plan->name }}</h3>
                                    <p class="text-sm text-gray-500 mt-1">{{ $plan->duration_days }} days validity</p>
                                </div>
                                <div class="text-right">
                                    <div class="text-2xl font-black text-indigo-600">₹{{ number_format($plan->price, 2) }}</div>
                                    @if ($plan->is_active)
                                        <span class="inline-flex items-center gap-1.5 text-[10px] font-bold text-green-600 bg-green-50 px-2 py-0.5 rounded-full border border-green-100 uppercase tracking-wider">Active</span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 text-[10px] font-bold text-gray-400 bg-gray-50 px-2 py-0.5 rounded-full border border-gray-100 uppercase tracking-wider">Inactive</span>
                                    @endif
                                </div>
                            </div>
                            <p class="text-sm text-gray-500 line-clamp-3 mb-6 min-h-[4rem]">
                                {{ $plan->description ?? 'No description provided.' }}
                            </p>
                            <div class="flex items-center justify-between pt-6 border-t border-gray-50">
                                <span class="text-xs text-gray-400 font-medium tracking-tight">Last updated {{ $plan->updated_at->diffForHumans() }}</span>
                                <div class="flex gap-1">
                                    <a href="{{ route('admin.plans.edit', $plan) }}"
                                       class="p-2 text-amber-500 hover:bg-amber-50 rounded-lg transition-all" title="Enlist Adjustment">
                                        <i class="fas fa-edit text-xs"></i>
                                    </a>
                                    <form method="POST" action="{{ route('admin.plans.destroy', $plan) }}" onsubmit="return confirm('Delete this plan?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="p-2 text-rose-500 hover:bg-rose-50 rounded-lg transition-all" title="Purge Plan">
                                            <i class="fas fa-trash-alt text-xs"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full py-20 bg-white rounded-3xl border border-dashed border-gray-200 flex flex-col items-center gap-4">
                        <div class="w-16 h-16 bg-gray-50 rounded-full flex items-center justify-center text-gray-300 text-2xl">
                            <i class="fas fa-clipboard-list"></i>
                        </div>
                        <p class="text-gray-400 font-medium">No plans found. Start by creating your first membership plan.</p>
                    </div>
                @endforelse
            </div>

            {{-- Pagination --}}
            <div class="mt-8">
                {{ $plans->links() }}
            </div>

        </main>
    </div>
</div>

</body>
</html>
