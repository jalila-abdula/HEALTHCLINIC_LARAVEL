<x-guest-layout>
    <div class="mb-8">
        <p class="text-sm uppercase tracking-[0.28em] text-emerald-700">Welcome</p>
        <h1 class="mt-3 text-3xl font-semibold tracking-tight text-stone-950">Sign in to HealthClinic</h1>
        <p class="mt-3 text-sm leading-7 text-stone-600">
            Enter your account details to access patient records, appointments, consultations, and billing tools.
        </p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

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

            <x-text-input id="password" class="block mt-1 w-full"
                            type="password"
                            name="password"
                            required autocomplete="current-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div class="block mt-4">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500" name="remember">
                <span class="ms-2 text-sm text-gray-600">{{ __('Remember me') }}</span>
            </label>
        </div>

        <div class="mt-4 flex items-center justify-between gap-4">
            @if (Route::has('password.request'))
                <a class="text-sm text-stone-600 underline transition hover:text-stone-900" href="{{ route('password.request') }}">
                    {{ __('Forgot your password?') }}
                </a>
            @else
                <span></span>
            @endif

            <x-primary-button class="ms-3">
                {{ __('Log in') }}
            </x-primary-button>
        </div>
    </form>

    @if (Route::has('register'))
        <div class="mt-8 rounded-2xl border border-stone-200 bg-stone-50 px-4 py-4">
            <p class="text-sm text-stone-600">No account yet?</p>
            <a href="{{ route('register') }}" class="mt-2 inline-flex text-sm font-semibold text-emerald-700 transition hover:text-emerald-800">
                Create an account
            </a>
        </div>
    @endif
</x-guest-layout>
