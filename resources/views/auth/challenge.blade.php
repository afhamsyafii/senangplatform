<x-identity title="Two-step sign in" detail="Enter the six-digit code from your authenticator app or a single-use recovery code.">
    <form method="post" action="{{ route('challenge') }}">@csrf
        <label>Authenticator or recovery code<input name="code" autocomplete="one-time-code" required></label>
        <button class="btn">Continue</button>
    </form>
    <a href="{{ route('login') }}">Return to sign in</a>
</x-identity>
