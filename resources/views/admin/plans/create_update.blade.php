<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ isset($plan) ? 'Edit' : 'Create' }} Plan — Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body class="bg-gray-50 font-sans antialiased text-gray-900">

<div class="min-h-screen flex">

    {{-- Shared Sidebar --}}
    @include('admin.partials.sidebar')

    <div class="flex-1 flex flex-col min-w-0">

        {{-- Top Bar --}}
        <header class="bg-white border-b border-gray-200 px-8 py-4 flex items-center gap-3 shadow-sm">
            <a href="{{ route('admin.plans.index') }}"
               class="w-10 h-10 flex items-center justify-center bg-gray-50 hover:bg-indigo-50 text-gray-400 hover:text-indigo-600 rounded-xl transition border border-gray-100">
                <i class="fas fa-arrow-left text-sm"></i>
            </a>
            <div>
                <h1 class="text-2xl font-bold text-gray-800">{{ isset($plan) ? 'Edit Membership Plan' : 'Create New Plan' }}</h1>
                <p class="text-sm text-gray-500 mt-0.5">{{ isset($plan) ? 'Modify plan details and duration' : 'Onboard a new subscription package' }}</p>
            </div>
        </header>

        <main class="flex-1 flex flex-col px-8 pt-8 w-full">

            {{-- Flash Messages --}}
            @include('admin.partials.flash')

            <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
                <form method="POST" action="{{ isset($plan) ? route('admin.plans.update', $plan) : route('admin.plans.store') }}" class="flex-1 flex flex-col">
                    <div class="p-8 space-y-6 flex-1">
                    @csrf
                    @if(isset($plan)) @method('PUT') @endif

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        {{-- Name --}}
                        <div class="col-span-1 md:col-span-2">
                            <label class="block text-sm font-bold text-gray-700 mb-2">Plan Name</label>
                            <input type="text" name="name" value="{{ old('name', $plan->name ?? '') }}"
                                   class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition"
                                   placeholder="e.g., Monthly Pro Membership" required>
                            @error('name') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                        </div>

                        {{-- Price --}}
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Price (₹)</label>
                            <div class="relative">
                                <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 font-bold">₹</span>
                                <input type="number" step="0.01" name="price" value="{{ old('price', $plan->price ?? '') }}"
                                       class="w-full pl-8 pr-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition"
                                       placeholder="29.99" required>
                            </div>
                            @error('price') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                        </div>

                        {{-- Duration --}}
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Duration (Days)</label>
                            <input type="number" name="duration_days" value="{{ old('duration_days', $plan->duration_days ?? '30') }}"
                                   class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition"
                                   placeholder="30" required>
                            @error('duration_days') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                        </div>

                        {{-- Description --}}
                        <div class="col-span-1 md:col-span-2">
                            <label class="block text-sm font-bold text-gray-700 mb-2">Description</label>
                            <textarea name="description" rows="3"
                                      class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition"
                                      placeholder="What's included in this plan?">{{ old('description', $plan->description ?? '') }}</textarea>
                            @error('description') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                        </div>

                        {{-- Is Active --}}
                        <div class="col-span-1 md:col-span-2">
                            <label class="flex items-center gap-3 cursor-pointer">
                                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $plan->is_active ?? true) ? 'checked' : '' }}
                                       class="w-5 h-5 text-indigo-600 border-gray-300 rounded focus:ring-indigo-500">
                                <span class="text-sm font-bold text-gray-700">Set as Active</span>
                            </label>
                            <p class="text-xs text-gray-400 mt-1 ml-8">Only active plans can be chosen for new memberships.</p>
                        </div>
                    </div>

                        </div>
                    </div>
 
                    <div class="sticky bottom-0 bg-white/90 backdrop-blur-md border-t border-gray-100 p-8 flex items-center justify-end gap-3 z-30">
                        <a href="{{ route('admin.plans.index') }}"
                           class="px-6 py-3 border border-gray-200 text-gray-600 font-bold rounded-xl hover:bg-gray-50 transition">
                            Cancel
                        </a>
                        <button type="submit"
                                class="px-10 py-3 bg-indigo-600 hover:bg-indigo-700 text-white font-bold rounded-xl shadow-lg shadow-indigo-100 transition">
                            <i class="fas fa-save mr-2"></i>
                            {{ isset($plan) ? 'Update Plan' : 'Save Plan' }}
                        </button>
                    </div>
                </form>
            </div>

        </main>
    </div>
</div>

</body>
</html>
