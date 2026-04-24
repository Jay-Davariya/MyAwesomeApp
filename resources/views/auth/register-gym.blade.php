<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register Your Gym — MyAwesomeApp</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body class="bg-indigo-600 min-h-screen flex items-center justify-center p-6 bg-cover" style="background-image: url('https://images.unsplash.com/photo-1540497077202-7c8a3999166f?q=80&w=2670&auto=format&fit=crop'); background-blend-mode: overlay;">

    <div class="bg-white/90 backdrop-blur-md w-full max-w-2xl rounded-[2.5rem] shadow-2xl p-10 md:p-16 border border-white/20">
        <div class="text-center mb-10">
            <div class="w-16 h-16 bg-indigo-600 rounded-2xl flex items-center justify-center text-white mx-auto mb-6 shadow-lg rotate-12">
                <i class="fas fa-dumbbell text-2xl"></i>
            </div>
            <h1 class="text-4xl font-black text-gray-900 tracking-tight mb-2">Grow Your Gym</h1>
            <p class="text-gray-500 font-medium italic">Join a professional SaaS ecosystem today.</p>
        </div>

        <form method="POST" action="{{ route('register.gym') }}" class="space-y-6">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                {{-- Gym Name --}}
                <div class="col-span-2">
                    <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2 ml-1">Gym Name</label>
                    <div class="relative group">
                        <i class="fas fa-store absolute left-4 top-1/2 -translate-y-1/2 text-gray-300 group-focus-within:text-indigo-500 transition"></i>
                        <input type="text" name="gym_name" value="{{ old('gym_name') }}" required
                               class="w-full pl-12 pr-4 py-4 bg-gray-50 border border-gray-100 rounded-2xl focus:outline-none focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition font-medium">
                    </div>
                    @error('gym_name') <p class="text-[10px] text-red-500 mt-1 ml-1 font-bold">{{ $message }}</p> @enderror
                </div>

                {{-- Owner Name --}}
                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2 ml-1">Owner Name</label>
                    <div class="relative group">
                        <i class="fas fa-user-tie absolute left-4 top-1/2 -translate-y-1/2 text-gray-300 group-focus-within:text-indigo-500 transition"></i>
                        <input type="text" name="owner_name" value="{{ old('owner_name') }}" required
                               class="w-full pl-12 pr-4 py-4 bg-gray-50 border border-gray-100 rounded-2xl focus:outline-none focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition font-medium">
                    </div>
                </div>

                {{-- Phone --}}
                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2 ml-1">Phone</label>
                    <div class="relative group">
                        <i class="fas fa-phone absolute left-4 top-1/2 -translate-y-1/2 text-gray-300 group-focus-within:text-indigo-500 transition"></i>
                        <input type="text" name="phone" value="{{ old('phone') }}" required
                               class="w-full pl-12 pr-4 py-4 bg-gray-50 border border-gray-100 rounded-2xl focus:outline-none focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition font-medium">
                    </div>
                </div>

                {{-- Email --}}
                <div class="col-span-2">
                    <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2 ml-1">Email Address (Login)</label>
                    <div class="relative group">
                        <i class="fas fa-envelope absolute left-4 top-1/2 -translate-y-1/2 text-gray-300 group-focus-within:text-indigo-500 transition"></i>
                        <input type="email" name="email" value="{{ old('email') }}" required
                               class="w-full pl-12 pr-4 py-4 bg-gray-50 border border-gray-100 rounded-2xl focus:outline-none focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition font-medium">
                    </div>
                    @error('email') <p class="text-[10px] text-red-500 mt-1 ml-1 font-bold">{{ $message }}</p> @enderror
                </div>

                {{-- Password --}}
                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2 ml-1">Password</label>
                    <div class="relative group">
                        <i class="fas fa-lock absolute left-4 top-1/2 -translate-y-1/2 text-gray-300 group-focus-within:text-indigo-500 transition"></i>
                        <input type="password" name="password" required
                               class="w-full pl-12 pr-4 py-4 bg-gray-50 border border-gray-100 rounded-2xl focus:outline-none focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition font-medium">
                    </div>
                </div>

                {{-- Confirm Password --}}
                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2 ml-1">Confirm</label>
                    <div class="relative group">
                        <i class="fas fa-check-circle absolute left-4 top-1/2 -translate-y-1/2 text-gray-300 group-focus-within:text-indigo-500 transition"></i>
                        <input type="password" name="password_confirmation" required
                               class="w-full pl-12 pr-4 py-4 bg-gray-50 border border-gray-100 rounded-2xl focus:outline-none focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition font-medium">
                    </div>
                </div>
            </div>

            <button type="submit"
                    class="w-full py-4 bg-indigo-600 hover:bg-indigo-700 text-white rounded-2xl font-black text-lg shadow-xl shadow-indigo-200 transition-all hover:scale-[1.02] active:scale-[0.98]">
                Start Your 14-Day Free Trial
            </button>
        </form>

        <div class="mt-8 text-center">
            <p class="text-sm text-gray-400">Already a partner? <a href="{{ route('admin.login') }}" class="text-indigo-600 font-bold hover:underline">Log in here</a></p>
        </div>
    </div>

</body>
</html>
