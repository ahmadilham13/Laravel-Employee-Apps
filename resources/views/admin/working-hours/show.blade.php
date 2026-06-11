<x-app-layout>
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h2 class="text-2xl font-semibold text-gray-700 dark:text-gray-200">
                Working Hours: {{ $user->name }}
            </h2>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                Detailed breakdown of {{ $user->name }}'s working hours, overtime, and hour deficits.
            </p>
        </div>
        <a href="{{ route('admin.working-hours.index') }}" class="px-4 py-2 text-sm font-medium leading-5 text-gray-700 transition-colors duration-150 border border-gray-300 rounded-lg dark:text-gray-400 dark:border-gray-600 hover:bg-gray-100 dark:hover:bg-gray-800 focus:outline-none focus:shadow-outline-gray flex items-center">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            Back to Summary
        </a>
    </div>

    @php
        $formatMinutes = function ($minutes) {
            if (!$minutes) return '0h 0m';
            $h = floor($minutes / 60);
            $m = $minutes % 60;
            return "{$h}h {$m}m";
        };
    @endphp

    <!-- Summary Cards -->
    <div class="grid gap-6 mb-8 md:grid-cols-2 xl:grid-cols-4">
        <!-- Weekly Work -->
        <div class="flex items-center p-4 bg-white rounded-lg shadow-xs dark:bg-gray-800 border border-gray-150 dark:border-gray-700">
            <div class="p-3 mr-4 text-blue-500 bg-blue-100 rounded-full dark:text-blue-100 dark:bg-blue-500">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
            <div>
                <p class="mb-2 text-sm font-medium text-gray-600 dark:text-gray-400">
                    {{ __('Weekly Work Duration') }}
                </p>
                <p class="text-lg font-semibold text-gray-700 dark:text-gray-200">
                    {{ $formatMinutes($weeklySummary['total_work_minutes']) }}
                </p>
            </div>
        </div>

        <!-- Monthly Work -->
        <div class="flex items-center p-4 bg-white rounded-lg shadow-xs dark:bg-gray-800 border border-gray-150 dark:border-gray-700">
            <div class="p-3 mr-4 text-purple-500 bg-purple-100 rounded-full dark:text-purple-100 dark:bg-purple-500">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                </svg>
            </div>
            <div>
                <p class="mb-2 text-sm font-medium text-gray-600 dark:text-gray-400">
                    {{ __('Monthly Work Duration') }}
                </p>
                <p class="text-lg font-semibold text-gray-700 dark:text-gray-200">
                    {{ $formatMinutes($monthlySummary['total_work_minutes']) }}
                </p>
            </div>
        </div>

        <!-- Monthly Overtime -->
        <div class="flex items-center p-4 bg-white rounded-lg shadow-xs dark:bg-gray-800 border border-gray-150 dark:border-gray-700">
            <div class="p-3 mr-4 text-green-500 bg-green-100 rounded-full dark:text-green-100 dark:bg-green-500">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                </svg>
            </div>
            <div>
                <p class="mb-2 text-sm font-medium text-gray-600 dark:text-gray-400">
                    {{ __('Monthly Overtime') }}
                </p>
                <p class="text-lg font-semibold text-gray-700 dark:text-gray-200">
                    {{ $formatMinutes($monthlySummary['total_overtime_minutes']) }}
                </p>
            </div>
        </div>

        <!-- Monthly Deficit -->
        <div class="flex items-center p-4 bg-white rounded-lg shadow-xs dark:bg-gray-800 border border-gray-150 dark:border-gray-700">
            <div class="p-3 mr-4 text-red-500 bg-red-100 rounded-full dark:text-red-100 dark:bg-red-500">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 17h8m0 0V9m0 8l-8-8-4 4-6-6"></path>
                </svg>
            </div>
            <div>
                <p class="mb-2 text-sm font-medium text-gray-600 dark:text-gray-400">
                    {{ __('Monthly Hour Deficit') }}
                </p>
                <p class="text-lg font-semibold text-gray-700 dark:text-gray-200">
                    {{ $formatMinutes($monthlySummary['total_deficit_minutes']) }}
                </p>
            </div>
        </div>
    </div>

    <!-- Filters and Table -->
    <div class="w-full bg-white rounded-lg shadow-md dark:bg-gray-800 border border-gray-150 dark:border-gray-700 mb-8 overflow-hidden">
        <div class="p-4 border-b dark:border-gray-700 flex flex-col md:flex-row md:items-center justify-between gap-4 bg-gray-50 dark:bg-gray-800">
            <h3 class="text-lg font-semibold text-gray-700 dark:text-gray-200">
                {{ __('Daily Attendance Logs') }}
            </h3>
            
            <form method="GET" action="{{ route('admin.working-hours.show', $user->id) }}" class="flex items-center gap-2">
                <input type="month" name="month" value="{{ $month }}" class="block w-full text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray rounded-md form-input" onchange="this.form.submit()">
            </form>
        </div>

        <div class="w-full overflow-x-auto">
            <table class="w-full whitespace-no-wrap">
                <thead>
                    <tr class="text-xs font-semibold tracking-wide text-left text-gray-500 uppercase border-b dark:border-gray-700 bg-gray-50 dark:text-gray-400 dark:bg-gray-800">
                        <th class="px-4 py-3">{{ __('Date') }}</th>
                        <th class="px-4 py-3">{{ __('Check-In') }}</th>
                        <th class="px-4 py-3">{{ __('Check-Out') }}</th>
                        <th class="px-4 py-3">{{ __('Work Duration') }}</th>
                        <th class="px-4 py-3">{{ __('Overtime') }}</th>
                        <th class="px-4 py-3">{{ __('Hour Deficit') }}</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y dark:divide-gray-700 dark:bg-gray-800">
                    @forelse($attendances as $log)
                        <tr class="text-gray-700 dark:text-gray-400">
                            <td class="px-4 py-3 text-sm font-medium">
                                {{ \Carbon\Carbon::parse($log->date)->format('D, d M Y') }}
                            </td>
                            <td class="px-4 py-3 text-sm">
                                {{ $log->checkin_time ? \Carbon\Carbon::parse($log->checkin_time)->format('H:i') : '-' }}
                            </td>
                            <td class="px-4 py-3 text-sm">
                                {{ $log->checkout_time ? \Carbon\Carbon::parse($log->checkout_time)->format('H:i') : '-' }}
                            </td>
                            <td class="px-4 py-3 text-sm">
                                @if($log->work_duration_minutes)
                                    <span class="px-2 py-1 font-semibold leading-tight text-blue-700 bg-blue-100 rounded-full dark:text-white dark:bg-blue-700">
                                        {{ $formatMinutes($log->work_duration_minutes) }}
                                    </span>
                                @else
                                    -
                                @endif
                            </td>
                            <td class="px-4 py-3 text-sm">
                                @if($log->overtime_minutes > 0)
                                    <span class="px-2 py-1 font-semibold leading-tight text-green-700 bg-green-100 rounded-full dark:bg-green-700 dark:text-green-100">
                                        +{{ $formatMinutes($log->overtime_minutes) }}
                                    </span>
                                @else
                                    -
                                @endif
                            </td>
                            <td class="px-4 py-3 text-sm">
                                @if($log->deficit_minutes > 0)
                                    <span class="px-2 py-1 font-semibold leading-tight text-red-700 bg-red-100 rounded-full dark:text-red-100 dark:bg-red-700">
                                        -{{ $formatMinutes($log->deficit_minutes) }}
                                    </span>
                                @else
                                    -
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-6 text-sm text-center text-gray-500 dark:text-gray-400">
                                {{ __('No attendance records found for this month.') }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($attendances->hasPages())
            <div class="px-4 py-3 border-t dark:border-gray-700 bg-gray-50 dark:bg-gray-800">
                {{ $attendances->links() }}
            </div>
        @endif
    </div>
</x-app-layout>
