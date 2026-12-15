<x-site.layout :title="$page->page_name" :description="$page->page_name.' — Senang Platform'">
    <section class="wrap narrow editorial">
        <h1>{{ $page->page_name }}</h1>
        {{ App\Support\EditorialHtml::render($page->page_content) }}
    </section>
</x-site.layout>
