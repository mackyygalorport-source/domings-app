@php
    use App\Models\Inbox;
    $inbox = Inbox::where('user_id', Auth::id())
        ->where('is_trash', false)
        ->where('is_archived', false)
        ->where('is_draft', false)
        ->get();

    $archived = Inbox::where('user_id', Auth::id())
        ->where('is_archived', true)
        ->get();

    $trash = Inbox::where('user_id', Auth::id())
        ->where('is_trash', true)
        ->get();

    $drafts = Inbox::where('user_id', Auth::id())
        ->where('is_draft', true)
        ->get();

    $sent = Inbox::where('user_id', Auth::id())
        ->where('is_archived', false)
        ->where('is_trash', false)
        ->where('is_draft', false)
        ->whereHas('compose', function ($query) {
            $query->where('sender_id', Auth::id());
        })
        ->get();
@endphp

<div class="w-64 shrink-0 flex flex-col border-r border-teal-100 py-4 px-3">

    {{-- Compose --}}
    <button id="composeBtn" onclick="document.getElementById('compose-modal').classList.remove('hidden')"
        class="flex items-center justify-center gap-2 border border-teal-500 text-teal-500 hover:bg-blue-50 rounded-lg px-4 py-2 text-sm font-medium mb-6 transition-colors duration-200">
        Composse
        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3" />
        </svg>
    </button>


    <a class="flex items-center justify-center gap-2 border border-teal-500 text-teal-500 hover:bg-blue-50 rounded-lg px-4 py-2 text-sm font-medium mb-6 transition-colors duration-100"
        href="{{ route('view.chatbot') }}" class="text-gray-600 font-semibold hover:underline">Open with Chatbot
        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3" />
        </svg>
    </a>

    {{-- Nav Items --}}
    <nav class="flex flex-col gap-1">

        {{-- Inbox --}}
        <a href="{{ route('view.mailbox') }}"
            class="flex items-center justify-between rounded-lg px-4 py-2.5 text-sm font-medium transition-colors duration-200
            {{ request()->routeIs('view.mailbox') && !request()->route('section') ? 'bg-teal-800 text-white' : 'text-teal-600 hover:bg-teal-50' }}">
            <div class="flex items-center gap-3">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
                </svg>
                Inbox
            </div>
            @if (count($inbox) > 0)
                <span class="bg-teal-500 text-white text-xs font-bold rounded-full px-2 py-0.5">{{ count($inbox) }}</span>
            @endif
        </a>

        {{-- Sent --}}
        <a href="{{ route('view.mailbox', 'sent') }}"
            class="flex items-center justify-between rounded-lg px-4 py-2.5 text-sm font-medium transition-colors duration-200
            {{ request()->route('section') === 'sent' ? 'bg-teal-800 text-white' : 'text-teal-600 hover:bg-teal-50' }}">
            <div class="flex items-center gap-3">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
                </svg>
                Sent
            </div>
            @if (count($sent) > 0)
                <span class="bg-teal-500 text-white text-xs font-bold rounded-full px-2 py-0.5">{{ count($sent) }}</span>
            @endif
        </a>

        {{-- Archived --}}
        <a href="{{ route('view.mailbox', 'archived') }}"
            class="flex items-center justify-between rounded-lg px-4 py-2.5 text-sm font-medium transition-colors duration-200
            {{ request()->route('section') === 'archived' ? 'bg-teal-800 text-white' : 'text-teal-600 hover:bg-teal-50' }}">
            <div class="flex items-center gap-3">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z" />
                </svg>
                Archived
            </div>
            @if (count($archived) > 0)
                <span
                    class="bg-teal-500 text-white text-xs font-bold rounded-full px-2 py-0.5">{{ count($archived) }}</span>
            @endif
        </a>

        {{-- Drafts --}}
        <a href="{{ route('view.mailbox', 'drafts') }}"
            class="flex items-center justify-between rounded-lg px-4 py-2.5 text-sm font-medium transition-colors duration-200
            {{ request()->route('section') === 'drafts' ? 'bg-teal-800 text-white' : 'text-teal-600 hover:bg-teal-50' }}">
            <div class="flex items-center gap-3">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M15.232 5.232l3.536 3.536M9 13l6.586-6.586a2 2 0 012.828 2.828L11.828 15.828a2 2 0 01-1.414.586H7v-3a2 2 0 01.586-1.414z" />
                </svg>
                Saved Drafts
            </div>
            @if (count($drafts) > 0)
                <span class="bg-teal-500 text-white text-xs font-bold rounded-full px-2 py-0.5">{{ count($drafts) }}</span>
            @endif
        </a>

        {{-- Trash --}}
        <a href="{{ route('view.mailbox', 'trash') }}"
            class="flex items-center justify-between rounded-lg px-4 py-2.5 text-sm font-medium transition-colors duration-200
            {{ request()->route('section') === 'trash' ? 'bg-teal-800 text-white' : 'text-teal-600 hover:bg-teal-50' }}">
            <div class="flex items-center gap-3">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                </svg>
                Trash
            </div>
            @if (count($trash) > 0)
                <span class="bg-red-400 text-white text-xs font-bold rounded-full px-2 py-0.5">{{ count($trash) }}</span>
            @endif
        </a>

    </nav>

    <button onclick="toggleAddPhone()"
        class="flex items-center gap-2 text-teal-400 hover:text-teal-600 px-4 py-2.5 text-sm mt-2 transition-colors duration-200">
        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
        Phone OTP Verification
    </button>
</div>