<x-identity title="Recovery codes" detail="Save these single-use codes in a password manager. You won’t see them again.">
    @foreach($codes as $code)<code>{{ $code }}</code>@endforeach
    <a href="{{ route('security') }}">I’ve saved my codes</a>
</x-identity>
