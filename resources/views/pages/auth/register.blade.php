@extends('layouts.auth')

@section('AuthContent')

    <div class="min-h-screen bg-slate-100 flex items-center justify-center p-6">
        <div class="flex w-full max-w-4xl rounded-2xl shadow-2xl overflow-hidden">

            {{-- Left Panel: Register Form --}}
            <div class="w-full md:w-1/2 bg-white px-12 py-7 flex flex-col justify-center">
                <p class="text-xs flex items-center font-semibold tracking-widest text-teal-600 uppercase mb-6">
                    <img src="{{ asset('domingshub.png') }}" alt="domingshublogo" class="size-16">
                    <span>Domings Hub</span>
                </p>

                <h1 class="text-4xl font-bold text-teal-700 mb-2">Create account</h1>
                <p class="text-sm text-gray-400 mb-10">Sign up to get started with your dashboard.</p>

                <form action="{{ route('register') }}" method="POST">
                    @csrf

                    {{-- Name --}}
                    <div class="mb-6">
                        <label for="name" class="block text-xs font-semibold tracking-widest text-gray-400 uppercase mb-2">
                            Full Name
                        </label>
                        <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus
                            class="w-full border-b border-gray-300 focus:border-teal-600 outline-none pb-2 text-sm text-gray-700 placeholder-gray-300 bg-transparent transition-colors duration-200"
                            placeholder="John Doe" />
                        @error('name')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Email --}}
                    <div class="mb-6">
                        <label for="email" class="block text-xs font-semibold tracking-widest text-gray-400 uppercase mb-2">
                            Email Address
                        </label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required
                            class="w-full border-b border-gray-300 focus:border-teal-600 outline-none pb-2 text-sm text-gray-700 placeholder-gray-300 bg-transparent transition-colors duration-200"
                            placeholder="you@example.com" />
                        @error('email')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Password --}}
                    <div class="mb-6">
                        <label for="password"
                            class="block text-xs font-semibold tracking-widest text-gray-400 uppercase mb-2">
                            Password
                        </label>
                        <div style="position: relative; display: flex; align-items: center;">
                            <input id="password" type="password" name="password" required
                                class="w-full border-b border-gray-300 focus:border-teal-600 outline-none pb-2 text-sm text-gray-700 bg-transparent transition-colors duration-200"
                                style="padding-right: 32px;" />
                            <button type="button" onclick="togglePassword('password', 'eye-open-1', 'eye-closed-1')"
                                style="position: absolute; right: 0; bottom: 8px; background: none; border: none; cursor: pointer; padding: 0; color: #9ca3af;">
                                <svg id="eye-open-1" xmlns="http://www.w3.org/2000/svg"
                                    style="width: 18px; height: 18px; display: block;" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                                <svg id="eye-closed-1" xmlns="http://www.w3.org/2000/svg"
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

                    {{-- Confirm Password --}}
                    <div class="mb-8">
                        <label for="password_confirmation"
                            class="block text-xs font-semibold tracking-widest text-gray-400 uppercase mb-2">
                            Confirm Password
                        </label>
                        <div style="position: relative; display: flex; align-items: center;">
                            <input id="password_confirmation" type="password" name="password_confirmation" required
                                class="w-full border-b border-gray-300 focus:border-teal-600 outline-none pb-2 text-sm text-gray-700 bg-transparent transition-colors duration-200"
                                style="padding-right: 32px;" />
                            <button type="button"
                                onclick="togglePassword('password_confirmation', 'eye-open-2', 'eye-closed-2')"
                                style="position: absolute; right: 0; bottom: 8px; background: none; border: none; cursor: pointer; padding: 0; color: #9ca3af;">
                                <svg id="eye-open-2" xmlns="http://www.w3.org/2000/svg"
                                    style="width: 18px; height: 18px; display: block;" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                                <svg id="eye-closed-2" xmlns="http://www.w3.org/2000/svg"
                                    style="width: 18px; height: 18px; display: none;" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M13.875 18.825A10.05 10.05 0 0112 19c-4.477 0-8.268-2.943-9.542-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.477 0 8.268 2.943 9.542 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                                </svg>
                            </button>
                        </div>
                        @error('password_confirmation')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Submit --}}
                    <button type="submit"
                        class="w-full bg-teal-700 hover:bg-teal-800 text-white font-semibold py-4 rounded-lg transition-colors duration-200 text-sm tracking-wide">
                        Create Account
                    </button>
                </form>

                {{-- Sign in --}}
                <p class="text-center text-sm text-gray-400 mt-6">
                    Already have an account?
                    <a href="{{ route('view.login') }}" class="text-gray-600 font-semibold hover:underline">Sign in</a>
                </p>
            </div>

            {{-- Right Panel: Promo --}}
            <div class="hidden md:flex md:w-1/2 bg-teal-600 flex-col justify-center p-12 relative">
                <div>
                    <h2 class="text-white text-3xl font-bold leading-snug mb-4">
                        Join thousands of teams already thriving.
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
        function togglePassword(fieldId, openId, closedId) {
            const input = document.getElementById(fieldId);
            const eyeOpen = document.getElementById(openId);
            const eyeClosed = document.getElementById(closedId);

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