<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>

<section class="card form-card">
    <div class="card-heading">
        <div>
            <p class="eyebrow">UPDATE DATA</p>
            <h2>Edit Data Mahasiswa</h2>
            <p class="subtitle">Perbarui data yang diperlukan, lalu klik Simpan Perubahan.</p>
        </div>
    </div>

    <?php if (isset($validation) && $validation->getErrors() !== []): ?>
        <div class="alert alert-error" role="alert">
            <strong>Data belum dapat diperbarui:</strong>
            <ul>
                <?php foreach ($validation->getErrors() as $error): ?>
                    <li><?= esc($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form action="<?= site_url('crud/editan') ?>" method="post" class="data-form">
        <?= csrf_field() ?>
        <input type="hidden" name="nim_lama" value="<?= esc($edit['nim']) ?>">

        <div class="form-group">
            <label for="nim">NIM</label>
            <input
                type="text"
                id="nim"
                name="nim"
                maxlength="20"
                value="<?= old('nim', $edit['nim']) ?>"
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
                value="<?= old('nama', $edit['nama']) ?>"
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
                value="<?= old('prodi', $edit['prodi']) ?>"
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
                value="<?= old('universitas', $edit['universitas']) ?>"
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
                value="<?= old('nomor_handphone', $edit['nomor_handphone']) ?>"
                required
            >
        </div>

        <div class="form-actions">
            <button type="submit" class="button button-primary">Simpan Perubahan</button>
            <a href="<?= site_url('crud') ?>" class="button button-secondary">Batal</a>
        </div>
    </form>
</section>

<?= $this->endSection() ?>
