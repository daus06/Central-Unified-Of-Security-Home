<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Visitor Pass - {{ $visitor->name }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .glass { background: rgba(255, 255, 255, 0.8); backdrop-filter: blur(12px); border: 1px solid rgba(255, 255, 255, 0.3); }
        .bg-mesh { 
            background-color: #f8fafc;
            background-image: radial-gradient(at 0% 0%, hsla(215,98%,61%,0.07) 0, transparent 50%), 
                              radial-gradient(at 50% 0%, hsla(250,91%,60%,0.05) 0, transparent 50%), 
                              radial-gradient(at 100% 0%, hsla(215,98%,61%,0.07) 0, transparent 50%);
        }
    </style>
</head>
<body class="bg-mesh min-h-screen text-slate-900 pb-12">
    <div class="max-w-md mx-auto px-4 pt-12">
        <!-- Header -->
        <div class="text-center mb-8">
            <div class="inline-flex items-center gap-2 bg-white px-4 py-2 rounded-full shadow-sm border border-slate-200 mb-4">
                <div class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></div>
                <span class="text-xs font-bold tracking-widest text-slate-500 uppercase">Verification Passed</span>
            </div>
            <h1 class="text-3xl font-extrabold tracking-tight text-slate-900">Official Pass</h1>
            <p class="text-slate-500 mt-1 font-medium">Central Security System</p>
        </div>

        <!-- Pass Card -->
        <div class="bg-white rounded-[2.5rem] shadow-2xl shadow-slate-200/50 border border-white overflow-hidden">
            <!-- Profile Section -->
            <div class="bg-slate-900 p-8 text-center relative overflow-hidden">
                <div class="absolute inset-0 opacity-10">
                    <svg class="w-full h-full" viewBox="0 0 100 100" preserveAspectRatio="none">
                        <path d="M0 100 L100 0 L100 100 Z" fill="white"></path>
                    </svg>
                </div>
                <div class="relative z-10">
                    <div class="w-16 h-16 bg-white/20 rounded-full flex items-center justify-center mx-auto mb-4 backdrop-blur-md">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                    </div>
                    <h2 class="text-2xl font-bold text-white tracking-tight">{{ $visitor->name }}</h2>
                    <p class="text-slate-400 text-sm font-medium mt-1 uppercase tracking-widest">Authorized Visitor</p>
                </div>
            </div>

            <!-- Details Section -->
            <div class="p-8 space-y-8">
                <div class="grid grid-cols-2 gap-6">
                    <div>
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">Vehicle Plate</p>
                        <p class="text-sm font-bold text-slate-800">{{ $visitor->vehicle_plate ?: 'N/A' }}</p>
                    </div>
                    <div>
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">Host/Unit</p>
                        <p class="text-sm font-bold text-slate-800">{{ optional($visitor->host)->name ?: 'System' }} {{ optional($visitor->host)->unit ? '(#' . $visitor->host->unit . ')' : '' }}</p>
                    </div>
                </div>

                <!-- QR Section -->
                <div class="space-y-6">
                    @php
                        $checkInQr = $visitor->qrCodes->where('type', 'check-in')->first();
                        $checkOutQr = $visitor->qrCodes->where('type', 'check-out')->first();
                    @endphp

                    <!-- Entry QR -->
                    <div class="p-6 rounded-3xl {{ $visitor->status === 'active' ? 'bg-emerald-50 border-emerald-100 ring-4 ring-emerald-500/5' : 'bg-slate-50 border-slate-100 opacity-50' }} border-2 flex flex-col items-center transition-all">
                        <span class="text-[10px] font-extrabold uppercase tracking-[0.2em] {{ $visitor->status === 'active' ? 'text-emerald-700' : 'text-slate-400' }} mb-4">1. Entry Scanner</span>
                        <div class="bg-white p-4 rounded-3xl shadow-sm border border-slate-100">
                            @if($checkInQr && $checkInQr->status === 'active' && $checkInQr->expires_at > now())
                                {!! SimpleSoftwareIO\QrCode\Facades\QrCode::size(160)->generate($checkInQr->token) !!}
                            @else
                                <div class="w-40 h-40 flex items-center justify-center text-slate-300">
                                    <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"></path></svg>
                                </div>
                            @endif
                        </div>
                        @if($checkInQr && $checkInQr->status === 'active' && $checkInQr->expires_at > now())
                           <div x-data="countdownTimer('{{ $checkInQr->expires_at->toIso8601String() }}')" class="mt-4 bg-white px-4 py-1.5 rounded-full border border-emerald-200 shadow-sm">
                                <p class="text-[11px] font-bold text-emerald-700 tracking-tight">Expires in <span x-text="hours">00</span>:<span x-text="minutes">00</span>:<span x-text="seconds">00</span></p>
                           </div>
                        @else
                            <span class="mt-4 text-[11px] font-bold text-slate-400 uppercase tracking-widest">Invalid or Used</span>
                        @endif
                    </div>

                    <!-- Exit QR -->
                    <div class="p-6 rounded-3xl {{ $visitor->status === 'on-site' ? 'bg-indigo-50 border-indigo-100 ring-4 ring-indigo-500/5' : 'bg-slate-50 border-slate-100 opacity-50' }} border-2 flex flex-col items-center transition-all">
                        <span class="text-[10px] font-extrabold uppercase tracking-[0.2em] {{ $visitor->status === 'on-site' ? 'text-indigo-700' : 'text-slate-400' }} mb-4">2. Exit Scanner</span>
                        <div class="bg-white p-4 rounded-3xl shadow-sm border border-slate-100">
                            @if($checkOutQr && $checkOutQr->status === 'active')
                                {!! SimpleSoftwareIO\QrCode\Facades\QrCode::size(160)->generate($checkOutQr->token) !!}
                            @else
                                <div class="w-40 h-40 flex items-center justify-center text-slate-300">
                                    <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                </div>
                            @endif
                        </div>
                        <span class="mt-4 text-[11px] font-bold text-slate-400 uppercase tracking-widest">Checkout Active</span>
                    </div>
                </div>
            </div>

            <!-- Footer Section -->
            <div class="p-6 bg-slate-50 border-t border-slate-100 text-center">
                <p class="text-[10px] text-slate-400 font-medium px-4">This is a security document. Please present this screen to the guard-house scanner upon arrival.</p>
            </div>
        </div>

        <!-- Action Helper -->
        <div class="mt-8 space-y-4" x-data="shareManager('{{ $passUrl }}', 'Visitor Pass for {{ $visitor->name }}')">
            <!-- Main Share Grid -->
            <div class="grid grid-cols-2 gap-3">
                <!-- WhatsApp Share -->
                <a :href="'https://wa.me/?text=' + encodeURIComponent('Hi, here is your Central Security Visitor Pass for ' + '{{ $visitor->name }}' + ': ' + passUrl)" 
                   target="_blank"
                   class="flex items-center justify-center gap-2 bg-emerald-500 hover:bg-emerald-600 text-white font-bold py-3 px-4 rounded-2xl transition-all shadow-lg shadow-emerald-200">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L0 24l6.335-1.662c1.72.937 3.659 1.435 5.63 1.435h.008c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                    WhatsApp
                </a>

                <!-- Copy Link -->
                <button @click="copyLink" 
                        class="flex items-center justify-center gap-2 bg-slate-900 hover:bg-slate-800 text-white font-bold py-3 px-4 rounded-2xl transition-all shadow-lg shadow-slate-200">
                    <svg x-show="!copied" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-1M8 5a2 2 0 002 2h2a2 2 0 002-2M8 5a2 2 0 012-2h2a2 2 0 012 2m0 0h2a2 2 0 012 2v3m2 4H10m0 0l3-3m-3 3l3 3"></path></svg>
                    <svg x-show="copied" x-cloak class="w-5 h-5 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    <span x-text="copied ? 'Copied!' : 'Copy Link'"></span>
                </button>
            </div>

            <!-- Native Share & Print -->
            <div class="flex flex-col gap-3">
                <button x-show="canNativeShare" 
                        @click="nativeShare"
                        class="w-full flex items-center justify-center gap-2 bg-white border border-slate-200 text-slate-700 font-bold py-3 px-4 rounded-2xl hover:bg-slate-50 transition-all">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"></path></svg>
                    Other Share Options
                </button>

                <button onclick="window.print()" 
                        class="w-full flex items-center justify-center gap-2 text-slate-400 hover:text-slate-600 font-bold py-2 transition-colors text-xs">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                    Download or Print PDF
                </button>
            </div>
        </div>
    </div>

    <script>
        function shareManager(url, title) {
            return {
                passUrl: url,
                passTitle: title,
                copied: false,
                canNativeShare: !!navigator.share,
                async copyLink() {
                    try {
                        // Regular method (HTTPS or localhost)
                        if (navigator.clipboard && window.isSecureContext) {
                            await navigator.clipboard.writeText(this.passUrl);
                        } else {
                            // Fallback method (Non-HTTPS / IP Address)
                            let textArea = document.createElement("textarea");
                            textArea.value = this.passUrl;
                            textArea.style.position = "fixed";
                            textArea.style.left = "-999999px";
                            textArea.style.top = "-999999px";
                            document.body.appendChild(textArea);
                            textArea.focus();
                            textArea.select();
                            document.execCommand('copy');
                            textArea.remove();
                        }
                        
                        this.copied = true;
                        setTimeout(() => this.copied = false, 2000);
                    } catch (err) {
                        console.error('Failed to copy: ', err);
                        alert('Please copy manually: ' + this.passUrl);
                    }
                },
                async nativeShare() {
                    try {
                        await navigator.share({
                            title: this.passTitle,
                            text: 'Hi, here is your Visitor Pass.',
                            url: this.passUrl
                        });
                    } catch (err) {
                        console.log('Share failed or cancelled');
                    }
                }
            }
        }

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
</body>
</html>
