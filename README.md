# 1. Membuat File Migration Database
php spark make:migration users
php spark make:migration layanan
php spark make:migration pelanggan
php spark make:migration transaksi
php spark make:migration detail_transaksi

# 2. Membuat Berkas Database Seeder
php spark make:seeder MainSeeder

# 3. Membuat File Model Object
php spark make:model UserModel
php spark make:model PelangganModel
php spark make:model LayananModel
php spark make:model TransaksiModel
php spark make:model DetailTransaksiModel

# 4. Membuat File Controller Logic
php spark make:controller AuthController
php spark make:controller Admin/DashboardController
php spark make:controller Admin/LaporanController
php spark make:controller Admin/LayananController
php spark make:controller Admin/PelangganController
php spark make:controller Admin/TransaksiController
php spark make:controller Pelanggan/DashboardController
php spark make:controller Pelanggan/ProfilController
php spark make:controller Pelanggan/TransaksiController

php spark serve