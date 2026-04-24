<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ isset($member) ? 'Edit' : 'Register' }} Member — Admin</title>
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
            <a href="{{ route('admin.members.index') }}"
               class="w-10 h-10 flex items-center justify-center bg-gray-50 hover:bg-indigo-50 text-gray-400 hover:text-indigo-600 rounded-xl transition border border-gray-100">
                <i class="fas fa-arrow-left text-sm"></i>
            </a>
            <div>
                <h1 class="text-2xl font-bold text-gray-800">{{ isset($member) ? 'Update Member Profile' : 'Register New Member' }}</h1>
                <p class="text-sm text-gray-500 mt-0.5">{{ isset($member) ? 'Modify membership and contact specifics' : 'Add a new member to the gym database' }}</p>
            </div>
        </header>

        <main class="flex-1 flex flex-col px-8 pt-8 w-full">

            {{-- Flash Messages --}}
            @include('admin.partials.flash')

            <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
                <form method="POST" action="{{ isset($member) ? route('admin.members.update', $member) : route('admin.members.store') }}" class="flex-1 flex flex-col space-y-8">
                    <div class="p-8 space-y-8 flex-1">
                    @csrf
                    @if(isset($member)) @method('PUT') @endif

                    {{-- Section: Personal Info --}}
                    <div>
                        <h3 class="text-lg font-bold text-gray-800 mb-6 flex items-center gap-2">
                            <span class="w-8 h-8 bg-indigo-50 text-indigo-600 rounded-lg flex items-center justify-center text-sm">1</span>
                            Personal Information
                        </h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2">Full Name</label>
                                <input type="text" name="name" value="{{ old('name', $member->name ?? '') }}"
                                       class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition" required>
                                @error('name') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2">Phone Number</label>
                                <input type="text" name="phone" value="{{ old('phone', $member->phone ?? '') }}"
                                       class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition" required>
                                @error('phone') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2">Email Address</label>
                                <input type="email" name="email" value="{{ old('email', $member->email ?? '') }}"
                                       class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition">
                                @error('email') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2">Emergency Contact</label>
                                <input type="text" name="emergency_contact" value="{{ old('emergency_contact', $member->emergency_contact ?? '') }}"
                                       class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition">
                            </div>
                        </div>
                    </div>

                    <hr class="border-gray-50">

                    {{-- Section: Membership Specifics --}}
                    <div>
                        <h3 class="text-lg font-bold text-gray-800 mb-6 flex items-center gap-2">
                            <span class="w-8 h-8 bg-indigo-50 text-indigo-600 rounded-lg flex items-center justify-center text-sm">2</span>
                            Membership & Timeline
                        </h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2">Select Plan</label>
                                <select name="plan_id" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition" required>
                                    @foreach($plans as $plan)
                                        <option value="{{ $plan->id }}" {{ old('plan_id', $member->plan_id ?? '') == $plan->id ? 'selected' : '' }}>
                                            {{ $plan->name }} ({{ $plan->duration_days }} Days — ₹{{ $plan->price }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2">Start Date</label>
                                <input type="date" name="start_date" value="{{ old('start_date', isset($member) ? $member->start_date->format('Y-m-d') : date('Y-m-d')) }}"
                                       class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition" required>
                                <p class="text-[10px] text-indigo-500 font-bold mt-2 uppercase tracking-tight italic">
                                    <i class="fas fa-magic"></i> End date will be calculated automatically.
                                </p>
                            </div>
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2">Account Status</label>
                                <select name="status" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition">
                                    <option value="active" {{ old('status', $member->status ?? '') == 'active' ? 'selected' : '' }}>Active</option>
                                    <option value="expired" {{ old('status', $member->status ?? '') == 'expired' ? 'selected' : '' }}>Expired</option>
                                    <option value="suspended" {{ old('status', $member->status ?? '') == 'suspended' ? 'selected' : '' }}>Suspended</option>
                                </select>
                                @if(isset($member) && $member->isExpired())
                                    <p class="text-[10px] text-red-500 font-bold mt-2 uppercase tracking-tight italic">
                                        <i class="fas fa-exclamation-triangle"></i> This member's dates indicate they are EXPIRED.
                                    </p>
                                @endif
                            </div>
                        </div>
                    </div>

                        </div>
                    </div>
 
                    <div class="sticky bottom-0 bg-white/90 backdrop-blur-md border-t border-gray-100 p-8 flex items-center justify-end gap-3 z-30">
                        <a href="{{ route('admin.members.index') }}"
                           class="px-8 py-3.5 border border-gray-200 text-gray-600 font-bold rounded-xl hover:bg-gray-50 transition">
                            Back
                        </a>
                        <button type="submit"
                                class="px-12 py-3.5 bg-indigo-600 hover:bg-indigo-700 text-white font-bold rounded-xl shadow-lg shadow-indigo-100 transition">
                            <i class="fas fa-check-circle mr-2"></i>
                            {{ isset($member) ? 'Update Member' : 'Register Member' }}
                        </button>
                    </div>
                </form>
            </div>

        </main>
    </div>
</div>

</body>
</html>
