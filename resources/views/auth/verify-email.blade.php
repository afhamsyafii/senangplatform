<x-identity title="Verify your email" detail="Your profile remains available while verification is pending.">
    <h2>Check your inbox</h2>
    <p>Open the verification link sent to {{ auth()->user()->email }} in this browser within 60 minutes.</p>
    <form method="post" action="{{ route('verification.send') }}">@csrf<button class="btn">Resend verification link</button></form>
</x-identity>
