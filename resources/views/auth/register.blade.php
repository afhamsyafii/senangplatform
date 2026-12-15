<x-identity title="Create an account" detail="Verify your email after registration to access member settings.">
    <h2>Account details</h2>
    <form method="post" action="{{ route('register') }}">
        @csrf
        <label>Full name<input name="name" autocomplete="name" value="{{ old('name') }}" required></label>
        <label>Email address<input type="email" name="email" autocomplete="username" value="{{ old('email') }}" required></label>
        <x-new-password/>
        <input type="hidden" name="version" value="{{ config('platform.terms_version') }}">
        <label><input type="checkbox" name="terms" required> I accept the applicable terms ({{ config('platform.terms_version') }}).</label>
        <button class="btn">Create account</button>
    </form>
    <a href="{{ route('login') }}">Sign in instead</a>
</x-identity>
