<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Roles & Access — Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<body class="bg-gray-50 font-sans antialiased text-gray-900">

<div class="min-h-screen flex">
    @include('admin.partials.sidebar')

    <div class="flex-1 flex flex-col min-w-0">
        <header class="bg-white border-b border-gray-200 px-8 py-5 flex items-center justify-between shadow-sm">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Access Control</h1>
                <p class="text-sm text-gray-500 mt-0.5 tracking-tight font-medium">Define roles and manage system-wide security permissions</p>
            </div>
            <div class="flex items-center gap-4">
                @can('create roles')
                <a href="{{ route('admin.roles.create') }}"
                   class="inline-flex items-center gap-2 px-6 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-sm font-bold shadow-lg shadow-indigo-100 transition">
                    <i class="fas fa-shield-alt"></i> Create New Role
                </a>
                @endcan
            </div>
        </header>

        <main class="flex-1 p-8">
            @include('admin.partials.flash')

            {{-- Stats Grid --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div class="bg-white p-7 rounded-3xl shadow-sm border border-gray-100 flex items-center gap-6 hover:shadow-md transition-shadow">
                    <div class="w-16 h-16 bg-gradient-to-br from-indigo-500 to-indigo-700 text-white rounded-2xl flex items-center justify-center text-2xl shadow-lg shadow-indigo-100">
                        <i class="fas fa-users-cog"></i>
                    </div>
                    <div>
                        <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Defined Roles</p>
                        <h3 class="text-3xl font-black text-gray-900 tracking-tight">{{ $roles->total() }}</h3>
                    </div>
                </div>
                
                <div class="bg-white p-7 rounded-3xl shadow-sm border border-gray-100 flex items-center gap-6">
                    <div class="w-16 h-16 bg-gradient-to-br from-amber-400 to-amber-600 text-white rounded-2xl flex items-center justify-center text-2xl shadow-lg shadow-amber-100">
                        <i class="fas fa-key"></i>
                    </div>
                    <div>
                        <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Total Permissions</p>
                        <h3 class="text-3xl font-black text-gray-900 tracking-tight">35</h3>
                    </div>
                </div>

                <div class="p-7 rounded-3xl flex items-center gap-6 bg-indigo-600 text-white shadow-xl shadow-indigo-100 ring-1 ring-indigo-500">
                    <div class="w-16 h-16 bg-white/20 rounded-2xl flex items-center justify-center text-white text-2xl backdrop-blur-md">
                        <i class="fas fa-lock text-lg"></i>
                    </div>
                    <div>
                        <p class="text-[10px] font-black text-white/50 uppercase tracking-widest mb-1">System Locked</p>
                        <h3 class="text-3xl font-black text-white tracking-tight">2</h3>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-50/50 border-b border-gray-100 uppercase tracking-widest text-[10px] font-bold text-gray-400">
                                <th class="px-8 py-4">Identity</th>
                                <th class="px-8 py-4">Permission Mapping</th>
                                <th class="px-8 py-4">User Base</th>
                                <th class="px-8 py-4 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            @forelse ($roles as $role)
                                <tr class="group hover:bg-gray-50/80 transition-colors">
                                    <td class="px-8 py-5 whitespace-nowrap">
                                        <div class="flex items-center gap-4">
                                            <div class="w-10 h-10 rounded-xl bg-gray-100 flex items-center justify-center text-gray-600 font-bold text-sm border border-gray-200">
                                                {{ strtoupper(substr($role->name, 0, 1)) }}
                                            </div>
                                            <div>
                                                <div class="flex items-center gap-2">
                                                    <span class="font-bold text-gray-800 capitalize tracking-tight text-sm">{{ $role->name }}</span>
                                                    @if(in_array($role->name, ['super-admin', 'admin']))
                                                        <span class="text-[9px] font-bold bg-amber-50 text-amber-600 px-1.5 py-0.5 rounded-full border border-amber-100 uppercase tracking-tighter">Core</span>
                                                    @endif
                                                </div>
                                                <p class="text-[10px] text-gray-400 font-medium">Record ID: #{{ $role->id }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-8 py-5">
                                        <div class="w-48">
                                            @php
                                                $totalPerms = 35;
                                                $count = $role->permissions_count ?? $role->permissions->count();
                                                $percent = min(100, round(($count / $totalPerms) * 100));
                                                $barColor = $percent > 80 ? 'rose' : ($percent > 40 ? 'indigo' : 'emerald');
                                            @endphp
                                            <div class="flex items-center justify-between mb-1.5">
                                                <span class="text-[10px] font-bold text-gray-400 uppercase">{{ $count }} Assigned</span>
                                                <span class="text-[10px] font-bold text-{{ $barColor }}-600">{{ $percent }}%</span>
                                            </div>
                                            <div class="w-full h-1.5 bg-gray-100 rounded-full overflow-hidden">
                                                <div class="h-full bg-{{ $barColor }}-500 rounded-full transition-all duration-1000 shadow-[0_0_8px_rgba(var(--tw-color-{{ $barColor }}-500),0.3)]" style="width: {{ $percent }}%"></div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-8 py-5">
                                        <div class="flex items-center gap-2">
                                            <div class="flex -space-x-2">
                                                <div class="flex items-center justify-center h-8 w-8 rounded-full border-2 border-white bg-indigo-50 text-indigo-600 text-[10px] font-bold shadow-sm">
                                                    {{ $role->users_count }}
                                                </div>
                                            </div>
                                            <span class="text-[11px] font-bold text-gray-400 uppercase tracking-tight">Active Users</span>
                                        </div>
                                    </td>
                                    <td class="px-8 py-5 text-right">
                                        <div class="flex items-center justify-end gap-1">
                                            @can('edit roles')
                                            <a href="{{ route('admin.roles.edit', $role) }}"
                                               class="p-2 text-amber-500 hover:bg-amber-50 rounded-lg transition-all" title="Edit Access">
                                                <i class="fas fa-edit text-xs"></i>
                                            </a>
                                            @endcan

                                            @can('delete roles')
                                                @if (!in_array($role->name, ['super-admin', 'admin']))
                                                <form method="POST" action="{{ route('admin.roles.destroy', $role) }}"
                                                      onsubmit="return confirm('Archive role \'{{ $role->name }}\'? This will unbind all associated users.')">
                                                    @csrf @method('DELETE')
                                                    <button type="submit"
                                                        class="p-2 text-rose-500 hover:bg-rose-50 rounded-lg transition-all" title="Archive">
                                                        <i class="fas fa-trash-alt text-xs"></i>
                                                    </button>
                                                </form>
                                                @else
                                                <div class="p-2 text-gray-300 cursor-not-allowed" title="System Locked">
                                                    <i class="fas fa-lock text-[10px]"></i>
                                                </div>
                                                @endif
                                            @endcan
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-8 py-24 text-center">
                                        <i class="fas fa-user-shield text-6xl text-gray-100 mb-6 block"></i>
                                        <p class="text-lg font-black text-gray-300 uppercase tracking-widest">No Roles Configured</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                
                @if ($roles->hasPages())
                <div class="p-8 bg-gray-50/50 border-t border-gray-100">
                    {{ $roles->links() }}
                </div>
                @endif
            </div>
        </main>
    </div>
</div>

</body>
</html>
