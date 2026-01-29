<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Panel de Administración</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        :root {
            --primary-dark: #02042a;
            --primary-navy: #191b53;
            --primary-blue: #195fd3;
            --primary-gray: #2c3e50;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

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

        .navbar-brand img { height: 50px; }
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
        }

        .btn-logout:hover {
            background: rgba(239, 68, 68, 0.4);
            color: white;
        }

        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 30px;
        }

        .page-header {
            margin-bottom: 30px;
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

        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(12, 1fr);
            gap: 20px;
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
        }

        .card-title {
            color: var(--primary-dark);
            font-size: 1rem;
            font-weight: 600;
        }

        .card-body { padding: 25px; }

        /* Stats Row */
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
            overflow-wrap: break-word;
            line-height: 1.1;
        }

        .stat-card.money .stat-value {
            font-size: 1.5rem;
        }

        .stat-label {
            color: #64748b;
            font-size: 0.85rem;
        }

        a.stat-card {
            text-decoration: none;
            color: inherit;
            transition: transform 0.3s, box-shadow 0.3s;
            display: block;
        }

        a.stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }

        /* Charts */
        .chart-card { grid-column: span 4; }
        .chart-container { position: relative; height: 280px; }

        @media (max-width: 1200px) { .chart-card { grid-column: span 6; } }
        @media (max-width: 768px) { .chart-card { grid-column: span 12; } }

        /* Municipio Stats */
        .municipio-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 0;
            border-bottom: 1px solid #f1f5f9;
        }

        .municipio-item:last-child { border-bottom: none; }

        .municipio-name {
            font-weight: 500;
            color: var(--primary-dark);
        }

        .municipio-stats { text-align: right; }
        .municipio-count { font-weight: 600; color: var(--primary-dark); }
        .municipio-monto { font-size: 0.8rem; color: #64748b; }

        /* Recent Activity */
        .recent-item {
            display: flex;
            gap: 15px;
            padding: 15px 0;
            border-bottom: 1px solid #f1f5f9;
        }

        .recent-item:last-child { border-bottom: none; }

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

        .recent-info { flex: 1; min-width: 0; }

        .recent-name {
            font-weight: 500;
            color: var(--primary-dark);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .recent-meta { font-size: 0.8rem; color: #64748b; }

        .recent-amount {
            font-weight: 600;
            color: var(--primary-dark);
            text-align: right;
        }

        .empty-state {
            text-align: center;
            padding: 40px 20px;
            color: #9ca3af;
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

        /* Responsive Breakpoints */
        @media (max-width: 1200px) {
            .chart-card { grid-column: span 6; }
            .stat-value { font-size: 1.6rem; }
        }

        @media (max-width: 992px) {
            .chart-card { grid-column: span 12; }
            .card[style*="span 6"] { grid-column: span 12 !important; }
            .stats-row { grid-template-columns: repeat(3, 1fr); }
        }

        @media (max-width: 768px) {
            .hamburger { display: flex; }
            
            .navbar {
                flex-wrap: wrap;
                padding: 10px 15px;
            }
            
            .navbar-brand span { font-size: 1rem; }
            .navbar-brand img { height: 40px; }
            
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
            .stats-row { grid-template-columns: repeat(2, 1fr); }
            .stat-card { padding: 18px; }
            .stat-value { font-size: 1.4rem; }
            .stat-label { font-size: 0.75rem; }
            .chart-container { height: 220px; }
            .card-body { padding: 15px; }
        }

        @media (max-width: 480px) {
            .stats-row { grid-template-columns: 1fr; }
            .navbar-brand span { display: none; }
            .page-title { font-size: 1.2rem; }
            .stat-value { font-size: 1.6rem; }
        }
    </style>
</head>

<body>

    <nav class="navbar">
        <a href="{{ route('admin.dashboard') }}" class="navbar-brand">
            <img src="{{ asset('02-100.jpg') }}" alt="Logo">
            <span>Panel de Administración</span>
        </a>
        <button class="hamburger" onclick="toggleMenu()" aria-label="Menú">
            <span></span><span></span><span></span>
        </button>
        <div class="navbar-links" id="navLinks">
            <a href="{{ route('admin.dashboard') }}" class="navbar-link active">Dashboard</a>
            <a href="{{ route('admin.index') }}" class="navbar-link">Declaraciones</a>
            <a href="{{ route('declaracion.create') }}" class="navbar-link">Formulario Público</a>
            <form action="{{ route('logout') }}" method="POST" style="display: inline; width: 100%;">
                @csrf
                <button type="submit" class="btn-logout">Cerrar Sesión</button>
            </form>
        </div>
    </nav>

    <div class="container">
        <div class="page-header">
            <h1 class="page-title">Dashboard</h1>
            <p class="page-subtitle">Resumen y estadísticas de declaraciones de activos</p>
        </div>

        <div class="dashboard-grid">
            <!-- Stats Row -->
            <div class="stats-row">
                <a href="{{ route('admin.index') }}" class="stat-card total">
                    <div class="stat-value">{{ $stats['total'] }}</div>
                    <div class="stat-label">Total Declaraciones</div>
                </a>
                <a href="{{ route('admin.index', ['estado' => 'Pendiente']) }}" class="stat-card pendiente">
                    <div class="stat-value">{{ $stats['pendientes'] }}</div>
                    <div class="stat-label">Pendientes</div>
                </a>
                <a href="{{ route('admin.index', ['estado' => 'Aprobado']) }}" class="stat-card aprobado">
                    <div class="stat-value">{{ $stats['aprobadas'] }}</div>
                    <div class="stat-label">Aprobadas</div>
                </a>
                <a href="{{ route('admin.index', ['estado' => 'Observado']) }}" class="stat-card observado">
                    <div class="stat-value">{{ $stats['observadas'] }}</div>
                    <div class="stat-label">Observadas</div>
                </a>
                <a href="{{ route('admin.index', ['estado' => 'Denegado']) }}" class="stat-card denegado">
                    <div class="stat-value">{{ $stats['denegadas'] }}</div>
                    <div class="stat-label">Denegadas</div>
                </a>
                <div class="stat-card money">
                    <div class="stat-value" title="${{ number_format($stats['monto_total'], 2) }}">${{ number_format($stats['monto_total'], 2) }}</div>
                    <div class="stat-label">Monto Total Declarado</div>
                </div>
            </div>

            <!-- Charts -->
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

            <div class="card chart-card">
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

            <!-- Recent Activity -->
            <div class="card" style="grid-column: span 6;">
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
                                <div class="recent-meta">
                                    {{ $rec->municipio_residencia_fiscal ?? 'Sin municipio' }} · {{ $rec->created_at->diffForHumans() }}
                                </div>
                            </div>
                            <div>
                                <div class="recent-amount">${{ number_format($rec->monto_activo, 2) }}</div>
                                <span class="badge badge-{{ strtolower($rec->estado) }}">{{ $rec->estado }}</span>
                            </div>
                        </div>
                    @empty
                        <div class="empty-state">
                            <p>No hay actividad reciente</p>
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- Financial Summary -->
            <div class="card" style="grid-column: span 6;">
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
        </div>
    </div>

    <script>
        // Estado Chart (Doughnut)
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
                    legend: { position: 'bottom' }
                }
            }
        });

        // Monthly Chart (Bar)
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
                plugins: { legend: { display: false } },
                scales: {
                    y: { beginAtZero: true, ticks: { stepSize: 1 } }
                }
            }
        });

        // Toggle mobile menu
        function toggleMenu() {
            document.getElementById('navLinks').classList.toggle('active');
        }
    </script>

</body>
</html>
