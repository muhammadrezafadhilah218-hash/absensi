<x-app-layout>
    <x-slot name="header">
        <div>
            <span class="glassy-badge-sky text-[11px] sm:text-xs mb-1">Pengaturan Akun</span>
            <h2 class="font-extrabold text-xl sm:text-2xl text-slate-900 leading-tight">
                {{ __('Profile') }}
            </h2>
        </div>
    </x-slot>

    <div class="py-6 sm:py-10">
        <div class="max-w-7xl mx-auto px-3 sm:px-6 lg:px-8 space-y-4 sm:space-y-6">
            <div class="p-4 sm:p-8 glassy-card rounded-2xl sm:rounded-3xl animate-glass-in">
                <div class="max-w-xl">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            <div class="p-4 sm:p-8 glassy-card rounded-2xl sm:rounded-3xl animate-glass-in animate-glass-delay-1">
                <div class="max-w-xl">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            <div class="p-4 sm:p-8 glassy-card rounded-2xl sm:rounded-3xl animate-glass-in animate-glass-delay-2">
                <div class="max-w-xl">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
