<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold">Manajemen Transaksi</h2>
    <a href="/admin/transaksi/create" class="btn btn-primary">+ Order Baru</a>
</div>

<div class="card p-4">
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>Kode TRX</th>
                    <th>Tanggal Masuk</th>
                    <th>Pelanggan</th>
                    <th>Total Harga</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($transaksis)): ?>
                    <tr><td colspan="6" class="text-center text-muted">Belum ada transaksi.</td></tr>
                <?php endif; ?>
                <?php foreach ($transaksis as $trx): ?>
                    <tr>
                        <td class="fw-bold"><?= $trx['kode_transaksi'] ?></td>
                        <td><?= date('d M Y', strtotime($trx['tanggal_masuk'])) ?></td>
                        <td><?= esc($trx['nama_lengkap']) ?></td>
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
                        <td>
                            <form action="/admin/transaksi/updateStatus/<?= $trx['id_transaksi'] ?>" method="post" class="d-flex gap-2">
                                <select name="status" class="form-select form-select-sm" style="width: auto;">
                                    <option value="pending" <?= $trx['status'] == 'pending' ? 'selected' : '' ?>>Pending</option>
                                    <option value="proses" <?= $trx['status'] == 'proses' ? 'selected' : '' ?>>Proses</option>
                                    <option value="selesai" <?= $trx['status'] == 'selesai' ? 'selected' : '' ?>>Selesai</option>
                                    <option value="diambil" <?= $trx['status'] == 'diambil' ? 'selected' : '' ?>>Diambil</option>
                                </select>
                                <button type="submit" class="btn btn-sm btn-outline-primary">Update</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
