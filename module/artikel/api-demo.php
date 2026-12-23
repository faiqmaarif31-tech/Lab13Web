<section class="content-section">
    <h2>Demo Integrasi REST API Artikel</h2>
    <p>Daftar artikel diambil dari endpoint API menggunakan Fetch. Penambahan artikel dilakukan tanpa memuat ulang halaman.</p>

    <form id="form-artikel-api">
        <label for="judul-api">Judul</label>
        <input type="text" id="judul-api" maxlength="200" required>

        <label for="isi-api">Isi</label>
        <textarea id="isi-api" rows="5" required></textarea>

        <button type="submit">Simpan Artikel dengan Fetch</button>
    </form>
    <p id="pesan-api" aria-live="polite"></p>

    <h3>Daftar Artikel dari API</h3>
    <div id="daftar-artikel-api" aria-live="polite">Data akan dimuat...</div>
</section>
<script>window.APP_BASE_URL = <?= json_encode($baseUrl, JSON_UNESCAPED_SLASHES) ?>;</script>
<script src="<?= htmlspecialchars($baseUrl, ENT_QUOTES, 'UTF-8') ?>/assets/js/artikel-api.js" defer></script>
