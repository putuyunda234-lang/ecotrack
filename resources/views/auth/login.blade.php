<x-guest-layout>
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <div class="mb-6">
        <h1 class="font-display text-2xl text-forest-dark mb-1">Masuk ke EcoTrack</h1>
        <p class="text-sm text-ink/50">Lanjutkan catat setoran dan laporan lingkunganmu.</p>
    </div>

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div class="block mt-4">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-forest shadow-sm focus:ring-forest" name="remember">
                <span class="ms-2 text-sm text-ink/60">{{ __('Remember me') }}</span>
            </label>
        </div>

        <div class="flex items-center justify-between mt-6">
            @if (Route::has('password.request'))
                <a class="text-sm text-forest hover:text-forest-dark hover:underline rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-forest" href="{{ route('password.request') }}">
                    {{ __('Forgot your password?') }}
                </a>
            @endif

            <x-primary-button>
                {{ __('Log in') }}
            </x-primary-button>
        </div>

        @if (Route::has('register'))
            <p class="mt-6 text-sm text-ink/50 text-center">
                Belum punya akun?
                <a href="{{ route('register') }}" class="text-forest font-medium hover:text-forest-dark hover:underline">
                    Daftar di sini
                </a>
            </p>
        @endif
    </form>
</x-guest-layout>