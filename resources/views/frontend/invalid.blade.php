<x-site.layout title="Invalid filters" description="Check your search and filters.">
    <section class="wrap"><h1>{{ __('Check your filters') }}</h1>
        <ul role="alert">@foreach($errorsList as $message)<li>{{ $message }}</li>@endforeach</ul>
        <a href="{{ route($reset) }}">{{ __('Reset filters') }}</a>
    </section>
</x-site.layout>
