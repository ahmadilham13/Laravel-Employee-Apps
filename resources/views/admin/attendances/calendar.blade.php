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
           class="inline-flex items-center px-4 py-2 text-sm font-medium border-b-2 border-transparent text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-300">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
            </svg>
            {{ __('List View') }}
        </a>
        <a href="{{ route('admin.attendance-logs.index', ['view' => 'calendar']) }}" 
           class="inline-flex items-center px-4 py-2 text-sm font-medium border-b-2 border-purple-600 text-purple-600 dark:text-purple-400">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
            </svg>
            {{ __('Calendar View') }}
        </a>
    </div>

    <!-- Table Card Container -->
    <div class="w-full mb-8 overflow-hidden rounded-lg shadow-xs border border-gray-150 dark:border-gray-700 bg-white dark:bg-gray-800">
        
        <!-- Table Controls (Month Selector) -->
        <form method="GET" action="{{ route('admin.attendance-logs.index') }}" class="p-4 border-b border-gray-150 dark:border-gray-700 flex flex-col sm:flex-row justify-between items-center gap-4">
            <input type="hidden" name="view" value="calendar" />
            <div class="text-sm font-medium text-gray-650 dark:text-gray-400">
                {{ __('Attendance Summary Matrix') }} 
                <span class="px-2 py-0.5 rounded-full text-xs bg-purple-100 dark:bg-purple-900/40 text-purple-700 dark:text-purple-300 ml-1">
                    {{ count($employees) }} {{ __('Employees') }}
                </span>
            </div>
            
            <div class="flex items-center gap-2">
                <input type="month" name="month" value="{{ $monthInput }}" class="text-sm text-black dark:text-gray-300 border border-gray-300 dark:border-gray-650 dark:bg-gray-700 rounded-md focus:border-purple-400 focus:outline-none focus:shadow-outline-purple form-input" />
                <button type="submit" class="px-4 py-2 text-sm font-medium leading-5 text-white transition-colors duration-150 bg-purple-600 border border-transparent rounded-lg active:bg-purple-600 hover:bg-purple-700 focus:outline-none focus:shadow-outline-purple">
                    {{ __('Filter') }}
                </button>
            </div>
        </form>

        <!-- Calendar Grid Table -->
        <div class="w-full overflow-x-auto">
            <table class="w-full whitespace-no-wrap">
                <thead>
                    <tr class="text-xs font-semibold tracking-wide text-left text-gray-500 uppercase border-b dark:border-gray-700 bg-gray-50 dark:text-gray-400 dark:bg-gray-800">
                        <th class="px-4 py-3 sticky left-0 bg-gray-50 dark:bg-gray-800 z-20 shadow-[2px_0_5px_rgba(0,0,0,0.05)]" style="min-width: 220px;">{{ __('Employee') }}</th>
                        @for($d = 1; $d <= $daysInMonth; $d++)
                            <th class="px-1 py-3 text-center border-l dark:border-gray-750" style="min-width: 38px;">{{ $d }}</th>
                        @endfor
                        <th class="px-2 py-3 text-center text-green-600 dark:text-green-400 border-l dark:border-gray-750" title="Present (Ontime / Late)">P</th>
                        <th class="px-2 py-3 text-center text-yellow-600 dark:text-yellow-400 border-l dark:border-gray-750" title="Late Check-In">L</th>
                        <th class="px-2 py-3 text-center text-blue-600 dark:text-blue-400 border-l dark:border-gray-750" title="Leave (Cuti)">C</th>
                        <th class="px-2 py-3 text-center text-red-600 dark:text-red-400 border-l dark:border-gray-750" title="Absent">A</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y dark:divide-gray-700 dark:bg-gray-800">
                    @forelse($employees as $employee)
                        @php
                            $presentCount = 0;
                            $lateCount = 0;
                            $leaveCount = 0;
                            $absentCount = 0;
                            
                            $logsByDay = [];
                            foreach ($employee->attendances as $att) {
                                $logsByDay[$att->date->day] = $att;
                            }
                            
                            $leaves = $employee->leaveRequests;
                        @endphp
                        <tr class="text-gray-700 dark:text-gray-400 hover:bg-gray-50/50 dark:hover:bg-gray-700/30">
                            <!-- Sticky Employee Column -->
                            <td class="px-4 py-3 sticky left-0 bg-white dark:bg-gray-800 z-10 shadow-[2px_0_5px_rgba(0,0,0,0.05)]">
                                <div class="flex items-center text-sm">
                                    <div class="relative w-8 h-8 mr-3 rounded-full shadow-inner overflow-hidden flex-shrink-0">
                                        <img src="{{ $employee->profile_photo_url }}" alt="{{ $employee->name }}" class="object-cover w-full h-full">
                                    </div>
                                    <div class="truncate">
                                        <p class="font-semibold text-gray-800 dark:text-gray-200 truncate" title="{{ $employee->name }}">{{ $employee->name }}</p>
                                        <p class="text-[10px] text-gray-500 dark:text-gray-400 truncate" title="{{ $employee->contract ? $employee->contract->name : __('No contract') }}">
                                            {{ $employee->contract ? $employee->contract->name : __('No contract') }}
                                        </p>
                                    </div>
                                </div>
                            </td>
                            
                            <!-- Calendar Days Columns -->
                            @for($d = 1; $d <= $daysInMonth; $d++)
                                @php
                                    $dateObj = \Carbon\Carbon::create($year, $month, $d);
                                    $isWeekend = $dateObj->isWeekend();
                                    $isFuture = false;
                                    $today = now();
                                    
                                    if ($year > $today->year || ($year == $today->year && $month > $today->month)) {
                                        $isFuture = true;
                                    } elseif ($year == $today->year && $month == $today->month && $d > $today->day) {
                                        $isFuture = true;
                                    }
                                    
                                    $logObj = $logsByDay[$d] ?? null;
                                    
                                    $isOnLeave = false;
                                    foreach($leaves as $leave) {
                                        $start = \Carbon\Carbon::parse($leave->start_date)->startOfDay();
                                        $end = \Carbon\Carbon::parse($leave->end_date)->endOfDay();
                                        if($dateObj->between($start, $end)) {
                                            $isOnLeave = true;
                                            break;
                                        }
                                    }
                                @endphp
                                <td class="px-0.5 py-3 text-center border-l dark:border-gray-750">
                                    @if($isOnLeave)
                                        @php $leaveCount++; @endphp
                                        <span class="inline-flex items-center justify-center w-6 h-6 text-xs font-bold bg-blue-100 dark:bg-blue-900/40 text-blue-700 dark:text-blue-300 rounded-full cursor-help" title="Cuti (Approved Leave)">
                                            C
                                        </span>
                                    @elseif($logObj)
                                        @php
                                            $presentCount++;
                                            $isLate = ($logObj->checkin_status === 'late');
                                            $isEarly = ($logObj->checkout_status === 'early_leaving');
                                            if ($isLate) {
                                                $lateCount++;
                                            }
                                        @endphp
                                        @if($isLate || $isEarly)
                                            <!-- Late / Early Checkout -->
                                            <span class="inline-flex items-center justify-center w-6 h-6 text-xs font-bold bg-yellow-100 dark:bg-yellow-900/40 text-yellow-700 dark:text-yellow-300 rounded-full cursor-help" 
                                                  title="Check-in: {{ substr($logObj->checkin_time, 0, 5) }} ({{ $logObj->checkin_status }}), Check-out: {{ $logObj->checkout_time ? substr($logObj->checkout_time, 0, 5) : 'N/A' }} ({{ str_replace('_', ' ', $logObj->checkout_status) }})">
                                                ⚠
                                            </span>
                                        @else
                                            <!-- Present / Ontime -->
                                            <span class="inline-flex items-center justify-center w-6 h-6 text-xs font-bold bg-green-100 dark:bg-green-900/40 text-green-700 dark:text-green-300 rounded-full cursor-help" 
                                                  title="Check-in: {{ substr($logObj->checkin_time, 0, 5) }}, Check-out: {{ $logObj->checkout_time ? substr($logObj->checkout_time, 0, 5) : 'N/A' }}">
                                                ✓
                                            </span>
                                        @endif
                                    @else
                                        @if($isFuture)
                                            <!-- Future Dates -->
                                            <span class="text-gray-300 dark:text-gray-600 text-xs">-</span>
                                        @elseif($isWeekend)
                                            <!-- Weekend -->
                                            <span class="inline-flex items-center justify-center w-6 h-6 text-xs bg-gray-100 dark:bg-gray-700 text-gray-400 dark:text-gray-500 rounded-full font-semibold" title="Weekend">
                                                W
                                            </span>
                                        @else
                                            <!-- Absent Workday -->
                                            @php $absentCount++; @endphp
                                            <span class="inline-flex items-center justify-center w-6 h-6 text-xs font-bold bg-red-100 dark:bg-red-900/40 text-red-700 dark:text-red-300 rounded-full" title="Absent">
                                                A
                                            </span>
                                        @endif
                                    @endif
                                </td>
                            @endfor
                            
                            <!-- Totals columns -->
                            <td class="px-2 py-3 text-center text-sm font-bold text-green-600 dark:text-green-400 border-l dark:border-gray-750">{{ $presentCount }}</td>
                            <td class="px-2 py-3 text-center text-sm font-bold text-yellow-600 dark:text-yellow-400 border-l dark:border-gray-750">{{ $lateCount }}</td>
                            <td class="px-2 py-3 text-center text-sm font-bold text-blue-600 dark:text-blue-400 border-l dark:border-gray-750">{{ $leaveCount }}</td>
                            <td class="px-2 py-3 text-center text-sm font-bold text-red-600 dark:text-red-400 border-l dark:border-gray-750">{{ $absentCount }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ $daysInMonth + 4 }}" class="px-4 py-8 text-center text-gray-500 dark:text-gray-400">
                                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                                </svg>
                                <p class="mt-2 text-sm font-semibold">{{ __('No employees with attendance history found') }}</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Legend Panel -->
    <div class="p-4 bg-white rounded-lg shadow-xs border border-gray-150 dark:border-gray-700 dark:bg-gray-800 mb-8">
        <h4 class="text-sm font-semibold text-gray-700 dark:text-gray-300 mb-3">{{ __('Legend & Summary Indicators') }}</h4>
        <div class="grid grid-cols-2 md:grid-cols-5 gap-4 text-xs text-gray-600 dark:text-gray-400">
            <div class="flex items-center gap-2">
                <span class="inline-flex items-center justify-center w-6 h-6 font-bold bg-green-100 dark:bg-green-900/40 text-green-700 dark:text-green-300 rounded-full">✓</span>
                <span>Present & On-time</span>
            </div>
            <div class="flex items-center gap-2">
                <span class="inline-flex items-center justify-center w-6 h-6 font-bold bg-yellow-100 dark:bg-yellow-900/40 text-yellow-700 dark:text-yellow-300 rounded-full">⚠</span>
                <span>Late In / Early Out</span>
            </div>
            <div class="flex items-center gap-2">
                <span class="inline-flex items-center justify-center w-6 h-6 font-bold bg-red-100 dark:bg-red-900/40 text-red-700 dark:text-red-300 rounded-full">A</span>
                <span>Absent (Workday)</span>
            </div>
            <div class="flex items-center gap-2">
                <span class="inline-flex items-center justify-center w-6 h-6 font-bold bg-blue-100 dark:bg-blue-900/40 text-blue-700 dark:text-blue-300 rounded-full">C</span>
                <span>Leave (Cuti)</span>
            </div>
            <div class="flex items-center gap-2">
                <span class="inline-flex items-center justify-center w-6 h-6 font-semibold bg-gray-100 dark:bg-gray-700 text-gray-400 dark:text-gray-500 rounded-full">W</span>
                <span>Weekend (Rest Day)</span>
            </div>
            <div class="flex items-center gap-2">
                <span class="text-gray-400 dark:text-gray-600 font-bold px-2">-</span>
                <span>Future Date</span>
            </div>
        </div>
    </div>
</x-app-layout>
