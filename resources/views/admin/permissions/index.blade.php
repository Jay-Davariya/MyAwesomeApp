<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Permission Registry — Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body class="bg-gray-50 font-sans antialiased text-gray-900">

<div class="min-h-screen flex">
    @include('admin.partials.sidebar')

    <div class="flex-1 flex flex-col min-w-0">
        <header class="bg-white border-b border-gray-200 px-8 py-5 flex items-center justify-between shadow-sm">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Capability Registry</h1>
                <p class="text-sm text-gray-500 mt-0.5 tracking-tight font-medium">Fine-grained access control for system features</p>
            </div>
            <div class="flex items-center gap-4">
                @can('create permissions')
                <a href="{{ route('admin.permissions.create') }}"
                   class="inline-flex items-center gap-2 px-6 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-sm font-bold shadow-lg shadow-indigo-100 transition">
                    <i class="fas fa-plus"></i> New Permission
                </a>
                @endcan
            </div>
        </header>

        <main class="flex-1 p-8">
            @include('admin.partials.flash')

            <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-50/50 border-b border-gray-100 uppercase tracking-widest text-[10px] font-bold text-gray-400">
                                <th class="px-8 py-4">Capability Name</th>
                                <th class="px-8 py-4">Context Area</th>
                                <th class="px-8 py-4">Role Distribution</th>
                                <th class="px-8 py-4 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            @forelse ($permissions as $p)
                                <tr class="group hover:bg-gray-50/50 transition-colors">
                                    <td class="px-8 py-5 whitespace-nowrap">
                                        <div class="flex items-center gap-4">
                                            <div class="w-10 h-10 rounded-xl bg-indigo-50 border border-indigo-100 flex items-center justify-center text-indigo-600 font-bold shadow-sm">
                                                <i class="fas fa-shield-alt text-sm"></i>
                                            </div>
                                            <div>
                                                <span class="font-bold text-gray-800 capitalize tracking-tight text-sm">{{ $p->name }}</span>
                                                <p class="text-[10px] text-gray-400 font-semibold tracking-tighter">GUARD: {{ strtoupper($p->guard_name) }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-8 py-5">
                                        @php
                                            $parts = explode(' ', $p->name);
                                            $category = $parts[1] ?? 'General';
                                        @endphp
                                        <span class="text-[10px] font-bold bg-indigo-50 text-indigo-600 px-3 py-1 rounded-full border border-indigo-100 uppercase tracking-tight">
                                            {{ str_replace('-', ' ', $category) }}
                                        </span>
                                    </td>
                                    <td class="px-8 py-5">
                                        <div class="flex items-center gap-3">
                                            <div class="w-32 h-1.5 bg-gray-100 rounded-full overflow-hidden">
                                                @php $usagePct = min(100, ($p->roles_count / 5) * 100); @endphp
                                                <div class="h-full bg-indigo-500 rounded-full shadow-[0_0_8px_rgba(99,102,241,0.3)]" style="width:{{ $usagePct }}%"></div>
                                            </div>
                                            <span class="text-[11px] font-bold text-gray-500 uppercase">{{ $p->roles_count }} Roles</span>
                                        </div>
                                    </td>
                                    <td class="px-8 py-5 text-right">
                                        <div class="flex items-center justify-end gap-1">
                                            @can('edit permissions')
                                            <a href="{{ route('admin.permissions.edit', $p) }}"
                                               class="p-2 text-amber-500 hover:bg-amber-50 rounded-lg transition-all" title="Edit">
                                                <i class="fas fa-edit text-xs"></i>
                                            </a>
                                            @endcan
                                            @can('delete permissions')
                                            <form method="POST" action="{{ route('admin.permissions.destroy', $p) }}"
                                                  onsubmit="return confirm('Delete this permission? Roles using it will lose this capability.')">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="p-2 text-rose-500 hover:bg-rose-50 rounded-lg transition-all" title="Delete">
                                                    <i class="fas fa-trash-alt text-xs"></i>
                                                </button>
                                            </form>
                                            @endcan
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-8 py-20 text-center text-gray-400">
                                        <i class="fas fa-key text-4xl mb-3 opacity-20"></i>
                                        <p>No permissions found in registry.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($permissions->hasPages())
                    <div class="p-8 bg-gray-50/50 border-t border-gray-100">
                        {{ $permissions->links() }}
                    </div>
                @endif
            </div>
        </main>
    </div>
</div>

</body>
</html>
