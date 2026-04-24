<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Two-Factor Authentication — {{ config('app.name') }}</title>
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
                <div class="inline-flex items-center justify-center w-20 h-20 bg-white shadow-2xl rounded-3xl mb-4 p-2">
                    <img src="{{ asset('images/branded-logo.png') }}" alt="Logo" class="w-full h-full object-contain">
                </div>
                <h1 class="text-2xl font-black text-white tracking-tight uppercase">Security Check</h1>
                <p class="text-gray-400 text-xs font-bold uppercase tracking-widest mt-2 px-3 py-1 bg-white/5 rounded-full ring-1 ring-white/10">Two-Factor Required</p>
            </div>
        </div>

        <div class="px-8 py-8">

            {{-- Errors --}}
            @if ($errors->any())
                <div class="mb-5 flex items-center gap-3 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-sm">
                    <i class="fas fa-exclamation-circle flex-shrink-0"></i>
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif

            {{-- TOTP Form --}}
            <form method="POST" action="{{ route('two-factor.challenge') }}" id="totpForm">
                @csrf

                <div class="mb-6">
                    <label class="block text-sm font-semibold text-gray-700 mb-3 text-center">
                        Authenticator Code
                    </label>
                    {{-- Large digit inputs for UX --}}
                    <input
                        type="text"
                        name="code"
                        id="codeInput"
                        maxlength="6"
                        inputmode="numeric"
                        pattern="[0-9]*"
                        autocomplete="one-time-code"
                        autofocus
                        class="w-full text-center text-3xl font-bold tracking-[0.5em] px-4 py-4 border-2 border-gray-200 rounded-2xl focus:outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 transition placeholder:text-gray-200 placeholder:tracking-normal"
                        placeholder="000000"
                    >
                    @error('code')
                        <p class="mt-2 text-xs text-red-500 text-center">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit"
                    class="w-full py-3.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl font-semibold text-sm shadow-lg shadow-indigo-200 transition flex items-center justify-center gap-2">
                    <i class="fas fa-check-circle"></i> Verify & Sign In
                </button>
            </form>

            {{-- Divider --}}
            <div class="flex items-center gap-3 my-6">
                <span class="flex-1 border-t border-gray-100"></span>
                <span class="text-xs text-gray-400">or</span>
                <span class="flex-1 border-t border-gray-100"></span>
            </div>

            {{-- Recovery Code Form --}}
            <details class="group">
                <summary class="cursor-pointer text-sm text-center text-indigo-600 hover:text-indigo-800 font-medium list-none flex items-center justify-center gap-1.5">
                    <i class="fas fa-life-ring text-xs"></i>
                    Use a recovery code instead
                    <i class="fas fa-chevron-down text-xs transition group-open:rotate-180"></i>
                </summary>
                <div class="mt-4">
                    <form method="POST" action="{{ route('two-factor.challenge') }}">
                        @csrf
                        <input
                            type="text"
                            name="code"
                            class="w-full text-center font-mono px-4 py-3 border-2 border-gray-200 rounded-xl focus:outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 transition text-sm"
                            placeholder="XXXXX-XXXXX"
                            autocomplete="off"
                        >
                        <button type="submit"
                            class="w-full mt-3 py-3 bg-gray-800 hover:bg-gray-900 text-white rounded-xl font-semibold text-sm transition">
                            Use Recovery Code
                        </button>
                    </form>
                </div>
            </details>

            <p class="text-center text-xs text-gray-400 mt-6">
                <a href="{{ route('admin.login') }}" class="text-indigo-500 hover:underline">
                    <i class="fas fa-arrow-left mr-1"></i> Back to login
                </a>
            </p>
        </div>
    </div>

    <p class="text-center text-slate-500 text-xs mt-4">
        &copy; {{ date('Y') }} {{ config('app.name') }}
    </p>
</div>

<script>
// Auto-submit when 6 digits entered
document.getElementById('codeInput').addEventListener('input', function() {
    if (this.value.replace(/\D/g, '').length === 6) {
        this.value = this.value.replace(/\D/g, '');
        document.getElementById('totpForm').submit();
    }
});
</script>

</body>
</html>
