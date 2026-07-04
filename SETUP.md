# Setup Guide - TheLaundry

## 🚀 Langkah Setup

### 1. Install Dependencies dengan Composer

Jalankan command berikut di folder project:

```bash
composer install
```
### 2. Migrasi database

Jalankan command berikut di folder project:

```bash
php spark migrate
```

### 3. Seeder database

Jalankan command berikut di folder project:

```bash
php spark db:seed MainSeeder
```

### 3. Jalankan serve nya

Jalankan command berikut di folder project:

```bash
php spark serve
```
### 6. Akses Aplikasi

Buka browser dan pergi ke:
```
http://localhost:8080
```

---

## 🔑 Login Credentials

Gunakan akun ini untuk login:

### Admin
- **Username:** admin
- **Password:** admin123

## 📁 Struktur Folder


## 🐛 Troubleshooting

### Port 8080 sudah dipakai
Gunakan port lain:
```bash
php spark serve --port 8081
```

### Upload folder permission error
Jalankan (Linux/Mac):
```bash
chmod -R 777 writable/
```

### Error saat jalankan command
- Pastikan sudah di folder project yang benar
- Pastikan PHP sudah ter-install dan bisa diakses

---

## 📝 Fitur Aplikasi

### Admin Dashboard
- Manajemen Pelanggan
- Manajemen Layanan (Create, Read, Update, Delete)
- Manajemen Transaksi
- Laporan Analytics

### Customer Dashboard
- Lihat Dashboard
- Buat Pesanan Baru
- Lihat Riwayat Transaksi
- Edit Profil

---

## 🔧 Development Tips

- **Jangan edit file di folder `vendor/`** — folder ini untuk library pihak ketiga
- **Hati-hati saat edit `.env`** — bisa merusak konfigurasi
- **Jika ada error, lihat `writable/logs/`** — berisi log error detail

---

**Happy coding! 🚀**

