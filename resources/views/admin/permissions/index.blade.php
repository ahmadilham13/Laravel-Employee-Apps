<x-app-layout>
    <!-- Page title -->
    <div class="my-6">
        <h2 class="text-2xl font-semibold text-gray-700 dark:text-gray-200">
            {{ __('Permission Management') }}
        </h2>
        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
            View atomic system abilities and create custom permissions for granular access control.
        </p>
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

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
        <!-- List Permissions Table (2/3 width) -->
        <div class="lg:col-span-2 w-full overflow-hidden rounded-lg shadow-xs border border-gray-150 dark:border-gray-700 bg-white dark:bg-gray-800">
            <div class="p-4 border-b border-gray-150 dark:border-gray-700">
                <h3 class="text-sm font-bold text-gray-800 dark:text-gray-200 uppercase tracking-wider">
                    {{ __('System Permissions') }} 
                    <span class="px-2 py-0.5 rounded-full text-xs bg-purple-100 dark:bg-purple-900/40 text-purple-700 dark:text-purple-300 ml-1">
                        {{ $permissions->count() }}
                    </span>
                </h3>
            </div>

            <div class="w-full overflow-x-auto">
                <table class="w-full whitespace-no-wrap">
                    <thead>
                        <tr class="text-xs font-semibold tracking-wide text-left text-gray-500 uppercase border-b dark:border-gray-700 bg-gray-50 dark:text-gray-400 dark:bg-gray-800">
                            <th class="px-4 py-3">{{ __('Ability Name') }}</th>
                            <th class="px-4 py-3">{{ __('Roles Assigned') }}</th>
                            <th class="px-4 py-3 text-right">{{ __('Actions') }}</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y dark:divide-gray-700 dark:bg-gray-800">
                        @forelse($permissions as $permission)
                            <tr class="text-gray-700 dark:text-gray-400">
                                <td class="px-4 py-3">
                                    <div class="text-sm font-semibold text-gray-800 dark:text-gray-200">
                                        <code class="px-2 py-0.5 rounded bg-gray-100 dark:bg-gray-900 border border-gray-150 dark:border-gray-700 text-xs font-mono text-purple-600 dark:text-purple-400">
                                            {{ $permission->name }}
                                        </code>
                                    </div>
                                </td>
                                <td class="px-4 py-3 text-xs">
                                    <div class="flex flex-wrap gap-1">
                                        @forelse($permission->roles as $role)
                                            <span class="px-2 py-1 font-semibold leading-tight rounded-full bg-purple-100 text-purple-700 dark:bg-purple-900/40 dark:text-purple-300">
                                                {{ $role->name }}
                                            </span>
                                        @empty
                                            <span class="text-xs text-gray-400 dark:text-gray-500 italic">{{ __('Not assigned to any roles') }}</span>
                                        @endforelse
                                    </div>
                                </td>
                                <td class="px-4 py-3 text-sm text-right">
                                    @can('create-permissions')
                                        @if($permission->roles_count === 0)
                                            <form method="POST" action="{{ route('admin.permissions.destroy', $permission) }}" class="inline" onsubmit="return confirm('Are you sure you want to delete this permission?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="flex items-center justify-between px-2 py-2 text-sm font-medium leading-5 text-red-650 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700 focus:outline-none focus:shadow-outline-purple" aria-label="Delete">
                                                    <svg class="w-5 h-5" aria-hidden="true" fill="currentColor" viewBox="0 0 20 20">
                                                        <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                                                    </svg>
                                                </button>
                                            </form>
                                        @else
                                            <span class="text-xs text-gray-400 dark:text-gray-500 italic cursor-help" title="Unassign from all roles to delete.">Locked</span>
                                        @endif
                                    @endcan
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="px-4 py-8 text-center text-gray-500 dark:text-gray-400">
                                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                                    </svg>
                                    <p class="mt-2 text-sm font-semibold">{{ __('No permissions registered') }}</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Create Permission Form (1/3 width) -->
        @can('create-permissions')
            <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-150 dark:border-gray-700 shadow-md p-6 self-start">
                <h3 class="text-sm font-bold text-gray-800 dark:text-gray-200 uppercase tracking-wider mb-4 border-b dark:border-gray-700 pb-2">
                    {{ __('Quick Add Permission') }}
                </h3>

                <form method="POST" action="{{ route('admin.permissions.store') }}" class="space-y-4">
                    @csrf

                    <label class="block text-sm">
                        <span class="text-gray-755 dark:text-gray-400 font-semibold">{{ __('Permission Name') }}</span>
                        <input type="text" name="name" value="{{ old('name') }}" required placeholder="e.g. edit attendance, etc." class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray rounded-md form-input @error('name') border-red-650 focus:border-red-400 focus:shadow-outline-red @enderror" />
                        <p class="text-[10px] text-gray-400 dark:text-gray-500 mt-1">Spaces will be replaced by dashes (lowercase).</p>
                        @error('name')
                            <span class="text-xs text-red-600 dark:text-red-405 mt-1 block">{{ $message }}</span>
                        @enderror
                    </label>

                    <div class="pt-4 border-t dark:border-gray-750 flex justify-end">
                        <button type="submit" class="w-full px-4 py-2 text-sm font-medium leading-5 text-white transition-colors duration-150 bg-purple-600 border border-transparent rounded-lg active:bg-purple-600 hover:bg-purple-700 focus:outline-none focus:shadow-outline-purple">
                            {{ __('Add Permission') }}
                        </button>
                    </div>
                </form>
            </div>
        @endcan
    </div>
</x-app-layout>
