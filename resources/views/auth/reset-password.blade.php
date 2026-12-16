<x-identity title="Reset password" detail="Resetting your password signs you out on all devices.">
    <form method="post" action="{{ route('password.store') }}">@csrf
        <input type="hidden" name="token" value="{{ $request->route('token') }}">
        <label>Email address<input type="email" name="email" autocomplete="username" value="{{ old('email',$request->email) }}" required></label>
        <x-new-password/>
        <button class="btn">Reset password</button>
    </form>
</x-identity>
