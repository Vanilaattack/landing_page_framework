<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HMIT | Universitas Teknologi Sumbawa</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">

    <style>
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background-color: #f8fafc;
        }
        .navbar {
            backdrop-filter: blur(10px);
            background-color: rgba(255, 255, 255, 0.8);
            border-bottom: 1px solid #e2e8f0;
        }
        .hero-section {
            padding-top: 120px;
            padding-bottom: 80px;
            background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 100%);
            color: white;
        }
        .text-indigo-400 { color: #818cf8 !important; }
        .btn-primary {
            background-color: #4f46e5;
            border: none;
            padding: 12px 30px;
            border-radius: 12px;
            font-weight: bold;
            transition: all 0.3s;
        }
        .btn-primary:hover {
            background-color: #4338ca;
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(79, 70, 229, 0.3);
        }
        .division-card {
            background: white;
            padding: 40px;
            border-radius: 20px;
            border: 1px solid #f1f5f9;
            transition: all 0.3s;
            height: 100%;
        }
        .division-card:hover {
            border-color: #818cf8;
            transform: translateY(-5px);
        }
        .division-icon {
            font-size: 2.5rem;
            color: #4f46e5;
            margin-bottom: 20px;
        }
        footer {
            background-color: #0f172a;
            color: #94a3b8;
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg fixed-top py-3">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center fw-bold" href="#" style="color: #1e1b4b;">
                <div class="bg-primary text-white p-2 rounded-3 me-2 d-inline-block">
                    <i class="fas fa-terminal"></i>
                </div>
                HMIT UTS
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto fw-semibold">
                    <li class="nav-item"><a class="nav-link text-primary" href="#">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link" href="#tentang">Tentang</a></li>
                    <li class="nav-item"><a class="nav-link" href="#divisi">Divisi</a></li>
                    <li class="nav-item"><a class="nav-link" href="#kontak">Kontak</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <header class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 text-center text-lg-start">
                    <h1 class="display-4 fw-extrabold mb-4">
                        Inovasi Tanpa Batas di <span class="text-indigo-400">Olat Maras</span>
                    </h1>
                    <p class="lead mb-5 text-secondary-emphasis" style="color: #cbd5e1 !important;">
                        Wadah kolaborasi Mahasiswa Informatika Universitas Teknologi Sumbawa untuk mengeksplorasi potensi teknologi masa depan.
                    </p>
                    <a href="#tentang" class="btn btn-primary btn-lg">Pelajari Selengkapnya</a>
                </div>
                <div class="col-lg-6 mt-5 mt-lg-0 text-center">
                    <img src="https://images.unsplash.com/photo-1555066931-4365d14bab8c?auto=format&fit=crop&w=600&q=80" 
                         alt="Coding" class="img-fluid rounded-5 shadow-lg border border-secondary border-opacity-25">
                </div>
            </div>
        </div>
    </header>

    <section id="divisi" class="py-5 my-5">
        <div class="container">
            <h2 class="text-center fw-bold mb-5 fst-italic">Struktur Divisi Kami</h2>
            <div class="row g-4 text-center">
                <div class="col-md-4">
                    <div class="division-card">
                        <i class="fas fa-brain division-icon"></i>
                        <h3 class="h4 fw-bold">PSDM</h3>
                        <p class="text-muted small">Pengembangan sumber daya dan kualitas anggota HMTI.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="division-card">
                        <i class="fas fa-code division-icon"></i>
                        <h3 class="h4 fw-bold">IPTEK</h3>
                        <p class="text-muted small">Pusat riset, teknologi, dan pengembangan skill pemrograman.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="division-card">
                        <i class="fas fa-bullhorn division-icon"></i>
                        <h3 class="h4 fw-bold">HUMAS</h3>
                        <p class="text-muted small">Jembatan informasi antara HMTI dengan internal dan eksternal kampus.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer id="kontak" class="py-5">
        <div class="container text-center">
            <p class="fw-bold mb-2 text-indigo-400 h5">HMTI Universitas Teknologi Sumbawa</p>
            <p class="small mb-4">Jl. Raya Olat Maras, Sumbawa Besar, NTB.</p>
            <div class="d-flex justify-center justify-content-center gap-4 mb-4">
                <a href="#" class="text-white fs-4"><i class="fab fa-instagram"></i></a>
                <a href="#" class="text-white fs-4"><i class="fab fa-github"></i></a>
                <a href="#" class="text-white fs-4"><i class="fab fa-linkedin"></i></a>
            </div>
            <div class="mt-4 pt-4 border-top border-secondary border-opacity-25 text-muted small fst-italic">
                &copy; {{ $tahun }} HMTI UTS. Created for Informatics Projects.
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>