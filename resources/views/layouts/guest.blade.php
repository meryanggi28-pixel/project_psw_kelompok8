<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SMA Bintang Timur 1 Balige</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary-color: #0d6efd;
            --secondary-color: #f8f9fa;
            --accent-color: #00c6ff;
        }

        body { 
            font-family: 'Poppins', sans-serif;
            background-color: #f4f7f6;
            color: #333;
            scroll-behavior: smooth;
        }

        .navbar {
            background: linear-gradient(135deg, var(--primary-color), var(--accent-color));
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            padding: 15px 0;
            transition: all 0.3s;
        }

        .navbar-brand {
            font-weight: 700;
            letter-spacing: 0.5px;
            font-size: 1.4rem;
        }

        .nav-link {
            font-weight: 500;
            margin: 0 10px;
            transition: opacity 0.3s;
        }

        .nav-link:hover {
            opacity: 0.8;
        }

        .btn-login {
            background-color: white;
            color: var(--primary-color) !important;
            font-weight: 600;
            border-radius: 50px;
            padding: 8px 25px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            transition: all 0.3s;
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(0,0,0,0.15);
            background-color: var(--secondary-color);
        }

        footer {
            background-color: #212529;
            color: white;
            padding: 40px 0 20px;
            margin-top: 80px;
        }

        .footer-bottom {
            border-top: 1px solid rgba(255,255,255,0.1);
            padding-top: 20px;
            margin-top: 30px;
            font-size: 0.9rem;
            opacity: 0.7;
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark sticky-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="{{ route('landing') }}">
                <i class="bi bi-mortarboard-fill me-2"></i>
                SMA Bintang Timur 1
            </a>
            
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item">
                        <a class="nav-link {{ Request::is('/') ? 'active' : '' }}" href="{{ route('landing') }}">Home</a>
                    </li>
                    
                    @guest
                        <li class="nav-item">
                            <a class="nav-link btn-login ms-lg-3" href="{{ route('login') }}">
                                <i class="bi bi-person-fill me-1"></i> Login
                            </a>
                        </li>
                    @else
                        <li class="nav-item">
                            <a class="nav-link fw-bold" href="{{ route('home') }}">
                                <i class="bi bi-speedometer2 me-1"></i> Dashboard
                            </a>
                        </li>
                    @endguest
                </ul>
            </div>
        </div>
    </nav>

    <main>
        @yield('content')
    </main>

    <footer>
        <div class="container">
            <div class="row g-4">
                <div class="col-md-6">
                    <h5 class="fw-bold mb-3">SMA Bintang Timur 1 Balige</h5>
                    <p class="small opacity-75 w-75">Mewujudkan insan pendidikan yang takut akan Tuhan, unggul dalam mutu, berkarakter, peduli lingkungan dan cinta tanah air.</p>
                </div>
                <div class="col-md-3">
                    <h6 class="fw-bold mb-3">Link Cepat</h6>
                    <ul class="list-unstyled small opacity-75">
                        <li class="mb-2"><a href="{{ route('profil.index') }}" class="text-white text-decoration-none">Profil Sekolah</a></li>
                        <li class="mb-2"><a href="{{ route('galeri.index') }}" class="text-white text-decoration-none">Galeri Kegiatan</a></li>
                        <li class="mb-2"><a href="{{ route('kontak.index') }}" class="text-white text-decoration-none">Kontak Kami</a></li>
                    </ul>
                </div>
                <div class="col-md-3">
                    <h6 class="fw-bold mb-3">Media Sosial</h6>
                    <div class="d-flex gap-3">
                        <a href="https://www.facebook.com/btbjayaselalu123/?locale=id_ID" class="text-white fs-5"><i class="bi bi-facebook"></i></a>
                        <a href="https://www.instagram.com/osissmabtb/" class="text-white fs-5"><i class="bi bi-instagram"></i></a>
                        <a href="https://www.youtube.com/@smabtb1balige153/videos" class="text-white fs-5"><i class="bi bi-youtube"></i></a>
                    </div>
                </div>
            </div>
            <div class="footer-bottom text-center">
                <p>Copyright &copy; 2026 Kelompok 07. All Rights Reserved.</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>