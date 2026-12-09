<x-guest-layout>
    <div class="mb-6">
        <h2 class="text-xl font-extrabold text-slate-900">Masuk ke Akun Anda</h2>
        <p class="text-xs text-slate-600 mt-1">Gunakan email dan password untuk mengakses portal absensi.</p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" placeholder="nama@kantor.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div>
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input id="password" class="block mt-1 w-full"
                            type="password"
                            name="password"
                            required autocomplete="current-password" placeholder="••••••••" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div class="flex items-center justify-between pt-1">
            <label for="remember_me" class="inline-flex items-center cursor-pointer">
                <input id="remember_me" type="checkbox" class="rounded-md border-slate-300 bg-white/70 text-sky-600 shadow-sm focus:ring-sky-500" name="remember">
                <span class="ms-2 text-xs font-medium text-slate-600">{{ __('Remember me') }}</span>
            </label>

            @if (Route::has('password.request'))
                <a class="text-xs font-semibold text-sky-700 hover:text-sky-900 underline underline-offset-2 rounded-md focus:outline-none focus:ring-2 focus:ring-sky-400" href="{{ route('password.request') }}">
                    {{ __('Forgot your password?') }}
                </a>
            @endif
        </div>

        <div class="pt-2 flex flex-col gap-3">
            <x-primary-button class="w-full justify-center !py-3">
                {{ __('Log in') }}
            </x-primary-button>

            @if (Route::has('register'))
                <p class="text-center text-xs text-slate-600">
                    Belum punya akun?
                    <a href="{{ route('register') }}" class="font-bold text-sky-700 hover:text-sky-900 underline underline-offset-2">
                        Daftar sekarang
                    </a>
                </p>
            @endif
        </div>
    </form>
</x-guest-layout>
