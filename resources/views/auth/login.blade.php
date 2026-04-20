<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Laravel') }} - Login</title>
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />
    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-gray-900 text-gray-100">
    <div class="min-h-screen flex items-center justify-center p-0 sm:p-4 md:p-8">
        <!-- Main Container -->
        <div class="w-full max-w-6xl flex flex-col md:flex-row bg-gray-800 shadow-2xl overflow-hidden md:rounded-3xl border border-gray-700 min-h-[600px]">
            
            <!-- Left Side: System Branding & Security Info -->
            <div class="w-full md:w-1/2 bg-gradient-to-br from-indigo-950 via-gray-900 to-black p-8 md:p-16 flex flex-col justify-between relative overflow-hidden">
                <!-- Background Decorative Pattern -->
                <div class="absolute inset-0 opacity-10 pointer-events-none" style="background-image: radial-gradient(circle at 2px 2px, rgba(255,255,255,0.15) 1px, transparent 0); background-size: 32px 32px;"></div>
                <div class="absolute -top-24 -left-24 w-64 h-64 bg-indigo-500/10 rounded-full blur-3xl"></div>
                <div class="absolute -bottom-24 -right-24 w-64 h-64 bg-blue-500/10 rounded-full blur-3xl"></div>

                <div class="relative z-10">
                    <div class="flex items-center gap-3 mb-12">
                        <div class="w-12 h-12 rounded-2xl bg-indigo-500/20 border border-indigo-500/30 flex items-center justify-center shadow-inner">
                            <svg class="w-7 h-7 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                            </svg>
                        </div>
                        <span class="text-2xl font-bold tracking-tight text-white">Central Security</span>
                    </div>

                    <h2 class="text-4xl font-extrabold text-white mb-6 leading-tight">
                        Secure Access <br/> Control System
                    </h2>
                    <p class="text-gray-400 text-lg mb-8 leading-relaxed max-w-md">
                        Protecting your premises with intelligent visitor management and dynamic QR authentication.
                    </p>

                    <div class="space-y-4">
                        <div class="flex items-center gap-4 text-gray-300 bg-white/5 p-4 rounded-2xl border border-white/5 backdrop-blur-sm">
                            <div class="p-2 bg-emerald-500/20 rounded-lg">
                                <svg class="w-5 h-5 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            </div>
                            <span class="font-medium">End-to-End Encryption</span>
                        </div>
                        <div class="flex items-center gap-4 text-gray-300 bg-white/5 p-4 rounded-2xl border border-white/5 backdrop-blur-sm">
                            <div class="p-2 bg-emerald-500/20 rounded-lg">
                                <svg class="w-5 h-5 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            </div>
                            <span class="font-medium">Real-time Audit Logs</span>
                        </div>
                    </div>
                </div>

                <div class="relative z-10 pt-12 border-t border-white/10 text-gray-500 text-sm font-medium tracking-wide">
                    AUTHORIZED PERSONNEL ONLY
                </div>
            </div>

            <!-- Right Side: Login Form -->
            <div class="w-full md:w-1/2 bg-gray-800 p-8 md:p-16 flex flex-col justify-center">
                <div class="max-w-md mx-auto w-full">
                    <div class="mb-10">
                        <h1 class="text-3xl font-bold text-white mb-2">Welcome Back</h1>
                        <p class="text-gray-400">Please enter your credentials to log in.</p>
                    </div>

                    <!-- Session Status -->
                    <x-auth-session-status class="mb-6" :status="session('status')" />

                    <form method="POST" action="{{ route('login') }}" class="space-y-6">
                        @csrf

                        <!-- Email Address -->
                        <div>
                            <label for="email" class="block text-sm font-semibold text-gray-300 mb-2">Email Address</label>
                            <input id="email" 
                                   type="email" 
                                   name="email" 
                                   value="{{ old('email') }}" 
                                   required 
                                   autofocus 
                                   autocomplete="username"
                                   class="w-full bg-gray-900 border border-gray-700 text-white rounded-xl px-4 py-3.5 focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition duration-200 outline-none placeholder-gray-600"
                                   placeholder="name@company.com">
                            <x-input-error :messages="$errors->get('email')" class="mt-2" />
                        </div>

                        <!-- Password -->
                        <div>
                            <div class="flex items-center justify-between mb-2">
                                <label for="password" class="block text-sm font-semibold text-gray-300">Password</label>
                                @if (Route::has('password.request'))
                                    <a class="text-sm font-semibold text-indigo-400 hover:text-indigo-300 transition duration-200" href="{{ route('password.request') }}">
                                        Forgot?
                                    </a>
                                @endif
                            </div>
                            <input id="password" 
                                   type="password" 
                                   name="password" 
                                   required 
                                   autocomplete="current-password"
                                   class="w-full bg-gray-900 border border-gray-700 text-white rounded-xl px-4 py-3.5 focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition duration-200 outline-none placeholder-gray-600"
                                   placeholder="••••••••">
                            <x-input-error :messages="$errors->get('password')" class="mt-2" />
                        </div>

                        <!-- Remember Me -->
                        <div class="flex items-center">
                            <label for="remember_me" class="inline-flex items-center cursor-pointer">
                                <input id="remember_me" type="checkbox" class="rounded-md bg-gray-900 border-gray-700 text-indigo-600 shadow-sm focus:ring-indigo-500 focus:ring-offset-gray-800" name="remember">
                                <span class="ms-2 text-sm text-gray-400">Keep me logged in</span>
                            </label>
                        </div>

                        <div class="pt-2">
                            <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-500 text-white font-bold py-4 px-6 rounded-xl shadow-lg shadow-indigo-500/20 transition duration-200 transform hover:-translate-y-0.5 active:translate-y-0">
                                Authenticate Access
                            </button>
                        </div>
                    </form>

                    @if (Route::has('register'))
                        <p class="mt-10 text-center text-gray-500 flex items-center justify-center gap-2">
                            New here? 
                            <a href="{{ route('register') }}" class="text-indigo-400 font-bold hover:text-indigo-300 transition duration-200">Request account</a>
                        </p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</body>
</html>
