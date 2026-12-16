<x-site.layout title="About Senang Platform" description="Learn how Senang Platform connects visitors with independently operated digital tools.">
    <section class="wrap narrow">
        <p class="kicker">{{ __('About us') }}</p>
        <h1>{{ __('About Senang Platform') }}</h1>
        <p class="lead">{{ __('Senang Platform is a public software catalogue from Gold-Cheers Holding (M) Sdn. Bhd.') }}</p>
        <p>{{ __('Whether you manage business finances, run a learning programme or coordinate a community, use the catalogue to check features, compare published plans and find tutorials before choosing a provider.') }}</p>
        <a class="btn" href="{{ route('platforms.index') }}">{{ __('Explore Platforms') }} →</a>
        <div class="compact">
            <h2>{{ __('Independent providers') }}</h2>
            <p>{{ __('We review destinations before linking to a website. Providers manage their own accounts, prices and subscriptions. A Senang account does not give access to other services.') }}</p>
        </div>
        <h2>{{ __('What comes next?') }}</h2>
        <p>{{ __('Senang Hub is a development workspace for verified members to browse the catalogue and manage preferences. Senang ID is a future identity concept. Neither service is open for registration.') }}</p>
        <a href="{{ route('faq') }}">{{ __('Read the FAQs') }} →</a>
    </section>
</x-site.layout>
