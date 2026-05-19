<div id="add-phone"
    class="hidden fixed inset-0 m-auto min-h-screen flex items-center justify-center p-4 bg-black/50 z-20">

    {{-- Card --}}
    <div class="bg-white rounded-3xl shadow-xl p-8 w-full max-w-sm">
        <form action="{{ route('otp.phone.send') }}" method="POST">
            @csrf
            {{-- Label --}}
            <div class="flex items-center gap-2 mb-4">
                <span class="text-lg">📱</span>
                <span class="text-sm font-semibold tracking-wide" style="color: #c084fc;">Phone Verification</span>
            </div>

            {{-- Heading --}}
            <h1 class="text-3xl font-extrabold text-gray-900 leading-tight mb-2">
                Send OTP to Phone
            </h1>

            {{-- Subtext --}}
            <p class="text-sm text-gray-400 mb-6">
                Enter your phone number to receive a 6-digit code.
            </p>

            {{-- Phone Number Input --}}
            <div class="mb-5">
                <label class="block text-sm font-bold text-gray-800 mb-2">
                    Phone Number
                </label>
                <input type="tel" placeholder="+63 900 000 0000" name="phone"
                    class="w-full px-4 py-3 rounded-2xl border border-gray-200 text-gray-500 placeholder-gray-400 text-sm focus:outline-none focus:ring-2 focus:ring-teal-300 transition"
                    style="background-color: #fafafa;" />
            </div>

            {{-- Send OTP Button --}}
            <button type="submit"
                class="bg-teal-600 hover:bg-teal-500 cursor-pointer w-full py-3 rounded-2xl text-white text-sm font-semibold tracking-wide transition hover:opacity-90 active:scale-95">
                Send OTP
            </button>
        </form>



        {{-- Back Link --}}
        <div onclick="toggleAddPhone()" class="mt-5 text-center">
            <a href="#" class="text-sm font-semibold" style="color: #7c6bea;">
                Back
            </a>
        </div>

    </div>

</div>

<script>
    function toggleAddPhone() {
        const addPhone = document.getElementById('add-phone');
        addPhone.classList.toggle('hidden');
    }
</script>