<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Panel') — {{ config('app.name') }}</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');
        
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        
        .glass-card {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        /* Custom Scrollbar */
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: #f1f1f1; }
        ::-webkit-scrollbar-thumb { background: #e2e8f0; border-radius: 10px; }
        ::-webkit-scrollbar-thumb:hover { background: #cbd5e1; }

        /* Full Height Fix */
        .app-height { height: 100vh; }
    </style>
    
    @stack('styles')
</head>
<body class="bg-[#f8fafc] text-[#1e293b] overflow-hidden antialiased">

<div class="flex app-height overflow-hidden">
    {{-- Fixed Sidebar --}}
    @include('admin.partials.sidebar')

    {{-- Main Content Window --}}
    <div class="flex-1 flex flex-col min-w-0 bg-[#f8fafc] overflow-hidden">
        
        {{-- Sticky Global Header --}}
        <header class="bg-white/80 backdrop-blur-md border-b border-gray-100 px-6 py-3 flex items-center justify-between shrink-0 z-40">
            <div class="flex items-center gap-4">
                @yield('header_left')
            </div>
            
            <div class="flex items-center gap-4">
                @yield('header_right')
                
                {{-- Global Actions --}}
                <div class="flex items-center gap-2 pl-4 border-l border-gray-100">
                    <button class="w-8 h-8 rounded-lg text-gray-400 hover:text-indigo-600 hover:bg-indigo-50 transition-all">
                        <i class="fas fa-bell text-sm"></i>
                    </button>
                    <form method="POST" action="{{ route('admin.logout') }}">
                        @csrf
                        <button type="submit" class="w-8 h-8 rounded-lg text-gray-400 hover:text-red-600 hover:bg-red-50 transition-all">
                            <i class="fas fa-sign-out-alt text-sm"></i>
                        </button>
                    </form>
                </div>
            </div>
        </header>

        {{-- Independent Scrollable Body --}}
        <main class="flex-1 overflow-y-auto p-6 scroll-smooth">
            {{-- Flash Messages --}}
            @include('admin.partials.flash')
            
            @yield('content')
        </main>
    </div>
</div>

@stack('scripts')
</body>
</html>
