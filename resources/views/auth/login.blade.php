<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin Login — {{ config('app.name') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
@include('admin.partials.branding')
<body class="bg-gradient-to-br from-slate-950 via-slate-900 to-indigo-900 min-h-screen flex items-center justify-center p-4">

<div class="w-full max-w-md">

    {{-- Card --}}
    <div class="bg-white rounded-3xl shadow-2xl overflow-hidden">

        {{-- Header --}}
        <div class="bg-slate-900 px-8 py-10 text-center relative overflow-hidden ring-1 ring-white/10">
            <div class="absolute inset-0 bg-gradient-to-br from-orange-600/20 to-blue-600/20 opacity-50"></div>
            <div class="relative z-10 flex flex-col items-center">
                <div class="inline-flex items-center justify-center w-24 h-24 bg-white shadow-2xl rounded-3xl mb-4 p-2">
                    <img src="{{ asset('images/branded-logo.png') }}" alt="Logo" class="w-full h-full object-contain">
                </div>
                <h1 class="text-2xl font-black text-white tracking-tight uppercase">{{ config('app.name') }}</h1>
                <!-- <p class="text-gray-400 text-xs font-bold uppercase tracking-widest mt-2 px-3 py-1 bg-white/5 rounded-full ring-1 ring-white/10">Admin Access Only</p> -->
            </div>
        </div>

        <div class="px-8 py-8">

            {{-- Session Status --}}
            @if (session('status'))
                <div class="mb-5 flex items-center gap-3 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl text-sm">
                    <i class="fas fa-check-circle flex-shrink-0"></i>
                    <span>{{ session('status') }}</span>
                </div>
            @endif

            {{-- Form --}}
            <form method="POST" action="{{ route('admin.login') }}" novalidate>
                @csrf

                {{-- Email --}}
                <div class="mb-4">
                    <label for="email" class="block text-sm font-semibold text-gray-700 mb-1.5">
                        Email Address
                    </label>
                    <div class="relative">
                        <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400">
                            <i class="fas fa-envelope text-sm"></i>
                        </span>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="{{ old('email') }}"
                            class="w-full pl-10 pr-4 py-3 border rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 transition {{ $errors->has('email') ? 'border-red-400 bg-red-50' : 'border-gray-200' }}"
                            placeholder="admin@example.com"
                            required
                            autofocus
                            autocomplete="email"
                        >
                    </div>
                    @error('email')
                        <p class="mt-1.5 text-xs text-red-500 flex items-center gap-1">
                            <i class="fas fa-exclamation-circle"></i> {{ $message }}
                        </p>
                    @enderror
                </div>

                {{-- Password --}}
                <div class="mb-5">
                    <label for="password" class="block text-sm font-semibold text-gray-700 mb-1.5">
                        Password
                    </label>
                    <div class="relative">
                        <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400">
                            <i class="fas fa-lock text-sm"></i>
                        </span>
                        <input
                            type="password"
                            id="password"
                            name="password"
                            class="w-full pl-10 pr-12 py-3 border rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 transition {{ $errors->has('password') ? 'border-red-400 bg-red-50' : 'border-gray-200' }}"
                            placeholder="••••••••"
                            required
                            autocomplete="current-password"
                        >
                        <button type="button" onclick="togglePassword()"
                            class="absolute right-3.5 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 transition">
                            <i class="fas fa-eye text-sm" id="eyeIcon"></i>
                        </button>
                    </div>
                    @error('password')
                        <p class="mt-1.5 text-xs text-red-500 flex items-center gap-1">
                            <i class="fas fa-exclamation-circle"></i> {{ $message }}
                        </p>
                    @enderror
                </div>

                {{-- Remember + Forgot --}}
                <div class="flex items-center justify-between mb-6">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="remember" id="remember"
                            class="w-4 h-4 text-indigo-600 rounded border-gray-300 focus:ring-indigo-500">
                        <span class="text-sm text-gray-600">Remember me</span>
                    </label>
                    <a href="{{ route('admin.password.request') }}"
                       class="text-sm text-indigo-600 hover:text-indigo-800 font-medium transition">
                        Forgot password?
                    </a>
                </div>

                {{-- Submit --}}
                <button type="submit"
                    class="w-full py-3.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl font-semibold text-sm shadow-lg shadow-indigo-200 transition flex items-center justify-center gap-2">
                    <i class="fas fa-sign-in-alt"></i> Sign In
                </button>
            </form>

        </div>
    </div>

    <p class="text-center text-slate-500 text-xs mt-4">
        &copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.
    </p>
</div>

<script>
function togglePassword() {
    const input = document.getElementById('password');
    const icon  = document.getElementById('eyeIcon');
    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.replace('fa-eye', 'fa-eye-slash');
    } else {
        input.type = 'password';
        icon.classList.replace('fa-eye-slash', 'fa-eye');
    }
}
</script>

</body>
</html>
