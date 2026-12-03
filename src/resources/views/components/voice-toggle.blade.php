<button
    class="voice-toggle noprint"
    type="button"
    data-voice-toggle
    aria-pressed="false"
    aria-label="{{ __('voice.toggle.enable') }}"
    title="{{ __('voice.toggle.enable') }}"
    data-label-enable="{{ __('voice.toggle.enable') }}"
    data-label-disable="{{ __('voice.toggle.disable') }}"
>
    <x-icon name="volume" />
    <span class="voice-toggle-text">{{ __('voice.toggle.short') }}</span>
</button>
