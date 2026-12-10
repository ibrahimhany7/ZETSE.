@php
    $lateTasks=auth()->user()->tasks()
    ->where('is_done',false)
    ->where('created_at','<',now()->subDay())
    ->get();
@endphp
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <title>@yield('title', 'ZETSE Dashboard')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary: #7566ed;
            --primary-hover: #5e50d5;
            --sidebar: #14142b;
            --bg: #f6f7fb;
            --text: #25263b;
            --muted: #9294a7;
            --border: #ececf3;
        }

        * { font-family: 'Inter', sans-serif; }

        body { background: var(--bg); color: var(--text); margin: 0; }

        /* ---------- Sidebar ---------- */

        .sidebar {
            width: 260px;
            height: 100vh;
            background: linear-gradient(180deg, #1a1a38 0%, #12122a 100%);
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1000;
            padding: 24px 16px;
            display: flex;
            flex-direction: column;
            overflow-y: auto;
            transition: .3s;
        }

        .brand {
            font-size: 25px;
            font-weight: 800;
            color: white;
            padding: 0 12px 22px;
            letter-spacing: -1px;
            border-bottom: 1px solid rgba(255,255,255,.07);
        }

        .brand span { color: #9286ff; }

        .sidebar-label {
            color: #6d6e88;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.6px;
            margin: 28px 12px 10px;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 14px;
            margin-bottom: 4px;
            border-radius: 12px;
            color: #a9aac0;
            text-decoration: none;
            font-size: 13.5px;
            font-weight: 600;
            transition: .2s;
        }

        .sidebar-link i {
            font-size: 17px;
            width: 22px;
            text-align: center;
        }

        .sidebar-link:hover {
            background: rgba(255,255,255,.06);
            color: white;
        }

        .sidebar-link.active {
            background: linear-gradient(90deg, #7566ed, #8a7dff);
            color: white;
            box-shadow: 0 8px 18px rgba(117,102,237,.35);
        }

        /* User card at the bottom */

        .sidebar-user {
            margin-top: auto;
            padding: 14px;
            border-radius: 16px;
            background: rgba(255,255,255,.05);
            border: 1px solid rgba(255,255,255,.06);
        }

        .sidebar-user .avatar-sm {
            width: 38px;
            height: 38px;
            border-radius: 11px;
            background: #e9e5ff;
            color: var(--primary);
            font-weight: 800;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .logout-btn {
            width: 100%;
            margin-top: 12px;
            border: 0;
            border-radius: 10px;
            padding: 9px;
            background: rgba(239,100,100,.12);
            color: #ff8b8b;
            font-size: 13px;
            font-weight: 600;
            transition: .2s;
        }

        .logout-btn:hover {
            background: rgba(239,100,100,.22);
            color: #ffa3a3;
        }

        /* ---------- Main ---------- */

        .main-content { margin-left: 260px; min-height: 100vh; display: flex; flex-direction: column; }

        /* ---------- Topbar ---------- */

        .topbar {
            height: 76px;
            background: rgba(255,255,255,.85);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid var(--border);
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 35px;
            position: sticky;
            top: 0;
            z-index: 900;
        }

        .topbar-hello { font-size: 12px; color: var(--muted); }
        .topbar-title { font-size: 17px; font-weight: 700; line-height: 1.2; }

        .topbar-icon {
            width: 42px;
            height: 42px;
            border: 1px solid var(--border);
            background: white;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #6f7185;
            position: relative;
            transition: .2s;
        }

        .topbar-icon:hover { background: #f3f1ff; color: var(--primary); }

        .notification-dot {
            width: 8px;
            height: 8px;
            background: #ef6464;
            border: 2px solid white;
            border-radius: 50%;
            position: absolute;
            top: 8px;
            right: 9px;
            box-sizing: content-box;
        }

        .user-pill {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 5px 14px 5px 5px;
            border: 1px solid var(--border);
            background: white;
            border-radius: 14px;
            text-decoration: none;
            transition: .2s;
        }

        .user-pill:hover { background: #f8f7ff; }

        .avatar {
            width: 36px;
            height: 36px;
            background: linear-gradient(135deg, #8f82ff, #6254e0);
            color: white;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 14px;
        }

        /* ---------- Content ---------- */

        .content-wrapper { padding: 35px; max-width: 1450px; margin: auto; width: 100%; flex: 1; }

        .btn-primary {
            background: var(--primary);
            border-color: var(--primary);
            border-radius: 10px;
            font-weight: 600;
        }

        .btn-primary:hover {
            background: var(--primary-hover);
            border-color: var(--primary-hover);
        }

        .content-card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 16px;
        }

        /* ---------- Footer ---------- */

        .site-footer {
            border-top: 1px solid var(--border);
            background: #fff;
            padding: 16px 35px;
        }

        .footer-brand {
            font-size: 15px;
            font-weight: 800;
            letter-spacing: -.5px;
            color: var(--text);
        }

        .footer-brand i { color: var(--primary); }
        .footer-brand span { color: var(--primary); }

        .footer-line { font-size: 12.5px; color: var(--muted); }
        .footer-line a { color: var(--primary); font-weight: 600; text-decoration: none; }
        .footer-line a:hover { text-decoration: underline; }

        .footer-icon {
            width: 34px;
            height: 34px;
            border: 1px solid var(--border);
            background: #fff;
            border-radius: 10px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #6f7185;
            font-size: 15px;
            transition: all .22s ease;
        }

        .footer-icon:hover {
            background: linear-gradient(135deg, #7566ed, #8a7dff);
            color: #fff;
            border-color: transparent;
            transform: translateY(-2px);
            box-shadow: 0 8px 16px rgba(117,102,237,.35);
        }

        /* ---------- Mobile ---------- */

        .mobile-menu { display: none; }
        .sidebar-overlay { display: none; }

        @media(max-width: 991px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.show { transform: translateX(0); }
            .main-content { margin-left: 0; }
            .mobile-menu { display: flex; }

            .sidebar-overlay.show {
                display: block;
                position: fixed;
                inset: 0;
                background: rgba(0,0,0,.4);
                z-index: 999;
            }

            .content-wrapper { padding: 25px 18px; }
            .topbar { padding: 0 18px; }
            .site-footer { padding: 16px 18px; }
        }

        @keyframes bellShake {
  0%, 100% { transform: rotate(0); }
  20% { transform: rotate(15deg); }
  40% { transform: rotate(-15deg); }
  60% { transform: rotate(10deg); }
  80% { transform: rotate(-10deg); }
}
.bell-ring { display: inline-block; animation: bellShake 1s infinite; }

.dropdown-toggle::after {
    display: none;
}

.dropdown-menu {
    max-height: 400px;
    overflow-y: auto;
}
    </style>

    @stack('styles')
</head>

<body>

    <!-- Sidebar -->
    <aside class="sidebar" id="sidebar">

        <div class="brand">
            <i class="bi bi-grid-1x2-fill me-2" style="color:#9286ff"></i>
            ZETSE<span>.</span>
        </div>

        <div class="sidebar-label">WORKSPACE</div>

        <a href="{{ route('tasks.index') }}"
           class="sidebar-link {{ request()->routeIs('tasks.index') ? 'active' : '' }}">
            <i class="bi bi-grid-1x2"></i>
            Dashboard
        </a>

        <a href="{{ route('tasks.viewall') }}"
           class="sidebar-link {{ request()->routeIs('tasks.viewall') ? 'active' : '' }}">
            <i class="bi bi-list-task"></i>
            My Tasks
        </a>

     

        <div class="sidebar-label">PREFERENCES</div>

        <a href="{{ route('profile.edit') }}"
           class="sidebar-link {{ request()->routeIs('profile.*') ? 'active' : '' }}">
            <i class="bi bi-gear"></i>
            Settings
        </a>

        <div class="sidebar-user mt-4">
            <div class="d-flex align-items-center gap-2">
                <div class="avatar-sm">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
                <div style="min-width:0">
                    <div class="text-white fw-bold text-truncate" style="font-size:13px">
                        {{ auth()->user()->name }}
                    </div>
                    <div class="text-truncate" style="font-size:11px;color:#8b8ca6">
                        {{ auth()->user()->email }}
                    </div>
                </div>
            </div>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="logout-btn">
                    <i class="bi bi-box-arrow-right me-1"></i> Logout
                </button>
            </form>
        </div>

    </aside>

    <div class="sidebar-overlay" id="overlay" onclick="toggleSidebar()"></div>

    <!-- Main Content -->
    <div class="main-content">

        <!-- Topbar -->
        <header class="topbar">

            <div class="d-flex align-items-center gap-3">
                <button class="btn btn-light mobile-menu" onclick="toggleSidebar()">
                    <i class="bi bi-list fs-5"></i>
                </button>

                <div>
                    <div class="topbar-hello">Welcome back 👋</div>
                    <div class="topbar-title">{{ auth()->user()->name }}</div>
                </div>
            </div>

            <div class="d-flex align-items-center gap-3">

            
<div class="dropdown">
    <button class="topbar-icon dropdown-toggle"
            type="button"
            data-bs-toggle="dropdown"
            aria-expanded="false"
            style="cursor:pointer;">

        <i class="bi bi-bell {{ $lateTasks->count() > 0 ? 'bell-ring' : '' }}"></i>

        @if($lateTasks->count() > 0)
            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                {{ $lateTasks->count() }}
            </span>
        @endif
    </button>

    <div class="dropdown-menu dropdown-menu-end shadow border-0 p-3 mt-3"
         style="width:320px; border-radius:15px;">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h6 class="fw-bold mb-0">Notifications</h6>
            <span class="badge bg-danger">
                {{ $lateTasks->count() }} Late
            </span>
        </div>

        @forelse($lateTasks as $task)

            <div class="p-2 mb-2 rounded-3"
                 style="background:#f6f5ff;">

                <div class="fw-semibold text-dark"
                     style="font-size:13px;">
                    {{ $task->title }}
                </div>

                <small class="text-danger">
                    <i class="bi bi-clock me-1"></i>
{{ (int) now()->diffInDays($task->created_at) }} days ago                </small>

            </div>

        @empty

            <div class="text-center py-4">
                <i class="bi bi-check-circle text-success fs-2"></i>
                <p class="text-muted mb-0 mt-2">
                    No overdue tasks!
                </p>
            </div>

        @endforelse

        <hr>

        <a href="{{ route('tasks.viewall') }}"
           class="btn btn-sm btn-primary w-100">
            View All Tasks
        </a>

    </div>
</div>


                <a href="{{ route('profile.edit') }}" class="user-pill">
                    <div class="avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
                    <div class="d-none d-sm-block fw-semibold" style="font-size:13px;color:var(--text)">
                        Profile
                    </div>
                </a>

            </div>

        </header>

        <!-- Page Content -->
        <main class="content-wrapper">
            @yield('content')
        </main>

        <!-- Footer -->
        <footer class="site-footer">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                <div class="footer-brand">
                    <i class="bi bi-grid-1x2-fill me-2"></i>ZETSE<span>.</span>
                </div>

                <div class="d-flex align-items-center gap-3">
                    <span class="footer-line">Built by <a href="https://github.com/ibrahimhany7" target="_blank" rel="noopener">Ibrahim Hany</a></span>
                    <a href="https://github.com/ibrahimhany7" target="_blank" rel="noopener" class="footer-icon" title="GitHub"><i class="bi bi-github"></i></a>
                    <a href="https://instagram.com/ibrahiem__hany" target="_blank" rel="noopener" class="footer-icon" title="Instagram"><i class="bi bi-instagram"></i></a>
                </div>
            </div>
        </footer>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('show');
            document.getElementById('overlay').classList.toggle('show');
        }
    </script>

    @stack('scripts')

</body>
</html>
