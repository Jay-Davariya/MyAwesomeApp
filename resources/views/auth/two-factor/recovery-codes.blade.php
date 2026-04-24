<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recovery Codes — {{ config('app.name') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
@include('admin.partials.branding')
<body class="bg-gray-50 font-sans antialiased">
<div class="min-h-screen flex">

    @include('admin.partials.sidebar')

    <div class="flex-1 flex flex-col min-w-0">
        <header class="bg-white border-b border-gray-200 px-8 py-4 flex items-center gap-3 shadow-sm">
            <a href="{{ route('two-factor.setup') }}" class="text-gray-400 hover:text-gray-600 transition">
                <i class="fas fa-arrow-left"></i>
            </a>
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Recovery Codes</h1>
                <p class="text-sm text-gray-500 mt-0.5">Store these codes somewhere safe</p>
            </div>
        </header>

        <main class="flex-1 p-8 w-full flex flex-col items-center">
            <div class="w-full max-w-2xl flex-1 flex flex-col">
            @include('admin.partials.flash')

            @if ($codes)
                {{-- View-once warning --}}
                <div class="mb-6 flex items-start gap-3 bg-amber-50 border border-amber-200 text-amber-800 px-5 py-4 rounded-xl">
                    <i class="fas fa-exclamation-triangle text-amber-500 text-lg flex-shrink-0 mt-0.5"></i>
                    <div>
                        <p class="font-semibold">Save these codes now!</p>
                        <p class="text-sm mt-0.5">These codes will only be shown <strong>once</strong>. Store them in a password manager or print them. Each code can only be used once.</p>
                    </div>
                </div>

                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-100 bg-gray-50 flex items-center justify-between">
                        <h2 class="font-semibold text-gray-700 flex items-center gap-2">
                            <i class="fas fa-life-ring text-indigo-500"></i> Your Recovery Codes
                        </h2>
                        <button onclick="copyAllCodes()"
                            class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-indigo-50 hover:bg-indigo-100 text-indigo-700 rounded-lg text-xs font-medium transition">
                            <i class="fas fa-copy"></i> Copy All
                        </button>
                    </div>
                    <div class="p-6">
                        <div id="codesGrid" class="grid grid-cols-2 gap-3">
                            @foreach ($codes as $code)
                                <div class="flex items-center justify-between px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl font-mono text-sm text-gray-800 group">
                                    <span class="code-value">{{ $code }}</span>
                                    <button onclick="copyCode('{{ $code }}')"
                                        class="opacity-0 group-hover:opacity-100 text-gray-400 hover:text-indigo-600 transition ml-2">
                                        <i class="fas fa-copy text-xs"></i>
                                    </button>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    <div class="px-6 py-4 border-t border-gray-100 bg-gray-50">
                        <p class="text-xs text-gray-500">
                            <i class="fas fa-info-circle mr-1"></i>
                            {{ count($codes) }} codes available. Each code can only be used once.
                        </p>
                    </div>
                </div>

                <div class="sticky bottom-0 bg-gray-50/90 backdrop-blur-md border-t border-gray-200 -mx-8 px-8 py-6 mt-auto flex items-center gap-4 z-30">
                    <a href="{{ route('two-factor.setup') }}"
                       class="px-6 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg text-sm font-semibold shadow transition flex items-center gap-2">
                        <i class="fas fa-check"></i> I've saved my codes
                    </a>
                </div>

            @else
                {{-- No new codes to show — show regenerate option --}}
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                    <div class="flex items-center gap-4 mb-6">
                        <div class="w-12 h-12 bg-indigo-100 rounded-xl flex items-center justify-center">
                            <i class="fas fa-life-ring text-indigo-600 text-xl"></i>
                        </div>
                        <div>
                            <h2 class="font-bold text-gray-800">Recovery Codes</h2>
                            <p class="text-sm text-gray-500">Your recovery codes are stored securely. Regenerate them if you've used them all.</p>
                        </div>
                    </div>

                    <div class="p-4 bg-amber-50 border border-amber-200 rounded-xl mb-6">
                        <p class="text-sm text-amber-700">
                            <i class="fas fa-exclamation-triangle mr-1"></i>
                            Regenerating codes will invalidate all existing recovery codes.
                        </p>
                    </div>

                    <form method="POST" action="{{ route('two-factor.recovery-codes.regenerate') }}"
                          onsubmit="return confirm('This will invalidate all existing recovery codes. Continue?')">
                        @csrf
                        <div class="sticky bottom-0 bg-gray-50/90 backdrop-blur-md border-t border-gray-200 -mx-8 px-8 py-6 mt-6 flex items-center justify-end z-30">
                            <button type="submit"
                                class="px-6 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg text-sm font-semibold shadow transition flex items-center gap-2">
                                <i class="fas fa-sync-alt"></i> Regenerate Recovery Codes
                            </button>
                        </div>
                    </form>
                </div>
            @endif

            </div>
        </main>
    </div>
</div>

<script>
function copyCode(code) {
    navigator.clipboard.writeText(code).then(() => {
        showToast('Code copied!');
    });
}

function copyAllCodes() {
    const codes = [...document.querySelectorAll('.code-value')].map(el => el.textContent).join('\n');
    navigator.clipboard.writeText(codes).then(() => {
        showToast('All codes copied!');
    });
}

function showToast(msg) {
    const toast = document.createElement('div');
    toast.className = 'fixed bottom-6 right-6 bg-gray-900 text-white px-5 py-3 rounded-xl text-sm font-medium shadow-xl z-50 flex items-center gap-2';
    toast.innerHTML = `<i class="fas fa-check-circle text-green-400"></i> ${msg}`;
    document.body.appendChild(toast);
    setTimeout(() => toast.remove(), 2500);
}
</script>

</body>
</html>
