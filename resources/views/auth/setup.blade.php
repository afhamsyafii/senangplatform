<x-identity title="Set up two-step sign in" detail="Use a trusted authenticator app on your device.">
    <h2>Add a time-based key</h2>
    <p>Choose manual entry and use Senang with your email as the label. Keep this key private.</p>
    <code>{{ $secret }}</code>
    <form method="post" action="{{ route('mfa.change','enrol') }}">@csrf
        <x-credential/>
        <label>Authenticator code<input name="code" inputmode="numeric" autocomplete="one-time-code" required></label>
        <button class="btn">Enable two-step sign in</button>
    </form>
</x-identity>
