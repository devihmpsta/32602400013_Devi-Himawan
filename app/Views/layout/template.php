<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Aplikasi CRUD Data Mahasiswa CodeIgniter 4 Bab 5">
    <title><?= esc($title ?? 'CRUD Mahasiswa') ?> | Bab 5</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/crud.css') ?>">
</head>
<body>
    <header class="site-header">
        <div class="identity">
            <span class="identity__label">Praktikum Web Programming</span>
            <h1>CRUD Data Mahasiswa</h1>
            <p>
                Nama: <strong>Devi Himawan Puspita</strong>
                <span aria-hidden="true">•</span>
                NIM: <strong>32602400013</strong>
            </p>
        </div>

        <nav class="main-nav" aria-label="Navigasi utama">
            <a href="<?= site_url('crud') ?>">Data Mahasiswa</a>
            <a href="<?= site_url('crud/tambah') ?>">Tambah Data</a>
        </nav>
    </header>

    <main class="page-container">
        <?= $this->renderSection('content') ?>
    </main>

    <footer class="site-footer">
        <p>&copy; <?= date('Y') ?> Devi Himawan Puspita — Project Bab 5 CodeIgniter 4.</p>
    </footer>
</body>
</html>
