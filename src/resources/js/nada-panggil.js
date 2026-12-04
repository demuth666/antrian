const KUNCI_NADA_AKTIF = 'nada_panggil_aktif';
const POLA_GETAR = [180, 90, 180, 90, 260];
const NADA_DING_DONG = [
    { frekuensi: 783.99, tunda: 0.02, durasi: 0.38 },
    { frekuensi: 659.25, tunda: 0.24, durasi: 0.5 },
    { frekuensi: 783.99, tunda: 0.62, durasi: 0.38 },
    { frekuensi: 659.25, tunda: 0.84, durasi: 0.6 },
];

const AudioCtx = typeof window !== 'undefined'
    ? (window.AudioContext || window.webkitAudioContext || null)
    : null;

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

export const nadaPanggilAktif = () => bacaPenyimpanan(KUNCI_NADA_AKTIF, '1') !== '0';

let konteksAudio = null;
let terakhirDiputar = 0;
let panggilanTertunda = false;

const tombolToggle = document.querySelectorAll('[data-nada-toggle]');
const tombolTes = document.querySelectorAll('[data-nada-test]');
const panelTerblokir = document.querySelectorAll('[data-nada-blocked]');

const pastikanKonteksAudio = () => {
    if (!AudioCtx) {
        return null;
    }

    if (!konteksAudio || konteksAudio.state === 'closed') {
        konteksAudio = new AudioCtx();
    }

    return konteksAudio;
};

const bukaKunciAudio = async () => {
    const ctx = pastikanKonteksAudio();

    if (!ctx) {
        return null;
    }

    if (ctx.state === 'suspended') {
        try {
            await ctx.resume();
        } catch {
            return ctx;
        }
    }

    // Buffer senyap 1 sampel membantu membuka kunci audio pada iOS Safari.
    try {
        const buffer = ctx.createBuffer(1, 1, 22050);
        const sumber = ctx.createBufferSource();
        sumber.buffer = buffer;
        sumber.connect(ctx.destination);
        sumber.start(0);
    } catch {
        // Abaikan bila gagal membuat buffer senyap.
    }

    return ctx;
};

const mainkanNadaBell = (ctx) => {
    const sekarang = ctx.currentTime;
    const master = ctx.createGain();
    master.gain.setValueAtTime(0.32, sekarang);
    master.connect(ctx.destination);

    NADA_DING_DONG.forEach(({ frekuensi, tunda, durasi }) => {
        const mulai = sekarang + tunda;
        const selesai = mulai + durasi;

        const osilatorUtama = ctx.createOscillator();
        const osilatorHarmoni = ctx.createOscillator();
        const gainUtama = ctx.createGain();
        const gainHarmoni = ctx.createGain();

        osilatorUtama.type = 'sine';
        osilatorUtama.frequency.setValueAtTime(frekuensi, mulai);

        osilatorHarmoni.type = 'triangle';
        osilatorHarmoni.frequency.setValueAtTime(frekuensi * 2, mulai);

        gainUtama.gain.setValueAtTime(0.0001, mulai);
        gainUtama.gain.linearRampToValueAtTime(0.85, mulai + 0.015);
        gainUtama.gain.exponentialRampToValueAtTime(0.0001, selesai);

        gainHarmoni.gain.setValueAtTime(0.0001, mulai);
        gainHarmoni.gain.linearRampToValueAtTime(0.14, mulai + 0.015);
        gainHarmoni.gain.exponentialRampToValueAtTime(0.0001, mulai + durasi * 0.65);

        osilatorUtama.connect(gainUtama);
        osilatorHarmoni.connect(gainHarmoni);
        gainUtama.connect(master);
        gainHarmoni.connect(master);

        osilatorUtama.start(mulai);
        osilatorHarmoni.start(mulai);
        osilatorUtama.stop(selesai + 0.02);
        osilatorHarmoni.stop(selesai + 0.02);
    });
};

const aturTampilanTerblokir = (tampil) => {
    panelTerblokir.forEach((el) => {
        el.hidden = !tampil;
    });
};

