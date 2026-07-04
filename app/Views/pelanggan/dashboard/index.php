<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<!-- Bento Grid Layout -->
<div class="row g-4">
    <!-- Main Welcome Card -->
    <div class="col-12">
        <div class="card p-5" style="background: linear-gradient(135deg, rgba(255,255,255,0.8) 0%, rgba(255,255,255,0.4) 100%);">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <div class="d-inline-flex align-items-center mb-3 px-3 py-2 rounded-pill" style="background: rgba(67, 97, 238, 0.1); color: var(--accent-color); font-weight: 700; font-size: 0.85rem;">
                        <i class="fa-solid fa-face-smile-wink me-2"></i> Senang melihat Anda kembali
                    </div>
                    <h1 class="fw-bolder mb-3" style="font-size: 2.8rem; letter-spacing: -1px; line-height: 1.1;">
                        Halo, <?= esc(session()->get('username')) ?>.
                    </h1>
                    <p class="text-muted fs-5 mb-0" style="max-width: 500px;">
                        Percayakan kebersihan pakaian Anda pada layanan premium kami. Buat pesanan baru hanya dengan satu klik.
                    </p>
                    <div class="mt-4">
                        <a href="/pelanggan/transaksi/create" class="btn btn-primary px-4 py-3 shadow-lg">
                            <i class="fa-solid fa-plus me-2"></i> Buat Pesanan Baru
                        </a>
                    </div>
                </div>
                <div class="col-md-4 text-end d-none d-md-block">
                    <div style="font-size: 8rem; opacity: 0.1; transform: rotate(-10deg);">
                        <i class="fa-solid fa-shirt text-primary"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
