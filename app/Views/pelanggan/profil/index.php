<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="mb-4">
    <h2 class="fw-bold">Profil Saya</h2>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card p-4">
            <form action="/pelanggan/profil/update" method="post">
                <div class="mb-3">
                    <label class="form-label text-muted">Username (Hanya Lihat)</label>
                    <input type="text" class="form-control bg-light" value="<?= esc($user['username']) ?>" readonly>
                </div>
                <div class="mb-3">
                    <label class="form-label text-muted">Email (Hanya Lihat)</label>
                    <input type="email" class="form-control bg-light" value="<?= esc($user['email']) ?>" readonly>
                </div>
                
                <hr class="my-4">
                
                <div class="mb-3">
                    <label class="form-label fw-bold">Nama Lengkap</label>
                    <input type="text" name="nama_lengkap" class="form-control" value="<?= esc($pelanggan['nama_lengkap']) ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Nomor WhatsApp</label>
                    <input type="text" name="no_hp" class="form-control" value="<?= esc($pelanggan['no_hp']) ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Alamat Lengkap</label>
                    <textarea name="alamat" class="form-control" rows="3" required><?= esc($pelanggan['alamat']) ?></textarea>
                </div>
                <div class="mt-4">
                    <button type="submit" class="btn btn-primary w-100">Simpan Perubahan Profil</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
