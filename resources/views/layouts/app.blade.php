<!DOCTYPE html>
<html :class="{ 'theme-dark': dark, 'dark': dark }" x-data="data()" lang="{{ str_replace('_', '-', app()->getLocale()) }}">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Laravel') }}</title>
    <link
      href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap"
      rel="stylesheet"
    />
    @vite(['resources/css/app.css'])
    <script src="{{ asset('assets/js/init-alpine.js') }}"></script>
    @livewireStyles
  </head>
  <body>
    <div
      class="flex h-screen bg-gray-50 dark:bg-gray-900"
      :class="{ 'overflow-hidden': isSideMenuOpen }"
    >
      <!-- Desktop sidebar -->
      <aside
        class="z-20 hidden w-64 overflow-y-auto bg-white dark:bg-gray-800 md:block flex-shrink-0"
      >
        <div class="py-4 text-gray-500 dark:text-gray-400">
          <a
            class="ml-6 text-lg font-bold text-gray-800 dark:text-gray-200"
            href="{{ route('dashboard') }}"
          >
            {{ config('app.name', 'Laravel') }}
          </a>
          
          <ul class="space-y-1 mt-6">
            <li class="relative px-6 py-3">
              @if(request()->routeIs('dashboard'))
                <span
                  class="absolute inset-y-0 left-0 w-1 bg-purple-600 rounded-tr-lg rounded-br-lg"
                  aria-hidden="true"
                ></span>
              @endif
              <a
                class="inline-flex items-center w-full text-sm font-semibold transition-colors duration-150 hover:text-gray-800 dark:hover:text-gray-200 {{ request()->routeIs('dashboard') ? 'text-gray-800 dark:text-gray-100' : '' }}"
                href="{{ route('dashboard') }}"
              >
                <svg
                  class="w-5 h-5"
                  aria-hidden="true"
                  fill="none"
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  viewBox="0 0 24 24"
                  stroke="currentColor"
                >
                  <path
                    d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"
                  ></path>
                </svg>
                <span class="ml-4">Dashboard</span>
              </a>
            </li>

            @can('view-attendance')
              <li class="relative px-6 py-3">
                @if(request()->routeIs('attendance.*'))
                  <span
                    class="absolute inset-y-0 left-0 w-1 bg-purple-600 rounded-tr-lg rounded-br-lg"
                    aria-hidden="true"
                  ></span>
                @endif
                <a
                  class="inline-flex items-center w-full text-sm font-semibold transition-colors duration-150 hover:text-gray-800 dark:hover:text-gray-200 {{ request()->routeIs('attendance.*') ? 'text-gray-800 dark:text-gray-100' : '' }}"
                  href="{{ route('attendance.index') }}"
                >
                  <svg
                    class="w-5 h-5"
                    aria-hidden="true"
                    fill="none"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    viewBox="0 0 24 24"
                    stroke="currentColor"
                  >
                    <path
                      d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"
                    ></path>
                  </svg>
                  <span class="ml-4">My Attendance</span>
                </a>
              </li>
            @endcan

            @can('request-leaves')
              <li class="relative px-6 py-3">
                @if(request()->routeIs('leave-requests.*'))
                  <span
                    class="absolute inset-y-0 left-0 w-1 bg-purple-600 rounded-tr-lg rounded-br-lg"
                    aria-hidden="true"
                  ></span>
                @endif
                <a
                  class="inline-flex items-center w-full text-sm font-semibold transition-colors duration-150 hover:text-gray-800 dark:hover:text-gray-200 {{ request()->routeIs('leave-requests.*') ? 'text-gray-800 dark:text-gray-100' : '' }}"
                  href="{{ route('leave-requests.index') }}"
                >
                  <svg
                    class="w-5 h-5"
                    aria-hidden="true"
                    fill="none"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    viewBox="0 0 24 24"
                    stroke="currentColor"
                  >
                    <path
                      d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"
                    ></path>
                  </svg>
                  <span class="ml-4">Pengajuan Cuti</span>
                </a>
              </li>
            @endcan

            @can('view-attendance')
              <li class="relative px-6 py-3">
                @if(request()->routeIs('employee.working-hours.*'))
                  <span
                    class="absolute inset-y-0 left-0 w-1 bg-purple-600 rounded-tr-lg rounded-br-lg"
                    aria-hidden="true"
                  ></span>
                @endif
                <a
                  class="inline-flex items-center w-full text-sm font-semibold transition-colors duration-150 hover:text-gray-800 dark:hover:text-gray-200 {{ request()->routeIs('employee.working-hours.*') ? 'text-gray-800 dark:text-gray-100' : '' }}"
                  href="{{ route('employee.working-hours.index') }}"
                >
                  <svg
                    class="w-5 h-5"
                    aria-hidden="true"
                    fill="none"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    viewBox="0 0 24 24"
                    stroke="currentColor"
                  >
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                  </svg>
                  <span class="ml-4">Total Jam Kerja</span>
                </a>
              </li>
            @endcan

            <!-- Staff Administration Dropdown -->
            @canany(['view-users', 'view-contracts', 'manage-attendance', 'approve-leaves'])
              <li class="relative px-6 py-3" x-data="{ isStaffOpen: {{ request()->routeIs('admin.users.*') || request()->routeIs('admin.contracts.*') || request()->routeIs('admin.attendance-logs.*') || request()->routeIs('admin.leave-requests.*') ? 'true' : 'false' }} }">
                <button
                  class="inline-flex items-center justify-between w-full text-sm font-semibold transition-colors duration-150 hover:text-gray-800 dark:hover:text-gray-200 {{ request()->routeIs('admin.users.*') || request()->routeIs('admin.contracts.*') || request()->routeIs('admin.attendance-logs.*') || request()->routeIs('admin.leave-requests.*') ? 'text-gray-800 dark:text-gray-100' : '' }}"
                  @click="isStaffOpen = !isStaffOpen"
                  aria-haspopup="true"
                >
                  <span class="inline-flex items-center">
                    <svg
                      class="w-5 h-5"
                      aria-hidden="true"
                      fill="none"
                      stroke-linecap="round"
                      stroke-linejoin="round"
                      stroke-width="2"
                      viewBox="0 0 24 24"
                      stroke="currentColor"
                    >
                      <path
                        d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"
                      ></path>
                    </svg>
                    <span class="ml-4">Staff Administration</span>
                  </span>
                  <svg
                    class="w-4 h-4 transition-transform duration-200"
                    :class="{ 'rotate-180': isStaffOpen }"
                    aria-hidden="true"
                    fill="currentColor"
                    viewBox="0 0 20 20"
                  >
                    <path
                      fill-rule="evenodd"
                      d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                      clip-rule="evenodd"
                    ></path>
                  </svg>
                </button>
                <ul
                  x-show="isStaffOpen"
                  x-transition:enter="transition-all ease-in-out duration-300"
                  x-transition:enter-start="opacity-0 max-h-0"
                  x-transition:enter-end="opacity-100 max-h-xl"
                  x-transition:leave="transition-all ease-in-out duration-300"
                  x-transition:leave-start="opacity-100 max-h-xl"
                  x-transition:leave-end="opacity-0 max-h-0"
                  class="p-2 mt-2 space-y-2 overflow-hidden text-sm font-medium text-gray-500 rounded-md shadow-inner bg-gray-50 dark:text-gray-400 dark:bg-gray-900/50"
                  aria-label="submenu"
                >
                  @can('view-users')
                    <li class="relative px-2 py-1">
                      @if(request()->routeIs('admin.users.*'))
                        <span
                          class="absolute inset-y-0 left-0 w-1 bg-purple-600 rounded-tr-lg rounded-br-lg"
                          aria-hidden="true"
                        ></span>
                      @endif
                      <a
                        class="inline-flex items-center w-full text-sm font-semibold transition-colors duration-150 hover:text-gray-800 dark:hover:text-gray-200 {{ request()->routeIs('admin.users.*') ? 'text-gray-800 dark:text-gray-100' : '' }}"
                        href="{{ route('admin.users.index') }}"
                      >
                        <span class="ml-4">Employees</span>
                      </a>
                    </li>
                  @endcan

                  @can('view-contracts')
                    <li class="relative px-2 py-1">
                      @if(request()->routeIs('admin.contracts.*'))
                        <span
                          class="absolute inset-y-0 left-0 w-1 bg-purple-600 rounded-tr-lg rounded-br-lg"
                          aria-hidden="true"
                        ></span>
                      @endif
                      <a
                        class="inline-flex items-center w-full text-sm font-semibold transition-colors duration-150 hover:text-gray-800 dark:hover:text-gray-200 {{ request()->routeIs('admin.contracts.*') ? 'text-gray-800 dark:text-gray-100' : '' }}"
                        href="{{ route('admin.contracts.index') }}"
                      >
                        <span class="ml-4">Contracts</span>
                      </a>
                    </li>
                  @endcan

                  @can('manage-attendance')
                    <li class="relative px-2 py-1">
                      @if(request()->routeIs('admin.attendance-logs.*'))
                        <span
                          class="absolute inset-y-0 left-0 w-1 bg-purple-600 rounded-tr-lg rounded-br-lg"
                          aria-hidden="true"
                        ></span>
                      @endif
                      <a
                        class="inline-flex items-center w-full text-sm font-semibold transition-colors duration-150 hover:text-gray-800 dark:hover:text-gray-200 {{ request()->routeIs('admin.attendance-logs.*') ? 'text-gray-800 dark:text-gray-100' : '' }}"
                        href="{{ route('admin.attendance-logs.index') }}"
                      >
                        <span class="ml-4">Attendance Logs</span>
                      </a>
                    </li>
                    <li class="relative px-2 py-1">
                      @if(request()->routeIs('admin.working-hours.*'))
                        <span
                          class="absolute inset-y-0 left-0 w-1 bg-purple-600 rounded-tr-lg rounded-br-lg"
                          aria-hidden="true"
                        ></span>
                      @endif
                      <a
                        class="inline-flex items-center w-full text-sm font-semibold transition-colors duration-150 hover:text-gray-800 dark:hover:text-gray-200 {{ request()->routeIs('admin.working-hours.*') ? 'text-gray-800 dark:text-gray-100' : '' }}"
                        href="{{ route('admin.working-hours.index') }}"
                      >
                        <span class="ml-4">Total Jam Kerja Karyawan</span>
                      </a>
                    </li>
                  @endcan
                  @can('approve-leaves')
                    <li class="relative px-2 py-1">
                      @if(request()->routeIs('admin.leave-requests.*'))
                        <span
                          class="absolute inset-y-0 left-0 w-1 bg-purple-600 rounded-tr-lg rounded-br-lg"
                          aria-hidden="true"
                        ></span>
                      @endif
                      <a
                        class="inline-flex items-center w-full text-sm font-semibold transition-colors duration-150 hover:text-gray-800 dark:hover:text-gray-200 {{ request()->routeIs('admin.leave-requests.*') ? 'text-gray-800 dark:text-gray-100' : '' }}"
                        href="{{ route('admin.leave-requests.index') }}"
                      >
                        <span class="ml-4">Leave Requests</span>
                      </a>
                    </li>
                  @endcan
                </ul>
              </li>
            @endcanany

            <!-- System & Security Dropdown -->
            @canany(['view-roles', 'view-permissions', 'manage-settings'])
              <li class="relative px-6 py-3" x-data="{ isSecurityOpen: {{ request()->routeIs('admin.roles.*') || request()->routeIs('admin.permissions.*') || request()->routeIs('admin.settings.*') ? 'true' : 'false' }} }">
                <button
                  class="inline-flex items-center justify-between w-full text-sm font-semibold transition-colors duration-150 hover:text-gray-800 dark:hover:text-gray-200 {{ request()->routeIs('admin.roles.*') || request()->routeIs('admin.permissions.*') || request()->routeIs('admin.settings.*') ? 'text-gray-800 dark:text-gray-100' : '' }}"
                  @click="isSecurityOpen = !isSecurityOpen"
                  aria-haspopup="true"
                >
                  <span class="inline-flex items-center">
                    <svg
                      class="w-5 h-5"
                      aria-hidden="true"
                      fill="none"
                      stroke-linecap="round"
                      stroke-linejoin="round"
                      stroke-width="2"
                      viewBox="0 0 24 24"
                      stroke="currentColor"
                    >
                      <path
                        d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"
                      ></path>
                    </svg>
                    <span class="ml-4">System & Security</span>
                  </span>
                  <svg
                    class="w-4 h-4 transition-transform duration-200"
                    :class="{ 'rotate-180': isSecurityOpen }"
                    aria-hidden="true"
                    fill="currentColor"
                    viewBox="0 0 20 20"
                  >
                    <path
                      fill-rule="evenodd"
                      d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                      clip-rule="evenodd"
                    ></path>
                  </svg>
                </button>
                <ul
                  x-show="isSecurityOpen"
                  x-transition:enter="transition-all ease-in-out duration-300"
                  x-transition:enter-start="opacity-0 max-h-0"
                  x-transition:enter-end="opacity-100 max-h-xl"
                  x-transition:leave="transition-all ease-in-out duration-300"
                  x-transition:leave-start="opacity-100 max-h-xl"
                  x-transition:leave-end="opacity-0 max-h-0"
                  class="p-2 mt-2 space-y-2 overflow-hidden text-sm font-medium text-gray-500 rounded-md shadow-inner bg-gray-50 dark:text-gray-400 dark:bg-gray-900/50"
                  aria-label="submenu"
                >
                  @can('view-roles')
                    <li class="relative px-2 py-1">
                      @if(request()->routeIs('admin.roles.*'))
                        <span
                          class="absolute inset-y-0 left-0 w-1 bg-purple-600 rounded-tr-lg rounded-br-lg"
                          aria-hidden="true"
                        ></span>
                      @endif
                      <a
                        class="inline-flex items-center w-full text-sm font-semibold transition-colors duration-150 hover:text-gray-800 dark:hover:text-gray-200 {{ request()->routeIs('admin.roles.*') ? 'text-gray-800 dark:text-gray-100' : '' }}"
                        href="{{ route('admin.roles.index') }}"
                      >
                        <span class="ml-4">Roles</span>
                      </a>
                    </li>
                  @endcan

                  @can('view-permissions')
                    <li class="relative px-2 py-1">
                      @if(request()->routeIs('admin.permissions.*'))
                        <span
                          class="absolute inset-y-0 left-0 w-1 bg-purple-600 rounded-tr-lg rounded-br-lg"
                          aria-hidden="true"
                        ></span>
                      @endif
                      <a
                        class="inline-flex items-center w-full text-sm font-semibold transition-colors duration-150 hover:text-gray-800 dark:hover:text-gray-200 {{ request()->routeIs('admin.permissions.*') ? 'text-gray-800 dark:text-gray-100' : '' }}"
                        href="{{ route('admin.permissions.index') }}"
                      >
                        <span class="ml-4">Permissions</span>
                      </a>
                    </li>
                  @endcan

                  @can('manage-settings')
                    <li class="relative px-2 py-1">
                      @if(request()->routeIs('admin.settings.*'))
                        <span
                          class="absolute inset-y-0 left-0 w-1 bg-purple-600 rounded-tr-lg rounded-br-lg"
                          aria-hidden="true"
                        ></span>
                      @endif
                      <a
                        class="inline-flex items-center w-full text-sm font-semibold transition-colors duration-150 hover:text-gray-800 dark:hover:text-gray-200 {{ request()->routeIs('admin.settings.*') ? 'text-gray-800 dark:text-gray-100' : '' }}"
                        href="{{ route('admin.settings.edit') }}"
                      >
                        <span class="ml-4">Office Settings</span>
                      </a>
                    </li>
                  @endcan
                </ul>
              </li>
            @endcanany
          </ul>
        </div>
      </aside>

      <!-- Mobile sidebar -->
      <!-- Backdrop -->
      <div
        x-show="isSideMenuOpen"
        x-transition:enter="transition ease-in-out duration-150"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in-out duration-150"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="fixed inset-0 z-10 flex items-end bg-black bg-opacity-50 sm:items-center sm:justify-center"
      ></div>
      <aside
        class="fixed inset-y-0 z-20 flex-shrink-0 w-64 mt-16 overflow-y-auto bg-white dark:bg-gray-800 md:hidden"
        x-show="isSideMenuOpen"
        x-transition:enter="transition ease-in-out duration-150"
        x-transition:enter-start="opacity-0 transform -translate-x-20"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in-out duration-150"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0 transform -translate-x-20"
        @click.away="closeSideMenu"
        @keydown.escape="closeSideMenu"
      >
        <div class="py-4 text-gray-500 dark:text-gray-400">
          <a
            class="ml-6 text-lg font-bold text-gray-800 dark:text-gray-200"
            href="{{ route('dashboard') }}"
          >
            {{ config('app.name', 'Laravel') }}
          </a>
          <ul class="space-y-1 mt-6">
            <li class="relative px-6 py-3">
              @if(request()->routeIs('dashboard'))
                <span
                  class="absolute inset-y-0 left-0 w-1 bg-purple-600 rounded-tr-lg rounded-br-lg"
                  aria-hidden="true"
                ></span>
              @endif
              <a
                class="inline-flex items-center w-full text-sm font-semibold transition-colors duration-150 hover:text-gray-800 dark:hover:text-gray-200 {{ request()->routeIs('dashboard') ? 'text-gray-800 dark:text-gray-100' : '' }}"
                href="{{ route('dashboard') }}"
              >
                <svg
                  class="w-5 h-5"
                  aria-hidden="true"
                  fill="none"
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  viewBox="0 0 24 24"
                  stroke="currentColor"
                >
                  <path
                    d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"
                  ></path>
                </svg>
                <span class="ml-4">Dashboard</span>
              </a>
            </li>

            <!-- Employee My Attendance Menu -->
            @can('view-attendance')
              <li class="relative px-6 py-3">
                @if(request()->routeIs('attendance.*'))
                  <span
                    class="absolute inset-y-0 left-0 w-1 bg-purple-600 rounded-tr-lg rounded-br-lg"
                    aria-hidden="true"
                  ></span>
                @endif
                <a
                  class="inline-flex items-center w-full text-sm font-semibold transition-colors duration-150 hover:text-gray-800 dark:hover:text-gray-200 {{ request()->routeIs('attendance.*') ? 'text-gray-800 dark:text-gray-100' : '' }}"
                  href="{{ route('attendance.index') }}"
                >
                  <svg
                    class="w-5 h-5"
                    aria-hidden="true"
                    fill="none"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    viewBox="0 0 24 24"
                    stroke="currentColor"
                  >
                    <path
                      d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"
                    ></path>
                  </svg>
                  <span class="ml-4">My Attendance</span>
                </a>
              </li>
            @endcan

            @can('request-leaves')
              <li class="relative px-6 py-3">
                @if(request()->routeIs('leave-requests.*'))
                  <span
                    class="absolute inset-y-0 left-0 w-1 bg-purple-600 rounded-tr-lg rounded-br-lg"
                    aria-hidden="true"
                  ></span>
                @endif
                <a
                  class="inline-flex items-center w-full text-sm font-semibold transition-colors duration-150 hover:text-gray-800 dark:hover:text-gray-200 {{ request()->routeIs('leave-requests.*') ? 'text-gray-800 dark:text-gray-100' : '' }}"
                  href="{{ route('leave-requests.index') }}"
                >
                  <svg
                    class="w-5 h-5"
                    aria-hidden="true"
                    fill="none"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    viewBox="0 0 24 24"
                    stroke="currentColor"
                  >
                    <path
                      d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"
                    ></path>
                  </svg>
                  <span class="ml-4">Pengajuan Cuti</span>
                </a>
              </li>
            @endcan

            @can('view-attendance')
              <li class="relative px-6 py-3">
                @if(request()->routeIs('employee.working-hours.*'))
                  <span
                    class="absolute inset-y-0 left-0 w-1 bg-purple-600 rounded-tr-lg rounded-br-lg"
                    aria-hidden="true"
                  ></span>
                @endif
                <a
                  class="inline-flex items-center w-full text-sm font-semibold transition-colors duration-150 hover:text-gray-800 dark:hover:text-gray-200 {{ request()->routeIs('employee.working-hours.*') ? 'text-gray-800 dark:text-gray-100' : '' }}"
                  href="{{ route('employee.working-hours.index') }}"
                >
                  <svg
                    class="w-5 h-5"
                    aria-hidden="true"
                    fill="none"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    viewBox="0 0 24 24"
                    stroke="currentColor"
                  >
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                  </svg>
                  <span class="ml-4">Total Jam Kerja</span>
                </a>
              </li>
            @endcan

            <!-- Staff Administration Dropdown -->
            @canany(['view-users', 'view-contracts', 'manage-attendance', 'approve-leaves'])
              <li class="relative px-6 py-3" x-data="{ isStaffOpen: {{ request()->routeIs('admin.users.*') || request()->routeIs('admin.contracts.*') || request()->routeIs('admin.attendance-logs.*') || request()->routeIs('admin.leave-requests.*') ? 'true' : 'false' }} }">
                <button
                  class="inline-flex items-center justify-between w-full text-sm font-semibold transition-colors duration-150 hover:text-gray-800 dark:hover:text-gray-200 {{ request()->routeIs('admin.users.*') || request()->routeIs('admin.contracts.*') || request()->routeIs('admin.attendance-logs.*') || request()->routeIs('admin.leave-requests.*') ? 'text-gray-800 dark:text-gray-100' : '' }}"
                  @click="isStaffOpen = !isStaffOpen"
                  aria-haspopup="true"
                >
                  <span class="inline-flex items-center">
                    <svg
                      class="w-5 h-5"
                      aria-hidden="true"
                      fill="none"
                      stroke-linecap="round"
                      stroke-linejoin="round"
                      stroke-width="2"
                      viewBox="0 0 24 24"
                      stroke="currentColor"
                    >
                      <path
                        d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"
                      ></path>
                    </svg>
                    <span class="ml-4">Staff Administration</span>
                  </span>
                  <svg
                    class="w-4 h-4 transition-transform duration-200"
                    :class="{ 'rotate-180': isStaffOpen }"
                    aria-hidden="true"
                    fill="currentColor"
                    viewBox="0 0 20 20"
                  >
                    <path
                      fill-rule="evenodd"
                      d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                      clip-rule="evenodd"
                    ></path>
                  </svg>
                </button>
                <ul
                  x-show="isStaffOpen"
                  x-transition:enter="transition-all ease-in-out duration-300"
                  x-transition:enter-start="opacity-0 max-h-0"
                  x-transition:enter-end="opacity-100 max-h-xl"
                  x-transition:leave="transition-all ease-in-out duration-300"
                  x-transition:leave-start="opacity-100 max-h-xl"
                  x-transition:leave-end="opacity-0 max-h-0"
                  class="p-2 mt-2 space-y-2 overflow-hidden text-sm font-medium text-gray-500 rounded-md shadow-inner bg-gray-50 dark:text-gray-400 dark:bg-gray-900/50"
                  aria-label="submenu"
                >
                  @can('view-users')
                    <li class="relative px-2 py-1">
                      @if(request()->routeIs('admin.users.*'))
                        <span
                          class="absolute inset-y-0 left-0 w-1 bg-purple-600 rounded-tr-lg rounded-br-lg"
                          aria-hidden="true"
                        ></span>
                      @endif
                      <a
                        class="inline-flex items-center w-full text-sm font-semibold transition-colors duration-150 hover:text-gray-800 dark:hover:text-gray-200 {{ request()->routeIs('admin.users.*') ? 'text-gray-800 dark:text-gray-100' : '' }}"
                        href="{{ route('admin.users.index') }}"
                      >
                        <span class="ml-4">Employees</span>
                      </a>
                    </li>
                  @endcan

                  @can('view-contracts')
                    <li class="relative px-2 py-1">
                      @if(request()->routeIs('admin.contracts.*'))
                        <span
                          class="absolute inset-y-0 left-0 w-1 bg-purple-600 rounded-tr-lg rounded-br-lg"
                          aria-hidden="true"
                        ></span>
                      @endif
                      <a
                        class="inline-flex items-center w-full text-sm font-semibold transition-colors duration-150 hover:text-gray-800 dark:hover:text-gray-200 {{ request()->routeIs('admin.contracts.*') ? 'text-gray-800 dark:text-gray-100' : '' }}"
                        href="{{ route('admin.contracts.index') }}"
                      >
                        <span class="ml-4">Contracts</span>
                      </a>
                    </li>
                  @endcan

                  @can('manage-attendance')
                    <li class="relative px-2 py-1">
                      @if(request()->routeIs('admin.attendance-logs.*'))
                        <span
                          class="absolute inset-y-0 left-0 w-1 bg-purple-600 rounded-tr-lg rounded-br-lg"
                          aria-hidden="true"
                        ></span>
                      @endif
                      <a
                        class="inline-flex items-center w-full text-sm font-semibold transition-colors duration-150 hover:text-gray-800 dark:hover:text-gray-200 {{ request()->routeIs('admin.attendance-logs.*') ? 'text-gray-800 dark:text-gray-100' : '' }}"
                        href="{{ route('admin.attendance-logs.index') }}"
                      >
                        <span class="ml-4">Attendance Logs</span>
                      </a>
                    </li>
                    <li class="relative px-2 py-1">
                      @if(request()->routeIs('admin.working-hours.*'))
                        <span
                          class="absolute inset-y-0 left-0 w-1 bg-purple-600 rounded-tr-lg rounded-br-lg"
                          aria-hidden="true"
                        ></span>
                      @endif
                      <a
                        class="inline-flex items-center w-full text-sm font-semibold transition-colors duration-150 hover:text-gray-800 dark:hover:text-gray-200 {{ request()->routeIs('admin.working-hours.*') ? 'text-gray-800 dark:text-gray-100' : '' }}"
                        href="{{ route('admin.working-hours.index') }}"
                      >
                        <span class="ml-4">Total Jam Kerja Karyawan</span>
                      </a>
                    </li>
                  @endcan
                  @can('approve-leaves')
                    <li class="relative px-2 py-1">
                      @if(request()->routeIs('admin.leave-requests.*'))
                        <span
                          class="absolute inset-y-0 left-0 w-1 bg-purple-600 rounded-tr-lg rounded-br-lg"
                          aria-hidden="true"
                        ></span>
                      @endif
                      <a
                        class="inline-flex items-center w-full text-sm font-semibold transition-colors duration-150 hover:text-gray-800 dark:hover:text-gray-200 {{ request()->routeIs('admin.leave-requests.*') ? 'text-gray-800 dark:text-gray-100' : '' }}"
                        href="{{ route('admin.leave-requests.index') }}"
                      >
                        <span class="ml-4">Leave Requests</span>
                      </a>
                    </li>
                  @endcan
                </ul>
              </li>
            @endcanany

            <!-- System & Security Dropdown -->
            @canany(['view-roles', 'view-permissions', 'manage-settings'])
              <li class="relative px-6 py-3" x-data="{ isSecurityOpen: {{ request()->routeIs('admin.roles.*') || request()->routeIs('admin.permissions.*') || request()->routeIs('admin.settings.*') ? 'true' : 'false' }} }">
                <button
                  class="inline-flex items-center justify-between w-full text-sm font-semibold transition-colors duration-150 hover:text-gray-800 dark:hover:text-gray-200 {{ request()->routeIs('admin.roles.*') || request()->routeIs('admin.permissions.*') || request()->routeIs('admin.settings.*') ? 'text-gray-800 dark:text-gray-100' : '' }}"
                  @click="isSecurityOpen = !isSecurityOpen"
                  aria-haspopup="true"
                >
                  <span class="inline-flex items-center">
                    <svg
                      class="w-5 h-5"
                      aria-hidden="true"
                      fill="none"
                      stroke-linecap="round"
                      stroke-linejoin="round"
                      stroke-width="2"
                      viewBox="0 0 24 24"
                      stroke="currentColor"
                    >
                      <path
                        d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"
                      ></path>
                    </svg>
                    <span class="ml-4">System & Security</span>
                  </span>
                  <svg
                    class="w-4 h-4 transition-transform duration-200"
                    :class="{ 'rotate-180': isSecurityOpen }"
                    aria-hidden="true"
                    fill="currentColor"
                    viewBox="0 0 20 20"
                  >
                    <path
                      fill-rule="evenodd"
                      d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                      clip-rule="evenodd"
                    ></path>
                  </svg>
                </button>
                <ul
                  x-show="isSecurityOpen"
                  x-transition:enter="transition-all ease-in-out duration-300"
                  x-transition:enter-start="opacity-0 max-h-0"
                  x-transition:enter-end="opacity-100 max-h-xl"
                  x-transition:leave="transition-all ease-in-out duration-300"
                  x-transition:leave-start="opacity-100 max-h-xl"
                  x-transition:leave-end="opacity-0 max-h-0"
                  class="p-2 mt-2 space-y-2 overflow-hidden text-sm font-medium text-gray-500 rounded-md shadow-inner bg-gray-50 dark:text-gray-400 dark:bg-gray-900/50"
                  aria-label="submenu"
                >
                  @can('view-roles')
                    <li class="relative px-2 py-1">
                      @if(request()->routeIs('admin.roles.*'))
                        <span
                          class="absolute inset-y-0 left-0 w-1 bg-purple-600 rounded-tr-lg rounded-br-lg"
                          aria-hidden="true"
                        ></span>
                      @endif
                      <a
                        class="inline-flex items-center w-full text-sm font-semibold transition-colors duration-150 hover:text-gray-800 dark:hover:text-gray-200 {{ request()->routeIs('admin.roles.*') ? 'text-gray-800 dark:text-gray-100' : '' }}"
                        href="{{ route('admin.roles.index') }}"
                      >
                        <span class="ml-4">Roles</span>
                      </a>
                    </li>
                  @endcan

                  @can('view-permissions')
                    <li class="relative px-2 py-1">
                      @if(request()->routeIs('admin.permissions.*'))
                        <span
                          class="absolute inset-y-0 left-0 w-1 bg-purple-600 rounded-tr-lg rounded-br-lg"
                          aria-hidden="true"
                        ></span>
                      @endif
                      <a
                        class="inline-flex items-center w-full text-sm font-semibold transition-colors duration-150 hover:text-gray-800 dark:hover:text-gray-200 {{ request()->routeIs('admin.permissions.*') ? 'text-gray-800 dark:text-gray-100' : '' }}"
                        href="{{ route('admin.permissions.index') }}"
                      >
                        <span class="ml-4">Permissions</span>
                      </a>
                    </li>
                  @endcan

                  @can('manage-settings')
                    <li class="relative px-2 py-1">
                      @if(request()->routeIs('admin.settings.*'))
                        <span
                          class="absolute inset-y-0 left-0 w-1 bg-purple-600 rounded-tr-lg rounded-br-lg"
                          aria-hidden="true"
                        ></span>
                      @endif
                      <a
                        class="inline-flex items-center w-full text-sm font-semibold transition-colors duration-150 hover:text-gray-800 dark:hover:text-gray-200 {{ request()->routeIs('admin.settings.*') ? 'text-gray-800 dark:text-gray-100' : '' }}"
                        href="{{ route('admin.settings.edit') }}"
                      >
                        <span class="ml-4">Office Settings</span>
                      </a>
                    </li>
                  @endcan
                </ul>
              </li>
            @endcanany
          </ul>
        </div>
      </aside>

      <div class="flex flex-col flex-1 w-full">
        <header class="z-10 py-4 bg-white shadow-md dark:bg-gray-800">
          <div
            class="container flex items-center justify-between h-full px-6 mx-auto text-purple-600 dark:text-purple-300"
          >
            <!-- Mobile hamburger -->
            <button
              class="p-1 mr-5 -ml-1 rounded-md md:hidden focus:outline-none focus:shadow-outline-purple"
              @click="toggleSideMenu"
              aria-label="Menu"
            >
              <svg
                class="w-6 h-6"
                aria-hidden="true"
                fill="currentColor"
                viewBox="0 0 20 20"
              >
                <path
                  fill-rule="evenodd"
                  d="M3 5a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zM3 10a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zM3 15a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1z"
                  clip-rule="evenodd"
                ></path>
              </svg>
            </button>
            
            <!-- Spacer to push profile content right -->
            <div class="flex-1"></div>

            <ul class="flex items-center flex-shrink-0 space-x-6">
              <!-- Theme toggler -->
              <li class="flex">
                <button
                  class="rounded-md focus:outline-none focus:shadow-outline-purple"
                  @click="toggleTheme"
                  aria-label="Toggle color mode"
                >
                  <template x-if="!dark">
                    <svg
                      class="w-5 h-5"
                      aria-hidden="true"
                      fill="currentColor"
                      viewBox="0 0 20 20"
                    >
                      <path
                        d="M17.293 13.293A8 8 0 016.707 2.707a8.001 8.001 0 1010.586 10.586z"
                      ></path>
                    </svg>
                  </template>
                  <template x-if="dark">
                    <svg
                      class="w-5 h-5"
                      aria-hidden="true"
                      fill="currentColor"
                      viewBox="0 0 20 20"
                    >
                      <path
                        fill-rule="evenodd"
                        d="M10 2a1 1 0 011 1v1a1 1 0 11-2 0V3a1 1 0 011-1zm4 8a4 4 0 11-8 0 4 4 0 018 0zm-.464 4.95l.707.707a1 1 0 001.414-1.414l-.707-.707a1 1 0 00-1.414 1.414zm2.12-10.607a1 1 0 010 1.414l-.706.707a1 1 0 11-1.414-1.414l.707-.707a1 1 0 011.414 0zM17 11a1 1 0 100-2h-1a1 1 0 100 2h1zm-7 4a1 1 0 011 1v1a1 1 0 11-2 0v-1a1 1 0 011-1zM5.05 6.464A1 1 0 106.465 5.05l-.708-.707a1 1 0 00-1.414 1.414l.707.707zm1.414 8.486l-.707.707a1 1 0 01-1.414-1.414l.707-.707a1 1 0 011.414 1.414zM4 11a1 1 0 100-2H3a1 1 0 000 2h1z"
                        clip-rule="evenodd"
                      ></path>
                    </svg>
                  </template>
                </button>
              </li>

              <!-- Profile menu -->
              <li class="relative">
                <button
                  class="align-middle rounded-full focus:shadow-outline-purple focus:outline-none flex items-center gap-2"
                  @click.stop="toggleProfileMenu"
                  @keydown.escape="closeProfileMenu"
                  aria-label="Account"
                  aria-haspopup="true"
                >
                  <div class="w-8 h-8 rounded-full bg-purple-600 text-white flex items-center justify-center font-bold text-xs uppercase shadow-inner">
                    {{ substr(Auth::user()->name, 0, 2) }}
                  </div>
                  <span class="text-sm font-medium text-gray-700 dark:text-gray-300 hidden sm:inline">{{ Auth::user()->name }}</span>
                </button>
                <template x-if="isProfileMenuOpen">
                  <ul
                    x-transition:leave="transition ease-in duration-150"
                    x-transition:leave-start="opacity-100"
                    x-transition:leave-end="opacity-0"
                    @click.away="closeProfileMenu"
                    @keydown.escape="closeProfileMenu"
                    class="absolute right-0 w-56 p-2 mt-2 space-y-2 text-gray-600 bg-white border border-gray-100 rounded-md shadow-md dark:border-gray-700 dark:text-gray-300 dark:bg-gray-700"
                    aria-label="submenu"
                  >
                    <li class="flex">
                      <a
                        class="inline-flex items-center w-full px-2 py-1 text-sm font-semibold transition-colors duration-150 rounded-md hover:bg-gray-100 hover:text-gray-800 dark:hover:bg-gray-800 dark:hover:text-gray-200"
                        href="{{ route('profile.edit') }}"
                      >
                        <svg
                          class="w-4 h-4 mr-3"
                          aria-hidden="true"
                          fill="none"
                          stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="2"
                          viewBox="0 0 24 24"
                          stroke="currentColor"
                        >
                          <path
                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"
                          ></path>
                        </svg>
                        <span>Profile</span>
                      </a>
                    </li>
                    
                    <li class="flex border-t border-gray-100 dark:border-gray-600 pt-2">
                      <!-- Authentication -->
                      <form method="POST" action="{{ route('logout') }}" class="w-full">
                        @csrf
                        <a
                          class="inline-flex items-center w-full px-2 py-1 text-sm font-semibold text-rose-600 dark:text-rose-400 transition-colors duration-150 rounded-md hover:bg-rose-50 dark:hover:bg-rose-950/20"
                          href="{{ route('logout') }}"
                          onclick="event.preventDefault(); this.closest('form').submit();"
                        >
                          <svg
                            class="w-4 h-4 mr-3"
                            aria-hidden="true"
                            fill="none"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            viewBox="0 0 24 24"
                            stroke="currentColor"
                          >
                            <path
                              d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"
                            ></path>
                          </svg>
                          <span>Log Out</span>
                        </a>
                      </form>
                    </li>
                  </ul>
                </template>
              </li>
            </ul>
          </div>
        </header>

        <!-- Main Content Slot -->
        <main class="h-full overflow-y-auto">
          <div class="container px-6 mx-auto grid py-8">
            {{ $slot }}
          </div>
        </main>
      </div>
    </div>
    @livewireScripts
  </body>
</html>
