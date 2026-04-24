<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ isset($user->id) ? 'Edit' : 'Create' }} User — Admin</title>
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
            <div class="flex items-center gap-3">
                <a href="{{ route('admin.users.index') }}"
                   class="w-10 h-10 flex items-center justify-center bg-gray-50 hover:bg-indigo-50 text-gray-400 hover:text-indigo-600 rounded-xl transition border border-gray-100">
                    <i class="fas fa-arrow-left text-sm"></i>
                </a>
                <div>
                    <h1 class="text-2xl font-bold text-gray-800">
                        {{ isset($user->id) ? 'Edit User' : 'Create User' }}
                    </h1>
                    <p class="text-sm text-gray-500 mt-0.5">
                        {{ isset($user->id) ? 'Update profile and roles for ' . $user->name : 'Onboard a new administrator or manager' }}
                    </p>
                </div>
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

                {{-- Logout --}}
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit"
                        class="inline-flex items-center gap-1.5 px-4 py-2 bg-gray-100 hover:bg-red-50 hover:text-red-600 text-gray-600 rounded-lg text-sm font-medium transition">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </button>
                </form>
            </div>
        </header>

        <main class="flex-1 flex flex-col px-8 pt-8 w-full">

            {{-- Flash Messages --}}
            @include('admin.partials.flash')

            {{-- Validation Errors --}}
            @if ($errors->any())
                <div class="mb-6 bg-red-50 border border-red-200 rounded-2xl p-5 shadow-sm">
                    <div class="flex items-center gap-2 text-red-700 font-bold mb-2">
                        <i class="fas fa-exclamation-triangle"></i>
                        Attention required
                    </div>
                    <ul class="list-disc list-inside text-sm text-red-600 space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form
                method="POST"
                action="{{ isset($user->id) ? route('admin.users.update', $user) : route('admin.users.store') }}"
                enctype="multipart/form-data"
                class="flex-1 flex flex-col space-y-6"
            >
                <div class="flex-1 space-y-6">
                @csrf
                @if (isset($user->id))
                    @method('PUT')
                @endif

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                    {{-- Left Column: Basic Info --}}
                    <div class="lg:col-span-2 space-y-6">
                        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                            <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/50">
                                <h2 class="font-bold text-gray-800 flex items-center gap-2">
                                    <i class="fas fa-user-circle text-indigo-500"></i> Account Information
                                </h2>
                            </div>
                            <div class="p-6 space-y-5">
                                {{-- Avatar & Basic Toggle --}}
                                <div class="flex flex-col md:flex-row items-center gap-6 pb-6 border-b border-gray-100">
                                    <div class="relative group">
                                        <div class="w-24 h-24 rounded-2xl overflow-hidden border-4 border-white shadow-lg bg-gray-100">
                                            @if(isset($user) && $user->avatar)
                                                <img src="{{ $user->avatar_url }}" class="w-full h-full object-cover" id="avatar-preview">
                                            @else
                                                <img src="{{ isset($user) ? $user->avatar_url : 'https://ui-avatars.com/api/?name=New+User&background=EBF4FF&color=7F9CF5' }}" class="w-full h-full object-cover" id="avatar-preview">
                                            @endif
                                        </div>
                                        <label class="absolute -bottom-2 -right-2 w-8 h-8 bg-indigo-600 text-white rounded-lg flex items-center justify-center cursor-pointer hover:bg-indigo-700 shadow-md transition-all">
                                            <i class="fas fa-camera text-xs"></i>
                                            <input type="file" name="avatar" class="hidden" onchange="document.getElementById('avatar-preview').src = window.URL.createObjectURL(this.files[0])">
                                        </label>
                                    </div>
                                    <div class="flex-1 space-y-1 text-center md:text-left">
                                        <h3 class="text-sm font-bold text-gray-800">Profile Picture</h3>
                                        <p class="text-xs text-gray-500">JPG, GIF or PNG. Max size of 2MB.</p>
                                    </div>
                                    <div class="flex-shrink-0">
                                        <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-2 text-center md:text-left">Account Status</label>
                                        <div class="flex items-center p-1 bg-gray-100 rounded-xl">
                                            @foreach(['active' => 'text-green-600', 'inactive' => 'text-gray-500', 'suspended' => 'text-red-500'] as $status => $color)
                                                <label class="cursor-pointer">
                                                    <input type="radio" name="status" value="{{ $status }}" class="peer hidden" {{ (old('status', $user->status ?? 'active') == $status) ? 'checked' : '' }}>
                                                    <div class="px-4 py-1.5 rounded-lg text-xs font-bold transition-all peer-checked:bg-white peer-checked:shadow-sm {{ $color }} peer-checked:opacity-100 opacity-60 hover:opacity-100">
                                                        {{ ucfirst($status) }}
                                                    </div>
                                                </label>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                                {{-- Name --}}
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Full Name</label>
                                    <div class="relative">
                                        <i class="fas fa-id-card absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-xs"></i>
                                        <input type="text" name="name" value="{{ old('name', $user->name ?? '') }}"
                                            class="w-full pl-9 pr-4 py-2.5 border rounded-xl text-sm focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 outline-none transition {{ $errors->has('name') ? 'border-red-300 bg-red-50' : 'border-gray-200' }}"
                                            placeholder="e.g. John Doe">
                                    </div>
                                </div>

                                {{-- Email --}}
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Email Address</label>
                                    <div class="relative">
                                        <i class="fas fa-envelope absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-xs"></i>
                                        <input type="email" name="email" value="{{ old('email', $user->email ?? '') }}"
                                            class="w-full pl-9 pr-4 py-2.5 border rounded-xl text-sm focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 outline-none transition {{ $errors->has('email') ? 'border-red-300 bg-red-50' : 'border-gray-200' }}"
                                            placeholder="john@example.com">
                                    </div>
                                </div>

                                {{-- Password Section --}}
                                <div class="pt-4 border-t border-gray-100">
                                    <div class="flex items-center justify-between mb-4">
                                        <div>
                                            <label class="block text-sm font-semibold text-gray-700">Password</label>
                                            <p class="text-xs text-gray-500 mt-0.5">
                                                {{ isset($user->id) ? 'Leave blank to keep current password' : 'Set a strong password for security' }}
                                            </p>
                                        </div>
                                    </div>
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                        <div class="relative">
                                            <i class="fas fa-lock absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-xs"></i>
                                            <input type="password" name="password"
                                                class="w-full pl-9 pr-4 py-2.5 border rounded-xl text-sm focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 outline-none transition {{ $errors->has('password') ? 'border-red-300 bg-red-50' : 'border-gray-200' }}"
                                                placeholder="••••••••">
                                        </div>
                                        <div class="relative">
                                            <i class="fas fa-shield-check absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-xs"></i>
                                            <input type="password" name="password_confirmation"
                                                class="w-full pl-9 pr-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 outline-none transition"
                                                placeholder="Confirm Password">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Member Profile Section (Linked Data) --}}
                    @if(isset($user) && $user->member)
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden mt-6">
                        <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/50 flex items-center justify-between">
                            <h2 class="font-bold text-gray-800 flex items-center gap-2">
                                <i class="fas fa-address-card text-indigo-500"></i> Personal Profile
                            </h2>
                            <span class="px-2 py-0.5 bg-indigo-50 text-indigo-600 text-[10px] font-bold rounded uppercase tracking-wider">Linked Member Record</span>
                        </div>
                        <div class="p-6 space-y-5">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                {{-- Phone --}}
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Phone Number</label>
                                    <div class="relative">
                                        <i class="fas fa-phone absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-xs"></i>
                                        <input type="text" name="phone" value="{{ old('phone', $user->member->phone ?? '') }}"
                                            class="w-full pl-9 pr-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 outline-none transition"
                                            placeholder="+1 (555) 000-0000">
                                    </div>
                                </div>

                                {{-- Emergency Contact --}}
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Emergency Contact</label>
                                    <div class="relative">
                                        <i class="fas fa-ambulance absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-xs"></i>
                                        <input type="text" name="emergency_contact" value="{{ old('emergency_contact', $user->member->emergency_contact ?? '') }}"
                                            class="w-full pl-9 pr-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 outline-none transition"
                                            placeholder="Name / Relationship / Phone">
                                    </div>
                                </div>
                            </div>

                            {{-- Address --}}
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Residential Address</label>
                                <div class="relative">
                                    <i class="fas fa-map-marker-alt absolute left-3 top-3 text-gray-400 text-xs"></i>
                                    <textarea name="address" rows="3"
                                        class="w-full pl-9 pr-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 outline-none transition"
                                        placeholder="Full residential address...">{{ old('address', $user->member->address ?? '') }}</textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif

                    {{-- Right Column: Roles & Meta --}}
                    <div class="space-y-6">
                        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                            <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/50">
                                <h2 class="font-bold text-gray-800 flex items-center gap-2">
                                    <i class="fas fa-user-shield text-indigo-500"></i> Roles & Access
                                </h2>
                            </div>
                            <div class="p-6 space-y-4">
                                @forelse ($roles as $role)
                                    <label class="flex items-start gap-3 p-3 border border-gray-100 rounded-xl cursor-pointer hover:bg-gray-50 transition group">
                                        <div class="pt-0.5">
                                            <input
                                                type="checkbox"
                                                name="roles[]"
                                                value="{{ $role->name }}"
                                                {{ (isset($user) && $user->hasRole($role->name)) || (is_array(old('roles')) && in_array($role->name, old('roles'))) ? 'checked' : '' }}
                                                class="w-4 h-4 text-indigo-600 rounded border-gray-300 focus:ring-indigo-500"
                                            >
                                        </div>
                                        <div>
                                            <div class="text-sm font-bold text-gray-700 group-hover:text-indigo-600 transition tracking-tight uppercase">
                                                {{ $role->name }}
                                            </div>
                                            <div class="text-[10px] text-gray-400 mt-0.5">
                                                {{ $role->permissions_count ?? $role->permissions->count() }} permissions granted
                                            </div>
                                        </div>
                                    </label>
                                @empty
                                    <p class="text-xs text-center text-gray-400 py-4 italic">No roles available</p>
                                @endforelse
                                @error('roles') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        {{-- Metadata --}}
                        @if (isset($user->id))
                        <div class="bg-gray-100/50 rounded-2xl p-5 space-y-3">
                            <div class="flex items-center justify-between text-xs">
                                <span class="text-gray-500">Account Created</span>
                                <span class="font-bold text-gray-700">{{ $user->created_at->format('M d, Y') }}</span>
                            </div>
                            <div class="flex items-center justify-between text-xs">
                                <span class="text-gray-500">Last Updated</span>
                                <span class="font-bold text-gray-700">{{ $user->updated_at->diffForHumans() }}</span>
                            </div>
                            <div class="flex items-center justify-between text-xs">
                                <span class="text-gray-500">2FA Status</span>
                                @if ($user->hasTwoFactorEnabled())
                                    <span class="text-green-600 font-bold flex items-center gap-1">
                                        <i class="fas fa-check-circle"></i> Enabled
                                    </span>
                                @else
                                    <span class="text-gray-400 font-bold">Disabled</span>
                                @endif
                            </div>
                        </div>
                        @endif
                    </div>

                </div>

                {{-- Action Bar --}}
                </div>
 
                {{-- Action Bar --}}
                <div class="sticky bottom-0 bg-gray-50/90 backdrop-blur-md border-t border-gray-200 -mx-8 px-8 py-6 mt-auto flex items-center justify-end gap-3 z-30">
                    <a href="{{ route('admin.users.index') }}"
                       class="px-6 py-2.5 border border-gray-200 text-gray-600 rounded-xl text-sm font-bold hover:bg-gray-50 transition">
                        Cancel
                    </a>
                    <button type="submit"
                        class="px-8 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-sm font-bold shadow-lg shadow-indigo-200 transition flex items-center gap-2">
                        <i class="fas fa-save"></i>
                        {{ isset($user->id) ? 'Update Account' : 'Create Account' }}
                    </button>
                </div>

            </form>
        </main>
    </div>
</div>

</body>
</html>
