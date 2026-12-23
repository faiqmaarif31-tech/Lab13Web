<?php
$base = htmlspecialchars($baseUrl, ENT_QUOTES, 'UTF-8');
?>
<section>
    <h2>Daftar Artikel</h2>
    <p><a class="button" href="<?= $base ?>/artikel/tambah">Tambah Artikel</a></p>

    <label for="keyword-artikel">Cari artikel</label>
    <input
        type="search"
        id="keyword-artikel"
        placeholder="Ketik judul atau isi artikel..."
        autocomplete="off"
        style="max-width: 420px;"
    >
    <p id="article-status" aria-live="polite">Menyiapkan daftar artikel...</p>
    <div id="article-list" aria-live="polite"></div>
    <nav id="article-pagination" aria-label="Navigasi halaman artikel"></nav>
</section>
<script>
    window.APP_BASE_URL = <?= json_encode($baseUrl, JSON_UNESCAPED_SLASHES) ?>;
</script>
<script src="<?= $base ?>/assets/js/artikel-list.js"></script>
