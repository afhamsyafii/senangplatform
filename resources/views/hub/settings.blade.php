<x-hub.layout title="Settings">
    <h1>Account settings</h1>
    <p class="subtitle">Manage your central Senang account.</p>
    <div class="hub-grid">
        @foreach(['profile.edit'=>['Personal information','Edit your name or photo, verify a new email or change your password.'],'hub.preferences'=>['Preferences','Review or remove your optional workspace information.'],'security'=>['Security & sessions','Manage two-step sign in, recovery codes and active sessions.']] as $route=>[$title,$description])
            <a class="surface destination" href="{{ route($route) }}">
                <x-hub.icon :name="$route"/>
                <h2>{{ __($title) }}</h2>
                <p>{{ __($description) }}</p>Manage →
            </a>
        @endforeach
    </div>
    <h2 class="hub-heading">Account deletion</h2>
    @if(auth()->user()->role===App\Identity\Role::Member)
        <p>Request deletion from your profile. Access is restricted during review. You can cancel a pending request.</p>
        <a href="{{ route('profile.edit') }}">Go to profile →</a>
    @else
        <p>Staff privileges require separate review before an account deletion request.</p>
    @endif
</x-hub.layout>
