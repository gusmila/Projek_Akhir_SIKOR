<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'SIKOR') · SIKOR</title>
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
    <style>
        :root { font-family: Inter, ui-sans-serif, system-ui, sans-serif; color: #172033; background: #f8fafc; }
        * { box-sizing: border-box; }
        body { margin: 0; min-height: 100vh; }
        a { color: #2563eb; text-decoration: none; }
        a:hover { text-decoration: underline; }
        .shell { min-height: 100vh; display: flex; }
        .sidebar { width: 240px; flex: 0 0 240px; padding: 24px 16px; color: white; background: #0f172a; display: flex; flex-direction: column; gap: 24px; }
        .sidebar-head { display: flex; align-items: center; justify-content: space-between; gap: 12px; }
        .sidebar-toggle { display: none; align-items: center; justify-content: center; flex-direction: column; gap: 4px; width: 38px; height: 38px; padding: 0; border: 0; border-radius: 10px; background: #1e293b; cursor: pointer; }
        .sidebar-toggle span { display: block; width: 18px; height: 2px; border-radius: 2px; background: #cbd5e1; transition: transform .2s ease, opacity .2s ease; }
        .sidebar-toggle:focus-visible { outline: 2px solid #60a5fa; outline-offset: 2px; }
        .brand { color: white; font-size: 22px; font-weight: 800; letter-spacing: .06em; padding: 0 12px; }
        .nav { display: grid; gap: 6px; }
        .nav a { color: #cbd5e1; padding: 10px 12px; border-radius: 9px; }
        .nav a.active { background: #2563eb; color: white; text-decoration: none; }
        @media (hover: hover) {
            .nav a:hover { background: #2563eb; color: white; text-decoration: none; }
        }
        .sidebar-foot { margin-top: auto; color: #cbd5e1; font-size: 13px; padding: 0 12px; }
        .main { min-width: 0; flex: 1; }
        .topbar { min-height: 70px; background: white; border-bottom: 1px solid #e2e8f0; padding: 16px 30px; display: flex; justify-content: space-between; align-items: center; gap: 16px; }
        .topbar strong { color: #0f172a; }
        .content { padding: 28px; max-width: 1320px; margin: 0 auto; }
        .page-head { display: flex; justify-content: space-between; align-items: center; gap: 16px; margin-bottom: 20px; }
        h1 { margin: 0; font-size: 26px; color: #0f172a; }
        h2 { margin: 0 0 14px; font-size: 19px; color: #0f172a; }
        .muted { color: #64748b; }
        .card { background: white; border: 1px solid #e2e8f0; border-radius: 14px; padding: 20px; box-shadow: 0 1px 2px #0f172a0a; }
        .filters, .form-grid { display: flex; flex-wrap: wrap; gap: 12px; align-items: end; }
        .form-grid { align-items: start; }
        .field { display: grid; gap: 6px; margin-bottom: 16px; min-width: 220px; flex: 1; }
        label { font-size: 13px; font-weight: 650; color: #334155; }
        input, select, textarea { width: 100%; border: 1px solid #cbd5e1; border-radius: 9px; padding: 10px 12px; color: #0f172a; background: white; font: inherit; }
        textarea { min-height: 100px; resize: vertical; }
        input:focus, select:focus, textarea:focus { outline: 2px solid #bfdbfe; border-color: #3b82f6; }
        .btn { display: inline-flex; justify-content: center; align-items: center; gap: 6px; padding: 9px 13px; border: 0; border-radius: 9px; background: #2563eb; color: white; font: inherit; font-weight: 650; cursor: pointer; }
        .btn:hover { background: #1d4ed8; color: white; text-decoration: none; }
        .btn.secondary { background: #e2e8f0; color: #1e293b; }
        .btn.danger { background: #dc2626; }
        .btn.small { padding: 7px 10px; font-size: 13px; }
        .actions { display: flex; flex-wrap: wrap; align-items: center; gap: 8px; }
        .actions form { margin: 0; }
        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 12px 10px; border-bottom: 1px solid #e2e8f0; text-align: left; vertical-align: middle; }
        th { color: #64748b; font-size: 12px; letter-spacing: .04em; text-transform: uppercase; }
        td { font-size: 14px; }
        .badge { display: inline-block; padding: 4px 9px; border-radius: 999px; background: #e2e8f0; font-size: 12px; font-weight: 650; }
        .badge.success { background: #dcfce7; color: #166534; }
        .badge.warning { background: #fef3c7; color: #92400e; }
        .badge.blue { background: #dbeafe; color: #1d4ed8; }
        .alert { margin: 18px 28px 0; padding: 12px 15px; border-radius: 10px; background: #dcfce7; color: #166534; }
        .alert.error { background: #fee2e2; color: #991b1b; }
        .alert ul { margin: 0; padding-left: 20px; }
        .error-text { color: #b91c1c; font-size: 13px; }
        .pagination { margin-top: 18px; }
        .details { display: grid; grid-template-columns: repeat(auto-fit, minmax(210px, 1fr)); gap: 16px; }
        .details dt { color: #64748b; font-size: 13px; }
        .details dd { margin: 5px 0 0; font-weight: 650; }
        .stat-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px; margin-bottom: 20px; }
        .stat { background: white; border: 1px solid #e2e8f0; border-radius: 14px; padding: 18px 20px; box-shadow: 0 1px 2px #0f172a0a; }
        .stat span { display: block; color: #64748b; font-size: 13px; font-weight: 650; }
        .stat strong { display: block; margin-top: 6px; font-size: 26px; color: #0f172a; }
        .stat small { display: block; margin-top: 6px; color: #64748b; }
        .quick-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(210px, 1fr)); gap: 14px; }
        .quick-link { display: block; background: white; border: 1px solid #e2e8f0; border-radius: 14px; padding: 16px 18px; box-shadow: 0 1px 2px #0f172a0a; }
        .quick-link:hover { border-color: #3b82f6; text-decoration: none; }
        .quick-link strong { display: block; color: #0f172a; margin-bottom: 4px; }
        .user-link { color: #0f172a; font-weight: 700; }
        .user-link:hover { color: #2563eb; }
        .nav-user { display: none; align-items: center; justify-content: space-between; gap: 10px; margin-top: 6px; padding: 12px 14px; border-radius: 9px; background: #1e293b; }
        .nav-user-name { display: block; color: #e2e8f0; font-weight: 650; }
        .nav-user-role { display: block; margin-top: 2px; color: #94a3b8; font-size: 12px; }
        .nav-user form { margin: 0; }
        @keyframes nav-in {
            from { opacity: 0; transform: translateY(-6px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .guest { max-width: 460px; margin: 9vh auto; padding: 24px; }
        .guest .brand { color: #0f172a; padding: 0; margin-bottom: 20px; }
        .guest .alert { margin: 0 0 16px; }
        @media (max-width: 760px) {
            .shell { display: block; }
            .sidebar { position: sticky; top: 0; z-index: 30; width: 100%; flex: none; padding: 14px 16px; gap: 12px; transition: transform .25s ease; }
            .sidebar.nav-hidden { transform: translateY(-100%); }
            .sidebar-head { width: 100%; }
            .brand { padding: 0; font-size: 20px; }
            .sidebar-toggle { display: inline-flex; }
            .nav { display: none; width: 100%; grid-template-columns: 1fr; gap: 6px; }
            .sidebar.nav-open .nav { display: grid; animation: nav-in .18s ease; }
            .nav a { text-align: left; background: #1e293b; padding: 12px 14px; font-size: 14px; }
            .nav a.active { background: #2563eb; }
            .sidebar.nav-open .nav-user { display: flex; }
            .sidebar.nav-open .sidebar-toggle span:nth-child(1) { transform: translateY(6px) rotate(45deg); }
            .sidebar.nav-open .sidebar-toggle span:nth-child(2) { opacity: 0; }
            .sidebar.nav-open .sidebar-toggle span:nth-child(3) { transform: translateY(-6px) rotate(-45deg); }
            .sidebar-foot { display: none; }
            .topbar { display: none; }
            .content { padding: 20px 14px; }
            .page-head { align-items: flex-start; flex-direction: column; }
            .alert { margin-left: 14px; margin-right: 14px; }
            .guest { margin: 5vh 14px; }
        }
    </style>
</head>
<body>
    @if (auth()->check())
        <div class="shell">
            <aside class="sidebar">
                <div class="sidebar-head">
                    <a class="brand" href="{{ route('members.index') }}">SIKOR</a>
                    <button class="sidebar-toggle" type="button" aria-label="Buka menu navigasi" aria-expanded="false" aria-controls="main-nav">
                        <span></span><span></span><span></span>
                    </button>
                </div>
                <nav class="nav" id="main-nav" aria-label="Navigasi utama">
                    @if (auth()->user()->isAdmin())
                        <a class="{{ request()->routeIs('admin.*') ? 'active' : '' }}" href="{{ route('admin.index') }}">Pusat Admin</a>
                    @endif
                    <a class="{{ request()->routeIs('members.*') ? 'active' : '' }}" href="{{ route('members.index') }}">Anggota</a>
                    <a class="{{ request()->routeIs('categories.*') ? 'active' : '' }}" href="{{ route('categories.index') }}">Kategori</a>
                    @if (auth()->user()->isAdmin())
                        <a class="{{ request()->routeIs('users.*') ? 'active' : '' }}" href="{{ route('users.index') }}">Pengguna</a>
                        <a class="{{ request()->routeIs('activity-logs.*') ? 'active' : '' }}" href="{{ route('activity-logs.index') }}">Log aktivitas</a>
                    @endif
                    <a class="{{ request()->routeIs('profile.*') ? 'active' : '' }}" href="{{ route('profile.edit') }}">Profil</a>
                    <div class="nav-user">
                        <div>
                            <a class="nav-user-name" href="{{ route('profile.edit') }}">{{ auth()->user()->name }}</a>
                            <span class="nav-user-role">{{ auth()->user()->role_label }}</span>
                        </div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="btn secondary small" type="submit">Keluar</button>
                        </form>
                    </div>
                </nav>
                <div class="sidebar-foot">Sistem Informasi Kas Organisasi Mahasiswa</div>
            </aside>
            <div class="main">
                <header class="topbar">
                    <strong>@yield('title', 'SIKOR')</strong>
                    <div class="actions">
                        <span><a class="user-link" href="{{ route('profile.edit') }}">{{ auth()->user()->name }}</a> <span class="muted">({{ auth()->user()->role_label }})</span></span>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="btn secondary small" type="submit">Keluar</button>
                        </form>
                    </div>
                </header>
                @include('layouts.messages')
                <main class="content">@yield('content')</main>
            </div>
        </div>
    @else
        <main class="guest">
            <a class="brand" href="{{ route('login') }}">SIKOR</a>
            @include('layouts.messages')
            @yield('content')
        </main>
    @endif
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var toggle = document.querySelector('.sidebar-toggle');
            var sidebar = document.querySelector('.sidebar');

            if (!toggle || !sidebar) {
                return;
            }

            var setNavOpen = function (isOpen) {
                sidebar.classList.toggle('nav-open', isOpen);
                toggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
                toggle.setAttribute('aria-label', isOpen ? 'Tutup menu navigasi' : 'Buka menu navigasi');
            };

            toggle.addEventListener('click', function () {
                setNavOpen(!sidebar.classList.contains('nav-open'));
            });

            var lastScrollY = window.scrollY;

            window.addEventListener('scroll', function () {
                if (window.innerWidth > 760) {
                    sidebar.classList.remove('nav-hidden');
                    return;
                }

                var currentScrollY = window.scrollY;

                if (currentScrollY <= 10) {
                    sidebar.classList.remove('nav-hidden');
                } else if (currentScrollY > lastScrollY + 4 && currentScrollY > 60) {
                    setNavOpen(false);
                    sidebar.classList.add('nav-hidden');
                } else if (currentScrollY < lastScrollY - 4) {
                    sidebar.classList.remove('nav-hidden');
                }

                lastScrollY = currentScrollY;
            }, { passive: true });
        });
    </script>
</body>
</html>
