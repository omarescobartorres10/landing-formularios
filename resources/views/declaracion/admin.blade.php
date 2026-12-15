<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Administración - Declaraciones</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        :root {
            --primary-dark: #02042a;
            --primary-navy: #191b53;
            --primary-blue: #195fd3;
            --primary-gray: #2c3e50;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: #f1f5f9;
            min-height: 100vh;
        }

        .navbar {
            background: linear-gradient(135deg, var(--primary-dark) 0%, var(--primary-navy) 100%);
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

        .navbar-brand img {
            height: 50px;
        }

        .navbar-brand span {
            font-size: 1.2rem;
            font-weight: 600;
        }

        .navbar-links {
            display: flex;
            gap: 10px;
        }

        .navbar-link {
            color: white;
            text-decoration: none;
            padding: 10px 20px;
            border-radius: 8px;
            transition: background 0.3s;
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

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            flex-wrap: wrap;
            gap: 15px;
        }

        .page-title {
            color: var(--primary-dark);
            font-size: 1.8rem;
            font-weight: 700;
        }

        .page-subtitle {
            color: #64748b;
            font-size: 0.9rem;
            margin-top: 5px;
        }

        /* Dashboard Grid */
        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(12, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }

        .card {
            background: white;
            border-radius: 16px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            overflow: hidden;
        }

        .card-header {
            padding: 20px 25px;
            border-bottom: 1px solid #e5e7eb;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .card-title {
            color: var(--primary-dark);
            font-size: 1rem;
            font-weight: 600;
        }

        .card-body {
            padding: 25px;
        }

        /* Stat Cards */
        .stats-row {
            grid-column: span 12;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 20px;
        }

        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 16px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            position: relative;
            overflow: hidden;
        }

        .stat-card::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 4px;
        }

        .stat-card.total::before { background: var(--primary-blue); }
        .stat-card.pendiente::before { background: #f59e0b; }
        .stat-card.aprobado::before { background: #10b981; }
        .stat-card.observado::before { background: #3b82f6; }
        .stat-card.denegado::before { background: #ef4444; }
        .stat-card.money::before { background: #8b5cf6; }

        .stat-value {
            font-size: 2rem;
            font-weight: 700;
            color: var(--primary-dark);
            margin-bottom: 5px;
        }

        .stat-label {
            color: #64748b;
            font-size: 0.85rem;
        }

        .stat-trend {
            font-size: 0.8rem;
            margin-top: 10px;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .stat-trend.up { color: #10b981; }
        .stat-trend.down { color: #ef4444; }

        /* Charts */
        .chart-card {
            grid-column: span 4;
        }

        .chart-container {
            position: relative;
            height: 250px;
        }

        @media (max-width: 1200px) {
            .chart-card { grid-column: span 6; }
        }

        @media (max-width: 768px) {
            .chart-card { grid-column: span 12; }
        }

        /* Municipio Stats */
        .municipio-card {
            grid-column: span 4;
        }

        .municipio-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 0;
            border-bottom: 1px solid #f1f5f9;
        }

        .municipio-item:last-child {
            border-bottom: none;
        }

        .municipio-name {
            font-weight: 500;
            color: var(--primary-dark);
        }

        .municipio-stats {
            text-align: right;
        }

        .municipio-count {
            font-weight: 600;
            color: var(--primary-dark);
        }

        .municipio-monto {
            font-size: 0.8rem;
            color: #64748b;
        }

        .recent-card {
            grid-column: span 4;
        }

        .recent-item {
            display: flex;
            gap: 15px;
            padding: 15px 0;
            border-bottom: 1px solid #f1f5f9;
        }

        .recent-item:last-child {
            border-bottom: none;
        }

        .recent-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: var(--primary-blue);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            font-size: 0.9rem;
            flex-shrink: 0;
        }

        .recent-info {
            flex: 1;
            min-width: 0;
        }

        .recent-name {
            font-weight: 500;
            color: var(--primary-dark);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .recent-meta {
            font-size: 0.8rem;
            color: #64748b;
        }

        .recent-amount {
            font-weight: 600;
            color: var(--primary-dark);
            text-align: right;
        }

        .table-section {
            grid-column: span 12;
        }

        .table-header {
            padding: 20px 25px;
            border-bottom: 1px solid #e5e7eb;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        .filter-form {
            display: flex;
            gap: 10px;
            align-items: center;
            flex-wrap: wrap;
        }

        .form-control {
            padding: 10px 14px;
            border: 2px solid #e5e7eb;
            border-radius: 10px;
            font-size: 0.9rem;
            font-family: inherit;
            transition: all 0.3s;
            background: white;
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
            border: 2px solid #e5e7eb;
            color: var(--primary-gray);
        }

        .btn-outline:hover {
            background: #f1f5f9;
            border-color: #cbd5e1;
        }

        .btn-sm {
            padding: 6px 12px;
            font-size: 0.85rem;
        }

        .btn-success { background: #10b981; color: white; }
        .btn-warning { background: #f59e0b; color: white; }
        .btn-danger { background: #ef4444; color: white; }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 15px 20px;
            text-align: left;
            border-bottom: 1px solid #f1f5f9;
        }

        th {
            background: #f8fafc;
            color: var(--primary-gray);
            font-weight: 600;
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        tr:hover {
            background: #f8fafc;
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

        .actions {
            display: flex;
            gap: 8px;
        }

        .truncate-text {
            max-width: 180px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            display: block;
        }

        .text-muted {
            color: #64748b;
            font-size: 0.85rem;
        }

        .monto {
            font-weight: 600;
            color: var(--primary-dark);
        }

        .type-badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 4px 8px;
            border-radius: 6px;
            font-size: 0.75rem;
            font-weight: 600;
            margin-right: 8px;
        }

        .type-propietario { background: #dcfce7; color: #166534; border: 1px solid #bbf7d0; }
        .type-representante { background: #dbeafe; color: #1e40af; border: 1px solid #bfdbfe; }
        .type-apoderado { background: #fef3c7; color: #92400e; border: 1px solid #fde68a; }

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

        .modal.active {
            display: flex;
        }

        .modal-content {
            background: white;
            border-radius: 20px;
            width: 100%;
            max-width: 600px;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.25);
            max-height: 90vh;
            overflow-y: auto;
        }

        .modal-header {
            padding: 25px;
            border-bottom: 1px solid #e5e7eb;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .modal-header h3 {
            color: var(--primary-dark);
            font-size: 1.2rem;
        }

        .modal-close {
            background: none;
            border: none;
            font-size: 1.5rem;
            cursor: pointer;
            color: #9ca3af;
        }

        .modal-body {
            padding: 25px;
        }

        .modal-footer {
            padding: 20px 25px;
            border-top: 1px solid #e5e7eb;
            display: flex;
            gap: 10px;
            justify-content: flex-end;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            color: var(--primary-dark);
            font-weight: 500;
            margin-bottom: 8px;
            font-size: 0.9rem;
        }

        textarea.form-control {
            min-height: 100px;
            resize: vertical;
        }

        .detail-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin-bottom: 20px;
        }

        .detail-item {
            background: #f8fafc;
            padding: 15px;
            border-radius: 10px;
        }

        .detail-label {
            font-size: 0.8rem;
            color: #64748b;
            margin-bottom: 5px;
        }

        .detail-value {
            font-weight: 500;
            color: var(--primary-dark);
        }

        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #9ca3af;
        }

        .empty-state-icon {
            font-size: 3rem;
            margin-bottom: 15px;
        }

        @media (max-width: 1200px) {
            .municipio-card, .recent-card { grid-column: span 6; }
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
                text-align: center;
            }

            .theme-toggle {
                width: 100%;
                justify-content: center;
                margin: 0 0 5px 0;
            }

            .municipio-card, .recent-card { grid-column: span 12; }
            .container { padding: 15px; }
            .detail-grid { grid-template-columns: 1fr; }
        }

        @media (max-width: 1024px) {
            .table-section { overflow-x: auto; }
            table { min-width: 1000px; }
        }

        @media print {
            .navbar, .filter-form, .actions, .btn { display: none !important; }
            .card { box-shadow: none; border: 1px solid #e5e7eb; }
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
            <a href="{{ route('declaracion.create') }}" class="navbar-link">Formulario Público</a>
            
            <a href="{{ route('logout') }}" 
               onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
               class="btn-logout">
                Cerrar Sesión
            </a>
            
            <button class="theme-toggle" onclick="toggleTheme()" aria-label="Cambiar tema">
                <span id="themeIcon">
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
                <h1 class="page-title">Dashboard de Declaraciones</h1>
                <p class="page-subtitle">Gestión y seguimiento de declaraciones de activos</p>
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

        <div class="dashboard-grid">
            <div class="stats-row">
                <div class="stat-card total">
                    <div class="stat-value">{{ $stats['total'] }}</div>
                    <div class="stat-label">Total Declaraciones</div>
                </div>
                <div class="stat-card pendiente">
                    <div class="stat-value">{{ $stats['pendientes'] }}</div>
                    <div class="stat-label">Pendientes</div>
                </div>
                <div class="stat-card aprobado">
                    <div class="stat-value">{{ $stats['aprobadas'] }}</div>
                    <div class="stat-label">Aprobadas</div>
                </div>
                <div class="stat-card observado">
                    <div class="stat-value">{{ $stats['observadas'] }}</div>
                    <div class="stat-label">Observadas</div>
                </div>
                <div class="stat-card denegado">
                    <div class="stat-value">{{ $stats['denegadas'] }}</div>
                    <div class="stat-label">Denegadas</div>
                </div>
                <div class="stat-card money">
                    <div class="stat-value">${{ number_format($stats['monto_total'], 2) }}</div>
                    <div class="stat-label">Monto Total Declarado</div>
                </div>
            </div>

            <div class="card chart-card">
                <div class="card-header">
                    <h3 class="card-title">Estado de Declaraciones</h3>
                </div>
                <div class="card-body">
                    <div class="chart-container">
                        <canvas id="estadosChart"></canvas>
                    </div>
                </div>
            </div>

            <div class="card chart-card">
                <div class="card-header">
                    <h3 class="card-title">Declaraciones por Mes</h3>
                </div>
                <div class="card-body">
                    <div class="chart-container">
                        <canvas id="mensualChart"></canvas>
                    </div>
                </div>
            </div>

            <div class="card municipio-card">
                <div class="card-header">
                    <h3 class="card-title">Por Municipio</h3>
                </div>
                <div class="card-body">
                    @forelse($porMunicipio as $mun)
                        <div class="municipio-item">
                            <span class="municipio-name">{{ $mun->municipio_residencia_fiscal ?? 'Sin especificar' }}</span>
                            <div class="municipio-stats">
                                <div class="municipio-count">{{ $mun->total }} declaraciones</div>
                                <div class="municipio-monto">${{ number_format($mun->monto, 2) }}</div>
                            </div>
                        </div>
                    @empty
                        <div class="empty-state">
                            <p>No hay datos por municipio</p>
                        </div>
                    @endforelse
                </div>
            </div>

            <div class="card recent-card" style="grid-column: span 4;">
                <div class="card-header">
                    <h3 class="card-title">Actividad Reciente</h3>
                </div>
                <div class="card-body">
                    @forelse($recientes as $rec)
                        <div class="recent-item">
                            <div class="recent-avatar">
                                {{ strtoupper(substr($rec->nombre_contribuyente, 0, 1)) }}
                            </div>
                            <div class="recent-info">
                                <div class="recent-name">{{ $rec->nombre_contribuyente }}</div>
                                <div class="recent-meta">{{ $rec->created_at->diffForHumans() }}</div>
                            </div>
                            <div class="recent-amount">
                                ${{ number_format($rec->monto_activo, 2) }}
                            </div>
                        </div>
                    @empty
                        <div class="empty-state">
                            <p>No hay actividad reciente</p>
                        </div>
                    @endforelse
                </div>
            </div>

            <div class="card" style="grid-column: span 4;">
                <div class="card-header">
                    <h3 class="card-title">Resumen Financiero</h3>
                </div>
                <div class="card-body">
                    <div class="municipio-item">
                        <span class="municipio-name">Monto Total Declarado</span>
                        <div class="municipio-stats">
                            <div class="municipio-count">${{ number_format($stats['monto_total'], 2) }}</div>
                        </div>
                    </div>
                    <div class="municipio-item">
                        <span class="municipio-name">Monto Aprobado</span>
                        <div class="municipio-stats">
                            <div class="municipio-count" style="color: #10b981;">${{ number_format($stats['monto_aprobado'], 2) }}</div>
                        </div>
                    </div>
                    <div class="municipio-item">
                        <span class="municipio-name">Promedio por Declaración</span>
                        <div class="municipio-stats">
                            <div class="municipio-count">${{ number_format($stats['monto_promedio'], 2) }}</div>
                        </div>
                    </div>
                    <div class="municipio-item">
                        <span class="municipio-name">Tasa de Aprobación</span>
                        <div class="municipio-stats">
                            <div class="municipio-count">
                                {{ $stats['total'] > 0 ? number_format(($stats['aprobadas'] / $stats['total']) * 100, 1) : 0 }}%
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card table-section">
                <div class="table-header">
                    <h3 class="card-title">Listado de Declaraciones</h3>

                    <form method="GET" action="{{ route('admin.index') }}" class="filter-form">
                        <input type="text" name="search" placeholder="Buscar contribuyente, NIT..." 
                            value="{{ request('search') }}" class="form-control" style="width: 200px;">

                        <select name="estado" class="form-control">
                            <option value="">Todos los Estados</option>
                            <option value="Pendiente" {{ request('estado') == 'Pendiente' ? 'selected' : '' }}>Pendiente</option>
                            <option value="Aprobado" {{ request('estado') == 'Aprobado' ? 'selected' : '' }}>Aprobado</option>
                            <option value="Observado" {{ request('estado') == 'Observado' ? 'selected' : '' }}>Observado</option>
                            <option value="Denegado" {{ request('estado') == 'Denegado' ? 'selected' : '' }}>Denegado</option>
                        </select>

                        <select name="municipio" class="form-control">
                            <option value="">Todos los Municipios</option>
                            <option value="San Rafael Obrajuelo" {{ request('municipio') == 'San Rafael Obrajuelo' ? 'selected' : '' }}>San Rafael Obrajuelo</option>
                            <option value="Santiago Nonualco" {{ request('municipio') == 'Santiago Nonualco' ? 'selected' : '' }}>Santiago Nonualco</option>
                            <option value="Zacatecoluca" {{ request('municipio') == 'Zacatecoluca' ? 'selected' : '' }}>Zacatecoluca</option>
                        </select>

                        <select name="anio" class="form-control">
                            <option value="">Todos los Años</option>
                            @foreach($aniosDisponibles as $anio)
                                <option value="{{ $anio }}" {{ request('anio') == $anio ? 'selected' : '' }}>{{ $anio }}</option>
                            @endforeach
                        </select>

                        <button type="submit" class="btn btn-primary">Filtrar</button>
                        @if(request()->hasAny(['search', 'estado', 'anio', 'municipio']))
                            <a href="{{ route('admin.index') }}" class="btn btn-outline">Limpiar</a>
                        @endif
                    </form>
                </div>

                <table>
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
                                        $icon = '';
                                        if($tipo == 'propietario') $icon = '👤';
                                        if($tipo == 'representante') $icon = '⚖️';
                                        if($tipo == 'apoderado') $icon = '📄';
                                    @endphp
                                    <div style="display: flex; align-items: center;">
                                        <span class="type-badge {{ $tipoClass }}" title="{{ $tipoLabel }}">
                                            {{ $icon }}
                                        </span>
                                        <span class="truncate-text" title="{{ $declaracion->nombre_contribuyente }}">
                                            {{ $declaracion->nombre_contribuyente }}
                                        </span>
                                    </div>
                                    <div style="font-size: 0.75rem; color: #64748b; margin-top: 2px;">
                                        {{ $tipoLabel }}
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
                                    <span class="badge badge-{{ strtolower($declaracion->estado) }}">
                                        {{ $declaracion->estado }}
                                    </span>
                                </td>
                                <td class="text-muted" style="white-space: nowrap;">
                                    {{ $declaracion->created_at->format('d/m/Y H:i') }}
                                </td>
                                <td>
                                    <div class="actions">
                                        <button class="btn btn-outline btn-sm" 
                                            onclick="openDetailModal({{ json_encode($declaracion) }})"
                                            title="Ver Detalles">
                                            Ver
                                        </button>
                                        <a href="{{ route('admin.download', $declaracion->id) }}" 
                                            class="btn btn-outline btn-sm" title="Descargar PDF" target="_blank">
                                            PDF
                                        </a>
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
        </div>
    </div>

    <div class="modal" id="detailModal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Detalles de Declaración</h3>
                <button class="modal-close" onclick="closeDetailModal()">&times;</button>
            </div>
            <div class="modal-body">
                <div class="detail-grid" id="detailContent">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline" onclick="closeDetailModal()">Cerrar</button>
            </div>
        </div>
    </div>

    <div class="modal" id="statusModal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Actualizar Estado de Declaración</h3>
                <button class="modal-close" onclick="closeStatusModal()">&times;</button>
            </div>
            <form id="statusForm" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label for="estado">Nuevo Estado</label>
                        <select name="estado" id="estado" class="form-control" required>
                            <option value="Pendiente">Pendiente</option>
                            <option value="Aprobado">Aprobado</option>
                            <option value="Observado">Observado</option>
                            <option value="Denegado">Denegado</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="observaciones">Observaciones (opcional)</label>
                        <textarea name="observaciones" id="observaciones" class="form-control"
                            placeholder="Ingrese observaciones o comentarios para el contribuyente..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline" onclick="closeStatusModal()">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Guardar Cambios</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const ctxEstados = document.getElementById('estadosChart').getContext('2d');
        new Chart(ctxEstados, {
            type: 'doughnut',
            data: {
                labels: {!! json_encode($chartEstados['labels']) !!},
                datasets: [{
                    data: {!! json_encode($chartEstados['data']) !!},
                    backgroundColor: {!! json_encode($chartEstados['colors']) !!},
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });

        const meses = ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'];
        const porMesData = {!! json_encode($porMes) !!};
        const mensualLabels = porMesData.map(d => meses[d.mes - 1] + ' ' + d.anio);
        const mensualValues = porMesData.map(d => d.total);

        const ctxMensual = document.getElementById('mensualChart').getContext('2d');
        new Chart(ctxMensual, {
            type: 'bar',
            data: {
                labels: mensualLabels.length ? mensualLabels : ['Sin datos'],
                datasets: [{
                    label: 'Declaraciones',
                    data: mensualValues.length ? mensualValues : [0],
                    backgroundColor: '#195fd3',
                    borderRadius: 8
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1
                        }
                    }
                }
            }
        });

        function openDetailModal(data) {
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
                    <div class="detail-label">Actividad Económica</div>
                    <div class="detail-value">${data.actividad_economica || '-'}</div>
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
                     <div class="detail-label">Declaración y Balance</div>
                     <div class="detail-value">
                        <a href="/storage/${data.archivo_pdf}" target="_blank" class="btn btn-sm btn-outline" style="text-decoration:none;">📄 Ver PDF</a>
                     </div>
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
                ${data.tipo_solicitante === 'apoderado' ? `
                <div class="detail-item" style="grid-column: span 2; background: #fffbeb; border: 1px solid #fcd34d;">
                    <strong style="display:block; margin-bottom:10px; color:#92400e;">Documentación Apoderado</strong>
                    <div style="display:flex; gap:10px; flex-wrap:wrap;">
                        ${data.archivo_dui_apoderado ? `<a href="/storage/${data.archivo_dui_apoderado}" target="_blank" class="btn btn-sm btn-outline">👁️ Ver DUI</a>` : ''}
                        ${data.archivo_poder ? `<a href="/storage/${data.archivo_poder}" target="_blank" class="btn btn-sm btn-outline">👁️ Ver Poder</a>` : ''}
                        ${data.archivo_autorizacion ? `<a href="/storage/${data.archivo_autorizacion}" target="_blank" class="btn btn-sm btn-outline">👁️ Ver Autorización</a>` : ''}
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
            const btn = document.querySelector('#statusForm button[type="submit"]');
            if (btn) { btn.disabled = false; btn.textContent = 'Guardar Cambios'; btn.style.opacity = '1'; }
        }

        document.querySelectorAll('.modal').forEach(modal => {
            modal.addEventListener('click', function(e) {
                if (e.target === this) {
                    this.classList.remove('active');
                }
            });
        });

        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                document.querySelectorAll('.modal.active').forEach(m => m.classList.remove('active'));
            }
        });

        function toggleMenu() {
            document.getElementById('navLinks').classList.toggle('active');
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
            if (theme === 'dark') {
                icon.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="5"></circle><line x1="12" y1="1" x2="12" y2="3"></line><line x1="12" y1="21" x2="12" y2="23"></line><line x1="4.22" y1="4.22" x2="5.64" y2="5.64"></line><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"></line><line x1="1" y1="12" x2="3" y2="12"></line><line x1="21" y1="12" x2="23" y2="12"></line><line x1="4.22" y1="19.78" x2="5.64" y2="18.36"></line><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"></line></svg>';
            } else {
                icon.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"></path></svg>';
            }
        }

        document.addEventListener('DOMContentLoaded', function() {
            const savedTheme = localStorage.getItem('theme') || 'light';
            document.documentElement.setAttribute('data-theme', savedTheme);
            updateThemeIcon(savedTheme);

            const statusForm = document.getElementById('statusForm');
            if (statusForm) {
                statusForm.addEventListener('submit', function() {
                    const btn = this.querySelector('button[type="submit"]');
                    if (btn) { btn.disabled = true; btn.textContent = 'Guardando...'; btn.style.opacity = '0.7'; }
                });
            }
        });
    </script>

</body>

</html>