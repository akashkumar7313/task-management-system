<x-guest-layout>
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <div class="text-center mb-6">
        <h2 class="text-xl font-bold text-gray-900 dark:text-white">Welcome Back</h2>
        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Sign in to manage your tasks</p>
    </div>

    <form method="POST" action="{{ route('login') }}">
        @csrf
        <div class="space-y-4">
            <div>
                <x-input-label for="email" :value="__('Email')" />
                <x-text-input id="email" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" placeholder="you@example.com" />
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="password" :value="__('Password')" />
                <x-text-input id="password" type="password" name="password" required autocomplete="current-password" placeholder="••••••••" />
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <div class="flex items-center justify-between">
                <label for="remember_me" class="flex items-center gap-2">
                    <input id="remember_me" type="checkbox" class="rounded-lg border-gray-300 dark:border-gray-600 text-indigo-500 focus:ring-indigo-500 bg-gray-50 dark:bg-gray-700" name="remember">
                    <span class="text-sm text-gray-600 dark:text-gray-400">Remember me</span>
                </label>
                @if (Route::has('password.request'))
                    <a class="text-sm text-indigo-500 hover:text-indigo-600 dark:text-indigo-400 font-medium" href="{{ route('password.request') }}">
                        Forgot password?
                    </a>
                @endif
            </div>
        </div>

        <div class="mt-6">
            <x-primary-button class="w-full justify-center">
                Sign In
            </x-primary-button>
        </div>

        <p class="text-center text-sm text-gray-500 dark:text-gray-400 mt-5">
            Don't have an account?
            <a href="{{ route('register') }}" class="text-indigo-500 hover:text-indigo-600 dark:text-indigo-400 font-medium">Sign up</a>
        </p>
    </form>
</x-guest-layout>
