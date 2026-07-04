<?= $this->extend('layouts/main') ?>


<?= $this->section('content') ?>
<div class="mb-4">
   <a href="/admin/layanan" class="text-decoration-none text-muted">← Kembali</a>
   <h2 class="fw-bold mt-2">Tambah Layanan Baru</h2>
</div>


<div class="row">
   <div class="col-md-8">
       <div class="card p-4">
           <form action="/admin/layanan/store" method="post">
               <?= csrf_field() ?>
               <div class="mb-3">
                   <label class="form-label fw-bold">Nama Layanan</label>
                   <input type="text" name="nama_layanan" class="form-control" required>
               </div>
               <div class="mb-3">
                   <label class="form-label fw-bold">Deskripsi Layanan</label>
                   <textarea name="deskripsi" class="form-control" rows="3"></textarea>
               </div>
               <div class="row">
                   <div class="col-md-6 mb-3">
                       <label class="form-label fw-bold">Harga per Kg (Rp)</label>
                       <input type="number" name="harga_per_kg" class="form-control" required>
                   </div>
                   <div class="col-md-6 mb-3">
                       <label class="form-label fw-bold">Estimasi Selesai (Hari)</label>
                       <input type="number" name="estimasi_hari" class="form-control" required>
                   </div>
               </div>
               <div class="mt-4">
                   <button type="submit" class="btn btn-primary">Simpan Layanan</button>
               </div>
           </form>
       </div>
   </div>
</div>
<?= $this->endSection() ?>


