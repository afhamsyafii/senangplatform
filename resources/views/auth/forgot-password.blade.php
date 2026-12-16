<x-identity title="Forgot password?" detail="Reset links are single-use and expire after 60 minutes.">
    @if(\App\Identity\Notice::available())
    <p>Development only. Reset links go to the test inbox.</p>
    <form method="post" action="{{ route('password.email') }}">@csrf
        <label>Email address<input type="email" name="email" value="{{ old('email') }}" autocomplete="username" required></label>
        <button class="btn">Send reset link</button>
    </form>
    @else
        <p>Password recovery is currently unavailable.</p>
    @endif
    <a href="{{ route('login') }}">Back to sign in</a>
</x-identity>
