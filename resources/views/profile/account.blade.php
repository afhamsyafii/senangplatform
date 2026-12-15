<x-identity title="Your profile" detail="Keep your details up to date and control access to your account.">
    @if($user->deletion_requested_at)
        <h2>Deletion request pending</h2>
        <p>Your account is restricted while the request is pending. No data has been erased.</p>
        <form method="post" action="{{ route('deletion.cancel') }}">@csrf @method('delete')
            <x-credential/><button class="btn">Cancel deletion request</button>
        </form>
    @else
        <h2>Personal details</h2>
        @unless($user->hasVerifiedEmail())
            <a href="{{ route('verification.notice') }}">Verify your email to access security settings</a>
        @endunless
        @unless(\App\Identity\Notice::available())<p>Email changes are currently unavailable.</p>@endunless
        @if($user->pending_email)<p>Awaiting verification of {{ $user->pending_email }}.</p>@endif
        @if($user->file_path)<img width="80" alt="Profile" src="{{ Storage::disk('public')->url($user->file_path) }}">@endif
        <form method="post" action="{{ route('profile.update') }}" enctype="multipart/form-data">
            @csrf @method('patch')
            <label>Full name<input name="name" autocomplete="name" required value="{{ old('name',$user->name) }}"></label>
            <label>Profile photo (JPG, PNG or WebP, up to 2 MB)<input type="file" name="profile_image" accept="image/jpeg,image/png,image/webp"></label>
            <label>Email address<input id="email" type="email" name="email" autocomplete="email" required value="{{ old('email',$user->email) }}"></label>
            <label for="email-password">Password (only for email changes)</label>
            <div class="credential">
                <input type="password" name="current_password" id="email-password" autocomplete="current-password">
                <button type="button" hidden aria-controls="email-password" aria-pressed="false">Show</button>
            </div>
            <button class="btn">Save changes</button>
        </form>
        <details><summary>Change password</summary>
            <form method="post" action="{{ route('password.update') }}">@csrf @method('put')
                <x-credential label="Current password" name="current_password"/>
                <x-new-password/>
                <button class="btn">Change password</button>
            </form>
        </details>
        @if($user->role===\App\Identity\Role::Member)
        <details><summary>Request account deletion</summary>
            <p>This restricts access and signs out other devices. You can cancel a pending request. Deletion is subject to review.</p>
            <form method="post" action="{{ route('deletion.request') }}">@csrf
                <label><input type="checkbox" name="confirmation" required> I request deletion of my account.</label>
                <label for="delete-password">Confirm password</label>
                <div class="credential">
                    <input type="password" id="delete-password" name="password" required autocomplete="current-password">
                    <button type="button" aria-pressed="false" aria-controls="delete-password" hidden>Show</button>
                </div>
                <button class="btn">Request deletion</button>
            </form>
        </details>
        @endif
    @endif
</x-identity>
