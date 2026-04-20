<x-dashboard-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between w-full">
            <div>
                <h2 class="font-bold text-2xl text-stone-900 tracking-tight">
                    My Access Passes
                </h2>
                <p class="text-stone-500 text-sm mt-1">
                    Manage your time-limited Entry and unlimited Exit QR codes.
                </p>
            </div>
            <a href="{{ route('resident.dashboard') }}" class="text-sm font-medium text-stone-500 hover:text-stone-900 flex items-center gap-1 transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                Back
            </a>
        </div>
    </x-slot>

    <div class="max-w-5xl mx-auto py-4 space-y-6">
        @if (session('success'))
            <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-lg relative" role="alert">
                <span class="block sm:inline">{{ session('success') }}</span>
            </div>
        @endif

        @forelse($visitors as $visitor)
            <div id="visitor-{{ $visitor->id }}" class="bg-white rounded-2xl border border-stone-200 shadow-sm overflow-hidden flex flex-col p-6 sm:p-8 gap-8 transition-all hover:border-stone-300">
                
                <div class="flex flex-col md:flex-row gap-8 items-start">
                    <!-- Right Section: Details & Actions (Moved to left for better hierarchy) -->
                    <div class="flex-1 w-full flex flex-col justify-between self-stretch">
                        <div>
                            <div class="flex flex-col md:flex-row md:items-center justify-between gap-2 mb-4">
                                <div>
                                    <h3 class="text-2xl font-bold text-stone-900 leading-tight">{{ $visitor->name }}</h3>
                                    <p class="text-stone-500 text-sm font-medium mt-0.5 flex items-center gap-1">
                                        IC: {{ $visitor->ic_number }}
                                        @if($visitor->vehicle_plate)
                                            <span class="mx-1 opacity-30">•</span>
                                            <span class="text-indigo-600 font-bold tracking-tight">{{ $visitor->vehicle_plate }}</span>
                                        @endif
                                    </p>
                                </div>
                                <div class="flex gap-2">
                                    @if($visitor->status === 'active')
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800 border border-emerald-200 uppercase tracking-widest">Awaits Entry</span>
                                    @elseif($visitor->status === 'on-site')
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-indigo-100 text-indigo-800 border border-indigo-200 uppercase tracking-widest animate-pulse">On-Site Now</span>
                                    @elseif($visitor->status === 'pending')
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-orange-100 text-orange-800 border border-orange-200 uppercase tracking-widest shadow-sm">Waiting Approval</span>
                                    @else
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-stone-100 text-stone-600 border border-stone-200 uppercase tracking-widest">{{ $visitor->status }}</span>
                                    @endif
                                </div>
                            </div>

                            <div class="grid grid-cols-2 gap-4 py-4 border-t border-stone-100 mt-2">
                                <div>
                                    <p class="text-[10px] font-bold text-stone-400 uppercase tracking-wider">Pass Type</p>
                                    <p class="text-sm font-semibold text-stone-700">Visitor Pass</p>
                                </div>
                                 <div>
                                    <p class="text-[10px] font-bold text-stone-400 uppercase tracking-wider">Approved On</p>
                                    <p class="text-sm font-semibold text-stone-700">{{ $visitor->updated_at->format('d M, H:i') }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Left Section: Dual QRs -->
                    <div class="flex flex-wrap gap-4 justify-center md:justify-end w-full md:w-auto">
                        @php
                            $checkInQr = $visitor->qrCodes->where('type', 'check-in')->first();
                            $checkOutQr = $visitor->qrCodes->where('type', 'check-out')->first();
                        @endphp

                        @if($visitor->status === 'active' || $visitor->status === 'on-site')
                            <!-- Check-In QR -->
                            <div class="flex flex-col items-center gap-2 p-4 rounded-3xl bg-stone-50 border {{ $visitor->status === 'active' ? 'border-emerald-200 shadow-md ring-2 ring-emerald-500/10' : 'border-stone-100 opacity-50' }} transition-all">
                                <span class="text-[10px] font-bold uppercase tracking-widest {{ $visitor->status === 'active' ? 'text-emerald-600' : 'text-stone-400' }}">1. Entry Scanner</span>
                                <div class="bg-white p-2 rounded-xl shadow-sm border border-stone-100">
                                    @if($checkInQr && $checkInQr->status === 'active' && $checkInQr->expires_at > now())
                                        {!! SimpleSoftwareIO\QrCode\Facades\QrCode::size(120)->generate($checkInQr->token) !!}
                                    @else
                                        <div class="w-[120px] h-[120px] flex items-center justify-center text-stone-300">
                                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"></path></svg>
                                        </div>
                                    @endif
                                </div>
                                @if($checkInQr && $checkInQr->status === 'active' && $checkInQr->expires_at > now())
                                    @if($visitor->scheduled_at && $visitor->scheduled_at->isFuture() && !$visitor->scheduled_at->isToday())
                                        <div class="mt-1">
                                            <p class="text-[10px] font-mono font-bold text-stone-400 uppercase tracking-widest text-center shadow-sm px-2 py-0.5 rounded-md bg-stone-100/50">Starts {{ $visitor->scheduled_at->format('d M') }}</p>
                                        </div>
                                    @else
                                        <div x-data="countdownTimer('{{ $checkInQr->expires_at->toIso8601String() }}')" class="mt-1">
                                            <p class="text-[10px] font-mono font-bold text-indigo-600 tracking-tighter">EXP: <span x-text="hours">00</span>:<span x-text="minutes">00</span>:<span x-text="seconds">00</span></p>
                                        </div>
                                    @endif
                                @else
                                    <span class="text-[10px] font-bold text-stone-400 uppercase tracking-tighter">INVALID</span>
                                @endif
                            </div>

                            <!-- Check-Out QR -->
                            <div class="flex flex-col items-center gap-2 p-4 rounded-3xl bg-stone-50 border {{ $visitor->status === 'on-site' ? 'border-indigo-200 shadow-md ring-2 ring-indigo-500/10' : 'border-stone-100 opacity-50' }} transition-all">
                                <span class="text-[10px] font-bold uppercase tracking-widest {{ $visitor->status === 'on-site' ? 'text-indigo-600' : 'text-stone-400' }}">2. Exit Scanner</span>
                                <div class="bg-white p-2 rounded-xl shadow-sm border border-stone-100">
                                    @if($checkOutQr && $checkOutQr->status === 'active')
                                        {!! SimpleSoftwareIO\QrCode\Facades\QrCode::size(120)->generate($checkOutQr->token) !!}
                                    @else
                                        <div class="w-[120px] h-[120px] flex items-center justify-center text-stone-300">
                                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                        </div>
                                    @endif
                                </div>
                                <span class="text-[10px] font-bold text-stone-400 uppercase tracking-tighter">NO TIME LIMIT</span>
                            </div>
                        @elseif($visitor->status === 'pending')
                             <div class="w-32 h-32 rounded-3xl bg-orange-50 border border-orange-100 flex flex-col items-center justify-center text-orange-400 relative">
                                <svg class="w-8 h-8 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                <p class="text-[8px] font-bold uppercase mt-2 tracking-widest">Pending</p>
                            </div>
                        @else
                            <div class="w-32 h-32 rounded-3xl bg-stone-100 border border-stone-200 flex flex-col items-center justify-center text-stone-400">
                                <svg class="w-8 h-8 opacity-30" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M5 13l4 4L19 7"></path></svg>
                                <p class="text-[8px] font-bold uppercase mt-2 tracking-widest">{{ $visitor->status }}</p>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Manual Entry Text Fallback -->
                @if(($visitor->status === 'active' || $visitor->status === 'on-site'))
                    <div class="mt-4 pt-4 border-t border-stone-100 flex flex-wrap gap-4 text-[10px] font-mono text-stone-400">
                        @if($checkInQr && $checkInQr->status === 'active') <div>ENTRY TOKEN: <span class="text-stone-600 font-bold">{{ $checkInQr->token }}</span></div> @endif
                        @if($checkOutQr && $checkOutQr->status === 'active') <div>EXIT TOKEN: <span class="text-stone-600 font-bold">{{ $checkOutQr->token }}</span></div> @endif
                    </div>
                @endif
            </div>
        @empty
            <div class="bg-white rounded-2xl border border-dashed border-stone-300 p-12 text-center">
                <div class="w-16 h-16 bg-stone-50 rounded-full flex items-center justify-center text-stone-300 mx-auto mb-4">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <h3 class="text-lg font-bold text-stone-900 mb-2">No Access Passes Yet</h3>
                <p class="text-stone-500 mb-6 max-w-xs mx-auto text-sm">You haven't registered any visitors. Start by creating a new temporary pass.</p>
                <a href="{{ route('resident.visitors.create') }}" class="inline-flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2.5 px-6 rounded-xl transition-all shadow-md shadow-indigo-200">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                    Register Visitor
                </a>
            </div>
        @endforelse

        <div class="text-center py-6">
            <p class="text-stone-400 text-xs">Need help? Contact the security concierge or property management.</p>
        </div>
    </div>

    <script>
        function countdownTimer(expiryString) {
            return {
                expiryTime: new Date(expiryString).getTime(),
                now: new Date().getTime(),
                hours: '00',
                minutes: '00',
                seconds: '00',
                init() {
                    this.updateTime();
                    setInterval(() => { this.updateTime(); }, 1000);
                },
                updateTime() {
                    this.now = new Date().getTime();
                    let distance = this.expiryTime - this.now;
                    if (distance <= 0) {
                        this.hours = '00'; this.minutes = '00'; this.seconds = '00';
                        return;
                    }
                    let h = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                    let m = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
                    let s = Math.floor((distance % (1000 * 60)) / 1000);
                    this.hours = h.toString().padStart(2, '0');
                    this.minutes = m.toString().padStart(2, '0');
                    this.seconds = s.toString().padStart(2, '0');
                }
            }
        }
    </script>
</x-dashboard-layout>
