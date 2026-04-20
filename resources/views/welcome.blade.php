<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Central Unified Security Home - Dynamic QR Visitor Management</title>
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:300,400,500,600,700&display=swap" rel="stylesheet" />
    <!-- Tailwind CSS (via Vite) -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-900 text-gray-100 font-sans antialiased selection:bg-indigo-500 selection:text-white">

    <!-- Header / Navbar -->
    <nav class="fixed w-full z-50 bg-gray-900/80 backdrop-blur-md border-b border-gray-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <!-- Logo -->
                <div class="flex items-center gap-2">
                    <svg class="w-8 h-8 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                    </svg>
                    <span class="text-xl font-bold tracking-tight text-white">Central Security <span class="text-indigo-500">Home</span></span>
                </div>

                <!-- Navigation Links -->
                <div class="hidden md:flex items-center space-x-8">
                    <a href="#features" class="text-gray-300 hover:text-white transition-colors duration-200">Features</a>
                    <a href="#how-it-works" class="text-gray-300 hover:text-white transition-colors duration-200">How It Works</a>
                    <a href="#security" class="text-gray-300 hover:text-white transition-colors duration-200">Security</a>
                </div>

                <!-- Auth Buttons -->
                <div class="flex items-center gap-4">
                    @if (Route::has('login'))
                        <a href="{{ route('login') }}" class="text-sm font-semibold text-gray-300 hover:text-white px-4 py-2 rounded-lg transition">Log in</a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="text-sm font-semibold bg-indigo-600 hover:bg-indigo-500 text-white px-4 py-2 rounded-lg shadow-lg shadow-indigo-500/30 transition-all duration-200 transform hover:-translate-y-0.5">Register</a>
                        @endif
                    @endif
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <div class="relative pt-24 pb-16 sm:pt-40 sm:pb-24 lg:pb-32 overflow-hidden">
        <!-- Abstract Background -->
        <div class="absolute inset-0 -z-10">
            <div class="absolute inset-0 bg-gray-900"></div>
            <div class="absolute top-0 right-0 -mr-20 -mt-20 sm:-mr-40 sm:-mt-40 w-64 h-64 sm:w-96 sm:h-96 bg-indigo-600 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-blob"></div>
            <div class="absolute bottom-0 left-0 -ml-20 -mb-20 sm:-ml-40 sm:-mb-40 w-64 h-64 sm:w-96 sm:h-96 bg-blue-600 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-blob animation-delay-2000"></div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative text-center">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-indigo-500/10 text-indigo-400 text-[10px] sm:text-sm font-medium mb-8 border border-indigo-500/20">
                <span class="flex h-2 w-2 rounded-full bg-indigo-500"></span>
                Final Year Project | Bachelor in Cyber Security
            </div>
            
            <h1 class="text-4xl sm:text-5xl md:text-6xl lg:text-7xl font-extrabold tracking-tight text-white mb-6 leading-tight px-4 sm:px-0">
                Secure and Intelligent <br class="hidden sm:block"/>
                <span class="text-transparent bg-clip-text bg-gradient-to-r from-indigo-400 to-blue-500 font-black">Visitor Management</span>
            </h1>
            
            <p class="mt-4 max-w-2xl mx-auto text-base sm:text-xl text-gray-400 mb-10 px-4">
                With Dynamic QR Authentication, protect your premises against unauthorized access, eliminate manual logbooks, and enforce strict role-based access control.
            </p>
            
            <div class="flex flex-col sm:flex-row justify-center gap-4 px-8 sm:px-0">
                @if (Route::has('login'))
                    <a href="{{ route('login') }}" class="w-full sm:w-auto px-8 py-3.5 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white font-black shadow-lg shadow-indigo-500/30 transition-all transform hover:-translate-y-0.5 text-center">
                        GO TO COMMAND CENTER
                    </a>
                    <a href="#how-it-works" class="w-full sm:w-auto px-8 py-3.5 rounded-xl bg-gray-800 hover:bg-gray-700 text-white font-black border border-gray-700 transition-all cursor-pointer text-center">
                        LEARN PROTOCOL
                    </a>
                @endif
            </div>
        </div>
    </div>

    <!-- Problem Statement Section -->
    <div class="py-16 bg-gray-800/50 border-y border-gray-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-white">The Flaws of Traditional Logbooks</h2>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="p-6 rounded-2xl bg-gray-900 border border-gray-800 hover:border-red-500/30 transition-colors">
                    <div class="w-12 h-12 rounded-lg bg-red-500/10 flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                    </div>
                    <h3 class="text-lg font-semibold text-white mb-2">Insecure Data</h3>
                    <p class="text-gray-400">Visitor data is exposed to anyone flipping through the book, violating privacy and security standards.</p>
                </div>
                <div class="p-6 rounded-2xl bg-gray-900 border border-gray-800 hover:border-orange-500/30 transition-colors">
                    <div class="w-12 h-12 rounded-lg bg-orange-500/10 flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <h3 class="text-lg font-semibold text-white mb-2">Manual Verification</h3>
                    <p class="text-gray-400">Time-consuming check-ins rely on human verification, prone to errors, identity spoofing, and delays.</p>
                </div>
                <div class="p-6 rounded-2xl bg-gray-900 border border-gray-800 hover:border-yellow-500/30 transition-colors">
                    <div class="w-12 h-12 rounded-lg bg-yellow-500/10 flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    </div>
                    <h3 class="text-lg font-semibold text-white mb-2">Zero Auditability</h3>
                    <p class="text-gray-400">Lack of centralized, tamper-proof logs makes post-incident tracing and reporting nearly impossible.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Features Section -->
    <div id="features" class="py-20 sm:py-24 relative overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-16 px-4">
                <h2 class="text-indigo-400 font-black tracking-widest uppercase text-[10px] sm:text-xs mb-4">Core Capabilities</h2>
                <p class="text-3xl sm:text-4xl md:text-5xl font-extrabold text-white tracking-tight leading-tight">Next-Generation <span class="text-indigo-500">Security Layers</span></p>
                <p class="mt-4 text-gray-400 text-sm sm:text-lg">Everything needed to secure physical perimeters while maintaining a seamless visitor experience.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-8">
                <!-- Feature 1 -->
                <div class="group relative p-8 sm:p-10 rounded-3xl bg-gray-900 border border-gray-800 hover:border-indigo-500/50 transition-all duration-300 overflow-hidden shadow-2xl">
                    <div class="absolute top-0 right-0 w-24 h-24 bg-indigo-600/5 rounded-full -mr-12 -mt-12 transition-all group-hover:bg-indigo-600/10 blur-xl"></div>
                    <div class="w-14 h-14 rounded-2xl bg-indigo-500/10 flex items-center justify-center mb-6 border border-indigo-500/20 group-hover:bg-indigo-600 group-hover:text-white transition-all transform group-hover:scale-110">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm14 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"></path></svg>
                    </div>
                    <h3 class="text-xl sm:text-2xl font-bold text-white mb-3 italic tracking-tight uppercase">Encrypted QR</h3>
                    <p class="text-gray-400 text-sm sm:text-base leading-relaxed">Time-based, cryptographically signed QR codes that rotate dynamically, preventing cloning and replication.</p>
                </div>

                <!-- Feature 2 -->
                <div class="group relative p-8 sm:p-10 rounded-3xl bg-gray-900 border border-gray-800 hover:border-blue-500/50 transition-all duration-300 overflow-hidden shadow-2xl">
                    <div class="absolute top-0 right-0 w-24 h-24 bg-blue-600/5 rounded-full -mr-12 -mt-12 transition-all group-hover:bg-blue-600/10 blur-xl"></div>
                    <div class="w-14 h-14 rounded-2xl bg-blue-500/10 flex items-center justify-center mb-6 border border-blue-500/20 group-hover:bg-blue-600 group-hover:text-white transition-all transform group-hover:scale-110">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <h3 class="text-xl sm:text-2xl font-bold text-white mb-3 italic tracking-tight uppercase">Real-Time Tracking</h3>
                    <p class="text-gray-400 text-sm sm:text-base leading-relaxed">Live dashboard monitoring of visitor check-ins and check-outs, providing immediate visibility of on-premises personnel.</p>
                </div>

                <!-- Feature 3 -->
                <div class="group relative p-8 sm:p-10 rounded-3xl bg-gray-900 border border-gray-800 hover:border-emerald-500/50 transition-all duration-300 overflow-hidden shadow-2xl">
                    <div class="absolute top-0 right-0 w-24 h-24 bg-emerald-600/5 rounded-full -mr-12 -mt-12 transition-all group-hover:bg-emerald-600/10 blur-xl"></div>
                    <div class="w-14 h-14 rounded-2xl bg-emerald-500/10 flex items-center justify-center mb-6 border border-emerald-500/20 group-hover:bg-emerald-600 group-hover:text-white transition-all transform group-hover:scale-110">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                    </div>
                    <h3 class="text-xl sm:text-2xl font-bold text-white mb-3 italic tracking-tight uppercase">Role-Based Access</h3>
                    <p class="text-gray-400 text-sm sm:text-base leading-relaxed">Granular permissions with RBAC. Easily manage privileges for Administrators, Guards, and Guests.</p>
                </div>

                <!-- Feature 4 -->
                <div class="group relative p-8 rounded-2xl bg-gray-900 border border-gray-800 hover:bg-gray-800 transition-all duration-300 lg:col-start-2">
                    <div class="w-14 h-14 rounded-xl bg-purple-500/10 flex items-center justify-center mb-6 border border-purple-500/20 group-hover:scale-110 transition-transform">
                        <svg class="w-7 h-7 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-3">Audit & Reporting</h3>
                    <p class="text-gray-400 leading-relaxed">Immutable, centralized audit logs. Export comprehensive visitation history for compliance and post-incident investigations.</p>
                </div>

                <!-- Feature 5 -->
                <div class="group relative p-8 rounded-2xl bg-gray-900 border border-gray-800 hover:bg-gray-800 transition-all duration-300">
                    <div class="w-14 h-14 rounded-xl bg-cyan-500/10 flex items-center justify-center mb-6 border border-cyan-500/20 group-hover:scale-110 transition-transform">
                        <svg class="w-7 h-7 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-3">Instant Notifications</h3>
                    <p class="text-gray-400 leading-relaxed">Automated alerts via email directly to the host when their visitor has checked in at the security perimeter.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- How It Works Section -->
    <div id="how-it-works" class="py-20 sm:py-24 bg-gray-800/10 border-y border-gray-800/50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-16 px-4">
                <h2 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-white tracking-tight leading-tight">Seamless <span class="text-indigo-500">Security Workflow</span></h2>
                <p class="mt-4 text-gray-400 text-sm sm:text-lg">Streamlined for visitors, highly secure for administrators.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-4 gap-12 sm:gap-8 relative px-4">
                <!-- Connecting Line (hidden on mobile) -->
                <div class="hidden md:block absolute top-12 left-[10%] right-[10%] h-0.5 bg-gray-800 z-0"></div>

                <!-- Step 1 -->
                <div class="relative z-10 text-center group">
                    <div class="w-20 h-20 sm:w-24 sm:h-24 mx-auto bg-gray-900 border-4 border-gray-800 rounded-full flex items-center justify-center mb-6 shadow-xl text-2xl font-black text-indigo-500 group-hover:border-indigo-500/50 transition-all">1</div>
                    <h3 class="text-xl font-bold text-white mb-2 italic uppercase tracking-tight">Registration</h3>
                    <p class="text-sm text-gray-400 leading-relaxed">Host registers visitor and schedules arrival via dashboard.</p>
                </div>

                <!-- Step 2 -->
                <div class="relative z-10 text-center group">
                    <div class="w-20 h-20 sm:w-24 sm:h-24 mx-auto bg-gray-900 border-4 border-gray-800 rounded-full flex items-center justify-center mb-6 shadow-xl text-2xl font-black text-indigo-500 group-hover:border-indigo-500/50 transition-all">2</div>
                    <h3 class="text-xl font-bold text-white mb-2 italic uppercase tracking-tight">Token Genesis</h3>
                    <p class="text-sm text-gray-400 leading-relaxed">System generates a secure, time-bound Dynamic QR code.</p>
                </div>

                <!-- Step 3 -->
                <div class="relative z-10 text-center group">
                    <div class="w-20 h-20 sm:w-24 sm:h-24 mx-auto bg-gray-900 border-4 border-gray-800 rounded-full flex items-center justify-center mb-6 shadow-xl text-2xl font-black text-indigo-500 group-hover:border-indigo-500/50 transition-all">3</div>
                    <h3 class="text-xl font-bold text-white mb-2 italic uppercase tracking-tight">Audit Scan</h3>
                    <p class="text-sm text-gray-400 leading-relaxed">Security scans QR for real-time cryptographic validation.</p>
                </div>

                <!-- Step 4 -->
                <div class="relative z-10 text-center group">
                    <div class="w-20 h-20 sm:w-24 sm:h-24 mx-auto bg-gray-900 border-4 border-gray-800 rounded-full flex items-center justify-center mb-6 shadow-xl text-2xl font-black text-indigo-500 group-hover:border-indigo-500/50 transition-all">4</div>
                    <h3 class="text-xl font-bold text-white mb-2 italic uppercase tracking-tight">Authorized</h3>
                    <p class="text-sm text-gray-400 leading-relaxed">Check-in is logged, and host receives instant notification.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Security Architecture Highlight Section -->
    <div id="security" class="py-24 relative">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-gradient-to-br from-indigo-900/50 to-gray-900 border border-indigo-500/20 rounded-3xl p-8 md:p-16 relative overflow-hidden">
                <div class="relative z-10 grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                    <div>
                        <h2 class="text-3xl font-bold text-white mb-6">Built on Defense-in-Depth Principles</h2>
                        <p class="text-lg text-gray-300 mb-8">Security is not an afterthought. Every layer of the system is engineered to mitigate modern physical access threats.</p>
                        
                        <ul class="space-y-4">
                            <li class="flex items-start">
                                <svg class="w-6 h-6 text-indigo-400 mt-1 mr-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                <div>
                                    <strong class="text-white">QR Token Expiration:</strong> <span class="text-gray-400">Codes automatically invalidate after the scheduled entry window.</span>
                                </div>
                            </li>
                            <li class="flex items-start">
                                <svg class="w-6 h-6 text-indigo-400 mt-1 mr-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                <div>
                                    <strong class="text-white">Anti-Replay Protection:</strong> <span class="text-gray-400">Tokens are single-use for check-in. Cloned codes are flagged and rejected immediately.</span>
                                </div>
                            </li>
                            <li class="flex items-start">
                                <svg class="w-6 h-6 text-indigo-400 mt-1 mr-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                <div>
                                    <strong class="text-white">Database Encryption:</strong> <span class="text-gray-400">Sensitive visitor PII is encrypted at rest.</span>
                                </div>
                            </li>
                            <li class="flex items-start">
                                <svg class="w-6 h-6 text-indigo-400 mt-1 mr-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                <div>
                                    <strong class="text-white">Secure Authentication:</strong> <span class="text-gray-400">Bcrypt password hashing, CSRF protection, and standardized Laravel security.</span>
                                </div>
                            </li>
                        </ul>
                    </div>
                    
                    <div class="relative">
                        <!-- Simulated Code Snippet block to reinforce the tech/security vibe -->
                        <div class="bg-[#0d1117] rounded-xl border border-gray-700 shadow-2xl p-6 font-mono text-sm">
                            <div class="flex items-center gap-2 mb-4 border-b border-gray-800 pb-2">
                                <div class="w-3 h-3 rounded-full bg-red-500"></div>
                                <div class="w-3 h-3 rounded-full bg-yellow-500"></div>
                                <div class="w-3 h-3 rounded-full bg-green-500"></div>
                                <span class="ml-2 text-gray-500 text-xs">QRValidator.php</span>
                            </div>
                            <div class="text-gray-400 space-y-1">
                                <p><span class="text-pink-500">public function</span> <span class="text-blue-400">validateToken</span>(<span class="text-orange-400">$qrData</span>)</p>
                                <p>{</p>
                                <p class="pl-4">if (<span class="text-orange-400">$this</span>-><span class="text-blue-200">isExpired</span>(<span class="text-orange-400">$qrData</span>->expires_at)) {</p>
                                <p class="pl-8"><span class="text-pink-500">throw new</span> <span class="text-yellow-200">TokenExpiredException</span>();</p>
                                <p class="pl-4">}</p>
                                <p class="pl-4 mt-2">if (<span class="text-orange-400">$this</span>-><span class="text-blue-200">hasBeenUsed</span>(<span class="text-orange-400">$qrData</span>->nonce)) {</p>
                                <p class="pl-8">Event::<span class="text-blue-200">dispatch</span>(<span class="text-pink-500">new</span> <span class="text-yellow-200">ReplayAttackDetected</span>());</p>
                                <p class="pl-8"><span class="text-pink-500">throw new</span> <span class="text-yellow-200">SecurityException</span>();</p>
                                <p class="pl-4">}</p>
                                <p class="pl-4 mt-2"><span class="text-gray-500">// Verify Signature</span></p>
                                <p class="pl-4"><span class="text-pink-500">return</span> <span class="text-orange-400">$this</span>-><span class="text-blue-200">verifySignature</span>(<span class="text-orange-400">$qrData</span>);</p>
                                <p>}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-gray-900 border-t border-gray-800 py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col items-center justify-between text-center md:flex-row">
            <div class="flex items-center gap-2 mb-4 md:mb-0">
                <svg class="w-6 h-6 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                </svg>
                <span class="text-lg font-bold text-white">Central Security <span class="text-indigo-500">Home</span></span>
            </div>
            <div class="text-gray-400 text-sm">
                <p>&copy; {{ date('Y') }} Central Unified Security Home.</p>
                <p class="mt-1">Bachelor in Cyber Security Final Year Project.</p>
            </div>
        </div>
    </footer>

</body>
</html>
