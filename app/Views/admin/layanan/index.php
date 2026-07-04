<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold">Manajemen Layanan</h2>
    <a href="/admin/layanan/create" class="btn btn-primary">+ Tambah Layanan</a>
</div>

<div class="card p-4">
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>Nama Layanan</th>
                    <th>Harga / Kg</th>
                    <th>Estimasi Waktu</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($layanans)): ?>
                    <tr><td colspan="5" class="text-center text-muted">Belum ada layanan.</td></tr>
                <?php endif; ?>
                <?php foreach ($layanans as $l): ?>
                    <tr>
                        <td class="fw-bold">
                            <?= esc($l['nama_layanan']) ?><br>
                            <small class="text-muted fw-normal"><?= esc($l['deskripsi']) ?></small>
                        </td>
                        <td>Rp <?= number_format($l['harga_per_kg'], 0, ',', '.') ?></td>
                        <td><?= $l['estimasi_hari'] ?> Hari</td>
                        <td>
                            <?php if($l['is_active']): ?>
                                <span class="badge bg-success">Aktif</span>
                            <?php else: ?>
                                <span class="badge bg-danger">Nonaktif</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div class="d-flex gap-2">
                                <a href="/admin/layanan/edit/<?= $l['id_layanan'] ?>" class="btn btn-sm btn-outline-primary" style="border-radius: 12px;">
                                    <i class="fa-solid fa-pen-to-square me-1"></i> Edit
                                </a>
                                <form action="/admin/layanan/delete/<?= $l['id_layanan'] ?>" method="post" onsubmit="return confirm('Hapus layanan ini?')">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="btn btn-sm btn-outline-danger" style="border-radius: 12px;">
                                        <i class="fa-solid fa-trash me-1"></i> Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
