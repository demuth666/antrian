<section class="hero">
    <div class="hero-backdrop" aria-hidden="true">
        <img
            src="{{ asset('images/bg.jpg') }}"
            alt=""
            width="2728"
            height="1536"
            decoding="async"
            fetchpriority="high"
        >
    </div>

    <div class="wrap">
        <div class="hero-copy">
            <x-ui.kicker>{{ __('landing.hero.kicker') }}</x-ui.kicker>
            <h1>{{ __('landing.hero.title_before') }} <br><span class="hl">{{ __('landing.hero.title_highlight') }}</span>{{ __('landing.hero.title_after') }}</h1>
            <p class="hero-longname">{{ __('landing.hero.long_name') }}</p>
            <p class="hero-tagline">{{ __('landing.hero.tagline') }}</p>
            <p class="hero-desc">{{ __('landing.hero.lead') }}</p>
            <div class="cta">
                <x-ui.button :href="route('register')" variant="accent">{{ __('landing.cta.register') }}</x-ui.button>
                <x-ui.button :href="route('check-queue')" variant="outline">{{ __('landing.cta.check') }}</x-ui.button>
            </div>
            <p class="hero-help">
                <x-icon name="info" />
                <span>{{ __('landing.hero.help') }}</span>
            </p>
        </div>

        <div class="hero-visual">
            <x-landing.ticket-preview />
        </div>
    </div>
</section>
