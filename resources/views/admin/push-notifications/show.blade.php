<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notification Details — Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body class="bg-gray-50 font-sans antialiased text-gray-900">

<div class="min-h-screen flex">
    @include('admin.partials.sidebar')

    <div class="flex-1 flex flex-col min-w-0">
        <header class="bg-white border-b border-gray-200 px-8 py-4 flex items-center justify-between shadow-sm">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Notification Analysis</h1>
                <p class="text-sm text-gray-500 mt-0.5">Delivery tracking and error reporting</p>
            </div>
            <a href="{{ route('admin.push-notifications.index') }}" class="text-gray-400 hover:text-gray-600 transition">
                <i class="fas fa-arrow-left text-lg"></i>
            </a>
        </header>

        <main class="flex-1 p-8 w-full">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                
                {{-- Left: Content Preview --}}
                <div class="lg:col-span-2 space-y-6">
                    <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-8">
                        <div class="flex items-center gap-2 mb-6">
                            <span class="text-[10px] font-bold uppercase tracking-widest text-{{ $pushNotification->status_color }}-600 bg-{{ $pushNotification->status_color }}-50 px-2.5 py-1 rounded-full border border-{{ $pushNotification->status_color }}-100">
                                {{ $pushNotification->status }}
                            </span>
                            <span class="text-[10px] font-bold uppercase tracking-widest text-gray-500 bg-gray-50 px-2.5 py-1 rounded-full border border-gray-100">
                                {{ $pushNotification->type }}
                            </span>
                        </div>

                        <h2 class="text-3xl font-black text-gray-900 mb-4">{{ $pushNotification->title }}</h2>
                        <div class="prose prose-indigo max-w-none text-gray-600 leading-relaxed text-lg">
                            {{ $pushNotification->message }}
                        </div>

                        @if($pushNotification->image_url)
                            <div class="mt-8 rounded-2xl overflow-hidden border border-gray-100">
                                <img src="{{ $pushNotification->image_url }}" class="w-full h-auto object-cover max-h-80" alt="Notification Hero Image">
                            </div>
                        @endif
                    </div>

                    @if($pushNotification->error_log)
                    <div class="bg-red-50 rounded-3xl border border-red-100 p-8">
                        <h3 class="text-sm font-bold text-red-800 uppercase tracking-widest mb-4 flex items-center gap-2">
                            <i class="fas fa-exclamation-triangle"></i> Error Log
                        </h3>
                        <div class="font-mono text-xs text-red-600 bg-white p-4 rounded-xl border border-red-200">
                            {{ $pushNotification->error_log }}
                        </div>
                    </div>
                    @endif
                </div>

                {{-- Right: Delivery Stats --}}
                <div class="space-y-6">
                    <div class="bg-indigo-600 rounded-3xl shadow-xl p-8 text-white">
                        <h3 class="text-xs font-bold uppercase tracking-widest opacity-60 mb-6">Delivery Performance</h3>
                        <div class="space-y-6">
                            <div class="flex items-end justify-between">
                                <div>
                                    <p class="text-4xl font-black">{{ $pushNotification->sent_count }}</p>
                                    <p class="text-[10px] font-bold uppercase opacity-60 mt-1">Sent Successfully</p>
                                </div>
                                <i class="fas fa-check-double text-3xl opacity-20"></i>
                            </div>
                            <div class="flex items-end justify-between">
                                <div>
                                    <p class="text-4xl font-black text-red-300">{{ $pushNotification->failed_count }}</p>
                                    <p class="text-[10px] font-bold uppercase opacity-60 mt-1">Failed Attempts</p>
                                </div>
                                <i class="fas fa-times-circle text-3xl opacity-20"></i>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-8 space-y-6">
                        <div>
                            <p class="text-[10px] font-bold uppercase tracking-widest text-gray-400 mb-2">Targeting</p>
                            <p class="text-sm font-bold text-gray-800 capitalize">
                                {{ $pushNotification->target === 'all' ? 'Every Active Device' : 'Specific User Group' }}
                            </p>
                            @if($pushNotification->target === 'specific')
                                <div class="mt-2 text-xs text-gray-500 italic max-h-32 overflow-y-auto">
                                    IDs: {{ $pushNotification->target_user_ids }}
                                </div>
                            @endif
                        </div>

                        <div>
                            <p class="text-[10px] font-bold uppercase tracking-widest text-gray-400 mb-2">Timeline</p>
                            <div class="space-y-2">
                                <div class="flex justify-between text-xs">
                                    <span class="text-gray-500 font-medium">Created:</span>
                                    <span class="text-gray-900 font-bold">{{ $pushNotification->created_at->format('M d, Y H:i') }}</span>
                                </div>
                                @if($pushNotification->sent_at)
                                <div class="flex justify-between text-xs">
                                    <span class="text-gray-500 font-medium">Delivered:</span>
                                    <span class="text-gray-900 font-bold">{{ $pushNotification->sent_at->format('M d, Y H:i') }}</span>
                                </div>
                                @endif
                                @if($pushNotification->scheduled_at)
                                <div class="flex justify-between text-xs">
                                    <span class="text-gray-500 font-medium">Scheduled:</span>
                                    <span class="text-gray-900 font-bold text-blue-600">{{ $pushNotification->scheduled_at->format('M d, Y H:i') }}</span>
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>
                    
                    <div class="flex flex-col gap-3">
                        @if(in_array($pushNotification->status, [\App\Models\PushNotification::STATUS_FAILED, \App\Models\PushNotification::STATUS_SCHEDULED]))
                        <form method="POST" action="{{ route('admin.push-notification.resend', $pushNotification) }}">
                            @csrf
                            <button type="submit" class="w-full py-4 bg-amber-500 hover:bg-amber-600 text-white rounded-2xl text-sm font-black transition">
                                <i class="fas fa-redo mr-2"></i> Re-queue Push
                            </button>
                        </form>
                        @endif
                        <form method="POST" action="{{ route('admin.push-notifications.destroy', $pushNotification) }}" onsubmit="return confirm('Delete this record?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="w-full py-4 bg-gray-100 hover:bg-gray-200 text-gray-600 rounded-2xl text-sm font-bold transition">
                                <i class="fas fa-trash-alt mr-2"></i> Delete Record
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>

</body>
</html>
