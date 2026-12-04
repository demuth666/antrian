import { nadaPanggilAktif } from './nada-panggil';

const KUNCI_AKTIF = 'panduan_suara_aktif';
const KUNCI_KECEPATAN = 'panduan_suara_kecepatan';

const bar = document.querySelector('[data-voice-bar]');
const tombolToggle = document.querySelectorAll('[data-voice-toggle]');
const tombolPemicu = document.querySelectorAll('[data-voice-trigger]');

const didukung = typeof window !== 'undefined'
    && 'speechSynthesis' in window
    && typeof window.SpeechSynthesisUtterance !== 'undefined';

const sembunyikanSemuaKontrol = () => {
    bar?.classList.add('hidden');
    tombolToggle.forEach((el) => el.classList.add('hidden'));
    tombolPemicu.forEach((el) => el.classList.add('hidden'));
};

if (!didukung) {
    sembunyikanSemuaKontrol();
} else if (bar || tombolToggle.length > 0 || tombolPemicu.length > 0) {
    const synth = window.speechSynthesis;
    const i18n = (() => {
        try {
            return JSON.parse(bar?.dataset.i18n || '{}');
        } catch {
            return {};
        }
    })();

    const bacaPenyimpanan = (kunci, bawaan) => {
        try {
            const nilai = localStorage.getItem(kunci);

            return nilai === null ? bawaan : nilai;
        } catch {
            return bawaan;
        }
    };

    const simpanPenyimpanan = (kunci, nilai) => {
        try {
            localStorage.setItem(kunci, nilai);
        } catch {
            // localStorage tidak tersedia (misalnya mode privat ketat).
        }
    };

    const bahasaAktif = () => {
        const lang = (document.documentElement.lang || 'id').toLowerCase();

        return lang.startsWith('en') ? 'en-US' : 'id-ID';
    };

    const pilihSuara = () => {
        const daftar = synth.getVoices();

        if (!daftar || daftar.length === 0) {
            return null;
        }

        const target = bahasaAktif().toLowerCase();
        const awalan = target.split('-')[0];

        const cocokPersis = daftar.filter((v) => v.lang.toLowerCase().replace('_', '-') === target);
        const cocokAwalan = daftar.filter((v) => v.lang.toLowerCase().startsWith(awalan));
        const kandidat = cocokPersis.length > 0 ? cocokPersis : cocokAwalan;

        if (kandidat.length === 0) {
            return null;
        }

        return kandidat.find((v) => /google|natural|neural|microsoft/i.test(v.name)) || kandidat[0];
    };

    let suaraPilihan = pilihSuara();

    if (typeof synth.addEventListener === 'function') {
        synth.addEventListener('voiceschanged', () => {
            suaraPilihan = pilihSuara();
        });
    } else {
        synth.onvoiceschanged = () => {
            suaraPilihan = pilihSuara();
        };
    }

    const ejaNomorAntrian = (nomor) => {
        if (!nomor) {
            return '';
        }

        return nomor
            .trim()
            .replace(/-/g, ' ')
            .replace(/([A-Za-z])(\d)/g, '$1 $2')
            .replace(/(\d)/g, '$1 ')
            .replace(/\s+/g, ' ')
            .trim();
    };

    const ambilTeksLangkah = (elemen) => {
        if (elemen.dataset.voiceDynamic === 'ticket') {
            const templat = elemen.dataset.voiceTemplate || '';
            const ambil = (selector) => document.querySelector(selector)?.textContent?.trim() || '';

            const nomor = ejaNomorAntrian(ambil('#q-num'));
            const nama = ambil('#q-nama');
            const layanan = ambil('#q-layanan');
            const tanggal = ambil('#q-tgl');
            const waktu = ambil('#q-waktu');
            const status = ambil('#status-pill');
            const sisa = ambil('#q-sisa');
            const pesan = ambil('#status-pesan');

            return templat
                .replace(':number', nomor)
                .replace(':name', nama)
                .replace(':service', layanan)
                .replace(':date', tanggal)
                .replace(':time', waktu)
                .replace(':status', status)
                .replace(':remaining', sisa ? `${sisa}.` : '')
                .replace(':message', pesan)
                .replace(/\s+/g, ' ')
                .trim();
        }

        return (elemen.dataset.voiceText || '').trim();
    };

    const ambilDaftarLangkah = (grup = null) => {
        const semua = Array.from(document.querySelectorAll('[data-voice-step]'));

        const hasil = grup
            ? semua.filter((el) => {
                const daftarGrup = (el.dataset.voiceGroup || '').split(/\s+/).filter(Boolean);

                return daftarGrup.includes(grup);
            })
            : semua;

        return hasil
            .map((el, indeks) => ({
                el,
                urutan: el.dataset.voiceOrder !== undefined ? Number(el.dataset.voiceOrder) : indeks + 1000,
                indeks,
            }))
            .sort((a, b) => (a.urutan - b.urutan) || (a.indeks - b.indeks))
            .map((item) => item.el);
    };

    const elJudul = bar?.querySelector('[data-voice-title]');
    const elTeks = bar?.querySelector('[data-voice-caption]');
    const elPenghitung = bar?.querySelector('[data-voice-counter]');
    const btnPrev = bar?.querySelector('[data-voice-prev]');
    const btnPlayPause = bar?.querySelector('[data-voice-play-pause]');
    const btnNext = bar?.querySelector('[data-voice-next]');
    const btnSpeed = bar?.querySelector('[data-voice-speed]');
    const btnClose = bar?.querySelector('[data-voice-close]');

    let modeAktif = bacaPenyimpanan(KUNCI_AKTIF, '0') === '1';
    let kecepatan = bacaPenyimpanan(KUNCI_KECEPATAN, '1') === '0.8' ? 0.8 : 1;
    let antrean = ambilDaftarLangkah();
    let indeksAktif = 0;
    let sedangBerbicara = false;
    let sedangDijeda = false;
    let sedangTur = false;
    let idPemicuAktif = null;
    let sesiId = 0;
    let elemenSorotan = null;
    let timerFokus = null;
    let timerStatusSuara = null;
    let elemenFokusTerakhir = null;

    const bersihkanSorotan = () => {
        if (elemenSorotan) {
            elemenSorotan.classList.remove('is-voice-active');
            elemenSorotan = null;
        }
    };

    const sorotElemen = (elemen) => {
        bersihkanSorotan();

        if (!elemen || elemen.classList.contains('sr-only') || elemen.offsetParent === null) {
            return;
        }

        elemenSorotan = elemen;
        elemen.classList.add('is-voice-active');

        const rect = elemen.getBoundingClientRect();
        const diLuarLayar = rect.top < 80 || rect.bottom > window.innerHeight - 120;

        if (diLuarLayar) {
            const kurangiGerak = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            elemen.scrollIntoView({
                behavior: kurangiGerak ? 'auto' : 'smooth',
                block: 'center',
            });
        }
    };

    const formatPenghitung = (saat, total) => {
        const pola = i18n.step_counter || 'Langkah :current dari :total';

        return pola.replace(':current', String(saat)).replace(':total', String(total));
    };

    const perbaruiTombolPemicu = () => {
        tombolPemicu.forEach((tombol) => {
            const aktif = sedangBerbicara && idPemicuAktif === tombol;
            const labelPutar = tombol.dataset.labelPlay || i18n.listen || 'Dengarkan';
            const labelBerhenti = tombol.dataset.labelStop || i18n.listening || 'Berhenti';
            const labelEl = tombol.querySelector('[data-voice-btn-label]');
            const ikonEl = tombol.querySelector('use');

            tombol.setAttribute('aria-pressed', aktif ? 'true' : 'false');
            tombol.classList.toggle('is-speaking', aktif);

            if (labelEl) {
                labelEl.textContent = aktif ? labelBerhenti : labelPutar;
            }

            if (ikonEl) {
                ikonEl.setAttribute('href', aktif ? '#stop' : '#volume');
            }
        });
    };

    const perbaruiUI = () => {
        tombolToggle.forEach((tombol) => {
            const label = modeAktif
                ? (tombol.dataset.labelDisable || 'Matikan panduan suara')
                : (tombol.dataset.labelEnable || 'Aktifkan panduan suara');

            tombol.setAttribute('aria-pressed', modeAktif ? 'true' : 'false');
            tombol.setAttribute('aria-label', label);
            tombol.setAttribute('title', label);
            tombol.classList.toggle('is-active', modeAktif);
        });

        if (bar) {
            const tampil = modeAktif || sedangBerbicara || sedangDijeda;
            bar.classList.toggle('hidden', !tampil);
            document.body.classList.toggle('has-voice-bar', tampil);

            if (btnPlayPause) {
                const label = sedangBerbicara
                    ? (i18n.pause || 'Jeda')
                    : (sedangDijeda ? (i18n.resume || 'Lanjutkan') : (i18n.play || 'Putar'));
                const teksEl = btnPlayPause.querySelector('[data-voice-play-label]');
                const ikonEl = btnPlayPause.querySelector('use');

                btnPlayPause.setAttribute('aria-label', label);
                btnPlayPause.setAttribute('title', label);

                if (teksEl) {
                    teksEl.textContent = label;
                }

                if (ikonEl) {
                    ikonEl.setAttribute('href', sedangBerbicara ? '#pause' : '#play');
                }
            }

            if (btnPrev) {
                btnPrev.disabled = antrean.length <= 1 || indeksAktif <= 0;
            }

            if (btnNext) {
                btnNext.disabled = antrean.length <= 1 || indeksAktif >= antrean.length - 1;
            }

            if (btnSpeed) {
                const lambat = kecepatan < 1;
                btnSpeed.textContent = lambat
                    ? (i18n.speed_short_slow || '0,8x')
                    : (i18n.speed_short_normal || '1x');
                btnSpeed.setAttribute(
                    'title',
                    lambat ? (i18n.speed_slow || 'Kecepatan lambat') : (i18n.speed_normal || 'Kecepatan normal'),
                );
                btnSpeed.setAttribute('aria-pressed', lambat ? 'true' : 'false');
            }
        }

        perbaruiTombolPemicu();
    };

    const tampilkanKeterangan = (judul, teks, counter = '') => {
        if (elJudul) {
            elJudul.textContent = judul;
        }

        if (elTeks) {
            elTeks.textContent = teks;
        }

        if (elPenghitung) {
            elPenghitung.textContent = counter;
            elPenghitung.classList.toggle('hidden', counter === '');
        }
    };

    const hentikanSuara = ({ tetapTampil = true, jeda = false } = {}) => {
        sesiId += 1;
        clearTimeout(timerStatusSuara);
        synth.cancel();
        sedangBerbicara = false;
        sedangDijeda = jeda;

        if (!jeda) {
            sedangTur = false;
            idPemicuAktif = null;
            bersihkanSorotan();
        }

        if (!tetapTampil) {
            modeAktif = false;
            simpanPenyimpanan(KUNCI_AKTIF, '0');
        }

        perbaruiUI();
    };

    const ucapkanTeks = (teks, { onSelesai = null } = {}) => {
        if (!teks) {
            if (onSelesai) {
                onSelesai();
            }

            return;
        }

        sesiId += 1;
        const sesiSaatIni = sesiId;
        synth.cancel();

        const ujaran = new SpeechSynthesisUtterance(teks);
        ujaran.lang = bahasaAktif();
        ujaran.rate = kecepatan;
        ujaran.pitch = 1;

        if (!suaraPilihan) {
            suaraPilihan = pilihSuara();
        }

        if (suaraPilihan) {
            ujaran.voice = suaraPilihan;
        }

        sedangBerbicara = true;
        sedangDijeda = false;
        perbaruiUI();

        ujaran.onend = () => {
            if (sesiSaatIni !== sesiId) {
                return;
            }

            sedangBerbicara = false;

            if (onSelesai) {
                onSelesai();
            } else {
                idPemicuAktif = null;
                bersihkanSorotan();
                perbaruiUI();
            }
        };

        ujaran.onerror = () => {
            if (sesiSaatIni !== sesiId) {
                return;
            }

            sedangBerbicara = false;
            sedangTur = false;
            idPemicuAktif = null;
            bersihkanSorotan();
            perbaruiUI();
        };

        synth.speak(ujaran);
    };

    const putarLangkahPadaIndeks = (indeks, { lanjutOtomatis = true } = {}) => {
        if (antrean.length === 0) {
            return;
        }

        const targetIndeks = Math.max(0, Math.min(indeks, antrean.length - 1));
        indeksAktif = targetIndeks;
        sedangTur = lanjutOtomatis;

        const elemen = antrean[targetIndeks];
        const judul = elemen.dataset.voiceTitle || i18n.toggle_label || 'Panduan suara';
        const teks = ambilTeksLangkah(elemen);
        const counter = antrean.length > 1 ? formatPenghitung(targetIndeks + 1, antrean.length) : '';

        tampilkanKeterangan(judul, teks, counter);
        sorotElemen(elemen);
        perbaruiUI();

        ucapkanTeks(teks, {
            onSelesai: () => {
                if (lanjutOtomatis && indeksAktif + 1 < antrean.length) {
                    putarLangkahPadaIndeks(indeksAktif + 1, { lanjutOtomatis: true });

                    return;
                }

                sedangTur = false;
                idPemicuAktif = null;
                bersihkanSorotan();
                perbaruiUI();
            },
        });
    };

    const mulaiPanduanHalaman = (pemicu = null) => {
        antrean = ambilDaftarLangkah();
        idPemicuAktif = pemicu;

        if (antrean.length === 0) {
            tampilkanKeterangan(i18n.toggle_label || 'Panduan suara', i18n.ready || '', '');
            perbaruiUI();

            return;
        }

        putarLangkahPadaIndeks(0, { lanjutOtomatis: true });
    };

    const aktifkanAtauMatikanMode = () => {
        if (modeAktif) {
            hentikanSuara({ tetapTampil: false });

            return;
        }

        modeAktif = true;
        simpanPenyimpanan(KUNCI_AKTIF, '1');
        mulaiPanduanHalaman();
    };

    tombolToggle.forEach((tombol) => {
        tombol.addEventListener('click', aktifkanAtauMatikanMode);
    });

    tombolPemicu.forEach((tombol) => {
        tombol.addEventListener('click', () => {
            if (sedangBerbicara && idPemicuAktif === tombol) {
                hentikanSuara({ tetapTampil: modeAktif });

                return;
            }

            const jenis = tombol.dataset.voiceTrigger;

            if (jenis === 'group') {
                const grup = tombol.dataset.voiceGroup || null;
                const daftar = ambilDaftarLangkah(grup);

                if (daftar.length === 0) {
                    return;
                }

                antrean = daftar;
                idPemicuAktif = tombol;
                putarLangkahPadaIndeks(0, { lanjutOtomatis: true });

                return;
            }

            if (jenis === 'step') {
                const stepId = tombol.dataset.voiceStepTarget;
                const elemen = stepId
                    ? document.querySelector(`[data-voice-step="${CSS.escape(stepId)}"]`)
                    : tombol.closest('[data-voice-step]');

                if (!elemen) {
                    return;
                }

                antrean = [elemen];
                idPemicuAktif = tombol;
                putarLangkahPadaIndeks(0, { lanjutOtomatis: false });

                return;
            }

            mulaiPanduanHalaman(tombol);
        });
    });

    btnPlayPause?.addEventListener('click', () => {
        if (sedangBerbicara) {
            hentikanSuara({ tetapTampil: true, jeda: true });

            return;
        }

        if (antrean.length === 0) {
            antrean = ambilDaftarLangkah();
        }

        if (antrean.length > 0) {
            putarLangkahPadaIndeks(sedangDijeda ? indeksAktif : 0, { lanjutOtomatis: true });
        }
    });

    btnPrev?.addEventListener('click', () => {
        if (antrean.length > 0 && indeksAktif > 0) {
            putarLangkahPadaIndeks(indeksAktif - 1, { lanjutOtomatis: true });
        }
    });

    btnNext?.addEventListener('click', () => {
        if (antrean.length > 0 && indeksAktif + 1 < antrean.length) {
            putarLangkahPadaIndeks(indeksAktif + 1, { lanjutOtomatis: true });
        }
    });

    btnSpeed?.addEventListener('click', () => {
        kecepatan = kecepatan < 1 ? 1 : 0.8;
        simpanPenyimpanan(KUNCI_KECEPATAN, String(kecepatan));

        if (sedangBerbicara && antrean.length > 0) {
            putarLangkahPadaIndeks(indeksAktif, { lanjutOtomatis: sedangTur });
        } else {
            perbaruiUI();
        }
    });

    btnClose?.addEventListener('click', () => {
        hentikanSuara({ tetapTampil: false });
    });

    document.addEventListener('keydown', (event) => {
        if (event.altKey && event.shiftKey && event.key.toLowerCase() === 's') {
            event.preventDefault();
            aktifkanAtauMatikanMode();
        }
    });

    const ambilLabelBidang = (field) => {
        if (!field) {
            return '';
        }

        if (field.type === 'radio' || field.type === 'checkbox') {
            const teksOpsi = field.closest('label')?.textContent?.trim() || '';
            const grup = field.closest('[role="radiogroup"], [role="group"]');
            const judulId = grup?.getAttribute('aria-labelledby');
            const judulGrup = judulId ? document.getElementById(judulId)?.textContent?.trim() : '';

            return [judulGrup, teksOpsi].filter(Boolean).join(', ');
        }

        const label = field.id ? document.querySelector(`label[for="${CSS.escape(field.id)}"]`) : null;
        const teksLabel = label?.textContent?.replace(/\s+/g, ' ').trim() || field.getAttribute('aria-label') || '';

        if (!teksLabel) {
            return '';
        }

        const bagian = [i18n.field_prefix ? `${i18n.field_prefix} ${teksLabel}` : teksLabel];

        if (field.required && i18n.required) {
            bagian.push(i18n.required);
        }

        return bagian.join(', ');
    };

    document.addEventListener('focusin', (event) => {
        if (!modeAktif || sedangTur) {
            return;
        }

        const target = event.target;

        if (!(target instanceof HTMLElement)) {
            return;
        }

        if (!target.matches('main input, main select, main textarea')) {
            return;
        }

        if (target === elemenFokusTerakhir) {
            return;
        }

        elemenFokusTerakhir = target;
        clearTimeout(timerFokus);

        timerFokus = setTimeout(() => {
            if (!modeAktif || sedangTur) {
                return;
            }

            const teks = ambilLabelBidang(target);

            if (teks) {
                tampilkanKeterangan(i18n.toggle_label || 'Panduan suara', teks, '');
                ucapkanTeks(teks);
            }
        }, 250);
    });

    window.addEventListener('antrian:validasi-gagal', (event) => {
        const pesan = event.detail?.pesan;

        if (!modeAktif || !pesan) {
            return;
        }

        tampilkanKeterangan(i18n.toggle_label || 'Panduan suara', pesan, '');
        ucapkanTeks(pesan);
    });

    window.addEventListener('antrian:status-berubah', (event) => {
        if (!modeAktif) {
            return;
        }

        const detail = event.detail || {};
        const awalan = i18n.status_changed_prefix || 'Pembaruan status antrian.';
        const teks = [awalan, detail.status_label, detail.pesan].filter(Boolean).join(' ');

        if (teks) {
            tampilkanKeterangan(detail.status_label || awalan, detail.pesan || teks, '');
            clearTimeout(timerStatusSuara);

            if (detail.status === 'dipanggil' && nadaPanggilAktif()) {
                const sesiSebelum = sesiId;
                timerStatusSuara = setTimeout(() => {
                    if (modeAktif && sesiId === sesiSebelum) {
                        ucapkanTeks(teks);
                    }
                }, 1450);
            } else {
                ucapkanTeks(teks);
            }
        }
    });

    window.addEventListener('beforeunload', () => {
        synth.cancel();
    });

    // Inisialisasi tampilan awal bar bila mode aktif dari halaman sebelumnya.
    if (modeAktif) {
        const langkahAwal = antrean[0];
        const judulAwal = langkahAwal?.dataset.voiceTitle || i18n.toggle_label || 'Panduan suara';
        const teksAwal = i18n.ready || '';
        const counterAwal = antrean.length > 1 ? formatPenghitung(1, antrean.length) : '';

        tampilkanKeterangan(judulAwal, teksAwal, counterAwal);
    }

    perbaruiUI();
}
