<?php if (isset($component)) { $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54 = $attributes; } ?>
<?php $component = App\View\Components\AppLayout::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('app-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\AppLayout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
     <?php $__env->slot('header', null, []); ?> 
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            <?php echo e(__('Generate Student Progress Reports')); ?>

        </h2>
     <?php $__env->endSlot(); ?>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-lg font-semibold text-gray-900">Generate Student Progress Reports</h3>
                        <div class="flex space-x-2">
                            <select class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500">
                                <option value="">All Students</option>
                                <?php $__currentLoopData = $students; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $student): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($student->ojt_id); ?>">
                                    <?php echo e($student->schoolInformation->personalInformation->fname ?? 'N/A'); ?>

                                    <?php echo e($student->schoolInformation->personalInformation->lname ?? ''); ?>

                                </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                            <button onclick="generateReport()" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-medium">
                                Generate Report
                            </button>
                        </div>
                    </div>

                    <!-- Report Generation Options -->
                    <div class="bg-gray-50 rounded-lg p-6 mb-6">
                        <h4 class="font-semibold text-gray-900 mb-4">Report Options</h4>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Report Period</label>
                                <select id="report_period" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                                    <option value="current_month">Current Month</option>
                                    <option value="last_month">Last Month</option>
                                    <option value="last_3_months">Last 3 Months</option>
                                    <option value="custom">Custom Range</option>
                                </select>
                            </div>
                            <div id="start_date_container" class="hidden">
                                <label class="block text-sm font-medium text-gray-700 mb-2">Start Date</label>
                                <input type="date" id="start_date" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                            </div>
                            <div id="end_date_container" class="hidden">
                                <label class="block text-sm font-medium text-gray-700 mb-2">End Date</label>
                                <input type="date" id="end_date" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                            </div>
                        </div>

                        <div class="mt-4">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Include in Report</label>
                            <div class="flex flex-wrap gap-4">
                                <label class="flex items-center">
                                    <input type="checkbox" checked class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                                    <span class="ml-2 text-sm text-gray-700">Attendance Records</span>
                                </label>
                                <label class="flex items-center">
                                    <input type="checkbox" checked class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                                    <span class="ml-2 text-sm text-gray-700">Task Completion</span>
                                </label>
                                <label class="flex items-center">
                                    <input type="checkbox" checked class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                                    <span class="ml-2 text-sm text-gray-700">Performance Evaluations</span>
                                </label>
                                <label class="flex items-center">
                                    <input type="checkbox" checked class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                                    <span class="ml-2 text-sm text-gray-700">Charges/Violations</span>
                                </label>
                            </div>
                        </div>
                    </div>

                    <!-- Recent Reports -->
                    <div class="mb-6">
                        <h4 class="font-semibold text-gray-900 mb-4">Recent Reports</h4>
                        <div class="space-y-3">
                            <!-- Sample report entries -->
                            <div class="flex items-center justify-between p-4 border border-gray-200 rounded-lg">
                                <div class="flex items-center space-x-4">
                                    <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center">
                                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="text-sm font-medium text-gray-900">Monthly Progress Report - John Doe</p>
                                        <p class="text-xs text-gray-500">Generated on Dec 15, 2024 • Current Month</p>
                                    </div>
                                </div>
                                <div class="flex space-x-2">
                                    <button class="px-3 py-1 text-xs bg-blue-100 text-blue-800 rounded-full hover:bg-blue-200">
                                        View
                                    </button>
                                    <button class="px-3 py-1 text-xs bg-green-100 text-green-800 rounded-full hover:bg-green-200">
                                        Download PDF
                                    </button>
                                </div>
                            </div>

                            <div class="text-center py-8 text-gray-500">
                                <svg class="mx-auto h-12 w-12 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                </svg>
                                <p class="text-lg font-medium">Generate your first report</p>
                                <p class="text-sm">Select a student and report options above to create a comprehensive progress report.</p>
                            </div>
                        </div>
                    </div>

                    <!-- Report Preview Section (Hidden by default) -->
                    <div id="reportPreview" class="hidden bg-gray-50 rounded-lg p-6">
                        <h4 class="font-semibold text-gray-900 mb-4">Report Preview</h4>
                        <div class="bg-white border border-gray-200 rounded-lg p-6">
                            <div class="text-center mb-6">
                                <h2 class="text-2xl font-bold text-gray-900">OJT Progress Report</h2>
                                <p class="text-gray-600">Generated on <span id="generatedDate"></span></p>
                            </div>

                            <!-- Student Info -->
                            <div class="mb-6">
                                <h3 class="text-lg font-semibold text-gray-900 mb-3">Student Information</h3>
                                <div class="grid grid-cols-2 gap-4 text-sm">
                                    <div><strong>Name:</strong> <span id="previewName">-</span></div>
                                    <div><strong>Office:</strong> <span id="previewOffice">-</span></div>
                                    <div><strong>Supervisor:</strong> <?php echo e(auth()->user()->name); ?></div>
                                    <div><strong>Report Period:</strong> <span id="previewPeriod">-</span></div>
                                </div>
                            </div>

                            <!-- Progress Summary -->
                            <div class="mb-6">
                                <h3 class="text-lg font-semibold text-gray-900 mb-3">Progress Summary</h3>
                                <div class="grid grid-cols-3 gap-4 text-center">
                                    <div class="bg-blue-50 p-4 rounded-lg">
                                        <div class="text-2xl font-bold text-blue-600" id="previewHours">-</div>
                                        <div class="text-sm text-blue-800">Hours Completed</div>
                                    </div>
                                    <div class="bg-green-50 p-4 rounded-lg">
                                        <div class="text-2xl font-bold text-green-600" id="previewAttendance">-</div>
                                        <div class="text-sm text-green-800">Attendance Rate</div>
                                    </div>
                                    <div class="bg-purple-50 p-4 rounded-lg">
                                        <div class="text-2xl font-bold text-purple-600" id="previewTasks">-</div>
                                        <div class="text-sm text-purple-800">Tasks Completed</div>
                                    </div>
                                </div>
                            </div>

                            <!-- Supervisor Remarks -->
                            <div class="mb-6">
                                <h3 class="text-lg font-semibold text-gray-900 mb-3">Supervisor Remarks</h3>
                                <div class="bg-gray-50 p-4 rounded-lg">
                                    <textarea id="supervisorRemarks" rows="4" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500" placeholder="Add your remarks and feedback..."></textarea>
                                </div>
                            </div>

                            <!-- Action Buttons -->
                            <div class="flex justify-end space-x-3">
                                <button onclick="downloadReport()" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg text-sm font-medium">
                                    Download PDF
                                </button>
                                <button onclick="printReport()" class="bg-green-600 hover:bg-green-700 text-white px-6 py-2 rounded-lg text-sm font-medium">
                                    Print Report
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Report period change handler
        document.getElementById('report_period').addEventListener('change', function() {
            const customRange = document.getElementById('start_date_container');
            const endDate = document.getElementById('end_date_container');

            if (this.value === 'custom') {
                customRange.classList.remove('hidden');
                endDate.classList.remove('hidden');
            } else {
                customRange.classList.add('hidden');
                endDate.classList.add('hidden');
            }
        });

        function generateReport() {
            // Show report preview
            document.getElementById('reportPreview').classList.remove('hidden');

            // Set current date
            document.getElementById('generatedDate').textContent = new Date().toLocaleDateString();

            // Scroll to preview
            document.getElementById('reportPreview').scrollIntoView({ behavior: 'smooth' });
        }

        function downloadReport() {
            // Implement PDF download functionality
            _popup.alert('PDF download functionality will be implemented with a PDF generation library.', 'info');
        }

        function printReport() {
            window.print();
        }
    </script>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $attributes = $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $component = $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>
<?php /**PATH C:\Users\parpa\Documents\Project-System\softdev\nextgen\resources\views\supervisor\reports.blade.php ENDPATH**/ ?>