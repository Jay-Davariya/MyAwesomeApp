<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Details — Admin</title>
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
                    <h1 class="text-2xl font-bold text-gray-800">User Details</h1>
                    <p class="text-sm text-gray-500 mt-0.5">Viewing profile information for {{ $user->name }}</p>
                </div>
            </div>
            <div class="flex items-center gap-4">
                @can('edit users')
                <a href="{{ route('admin.users.edit', $user) }}"
                   class="inline-flex items-center gap-2 px-6 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-sm font-bold shadow-lg shadow-indigo-200 transition">
                    <i class="fas fa-edit"></i> Edit User
                </a>
                @endcan
            </div>
        </header>

        <main class="flex-1 p-8 w-full">
            <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="h-32 bg-indigo-600 relative">
                    <div class="absolute -bottom-12 left-8 p-1 bg-white rounded-3xl">
                        <div class="w-24 h-24 bg-indigo-100 text-indigo-600 rounded-2xl flex items-center justify-center text-4xl font-bold border-4 border-white shadow-sm">
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        </div>
                    </div>
                </div>
                <div class="pt-16 pb-8 px-8">
                    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                        <div>
                            <h2 class="text-3xl font-bold text-gray-900">{{ $user->name }}</h2>
                            <p class="text-gray-500 flex items-center gap-2 mt-1">
                                <i class="fas fa-envelope text-xs"></i> {{ $user->email }}
                            </p>
                        </div>
                        <div class="flex gap-2">
                             @forelse ($user->roles as $role)
                                <span class="px-3 py-1 rounded-full text-xs bg-indigo-50 text-indigo-700 font-bold uppercase tracking-wider border border-indigo-100 shadow-sm">
                                    {{ $role->name }}
                                </span>
                            @empty
                                <span class="text-gray-400 text-xs italic">No roles assigned</span>
                            @endforelse
                        </div>
                    </div>

                    <div class="mt-12 grid grid-cols-1 md:grid-cols-2 gap-8">
                        <div>
                            <h3 class="text-sm font-bold text-gray-900 uppercase tracking-widest mb-4">Account Integrity</h3>
                            <div class="space-y-4">
                                <div class="flex items-center justify-between p-4 bg-gray-50 rounded-2xl">
                                    <span class="text-sm text-gray-500">Email Verification</span>
                                    @if ($user->email_verified_at)
                                        <span class="text-xs font-bold text-green-600 bg-green-50 px-3 py-1 rounded-full border border-green-200">
                                            <i class="fas fa-check-circle mr-1"></i> Verified
                                        </span>
                                    @else
                                        <span class="text-xs font-bold text-amber-600 bg-amber-50 px-3 py-1 rounded-full border border-amber-200">
                                            <i class="fas fa-clock mr-1"></i> Unverified
                                        </span>
                                    @endif
                                </div>
                                <div class="flex items-center justify-between p-4 bg-gray-50 rounded-2xl">
                                    <span class="text-sm text-gray-500">Two-Factor Auth</span>
                                    @if ($user->hasTwoFactorEnabled())
                                        <span class="text-xs font-bold text-green-600 bg-green-50 px-3 py-1 rounded-full border border-green-200">
                                            <i class="fas fa-shield-alt mr-1"></i> Active
                                        </span>
                                    @else
                                        <span class="text-xs font-bold text-gray-400 bg-gray-100 px-3 py-1 rounded-full border border-gray-200">
                                            <i class="fas fa-shield mr-1"></i> Disabled
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div>
                            <h3 class="text-sm font-bold text-gray-900 uppercase tracking-widest mb-4">Registration Details</h3>
                            <div class="space-y-4">
                                <div class="flex items-center justify-between p-4 bg-gray-50 rounded-2xl">
                                    <span class="text-sm text-gray-500">Joined Date</span>
                                    <span class="text-sm font-bold text-gray-800">{{ $user->created_at->format('M d, Y') }}</span>
                                </div>
                                <div class="flex items-center justify-between p-4 bg-gray-50 rounded-2xl">
                                    <span class="text-sm text-gray-500">Account ID</span>
                                    <span class="text-sm font-bold text-gray-800">#{{ $user->id }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>

</body>
</html>
