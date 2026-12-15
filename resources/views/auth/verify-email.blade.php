<x-identity title="Verify your email" detail="Your profile remains available while verification is pending.">
    @if(\App\Identity\Notice::available())
    <h2>Check the test inbox</h2>
    <p>Open the link for {{ auth()->user()->email }} in this browser within 60 minutes.</p>
    <form method="post" action="{{ route('verification.send') }}">@csrf<button class="btn">Resend verification link</button></form>
@else
        <p>Email verification is currently unavailable.</p>
    @endif
</x-identity>
