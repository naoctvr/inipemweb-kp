<x-app-layout>
    @section('page_title', 'Pengaturan Profil')

    <div class="py-6">
        <div class="max-w-7xl mx-auto space-y-6">
            <div class="glass-card p-6 sm:p-8 rounded-xl">
                <div class="max-w-xl">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            <div class="glass-card p-6 sm:p-8 rounded-xl">
                <div class="max-w-xl">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            <div class="glass-card p-6 sm:p-8 rounded-xl">
                <div class="max-w-xl">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
