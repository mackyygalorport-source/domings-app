@extends('layouts.mailbox')
@section('MailboxContent')

    <div class="min-h-screen bg-slate-100 flex items-center justify-center p-10 w-full">

        <div id="chat-wrapper" style="width: 720px;" style="lenght: 800px" class="rounded-2xl overflow-hidden shadow-2xl border border-gray-200">

            {{-- Header --}}
            <div style="background: #29a586;" class="px-5 py-4 flex items-center gap-3">
                <div class="w-10 h-10 rounded-full flex items-center justify-center"
                    style="background: rgba(255,255,255,0.2);">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M9.75 3.104v5.714a2.25 2.25 0 01-.659 1.591L5 14.5M9.75 3.104c-.251.023-.501.05-.75.082m.75-.082a24.301 24.301 0 014.5 0m0 0v5.714c0 .597.237 1.17.659 1.591L19.8 15.3M14.25 3.104c.251.023.501.05.75.082M19.8 15.3l-1.57.393A9.065 9.065 0 0112 15a9.065 9.065 0 00-6.23-.693L5 14.5m14.8.8l1.402 1.402c1 1 .03 2.798-1.442 2.798H4.24c-1.47 0-2.441-1.798-1.442-2.798L4.8 15.3" />
                    </svg>
                </div>
                <div class="flex-1">
                    <p class="text-white text-sm font-semibold">DomingsBot</p>
                    <p class="text-xs flex items-center gap-1" style="color: rgba(255,255,255,0.75);">
                        <span class="w-2 h-2 rounded-full inline-block" style="background:#9FE1CB;"></span>
                        Online Now  
                    </p>
                </div>
                <a href="{{ route('view.mailbox') }}" class="text-white/60 hover:text-white transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </a>
            </div>

            {{-- Chat Messages --}}
            <div id="chat-body" class="bg-white px-4 py-5 flex flex-col gap-4 overflow-y-auto" style="height: 420px;">
                <p class="text-xs text-gray-400 text-center">DomingsBot</p>
                <div class="flex items-start gap-2">
                    <div class="w-8 h-8 rounded-full flex items-center justify-center flex-shrink-0"
                        style="background:#E1F5EE;">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" style="color:#0F6E56;" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M9.75 3.104v5.714a2.25 2.25 0 01-.659 1.591L5 14.5M9.75 3.104c-.251.023-.501.05-.75.082m.75-.082a24.301 24.301 0 014.5 0m0 0v5.714c0 .597.237 1.17.659 1.591L19.8 15.3M14.25 3.104c.251.023.501.05.75.082M19.8 15.3l-1.57.393A9.065 9.065 0 0112 15a9.065 9.065 0 00-6.23-.693L5 14.5m14.8.8l1.402 1.402c1 1 .03 2.798-1.442 2.798H4.24c-1.47 0-2.441-1.798-1.442-2.798L4.8 15.3" />
                        </svg>
                    </div>
                    <div class="rounded-tl-none rounded-2xl px-4 py-2 text-sm max-w-xs"
                        style="background:#E1F5EE; color:#085041;">
                        Hi {{ auth()->user()->name }}! 👋 I'm DomingsBot. How can I help you today?
                    </div>
                </div>
            </div>

            {{-- Input --}}
            <div class="bg-white border-t border-gray-100 px-4 py-3 flex items-center gap-3">
                <input id="chat-input" type="text" placeholder="Reply to DomingsBot..."
                    class="flex-1 text-sm text-gray-600 outline-none bg-transparent placeholder-gray-300"
                    onkeydown="if(event.key==='Enter') sendMessage()" />
                <button onclick="sendMessage()"
                    class="w-8 h-8 rounded-full flex items-center justify-center transition-colors"
                    style="background:#1D9E75;">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-white" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M6 12L3.269 3.126A59.768 59.768 0 0121.485 12 59.77 59.77 0 013.269 20.876L5.999 12zm0 0h7.5" />
                    </svg>
                </button>
            </div>

        </div>
    </div>

    <script>
        let chatHistory = [];

        function sendMessage() {
            const input = document.getElementById('chat-input');
            const message = input.value.trim();
            if (!message) return;

            appendBubble('user', message);
            input.value = '';
            chatHistory.push({ role: 'user', content: message });

            const typingId = appendTyping();

            fetch('{{ route("chatbot.send") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ message: message, history: chatHistory })
            })
                .then(res => res.json())
                .then(data => {
                    removeTyping(typingId);
                    if (data.message) {
                        appendBubble('bot', data.message);
                        chatHistory.push({ role: 'assistant', content: data.message });
                    } else {
                        appendBubble('bot', 'Sorry, I could not get a response.');
                    }
                })
                .catch(() => {
                    removeTyping(typingId);
                    appendBubble('bot', 'Something went wrong. Please try again.');
                });
        }

        function appendBubble(role, text) {
            const body = document.getElementById('chat-body');
            const isBot = role === 'bot';
            const wrapper = document.createElement('div');
            wrapper.style.display = 'flex';
            wrapper.style.justifyContent = isBot ? 'flex-start' : 'flex-end';
            wrapper.style.gap = '8px';
            wrapper.style.alignItems = 'flex-start';

            const bubble = document.createElement('div');
            bubble.style.padding = '8px 14px';
            bubble.style.borderRadius = '16px';
            bubble.style.fontSize = '14px';
            bubble.style.maxWidth = '260px';
            bubble.style.lineHeight = '1.5';
            bubble.style.whiteSpace = 'pre-wrap';

            if (isBot) {
                bubble.style.background = '#E1F5EE';
                bubble.style.color = '#085041';
                bubble.style.borderTopLeftRadius = '0';
            } else {
                bubble.style.background = '#1D9E75';
                bubble.style.color = '#fff';
                bubble.style.borderTopRightRadius = '0';
            }

            bubble.textContent = text;
            wrapper.appendChild(bubble);
            body.appendChild(wrapper);
            body.scrollTop = body.scrollHeight;
        }

        function appendTyping() {
            const body = document.getElementById('chat-body');
            const id = 'typing-' + Date.now();
            const wrapper = document.createElement('div');
            wrapper.id = id;
            wrapper.style.display = 'flex';
            wrapper.style.gap = '8px';
            wrapper.style.alignItems = 'flex-start';
            wrapper.innerHTML = `
                    <div style="background:#E1F5EE; border-radius:0 16px 16px 16px; padding:10px 14px; display:flex; gap:4px; align-items:center;">
                        <span style="width:7px;height:7px;border-radius:50%;background:#1D9E75;animation:bounce 1s infinite 0s;display:inline-block;"></span>
                        <span style="width:7px;height:7px;border-radius:50%;background:#1D9E75;animation:bounce 1s infinite 0.2s;display:inline-block;"></span>
                        <span style="width:7px;height:7px;border-radius:50%;background:#1D9E75;animation:bounce 1s infinite 0.4s;display:inline-block;"></span>
                    </div>`;
            body.appendChild(wrapper);
            body.scrollTop = body.scrollHeight;
            return id;
        }

        function removeTyping(id) {
            const el = document.getElementById(id);
            if (el) el.remove();
        }
    </script>

    <style>
        /* ✅ Slide in from the right over 2 seconds */
        @keyframes slideInRight {
            from {
                opacity: 0;
                transform: translateX(120%);
            }

            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        #chat-wrapper {
            animation: slideInRight 2s cubic-bezier(0.25, 0.46, 0.45, 0.94) forwards;
        }

        @keyframes bounce {

            0%,
            100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-4px);
            }
        }
    </style>

@endsection