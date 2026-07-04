<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="mb-4">
    <h2 class="fw-bold">Laporan Keuangan & Transaksi</h2>
</div>

<div class="card p-4 mb-4">
    <form action="" method="get" class="row align-items-end">
        <div class="col-md-4 mb-3">
            <label class="form-label fw-bold">Dari Tanggal</label>
            <input type="date" name="tgl_mulai" class="form-control" value="<?= esc($tgl_mulai) ?>">
        </div>
        <div class="col-md-4 mb-3">
            <label class="form-label fw-bold">Sampai Tanggal</label>
            <input type="date" name="tgl_sampai" class="form-control" value="<?= esc($tgl_sampai) ?>">
        </div>
        <div class="col-md-4 mb-3">
            <button type="submit" class="btn btn-primary w-100">Filter Laporan</button>
        </div>
    </form>
</div>

<div class="row mb-4">
    <div class="col-md-4">
        <div class="card bg-success text-white p-3 text-center">
            <h5>Total Pendapatan</h5>
            <h3 class="fw-bold">Rp <?= number_format($total_pendapatan, 0, ',', '.') ?></h3>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card bg-primary text-white p-3 text-center">
            <h5>Total Transaksi</h5>
            <h3 class="fw-bold"><?= count($transaksis) ?></h3>
        </div>
    </div>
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
                </tr>
            </thead>
            <tbody>
                <?php if (empty($transaksis)): ?>
                    <tr><td colspan="5" class="text-center text-muted">Tidak ada transaksi di periode ini.</td></tr>
                <?php endif; ?>
                <?php foreach ($transaksis as $trx): ?>
                    <tr>
                        <td class="fw-bold"><?= $trx['kode_transaksi'] ?></td>
                        <td><?= date('d M Y', strtotime($trx['tanggal_masuk'])) ?></td>
                        <td><?= esc($trx['nama_lengkap']) ?></td>
                        <td>Rp <?= number_format($trx['total_harga'], 0, ',', '.') ?></td>
                        <td><span class="badge bg-secondary"><?= strtoupper($trx['status']) ?></span></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
