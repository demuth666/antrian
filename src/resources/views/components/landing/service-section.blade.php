<section id="layanan" class="service">
    <div class="service-backdrop noprint" aria-hidden="true">
        <img
            src="{{ asset('images/antri.jpg') }}"
            alt=""
            width="2528"
            height="1686"
            loading="lazy"
            decoding="async"
        >
    </div>

    <div class="wrap">
        <div class="service-copy">
            <x-ui.kicker>{{ __('landing.service.kicker') }}</x-ui.kicker>
            <h2>{{ __('landing.service.heading') }}</h2>
            <p class="lead">{{ __('landing.service.lead') }}</p>
            <x-ui.button href="#cara" variant="outline">{{ __('landing.cta.view_steps') }}</x-ui.button>
        </div>
    </div>
</section>
