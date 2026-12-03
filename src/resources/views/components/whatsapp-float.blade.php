@props([
    'message' => null,
])

@php
    $whatsappRaw = config('layanan.instansi.whatsapp');
    $whatsappValid = is_string($whatsappRaw) && $whatsappRaw !== '' && ! str_starts_with($whatsappRaw, '[');
    $whatsappNomor = $whatsappValid ? \App\Support\Identitas::normalisasiHp($whatsappRaw) : '';

    $pesanBawaan = config('layanan.instansi.whatsapp_pesan');
    $pesan = filled($message)
        ? (string) $message
        : (filled($pesanBawaan) ? (string) $pesanBawaan : __('common.whatsapp.default_message'));

    $waUrl = $whatsappNomor !== ''
        ? 'https://wa.me/'.$whatsappNomor.'?'.http_build_query(['text' => $pesan], '', '&', PHP_QUERY_RFC3986)
        : null;
@endphp

@if ($waUrl)
    <a
        class="wa-float noprint"
        href="{{ $waUrl }}"
        target="_blank"
        rel="noopener noreferrer"
        aria-label="{{ __('common.whatsapp.aria') }}"
        title="{{ __('common.whatsapp.label') }}"
    >
        <span class="wa-float-label" aria-hidden="true">{{ __('common.whatsapp.label') }}</span>
        <x-icon name="whatsapp" />
    </a>
@endif
