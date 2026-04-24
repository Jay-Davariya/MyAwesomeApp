<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Permission — Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body class="bg-gray-50 font-sans antialiased text-gray-900">

<div class="min-h-screen flex">
    @include('admin.partials.sidebar')

    <div class="flex-1 flex flex-col min-w-0">
        <header class="bg-white border-b border-gray-200 px-8 py-5 flex items-center gap-4 shadow-sm">
            <a href="{{ route('admin.permissions.index') }}" 
               class="w-10 h-10 flex items-center justify-center bg-gray-50 hover:bg-indigo-50 text-gray-400 hover:text-indigo-600 rounded-xl transition border border-gray-100">
                <i class="fas fa-arrow-left text-sm"></i>
            </a>
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Register Capability</h1>
                <p class="text-sm text-gray-500 mt-0.5 tracking-tight font-medium">Define a new system-wide security permission</p>
            </div>
        </header>

        <main class="flex-1 p-8">
            <div class="max-w-2xl mx-auto">
                @include('admin.partials.flash')

                <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="p-8 border-b border-gray-50 bg-indigo-50/20">
                        <div class="flex items-start gap-4 text-indigo-700">
                            <div class="w-10 h-10 rounded-xl bg-white flex items-center justify-center shadow-sm border border-indigo-100 text-indigo-600">
                                <i class="fas fa-info-circle text-lg"></i>
                            </div>
                            <div>
                                <p class="text-xs font-bold uppercase tracking-widest text-indigo-800">Naming Standard</p>
                                <p class="text-xs font-medium text-indigo-600/80 mt-1.5 leading-relaxed">
                                    Use the format: <span class="font-bold underline decoration-indigo-200">action resource</span> (lowercase).
                                    <br>Example: <code class="px-1.5 bg-white border border-indigo-100 rounded text-[10px] font-bold text-indigo-700">edit users</code> or <code class="px-1.5 bg-white border border-indigo-100 rounded text-[10px] font-bold text-indigo-700">delete gyms</code>
                                </p>
                            </div>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('admin.permissions.store') }}" class="p-8 space-y-8">
                        @csrf

                        <div>
                            <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-3">Capability Literal</label>
                            <div class="relative">
                                <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400">
                                    <i class="fas fa-key text-sm"></i>
                                </span>
                                <input type="text" name="name" value="{{ old('name') }}"
                                    class="w-full pl-12 pr-6 py-4 bg-gray-50 border border-gray-200 rounded-2xl font-bold text-lg focus:outline-none focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition-all placeholder:text-gray-300"
                                    placeholder="e.g. view financial-ledger"
                                    autofocus required>
                            </div>
                            @error('name') <p class="mt-2 text-xs text-red-500 font-bold italic ml-1">{{ $message }}</p> @enderror
                        </div>

                        <div class="flex items-center justify-between pt-4">
                            <a href="{{ route('admin.permissions.index') }}" class="text-xs font-bold text-gray-400 hover:text-gray-600 uppercase tracking-widest transition-colors font-sans">Discard Changes</a>
                            <button type="submit"
                                class="px-12 py-3.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-2xl text-sm font-bold shadow-xl shadow-indigo-100 transition-all flex items-center gap-3">
                                <i class="fas fa-save"></i> Register Capability
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </main>
    </div>
</div>

</body>
</html>
