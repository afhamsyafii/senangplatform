<x-identity title="Welcome back" detail="Sign in to manage your profile, password and active sessions.">
    <h2>Sign in</h2>
    <form method="post" action="{{ route('login') }}">
        @csrf
        <label for="email">Email address</label>
        <input type="email" id="email" name="email" value="{{ old('email') }}" autocomplete="username" required>
        <x-credential/>
        <a href="{{ route('password.request') }}">Forgot password?</a>
        <button type="submit" class="btn">Sign in <x-site.arrow/></button>
    </form>
    @if(\App\Http\Controllers\Auth\RegisteredUserController::enabled())
        <a href="{{ route('register') }}">Create an account</a>
    @else
        <p>Registration is currently closed.</p>
    @endif
</x-identity>
