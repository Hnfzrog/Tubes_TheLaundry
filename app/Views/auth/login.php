<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row justify-content-center">
    <div class="col-md-6 col-lg-5">
        <div class="card p-5" style="background: rgba(255, 255, 255, 0.85);">
            <div class="text-center mb-5">
                <i class="fa-solid fa-soap text-primary mb-3" style="font-size: 3.5rem; filter: drop-shadow(0 4px 6px rgba(67, 97, 238, 0.4));"></i>
                <h2 class="fw-bold" style="letter-spacing: -0.5px;">TheLaundry</h2>
                <p class="text-muted">Kelola cucian Anda dengan mudah</p>
            </div>
            
            <form action="/login" method="post">
                <div class="mb-4">
                    <label class="form-label fw-bold ms-1">Username</label>
                    <input type="text" name="username" class="form-control form-control-lg" placeholder="Masukkan username..." required>
                </div>
                <div class="mb-4">
                    <label class="form-label fw-bold ms-1">Password</label>
                    <input type="password" name="password" class="form-control form-control-lg" placeholder="••••••••" required>
                </div>
                <button type="submit" class="btn btn-primary btn-lg w-100 mt-2 py-3 shadow-lg">Masuk ke Sistem</button>
            </form>
            
            <div class="text-center mt-5">
                <p class="mb-0 text-muted">Belum punya akun? <a href="/register" class="text-primary fw-bold text-decoration-none">Daftar Sekarang</a></p>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
