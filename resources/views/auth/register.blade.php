<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Laravel') }} - Register</title>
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
                        Join Our Secure <br/> Network
                    </h2>
                    <p class="text-gray-400 text-lg mb-8 leading-relaxed max-w-md">
                        Creating a safer environment for our community through advanced digital identification.
                    </p>

                    <div class="space-y-4">
                        <div class="flex items-center gap-4 text-gray-300 bg-white/5 p-4 rounded-2xl border border-white/5 backdrop-blur-sm">
                            <div class="p-2 bg-emerald-500/20 rounded-lg">
                                <svg class="w-5 h-5 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            </div>
                            <span class="font-medium">Easy Visitor Management</span>
                        </div>
                        <div class="flex items-center gap-4 text-gray-300 bg-white/5 p-4 rounded-2xl border border-white/5 backdrop-blur-sm">
                            <div class="p-2 bg-emerald-500/20 rounded-lg">
                                <svg class="w-5 h-5 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            </div>
                            <span class="font-medium">Direct Unit Notifications</span>
                        </div>
                    </div>
                </div>

                <div class="relative z-10 pt-12 border-t border-white/10 text-gray-500 text-sm font-medium tracking-wide">
                    SECURE REGISTRATION PORTAL
                </div>
            </div>

            <!-- Right Side: Register Form -->
            <div class="w-full md:w-1/2 bg-gray-800 p-8 md:p-12 flex flex-col justify-center overflow-y-auto">
                <div class="max-w-md mx-auto w-full py-8">
                    <div class="mb-8">
                        <h1 class="text-3xl font-bold text-white mb-2">Create Account</h1>
                        <p class="text-gray-400">Join Central Security today.</p>
                    </div>

                    <form method="POST" action="{{ route('register') }}" class="space-y-5">
                        @csrf

                        <!-- Name -->
                        <div>
                            <label for="name" class="block text-sm font-semibold text-gray-300 mb-2">Full Name</label>
                            <input id="name" 
                                   type="text" 
                                   name="name" 
                                   value="{{ old('name') }}" 
                                   required 
                                   autofocus 
                                   autocomplete="name"
                                   class="w-full bg-gray-900 border border-gray-700 text-white rounded-xl px-4 py-3 focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition duration-200 outline-none placeholder-gray-600"
                                   placeholder="John Doe">
                            <x-input-error :messages="$errors->get('name')" class="mt-2" />
                        </div>

                        <!-- Email Address -->
                        <div>
                            <label for="email" class="block text-sm font-semibold text-gray-300 mb-2">Email Address</label>
                            <input id="email" 
                                   type="email" 
                                   name="email" 
                                   value="{{ old('email') }}" 
                                   required 
                                   autocomplete="username"
                                   class="w-full bg-gray-900 border border-gray-700 text-white rounded-xl px-4 py-3 focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition duration-200 outline-none placeholder-gray-600"
                                   placeholder="name@example.com">
                            <x-input-error :messages="$errors->get('email')" class="mt-2" />
                        </div>

                        <!-- House Unit -->
                        <div>
                            <label for="unit" class="block text-sm font-semibold text-gray-300 mb-2">House Unit</label>
                            <input id="unit" 
                                   type="text" 
                                   name="unit" 
                                   value="{{ old('unit') }}" 
                                   required 
                                   placeholder="e.g. A-12-03"
                                   autocomplete="unit"
                                   class="w-full bg-gray-900 border border-gray-700 text-white rounded-xl px-4 py-3 focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition duration-200 outline-none placeholder-gray-600">
                            <p class="mt-1 text-[10px] text-gray-500 uppercase font-bold tracking-widest">Format: [Block]-[Floor]-[Unit]</p>
                            <x-input-error :messages="$errors->get('unit')" class="mt-2" />
                        </div>

                        <!-- Password -->
                        <div>
                            <label for="password" class="block text-sm font-semibold text-gray-300 mb-2">Password</label>
                            <input id="password" 
                                   type="password" 
                                   name="password" 
                                   required 
                                   autocomplete="new-password"
                                   class="w-full bg-gray-900 border border-gray-700 text-white rounded-xl px-4 py-3 focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition duration-200 outline-none placeholder-gray-600"
                                   placeholder="••••••••">
                            <x-input-error :messages="$errors->get('password')" class="mt-2" />
                        </div>

                        <!-- Confirm Password -->
                        <div>
                            <label for="password_confirmation" class="block text-sm font-semibold text-gray-300 mb-2">Confirm Password</label>
                            <input id="password_confirmation" 
                                   type="password" 
                                   name="password_confirmation" 
                                   required 
                                   autocomplete="new-password"
                                   class="w-full bg-gray-900 border border-gray-700 text-white rounded-xl px-4 py-3 focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition duration-200 outline-none placeholder-gray-600"
                                   placeholder="••••••••">
                            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                        </div>

                        <div class="pt-2">
                            <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-500 text-white font-bold py-3.5 px-6 rounded-xl shadow-lg shadow-indigo-500/20 transition duration-200 transform hover:-translate-y-0.5 active:translate-y-0">
                                Register Account
                            </button>
                        </div>
                    </form>

                    <p class="mt-8 text-center text-gray-500 flex items-center justify-center gap-2">
                        Already have an account? 
                        <a href="{{ route('login') }}" class="text-indigo-400 font-bold hover:text-indigo-300 transition duration-200">Sign In</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
