@extends('layouts.auth')

@section('AuthContent')

    <div class="min-h-screen bg-slate-100 flex items-center justify-center p-6">
        <div class="flex w-full max-w-4xl rounded-2xl shadow-2xl overflow-hidden">

            {{-- Left Panel: Login Form --}}
            <div class="w-full md:w-1/2 bg-white px-12 py-7 flex flex-col justify-center gap-2 ">
                <p class="text-xs flex items-center font-semibold tracking-widest text-teal-600 uppercase mb-6">
                    <img src="{{ asset('domingshub.png') }}" alt="domingshublogo" class="size-16">
                    <span>Domings Hub</span>
                </p>

                <h1 class="text-4xl font-bold text-teal-700 mb-2">Welcome back</h1>
                <p class="text-sm text-gray-400 mb-10">Sign in to continue to your dashboard.</p>

                <form action="{{ route('login') }}" method="POST">
                    @csrf

                    {{-- Email --}}
                    <div class="mb-6">
                        <label for="email" class="block text-xs font-semibold tracking-widest text-gray-400 uppercase mb-2">
                            Email Address
                        </label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                            class="w-full border-b border-gray-300 focus:border-teal-600 outline-none pb-2 text-sm text-gray-700 placeholder-gray-300 bg-transparent transition-colors duration-200"
                            placeholder="you@example.com" />
                        @error('email')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Password with eye toggle --}}
                    <div class="mb-6">
                        <label for="password"
                            class="block text-xs font-semibold tracking-widest text-gray-400 uppercase mb-2">
                            Password
                        </label>

                        <div style="position: relative; display: flex; align-items: center;">
                            <input id="password" type="password" name="password" required
                                class="w-full border-b border-gray-300 focus:border-teal-600 outline-none pb-2 text-sm text-gray-700 bg-transparent transition-colors duration-200"
                                style="padding-right: 32px;" />

                            {{-- Eye Button --}}
                            <button type="button" onclick="togglePassword()"
                                style="position: absolute; right: 0; bottom: 8px; background: none; border: none; cursor: pointer; padding: 0; color: #9ca3af;">

                                {{-- Eye Open --}}
                                <svg id="eye-open" xmlns="http://www.w3.org/2000/svg"
                                    style="width: 18px; height: 18px; display: block;" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>

                                {{-- Eye Closed --}}
                                <svg id="eye-closed" xmlns="http://www.w3.org/2000/svg"
                                    style="width: 18px; height: 18px; display: none;" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M13.875 18.825A10.05 10.05 0 0112 19c-4.477 0-8.268-2.943-9.542-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.477 0 8.268 2.943 9.542 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                                </svg>
                            </button>
                        </div>

                        @error('password')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Google Login --}}
                    {{-- Submit --}}
                    <button type="submit"
                        class="w-full bg-teal-700 hover:bg-teal-800 text-white font-semibold py-4 rounded-lg transition-colors duration-200 text-sm tracking-wide">
                        Sign in
                    </button>
                </form>

                <div class="flex items-center gap-2">
                    <div class="h-px bg-gray-300 flex-1"></div>
                    or
                    <div class="h-px bg-gray-300 flex-1"></div>
                </div>

                <div class="flex items-center justify-center mb-9">
                    <a href="{{ route('auth.redirect') }}"
                        class="flex items-center gap-3 px-4 py-2 cursor-pointer bg-white border rounded-lg shadow hover:bg-gray-100 transition">
                        <svg class="size-6" viewBox="-3 0 262 262" xmlns="http://www.w3.org/2000/svg"
                            preserveAspectRatio="xMidYMid">
                            <path
                                d="M255.878 133.451c0-10.734-.871-18.567-2.756-26.69H130.55v48.448h71.947c-1.45 12.04-9.283 30.172-26.69 42.356l-.244 1.622 38.755 30.023 2.685.268c24.659-22.774 38.875-56.282 38.875-96.027"
                                fill="#4285F4"></path>
                            <path
                                d="M130.55 261.1c35.248 0 64.839-11.605 86.453-31.622l-41.196-31.913c-11.024 7.688-25.82 13.055-45.257 13.055-34.523 0-63.824-22.773-74.269-54.25l-1.531.13-40.298 31.187-.527 1.465C35.393 231.798 79.49 261.1 130.55 261.1"
                                fill="#34A853"></path>
                            <path
                                d="M56.281 156.37c-2.756-8.123-4.351-16.827-4.351-25.82 0-8.994 1.595-17.697 4.206-25.82l-.073-1.73L15.26 71.312l-1.335.635C5.077 89.644 0 109.517 0 130.55s5.077 40.905 13.925 58.602l42.356-32.782"
                                fill="#FBBC05"></path>
                            <path
                                d="M130.55 50.479c24.514 0 41.05 10.589 50.479 19.438l36.844-35.974C195.245 12.91 165.798 0 130.55 0 79.49 0 35.393 29.301 13.925 71.947l42.211 32.783c10.59-31.477 39.891-54.251 74.414-54.251"
                                fill="#EB4335"></path>
                        </svg>
                        <span class="text-sm text-teal-600">Login with Google</span>
                    </a>
                </div>
                {{-- Sign up --}}
                <p class="text-center text-sm text-gray-400">
                    Don't have an account?
                    <a href="{{ route('view.register') }}" class="text-gray-600 font-semibold hover:underline">Sign up</a>
                </p>
            </div>

            {{-- Right Panel --}}
            <div class="hidden md:flex md:w-1/2 bg-teal-600 flex-col justify-center p-12 relative">
                <div>
                    <h2 class="text-white text-3xl font-bold leading-snug mb-4">
                        Everything you need, in one place.
                    </h2>
                    <p class="text-teal-100 text-sm leading-relaxed">
                        The one-stop destination for mailbox, AI chatbot, OTP verification, and authentication—all built
                        using Laravel.
                    </p>
                </div>
            </div>

        </div>
    </div>

    <script>
        function togglePassword() {
            const input = document.getElementById('password');
            const eyeOpen = document.getElementById('eye-open');
            const eyeClosed = document.getElementById('eye-closed');

            if (input.type === 'password') {
                input.type = 'text';
                eyeOpen.style.display = 'none';
                eyeClosed.style.display = 'block';
            } else {
                input.type = 'password';
                eyeOpen.style.display = 'block';
                eyeClosed.style.display = 'none';
            }
        }
    </script>

@endsection