@php
    $voiceI18n = [
        'toggle_label' => __('voice.toggle.label'),
        'play' => __('voice.controls.play'),
        'pause' => __('voice.controls.pause'),
        'resume' => __('voice.controls.resume'),
        'stop' => __('voice.controls.stop'),
        'listen' => __('voice.controls.listen'),
        'listening' => __('voice.controls.listening'),
        'speed_normal' => __('voice.controls.speed_normal'),
        'speed_slow' => __('voice.controls.speed_slow'),
        'speed_short_normal' => __('voice.controls.speed_short_normal'),
        'speed_short_slow' => __('voice.controls.speed_short_slow'),
        'step_counter' => __('voice.controls.step_counter'),
        'ready' => __('voice.controls.ready'),
        'field_prefix' => __('voice.controls.field_prefix'),
        'required' => __('voice.controls.required'),
        'status_changed_prefix' => __('voice.ticket.status_changed_prefix'),
    ];
@endphp

<aside
    class="voice-bar noprint hidden"
    role="region"
    aria-label="{{ __('voice.controls.bar_aria') }}"
    data-voice-bar
    data-i18n="{{ json_encode($voiceI18n, JSON_UNESCAPED_UNICODE) }}"
>
    <div class="voice-bar-copy">
        <div class="voice-bar-meta">
            <span class="voice-bar-badge">
                <x-icon name="volume" />
                <span data-voice-title>{{ __('voice.toggle.label') }}</span>
            </span>
            <span class="voice-bar-counter hidden" data-voice-counter></span>
        </div>
        <p class="voice-bar-caption" data-voice-caption aria-live="polite">{{ __('voice.controls.ready') }}</p>
    </div>

    <div class="voice-bar-controls">
        <button
            type="button"
            class="voice-bar-btn"
            data-voice-prev
            aria-label="{{ __('voice.controls.prev') }}"
            title="{{ __('voice.controls.prev') }}"
            disabled
        >
            <x-icon name="chevron-left" />
        </button>

        <button
            type="button"
            class="voice-bar-btn voice-bar-btn--primary"
            data-voice-play-pause
            aria-label="{{ __('voice.controls.play') }}"
            title="{{ __('voice.controls.play') }}"
        >
            <x-icon name="play" />
            <span data-voice-play-label>{{ __('voice.controls.play') }}</span>
        </button>

        <button
            type="button"
            class="voice-bar-btn"
            data-voice-next
            aria-label="{{ __('voice.controls.next') }}"
            title="{{ __('voice.controls.next') }}"
            disabled
        >
            <x-icon name="chevron-right" />
        </button>

        <button
            type="button"
            class="voice-bar-btn voice-bar-btn--speed"
            data-voice-speed
            aria-pressed="false"
            aria-label="{{ __('voice.controls.speed_toggle_aria') }}"
            title="{{ __('voice.controls.speed_normal') }}"
        >{{ __('voice.controls.speed_short_normal') }}</button>

        <button
            type="button"
            class="voice-bar-btn voice-bar-btn--close"
            data-voice-close
            aria-label="{{ __('voice.controls.close') }}"
            title="{{ __('voice.controls.close') }}"
        >
            <x-icon name="close" />
        </button>
    </div>
</aside>
