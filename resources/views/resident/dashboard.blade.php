<x-dashboard-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:items-center justify-between w-full gap-4">
            <div>
                <h2 class="font-bold text-2xl text-stone-900 tracking-tight">
                    Resident Access
                </h2>
                <p class="text-stone-500 text-sm mt-1 flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                    Apt: {{ auth()->user()->unit ?? 'N/A' }} • Authorized Resident
                </p>
            </div>
            <div class="flex items-center gap-4">
                <a href="{{ route('resident.visitors.create', ['type' => 'now']) }}" class="bg-stone-900 hover:bg-stone-800 text-white px-5 py-2.5 rounded-lg text-sm font-medium shadow-sm transition-all flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                    Register Visitor
                </a>
            </div>
        </div>
    </x-slot>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 sm:gap-8">
        
        <!-- Main Content Area -->
        <div class="lg:col-span-8 space-y-6 sm:space-y-8">
            
            <!-- Quick Actions Panel -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-6">
                 <a href="{{ route('resident.qrcode.show') }}" class="bg-white p-6 rounded-xl shadow-sm border border-stone-200 flex flex-col justify-between cursor-pointer hover:border-stone-300 transition-all group relative overflow-hidden block">
                    <div class="relative z-10">
                        <div class="w-10 h-10 rounded-lg bg-indigo-50 flex items-center justify-center text-indigo-600 mb-4 group-hover:bg-indigo-100 transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm14 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"></path></svg>
                        </div>
                        <h3 class="text-stone-900 text-lg font-bold tracking-tight">My Access Passes</h3>
                        <p class="text-stone-500 text-sm mt-1">View entry & exit QR tokens</p>
                    </div>
                </a>
                 <a href="{{ route('resident.visitors.create', ['type' => 'pre']) }}" class="bg-white p-6 rounded-xl border border-stone-200 shadow-sm flex flex-col justify-between cursor-pointer hover:border-stone-300 transition-all group overflow-hidden block">
                    <div>
                        <div class="w-10 h-10 rounded-lg bg-emerald-50 flex items-center justify-center text-emerald-600 mb-4 group-hover:bg-emerald-100 transition-colors">
                             <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2-2v12a2 2 0 00-2 2z"></path></svg>
                        </div>
                        <h3 class="text-stone-900 text-lg font-bold tracking-tight">Pre-register Visitor</h3>
                        <p class="text-stone-500 text-sm mt-1">Schedule & get QR for guests</p>
                    </div>
                </a>
            </div>

            <!-- Active & Pending Passes -->
            <div class="bg-white rounded-xl border border-stone-200 overflow-hidden shadow-sm">
                 <div class="p-6 border-b border-stone-100 flex justify-between items-center bg-white">
                    <h3 class="font-bold text-lg text-stone-900">Current Visitors</h3>
                    <span class="text-stone-500 text-[10px] font-semibold uppercase tracking-widest bg-stone-100 px-2 py-1 rounded">Gate Status: Online</span>
                </div>
                
                <div class="p-6 grid grid-cols-1 gap-4">
                    @forelse($visitors as $visitor)
                        @if($visitor->status === 'active' || $visitor->status === 'on-site' || $visitor->status === 'pending')
                            <div class="bg-white border {{ ($visitor->status === 'active' || $visitor->status === 'on-site') ? 'border-emerald-200 shadow-emerald-50/50' : 'border-stone-200' }} rounded-xl p-5 flex flex-col md:flex-row items-start md:items-center justify-between gap-4 relative group hover:shadow-md transition-all shadow-sm">
                                <div class="flex items-center gap-4 relative z-10">
                                    <div class="w-12 h-12 rounded-full {{ ($visitor->status === 'active' || $visitor->status === 'on-site') ? 'bg-emerald-50 text-emerald-600' : 'bg-stone-50 text-stone-400' }} flex items-center justify-center">
                                        @if($visitor->status === 'active' || $visitor->status === 'on-site')
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                        @else
                                            <svg class="w-6 h-6 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                        @endif
                                    </div>
                                    <div>
                                        <p class="text-stone-900 font-bold flex items-center gap-2">
                                            {{ $visitor->name }} 
                                            @if($visitor->status === 'active')
                                                <span class="bg-emerald-100 text-emerald-700 text-[10px] font-bold px-2 py-0.5 rounded-full uppercase tracking-wider border border-emerald-200">Wait Entry</span>
                                            @elseif($visitor->status === 'on-site')
                                                <span class="bg-indigo-100 text-indigo-700 text-[10px] font-bold px-2 py-0.5 rounded-full uppercase tracking-wider border border-indigo-200">On-Site</span>
                                            @else
                                                <span class="bg-orange-100 text-orange-700 text-[10px] font-bold px-2 py-0.5 rounded-full uppercase tracking-wider border border-orange-200">Pending</span>
                                            @endif
                                        </p>
                                        <p class="text-stone-500 text-xs mt-0.5">
                                            @if(($visitor->status === 'active' || $visitor->status === 'on-site'))
                                                Dual QR tokens available
                                            @else
                                                Awaiting admin authorization
                                            @endif
                                        </p>
                                    </div>
                                </div>
                                <div class="w-full md:w-auto flex gap-2">
                                    @if($visitor->status === 'active' || $visitor->status === 'on-site')
                                        <a href="{{ route('resident.qrcode.show') }}#visitor-{{ $visitor->id }}" class="w-full md:w-auto px-4 py-2 bg-stone-900 text-white rounded-lg text-sm font-medium transition-all hover:bg-stone-800 shadow-sm flex items-center justify-center gap-2">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm14 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"></path></svg>
                                            View QR Tokens
                                        </a>
                                    @else
                                        <button disabled class="w-full md:w-auto px-4 py-2 bg-stone-100 text-stone-400 rounded-lg text-sm font-medium border border-stone-200 cursor-not-allowed">Processing</button>
                                    @endif
                                </div>
                            </div>
                        @endif
                    @empty
                        <div class="py-12 border border-dashed border-stone-200 rounded-xl flex flex-col items-center justify-center text-center">
                            <div class="w-12 h-12 bg-stone-50 rounded-full flex items-center justify-center text-stone-300 mb-3">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            </div>
                            <p class="text-stone-500 text-sm">No active or pending guest permissions.</p>
                        </div>
                    @endforelse
                </div>
            </div>

             <!-- Past Logs Table (Access History) -->
             <div class="bg-white rounded-xl border border-stone-200 overflow-hidden shadow-sm" id="access-history-container">
                <div class="p-6 border-b border-stone-100 flex justify-between items-center bg-white">
                    <h3 class="text-lg font-bold text-stone-900">Live Access History</h3>
                    <span class="text-[10px] font-bold text-stone-400 uppercase tracking-widest bg-stone-50 px-2 py-1 rounded">Real-time Feed</span>
                </div>
                <div class="overflow-x-auto p-0 border-t border-stone-100">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="text-xs font-semibold text-stone-500 uppercase bg-stone-50/50 border-b border-stone-100">
                                <th class="px-6 py-4">Visitor</th>
                                <th class="px-6 py-4">Event Type</th>
                                <th class="px-6 py-4 text-right">Verification Time</th>
                            </tr>
                        </thead>
                        <tbody class="text-sm">
                            @forelse($history as $log)
                                <tr class="hover:bg-stone-50/80 transition-all border-b border-stone-50 animate-in fade-in slide-in-from-left-4 duration-500">
                                    <td class="px-6 py-4">
                                        <p class="text-stone-900 font-medium">{{ $log->visitor->name }}</p>
                                        <p class="text-stone-500 text-[10px] font-bold uppercase mt-0.5">{{ $log->visitor->vehicle_plate ?? 'On Foot' }}</p>
                                    </td>
                                    <td class="px-6 py-4">
                                        @if($log->type === 'check-in')
                                            <span class="inline-flex items-center gap-1.5 text-emerald-600 font-bold tracking-wider text-[10px] px-2 py-1 bg-emerald-50 rounded-lg border border-emerald-100">
                                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                                                CHECKED IN
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1.5 text-indigo-600 font-bold tracking-wider text-[10px] px-2 py-1 bg-indigo-50 rounded-lg border border-indigo-100">
                                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-6 0v-1m6 0H9"></path></svg>
                                                CHECKED OUT
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 text-right">
                                        <p class="text-stone-600 font-medium">{{ $log->verified_at->format('M d, H:i:s') }}</p>
                                        <p class="text-stone-400 text-[10px] uppercase font-bold tracking-tighter">{{ $log->verified_at->diffForHumans() }}</p>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="px-6 py-12 text-center text-stone-400 italic">
                                        No entry or exit logs recorded today.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <script>
                // Dynamic Polling for Real-time Access History
                function checkForNewAccess() {
                    fetch('{{ route("resident.dashboard") }}', {
                        headers: { 'X-Requested-With': 'XMLHttpRequest' }
                    })
                    .then(response => response.text())
                    .then(html => {
                        const parser = new DOMParser();
                        const doc = parser.parseFromString(html, 'text/html');
                        
                        // Update History Table
                        const newHistory = doc.querySelector('#access-history-container').innerHTML;
                        const currentHistory = document.querySelector('#access-history-container').innerHTML;
                        if (newHistory !== currentHistory) {
                            document.querySelector('#access-history-container').innerHTML = newHistory;
                        }

                        // Update Guest Permissions list
                        const newPermissions = doc.querySelector('.p-6.grid.grid-cols-1.gap-4').innerHTML;
                        const currentPermissions = document.querySelector('.p-6.grid.grid-cols-1.gap-4').innerHTML;
                        if (newPermissions !== currentPermissions) {
                             document.querySelector('.p-6.grid.grid-cols-1.gap-4').innerHTML = newPermissions;
                        }
                    })
                    .catch(err => console.error('Polling error:', err));
                }

                // Check every 10 seconds for real-time vibe
                setInterval(checkForNewAccess, 10000);
            </script>
        </div>

        <!-- Right Sidebar -->
        <div class="lg:col-span-4 space-y-8">
            <div class="bg-white rounded-xl border border-stone-200 p-6 shadow-sm">
                <h3 class="font-bold text-stone-900 text-lg mb-4 flex items-center justify-between">
                    System Information
                </h3>
                
                <div class="space-y-4">
                    <div class="p-4 bg-indigo-50/50 rounded-lg border border-indigo-100 relative overflow-hidden text-sm">
                        <p class="font-bold text-indigo-900 mb-1">Dual QR Protocol</p>
                        <p class="text-indigo-700/80 leading-relaxed">Each visitor now receives two tokens. Provide the <strong>Entry QR</strong> at the gate, and keep the <strong>Exit QR</strong> for departure.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-dashboard-layout>
