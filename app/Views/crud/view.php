<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>

<section class="card">
    <div class="card-heading">
        <div>
            <p class="eyebrow">READ DATA</p>
            <h2>Daftar Mahasiswa</h2>
            <p class="subtitle">Data diambil dari tabel <code>tb_mahasiswa</code>.</p>
        </div>
        <a class="button button-primary" href="<?= site_url('crud/tambah') ?>">+ Tambah Data</a>
    </div>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success" role="alert">
            <?= esc(session()->getFlashdata('success')) ?>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-error" role="alert">
            <?= esc(session()->getFlashdata('error')) ?>
        </div>
    <?php endif; ?>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>No.</th>
                    <th>NIM</th>
                    <th>Nama</th>
                    <th>Program Studi</th>
                    <th>Universitas</th>
                    <th>Nomor Handphone</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($mahasiswa === []): ?>
                    <tr>
                        <td colspan="7" class="empty-state">
                            Belum ada data mahasiswa. Silakan tambahkan data baru.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($mahasiswa as $nomor => $item): ?>
                        <tr>
                            <td><?= $nomor + 1 ?></td>
                            <td><span class="badge"><?= esc($item['nim']) ?></span></td>
                            <td><?= esc($item['nama']) ?></td>
                            <td><?= esc($item['prodi']) ?></td>
                            <td><?= esc($item['universitas']) ?></td>
                            <td><?= esc($item['nomor_handphone']) ?></td>
                            <td>
                                <div class="action-buttons">
                                    <a
                                        class="button button-warning button-small"
                                        href="<?= site_url('crud/edit/' . rawurlencode($item['nim'])) ?>"
                                    >
                                        Edit
                                    </a>
                                    <a
                                        class="button button-danger button-small"
                                        href="<?= site_url('crud/hapus/' . rawurlencode($item['nim'])) ?>"
                                        onclick="return confirm('Apakah Anda yakin ingin menghapus data dengan NIM <?= esc($item['nim'], 'js') ?>?')"
                                    >
                                        Hapus
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>

<?= $this->endSection() ?>
