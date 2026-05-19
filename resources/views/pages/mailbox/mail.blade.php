@extends('layouts.mailbox')

@section('MailboxContent')
    <div class="overflow-hidden border shadow-xl w-full " style="border-color: #9FE1CB;">

        {{-- Header --}}
        <div style="background: #0F6E56;" class="px-5 py-4 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-full flex items-center justify-center"
                    style="background: rgba(255,255,255,0.15);">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-white" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75" />
                    </svg>
                </div>
                <div>
                    <p class="text-sm font-medium text-white">DomingsHub Team</p>
                    <p class="text-xs" style="color: #9FE1CB;">{{ $mail->compose->sender->email }}</p>
                </div>
            </div>

            {{-- Action buttons --}}
            <form method="POST" action="{{ route('update.mail') }}" class="flex items-center gap-2">
                @csrf
                @method('PATCH')

                <input type="hidden" name="mail_id" value="{{ $mail->id }}">
                <input type="hidden" id="type-action" name="action">

                <button type="submit" onclick="document.getElementById('type-action').value='archived'" class="w-8 h-8 rounded-lg flex items-center justify-center transition-colors"
                    style="border: 0.5px solid rgba(255,255,255,0.25); background: rgba(255,255,255,0.1);" title="Archive">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-white" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z" />
                    </svg>
                </button>
                <button type="submit" onclick="document.getElementById('type-action').value='{{ $mail->is_trash ? 'delete' : 'trash' }}' " class="w-8 h-8 rounded-lg flex items-center justify-center transition-colors"
                    style="border: 0.5px solid rgba(255,255,255,0.25); background: rgba(255,255,255,0.1);" title="Delete">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-white" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                    </svg>
                </button>
            </form>
        </div>

        {{-- Body --}}
        <div class="bg-white px-7 py-6 flex flex-col gap-4">

            {{-- Subject & meta --}}
            <div class="flex flex-col gap-2">
                <p class="text-xl font-semibold text-gray-900">{{ $mail->compose->subject }}</p>
                <div class="flex items-center gap-2">
                    <span class="text-xs font-medium px-3 py-0.5 rounded-full"
                        style="background: #E1F5EE; color: #085041;">To</span>
                    <div class="flex items-center justify-between w-full">
                        <span class="text-xs text-gray-400">{{ $mail->compose->receiver->email }}</span>
                        <span>{{ $mail->compose->created_at }}</span>
                    </div>
                </div>
            </div>

            <div style="height: 0.5px; background: #9FE1CB;"></div>

            {{-- Message body --}}
            <div class="flex flex-col gap-3 text-sm text-gray-700 leading-relaxed">
                <p>{{ $mail->compose->message }}</p>
            </div>

        </div>
    </div>

@endsection