<x-app-layout>
    <!-- Page title -->
    <div class="my-6">
        <h2 class="text-2xl font-semibold text-gray-700 dark:text-gray-200">
            {{ __('Office Settings') }}
        </h2>
        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
            Configure default office coordinates and maximum geofencing radius for WFO check-in and check-out tracking.
        </p>
    </div>

    <!-- Alert Notifications -->
    @if(session('success'))
        <div class="p-4 mb-6 text-sm font-semibold text-green-700 bg-green-100 rounded-lg dark:bg-green-700 dark:text-green-100">
            {{ session('success') }}
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
        <!-- Coordinates & Radius Form (2/3 width) -->
        <div class="lg:col-span-2 bg-white dark:bg-gray-800 rounded-lg border border-gray-150 dark:border-gray-700 shadow-md p-6">
            <h3 class="text-sm font-bold text-gray-850 dark:text-gray-250 uppercase tracking-wider mb-4 border-b dark:border-gray-700 pb-2">
                {{ __('Geofencing Location Settings') }}
            </h3>

            <form method="POST" action="{{ route('admin.settings.update') }}" class="space-y-4">
                @csrf
                @method('PUT')

                <!-- Grid for coordinates -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <!-- Office Latitude -->
                    <label class="block text-sm">
                        <span class="text-gray-700 dark:text-gray-400 font-semibold">{{ __('Office Latitude') }}</span>
                        <input type="text" name="office_latitude" value="{{ old('office_latitude', $settings['office_latitude']) }}" required placeholder="e.g. -6.200000" class="block w-full mt-1 text-sm dark:border-gray-650 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray rounded-md form-input @error('office_latitude') border-red-600 focus:border-red-400 focus:shadow-outline-red @enderror" />
                        @error('office_latitude')
                            <span class="text-xs text-red-650 dark:text-red-400 mt-1 block">{{ $message }}</span>
                        @enderror
                    </label>

                    <!-- Office Longitude -->
                    <label class="block text-sm">
                        <span class="text-gray-700 dark:text-gray-400 font-semibold">{{ __('Office Longitude') }}</span>
                        <input type="text" name="office_longitude" value="{{ old('office_longitude', $settings['office_longitude']) }}" required placeholder="e.g. 106.816666" class="block w-full mt-1 text-sm dark:border-gray-650 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray rounded-md form-input @error('office_longitude') border-red-600 focus:border-red-400 focus:shadow-outline-red @enderror" />
                        @error('office_longitude')
                            <span class="text-xs text-red-650 dark:text-red-400 mt-1 block">{{ $message }}</span>
                        @enderror
                    </label>
                </div>

                <!-- Office Radius -->
                <label class="block text-sm">
                    <span class="text-gray-700 dark:text-gray-400 font-semibold">{{ __('Allowed Geofencing Radius (meters)') }}</span>
                    <input type="number" name="office_radius" value="{{ old('office_radius', $settings['office_radius']) }}" required min="5" placeholder="e.g. 100" class="block w-full mt-1 text-sm dark:border-gray-650 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray rounded-md form-input @error('office_radius') border-red-600 focus:border-red-400 focus:shadow-outline-red @enderror" />
                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Defines the maximum allowable distance (in meters) an employee can check in/out from coordinates specified above.</p>
                    @error('office_radius')
                        <span class="text-xs text-red-650 dark:text-red-400 mt-1 block">{{ $message }}</span>
                    @enderror
                </label>

                <div class="pt-4 border-t dark:border-gray-700 flex justify-end">
                    <button type="submit" class="px-4 py-2 text-sm font-medium leading-5 text-white transition-colors duration-150 bg-purple-600 border border-transparent rounded-lg active:bg-purple-600 hover:bg-purple-700 focus:outline-none focus:shadow-outline-purple">
                        {{ __('Save Settings') }}
                    </button>
                </div>
            </form>
        </div>

        <!-- Guidance Card (1/3 width) -->
        <div class="bg-purple-600 text-white rounded-lg shadow-md p-6 self-start space-y-3">
            <h4 class="font-bold text-lg">Quick Guide</h4>
            <p class="text-sm opacity-90">
                WFO check-ins automatically compute the distance from these coordinates using the <strong>Haversine Formula</strong>.
            </p>
            <p class="text-sm opacity-90">
                You can fetch coordinates from maps services. e.g. Monas, Jakarta Center is around:
            </p>
            <div class="bg-purple-800 p-3 rounded font-mono text-xs space-y-1">
                <p>Latitude: -6.175392</p>
                <p>Longitude: 106.827153</p>
            </div>
            <p class="text-xs opacity-80 italic">
                * Note: WFH and WFA location requirements are automatically bypassed.
            </p>
        </div>
    </div>
</x-app-layout>
