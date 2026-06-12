<x-app-layout>
    <div class="flex items-center justify-between px-6 py-4">
        <div>
            <h2 class="text-2xl font-semibold text-gray-700 dark:text-gray-200">
                {{ __('System Logs') }}
            </h2>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                Monitor system activity and user authentication events.
            </p>
        </div>
    </div>

    <div class="w-full overflow-hidden rounded-lg shadow-xs mt-4">
        <div class="flex items-center justify-between p-4 bg-white dark:bg-gray-800 border-b dark:border-gray-700">
            <!-- Search and Filter Form -->
            <form method="GET" action="{{ route('admin.activity-logs.index') }}" class="flex w-full sm:w-auto items-center space-x-2">
                <div class="relative w-full max-w-sm">
                    <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                        <svg class="w-4 h-4 text-gray-500 dark:text-gray-400" aria-hidden="true" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd"></path>
                        </svg>
                    </div>
                    <input type="text" name="search" value="{{ $search }}" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-purple-500 focus:border-purple-500 block w-full pl-10 p-2 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-purple-500 dark:focus:border-purple-500" placeholder="Search actor or description...">
                </div>

                <select name="log_name" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-purple-500 focus:border-purple-500 block w-full sm:w-48 p-2 dark:bg-gray-700 dark:border-gray-600 dark:text-white dark:focus:ring-purple-500 dark:focus:border-purple-500" onchange="this.form.submit()">
                    <option value="">{{ __('All Types') }}</option>
                    @foreach($logNames as $name)
                        <option value="{{ $name }}" {{ $logName == $name ? 'selected' : '' }}>{{ ucfirst($name) }}</option>
                    @endforeach
                </select>

                <button type="submit" class="px-4 py-2 text-sm font-medium leading-5 text-white transition-colors duration-150 bg-purple-600 border border-transparent rounded-lg active:bg-purple-600 hover:bg-purple-700 focus:outline-none focus:shadow-outline-purple">
                    {{ __('Filter') }}
                </button>
            </form>
        </div>

        <div class="w-full overflow-x-auto">
            <table class="w-full whitespace-no-wrap">
                <thead>
                    <tr class="text-xs font-semibold tracking-wide text-left text-gray-500 uppercase border-b dark:border-gray-700 bg-gray-50 dark:text-gray-400 dark:bg-gray-800">
                        <th class="px-4 py-3">{{ __('Date') }}</th>
                        <th class="px-4 py-3">{{ __('Actor') }}</th>
                        <th class="px-4 py-3">{{ __('Type') }}</th>
                        <th class="px-4 py-3">{{ __('Action') }}</th>
                        <th class="px-4 py-3">{{ __('Details') }}</th>
                    </tr>
                </thead>
                @forelse($logs as $log)
                    <tbody x-data="{ expanded: false }" class="bg-white divide-y dark:divide-gray-700 dark:bg-gray-800">
                        <tr class="text-gray-700 dark:text-gray-400 hover:bg-gray-50 dark:hover:bg-gray-900/50 transition-colors">
                            <td class="px-4 py-3 text-sm">
                                {{ $log->created_at->format('d M Y, H:i') }}
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex items-center text-sm">
                                    @if($log->causer)
                                        <div class="relative w-8 h-8 mr-3 rounded-full shadow-inner overflow-hidden">
                                            <img src="{{ $log->causer->profile_photo_url }}" alt="{{ $log->causer->name }}" class="object-cover w-full h-full">
                                        </div>
                                        <div>
                                            <p class="font-semibold text-gray-800 dark:text-gray-200">{{ $log->causer->name }}</p>
                                        </div>
                                    @else
                                        <span class="text-gray-500 italic">System</span>
                                    @endif
                                </div>
                            </td>
                            <td class="px-4 py-3 text-xs">
                                @if($log->log_name === 'authentication')
                                    <span class="px-2 py-1 font-semibold leading-tight rounded-full bg-blue-100 text-blue-700 dark:bg-blue-900/40 dark:text-blue-300">
                                        {{ ucfirst($log->log_name) }}
                                    </span>
                                @elseif($log->log_name === 'email')
                                    <span class="px-2 py-1 font-semibold leading-tight rounded-full bg-yellow-100 text-yellow-700 dark:bg-yellow-900/40 dark:text-yellow-300">
                                        {{ ucfirst($log->log_name) }}
                                    </span>
                                @else
                                    <span class="px-2 py-1 font-semibold leading-tight rounded-full bg-gray-100 text-gray-700 dark:bg-gray-700 dark:text-gray-300">
                                        {{ ucfirst($log->log_name) }}
                                    </span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-sm">
                                @if($log->log_name === 'authentication')
                                    @if($log->description === 'login')
                                        <span class="text-green-600 dark:text-green-400 font-medium">Logged In</span>
                                    @else
                                        <span class="text-red-600 dark:text-red-400 font-medium">Logged Out</span>
                                    @endif
                                @elseif($log->log_name === 'email')
                                    <div class="flex flex-col">
                                        <span class="font-medium text-gray-800 dark:text-gray-200">{{ $log->description }}</span>
                                        @if(isset($log->properties['mailer']))
                                            <span class="text-xs text-gray-500 mt-0.5">
                                                Status: 
                                                @if(isset($log->properties['status']))
                                                    @if($log->properties['status'] === 'sending')
                                                        <span class="text-blue-600 dark:text-blue-400 font-semibold">Sending</span>
                                                    @elseif($log->properties['status'] === 'failed')
                                                        <span class="text-red-600 dark:text-red-400 font-semibold">Failed</span>
                                                    @else
                                                        <span class="text-green-600 dark:text-green-400 font-semibold">Success</span>
                                                    @endif
                                                @endif
                                                (via {{ $log->properties['mailer'] }})
                                            </span>
                                            @if(isset($log->properties['error']))
                                                <div x-data="{ openError: false }" class="mt-1">
                                                    <button @click="openError = !openError" type="button" class="text-xs font-medium text-red-500 dark:text-red-400 hover:text-red-700 dark:hover:text-red-300 hover:underline focus:outline-none transition-colors">
                                                        <span x-text="openError ? 'Hide Error' : 'View Error Details'"></span>
                                                    </button>
                                                    <div x-show="openError" x-collapse class="mt-1">
                                                        <div class="text-[11px] font-mono text-red-700 dark:text-red-300 bg-red-50 dark:bg-red-900/20 p-2.5 rounded border border-red-100 dark:border-red-800/50 break-words whitespace-pre-wrap max-w-xl shadow-inner">
                                                            {{ $log->properties['error'] }}
                                                        </div>
                                                    </div>
                                                </div>
                                            @endif
                                        @endif
                                    </div>
                                @else
                                    <span class="font-medium text-gray-800 dark:text-gray-200">{{ ucfirst($log->description) }}</span>
                                    @if($log->subject)
                                        <span class="text-gray-500 ml-1">on {{ class_basename($log->subject_type) }} #{{ $log->subject_id }}</span>
                                    @endif
                                @endif
                            </td>
                            <td class="px-4 py-3 text-xs">
                                @if($log->properties && count($log->properties) > 0)
                                    <button @click="expanded = !expanded" class="flex items-center text-purple-600 dark:text-purple-400 hover:text-purple-800 dark:hover:text-purple-300 focus:outline-none">
                                        <span>View Changes</span>
                                        <svg class="w-4 h-4 ml-1 transition-transform duration-200" :class="{'rotate-180': expanded}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                        </svg>
                                    </button>
                                @else
                                    <span class="text-gray-400 italic">No details</span>
                                @endif
                            </td>
                        </tr>
                        @if($log->properties && count($log->properties) > 0)
                        <tr x-show="expanded" x-transition class="bg-gray-50 dark:bg-gray-900/50 border-b dark:border-gray-700" style="display: none;">
                            <td colspan="5" class="px-4 py-4">
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    @foreach($log->properties as $key => $value)
                                        @if($key === 'attributes')
                                            <div>
                                                <div class="font-semibold mb-2 text-green-600 dark:text-green-400 flex items-center">
                                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                                                    New Attributes
                                                </div>
                                                <pre class="bg-white dark:bg-gray-800 border dark:border-gray-700 p-3 rounded-lg text-xs overflow-x-auto whitespace-pre-wrap shadow-sm">{{ json_encode($value, JSON_PRETTY_PRINT) }}</pre>
                                            </div>
                                        @elseif($key === 'old')
                                            <div>
                                                <div class="font-semibold mb-2 text-red-600 dark:text-red-400 flex items-center">
                                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"></path></svg>
                                                    Old Attributes
                                                </div>
                                                <pre class="bg-white dark:bg-gray-800 border dark:border-gray-700 p-3 rounded-lg text-xs overflow-x-auto whitespace-pre-wrap shadow-sm">{{ json_encode($value, JSON_PRETTY_PRINT) }}</pre>
                                            </div>
                                        @else
                                            <div class="col-span-1 md:col-span-2">
                                                <div class="font-semibold mb-2 text-gray-700 dark:text-gray-300">{{ ucfirst($key) }}</div>
                                                <pre class="bg-white dark:bg-gray-800 border dark:border-gray-700 p-3 rounded-lg text-xs overflow-x-auto whitespace-pre-wrap shadow-sm">{{ json_encode($value, JSON_PRETTY_PRINT) }}</pre>
                                            </div>
                                        @endif
                                    @endforeach
                                </div>
                            </td>
                        </tr>
                        @endif
                    </tbody>
                @empty
                    <tbody>
                        <tr>
                            <td colspan="5" class="px-4 py-8 text-center text-gray-500 dark:text-gray-400">
                                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                                <p class="mt-2 text-sm font-semibold">{{ __('No activity logs found') }}</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($logs->hasPages())
            <div class="grid px-4 py-3 text-xs font-semibold tracking-wide text-gray-500 uppercase border-t dark:border-gray-700 bg-gray-50 sm:grid-cols-9 dark:text-gray-400 dark:bg-gray-800">
                <span class="flex items-center col-span-3">
                    Showing {{ $logs->firstItem() }}-{{ $logs->lastItem() }} of {{ $logs->total() }}
                </span>
                <span class="col-span-2"></span>
                <span class="flex col-span-4 mt-2 sm:mt-auto sm:justify-end">
                    {{ $logs->links() }}
                </span>
            </div>
        @endif
    </div>
</x-app-layout>
