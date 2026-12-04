<x-layout.app
    :title="__('queue.show.title', ['number' => $antrian->nomor_tampil])"
    :description="__('queue.show.description')"
    :skip-text="__('common.skip_to_content')"
    font-set="public"
    body-class="landing"
    robots="noindex"
    :whatsapp-message="__('common.whatsapp.ticket_message', ['number' => $antrian->nomor_tampil, 'service' => $antrian->layanan->nama])"
>
    <x-site-header>
        <div class="ticket-header-actions">
            <x-ui.button
                type="button"
                variant="accent"
                size="sm"
                data-unduh-tiket
                data-i18n="{{ json_encode([
                    'download' => __('queue.show.download'),
                    'priority' => __('queue.ticket.priority'),
                    'ticket_label' => __('queue.js.ticket_label'),
                    'number_label' => __('queue.js.number_label'),
                    'scan' => __('queue.js.scan'),
                    'name' => __('queue.js.name'),
                    'service' => __('queue.js.service'),
                    'date' => __('queue.js.date'),
                    'time' => __('queue.js.time'),
                    'show' => __('queue.js.show'),
                    'save' => __('queue.js.save'),
                    'preparing' => __('queue.js.preparing'),
                    'downloaded' => __('queue.js.downloaded'),
                    'failed' => __('queue.js.failed'),
                    'filename' => __('queue.js.filename'),
                ], JSON_UNESCAPED_UNICODE) }}"
            >{{ __('queue.show.download') }}</x-ui.button>
            <x-ui.button :href="route('register')" variant="outline" size="sm">{{ __('queue.show.new_registration') }}</x-ui.button>
        </div>
    </x-site-header>

    @if (session('status'))
        <x-notice-bar role="status">{{ session('status') }}</x-notice-bar>
    @endif

    <main
        id="isi"
        class="wrap ticket-page"
        data-antrian
        data-kode="{{ $antrian->kode }}"
        data-status="{{ $antrian->status->value }}"
        data-dipanggil-at="{{ $antrian->dipanggil_at?->toIso8601String() ?? '' }}"
        data-poll-url="{{ route('api.queue.now-serving', ['kode' => $antrian->kode]) }}"
        data-terminal="{{ $antrian->status->terminal() ? '1' : '0' }}"
    >
        <header
            class="ticket-intro"
            data-voice-step="ticket-next"
            data-voice-order="2"
            data-voice-title="{{ __('voice.ticket.steps.save.title') }}"
            data-voice-text="{{ __('voice.ticket.steps.save.text') }}"
        >
            <div class="ticket-intro-head">
                <x-ui.kicker>{{ __('queue.show.kicker') }}</x-ui.kicker>
                <h1>{{ __('queue.show.heading') }}</h1>
            </div>

            <div class="ticket-intro-aside">
                <p class="lead">{{ __('queue.show.lead') }}</p>
                <div class="ticket-intro-actions">
                    <x-voice-button trigger="all" :label="__('voice.ticket.listen_ticket')" size="sm" class="intro-voice-btn" />

                    @if (! $antrian->status->terminal())
                        <button
                            type="button"
                            class="voice-btn voice-btn--sm nada-toggle is-active"
                            data-nada-toggle
                            aria-pressed="true"
                            aria-label="{{ __('queue.ringtone.disable_aria') }}"
                            title="{{ __('queue.ringtone.disable_aria') }}"
                            data-label-on="{{ __('queue.ringtone.active') }}"
                            data-label-off="{{ __('queue.ringtone.muted') }}"
                            data-aria-on="{{ __('queue.ringtone.enable_aria') }}"
                            data-aria-off="{{ __('queue.ringtone.disable_aria') }}"
                        >
                            <x-icon name="bell" />
                            <span data-nada-label>{{ __('queue.ringtone.active') }}</span>
                        </button>

                        <button
                            type="button"
                            class="voice-btn voice-btn--sm nada-test"
                            data-nada-test
                            aria-label="{{ __('queue.ringtone.test_aria') }}"
                            title="{{ __('queue.ringtone.test_aria') }}"
                        >
                            <x-icon name="play" />
                            <span>{{ __('queue.ringtone.test') }}</span>
                        </button>
                    @endif
                </div>

                @if (! $antrian->status->terminal())
                    <button
                        type="button"
                        class="nada-blocked"
                        data-nada-blocked
                        hidden
                    >
                        <x-icon name="bell" />
                        <span>{{ __('queue.ringtone.blocked') }}</span>
                    </button>
                @endif
            </div>
        </header>

        <x-antrian.ticket
            :nomor-tampil="$antrian->nomor_tampil"
            :nama="$antrian->nama_samar"
            :layanan="$antrian->layanan->nama"
            :tanggal="$antrian->tanggal->locale(app()->getLocale())->translatedFormat('l, j F Y')"
            :waktu="$antrian->waktu_layanan ?? '—'"
            :status="$antrian->status"
            :status-pesan="$statusPesan"
            :sisa-teks="$sisaTeks"
            :qr-svg="$qrSvg"
            data-voice-step="ticket-summary"
            data-voice-order="1"
            data-voice-dynamic="ticket"
            :data-voice-title="__('voice.ticket.steps.summary.title')"
            :data-voice-template="__('voice.ticket.summary_template')"
        />

        <x-antrian.review :antrian="$antrian" :open="session('buka_ulasan', false)" />

        <x-antrian.now-serving :lokets="$lokets" />
    </main>

    <x-site-footer />
</x-layout.app>
