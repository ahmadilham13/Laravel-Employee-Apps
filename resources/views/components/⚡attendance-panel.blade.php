<?php

use App\Models\Attendance;
use App\Models\Contract;
use App\Services\AttendanceService;
use App\Services\SettingService;
use Livewire\Component;
use Livewire\WithPagination;

new class extends Component
{
    use WithPagination;

    public ?Attendance $todayAttendance = null;
    public bool $isWFO = false;
    public string $workType = '';
    public string $contractName = '';
    public string $checkinStart = '';
    public string $checkinEnd = '';
    public string $checkoutTime = '';

    public float $officeLat = 0.0;
    public float $officeLng = 0.0;
    public int $officeRadius = 100;

    public string $successMessage = '';
    public string $errorMessage = '';

    public function mount()
    {
        $user = auth()->user();
        $contract = $user->contract;
        if ($contract) {
            $this->isWFO = $contract->work_type === 'WFO';
            $this->workType = $contract->work_type;
            $this->contractName = $contract->name;
            $this->checkinStart = $contract->checkin_start;
            $this->checkinEnd = $contract->checkin_end;
            $this->checkoutTime = $contract->checkout_time;
        }

        $officeSettings = app(SettingService::class)->getOfficeSettings();
        $this->officeLat = (float) ($officeSettings['office_latitude'] ?? 0.0);
        $this->officeLng = (float) ($officeSettings['office_longitude'] ?? 0.0);
        $this->officeRadius = (int) ($officeSettings['office_radius'] ?? 100);

        $this->loadTodayRecord();
    }

    public function loadTodayRecord()
    {
        $this->todayAttendance = app(AttendanceService::class)->getTodayRecord(auth()->id());
    }

    public function checkin(float $latitude, float $longitude)
    {
        try {
            $user = auth()->user();
            $attendanceService = app(AttendanceService::class);
            $attendanceService->checkin($user, $latitude, $longitude);

            $this->loadTodayRecord();
            $this->successMessage = __('Checked in successfully.');
            $this->errorMessage = '';

            $this->resetPage();
        } catch (\Exception $e) {
            $this->errorMessage = $e->getMessage();
            $this->successMessage = '';
        }
    }

    public function checkout(float $latitude, float $longitude, ?string $reason = null)
    {
        try {
            $user = auth()->user();
            $attendanceService = app(AttendanceService::class);
            $attendanceService->checkout($user, $latitude, $longitude, $reason);

            $this->loadTodayRecord();
            $this->successMessage = __('Checked out successfully.');
            $this->errorMessage = '';

            $this->resetPage();
        } catch (\Exception $e) {
            $this->errorMessage = $e->getMessage();
            $this->successMessage = '';
        }
    }

    public function render()
    {
        $logs = app(AttendanceService::class)->getUserLogs(auth()->id(), 10);
        return view('components.⚡attendance-panel', [
            'logs' => $logs
        ]);
    }
};
?>

