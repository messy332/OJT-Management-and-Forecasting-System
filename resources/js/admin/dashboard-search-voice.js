function initAdminDashboardSearchVoice() {
    const dashboardRoot = document.getElementById('adminDashboardPage');
    if (!dashboardRoot) {
        return;
    }

    const searchInput = document.getElementById('dashboardSearch');
    const searchForm = document.getElementById('dashboardSearchForm');
    const voiceSearchBtn = document.getElementById('voiceSearchBtn');
    const searchStatus = document.getElementById('searchStatus');
    const speechRecognitionApi = window.SpeechRecognition || window.webkitSpeechRecognition;
    const speechSynthesisApi = window.speechSynthesis;

    if (!searchInput || !searchForm) {
        return;
    }

    function speakMessage(message) {
        if (!speechSynthesisApi || !message) {
            return;
        }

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
            message = `No dashboard results found for ${term}.`;
        } else {
            const preview = visibleItems.slice(0, 4).join(', ');
            message = `${visibleItems.length} result${visibleItems.length === 1 ? '' : 's'} found for ${term}. ${preview}.`;
        }

        if (searchStatus) {
            searchStatus.textContent = message;
        }

        speakMessage(message);
    }

    function showNoResults(term) {
        let noResultsDiv = document.getElementById('noSearchResults');
        if (!noResultsDiv) {
            noResultsDiv = document.createElement('div');
            noResultsDiv.id = 'noSearchResults';
            noResultsDiv.className = 'text-center py-12 animate-fade-in';
            noResultsDiv.innerHTML = `
                <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                </svg>
                <p class="text-xl font-semibold text-gray-700 mb-2">No results found</p>
                <p class="text-gray-500">Try searching for: users, students, tasks, attendance, or charts</p>
            `;

            dashboardRoot.querySelector('.mx-4.sm\\:mx-6.lg\\:mx-8')?.appendChild(noResultsDiv);
        }

        noResultsDiv.querySelector('p.text-xl').textContent = `No results found for "${term}"`;
        noResultsDiv.style.display = 'block';
    }

    function hideNoResults() {
        const noResultsDiv = document.getElementById('noSearchResults');
        if (noResultsDiv) {
            noResultsDiv.style.display = 'none';
        }
    }

    function performSearch(searchTerm) {
        const term = searchTerm.toLowerCase().trim();
        const visibleItems = [];

        const metricCards = dashboardRoot.querySelectorAll('.grid.grid-cols-1.sm\\:grid-cols-2.lg\\:grid-cols-4 > a');
        const taskPanel = dashboardRoot.querySelector('.bg-gray-50.rounded-xl.flex.flex-col.border.border-gray-200.animate-fade-in-left');
        const recentActivities = dashboardRoot.querySelectorAll('.space-y-3 > div');
        const systemOverviewItems = dashboardRoot.querySelectorAll('.grid.grid-cols-1.gap-3 > div');
        const chartContainers = dashboardRoot.querySelectorAll('.grid.grid-cols-1.lg\\:grid-cols-2.gap-4 > div');

        if (!term) {
            metricCards.forEach((card) => {
                card.style.display = '';
            });
            if (taskPanel) {
                taskPanel.style.display = '';
            }
            recentActivities.forEach((item) => {
                item.style.display = '';
            });
            systemOverviewItems.forEach((item) => {
                item.style.display = '';
            });
            chartContainers.forEach((chart) => {
                chart.style.display = '';
            });
            hideNoResults();
            announceSearchResults('', []);
            return;
        }

        metricCards.forEach((card) => {
            const text = card.textContent.toLowerCase();
            if (text.includes(term)) {
                card.style.display = '';
                card.classList.add('animate-scale-in');
                const label = card.querySelector('p')?.textContent?.trim();
                if (label) {
                    visibleItems.push(label);
                }
            } else {
                card.style.display = 'none';
            }
        });

        if (taskPanel) {
            const taskText = taskPanel.textContent.toLowerCase();
            taskPanel.style.display = taskText.includes(term) ? '' : 'none';
            if (taskPanel.style.display !== 'none') {
                visibleItems.push('Task Management');
            }
        }

        recentActivities.forEach((activity) => {
            const text = activity.textContent.toLowerCase();
            if (text.includes(term)) {
                activity.style.display = '';
                activity.classList.add('animate-fade-in');
                const label = activity.querySelector('.font-semibold')?.textContent?.trim();
                if (label) {
                    visibleItems.push(`Recent activity ${label}`);
                }
            } else {
                activity.style.display = 'none';
            }
        });

        systemOverviewItems.forEach((item) => {
            const text = item.textContent.toLowerCase();
            if (text.includes(term)) {
                item.style.display = '';
                item.classList.add('animate-fade-in');
                const label = item.textContent.trim().split('\n')[0]?.trim();
                if (label) {
                    visibleItems.push(label);
                }
            } else {
                item.style.display = 'none';
            }
        });

        chartContainers.forEach((chart) => {
            const text = chart.textContent.toLowerCase();
            if (text.includes(term)) {
                chart.style.display = '';
                chart.classList.add('animate-scale-in');
                const label = chart.querySelector('h3')?.textContent?.trim();
                if (label) {
                    visibleItems.push(label);
                }
            } else {
                chart.style.display = 'none';
            }
        });

        const allHidden = [...metricCards, ...recentActivities, ...systemOverviewItems, ...chartContainers]
            .every((element) => element.style.display === 'none');

        if (allHidden && taskPanel?.style.display === 'none') {
            showNoResults(term);
        } else {
            hideNoResults();
        }

        announceSearchResults(term, visibleItems);
    }

    searchForm.addEventListener('submit', function (event) {
        event.preventDefault();
        performSearch(searchInput.value);
    });

    let searchTimeout;
    searchInput.addEventListener('input', function (event) {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(() => {
            performSearch(event.target.value);
        }, 300);
    });

    if (voiceSearchBtn) {
        if (!speechRecognitionApi) {
            voiceSearchBtn.disabled = true;
            voiceSearchBtn.title = 'Voice search is not supported in this browser';
        } else {
            const recognition = new speechRecognitionApi();
            recognition.lang = 'en-US';
            recognition.continuous = false;
            recognition.interimResults = false;

            recognition.onstart = function () {
                voiceSearchBtn.classList.add('animate-pulse');
                searchInput.placeholder = 'Listening...';
            };

            recognition.onresult = function (event) {
                const transcript = event.results[0][0].transcript;
                searchInput.value = transcript;
                performSearch(transcript);
            };

            recognition.onerror = function (event) {
                console.error('Speech recognition error:', event.error);
                alert('Voice search error. Please try again.');
            };

            recognition.onend = function () {
                voiceSearchBtn.classList.remove('animate-pulse');
                searchInput.placeholder = 'Search dashboard (try: users, students, tasks, attendance)...';
            };

            voiceSearchBtn.addEventListener('click', function () {
                recognition.start();
            });
        }
    }
}

export default initAdminDashboardSearchVoice;
