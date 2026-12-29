<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - SMA BTB</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        :root {
            --bg-main: #f8f9fc;
            --bg-sidebar: #4e73df;
            --bg-card: #ffffff;
            --text-main: #212529;
            --border-card: #e3e6f0;
        }

        body.dark-theme {
            --bg-main: #0f172a;
            --bg-sidebar: #1e293b;
            --bg-card: #1e293b;
            --text-main: #f1f5f9;
            --border-card: #334155;
        }

        body { background-color: var(--bg-main); color: var(--text-main); transition: 0.25s; }
        #wrapper { display: flex; }
        #sidebar { min-width: 250px; background: var(--bg-sidebar); min-height: 100vh; color: white; transition: 0.25s; }
        .sidebar-heading { padding: 20px; font-weight: bold; font-size: 1.2rem; border-bottom: 1px solid rgba(255,255,255,0.1); }
        .nav-link { color: rgba(255,255,255,0.8); padding: 15px 20px; transition: 0.3s; }
        .nav-link:hover, .nav-link.active { color: white; background: rgba(255,255,255,0.1); }
        #content { width: 100%; padding: 30px; }
        .card-stats { border-left: 5px solid #4e73df; }

        body.dark-theme .card,
        body.dark-theme .table {
            background-color: var(--bg-card);
            color: var(--text-main);
            border-color: var(--border-card);
        }
        body.dark-theme .table th,
        body.dark-theme .table td {
            background-color: var(--bg-card);
            color: var(--text-main);
            border-color: var(--border-card);
        }
        body.dark-theme h1,
body.dark-theme h2,
body.dark-theme h3,
body.dark-theme h4,
body.dark-theme h5,
body.dark-theme .text-muted,
body.dark-theme .card-header {
    color: var(--text-main) !important;
}

body.dark-theme .card-header {
    background-color: #162032 !important;
    border-color: var(--border-card) !important;
}
    </style>
    <script>
        if (localStorage.getItem('admin-theme') === 'dark') {
            document.documentElement.classList.add('dark-init');
        }
    </script>
</head>
<body>
    <script>
        if (localStorage.getItem('admin-theme') === 'dark') {
            document.body.classList.add('dark-theme');
        }
    </script>
    <div id="wrapper">
        <nav id="sidebar">
            <div class="sidebar-heading text-center"><i class="bi bi-shield-lock-fill"></i> ADMIN SMA BTB</div>
            <div class="p-3 text-center border-bottom mb-3" style="background: rgba(0,0,0,0.1)">
                <small class="d-block text-uppercase">Administrator</small>
                <strong class="d-block">{{ Auth::user()->name }}</strong>
            </div>
            <div class="nav flex-column mt-2">
                <a href="{{ route('admin.dashboard') }}" class="nav-link {{ Request::is('admin/dashboard') ? 'active' : '' }}"><i class="bi bi-speedometer2 me-2"></i> Dashboard</a>
                
                <div class="px-3 mt-4 mb-2 small text-uppercase" style="opacity: 0.5">Kelola Data</div>
                <a href="{{ route('admin.berita.index') }}" class="nav-link {{ Request::is('admin/berita*') ? 'active' : '' }}"><i class="bi bi-newspaper me-2"></i> Kelola Berita</a>
                <a href="{{ route('admin.pengumuman.index') }}" class="nav-link {{ Request::is('admin/pengumuman*') ? 'active' : '' }}"><i class="bi bi-megaphone me-2"></i> Kelola Pengumuman</a>
                <a href="{{ route('admin.galeri.index') }}" class="nav-link"><i class="bi bi-images me-2"></i> Galeri Foto</a>
                
                <div class="px-3 mt-4 mb-2 small text-uppercase" style="opacity: 0.5">Sekolah</div>
                <a href="{{ route('admin.profil.index') }}" class="nav-link {{ Request::is('admin/profil*') ? 'active' : '' }}">
                <i class="bi bi-info-circle me-2"></i> Profil Sekolah </a>
                <a href="{{ route('admin.kontak.index') }}" class="nav-link"><i class="bi bi-geo-alt me-2"></i> Kontak</a>

                <div class="px-3 mt-4">
                    <button type="button" id="themeToggle" class="btn btn-outline-light btn-sm w-100">
                        <i class="bi bi-moon-stars me-1" id="themeIcon"></i>
                        <span id="themeText">Mode Gelap</span>
                    </button>
                </div>
                
                <hr class="mx-3 mt-4">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-link nav-link text-start w-100 text-warning"><i class="bi bi-box-arrow-right me-2"></i> Logout</button>
                </form>
            </div>
        </nav>

        <main id="content">
            @yield('content')
        </main>
    </div>

    <script>
        (function () {
            const btn = document.getElementById('themeToggle');
            const text = document.getElementById('themeText');
            const icon = document.getElementById('themeIcon');

            function updateUI() {
                const isDark = document.body.classList.contains('dark-theme');
                text.textContent = isDark ? 'Mode Terang' : 'Mode Gelap';
                icon.className = isDark ? 'bi bi-sun me-1' : 'bi bi-moon-stars me-1';
            }

            updateUI();

            btn.addEventListener('click', function () {
                document.body.classList.toggle('dark-theme');
                const isDark = document.body.classList.contains('dark-theme');
                localStorage.setItem('admin-theme', isDark ? 'dark' : 'light');
                updateUI();
            });
        })();
    </script>
</body>
</html>