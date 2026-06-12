<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Edit Attendance Record') }}
            </h2>
            <a href="{{ route('admin.attendance-logs.index') }}" class="text-sm text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100">
                &larr; Back to Logs
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <form method="POST" action="{{ route('admin.attendance-logs.update', $attendance) }}" class="space-y-6">
                        @csrf
                        @method('PUT')

                        <div class="mb-4 bg-gray-50 dark:bg-gray-700/50 p-4 rounded-lg">
                            <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-2">Employee Information</h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <p class="text-sm text-gray-500 dark:text-gray-400">Name</p>
                                    <p class="font-semibold">{{ $attendance->user->name }}</p>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-500 dark:text-gray-400">Date</p>
                                    <p class="font-semibold">{{ $attendance->date->format('d F Y') }}</p>
                                </div>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Check-in Time -->
                            <div>
                                <x-input-label for="checkin_time" :value="__('Check-in Time (HH:MM:SS)')" />
                                <x-text-input id="checkin_time" name="checkin_time" type="text" class="mt-1 block w-full" :value="old('checkin_time', $attendance->checkin_time)" placeholder="08:00:00" />
                                <x-input-error class="mt-2" :messages="$errors->get('checkin_time')" />
                            </div>

                            <!-- Check-in Status -->
                            <div>
                                <x-input-label for="checkin_status" :value="__('Check-in Status')" />
                                <select id="checkin_status" name="checkin_status" class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm">
                                    <option value="ontime" {{ old('checkin_status', $attendance->checkin_status) == 'ontime' ? 'selected' : '' }}>On Time</option>
                                    <option value="late" {{ old('checkin_status', $attendance->checkin_status) == 'late' ? 'selected' : '' }}>Late</option>
                                </select>
                                <x-input-error class="mt-2" :messages="$errors->get('checkin_status')" />
                            </div>

                            <!-- Check-out Time -->
                            <div>
                                <x-input-label for="checkout_time" :value="__('Check-out Time (HH:MM:SS)')" />
                                <x-text-input id="checkout_time" name="checkout_time" type="text" class="mt-1 block w-full" :value="old('checkout_time', $attendance->checkout_time)" placeholder="17:00:00" />
                                <x-input-error class="mt-2" :messages="$errors->get('checkout_time')" />
                            </div>

                            <!-- Check-out Status -->
                            <div>
                                <x-input-label for="checkout_status" :value="__('Check-out Status')" />
                                <select id="checkout_status" name="checkout_status" class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm">
                                    <option value="" {{ empty(old('checkout_status', $attendance->checkout_status)) ? 'selected' : '' }}>- Not Checked Out -</option>
                                    <option value="normal" {{ old('checkout_status', $attendance->checkout_status) == 'normal' ? 'selected' : '' }}>Normal</option>
                                    <option value="early_leaving" {{ old('checkout_status', $attendance->checkout_status) == 'early_leaving' ? 'selected' : '' }}>Early Leave</option>
                                </select>
                                <x-input-error class="mt-2" :messages="$errors->get('checkout_status')" />
                            </div>
                        </div>

                        <div class="flex items-center justify-end mt-6">
                            <x-primary-button>
                                {{ __('Save Changes') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
