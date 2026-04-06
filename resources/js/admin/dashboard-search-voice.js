const ROLE_KEYWORD_MAP = {
    admin: [
        { keywords: ['user', 'users', 'account', 'coordinator', 'supervisor'], route: '/admin/users', label: 'Manage Users' },
        { keywords: ['student', 'students', 'ojt', 'intern'], route: '/admin/students', label: 'Student Records' },
        { keywords: ['attendance', 'dtr', 'time', 'record', 'scan', 'scanner'], route: '/admin/attendance', label: 'Attendance Records' },
        { keywords: ['task', 'tasks', 'assignment'], route: '/admin/tasks', label: 'Manage All Tasks' },
        { keywords: ['office', 'offices', 'company', 'hte'], route: '/admin/offices', label: 'Manage Offices' },
        { keywords: ['overview', 'summary'], route: '/admin/dashboard', label: 'Dashboard' },
        { keywords: ['report', 'reports', 'export'], route: '/admin/dashboard', label: 'Dashboard' },
    ],
    hte: [
        { keywords: ['user', 'users', 'account', 'supervisor'], route: '/hte/users', label: 'Manage Users' },
        { keywords: ['student', 'students', 'ojt', 'intern'], route: '/hte/students', label: 'Student Records' },
        { keywords: ['attendance', 'dtr', 'time', 'record'], route: '/hte/attendance', label: 'Attendance Records' },
        { keywords: ['scanner', 'scan', 'qr'], route: '/hte/scanner', label: 'QR Scanner' },
        { keywords: ['task', 'tasks', 'assignment'], route: '/hte/tasks', label: 'Manage All Tasks' },
        { keywords: ['office', 'offices', 'company'], route: '/hte/offices', label: 'Manage Offices' },
        { keywords: ['overview', 'summary', 'dashboard'], route: '/hte/dashboard', label: 'Dashboard' },
    ],
    coordinator: [
        { keywords: ['student', 'students', 'ojt', 'intern'], route: '/coordinator/students', label: 'My Students' },
        { keywords: ['attendance', 'dtr', 'time', 'record'], route: '/coordinator/attendance', label: 'Attendance' },
        { keywords: ['task', 'tasks', 'assignment'], route: '/coordinator/tasks', label: 'Tasks' },
        { keywords: ['office', 'offices', 'company', 'companies'], route: '/coordinator/offices', label: 'Offices' },
        { keywords: ['report', 'reports', 'export'], route: '/coordinator/reports', label: 'Reports' },
        { keywords: ['leave', 'request', 'requests'], route: '/coordinator/leave-requests', label: 'Leave Requests' },
        { keywords: ['dashboard', 'overview', 'summary'], route: '/coordinator/dashboard', label: 'Dashboard' },
    ],
    supervisor: [
        { keywords: ['student', 'students', 'ojt', 'intern'], route: '/supervisor/students', label: 'Assigned Students' },
        { keywords: ['attendance', 'dtr', 'time', 'record'], route: '/supervisor/attendance', label: 'Attendance' },
        { keywords: ['scanner', 'scan', 'qr'], route: '/scanner', label: 'QR Scanner' },
        { keywords: ['task', 'tasks', 'assignment'], route: '/supervisor/tasks', label: 'Tasks' },
        { keywords: ['office', 'offices', 'company'], route: '/supervisor/office', label: 'Office' },
        { keywords: ['report', 'reports'], route: '/supervisor/reports', label: 'Reports' },
        { keywords: ['dashboard', 'overview', 'summary'], route: '/supervisor/dashboard', label: 'Dashboard' },
    ],
    ojt: [
        { keywords: ['attendance', 'dtr', 'time', 'record', 'check in', 'check out'], route: '/ojt/attendance', label: 'My Attendance' },
        { keywords: ['task', 'tasks', 'assignment'], route: '/ojt/tasks', label: 'My Tasks' },
        { keywords: ['profile', 'information', 'account'], route: '/ojt/profile', label: 'My Information' },
        { keywords: ['request', 'requests', 'leave'], route: '/ojt/requests', label: 'Requests' },
        { keywords: ['dashboard', 'overview', 'summary', 'progress', 'hours'], route: '/ojt/dashboard', label: 'Dashboard' },
    ],
};

