<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            ⚙️ {{ __('Settings') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- System Settings -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">System Configuration</h3>
                    <form method="POST" action="{{ route('admin.settings.update') }}" class="space-y-6">
                        @csrf
                        
                        <!-- General Settings -->
                        <div class="border-b border-gray-200 pb-6">
                            <h4 class="text-md font-medium text-gray-900 mb-4">General Settings</h4>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label for="system_name" class="block text-sm font-medium text-gray-700">System Name</label>
                                    <input type="text" id="system_name" name="system_name" value="NGIPA" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                </div>
                                <div>
                                    <label for="admin_email" class="block text-sm font-medium text-gray-700">Admin Email</label>
                                    <input type="email" id="admin_email" name="admin_email" value="admin@ngipa.com" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                </div>
                                <div>
                                    <label for="timezone" class="block text-sm font-medium text-gray-700">Timezone</label>
                                    <select id="timezone" name="timezone" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                        <option value="Asia/Manila" selected>Asia/Manila</option>
                                        <option value="UTC">UTC</option>
                                    </select>
                                </div>
                                <div>
                                    <label for="date_format" class="block text-sm font-medium text-gray-700">Date Format</label>
                                    <select id="date_format" name="date_format" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                        <option value="M d, Y" selected>Jan 01, 2024</option>
                                        <option value="d/m/Y">01/01/2024</option>
                                        <option value="Y-m-d">2024-01-01</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <!-- OJT Settings -->
                        <div class="border-b border-gray-200 pb-6">
                            <h4 class="text-md font-medium text-gray-900 mb-4">OJT Settings</h4>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label for="default_ojt_hours" class="block text-sm font-medium text-gray-700">Default OJT Hours</label>
                                    <input type="number" id="default_ojt_hours" name="default_ojt_hours" value="240" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                </div>
                                <div>
                                    <label for="max_daily_hours" class="block text-sm font-medium text-gray-700">Max Daily Hours</label>
                                    <input type="number" id="max_daily_hours" name="max_daily_hours" value="8" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                </div>
                                <div>
                                    <label for="attendance_grace_period" class="block text-sm font-medium text-gray-700">Attendance Grace Period (minutes)</label>
                                    <input type="number" id="attendance_grace_period" name="attendance_grace_period" value="15" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                </div>
                                <div>
                                    <label for="auto_approve_attendance" class="block text-sm font-medium text-gray-700">Auto-approve Attendance</label>
                                    <select id="auto_approve_attendance" name="auto_approve_attendance" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                        <option value="0">No</option>
                                        <option value="1" selected>Yes</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <!-- Notification Settings -->
                        <div class="border-b border-gray-200 pb-6">
                            <h4 class="text-md font-medium text-gray-900 mb-4">Notification Settings</h4>
                            <div class="space-y-4">
                                <div class="flex items-center">
                                    <input id="email_notifications" name="email_notifications" type="checkbox" checked class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                                    <label for="email_notifications" class="ml-2 block text-sm text-gray-900">
                                        Enable email notifications
                                    </label>
                                </div>
                                <div class="flex items-center">
                                    <input id="sms_notifications" name="sms_notifications" type="checkbox" class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                                    <label for="sms_notifications" class="ml-2 block text-sm text-gray-900">
                                        Enable SMS notifications
                                    </label>
                                </div>
                                <div class="flex items-center">
                                    <input id="admin_override_notifications" name="admin_override_notifications" type="checkbox" checked class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                                    <label for="admin_override_notifications" class="ml-2 block text-sm text-gray-900">
                                        Notify users when admin overrides their actions
                                    </label>
                                </div>
                            </div>
                        </div>

                        <!-- Security Settings -->
                        <div class="pb-6">
                            <h4 class="text-md font-medium text-gray-900 mb-4">Security Settings</h4>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label for="session_timeout" class="block text-sm font-medium text-gray-700">Session Timeout (minutes)</label>
                                    <input type="number" id="session_timeout" name="session_timeout" value="120" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                </div>
                                <div>
                                    <label for="password_min_length" class="block text-sm font-medium text-gray-700">Minimum Password Length</label>
                                    <input type="number" id="password_min_length" name="password_min_length" value="8" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                </div>
                                <div class="md:col-span-2">
                                    <div class="flex items-center">
                                        <input id="require_password_change" name="require_password_change" type="checkbox" class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                                        <label for="require_password_change" class="ml-2 block text-sm text-gray-900">
                                            Require users to change password on first login
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="flex justify-end">
                            <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                                💾 Save Settings
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- System Information -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">System Information</h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div>
                            <h4 class="text-sm font-medium text-gray-500">PHP Version</h4>
                            <p class="text-lg font-semibold text-gray-900">{{ PHP_VERSION }}</p>
                        </div>
                        <div>
                            <h4 class="text-sm font-medium text-gray-500">Laravel Version</h4>
                            <p class="text-lg font-semibold text-gray-900">{{ app()->version() }}</p>
                        </div>
                        <div>
                            <h4 class="text-sm font-medium text-gray-500">Database</h4>
                            <p class="text-lg font-semibold text-gray-900">MySQL</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>