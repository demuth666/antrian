@props([
    'number',
    'title',
    'description' => null,
    'headingId' => null,
    'voiceStep' => null,
    'voiceTitle' => null,
    'voiceText' => null,
])

<section
    @if ($headingId) aria-labelledby="{{ $headingId }}" @endif
    @if ($voiceText)
        data-voice-step="{{ $voiceStep ?? 'step-'.$number }}"
        data-voice-title="{{ $voiceTitle ?? $title }}"
        data-voice-text="{{ $voiceText }}"
    @endif
    {{ $attributes->class('form-step') }}
>
    <div class="form-step-head">
        <span class="form-step-no" aria-hidden="true">{{ $number }}</span>
        <h2 @if ($headingId) id="{{ $headingId }}" @endif>{{ $title }}</h2>

        @if ($description)
            <p class="form-step-sub">{{ $description }}</p>
        @endif

        @if ($voiceText)
            <x-voice-button
                trigger="step"
                :step-target="$voiceStep ?? 'step-'.$number"
                :label="__('voice.register.listen_step', ['number' => ltrim((string) $number, '0') ?: $number])"
                size="sm"
                class="form-step-voice"
            />
        @endif
    </div>

    <div class="form-step-body">
        {{ $slot }}
    </div>
</section>
