<x-identity title="Account security" detail="Protect your sign-in and check where your account is open.">
    <h2>Two-step sign in</h2>
    @if(!$user->totp_secret)
        <p>Add a code from your authenticator app when you sign in.</p>
        <a class="btn" href="{{ route('mfa.setup') }}">Set up authenticator</a>
    @else
        <p>Authenticator enabled. {{ count($user->recovery??[]) }} recovery codes remaining.</p>
        <form method="post" action="{{ route('mfa.change','regenerate') }}">
            @csrf
            <x-credential/>
            <label>Fresh authenticator code<input name="code" autocomplete="one-time-code" required></label>
            <button class="btn">Replace recovery codes</button>
            @if($user->role===\App\Identity\Role::Member)
                <button formaction="{{ route('mfa.change','disable') }}">Disable two-step sign in</button>
            @endif
        </form>
    @endif
    <h2>Active sessions</h2>
    <p>Approximate browser and last activity in Malaysia time. <a href="{{ route('password.confirm') }}">Confirm your password</a> before revoking access.</p>
    @foreach($sessions as $device)
        <div class="device">
            <strong>{{ $device->browser }}</strong> · {{ \Carbon\Carbon::createFromTimestamp($device->seen,'Asia/Kuala_Lumpur')->format('d M Y, H:i') }}
            @if($device->reference===session('identity_ref'))
                <p>This session</p>
            @else
                <form method="post" action="{{ route('sessions.revoke',$device->reference) }}">@csrf @method('delete')
                    <button>Revoke session</button>
                </form>
            @endif
        </div>
    @endforeach
    @if(count($sessions)>1)
        <form method="post" action="{{ route('sessions.revoke','others') }}">@csrf @method('delete')
            <button class="btn">Sign out all other sessions</button>
        </form>
    @endif
</x-identity>
