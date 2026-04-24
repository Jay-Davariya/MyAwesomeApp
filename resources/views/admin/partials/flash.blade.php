@if (session('success'))
    <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)"
         class="mb-6 flex items-center gap-3 bg-green-50 border border-green-200 text-green-800 px-5 py-4 rounded-xl shadow-sm">
        <i class="fas fa-check-circle text-green-500 text-lg flex-shrink-0"></i>
        <span class="flex-1 text-sm font-medium">{{ session('success') }}</span>
        <button onclick="this.parentElement.remove()" class="text-green-400 hover:text-green-600">
            <i class="fas fa-times"></i>
        </button>
    </div>
@endif

@if (session('error'))
    <div class="mb-6 flex items-center gap-3 bg-red-50 border border-red-200 text-red-800 px-5 py-4 rounded-xl shadow-sm">
        <i class="fas fa-exclamation-circle text-red-500 text-lg flex-shrink-0"></i>
        <span class="flex-1 text-sm font-medium">{{ session('error') }}</span>
        <button onclick="this.parentElement.remove()" class="text-red-400 hover:text-red-600">
            <i class="fas fa-times"></i>
        </button>
    </div>
@endif

@if (session('warning'))
    <div class="mb-6 flex items-center gap-3 bg-yellow-50 border border-yellow-200 text-yellow-800 px-5 py-4 rounded-xl shadow-sm">
        <i class="fas fa-exclamation-triangle text-yellow-500 text-lg flex-shrink-0"></i>
        <span class="flex-1 text-sm font-medium">{{ session('warning') }}</span>
        <button onclick="this.parentElement.remove()" class="text-yellow-400 hover:text-yellow-600">
            <i class="fas fa-times"></i>
        </button>
    </div>
@endif