function resolveRoleKey(currentRoute, explicitRole) {
    if (explicitRole && ROLE_KEYWORD_MAP[explicitRole]) return explicitRole;
    if (currentRoute.startsWith('admin.')) return 'admin';
    if (currentRoute.startsWith('hte.')) return 'hte';
    if (currentRoute.startsWith('coordinator.')) return 'coordinator';
    if (currentRoute.startsWith('supervisor.')) return 'supervisor';
    if (currentRoute.startsWith('ojt.')) return 'ojt';
    return 'admin';
}

function resolveNavigationRoute(term, roleKey) {
    const lower = term.toLowerCase().trim();
    const keywordMap = ROLE_KEYWORD_MAP[roleKey] || ROLE_KEYWORD_MAP.admin;

    for (const entry of keywordMap) {
        if (entry.keywords.some((kw) => lower.includes(kw))) {
            return entry.route;
        }
    }
    return null;
}

function resolveNavigationLabel(term, roleKey) {
    const lower = term.toLowerCase().trim();
    const keywordMap = ROLE_KEYWORD_MAP[roleKey] || ROLE_KEYWORD_MAP.admin;

    for (const entry of keywordMap) {
        if (entry.keywords.some((kw) => lower.includes(kw))) {
            return entry.label;
        }
    }

    return 'results';
}

