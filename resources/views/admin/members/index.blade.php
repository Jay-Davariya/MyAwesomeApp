<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Members Management — Admin</title>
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
                <h1 class="text-2xl font-bold text-gray-800">Gym Members</h1>
                <p class="text-sm text-gray-500 mt-0.5">Manage member profiles and subscription status</p>
            </div>
            <div class="flex items-center gap-4">
                {{-- Quick Actions? --}}
                <div class="hidden sm:flex items-center gap-3 px-3 py-1.5 bg-gray-50 border border-gray-100 rounded-lg text-xs font-semibold text-gray-700">
                    <i class="fas fa-id-card text-indigo-600"></i> Active: {{ \App\Models\Member::active()->count() }}
                </div>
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

            {{-- Table Actions --}}
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
                <form action="{{ route('admin.members.index') }}" method="GET" class="relative group w-full max-w-sm">
                    <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 group-focus-within:text-indigo-500 transition"></i>
                    <input type="text" name="search" value="{{ request('search') }}"
                           placeholder="Search name or phone..."
                           class="w-full pl-11 pr-4 py-2.5 bg-white border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition shadow-sm">
                </form>
                
                <a href="{{ route('admin.members.create') }}"
                   class="inline-flex items-center gap-2 px-6 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-sm font-bold shadow-lg shadow-indigo-100 transition">
                    <i class="fas fa-user-plus"></i> Add Member
                </a>
            </div>

            {{-- Table Content --}}
            <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead>
                            <tr class="bg-gray-50/50 border-b border-gray-100">
                                <th class="px-6 py-4 text-[11px] font-bold text-gray-400 uppercase tracking-widest">Member Info</th>
                                <th class="px-6 py-4 text-[11px] font-bold text-gray-400 uppercase tracking-widest">Plan</th>
                                <th class="px-6 py-4 text-[11px] font-bold text-gray-400 uppercase tracking-widest">Timeline</th>
                                <th class="px-6 py-4 text-[11px] font-bold text-gray-400 uppercase tracking-widest text-center">Status</th>
                                <th class="px-6 py-4 text-[11px] font-bold text-gray-400 uppercase tracking-widest text-center">App Access</th>
                                <th class="px-6 py-4 text-[11px] font-bold text-gray-400 uppercase tracking-widest text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            @forelse ($members as $member)
                                <tr class="hover:bg-gray-50/50 transition">
                                    <td class="px-6 py-5">
                                        <div class="flex items-center gap-3">
                                            <div class="w-10 h-10 bg-indigo-50 text-indigo-600 rounded-full flex items-center justify-center font-bold text-sm">
                                                {{ strtoupper(substr($member->name, 0, 1)) }}
                                            </div>
                                            <div>
                                                <h4 class="font-bold text-gray-900 leading-none">{{ $member->name }}</h4>
                                                <p class="text-[11px] text-gray-400 font-medium mt-1">{{ $member->phone }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-5">
                                        <span class="text-sm font-bold text-gray-700 bg-gray-100 px-2.5 py-1 rounded-lg">
                                            {{ $member->plan->name }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-5">
                                        <div class="flex flex-col">
                                            <span class="text-[11px] font-bold text-gray-400 uppercase">Starts: {{ $member->start_date->format('M d, Y') }}</span>
                                            <span class="text-[11px] font-bold text-gray-800 mt-0.5 uppercase">Ends: {{ $member->end_date->format('M d, Y') }}</span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-5 text-center">
                                        {!! $member->status_badge !!}
                                    </td>
                                    <td class="px-6 py-5 text-center">
                                        @if ($member->hasAppAccess())
                                            <span class="inline-flex items-center gap-1.5 text-[10px] font-bold text-indigo-600 bg-indigo-50 px-2.5 py-1 rounded-full border border-indigo-100 uppercase tracking-wider" title="User ID: {{ $member->user_id }}">
                                                <i class="fas fa-mobile-alt"></i> Enabled
                                            </span>
                                        @else
                                            <form method="POST" action="{{ route('admin.members.enable-app-access', $member) }}">
                                                @csrf
                                                <button type="submit" class="text-[10px] font-bold text-gray-400 hover:text-indigo-600 bg-gray-50 hover:bg-indigo-50 px-2.5 py-1 rounded-full border border-gray-200 hover:border-indigo-100 uppercase tracking-wider transition">
                                                    Enable Access
                                                </button>
                                            </form>
                                        @endif
                                    </td>
                                    <td class="px-6 py-5 text-right whitespace-nowrap">
                                        <div class="flex items-center justify-end gap-1">
                                            <a href="{{ route('admin.payments.create', ['member_id' => $member->id]) }}"
                                               class="p-2 text-amber-500 hover:bg-amber-50 rounded-lg transition-all" title="Enlist Payment">
                                                <i class="fas fa-receipt text-xs"></i>
                                            </a>
                                            <a href="{{ route('admin.members.edit', $member) }}"
                                               class="p-2 text-amber-500 hover:bg-amber-50 rounded-lg transition-all" title="Modify Info">
                                                <i class="fas fa-edit text-xs"></i>
                                            </a>
                                            <form method="POST" action="{{ route('admin.members.destroy', $member) }}" onsubmit="return confirm('Remove this member profile?')">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="p-2 text-rose-500 hover:bg-rose-50 rounded-lg transition-all" title="Purge Record">
                                                    <i class="fas fa-trash-alt text-xs"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-20 text-center text-gray-400 font-medium">
                                        <i class="fas fa-user-friends text-4xl mb-3"></i>
                                        <p>No members found matching your criteria.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Pagination --}}
            <div class="mt-8">
                {{ $members->links() }}
            </div>

        </main>
    </div>
</div>

</body>
</html>
