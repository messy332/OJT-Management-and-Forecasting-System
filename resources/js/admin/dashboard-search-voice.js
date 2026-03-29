// Keywords that map to admin pages for navigation-based search
const KEYWORD_MAP = [
    { keywords: ['user', 'users', 'account', 'coordinator', 'supervisor'], route: '/admin/users' },
    { keywords: ['student', 'students', 'ojt', 'intern'], route: '/admin/students' },
    { keywords: ['attendance', 'dtr', 'time', 'record', 'scan', 'scanner'], route: '/admin/attendance' },
    { keywords: ['task', 'tasks', 'assignment'], route: '/admin/tasks' },
    { keywords: ['office', 'offices', 'company', 'hte'], route: '/admin/offices' },
    { keywords: ['role', 'roles', 'hierarchy', 'permission'], route: '/admin/roles' },
    { keywords: ['overview', 'summary'], route: '/admin/overview' },
    { keywords: ['report', 'reports', 'export'], route: '/admin/reports' },
];

function resolveNavigationRoute(term) {
    const lower = term.toLowerCase().trim();
    for (const entry of KEYWORD_MAP) {
        if (entry.keywords.some((kw) => lower.includes(kw))) {
            return entry.route;
        }
    }
    return null;
}

function initAdminDashboardSearchVoice() {
    const searchInput = document.getElementById('dashboardSearch');
    const searchForm = document.getElementById('dashboardSearchForm');
    const voiceSearchBtn = document.getElementById('voiceSearchBtn');
    const searchStatus = document.getElementById('searchStatus');

    if (!searchInput || !searchForm) return;

    const currentRoute = searchForm.dataset.currentRoute || '';
    const dashboardRoutes = ['admin.dashboard', 'hte.dashboard', 'coordinator.dashboard', 'supervisor.dashboard'];
    const isDashboard = dashboardRoutes.includes(currentRoute);
    const dashboardRoot = document.getElementById('adminDashboardPage');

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
                var container = dashboardRoot.querySelector('.mx-4');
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

    function performDashboardSearch(searchTerm) {
        if (!dashboardRoot) return;
        var term = searchTerm.toLowerCase().trim();
        var visibleItems = [];

        var metricCards = dashboardRoot.querySelectorAll('.grid.grid-cols-1.sm\\:grid-cols-2.lg\\:grid-cols-4 > a');
        var taskPanel = dashboardRoot.querySelector('.bg-gray-50.rounded-xl.flex.flex-col.border.border-gray-200.animate-fade-in-left');
        var recentActivities = dashboardRoot.querySelectorAll('.space-y-3 > div');
        var systemOverviewItems = dashboardRoot.querySelectorAll('.grid.grid-cols-1.gap-3 > div');
        var chartContainers = dashboardRoot.querySelectorAll('.grid.grid-cols-1.lg\\:grid-cols-2.gap-4 > div');

        if (!term) {
            metricCards.forEach(function(c) { c.style.display = ''; });
            if (taskPanel) taskPanel.style.display = '';
            recentActivities.forEach(function(i) { i.style.display = ''; });
            systemOverviewItems.forEach(function(i) { i.style.display = ''; });
            chartContainers.forEach(function(c) { c.style.display = ''; });
            hideNoResults();
            announceSearchResults('', []);
            return;
        }

        metricCards.forEach(function(card) {
            var text = card.textContent.toLowerCase();
            if (text.includes(term)) {
                card.style.display = '';
                card.classList.add('animate-scale-in');
                var label = card.querySelector('p') ? card.querySelector('p').textContent.trim() : null;
                if (label) visibleItems.push(label);
            } else {
                card.style.display = 'none';
            }
        });

        if (taskPanel) {
            var taskText = taskPanel.textContent.toLowerCase();
            taskPanel.style.display = taskText.includes(term) ? '' : 'none';
            if (taskPanel.style.display !== 'none') visibleItems.push('Task Management');
        }

        recentActivities.forEach(function(activity) {
            var text = activity.textContent.toLowerCase();
            if (text.includes(term)) {
                activity.style.display = '';
                activity.classList.add('animate-fade-in');
                var el = activity.querySelector('.font-semibold');
                if (el) visibleItems.push('Recent activity ' + el.textContent.trim());
            } else {
                activity.style.display = 'none';
            }
        });

        systemOverviewItems.forEach(function(item) {
            var text = item.textContent.toLowerCase();
            if (text.includes(term)) {
                item.style.display = '';
                item.classList.add('animate-fade-in');
                var label = item.textContent.trim().split('\n')[0].trim();
                if (label) visibleItems.push(label);
            } else {
                item.style.display = 'none';
            }
        });

        chartContainers.forEach(function(chart) {
            var text = chart.textContent.toLowerCase();
            if (text.includes(term)) {
                chart.style.display = '';
                chart.classList.add('animate-scale-in');
                var h3 = chart.querySelector('h3');
                if (h3) visibleItems.push(h3.textContent.trim());
            } else {
                chart.style.display = 'none';
            }
        });

        var allCards = Array.from(metricCards).concat(Array.from(recentActivities), Array.from(systemOverviewItems), Array.from(chartContainers));
        var allHidden = allCards.every(function(el) { return el.style.display === 'none'; });

        if (allHidden && (!taskPanel || taskPanel.style.display === 'none')) {
            showNoResults(term);
        } else {
            hideNoResults();
        }

        announceSearchResults(term, visibleItems);
    }

    function performPageSearch(searchTerm) {
        var term = searchTerm.trim();

        // If the page has its own search input (users, tasks, offices, attendance, etc.)
        // sync the value into it and submit its form so the server-side search runs.
        var pageSearchInput = document.getElementById('search');
        if (pageSearchInput && pageSearchInput !== searchInput) {
            pageSearchInput.value = term;
            var pageForm = pageSearchInput.closest('form');
            if (pageForm) {
                // Debounce: submit after a short pause so rapid typing doesn't spam requests
                clearTimeout(pageSearchInput._submitTimer);
                pageSearchInput._submitTimer = setTimeout(function() {
                    pageForm.submit();
                }, 400);
                return;
            }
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
            var navRoute = resolveNavigationRoute(term);
            if (navRoute) {
                announcePageSearchResults(term, 0, { navigation: term });
                window.location.href = navRoute + '?search=' + encodeURIComponent(term);
            }
        }
    }

    function performSearch(searchTerm) {
        if (isDashboard) {
            performDashboardSearch(searchTerm);
        } else {
            performPageSearch(searchTerm);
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
            performSearch(searchInput.value);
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
