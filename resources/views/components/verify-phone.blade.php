@if (Session::has('otp_target'))
    <div class="fixed inset-0 m-auto bg-black/50 min-h-screen flex items-center justify-center p-4 z-20">

        {{-- Card --}}
        <div class="bg-white rounded-3xl shadow-xl p-8 w-full max-w-sm">

            <form id="otp-form" action="{{ route('otp.phone.verify') }}" method="POST">
                @csrf


                {{-- Label --}}
                <div class="flex items-center gap-2 mb-4">
                    <span class="text-lg">🔒</span>
                    <span class="text-sm font-semibold tracking-wide" style="color: #7c6bea;">OTP Verification</span>
                </div>

                {{-- Heading --}}
                <h1 class="text-3xl font-extrabold text-gray-900 leading-tight mb-2">
                    Validate OTP
                </h1>

                {{-- Subtext --}}
                <p class="text-sm text-gray-400 mb-5">
                    Code sent to: <span class="font-bold text-gray-700">your account</span>
                </p>


                {{-- Hidden field that holds the combined OTP --}}
                <input type="hidden" name="otp" id="otp-combined" />

                {{-- OTP Input Boxes --}}
                <div class="flex justify-between gap-2 mb-6">
                    @for ($i = 0; $i < 6; $i++)
                        <input type="text" maxlength="1" inputmode="numeric" pattern="[0-9]*" class="otp-box w-12 h-12 text-center text-lg font-bold rounded-2xl border border-gray-200
                                   text-gray-800 focus:outline-none focus:ring-2 focus:ring-pink-300 transition"
                            style="background-color: #fafafa;"
                            oninput="this.value=this.value.replace(/[^0-9]/g,''); moveNext(this);"
                            onkeydown="if(event.key==='Backspace' && this.value==='') movePrev(this);" />
                    @endfor
                </div>

                {{-- Verify OTP Button --}}
                <button type="submit"
                    class="w-full py-3 rounded-2xl text-white text-sm font-semibold tracking-wide transition hover:opacity-90 active:scale-95"
                    style="background-color: #7c6bea;">
                    Verify OTP
                </button>
            </form>

            <div class="mt-5 text-center">
                <a href="{{ route('otp.phone.cancel') }}" class="text-sm font-semibold" style="color: #7c6bea;">
                    cancel
                </a>
            </div>
        </div>

    </div>
<script>
    function moveNext(el) {
        if (el.value.length === 1) {
            const next = el.nextElementSibling;
            if (next) next.focus();
        }
    }

    function movePrev(el) {
        const prev = el.previousElementSibling;
        if (prev) prev.focus();
    }

    // Wait for DOM to be ready before attaching the listener
    document.addEventListener('DOMContentLoaded', function () {
        const form = document.getElementById('otp-form');

        form.addEventListener('submit', function (e) {
            const digits = [...document.querySelectorAll('.otp-box')]
                .map(i => i.value)
                .join('');

            // Prevent submission if not all 6 digits are filled
            if (digits.length < 6) {
                e.preventDefault();
                alert('Please enter all 6 digits.');
                return;
            }

            document.getElementById('otp-combined').value = digits;
        });
    });
</script>
@endif