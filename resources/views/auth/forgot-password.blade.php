<x-guest-layout>
    <div class="text-center mb-6">
        <h2 class="text-xl font-bold text-gray-900 dark:text-white">Reset Password</h2>
        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Forgot your password? No problem. Just tell us your email.</p>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}">
        @csrf
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" type="email" name="email" :value="old('email')" required autofocus placeholder="you@example.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="mt-6">
            <x-primary-button class="w-full justify-center">
                Send Reset Link
            </x-primary-button>
        </div>

        <p class="text-center text-sm text-gray-500 dark:text-gray-400 mt-5">
            <a href="{{ route('login') }}" class="text-indigo-500 hover:text-indigo-600 dark:text-indigo-400 font-medium">Back to sign in</a>
        </p>
    </form>
</x-guest-layout>
