<x-foundation-layout :title="__('Profile')">
    <x-slot:assets>@vite(['resources/css/app.css', 'resources/js/app.js'])</x-slot:assets>
    <h1>{{ __('Profile') }}</h1>
    <div class="mt-8 space-y-8">
        @include('profile.partials.update-profile-information-form')
        @include('profile.partials.update-password-form')
        @include('profile.partials.delete-user-form')
    </div>
</x-foundation-layout>
