<x-guest-layout>
    <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-gray-50">
        
        <div class="w-full sm:max-w-md mt-6 px-8 py-10 bg-white shadow-xl shadow-blue-100/50 overflow-hidden sm:rounded-2xl border border-blue-50">
            
            <x-auth-session-status class="mb-6" :status="session('status')" />

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div>
                    <x-input-label for="email" :value="__('Email')" class="text-blue-900 font-semibold mb-1" />
                    <x-text-input id="email" 
                        class="block mt-1 w-full border-gray-200 focus:border-blue-400 focus:ring-blue-400 rounded-lg transition duration-200" 
                        type="email" 
                        name="email" 
                        :value="old('email')" 
                        required 
                        autofocus 
                        autocomplete="username" />
                    <x-input-error :messages="$errors->get('email')" class="mt-2 text-xs" />
                </div>

                <div class="mt-6">
                    <x-input-label for="password" :value="__('Password')" class="text-blue-900 font-semibold mb-1" />
                    <x-text-input id="password" 
                        class="block mt-1 w-full border-gray-200 focus:border-blue-400 focus:ring-blue-400 rounded-lg transition duration-200"
                        type="password"
                        name="password"
                        required 
                        autocomplete="current-password" />
                    <x-input-error :messages="$errors->get('password')" class="mt-2 text-xs" />
                </div>

                <div class="block mt-5">
                    <label for="remember_me" class="inline-flex items-center cursor-pointer">
                        <input id="remember_me" type="checkbox" 
                            class="rounded border-gray-300 text-blue-600 shadow-sm focus:ring-blue-500 transition duration-200" 
                            name="remember">
                        <span class="ms-2 text-sm text-blue-700/70 hover:text-blue-700 transition duration-200">{{ __('Remember me') }}</span>
                    </label>
                </div>

                <div class="flex flex-col space-y-4 mt-8">
                    <x-primary-button class="w-full justify-center py-3 bg-blue-600 hover:bg-blue-700 active:bg-blue-800 focus:ring-blue-500 shadow-md shadow-blue-200 transition duration-200 ease-in-out transform hover:-translate-y-0.5">
                        {{ __('Log in') }}
                    </x-primary-button>

                    <div class="flex items-center justify-center">
                        @if (Route::has('password.request'))
                            <a class="text-sm text-blue-500 hover:text-blue-800 transition duration-200 underline decoration-blue-100 hover:decoration-blue-500 underline-offset-4" 
                               href="{{ route('password.request') }}">
                                {{ __('Forgot your password?') }}
                            </a>
                        @endif
                    </div>
                </div>
            </form>
        </div>
    </div>
</x-guest-layout>