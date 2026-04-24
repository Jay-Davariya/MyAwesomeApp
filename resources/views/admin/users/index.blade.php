<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Users — Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body class="bg-gray-50 font-sans antialiased">

<div class="min-h-screen flex">

    {{-- Shared Sidebar --}}
    @include('admin.partials.sidebar')

    <div class="flex-1 flex flex-col min-w-0">

        {{-- Top Bar --}}
        <header class="bg-white border-b border-gray-200 px-8 py-4 flex items-center justify-between shadow-sm">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Users</h1>
                <p class="text-sm text-gray-500 mt-0.5">Manage administrator and customer accounts</p>
            </div>
            <div class="flex items-center gap-4">
                {{-- 2FA Status Badge --}}
                @if (Auth::user()->hasTwoFactorEnabled())
                    <a href="{{ route('two-factor.setup') }}"
                       class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-green-50 border border-green-200 text-green-700 rounded-lg text-xs font-semibold hover:bg-green-100 transition">
                        <i class="fas fa-shield-alt"></i> 2FA Active
                    </a>
                @else
                    <a href="{{ route('two-factor.setup') }}"
                       class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-amber-50 border border-amber-200 text-amber-700 rounded-lg text-xs font-semibold hover:bg-amber-100 transition">
                        <i class="fas fa-exclamation-triangle"></i> Enable 2FA
                    </a>
                @endif

                {{-- User Info --}}
                <!-- <div class="hidden sm:flex items-center gap-3 px-3 py-1.5 bg-gray-50 border border-gray-100 rounded-lg">
                    <div class="w-7 h-7 rounded-md bg-indigo-600 flex items-center justify-center text-white text-xs font-bold">
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    </div>
                    <span class="text-sm font-medium text-gray-700">{{ Auth::user()->name }}</span>
                </div> -->

                <div class="hidden sm:flex items-center gap-3 px-3 py-1.5 bg-gray-50 border border-gray-100 rounded-lg text-xs font-semibold text-gray-700">
                    <i class="fas fa-user-circle text-indigo-600"></i> {{ Auth::user()->name }}
                </div>

                {{-- Logout --}}
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit"
                        class="inline-flex items-center gap-1.5 px-4 py-2 bg-gray-100 hover:bg-red-50 hover:text-red-600 text-gray-600 rounded-lg text-sm font-medium transition">
                        <i class="fas fa-sign-out-alt"></i>
                    </button>
                </form>
            </div>
        </header>

        <main class="flex-1 p-8">

            {{-- Flash Messages --}}
            @include('admin.partials.flash')

            {{-- Toolbar --}}
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
                {{-- Search --}}
                <form method="GET" action="{{ route('admin.users.index') }}" class="flex gap-2">
                    <div class="relative">
                        <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
                        <input
                            type="text"
                            name="search"
                            value="{{ request('search') }}"
                            placeholder="Search by name or email..."
                            class="pl-9 pr-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 w-72"
                        >
                    </div>
                    <button type="submit"
                        class="px-4 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg text-sm font-medium transition">
                        Search
                    </button>
                    @if(request('search'))
                        <a href="{{ route('admin.users.index') }}"
                           class="px-4 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-500 rounded-lg text-sm transition">
                            Clear
                        </a>
                    @endif
                </form>

                {{-- Add Button --}}
                @can('create users')
                <a href="{{ route('admin.users.create') }}"
                   class="inline-flex items-center gap-2 px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg text-sm font-semibold shadow transition">
                    <i class="fas fa-plus"></i> Add User
                </a>
                @endcan
            </div>

            {{-- Table Card --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead class="bg-gray-50 border-b border-gray-200">
                            <tr>
                                <th class="px-6 py-4 font-semibold text-gray-600">ID</th>
                                <th class="px-6 py-4 font-semibold text-gray-600">User</th>
                                <th class="px-6 py-4 font-semibold text-gray-600">Roles</th>
                                <th class="px-6 py-4 font-semibold text-gray-600">Status</th>
                                <th class="px-6 py-4 font-semibold text-gray-600">Joined</th>
                                <th class="px-6 py-4 font-semibold text-gray-600 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse ($users as $user)
                                <tr class="hover:bg-gray-50 transition">
                                    <td class="px-6 py-4 text-gray-400 text-xs">{{ $user->id }}</td>
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-3">
                                            <div class="w-9 h-9 rounded-lg bg-indigo-100 text-indigo-600 flex items-center justify-center font-bold text-sm">
                                                {{ strtoupper(substr($user->name, 0, 1)) }}
                                            </div>
                                            <div>
                                                <div class="font-semibold text-gray-800">{{ $user->name }}</div>
                                                <div class="text-xs text-gray-400 mt-0.5">{{ $user->email }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="flex gap-1.5 flex-wrap">
                                            @forelse ($user->roles as $role)
                                                <span class="px-2 py-0.5 rounded-full text-[10px] bg-blue-50 text-blue-700 font-bold uppercase tracking-wider border border-blue-100">
                                                    {{ $role->name }}
                                                </span>
                                            @empty
                                                <span class="text-gray-400 text-xs italic">No roles</span>
                                            @endforelse
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 space-y-1">
                                        <div class="flex flex-col gap-1.5 items-start">
                                            {!! $user->status_badge !!}
                                            <!-- {!! $user->otp_status_badge !!} -->
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-gray-500">
                                        {{ $user->created_at->format('M d, Y') }}
                                    </td>
                                    <td class="px-6 py-4 text-right">
                                        <div class="flex items-center justify-end gap-1">
                                            @can('edit users')
                                            <a href="{{ route('admin.users.edit', $user) }}"
                                               class="w-8 h-8 flex items-center justify-center text-amber-500 hover:bg-amber-50 rounded-lg transition-all" title="Edit Profile">
                                                <i class="fas fa-edit text-xs"></i>
                                            </a>
                                            @endcan

                                            @can('delete users')
                                            @if ($user->id !== auth()->id() && !$user->hasRole('super-admin'))
                                            <form method="POST" action="{{ route('admin.users.destroy', $user) }}"
                                                  onsubmit="return confirm('Delete user \'{{ $user->name }}\'? This action cannot be undone.')">
                                                @csrf @method('DELETE')
                                                <button type="submit"
                                                    class="w-8 h-8 flex items-center justify-center text-rose-500 hover:bg-rose-50 rounded-lg transition-all" title="Remove Account">
                                                    <i class="fas fa-trash text-xs"></i>
                                                </button>
                                            </form>
                                            @else
                                            <div class="w-8 h-8 flex items-center justify-center text-gray-300 cursor-not-allowed" title="System Locked">
                                                <i class="fas fa-lock text-[10px]"></i>
                                            </div>
                                            @endif
                                            @endcan
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-16 text-center">
                                        <div class="flex flex-col items-center gap-3 text-gray-400">
                                            <i class="fas fa-users-slash text-5xl"></i>
                                            <p class="text-lg font-medium">No users found</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Pagination --}}
                @if ($users->hasPages())
                    <div class="px-6 py-5 border-t border-gray-100 bg-gray-50/50">
                        {{ $users->links() }}
                    </div>
                @endif
            </div>

        </main>
    </div>
</div>

</body>
</html>
