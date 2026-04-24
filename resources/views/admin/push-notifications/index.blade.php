<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Push Notifications — Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body class="bg-gray-50 font-sans antialiased text-gray-900">

<div class="min-h-screen flex">
    @include('admin.partials.sidebar')

    <div class="flex-1 flex flex-col min-w-0">
        <header class="bg-white border-b border-gray-200 px-8 py-4 flex items-center justify-between shadow-sm">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Push Notifications</h1>
                <p class="text-sm text-gray-500 mt-0.5">Communicate with your members instantly</p>
            </div>
            <div class="flex items-center gap-4">
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit" class="p-2.5 text-gray-400 hover:text-red-600 transition">
                        <i class="fas fa-sign-out-alt"></i>
                    </button>
                </form>
            </div>
        </header>

        <main class="flex-1 p-8">
            @include('admin.partials.flash')

            {{-- Stats Grid --}}
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                <div class="bg-white p-6 rounded-3xl border border-gray-100 shadow-sm">
                    <p class="text-xs font-bold text-gray-400 uppercase tracking-widest">Total Sent</p>
                    <h3 class="text-3xl font-black text-gray-900 mt-2">{{ $stats['sent'] }}</h3>
                </div>
                <div class="bg-white p-6 rounded-3xl border border-gray-100 shadow-sm">
                    <p class="text-xs font-bold text-gray-400 uppercase tracking-widest">Scheduled</p>
                    <h3 class="text-3xl font-black text-blue-600 mt-2">{{ $stats['scheduled'] }}</h3>
                </div>
                <div class="bg-white p-6 rounded-3xl border border-gray-100 shadow-sm">
                    <p class="text-xs font-bold text-gray-400 uppercase tracking-widest">Pending</p>
                    <h3 class="text-3xl font-black text-amber-500 mt-2">{{ $stats['pending'] }}</h3>
                </div>
                <div class="bg-white p-6 rounded-3xl border border-gray-100 shadow-sm">
                    <p class="text-xs font-bold text-red-400 uppercase tracking-widest">Failed</p>
                    <h3 class="text-3xl font-black text-red-600 mt-2">{{ $stats['failed'] }}</h3>
                </div>
            </div>

            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
                <form action="{{ route('admin.push-notifications.index') }}" method="GET" class="relative group w-full max-w-sm">
                    <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 group-focus-within:text-indigo-500 transition"></i>
                    <input type="text" name="search" value="{{ request('search') }}"
                           placeholder="Search title..."
                           class="w-full pl-11 pr-4 py-2.5 bg-white border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition shadow-sm">
                </form>
                
                <a href="{{ route('admin.push-notifications.create') }}"
                   class="inline-flex items-center gap-2 px-6 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-sm font-bold shadow-lg shadow-indigo-100 transition">
                    <i class="fas fa-paper-plane"></i> Compose New
                </a>
            </div>

            <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-50/50 border-b border-gray-100 uppercase tracking-widest text-[10px] font-bold text-gray-400">
                                <th class="px-6 py-4">Title & Message</th>
                                <th class="px-6 py-4">Status</th>
                                <th class="px-6 py-4">Target</th>
                                <th class="px-6 py-4">Type</th>
                                <th class="px-6 py-4">Stats</th>
                                <th class="px-6 py-4 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            @forelse ($notifications as $n)
                                <tr class="hover:bg-gray-50/50 transition">
                                    <td class="px-6 py-5">
                                        <div class="flex items-center gap-4">
                                            @if($n->image_url)
                                                <img src="{{ $n->image_url }}" class="w-12 h-12 object-cover rounded-lg shadow-sm border border-gray-200" alt="Notification image">
                                            @else
                                                <div class="w-12 h-12 bg-gray-100 rounded-lg flex items-center justify-center text-gray-400 border border-gray-200 border-dashed">
                                                    <i class="fas fa-image text-lg"></i>
                                                </div>
                                            @endif
                                            <div>
                                                <h4 class="font-bold text-gray-900 line-clamp-1 capitalize">{{ $n->title }}</h4>
                                                <p class="text-xs text-gray-500 mt-1 line-clamp-2 max-w-xs">{{ $n->message }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-5">
                                        <div class="flex flex-col gap-1">
                                            <span class="inline-flex items-center gap-1.5 text-[10px] font-bold uppercase tracking-widest text-{{ $n->status_color }}-600 bg-{{ $n->status_color }}-50 px-2.5 py-1 rounded-full border border-{{ $n->status_color }}-100 w-fit">
                                                <i class="fas fa-circle text-[6px]"></i> {{ $n->status }}
                                            </span>
                                            @if($n->sent_at)
                                                <span class="text-[10px] text-gray-400 font-medium ml-1">At: {{ $n->sent_at->format('M d, H:i') }}</span>
                                            @elseif($n->scheduled_at)
                                                <span class="text-[10px] text-blue-400 font-medium ml-1 italic">Will send: {{ $n->scheduled_at->format('M d, H:i') }}</span>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="px-6 py-5">
                                        <span class="text-xs font-bold text-gray-700 bg-gray-100 px-2 py-1 rounded-lg uppercase tracking-tight">
                                            {{ $n->target === 'all' ? 'All' : 'Selected (' . count($n->target_user_ids_array) . ')' }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-5">
                                        <span class="text-[11px] font-bold text-gray-600 bg-{{ $n->type_color }}-100/50 text-{{ $n->type_color }}-700 px-2 py-1 rounded-lg uppercase">
                                            {{ $n->type }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-5 cursor-help" title="Sent: {{ $n->sent_count }} | Failed: {{ $n->failed_count }}">
                                        <div class="flex items-center gap-4">
                                            <div class="flex flex-col">
                                                <span class="text-xs font-bold text-gray-800">{{ $n->sent_count }}</span>
                                                <span class="text-[10px] text-gray-400 font-bold uppercase">Sent</span>
                                            </div>
                                            @if($n->failed_count > 0)
                                            <div class="flex flex-col border-l border-gray-100 pl-4">
                                                <span class="text-xs font-bold text-red-600">{{ $n->failed_count }}</span>
                                                <span class="text-[10px] text-gray-400 font-bold uppercase">Err</span>
                                            </div>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="px-6 py-5 text-right whitespace-nowrap">
                                        <div class="flex items-center justify-end gap-1">
                                            <a href="{{ route('admin.push-notifications.show', $n) }}" 
                                               class="w-8 h-8 flex items-center justify-center text-indigo-500 hover:bg-indigo-50 rounded-lg transition-all" title="View Details">
                                                 <i class="fas fa-eye text-xs"></i>
                                            </a>
                                            @if(in_array($n->status, [\App\Models\PushNotification::STATUS_FAILED, \App\Models\PushNotification::STATUS_SCHEDULED]))
                                                <form method="POST" action="{{ route('admin.push-notification.resend', $n) }}">
                                                    @csrf
                                                    <button type="submit" class="w-8 h-8 flex items-center justify-center text-amber-500 hover:bg-amber-50 rounded-lg transition-all" title="Retransmit">
                                                        <i class="fas fa-redo text-xs"></i>
                                                    </button>
                                                </form>
                                            @endif
                                            @if($n->status !== \App\Models\PushNotification::STATUS_SENT)
                                                <a href="{{ route('admin.push-notifications.edit', $n) }}" 
                                                   class="w-8 h-8 flex items-center justify-center text-amber-500 hover:bg-amber-50 rounded-lg transition-all" title="Modify">
                                                    <i class="fas fa-edit text-xs"></i>
                                                </a>
                                            @endif
                                            <form method="POST" action="{{ route('admin.push-notifications.destroy', $n) }}" onsubmit="return confirm('Delete this notification record?')">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="w-8 h-8 flex items-center justify-center text-rose-500 hover:bg-rose-50 rounded-lg transition-all" title="Delete">
                                                    <i class="fas fa-trash-alt text-xs"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-20 text-center text-gray-400 font-medium">
                                        <i class="fas fa-paper-plane text-4xl mb-3 opacity-20"></i>
                                        <p>No notifications found.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="mt-8">
                {{ $notifications->links() }}
            </div>
        </main>
    </div>
</div>

</body>
</html>
