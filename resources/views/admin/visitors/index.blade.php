<x-dashboard-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:items-center justify-between w-full gap-4">
            <div>
                <nav class="flex mb-2" aria-label="Breadcrumb">
                    <ol class="inline-flex items-center space-x-1 md:space-x-3">
                        <li class="inline-flex items-center">
                            <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center text-sm font-medium text-stone-500 hover:text-stone-900">
                                <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20"><path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"></path></svg>
                                Command Center
                            </a>
                        </li>
                        <li aria-current="page">
                            <div class="flex items-center">
                                <svg class="w-6 h-6 text-stone-300" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path></svg>
                                <span class="ml-1 text-sm font-medium text-stone-900 md:ml-2">Full Visitor Queue</span>
                            </div>
                        </li>
                    </ol>
                </nav>
                <h2 class="font-bold text-2xl text-stone-900 tracking-tight">
                    Visitor Management
                </h2>
                <p class="text-stone-500 text-sm mt-1">
                    Complete history of all visitor access requests
                </p>
            </div>
        </div>
    </x-slot>

    <div class="bg-white rounded-xl border border-stone-200 overflow-hidden shadow-sm">
        <div class="p-6 border-b border-stone-100 flex flex-col sm:flex-row justify-between items-start sm:items-center bg-white gap-4">
            <div>
                <h3 class="font-bold text-lg text-stone-900">All Visitors</h3>
                <p class="text-stone-500 text-xs mt-1">Showing {{ $visitors->firstItem() ?? 0 }} to {{ $visitors->lastItem() ?? 0 }} of {{ $visitors->total() }} records</p>
            </div>
            <div class="flex items-center gap-2 w-full sm:w-auto">
                <div class="relative w-full sm:w-64">
                    <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-stone-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </span>
                    <input type="text" placeholder="Search visitors..." class="w-full pl-10 pr-4 py-2 bg-stone-50 border border-stone-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all">
                </div>
            </div>
        </div>

        <div class="overflow-x-auto p-0">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="text-xs font-semibold text-stone-500 uppercase bg-stone-50/50 border-b border-stone-100">
                        <th class="px-6 py-4">Identity</th>
                        <th class="px-6 py-4">Destination</th>
                        <th class="px-6 py-4">Date & Time</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4 text-right">Decision</th>
                    </tr>
                </thead>
                <tbody class="text-sm">
                    @forelse($visitors as $visitor)
                        <tr class="group hover:bg-stone-50/80 transition-all border-b border-stone-50">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-700 font-semibold shadow-sm">
                                        {{ substr($visitor->name, 0, 2) }}
                                    </div>
                                    <div>
                                        <p class="text-stone-900 font-medium">{{ $visitor->name }}</p>
                                        <p class="text-stone-500 text-xs mt-0.5">IC: {{ $visitor->ic_number }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <p class="text-stone-900 font-semibold">{{ $visitor->host->name }}</p>
                                <div class="flex items-center gap-1.5 mt-1">
                                    <span class="px-1.5 py-0.5 bg-stone-100 text-stone-600 rounded text-[10px] font-bold uppercase tracking-wider border border-stone-200">
                                        Unit {{ $visitor->host->unit ?? 'N/A' }}
                                    </span>
                                    <span class="text-stone-400 text-[10px] uppercase font-bold tracking-widest">• Host</span>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <p class="text-stone-900 font-medium text-sm">{{ $visitor->scheduled_at ? $visitor->scheduled_at->format('H:i A') : 'N/A' }}</p>
                                <p class="text-stone-500 text-xs mt-0.5">{{ $visitor->scheduled_at ? $visitor->scheduled_at->format('d M Y') : 'Immediate' }}</p>
                            </td>
                            <td class="px-6 py-4">
                                @if($visitor->status === 'pending')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-orange-100 text-orange-800 border border-orange-200">
                                        Pending
                                    </span>
                                @elseif($visitor->status === 'active')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-emerald-100 text-emerald-800 border border-emerald-200">
                                        Approved
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-stone-100 text-stone-800 border border-stone-200 uppercase tracking-tighter">
                                        {{ $visitor->status }}
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    @if($visitor->status === 'pending')
                                        <form action="{{ route('admin.visitors.approve', $visitor) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="p-2 bg-emerald-50 text-emerald-600 rounded-lg hover:bg-emerald-100 transition-all font-medium text-xs flex items-center gap-1 shadow-sm">
                                                Approve
                                            </button>
                                        </form>
                                        <form action="{{ route('admin.visitors.deny', $visitor) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="p-2 bg-red-50 text-red-600 rounded-lg hover:bg-red-100 transition-all font-medium text-xs flex items-center gap-1 shadow-sm">
                                                Deny
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-stone-400 italic text-xs">Processed</span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-20 text-center text-stone-500">
                                <div class="flex flex-col items-center">
                                    <svg class="w-12 h-12 text-stone-200 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    <p class="text-lg font-medium text-stone-400">No visitor records found.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($visitors->hasPages())
            <div class="px-6 py-4 bg-stone-50 border-t border-stone-100">
                {{ $visitors->links() }}
            </div>
        @endif
    </div>
</x-dashboard-layout>
