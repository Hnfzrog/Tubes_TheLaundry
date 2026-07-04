<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="mb-4">
    <a href="/admin/layanan" class="text-decoration-none text-muted">← Kembali</a>
    <h2 class="fw-bold mt-2">Edit Layanan</h2>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card p-4">
            <form action="/admin/layanan/update/<?= $layanan['id_layanan'] ?>" method="post">
                <?= csrf_field() ?>
                <div class="mb-3">
                    <label class="form-label fw-bold">Nama Layanan</label>
                    <input type="text" name="nama_layanan" class="form-control" value="<?= esc($layanan['nama_layanan']) ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Deskripsi Layanan</label>
                    <textarea name="deskripsi" class="form-control" rows="3"><?= esc($layanan['deskripsi']) ?></textarea>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Harga per Kg (Rp)</label>
                        <input type="number" name="harga_per_kg" class="form-control" value="<?= esc($layanan['harga_per_kg']) ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Estimasi Selesai (Hari)</label>
                        <input type="number" name="estimasi_hari" class="form-control" value="<?= esc($layanan['estimasi_hari']) ?>" required>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Status</label>
                    <select name="is_active" class="form-select">
                        <option value="1" <?= $layanan['is_active'] == 1 ? 'selected' : '' ?>>Aktif</option>
                        <option value="0" <?= $layanan['is_active'] == 0 ? 'selected' : '' ?>>Nonaktif</option>
                    </select>
                </div>
                <div class="mt-4 d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    <a href="/admin/layanan" class="btn btn-outline-secondary" style="border-radius: 50px;">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
