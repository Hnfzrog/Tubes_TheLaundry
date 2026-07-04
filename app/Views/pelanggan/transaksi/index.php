<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold">Riwayat Transaksi Saya</h2>
</div>

<div class="card p-4">
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>Kode Transaksi</th>
                    <th>Tanggal Masuk</th>
                    <th>Estimasi Selesai</th>
                    <th>Total Harga</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($transaksis)): ?>
                    <tr><td colspan="5" class="text-center text-muted">Anda belum memiliki riwayat transaksi.</td></tr>
                <?php endif; ?>
                <?php foreach ($transaksis as $trx): ?>
                    <tr>
                        <td class="fw-bold text-primary"><?= $trx['kode_transaksi'] ?></td>
                        <td><?= date('d M Y', strtotime($trx['tanggal_masuk'])) ?></td>
                        <td><?= $trx['tanggal_selesai'] ? date('d M Y', strtotime($trx['tanggal_selesai'])) : '-' ?></td>
                        <td>Rp <?= number_format($trx['total_harga'], 0, ',', '.') ?></td>
                        <td>
                            <?php 
                                $badge = 'bg-secondary';
                                if($trx['status'] == 'pending') $badge = 'bg-warning text-dark';
                                if($trx['status'] == 'proses') $badge = 'bg-primary';
                                if($trx['status'] == 'selesai') $badge = 'bg-success';
                                if($trx['status'] == 'diambil') $badge = 'bg-dark';
                            ?>
                            <span class="badge <?= $badge ?>"><?= strtoupper($trx['status']) ?></span>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