const perbaruiKontrolUI = () => {
    const aktif = nadaPanggilAktif();

    if (!AudioCtx) {
        tombolToggle.forEach((el) => el.classList.add('hidden'));
        tombolTes.forEach((el) => el.classList.add('hidden'));
        aturTampilanTerblokir(false);

        return;
    }

    tombolToggle.forEach((tombol) => {
        const label = aktif
            ? (tombol.dataset.labelOn || 'Nada panggil aktif')
            : (tombol.dataset.labelOff || 'Nada panggil mati');
        const ariaLabel = aktif
            ? (tombol.dataset.ariaOff || label)
            : (tombol.dataset.ariaOn || label);
        const labelEl = tombol.querySelector('[data-nada-label]');
        const ikonEl = tombol.querySelector('use');

        tombol.setAttribute('aria-pressed', aktif ? 'true' : 'false');
        tombol.setAttribute('aria-label', ariaLabel);
        tombol.setAttribute('title', ariaLabel);
        tombol.classList.toggle('is-active', aktif);

        if (labelEl) {
            labelEl.textContent = label;
        }

        if (ikonEl) {
            ikonEl.setAttribute('href', aktif ? '#bell' : '#bell-off');
        }
    });

    tombolTes.forEach((tombol) => {
        tombol.disabled = !aktif;
    });

    if (!aktif) {
        panggilanTertunda = false;
        aturTampilanTerblokir(false);
    }
};

export const putarNadaPanggil = async ({ paksa = false, getar = true } = {}) => {
    if (!paksa && !nadaPanggilAktif()) {
        return false;
    }

    const sekarangMs = Date.now();

    if (!paksa && sekarangMs - terakhirDiputar < 1200) {
        return false;
    }

    if (getar && typeof navigator !== 'undefined' && typeof navigator.vibrate === 'function') {
        try {
            navigator.vibrate(POLA_GETAR);
        } catch {
            // Abaikan bila getar tidak diizinkan.
        }
    }

    const ctx = await bukaKunciAudio();

    if (!ctx || ctx.state !== 'running') {
        if (!paksa) {
            panggilanTertunda = true;
            aturTampilanTerblokir(true);
        }

        return false;
    }

    terakhirDiputar = sekarangMs;
    panggilanTertunda = false;
    aturTampilanTerblokir(false);
    mainkanNadaBell(ctx);

    return true;
};

const tanganiInteraksiAwal = async () => {
    const ctx = await bukaKunciAudio();

    if (panggilanTertunda && ctx && ctx.state === 'running') {
        await putarNadaPanggil({ getar: false });
    }
};

if (AudioCtx) {
    ['pointerdown', 'touchstart', 'keydown'].forEach((namaEvent) => {
        document.addEventListener(namaEvent, tanganiInteraksiAwal, { passive: true });
    });
}

tombolToggle.forEach((tombol) => {
    tombol.addEventListener('click', async () => {
        const aktifBaru = !nadaPanggilAktif();
        simpanPenyimpanan(KUNCI_NADA_AKTIF, aktifBaru ? '1' : '0');
        perbaruiKontrolUI();

        if (aktifBaru) {
            await putarNadaPanggil({ paksa: true, getar: false });
        }
    });
});

tombolTes.forEach((tombol) => {
    tombol.addEventListener('click', async () => {
        await putarNadaPanggil({ paksa: true, getar: false });
    });
});

panelTerblokir.forEach((tombol) => {
    tombol.addEventListener('click', async () => {
        panggilanTertunda = false;
        aturTampilanTerblokir(false);
        await putarNadaPanggil({ paksa: true, getar: false });
    });
});

window.addEventListener('antrian:status-berubah', (event) => {
    const detail = event.detail || {};

    if (detail.status === 'dipanggil' && (detail.status_sebelumnya !== 'dipanggil' || detail.panggilan_baru)) {
        putarNadaPanggil();
    }
});

perbaruiKontrolUI();

if (document.querySelector('[data-nada-panggil]')) {
    putarNadaPanggil();
}
