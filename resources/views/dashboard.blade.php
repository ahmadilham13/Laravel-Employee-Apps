<x-app-layout>
    <!-- Page title -->
    <h2 class="my-6 text-2xl font-semibold text-gray-700 dark:text-gray-200">
      {{ __('Dashboard') }}
    </h2>

    <!-- Welcome card -->
    <div class="p-6 mb-8 bg-purple-600 rounded-lg shadow-md text-white">
      <h3 class="text-xl font-bold mb-2">Welcome back, {{ Auth::user()->name }}!</h3>
      <p class="text-sm opacity-90">
        This is your employee application portal. You are logged in as a member of: 
        <span class="font-semibold uppercase tracking-wider text-xs ml-1 px-2 py-0.5 rounded bg-purple-800">
          {{ implode(', ', Auth::user()->roles->pluck('name')->toArray()) ?: 'no roles assigned' }}
        </span>
      </p>
    </div>

    <!-- Cards Grid -->
    <div class="grid gap-6 mb-8 md:grid-cols-2 xl:grid-cols-4">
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

      <!-- Card 4 (Attendance Feature) -->
      <div class="flex items-center p-4 bg-white rounded-lg shadow-xs dark:bg-gray-800 border border-gray-150 dark:border-gray-700">
        <div class="p-3 mr-4 text-purple-500 bg-purple-100 rounded-full dark:text-purple-100 dark:bg-purple-500">
          <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"></path>
          </svg>
        </div>
        <div>
          <p class="mb-2 text-sm font-medium text-gray-600 dark:text-gray-400">
            {{ __('Attendance Feature') }}
          </p>
          <p class="text-xs font-semibold text-purple-600 dark:text-purple-400 uppercase tracking-wider">
            {{ __('Ready for build 🚀') }}
          </p>
        </div>
      </div>
    </div>
</x-app-layout>
