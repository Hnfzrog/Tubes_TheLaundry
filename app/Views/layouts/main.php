<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'TheLaundry' ?></title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Google Fonts: Plus Jakarta Sans for 2026 Fluid Vibe -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- FontAwesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --sidebar-width: 280px;
            --primary-color: #0d1b2a;
            --accent-color: #4361ee;
            --accent-glow: rgba(67, 97, 238, 0.4);
            --surface-color: rgba(255, 255, 255, 0.7);
            --surface-border: rgba(255, 255, 255, 0.5);
            --text-main: #1e293b;
            --text-muted: #64748b;
        }
        
        /* Animated Mesh Gradient Background */
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: radial-gradient(at 0% 0%, hsla(253,16%,7%,1) 0, transparent 50%), 
                        radial-gradient(at 50% 0%, hsla(225,39%,30%,1) 0, transparent 50%), 
                        radial-gradient(at 100% 0%, hsla(339,49%,30%,1) 0, transparent 50%);
            background-color: #e2e8f0;
            background-attachment: fixed;
            background-size: 200% 200%;
            animation: gradientMove 15s ease infinite;
            color: var(--text-main);
            overflow-x: hidden;
            min-height: 100vh;
        }

        @keyframes gradientMove {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        /* Ambient background overlay to make it light */
        .ambient-bg {
            position: fixed;
            top: 0; left: 0; right: 0; bottom: 0;
            background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
            opacity: 0.85;
            z-index: -1;
        }

        /* Floating Glass Sidebar (2026 Style) */
        .sidebar {
            position: fixed;
            top: 24px;
            left: 24px;
            bottom: 24px;
            width: var(--sidebar-width);
            background: rgba(255, 255, 255, 0.6);
            backdrop-filter: blur(24px);
            -webkit-backdrop-filter: blur(24px);
            border: 1px solid var(--surface-border);
            border-radius: 32px;
            padding: 2rem 1.5rem;
            z-index: 1000;
            box-shadow: 0 20px 40px rgba(0,0,0,0.08);
            display: flex;
            flex-direction: column;
        }

        .sidebar-brand {
            font-size: 1.5rem;
            font-weight: 800;
            text-align: center;
            padding-bottom: 2rem;
            color: var(--primary-color);
            text-decoration: none;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
        }
        
        .sidebar-brand i {
            color: var(--accent-color);
            font-size: 1.8rem;
            filter: drop-shadow(0 4px 6px var(--accent-glow));
        }

        .nav-link {
            color: var(--text-muted);
            padding: 1rem 1.5rem;
            font-weight: 600;
            border-radius: 16px;
            margin-bottom: 0.5rem;
            transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
            display: flex;
            align-items: center;
        }

        .nav-link i {
            width: 28px;
            font-size: 1.2rem;
        }

        .nav-link:hover, .nav-link.active {
            color: #fff;
            background: var(--accent-color);
            box-shadow: 0 10px 20px var(--accent-glow);
            transform: translateY(-2px);
        }

        /* Main Content Wrapper */
        .main-wrapper {
            margin-left: calc(var(--sidebar-width) + 48px);
            padding: 24px 48px 48px 0;
            min-height: 100vh;
        }

        /* Topbar (User Info) */
        .topbar {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            padding-bottom: 2rem;
        }

        .user-profile {
            background: rgba(255, 255, 255, 0.6);
            backdrop-filter: blur(12px);
            border: 1px solid var(--surface-border);
            padding: 0.5rem 1rem;
            border-radius: 50px;
            display: flex;
            align-items: center;
            gap: 12px;
            font-weight: 700;
            color: var(--primary-color);
            box-shadow: 0 8px 16px rgba(0,0,0,0.05);
            cursor: pointer;
            text-decoration: none;
            transition: transform 0.2s ease;
        }

        .user-profile:hover {
            transform: translateY(-2px);
        }

        .user-profile .avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: var(--accent-color);
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1rem;
            box-shadow: 0 4px 8px var(--accent-glow);
        }

        .dropdown-menu {
            border: 1px solid var(--surface-border);
            background: rgba(255,255,255,0.9);
            backdrop-filter: blur(20px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        
        .dropdown-item {
            font-weight: 600;
            color: var(--text-muted);
            transition: all 0.2s;
        }

        .dropdown-item:hover {
            background: rgba(67, 97, 238, 0.1);
            color: var(--accent-color);
        }

        .dropdown-item.text-danger:hover {
            background: rgba(239, 68, 68, 0.1);
            color: #ef4444 !important;
        }

        /* Bento Grid Cards & Glassmorphism */
        .card {
            background: var(--surface-color);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid var(--surface-border);
            border-radius: 28px;
            box-shadow: 0 16px 32px rgba(0,0,0,0.04);
            transition: transform 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275), box-shadow 0.4s ease;
            overflow: hidden;
        }
        
        /* Modern table styling */
        .table {
            background: transparent;
            margin-bottom: 0;
        }
        .table>:not(caption)>*>* {
            padding: 1.2rem 1rem;
            border-bottom-color: rgba(0,0,0,0.05);
            background: transparent;
        }
        .table-light {
            background: rgba(255,255,255,0.5) !important;
        }
        .table-light th {
            font-weight: 700;
            color: var(--text-muted);
            text-transform: uppercase;
            font-size: 0.85rem;
            letter-spacing: 0.5px;
        }
        
        .btn-primary {
            background: var(--accent-color);
            border: none;
            border-radius: 50px;
            padding: 12px 28px;
            font-weight: 600;
            box-shadow: 0 8px 16px var(--accent-glow);
            transition: all 0.3s ease;
        }
        .btn-primary:hover {
            background: #3152e0;
            transform: translateY(-3px) scale(1.02);
            box-shadow: 0 12px 24px var(--accent-glow);
        }

        .form-control, .form-select {
            border-radius: 16px;
            padding: 0.8rem 1.2rem;
            border: 1px solid rgba(0,0,0,0.1);
            background: rgba(255,255,255,0.8);
        }
        .form-control:focus, .form-select:focus {
            box-shadow: 0 0 0 4px var(--accent-glow);
            border-color: var(--accent-color);
            background: #fff;
        }

        .badge {
            border-radius: 50px;
            padding: 0.5em 1em;
            font-weight: 600;
        }

        /* Auth Layout */
        .auth-wrapper {
            margin-left: 0;
            padding: 2rem;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* Mobile Responsiveness */
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-150%);
                transition: transform 0.4s cubic-bezier(0.25, 0.8, 0.25, 1);
                width: 280px;
                left: 16px;
                top: 16px;
                bottom: 16px;
                box-shadow: 0 20px 40px rgba(0,0,0,0.2);
            }
            .sidebar.show {
                transform: translateX(0);
            }
            .main-wrapper {
                margin-left: 0;
                padding: 16px;
            }
            .topbar {
                justify-content: space-between !important;
                padding-bottom: 1.5rem;
            }
            .card {
                padding: 1.5rem !important;
            }
        }
    </style>
