<x-app-layout>
    <!-- Page title -->
    <div class="my-6">
        <h2 class="text-2xl font-semibold text-gray-700 dark:text-gray-200">
            {{ __('Attendance Logs Monitoring') }}
        </h2>
        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
            Track daily logs, identify employee lateness or early checkouts, and review transparent early leaving reasons.
        </p>
    </div>
    
    <!-- View Switcher Tabs -->
    <div class="flex border-b border-gray-150 dark:border-gray-700 mb-6">
        <a href="{{ route('admin.attendance-logs.index', ['view' => 'list']) }}" 
           class="inline-flex items-center px-4 py-2 text-sm font-medium border-b-2 border-purple-600 text-purple-600 dark:text-purple-400">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
            </svg>
            {{ __('List View') }}
        </a>
        <a href="{{ route('admin.attendance-logs.index', ['view' => 'calendar']) }}" 
           class="inline-flex items-center px-4 py-2 text-sm font-medium border-b-2 border-transparent text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-300">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
            </svg>
            {{ __('Calendar View') }}
        </a>
    </div>

    <!-- Table Card Container -->
    <div class="w-full mb-8 overflow-hidden rounded-lg shadow-xs border border-gray-150 dark:border-gray-700 bg-white dark:bg-gray-800">
        
        <!-- Table Controls (Search, Date & Info) -->
        <form method="GET" action="{{ route('admin.attendance-logs.index') }}" class="p-4 border-b border-gray-150 dark:border-gray-700 flex flex-col md:flex-row justify-between items-center gap-4">
            <div class="text-sm font-medium text-gray-650 dark:text-gray-400">
                {{ __('All Records') }} 
                <span class="px-2 py-0.5 rounded-full text-xs bg-purple-100 dark:bg-purple-900/40 text-purple-700 dark:text-purple-300 ml-1">
                    {{ $attendances->total() }}
                </span>
            </div>
            
            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2 w-full md:w-auto">
                <!-- Date Filter -->
                <input type="date" name="date" value="{{ $date }}" class="text-sm text-black dark:text-gray-300 border border-gray-300 dark:border-gray-650 dark:bg-gray-700 rounded-md focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:focus:shadow-outline-gray form-input" />

                <!-- Search Input -->
                <div class="relative text-gray-500 focus-within:text-purple-600 dark:focus-within:text-purple-400 w-full sm:w-64">
                    <input type="text" name="search" value="{{ $search }}" placeholder="Search employee..." class="block w-full pl-8 pr-10 text-sm text-black dark:text-gray-300 border border-gray-300 dark:border-gray-650 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:focus:shadow-outline-gray rounded-md form-input" />
                    <div class="absolute inset-y-0 left-0 flex items-center ml-2.5 pointer-events-none">
                        <svg class="h-4 w-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                    </div>
                </div>

                <div class="flex items-center gap-2">
                    <button type="submit" class="px-4 py-2 text-sm font-medium leading-5 text-white transition-colors duration-150 bg-purple-600 border border-transparent rounded-lg active:bg-purple-600 hover:bg-purple-700 focus:outline-none focus:shadow-outline-purple">
                        {{ __('Filter') }}
                    </button>
                    @if($search || $date)
                        <a href="{{ route('admin.attendance-logs.index') }}" class="px-4 py-2 text-sm font-medium leading-5 text-gray-700 transition-colors duration-150 border border-gray-300 rounded-lg dark:text-gray-450 dark:border-gray-650 hover:bg-gray-100 dark:hover:bg-gray-700 focus:outline-none focus:shadow-outline-gray">
                            {{ __('Clear') }}
                        </a>
                    @endif
                </div>
            </div>
        </form>

        <!-- Logs Table -->
        <div class="w-full overflow-x-auto">
            <table class="w-full whitespace-no-wrap">
                <thead>
                    <tr class="text-xs font-semibold tracking-wide text-left text-gray-500 uppercase border-b dark:border-gray-700 bg-gray-50 dark:text-gray-400 dark:bg-gray-800">
                        <th class="px-4 py-3">{{ __('Employee') }}</th>
                        <th class="px-4 py-3">{{ __('Shift Contract') }}</th>
                        <th class="px-4 py-3">{{ __('Date') }}</th>
                        <th class="px-4 py-3">{{ __('Check-In Info') }}</th>
                        <th class="px-4 py-3">{{ __('Checkout Status') }}</th>
                        <th class="px-4 py-3">{{ __('Reason') }}</th>
                        <th class="px-4 py-3 text-right">{{ __('Actions') }}</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y dark:divide-gray-700 dark:bg-gray-800">
                    @forelse($attendances as $log)
                        <tr class="text-gray-700 dark:text-gray-400">
                            <!-- Employee Name & Email -->
                            <td class="px-4 py-3">
                                <div class="flex items-center text-sm">
                                    <div class="relative w-8 h-8 mr-3 rounded-full shadow-inner overflow-hidden">
                                        <img src="{{ $log->user->profile_photo_url }}" alt="{{ $log->user->name }}" class="object-cover w-full h-full">
                                    </div>
                                    <div>
                                        <p class="font-semibold text-gray-800 dark:text-gray-200">{{ $log->user->name }}</p>
                                        <p class="text-xs text-gray-500 dark:text-gray-400">{{ $log->user->email }}</p>
                                    </div>
                                </div>
                            </td>

                            <!-- Contract Type -->
                            <td class="px-4 py-3 text-xs">
                                @if($log->user->contract)
                                    <span class="px-2 py-1 font-semibold leading-tight rounded bg-blue-100 text-blue-700 dark:bg-blue-900/40 dark:text-blue-300">
                                        {{ $log->user->contract->name }} ({{ $log->user->contract->work_type }})
                                    </span>
                                @else
                                    <span class="text-xs text-gray-400 italic">{{ __('No contract') }}</span>
                                @endif
                            </td>

                            <!-- Date -->
                            <td class="px-4 py-3 text-sm">
                                {{ $log->date->format('M d, Y') }}
                            </td>

                            <!-- Checkin Time & Status -->
                            <td class="px-4 py-3">
                                <div class="text-sm">
                                    <p class="font-semibold text-gray-800 dark:text-gray-250 font-mono">{{ substr($log->checkin_time, 0, 5) }}</p>
                                    <p class="mt-1">
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase leading-none {{ $log->checkin_status === 'ontime' ? 'bg-green-100 text-green-700 dark:bg-green-900/40 dark:text-green-300' : 'bg-red-100 text-red-700 dark:bg-red-900/40 dark:text-red-300' }}">
                                            {{ $log->checkin_status }}
                                        </span>
                                    </p>
                                    @if($log->checkin_latitude && $log->checkin_longitude)
                                        <p class="text-[10px] text-gray-400 dark:text-gray-500 mt-1 font-mono">
                                            Coords: {{ round($log->checkin_latitude, 5) }}, {{ round($log->checkin_longitude, 5) }}
                                        </p>
                                    @endif
                                </div>
                            </td>

                            <!-- Checkout Time & Status -->
                            <td class="px-4 py-3">
                                @if($log->checkout_time)
                                    <div class="text-sm">
                                        <p class="font-semibold text-gray-800 dark:text-gray-250 font-mono">{{ substr($log->checkout_time, 0, 5) }}</p>
                                        <p class="mt-1">
                                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase leading-none {{ $log->checkout_status === 'normal' ? 'bg-green-100 text-green-700 dark:bg-green-900/40 dark:text-green-300' : 'bg-orange-100 text-orange-700 dark:bg-orange-900/40 dark:text-orange-300' }}">
                                                {{ str_replace('_', ' ', $log->checkout_status) }}
                                            </span>
                                        </p>
                                        @if($log->checkout_latitude && $log->checkout_longitude)
                                            <p class="text-[10px] text-gray-400 dark:text-gray-500 mt-1 font-mono">
                                                Coords: {{ round($log->checkout_latitude, 5) }}, {{ round($log->checkout_longitude, 5) }}
                                            </p>
                                        @endif
                                    </div>
                                @else
                                    <span class="text-xs text-gray-400 italic">{{ __('Not Checked Out') }}</span>
                                @endif
                            </td>

                            <!-- Early Leaving Reason -->
                            <td class="px-4 py-3 text-sm max-w-xs truncate" title="{{ $log->early_leaving_reason }}">
                                @if($log->early_leaving_reason)
                                    <p class="text-gray-600 dark:text-gray-400 italic">
                                        "{{ $log->early_leaving_reason }}"
                                    </p>
                                @else
                                    <span class="text-xs text-gray-400 dark:text-gray-550 italic">-</span>
                                @endif
                            </td>
                            
                            <!-- Actions -->
                            <td class="px-4 py-3 text-sm text-right">
                                <a href="{{ route('admin.attendance-logs.edit', $log) }}" class="text-indigo-600 dark:text-indigo-400 hover:text-indigo-900 dark:hover:text-indigo-300 font-medium">
                                    {{ __('Edit') }}
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-8 text-center text-gray-500 dark:text-gray-400">
                                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                                </svg>
                                <p class="mt-2 text-sm font-semibold">{{ __('No attendance logs found') }}</p>
                                <p class="text-xs text-gray-400 mt-1">{{ __('Try searching for another user or filtering a different date.') }}</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination Footer -->
        @if($attendances->hasPages())
            <div class="grid px-4 py-3 text-xs font-semibold tracking-wide text-gray-500 uppercase border-t dark:border-gray-700 bg-gray-50 sm:grid-cols-9 dark:text-gray-400 dark:bg-gray-800">
                <span class="flex items-center col-span-3">
                    Showing {{ $attendances->firstItem() }}-{{ $attendances->lastItem() }} of {{ $attendances->total() }}
                </span>
                <span class="col-span-2"></span>
                <!-- Pagination links -->
                <span class="flex col-span-4 mt-2 sm:mt-auto sm:justify-end">
                    {{ $attendances->links() }}
                </span>
            </div>
        @endif
    </div>
</x-app-layout>
