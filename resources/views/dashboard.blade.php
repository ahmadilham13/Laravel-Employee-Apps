@inject('attendanceService', 'App\Services\AttendanceService')
@inject('leaveService', 'App\Services\LeaveRequestService')
@php
    $user = Auth::user();
    $todayAttendance = $attendanceService->getTodayRecord($user->id);
    $isOnLeaveToday = $leaveService->isUserOnLeave($user->id, now()->format('Y-m-d'));
    $contract = $user->contract;
@endphp

<x-app-layout>
    <!-- Page title -->
    <h2 class="my-6 text-2xl font-semibold text-gray-700 dark:text-gray-200">
      {{ __('Dashboard') }}
    </h2>



    <!-- Welcome card with Live Clock & Date -->
    <div class="p-6 mb-8 bg-purple-600 rounded-lg shadow-md text-white grid gap-6 md:grid-cols-2 items-center">
      <div>
        <h3 class="text-xl font-bold mb-2">Welcome back, {{ $user->name }}!</h3>
        <p class="text-sm opacity-90">
          This is your employee application portal. You are logged in as a member of: 
          <span class="font-semibold uppercase tracking-wider text-xs ml-1 px-2 py-0.5 rounded bg-purple-800">
            {{ implode(', ', $user->roles->pluck('name')->toArray()) ?: 'no roles assigned' }}
          </span>
        </p>
      </div>
      <!-- Live Clock & Date Widget (Main Section Info) -->
      <div x-data="{
          time: '',
          date: '',
          updateClock() {
              const now = new Date();
              
              // Time format: HH:mm:ss
              const hours = String(now.getHours()).padStart(2, '0');
              const minutes = String(now.getMinutes()).padStart(2, '0');
              const seconds = String(now.getSeconds()).padStart(2, '0');
              this.time = `${hours}:${minutes}:${seconds}`;

              // Date format in Indonesian: Hari, Tanggal Bulan Tahun
              const options = { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' };
              this.date = now.toLocaleDateString('id-ID', options);
          }
      }" x-init="updateClock(); setInterval(() => updateClock(), 1000)" class="text-left md:text-right border-t md:border-t-0 md:border-l border-purple-500 pt-4 md:pt-0 md:pl-6">
        <div class="text-3xl font-extrabold tracking-wider" x-text="time"></div>
        <div class="text-sm opacity-90 mt-1" x-text="date"></div>
      </div>
    </div>

    <!-- Cards Grid -->
    <div class="grid gap-6 mb-8 md:grid-cols-2 xl:grid-cols-3">
      @can('view-users')
      <!-- Card 1 (Total Employees) -->
      <div class="flex items-center p-4 bg-white rounded-lg shadow-xs dark:bg-gray-800 border border-gray-150 dark:border-gray-700">
        <div class="p-3 mr-4 text-orange-500 bg-orange-100 rounded-full dark:text-orange-100 dark:bg-orange-500">
          <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
            <path d="M13 6a3 3 0 11-6 0 3 3 0 016 0zM18 8a2 2 0 11-4 0 2 2 0 014 0zM14 15a4 4 0 00-8 0v3h8v-3zM6 8a2 2 0 11-4 0 2 2 0 014 0zM16 18v-3a5.972 5.972 0 00-.75-2.906A3.005 3.005 0 0119 15v3h-3zM4.75 12.094A5.973 5.973 0 004 15v3H1v-3a3 3 0 013.75-2.906z"></path>
          </svg>
        </div>
        <div>
          <p class="mb-2 text-sm font-medium text-gray-600 dark:text-gray-400">
            {{ __('Total Employees') }}
          </p>
          <p class="text-lg font-semibold text-gray-700 dark:text-gray-200">
            {{ \App\Models\User::count() }}
          </p>
        </div>
      </div>
      @endcan

      @can('view-roles')
      <!-- Card 2 (Total Roles) -->
      <div class="flex items-center p-4 bg-white rounded-lg shadow-xs dark:bg-gray-800 border border-gray-150 dark:border-gray-700">
        <div class="p-3 mr-4 text-green-500 bg-green-100 rounded-full dark:text-green-100 dark:bg-green-500">
          <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M2.166 4.9L10 9.554 17.834 4.9A2 2 0 0016 4H4a2 2 0 00-1.834.9zM18 6.641l-8 4.79-8-4.79V14a2 2 0 002 2h12a2 2 0 002-2V6.641z" clip-rule="evenodd"></path>
          </svg>
        </div>
        <div>
          <p class="mb-2 text-sm font-medium text-gray-600 dark:text-gray-400">
            {{ __('Security Roles') }}
          </p>
          <p class="text-lg font-semibold text-gray-700 dark:text-gray-200">
            {{ \Spatie\Permission\Models\Role::count() }}
          </p>
        </div>
      </div>
      @endcan

      @can('view-permissions')
      <!-- Card 3 (Total Permissions) -->
      <div class="flex items-center p-4 bg-white rounded-lg shadow-xs dark:bg-gray-800 border border-gray-150 dark:border-gray-700">
        <div class="p-3 mr-4 text-blue-500 bg-blue-100 rounded-full dark:text-blue-100 dark:bg-blue-500">
          <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path>
          </svg>
        </div>
        <div>
          <p class="mb-2 text-sm font-medium text-gray-600 dark:text-gray-400">
            {{ __('System Permissions') }}
          </p>
          <p class="text-lg font-semibold text-gray-700 dark:text-gray-200">
            {{ \Spatie\Permission\Models\Permission::count() }}
          </p>
        </div>
      </div>
      @endcan

      @can('view-attendance')
      <!-- Card: Today's Attendance Status -->
      <div class="flex items-center p-4 bg-white rounded-lg shadow-xs dark:bg-gray-800 border border-gray-150 dark:border-gray-700">
        <div class="p-3 mr-4 text-teal-500 bg-teal-100 rounded-full dark:text-teal-100 dark:bg-teal-500">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
          </svg>
        </div>
        <div class="w-full">
          <p class="mb-1 text-sm font-medium text-gray-600 dark:text-gray-400">
            {{ __("Today's Attendance") }}
          </p>
          @if($todayAttendance)
            <div class="text-xs space-y-1">
              <div class="flex justify-between">
                <span class="text-gray-500">In:</span>
                <span class="font-semibold text-gray-700 dark:text-gray-300">
                  {{ \Carbon\Carbon::parse($todayAttendance->checkin_time)->format('H:i') }}
                  <span class="ml-1 px-1.5 py-0.5 rounded text-[10px] uppercase font-bold {{ $todayAttendance->checkin_status === 'ontime' ? 'bg-green-100 text-green-700 dark:bg-green-900 dark:text-green-200' : 'bg-red-100 text-red-700 dark:bg-red-900 dark:text-red-200' }}">
                    {{ __($todayAttendance->checkin_status) }}
                  </span>
                </span>
              </div>
              <div class="flex justify-between">
                <span class="text-gray-500">Out:</span>
                <span class="font-semibold text-gray-700 dark:text-gray-300">
                  @if($todayAttendance->checkout_time)
                    {{ \Carbon\Carbon::parse($todayAttendance->checkout_time)->format('H:i') }}
                    <span class="ml-1 px-1.5 py-0.5 rounded text-[10px] uppercase font-bold {{ $todayAttendance->checkout_status === 'normal' ? 'bg-green-100 text-green-700 dark:bg-green-900 dark:text-green-200' : 'bg-orange-100 text-orange-700 dark:bg-orange-900 dark:text-orange-200' }}">
                      {{ str_replace('_', ' ', __($todayAttendance->checkout_status)) }}
                    </span>
                  @else
                    <span class="text-gray-400 italic">{{ __('Belum Checkout') }}</span>
                  @endif
                </span>
              </div>
            </div>
          @elseif($isOnLeaveToday)
            <p class="text-sm font-semibold text-blue-500 dark:text-blue-400">
              {{ __('Cuti (Approved)') }}
            </p>
          @else
            <p class="text-sm font-semibold text-red-500 dark:text-red-400">
              {{ __('Belum Check-In') }}
            </p>
          @endif
        </div>
      </div>
      @endcan

      @can('view-attendance')
      <!-- Card: Contract & Shift Info -->
      <div class="flex items-center p-4 bg-white rounded-lg shadow-xs dark:bg-gray-800 border border-gray-150 dark:border-gray-700">
        <div class="p-3 mr-4 text-blue-500 bg-blue-100 rounded-full dark:text-blue-100 dark:bg-blue-500">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
          </svg>
        </div>
        <div class="w-full">
          <p class="mb-1 text-sm font-medium text-gray-600 dark:text-gray-400">
            {{ __('Shift & Contract') }}
          </p>
          @if($contract)
            <div class="text-xs space-y-0.5 text-gray-700 dark:text-gray-300">
              <div class="flex justify-between">
                <span class="text-gray-500">Type:</span>
                <span class="font-bold text-blue-600 dark:text-blue-400 uppercase">{{ $contract->work_type }}</span>
              </div>
              <div class="flex justify-between">
                <span class="text-gray-500">Shift:</span>
                <span class="font-semibold text-xs">
                  {{ \Carbon\Carbon::parse($contract->checkin_start)->format('H:i') }} - {{ \Carbon\Carbon::parse($contract->checkout_time)->format('H:i') }}
                </span>
              </div>
            </div>
          @else
            <p class="text-xs text-gray-400 italic">
              {{ __('Belum ada kontrak aktif') }}
            </p>
          @endif
        </div>
      </div>
      @endcan

      @can('view-attendance')
      <!-- Card: Quick Navigation -->
      <a href="{{ route('attendance.index') }}" class="flex items-center p-4 bg-white rounded-lg shadow-xs dark:bg-gray-800 border border-gray-150 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors duration-150 group">
        <div class="p-3 mr-4 text-purple-500 bg-purple-100 rounded-full dark:text-purple-100 dark:bg-purple-500">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 11c0 3.517-1.009 6.799-2.753 9.571m-3.44-2.04l.054-.09A13.916 13.916 0 009 15.571m-2.083-.38A8.005 8.005 0 017 8.084m10 8.084a8.005 8.005 0 00.3-2.735m-.32-3.138a8.005 8.005 0 00-3.41-3.41m-1.11 1.11A8.004 8.004 0 0011 8.084m1-4.084V4m0 2.184V12"></path>
          </svg>
        </div>
        <div>
          <p class="mb-1 text-sm font-medium text-gray-600 dark:text-gray-400">
            {{ __('Kehadiran') }}
          </p>
          <span class="text-xs font-semibold text-purple-600 dark:text-purple-400 flex items-center">
            {{ __('Mulai Absen / Log') }}
            <svg class="w-4 h-4 ml-1 transform transition-transform duration-150 group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
            </svg>
          </span>
        </div>
      </a>
      @endcan
    </div>

    <!-- Weekly Admin Charts Section -->
    @can('manage-attendance')
        @if(isset($chartData))
            <div class="mb-8">
                <!-- Header and Filter -->
                <div class="flex flex-col sm:flex-row justify-between items-center mb-4 gap-4">
                    <h3 class="text-lg font-bold text-gray-800 dark:text-gray-200">
                        Employee Weekly Stats ({{ $chartData['startDate'] }} - {{ $chartData['endDate'] }})
                    </h3>
                    <form method="GET" action="{{ route('dashboard') }}" class="flex items-center gap-2">
                        <!-- Keep month filter so calendar stays in sync -->
                        <input type="hidden" name="month" value="{{ request('month', now()->format('Y-m')) }}">
                        <input type="week" name="week" value="{{ $chartData['weekInput'] }}" class="text-sm text-black dark:text-gray-300 border border-gray-300 dark:border-gray-650 dark:bg-gray-700 rounded-md focus:border-purple-400 focus:outline-none focus:shadow-outline-purple form-input" />
                        <button type="submit" class="px-4 py-2 text-sm font-medium leading-5 text-white bg-purple-600 rounded-lg hover:bg-purple-700 focus:outline-none">
                            Filter Week
                        </button>
                    </form>
                </div>
                
                @if(count($chartData['labels']) > 0)
                    <!-- Charts Grid -->
                    <div class="grid gap-6 mb-8 md:grid-cols-3">
                        <div class="min-w-0 p-4 bg-white rounded-lg shadow-xs dark:bg-gray-800">
                            <h4 class="mb-4 font-semibold text-gray-800 dark:text-gray-300 text-center">Total Work (Hours)</h4>
                            <canvas id="workChart"></canvas>
                        </div>
                        <div class="min-w-0 p-4 bg-white rounded-lg shadow-xs dark:bg-gray-800">
                            <h4 class="mb-4 font-semibold text-gray-800 dark:text-gray-300 text-center">Total Overtime (Hours)</h4>
                            <canvas id="overtimeChart"></canvas>
                        </div>
                        <div class="min-w-0 p-4 bg-white rounded-lg shadow-xs dark:bg-gray-800">
                            <h4 class="mb-4 font-semibold text-gray-800 dark:text-gray-300 text-center">Total Deficit (Hours)</h4>
                            <canvas id="deficitChart"></canvas>
                        </div>
                    </div>
                    
                    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.9.3/Chart.min.js"></script>
                    <script>
                        document.addEventListener('DOMContentLoaded', function () {
                            const chartData = @json($chartData);
                            
                            const commonOptions = {
                                responsive: true,
                                legend: { display: false },
                                scales: { yAxes: [{ ticks: { beginAtZero: true } }] }
                            };

                            // Work Chart
                            new Chart(document.getElementById('workChart'), {
                                type: 'bar',
                                data: {
                                    labels: chartData.labels,
                                    datasets: [{
                                        label: 'Work Hours',
                                        backgroundColor: '#7e3af2', // Windmill purple
                                        data: chartData.workData,
                                    }],
                                },
                                options: commonOptions
                            });

                            // Overtime Chart
                            new Chart(document.getElementById('overtimeChart'), {
                                type: 'bar',
                                data: {
                                    labels: chartData.labels,
                                    datasets: [{
                                        label: 'Overtime Hours',
                                        backgroundColor: '#0694a2', // Windmill teal
                                        data: chartData.overtimeData,
                                    }],
                                },
                                options: commonOptions
                            });

                            // Deficit Chart
                            new Chart(document.getElementById('deficitChart'), {
                                type: 'bar',
                                data: {
                                    labels: chartData.labels,
                                    datasets: [{
                                        label: 'Deficit Hours',
                                        backgroundColor: '#e02424', // Windmill red
                                        data: chartData.deficitData,
                                    }],
                                },
                                options: commonOptions
                            });
                        });
                    </script>
                @else
                    <div class="p-4 bg-gray-50 dark:bg-gray-800 rounded-lg text-center text-gray-500 dark:text-gray-400 border border-gray-200 dark:border-gray-700">
                        No attendance data available for the selected week.
                    </div>
                @endif
            </div>
        @endif
    @endcan

    @if($calendarData)
    <!-- Personal Attendance Calendar Section -->
    <div class="p-6 bg-white rounded-lg shadow-md dark:bg-gray-800 border border-gray-150 dark:border-gray-700 mb-8 mt-4">
        <!-- Calendar Header -->
        <form method="GET" action="{{ route('dashboard') }}" class="flex flex-col sm:flex-row justify-between items-center gap-4 mb-6">
            <div>
                <h3 class="text-lg font-bold text-gray-800 dark:text-gray-200">
                    {{ __('Personal Attendance Calendar') }}
                </h3>
                <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">
                    {{ __('Track your monthly attendance status and check-in/out times.') }}
                </p>
            </div>
            
            <div class="flex items-center gap-2">
                <input type="month" name="month" value="{{ $calendarData['monthInput'] }}" class="text-sm text-black dark:text-gray-300 border border-gray-300 dark:border-gray-650 dark:bg-gray-700 rounded-md focus:border-purple-400 focus:outline-none focus:shadow-outline-purple form-input" />
                <button type="submit" class="px-4 py-2 text-sm font-medium leading-5 text-white transition-colors duration-150 bg-purple-600 border border-transparent rounded-lg active:bg-purple-600 hover:bg-purple-700 focus:outline-none focus:shadow-outline-purple">
                    {{ __('Filter') }}
                </button>
            </div>
        </form>

        @php
            $year = $calendarData['year'];
            $month = $calendarData['month'];
            $daysInMonth = $calendarData['daysInMonth'];
            $attendances = $calendarData['attendances'];
            $leaves = $calendarData['leaves'];
            
            $attendancesByDay = [];
            foreach ($attendances as $att) {
                $attendancesByDay[$att->date->day] = $att;
            }
            
            $firstDayOfMonth = \Carbon\Carbon::create($year, $month, 1);
            $startOfWeekday = $firstDayOfMonth->dayOfWeekIso; // 1 = Monday, 7 = Sunday
        @endphp

        <!-- Calendar Days Header -->
        <div class="grid grid-cols-7 gap-1 md:gap-2 text-center text-[10px] md:text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-2">
            <div>Sen</div>
            <div>Sel</div>
            <div>Rab</div>
            <div>Kam</div>
            <div>Jum</div>
            <div class="text-red-500 dark:text-red-400">Sab</div>
            <div class="text-red-500 dark:text-red-400">Min</div>
        </div>

        <!-- Calendar Grid -->
        <div class="grid grid-cols-7 gap-1 md:gap-2">
            <!-- Empty offset cells -->
            @for($i = 1; $i < $startOfWeekday; $i++)
                <div class="min-h-[60px] md:min-h-[85px] bg-gray-50/25 dark:bg-gray-900/10 rounded-lg border border-dashed border-gray-200 dark:border-gray-800/40"></div>
            @endfor

            <!-- Active day cells -->
            @for($d = 1; $d <= $daysInMonth; $d++)
                @php
                    $dateObj = \Carbon\Carbon::create($year, $month, $d);
                    $isWeekend = $dateObj->isWeekend();
                    $isToday = $dateObj->isToday();
                    $isFuture = $dateObj->isAfter(now()->startOfDay());
                    
                    $logObj = $attendancesByDay[$d] ?? null;
                    
                    $isOnLeave = false;
                    foreach($leaves as $leave) {
                        $start = \Carbon\Carbon::parse($leave->start_date)->startOfDay();
                        $end = \Carbon\Carbon::parse($leave->end_date)->endOfDay();
                        if($dateObj->between($start, $end)) {
                            $isOnLeave = true;
                            break;
                        }
                    }
                    
                    $cellClass = 'border';
                    if ($isOnLeave) {
                        $cellClass = 'bg-blue-50/60 dark:bg-blue-950/20 border-blue-200 dark:border-blue-800/60 text-blue-700 dark:text-blue-300';
                    } elseif ($logObj) {
                        $isLate = ($logObj->checkin_status === 'late');
                        $isEarly = ($logObj->checkout_status === 'early_leaving');
                        if ($isLate || $isEarly) {
                            // Late or Early Out
                            $cellClass = 'bg-yellow-50/60 dark:bg-yellow-950/20 border-yellow-250 dark:border-yellow-800/60 text-yellow-850 dark:text-yellow-300';
                        } else {
                            // Present & On-time
                            $cellClass = 'bg-green-50/60 dark:bg-green-950/20 border-green-200 dark:border-green-800/60 text-green-700 dark:text-green-300';
                        }
                    } else {
                        if ($isFuture) {
                            $cellClass = 'bg-gray-50/20 dark:bg-gray-900/5 border-gray-100 dark:border-gray-850/40 text-gray-350 dark:text-gray-650';
                        } elseif ($isWeekend) {
                            $cellClass = 'bg-gray-100/70 dark:bg-gray-900/30 border-gray-150 dark:border-gray-800 text-gray-400 dark:text-gray-500';
                        } else {
                            // Past weekday without attendance -> Absent
                            $cellClass = 'bg-red-50/60 dark:bg-red-950/20 border-red-200 dark:border-red-900/60 text-red-700 dark:text-red-300';
                        }
                    }
                @endphp
                
                <div class="p-1 md:p-2 min-h-[64px] md:min-h-[85px] rounded-lg transition-colors duration-150 flex flex-col justify-between {{ $cellClass }}">
                    <!-- Day Number & Today Highlight -->
                    <div class="flex justify-between items-start">
                        @if($isToday)
                            <span class="w-5 h-5 md:w-6 md:h-6 flex items-center justify-center rounded-full bg-purple-600 text-white text-[10px] md:text-xs font-bold" title="Hari ini">
                                {{ $d }}
                            </span>
                        @else
                            <span class="text-xs md:text-sm font-semibold {{ $isWeekend && !$logObj ? 'text-red-400 dark:text-red-500' : '' }}">
                                {{ $d }}
                            </span>
                        @endif
                        
                        <!-- Status indicator icon -->
                        @if($isOnLeave)
                            <span class="text-[10px] md:text-xs text-blue-600 dark:text-blue-400" title="Cuti">★</span>
                        @elseif($logObj)
                            @if($logObj->checkin_status === 'late' || $logObj->checkout_status === 'early_leaving')
                                <span class="text-[10px] md:text-xs text-yellow-600 dark:text-yellow-400" title="{{ $logObj->checkin_status === 'late' ? 'Terlambat Masuk' : 'Pulang Cepat' }}">⚠</span>
                            @else
                                <span class="text-[10px] md:text-xs text-green-600 dark:text-green-400">✓</span>
                            @endif
                        @elseif(!$isFuture && !$isWeekend)
                            <span class="text-[8px] md:text-[10px] text-red-500 uppercase font-bold tracking-wider">A</span>
                        @endif
                    </div>

                    <!-- Attendance time summary -->
                    @if($isOnLeave)
                        <div class="text-[9px] md:text-[10px] mt-1 border-t border-blue-200/50 dark:border-blue-700/50 pt-1 text-center font-semibold tracking-wide uppercase">
                            Cuti
                        </div>
                    @elseif($logObj)
                        <div class="text-[9px] md:text-[10px] mt-1 space-y-0.5 border-t border-purple-100/10 pt-1">
                            <div class="flex justify-between items-center text-gray-650 dark:text-gray-350">
                                <span>Masuk:</span>
                                <span class="font-bold {{ $logObj->checkin_status === 'late' ? 'text-yellow-600 dark:text-yellow-400' : '' }}">
                                    {{ \Carbon\Carbon::parse($logObj->checkin_time)->format('H:i') }}
                                </span>
                            </div>
                            <div class="flex justify-between items-center text-gray-650 dark:text-gray-350">
                                <span>Keluar:</span>
                                @if($logObj->checkout_time)
                                    <span class="font-bold {{ $logObj->checkout_status === 'early_leaving' ? 'text-yellow-600 dark:text-yellow-400' : '' }}">
                                        {{ \Carbon\Carbon::parse($logObj->checkout_time)->format('H:i') }}
                                    </span>
                                @else
                                    <span class="italic text-[8px] text-gray-405">-</span>
                                @endif
                            </div>
                        </div>
                    @elseif(!$isFuture)
                        <div class="text-[8px] md:text-[9px] mt-1 opacity-75 font-medium">
                            @if($isWeekend)
                                <span class="text-gray-400 dark:text-gray-500 uppercase">Weekend</span>
                            @else
                                <span class="text-red-500 uppercase">Absent</span>
                            @endif
                        </div>
                    @else
                        <div class="text-[8px] md:text-[9px] mt-1 text-gray-400 dark:text-gray-600 text-center">-</div>
                    @endif
                </div>
            @endfor

            <!-- Empty padding cells -->
            @php
                $totalCellsSoFar = ($startOfWeekday - 1) + $daysInMonth;
                $remainingCells = ($totalCellsSoFar % 7 === 0) ? 0 : 7 - ($totalCellsSoFar % 7);
            @endphp
            @for($i = 0; $i < $remainingCells; $i++)
                <div class="min-h-[60px] md:min-h-[85px] bg-gray-50/20 dark:bg-gray-900/5 rounded-lg border border-dashed border-gray-200 dark:border-gray-800/40"></div>
            @endfor
        </div>

        <!-- Legend Panel -->
        <div class="flex flex-wrap items-center gap-x-4 gap-y-2 text-[10px] md:text-xs mt-6 pt-4 border-t border-gray-150 dark:border-gray-700 text-gray-550 dark:text-gray-400">
            <div class="flex items-center gap-1.5">
                <span class="w-2.5 h-2.5 rounded-full bg-green-500"></span>
                <span>Hadir (On-time)</span>
            </div>
            <div class="flex items-center gap-1.5">
                <span class="w-2.5 h-2.5 rounded-full bg-yellow-500"></span>
                <span>Terlambat / Pulang Cepat</span>
            </div>
            <div class="flex items-center gap-1.5">
                <span class="w-2.5 h-2.5 rounded-full bg-red-500"></span>
                <span>Mangkir / Tanpa Absen</span>
            </div>
            <div class="flex items-center gap-1.5">
                <span class="w-2.5 h-2.5 rounded-full bg-blue-500"></span>
                <span>Cuti (Approved Leave)</span>
            </div>
            <div class="flex items-center gap-1.5">
                <span class="w-2.5 h-2.5 rounded-full bg-gray-300 dark:bg-gray-650"></span>
                <span>Akhir Pekan (Weekend)</span>
            </div>
            <div class="flex items-center gap-1.5">
                <span class="text-gray-400">—</span>
                <span>Belum Berjalan (Future)</span>
            </div>
        </div>
    </div>
    @endif
</x-app-layout>
