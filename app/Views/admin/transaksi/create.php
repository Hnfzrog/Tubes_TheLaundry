<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="mb-4">
    <a href="/admin/transaksi" class="text-decoration-none text-muted">← Kembali</a>
    <h2 class="fw-bold mt-2">Buat Order Laundry Baru</h2>
</div>

<div class="card p-4">
    <form action="/admin/transaksi/store" method="post">
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold">Pilih Pelanggan</label>
                <select name="id_pelanggan" class="form-select" required>
                    <option value="">-- Pilih Pelanggan --</option>
                    <?php foreach ($pelanggans as $p): ?>
                        <option value="<?= $p['id_pelanggan'] ?>"><?= esc($p['nama_lengkap']) ?> (<?= $p['no_hp'] ?>)</option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold">Catatan Khusus (Opsional)</label>
                <input type="text" name="catatan" class="form-control" placeholder="Misal: Jangan dicampur, ada noda luntur">
            </div>
        </div>

        <h5 class="fw-bold mt-4 mb-3">Item Layanan</h5>
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead class="table-light">
                    <tr>
                        <th>Layanan</th>
                        <th>Harga / Kg</th>
                        <th>Estimasi</th>
                        <th width="200">Berat (Kg)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($layanans as $l): ?>
                    <tr>
                        <td class="align-middle">
                            <strong><?= esc($l['nama_layanan']) ?></strong><br>
                            <small class="text-muted"><?= esc($l['deskripsi']) ?></small>
                        </td>
                        <td class="align-middle">Rp <?= number_format($l['harga_per_kg'], 0, ',', '.') ?></td>
                        <td class="align-middle"><?= $l['estimasi_hari'] ?> Hari</td>
                        <td class="align-middle">
                            <input type="number" step="0.1" min="0" name="layanan[<?= $l['id_layanan'] ?>]" class="form-control" value="0">
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="mt-4 text-end">
            <button type="submit" class="btn btn-primary btn-lg">Proses Transaksi</button>
        </div>
    </form>
</div>
<?= $this->endSection() ?>
