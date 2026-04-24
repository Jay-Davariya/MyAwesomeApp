<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Role Access — Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<body class="bg-gray-50 font-sans antialiased text-gray-900">

<div class="min-h-screen flex">
    @include('admin.partials.sidebar')

    <div class="flex-1 flex flex-col min-w-0">
        <header class="bg-white border-b border-gray-200 px-8 py-5 flex items-center justify-between shadow-sm">
            <div class="flex items-center gap-4">
                <a href="{{ route('admin.roles.index') }}" 
                   class="w-10 h-10 flex items-center justify-center bg-gray-50 hover:bg-indigo-50 text-gray-400 hover:text-indigo-600 rounded-xl transition border border-gray-100">
                    <i class="fas fa-arrow-left text-sm"></i>
                </a>
                <div>
                    <h1 class="text-2xl font-bold text-gray-800">Modify Role Access</h1>
                    <p class="text-sm text-gray-500 mt-0.5 tracking-tight font-medium">Update permissions for <span class="text-indigo-600 font-bold">{{ $role->name }}</span></p>
                </div>
            </div>
            <div class="flex items-center gap-3">
                <span class="text-xs font-bold text-gray-400 bg-gray-50 px-4 py-2 rounded-2xl border border-gray-100 italic">
                    SYSTEM ID: #{{ $role->id }}
                </span>
            </div>
        </header>

        <main class="flex-1 p-6">
            @include('admin.partials.flash')

            <form method="POST" action="{{ route('admin.roles.update', $role) }}" class="space-y-6 max-w-6xl mx-auto pb-24">
                @csrf
                @method('PUT')

                {{-- Section 1: Role Naming --}}
                {{-- Section 1: Role Naming --}}
                <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-8">
                    <div class="flex items-start gap-6">
                        <div class="w-16 h-16 rounded-2xl {{ $role->name === 'super-admin' ? 'bg-amber-500' : 'bg-indigo-600' }} flex items-center justify-center text-white text-2xl font-black shadow-lg shadow-indigo-100">
                            <i class="fas fa-shield-alt"></i>
                        </div>
                        <div class="flex-1">
                            <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-2">Role Identity Name</label>
                            <input type="text" name="name" value="{{ old('name', $role->name) }}"
                                {{ $role->name === 'super-admin' ? 'readonly' : '' }}
                                class="w-full text-xl font-bold bg-gray-50 border border-gray-200 p-4 rounded-2xl focus:outline-none focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition-all placeholder:text-gray-300 {{ $role->name === 'super-admin' ? 'text-gray-400 cursor-not-allowed' : 'text-gray-900' }}"
                                placeholder="Enter role name...">
                            @error('name') <p class="mt-2 text-xs text-red-500 font-bold ml-1 italic">{{ $message }}</p> @enderror
                            
                            @if ($role->name === 'super-admin')
                                <div class="mt-3 inline-flex items-center gap-2 text-[10px] font-bold text-amber-600 bg-amber-50 px-3 py-1.5 rounded-full border border-amber-100 uppercase tracking-tight">
                                    <i class="fas fa-lock"></i> Protected System Core Role
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- Section 2: Permissions Orchestrator --}}
                {{-- Section 2: Permissions Orchestrator --}}
                <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-8">
                    <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 mb-10 pb-8 border-b border-gray-50">
                        <div>
                            <h2 class="text-xl font-bold text-gray-800 tracking-tight">Access Registry</h2>
                            <p class="text-sm text-gray-400 font-medium">Update capabilities for this identity group</p>
                        </div>

                        <div class="flex items-center gap-3">
                            <div class="relative group mr-2">
                                <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 transition-colors group-focus-within:text-indigo-500"></i>
                                <input type="text" id="permission-search" 
                                    placeholder="Filter by name..."
                                    class="pl-12 pr-4 py-3 bg-gray-50 border border-gray-100 rounded-xl text-sm font-bold focus:outline-none focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition-all w-72">
                            </div>

                            <button type="button" onclick="selectAll(true)" class="px-5 py-2.5 rounded-xl text-xs font-bold text-indigo-600 bg-indigo-50 hover:bg-indigo-100 transition shadow-sm">All</button>
                            <button type="button" onclick="selectAll(false)" class="px-5 py-3 rounded-xl text-xs font-bold text-gray-400 bg-gray-50 hover:bg-gray-100 transition">Clear</button>
                        </div>
                    </div>

                    <div class="space-y-8">
                        @foreach ($permissions as $group => $groupPermissions)
                            <div class="permission-group-section">
                                <div class="flex items-center gap-4 mb-4">
                                    <h3 class="text-[9px] font-black text-gray-900 bg-gray-50 px-3 py-1 rounded-lg border border-gray-100 uppercase tracking-[0.15em]">{{ $group }}</h3>
                                    <div class="flex-1 h-px bg-gray-50"></div>
                                    <button type="button" 
                                        onclick="selectGroup(this, true)"
                                        class="text-[9px] font-black text-indigo-400 hover:text-indigo-600 uppercase tracking-widest transition-colors">Select Group</button>
                                </div>
                                
                                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3">
                                    @foreach ($groupPermissions as $permission)
                                        <label class="permission-card relative flex items-center gap-3 p-3 border border-gray-100 rounded-xl cursor-pointer hover:bg-gray-50 group">
                                            <input type="checkbox" name="permissions[]" value="{{ $permission->id }}"
                                                {{ in_array($permission->id, old('permissions', $rolePermissions)) ? 'checked' : '' }}
                                                class="permission-checkbox hidden">
                                            
                                            <div class="checkbox-visual w-5 h-5 rounded-lg border-2 border-gray-100 flex items-center justify-center transition-all bg-white shadow-inner group-hover:border-indigo-200">
                                                <i class="fas fa-check text-[8px] text-indigo-600 opacity-0 scale-50 transition-all"></i>
                                            </div>

                                            <div class="flex-1">
                                                <p class="text-xs font-bold text-gray-700 group-hover:text-indigo-700 transition-colors uppercase tracking-tight permission-name">
                                                    {{ str_replace(' ' . $group, '', $permission->name) }}
                                                </p>
                                                <p class="text-[8px] text-gray-400 font-medium uppercase tracking-tighter opacity-60">Action: {{ explode(' ', $permission->name)[0] }}</p>
                                            </div>

                                            @if(in_array($permission->id, $rolePermissions))
                                                 <i class="fas fa-lock text-[10px] text-indigo-300 absolute top-2 right-2 opacity-20"></i>
                                            @endif
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- Persistent Action Bar --}}
                {{-- Action Bar --}}
                <div class="fixed bottom-8 left-1/2 -translate-x-1/2 w-[calc(100%-4rem)] max-w-6xl z-50">
                    <div class="bg-white/90 backdrop-blur-md p-4 rounded-3xl shadow-2xl flex items-center justify-between border border-white/40 ring-1 ring-black/5">
                        <div class="flex items-center gap-4 ml-6">
                            <span class="w-2 h-2 bg-indigo-500 rounded-full animate-pulse"></span>
                            <span class="text-xs font-bold text-gray-400 uppercase tracking-widest">Live Sync Ready</span>
                        </div>
                        <div class="flex items-center gap-3 pr-2">
                            <a href="{{ route('admin.roles.index') }}" class="px-8 py-3 text-sm font-bold text-gray-500 hover:text-gray-900 transition font-sans">Discard</a>
                            <button type="submit" 
                                class="px-12 py-3.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-2xl text-sm font-bold shadow-xl shadow-indigo-100 transition-all flex items-center gap-3">
                                <i class="fas fa-save"></i> Commit Changes
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </main>
    </div>
