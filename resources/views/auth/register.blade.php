<x-guest-layout>
    <form method="POST" action="{{ route('register') }}">
        @csrf

        <!-- Name -->
        <div>
            <x-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" label="Name" error="{{ $errors->first('name') }}" />
        </div>

        <!-- Email Address -->
        <div class="mt-4">
            <x-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autocomplete="username" label="Email" error="{{ $errors->first('email') }}" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input id="password" class="block mt-1 w-full" type="password" name="password" required autocomplete="new-password" label="Password" error="{{ $errors->first('password') }}" />
        </div>

        <!-- Confirm Password -->
        <div class="mt-4">
            <x-input id="password_confirmation" class="block mt-1 w-full" type="password" name="password_confirmation" required autocomplete="new-password" label="Confirm Password" error="{{ $errors->first('password_confirmation') }}" />
        </div>

        <div class="flex items-center justify-between mt-4">
            <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" href="{{ route('login') }}">
                {{ __('Already registered?') }}
            </a>

            <x-button class="ml-4" type="submit">
                {{ __('Register') }}
            </x-button>
        </div>
    </form>
</x-guest-layout>
