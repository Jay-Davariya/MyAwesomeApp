<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>2FA Setup — {{ config('app.name') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body class="bg-gray-50 font-sans antialiased">
<div class="min-h-screen flex">

    @include('admin.partials.sidebar')

    <div class="flex-1 flex flex-col min-w-0">
        <header class="bg-white border-b border-gray-200 px-8 py-4 shadow-sm">
            <h1 class="text-2xl font-bold text-gray-800">Two-Factor Authentication</h1>
            <p class="text-sm text-gray-500 mt-0.5">Add an extra layer of security to your account</p>
        </header>

@include('admin.partials.branding')
        <main class="flex-1 p-8 w-full flex flex-col items-center">
            <div class="w-full max-w-2xl">

            {{-- Flash --}}
            @include('admin.partials.flash')

            @if ($user->hasTwoFactorEnabled())
                {{-- ============================================================ --}}
                {{-- 2FA IS ENABLED --}}
                {{-- ============================================================ --}}
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="p-6 bg-green-50 border-b border-green-100 flex items-center gap-4">
                        <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center">
                            <i class="fas fa-shield-alt text-green-600 text-xl"></i>
                        </div>
                        <div>
                            <h2 class="font-bold text-green-800">2FA is Active</h2>
                            <p class="text-sm text-green-600">Your account is protected with two-factor authentication.</p>
                        </div>
                        <span class="ml-auto px-3 py-1 bg-green-100 text-green-700 rounded-full text-xs font-bold">ENABLED</span>
                    </div>
                    <div class="p-6 space-y-4">
                        <a href="{{ route('two-factor.recovery-codes') }}"
                           class="flex items-center justify-between p-4 border border-gray-200 rounded-xl hover:bg-gray-50 transition group">
                            <div class="flex items-center gap-3">
                                <i class="fas fa-life-ring text-indigo-500"></i>
                                <div>
                                    <div class="font-medium text-gray-800 text-sm">Recovery Codes</div>
                                    <div class="text-xs text-gray-500">View or regenerate your backup codes</div>
                                </div>
                            </div>
                            <i class="fas fa-chevron-right text-gray-400 group-hover:text-gray-600 transition"></i>
                        </a>

                        {{-- Disable 2FA --}}
                        <div class="p-4 border border-red-100 rounded-xl bg-red-50">
                            <h3 class="font-semibold text-red-800 text-sm mb-1">Disable Two-Factor Authentication</h3>
                            <p class="text-xs text-red-600 mb-4">This will remove 2FA protection from your account. You'll need to confirm your password.</p>
                            <form method="POST" action="{{ route('two-factor.disable') }}"
                                  onsubmit="return confirm('Are you sure you want to disable 2FA?')">
                                @csrf
                                <div class="flex gap-3">
                                    <input type="password" name="password"
                                        class="flex-1 px-3 py-2 border border-red-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-red-400 bg-white"
                                        placeholder="Confirm your password">
                                    @error('password') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                                    <button type="submit"
                                        class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg text-sm font-semibold transition">
                                        Disable
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

            @elseif ($secret)
                {{-- ============================================================ --}}
                {{-- SETUP IN PROGRESS — Show QR Code --}}
                {{-- ============================================================ --}}
                <div class="space-y-6">
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                        <h2 class="font-bold text-gray-800 mb-1 flex items-center gap-2">
                            <span class="w-6 h-6 bg-indigo-600 text-white rounded-full text-xs flex items-center justify-center font-bold">1</span>
                            Scan QR Code
                        </h2>
                        <p class="text-sm text-gray-500 mb-5 ml-8">
                            Open Google Authenticator (or any TOTP app) and scan this QR code.
                        </p>
                        <div class="flex flex-col items-center gap-4">
                            <div class="p-4 bg-white border-2 border-gray-200 rounded-2xl shadow-sm inline-block">
                                {!! $qrCode !!}
                            </div>
                            <details class="text-center">
                                <summary class="text-xs text-indigo-600 cursor-pointer hover:underline">
                                    Can't scan? Enter manually
                                </summary>
                                <div class="mt-2 px-4 py-2 bg-gray-100 rounded-lg font-mono text-sm text-gray-700 tracking-widest select-all">
                                    {{ $secret }}
                                </div>
                            </details>
                        </div>
                    </div>

                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                        <h2 class="font-bold text-gray-800 mb-1 flex items-center gap-2">
                            <span class="w-6 h-6 bg-indigo-600 text-white rounded-full text-xs flex items-center justify-center font-bold">2</span>
                            Confirm Setup
                        </h2>
                        <p class="text-sm text-gray-500 mb-5 ml-8">
                            Enter the 6-digit code from your authenticator app to confirm.
                        </p>
                        <form method="POST" action="{{ route('two-factor.confirm') }}">
                            @csrf
                            <div class="flex gap-3">
                                <input type="text" name="code" maxlength="6" inputmode="numeric"
                                    class="flex-1 text-center text-2xl font-bold tracking-[0.4em] px-4 py-3 border-2 border-gray-200 rounded-xl focus:outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 transition"
                                    placeholder="000000" autofocus>
                                <button type="submit"
                                    class="px-6 py-3 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl font-semibold text-sm shadow transition">
                                    Activate
                                </button>
                            </div>
                            @error('code') <p class="mt-2 text-xs text-red-500">{{ $message }}</p> @enderror
                        </form>
                    </div>
                </div>

            @else
                {{-- ============================================================ --}}
                {{-- 2FA NOT ENABLED — Prompt to enable --}}
                {{-- ============================================================ --}}
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="p-6 bg-amber-50 border-b border-amber-100 flex items-center gap-4">
                        <div class="w-12 h-12 bg-amber-100 rounded-xl flex items-center justify-center">
                            <i class="fas fa-exclamation-triangle text-amber-600 text-xl"></i>
                        </div>
                        <div>
                            <h2 class="font-bold text-amber-800">2FA is Not Enabled</h2>
                            <p class="text-sm text-amber-600">Your account is not protected with two-factor authentication.</p>
                        </div>
                        <span class="ml-auto px-3 py-1 bg-amber-100 text-amber-700 rounded-full text-xs font-bold">DISABLED</span>
                    </div>
                    <div class="p-6">
                        <p class="text-sm text-gray-600 mb-6">
                            Two-factor authentication adds an extra layer of security. After enabling it, you'll need to enter a code from your phone each time you log in.
                        </p>
                        <form method="POST" action="{{ route('two-factor.enable') }}">
                            @csrf
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 mb-1.5">
                                    Confirm your password to continue
                                </label>
                                <input type="password" name="password"
                                    class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 {{ $errors->has('password') ? 'border-red-400' : '' }}"
                                    placeholder="Your current password">
                                @error('password') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                            </div>
                            <button type="submit"
                                class="px-6 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg text-sm font-semibold shadow transition flex items-center gap-2">
                                <i class="fas fa-shield-alt"></i> Enable Two-Factor Authentication
                            </button>
                        </form>
                    </div>
                </div>
            @endif

            </div>
        </main>
    </div>
</div>
</body>
</html>
