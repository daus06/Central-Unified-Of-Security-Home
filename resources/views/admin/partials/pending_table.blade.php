<table class="w-full text-left border-collapse">
    <thead>
        <tr class="text-xs font-semibold text-stone-500 uppercase bg-stone-50/50 border-b border-stone-100">
            <th class="px-6 py-4">Identity</th>
            <th class="px-6 py-4">Destination</th>
            <th class="px-6 py-4">Scheduled</th>
            <th class="px-6 py-4 text-right">Decision</th>
        </tr>
    </thead>
    <tbody class="text-sm">
        @forelse($pendingVisitors as $visitor)
            <tr class="group hover:bg-stone-50/80 transition-all border-b border-stone-50">
                <td class="px-6 py-4">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-700 font-semibold">
                            {{ substr($visitor->name, 0, 2) }}
                        </div>
                        <div>
                            <p class="text-stone-900 font-medium">{{ $visitor->name }}</p>
                            <p class="text-stone-500 text-xs mt-0.5">IC: {{ $visitor->ic_number }}</p>
                        </div>
                    </div>
                </td>
                <td class="px-6 py-4">
                    <p class="text-stone-900 font-semibold">{{ $visitor->host?->name ?? 'Unknown Host' }}</p>
                    <div class="flex items-center gap-1.5 mt-1">
                        <span class="px-1.5 py-0.5 bg-stone-100 text-stone-600 rounded text-[10px] font-bold uppercase tracking-wider border border-stone-200">
                            Unit {{ $visitor->host?->unit ?? 'N/A' }}
                        </span>
                        <span class="text-stone-400 text-[10px] uppercase font-bold tracking-widest">• Host</span>
                    </div>
                </td>
                <td class="px-6 py-4">
                    <p class="text-stone-900 font-medium text-sm">{{ $visitor->scheduled_at ? $visitor->scheduled_at->format('H:i A') : 'N/A' }}</p>
                    <p class="text-stone-500 text-xs mt-0.5">{{ $visitor->scheduled_at ? $visitor->scheduled_at->format('d M Y') : 'Immediate' }}</p>
                </td>
                <td class="px-6 py-4 text-right">
                    <div class="flex items-center justify-end gap-2">
                        <form action="{{ route('admin.visitors.approve', $visitor) }}" method="POST">
                            @csrf
                            <button type="submit" class="p-2 bg-emerald-50 text-emerald-600 rounded-lg hover:bg-emerald-100 transition-all font-medium text-xs flex items-center gap-1">
                                Approve
                            </button>
                        </form>
                        <form action="{{ route('admin.visitors.deny', $visitor) }}" method="POST">
                            @csrf
                            <button type="submit" class="p-2 bg-red-50 text-red-600 rounded-lg hover:bg-red-100 transition-all font-medium text-xs flex items-center gap-1 shadow-sm">
                                Deny
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="4" class="px-6 py-12 text-center text-stone-500">
                    <div class="flex flex-col items-center">
                        <svg class="w-10 h-10 text-stone-200 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <p>No pending authorizations at the moment.</p>
                    </div>
                </td>
            </tr>
        @endforelse
    </tbody>
</table>
