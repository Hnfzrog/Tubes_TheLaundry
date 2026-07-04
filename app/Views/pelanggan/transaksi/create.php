<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="mb-4 d-flex align-items-center gap-3">
    <a href="/pelanggan/transaksi" class="btn btn-light rounded-circle shadow-sm" style="width: 45px; height: 45px; display: inline-flex; justify-content: center; align-items: center;">
        <i class="fa-solid fa-arrow-left text-muted"></i>
    </a>
    <div>
        <h2 class="fw-bold mb-0">Buat Pesanan Baru</h2>
        <p class="text-muted mb-0">Pilih layanan yang Anda butuhkan dengan menyesuaikan perkiraan berat cucian.</p>
    </div>
</div>

<form action="/pelanggan/transaksi/store" method="post" id="orderForm">
    <!-- Section: Pilih Layanan (Interactive Cards) -->
    <h5 class="fw-bold mb-3 d-flex align-items-center gap-2">
        <span class="badge bg-primary rounded-circle" style="width: 28px; height: 28px; display: inline-flex; justify-content: center; align-items: center;">1</span>
        Pilih Layanan & Berat
    </h5>
    
    <div class="row g-4 mb-5">
        <?php foreach ($layanans as $l): ?>
        <div class="col-md-6 col-lg-4">
            <div class="card h-100 p-4 service-card shadow-sm" id="card-<?= $l['id_layanan'] ?>" style="transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); border: 2px solid rgba(0,0,0,0.05);">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <h5 class="fw-bold mb-1 text-primary"><?= esc($l['nama_layanan']) ?></h5>
                        <div class="text-muted small"><?= esc($l['deskripsi']) ?></div>
                    </div>
                    <div class="text-end text-nowrap">
                        <span class="badge" style="background: rgba(67, 97, 238, 0.1); color: var(--accent-color);">
                            <i class="fa-regular fa-clock me-1"></i><?= $l['estimasi_hari'] ?> Hari
                        </span>
                    </div>
                </div>
                
                <h4 class="fw-bolder mb-4">Rp <?= number_format($l['harga_per_kg'], 0, ',', '.') ?> <span class="text-muted fs-6 fw-normal">/ Kg</span></h4>
                
                <div class="mt-auto bg-light rounded-4 p-3 border">
                    <label class="form-label fw-bold text-muted mb-2 d-block text-center" style="font-size: 0.85rem;">Berapa Kg cucian Anda?</label>
                    <div class="input-group input-group-lg">
                        <button type="button" class="btn btn-white border shadow-sm btn-minus" data-id="<?= $l['id_layanan'] ?>">
                            <i class="fa-solid fa-minus text-muted"></i>
                        </button>
                        <input type="number" step="0.5" min="0" name="layanan[<?= $l['id_layanan'] ?>]" id="input-<?= $l['id_layanan'] ?>" class="form-control text-center fw-bold border-start-0 border-end-0 bg-white weight-input" value="0" readonly>
                        <button type="button" class="btn btn-white border shadow-sm btn-plus" data-id="<?= $l['id_layanan'] ?>">
                            <i class="fa-solid fa-plus text-primary"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <!-- Section: Catatan -->
    <h5 class="fw-bold mb-3 d-flex align-items-center gap-2">
        <span class="badge bg-primary rounded-circle" style="width: 28px; height: 28px; display: inline-flex; justify-content: center; align-items: center;">2</span>
        Informasi Tambahan
    </h5>
    
    <div class="card p-4 shadow-sm mb-5" style="border: 2px solid rgba(0,0,0,0.05);">
        <label class="form-label fw-bold">Catatan Khusus (Opsional)</label>
        <textarea name="catatan" class="form-control bg-light border-0" rows="3" placeholder="Contoh: Tolong kemeja putih jangan dicampur dengan yang lain, pewangi jangan terlalu menyengat, dll..." style="border-radius: 16px;"></textarea>
    </div>

    <!-- Submit Area -->
    <div class="card p-4 shadow-lg border-0" style="background: rgba(255, 255, 255, 0.9); backdrop-filter: blur(20px); position: sticky; bottom: 20px; z-index: 100;">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                <h6 class="text-muted mb-1">Total Estimasi Layanan Terpilih</h6>
                <h3 class="fw-bold text-primary mb-0" id="totalSummary">0 Kg</h3>
            </div>
            <button type="submit" class="btn btn-primary btn-lg px-5 shadow" id="btnSubmit" disabled>
                <i class="fa-solid fa-paper-plane me-2"></i> Kirim Pesanan
            </button>
        </div>
    </div>
</form>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const btnMinus = document.querySelectorAll('.btn-minus');
    const btnPlus = document.querySelectorAll('.btn-plus');
    const inputs = document.querySelectorAll('.weight-input');
    const btnSubmit = document.getElementById('btnSubmit');
    const totalSummary = document.getElementById('totalSummary');

    function updateState() {
        let totalKg = 0;
        
        inputs.forEach(input => {
            let val = parseFloat(input.value) || 0;
            let id = input.id.replace('input-', '');
            let card = document.getElementById('card-' + id);
            
            totalKg += val;

            // Update card styling based on selection
            if (val > 0) {
                card.style.borderColor = 'var(--accent-color)';
                card.style.boxShadow = '0 10px 25px rgba(67, 97, 238, 0.15)';
                card.style.transform = 'translateY(-5px)';
            } else {
                card.style.borderColor = 'rgba(0,0,0,0.05)';
                card.style.boxShadow = '0 4px 6px rgba(0,0,0,0.05)';
                card.style.transform = 'translateY(0)';
            }
        });

        // Update summary and button state
        totalSummary.textContent = totalKg + ' Kg';
        btnSubmit.disabled = totalKg <= 0;
    }

    btnPlus.forEach(btn => {
        btn.addEventListener('click', function() {
            let id = this.getAttribute('data-id');
            let input = document.getElementById('input-' + id);
            input.value = parseFloat(input.value) + 0.5;
            updateState();
        });
    });

    btnMinus.forEach(btn => {
        btn.addEventListener('click', function() {
            let id = this.getAttribute('data-id');
            let input = document.getElementById('input-' + id);
            let current = parseFloat(input.value);
            if (current > 0) {
                input.value = current - 0.5;
                updateState();
            }
        });
    });

    // Initial check
    updateState();
});
</script>
<?= $this->endSection() ?>