function initAdminDashboardSearchVoice() {
    const searchInput = document.getElementById('dashboardSearch');
    const searchForm = document.getElementById('dashboardSearchForm');
    const voiceSearchBtn = document.getElementById('voiceSearchBtn');
    const searchStatus = document.getElementById('searchStatus');

    if (!searchInput || !searchForm) return;

    const currentRoute = searchForm.dataset.currentRoute || '';
    const explicitRole = searchForm.dataset.userRole || '';
    const dashboardRoutes = ['admin.dashboard', 'hte.dashboard', 'coordinator.dashboard', 'supervisor.dashboard', 'ojt.dashboard'];
    const isDashboard = dashboardRoutes.includes(currentRoute);
    const dashboardRoot = document.getElementById('adminDashboardPage');
    const roleKey = resolveRoleKey(currentRoute, explicitRole);

    const speechRecognitionApi = window.SpeechRecognition || window.webkitSpeechRecognition;
    const speechSynthesisApi = window.speechSynthesis;

    function speakMessage(message) {
        if (!speechSynthesisApi || !message) return;
        speechSynthesisApi.cancel();
        const utterance = new SpeechSynthesisUtterance(message);
        utterance.rate = 1;
        utterance.pitch = 1;
        speechSynthesisApi.speak(utterance);
    }

    function announceSearchResults(term, visibleItems) {
        let message = '';
        if (!term) {
            message = 'Showing all dashboard items.';
        } else if (visibleItems.length === 0) {
            message = 'No dashboard results found for ' + term + '.';
        } else {
            const preview = visibleItems.slice(0, 4).join(', ');
            message = visibleItems.length + ' result' + (visibleItems.length === 1 ? '' : 's') + ' found for ' + term + '. ' + preview + '.';
        }
        if (searchStatus) searchStatus.textContent = message;
        speakMessage(message);
    }

    function announcePageSearchResults(term, resultCount, options) {
        var settings = options || {};
        var message = '';

        if (settings.navigation) {
            message = 'Opening ' + settings.navigation + ' for ' + term + '.';
        } else if (!term) {
            message = 'Showing all records.';
        } else if (resultCount === 0) {
            message = 'No results found for ' + term + '.';
        } else {
            message = resultCount + ' result' + (resultCount === 1 ? '' : 's') + ' found for ' + term + '.';
        }

        if (searchStatus) searchStatus.textContent = message;
        speakMessage(message);
    }

    function showNoResults(term) {
        let noResultsDiv = document.getElementById('noSearchResults');
        if (!noResultsDiv) {
            noResultsDiv = document.createElement('div');
            noResultsDiv.id = 'noSearchResults';
            noResultsDiv.className = 'text-center py-12 animate-fade-in';
            noResultsDiv.innerHTML =
                '<svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">' +
                '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>' +
                '</svg>' +
                '<p class="text-xl font-semibold text-gray-700 mb-2">No results found</p>' +
                '<p class="text-gray-500">Try searching for: users, students, tasks, attendance, or offices</p>';
            if (dashboardRoot) {
                var container = dashboardRoot.querySelector('.mx-4') ||
                    dashboardRoot.querySelector('.mx-4.sm\\:mx-6.lg\\:mx-8') ||
                    dashboardRoot.querySelector('.w-full') ||
                    dashboardRoot;
                if (container) container.appendChild(noResultsDiv);
            }
        }
        noResultsDiv.querySelector('p.text-xl').textContent = 'No results found for "' + term + '"';
        noResultsDiv.style.display = 'block';
    }

    function hideNoResults() {
        var noResultsDiv = document.getElementById('noSearchResults');
        if (noResultsDiv) noResultsDiv.style.display = 'none';
    }

    function getDashboardItems() {
        if (!dashboardRoot) return;
        var declaredItems = Array.from(dashboardRoot.querySelectorAll('[data-dashboard-search-item]'));

        if (declaredItems.length > 0) {
            return declaredItems;
        }

        var fallbackItems = [];
        var selectors = [
            '.grid.grid-cols-1.sm\\:grid-cols-2.lg\\:grid-cols-4 > a',
            '.bg-gray-50.rounded-xl.flex.flex-col.border.border-gray-200.animate-fade-in-left',
            '.space-y-3 > div',
            '.grid.grid-cols-1.gap-3 > div',
            '.grid.grid-cols-1.lg\\:grid-cols-2.gap-4 > div',
        ];

        selectors.forEach(function(selector) {
            dashboardRoot.querySelectorAll(selector).forEach(function(element) {
                if (fallbackItems.indexOf(element) === -1) {
                    fallbackItems.push(element);
                }
            });
        });

        return fallbackItems;
    }

    function getItemLabel(item) {
        return item.dataset.dashboardSearchLabel ||
            (item.querySelector('[data-dashboard-search-title]') ? item.querySelector('[data-dashboard-search-title]').textContent.trim() : '') ||
            (item.querySelector('h1, h2, h3, h4, p.font-semibold, p.text-xs.font-semibold, .font-semibold') ? item.querySelector('h1, h2, h3, h4, p.font-semibold, p.text-xs.font-semibold, .font-semibold').textContent.trim() : '') ||
            item.textContent.trim().split('\n')[0].trim();
    }

    function performDashboardSearch(searchTerm) {
        if (!dashboardRoot) return;
        var term = searchTerm.toLowerCase().trim();
        var visibleItems = [];
        var dashboardItems = getDashboardItems();

        if (!Array.isArray(dashboardItems) || dashboardItems.length === 0) return;

        if (!term) {
            dashboardItems.forEach(function(item) { item.style.display = ''; });
            hideNoResults();
            announceSearchResults('', []);
            return;
        }

        dashboardItems.forEach(function(item) {
            var text = (item.dataset.dashboardSearchTerms || item.textContent || '').toLowerCase();
            if (text.includes(term)) {
                item.style.display = '';
                item.classList.add('animate-scale-in');
                var label = getItemLabel(item);
                if (label) visibleItems.push(label);
            } else {
                item.style.display = 'none';
            }
        });

        var allHidden = dashboardItems.every(function(item) { return item.style.display === 'none'; });

        if (allHidden) {
            showNoResults(term);
        } else {
            hideNoResults();
        }

        announceSearchResults(term, visibleItems);
    }

    function performPageSearch(searchTerm, options) {
        var settings = options || {};
        var shouldSubmit = settings.submit !== false;
        var term = searchTerm.trim();

        // If the page has its own search input (users, tasks, offices, attendance, etc.)
        // sync the value into it and submit its form so the server-side search runs.
        var pageSearchInput = document.getElementById('search');
        if (pageSearchInput && pageSearchInput !== searchInput) {
            pageSearchInput.value = term;
            var pageForm = pageSearchInput.closest('form');
            if (pageForm && shouldSubmit) {
                // Debounce: submit after a short pause so rapid typing doesn't spam requests
                clearTimeout(pageSearchInput._submitTimer);
                pageSearchInput._submitTimer = setTimeout(function() {
                    pageForm.submit();
                }, 400);
                return;
            }
            if (!shouldSubmit) return;
        }

        // Fallback: filter visible table rows client-side
        var tableRows = document.querySelectorAll('table tbody tr');
        if (tableRows.length > 0) {
            if (!term) {
                tableRows.forEach(function(row) { row.style.display = ''; });
                announcePageSearchResults('', tableRows.length);
                return;
            }
            var visibleCount = 0;
            tableRows.forEach(function(row) {
                var match = row.textContent.toLowerCase().includes(term.toLowerCase());
                row.style.display = match ? '' : 'none';
                if (match) visibleCount++;
            });
            announcePageSearchResults(term, visibleCount);
            return;
        }

        // No search input and no table — navigate to the best matching admin page
        if (term) {
            var navRoute = resolveNavigationRoute(term, roleKey);
            if (navRoute) {
                announcePageSearchResults(term, 0, { navigation: resolveNavigationLabel(term, roleKey) });
                window.location.href = navRoute + '?search=' + encodeURIComponent(term);
            }
        }
    }

    function performSearch(searchTerm, options) {
        if (isDashboard) {
            performDashboardSearch(searchTerm);
        } else {
            performPageSearch(searchTerm, options);
        }
    }

    searchForm.addEventListener('submit', function(event) {
        event.preventDefault();
        performSearch(searchInput.value);
    });

    var searchTimeout;
    searchInput.addEventListener('input', function(event) {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(function() {
            performSearch(event.target.value);
        }, 300);
    });

    // On non-dashboard pages, sync Quick Search bar with the page's own search input value
    if (!isDashboard) {
        var pageSearchInput = document.getElementById('search');
        if (pageSearchInput && pageSearchInput !== searchInput && pageSearchInput.value) {
            searchInput.value = pageSearchInput.value;
        } else {
            var urlParams = new URLSearchParams(window.location.search);
            var searchParam = urlParams.get('search');
            if (searchParam) searchInput.value = searchParam;
        }

        if (searchInput.value.trim()) {
            performSearch(searchInput.value, { submit: false });
        }
    }

    if (voiceSearchBtn) {
        if (!speechRecognitionApi) {
            voiceSearchBtn.disabled = true;
            voiceSearchBtn.title = 'Voice search is not supported in this browser';
        } else {
            var recognition = new speechRecognitionApi();
            recognition.lang = 'en-US';
            recognition.continuous = false;
            recognition.interimResults = false;

            recognition.onstart = function() {
                voiceSearchBtn.classList.add('animate-pulse');
                searchInput.placeholder = 'Listening...';
            };

            recognition.onresult = function(event) {
                var transcript = event.results[0][0].transcript;
                searchInput.value = transcript;
                performSearch(transcript);
            };

            recognition.onerror = function(event) {
                console.error('Speech recognition error:', event.error);
            };

            recognition.onend = function() {
                voiceSearchBtn.classList.remove('animate-pulse');
                searchInput.placeholder = 'Quick Search';
            };

            voiceSearchBtn.addEventListener('click', function() {
                recognition.start();
            });
        }
    }
}

export default initAdminDashboardSearchVoice;
