<x-guest-layout>
    <div class="flex items-center justify-center px-4 py-10"
         style="background:
            radial-gradient(circle at 18% 22%, rgba(234,221,203,0.55), transparent 45%),
            radial-gradient(circle at 82% 28%, rgba(216,195,165,0.50), transparent 50%),
            #FAF6F0;">

        <div class="w-full max-w-md">
            <!-- Brand -->
            <div class="text-center mb-6">
                <div class="inline-flex items-center justify-center gap-2 font-extrabold text-2xl text-[#5C4033]">
                    MK
                    <span class="inline-block w-2.5 h-2.5 rounded-full"
                          style="background:#A47551; box-shadow:0 0 0 4px rgba(234,221,203,0.55);"></span>
                </div>
                <p class="mt-2 text-sm text-[#7E6E61]">
                    Sign in to access your luxury collection.
                </p>
            </div>

            <!-- Card -->
            <div class="rounded-2xl border border-black/5 bg-white/75 backdrop-blur-md shadow-[0_12px_32px_rgba(0,0,0,0.08)] p-6">
                
                <!-- Session Status -->
                <x-auth-session-status class="mb-4" :status="session('status')" />

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <h1 class="mb-6 font-extrabold text-lg text-[#5C4033]">
                        Login to your account
                    </h1>

                    <!-- Email -->
                    <div>
                        <x-input-label for="email" :value="__('Email')" />
                        <x-text-input
                            id="email"
                            class="block mt-1 w-full rounded-xl border-black/10 focus:border-[#A47551]/40 focus:ring-0 focus:outline-none"
                            style="box-shadow:none;"
                            type="email"
                            name="email"
                            :value="old('email')"
                            required
                            autofocus
                            autocomplete="username"
                        />
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>

                    <!-- Password -->
                    <div class="mt-4">
                        <x-input-label for="password" :value="__('Password')" />
                        <x-text-input
                            id="password"
                            class="block mt-1 w-full rounded-xl border-black/10 focus:border-[#A47551]/40 focus:ring-0 focus:outline-none"
                            style="box-shadow:none;"
                            type="password"
                            name="password"
                            required
                            autocomplete="current-password"
                        />
                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                    </div>

                    <!-- Remember + Forgot -->
                    <div class="mt-4 flex items-center justify-between gap-3">
                        <label for="remember_me" class="inline-flex items-center gap-2">
                            <input id="remember_me"
                                   type="checkbox"
                                   name="remember"
                                   class="rounded-md border-black/10 focus:ring-0"
                                   style="accent-color:#A47551;">
                            <span class="text-sm text-[#7E6E61]">
                                {{ __('Remember me') }}
                            </span>
                        </label>

                        @if (Route::has('password.request'))
                            <a class="text-sm font-semibold text-[#5C4033] hover:text-[#3E2F26]"
                               href="{{ route('password.request') }}">
                                {{ __('Forgot your password?') }}
                            </a>
                        @endif
                    </div>

                    <!-- Login Button -->
                    <div class="mt-6">
                        <x-primary-button
                            class="w-full justify-center rounded-full font-extrabold"
                            style="background:#A47551; color:#fff; border:1px solid rgba(0,0,0,0.08); padding-top:12px; padding-bottom:12px;">
                            {{ __('Log in') }}
                        </x-primary-button>
                    </div>
                </form>

                <!-- Divider -->
                <div class="flex items-center gap-3 my-6">
                    <div class="h-px flex-1 bg-black/10"></div>
                    <span class="text-xs font-extrabold text-[#7E6E61]">OR</span>
                    <div class="h-px flex-1 bg-black/10"></div>
                </div>

                <!-- Google Login -->
                <a href="{{ route('google_auth') }}"
                   class="flex items-center justify-center w-full px-4 py-3 rounded-full border border-black/10 bg-white hover:bg-black/5 transition font-extrabold text-sm text-[#5C4033]">
                    <img src="https://www.gstatic.com/firebasejs/ui/2.0.0/images/auth/google.svg"
                         alt="Google" class="w-5 h-5 mr-2">
                    Continue with Google
                </a>

                <!-- Links -->
                <div class="mt-6 text-center text-sm text-[#7E6E61]">
                    Don’t have an account?
                    <a href="/register"
                       class="font-extrabold underline decoration-[3px]"
                       style="text-decoration-color:#A47551;">
                        Register
                    </a>
                </div>

                <div class="mt-2 text-center text-sm text-[#7E6E61]">
                    Back to
                    <a href="{{ route('welcome') }}"
                       class="font-extrabold underline decoration-[3px]"
                       style="text-decoration-color:#A47551;">
                        home
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-guest-layout>
