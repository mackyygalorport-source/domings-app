<div class="flex items-center gap-4 bg-teal-500 py-4 border-b border-teal-100 h-18">

    {{-- Logo & Title --}}
    <div class="flex items-center gap-3 w-64 shrink-0 ml-6">
        <button class="text-white hover:text-teal-500">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
        </button>
        <img src="{{ asset('domingshub.png') }}" alt="domingshub" class="size-14">
        <a href="{{ route('view.mailbox') }}" class=" font-bold text-white font-serif">Domings hub</a>
    </div>

    {{-- Search --}}
    <a href="#" class="flex-1 flex items-center bg-gray-100 rounded-lg px-4 py-2 gap-2">
        <svg class="w-4 h-4 text-gray-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2"
            viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round"
                d="M21 21l-4.35-4.35M17 11A6 6 0 1 1 5 11a6 6 0 0 1 12 0z" />
        </svg>
        <input type="text" placeholder="Search your inbox"
            class="bg-transparent text-sm text-gray-600 placeholder-gray-400 outline-none w-full" />
    </a>

    {{-- Right Icons --}}
    <div class="flex items-center gap-3 ml-2">
        <button class="text-white hover:text-teal-600">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <circle cx="12" cy="12" r="10" />
                <path stroke-linecap="round" d="M12 8v4m0 4h.01" />
            </svg>
        </button>
        <button class="text-white hover:text-teal-600">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                <circle cx="12" cy="12" r="3" />
            </svg>
        </button>
        <button class="text-white hover:text-teal-200">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <rect x="3" y="3" width="7" height="7" rx="1" />
                <rect x="14" y="3" width="7" height="7" rx="1" />
                <rect x="3" y="14" width="7" height="7" rx="1" />
                <rect x="14" y="14" width="7" height="7" rx="1" />
            </svg>
        </button>
        <div class="relative pr-6">
            <x-logout />
            <div id="logout-btn" class="cursor-pointer w-8 h-8 rounded-full bg-teal-800 flex items-center justify-center text-gray-200 text-xs font-bold">HD
        </div>
        </div>
    </div>
</div>
<script>
    const logoutBtn = document.getElementById('logout-btn');
    const logout = document.getElementById('logout-form');

    logoutBtn.addEventListener('click', () => {
        toggleLogout();
    });
    function toggleLogout(){
        logout.classList.toggle('hidden');
    } 
</script>