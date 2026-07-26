<?= $this->extend('layouts/template'); ?>
<?= $this->section('content'); ?>

<main>
    <div class="title">
        <h1>
            <i class="fas fa-database"
                style="margin-right: 10px; opacity: 0.7;"></i>
            Data Mahasiswa
        </h1>

        <a href="crud/tambah">
            <button id="btn-tambah-data"
                data-tooltip="Tambah mahasiswa baru">
                <i class="fas fa-plus"
                    style="margin-right: 6px;"></i>
                Tambah Data
            </button>
        </a>
    </div>

    <div class="table">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>NIM</th>
                    <th>Prodi</th>
                    <th>Universitas</th>
                    <th>No Handphone</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
                <?php if (empty($mahasiswa)) { ?>
                    <tr>
                        <td colspan="7" class="empty-state">
                            <i class="fas fa-inbox"></i>
                            <p>Tidak ada data</p>
                        </td>
                    </tr>
                <?php } else { ?>
                    <?php $i = 1; ?>

                    <?php foreach ($mahasiswa as $a) { ?>
                        <tr>
                            <td><?= $i++; ?></td>

                            <td><?= $a['nama']; ?></td>

                            <td>
                                <span class="badge badge-info">
                                    <?= $a['nim']; ?>
                                </span>
                            </td>

                            <td><?= $a['prodi']; ?></td>

                            <td><?= $a['universitas']; ?></td>

                            <td><?= $a['nomor_handphone']; ?></td>

                            <td class="action">
                                <a href="crud/hapus/<?= $a['nim']; ?>">
                                    <button
                                        class="btn-delete"
                                        onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
                                        Delete
                                    </button>
                                </a>

                                <a href="<?= site_url('crud/edit/' . $a['nim']); ?>">
                                    <button class="btn-update">
                                        Update
                                    </button>
                                </a>
                            </td>
                        </tr>
                    <?php } ?>
                <?php } ?>
            </tbody>
        </table>
    </div>
</main>

<?= $this->endSection(); ?>