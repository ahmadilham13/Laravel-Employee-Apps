<x-app-layout>
    <!-- Page title & Back button -->
    <div class="flex items-center gap-3 my-6">
        <a href="{{ route('admin.users.index') }}" class="p-2 hover:bg-gray-150 dark:hover:bg-gray-700 rounded-lg transition-colors text-purple-600 dark:text-purple-400">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
        </a>
        <div>
            <h2 class="text-2xl font-semibold text-gray-700 dark:text-gray-200">
                {{ __('Edit Employee User') }}
            </h2>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                Update profile details and role configurations for {{ $user->name }}.
            </p>
        </div>
    </div>

    <!-- Form container -->
    <div class="max-w-3xl mx-auto px-6 py-4 mb-8 bg-white rounded-lg shadow-md dark:bg-gray-800 border border-gray-150 dark:border-gray-700">
        <form method="POST" action="{{ route('admin.users.update', $user) }}" class="space-y-4">
            @csrf
            @method('PUT')

            <!-- Name -->
            <label class="block text-sm">
                <span class="text-gray-700 dark:text-gray-400 font-semibold">{{ __('Name') }}</span>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" required autofocus class="block w-full mt-1 text-sm dark:border-gray-650 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray rounded-md form-input @error('name') border-red-600 focus:border-red-400 focus:shadow-outline-red @enderror" />
                @error('name')
                    <span class="text-xs text-red-650 dark:text-red-400 mt-1 block">{{ $message }}</span>
                @enderror
            </label>

            <!-- Email Address -->
            <label class="block text-sm">
                <span class="text-gray-700 dark:text-gray-400 font-semibold">{{ __('Email Address') }}</span>
                <input type="email" name="email" value="{{ old('email', $user->email) }}" required class="block w-full mt-1 text-sm dark:border-gray-650 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray rounded-md form-input @error('email') border-red-600 focus:border-red-400 focus:shadow-outline-red @enderror" />
                @error('email')
                    <span class="text-xs text-red-650 dark:text-red-400 mt-1 block">{{ $message }}</span>
                @enderror
            </label>

            <!-- Password (Optional) -->
            <label class="block text-sm">
                <div class="flex justify-between items-center">
                    <span class="text-gray-700 dark:text-gray-400 font-semibold">{{ __('Password') }}</span>
                    <span class="text-[11px] text-gray-400 italic">{{ __('Leave blank to keep current password') }}</span>
                </div>
                <input type="password" name="password" placeholder="••••••••" class="block w-full mt-1 text-sm dark:border-gray-650 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray rounded-md form-input @error('password') border-red-650 focus:border-red-400 focus:shadow-outline-red @enderror" />
                @error('password')
                    <span class="text-xs text-red-600 dark:text-red-400 mt-1 block">{{ $message }}</span>
                @enderror
            </label>

            <!-- Contract Selection -->
            <label class="block text-sm">
                <span class="text-gray-700 dark:text-gray-400 font-semibold">{{ __('Employment Contract') }}</span>
                <select name="contract_id" class="block w-full mt-1 text-sm dark:text-gray-300 dark:border-gray-600 dark:bg-gray-700 form-select focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:focus:shadow-outline-gray rounded-md">
                    <option value="">-- {{ __('No Contract / Free Access') }} --</option>
                    @foreach($contracts as $c)
                        <option value="{{ $c->id }}" {{ old('contract_id', $user->contract_id) == $c->id ? 'selected' : '' }}>
                            {{ $c->name }} ({{ $c->work_type }} | {{ substr($c->checkin_start, 0, 5) }} - {{ substr($c->checkin_end, 0, 5) }})
                        </option>
                    @endforeach
                </select>
                @error('contract_id')
                    <span class="text-xs text-red-600 dark:text-red-400 mt-1 block">{{ $message }}</span>
                @enderror
            </label>

            <!-- Status Selection -->
            <label class="block text-sm">
                <span class="text-gray-700 dark:text-gray-400 font-semibold">{{ __('Account Status') }}</span>
                <select name="status" class="block w-full mt-1 text-sm dark:text-gray-300 dark:border-gray-600 dark:bg-gray-700 form-select focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:focus:shadow-outline-gray rounded-md">
                    <option value="active" {{ old('status', $user->status) == 'active' ? 'selected' : '' }}>Active</option>
                    <option value="inactive" {{ old('status', $user->status) == 'inactive' ? 'selected' : '' }}>Inactive (Needs Email Verification)</option>
                    <option value="blocked" {{ old('status', $user->status) == 'blocked' ? 'selected' : '' }}>Blocked</option>
                </select>
                @error('status')
                    <span class="text-xs text-red-600 dark:text-red-400 mt-1 block">{{ $message }}</span>
                @enderror
            </label>

            <!-- Roles -->
            <div class="space-y-2 pt-2">
                <span class="text-gray-700 dark:text-gray-400 font-semibold text-sm block">{{ __('Assign Roles') }}</span>
                <p class="text-xs text-gray-500 dark:text-gray-400">Configure system roles for this employee user. Super Admins bypass all guards.</p>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-2">
                    @foreach($roles as $role)
                        <label class="relative flex items-start p-4 rounded-lg border border-gray-150 dark:border-gray-700 hover:bg-gray-55 dark:hover:bg-gray-900/10 cursor-pointer transition-all duration-200">
                            <div class="flex items-center h-5">
                                <input type="checkbox" name="roles[]" value="{{ $role->name }}" class="h-4 w-4 text-purple-600 form-checkbox focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:focus:shadow-outline-gray" {{ is_array(old('roles', $userRoles)) && in_array($role->name, old('roles', $userRoles)) ? 'checked' : '' }}>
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
                @error('roles')
                    <span class="text-xs text-red-600 dark:text-red-400 mt-1 block">{{ $message }}</span>
                @enderror
            </div>

            <!-- Actions -->
            <div class="flex items-center justify-end gap-3 pt-4 border-t dark:border-gray-700">
                <a href="{{ route('admin.users.index') }}" class="px-4 py-2 text-sm font-medium leading-5 text-gray-750 transition-colors duration-150 border border-gray-300 rounded-lg dark:text-gray-400 dark:border-gray-600 hover:bg-gray-100 dark:hover:bg-gray-700 focus:outline-none focus:shadow-outline-gray">
                    {{ __('Cancel') }}
                </a>
                <button type="submit" class="px-4 py-2 text-sm font-medium leading-5 text-white transition-colors duration-150 bg-purple-600 border border-transparent rounded-lg active:bg-purple-600 hover:bg-purple-700 focus:outline-none focus:shadow-outline-purple">
                    {{ __('Update User') }}
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
