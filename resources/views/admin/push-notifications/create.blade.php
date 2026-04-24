<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Compose Notification — Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
</head>
<body class="bg-gray-50 font-sans antialiased text-gray-900">

<div class="min-h-screen flex">
    @include('admin.partials.sidebar')

    <div class="flex-1 flex flex-col min-w-0">
        <header class="bg-white border-b border-gray-200 px-8 py-4 flex items-center justify-between shadow-sm">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Compose Notification</h1>
                <p class="text-sm text-gray-500 mt-0.5">Push your message to mobile devices</p>
            </div>
            <a href="{{ route('admin.push-notifications.index') }}" class="text-gray-400 hover:text-gray-600 transition">
                <i class="fas fa-times text-xl"></i>
            </a>
        </header>

        <main class="flex-1 flex flex-col px-8 pt-8 w-full">
            @include('admin.partials.flash')

            <form action="{{ route('admin.push-notifications.store') }}" method="POST" class="space-y-8 flex-1 flex flex-col">
                @csrf

                <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-8">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        
                        {{-- Left Column: Content --}}
                        <div class="space-y-6">
                            <div>
                                <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">Notification Title</label>
                                <input type="text" name="title" value="{{ old('title') }}" required
                                       class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition outline-none"
                                       placeholder="Enter catchy headline...">
                                @error('title') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">Message Body</label>
                                <textarea name="message" rows="4" required
                                          class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition outline-none"
                                          placeholder="What do you want to say?">{{ old('message') }}</textarea>
                                @error('message') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">Image URL (Optional)</label>
                                <input type="url" name="image_url" value="{{ old('image_url') }}"
                                       class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition outline-none"
                                       placeholder="https://example.com/promo.jpg">
                                <p class="text-[10px] text-gray-400 mt-1 italic">Best for promotional banners or alerts.</p>
                            </div>
                        </div>

                        {{-- Right Column: Configuration --}}
                        <div class="space-y-6">
                            <div>
                                <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">Notification Type</label>
                                <select name="type" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition outline-none">
                                    <option value="{{ \App\Models\PushNotification::TYPE_GENERAL }}">General Information</option>
                                    <option value="{{ \App\Models\PushNotification::TYPE_PROMOTIONAL }}">Promotional / Offer</option>
                                    <option value="{{ \App\Models\PushNotification::TYPE_ALERT }}">Urgent Alert</option>
                                    <option value="{{ \App\Models\PushNotification::TYPE_TRANSACTIONAL }}">Transactional</option>
                                </select>
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">Target Audience</label>
                                <div class="flex items-center gap-4 bg-gray-50 p-2 rounded-xl border border-gray-200">
                                    <label class="flex-1 text-center cursor-pointer">
                                        <input type="radio" name="target" value="all" checked class="hidden peer">
                                        <div class="py-2 rounded-lg peer-checked:bg-white peer-checked:shadow-sm peer-checked:text-indigo-600 font-bold text-sm text-gray-400 transition">
                                            All Members
                                        </div>
                                    </label>
                                    <label class="flex-1 text-center cursor-pointer">
                                        <input type="radio" name="target" value="specific" class="hidden peer">
                                        <div class="py-2 rounded-lg peer-checked:bg-white peer-checked:shadow-sm peer-checked:text-indigo-600 font-bold text-sm text-gray-400 transition">
                                            Specific Users
                                        </div>
                                    </label>
                                </div>
                            </div>

                            <div id="specific-users-wrapper" class="hidden">
                                <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">Select Users</label>
                                <select id="user-select" name="target_user_ids[]" multiple class="w-full">
                                    @foreach($members as $m)
                                        <option value="{{ $m->id }}">{{ $m->name }} (#{{ $m->id }})</option>
                                    @endforeach
                                </select>
                                <p class="text-[10px] text-gray-400 mt-1 italic">Notifications will only be sent to their active devices.</p>
                            </div>

                            <div class="pt-4 border-t border-gray-100">
                                <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">Delivery Timing</label>
                                <div class="space-y-3">
                                    <label class="flex items-center gap-3 cursor-pointer group">
                                        <input type="radio" name="send_type" value="now" checked class="w-4 h-4 text-indigo-600 border-gray-300 focus:ring-indigo-500">
                                        <span class="text-sm font-bold text-gray-700 group-hover:text-gray-900">Send Immediately</span>
                                    </label>
                                    <label class="flex items-center gap-3 cursor-pointer group">
                                        <input type="radio" name="send_type" value="scheduled" class="w-4 h-4 text-indigo-600 border-gray-300 focus:ring-indigo-500">
                                        <span class="text-sm font-bold text-gray-700 group-hover:text-gray-900">Schedule for Later</span>
                                    </label>
                                </div>

                                <div id="schedule-wrapper" class="mt-4 hidden animate-pulse">
                                    <input type="datetime-local" name="scheduled_at"
                                           class="w-full px-4 py-3 bg-indigo-50 border border-indigo-100 rounded-xl focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition outline-none text-indigo-900 font-bold">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="sticky bottom-0 bg-gray-50/90 backdrop-blur-md border-t border-gray-200 -mx-8 px-8 py-6 mt-auto flex items-center justify-end gap-4 z-30">
                    <a href="{{ route('admin.push-notifications.index') }}" class="px-8 py-3 text-sm font-bold text-gray-500 hover:text-gray-700 transition">Cancel</a>
                    <button type="submit"
                            class="px-10 py-3 bg-indigo-600 hover:bg-indigo-700 text-white rounded-2xl text-sm font-black shadow-xl shadow-indigo-100 transition flex items-center gap-2">
                        <i class="fas fa-paper-plane"></i> Initialize Dispatch
                    </button>
                </div>
            </form>
        </main>
    </div>
</div>

<script>
    $(document).ready(function() {
        $('#user-select').select2({
            placeholder: 'Search and select members...',
            width: '100%',
            dropdownAutoWidth: true,
            theme: 'classic'
        });

        // Toggle specific users field
        $('input[name="target"]').change(function() {
            if ($(this).val() === 'specific') {
                $('#specific-users-wrapper').fadeIn().removeClass('hidden');
            } else {
                $('#specific-users-wrapper').fadeOut();
            }
        });

        // Toggle schedule field
        $('input[name="send_type"]').change(function() {
            if ($(this).val() === 'scheduled') {
                $('#schedule-wrapper').fadeIn().removeClass('hidden');
            } else {
                $('#schedule-wrapper').fadeOut();
            }
        });
    });
</script>

<style>
    .select2-container--classic .select2-selection--multiple {
        background-color: rgb(249 250 251 / var(--tw-bg-opacity));
        border: 1px solid rgb(229 231 235 / var(--tw-border-opacity));
        border-radius: 0.75rem;
        padding: 0.25rem 0.5rem;
    }
    .select2-container--classic.select2-container--focus .select2-selection--multiple {
        border: 1px solid rgb(99 102 241 / var(--tw-border-opacity));
    }
</style>

</body>
</html>
