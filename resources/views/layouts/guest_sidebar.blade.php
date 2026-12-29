<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal Siswa - SMA BTB</title>
    <!-- Bootstrap 5 & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

    <style>
        body {
            background-color: #f4f7f6;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
        }
        .wrapper {
            display: flex;
            align-items: stretch;
            min-height: 100vh;
            width: 100%;
            overflow-x: hidden;
        }

        #sidebar {
            width: 280px;
            min-width: 280px;
            max-width: 280px;
            flex-shrink: 0;
            background: #ffffff;
            min-height: 100vh;
            border-right: 1px solid #e3e6f0;
            transition: all 0.3s;
        }

        .sidebar-header {
            padding: 28px 20px 16px;
            text-align: center;
            background: #fff;
        }
        .user-panel {
            padding: 16px 20px 20px;
            border-bottom: 1px solid #f1f3f9;
            margin-bottom: 10px;
        }

        #sidebar ul li a {
            padding: 11px 20px;
            display: flex;
            align-items: center;
            color: #4e73df;
            text-decoration: none;
            font-weight: 600;
            transition: 0.2s;
            margin: 5px 14px;
            border-radius: 10px;
        }

        #sidebar ul li a:hover {
            background: #f8f9fc;
            color: #224abe;
        }
        #sidebar ul li a.active {
            background: #4e73df;
            color: #fff;
            box-shadow: 0 4px 15px rgba(78,115,223,0.3);
        }
        #sidebar ul li a i {
            margin-right: 10px;
        }

        #content {
            flex: 1 1 auto;
            min-width: 0;
            padding: 32px 40px;
        }
        .card {
            border: none;
            border-radius: 15px;
            transition: 0.3s;
        }
        .card:hover {
            transform: translateY(-3px);
        }
        .badge-role {
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
    </style>
</head>
<body>
    <div class="wrapper">
        <!-- Sidebar -->
        <nav id="sidebar">
            <div class="sidebar-header">
                <h4 class="fw-bold text-primary mb-0">
                    <i class="bi bi-mortarboard-fill"></i> SMA BTB
                </h4>
            </div>

            <div class="user-panel text-center">
                @auth
                    <div class="mb-2">
                        <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=4e73df&color=fff"
                             class="rounded-circle shadow-sm" width="70" alt="{{ Auth::user()->name }}">
                    </div>
                    <h6 class="fw-bold mb-1">{{ Auth::user()->name }}</h6>
                    <span class="badge bg-light text-success border border-success badge-role">Siswa</span>
                @endauth

                @guest
                    <div class="mb-2">
                        <i class="bi bi-person-circle" style="font-size: 3rem; color: #ccc;"></i>
                    </div>
                    <h6 class="fw-bold mb-3">Tamu</h6>
                    <a href="{{ route('login') }}" class="btn btn-primary btn-sm w-100">Login</a>
                @endguest
            </div>

            <ul class="list-unstyled mt-2">
                <li>
                    <a href="{{ route('home') }}" class="{{ Request::is('home') ? 'active' : '' }}">
                        <i class="bi bi-grid-1x2-fill"></i> Dashboard
                    </a>
                </li>
                <li>
                    <a href="{{ route('berita.index') }}" class="{{ Request::is('berita*') ? 'active' : '' }}">
                        <i class="bi bi-newspaper"></i> Berita Sekolah
                    </a>
                </li>
                <li>
                    <a href="{{ route('pengumuman.index') }}" class="{{ Request::is('pengumuman*') ? 'active' : '' }}">
                        <i class="bi bi-megaphone-fill"></i> Pengumuman
                    </a>
                </li>
                <li>
                    <a href="{{ route('galeri.index') }}" class="{{ Request::is('galeri*') ? 'active' : '' }}">
                        <i class="bi bi-images"></i> Galeri Foto
                    </a>
                </li>
                <li>
                    <a href="{{ route('profil.index') }}" class="{{ Request::is('profil*') ? 'active' : '' }}">
                        <i class="bi bi-info-circle-fill"></i> Profil Sekolah
                    </a>
                </li>
                <li>
                    <a href="{{ route('kontak.index') }}" class="{{ Request::is('kontak*') ? 'active' : '' }}">
                        <i class="bi bi-telephone-fill"></i> Kontak Kami
                    </a>
                </li>
                <li class="mt-4 px-3">
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-link text-danger fw-bold text-decoration-none px-2">
                            <i class="bi bi-box-arrow-right me-1"></i> Keluar (Logout)
                        </button>
                    </form>
                </li>
            </ul>
        </nav>

        <!-- Main Content -->
        <main id="content">
            @yield('content')
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>