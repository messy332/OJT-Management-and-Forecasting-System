<nav x-data="{ open: false }" class="bg-gray-900 border-b border-gray-800">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}">
                        <x-application-logo class="block h-9 w-auto" />
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                        {{ __('Dashboard') }}
                    </x-nav-link>
                    
                    @if(Auth::user()->isSuperAdmin())
                        <x-nav-link :href="route('admin.users')" :active="request()->routeIs('admin.users')">
                            {{ __('Manage Users') }}
                        </x-nav-link>
                    @endif
                </div>
            </div>

            <!-- Settings Dropdown -->
            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-3 py-2 border border-gray-700 text-sm leading-4 font-medium rounded-md text-gray-300 bg-gray-900 hover:text-white focus:outline-none transition ease-in-out duration-150">
                            <div class="truncate max-w-[12rem]">{{ Auth::user()->name }}</div>

                            <div class="ms-1">
                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                            {{ __('Profile') }}
                        </x-dropdown-link>

                        <!-- Role-based Navigation -->
                        @if(Auth::user()->isSuperAdmin())
                            <!-- Super Admin Navigation - Has access to EVERYTHING -->
                            <div class="border-t border-gray-100 my-1"></div>
                            <div class="px-4 py-2 text-xs text-gray-500 uppercase">{{ __('Super Admin') }}</div>
                            <x-dropdown-link :href="route('admin.dashboard')">
                                🏠 {{ __('Admin Dashboard') }}
                            </x-dropdown-link>
                            
                            <!-- Core Admin Features -->
                            <x-dropdown-link :href="route('admin.users')">
                                👥 {{ __('Manage Users') }}
                            </x-dropdown-link>
                            <!-- Student Management Section -->
                            <div class="px-4 py-2 text-xs text-gray-500 uppercase border-t border-gray-100 mt-2">{{ __('Student Management') }}</div>
                            <x-dropdown-link :href="route('students.personal.index')">
                                👤 {{ __('Student Information') }}
                            </x-dropdown-link>
                            <x-dropdown-link :href="route('students.school.index')">
                                🎓 {{ __('School Information') }}
                            </x-dropdown-link>
                            <x-dropdown-link :href="route('students.ojt.index')">
                                💼 {{ __('OJT Information') }}
                            </x-dropdown-link>

                            <x-dropdown-link :href="route('admin.offices')">
                                🏢 {{ __('Manage Offices') }}
                            </x-dropdown-link>
                            <x-dropdown-link :href="route('admin.settings')">
                                ⚙️ {{ __('System Settings') }}
                            </x-dropdown-link>
                            
                            <!-- Supervisor Features (Admin can access all) -->
                            <div class="border-t border-gray-100 my-1"></div>
                            <div class="px-4 py-2 text-xs text-gray-500 uppercase">{{ __('Supervisor Functions') }}</div>
                            <x-dropdown-link :href="route('supervisor.dashboard')">
                                🏠 {{ __('Supervisor Dashboard') }}
                            </x-dropdown-link>
                            <x-dropdown-link :href="route('supervisor.attendance')">
                                📅 {{ __('Attendance Monitoring') }}
                            </x-dropdown-link>
                            <x-dropdown-link :href="route('supervisor.tasks')">
                                📝 {{ __('Task & Evaluation') }}
                            </x-dropdown-link>
                            <x-dropdown-link :href="route('supervisor.reports')">
                                📊 {{ __('Progress Reports') }}
                            </x-dropdown-link>
                            <x-dropdown-link :href="route('supervisor.students')">
                                👨‍🎓 {{ __('My Students') }}
                            </x-dropdown-link>
                            
                            <!-- Coordinator Features (Admin can access all) -->
                            <div class="border-t border-gray-100 my-1"></div>
                            <div class="px-4 py-2 text-xs text-gray-500 uppercase">{{ __('Coordinator Functions') }}</div>
                            <x-dropdown-link :href="route('coordinator.dashboard')">
                                🏠 {{ __('Coordinator Dashboard') }}
                            </x-dropdown-link>
                            <x-dropdown-link :href="route('coordinator.assignments')">
                                👥 {{ __('Manage Assignments') }}
                            </x-dropdown-link>
                            <x-dropdown-link :href="route('coordinator.attendance')">
                                📅 {{ __('Attendance Records') }}
                            </x-dropdown-link>
                            <x-dropdown-link :href="route('coordinator.companies')">
                                🏢 {{ __('Company Management') }}
                            </x-dropdown-link>
                            <x-dropdown-link :href="route('coordinator.reports')">
                                📊 {{ __('Coordinator Reports') }}
                            </x-dropdown-link>
                            <x-dropdown-link :href="route('coordinator.announcements')">
                                📢 {{ __('Coordinator Announcements') }}
                            </x-dropdown-link>
                            
                            <!-- Reports & Analytics -->
                            <div class="border-t border-gray-100 my-1"></div>
                            <div class="px-4 py-2 text-xs text-gray-500 uppercase">{{ __('Reports & Analytics') }}</div>
                            <x-dropdown-link :href="route('admin.attendance')">
                                🧾 {{ __('All Attendance Records') }}
                            </x-dropdown-link>
                            <x-dropdown-link :href="route('admin.evaluations')">
                                📊 {{ __('All Evaluations & Reports') }}
                            </x-dropdown-link>
                            <x-dropdown-link :href="route('admin.announcements')">
                                📣 {{ __('System Announcements') }}
                            </x-dropdown-link>

                            
                            <div class="border-t border-gray-100 my-1"></div>
                            <x-dropdown-link :href="route('help')">
                                🆘 {{ __('Help & Support') }}
                            </x-dropdown-link>

                        @elseif(Auth::user()->isSupervisor())
                            <!-- Supervisor Navigation -->
                            <div class="border-t border-gray-100 my-1"></div>
                            <div class="px-4 py-2 text-xs text-gray-500 uppercase">{{ __('Supervisor') }}</div>
                            <x-dropdown-link :href="route('supervisor.dashboard')">
                                🏠 {{ __('Dashboard') }}
                            </x-dropdown-link>
                            <x-dropdown-link :href="route('supervisor.attendance')">
                                📅 {{ __('Attendance Monitoring') }}
                            </x-dropdown-link>
                            <x-dropdown-link :href="route('supervisor.tasks')">
                                � {{{ __('Task & Evaluation') }}
                            </x-dropdown-link>
                            <x-dropdown-link :href="route('supervisor.reports')">
                                � {{ __('TProgress Reports') }}
                            </x-dropdown-link>
                            <x-dropdown-link :href="route('supervisor.students')">
                                👨‍🎓 {{ __('My Students') }}
                            </x-dropdown-link>
                            
                            <!-- Student Management Section -->
                            <div class="px-4 py-2 text-xs text-gray-500 uppercase border-t border-gray-100 mt-2">{{ __('Student Management') }}</div>
                            <x-dropdown-link :href="route('students.personal.index')">
                                👤 {{ __('Student Information') }}
                            </x-dropdown-link>
                            <x-dropdown-link :href="route('students.school.index')">
                                🎓 {{ __('School Information') }}
                            </x-dropdown-link>
                            <x-dropdown-link :href="route('students.ojt.index')">
                                💼 {{ __('OJT Information') }}
                            </x-dropdown-link>
                            <x-dropdown-link :href="route('students.personal.create')">
                                ➕ {{ __('Add New Student') }}
                            </x-dropdown-link>
                            <x-dropdown-link :href="route('help')">
                                ❓ {{ __('Help & Support') }}
                            </x-dropdown-link>

                        @elseif(Auth::user()->isCoordinator())
                            <!-- Coordinator Navigation -->
                            <div class="border-t border-gray-100 my-1"></div>
                            <div class="px-4 py-2 text-xs text-gray-500 uppercase">{{ __('Coordinator') }}</div>
                            <x-dropdown-link :href="route('coordinator.dashboard')">
                                🏠 {{ __('Dashboard') }}
                            </x-dropdown-link>
                            <x-dropdown-link :href="route('coordinator.assignments')">
                                👥 {{ __('Manage Assignments') }}
                            </x-dropdown-link>
                            <x-dropdown-link :href="route('coordinator.attendance')">
                                📅 {{ __('Attendance Records') }}
                            </x-dropdown-link>
                            <x-dropdown-link :href="route('coordinator.companies')">
                                🏢 {{ __('Company Management') }}
                            </x-dropdown-link>
                            <x-dropdown-link :href="route('coordinator.reports')">
                                📊 {{ __('Reports') }}
                            </x-dropdown-link>
                            <x-dropdown-link :href="route('coordinator.announcements')">
                                📢 {{ __('Announcements') }}
                            </x-dropdown-link>
                            <x-dropdown-link :href="route('help')">
                                ❓ {{ __('Help & Support') }}
                            </x-dropdown-link>

                        @else
                            <!-- OJT Student Navigation -->
                            <div class="border-t border-gray-100 my-1"></div>
                            <div class="px-4 py-2 text-xs text-gray-500 uppercase">{{ __('OJT Student') }}</div>
                            <x-dropdown-link :href="route('dashboard')">
                                🏠 {{ __('Dashboard') }}
                            </x-dropdown-link>
                            
                            <!-- Student Management Section -->
                            <div class="px-4 py-2 text-xs text-gray-500 uppercase border-t border-gray-100 mt-2">{{ __('Student Management') }}</div>
                            <x-dropdown-link :href="route('students.personal.index')">
                                👤 {{ __('Student Information') }}
                            </x-dropdown-link>
                            <x-dropdown-link :href="route('students.school.index')">
                                🎓 {{ __('School Information') }}
                            </x-dropdown-link>
                            <x-dropdown-link :href="route('students.ojt.index')">
                                💼 {{ __('OJT Information') }}
                            </x-dropdown-link>
                            <x-dropdown-link :href="route('students.attendance.today')">
                                📅 {{ __("Today's Attendance") }}
                            </x-dropdown-link>
                            <x-dropdown-link :href="route('help')">
                                ❓ {{ __('Help & Support') }}
                            </x-dropdown-link>
                        @endif

                        <!-- Authentication -->
                        <div class="border-t border-gray-100 my-1"></div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault();
                                                this.closest('form').submit();">
                                🚪 {{ __('Log Out') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- Hamburger -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-gray-300 hover:text-white hover:bg-gray-800 focus:outline-none focus:bg-gray-800 focus:text-gray-300 transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden">
        <div class="pt-2 pb-3 space-y-1">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                {{ __('Dashboard') }}
            </x-responsive-nav-link>
            
            @if(Auth::user()->isSuperAdmin())
                <x-responsive-nav-link :href="route('admin.users')" :active="request()->routeIs('admin.users')">
                    {{ __('Manage Users') }}
                </x-responsive-nav-link>
            @endif
        </div>

        <!-- Responsive Settings Options -->
        <div class="pt-4 pb-1 border-t border-gray-800">
            <div class="px-4">
                <div class="font-medium text-base text-gray-100">{{ Auth::user()->name }}</div>
                <div class="font-medium text-sm text-gray-400">{{ Auth::user()->email }}</div>
            </div>

            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')">
                    {{ __('Profile') }}
                </x-responsive-nav-link>

                <!-- Authentication -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <x-responsive-nav-link :href="route('logout')"
                            onclick="event.preventDefault();
                                        this.closest('form').submit();">
                        {{ __('Log Out') }}
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>