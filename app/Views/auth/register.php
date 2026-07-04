<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row justify-content-center">
    <div class="col-md-10 col-lg-8">
        <div class="card p-5" style="background: rgba(255, 255, 255, 0.85);">
            <div class="text-center mb-5">
                <i class="fa-solid fa-soap text-primary mb-3" style="font-size: 3.5rem; filter: drop-shadow(0 4px 6px rgba(67, 97, 238, 0.4));"></i>
                <h2 class="fw-bold" style="letter-spacing: -0.5px;">Buat Akun TheLaundry</h2>
                <p class="text-muted">Daftar sekarang dan nikmati layanan laundry terbaik</p>
            </div>

            <?php if(session()->getFlashdata('errors')): ?>
                <div class="alert alert-danger border-0 rounded-4 shadow-sm mb-4" style="background: rgba(239, 68, 68, 0.15); color: #991b1b; backdrop-filter: blur(10px);">
                    <ul class="mb-0">
                    <?php foreach (session()->getFlashdata('errors') as $error) : ?>
                        <li><?= esc($error) ?></li>
                    <?php endforeach ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form action="/register" method="post">
                <div class="row">
                    <div class="col-md-6 mb-4">
                        <label class="form-label fw-bold ms-1">Nama Lengkap</label>
                        <input type="text" name="nama_lengkap" class="form-control form-control-lg" value="<?= old('nama_lengkap') ?>" placeholder="Misal: Budi Santoso" required>
                    </div>
                    <div class="col-md-6 mb-4">
                        <label class="form-label fw-bold ms-1">Nomor WhatsApp</label>
                        <input type="text" name="no_hp" class="form-control form-control-lg" value="<?= old('no_hp') ?>" placeholder="Misal: 08123456789" required>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-bold ms-1">Alamat Lengkap</label>
                    <textarea name="alamat" class="form-control form-control-lg" rows="3" placeholder="Masukkan alamat lengkap pengiriman/penjemputan" required><?= old('alamat') ?></textarea>
                </div>

                <hr class="my-5" style="opacity: 0.1;">

                <div class="row">
                    <div class="col-md-4 mb-4">
                        <label class="form-label fw-bold ms-1">Username</label>
                        <input type="text" name="username" class="form-control form-control-lg" value="<?= old('username') ?>" placeholder="Untuk login" required>
                    </div>
                    <div class="col-md-4 mb-4">
                        <label class="form-label fw-bold ms-1">Email</label>
                        <input type="email" name="email" class="form-control form-control-lg" value="<?= old('email') ?>" placeholder="nama@email.com" required>
                    </div>
                    <div class="col-md-4 mb-4">
                        <label class="form-label fw-bold ms-1">Password</label>
                        <input type="password" name="password" class="form-control form-control-lg" placeholder="Minimal 6 karakter" required>
                    </div>
                </div>

                <div class="mt-4">
                    <button type="submit" class="btn btn-primary btn-lg w-100 py-3 shadow-lg">Buat Akun Sekarang</button>
                </div>
            </form>
            
            <div class="text-center mt-5">
                <p class="mb-0 text-muted">Sudah punya akun? <a href="/login" class="text-primary fw-bold text-decoration-none">Login di sini</a></p>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
