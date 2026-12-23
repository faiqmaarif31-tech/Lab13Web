(() => {
    const baseUrl = window.APP_BASE_URL || '';
    const endpoint = `${baseUrl}/api/artikel-list.php`;
    const keywordInput = document.getElementById('keyword-artikel');
    const listContainer = document.getElementById('article-list');
    const paginationContainer = document.getElementById('article-pagination');
    const statusElement = document.getElementById('article-status');

    if (!keywordInput || !listContainer || !paginationContainer || !statusElement) return;

    let currentPage = 1;
    let debounceTimer = null;

    async function loadArticles(page = 1) {
        currentPage = page;
        const params = new URLSearchParams({
            q: keywordInput.value.trim(),
            page: String(currentPage)
        });

        statusElement.textContent = 'Memuat data...';
        listContainer.setAttribute('aria-busy', 'true');

        try {
            const response = await fetch(`${endpoint}?${params}`, {
                headers: { Accept: 'application/json' }
            });
            if (!response.ok) throw new Error(`HTTP ${response.status}`);

            const result = await response.json();
            if (!result.success) throw new Error(result.message || 'Permintaan gagal.');

            renderArticles(result.data);
            renderPagination(result.pagination);
            currentPage = result.pagination.current_page;
            statusElement.textContent = `${result.pagination.total} artikel ditemukan.`;
        } catch (error) {
            listContainer.textContent = 'Data gagal dimuat. Periksa koneksi atau server.';
            paginationContainer.replaceChildren();
            statusElement.textContent = 'Terjadi kesalahan saat mengambil data.';
            console.error('Pagination artikel:', error);
        } finally {
            listContainer.removeAttribute('aria-busy');
        }
    }

    function renderArticles(items) {
        listContainer.replaceChildren();

        if (items.length === 0) {
            listContainer.textContent = 'Data artikel tidak ditemukan.';
            return;
        }

        const table = document.createElement('table');
        const thead = document.createElement('thead');
        const headerRow = document.createElement('tr');
        ['Judul', 'Kategori ID', 'Status', 'Tag', 'Aksi'].forEach((label) => {
            const th = document.createElement('th');
            th.textContent = label;
            headerRow.appendChild(th);
        });
        thead.appendChild(headerRow);
        table.appendChild(thead);

        const tbody = document.createElement('tbody');
        items.forEach((item) => {
            const row = document.createElement('tr');

            const title = document.createElement('td');
            title.textContent = item.judul ?? '';
            const category = document.createElement('td');
            category.textContent = item.kategori_id ?? '';
            const status = document.createElement('td');
            status.textContent = item.status ?? '';
            const tag = document.createElement('td');
            tag.textContent = item.tag ?? '';

            const actions = document.createElement('td');
            const edit = document.createElement('a');
            edit.href = `${baseUrl}/artikel/ubah?id=${encodeURIComponent(item.id)}`;
            edit.textContent = 'Ubah';
            actions.appendChild(edit);

            const form = document.createElement('form');
            form.method = 'post';
            form.action = `${baseUrl}/artikel/hapus`;
            form.className = 'inline';
            form.addEventListener('submit', (event) => {
                if (!window.confirm('Hapus artikel ini?')) event.preventDefault();
            });
            const idInput = document.createElement('input');
            idInput.type = 'hidden';
            idInput.name = 'id';
            idInput.value = item.id;
            const button = document.createElement('button');
            button.type = 'submit';
            button.textContent = 'Hapus';
            form.append(idInput, button);
            actions.appendChild(form);

            row.append(title, category, status, tag, actions);
            tbody.appendChild(row);
        });
        table.appendChild(tbody);
        listContainer.appendChild(table);
    }

    function renderPagination(info) {
        paginationContainer.replaceChildren();
        if (info.total_pages <= 1) return;

        const previous = document.createElement('button');
        previous.type = 'button';
        previous.textContent = 'Sebelumnya';
        previous.disabled = info.current_page <= 1;
        previous.addEventListener('click', () => loadArticles(info.current_page - 1));

        const label = document.createElement('span');
        label.textContent = ` Halaman ${info.current_page} dari ${info.total_pages} `;

        const next = document.createElement('button');
        next.type = 'button';
        next.textContent = 'Berikutnya';
        next.disabled = info.current_page >= info.total_pages;
        next.addEventListener('click', () => loadArticles(info.current_page + 1));

        paginationContainer.append(previous, label, next);
    }

    keywordInput.addEventListener('input', () => {
        clearTimeout(debounceTimer);
        debounceTimer = setTimeout(() => loadArticles(1), 350);
    });

    loadArticles(1);
})();
