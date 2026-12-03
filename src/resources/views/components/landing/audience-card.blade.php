@props([
    'icon',
    'title',
    'code' => null,
    'lead' => false,
    'wide' => false,
])

<article {{ $attributes->class(['audience-card', 'is-lead' => $lead, 'is-wide' => $wide]) }}>
    <div class="audience-card-top">
        @if ($code)
            <span class="audience-code">{{ $code }}</span>
        @endif

        <span class="audience-icon" aria-hidden="true">
            <x-icon :name="$icon" />
        </span>
    </div>

    <div class="audience-card-body">
        <h3>{{ $title }}</h3>
        <p>{{ $slot }}</p>
    </div>

    @isset($footer)
        <div class="audience-card-foot">
            {{ $footer }}
        </div>
    @endisset
</article>
