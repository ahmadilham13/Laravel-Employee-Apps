<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                    {{ __('Role Management') }}
                </h2>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                    Configure user access levels and aggregate system permissions under security roles.
                </p>
            </div>
            @can('create-roles')
                <a href="{{ route('admin.roles.create') }}" class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-indigo-600 to-violet-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:from-indigo-700 hover:to-violet-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition-all duration-300 hover:shadow-lg hover:shadow-indigo-500/20 active:scale-95">
                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                    {{ __('Create Role') }}
                </a>
            @endcan
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Alert Notifications -->
            @if(session('success'))
                <div class="mb-6 p-4 rounded-xl bg-emerald-500/10 border border-emerald-500/20 text-emerald-600 dark:text-emerald-400 flex items-center gap-3 shadow-sm animate-fade-in">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <span class="text-sm font-medium">{{ session('success') }}</span>
                </div>
            @endif

            @if(session('error'))
                <div class="mb-6 p-4 rounded-xl bg-rose-500/10 border border-rose-500/20 text-rose-600 dark:text-rose-400 flex items-center gap-3 shadow-sm animate-fade-in">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <span class="text-sm font-medium">{{ session('error') }}</span>
                </div>
            @endif

            <!-- Grid Cards for Roles -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @foreach($roles as $role)
                    <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700/80 shadow-md p-6 flex flex-col justify-between hover:shadow-lg dark:hover:shadow-black/20 transition-all duration-300 relative group overflow-hidden">
                        
                        <!-- Accent Top Bar -->
                        <div class="absolute top-0 left-0 right-0 h-1 bg-gradient-to-r {{ $role->name === 'super-admin' ? 'from-rose-500 to-red-500' : ($role->name === 'admin' ? 'from-amber-500 to-orange-500' : ($role->name === 'manager' ? 'from-indigo-500 to-blue-500' : 'from-emerald-500 to-teal-500')) }}"></div>

                        <div class="space-y-4">
                            <div class="flex justify-between items-start pt-2">
                                <div>
                                    <h3 class="text-lg font-bold text-gray-900 dark:text-white uppercase tracking-wider">
                                        {{ $role->name }}
                                    </h3>
                                    <span class="inline-flex items-center mt-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-300">
                                        {{ $role->users_count }} {{ trans_choice('User|Users', $role->users_count) }}
                                    </span>
                                </div>
                                
                                <div class="flex items-center gap-1.5 opacity-80 group-hover:opacity-100 transition-opacity">
                                    @can('edit-roles')
                                        <a href="{{ route('admin.roles.edit', $role) }}" class="p-1.5 hover:bg-indigo-50 dark:hover:bg-indigo-950/30 rounded-lg text-indigo-600 dark:text-indigo-400 hover:text-indigo-900 transition-colors" title="Edit Permissions">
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
                                                <button type="submit" class="p-1.5 hover:bg-rose-50 dark:hover:bg-rose-950/30 rounded-lg text-rose-600 dark:text-rose-400 hover:text-rose-900 transition-colors" title="Delete Role">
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
                                        <span class="px-2 py-0.5 rounded text-[11px] font-semibold bg-gray-50 dark:bg-gray-900 border border-gray-100 dark:border-gray-700/60 text-gray-600 dark:text-gray-300">
                                            {{ $permission->name }}
                                        </span>
                                    @empty
                                        <span class="text-xs text-gray-400 dark:text-gray-500 italic">{{ __('No permissions assigned.') }}</span>
                                    @endforelse
                                </div>
                            </div>
                        </div>

                        <!-- Footer Info -->
                        <div class="mt-6 pt-4 border-t border-gray-100 dark:border-gray-700/60 flex justify-between text-xs text-gray-400 dark:text-gray-500">
                            <span>Guard: <code class="font-mono text-gray-600 dark:text-gray-400">{{ $role->guard_name }}</code></span>
                            <span>ID: {{ $role->id }}</span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</x-app-layout>
