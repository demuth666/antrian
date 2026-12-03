<section id="cara" class="steps">
    <div class="steps-backdrop noprint" aria-hidden="true">
        <img
            src="{{ asset('images/step.jpg') }}"
            alt=""
            width="2386"
            height="1792"
            loading="lazy"
            decoding="async"
        >
    </div>

    <div class="wrap">
        <div class="steps-head">
            <x-ui.kicker>{{ __('landing.steps.kicker') }}</x-ui.kicker>
            <h2>{{ __('landing.steps.heading') }}</h2>
            <x-voice-button
                trigger="group"
                group="cara"
                :label="__('voice.home.listen_steps')"
                size="sm"
                class="steps-voice-btn"
            />
        </div>

        <div class="steps-grid">
            <x-landing.step-card
                number="01"
                :title="__('landing.steps.register_title')"
                data-voice-step="home-step-1"
                data-voice-group="cara"
                :data-voice-title="__('voice.home.steps.step_1.title')"
                :data-voice-text="__('voice.home.steps.step_1.text')"
            >
                <p>{{ __('landing.steps.register_body') }}</p>

                <x-slot:actions>
                    <x-ui.button :href="route('register')" variant="accent">{{ __('landing.cta.register') }}</x-ui.button>
                </x-slot:actions>
            </x-landing.step-card>

            <x-landing.step-card
                number="02"
                :title="__('landing.steps.assistance_title')"
                data-voice-step="home-step-2"
                data-voice-group="cara"
                :data-voice-title="__('voice.home.steps.step_2.title')"
                :data-voice-text="__('voice.home.steps.step_2.text')"
            >
                <p>{{ __('landing.steps.assistance_body') }}</p>
            </x-landing.step-card>

            <x-landing.step-card
                number="03"
                :title="__('landing.steps.come_title')"
                data-voice-step="home-step-3"
                data-voice-group="cara"
                :data-voice-title="__('voice.home.steps.step_3.title')"
                :data-voice-text="__('voice.home.steps.step_3.text')"
            >
                <p>{{ __('landing.steps.come_body') }}</p>
            </x-landing.step-card>
        </div>
    </div>
</section>
