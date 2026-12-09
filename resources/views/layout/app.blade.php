
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', 'ZETSE Dashboard')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary: #7566ed;
            --primary-hover: #5e50d5;
            --sidebar: #17172b;
            --bg: #f6f7fb;
            --text: #25263b;
            --muted: #9294a7;
            --border: #ececf3;
        }

        * {
            font-family: 'Inter', sans-serif;
        }

        body {
            background: var(--bg);
            color: var(--text);
            margin: 0;
        }

        /* Sidebar */

        .sidebar {
            width: 255px;
            height: 100vh;
            background: var(--sidebar);
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1000;
            padding: 28px 18px;
            transition: .3s;
        }

        .brand {
            font-size: 25px;
            font-weight: 800;
            color: white;
            padding: 0 12px;
            letter-spacing: -1px;
        }

        .brand span {
            color: #9286ff;
        }

        .sidebar-label {
            color: #77788e;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.5px;
            margin: 38px 12px 14px;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 13px 14px;
            margin-bottom: 6px;
            border-radius: 10px;
            color: #a7a7bb;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            transition: .2s;
        }

        .sidebar-link:hover,
        .sidebar-link.active {
            background: #302d50;
            color: white;
        }

        .sidebar-link.active {
            box-shadow: inset 3px 0 #9286ff;
        }

        .sidebar-link i {
            font-size: 17px;
        }

        .sidebar-bottom {
            position: absolute;
            bottom: 25px;
            left: 18px;
            right: 18px;
        }

        /* Main */

        .main-content {
            margin-left: 255px;
            min-height: 100vh;
        }

        /* Header */

        .topbar {
            height: 80px;
            background: white;
            border-bottom: 1px solid var(--border);
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 35px;
        }

        .search-box {
            width: 300px;
            background: #f7f7fa;
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 10px 14px;
        }

        .search-box input {
            background: transparent;
            border: 0;
            outline: none;
            width: 85%;
            font-size: 12px;
        }

        .topbar-icon {
            width: 40px;
            height: 40px;
            border: 1px solid var(--border);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #77798b;
            position: relative;
        }

        .notification-dot {
            width: 7px;
            height: 7px;
            background: #ef6464;
            border-radius: 50%;
            position: absolute;
            top: 8px;
            right: 8px;
        }

        .avatar {
            width: 40px;
            height: 40px;
            background: #e9e5ff;
            color: var(--primary);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
        }

        /* Content */

        .content-wrapper {
            padding: 35px;
            max-width: 1450px;
            margin: auto;
        }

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
            border-radius: 15px;
        }

        /* Mobile */

        .mobile-menu {
            display: none;
        }

        .sidebar-overlay {
            display: none;
        }

        @media(max-width: 991px) {

            .sidebar {
                transform: translateX(-100%);
            }

            .sidebar.show {
                transform: translateX(0);
            }

            .main-content {
                margin-left: 0;
            }

            .mobile-menu {
                display: flex;
            }

            .sidebar-overlay.show {
                display: block;
                position: fixed;
                inset: 0;
                background: rgba(0,0,0,.4);
                z-index: 999;
            }

            .content-wrapper {
                padding: 25px 18px;
            }

            .topbar {
                padding: 0 18px;
            }

            .search-box {
                display: none;
            }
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
            <i class="bi bi-grid"></i>
            Dashboard
        </a>

        <a href="{{ route('tasks.viewall') }}"
           class="sidebar-link">
            <i class="bi bi-list-task"></i>
            My Tasks
        </a>

        <a href="{{ route('tasks.index') }}"
           class="sidebar-link">
            <i class="bi bi-check2-circle"></i>
            Completed
        </a>

        <div class="sidebar-label">PREFERENCES</div>

        <a href="#" class="sidebar-link">
            <i class="bi bi-gear"></i>
            Settings
        </a>

        <div class="sidebar-bottom">
            <div class="p-3 rounded-3" style="background:#25243e">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <i class="bi bi-stars text-warning"></i>
                    <span class="text-white fw-bold small">Stay Productive</span>
                </div>
                <p class="mb-0" style="font-size:11px;color:#aaa9c0">
                    Organize your day and achieve your goals.
                </p>
            </div>
        </div>

    </aside>

    <div class="sidebar-overlay" id="overlay" onclick="toggleSidebar()"></div>

    <!-- Main Content -->
    <div class="main-content">

        <!-- Topbar -->
        <header class="topbar">

            <div class="d-flex align-items-center gap-3">

                <button class="btn btn-light mobile-menu"
                        onclick="toggleSidebar()">
                    <i class="bi bi-list fs-5"></i>
                </button>

                <div class="search-box">
                    <i class="bi bi-search text-secondary me-2"></i>
                    <input type="text" placeholder="Search anything...">
                </div>

            </div>

            <div class="d-flex align-items-center gap-3">

                <button class="btn p-0">
                    <div class="topbar-icon">
                        <i class="bi bi-bell"></i>
                        <span class="notification-dot"></span>
                    </div>
                </button>

                <div class="d-flex align-items-center gap-2">
                    <div class="avatar">IH</div>
                    <div class="d-none d-sm-block">
                        <div class="fw-bold" style="font-size:12px">My Account</div>
                        <div class="text-secondary" style="font-size:10px">Administrator</div>
                    </div>
                </div>

            </div>

        </header>

        <!-- Page Content -->
        <main class="content-wrapper">

            @yield('content')

        </main>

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
