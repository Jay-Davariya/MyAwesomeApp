<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password — {{ config('app.name') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body class="bg-gradient-to-br from-slate-900 via-indigo-950 to-slate-900 min-h-screen flex items-center justify-center p-4">

<div class="w-full max-w-md">

    <div class="bg-white rounded-3xl shadow-2xl overflow-hidden">

        {{-- Header --}}
        <div class="bg-gradient-to-r from-amber-500 to-orange-500 px-8 py-8 text-center">
            <div class="inline-flex items-center justify-center w-16 h-16 bg-white/20 rounded-2xl mb-4">
                <i class="fas fa-key text-white text-2xl"></i>
            </div>
            <h1 class="text-2xl font-bold text-white">Forgot Password?</h1>
            <p class="text-amber-100 text-sm mt-1">We'll send you a reset link</p>
        </div>

        <div class="px-8 py-8">

            {{-- Status --}}
            @if (session('status'))
                <div class="mb-5 flex items-start gap-3 bg-green-50 border border-green-200 text-green-700 px-4 py-4 rounded-xl text-sm">
                    <i class="fas fa-check-circle flex-shrink-0 mt-0.5"></i>
                    <span>{{ session('status') }}</span>
                </div>
            @endif

            <p class="text-sm text-gray-500 mb-6">
                Enter your email address and we'll send you a link to reset your password.
            </p>

            <form method="POST" action="{{ route('admin.password.email') }}">
                @csrf

                <div class="mb-6">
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
                            class="w-full pl-10 pr-4 py-3 border rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-amber-500 transition {{ $errors->has('email') ? 'border-red-400 bg-red-50' : 'border-gray-200' }}"
                            placeholder="admin@example.com"
                            required
                            autofocus
                        >
                    </div>
                    @error('email')
                        <p class="mt-1.5 text-xs text-red-500 flex items-center gap-1">
                            <i class="fas fa-exclamation-circle"></i> {{ $message }}
                        </p>
                    @enderror
                </div>

                <button type="submit"
                    class="w-full py-3.5 bg-amber-500 hover:bg-amber-600 text-white rounded-xl font-semibold text-sm shadow-lg shadow-amber-200 transition flex items-center justify-center gap-2 mb-4">
                    <i class="fas fa-paper-plane"></i> Send Reset Link
                </button>

                <div class="text-center">
                    <a href="{{ route('admin.login') }}"
                       class="text-sm text-indigo-600 hover:text-indigo-800 font-medium transition inline-flex items-center gap-1.5">
                        <i class="fas fa-arrow-left text-xs"></i> Back to Login
                    </a>
                </div>
            </form>

        </div>
    </div>

    <p class="text-center text-slate-500 text-xs mt-4">
        &copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.
    </p>
</div>

</body>
</html>
