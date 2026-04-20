<x-dashboard-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between w-full">
            <div>
                <h2 class="font-bold text-2xl text-stone-900 tracking-tight">
                    Security Scan Terminal
                </h2>
                <p class="text-stone-500 text-sm mt-1">
                    Gate 01 - Monitoring active visitor credentials
                </p>
            </div>
            <div class="flex items-center gap-2">
                <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                <span class="text-xs font-bold text-stone-400 uppercase tracking-widest">System Online</span>
            </div>
        </div>
    </x-slot>

    <!-- Scanner Dependency -->
    <script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>
    <style>
        #reader__scan_region img { display: none !important; }
        #reader { border: none !important; }
    </style>

    <div class="max-w-3xl mx-auto py-4 sm:py-8 px-4">
        <!-- Main Verification Card -->
        <div class="bg-stone-900 rounded-3xl p-6 sm:p-12 shadow-2xl border border-stone-800 text-center relative overflow-hidden">
            <!-- Background Decoration -->
            <div class="absolute top-0 right-0 w-64 h-64 bg-indigo-500/10 rounded-full blur-3xl -mr-32 -mt-32"></div>
            <div class="absolute bottom-0 left-0 w-64 h-64 bg-emerald-500/10 rounded-full blur-3xl -ml-32 -mb-32"></div>

            <div class="relative z-10">
                <div class="w-16 h-16 sm:w-20 sm:h-20 rounded-2xl bg-stone-800 border border-stone-700 flex items-center justify-center text-indigo-400 mx-auto mb-6 sm:mb-8 shadow-inner">
                    <svg class="w-8 h-8 sm:w-10 sm:h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm14 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"></path></svg>
                </div>

                <h3 class="text-white text-2xl sm:text-3xl font-bold mb-3 tracking-tight">Security Terminal</h3>
                <p class="text-stone-400 text-xs sm:text-sm mb-8 sm:mb-10 max-w-sm mx-auto leading-relaxed">
                    Verify visitor credentials via camera scan or manual entry.
                </p>

                <!-- Scanner UI Area -->
                <div x-data="{ scanning: false }" class="mb-8">
                    <div x-show="scanning" class="fixed inset-0 z-[100] bg-stone-950 flex flex-col p-4 animate-in fade-in duration-300">
                        <div class="flex justify-between items-center mb-4">
                            <h4 class="text-white font-bold uppercase tracking-widest text-xs">Live Scanner Area</h4>
                            <button @click="scanning = false; stopScanner()" class="p-2 bg-stone-800 text-stone-400 rounded-full">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                            </button>
                        </div>
                        <div id="reader" class="flex-1 rounded-2xl overflow-hidden bg-stone-900 border border-stone-800 shadow-2xl relative">
                            <!-- Overlay for scanning target -->
                            <div class="absolute inset-x-8 inset-y-24 border-2 border-dashed border-indigo-500/50 rounded-2xl pointer-events-none z-10 flex items-center justify-center">
                                <div class="w-4 h-4 border-t-4 border-l-4 border-indigo-500 absolute top-0 left-0"></div>
                                <div class="w-4 h-4 border-t-4 border-r-4 border-indigo-500 absolute top-0 right-0"></div>
                                <div class="w-4 h-4 border-b-4 border-l-4 border-indigo-500 absolute bottom-0 left-0"></div>
                                <div class="w-4 h-4 border-b-4 border-r-4 border-indigo-500 absolute bottom-0 right-0"></div>
                                <p class="text-[10px] text-indigo-400 font-bold uppercase tracking-tighter bg-stone-950/80 px-2 py-1 rounded">Align QR Code</p>
                            </div>
                        </div>
                        <p class="text-stone-500 text-center text-[10px] mt-4 uppercase tracking-widest">Keep camera steady for detection</p>
                    </div>

                    <button @click="scanning = true; startScanner()" x-show="!scanning" class="w-full mb-6 bg-stone-800 hover:bg-stone-700 text-white font-bold py-4 px-6 rounded-2xl border border-stone-700 flex items-center justify-center gap-3 transition-all active:scale-[0.98]">
                        <svg class="w-6 h-6 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                        Launch Camera Scanner
                    </button>
                </div>

                <div class="flex items-center gap-4 mb-6">
                    <div class="h-px bg-stone-800 flex-1"></div>
                    <span class="text-stone-600 text-[10px] font-bold uppercase tracking-widest">Or Entry Manual</span>
                    <div class="h-px bg-stone-800 flex-1"></div>
                </div>

                <form id="verification-form" action="{{ route('security.verify') }}" method="POST" class="space-y-4">
                    @csrf
                    <div class="relative">
                        <input type="text" name="token" id="token-input" autofocus autocomplete="off"
                               placeholder="SEQUENCE TOKEN" 
                               class="w-full bg-stone-800 border-2 border-stone-700 rounded-2xl py-5 px-6 text-center text-xl sm:text-2xl font-mono text-white placeholder-stone-700 focus:outline-none focus:ring-4 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all shadow-inner uppercase tracking-widest">
                        
                        @if(session('success'))
                            <div class="absolute -top-3 left-1/2 -translate-x-1/2 px-3 py-1 bg-emerald-500 text-white rounded-full text-[10px] font-bold uppercase tracking-widest shadow-lg">
                                Matched
                            </div>
                        @endif
                    </div>

                    <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-500 text-white font-bold py-4 px-8 rounded-2xl shadow-xl shadow-indigo-600/20 transition-all active:scale-[0.98] text-base uppercase tracking-wider">
                        Verify Manually
                    </button>
                </form>

                @if(session('success'))
                    <div class="mt-8 p-6 bg-emerald-500/10 border border-emerald-500/20 rounded-2xl animate-in zoom-in duration-300">
                        <div class="flex items-center gap-4 text-left">
                            <div class="w-12 h-12 rounded-full bg-emerald-500 flex items-center justify-center text-white shadow-lg shadow-emerald-500/20">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            </div>
                            <div>
                                <p class="text-emerald-400 text-[10px] font-bold uppercase tracking-widest">Status: ALLOWED</p>
                                <p class="text-white font-bold text-lg leading-tight">{{ session('success') }}</p>
                            </div>
                        </div>
                    </div>
                @endif

                @if(session('error'))
                    <div class="mt-8 p-6 bg-red-500/10 border border-red-500/20 rounded-2xl animate-in shake duration-500">
                        <div class="flex items-center gap-4 text-left">
                            <div class="w-12 h-12 rounded-full bg-red-500 flex items-center justify-center text-white shadow-lg shadow-red-500/20">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                            </div>
                            <div>
                                <p class="text-red-400 text-[10px] font-bold uppercase tracking-widest">Status: DENIED</p>
                                <p class="text-white font-bold text-lg leading-tight">{{ session('error') }}</p>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>

        <!-- System Stats -->
        <div class="grid grid-cols-2 gap-4 mt-6">
            <div class="bg-white p-5 rounded-2xl border border-stone-200">
                <p class="text-stone-400 text-[10px] font-bold uppercase tracking-widest mb-1">Today's Total</p>
                <p class="text-2xl font-bold text-stone-900 leading-none">128</p>
            </div>
            <div class="bg-white p-5 rounded-2xl border border-stone-200">
                <p class="text-stone-400 text-[10px] font-bold uppercase tracking-widest mb-1">On-Site Now</p>
                <p class="text-2xl font-bold text-emerald-600 leading-none">14</p>
            </div>
        </div>
    </div>

    <script>
        let html5QrCode;

        function startScanner() {
            html5QrCode = new Html5Qrcode("reader");
            const config = { fps: 15, qrbox: { width: 250, height: 250 } };

            html5QrCode.start(
                { facingMode: "environment" }, 
                config, 
                onScanSuccess
            ).catch(err => {
                console.error("Camera access error:", err);
                alert("Camera error: Please ensure permissions are granted.");
            });
        }

        function stopScanner() {
            if (html5QrCode && html5QrCode.isScanning) {
                html5QrCode.stop().then(() => {
                    console.log("Scanner stopped.");
                }).catch(err => console.error("Error stopping scanner.", err));
            }
        }

        function onScanSuccess(decodedText, decodedResult) {
            console.log(`Code scanned = ${decodedText}`, decodedResult);
            
            // Fill input and submit
            const input = document.getElementById('token-input');
            if (input) {
                input.value = decodedText;
                
                // Stop scanner first
                stopScanner();
                
                // Provide haptic feedback if supported
                if (window.navigator && window.navigator.vibrate) {
                    window.navigator.vibrate(100);
                }

                // Submit form
                document.getElementById('verification-form').submit();
            }
        }
    </script>
</x-dashboard-layout>
