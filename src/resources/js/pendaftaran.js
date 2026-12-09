const form = document.querySelector('#form-pendaftaran');

if (form) {
    const error = document.querySelector('#err');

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
}
