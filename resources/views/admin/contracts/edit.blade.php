<x-app-layout>
    <!-- Page title & Back button -->
    <div class="flex items-center gap-3 my-6">
        <a href="{{ route('admin.contracts.index') }}" class="p-2 hover:bg-gray-150 dark:hover:bg-gray-700 rounded-lg transition-colors text-purple-600 dark:text-purple-400">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
        </a>
        <div>
            <h2 class="text-2xl font-semibold text-gray-700 dark:text-gray-200">
                {{ __('Edit Contract') }}
            </h2>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                Modify the timing constraints and details of the "{{ $contract->name }}" shift contract.
            </p>
        </div>
    </div>

    <!-- Form container -->
    <div class="max-w-3xl mx-auto px-6 py-4 mb-8 bg-white rounded-lg shadow-md dark:bg-gray-800 border border-gray-150 dark:border-gray-700">
        <form method="POST" action="{{ route('admin.contracts.update', $contract->id) }}" class="space-y-4">
            @csrf
            @method('PUT')

            <!-- Contract Name -->
            <label class="block text-sm">
                <span class="text-gray-700 dark:text-gray-400 font-semibold">{{ __('Contract Name') }}</span>
                <input type="text" name="name" value="{{ old('name', $contract->name) }}" required autofocus class="block w-full mt-1 text-sm dark:border-gray-650 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray rounded-md form-input @error('name') border-red-650 focus:border-red-400 focus:shadow-outline-red @enderror" />
                @error('name')
                    <span class="text-xs text-red-650 dark:text-red-400 mt-1 block">{{ $message }}</span>
                @enderror
            </label>

            <!-- Work Location Type -->
            <label class="block text-sm">
                <span class="text-gray-700 dark:text-gray-400 font-semibold">{{ __('Location Restrictions Type') }}</span>
                <select name="work_type" class="block w-full mt-1 text-sm dark:text-gray-300 dark:border-gray-600 dark:bg-gray-700 form-select focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:focus:shadow-outline-gray rounded-md">
                    <option value="WFO" {{ old('work_type', $contract->work_type) == 'WFO' ? 'selected' : '' }}>{{ __('WFO (Work From Office - Radius Checked)') }}</option>
                    <option value="WFH" {{ old('work_type', $contract->work_type) == 'WFH' ? 'selected' : '' }}>{{ __('WFH (Work From Home - Bypassed)') }}</option>
                    <option value="WFA" {{ old('work_type', $contract->work_type) == 'WFA' ? 'selected' : '' }}>{{ __('WFA (Work From Anywhere - Bypassed)') }}</option>
                </select>
                @error('work_type')
                    <span class="text-xs text-red-650 dark:text-red-400 mt-1 block">{{ $message }}</span>
                @enderror
            </label>

            <!-- Grid for Timings -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <!-- Check-in Start -->
                <label class="block text-sm">
                    <span class="text-gray-700 dark:text-gray-400 font-semibold">{{ __('Check-In Open') }}</span>
                    <input type="time" name="checkin_start" value="{{ old('checkin_start', \Carbon\Carbon::parse($contract->checkin_start)->format('H:i')) }}" required class="block w-full mt-1 text-sm dark:border-gray-650 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray rounded-md form-input @error('checkin_start') border-red-650 focus:border-red-400 focus:shadow-outline-red @enderror" />
                    @error('checkin_start')
                        <span class="text-xs text-red-650 dark:text-red-450 mt-1 block">{{ $message }}</span>
                    @enderror
                </label>

                <!-- Check-in End (Lateness Threshold) -->
                <label class="block text-sm">
                    <span class="text-gray-700 dark:text-gray-400 font-semibold">{{ __('Check-In Lateness Threshold') }}</span>
                    <input type="time" name="checkin_end" value="{{ old('checkin_end', \Carbon\Carbon::parse($contract->checkin_end)->format('H:i')) }}" required class="block w-full mt-1 text-sm dark:border-gray-650 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray rounded-md form-input @error('checkin_end') border-red-650 focus:border-red-400 focus:shadow-outline-red @enderror" />
                    @error('checkin_end')
                        <span class="text-xs text-red-655 dark:text-red-400 mt-1 block">{{ $message }}</span>
                    @enderror
                </label>

                <!-- Check-out Time -->
                <label class="block text-sm">
                    <span class="text-gray-700 dark:text-gray-400 font-semibold">{{ __('Regular Check-Out Time') }}</span>
                    <input type="time" name="checkout_time" value="{{ old('checkout_time', \Carbon\Carbon::parse($contract->checkout_time)->format('H:i')) }}" required class="block w-full mt-1 text-sm dark:border-gray-655 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray rounded-md form-input @error('checkout_time') border-red-650 focus:border-red-400 focus:shadow-outline-red @enderror" />
                    @error('checkout_time')
                        <span class="text-xs text-red-655 dark:text-red-400 mt-1 block">{{ $message }}</span>
                    @enderror
                </label>
            </div>

            <!-- Grid for Working Hours & Break -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <!-- Working Hours Per Day -->
                <label class="block text-sm">
                    <span class="text-gray-700 dark:text-gray-400 font-semibold">{{ __('Working Hours Per Day (Minutes)') }}</span>
                    <input type="number" min="1" name="working_hours_per_day" value="{{ old('working_hours_per_day', $contract->working_hours_per_day) }}" required class="block w-full mt-1 text-sm dark:border-gray-650 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray rounded-md form-input @error('working_hours_per_day') border-red-650 focus:border-red-400 focus:shadow-outline-red @enderror" />
                    <span class="text-xs text-gray-500 mt-1 block">e.g. 480 for 8 hours</span>
                    @error('working_hours_per_day')
                        <span class="text-xs text-red-650 dark:text-red-450 mt-1 block">{{ $message }}</span>
                    @enderror
                </label>

                <!-- Break Start -->
                <label class="block text-sm">
                    <span class="text-gray-700 dark:text-gray-400 font-semibold">{{ __('Break Start Time') }}</span>
                    <input type="time" name="break_start" value="{{ old('break_start', $contract->break_start ? \Carbon\Carbon::parse($contract->break_start)->format('H:i') : '') }}" class="block w-full mt-1 text-sm dark:border-gray-650 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray rounded-md form-input @error('break_start') border-red-650 focus:border-red-400 focus:shadow-outline-red @enderror" />
                    @error('break_start')
                        <span class="text-xs text-red-655 dark:text-red-400 mt-1 block">{{ $message }}</span>
                    @enderror
                </label>

                <!-- Break End -->
                <label class="block text-sm">
                    <span class="text-gray-700 dark:text-gray-400 font-semibold">{{ __('Break End Time') }}</span>
                    <input type="time" name="break_end" value="{{ old('break_end', $contract->break_end ? \Carbon\Carbon::parse($contract->break_end)->format('H:i') : '') }}" class="block w-full mt-1 text-sm dark:border-gray-655 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray rounded-md form-input @error('break_end') border-red-650 focus:border-red-400 focus:shadow-outline-red @enderror" />
                    @error('break_end')
                        <span class="text-xs text-red-655 dark:text-red-400 mt-1 block">{{ $message }}</span>
                    @enderror
                </label>
            </div>

            <!-- Actions -->
            <div class="flex items-center justify-end gap-3 pt-4 border-t dark:border-gray-700">
                <a href="{{ route('admin.contracts.index') }}" class="px-4 py-2 text-sm font-medium leading-5 text-gray-750 transition-colors duration-150 border border-gray-300 rounded-lg dark:text-gray-400 dark:border-gray-650 hover:bg-gray-100 dark:hover:bg-gray-700 focus:outline-none focus:shadow-outline-gray">
                    {{ __('Cancel') }}
                </a>
                <button type="submit" class="px-4 py-2 text-sm font-medium leading-5 text-white transition-colors duration-150 bg-purple-600 border border-transparent rounded-lg active:bg-purple-600 hover:bg-purple-700 focus:outline-none focus:shadow-outline-purple">
                    {{ __('Update Contract') }}
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