</div>

<script>
    // Initialize Visual State
    document.querySelectorAll('.permission-checkbox').forEach(cb => {
        if (cb.checked) {
            updateVisual(cb, true);
        }
    });

    document.querySelectorAll('.permission-checkbox').forEach(cb => {
        cb.addEventListener('change', function() {
            updateVisual(this, this.checked);
        });
    });

    function updateVisual(cb, state) {
        const visual = cb.nextElementSibling;
        const icon = visual.querySelector('i');
        if (state) {
            visual.classList.add('border-indigo-600', 'bg-indigo-50/50');
            icon.classList.remove('opacity-0', 'scale-50');
        } else {
            visual.classList.remove('border-indigo-600', 'bg-indigo-50/50');
            icon.classList.add('opacity-0', 'scale-50');
        }
    }

    function selectAll(state) {
        document.querySelectorAll('.permission-checkbox').forEach(cb => {
            cb.checked = state;
            updateVisual(cb, state);
        });
    }

    function selectGroup(btn, state) {
        const section = btn.closest('.permission-group-section');
        section.querySelectorAll('.permission-checkbox').forEach(cb => {
            cb.checked = state;
            updateVisual(cb, state);
        });
    }

    // Live Substring Search
    document.getElementById('permission-search').addEventListener('input', function(e) {
        const query = e.target.value.toLowerCase();
        document.querySelectorAll('.permission-group-section').forEach(section => {
            let visibleCount = 0;
            section.querySelectorAll('.permission-card').forEach(card => {
                const text = card.querySelector('.permission-name').textContent.toLowerCase();
                if (text.includes(query)) {
                    card.style.display = 'flex';
                    visibleCount++;
                } else {
                    card.style.display = 'none';
                }
            });
            // Hide section entirely if no match
            section.style.display = visibleCount > 0 ? 'block' : 'none';
        });
    });
</script>

</body>
</html>
