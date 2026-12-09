const form = document.querySelector('#form-pendaftaran');

if (form) {
    const rentanRow = document.querySelector('#rentan-row');
    const rentanInput = document.querySelector('#keterangan-rentan');
    const error = document.querySelector('#err');

    const syncKeteranganRentan = () => {
        const kategori = form.querySelector('input[name="kategori"]:checked')?.value;
        const isRentanLain = kategori === 'rentan_lain';

        rentanRow?.classList.toggle('hidden', !isRentanLain);

        if (rentanInput) {
            rentanInput.required = isRentanLain;
        }
    };

    form.addEventListener('change', syncKeteranganRentan);

    form.addEventListener('submit', (event) => {
        if (!form.checkValidity()) {
            event.preventDefault();

            if (error) {
                error.textContent = form.dataset.msgIncomplete || '';
            }

            window.dispatchEvent(new CustomEvent('antrian:validasi-gagal', {
                detail: { pesan: form.dataset.msgIncomplete || '' },
            }));

            form.reportValidity();

            return;
        }

        const tombol = form.querySelector('button[type="submit"]');

        if (tombol) {
            tombol.disabled = true;
            tombol.textContent = form.dataset.msgProcessing || '';
        }
    });

    syncKeteranganRentan();
}
