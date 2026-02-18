<x-guest-layout>
    <!-- Session Status -->
    @if (session('status'))
        <div class="mb-4 font-medium text-sm text-green-600">
            {{ session('status') }}
        </div>
    @endif

    <div class="mb-6 text-center">
        <h2 class="text-2xl font-bold text-gray-900">Admin Login</h2>
        <p class="text-sm text-gray-600">Please sign in to access the administration panel.</p>
    </div>

    <form method="POST" action="{{ route('admin.login.store') }}">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" label="Email" error="{{ $errors->first('email') }}" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input id="password" class="block mt-1 w-full" type="password" name="password" required autocomplete="current-password" label="Password" error="{{ $errors->first('password') }}" />
        </div>

        <!-- Remember Me -->
        <div class="block mt-4">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-primary-600 shadow-sm focus:ring-primary-500" name="remember">
                <span class="ml-2 text-sm text-gray-600">{{ __('Remember me') }}</span>
            </label>
        </div>

        <div class="flex items-center justify-end mt-4">
            <x-button class="ml-3 w-full" type="submit">
                {{ __('Login as Admin') }}
            </x-button>
        </div>
    </form>
</x-guest-layout>
