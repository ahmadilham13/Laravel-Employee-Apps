<x-app-layout>
    <!-- Page title & Actions -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 my-6">
        <div>
            <h2 class="text-2xl font-semibold text-gray-700 dark:text-gray-200">
                {{ __('User Management') }}
            </h2>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                Manage your organization's employees, their roles, and system access.
            </p>
        </div>
        @can('create-users')
            <a href="{{ route('admin.users.create') }}" class="flex items-center justify-between px-4 py-2 text-sm font-medium leading-5 text-white transition-colors duration-150 bg-purple-600 border border-transparent rounded-lg active:bg-purple-600 hover:bg-purple-700 focus:outline-none focus:shadow-outline-purple">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                <span>{{ __('Add User') }}</span>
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

    <!-- Table Card Container -->
    <div class="w-full mb-8 overflow-hidden rounded-lg shadow-xs border border-gray-150 dark:border-gray-700">
        <!-- Table Controls (Search & Header Info) -->
        <div class="p-4 bg-white dark:bg-gray-800 border-b border-gray-150 dark:border-gray-700 flex flex-col sm:flex-row justify-between items-center gap-4">
            <div class="text-sm font-medium text-gray-600 dark:text-gray-400">
                {{ __('All Employees') }} 
                <span class="px-2 py-0.5 rounded-full text-xs bg-purple-100 dark:bg-purple-900/40 text-purple-700 dark:text-purple-300 ml-1">
                    {{ $users->total() }}
                </span>
            </div>
            
            <form method="GET" action="{{ route('admin.users.index') }}" class="w-full sm:w-80 relative text-gray-500 focus-within:text-purple-600 dark:focus-within:text-purple-400">
                <input type="text" name="search" value="{{ $search }}" placeholder="Search by name or email..." class="block w-full pl-10 pr-10 text-sm text-black dark:text-gray-300 border border-gray-300 dark:border-gray-650 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:focus:shadow-outline-gray rounded-md form-input" />
                <div class="absolute inset-y-0 left-0 flex items-center ml-3 pointer-events-none">
                    <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </div>
                @if($search)
                    <a href="{{ route('admin.users.index') }}" class="absolute inset-y-0 right-0 flex items-center pr-3 text-sm text-gray-400 hover:text-gray-600 dark:hover:text-gray-200">
                        Clear
                    </a>
                @endif
            </form>
        </div>

        <div class="w-full overflow-x-auto">
            <table class="w-full whitespace-no-wrap">
                <thead>
                    <tr class="text-xs font-semibold tracking-wide text-left text-gray-500 uppercase border-b dark:border-gray-700 bg-gray-50 dark:text-gray-400 dark:bg-gray-800">
                        <th class="px-4 py-3">{{ __('Employee') }}</th>
                        <th class="px-4 py-3">{{ __('Email') }}</th>
                        <th class="px-4 py-3">{{ __('Status') }}</th>
                        <th class="px-4 py-3">{{ __('Roles') }}</th>
                        <th class="px-4 py-3">{{ __('Contract') }}</th>
                        <th class="px-4 py-3">{{ __('Joined Date') }}</th>
                        <th class="px-4 py-3 text-right">{{ __('Actions') }}</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y dark:divide-gray-700 dark:bg-gray-800">
                    @forelse($users as $user)
                        <tr class="text-gray-700 dark:text-gray-400">
                            <td class="px-4 py-3">
                                <div class="flex items-center text-sm">
                                    <!-- Avatar with inset shadow -->
                                    <div class="relative w-8 h-8 mr-3 rounded-full shadow-inner overflow-hidden">
                                        <img src="{{ $user->profile_photo_url }}" alt="{{ $user->name }}" class="object-cover w-full h-full">
                                    </div>
                                    <div>
                                        <p class="font-semibold text-gray-800 dark:text-gray-200">
                                            {{ $user->name }}
                                            @if(auth()->id() === $user->id)
                                                <span class="ml-1.5 px-2 py-0.5 rounded text-[10px] font-medium bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-300">You</span>
                                            @endif
                                        </p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-3 text-sm">
                                {{ $user->email }}
                            </td>
                            <td class="px-4 py-3 text-xs">
                                @if($user->status === 'active')
                                    <span class="px-2 py-1 font-semibold leading-tight rounded-full bg-green-100 text-green-700 dark:bg-green-700 dark:text-green-100">
                                        {{ ucfirst($user->status) }}
                                    </span>
                                @elseif($user->status === 'inactive')
                                    <span class="px-2 py-1 font-semibold leading-tight rounded-full bg-gray-100 text-gray-700 dark:bg-gray-700 dark:text-gray-100">
                                        {{ ucfirst($user->status) }}
                                    </span>
                                @else
                                    <span class="px-2 py-1 font-semibold leading-tight rounded-full bg-red-100 text-red-700 dark:bg-red-700 dark:text-red-100">
                                        {{ ucfirst($user->status) }}
                                    </span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-xs">
                                <div class="flex flex-wrap gap-1">
                                    @forelse($user->roles as $role)
                                        <span class="px-2 py-1 font-semibold leading-tight rounded-full {{ $role->name === 'super-admin' ? 'bg-red-100 text-red-700 dark:bg-red-700 dark:text-red-100' : ($role->name === 'admin' ? 'bg-orange-100 text-orange-700 dark:bg-orange-700 dark:text-orange-100' : 'bg-purple-100 text-purple-700 dark:bg-purple-700 dark:text-purple-100') }}">
                                            {{ $role->name }}
                                        </span>
                                    @empty
                                        <span class="text-xs text-gray-400 italic">{{ __('No role') }}</span>
                                    @endforelse
                                </div>
                            </td>
                            <td class="px-4 py-3 text-xs">
                                @if($user->contract)
                                    <span class="px-2 py-1 font-semibold leading-tight rounded-full bg-blue-100 text-blue-700 dark:bg-blue-900/40 dark:text-blue-300 border border-blue-200 dark:border-blue-800">
                                        {{ $user->contract->name }} ({{ $user->contract->work_type }})
                                    </span>
                                @else
                                    <span class="text-xs text-gray-400 italic">{{ __('No contract') }}</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-sm">
                                {{ $user->created_at->format('M d, Y') }}
                            </td>
                            <td class="px-4 py-3 text-sm text-right">
                                <div class="flex justify-end items-center space-x-2 text-sm">
                                    @can('edit-users')
                                        @if($user->status === 'inactive')
                                            <form method="POST" action="{{ route('admin.users.resend-verification', $user) }}" class="inline" title="Resend Verification Email (Sent: {{ $user->verification_sent_count }})">
                                                @csrf
                                                <button type="submit" class="flex items-center justify-between px-2 py-2 text-sm font-medium leading-5 text-blue-600 rounded-lg dark:text-blue-400 hover:bg-gray-100 dark:hover:bg-gray-700 focus:outline-none focus:shadow-outline-purple" aria-label="Resend Verification">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                                    </svg>
                                                </button>
                                            </form>
                                        @endif
                                        <a href="{{ route('admin.users.edit', $user) }}" class="flex items-center justify-between px-2 py-2 text-sm font-medium leading-5 text-purple-600 rounded-lg dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-700 focus:outline-none focus:shadow-outline-purple" aria-label="Edit">
                                            <svg class="w-5 h-5" aria-hidden="true" fill="currentColor" viewBox="0 0 20 20">
                                                <path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z"></path>
                                            </svg>
                                        </a>
                                    @endcan

                                    @can('delete-users')
                                        @if(auth()->id() !== $user->id && !($user->hasRole('super-admin') && \App\Models\User::role('super-admin')->count() <= 1))
                                            <form method="POST" action="{{ route('admin.users.destroy', $user) }}" class="inline" onsubmit="return confirm('Are you sure you want to delete this user? This action cannot be undone.');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="flex items-center justify-between px-2 py-2 text-sm font-medium leading-5 text-red-600 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700 focus:outline-none focus:shadow-outline-purple" aria-label="Delete">
                                                    <svg class="w-5 h-5" aria-hidden="true" fill="currentColor" viewBox="0 0 20 20">
                                                        <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                                                    </svg>
                                                </button>
                                            </form>
                                        @endif
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-gray-500 dark:text-gray-400">
                                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                                </svg>
                                <p class="mt-2 text-sm font-semibold">{{ __('No employees found') }}</p>
                                <p class="text-xs text-gray-400 mt-1">{{ __('Try searching for a different name or email.') }}</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination Footer -->
        @if($users->hasPages())
            <div class="grid px-4 py-3 text-xs font-semibold tracking-wide text-gray-500 uppercase border-t dark:border-gray-700 bg-gray-50 sm:grid-cols-9 dark:text-gray-400 dark:bg-gray-800">
                <span class="flex items-center col-span-3">
                    Showing {{ $users->firstItem() }}-{{ $users->lastItem() }} of {{ $users->total() }}
                </span>
                <span class="col-span-2"></span>
                <!-- Pagination links -->
                <span class="flex col-span-4 mt-2 sm:mt-auto sm:justify-end">
                    {{ $users->links() }}
                </span>
            </div>
        @endif
    </div>
</x-app-layout>