</head>
<body>
    <!-- Ambient Background -->
    <div class="ambient-bg"></div>

    <?php if (session()->get('isLoggedIn')): ?>
        <!-- Floating Glass Sidebar -->
        <nav class="sidebar">
            <a href="/" class="sidebar-brand">
                <i class="fa-solid fa-soap"></i>TheLaundry
            </a>
            
            <ul class="nav flex-column mt-4">
                <li class="nav-item px-3 mb-3 text-uppercase fw-bold" style="font-size: 0.7rem; letter-spacing: 1.5px; color: #94a3b8;">Main Navigation</li>
                
                <?php if (session()->get('role') === 'admin'): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="/admin/transaksi"><i class="fa-solid fa-layer-group"></i> Transaksi</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/admin/pelanggan"><i class="fa-solid fa-user-group"></i> Pelanggan</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/admin/layanan"><i class="fa-solid fa-sparkles"></i> Layanan</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/admin/laporan/filter"><i class="fa-solid fa-chart-line"></i> Analytics</a>
                    </li>
                <?php else: ?>
                    <li class="nav-item">
                        <a class="nav-link" href="/pelanggan/transaksi/create"><i class="fa-solid fa-wand-magic-sparkles"></i> Buat Pesanan</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/pelanggan/transaksi"><i class="fa-solid fa-clock-rotate-left"></i> Riwayat</a>
                    </li>
                <?php endif; ?>
            </ul>
        </nav>

        <div class="main-wrapper">
            <!-- Topbar (User Info & Dropdown) -->
            <div class="topbar d-flex justify-content-end">
                <!-- Hamburger Button (Mobile Only) -->
                <button class="btn btn-white border-0 shadow-sm d-md-none me-auto rounded-circle" id="sidebarToggle" style="width: 45px; height: 45px; background: rgba(255,255,255,0.8); backdrop-filter: blur(10px);">
                    <i class="fa-solid fa-bars text-primary"></i>
                </button>

                <div class="dropdown">
                    <a href="#" class="user-profile dropdown-toggle" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <span class="d-none d-md-block"><?= session()->get('username') ?></span>
                        <div class="avatar">
                            <i class="fa-solid fa-user"></i>
                        </div>
                    </a>
                    
                    <ul class="dropdown-menu dropdown-menu-end mt-2 p-2" style="border-radius: 20px; min-width: 200px;">
                        <li class="px-3 py-2 text-muted small fw-bold text-uppercase">Akun Saya</li>
                        
                        <?php if (session()->get('role') === 'pelanggan'): ?>
                        <li>
                            <a class="dropdown-item py-2" style="border-radius: 12px;" href="/pelanggan/profil">
                                <i class="fa-regular fa-id-card me-2 text-primary"></i> Profil Saya
                            </a>
                        </li>
                        <?php endif; ?>
                        
                        <li><hr class="dropdown-divider opacity-10 my-1"></li>
                        
                        <li>
                            <a class="dropdown-item py-2 text-danger" style="border-radius: 12px;" href="/logout">
                                <i class="fa-solid fa-right-from-bracket me-2"></i> Sign Out
                            </a>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Flash Messages -->
            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success border-0 rounded-4 shadow-sm mb-4" style="background: rgba(34, 197, 94, 0.15); color: #166534; backdrop-filter: blur(10px);">
                    <i class="fa-solid fa-circle-check me-2"></i> <?= session()->getFlashdata('success') ?>
                </div>
            <?php endif; ?>
            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger border-0 rounded-4 shadow-sm mb-4" style="background: rgba(239, 68, 68, 0.15); color: #991b1b; backdrop-filter: blur(10px);">
                    <i class="fa-solid fa-triangle-exclamation me-2"></i> <?= session()->getFlashdata('error') ?>
                </div>
            <?php endif; ?>

            <!-- Main Content -->
            <?= $this->renderSection('content') ?>
        </div>

    <?php else: ?>
        <!-- Auth Layout (No Sidebar) -->
        <div class="auth-wrapper">
            <div class="container">
                <?= $this->renderSection('content') ?>
            </div>
        </div>
    <?php endif; ?>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const sidebarToggle = document.getElementById('sidebarToggle');
            const sidebar = document.querySelector('.sidebar');
            if(sidebarToggle) {
                sidebarToggle.addEventListener('click', function(e) {
                    sidebar.classList.toggle('show');
                    e.stopPropagation();
                });
                
                // Close sidebar when clicking outside on mobile
                document.addEventListener('click', function(e) {
                    if (window.innerWidth <= 768 && sidebar.classList.contains('show') && !sidebar.contains(e.target)) {
                        sidebar.classList.remove('show');
                    }
                });
            }
        });
    </script>
</body>
</html>