<div>
    <!-- Alert Notifications -->
    @if($successMessage)
        <div class="p-4 mb-6 text-sm font-semibold text-green-700 bg-green-100 rounded-lg dark:bg-green-700 dark:text-green-100">
            {{ $successMessage }}
        </div>
    @endif

    @if($errorMessage)
        <div class="p-4 mb-6 text-sm font-semibold text-red-700 bg-red-100 rounded-lg dark:bg-red-700 dark:text-red-100">
            {{ $errorMessage }}
        </div>
    @endif

    <!-- Main Action Board -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8" x-data="attendancePanel($wire)">
        
        <!-- Interactive Check-In/Out Card -->
        <div class="lg:col-span-2 bg-white dark:bg-gray-800 rounded-lg border border-gray-150 dark:border-gray-700 shadow-md p-6 flex flex-col justify-between">
            <div>
                <h3 class="text-lg font-bold text-gray-800 dark:text-white mb-2">
                    {{ __('Shift Clock') }}
                </h3>
                <p class="text-xs text-gray-500 dark:text-gray-400 mb-6">
                    Check-in requires GPS coordinate mapping. Please ensure location permissions are enabled.
                </p>

                <!-- Status Panel -->
                <div class="grid grid-cols-2 gap-4 mb-6 p-4 bg-gray-55 dark:bg-gray-900/40 rounded-lg border dark:border-gray-750">
                    <div>
                        <span class="text-xs text-gray-500 dark:text-gray-400 block">{{ __('Today\'s Check-In') }}</span>
                        @if($todayAttendance)
                            <span class="text-lg font-bold font-mono text-purple-600 dark:text-purple-400">
                                {{ substr($todayAttendance->checkin_time, 0, 5) }}
                            </span>
                            <span class="ml-1 px-2 py-0.5 rounded-full text-[9px] font-bold uppercase leading-none {{ $todayAttendance->checkin_status === 'ontime' ? 'bg-green-100 text-green-700 dark:bg-green-900/20 dark:text-green-300' : 'bg-red-100 text-red-700 dark:bg-red-900/20 dark:text-red-300' }}">
                                {{ $todayAttendance->checkin_status }}
                            </span>
                        @else
                            <span class="text-sm text-gray-400 italic block mt-1">{{ __('Not checked in') }}</span>
                        @endif
                    </div>
                    <div>
                        <span class="text-xs text-gray-500 dark:text-gray-400 block">{{ __('Today\'s Check-Out') }}</span>
                        @if($todayAttendance && $todayAttendance->checkout_time)
                            <span class="text-lg font-bold font-mono text-purple-600 dark:text-purple-400">
                                {{ substr($todayAttendance->checkout_time, 0, 5) }}
                            </span>
                            <span class="ml-1 px-2 py-0.5 rounded-full text-[9px] font-bold uppercase leading-none {{ $todayAttendance->checkout_status === 'normal' ? 'bg-green-100 text-green-700 dark:bg-green-900/20 dark:text-green-300' : 'bg-orange-100 text-orange-700 dark:bg-orange-900/20 dark:text-orange-300' }}">
                                {{ str_replace('_', ' ', $todayAttendance->checkout_status) }}
                            </span>
                        @else
                            <span class="text-sm text-gray-400 italic block mt-1">{{ __('Not checked out') }}</span>
                        @endif
                    </div>
                </div>

                <!-- GPS Location Information (WFO Only) -->
                @if($isWFO)
                    <div class="mb-6 p-4 rounded-lg border text-sm" 
                         :class="inRange ? 'bg-green-100 text-green-700 border-green-200 dark:bg-green-900/20 dark:text-green-300 dark:border-green-800' : 'bg-red-100 text-red-700 border-red-200 dark:bg-red-900/20 dark:text-red-300 dark:border-red-800'">
                        <div class="flex items-center gap-2 font-semibold">
                            <template x-if="inRange">
                                <svg class="w-5 h-5 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"></path>
                                </svg>
                            </template>
                            <template x-if="!inRange">
                                <svg class="w-5 h-5 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M12 8a2 2 0 11-4 0 2 2 0 014 0zM10 2a8 8 0 100 16 8 8 0 000-16zm0 14a6 6 0 110-12 6 6 0 010 12z" clip-rule="evenodd"></path>
                                </svg>
                            </template>
                            <span x-text="locationMessage">Determining GPS location...</span>
                        </div>
                        <p class="text-xs mt-1.5 opacity-90" x-text="distanceDetail">
                            Gathering geolocation data from device sensors...
                        </p>
                        
                        <!-- Retry & Troubleshoot Area -->
                        <div class="mt-3 pt-3 border-t border-current/10 flex flex-wrap items-center justify-between gap-2 text-xs">
                            <button type="button" @click="fetchLocation()" class="underline font-semibold hover:opacity-85 flex items-center gap-1 focus:outline-none">
                                <svg class="w-3.5 h-3.5 animate-spin" x-show="gpsLoading" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                                <svg class="w-3.5 h-3.5" x-show="!gpsLoading" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M4 2a1 1 0 011 1v2.101a7.002 7.002 0 0111.601 2.566 1 1 0 11-1.885.666A5.002 5.002 0 005.999 7H9a1 1 0 110 2H4a1 1 0 01-1-1V3a1 1 0 011-1zm.008 9.005a1 1 0 01.94 1.055 5.002 5.002 0 008.053 2.946H11a1 1 0 110-2h5a1 1 0 011 1v5a1 1 0 11-2 0v-2.101a7.002 7.002 0 01-11.601-2.566 1 1 0 011.009-1.334z" clip-rule="evenodd"></path>
                                </svg>
                                <span>{{ __('Retry GPS Connection') }}</span>
                            </button>
                            <span class="opacity-75">
                                {{ __('Note: Requires HTTPS & location permissions enabled.') }}
                            </span>
                        </div>
                    </div>

                    <!-- Interactive Geofence Map -->
                    <div class="mb-6" wire:ignore>
                        <div id="attendance-map" style="height: 300px; width: 100%; position: relative;" class="rounded-lg shadow-xs border border-gray-150 dark:border-gray-700 bg-gray-100 dark:bg-gray-900 overflow-hidden"></div>
                    </div>
                @else
                    <div class="mb-6 p-4 bg-purple-100 text-purple-700 border border-purple-200 dark:bg-purple-900/20 dark:text-purple-300 dark:border-purple-800 rounded-lg text-sm flex items-center gap-2">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M11.3 1.046A1 1 0 0112 2v5h4a1 1 0 01.82 1.573l-7 10A1 1 0 018 18v-5H4a1 1 0 01-.82-1.573l7-10a1 1 0 011.12-.38z" clip-rule="evenodd"></path>
                        </svg>
                        <span>
                            Location verification bypassed for work type: <strong>{{ $workType ?: 'Free' }}</strong>.
                        </span>
                    </div>
                @endif
            </div>

            <!-- Action Buttons / Forms -->
            <div class="mt-4">
                @if(!$contractName)
                    <div class="p-4 bg-orange-100 text-orange-700 rounded-lg text-sm border border-orange-200 dark:bg-orange-900/20 dark:text-orange-300 dark:border-orange-850">
                        {{ __('No shift contract is currently assigned to your account. Please consult with the HR administrator.') }}
                    </div>
                @elseif(!$todayAttendance)
                    <!-- Check In Form -->
                    <div class="space-y-4">
                        <button type="button" 
                                @click="submitCheckin()"
                                class="w-full py-3 px-4 font-bold text-center text-white bg-purple-600 rounded-lg hover:bg-purple-750 transition duration-150 focus:outline-none focus:shadow-outline-purple disabled:opacity-50 disabled:cursor-not-allowed"
                                :disabled="gpsLoading || (isWFO && !inRange) || loadingAction">
                            <span x-show="!gpsLoading && !loadingAction">{{ __('Check In Now') }}</span>
                            <span x-show="gpsLoading">{{ __('Securing GPS lock...') }}</span>
                            <span x-show="loadingAction" class="flex items-center justify-center gap-2">
                                <svg class="w-4 h-4 animate-spin text-white" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                                {{ __('Processing Check-in...') }}
                            </span>
                        </button>
                    </div>
                @elseif(!$todayAttendance->checkout_time)
                    <!-- Check Out Form -->
                    <div class="space-y-4">
                        <!-- Early checkout reason text box -->
                        <div x-show="isEarlyLeaving()" class="mb-4 space-y-2">
                            <label class="block text-sm">
                                <span class="text-red-600 dark:text-red-400 font-semibold">{{ __('Reason for Early Checkout (Required)') }}</span>
                                <textarea x-model="earlyLeavingReason" placeholder="Explain why you need to leave before your shift checkout time..." class="block w-full mt-1 text-sm dark:text-gray-300 dark:border-gray-600 dark:bg-gray-700 form-textarea focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:focus:shadow-outline-gray rounded-md" rows="2"></textarea>
                            </label>
                        </div>

                        <button type="button" 
                                @click="submitCheckout()"
                                class="w-full py-3 px-4 font-bold text-center text-white bg-purple-600 rounded-lg hover:bg-purple-750 transition duration-150 focus:outline-none focus:shadow-outline-purple disabled:opacity-50 disabled:cursor-not-allowed"
                                :disabled="gpsLoading || (isWFO && !inRange) || loadingAction || (isEarlyLeaving() && !earlyLeavingReason.trim())">
                            <span x-show="!gpsLoading && !loadingAction">{{ __('Check Out Now') }}</span>
                            <span x-show="gpsLoading">{{ __('Securing GPS lock...') }}</span>
                            <span x-show="loadingAction" class="flex items-center justify-center gap-2">
                                <svg class="w-4 h-4 animate-spin text-white" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                                {{ __('Processing Check-out...') }}
                            </span>
                        </button>
                    </div>
                @else
                    <div class="p-4 bg-green-100 text-green-700 rounded-lg text-sm border border-green-200 dark:bg-green-900/20 dark:text-green-300 dark:border-green-800 text-center font-bold">
                        {{ __('You have completed today\'s attendance. Thank you!') }}
                    </div>
                @endif
            </div>
        </div>

        <!-- Shift & Office Info Card -->
        <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-150 dark:border-gray-700 shadow-md p-6 self-start space-y-4">
            <h3 class="text-sm font-bold text-gray-800 dark:text-white uppercase tracking-wider border-b dark:border-gray-700 pb-2">
                {{ __('My Work Schedule') }}
            </h3>
            
            @if($contractName)
                <div class="space-y-3 text-sm">
                    <div>
                        <span class="text-gray-400 dark:text-gray-500 block text-xs uppercase font-bold">{{ __('Shift Name') }}</span>
                        <span class="font-semibold text-gray-850 dark:text-gray-250">{{ $contractName }}</span>
                    </div>
                    <div>
                        <span class="text-gray-400 dark:text-gray-500 block text-xs uppercase font-bold">{{ __('Location Type') }}</span>
                        <span class="font-semibold text-gray-850 dark:text-gray-250">{{ $workType }}</span>
                    </div>
                    <div>
                        <span class="text-gray-400 dark:text-gray-500 block text-xs uppercase font-bold">{{ __('Check-In window') }}</span>
                        <span class="font-semibold text-gray-850 dark:text-gray-250 font-mono">
                            {{ substr($checkinStart, 0, 5) }} - {{ substr($checkinEnd, 0, 5) }}
                        </span>
                        <span class="text-xs text-gray-400 dark:text-gray-500 italic block mt-0.5">(Check-in after {{ substr($checkinEnd, 0, 5) }} is late)</span>
                    </div>
                    <div>
                        <span class="text-gray-400 dark:text-gray-500 block text-xs uppercase font-bold">{{ __('Shift Checkout Time') }}</span>
                        <span class="font-semibold text-gray-850 dark:text-gray-250 font-mono">
                            {{ substr($checkoutTime, 0, 5) }}
                        </span>
                        <span class="text-xs text-gray-400 dark:text-gray-500 italic block mt-0.5">(Checkout before {{ substr($checkoutTime, 0, 5) }} requires a reason)</span>
                    </div>
                </div>
            @else
                <span class="text-sm text-gray-400 dark:text-gray-500 italic">{{ __('No schedule set.') }}</span>
            @endif
        </div>
    </div>

    <!-- Attendance History Table -->
    <div class="w-full mb-8 overflow-hidden rounded-lg shadow-xs border border-gray-150 dark:border-gray-700 bg-white dark:bg-gray-800">
        <div class="p-4 border-b border-gray-150 dark:border-gray-700">
            <h3 class="text-sm font-bold text-gray-800 dark:text-white uppercase tracking-wider">
                {{ __('My Attendance History') }}
            </h3>
        </div>

        <div class="w-full overflow-x-auto">
            <table class="w-full whitespace-no-wrap">
                <thead>
                    <tr class="text-xs font-semibold tracking-wide text-left text-gray-500 uppercase border-b dark:border-gray-700 bg-gray-50 dark:text-gray-400 dark:bg-gray-800">
                        <th class="px-4 py-3">{{ __('Date') }}</th>
                        <th class="px-4 py-3">{{ __('Check-In Time') }}</th>
                        <th class="px-4 py-3">{{ __('Check-In Status') }}</th>
                        <th class="px-4 py-3">{{ __('Check-Out Time') }}</th>
                        <th class="px-4 py-3">{{ __('Check-Out Status') }}</th>
                        <th class="px-4 py-3">{{ __('Reason for Early Out') }}</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y dark:divide-gray-700 dark:bg-gray-800">
                    @forelse($logs as $log)
                        <tr class="text-gray-700 dark:text-gray-400 text-sm">
                            <td class="px-4 py-3 font-semibold">
                                {{ $log->date->format('M d, Y') }}
                            </td>
                            <td class="px-4 py-3 font-mono">
                                {{ substr($log->checkin_time, 0, 5) }}
                            </td>
                            <td class="px-4 py-3 text-xs">
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase leading-none {{ $log->checkin_status === 'ontime' ? 'bg-green-100 text-green-700 dark:bg-green-900/40 dark:text-green-300' : 'bg-red-100 text-red-700 dark:bg-red-900/40 dark:text-red-300' }}">
                                    {{ $log->checkin_status }}
                                </span>
                            </td>
                            <td class="px-4 py-3 font-mono">
                                {{ $log->checkout_time ? substr($log->checkout_time, 0, 5) : '-' }}
                            </td>
                            <td class="px-4 py-3 text-xs">
                                @if($log->checkout_time)
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase leading-none {{ $log->checkout_status === 'normal' ? 'bg-green-100 text-green-700 dark:bg-green-900/40 dark:text-green-300' : 'bg-orange-100 text-orange-700 dark:bg-orange-900/40 dark:text-orange-300' }}">
                                        {{ str_replace('_', ' ', $log->checkout_status) }}
                                    </span>
                                @else
                                    <span class="text-xs text-gray-400 italic">{{ __('Not Checked Out') }}</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-xs italic text-gray-500 max-w-xs truncate">
                                {{ $log->early_leaving_reason ?: '-' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-gray-500 dark:text-gray-400">
                                {{ __('No attendance history logs found.') }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if($logs->hasPages())
            <div class="px-4 py-3 text-xs font-semibold tracking-wide text-gray-500 border-t dark:border-gray-700 bg-gray-50 dark:text-gray-400 dark:bg-gray-800">
                {{ $logs->links() }}
            </div>
        @endif
    </div>

    <!-- Geolocation and Alpine Panel Scripts -->
    <script>
        function attendancePanel($wire) {
            return {
                lat: 0,
                lng: 0,
                gpsLoading: @json($isWFO),
                isWFO: @json($isWFO),
                officeLat: @json($officeLat),
                officeLng: @json($officeLng),
                officeRadius: @json($officeRadius),
                inRange: false,
                locationMessage: 'Fetching location coordinates...',
                distanceDetail: 'Contacting device GPS satellites...',
                earlyLeavingReason: '',
                loadingAction: false,

                // Leaflet Map instance & layers
                map: null,
                userMarker: null,
                officeMarker: null,
                radiusCircle: null,

                init() {
                    if (this.isWFO) {
                        setTimeout(() => {
                            this.initMap();
                        }, 100);
                    }
                    this.fetchLocation();
                },

                initMap() {
                    if (typeof L === 'undefined') {
                        console.warn('Leaflet library is not loaded yet.');
                        return;
                    }
                    if (this.map) return;

                    try {
                        this.map = L.map('attendance-map').setView([this.officeLat, this.officeLng], 16);

                        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                            maxZoom: 19,
                            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>'
                        }).addTo(this.map);

                        const redIcon = L.icon({
                            iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-red.png',
                            shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/images/marker-shadow.png',
                            iconSize: [25, 41],
                            iconAnchor: [12, 41],
                            popupAnchor: [1, -34],
                            shadowSize: [41, 41]
                        });

                        this.officeMarker = L.marker([this.officeLat, this.officeLng], { icon: redIcon })
                            .addTo(this.map)
                            .bindPopup('<b>Office Location (HQ)</b><br>Geofence target area.')
                            .openPopup();

                        this.radiusCircle = L.circle([this.officeLat, this.officeLng], {
                            color: '#ef4444',
                            fillColor: '#ef4444',
                            fillOpacity: 0.15,
                            radius: this.officeRadius
                        }).addTo(this.map);

                        setTimeout(() => {
                            if (this.map) {
                                this.map.invalidateSize();
                            }
                        }, 200);
                    } catch (e) {
                        console.error('Failed to initialize map:', e);
                    }
                },

                updateMapLocation() {
                    if (!this.map) {
                        this.initMap();
                    }
                    if (!this.map) return;

                    try {
                        this.map.invalidateSize();

                        const blueIcon = L.icon({
                            iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-blue.png',
                            shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/images/marker-shadow.png',
                            iconSize: [25, 41],
                            iconAnchor: [12, 41],
                            popupAnchor: [1, -34],
                            shadowSize: [41, 41]
                        });

                        if (this.userMarker) {
                            this.userMarker.setLatLng([this.lat, this.lng]);
                        } else {
                            this.userMarker = L.marker([this.lat, this.lng], { icon: blueIcon })
                                .addTo(this.map)
                                .bindPopup('<b>Your Current Position</b>')
                                .openPopup();
                        }

                        const group = L.featureGroup([this.officeMarker, this.userMarker]);
                        this.map.fitBounds(group.getBounds().pad(0.2));

                        if (this.inRange) {
                            this.radiusCircle.setStyle({
                                color: '#10b981',
                                fillColor: '#10b981'
                            });
                        } else {
                            this.radiusCircle.setStyle({
                                color: '#ef4444',
                                fillColor: '#ef4444'
                            });
                        }
                    } catch (e) {
                        console.error('Failed to update map position:', e);
                    }
                },

                fetchLocation() {
                    if (!navigator.geolocation) {
                        this.gpsLoading = false;
                        this.locationMessage = 'GPS Not Supported';
                        this.distanceDetail = 'Your browser does not support Geolocation APIs.';
                        return;
                    }

                    navigator.geolocation.getCurrentPosition(
                        (position) => {
                            this.lat = position.coords.latitude;
                            this.lng = position.coords.longitude;
                            this.gpsLoading = false;

                            if (this.isWFO) {
                                const dist = this.getHaversineDistance(
                                    this.lat, 
                                    this.lng, 
                                    this.officeLat, 
                                    this.officeLng
                                );
                                
                                if (dist <= this.officeRadius) {
                                    this.inRange = true;
                                    this.locationMessage = 'Inside Allowed Office Radius';
                                    this.distanceDetail = `Distance from office: ${Math.round(dist)} meters (Maximum radius limit: ${this.officeRadius} meters). Access Granted.`;
                                } else {
                                    this.inRange = false;
                                    this.locationMessage = 'Outside Office Geofence';
                                    this.distanceDetail = `Distance from office: ${Math.round(dist)} meters (You are outside the required ${this.officeRadius} meters radius). Access Blocked.`;
                                }
                                this.updateMapLocation();
                            } else {
                                this.inRange = true;
                                this.locationMessage = 'Ready';
                                this.distanceDetail = `Coordinates mapped: ${this.lat.toFixed(5)}, ${this.lng.toFixed(5)}. Location check bypassed.`;
                            }
                        },
                        (error) => {
                            this.gpsLoading = false;
                            this.inRange = false;
                            this.locationMessage = 'GPS Coordinates Mapping Failed';
                            switch(error.code) {
                                case error.PERMISSION_DENIED:
                                    this.distanceDetail = 'Location request was denied. Please allow GPS access to check in.';
                                    break;
                                case error.POSITION_UNAVAILABLE:
                                    this.distanceDetail = 'Device location info is unavailable.';
                                    break;
                                case error.TIMEOUT:
                                    this.distanceDetail = 'GPS coordinates request timed out.';
                                    break;
                                default:
                                    this.distanceDetail = 'An unknown GPS error occurred.';
                            }
                        },
                        { enableHighAccuracy: true, timeout: 10000 }
                    );
                },

                getHaversineDistance(lat1, lon1, lat2, lon2) {
                    const R = 6371000;
                    const dLat = (lat2 - lat1) * Math.PI / 180;
                    const dLon = (lon2 - lon1) * Math.PI / 180;
                    
                    const a = Math.sin(dLat / 2) * Math.sin(dLat / 2) +
                              Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) *
                              Math.sin(dLon / 2) * Math.sin(dLon / 2);
                    
                    const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
                    return R * c;
                },

                isEarlyLeaving() {
                    const checkoutTimeStr = '{{ $checkoutTime }}';
                    if (!checkoutTimeStr) return false;
                    const now = new Date();
                    const timeParts = checkoutTimeStr.split(':');
                    
                    const checkoutTime = new Date();
                    checkoutTime.setHours(parseInt(timeParts[0]), parseInt(timeParts[1]), parseInt(timeParts[2] || '0'), 0);
                    
                    return now < checkoutTime;
                },

                submitCheckin() {
                    if (this.isWFO && !this.inRange) {
                        alert('Check-in blocked: You must be inside the office radius.');
                        return;
                    }
                    this.loadingAction = true;
                    $wire.checkin(this.lat, this.lng).then(() => {
                        this.loadingAction = false;
                    });
                },

                submitCheckout() {
                    if (this.isWFO && !this.inRange) {
                        alert('Check-out blocked: You must be inside the office radius.');
                        return;
                    }
                    this.loadingAction = true;
                    $wire.checkout(this.lat, this.lng, this.earlyLeavingReason).then(() => {
                        this.loadingAction = false;
                        this.earlyLeavingReason = '';
                    });
                }
            }
        }
    </script>
</div>