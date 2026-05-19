@if (session('success'))
    <div id="flash-success"
        class="fixed top-5 left-1/2 -translate-x-1/2 z-50 flex items-center gap-3
               bg-white border border-l-[3px] border-green-200 border-l-green-500
               rounded-xl px-4 py-3 shadow-sm text-sm w-max max-w-sm animate-slide-down">
        <x-heroicon-o-check-circle class="size-4.5 text-green-500 shrink-0" />
        <div class="flex-1 min-w-0">
            <p class="font-medium text-green-900 text-[13px] leading-tight m-0">Success</p>
            <p class="text-green-700 text-[12px] leading-tight mt-0.5 m-0">{{ session('success') }}</p>
        </div>
        <button onclick="this.parentElement.remove()"
            class="text-green-400 hover:text-green-600 transition-colors cursor-pointer ml-1">
            <x-heroicon-o-x-mark class="size-4" />
        </button>
    </div>
@endif

@if (session('error'))
    <div id="flash-error"
        class="fixed top-5 left-1/2 -translate-x-1/2 z-50 flex items-center gap-3
               bg-white border border-l-[3px] border-red-200 border-l-red-500
               rounded-xl px-4 py-3 shadow-sm text-sm w-max max-w-sm animate-slide-down">
        <x-heroicon-o-exclamation-circle class="size-[18px] text-red-500 shrink-0" />
        <div class="flex-1 min-w-0">
            <p class="font-medium text-red-900 text-[13px] leading-tight m-0">Error</p>
            <p class="text-red-700 text-[12px] leading-tight mt-0.5 m-0">{{ session('error') }}</p>
        </div>
        <button onclick="this.parentElement.remove()"
            class="text-red-400 hover:text-red-600 transition-colors cursor-pointer ml-1">
            <x-heroicon-o-x-mark class="size-[15px]" />
        </button>
    </div>
@endif

@if (session('warning'))
    <div id="flash-warning"
        class="fixed top-5 left-1/2 -translate-x-1/2 z-50 flex items-center gap-3
               bg-white border border-l-[3px] border-amber-200 border-l-amber-500
               rounded-xl px-4 py-3 shadow-sm text-sm w-max max-w-sm animate-slide-down">
        <x-heroicon-o-exclamation-triangle class="size-[18px] text-amber-500 shrink-0" />
        <div class="flex-1 min-w-0">
            <p class="font-medium text-amber-900 text-[13px] leading-tight m-0">Warning</p>
            <p class="text-amber-700 text-[12px] leading-tight mt-0.5 m-0">{{ session('warning') }}</p>
        </div>
        <button onclick="this.parentElement.remove()"
            class="text-amber-400 hover:text-amber-600 transition-colors cursor-pointer ml-1">
            <x-heroicon-o-x-mark class="size-[15px]" />
        </button>
    </div>
@endif

<script>
    setTimeout(() => {
        ['flash-success', 'flash-error', 'flash-warning'].forEach(id => {
            const el = document.getElementById(id);
            if (el) {
                el.style.transition = 'opacity 0.4s ease, transform 0.4s ease';
                el.style.opacity = '0';
                el.style.transform = 'translateX(-50%) translateY(-12px)';
                setTimeout(() => el.remove(), 400);
            }
        });
    }, 3000);
</script>