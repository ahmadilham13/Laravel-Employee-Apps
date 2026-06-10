<x-guest-layout>
    <div class="flex-1 h-full max-w-4xl mx-auto overflow-hidden bg-white rounded-lg shadow-xl dark:bg-gray-800">
      <div class="flex flex-col md:flex-row">
        <div class="h-32 md:h-auto md:w-1/2">
          <img
            aria-hidden="true"
            class="object-cover w-full h-full dark:hidden"
            src="{{ asset('assets/img/create-account-office.jpeg') }}"
            alt="Office"
          />
          <img
            aria-hidden="true"
            class="hidden object-cover w-full h-full dark:block"
            src="{{ asset('assets/img/create-account-office-dark.jpeg') }}"
            alt="Office"
          />
        </div>
        <div class="flex items-center justify-center p-6 sm:p-12 md:w-1/2">
          <div class="w-full">
            <h1 class="mb-4 text-xl font-semibold text-gray-700 dark:text-gray-200">
              {{ __('Create account') }}
            </h1>

            <form method="POST" action="{{ route('register') }}" class="space-y-4">
              @csrf

              <!-- Name -->
              <label class="block text-sm">
                <span class="text-gray-700 dark:text-gray-400">{{ __('Name') }}</span>
                <input
                  class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input rounded"
                  type="text"
                  name="name"
                  value="{{ old('name') }}"
                  required
                  autofocus
                  autocomplete="name"
                  placeholder="John Doe"
                />
                <x-input-error :messages="$errors->get('name')" class="mt-1" />
              </label>

              <!-- Email Address -->
              <label class="block text-sm">
                <span class="text-gray-700 dark:text-gray-400">{{ __('Email') }}</span>
                <input
                  class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input rounded"
                  type="email"
                  name="email"
                  value="{{ old('email') }}"
                  required
                  autocomplete="username"
                  placeholder="john@company.com"
                />
                <x-input-error :messages="$errors->get('email')" class="mt-1" />
              </label>

              <!-- Password -->
              <label class="block text-sm">
                <span class="text-gray-700 dark:text-gray-400">{{ __('Password') }}</span>
                <input
                  class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input rounded"
                  type="password"
                  name="password"
                  required
                  autocomplete="new-password"
                  placeholder="At least 8 characters"
                />
                <x-input-error :messages="$errors->get('password')" class="mt-1" />
              </label>

              <!-- Confirm Password -->
              <label class="block text-sm">
                <span class="text-gray-700 dark:text-gray-400">{{ __('Confirm Password') }}</span>
                <input
                  class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input rounded"
                  type="password"
                  name="password_confirmation"
                  required
                  autocomplete="new-password"
                  placeholder="Confirm password"
                />
                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1" />
              </label>

              <!-- Submit Button -->
              <button
                type="submit"
                class="block w-full px-4 py-2 mt-4 text-sm font-medium leading-5 text-center text-white transition-colors duration-150 bg-purple-600 border border-transparent rounded-lg active:bg-purple-600 hover:bg-purple-700 focus:outline-none focus:shadow-outline-purple"
              >
                {{ __('Register') }}
              </button>
            </form>

            <hr class="my-8" />
            <p class="mt-4 text-center">
              <a
                class="text-sm font-medium text-purple-600 dark:text-purple-400 hover:underline"
                href="{{ route('login') }}"
              >
                {{ __('Already have an account? Log in') }}
              </a>
            </p>
          </div>
        </div>
      </div>
    </div>
</x-guest-layout>
