<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title><?= $title ?? 'TheLaundry' ?></title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Google Fonts: Plus Jakarta Sans -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- FontAwesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --primary: #0f172a;
            --accent: #4361ee;
            --accent-glow: rgba(67, 97, 238, 0.4);
            --surface: rgba(255, 255, 255, 0.7);
        }

        html, body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: #f8fafc;
            color: var(--primary);
            overflow-x: hidden;
            width: 100%;
        }

        /* Abstract Background blobs */
        .bg-blob-1 {
            position: absolute; top: -10%; left: -10%; width: 50vw; height: 50vw;
            background: radial-gradient(circle, rgba(67, 97, 238, 0.15) 0%, rgba(255,255,255,0) 70%);
            z-index: -1;
        }
        .bg-blob-2 {
            position: absolute; top: 40%; right: -20%; width: 60vw; height: 60vw;
            background: radial-gradient(circle, rgba(16, 185, 129, 0.1) 0%, rgba(255,255,255,0) 70%);
            z-index: -1;
        }

        /* Glass Navbar */
        .navbar-glass {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(0,0,0,0.05);
            padding: 1rem 0;
            transition: all 0.3s ease;
        }

        .navbar-brand {
            font-weight: 800;
            font-size: 1.5rem;
            color: var(--primary);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        /* Hero Section */
        .hero {
            padding: 140px 0 80px 0;
            min-height: 90vh;
            display: flex;
            align-items: center;
        }

        .hero-title {
            font-size: 4.5rem;
            font-weight: 800;
            line-height: 1.15;
            letter-spacing: -1.5px;
            margin-bottom: 1.5rem;
            background: linear-gradient(135deg, #0f172a 0%, #4361ee 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .hero-subtitle {
            font-size: 1.25rem;
            color: #64748b;
            margin-bottom: 2.5rem;
            max-width: 600px;
            line-height: 1.6;
        }

        /* Modern Buttons */
        .btn-premium {
            background: var(--accent);
            color: white;
            border-radius: 50px;
            padding: 14px 32px;
            font-weight: 600;
            font-size: 1.1rem;
            border: none;
            box-shadow: 0 10px 20px var(--accent-glow);
            transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }
        .btn-premium:hover {
            transform: translateY(-3px) scale(1.02);
            box-shadow: 0 15px 30px var(--accent-glow);
            color: white;
        }

        .btn-glass {
            background: rgba(255, 255, 255, 0.5);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(0,0,0,0.1);
            color: var(--primary);
            border-radius: 50px;
            padding: 14px 32px;
            font-weight: 600;
            font-size: 1.1rem;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        .btn-glass:hover {
            background: white;
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.05);
        }

        /* Bento Grid Features */
        .bento-card {
            background: var(--surface);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255,255,255,0.8);
            border-radius: 32px;
            padding: 3rem 2rem;
            box-shadow: 0 20px 40px rgba(0,0,0,0.03);
            height: 100%;
            transition: transform 0.4s ease;
        }
        .bento-card:hover {
            transform: translateY(-5px);
        }

        .bento-icon {
            width: 70px;
            height: 70px;
            border-radius: 20px;
            background: rgba(67, 97, 238, 0.1);
            color: var(--accent);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            margin-bottom: 1.5rem;
        }

        /* Footer */
        .footer {
            padding: 4rem 0;
            text-align: center;
            color: #94a3b8;
            border-top: 1px solid rgba(0,0,0,0.05);
        }

        /* --- BULLETPROOF MOBILE & TABLET RESPONSIVENESS --- */
        @media (max-width: 991px) {
            .hero {
                padding: 120px 0 60px 0;
                text-align: center;
            }
            .hero-title {
                font-size: 3rem;
            }
            .hero-subtitle {
                margin: 0 auto 2.5rem auto;
            }
            .hero .d-flex {
                justify-content: center;
            }
            .bento-icon {
                margin: 0 auto 1.5rem auto;
            }
            .bento-card {
                text-align: center;
                padding: 2rem 1.5rem;
            }
            /* Adjust columns for features on tablet to wrap nicely */
            .features-row > div {
                flex: 0 0 auto;
                width: 100%;
            }
        }

        @media (min-width: 768px) and (max-width: 991px) {
            /* On pure tablet, make bento 2 columns if needed, or keep 1 for wider cards */
            .features-row > div {
                width: 50%;
            }
        }

        @media (max-width: 576px) {
            .hero-title {
                font-size: 2.2rem;
            }
            .hero-subtitle {
                font-size: 1.1rem;
            }
            /* Buttons full width on mobile */
            .hero .btn-premium, .hero .btn-glass {
                width: 100%;
                margin-bottom: 10px;
            }
            .hero .d-flex {
                flex-direction: column;
                gap: 0 !important;
            }
            .navbar-brand {
                font-size: 1.25rem;
            }
            /* Hide blobs on mobile to prevent absolutely any hidden overflow bugs */
            .bg-blob-1, .bg-blob-2 {
                display: none;
            }
            .card {
                padding: 1.5rem !important;
            }
        }
    </style>
</head>
<body>
    
    <div class="bg-blob-1"></div>
    <div class="bg-blob-2"></div>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light navbar-glass fixed-top">
        <div class="container">
            <a class="navbar-brand" href="/">
                <i class="fa-solid fa-soap text-primary"></i>
                TheLaundry
            </a>
            <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <div class="ms-auto d-flex flex-column flex-lg-row gap-3 mt-3 mt-lg-0 text-center">
                    <a href="/login" class="btn btn-glass px-4 py-2" style="font-size: 0.95rem;">Masuk Sistem</a>
                    <a href="/register" class="btn btn-premium px-4 py-2" style="font-size: 0.95rem;">Daftar Gratis</a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <div class="d-inline-flex align-items-center mb-4 px-3 py-2 rounded-pill" style="background: rgba(16, 185, 129, 0.1); color: #10b981; font-weight: 700; font-size: 0.85rem;">
                        <i class="fa-solid fa-leaf me-2"></i> Ekstra Wangi & Higienis
                    </div>
                    <h1 class="hero-title">Solusi Laundry Cerdas untuk Gaya Hidup Modern.</h1>
                    <p class="hero-subtitle">Serahkan urusan pakaian kotor kepada kami. Kami mencuci dengan presisi, memastikan pakaian Anda bersih, rapi, dan siap digunakan kapan saja.</p>
                    
                    <div class="d-flex gap-3 flex-wrap">
                        <a href="/register" class="btn btn-premium">
                            Pesan Sekarang <i class="fa-solid fa-arrow-right"></i>
                        </a>
                        <a href="#packages" class="btn btn-glass">
                            Lihat Paket Kami
                        </a>
                    </div>
                </div>
                <div class="col-lg-6 d-none d-lg-block text-end">
                    <!-- SVG Orang Modern -->
                    <img src="https://api.dicebear.com/8.x/open-peeps/svg?seed=Felix&action=standing&clothes=hoodie&face=smile" 
                         alt="Person Illustration" 
                         style="height: 450px; filter: drop-shadow(0 20px 30px rgba(0,0,0,0.1));">
                </div>
            </div>
        </div>
    </section>

    <!-- Layanan Dinamis Database Section -->
    <section id="packages" class="py-5" style="background: rgba(255,255,255,0.6); backdrop-filter: blur(10px);">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="fw-bold" style="font-size: 2.5rem; letter-spacing: -1px;">Paket Layanan Kami</h2>
                <p class="text-muted fs-5">Pilih layanan yang paling sesuai dengan kebutuhan cucian Anda.</p>
            </div>
            
            <div class="row g-4 justify-content-center">
                <?php foreach ($layanans as $l): ?>
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="card h-100 p-4 border-0 shadow-sm" style="border-radius: 28px; background: #fff; transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1); cursor: pointer;" onmouseover="this.style.transform='translateY(-5px)'; this.style.boxShadow='0 20px 40px rgba(67, 97, 238, 0.1)';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 6px rgba(0,0,0,0.05)';">
                        <h4 class="fw-bolder text-primary mb-2"><?= esc($l['nama_layanan']) ?></h4>
                        <p class="text-muted mb-4" style="min-height: 48px;"><?= esc($l['deskripsi']) ?></p>
                        <h2 class="fw-black mb-4" style="font-weight: 800;">Rp <?= number_format($l['harga_per_kg'], 0, ',', '.') ?> <span class="fs-6 text-muted fw-normal">/ Kg</span></h2>
                        
                        <div class="bg-light rounded-4 p-3 mb-4">
                            <ul class="list-unstyled mb-0 text-muted small fw-medium text-start">
                                <li class="mb-2"><i class="fa-solid fa-clock text-accent me-2" style="color: var(--accent);"></i> Estimasi selesai: <strong><?= $l['estimasi_hari'] ?> Hari</strong></li>
                                <li class="mb-2"><i class="fa-solid fa-shield-check text-success me-2"></i> Garansi Cuci Ulang</li>
                                <li class="mb-0"><i class="fa-solid fa-shirt text-success me-2"></i> Kualitas Premium</li>
                            </ul>
                        </div>
                        
                        <div class="mt-auto">
                            <a href="/register" class="btn btn-outline-primary w-100 rounded-pill py-2 fw-bold" style="border-width: 2px;">Pesan Paket Ini</a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Features Section (Bento Grid) -->
    <section id="features" class="py-5 mt-4">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="fw-bold" style="font-size: 2.5rem; letter-spacing: -1px;">Kenapa TheLaundry?</h2>
                <p class="text-muted fs-5">Teknologi modern berpadu dengan keahlian mencuci.</p>
            </div>
            
            <div class="row g-4 features-row justify-content-center">
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="bento-card">
                        <div class="bento-icon">
                            <i class="fa-solid fa-bolt"></i>
                        </div>
                        <h4 class="fw-bold mb-3">Layanan Kilat</h4>
                        <p class="text-muted">Butuh pakaian bersih segera? Kami menyediakan layanan express dengan kualitas tetap maksimal.</p>
                    </div>
                </div>
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="bento-card">
                        <div class="bento-icon" style="background: rgba(16, 185, 129, 0.1); color: #10b981;">
                            <i class="fa-solid fa-mobile-screen-button"></i>
                        </div>
                        <h4 class="fw-bold mb-3">Pesan Lewat HP</h4>
                        <p class="text-muted">Buat pesanan tanpa perlu menelepon. Cukup masuk ke akun Anda dan estimasi harga akan langsung terlihat.</p>
                    </div>
                </div>
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="bento-card">
                        <div class="bento-icon" style="background: rgba(245, 158, 11, 0.1); color: #f59e0b;">
                            <i class="fa-solid fa-shield-halved"></i>
                        </div>
                        <h4 class="fw-bold mb-3">Garansi Bersih</h4>
                        <p class="text-muted">Pakaian luntur atau kurang bersih? Kami garansi cuci ulang tanpa biaya tambahan. Kepercayaan Anda adalah prioritas.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer mt-5">
        <div class="container">
            <h4 class="fw-bold text-dark mb-4">
                <i class="fa-solid fa-soap text-primary"></i> TheLaundry
            </h4>
            <p>&copy; <?= date('Y') ?> TheLaundry Inc. All rights reserved.<br>Dibuat untuk Tugas Besar Web Application 2026.</p>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
