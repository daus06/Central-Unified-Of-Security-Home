<x-dashboard-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between w-full">
            <div>
                <h2 class="font-bold text-2xl text-stone-900 tracking-tight">
                    {{ $type === 'pre' ? 'Pre-register Visitor' : 'Register Visitor' }}
                </h2>
                <p class="text-stone-500 text-sm mt-1">
                    {{ $type === 'pre' ? 'Schedule a future visit for your guest.' : 'Enter details to generate immediate temporary access for your guest.' }}
                </p>
            </div>
            <a href="{{ route('resident.dashboard') }}" class="text-sm font-medium text-stone-500 hover:text-stone-900 flex items-center gap-1 transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                Back to Dashboard
            </a>
        </div>
    </x-slot>

    <div class="max-w-2xl mx-auto py-8">
        <div class="bg-white rounded-2xl border border-stone-200 shadow-sm overflow-hidden">
            <div class="p-6 sm:p-8">
                <form action="{{ route('resident.visitors.store') }}" method="POST" class="space-y-6">
                    @csrf
                    <input type="hidden" name="registration_type" value="{{ $type }}">
                    
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        <!-- Visitor Name -->
                        <div class="sm:col-span-2">
                            <label for="name" class="block text-sm font-semibold text-stone-900 mb-2">Full Name</label>
                            <input type="text" name="name" id="name" required class="w-full rounded-lg border-stone-300 focus:border-indigo-500 focus:ring-indigo-500 shadow-sm transition-colors py-2.5" placeholder="e.g. Ali Bin Abu" value="{{ old('name') }}">
                            @error('name') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                        </div>

                        <!-- IC Number -->
                        <div>
                            <label for="ic_number" class="block text-sm font-semibold text-stone-900 mb-2">IC Number / Passport</label>
                            <input type="text" name="ic_number" id="ic_number" required class="w-full rounded-lg border-stone-300 focus:border-indigo-500 focus:ring-indigo-500 shadow-sm transition-colors py-2.5" placeholder="880101-14-5555" value="{{ old('ic_number') }}">
                            @error('ic_number') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                        </div>

                        <!-- Phone -->
                        <div>
                            <label for="phone" class="block text-sm font-semibold text-stone-900 mb-2">Phone Number</label>
                            <input type="text" name="phone" id="phone" required class="w-full rounded-lg border-stone-300 focus:border-indigo-500 focus:ring-indigo-500 shadow-sm transition-colors py-2.5" placeholder="012-3456789" value="{{ old('phone') }}">
                            @error('phone') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                        </div>

                        <!-- Vehicle Plate -->
                        <div>
                            <label for="vehicle_plate" class="block text-sm font-semibold text-stone-900 mb-2">Vehicle Plate No (Optional)</label>
                            <input type="text" name="vehicle_plate" id="vehicle_plate" class="w-full rounded-lg border-stone-300 focus:border-indigo-500 focus:ring-indigo-500 shadow-sm transition-colors py-2.5 uppercase" placeholder="ABC 1234" value="{{ old('vehicle_plate') }}">
                            @error('vehicle_plate') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                        </div>

                        <!-- Purpose -->
                        <div>
                            <label for="purpose" class="block text-sm font-semibold text-stone-900 mb-2">Purpose of Visit</label>
                            <input type="text" name="purpose" id="purpose" class="w-full rounded-lg border-stone-300 focus:border-indigo-500 focus:ring-indigo-500 shadow-sm transition-colors py-2.5" placeholder="e.g. Delivery, Family Visit" value="{{ old('purpose') }}">
                            @error('purpose') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                        </div>

                        @if($type === 'pre')
                        <!-- Scheduled Date & Time -->
                        <div class="sm:col-span-2">
                            <label for="scheduled_at" class="block text-sm font-semibold text-stone-900 mb-2">Scheduled Date <span class="text-red-500">*</span></label>
                            <input type="date" name="scheduled_at" id="scheduled_at" required min="{{ date('Y-m-d', strtotime('tomorrow')) }}" class="w-full rounded-lg border-stone-300 focus:border-indigo-500 focus:ring-indigo-500 shadow-sm transition-colors py-2.5" value="{{ old('scheduled_at') }}">
                            <p class="text-xs text-stone-500 mt-1">Select the expected arrival date for your visitor.</p>
                            @error('scheduled_at') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                        </div>
                        @endif
                    </div>

                    <div class="pt-6 border-t border-stone-100 flex items-center justify-end gap-3">
                        <a href="{{ route('resident.dashboard') }}" class="px-5 py-2.5 text-sm font-medium text-stone-600 hover:text-stone-900 hover:bg-stone-50 rounded-lg transition-colors">Cancel</a>
                        <button type="submit" class="px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg text-sm font-medium shadow-sm shadow-indigo-500/30 transition-all flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm14 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"></path></svg>
                            Generate QR Pass
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-dashboard-layout>
