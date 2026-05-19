@extends('layouts.mailbox')
@php
    $user = Auth::user();
@endphp
@section('MailboxContent')

    <div class="min-h-screen w-full flex justify-center">
        {{-- Email List --}}
        <div class="flex-1 flex flex-col overflow-y-auto">

            {{-- Email Rows --}}
            @foreach ($inbox as $email)
                <a href="{{ route('show.mail', $email->compose_id) }}" class="flex items-center gap-4 px-6 py-4 hover:bg-gray-50 cursor-pointer transition-colors duration-150">

                    {{-- Checkbox --}}
                    <input type="checkbox" class="w-4 h-4 rounded accent-teal-500 shrink-0" />

                    {{-- Sender & Time --}}
                    <div class="w-40 shrink-0">
                        <p
                            class="text-sm {{ $email['bold'] ? 'font-semibold text-gray-800' : 'font-normal text-gray-600' }} truncate">
                            {{ $email->compose->sender->email }}
                        </p>
                        <p class="text-xs text-gray-400 mt-0.5">{{ $email->compose->sender->created_at }}</p>
                    </div>

                    {{-- Subject & Preview --}}
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-semibold text-gray-800 truncate">
                            {{ $email->compose->subject }}
                        </p>
                        <p class="text-xs text-gray-400 truncate mt-0.5">{{ $email->compose->message }}</p>
                    </div>


                </a>
            @endforeach

        </div>
    </div>
    </div>

@endsection