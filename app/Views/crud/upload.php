<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>

<section class="card form-card">
    <div class="card-heading">
        <div>
            <p class="eyebrow">CREATE DATA</p>
            <h2>Tambah Data Mahasiswa</h2>
            <p class="subtitle">Isi seluruh kolom, lalu klik tombol Simpan.</p>
        </div>
    </div>

    <?php if (isset($validation) && $validation->getErrors() !== []): ?>
        <div class="alert alert-error" role="alert">
            <strong>Data belum dapat disimpan:</strong>
            <ul>
                <?php foreach ($validation->getErrors() as $error): ?>
                    <li><?= esc($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form action="<?= site_url('crud/tambah') ?>" method="post" class="data-form">
        <?= csrf_field() ?>

        <div class="form-group">
            <label for="nim">NIM</label>
            <input
                type="text"
                id="nim"
                name="nim"
                maxlength="20"
                value="<?= old('nim') ?>"
                placeholder="Contoh: 32602400013"
                required
                autofocus
            >
        </div>

        <div class="form-group">
            <label for="nama">Nama Lengkap</label>
            <input
                type="text"
                id="nama"
                name="nama"
                maxlength="100"
                value="<?= old('nama', 'Devi Himawan Puspita') ?>"
                placeholder="Masukkan nama lengkap"
                required
            >
        </div>

        <div class="form-group">
            <label for="prodi">Program Studi</label>
            <input
                type="text"
                id="prodi"
                name="prodi"
                maxlength="100"
                value="<?= old('prodi', 'Teknik Informatika') ?>"
                placeholder="Masukkan program studi"
                required
            >
        </div>

        <div class="form-group">
            <label for="universitas">Universitas</label>
            <input
                type="text"
                id="universitas"
                name="universitas"
                maxlength="150"
                value="<?= old('universitas', 'Universitas Islam Sultan Agung') ?>"
                placeholder="Masukkan nama universitas"
                required
            >
        </div>

        <div class="form-group">
            <label for="nomor_handphone">Nomor Handphone</label>
            <input
                type="tel"
                id="nomor_handphone"
                name="nomor_handphone"
                maxlength="20"
                value="<?= old('nomor_handphone') ?>"
                placeholder="Contoh: 081234567890"
                required
            >
        </div>

        <div class="form-actions">
            <button type="submit" class="button button-primary">Simpan</button>
            <a href="<?= site_url('crud') ?>" class="button button-secondary">Batal</a>
        </div>
    </form>
</section>

<?= $this->endSection() ?>
