<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.roles.index') }}" class="p-2 hover:bg-gray-100 dark:hover:bg-gray-800 rounded-lg transition-colors text-gray-500 dark:text-gray-400">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
            </a>
            <div>
                <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                    {{ __('Edit Security Role') }}
                </h2>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                    Modify permissions and configurations for role: {{ $role->name }}.
                </p>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-xl border border-gray-200 dark:border-gray-700/80">
                <form method="POST" action="{{ route('admin.roles.update', $role) }}" class="p-8 space-y-8">
                    @csrf
                    @method('PUT')

                    <!-- Role Name -->
                    <div class="space-y-1.5">
                        <x-input-label for="name" :value="__('Role Name')" class="font-semibold text-gray-700 dark:text-gray-300" />
                        <x-text-input id="name" class="block mt-1 w-full text-sm disabled:opacity-50" type="text" name="name" :value="old('name', $role->name)" required autofocus :disabled="$role->name === 'super-admin'" />
                        @if($role->name === 'super-admin')
                            <p class="text-[11px] text-rose-500 font-semibold mt-1">To maintain system integrity, the name of the 'super-admin' role cannot be modified.</p>
                        @endif
                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                    </div>

                    <!-- Permissions Grid -->
                    <div class="space-y-4 pt-2">
                        <div>
                            <x-input-label :value="__('Assign Permissions')" class="font-bold text-gray-800 dark:text-gray-200 text-sm" />
                            <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">Toggle checkboxes to allow or deny system abilities for this role.</p>
                        </div>
                        
                        <div class="space-y-6">
                            @foreach($groupedPermissions as $category => $permissions)
                                <div class="bg-gray-50/50 dark:bg-gray-900/10 p-5 rounded-xl border border-gray-150 dark:border-gray-700/50">
                                    <!-- Category Title -->
                                    <h4 class="text-xs font-bold text-indigo-600 dark:text-indigo-400 uppercase tracking-widest border-b border-gray-200 dark:border-gray-700 pb-2 mb-4">
                                        {{ $category === 'users' ? 'User Records Management' : ($category === 'roles' ? 'Role / Security Settings' : ($category === 'permissions' ? 'Permission Settings' : ($category === 'attendance' ? 'Attendance Logs' : 'General Permissions'))) }}
                                    </h4>

                                    <!-- Grid Checkboxes -->
                                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                                        @foreach($permissions as $permission)
                                            <label class="flex items-start gap-3 p-2 rounded-lg hover:bg-white dark:hover:bg-gray-800 border border-transparent hover:border-gray-200/50 dark:hover:border-gray-700/40 cursor-pointer transition-all duration-150">
                                                <input type="checkbox" name="permissions[]" value="{{ $permission->name }}" class="mt-0.5 h-4 w-4 rounded border-gray-300 dark:border-gray-700 text-indigo-600 focus:ring-indigo-500 dark:bg-gray-900" {{ is_array(old('permissions', $rolePermissions)) && in_array($permission->name, old('permissions', $rolePermissions)) ? 'checked' : '' }}>
                                                <span class="text-xs font-semibold text-gray-700 dark:text-gray-300 select-none">
                                                    {{ $permission->name }}
                                                </span>
                                            </label>
                                        @endforeach
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <x-input-error :messages="$errors->get('permissions')" class="mt-2" />
                    </div>

                    <!-- Actions -->
                    <div class="flex items-center justify-end gap-3 pt-6 border-t border-gray-100 dark:border-gray-700/60">
                        <a href="{{ route('admin.roles.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md font-semibold text-xs text-gray-700 dark:text-gray-300 uppercase tracking-widest shadow-sm hover:bg-gray-50 dark:hover:bg-gray-700/50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition duration-150 ease-in-out">
                            {{ __('Cancel') }}
                        </a>
                        <button type="submit" class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-indigo-600 to-violet-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:from-indigo-700 hover:to-violet-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition-all duration-300 hover:shadow-lg hover:shadow-indigo-500/20 active:scale-95">
                            {{ __('Update Role') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
