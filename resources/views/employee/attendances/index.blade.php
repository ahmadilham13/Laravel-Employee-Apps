<x-app-layout>
    <!-- Leaflet Mapping Library CDN -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
    <style>
        .leaflet-container {
            z-index: 10 !important;
        }
    </style>

    <!-- Page title -->
    <div class="my-6">
        <h2 class="text-2xl font-semibold text-gray-700 dark:text-gray-200">
            {{ __('Daily Attendance') }}
        </h2>
        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
            Submit your daily work shift check-in and check-out records using location geofencing coordinates.
        </p>
    </div>

    <!-- Livewire Attendance Panel Component -->
    <livewire:attendance-panel />
</x-app-layout>
