<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Panel de Administración')</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        :root {
            /* Common Variables */
            --bg-primary: #f1f5f9;
            --bg-secondary: #ffffff;
            --bg-tertiary: #f8fafc;
            --text-primary: #02042a;
            --text-secondary: #64748b;
            --border-color: #e2e8f0;
            --primary-blue: #195fd3;
            --primary-navy: #191b53;
            --navbar-bg: linear-gradient(135deg, #02042a 0%, #191b53 100%);
            --card-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            --hover-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }

        [data-theme="dark"] {
            --bg-primary: #0f172a;
            --bg-secondary: #1e293b;
            --bg-tertiary: #334155;
            --text-primary: #f1f5f9;
            --text-secondary: #94a3b8;
            --border-color: #334155;
            --navbar-bg: #0e103f;
            --card-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.3), 0 2px 4px -1px rgba(0, 0, 0, 0.2);
            --hover-shadow: 0 10px 25px rgba(0, 0, 0, 0.5);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--bg-primary);
            color: var(--text-primary);
            min-height: 100vh;
            transition: background-color 0.3s ease, color 0.3s ease;
        }

        /* Navbar Styles */
        .navbar {
            background: var(--navbar-bg);
            padding: 15px 30px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .navbar-brand {
            display: flex;
            align-items: center;
            gap: 15px;
            color: white;
            text-decoration: none;
        }

        .navbar-brand img { height: 60px; width: auto; }
        .navbar-brand span { font-size: 1.2rem; font-weight: 600; }

        .navbar-links {
            display: flex;
            gap: 5px;
            align-items: center;
        }

        .navbar-link {
            color: white;
            text-decoration: none;
            padding: 10px 20px;
            border-radius: 8px;
            transition: all 0.3s;
            font-size: 0.9rem;
        }

        .navbar-link:hover {
            background: rgba(255, 255, 255, 0.1);
        }

        .navbar-link.active {
            background: rgba(255, 255, 255, 0.2);
            font-weight: 600;
        }

        .btn-logout {
            background: rgba(239, 68, 68, 0.2);
            border: 1px solid rgba(239, 68, 68, 0.5);
            color: #fca5a5;
            padding: 8px 16px;
            border-radius: 8px;
            font-size: 0.85rem;
            cursor: pointer;
            transition: all 0.3s;
            font-family: inherit;
            margin-left: 10px;
            text-decoration: none;
            display: inline-block;
        }

        .btn-logout:hover {
            background: rgba(239, 68, 68, 0.4);
            color: white;
        }

        /* Theme Toggle */
        .theme-toggle {
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: white;
            padding: 8px 12px;
            border-radius: 8px;
            font-size: 1.2rem;
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            margin-left: 10px;
        }

        .theme-toggle:hover {
            background: rgba(255, 255, 255, 0.2);
            transform: scale(1.05);
        }

        /* Badge for notifications in navbar */
        .nav-badge { 
            display: inline-flex; 
            align-items: center; 
            justify-content: center; 
            background: #ef4444; 
            color: white; 
            border-radius: 50%; 
            font-size: 0.65rem; 
            font-weight: 700; 
            min-width: 18px; 
            height: 18px; 
            padding: 0 5px; 
            margin-left: 6px; 
            animation: pulse-badge 2s ease-in-out infinite; 
        }
        @keyframes pulse-badge { 0%, 100% { transform: scale(1); } 50% { transform: scale(1.1); } }

        /* Hamburger */
        .hamburger {
            display: none;
            flex-direction: column;
            gap: 5px;
            background: none;
            border: none;
            cursor: pointer;
            padding: 10px;
        }
        .hamburger span {
            width: 25px;
            height: 3px;
            background: white;
            border-radius: 2px;
            transition: all 0.3s;
        }

        .container {
            max-width: 1600px;
            margin: 0 auto;
            padding: 30px;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .hamburger { display: flex; }
            .navbar { flex-wrap: wrap; padding: 10px 15px; }
            .navbar-brand span { font-size: 1rem; }
            .navbar-brand img { height: 45px; width: auto; }
            .navbar-links {
                display: none;
                width: 100%;
                flex-direction: column;
                gap: 5px;
                padding-top: 15px;
                border-top: 1px solid rgba(255,255,255,0.1);
                margin-top: 10px;
            }
            .navbar-links.active { display: flex; }
            .navbar-link { width: 100%; text-align: center; padding: 12px; }
            .btn-logout { width: 100%; margin: 0; text-align: center; }
            .theme-toggle { width: 100%; justify-content: center; margin: 0 0 5px 0; }
            .container { padding: 15px; }
        }
    </style>
    @stack('styles')
</head>
<body>
    <nav class="navbar">
        <a href="{{ route('admin.dashboard') }}" class="navbar-brand">
            <img src="{{ asset('LAPAZESTE(1).webp') }}" alt="Logo">
            <span>Panel de Administración</span>
        </a>
        <button class="hamburger" onclick="toggleMenu()" aria-label="Menú">
            <span></span><span></span><span></span>
        </button>
        <div class="navbar-links" id="navLinks">
            <a href="{{ route('admin.dashboard') }}" class="navbar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">Dashboard</a>
            <a href="{{ route('admin.index') }}" class="navbar-link {{ request()->routeIs('admin.index') ? 'active' : '' }}">
                Declaraciones 
                @if(isset($notifDeclaraciones) && $notifDeclaraciones > 0)
                    <span class="nav-badge">{{ $notifDeclaraciones }}</span>
                @endif
            </a>
            <a href="{{ route('admin.estados-cuenta') }}" class="navbar-link {{ request()->routeIs('admin.estados-cuenta') ? 'active' : '' }}">
                Estados de Cuenta
                @if(isset($notifEstadosCuenta) && $notifEstadosCuenta > 0)
                    <span class="nav-badge">{{ $notifEstadosCuenta }}</span>
                @endif
            </a>
            <a href="{{ route('admin.tramites') }}" class="navbar-link {{ request()->routeIs('admin.tramites') ? 'active' : '' }}">
                Trámites
                @if(isset($notifTramites) && $notifTramites > 0)
                    <span class="nav-badge">{{ $notifTramites }}</span>
                @endif
            </a>
            @if(auth()->check() && auth()->user()->isAdmin())
                <a href="{{ route('admin.usuarios') }}" class="navbar-link {{ request()->routeIs('admin.usuarios') ? 'active' : '' }}">Usuarios</a>
            @endif
            <a href="{{ route('admin.reportes') }}" class="navbar-link {{ request()->routeIs('admin.reportes') ? 'active' : '' }}">📊 Reportes</a>
            <a href="{{ route('declaracion.create') }}" class="navbar-link" target="_blank">Formulario Público</a>
            
            <button class="theme-toggle" onclick="toggleTheme()" aria-label="Cambiar tema">
                <span id="themeIcon">
                    <!-- Icon will be set by JS -->
                </span>
            </button>

            <a href="{{ route('logout') }}" 
               onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
               class="btn-logout">
                Cerrar Sesión
            </a>
            
            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                @csrf
            </form>
        </div>
    </nav>

    <div class="main-content">
        @yield('content')
    </div>

    <script>
        // Toggle mobile menu
        function toggleMenu() {
            document.getElementById('navLinks').classList.toggle('active');
        }

        // Theme Logic
        function toggleTheme() {
            const html = document.documentElement;
            const currentTheme = html.getAttribute('data-theme');
            const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
            
            html.setAttribute('data-theme', newTheme);
            localStorage.setItem('theme', newTheme);
            updateThemeIcon(newTheme);
            
            // Dispatch event for charts or other listeners
            window.dispatchEvent(new CustomEvent('themeChanged', { detail: { theme: newTheme } }));
        }

        function updateThemeIcon(theme) {
            const icon = document.getElementById('themeIcon');
            if (theme === 'dark') {
                // Show Sun
                icon.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="5"></circle><line x1="12" y1="1" x2="12" y2="3"></line><line x1="12" y1="21" x2="12" y2="23"></line><line x1="4.22" y1="4.22" x2="5.64" y2="5.64"></line><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"></line><line x1="1" y1="12" x2="3" y2="12"></line><line x1="21" y1="12" x2="23" y2="12"></line><line x1="4.22" y1="19.78" x2="5.64" y2="18.36"></line><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"></line></svg>';
            } else {
                // Show Moon
                icon.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"></path></svg>';
            }
        }

        // Init Theme
        (function() {
            const savedTheme = localStorage.getItem('theme') || 'light';
            document.documentElement.setAttribute('data-theme', savedTheme);
            // Wait for DOM to load icon
            document.addEventListener('DOMContentLoaded', () => {
                updateThemeIcon(savedTheme);
            });
        })();
    </script>
    @stack('scripts')
</body>
</html>
