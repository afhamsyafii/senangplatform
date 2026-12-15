<x-identity title="Forgot password?" detail="Request a single-use link to reset your password. Links expire after 60 minutes.">
    <form method="post" action="{{ route('password.email') }}">@csrf
        <label>Email address<input type="email" name="email" value="{{ old('email') }}" autocomplete="username" required></label>
        <button class="btn">Send reset link</button>
    </form>
    <a href="{{ route('login') }}">Back to sign in</a>
</x-identity>
