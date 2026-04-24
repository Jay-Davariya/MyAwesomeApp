<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Attendance Tracker — Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body class="bg-gray-50 font-sans antialiased text-gray-900">

<div class="min-h-screen flex">

    {{-- Shared Sidebar --}}
    @include('admin.partials.sidebar')

    <div class="flex-1 flex flex-col min-w-0">

        {{-- Top Bar --}}
        <header class="bg-white border-b border-gray-200 px-8 py-4 flex items-center justify-between shadow-sm">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Attendance Tracker</h1>
                <p class="text-sm text-gray-500 mt-0.5">Daily check-in for members</p>
            </div>
            <form action="{{ route('admin.attendances.index') }}" method="GET" class="flex items-center gap-2 bg-gray-50 p-1.5 rounded-xl border border-gray-100 shadow-inner">
                <input type="date" name="date" value="{{ $date }}"
                       class="bg-transparent border-none text-sm font-bold text-gray-700 focus:outline-none px-2"
                       onchange="this.form.submit()">
            </form>
        </header>

        <main class="flex-1 p-8">

            {{-- Flash Messages --}}
            @include('admin.partials.flash')

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                
                {{-- Marking List --}}
                <div class="lg:col-span-2 bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="p-6 border-b border-gray-50 flex items-center justify-between">
                        <h3 class="font-bold text-gray-800 italic">Daily Attendance — {{ \Carbon\Carbon::parse($date)->format('M d, Y') }}</h3>
                        <span class="text-xs font-bold text-indigo-500 bg-indigo-50 px-2 py-1 rounded uppercase tracking-tighter">{{ count($attendances) }} marked today</span>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left">
                            <tbody class="divide-y divide-gray-50">
                                @forelse ($members as $member)
                                    @php 
                                        $record = $attendances->where('member_id', $member->id)->first();
                                    @endphp
                                    <tr class="hover:bg-gray-50/50 transition">
                                        <td class="px-6 py-4">
                                            <div class="flex items-center gap-3">
                                                <div class="w-9 h-9 bg-gray-100 text-gray-600 rounded-lg flex items-center justify-center font-bold text-xs">
                                                    {{ strtoupper(substr($member->name, 0, 1)) }}
                                                </div>
                                                <div>
                                                    <h4 class="text-sm font-bold text-gray-900 leading-none">{{ $member->name }}</h4>
                                                    <p class="text-[10px] text-gray-400 font-medium mt-1">{{ $member->plan->name }}</p>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 text-right">
                                            <div class="flex items-center justify-end gap-2">
                                                <form action="{{ route('admin.attendances.store') }}" method="POST">
                                                    @csrf
                                                    <input type="hidden" name="member_id" value="{{ $member->id }}">
                                                    <input type="hidden" name="date" value="{{ $date }}">
                                                    <input type="hidden" name="status" value="present">
                                                    <button type="submit" 
                                                            class="px-4 py-1.5 rounded-lg text-xs font-bold transition
                                                            {{ ($record && $record->status == 'present') ? 'bg-green-600 text-white shadow-lg shadow-green-100' : 'bg-gray-100 text-gray-400 hover:bg-green-50 hover:text-green-600' }}">
                                                        Present
                                                    </button>
                                                </form>

                                                <form action="{{ route('admin.attendances.store') }}" method="POST">
                                                    @csrf
                                                    <input type="hidden" name="member_id" value="{{ $member->id }}">
                                                    <input type="hidden" name="date" value="{{ $date }}">
                                                    <input type="hidden" name="status" value="absent">
                                                    <button type="submit" 
                                                            class="px-4 py-1.5 rounded-lg text-xs font-bold transition
                                                            {{ ($record && $record->status == 'absent') ? 'bg-red-500 text-white shadow-lg shadow-red-100' : 'bg-gray-100 text-gray-400 hover:bg-red-50 hover:text-red-500' }}">
                                                        Absent
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="2" class="px-6 py-20 text-center text-gray-400 font-medium italic">No active members found to mark attendance.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- Stats / Info --}}
                <div class="space-y-6">
                    <div class="bg-indigo-600 rounded-3xl p-6 text-white shadow-xl shadow-indigo-100">
                        <h4 class="text-sm font-bold opacity-80 uppercase tracking-widest mb-1">Today's Summary</h4>
                        <div class="text-3xl font-black mb-4">{{ $attendances->where('status', 'present')->count() }} <span class="text-sm font-bold opacity-60">Present</span></div>
                        <div class="h-1 bg-white/20 rounded-full overflow-hidden">
                            @php 
                                $percent = $members->count() > 0 ? ($attendances->where('status', 'present')->count() / $members->count()) * 100 : 0;
                            @endphp
                            <div class="h-full bg-white transition-all duration-1000" style="width: {{ $percent }}%"></div>
                        </div>
                        <p class="mt-4 text-xs opacity-80 font-medium italic">* Data reflects check-ins for {{ \Carbon\Carbon::parse($date)->format('l, F jS') }}</p>
                    </div>

                    <div class="bg-white rounded-3xl p-6 border border-gray-100 shadow-sm">
                        <h4 class="text-gray-800 font-bold mb-4">Quick Legend</h4>
                        <div class="space-y-3">
                            <div class="flex items-center gap-3">
                                <span class="w-3 h-3 bg-green-500 rounded-full"></span>
                                <span class="text-xs text-gray-600 font-bold">Present: Member is in gym</span>
                            </div>
                            <div class="flex items-center gap-3">
                                <span class="w-3 h-3 bg-red-500 rounded-full"></span>
                                <span class="text-xs text-gray-600 font-bold">Absent: Not visited today</span>
                            </div>
                            <div class="flex items-center gap-3">
                                <span class="w-3 h-3 bg-gray-200 rounded-full"></span>
                                <span class="text-xs text-gray-600 font-bold">Gray: Not yet marked</span>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

        </main>
    </div>
</div>

</body>
</html>
