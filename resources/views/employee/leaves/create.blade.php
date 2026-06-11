<x-app-layout>
    <div class="flex items-center justify-between mb-6">
        <h2 class="my-6 text-2xl font-semibold text-gray-700 dark:text-gray-200">
            {{ __('Form Pengajuan Cuti') }}
        </h2>
        <a
            href="{{ route('leave-requests.index') }}"
            class="inline-flex items-center px-4 py-2 text-sm font-medium text-gray-600 bg-white border border-gray-300 rounded-lg dark:text-gray-300 dark:bg-gray-800 dark:border-gray-600 hover:bg-gray-50 dark:hover:bg-gray-700 focus:outline-none focus:shadow-outline-gray transition-colors"
        >
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Kembali
        </a>
    </div>

    {{-- Error Flash --}}
    @if(session('error'))
        <div class="flex items-center p-4 mb-6 text-sm font-medium text-red-700 bg-red-100 rounded-lg dark:bg-red-900/30 dark:text-red-300 border border-red-200 dark:border-red-800">
            <svg class="w-5 h-5 mr-3 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm-1-9a1 1 0 112 0v4a1 1 0 11-2 0V9zm1-5a1 1 0 100 2 1 1 0 000-2z" clip-rule="evenodd"/>
            </svg>
            {{ session('error') }}
        </div>
    @endif

    <div class="px-6 py-8 bg-white rounded-lg shadow-md dark:bg-gray-800 border border-gray-150 dark:border-gray-700">
        <form action="{{ route('leave-requests.store') }}" method="POST">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <!-- Tanggal Mulai -->
                <div>
                    <label class="block text-sm text-gray-700 dark:text-gray-400 font-medium mb-2">
                        Tanggal Mulai <span class="text-red-500">*</span>
                    </label>
                    <input
                        type="date"
                        name="start_date"
                        id="start_date"
                        class="block w-full text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input rounded-md border-gray-300 @error('start_date') border-red-500 @enderror"
                        value="{{ old('start_date', now()->addDay()->format('Y-m-d')) }}"
                        min="{{ now()->format('Y-m-d') }}"
                        required
                    />
                    @error('start_date')
                        <span class="text-xs text-red-600 dark:text-red-400 mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Tanggal Selesai -->
                <div>
                    <label class="block text-sm text-gray-700 dark:text-gray-400 font-medium mb-2">
                        Tanggal Selesai <span class="text-red-500">*</span>
                    </label>
                    <input
                        type="date"
                        name="end_date"
                        id="end_date"
                        class="block w-full text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input rounded-md border-gray-300 @error('end_date') border-red-500 @enderror"
                        value="{{ old('end_date', now()->addDays(2)->format('Y-m-d')) }}"
                        min="{{ now()->format('Y-m-d') }}"
                        required
                    />
                    @error('end_date')
                        <span class="text-xs text-red-600 dark:text-red-400 mt-1 block">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <!-- Alasan -->
            <div class="mb-6">
                <label class="block text-sm text-gray-700 dark:text-gray-400 font-medium mb-2">
                    Alasan Cuti <span class="text-red-500">*</span>
                </label>
                <textarea
                    name="reason"
                    class="block w-full mt-1 text-sm dark:text-gray-300 dark:border-gray-600 dark:bg-gray-700 form-textarea focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:focus:shadow-outline-gray rounded-md border-gray-300 @error('reason') border-red-500 @enderror"
                    rows="4"
                    placeholder="Tuliskan alasan lengkap mengapa Anda mengajukan cuti..."
                    required
                >{{ old('reason') }}</textarea>
                @error('reason')
                    <span class="text-xs text-red-600 dark:text-red-400 mt-1 block">{{ $message }}</span>
                @else
                    <span class="text-xs text-gray-500 dark:text-gray-400 mt-1 block">Minimal 10 karakter.</span>
                @enderror
            </div>

            <div class="flex items-center justify-end mt-8 border-t border-gray-100 dark:border-gray-700 pt-6">
                <button
                    type="submit"
                    class="px-6 py-2.5 text-sm font-medium leading-5 text-white transition-colors duration-150 bg-purple-600 border border-transparent rounded-lg active:bg-purple-600 hover:bg-purple-700 focus:outline-none focus:shadow-outline-purple"
                >
                    Kirim Pengajuan Cuti
                </button>
            </div>
        </form>
    </div>
</x-app-layout>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const startDateInput = document.getElementById('start_date');
        const endDateInput = document.getElementById('end_date');

        startDateInput.addEventListener('change', function() {
            // Ensure end date minimum is the selected start date
            endDateInput.min = this.value;
            
            // If current end date is before new start date, update it
            if (endDateInput.value && endDateInput.value < this.value) {
                endDateInput.value = this.value;
            }
        });
    });
</script>
