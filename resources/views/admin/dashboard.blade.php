<x-dashboard-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:items-center justify-between w-full gap-4">
            <div>
                <h2 class="font-bold text-2xl text-stone-900 tracking-tight">
                    Security Command Center
                </h2>
                <p class="text-stone-500 text-sm mt-1 flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse relative"><span class="absolute inline-flex h-full w-full rounded-full bg-emerald-500 opacity-75 animate-ping"></span></span>
                    System Monitoring Active • {{ now()->format('D, d M Y') }}
                </p>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('admin.logs.export') }}" class="bg-white hover:bg-stone-50 text-stone-600 px-4 py-2 rounded-lg text-sm font-medium border border-stone-200 transition-all flex items-center gap-2 shadow-sm relative group overflow-hidden">
                    <span class="absolute inset-0 w-full h-full -right-full bg-gradient-to-r from-transparent via-stone-100 to-transparent group-hover:animate-shimmer"></span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    Export Logs
                </a>
                <button class="bg-stone-900 hover:bg-stone-800 text-white px-4 py-2 rounded-lg text-sm font-medium transition-all shadow-sm flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                    System Config
                </button>
            </div>
        </div>
    </x-slot>

    <!-- Health Status Bar (Premium Detail) -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
        <div class="bg-white border border-stone-200 rounded-xl p-4 flex items-center gap-4 shadow-sm hover:shadow-md transition-shadow">
            <div class="p-2.5 bg-emerald-50 rounded-lg text-emerald-600">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
            </div>
            <div>
                <p class="text-xs font-medium text-stone-500 uppercase tracking-wider mb-0.5">Database</p>
                <p class="text-stone-900 font-semibold text-sm">Operational</p>
            </div>
        </div>
        <div class="bg-white border border-stone-200 rounded-xl p-4 flex items-center gap-4 shadow-sm hover:shadow-md transition-shadow">
            <div class="p-2.5 bg-indigo-50 rounded-lg text-indigo-600">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
            </div>
            <div>
                <p class="text-xs font-medium text-stone-500 uppercase tracking-wider mb-0.5">QR API</p>
                <p class="text-stone-900 font-semibold text-sm">99.9% Uptime</p>
            </div>
        </div>
        <div class="bg-white border border-stone-200 rounded-xl p-4 flex items-center gap-4 shadow-sm hover:shadow-md transition-shadow">
            <div class="p-2.5 bg-blue-50 rounded-lg text-blue-600">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 11c0 3.517-1.009 6.799-2.753 9.571m-3.44-4.514A9.01 9.01 0 0012 15c1.281 0 2.447.26 3.502.73m3.33 4.814A8.996 8.996 0 0112 21a8.996 8.996 0 01-6.832-3.186M12 11c0-2.405.67-4.653 1.844-6.571m-2.13 8.122A9.01 9.01 0 0112 11V5c0-1.105.261-2.15.732-3.074M12 11c3.517 0 6.799-1.009 9.571-2.753M16.486 4.562A8.996 8.996 0 0121 11a8.996 8.996 0 01-3.186 6.832"></path></svg>
            </div>
            <div>
                <p class="text-xs font-medium text-stone-500 uppercase tracking-wider mb-0.5">Audit Engine</p>
                <p class="text-stone-900 font-semibold text-sm">Synchronized</p>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6 mb-8">
        
        <!-- Visitors Today -->
        <div class="bg-white border border-stone-200 rounded-xl p-6 relative overflow-hidden group hover:border-stone-300 shadow-sm transition-all duration-300">
            <div class="flex items-start justify-between relative z-10">
                <div>
                    <p class="text-stone-500 text-sm font-medium mb-1">
                        Daily Visitors
                    </p>
                    <h3 class="text-3xl font-bold text-stone-900 tracking-tight" id="stat-daily-visitors">{{ $stats['daily_visitors'] }}</h3>
                </div>
                <div class="w-12 h-12 rounded-lg bg-indigo-50 flex items-center justify-center text-indigo-600 transition-all">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                </div>
            </div>
            <div class="mt-4 flex items-center text-sm">
                <span class="text-emerald-600 font-medium flex items-center gap-1">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"></path></svg>
                    24%
                </span>
                <span class="text-stone-500 ml-2">from last week</span>
            </div>
        </div>

        <!-- Pending Approvals -->
        <div class="bg-white border border-stone-200 rounded-xl p-6 relative overflow-hidden group hover:border-stone-300 shadow-sm transition-all duration-300">
            <div class="flex items-start justify-between relative z-10">
                <div>
                    <p class="text-stone-500 text-sm font-medium mb-1">
                        Pending Authorization
                    </p>
                    <h3 class="text-3xl font-bold text-stone-900 tracking-tight" id="stat-pending-approvals">{{ $stats['pending_authorizations'] }}</h3>
                </div>
                <div class="w-12 h-12 rounded-lg bg-orange-50 flex items-center justify-center text-orange-600 transition-all font-bold">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 11c0 3.517-1.009 6.799-2.753 9.571m-3.44-4.514A9.01 9.01 0 0012 15c1.281 0 2.447.26 3.502.73m3.33 4.814A8.996 8.996 0 0112 21a8.996 8.996 0 01-6.832-3.186M12 11c0-2.405.67-4.653 1.844-6.571m-2.13 8.122A9.01 9.01 0 0112 11V5c0-1.105.261-2.15.732-3.074M12 11c3.517 0 6.799-1.009 9.571-2.753M16.486 4.562A8.996 8.996 0 0121 11a8.996 8.996 0 01-3.186 6.832"></path></svg>
                </div>
            </div>
            <div class="mt-5">
                <div class="w-full bg-stone-100 rounded-full h-1.5 mb-2">
                    <div class="bg-orange-500 h-1.5 rounded-full" style="width: {{ $pendingVisitors->count() > 0 ? 100 : 0 }}%"></div>
                </div>
                <p class="text-xs text-stone-500 font-medium">Approval Queue: {{ $pendingVisitors->count() }} pending</p>
            </div>
        </div>

        <!-- System Alerts -->
        <div class="bg-white border border-stone-200 rounded-xl p-6 relative overflow-hidden group hover:border-stone-300 shadow-sm transition-all duration-300">
            <div class="flex items-start justify-between relative z-10">
                <div>
                    <p class="text-stone-500 text-sm font-medium mb-1">
                        Access Violations
                    </p>
                    <h3 class="text-3xl font-bold text-stone-900 tracking-tight" id="stat-violations">{{ $stats['access_violations'] }}</h3>
                </div>
                <div class="w-12 h-12 rounded-lg bg-red-50 flex items-center justify-center text-red-600 transition-all">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                </div>
            </div>
            <div class="mt-4 flex items-center text-sm font-medium text-red-600">
                Critical Alert (2)
            </div>
        </div>

        <!-- Security Guard Count -->
        <div class="bg-white border border-stone-200 rounded-xl p-6 relative overflow-hidden group hover:border-stone-300 shadow-sm transition-all duration-300">
            <div class="flex items-start justify-between relative z-10">
                <div>
                    <p class="text-stone-500 text-sm font-medium mb-1">
                        Active Personnel
                    </p>
                    <h3 class="text-3xl font-bold text-stone-900 tracking-tight" id="stat-active-personnel">{{ $stats['active_personnel'] }}</h3>
                </div>
                <div class="w-12 h-12 rounded-lg bg-blue-50 flex items-center justify-center text-blue-600 transition-all">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                </div>
            </div>
            <div class="mt-4 flex items-center text-sm text-stone-500 font-medium">
                All posts manned
            </div>
        </div>
    </div>

    <!-- Main Content Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 sm:gap-8">
        
        <!-- Left Column (Tables) -->
        <div class="lg:col-span-8 space-y-8">
            
            <!-- Pending Approvals - Modern Table -->
            <div class="bg-white rounded-xl border border-stone-200 overflow-hidden shadow-sm">
                <div class="p-6 border-b border-stone-100 flex justify-between items-center bg-white">
                    <div>
                        <h3 class="font-bold text-lg text-stone-900">Pending Authorizations</h3>
                        <p class="text-stone-500 text-xs mt-1">Review visitor requests for today</p>
                    </div>
                    <a href="{{ route('admin.visitors.index') }}" class="text-indigo-600 hover:text-indigo-700 px-4 py-2 rounded-lg text-sm font-medium border border-indigo-100 hover:bg-indigo-50 transition-all">View Full Queue</a>
                </div>
                <div class="overflow-x-auto p-0" id="pending-table-container">
                    @include('admin.partials.pending_table')
                </div>
            </div>

            <!-- System Logs Section -->
            <div class="bg-white rounded-xl border border-stone-200 p-6 shadow-sm" id="admin-audit-logs-container">
                @include('admin.partials.audit_logs')
            </div>

            <script>
                // Dynamic Polling for Real-time Audit Logs & Approvals
                function refreshAdminDashboard() {
                    fetch('{{ route("admin.dashboard.refresh") }}', {
                        headers: { 
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json'
                        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        // Update Statistics
                        if(data.stats) {
                            document.querySelector('#stat-daily-visitors').innerText = data.stats.daily_visitors;
                            document.querySelector('#stat-pending-approvals').innerText = data.stats.pending_authorizations;
                            document.querySelector('#stat-violations').innerText = data.stats.access_violations;
                            document.querySelector('#stat-active-personnel').innerText = data.stats.active_personnel;
                        }

                        // Update Audit Logs
                        if(data.logs_html) {
                            document.querySelector('#admin-audit-logs-container').innerHTML = data.logs_html;
                        }

                        // Update Pending Table
                        if(data.pending_html) {
                            document.querySelector('#pending-table-container').innerHTML = data.pending_html;
                        }

                        // Update Sync Time if element exists
                        const syncEl = document.querySelector('#last-sync-time');
                        if(syncEl && data.last_sync) {
                            syncEl.innerText = 'Sync: ' + data.last_sync;
                        }
                    })
                    .catch(err => console.error('Polling error:', err));
                }

                // Poll every 5 seconds for a more responsive feel
                setInterval(refreshAdminDashboard, 5000);
            </script>
        </div>

        <!-- Right Column (Status & Quick Control) -->
        <div class="lg:col-span-4 space-y-8">
            


            <!-- Activity Radar (Visual Element) -->
            <div class="bg-white rounded-xl border border-stone-200 p-6 shadow-sm">
                <h3 class="font-bold text-stone-900 text-lg mb-6">Access Trend</h3>
                <div class="h-48 flex items-end justify-between gap-2 px-1">
                    <!-- Dummy Chart Bars -->
                    <div class="w-full bg-stone-200 rounded-t-md h-[20%] group relative hover:bg-stone-300 transition-colors">
                        <div class="absolute -top-8 left-1/2 -translate-x-1/2 bg-stone-800 text-white text-[10px] font-medium px-2 py-1 rounded hidden group-hover:block">12</div>
                    </div>
                    <div class="w-full bg-indigo-500 rounded-t-md h-[60%] group relative hover:bg-indigo-600 transition-colors">
                         <div class="absolute -top-8 left-1/2 -translate-x-1/2 bg-stone-800 text-white text-[10px] font-medium px-2 py-1 rounded hidden group-hover:block">45</div>
                    </div>
                    <div class="w-full bg-indigo-600 rounded-t-md h-[40%] group relative hover:bg-indigo-700 transition-colors">
                         <div class="absolute -top-8 left-1/2 -translate-x-1/2 bg-stone-800 text-white text-[10px] font-medium px-2 py-1 rounded hidden group-hover:block">30</div>
                    </div>
                    <div class="w-full bg-indigo-400 rounded-t-md h-[85%] group relative hover:bg-indigo-500 transition-colors">
                         <div class="absolute -top-8 left-1/2 -translate-x-1/2 bg-stone-800 text-white text-[10px] font-medium px-2 py-1 rounded hidden group-hover:block">88</div>
                    </div>
                    <div class="w-full bg-indigo-300 rounded-t-md h-[55%] group relative hover:bg-indigo-400 transition-colors">
                         <div class="absolute -top-8 left-1/2 -translate-x-1/2 bg-stone-800 text-white text-[10px] font-medium px-2 py-1 rounded hidden group-hover:block">42</div>
                    </div>
                    <div class="w-full bg-stone-200 rounded-t-md h-[30%] group relative hover:bg-stone-300 transition-colors">
                         <div class="absolute -top-8 left-1/2 -translate-x-1/2 bg-stone-800 text-white text-[10px] font-medium px-2 py-1 rounded hidden group-hover:block">18</div>
                    </div>
                </div>
                <div class="flex justify-between mt-3 text-[10px] text-stone-500 font-semibold uppercase tracking-wider">
                    <span>Mon</span>
                    <span>Tue</span>
                    <span>Wed</span>
                    <span>Thu</span>
                    <span>Fri</span>
                    <span>Sat</span>
                </div>
            </div>

            <div class="bg-white rounded-xl border border-stone-200 p-6 shadow-sm">
                 <h3 class="font-bold text-stone-900 text-lg mb-4">Active Admins</h3>
                 <div class="space-y-4">
                    <div class="flex items-center gap-3">
                        <div class="relative">
                            <img src="https://ui-avatars.com/api/?name=Admin+Root&background=f5f5f4&color=1c1917" class="w-10 h-10 rounded-full border border-stone-200" alt="Root">
                            <div class="absolute bottom-0 right-0 w-3 h-3 bg-emerald-500 rounded-full border-2 border-white"></div>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-stone-900">Root Admin</p>
                            <p class="text-xs text-stone-500 font-medium">Superuser</p>
                        </div>
                    </div>
                 </div>
            </div>
        </div>
    </div>
</x-dashboard-layout>
