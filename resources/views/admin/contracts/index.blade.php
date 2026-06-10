<x-app-layout>
    <!-- Page title & Actions -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 my-6">
        <div>
            <h2 class="text-2xl font-semibold text-gray-700 dark:text-gray-200">
                {{ __('Contract Management') }}
            </h2>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                Configure work shifts, check-in bounds, checkout times, and WFO location requirements.
            </p>
        </div>
        @can('create-contracts')
            <a href="{{ route('admin.contracts.create') }}" class="flex items-center justify-between px-4 py-2 text-sm font-medium leading-5 text-white transition-colors duration-150 bg-purple-600 border border-transparent rounded-lg active:bg-purple-600 hover:bg-purple-700 focus:outline-none focus:shadow-outline-purple">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                <span>{{ __('Create Contract') }}</span>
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

    <!-- Contracts Table Card -->
    <div class="w-full mb-8 overflow-hidden rounded-lg shadow-xs border border-gray-150 dark:border-gray-700">
        <div class="w-full overflow-x-auto">
            <table class="w-full whitespace-no-wrap">
                <thead>
                    <tr class="text-xs font-semibold tracking-wide text-left text-gray-500 uppercase border-b dark:border-gray-700 bg-gray-50 dark:text-gray-400 dark:bg-gray-800">
                        <th class="px-4 py-3">{{ __('Name') }}</th>
                        <th class="px-4 py-3">{{ __('Location Type') }}</th>
                        <th class="px-4 py-3">{{ __('Check-In window') }}</th>
                        <th class="px-4 py-3">{{ __('Check-Out Time') }}</th>
                        <th class="px-4 py-3">{{ __('Assigned Users') }}</th>
                        <th class="px-4 py-3 text-right">{{ __('Actions') }}</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y dark:divide-gray-700 dark:bg-gray-800">
                    @forelse($contracts as $contract)
                        <tr class="text-gray-700 dark:text-gray-400">
                            <td class="px-4 py-3">
                                <div class="text-sm font-semibold text-gray-800 dark:text-gray-200">
                                    {{ $contract->name }}
                                </div>
                            </td>
                            <td class="px-4 py-3 text-xs">
                                <span class="px-2 py-1 font-semibold leading-tight rounded-full {{ $contract->work_type === 'WFO' ? 'bg-blue-100 text-blue-700 dark:bg-blue-900/40 dark:text-blue-300' : ($contract->work_type === 'WFH' ? 'bg-teal-100 text-teal-700 dark:bg-teal-900/40 dark:text-teal-300' : 'bg-orange-100 text-orange-700 dark:bg-orange-900/40 dark:text-orange-300') }}">
                                    {{ $contract->work_type }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-sm">
                                <code class="px-1.5 py-0.5 rounded bg-gray-100 dark:bg-gray-950 font-mono text-xs text-purple-600 dark:text-purple-400">
                                    {{ substr($contract->checkin_start, 0, 5) }}
                                </code>
                                <span class="text-gray-400 mx-1">s/d</span>
                                <code class="px-1.5 py-0.5 rounded bg-gray-100 dark:bg-gray-950 font-mono text-xs text-purple-600 dark:text-purple-400">
                                    {{ substr($contract->checkin_end, 0, 5) }}
                                </code>
                            </td>
                            <td class="px-4 py-3 text-sm font-mono font-semibold text-gray-850 dark:text-gray-200">
                                {{ substr($contract->checkout_time, 0, 5) }}
                            </td>
                            <td class="px-4 py-3 text-sm">
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-300">
                                    {{ $contract->users_count }} users
                                </span>
                            </td>
                            <td class="px-4 py-3 text-sm text-right">
                                <div class="flex justify-end items-center space-x-2">
                                    @can('edit-contracts')
                                        <a href="{{ route('admin.contracts.edit', $contract->id) }}" class="flex items-center justify-between px-2 py-2 text-sm font-medium leading-5 text-purple-600 rounded-lg dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-700 focus:outline-none focus:shadow-outline-purple" aria-label="Edit">
                                            <svg class="w-5 h-5" aria-hidden="true" fill="currentColor" viewBox="0 0 20 20">
                                                <path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z"></path>
                                            </svg>
                                        </a>
                                    @endcan

                                    @can('delete-contracts')
                                        @if($contract->users_count === 0)
                                            <form method="POST" action="{{ route('admin.contracts.destroy', $contract->id) }}" class="inline" onsubmit="return confirm('Are you sure you want to delete this contract?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="flex items-center justify-between px-2 py-2 text-sm font-medium leading-5 text-red-650 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700 focus:outline-none focus:shadow-outline-purple" aria-label="Delete">
                                                    <svg class="w-5 h-5" aria-hidden="true" fill="currentColor" viewBox="0 0 20 20">
                                                        <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                                                    </svg>
                                                </button>
                                            </form>
                                        @else
                                            <span class="text-xs text-gray-400 dark:text-gray-500 italic cursor-help" title="Unassign contract from all users to delete.">Locked</span>
                                        @endif
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-gray-500 dark:text-gray-400">
                                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                                <p class="mt-2 text-sm font-semibold">{{ __('No contracts registered') }}</p>
                                <p class="text-xs text-gray-400 mt-1">{{ __('Get started by creating a new work shift contract.') }}</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
