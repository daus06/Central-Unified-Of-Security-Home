<div class="flex items-center justify-between mb-6 border-b border-stone-100 pb-4">
    <h3 class="font-bold text-stone-900 text-lg flex items-center gap-2">
        <svg class="w-5 h-5 text-stone-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
        Security Audit Logs
    </h3>
    <div class="flex gap-2">
        <span class="px-2.5 py-1 bg-stone-100 text-stone-600 text-[10px] font-bold uppercase tracking-widest rounded-md border border-stone-200" id="last-sync-time">Sync: {{ now()->format('H:i:s') }}</span>
        <span class="px-2.5 py-1 bg-stone-100 text-stone-600 text-[10px] font-bold uppercase tracking-widest rounded-md border border-stone-200">Live Feed</span>
    </div>
</div>

<div class="space-y-3">
    @forelse($accessLogs as $log)
        <div class="p-4 bg-white rounded-lg flex items-center justify-between border border-stone-100 hover:border-stone-200 transition-colors shadow-sm animate-in fade-in slide-in-from-left-4 duration-500">
            <div class="flex items-center gap-4">
                @if($log->type === 'check-in')
                    <div class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></div>
                @else
                    <div class="w-2 h-2 rounded-full bg-indigo-500"></div>
                @endif
                
                <div>
                    <p class="text-sm font-semibold text-stone-900">
                        {{ $log->type === 'check-in' ? 'ENTRY_AUTHORIZED' : 'EXIT_LOGGED' }}
                    </p>
                    <p class="text-xs text-stone-500 mt-0.5">
                        Visitor <span class="font-bold text-stone-700">{{ $log->visitor?->name ?? 'Unknown Visitor' }}</span> 
                        {{ $log->type === 'check-in' ? 'entered' : 'departed' }} the premises. (Host: {{ $log->visitor?->host?->name ?? 'Unknown' }})
                    </p>
                </div>
            </div>
            <span class="text-stone-400 text-[10px] font-mono font-medium whitespace-nowrap ml-4">
                {{ $log->verified_at?->format('H:i:s') ?? '00:00:00' }}
            </span>
        </div>
    @empty
        <div class="p-8 text-center text-stone-400 italic text-sm">
            <p>No recent access logs recorded yet.</p>
        </div>
    @endforelse
</div>
