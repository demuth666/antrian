@props([
    'trigger' => 'all',
    'group' => null,
    'stepTarget' => null,
    'label' => null,
    'stopLabel' => null,
    'size' => 'md',
])

@php
    $label ??= __('voice.controls.listen');
    $stopLabel ??= __('voice.controls.listening');
@endphp

<button
    type="button"
    {{ $attributes->class(['voice-btn', 'voice-btn--sm' => $size === 'sm', 'noprint']) }}
    data-voice-trigger="{{ $trigger }}"
    @if ($group) data-voice-group="{{ $group }}" @endif
    @if ($stepTarget) data-voice-step-target="{{ $stepTarget }}" @endif
    data-label-play="{{ $label }}"
    data-label-stop="{{ $stopLabel }}"
    aria-pressed="false"
>
    <x-icon name="volume" />
    <span data-voice-btn-label>{{ $label }}</span>
</button>
