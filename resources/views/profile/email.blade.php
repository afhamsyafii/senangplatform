<x-identity title="Confirm email change" detail="Your current sign-in address stays active until you confirm.">
    <h2>Use this email to sign in?</h2>
    <p>{{ $address }}</p>
    <p>Confirming signs you out on other devices and cancels outstanding password reset links.</p>
    <form method="post" action="{{ request()->fullUrl() }}">
        @csrf
        <x-credential label="Current password"/>
        <button class="btn">Confirm email change</button>
    </form>
    <a href="{{ route('profile.edit') }}">Return to profile without changing email</a>
</x-identity>
