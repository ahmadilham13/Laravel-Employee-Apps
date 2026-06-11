<x-app-layout>
    <div class="mb-6">
        <h2 class="text-2xl font-semibold text-gray-700 dark:text-gray-200">
            {{ __('Employee Working Hours Summary') }}
        </h2>
        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
            Monitor total working hours, overtime, and deficits of all employees.
        </p>
    </div>

    @php
        $formatMinutes = function ($minutes) {
            if (!$minutes) return '-';
            $h = floor($minutes / 60);
            $m = $minutes % 60;
            return "{$h}h {$m}m";
        };
    @endphp

    <div class="w-full mb-8 overflow-hidden bg-white rounded-lg shadow-md dark:bg-gray-800 border border-gray-150 dark:border-gray-700">
        <!-- Header & Filters -->
        <div class="p-4 border-b dark:border-gray-700 flex flex-col md:flex-row md:items-center justify-between gap-4 bg-gray-50 dark:bg-gray-800">
            <h3 class="text-lg font-semibold text-gray-700 dark:text-gray-200">
                {{ __('Monthly Recaps') }}
            </h3>
            <div class="flex items-center gap-3">
                <form method="GET" action="{{ route('admin.working-hours.index') }}" class="flex items-center gap-2">
                    <input type="month" name="month" value="{{ $month }}" class="block w-full text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray rounded-md form-input" onchange="this.form.submit()">
                </form>
                <a href="{{ route('admin.working-hours.export', ['month' => $month]) }}" class="px-4 py-2 text-sm font-medium leading-5 text-white transition-colors duration-150 bg-green-600 border border-transparent rounded-lg active:bg-green-600 hover:bg-green-700 focus:outline-none focus:shadow-outline-green flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-3 3m0 0l-3-3m3 3V4"></path>
                    </svg>
                    Export to CSV
                </a>
            </div>
        </div>

        <!-- Table -->
        <div class="w-full overflow-x-auto">
            <table class="w-full whitespace-no-wrap">
                <thead>
                    <tr class="text-xs font-semibold tracking-wide text-left text-gray-500 uppercase border-b dark:border-gray-700 bg-gray-50 dark:text-gray-400 dark:bg-gray-800">
                        <th class="px-4 py-3">{{ __('Employee') }}</th>
                        <th class="px-4 py-3">{{ __('Total Working Hours') }}</th>
                        <th class="px-4 py-3">{{ __('Total Overtime') }}</th>
                        <th class="px-4 py-3">{{ __('Total Deficit') }}</th>
                        <th class="px-4 py-3">{{ __('Actions') }}</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y dark:divide-gray-700 dark:bg-gray-800">
                    @forelse($users as $user)
                        <tr class="text-gray-700 dark:text-gray-400 hover:bg-gray-50 dark:hover:bg-gray-700">
                            <!-- User Info -->
                            <td class="px-4 py-3">
                                <div class="flex items-center text-sm">
                                    <div class="relative hidden w-8 h-8 mr-3 rounded-full md:block">
                                        <img class="object-cover w-full h-full rounded-full" src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&color=7F9CF5&background=EBF4FF" alt="" loading="lazy" />
                                        <div class="absolute inset-0 rounded-full shadow-inner" aria-hidden="true"></div>
                                    </div>
                                    <div>
                                        <p class="font-semibold text-gray-800 dark:text-gray-200">{{ $user->name }}</p>
                                        <p class="text-xs text-gray-500 dark:text-gray-400">{{ $user->email }}</p>
                                    </div>
                                </div>
                            </td>
                            
                            <!-- Total Work -->
                            <td class="px-4 py-3 text-sm">
                                @if($user->monthly_work_minutes)
                                    <span class="px-2 py-1 font-semibold leading-tight text-blue-700 bg-blue-100 rounded-full dark:text-white dark:bg-blue-700">
                                        {{ $formatMinutes($user->monthly_work_minutes) }}
                                    </span>
                                @else
                                    <span class="text-gray-500 dark:text-gray-400">-</span>
                                @endif
                            </td>

                            <!-- Overtime -->
                            <td class="px-4 py-3 text-sm">
                                @if($user->monthly_overtime_minutes > 0)
                                    <span class="px-2 py-1 font-semibold leading-tight text-green-700 bg-green-100 rounded-full dark:bg-green-700 dark:text-green-100">
                                        +{{ $formatMinutes($user->monthly_overtime_minutes) }}
                                    </span>
                                @else
                                    <span class="text-gray-500 dark:text-gray-400">-</span>
                                @endif
                            </td>

                            <!-- Deficit -->
                            <td class="px-4 py-3 text-sm">
                                @if($user->monthly_deficit_minutes > 0)
                                    <span class="px-2 py-1 font-semibold leading-tight text-red-700 bg-red-100 rounded-full dark:text-red-100 dark:bg-red-700">
                                        -{{ $formatMinutes($user->monthly_deficit_minutes) }}
                                    </span>
                                @else
                                    <span class="text-gray-500 dark:text-gray-400">-</span>
                                @endif
                            </td>

                            <!-- Actions -->
                            <td class="px-4 py-3 text-sm">
                                <a href="{{ route('admin.working-hours.show', $user->id) }}" class="flex items-center justify-between px-2 py-2 text-sm font-medium leading-5 text-purple-600 rounded-lg dark:text-gray-400 focus:outline-none focus:shadow-outline-gray hover:bg-gray-100 dark:hover:bg-gray-700 w-max" aria-label="Detail">
                                    <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                    </svg>
                                    Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-4 py-6 text-sm text-center text-gray-500 dark:text-gray-400">
                                {{ __('No employees found.') }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($users->hasPages())
            <div class="px-4 py-3 border-t dark:border-gray-700 bg-gray-50 dark:bg-gray-800">
                {{ $users->links() }}
            </div>
        @endif
    </div>
</x-app-layout>
