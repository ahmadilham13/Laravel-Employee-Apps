<x-app-layout>
    <!-- Page title & Back button -->
    <div class="flex items-center gap-3 my-6">
        <a href="{{ route('admin.roles.index') }}" class="p-2 hover:bg-gray-150 dark:hover:bg-gray-700 rounded-lg transition-colors text-purple-600 dark:text-purple-400">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
        </a>
        <div>
            <h2 class="text-2xl font-semibold text-gray-700 dark:text-gray-200">
                {{ __('Edit Security Role') }}
            </h2>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                Modify permissions and configurations for role: {{ $role->name }}.
            </p>
        </div>
    </div>

    <!-- Form container -->
    <div class="max-w-4xl mx-auto px-6 py-4 mb-8 bg-white rounded-lg shadow-md dark:bg-gray-800 border border-gray-150 dark:border-gray-700">
        <form method="POST" action="{{ route('admin.roles.update', $role) }}" class="space-y-6">
            @csrf
            @method('PUT')

            <!-- Role Name -->
            <label class="block text-sm">
                <span class="text-gray-700 dark:text-gray-400 font-semibold">{{ __('Role Name') }}</span>
                <input type="text" name="name" value="{{ old('name', $role->name) }}" required autofocus class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray rounded-md form-input disabled:opacity-50 @error('name') border-red-655 focus:border-red-400 focus:shadow-outline-red @enderror" {{ $role->name === 'super-admin' ? 'disabled' : '' }} />
                @if($role->name === 'super-admin')
                    <input type="hidden" name="name" value="super-admin" />
                    <p class="text-[11px] text-rose-500 font-semibold mt-1">To maintain system integrity, the name of the 'super-admin' role cannot be modified.</p>
                @endif
                @error('name')
                    <span class="text-xs text-red-650 dark:text-red-400 mt-1 block">{{ $message }}</span>
                @enderror
            </label>

            <!-- Permissions Grid -->
            <div class="space-y-4 pt-2">
                <div>
                    <span class="text-gray-700 dark:text-gray-400 font-semibold text-sm block">{{ __('Assign Permissions') }}</span>
                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">Toggle checkboxes to allow or deny system abilities for this role.</p>
                </div>
                
                <div class="space-y-6">
                    @foreach($groupedPermissions as $category => $permissions)
                        <div class="bg-gray-55 dark:bg-gray-900/40 p-5 rounded-lg border border-gray-150 dark:border-gray-700">
                            <!-- Category Title -->
                            <h4 class="text-xs font-bold text-purple-600 dark:text-purple-400 uppercase tracking-widest border-b border-gray-200 dark:border-gray-700 pb-2 mb-4">
                                {{ $category === 'users' ? 'User Records Management' : ($category === 'roles' ? 'Role / Security Settings' : ($category === 'permissions' ? 'Permission Settings' : ($category === 'attendance' ? 'Attendance Logs' : 'General Permissions'))) }}
                            </h4>

                            <!-- Grid Checkboxes -->
                            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                                @foreach($permissions as $permission)
                                    <label class="flex items-start gap-3 p-2 rounded-lg hover:bg-white dark:hover:bg-gray-800 border border-transparent hover:border-gray-200/50 dark:hover:border-gray-700/40 cursor-pointer transition-all duration-150">
                                        <input type="checkbox" name="permissions[]" value="{{ $permission->name }}" class="mt-0.5 h-4 w-4 text-purple-600 form-checkbox focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:focus:shadow-outline-gray" {{ is_array(old('permissions', $rolePermissions)) && in_array($permission->name, old('permissions', $rolePermissions)) ? 'checked' : '' }}>
                                        <span class="text-xs font-semibold text-gray-700 dark:text-gray-300 select-none">
                                            {{ $permission->name }}
                                        </span>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
                @error('permissions')
                    <span class="text-xs text-red-600 dark:text-red-400 mt-1 block">{{ $message }}</span>
                @enderror
            </div>

            <!-- Actions -->
            <div class="flex items-center justify-end gap-3 pt-4 border-t dark:border-gray-700">
                <a href="{{ route('admin.roles.index') }}" class="px-4 py-2 text-sm font-medium leading-5 text-gray-750 transition-colors duration-150 border border-gray-300 rounded-lg dark:text-gray-400 dark:border-gray-650 hover:bg-gray-100 dark:hover:bg-gray-700 focus:outline-none focus:shadow-outline-gray">
                    {{ __('Cancel') }}
                </a>
                <button type="submit" class="px-4 py-2 text-sm font-medium leading-5 text-white transition-colors duration-150 bg-purple-600 border border-transparent rounded-lg active:bg-purple-600 hover:bg-purple-700 focus:outline-none focus:shadow-outline-purple">
                    {{ __('Update Role') }}
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
