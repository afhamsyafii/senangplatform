<x-identity title="Confirm password" detail="For your security, confirm your password before continuing.">
    <form method="post" action="{{ route('password.confirm') }}">@csrf<x-credential/><button class="btn">Confirm password</button></form>
</x-identity>
