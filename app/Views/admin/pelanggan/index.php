<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold">Manajemen Pelanggan</h2>
</div>

<div class="card p-4">
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>Nama Lengkap</th>
                    <th>Nomor WhatsApp</th>
                    <th>Alamat</th>
                    <th>Terdaftar Pada</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($pelanggans)): ?>
                    <tr><td colspan="4" class="text-center text-muted">Belum ada pelanggan.</td></tr>
                <?php endif; ?>
                <?php foreach ($pelanggans as $p): ?>
                    <tr>
                        <td class="fw-bold"><?= esc($p['nama_lengkap']) ?></td>
                        <td><?= esc($p['no_hp']) ?></td>
                        <td><?= esc($p['alamat']) ?></td>
                        <td><?= date('d M Y', strtotime($p['created_at'])) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
