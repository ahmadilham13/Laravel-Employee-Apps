<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.users.index') }}" class="p-2 hover:bg-gray-100 dark:hover:bg-gray-800 rounded-lg transition-colors text-gray-500 dark:text-gray-400">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
            </a>
            <div>
                <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                    {{ __('Create Employee User') }}
                </h2>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                    Add a new employee and configure their system role.
                </p>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-xl border border-gray-200 dark:border-gray-700/80">
                <form method="POST" action="{{ route('admin.users.store') }}" class="p-8 space-y-6">
                    @csrf

                    <!-- Name -->
                    <div class="space-y-1.5">
                        <x-input-label for="name" :value="__('Name')" class="font-semibold text-gray-700 dark:text-gray-300" />
                        <x-text-input id="name" class="block mt-1 w-full text-sm" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" placeholder="Full name of employee" />
                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                    </div>

                    <!-- Email Address -->
                    <div class="space-y-1.5">
                        <x-input-label for="email" :value="__('Email Address')" class="font-semibold text-gray-700 dark:text-gray-300" />
                        <x-text-input id="email" class="block mt-1 w-full text-sm" type="email" name="email" :value="old('email')" required autocomplete="username" placeholder="email@company.com" />
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>

                    <!-- Password -->
                    <div class="space-y-1.5">
                        <x-input-label for="password" :value="__('Password')" class="font-semibold text-gray-700 dark:text-gray-300" />
                        <x-text-input id="password" class="block mt-1 w-full text-sm" type="password" name="password" required autocomplete="new-password" placeholder="At least 8 characters" />
                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                    </div>

                    <!-- Roles -->
                    <div class="space-y-3 pt-2">
                        <x-input-label :value="__('Assign Roles')" class="font-bold text-gray-800 dark:text-gray-200 text-sm" />
                        <p class="text-xs text-gray-500 dark:text-gray-400 -mt-1.5">Select one or more roles that define what this user can access in the system.</p>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-2">
                            @foreach($roles as $role)
                                <label class="relative flex items-start p-4 rounded-xl border border-gray-200 dark:border-gray-700/60 hover:bg-gray-50 dark:hover:bg-gray-900/10 cursor-pointer transition-all duration-200 focus-within:ring-2 focus-within:ring-indigo-500/20">
                                    <div class="flex items-center h-5">
                                        <input type="checkbox" name="roles[]" value="{{ $role->name }}" class="h-4 w-4 rounded border-gray-300 dark:border-gray-700 text-indigo-600 focus:ring-indigo-500 dark:bg-gray-900" {{ is_array(old('roles')) && in_array($role->name, old('roles')) ? 'checked' : '' }}>
                                    </div>
                                    <div class="ml-3 text-sm">
                                        <span class="font-semibold text-gray-900 dark:text-white block uppercase tracking-wider text-xs">
                                            {{ $role->name }}
                                        </span>
                                        <span class="text-xs text-gray-500 dark:text-gray-400 block mt-0.5">
                                            @if($role->name === 'super-admin')
                                                Full system access and configurations.
                                            @elseif($role->name === 'admin')
                                                Access to general admin duties and user records.
                                            @elseif($role->name === 'manager')
                                                Manage department settings and review attendance.
                                            @else
                                                Submit own attendance logs and view dashboard.
                                            @endif
                                        </span>
                                    </div>
                                </label>
                            @endforeach
                        </div>
                        <x-input-error :messages="$errors->get('roles')" class="mt-2" />
                    </div>

                    <!-- Actions -->
                    <div class="flex items-center justify-end gap-3 pt-6 border-t border-gray-100 dark:border-gray-700/60">
                        <a href="{{ route('admin.users.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md font-semibold text-xs text-gray-700 dark:text-gray-300 uppercase tracking-widest shadow-sm hover:bg-gray-50 dark:hover:bg-gray-700/50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition duration-150 ease-in-out">
                            {{ __('Cancel') }}
                        </a>
                        <button type="submit" class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-indigo-600 to-violet-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:from-indigo-700 hover:to-violet-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition-all duration-300 hover:shadow-lg hover:shadow-indigo-500/20 active:scale-95">
                            {{ __('Save User') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
