<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Declaraciones - Panel de Administración</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            /* Light Theme (Default) */
            --bg-primary: #f1f5f9;
            --bg-secondary: #ffffff;
            --bg-tertiary: #f8fafc;
            --text-primary: #02042a;
            --text-secondary: #64748b;
            --text-muted: #94a3b8;
            --border-color: #e2e8f0;
            --border-light: #f1f5f9;
            --primary-blue: #195fd3;
            --primary-navy: #144eb3;
            --hover-bg: #f8fafc;
            --card-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            --navbar-bg: linear-gradient(135deg, #02042a 0%, #191b53 100%);
        }

        [data-theme="dark"] {
            /* Dark Theme */
            --bg-primary: #0f172a;
            --bg-secondary: #1e293b;
            --bg-tertiary: #334155;
            --text-primary: #f1f5f9;
            --text-secondary: #94a3b8;
            --text-muted: #64748b;
            --border-color: #334155;
            --border-light: #334155;
            --primary-blue: #3b82f6;
            --primary-navy: #2563eb;
            --hover-bg: #334155;
            --card-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.3), 0 2px 4px -1px rgba(0, 0, 0, 0.2);
            --navbar-bg: #0e103f;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--bg-primary);
            color: var(--text-primary);
            min-height: 100vh;
            transition: background-color 0.3s ease, color 0.3s ease;
        }
        
        /* Filters Layout */
        .filters-container {
            background: var(--bg-secondary);
            padding: 20px;
            border-radius: 16px;
            box-shadow: var(--card-shadow);
            margin-bottom: 20px;
            border: 1px solid var(--border-color);
        }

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

        /* Theme Toggle Button */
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

        .btn-logout {
            background: rgba(239, 68, 68, 0.2);
            border: 1px solid rgba(239, 68, 68, 0.5);
            color: #fca5a5;
            padding: 8px 16px;
            border-radius: 8px;
             text-decoration: none;
            font-size: 0.85rem;
            cursor: pointer;
            transition: all 0.3s;
            font-family: inherit;
            margin-left: 10px;
        }

        .btn-logout:hover {
            background: rgba(239, 68, 68, 0.4);
            color: white;
        }

        .container {
            max-width: 1600px;
            margin: 0 auto;
            padding: 30px;
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            flex-wrap: wrap;
            gap: 15px;
        }

        .page-title {
            color: var(--text-primary);
            font-size: 1.8rem;
            font-weight: 700;
        }

        .page-subtitle {
            color: #64748b;
            font-size: 0.9rem;
            margin-top: 5px;
        }

        .card {
            background: var(--bg-secondary);
            border-radius: 16px;
            box-shadow: var(--card-shadow);
            overflow: hidden;
        }

        .card-header {
            padding: 20px 25px;
            border-bottom: 1px solid var(--border-color);
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        .card-title {
            color: var(--text-primary);
            font-size: 1rem;
            font-weight: 600;
        }

        .filter-form {
            display: flex;
            gap: 10px;
            align-items: center;
            flex-wrap: wrap;
        }

        .form-control {
            padding: 10px 14px;
            border: 2px solid var(--border-color);
            border-radius: 10px;
            font-size: 0.9rem;
            background: var(--bg-secondary);
            color: var(--text-primary);
            transition: border-color 0.3s;
            font-family: inherit;
            -webkit-appearance: none;
            -moz-appearance: none;
            appearance: none;
        }

        /* Fix for select dropdown arrow in dark mode */
        select.form-control {
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%2394a3b8' d='M6 9L1 4h10z'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 10px center;
            padding-right: 35px;
        }

        [data-theme="dark"] select.form-control {
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%2394a3b8' d='M6 9L1 4h10z'/%3E%3C/svg%3E");
        }

        [data-theme="dark"] select.form-control option {
            background: #1e293b;
            color: #f1f5f9;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--primary-blue);
        }

        .btn {
            padding: 10px 18px;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            font-size: 0.9rem;
            font-weight: 500;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .btn-primary {
            background: var(--primary-blue);
            color: white;
        }

        .btn-primary:hover {
            background: var(--primary-navy);
        }

        .btn-outline {
            background: transparent;
            border: 2px solid var(--border-color);
            color: var(--text-secondary);
        }

        .btn-outline:hover {
            background: var(--hover-bg);
            border-color: var(--border-color);
            color: var(--text-primary);
        }

        [data-theme="dark"] .btn-outline {
            border-color: var(--border-color);
            color: var(--text-secondary);
        }
        
        [data-theme="dark"] .btn-outline:hover {
            background: var(--hover-bg);
            color: var(--text-primary);
        }

        .btn-sm {
            padding: 6px 12px;
            font-size: 0.85rem;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 15px 20px;
            text-align: left;
            border-bottom: 1px solid var(--border-light);
            color: var(--text-primary);
        }

        th {
            background: var(--bg-tertiary);
            color: var(--text-secondary);
            font-weight: 600;
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        tr:hover {
            background: var(--bg-tertiary);
        }

        .badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 500;
        }
        .badge-pendiente { background: #fef3c7; color: #92400e; }
        .badge-aprobado { background: #dcfce7; color: #166534; }
        .badge-observado { background: #dbeafe; color: #1e40af; }
        .badge-denegado { background: #fef2f2; color: #991b1b; }
        .badge-en-revisión { background: #f3e8ff; color: #6b21a8; }
        .badge-subsanado { background: #e0e7ff; color: #4338ca; }

        .actions {
            display: flex;
            gap: 6px;
            flex-wrap: wrap;
            min-width: max-content;
        }

        .truncate-text {
            max-width: 180px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            display: block;
        }

        .text-muted {
            color: var(--text-muted);
            font-size: 0.85rem;
        }

        .monto {
            font-weight: 600;
            color: var(--text-primary);
        }

        /* Type Badges */
        .type-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: capitalize;
            white-space: nowrap;
        }
        .type-propietario { background: #dcfce7; color: #166534; border: 1px solid #bbf7d0; }
        .type-representante { background: #dbeafe; color: #1e40af; border: 1px solid #bfdbfe; }
        .type-apoderado { background: #fef3c7; color: #92400e; border: 1px solid #fde68a; }

        /* Dark mode type badge adjustments */
        [data-theme="dark"] .type-propietario { background: rgba(16, 185, 129, 0.2); color: #34d399; border-color: rgba(16, 185, 129, 0.3); }
        [data-theme="dark"] .type-representante { background: rgba(59, 130, 246, 0.2); color: #60a5fa; border-color: rgba(59, 130, 246, 0.3); }
        [data-theme="dark"] .type-apoderado { background: rgba(245, 158, 11, 0.2); color: #fbbf24; border-color: rgba(245, 158, 11, 0.3); }

        .alert {
            padding: 15px 20px;
            border-radius: 12px;
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .alert-success {
            background: #dcfce7;
            color: #166534;
            border: 1px solid #bbf7d0;
        }

        .alert-error {
            background: #fef2f2;
            color: #991b1b;
            border: 1px solid #fecaca;
        }

        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #9ca3af;
        }

        /* Table responsive wrapper */
        .table-wrapper {
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        @media (max-width: 1200px) {
            .actions {
                gap: 4px;
            }
            
            .btn-sm {
                padding: 6px 10px;
                font-size: 0.75rem;
            }
        }

        @media (max-width: 768px) {
            .table {
                font-size: 0.85rem;
            }
            
            .actions {
                flex-direction: column;
                align-items: stretch;
            }
            
            .actions .btn {
                width: 100%;
            }
            
            .modal-content {
                max-width: 95%;
                margin: 10px;
            }
            
            .modal-header h3 {
                font-size: 1.1rem;
            }
            
            .modal-body {
                padding: 15px;
                overflow-x: auto;
            }
            
            /* Make tables in modal scrollable */
            .modal-body table {
                display: block;
                overflow-x: auto;
                white-space: nowrap;
                font-size: 0.85rem;
            }
            
            .modal-body table th,
            .modal-body table td {
                padding: 8px;
                font-size: 0.8rem;
            }
        }

        /* Modal */
        .modal {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.5);
            align-items: center;
            justify-content: center;
            z-index: 1000;
            padding: 20px;
        }

        .modal.active { display: flex; }

        .modal-content {
            background: var(--bg-secondary);
            border-radius: 20px;
            width: 100%;
            max-width: 600px;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.25);
            max-height: 90vh;
            overflow-y: auto;
        }

        .modal-header {
            padding: 25px;
            border-bottom: 1px solid var(--border-color);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .modal-header h3 {
            color: var(--text-primary);
            font-size: 1.2rem;
        }

        .modal-close {
            background: none;
            border: none;
            font-size: 1.5rem;
            cursor: pointer;
            color: #9ca3af;
        }

        .modal-body { padding: 25px; }

        .modal-footer {
            padding: 20px 25px;
            border-top: 1px solid var(--border-color);
            display: flex;
            gap: 10px;
            justify-content: flex-end;
        }

        .form-group { margin-bottom: 20px; }

        .form-group label {
            display: block;
            color: var(--text-primary);
            font-weight: 500;
            margin-bottom: 8px;
            font-size: 0.9rem;
        }

        textarea.form-control {
            min-height: 100px;
            resize: vertical;
            width: 100%;
        }

        .detail-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }

        .detail-item {
            background: var(--bg-tertiary);
            padding: 15px;
            border-radius: 10px;
        }

        .detail-label {
            font-size: 0.8rem;
            color: var(--text-secondary);
            margin-bottom: 5px;
        }

        .detail-value {
            font-weight: 500;
            color: var(--text-primary);
        }

        /* Apoderado Documentation Styles */
        .apoderado-docs {
            background: #fffbeb;
            border: 1px solid #fcd34d;
        }
        .apoderado-docs strong {
            color: #92400e;
        }

        [data-theme="dark"] .apoderado-docs {
            background: rgba(245, 158, 11, 0.1);
            border-color: rgba(245, 158, 11, 0.3);
        }
        [data-theme="dark"] .apoderado-docs strong {
            color: #fbbf24;
        }

        /* Hamburger Menu */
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

        /* Mobile Table Cards */
        .mobile-card {
            display: none;
            background: var(--bg-secondary);
            border-radius: 12px;
            padding: 15px;
            margin-bottom: 15px;
            box-shadow: var(--card-shadow);
            border-left: 4px solid var(--primary-blue);
        }
        .mobile-card-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 12px;
        }
        .mobile-card-title {
            font-weight: 600;
            color: var(--text-primary);
            font-size: 0.95rem;
        }
        .mobile-card-row {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            border-bottom: 1px solid var(--border-light);
            font-size: 0.85rem;
        }
        .mobile-card-row:last-child { border-bottom: none; }
        .mobile-card-label { color: var(--text-secondary); }
        .mobile-card-value { font-weight: 500; color: var(--text-primary); }
        .mobile-card-actions {
            display: flex;
            gap: 8px;
            margin-top: 12px;
            flex-wrap: wrap;
        }

        /* Responsive Breakpoints */
        @media (max-width: 1200px) {
            .filter-form { flex-wrap: wrap; }
            .form-control { min-width: 150px; }
        }

        @media (max-width: 1024px) {
            .card { overflow-x: auto; }
            table { min-width: 900px; }
            .truncate-text { max-width: 120px; }
        }

        @media (max-width: 768px) {
            .hamburger { display: flex; }
            
            .navbar {
                flex-wrap: wrap;
                padding: 10px 15px;
            }
            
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
            
            .navbar-link {
                width: 100%;
                text-align: center;
                padding: 12px;
            }
            
            .btn-logout {
                width: 100%;
                margin: 0;
            }

            .container { padding: 15px; }
            .page-title { font-size: 1.4rem; }
            .detail-grid { grid-template-columns: 1fr; }
            
            .filter-form {
                width: 100%;
            }
            .filter-form .form-control {
                flex: 1 1 100%;
                min-width: 100%;
            }
            .filter-form .btn {
                width: 100%;
            }
            
            /* Hide table, show cards */
            table { display: none; }
            .mobile-card { display: block; }
            
            .modal-content {
                width: 95%;
                max-width: 95%;
                margin: 20px;
            }
        }

        @media (max-width: 480px) {
            .navbar-brand span { display: none; }
            .page-title { font-size: 1.2rem; }
            .card-header { flex-direction: column; align-items: stretch; }
            .pagination { flex-wrap: wrap; justify-content: center; }
        }
    </style>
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
            <a href="{{ route('admin.dashboard') }}" class="navbar-link">Dashboard</a>
            <a href="{{ route('admin.index') }}" class="navbar-link active">Declaraciones</a>
            <a href="{{ route('admin.estados-cuenta') }}" class="navbar-link">Estados de Cuenta</a>
            <a href="{{ route('admin.tramites') }}" class="navbar-link">Trámites</a>
            @if(auth()->user()->isAdmin())
                <a href="{{ route('admin.usuarios') }}" class="navbar-link">Usuarios</a>
            @endif
            <a href="{{ route('declaracion.create') }}" class="navbar-link">Formulario Público</a>
            
            <a href="{{ route('logout') }}" 
               onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
               class="btn-logout">
                Cerrar Sesión
            </a>
            
            <button class="theme-toggle" onclick="toggleTheme()" aria-label="Cambiar tema">
                <span id="themeIcon">
                    <!-- Default to Moon (Light Mode) -->
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"></path></svg>
                </span>
            </button>

            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                @csrf
            </form>
        </div>
    </nav>

    <div class="container">
        <div class="page-header">
            <div>
                <h1 class="page-title">Listado de Declaraciones</h1>
                <p class="page-subtitle">Gestión y seguimiento de todas las declaraciones</p>
            </div>
        </div>

        @if(session('success'))
            <div class="alert alert-success">
                ✓ {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-error">
                ✕ {{ session('error') }}
            </div>
        @endif

        <div class="card">
            <div class="card-header">
                <h3 class="card-title">{{ $declaraciones->total() }} declaraciones encontradas</h3>

                <form method="GET" action="{{ route('admin.index') }}" class="filter-form" id="filterForm">
                    <input type="text" name="search" id="searchInput" placeholder="Buscar contribuyente, NIT..." 
                        value="{{ request('search') }}" class="form-control" style="width: 200px;">

                    <select name="fecha_rango" class="form-control" onchange="document.getElementById('filterForm').submit()">
                        <option value="">Todas las Fechas</option>
                        <option value="24h" {{ request('fecha_rango') == '24h' ? 'selected' : '' }}>Últimas 24 horas</option>
                        <option value="7d" {{ request('fecha_rango') == '7d' ? 'selected' : '' }}>Últimos 7 días</option>
                        <option value="30d" {{ request('fecha_rango') == '30d' ? 'selected' : '' }}>Últimos 30 días</option>
                    </select>

                    <select name="estado" class="form-control" onchange="document.getElementById('filterForm').submit()">
                        <option value="">Todos los Estados</option>
                        <option value="Pendiente" {{ request('estado') == 'Pendiente' ? 'selected' : '' }}>Pendiente</option>
                        <option value="Aprobado" {{ request('estado') == 'Aprobado' ? 'selected' : '' }}>Aprobado</option>
                        <option value="Observado" {{ request('estado') == 'Observado' ? 'selected' : '' }}>Observado</option>
                        <option value="En Revisión" {{ request('estado') == 'En Revisión' ? 'selected' : '' }}>En Revisión</option>
                        <option value="Denegado" {{ request('estado') == 'Denegado' ? 'selected' : '' }}>Denegado</option>
                        <option value="Subsanado" {{ request('estado') == 'Subsanado' ? 'selected' : '' }}>Subsanado</option>
                    </select>

                    <select name="municipio" class="form-control" onchange="document.getElementById('filterForm').submit()">
                        <option value="">Todos los Municipios</option>
                        <option value="San Rafael Obrajuelo" {{ request('municipio') == 'San Rafael Obrajuelo' ? 'selected' : '' }}>San Rafael Obrajuelo</option>
<option value="San Juan Nonualco" {{ request('municipio') == 'San Juan Nonualco' ? 'selected' : '' }}>San Juan Nonualco</option>
                        <option value="Zacatecoluca" {{ request('municipio') == 'Zacatecoluca' ? 'selected' : '' }}>Zacatecoluca</option>
                    </select>

                    <select name="anio" class="form-control" onchange="document.getElementById('filterForm').submit()">
                        <option value="">Todos los Años</option>
                        @foreach($aniosDisponibles as $anio)
                            <option value="{{ $anio }}" {{ request('anio') == $anio ? 'selected' : '' }}>{{ $anio }}</option>
                        @endforeach
                    </select>

                    @if(request()->hasAny(['search', 'estado', 'anio', 'municipio', 'fecha_rango']))
                        <a href="{{ route('admin.index') }}" class="btn btn-outline">Limpiar</a>
                    @endif
                    
                    <a href="{{ route('admin.export', request()->query()) }}" class="btn btn-outline" style="background: #10b981; color: white; border-color: #10b981;">
                        📊 Exportar CSV
                    </a>
                </form>
            </div>

            <div class="table-wrapper">
            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Contribuyente</th>
                        <th>Razón Social</th>
                        <th>NIT/DUI</th>
                        <th>Municipio</th>
                        <th>Año</th>
                        <th>Monto</th>
                        <th>Estado</th>
                        <th>Fecha</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($declaraciones as $declaracion)
                        <tr>
                            <td>#{{ $declaracion->id }}</td>
                            <td>
                                @php
                                    $tipo = $declaracion->tipo_solicitante ?? 'propietario';
                                    $tipoLabel = ucfirst($tipo);
                                    $tipoClass = 'type-' . $tipo;
                                @endphp
                                <div style="display: flex; flex-direction: column; gap: 4px; align-items: flex-start;">
                                    <span class="truncate-text" title="{{ $declaracion->nombre_contribuyente }}" style="font-weight: 500;">
                                        {{ $declaracion->nombre_contribuyente }}
                                    </span>
                                    <span class="type-badge {{ $tipoClass }}" title="{{ $tipoLabel }}">
                                        {{ $tipoLabel }}
                                    </span>
                                </div>
                            </td>
                            <td>
                                <span class="truncate-text text-muted" title="{{ $declaracion->razon_social }}">
                                    {{ $declaracion->razon_social ?? '-' }}
                                </span>
                            </td>
                            <td style="white-space: nowrap;">{{ $declaracion->nit_dui }}</td>
                            <td>{{ $declaracion->municipio_residencia_fiscal ?? '-' }}</td>
                            <td>{{ $declaracion->anio }}</td>
                            <td class="monto" style="white-space: nowrap;">
                                ${{ number_format($declaracion->monto_activo, 2) }}
                            </td>
<td>
                                <span class="badge badge-{{ strtolower(str_replace(' ', '-', $declaracion->estado)) }}">
                                    {{ $declaracion->estado }}
                                </span>
                                @if($declaracion->respuestas && $declaracion->respuestas->count() > 0 && $declaracion->estado === 'En Revisión')
                                    <span class="badge" style="background: #f59e0b; color: white; margin-left: 5px;" title="Tiene {{ $declaracion->respuestas->count() }} respuesta(s) pendiente(s) de revisar">
                                        📩 {{ $declaracion->respuestas->count() }}
                                    </span>
                                @endif
                            </td>
                            <td class="text-muted" style="white-space: nowrap;">
                                {{ $declaracion->created_at->format('d/m/Y H:i') }}
                            </td>
                            <td>
                                <div class="actions">
                                    <button class="btn btn-outline btn-sm" 
                                        onclick="openDetailModal({{ $declaracion->id }})"
                                        title="Ver Detalles">
                                        Ver
                                    </button>
                                    <a href="{{ route('admin.download', $declaracion->id) }}" 
                                        class="btn btn-outline btn-sm" title="Descargar PDF">
                                        PDF
                                    </a>
                                    @if($declaracion->estado === 'Subsanado')
                                        <button class="btn btn-outline btn-sm"
                                            onclick="openCorrecionesModal({{ $declaracion->id }})"
                                            title="Ver Correcciones"
                                            style="background: #e0e7ff; color: #4338ca; border-color: #c7d2fe;">
                                            Correcciones
                                        </button>
                                    @endif
                                    <button class="btn btn-primary btn-sm"
                                        onclick="openStatusModal({{ $declaracion->id }}, '{{ $declaracion->estado }}', '{{ addslashes($declaracion->observaciones ?? '') }}')"
                                        title="Cambiar Estado">
                                        Estado
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="empty-state">
                                No hay declaraciones que coincidan con los filtros.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            </div>

            <!-- Mobile Cards (visible only on mobile) -->
            <div class="mobile-cards-container">
                @forelse($declaraciones as $declaracion)
                    <div class="mobile-card">
                        <div class="mobile-card-header">
                            <div class="mobile-card-title">{{ $declaracion->nombre_contribuyente }}</div>
                            <span class="badge badge-{{ strtolower(str_replace(' ', '-', $declaracion->estado)) }}">
                                {{ $declaracion->estado }}
                            </span>
                        </div>
                        <div class="mobile-card-row">
                            <span class="mobile-card-label">Código</span>
                            <span class="mobile-card-value">{{ $declaracion->codigo_seguimiento }}</span>
                        </div>
                        <div class="mobile-card-row">
                            <span class="mobile-card-label">NIT/DUI</span>
                            <span class="mobile-card-value">{{ $declaracion->nit_dui }}</span>
                        </div>
                        <div class="mobile-card-row">
                            <span class="mobile-card-label">Municipio</span>
                            <span class="mobile-card-value">{{ $declaracion->municipio_residencia_fiscal ?? '-' }}</span>
                        </div>
                        <div class="mobile-card-row">
                            <span class="mobile-card-label">Monto</span>
                            <span class="mobile-card-value" style="color: var(--primary-blue);">${{ number_format($declaracion->monto_activo, 2) }}</span>
                        </div>
                        <div class="mobile-card-row">
                            <span class="mobile-card-label">Fecha</span>
                            <span class="mobile-card-value">{{ $declaracion->created_at->format('d/m/Y') }}</span>
                        </div>
                        <div class="mobile-card-actions">
                            <button class="btn btn-outline btn-sm" onclick="openDetailModal({{ $declaracion->id }})">Ver</button>
                            <a href="{{ route('admin.download', $declaracion->id) }}" class="btn btn-outline btn-sm">PDF</a>
                            @if($declaracion->estado === 'Subsanado')
                                <button class="btn btn-outline btn-sm"
                                    onclick="openCorrecionesModal({{ $declaracion->id }})"
                                    style="background: #e0e7ff; color: #4338ca; border-color: #c7d2fe;">
                                    Correcciones
                                </button>
                            @endif
                            <button class="btn btn-primary btn-sm" onclick="openStatusModal({{ $declaracion->id }}, '{{ $declaracion->estado }}', '{{ addslashes($declaracion->observaciones ?? '') }}')">Estado</button>
                        </div>
                    </div>
                @empty
                    <div class="mobile-card" style="text-align: center; color: #64748b;">
                        No hay declaraciones que coincidan con los filtros.
                    </div>
                @endforelse
            </div>

            @if($declaraciones->hasPages())
                <div style="padding: 20px 25px; border-top: 1px solid #e5e7eb; display: flex; justify-content: space-between; align-items: center;">
                    <div style="color: #64748b; font-size: 0.9rem;">
                        Mostrando {{ $declaraciones->firstItem() }} a {{ $declaraciones->lastItem() }} de {{ $declaraciones->total() }} declaraciones
                    </div>
                    <div style="display: flex; gap: 5px;">
                        @if($declaraciones->onFirstPage())
                            <span class="btn btn-outline btn-sm" style="opacity: 0.5; cursor: not-allowed;">Anterior</span>
                        @else
                            <a href="{{ $declaraciones->previousPageUrl() }}" class="btn btn-outline btn-sm">Anterior</a>
                        @endif

                        @foreach($declaraciones->getUrlRange(1, $declaraciones->lastPage()) as $page => $url)
                            @if($page == $declaraciones->currentPage())
                                <span class="btn btn-primary btn-sm">{{ $page }}</span>
                            @else
                                <a href="{{ $url }}" class="btn btn-outline btn-sm">{{ $page }}</a>
                            @endif
                        @endforeach

                        @if($declaraciones->hasMorePages())
                            <a href="{{ $declaraciones->nextPageUrl() }}" class="btn btn-outline btn-sm">Siguiente</a>
                        @else
                            <span class="btn btn-outline btn-sm" style="opacity: 0.5; cursor: not-allowed;">Siguiente</span>
                        @endif
                    </div>
                </div>
            @endif
        </div>
    </div>

    <!-- Modal: Detalles -->
    <div class="modal" id="detailModal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Detalles de Declaración</h3>
                <button class="modal-close" onclick="closeDetailModal()">&times;</button>
            </div>
            <div class="modal-body">
                <div class="detail-grid" id="detailContent"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline" onclick="closeDetailModal()">Cerrar</button>
            </div>
        </div>
    </div>

    <!-- Modal: Cambiar Estado -->
    <div class="modal" id="statusModal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Actualizar Estado</h3>
                <button class="modal-close" onclick="closeStatusModal()">&times;</button>
            </div>
            <form id="statusForm" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label for="estado">Nuevo Estado</label>
                        <select name="estado" id="estado" class="form-control" required style="width: 100%;">
                            <option value="Pendiente">Pendiente</option>
                            <option value="Aprobado">Aprobado</option>
                            <option value="Observado">Observado</option>
                            <option value="En Revisión">En Revisión</option>
                            <option value="Denegado">Denegado</option>
                            <option value="Subsanado">Subsanado</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="observaciones">Observaciones (opcional)</label>
                        <textarea name="observaciones" id="observaciones" class="form-control"
                            placeholder="Ingrese observaciones..."></textarea>
                    </div>
                    <div class="form-group">
                        <label for="archivo_adjunto">Adjuntar PDF (opcional)</label>
                        <input type="file" name="archivo_adjunto" id="archivo_adjunto" 
                            class="form-control" accept=".pdf"
                            style="padding: 8px;">
                        <small style="color: #64748b; font-size: 0.8rem; margin-top: 5px; display: block;">
                            Formato permitido: PDF. Máximo 5MB.
                        </small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline" onclick="closeStatusModal()">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Guardar</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal: Ver Correcciones -->
    <div class="modal" id="correcionesModal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>📝 Correcciones Realizadas</h3>
                <button class="modal-close" onclick="closeCorrecionesModal()">&times;</button>
            </div>
            <div class="modal-body">
                <p style="color: #64748b; margin-bottom: 20px; font-size: 0.9rem;">
                    A continuación se muestran los campos que el contribuyente modificó al reenviar la declaración:
                </p>
                <div id="correcionesContent">
                    <div style="text-align: center; padding: 40px; color: #9ca3af;">
                        Cargando correcciones...
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline" onclick="closeCorrecionesModal()">Cerrar</button>
            </div>
        </div>
    </div>

    <script>
        // Live Search with debounce
        let searchTimeout;
        const searchInput = document.getElementById('searchInput');
        const filterForm = document.getElementById('filterForm');

        if (searchInput) {
            searchInput.addEventListener('input', function() {
                clearTimeout(searchTimeout);
                searchTimeout = setTimeout(() => {
                    filterForm.submit();
                }, 500); // Wait 500ms after user stops typing
            });
        }

        // Global data for modals
        const declaracionesData = @json($declaraciones->items());

        function openDetailModal(id) {
            // Find declaration by ID (loose comparison for string/int safety)
            const data = declaracionesData.find(d => d.id == id);
            
            if (!data) {
                console.error('Declaración no encontrada:', id);
                return;
            }

            const content = document.getElementById('detailContent');
            content.innerHTML = `
                <div class="detail-item">
                    <div class="detail-label">Contribuyente</div>
                    <div class="detail-value">${data.nombre_contribuyente}</div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">Razón Social</div>
                    <div class="detail-value">${data.razon_social || '-'}</div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">Nombre Comercial</div>
                    <div class="detail-value">${data.nombre_comercial || '-'}</div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">NIT/DUI</div>
                    <div class="detail-value">${data.nit_dui}</div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">NRC</div>
                    <div class="detail-value">${data.nrc}</div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">Municipio</div>
                    <div class="detail-value">${data.distrito_fiscal || '-'}</div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">Distrito</div>
                    <div class="detail-value">${data.municipio_residencia_fiscal || '-'}</div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">Dirección</div>
                    <div class="detail-value">${data.direccion_establecimiento}</div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">Año Declarado</div>
                    <div class="detail-value">${data.anio}</div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">Monto de Activo</div>
                    <div class="detail-value">$${parseFloat(data.monto_activo).toLocaleString('en-US', {minimumFractionDigits: 2})}</div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">Correo</div>
                    <div class="detail-value">${data.correo}</div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">Estado</div>
                    <div class="detail-value"><span class="badge badge-${data.estado.toLowerCase()}">${data.estado}</span></div>
                </div>
                <div class="detail-item">
                     <div class="detail-label">Tipo Solicitante</div>
                     <div class="detail-value" style="text-transform: capitalize;">${data.tipo_solicitante || 'Propietario'}</div>
                </div>
                <div class="detail-item">
                     <div class="detail-label">Declaración y Balance</div>
                     <div class="detail-value">
                        <a href="/admin/${data.id}/download?type=declaracion" target="_blank" class="btn btn-sm" style="text-decoration:none; background: var(--bg-tertiary); color: var(--primary-blue); border: 1px solid var(--primary-blue);">Ver PDF</a>
                     </div>
                </div>
                ${data.tipo_solicitante === 'apoderado' ? `
                <div class="detail-item apoderado-docs" style="grid-column: span 2;">
                    <strong style="display:block; margin-bottom:10px;">Documentación Apoderado</strong>
                    <div style="display:flex; gap:10px; flex-wrap:wrap;">
                        ${data.archivo_dui_apoderado ? `<a href="/admin/${data.id}/download?type=dui" target="_blank" class="btn btn-sm btn-outline"> Ver DUI</a>` : ''}
                        ${data.archivo_poder ? `<a href="/admin/${data.id}/download?type=poder" target="_blank" class="btn btn-sm btn-outline"> Ver Poder</a>` : ''}
                        ${data.archivo_autorizacion ? `<a href="/admin/${data.id}/download?type=autorizacion" target="_blank" class="btn btn-sm btn-outline"> Ver Autorización</a>` : ''}
                    </div>
                </div>
                ` : ''}
                ${data.observaciones ? `
                <div class="detail-item" style="grid-column: span 2;">
                    <div class="detail-label">Observaciones</div>
                    <div class="detail-value">${data.observaciones}</div>
                </div>
                ` : ''}
            `;
            document.getElementById('detailModal').classList.add('active');
        }

        function closeDetailModal() {
            document.getElementById('detailModal').classList.remove('active');
        }

        function openStatusModal(id, estado, observaciones) {
            document.getElementById('statusForm').action = "{{ url('admin') }}/" + id + '/status';
            document.getElementById('estado').value = estado;
            document.getElementById('observaciones').value = observaciones || '';
            document.getElementById('statusModal').classList.add('active');
        }

        function closeStatusModal() {
            document.getElementById('statusModal').classList.remove('active');
        }

        document.querySelectorAll('.modal').forEach(modal => {
            modal.addEventListener('click', function(e) {
                if (e.target === this) this.classList.remove('active');
            });
        });

        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                document.querySelectorAll('.modal.active').forEach(m => m.classList.remove('active'));
            }
        });

        function openCorrecionesModal(declaracionId) {
            const modal = document.getElementById('correcionesModal');
            const content = document.getElementById('correcionesContent');
            
            // Mostrar modal con loading
            content.innerHTML = `
                <div style="text-align: center; padding: 40px; color: #9ca3af;">
                    <div style="font-size: 2rem; margin-bottom: 10px;">⏳</div>
                    Cargando correcciones...
                </div>
            `;
            modal.classList.add('active');

            // Fetch correcciones via AJAX
            fetch(`{{ url('admin') }}/${declaracionId}/correcciones`)
                .then(response => response.json())
                .then(data => {
                    if (data.correcciones && data.correcciones.length > 0) {
                        let html = '<table style="width: 100%; border-collapse: collapse;">';
                        html += '<thead><tr>';
                        html += '<th style="padding: 12px; text-align: left; background: var(--bg-tertiary); border-bottom: 2px solid var(--border-color); color: var(--text-secondary);">Campo</th>';
                        html += '<th style="padding: 12px; text-align: left; background: var(--bg-tertiary); border-bottom: 2px solid var(--border-color); color: var(--text-secondary);">Valor Anterior</th>';
                        html += '<th style="padding: 12px; text-align: left; background: var(--bg-tertiary); border-bottom: 2px solid var(--border-color); color: var(--text-secondary);">Valor Nuevo</th>';
                        html += '</tr></thead><tbody>';

                        data.correcciones.forEach((correccion, index) => {
                            html += `<tr style="${index % 2 === 0 ? 'background: var(--bg-tertiary);' : ''}">`;
                            html += `<td style="padding: 12px; border-bottom: 1px solid var(--border-light); font-weight: 600; color: var(--text-primary);">${correccion.campo}</td>`;
                            html += `<td style="padding: 12px; border-bottom: 1px solid var(--border-light); color: #ef4444;">${correccion.valor_anterior || '-'}</td>`;
                            html += `<td style="padding: 12px; border-bottom: 1px solid var(--border-light); color: #10b981; font-weight: 500;">${correccion.valor_nuevo || '-'}</td>`;
                            html += '</tr>';
                        });

                        html += '</tbody></table>';
                        content.innerHTML = html;
                    } else {
                        content.innerHTML = `
                            <div style="text-align: center; padding: 40px; color: var(--text-muted);">
                                <div style="font-size: 2rem; margin-bottom: 10px;">📋</div>
                                No se encontraron correcciones registradas.
                            </div>
                        `;
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    content.innerHTML = `
                        <div style="text-align: center; padding: 40px; color: #ef4444;">
                            <div style="font-size: 2rem; margin-bottom: 10px;">⚠️</div>
                            Error al cargar las correcciones. Por favor intente nuevamente.
                        </div>
                    `;
                });
        }

        function closeCorrecionesModal() {
            document.getElementById('correcionesModal').classList.remove('active');
        }


        function toggleMenu() {
            document.querySelector('.navbar-links').classList.toggle('active');
        }

        function toggleTheme() {
            const html = document.documentElement;
            const currentTheme = html.getAttribute('data-theme');
            const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
            
            html.setAttribute('data-theme', newTheme);
            localStorage.setItem('theme', newTheme);
            updateThemeIcon(newTheme);
        }

        function updateThemeIcon(theme) {
            const icon = document.getElementById('themeIcon');
            if (icon) {
                if (theme === 'dark') {
                    // Show Sun (to switch to Light)
                    icon.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="5"></circle><line x1="12" y1="1" x2="12" y2="3"></line><line x1="12" y1="21" x2="12" y2="23"></line><line x1="4.22" y1="4.22" x2="5.64" y2="5.64"></line><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"></line><line x1="1" y1="12" x2="3" y2="12"></line><line x1="21" y1="12" x2="23" y2="12"></line><line x1="4.22" y1="19.78" x2="5.64" y2="18.36"></line><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"></line></svg>';
                } else {
                    // Show Moon (to switch to Dark)
                    icon.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"></path></svg>';
                }
            }
        }

        function loadTheme() {
            const savedTheme = localStorage.getItem('theme') || 'light';
            document.documentElement.setAttribute('data-theme', savedTheme);
            updateThemeIcon(savedTheme);
        }

        // Initialize theme
        loadTheme();
    </script>
</body>
</html>
