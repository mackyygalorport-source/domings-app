@extends('layouts.auth')
@section('AuthContent')

    <div class="min-h-screen bg-slate-100 w-full flex items-center justify-center p-6">
        <div class="flex w-full max-w-4xl rounded-2xl shadow-2xl overflow-hidden">

            {{-- Left Panel --}}
            <div class="w-full md:w-1/2 bg-white px-12 py-10 flex flex-col justify-center">
                
                <p class="text-xs font-semibold tracking-widest text-teal-600 uppercase mb-6">Domings Hub</p>                
                <h1 class="text-3xl font-bold text-teal-700 mb-2">Verify your email</h1>
                <p class="text-sm text-gray-400 mb-2">We sent a 6-digit code to</p>
                <p class="text-sm font-semibold text-teal-600 mb-8">
                    {{ session('otp_email') ?? '' }}
                </p>

                {{-- Success --}}
                @if(session('success'))
                    <div class="bg-teal-50 border-l-4 border-teal-500 text-teal-700 text-sm px-4 py-3 rounded-lg mb-6">
                        {{ session('success') }}
                    </div>
                @endif

                {{-- Error --}}
                @if($errors->any())
                    <div class="bg-red-50 border-l-4 border-red-400 text-red-600 text-sm px-4 py-3 rounded-lg mb-6">
                        {{ $errors->first() }}
                    </div>
                @endif

                {{-- OTP Form --}}
                <form action="{{ route('otp.verify') }}" method="POST">
                    @csrf
                    <div class="mb-6">
                        <label class="block text-xs font-semibold tracking-widest text-gray-400 uppercase mb-2">
                            6-Digit Code
                        </label>
                        <input type="text" name="otp" maxlength="6" placeholder="______" autofocus autocomplete="off"
                            class="w-full border-b border-gray-300 focus:border-teal-600 outline-none pb-2 text-2xl text-center tracking-[1rem] text-teal-700 bg-transparent transition-colors duration-200" />
                        @error('otp')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit"
                        class="w-full bg-teal-700 hover:bg-teal-800 text-white font-semibold py-4 rounded-lg text-sm tracking-wide transition-colors duration-200 mb-4">
                        Verify Code
                    </button>
                </form>

                {{-- Resend --}}
                <form action="{{ route('otp.resend') }}" method="POST">
                    @csrf
                    <button type="submit"
                        class="w-full border border-teal-600 text-teal-600 hover:bg-teal-50 font-semibold py-3 rounded-lg text-sm tracking-wide transition-colors duration-200">
                        Resend Code
                    </button>
                </form>
                <a href="{{ route('view.register') }}" class="text-center text-sm text-gray-400 mt-6">
                    Go back</a>
            </div>

            {{-- Right Panel --}}
            <div class="hidden md:flex md:w-1/2 bg-teal-600 flex-col justify-center p-12">
                <h2 class="text-white text-2xl font-bold leading-snug mb-4">
                    Check your inbox.
                </h2>
                <p class="text-teal-100 text-sm leading-relaxed">
                    Enter the 6-digit code we sent to your email. The code expires in 10 minutes.
                </p>
            </div>

        </div>
    </div>

@endsection