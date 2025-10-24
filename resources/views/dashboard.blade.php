<x-app-layout>
    <x-slot name="header">
    </x-slot>

    <div class="py-0">
        <!-- Hero Slider: full width, half viewport height -->
        <section class="w-full h-[50vh] relative overflow-hidden mt-[-50px]">
            <div x-data="{i:0, slides:[
                {src:'{{ asset('images/slide1.jpg') }}', alt:'Online OJT students working'},
                {src:'{{ asset('images/slide2.jpg') }}', alt:'Student presenting progress'},
                {src:'{{ asset('images/slide3.jpg') }}', alt:'Collaboration or internship activity'}
            ], timer:null, start(){ this.stop(); this.timer=setInterval(()=>this.next(),5000) }, stop(){ if(this.timer){ clearInterval(this.timer); this.timer=null } }, next(){ this.i=(this.i+1)%this.slides.length }, prev(){ this.i=(this.i-1+this.slides.length)%this.slides.length } }"
                 x-init="start()" @mouseenter="stop()" @mouseleave="start()" class="absolute inset-0">
                <template x-for="(s,idx) in slides" :key="idx">
                    <div x-show="i===idx" x-transition.opacity class="absolute inset-0">
                        <img :src="s.src" :alt="s.alt" class="w-full h-full object-cover" loading="lazy" />
                    </div>
                </template>
                <div class="absolute inset-0 bg-black/30"></div>
                <!-- Overlay heading -->
                <div class="absolute inset-0 flex items-center justify-center text-center px-6">
                    <div>
                        <h1 class="text-3xl sm:text-4xl md:text-5xl font-extrabold text-white">Next Gen Internship Assessment System</h1>
                        <p class="mt-3 text-white/90 text-sm sm:text-base md:text-lg">Empowering Student Learning through Real-Time Internship Monitoring.</p>
                    </div>
                </div>
                <!-- Controls -->
                <button type="button" @click="prev()" class="absolute left-4 top-1/2 -translate-y-1/2 bg-white/80 hover:bg-white text-slate-800 rounded-full p-2 shadow" aria-label="Previous slide">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M12.707 15.707a1 1 0 01-1.414 0l-5-5a1 1 0 010-1.414l5-5a1 1 0 111.414 1.414L8.414 10l4.293 4.293a1 1 0 010 1.414z" clip-rule="evenodd"/></svg>
                </button>
                <button type="button" @click="next()" class="absolute right-4 top-1/2 -translate-y-1/2 bg-white/80 hover:bg-white text-slate-800 rounded-full p-2 shadow" aria-label="Next slide">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M7.293 4.293a1 1 0 011.414 0l5 5a1 1 0 010 1.414l-5 5a1 1 0 11-1.414-1.414L11.586 10 7.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/></svg>
                </button>
            </div>
        </section>

        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 py-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <div class="flex items-center justify-between mb-4">
                        <div class="flex items-center gap-2">
                            <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-blue-500 to-green-500 flex items-center justify-center text-white" aria-hidden="true">
                                <!-- Chart icon -->
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                  <path d="M3 3a1 1 0 00-1 1v12a1 1 0 001 1h14a1 1 0 100-2H4V4a1 1 0 00-1-1z"/>
                                  <path d="M7 11a1 1 0 011-1h1v4H8a1 1 0 01-1-1v-2zM11 8a1 1 0 011-1h1v7h-1a1 1 0 01-1-1V8zM15 6h1a1 1 0 011 1v7h-2V6z"/>
                                </svg>
                            </div>
                            <h3 class="text-lg font-semibold text-slate-900">System Analysis</h3>
                        </div>
                        <span class="text-sm text-slate-500">Live summary of students and OJT statuses</span>
                    </div>

                    <!-- System Analysis Cards -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                        <div class="rounded-xl border border-blue-200 bg-blue-50 p-4">
                            <div class="flex items-center gap-2 mb-1">
                                <span class="inline-flex items-center justify-center w-6 h-6 rounded-md bg-blue-500 text-white" aria-hidden="true">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor"><path d="M10 10a4 4 0 100-8 4 4 0 000 8z"/><path fill-rule="evenodd" d="M.458 16.042A8 8 0 0116 12a8 8 0 01-15.542 4.042z" clip-rule="evenodd"/></svg>
                                </span>
                                <p class="text-sm text-slate-600">Total Students</p>
                            </div>
                            <p class="text-2xl font-bold text-slate-900">{{ number_format($metrics['total_students'] ?? 0) }}</p>
                        </div>
                        <div class="rounded-xl border border-green-200 bg-green-50 p-4">
                            <div class="flex items-center gap-2 mb-1">
                                <span class="inline-flex items-center justify-center w-6 h-6 rounded-md bg-green-600 text-white" aria-hidden="true">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-7.364 7.364a1 1 0 01-1.414 0L3.293 10.435a1 1 0 111.414-1.414l3.222 3.222 6.657-6.657a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                                </span>
                                <p class="text-sm text-slate-600">OJT Completed</p>
                            </div>
                            <p class="text-2xl font-bold text-slate-900">{{ number_format($metrics['ojt_completed'] ?? 0) }}</p>
                        </div>
                        <div class="rounded-xl border border-blue-200 bg-blue-50 p-4">
                            <div class="flex items-center gap-2 mb-1">
                                <span class="inline-flex items-center justify-center w-6 h-6 rounded-md bg-blue-500 text-white" aria-hidden="true">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor"><path d="M4 3a2 2 0 00-2 2v3h2V5h12v3h2V5a2 2 0 00-2-2H4z"/><path d="M4 9a2 2 0 00-2 2v4a2 2 0 002 2h3v-3h6v3h3a2 2 0 002-2v-4a2 2 0 00-2-2H4z"/></svg>
                                </span>
                                <p class="text-sm text-slate-600">OJT Ongoing</p>
                            </div>
                            <p class="text-2xl font-bold text-slate-900">{{ number_format($metrics['ojt_ongoing'] ?? 0) }}</p>
                        </div>
                        <div class="rounded-xl border border-green-200 bg-green-50 p-4">
                            <div class="flex items-center gap-2 mb-1">
                                <span class="inline-flex items-center justify-center w-6 h-6 rounded-md bg-green-500 text-white" aria-hidden="true">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor"><path d="M10 2a8 8 0 100 16 8 8 0 000-16zM9 5h2v5H9V5zm0 6h2v2H9v-2z"/></svg>
                                </span>
                                <p class="text-sm text-slate-600">OJT Pending</p>
                            </div>
                            <p class="text-2xl font-bold text-slate-900">{{ number_format($metrics['ojt_pending'] ?? 0) }}</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mt-4">
                        <div class="rounded-xl border border-blue-200 bg-blue-50 p-4">
                            <div class="flex items-center gap-2 mb-1">
                                <span class="inline-flex items-center justify-center w-6 h-6 rounded-md bg-blue-500 text-white" aria-hidden="true">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor"><path d="M13 7a3 3 0 11-6 0 3 3 0 016 0z"/><path d="M4 13a4 4 0 018 0v1H4v-1z"/></svg>
                                </span>
                                <p class="text-sm text-slate-600">Total Supervisors</p>
                            </div>
                            <p class="text-2xl font-bold text-slate-900">{{ number_format($metrics['total_supervisors'] ?? 0) }}</p>
                        </div>
                        <div class="rounded-xl border border-blue-200 bg-blue-50 p-4">
                            <div class="flex items-center gap-2 mb-1">
                                <span class="inline-flex items-center justify-center w-6 h-6 rounded-md bg-blue-500 text-white" aria-hidden="true">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor"><path d="M10 3a2 2 0 00-2 2v1H6a2 2 0 00-2 2v1h12V8a2 2 0 00-2-2h-2V5a2 2 0 00-2-2z"/><path d="M4 11h12v3a2 2 0 01-2 2H6a2 2 0 01-2-2v-3z"/></svg>
                                </span>
                                <p class="text-sm text-slate-600">Total Coordinators</p>
                            </div>
                            <p class="text-2xl font-bold text-slate-900">{{ number_format($metrics['total_coordinators'] ?? 0) }}</p>
                        </div>
                        <div class="rounded-xl border border-green-200 bg-green-50 p-4">
                            <div class="flex items-center gap-2 mb-1">
                                <span class="inline-flex items-center justify-center w-6 h-6 rounded-md bg-green-600 text-white" aria-hidden="true">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor"><path d="M6 2a2 2 0 00-2 2v12h12a2 2 0 002-2V6l-4-4H6z"/></svg>
                                </span>
                                <p class="text-sm text-slate-600">Partner Offices</p>
                            </div>
                            <p class="text-2xl font-bold text-slate-900">{{ number_format($metrics['total_partner_offices'] ?? 0) }}</p>
                        </div>
                        <div class="rounded-xl border border-green-200 bg-green-50 p-4">
                            <div class="flex items-center gap-2 mb-1">
                                <span class="inline-flex items-center justify-center w-6 h-6 rounded-md bg-green-500 text-white" aria-hidden="true">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor"><path d="M3 3h14v2H3V3zm2 4h12v2H5V7zm3 4h9v2H8v-2zm3 4h6v2h-6v-2z"/></svg>
                                </span>
                                <p class="text-sm text-slate-600">Avg Completion Rate</p>
                            </div>
                            <p class="text-2xl font-bold text-slate-900">{{ number_format($metrics['avg_completion_pct'] ?? 0, 1) }}%</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 mt-4">
                        <div class="rounded-xl border border-slate-200 bg-white p-4">
                            <p class="text-sm text-slate-600 mb-2">Total OJT Hours (Rendered vs Required)</p>
                            @php
                                $req = max(1, (int) ($metrics['total_required_hours'] ?? 0));
                                $ren = (int) ($metrics['total_hours_rendered'] ?? 0);
                                $pct = min(100, round(($ren / $req) * 100, 1));
                            @endphp
                            <div class="w-full h-3 bg-slate-100 rounded">
                                <div class="h-3 bg-blue-500 rounded" style="width: {{ $pct }}%"></div>
                            </div>
                            <div class="mt-2 text-sm text-slate-700">
                                <span class="font-semibold">{{ number_format($ren) }}</span> / {{ number_format($req) }} hours ({{ $pct }}%)
                            </div>
                        </div>
                        <div class="rounded-xl border border-slate-200 bg-white p-4">
                            <p class="text-sm text-slate-600 mb-2">Completed vs Incomplete OJTs</p>
                            <div class="flex items-center gap-6">
                                <div>
                                    <p class="text-xs text-slate-600">Completed</p>
                                    <p class="text-xl font-bold text-slate-900">{{ number_format($metrics['ojt_completed'] ?? 0) }}</p>
                                </div>
                                <div>
                                    <p class="text-xs text-slate-600">Incomplete</p>
                                    <p class="text-xl font-bold text-slate-900">{{ number_format($metrics['incomplete_ojts'] ?? 0) }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 mt-6">
                        <div class="rounded-xl border border-slate-200 bg-white p-4">
                            <p class="text-sm text-slate-600 mb-2">OJT Status Distribution</p>
                            <canvas id="statusChart" aria-label="OJT Status Distribution" role="img"></canvas>
                        </div>
                        <div class="rounded-xl border border-slate-200 bg-white p-4">
                            <p class="text-sm text-slate-600 mb-2">Students per Department (Top 10)</p>
                            <canvas id="deptChart" aria-label="Students per Department" role="img"></canvas>
                        </div>
                        <div class="rounded-xl border border-slate-200 bg-white p-4">
                            <p class="text-sm text-slate-600 mb-2">Monthly Completions</p>
                            <canvas id="monthlyChart" aria-label="Monthly Completions" role="img"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
      const statusData = @json($charts['status'] ?? []);
      const deptLabels = @json(($charts['departments']['labels'] ?? []));
      const deptValues = @json(($charts['departments']['values'] ?? []));
      const monthlyLabels = @json(($charts['monthly']['labels'] ?? []));
      const monthlyValues = @json(($charts['monthly']['values'] ?? []));

      if (document.getElementById('statusChart')) {
        new Chart(document.getElementById('statusChart'), {
          type: 'pie',
          data: {
            labels: Object.keys(statusData),
            datasets: [{
              data: Object.values(statusData),
              backgroundColor: ['#22c55e','#3b82f6','#a3e635'],
              borderWidth: 0
            }]
          },
          options: { responsive: true, plugins: { legend: { position: 'bottom' } } }
        });
      }

      if (document.getElementById('deptChart')) {
        new Chart(document.getElementById('deptChart'), {
          type: 'bar',
          data: {
            labels: deptLabels,
            datasets: [{
              label: 'Students',
              data: deptValues,
              backgroundColor: '#3b82f6'
            }]
          },
          options: {
            responsive: true,
            scales: { y: { beginAtZero: true, ticks: { precision:0 } } },
            plugins: { legend: { display: false } }
          }
        });
      }

      if (document.getElementById('monthlyChart')) {
        new Chart(document.getElementById('monthlyChart'), {
          type: 'line',
          data: {
            labels: monthlyLabels,
            datasets: [{
              label: 'Completions',
              data: monthlyValues,
              borderColor: '#22c55e',
              backgroundColor: 'rgba(34,197,94,0.2)',
              tension: 0.25,
              fill: true
            }]
          },
          options: {
            responsive: true,
            plugins: { legend: { position: 'bottom' } },
            scales: { y: { beginAtZero: true, ticks: { precision:0 } } }
          }
        });
      }
    </script>
</x-app-layout>
