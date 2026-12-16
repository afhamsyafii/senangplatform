<x-hub.layout title="Applications">
    <h1>Check your search</h1>
    <ul>@foreach($errorsList as $message)<li>{{ $message }}</li>@endforeach</ul>
    <a href="{{ route('hub.apps') }}">Reset filters</a>
</x-hub.layout>
