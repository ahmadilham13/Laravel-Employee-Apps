<x-app-layout>
    <h2 class="my-6 text-2xl font-semibold text-gray-700 dark:text-gray-200">
        {{ __('Manajemen Pengajuan Cuti') }}
    </h2>

    {{-- Flash Messages --}}
    @if(session('success'))
        <div class="flex items-center p-4 mb-6 text-sm font-medium text-green-700 bg-green-100 rounded-lg dark:bg-green-900/30 dark:text-green-300 border border-green-200 dark:border-green-800">
            <svg class="w-5 h-5 mr-3 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
            </svg>
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="flex items-center p-4 mb-6 text-sm font-medium text-red-700 bg-red-100 rounded-lg dark:bg-red-900/30 dark:text-red-300 border border-red-200 dark:border-red-800">
            <svg class="w-5 h-5 mr-3 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm-1-9a1 1 0 112 0v4a1 1 0 11-2 0V9zm1-5a1 1 0 100 2 1 1 0 000-2z" clip-rule="evenodd"/>
            </svg>
            {{ session('error') }}
        </div>
    @endif

    {{-- Filter --}}
    <div class="flex items-center mb-6 space-x-2">
        <a href="{{ route('admin.leave-requests.index') }}" class="px-4 py-2 text-sm font-medium rounded-lg transition-colors {{ !request('status') ? 'bg-purple-600 text-white' : 'bg-white text-gray-600 dark:bg-gray-800 dark:text-gray-300 border border-gray-300 dark:border-gray-600 hover:bg-gray-50 dark:hover:bg-gray-700' }}">
            Semua
        </a>
        <a href="{{ route('admin.leave-requests.index', ['status' => 'pending']) }}" class="px-4 py-2 text-sm font-medium rounded-lg transition-colors {{ request('status') === 'pending' ? 'bg-yellow-500 text-white' : 'bg-white text-gray-600 dark:bg-gray-800 dark:text-gray-300 border border-gray-300 dark:border-gray-600 hover:bg-gray-50 dark:hover:bg-gray-700' }}">
            Pending
        </a>
        <a href="{{ route('admin.leave-requests.index', ['status' => 'approved']) }}" class="px-4 py-2 text-sm font-medium rounded-lg transition-colors {{ request('status') === 'approved' ? 'bg-green-500 text-white' : 'bg-white text-gray-600 dark:bg-gray-800 dark:text-gray-300 border border-gray-300 dark:border-gray-600 hover:bg-gray-50 dark:hover:bg-gray-700' }}">
            Approved
        </a>
        <a href="{{ route('admin.leave-requests.index', ['status' => 'rejected']) }}" class="px-4 py-2 text-sm font-medium rounded-lg transition-colors {{ request('status') === 'rejected' ? 'bg-red-500 text-white' : 'bg-white text-gray-600 dark:bg-gray-800 dark:text-gray-300 border border-gray-300 dark:border-gray-600 hover:bg-gray-50 dark:hover:bg-gray-700' }}">
            Rejected
        </a>
    </div>

    {{-- Leave Requests Table --}}
    <div class="w-full overflow-hidden rounded-lg shadow-md border border-gray-150 dark:border-gray-700">
        <div class="w-full overflow-x-auto">
            <table class="w-full whitespace-no-wrap">
                <thead>
                    <tr class="text-xs font-semibold tracking-wide text-left text-gray-500 uppercase border-b border-gray-200 dark:border-gray-700 bg-gray-50 dark:text-gray-400 dark:bg-gray-800">
                        <th class="px-4 py-3">Employee</th>
                        <th class="px-4 py-3">Tanggal Mulai</th>
                        <th class="px-4 py-3">Tanggal Selesai</th>
                        <th class="px-4 py-3">Durasi</th>
                        <th class="px-4 py-3">Alasan</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-150 dark:divide-gray-700 dark:bg-gray-800">
                    @forelse ($leaveRequests as $leave)
                        <tr class="text-gray-700 dark:text-gray-400">
                            <td class="px-4 py-3 text-sm">
                                <div class="flex items-center">
                                    <div>
                                        <p class="font-semibold text-gray-800 dark:text-gray-200">{{ $leave->user->name }}</p>
                                        <p class="text-xs text-gray-500 dark:text-gray-400">{{ $leave->user->email }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-3 text-sm">
                                {{ $leave->start_date->format('d M Y') }}
                            </td>
                            <td class="px-4 py-3 text-sm">
                                {{ $leave->end_date->format('d M Y') }}
                            </td>
                            <td class="px-4 py-3 text-sm">
                                {{ $leave->duration }} Hari
                            </td>
                            <td class="px-4 py-3 text-sm max-w-xs truncate" title="{{ $leave->reason }}">
                                {{ $leave->reason }}
                            </td>
                            <td class="px-4 py-3 text-sm">
                                @if($leave->status === 'pending')
                                    <span class="px-2 py-1 font-semibold leading-tight text-yellow-700 bg-yellow-100 rounded-full dark:bg-yellow-700 dark:text-yellow-100">
                                        Pending
                                    </span>
                                @elseif($leave->status === 'approved')
                                    <span class="px-2 py-1 font-semibold leading-tight text-green-700 bg-green-100 rounded-full dark:bg-green-700 dark:text-green-100">
                                        Approved
                                    </span>
                                @else
                                    <span class="px-2 py-1 font-semibold leading-tight text-red-700 bg-red-100 rounded-full dark:text-red-100 dark:bg-red-700">
                                        Rejected
                                    </span>
                                @endif
                                @if($leave->approver)
                                    <p class="text-xs mt-1 text-gray-500">Oleh: {{ $leave->approver->name }}</p>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-sm text-right space-x-2">
                                @if($leave->status === 'pending')
                                    <form action="{{ route('admin.leave-requests.approve', $leave) }}" method="POST" class="inline-block" onsubmit="return confirm('Apakah Anda yakin ingin MENYETUJUI cuti ini?');">
                                        @csrf
                                        <button type="submit" class="flex items-center justify-center px-2 py-1 text-sm font-medium leading-5 text-white transition-colors duration-150 bg-green-500 border border-transparent rounded-lg active:bg-green-600 hover:bg-green-600 focus:outline-none focus:shadow-outline-green">
                                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                            </svg>
                                            Approve
                                        </button>
                                    </form>
                                    <form action="{{ route('admin.leave-requests.reject', $leave) }}" method="POST" class="inline-block" onsubmit="return confirm('Apakah Anda yakin ingin MENOLAK cuti ini?');">
                                        @csrf
                                        <button type="submit" class="flex items-center justify-center px-2 py-1 text-sm font-medium leading-5 text-white transition-colors duration-150 bg-red-500 border border-transparent rounded-lg active:bg-red-600 hover:bg-red-600 focus:outline-none focus:shadow-outline-red">
                                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                            </svg>
                                            Reject
                                        </button>
                                    </form>
                                @else
                                    <span class="text-gray-400 dark:text-gray-500 italic text-xs">
                                        Sudah diproses
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-8 text-center text-gray-500 dark:text-gray-400">
                                <div class="flex flex-col items-center justify-center">
                                    <svg class="w-12 h-12 mb-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/>
                                    </svg>
                                    <p class="text-base font-medium">Tidak ada data pengajuan cuti.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-4 py-3 text-xs font-semibold tracking-wide text-gray-500 uppercase border-t border-gray-150 dark:border-gray-700 bg-gray-50 dark:text-gray-400 dark:bg-gray-800">
            {{ $leaveRequests->appends(request()->query())->links() }}
        </div>
    </div>
</x-app-layout>
