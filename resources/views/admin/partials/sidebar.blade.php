@include('admin.partials.branding')
<aside class="w-64 bg-gray-900 text-white flex flex-col shadow-xl flex-shrink-0">

    <div class="px-6 py-8 border-b border-gray-800">
        <a href="{{ route('admin.dashboard') }}" class="flex flex-col items-center gap-3">
            <img src="{{ asset('images/branded-logo.png') }}" alt="Logo" class="w-20 h-auto rounded-xl">
            <span class="text-xs font-black tracking-[0.2em] uppercase text-gray-400 text-center">{{ config('app.name') }}</span>
        </a>
    </div>

    {{-- Navigation --}}
    <nav class="flex-1 px-3 py-5 overflow-y-auto space-y-0.5">

        {{-- ================================================================ --}}
        {{-- MAIN --}}
        {{-- ================================================================ --}}
        <p class="px-3 pt-1 pb-2 text-xs font-bold text-gray-600 uppercase tracking-wider">Main</p>

        {{-- Dashboard --}}
        <a href="{{ route('admin.dashboard') }}"
           class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition
                  {{ request()->routeIs('admin.dashboard') ? 'bg-indigo-600 text-white' : 'text-gray-400 hover:bg-gray-800 hover:text-white' }}">
            <i class="fas fa-tachometer-alt w-5 text-center"></i>
            <span>Dashboard</span>
        </a>

        {{-- ================================================================ --}}
        {{-- GYM MANAGEMENT --}}
        {{-- ================================================================ --}}
        <p class="px-3 pt-4 pb-2 text-xs font-bold text-gray-600 uppercase tracking-wider">Gym Management</p>

        {{-- Plans --}}
        <a href="{{ route('admin.plans.index') }}"
           class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition
                  {{ request()->routeIs('admin.plans.*') ? 'bg-indigo-600 text-white' : 'text-gray-400 hover:bg-gray-800 hover:text-white' }}">
            <i class="fas fa-list-alt w-5 text-center"></i>
            <span>Membership Plans</span>
        </a>

        {{-- Members --}}
        <a href="{{ route('admin.members.index') }}"
           class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition
                  {{ request()->routeIs('admin.members.*') ? 'bg-indigo-600 text-white' : 'text-gray-400 hover:bg-gray-800 hover:text-white' }}">
            <i class="fas fa-users w-5 text-center"></i>
            <span>Members</span>
        </a>

        {{-- Payments --}}
        <a href="{{ route('admin.payments.index') }}"
           class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition
                  {{ request()->routeIs('admin.payments.*') ? 'bg-indigo-600 text-white' : 'text-gray-400 hover:bg-gray-800 hover:text-white' }}">
            <i class="fas fa-money-bill-wave w-5 text-center"></i>
            <span>Payments</span>
        </a>

        {{-- Attendance --}}
        <a href="{{ route('admin.attendances.index') }}"
           class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition
                  {{ request()->routeIs('admin.attendances.*') ? 'bg-indigo-600 text-white' : 'text-gray-400 hover:bg-gray-800 hover:text-white' }}">
            <i class="fas fa-calendar-check w-5 text-center"></i>
            <span>Attendances</span>
        </a>

        {{-- Push Notifications --}}
        @can('view push_notifications')
        <div class="group flex items-center gap-1 px-1">
            <a href="{{ route('admin.push-notifications.index') }}"
               class="flex-1 flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition
                      {{ request()->routeIs('admin.push-notifications.*') ? 'bg-indigo-600 text-white' : 'text-gray-400 hover:bg-gray-800 hover:text-white' }}">
                <i class="fas fa-paper-plane w-5 text-center"></i>
                <span>Push Notifications</span>
            </a>
            @can('create push_notifications')
            <a href="{{ route('admin.push-notifications.create') }}"
               class="p-2 text-gray-600 hover:text-orange-500 transition-all hover:bg-gray-800 rounded-lg"
               title="Compose New">
                <i class="fas fa-plus text-[10px]"></i>
            </a>
            @endcan
        </div>
        @endcan

        {{-- ================================================================ --}}
        {{-- USER MANAGEMENT --}}
        {{-- ================================================================ --}}
        @canany(['view users', 'view roles', 'view permissions'])
        <p class="px-3 pt-4 pb-2 text-xs font-bold text-gray-600 uppercase tracking-wider">User Management</p>
        @endcanany

        {{-- Users --}}
        @can('view users')
        <div class="group flex items-center gap-1 px-1">
            <a href="{{ route('admin.users.index') }}"
               class="flex-1 flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition
                      {{ request()->routeIs('admin.users.*') ? 'bg-indigo-600 text-white' : 'text-gray-400 hover:bg-gray-800 hover:text-white' }}">
                <i class="fas fa-users w-5 text-center"></i>
                <span>Users</span>
            </a>
            @can('create users')
            <a href="{{ route('admin.users.create') }}"
               class="p-2 text-gray-600 hover:text-orange-500 transition-all hover:bg-gray-800 rounded-lg"
               title="Add User">
                <i class="fas fa-plus text-[10px]"></i>
            </a>
            @endcan
        </div>
        @endcan

        {{-- Roles --}}
        @can('view roles')
        <a href="{{ route('admin.roles.index') }}"
           class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition
                  {{ request()->routeIs('admin.roles.*') ? 'bg-indigo-600 text-white' : 'text-gray-400 hover:bg-gray-800 hover:text-white' }}">
            <i class="fas fa-user-shield w-5 text-center"></i>
            <span>Roles</span>
        </a>
        @endcan

        {{-- Permissions --}}
        @can('view permissions')
        <a href="{{ route('admin.permissions.index') }}"
           class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition
                  {{ request()->routeIs('admin.permissions.*') ? 'bg-indigo-600 text-white' : 'text-gray-400 hover:bg-gray-800 hover:text-white' }}">
            <i class="fas fa-key w-5 text-center"></i>
            <span>Permissions</span>
        </a>
        @endcan

        {{-- ================================================================ --}}
        {{-- SECURITY --}}
        {{-- ================================================================ --}}
        <p class="px-3 pt-4 pb-2 text-xs font-bold text-gray-600 uppercase tracking-wider">Security</p>

        {{-- Two-Factor Auth --}}
        <a href="{{ route('two-factor.setup') }}"
           class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition
                  {{ request()->routeIs('two-factor.*') ? 'bg-indigo-600 text-white' : 'text-gray-400 hover:bg-gray-800 hover:text-white' }}">
            <i class="fas fa-shield-alt w-5 text-center"></i>
            <span>Two-Factor Auth</span>
            @if (Auth::user()->hasTwoFactorEnabled())
                <span class="ml-auto w-2 h-2 rounded-full bg-green-400 flex-shrink-0" title="2FA Active"></span>
            @else
                <span class="ml-auto w-2 h-2 rounded-full bg-amber-400 flex-shrink-0" title="2FA Disabled"></span>
            @endif
        </a>

    </nav>

    {{-- User Footer --}}
    <div class="px-3 py-4 border-t border-gray-700">
        <div class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-gray-800 transition">
            <div class="w-8 h-8 rounded-lg bg-indigo-600 flex items-center justify-center text-sm font-bold flex-shrink-0">
                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
            </div>
            <div class="flex-1 min-w-0">
                <p class="text-sm font-semibold text-white truncate">{{ Auth::user()->name }}</p>
                <p class="text-xs truncate">
                    @if (Auth::user()->getRoleNames()->isNotEmpty())
                        <span class="text-indigo-400 capitalize">{{ Auth::user()->getRoleNames()->first() }}</span>
                    @else
                        <span class="text-gray-500">No role assigned</span>
                    @endif
                </p>
            </div>
            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button type="submit" title="Logout"
                    class="text-gray-500 hover:text-red-400 transition p-1 rounded">
                    <i class="fas fa-sign-out-alt text-sm"></i>
                </button>
            </form>
        </div>
    </div>

</aside>
