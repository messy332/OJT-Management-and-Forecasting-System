<div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6" id="systemStatusWidget">
    <div class="p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                <svg class="w-5 h-5 text-gray-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                </svg>
                System Status
            </h3>
            <div class="flex space-x-2">
                <button onclick="checkSystemStatus()" class="px-3 py-1 bg-blue-100 text-blue-700 rounded-md hover:bg-blue-200 transition-colors duration-200 text-sm">
                    <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                    </svg>
                    Check
                </button>
                <button onclick="autoFixSystem()" class="px-3 py-1 bg-green-100 text-green-700 rounded-md hover:bg-green-200 transition-colors duration-200 text-sm">
                    <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    </svg>
                    Auto-Fix
                </button>
            </div>
        </div>
        
        <div id="systemStatusContent">
            <div class="flex items-center justify-center py-8">
                <div class="text-center">
                    <div class="w-12 h-12 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-3">
                        <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                        </svg>
                    </div>
                    <p class="text-gray-600">Click "Check" to validate system integrity</p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

function checkSystemStatus() {
    const content = document.getElementById('systemStatusContent');
    content.innerHTML = `
        <div class="flex items-center justify-center py-8">
            <div class="text-center">
                <div class="animate-spin w-8 h-8 border-4 border-blue-500 border-t-transparent rounded-full mx-auto mb-3"></div>
                <p class="text-gray-600">Checking system status...</p>
            </div>
        </div>
    `;

    fetch('/admin/system/validate', {
        headers: {
            'Accept': 'application/json',
            'X-CSRF-TOKEN': csrfToken
        }
    })
    .then(response => response.json())
    .then(data => {
        displaySystemStatus(data);
    })
    .catch(error => {
        console.error('Error:', error);
        content.innerHTML = `
            <div class="bg-red-50 border border-red-200 rounded-lg p-4">
                <div class="flex items-center">
                    <svg class="w-5 h-5 text-red-400 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <p class="text-red-700">Failed to check system status</p>
                </div>
            </div>
        `;
    });
}

function displaySystemStatus(data) {
    const content = document.getElementById('systemStatusContent');
    const status = data.status;
    
    let statusColor = 'green';
    let statusIcon = 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z';
    let statusText = 'All Systems Operational';
    
    if (status === 'ERROR') {
        statusColor = 'red';
        statusIcon = 'M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z';
        statusText = 'System Errors Detected';
    } else if (status === 'ISSUES') {
        statusColor = 'yellow';
        statusIcon = 'M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.34 16.5c-.77.833.192 2.5 1.732 2.5z';
        statusText = 'Issues Found';
    }
    
    let html = `
        <div class="bg-${statusColor}-50 border border-${statusColor}-200 rounded-lg p-4 mb-4">
            <div class="flex items-center">
                <svg class="w-5 h-5 text-${statusColor}-400 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="${statusIcon}"></path>
                </svg>
                <p class="text-${statusColor}-700 font-medium">${statusText}</p>
            </div>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    `;
    
    // Database Status
    const dbIssues = Object.values(data.results.database).filter(table => table.status !== 'OK').length;
    html += `
        <div class="bg-gray-50 p-3 rounded-lg">
            <div class="flex items-center justify-between">
                <span class="text-sm font-medium text-gray-700">Database Tables</span>
                <span class="text-xs px-2 py-1 rounded-full ${dbIssues === 0 ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'}">
                    ${dbIssues === 0 ? 'OK' : dbIssues + ' Issues'}
                </span>
            </div>
        </div>
    `;
    
    // Models Status
    const modelIssues = Object.values(data.results.models).filter(model => model.status !== 'OK').length;
    html += `
        <div class="bg-gray-50 p-3 rounded-lg">
            <div class="flex items-center justify-between">
                <span class="text-sm font-medium text-gray-700">Models</span>
                <span class="text-xs px-2 py-1 rounded-full ${modelIssues === 0 ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'}">
                    ${modelIssues === 0 ? 'OK' : modelIssues + ' Issues'}
                </span>
            </div>
        </div>
    `;
    
    // Routes Status
    const routeIssues = Object.values(data.results.routes).filter(route => route.status !== 'OK').length;
    html += `
        <div class="bg-gray-50 p-3 rounded-lg">
            <div class="flex items-center justify-between">
                <span class="text-sm font-medium text-gray-700">Routes</span>
                <span class="text-xs px-2 py-1 rounded-full ${routeIssues === 0 ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'}">
                    ${routeIssues === 0 ? 'OK' : routeIssues + ' Issues'}
                </span>
            </div>
        </div>
    `;
    
    // CRUD Operations Status
    const crudIssues = Object.values(data.results.crud_operations).filter(crud => crud.status !== 'OK').length;
    html += `
        <div class="bg-gray-50 p-3 rounded-lg">
            <div class="flex items-center justify-between">
                <span class="text-sm font-medium text-gray-700">CRUD Operations</span>
                <span class="text-xs px-2 py-1 rounded-full ${crudIssues === 0 ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'}">
                    ${crudIssues === 0 ? 'OK' : crudIssues + ' Issues'}
                </span>
            </div>
        </div>
    `;
    
    html += '</div>';
    
    if (status !== 'OK') {
        html += `
            <div class="mt-4 text-center">
                <button onclick="autoFixSystem()" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors duration-200">
                    <svg class="w-4 h-4 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    </svg>
                    Auto-Fix Issues
                </button>
            </div>
        `;
    }
    
    content.innerHTML = html;
}

function autoFixSystem() {
    const content = document.getElementById('systemStatusContent');
    content.innerHTML = `
        <div class="flex items-center justify-center py-8">
            <div class="text-center">
                <div class="animate-spin w-8 h-8 border-4 border-green-500 border-t-transparent rounded-full mx-auto mb-3"></div>
                <p class="text-gray-600">Auto-fixing system issues...</p>
            </div>
        </div>
    `;

    fetch('/admin/system/autofix', {
        method: 'POST',
        headers: {
            'Accept': 'application/json',
            'X-CSRF-TOKEN': csrfToken
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'SUCCESS') {
            content.innerHTML = `
                <div class="bg-green-50 border border-green-200 rounded-lg p-4">
                    <div class="flex items-center mb-3">
                        <svg class="w-5 h-5 text-green-400 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <p class="text-green-700 font-medium">Auto-fix completed successfully!</p>
                    </div>
                    <ul class="text-sm text-green-600 space-y-1">
                        ${data.fixes_applied.map(fix => `<li>• ${fix}</li>`).join('')}
                    </ul>
                    <div class="mt-3">
                        <button onclick="checkSystemStatus()" class="px-3 py-1 bg-green-100 text-green-700 rounded-md hover:bg-green-200 transition-colors duration-200 text-sm">
                            Re-check System
                        </button>
                    </div>
                </div>
            `;
        } else {
            content.innerHTML = `
                <div class="bg-red-50 border border-red-200 rounded-lg p-4">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 text-red-400 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <p class="text-red-700">Auto-fix failed: ${data.error}</p>
                    </div>
                </div>
            `;
        }
    })
    .catch(error => {
        console.error('Error:', error);
        content.innerHTML = `
            <div class="bg-red-50 border border-red-200 rounded-lg p-4">
                <div class="flex items-center">
                    <svg class="w-5 h-5 text-red-400 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <p class="text-red-700">Failed to run auto-fix</p>
                </div>
            </div>
        `;
    });
}

// Auto-check system status on page load
document.addEventListener('DOMContentLoaded', function() {
    setTimeout(checkSystemStatus, 1000);
});
</script>