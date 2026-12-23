(() => {
    const endpoint = `${window.APP_BASE_URL || ''}/api/artikel.php`;
    const container = document.getElementById('daftar-artikel-api');
    const form = document.getElementById('form-artikel-api');
    const pesan = document.getElementById('pesan-api');
    if (!container || !form || !pesan) return;

    let csrfToken = '';

    async function loadArtikel() {
        container.textContent = 'Memuat data...';
        try {
            const response = await fetch(endpoint, { headers: { Accept: 'application/json' } });
            const result = await response.json();
            if (!response.ok || !result.success) throw new Error(result.message || `HTTP ${response.status}`);
            csrfToken = result.csrf_token || '';
            container.replaceChildren();

            if (!result.data.length) {
                container.textContent = 'Belum ada artikel.';
                return;
            }

            result.data.forEach((artikel) => {
                const item = document.createElement('article');
                const title = document.createElement('h4');
                const body = document.createElement('p');
                title.textContent = artikel.judul;
                body.textContent = artikel.isi;
                item.append(title, body);
                container.appendChild(item);
            });
        } catch (error) {
            container.textContent = `Gagal memuat data: ${error.message}`;
            console.error(error);
        }
    }

    form.addEventListener('submit', async (event) => {
        event.preventDefault();
        const payload = {
            judul: document.getElementById('judul-api').value.trim(),
            isi: document.getElementById('isi-api').value.trim(),
        };
        pesan.textContent = 'Mengirim data...';
        try {
            if (!csrfToken) await loadArtikel();
            if (!csrfToken) throw new Error('Token keamanan tidak tersedia. Muat ulang halaman.');
            const response = await fetch(endpoint, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    Accept: 'application/json',
                    'X-CSRF-Token': csrfToken,
                },
                body: JSON.stringify(payload),
            });
            const result = await response.json();
            if (!response.ok || !result.success) throw new Error(result.message || `HTTP ${response.status}`);
            pesan.textContent = result.message;
            form.reset();
            await loadArtikel();
        } catch (error) {
            pesan.textContent = `Gagal: ${error.message}`;
        }
    });

    loadArtikel();
})();
