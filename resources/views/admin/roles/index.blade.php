<x-app-layout>
    <!-- Page title & Actions -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 my-6">
        <div>
            <h2 class="text-2xl font-semibold text-gray-700 dark:text-gray-200">
                {{ __('Role Management') }}
            </h2>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                Configure user access levels and aggregate system permissions under security roles.
            </p>
        </div>
        @can('create-roles')
            <a href="{{ route('admin.roles.create') }}" class="flex items-center justify-between px-4 py-2 text-sm font-medium leading-5 text-white transition-colors duration-150 bg-purple-600 border border-transparent rounded-lg active:bg-purple-600 hover:bg-purple-700 focus:outline-none focus:shadow-outline-purple">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                <span>{{ __('Create Role') }}</span>
            </a>
        @endcan
    </div>

    <!-- Alert Notifications -->
    @if(session('success'))
        <div class="p-4 mb-6 text-sm font-semibold text-green-700 bg-green-100 rounded-lg dark:bg-green-700 dark:text-green-100">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="p-4 mb-6 text-sm font-semibold text-red-700 bg-red-100 rounded-lg dark:bg-red-700 dark:text-red-100">
            {{ session('error') }}
        </div>
    @endif

    <!-- Grid Cards for Roles -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
        @foreach($roles as $role)
            <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-150 dark:border-gray-700 shadow-md p-6 flex flex-col justify-between hover:shadow-lg transition-all duration-300 relative group overflow-hidden">
                
                <!-- Accent Top Bar -->
                <div class="absolute top-0 left-0 right-0 h-1 bg-gradient-to-r {{ $role->name === 'super-admin' ? 'from-rose-500 to-red-500' : ($role->name === 'admin' ? 'from-orange-500 to-amber-500' : ($role->name === 'manager' ? 'from-purple-500 to-indigo-500' : 'from-green-500 to-teal-500')) }}"></div>

                <div class="space-y-4">
                    <div class="flex justify-between items-start pt-2">
                        <div>
                            <h3 class="text-lg font-bold text-gray-850 dark:text-white uppercase tracking-wider">
                                {{ $role->name }}
                            </h3>
                            <span class="inline-flex items-center mt-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-purple-100 dark:bg-purple-900/40 text-purple-700 dark:text-purple-300">
                                {{ $role->users_count }} {{ trans_choice('User|Users', $role->users_count) }}
                            </span>
                        </div>
                        
                        <div class="flex items-center space-x-1">
                            @can('edit-roles')
                                <a href="{{ route('admin.roles.edit', $role) }}" class="flex items-center justify-between px-2 py-2 text-sm font-medium leading-5 text-purple-600 rounded-lg dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-700 focus:outline-none focus:shadow-outline-purple" title="Edit Permissions">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                    </svg>
                                </a>
                            @endcan
                            
                            @can('delete-roles')
                                @if($role->name !== 'super-admin' && $role->users_count === 0)
                                    <form method="POST" action="{{ route('admin.roles.destroy', $role) }}" class="inline" onsubmit="return confirm('Are you sure you want to delete this role?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="flex items-center justify-between px-2 py-2 text-sm font-medium leading-5 text-red-600 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700 focus:outline-none focus:shadow-outline-purple" title="Delete Role">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                            </svg>
                                        </button>
                                    </form>
                                @endif
                            @endcan
                        </div>
                    </div>

                    <!-- Permissions List -->
                    <div class="space-y-2">
                        <span class="text-xs font-bold text-gray-400 dark:text-gray-500 uppercase tracking-widest block">{{ __('Permissions') }}</span>
                        <div class="flex flex-wrap gap-1.5 max-h-48 overflow-y-auto pr-1">
                            @forelse($role->permissions as $permission)
                                <span class="px-2 py-0.5 rounded text-[11px] font-semibold bg-gray-50 dark:bg-gray-900 border border-gray-150 dark:border-gray-700 text-gray-600 dark:text-gray-300">
                                    {{ $permission->name }}
                                </span>
                            @empty
                                <span class="text-xs text-gray-400 dark:text-gray-500 italic">{{ __('No permissions assigned.') }}</span>
                            @endforelse
                        </div>
                    </div>
                </div>

                <!-- Footer Info -->
                <div class="mt-6 pt-4 border-t border-gray-150 dark:border-gray-700 flex justify-between text-xs text-gray-400 dark:text-gray-500">
                    <span>Guard: <code class="font-mono text-gray-600 dark:text-gray-400">{{ $role->guard_name }}</code></span>
                    <span>ID: {{ $role->id }}</span>
                </div>
            </div>
        @endforeach
    </div>
</x-app-layout>
