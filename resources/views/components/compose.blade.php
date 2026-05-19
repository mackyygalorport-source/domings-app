<div id="compose-modal" class="hidden fixed inset-0 m-auto min-h-screen bg-black/50 flex items-center justify-center p-6">
    <div style="width: 560px;" class="bg-white rounded-2xl border border-gray-200 shadow-xl p-7 flex flex-col gap-5">

        {{-- Header --}}
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold text-gray-900">Compose email</h2>
            <button onclick="document.getElementById('compose-modal').classList.add('hidden')"
                class="w-9 h-9 rounded-full border border-teal-200 bg-gray-50 flex items-center justify-center text-gray-400 hover:bg-gray-100 transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        {{-- Form --}}
        <form method="POST" action="{{ route('compose.mail') }}" class="flex flex-col gap-4">
            @csrf

            <input type="hidden" name="action" id="action-type">

            {{-- To --}}
            <div class="flex flex-col gap-1">
                <label for="to" class="text-sm font-medium text-gray-800">To</label>
                <div class="flex items-center border rounded-xl px-3 gap-2 h-12
                    {{ $errors->has('to') ? 'border-red-400' : 'focus-within:border-teal-400 border-gray-200' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-gray-400 flex-shrink-0" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                    </svg>
                    <input id="to" name="to" type="email" placeholder="recipient@email.com"
                        value="{{ old('to') }}" required
                        class="flex-1 h-full text-sm text-gray-700 outline-none bg-transparent placeholder-gray-300" />
                </div>
                @error('to')
                    <p class="text-xs text-red-500">{{ $message }}</p>
                @enderror
            </div>

            {{-- Subject --}}
            <div class="flex flex-col gap-1">
                <label for="subject" class="text-sm font-medium text-gray-800">Subject</label>
                <div class="flex items-center border rounded-xl px-3 gap-2 h-12 focus-within:border-teal-400
                    {{ $errors->has('subject') ? 'border-red-400' : 'border-gray-200' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-gray-400 flex-shrink-0" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L6.832 19.82a4.5 4.5 0 01-1.897 1.13l-2.685.8.8-2.685a4.5 4.5 0 011.13-1.897L16.863 4.487zm0 0L19.5 7.125" />
                    </svg>
                    <input id="subject" name="subject" type="text" placeholder="Email subject"
                        value="{{ old('subject') }}"
                        class="flex-1 h-full text-sm text-gray-700 outline-none bg-transparent placeholder-gray-300" />
                </div>
                @error('subject')
                    <p class="text-xs text-red-500">{{ $message }}</p>
                @enderror
            </div>

            {{-- Message --}}
            <div class="flex flex-col gap-1">
                <label for="message" class="text-sm font-medium text-gray-800">Message</label>
                <textarea id="message" name="message" rows="6" placeholder="Write your message..."
                    class="border focus:border-teal-400 rounded-xl px-4 py-3 text-sm text-gray-700 outline-none placeholder-gray-300 resize-y
                    {{ $errors->has('message') ? 'border-red-400' : 'border-gray-200' }}">{{ old('message') }}</textarea>
                @error('message')
                    <p class="text-xs text-red-500">{{ $message }}</p>
                @enderror
            </div>

            {{-- Submit --}}
            <div class="flex items-center gap-3 mt-2">
                <button type="submit" onclick="document.getElementById('action-type').value='send'"
                    class="w-full h-12 rounded-xl bg-teal-600 hover:bg-teal-500 cursor-pointer text-sm font-medium text-white flex items-center justify-center gap-2 transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M6 12L3.269 3.126A59.768 59.768 0 0121.485 12 59.77 59.77 0 013.269 20.876L5.999 12zm0 0h7.5" />
                    </svg>
                    Send email
                </button>

                <button type="submit" onclick="document.getElementById('action-type').value='draft'"
                    class="w-full h-12 rounded-xl cursor-pointer text-sm border border-gray-200 font-medium text-gray-800 hover:bg-gray-100 flex items-center justify-center gap-2 transition-colors">
                    <svg fill="#000000" class="size-5" viewBox="0 0 64 64" data-name="Layer 1" id="Layer_1" xmlns="http://www.w3.org/2000/svg"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"><title></title><path d="M54.82,54.15H9.18a2,2,0,0,1-2-2V40.56a2,2,0,0,1,2-2H22a2,2,0,0,1,2,2v2.25H40V40.56a2,2,0,0,1,2-2H54.82a2,2,0,0,1,2,2V52.15A2,2,0,0,1,54.82,54.15Zm-43.64-4H52.82V42.56H44v2.25a2,2,0,0,1-2,2H22a2,2,0,0,1-2-2V42.56H11.18Z"></path><path d="M42,46.81H22a2,2,0,0,1-2-2V42.56H9.18a2,2,0,0,1-2-2.34l5-28.71a2,2,0,0,1,2-1.66H49.82a2,2,0,0,1,2,1.61l2.58,12.71a2,2,0,0,1-3.92.8L48.19,13.85H15.86l-4.3,24.71H22a2,2,0,0,1,2,2v2.25H40V40.56a2,2,0,0,1,2-2h10.4l-.26-1.49a2,2,0,1,1,3.94-.68l.67,3.83a2,2,0,0,1-2,2.34H44v2.25A2,2,0,0,1,42,46.81Z"></path></g></svg>
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M6 12L3.269 3.126A59.768 59.768 0 0121.485 12 59.77 59.77 0 013.269 20.876L5.999 12zm0 0h7.5" />
                    Save draft
                </button>
            </div>
            
        </form>

    </div>
</div>