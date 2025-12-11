<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mocid - Smart Electricity Monitoring System</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary: #3b82f6;
            --primary-dark: #2563eb;
            --secondary: #10b981;
            --secondary-dark: #059669;
            --dark: #1e293b;
            --light: #f8fafc;
            --gradient: linear-gradient(135deg, #4f46e5, #3b82f6);
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            color: #333;
        }

        .navbar-brand {
            font-weight: 700;
            font-size: 1.8rem;
        }

        .hero-section {
            padding: 100px 0;
            color: white;
            position: relative;
            overflow: hidden;
        }

        .hero-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.4);
            z-index: 1;
        }

        .hero-content {
            position: relative;
            z-index: 2;
        }

        .feature-card {
            border: none;
            border-radius: 15px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            overflow: hidden;
            height: 100%;
        }

        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
        }

        .card-header-custom {
            background: var(--gradient);
            color: white;
            padding: 1.5rem;
            text-align: center;
        }

        .btn-custom {
            border-radius: 50px;
            padding: 12px 30px;
            font-weight: 500;
            transition: all 0.3s ease;
            border: none;
        }

        .btn-primary-custom {
            background: var(--gradient);
            color: white;
        }

        .btn-primary-custom:hover {
            transform: translateY(-3px);
            box-shadow: 0 7px 15px rgba(59, 130, 246, 0.4);
        }

        .btn-success-custom {
            background: linear-gradient(135deg, #10b981, #059669);
            color: white;
        }

        .btn-success-custom:hover {
            transform: translateY(-3px);
            box-shadow: 0 7px 15px rgba(16, 185, 129, 0.4);
        }

        .icon-container {
            width: 70px;
            height: 70px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            background: rgba(59, 130, 246, 0.1);
            color: var(--primary);
            font-size: 1.8rem;
        }

        .stats-section {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border-radius: 15px;
            padding: 40px 20px;
        }

        .stat-number {
            font-size: 2.5rem;
            font-weight: 700;
            color: white;
            margin-bottom: 0;
        }

        .stat-label {
            font-size: 0.9rem;
            color: rgba(255, 255, 255, 0.8);
        }

        .access-card {
            border-radius: 15px;
            overflow: hidden;
            transition: all 0.3s ease;
            border: none;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
        }

        .access-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
        }

        .admin-card .card-header {
            background: linear-gradient(135deg, #4f46e5, #6366f1);
        }

        .client-card .card-header {
            background: linear-gradient(135deg, #10b981, #34d399);
        }

        .floating {
            animation: floating 3s ease-in-out infinite;
        }

        @keyframes floating {
            0% { transform: translate(0, 0px); }
            50% { transform: translate(0, -15px); }
            100% { transform: translate(0, 0px); }
        }

        .pulse {
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(59, 130, 246, 0.7); }
            70% { transform: scale(1); box-shadow: 0 0 0 10px rgba(59, 130, 246, 0); }
            100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(59, 130, 246, 0); }
        }

        footer {
            background: rgba(0, 0, 0, 0.2);
            color: rgba(255, 255, 255, 0.8);
            padding: 30px 0;
            margin-top: 50px;
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="#">
                <i class="fas fa-bolt me-2"></i>MOCID
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="#features">Fitur</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#about">Tentang</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#contact">Kontak</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 hero-content">
                    <h1 class="display-4 fw-bold mb-4">Smart Electricity Monitoring</h1>
                    <p class="lead mb-4">Pantau, analisis, dan optimalkan konsumsi listrik Anda dengan sistem monitoring cerdas berbasis AI. Lebih efisien, lebih hemat, lebih pintar.</p>
                    <div class="d-flex flex-wrap gap-3 mb-5">
                        <a href="#access" class="btn btn-light btn-lg px-4 py-3 fw-bold">Mulai Sekarang</a>
                        <a href="#features" class="btn btn-outline-light btn-lg px-4 py-3">Pelajari Fitur</a>
                    </div>
                    
                    <div class="stats-section">
                        <div class="row text-center">
                            <div class="col-md-3 col-6 mb-4">
                                <h3 class="stat-number">99.9%</h3>
                                <p class="stat-label">Uptime</p>
                            </div>
                            <div class="col-md-3 col-6 mb-4">
                                <h3 class="stat-number">24/7</h3>
                                <p class="stat-label">Monitoring</p>
                            </div>
                            <div class="col-md-3 col-6 mb-4">
                                <h3 class="stat-number">AI</h3>
                                <p class="stat-label">Powered</p>
                            </div>
                            <div class="col-md-3 col-6 mb-4">
                                <h3 class="stat-number">100%</h3>
                                <p class="stat-label">Aman</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 text-center">
                    <div class="p-5 floating">
                        <div class="icon-container pulse" style="width: 150px; height: 150px; background: rgba(255,255,255,0.2);">
                            <i class="fas fa-bolt" style="font-size: 4rem; color: white;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="py-5 bg-light">
        <div class="container">
            <div class="row text-center mb-5">
                <div class="col">
                    <h2 class="fw-bold mb-3">Fitur Unggulan</h2>
                    <p class="text-muted">Solusi lengkap untuk monitoring dan manajemen energi</p>
                </div>
            </div>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="feature-card card">
                        <div class="card-body text-center p-4">
                            <div class="icon-container">
                                <i class="fas fa-chart-line"></i>
                            </div>
                            <h5 class="card-title">Monitoring Real-time</h5>
                            <p class="card-text">Pantau konsumsi listrik secara langsung dengan update data real-time dan visualisasi interaktif.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card card">
                        <div class="card-body text-center p-4">
                            <div class="icon-container">
                                <i class="fas fa-robot"></i>
                            </div>
                            <h5 class="card-title">Deteksi Anomali AI</h5>
                            <p class="card-text">Sistem AI canggih mendeteksi pola tidak normal dan potensi masalah dalam penggunaan listrik.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card card">
                        <div class="card-body text-center p-4">
                            <div class="icon-container">
                                <i class="fas fa-mobile-alt"></i>
                            </div>
                            <h5 class="card-title">Kontrol Jarak Jauh</h5>
                            <p class="card-text">Kelola dan kendalikan perangkat listrik dari mana saja melalui aplikasi mobile.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card card">
                        <div class="card-body text-center p-4">
                            <div class="icon-container">
                                <i class="fas fa-file-invoice-dollar"></i>
                            </div>
                            <h5 class="card-title">Analisis Biaya</h5>
                            <p class="card-text">Hitung dan analisis biaya listrik dengan prediksi pengeluaran bulanan.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card card">
                        <div class="card-body text-center p-4">
                            <div class="icon-container">
                                <i class="fas fa-bell"></i>
                            </div>
                            <h5 class="card-title">Notifikasi Cerdas</h5>
                            <p class="card-text">Dapatkan pemberitahuan untuk konsumsi berlebih, anomali, dan tips penghematan.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card card">
                        <div class="card-body text-center p-4">
                            <div class="icon-container">
                                <i class="fas fa-database"></i>
                            </div>
                            <h5 class="card-title">Laporan Detail</h5>
                            <p class="card-text">Generate laporan periodik dengan analisis mendalam tentang pola konsumsi.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Access Section -->
    <section id="access" class="py-5">
        <div class="container">
            <div class="row text-center mb-5">
                <div class="col">
                    <h2 class="fw-bold mb-3 text-white">Akses Sistem</h2>
                    <p class="text-light">Pilih jenis akses sesuai peran Anda</p>
                </div>
            </div>
            <div class="row justify-content-center">
                <div class="col-lg-5 col-md-6 mb-4">
                    <div class="access-card card admin-card h-100">
                        <div class="card-header text-white py-4">
                            <h4><i class="fas fa-user-shield me-2"></i>Admin Area</h4>
                            <p class="mb-0">Manajemen sistem menyeluruh</p>
                        </div>
                        <div class="card-body p-4 d-flex flex-column">
                            <ul class="list-unstyled mb-4 flex-grow-1">
                                <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Kelola produk dan layanan</li>
                                <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Pantau semua perangkat client</li>
                                <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Kelola pesanan dan pembayaran</li>
                                <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Generate laporan sistem</li>
                                <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Konfigurasi MQTT topics</li>
                            </ul>
                            <div class="d-flex flex-column gap-2 mt-auto">
                                <a href="{{ route('admin.login') }}" class="btn btn-primary-custom btn-custom">Masuk sebagai Admin</a>
                                <a href="{{ route('admin.register') }}" class="btn btn-outline-primary btn-custom">Daftar Admin Baru</a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-5 col-md-6 mb-4">
                    <div class="access-card card client-card h-100">
                        <div class="card-header text-white py-4">
                            <h4><i class="fas fa-user me-2"></i>Client Area</h4>
                            <p class="mb-0">Monitoring perangkat pribadi</p>
                        </div>
                        <div class="card-body p-4 d-flex flex-column">
                            <ul class="list-unstyled mb-4 flex-grow-1">
                                <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Pantau konsumsi listrik real-time</li>
                                <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Kontrol perangkat jarak jauh</li>
                                <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Lihat riwayat dan analisis data</li>
                                <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Pesan produk dan layanan</li>
                                <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Terima notifikasi anomali</li>
                            </ul>
                            <div class="d-flex flex-column gap-2 mt-auto">
                                <a href="{{ route('client.login') }}" class="btn btn-success-custom btn-custom">Masuk sebagai Client</a>
                                <a href="{{ route('client.register') }}" class="btn btn-outline-success btn-custom">Daftar Client Baru</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="py-5 bg-white">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h2 class="fw-bold mb-4">Tentang Mocid</h2>
                    <p class="mb-4">Mocid adalah platform monitoring listrik cerdas yang menggabungkan teknologi IoT dengan kecerdasan buatan untuk memberikan solusi manajemen energi yang komprehensif.</p>
                    <p class="mb-4">Dengan sistem kami, Anda dapat memantau, menganalisis, dan mengoptimalkan penggunaan listrik di rumah, kantor, atau industri Anda dengan mudah dan efisien.</p>
                    <div class="d-flex gap-3">
                        <div class="text-center">
                            <h4 class="text-primary fw-bold">5+</h4>
                            <p class="text-muted">Tahun Pengalaman</p>
                        </div>
                        <div class="text-center">
                            <h4 class="text-primary fw-bold">500+</h4>
                            <p class="text-muted">Klien Aktif</p>
                        </div>
                        <div class="text-center">
                            <h4 class="text-primary fw-bold">10K+</h4>
                            <p class="text-muted">Perangkat Terhubung</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="p-5">
                        <div class="icon-container mx-auto" style="width: 120px; height: 120px; background: rgba(59, 130, 246, 0.1);">
                            <i class="fas fa-leaf" style="font-size: 3rem; color: #10b981;"></i>
                        </div>
                        <h4 class="text-center mt-4">Hemat Energi, Selamatkan Bumi</h4>
                        <p class="text-center text-muted">Dengan Mocid, Anda tidak hanya menghemat biaya, tetapi juga berkontribusi pada pelestarian lingkungan dengan mengurangi pemborosan energi.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-4">
                    <h5><i class="fas fa-bolt me-2"></i>MOCID</h5>
                    <p>Platform monitoring listrik cerdas untuk rumah, kantor, dan industri.</p>
                </div>
                <div class="col-md-4 mb-4">
                    <h5>Kontak</h5>
                    <p><i class="fas fa-envelope me-2"></i> info@mocid.com</p>
                    <p><i class="fas fa-phone me-2"></i> +62 21 1234 5678</p>
                </div>
                <div class="col-md-4 mb-4">
                    <h5>Ikuti Kami</h5>
                    <div class="d-flex gap-3">
                        <a href="#" class="text-light"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="text-light"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="text-light"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="text-light"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>
            </div>
            <hr class="my-4" style="border-color: rgba(255,255,255,0.1);">
            <div class="text-center">
                <small>&copy; {{ date('Y') }} Mocid - Smart Electricity Monitoring System. All rights reserved.</small>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Smooth scrolling for navigation links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                document.querySelector(this.getAttribute('href')).scrollIntoView({
                    behavior: 'smooth'
                });
            });
        });

        // Animation on scroll
        function animateOnScroll() {
            const elements = document.querySelectorAll('.feature-card, .access-card');
            
            elements.forEach(element => {
                const elementTop = element.getBoundingClientRect().top;
                const elementVisible = 150;
                
                if (elementTop < window.innerHeight - elementVisible) {
                    element.style.opacity = "1";
                    element.style.transform = "translateY(0)";
                }
            });
        }

        // Set initial state for animation
        document.querySelectorAll('.feature-card, .access-card').forEach(element => {
            element.style.opacity = "0";
            element.style.transform = "translateY(20px)";
            element.style.transition = "opacity 0.5s ease, transform 0.5s ease";
        });

        // Run animation on load and scroll
        window.addEventListener('load', animateOnScroll);
        window.addEventListener('scroll', animateOnScroll);
    </script>
</body>
</html>