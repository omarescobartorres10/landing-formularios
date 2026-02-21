@extends('layouts.admin')

@section('title', 'Dashboard - Panel de Administración')

@push('styles')
<style>
    .page-header {
        margin-bottom: 30px;
    }

    .page-title {
        color: var(--text-primary);
        font-size: 1.8rem;
        font-weight: 700;
    }

    .page-subtitle {
        color: var(--text-secondary);
        font-size: 0.9rem;
        margin-top: 5px;
    }

    .dashboard-grid {
        display: grid;
        grid-template-columns: repeat(12, 1fr);
        gap: 20px;
        margin-bottom: 40px;
    }

    .section-divider {
        grid-column: span 12;
        margin: 20px 0 10px 0;
        padding-bottom: 10px;
        border-bottom: 1px solid var(--border-color);
        display: flex;
        align-items: center;
        gap: 10px;
    }
    
    .section-title {
        font-size: 1.2rem;
        font-weight: 600;
        color: var(--text-primary);
    }

    .card {
        background: var(--bg-secondary);
        border-radius: 16px;
        box-shadow: var(--card-shadow);
        overflow: hidden;
        transition: all 0.3s ease;
    }

    .card-header {
        padding: 20px 25px;
        border-bottom: 1px solid var(--border-color);
    }

    .card-title {
        color: var(--text-primary);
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
        background: var(--bg-secondary);
        padding: 25px;
        border-radius: 16px;
        box-shadow: var(--card-shadow);
        position: relative;
        overflow: hidden;
        display: block;
        text-decoration: none;
        transition: all 0.3s ease;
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
    
    /* Trámites Status Colors */
    .stat-card.t-pendiente::before { background: #f59e0b; }
    .stat-card.t-proceso::before { background: #3b82f6; }
    .stat-card.t-observado::before { background: #f97316; }
    .stat-card.t-finalizado::before { background: #10b981; }

    .stat-value {
        font-size: 2rem;
        font-weight: 700;
        color: var(--text-primary);
        margin-bottom: 5px;
        overflow-wrap: break-word;
        line-height: 1.1;
    }

    .stat-card.money .stat-value {
        font-size: 1.5rem;
    }

    .stat-label {
        color: var(--text-secondary);
        font-size: 0.85rem;
    }

    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: var(--hover-shadow);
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
        border-bottom: 1px solid var(--border-color);
    }

    .municipio-item:last-child { border-bottom: none; }

    .municipio-name {
        font-weight: 500;
        color: var(--text-primary);
    }

    .municipio-stats { text-align: right; }
    .municipio-count { font-weight: 600; color: var(--text-primary); }
    .municipio-monto { font-size: 0.8rem; color: var(--text-secondary); }

    /* Recent Activity */
    .recent-item {
        display: flex;
        gap: 15px;
        padding: 15px 0;
        border-bottom: 1px solid var(--border-color);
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
        color: var(--text-primary);
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .recent-meta { font-size: 0.8rem; color: var(--text-secondary); }

    .recent-amount {
        font-weight: 600;
        color: var(--text-primary);
        text-align: right;
    }
    
    /* Badges */
    .badge {
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 500;
    }
    
    .badge-pendiente { background: #fef3c7; color: #92400e; }
    .badge-aprobado, .badge-finalizado { background: #dcfce7; color: #166534; }
    .badge-observado { background: #dbeafe; color: #1e40af; }
    .badge-denegado { background: #fef2f2; color: #991b1b; }
    .badge-en_proceso { background: #dbeafe; color: #1e40af; }

    /* Dark mode badge adjustments */
    [data-theme="dark"] .badge-pendiente { background: rgba(245, 158, 11, 0.2); color: #fbbf24; }
    [data-theme="dark"] .badge-aprobado, [data-theme="dark"] .badge-finalizado { background: rgba(16, 185, 129, 0.2); color: #34d399; }
    [data-theme="dark"] .badge-observado, [data-theme="dark"] .badge-en_proceso { background: rgba(59, 130, 246, 0.2); color: #60a5fa; }
    [data-theme="dark"] .badge-denegado { background: rgba(239, 68, 68, 0.2); color: #f87171; }
    
    /* Type Badges Small */
    .type-badge-sm {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 20px;
        height: 20px;
        border-radius: 50%;
        font-size: 0.7rem;
        margin-right: 5px;
    }
    .type-propietario { background: #dcfce7; color: #166534; border: 1px solid #bbf7d0; }
    .type-representante { background: #dbeafe; color: #1e40af; border: 1px solid #bfdbfe; }
    .type-apoderado { background: #fef3c7; color: #92400e; border: 1px solid #fde68a; }

    /* Dark mode type badge adjustments */
    [data-theme="dark"] .type-propietario { background: rgba(16, 185, 129, 0.2); color: #34d399; border-color: rgba(16, 185, 129, 0.3); }
    [data-theme="dark"] .type-representante { background: rgba(59, 130, 246, 0.2); color: #60a5fa; border-color: rgba(59, 130, 246, 0.3); }
    [data-theme="dark"] .type-apoderado { background: rgba(245, 158, 11, 0.2); color: #fbbf24; border-color: rgba(245, 158, 11, 0.3); }

    @media (max-width: 768px) {
        .stats-row { grid-template-columns: repeat(2, 1fr); }
        .stat-card { padding: 18px; }
        .stat-value { font-size: 1.4rem; }
        .stat-label { font-size: 0.75rem; }
        .chart-container { height: 220px; }
        .card-body { padding: 15px; }
    }

    @media (max-width: 480px) {
        .stats-row { grid-template-columns: 1fr; }
        .stat-value { font-size: 1.6rem; }
    }
</style>
@endpush

@section('content')
    <div class="container">
        <div class="page-header">
            <h1 class="page-title">Dashboard</h1>
            <p class="page-subtitle">Resumen general de actividades y estadísticas</p>
        </div>

        <!-- SECCIÓN DECLARACIONES -->
        <div class="section-divider">
            <span class="section-title">Declaraciones de Activos</span>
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

            <!-- Charts Declaraciones -->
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
        </div>

        <!-- RESUMEN FINAL -->
        <div class="dashboard-grid">
            <!-- Recent Activity Mixed? Or just separate? Let's keep Declaraciones Recientes for now as in code, and maybe add Tramites recent below or separate -->
             <div class="card" style="grid-column: span 6;">
                <div class="card-header">
                    <h3 class="card-title">Últimas Declaraciones</h3>
                </div>
                <div class="card-body">
                    @forelse($recientes as $rec)
                        <div class="recent-item">
                            <div class="recent-avatar">
                                {{ strtoupper(substr($rec->nombre_contribuyente, 0, 1)) }}
                            </div>
                            <div class="recent-info">
                                <div class="recent-name">
                                    <span class="type-badge-sm type-{{$rec->tipo_solicitante ?? 'propietario'}}" title="{{ucfirst($rec->tipo_solicitante)}}">
                                        @if(($rec->tipo_solicitante ?? '') == 'representante') ⚖️ 
                                        @elseif(($rec->tipo_solicitante ?? '') == 'apoderado') 📄
                                        @else 👤 @endif
                                    </span>
                                    {{ $rec->nombre_contribuyente }}
                                </div>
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
                    <h3 class="card-title">Resumen Financiero (Declaraciones)</h3>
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

        <!-- SECCIÓN TRÁMITES -->
        <div class="section-divider">
            <span class="section-title">Trámites Municipales</span>
        </div>

        <div class="dashboard-grid">
            <!-- Stats Row Trámites -->
            <div class="stats-row">
                <a href="{{ route('admin.tramites') }}" class="stat-card total">
                    <div class="stat-value">{{ $tramitesStats['total'] }}</div>
                    <div class="stat-label">Total Trámites</div>
                </a>
                <a href="{{ route('admin.tramites', ['estado' => 'pendiente']) }}" class="stat-card t-pendiente">
                    <div class="stat-value">{{ $tramitesStats['pendientes'] }}</div>
                    <div class="stat-label">Pendientes</div>
                </a>
                <a href="{{ route('admin.tramites', ['estado' => 'en_proceso']) }}" class="stat-card t-proceso">
                    <div class="stat-value">{{ $tramitesStats['en_proceso'] }}</div>
                    <div class="stat-label">En Proceso</div>
                </a>
                <a href="{{ route('admin.tramites', ['estado' => 'observado']) }}" class="stat-card t-observado">
                    <div class="stat-value">{{ $tramitesStats['observados'] }}</div>
                    <div class="stat-label">Observados</div>
                </a>
                <a href="{{ route('admin.tramites', ['estado' => 'finalizado']) }}" class="stat-card t-finalizado">
                    <div class="stat-value">{{ $tramitesStats['finalizados'] }}</div>
                    <div class="stat-label">Finalizados</div>
                </a>
                 <div class="stat-card">
                    <div class="stat-value">{{ $tramitesStats['hoy'] }}</div>
                    <div class="stat-label">Solicitudes de Hoy</div>
                </div>
            </div>

            <!-- Charts Trámites -->
             <div class="card chart-card">
                <div class="card-header">
                    <h3 class="card-title">Estado de Trámites</h3>
                </div>
                <div class="card-body">
                    <div class="chart-container">
                        <canvas id="tramitesEstadosChart"></canvas>
                    </div>
                </div>
            </div>

            <div class="card chart-card">
                <div class="card-header">
                    <h3 class="card-title">Trámites por Mes</h3>
                </div>
                <div class="card-body">
                    <div class="chart-container">
                        <canvas id="tramitesMensualChart"></canvas>
                    </div>
                </div>
            </div>

            <div class="card chart-card">
                <div class="card-header">
                    <h3 class="card-title">Tipos más Solicitados</h3>
                </div>
                <div class="card-body">
                     @forelse($tramitesPorTipo as $t)
                        <div class="municipio-item">
                            @php
                                $tipoClean = ucwords(str_replace('_', ' ', $t->tipo));
                            @endphp
                            <span class="municipio-name" title="{{$tipoClean}}">{{ Str::limit($tipoClean, 25) }}</span>
                            <div class="municipio-stats">
                                <div class="municipio-count">{{ $t->total }} solicitudes</div>
                            </div>
                        </div>
                    @empty
                        <div class="empty-state">
                            <p>No hay datos de trámites</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        // Data from Controller
        const chartEstadosData = {
            labels: {!! json_encode($chartEstados['labels']) !!},
            data: {!! json_encode($chartEstados['data']) !!},
            colors: {!! json_encode($chartEstados['colors']) !!}
        };

        const chartMensualData = {
            labels: {!! json_encode($porMes) !!}.map(d => ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'][d.mes - 1] + ' ' + d.anio),
            data: {!! json_encode($porMes) !!}.map(d => d.total)
        };

        // Tramites Data
        const tramitesChartEstadosData = {
            labels: {!! json_encode($tramitesChartEstados['labels']) !!},
            data: {!! json_encode($tramitesChartEstados['data']) !!},
            colors: {!! json_encode($tramitesChartEstados['colors']) !!}
        };

        const tramitesChartMensualData = {
            labels: {!! json_encode($tramitesPorMes) !!}.map(d => ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'][d.mes - 1] + ' ' + d.anio),
            data: {!! json_encode($tramitesPorMes) !!}.map(d => d.total)
        };

        // Chart Instances
        let estadosChart, mensualChart, tramitesEstadosChart, tramitesMensualChart;

        function initCharts() {
            const isDark = document.documentElement.getAttribute('data-theme') === 'dark';
            const textColor = isDark ? '#94a3b8' : '#64748b';
            const gridColor = isDark ? '#334155' : '#e5e7eb';

            // --- Declaraciones Charts ---
            const ctxEstados = document.getElementById('estadosChart').getContext('2d');
            if (estadosChart) estadosChart.destroy();
            
            estadosChart = new Chart(ctxEstados, {
                type: 'doughnut',
                data: {
                    labels: chartEstadosData.labels,
                    datasets: [{
                        data: chartEstadosData.data,
                        backgroundColor: chartEstadosData.colors,
                        borderWidth: 0
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { position: 'bottom', labels: { color: textColor } }
                    }
                }
            });

            const ctxMensual = document.getElementById('mensualChart').getContext('2d');
            if (mensualChart) mensualChart.destroy();

            mensualChart = new Chart(ctxMensual, {
                type: 'bar',
                data: {
                    labels: chartMensualData.labels.length ? chartMensualData.labels : ['Sin datos'],
                    datasets: [{
                        label: 'Declaraciones',
                        data: chartMensualData.data.length ? chartMensualData.data : [0],
                        backgroundColor: '#195fd3',
                        borderRadius: 8
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        y: { beginAtZero: true, ticks: { stepSize: 1, color: textColor }, grid: { color: gridColor } },
                        x: { grid: { display: false }, ticks: { color: textColor } }
                    }
                }
            });

            // --- Tramites Charts ---
            const ctxTramitesEstados = document.getElementById('tramitesEstadosChart').getContext('2d');
            if (tramitesEstadosChart) tramitesEstadosChart.destroy();
            
            tramitesEstadosChart = new Chart(ctxTramitesEstados, {
                type: 'doughnut',
                data: {
                    labels: tramitesChartEstadosData.labels,
                    datasets: [{
                        data: tramitesChartEstadosData.data,
                        backgroundColor: tramitesChartEstadosData.colors,
                        borderWidth: 0
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { position: 'bottom', labels: { color: textColor } }
                    }
                }
            });

            const ctxTramitesMensual = document.getElementById('tramitesMensualChart').getContext('2d');
            if (tramitesMensualChart) tramitesMensualChart.destroy();

            tramitesMensualChart = new Chart(ctxTramitesMensual, {
                type: 'bar',
                data: {
                    labels: tramitesChartMensualData.labels.length ? tramitesChartMensualData.labels : ['Sin datos'],
                    datasets: [{
                        label: 'Trámites',
                        data: tramitesChartMensualData.data.length ? tramitesChartMensualData.data : [0],
                        backgroundColor: '#3b82f6',
                        borderRadius: 8
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        y: { beginAtZero: true, ticks: { stepSize: 1, color: textColor }, grid: { color: gridColor } },
                        x: { grid: { display: false }, ticks: { color: textColor } }
                    }
                }
            });
        }

        // Initialize
        initCharts();

        // Listen for theme changes from layout
        window.addEventListener('themeChanged', () => {
             initCharts();
        });
    </script>
@endpush
