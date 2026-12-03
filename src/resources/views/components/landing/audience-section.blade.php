<section id="untuk-siapa" class="audience">
    <div class="wrap">
        <div class="audience-head">
            <x-ui.kicker>{{ __('landing.audience.kicker') }}</x-ui.kicker>
            <h2>{{ __('landing.audience.heading') }}</h2>
        </div>

        <div class="audience-bento">
            <x-landing.audience-card
                code="01"
                icon="wheel"
                :title="__('landing.audience.disability_title')"
                lead
                wide
            >
                {{ __('landing.audience.disability_body') }}

                <x-slot:footer>
                    <ul class="audience-tags">
                        @foreach (__('landing.audience.disability_items') as $item)
                            <li>{{ $item }}</li>
                        @endforeach
                    </ul>
                </x-slot:footer>
            </x-landing.audience-card>

            <x-landing.audience-card
                code="02"
                icon="cane"
                :title="__('landing.audience.elderly_title')"
            >
                {{ __('landing.audience.elderly_body') }}

                <x-slot:footer>
                    <div class="audience-stat">
                        <strong>{{ __('landing.audience.elderly_figure') }}</strong>
                        <span>{{ __('landing.audience.elderly_unit') }}</span>
                    </div>
                </x-slot:footer>
            </x-landing.audience-card>

            <x-landing.audience-card
                code="03"
                icon="heart"
                :title="__('landing.audience.pregnancy_title')"
            >
                {{ __('landing.audience.pregnancy_body') }}

                <x-slot:footer>
                    <ul class="audience-tags audience-tags-two">
                        @foreach (__('landing.audience.pregnancy_items') as $item)
                            <li>{{ $item }}</li>
                        @endforeach
                    </ul>
                </x-slot:footer>
            </x-landing.audience-card>

            <x-landing.audience-card
                code="04"
                icon="shield"
                :title="__('landing.audience.vulnerable_title')"
                wide
            >
                {{ __('landing.audience.vulnerable_body') }}

                <x-slot:footer>
                    <ul class="audience-tags audience-tags-three">
                        @foreach (__('landing.audience.vulnerable_items') as $item)
                            <li>{{ $item }}</li>
                        @endforeach
                    </ul>
                </x-slot:footer>
            </x-landing.audience-card>
        </div>
    </div>
</section>
