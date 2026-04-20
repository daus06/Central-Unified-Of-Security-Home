<x-dashboard-layout>
    <x-slot name="header">
        <div>
            <h2 class="font-extrabold text-3xl text-white tracking-tight">
                Profile <span class="text-indigo-500">Settings</span>
            </h2>
            <p class="text-gray-400 text-sm mt-1">Manage your account authentication and personal details.</p>
        </div>
    </x-slot>

    <div class="py-12 space-y-8">
        <div class="max-w-7xl mx-auto space-y-8">
            <div class="p-8 bg-gray-800/40 backdrop-blur-xl border border-gray-700/50 rounded-3xl shadow-2xl">
                <div class="max-w-xl">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            <div class="p-8 bg-gray-800/40 backdrop-blur-xl border border-gray-700/50 rounded-3xl shadow-2xl">
                <div class="max-w-xl">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            <div class="p-8 bg-red-500/5 border border-red-500/10 rounded-3xl shadow-2xl">
                <div class="max-w-xl">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>
        </div>
    </div>
</x-dashboard-layout>
